package com.voidhash.sdk.push

import com.voidhash.sdk.VoidhashApiException
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.VoidhashApiClient
import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.diagnostics.DiagnosticEmitter
import com.voidhash.sdk.diagnostics.VoidhashDiagnosticKind
import com.voidhash.sdk.network.FailureClass
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.backoffDelayMs
import com.voidhash.sdk.network.classifyFailure
import com.voidhash.sdk.network.formatIsoTimestamp
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.launch
import kotlinx.coroutines.sync.Mutex
import kotlinx.coroutines.sync.withLock
import org.json.JSONArray
import org.json.JSONObject

/**
 * What some of your app's push notifications are about, as the current person has it.
 *
 * @property isSubscribed whether the person gets the topic's push notifications: their choice, or
 *   the topic's default while they never chose.
 */
data class Topic(
    val id: String,
    val name: String,
    val description: String?,
    val isSubscribed: Boolean,
)

/** The topics last read, with the person they were read for. */
internal const val PUSH_TOPICS_KEY = "voidhash:push-topics"

/** The choices the API has not confirmed yet, oldest first. */
internal const val PUSH_TOPIC_CHOICES_KEY = "voidhash:push-topic-choices"

/** Reads `{"topics": [...]}`; `null` when it is not such a list, or a topic of it is unreadable. */
internal fun decodeTopics(json: JSONObject?): List<Topic>? {
    val topics = json?.optJSONArray("topics") ?: return null
    return (0 until topics.length()).map { index ->
        val topic = topics.optJSONObject(index) ?: return null
        Topic(
            id = topic.optStringOrNull("id") ?: return null,
            name = topic.optStringOrNull("name") ?: return null,
            description = topic.optStringOrNull("description"),
            isSubscribed = topic.opt("isSubscribed") as? Boolean ?: return null,
        )
    }
}

/**
 * The person's push topics. A choice is stored on the device first and delivered in the
 * background, with the time it was made and for the person who made it, so it survives an outage,
 * a restart and a sign-out.
 */
internal class PushTopics(
    private val cache: CacheManager,
    private val api: VoidhashApiClient,
    private val distinctId: () -> String,
    private val scope: CoroutineScope,
    private val clock: SdkClock,
    private val diagnostics: DiagnosticEmitter,
    private val persist: suspend () -> Unit,
) {
    /**
     * One request at a time, so a list read while a choice is on its way cannot answer with what
     * the person had before it.
     */
    private val requests = Mutex()
    private var worker: Job? = null

    /** Whether [worker] is waiting out a failure. */
    private var isResting = false

    /** Whether delivery was asked for since [worker] last looked at the choices. */
    private var isWanted = false
    private var attempts = 0

    /**
     * The topics of the person in effect. When the API cannot be reached they are the ones last
     * read on this device, and this throws only without any. Choices still to deliver are applied
     * either way.
     */
    suspend fun list(): List<Topic> {
        val owner = distinctId()
        val fetched = requests.withLock {
            runCatchingFailure {
                deliverChoices()
                api.listPushTopics(owner)
            }.onSuccess { if (distinctId() == owner) store(owner, it) }
        }
        return stored(owner) ?: fetched.getOrThrow()
    }

    /** Stores the choice of the person in effect and starts its delivery. */
    suspend fun set(topicId: String, isSubscribed: Boolean) {
        val choice = JSONObject().put("owner", distinctId()).put("topicId", topicId)
            .put("isSubscribed", isSubscribed).put("chosenAt", clock.now())
        synchronized(this) {
            writeChoices(choices().filterNot { it.isAbout(choice) } + choice)
        }
        persist()
        deliver()
    }

    /**
     * Delivers the stored choices in the background, now and until the API has judged each. Those
     * waiting for the identity token of someone who signed out are left to the next call.
     */
    @Synchronized
    fun deliver() {
        if (choices().isEmpty()) return
        isWanted = true
        if (isResting) worker?.cancel() else if (worker?.isActive == true) return
        isResting = false
        worker = scope.launch {
            while (true) {
                synchronized(this@PushTopics) {
                    ensureActive()
                    isWanted = false
                }
                val waiting = requests.withLock { runCatchingFailure { deliverChoices() } }.getOrNull()
                val hasFailed = waiting == null || distinctId() in waiting
                val delay = synchronized(this@PushTopics) {
                    ensureActive()
                    isResting = hasFailed
                    attempts = if (hasFailed) attempts + 1 else 0
                    if (!hasFailed && !isWanted) {
                        worker = null
                        return@launch
                    }
                    if (hasFailed) backoffDelayMs(attempts) else 0L
                }
                if (hasFailed) clock.sleep(delay)
                synchronized(this@PushTopics) {
                    ensureActive()
                    isResting = false
                }
            }
        }
    }

    /**
     * Sends the stored choices, oldest first, and throws at one the API could not take now. Only
     * its own refusal drops a choice, as one about a topic that no longer exists. Call with
     * [requests] held.
     *
     * @return the people whose choices wait for their identity token. They hold up nobody else's:
     *   the app can rarely give the token of someone who signed out.
     */
    private suspend fun deliverChoices(): Set<String> {
        val waiting = HashSet<String>()
        while (true) {
            val choice = synchronized(this) { choices().firstOrNull { it.getString("owner") !in waiting } }
                ?: return waiting
            val owner = choice.getString("owner")
            val topicId = choice.getString("topicId")
            try {
                api.setPushTopic(
                    owner, topicId, choice.getBoolean("isSubscribed"),
                    formatIsoTimestamp(choice.getLong("chosenAt")),
                )
                // Delivered, so the topics last read keep it once it leaves the queue.
                stored(owner)?.let { store(owner, it) }
            } catch (error: VoidhashException) {
                if (error is VoidhashApiException && error.isAwaitingIdentityToken) {
                    waiting += owner
                    continue
                }
                if (classifyFailure(error) != FailureClass.VERDICT) throw error
                diagnostics.emit(
                    VoidhashDiagnosticKind.TRANSPORT,
                    code = "PUSH_TOPIC_CHOICE_REFUSED",
                    operation = "pushTopics.set",
                    httpStatus = (error as? VoidhashApiException)?.status,
                    message = "Voidhash refused the choice about the push topic \"$topicId\", so it was dropped.",
                )
            }
            synchronized(this) {
                // A newer choice about the same topic stays.
                writeChoices(choices().filterNot { it.toString() == choice.toString() })
            }
            persist()
        }
    }

    /** The topics last read for [owner], with the choices still to deliver applied. */
    private fun stored(owner: String): List<Topic>? {
        val saved = cache.getObject(PUSH_TOPICS_KEY)?.value ?: return null
        if (saved.optString("owner") != owner) return null
        val pending = synchronized(this) { choices() }.filter { it.getString("owner") == owner }
        return decodeTopics(saved)?.map { topic ->
            val choice = pending.firstOrNull { it.getString("topicId") == topic.id }
            if (choice == null) topic else topic.copy(isSubscribed = choice.getBoolean("isSubscribed"))
        }
    }

    private fun store(owner: String, topics: List<Topic>) {
        val encoded = topics.map {
            JSONObject().put("id", it.id).put("name", it.name).put("description", it.description)
                .put("isSubscribed", it.isSubscribed)
        }
        cache.set(PUSH_TOPICS_KEY, JSONObject().put("owner", owner).put("topics", JSONArray(encoded)))
    }

    private fun choices(): List<JSONObject> {
        val saved = cache.getArray(PUSH_TOPIC_CHOICES_KEY)?.value ?: return emptyList()
        return (0 until saved.length()).mapNotNull(saved::optJSONObject)
    }

    private fun writeChoices(choices: List<JSONObject>) {
        if (choices.isEmpty()) cache.delete(PUSH_TOPIC_CHOICES_KEY) else cache.set(PUSH_TOPIC_CHOICES_KEY, JSONArray(choices))
    }

    private fun JSONObject.isAbout(other: JSONObject) =
        getString("owner") == other.getString("owner") && getString("topicId") == other.getString("topicId")

    /** Like `runCatching`, for the SDK's own failures only: a cancellation goes on. */
    private inline fun <T> runCatchingFailure(block: () -> T): Result<T> =
        try {
            Result.success(block())
        } catch (error: VoidhashException) {
            Result.failure(error)
        }
}
