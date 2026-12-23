package com.voidhash.sdk.inbox

import com.voidhash.sdk.VoidhashApiException
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.VoidhashApiClient
import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.diagnostics.DiagnosticEmitter
import com.voidhash.sdk.diagnostics.VoidhashDiagnosticKind
import com.voidhash.sdk.network.FailureClass
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.backoffDelayMs
import com.voidhash.sdk.network.classifyFailure
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.distinctUntilChanged
import kotlinx.coroutines.flow.filterNotNull
import kotlinx.coroutines.flow.map
import kotlinx.coroutines.flow.onStart
import kotlinx.coroutines.launch
import kotlinx.coroutines.sync.Mutex
import kotlinx.coroutines.sync.withLock
import org.json.JSONArray
import org.json.JSONObject

/** The messages last read, with the person they are for. */
internal const val INBOX_KEY = "voidhash:inbox"

/** What the person did to messages that the API has not confirmed yet, oldest first. No content. */
internal const val INBOX_CHANGES_KEY = "voidhash:inbox-changes"

/** The API takes no more of each in one request. */
private const val CHANGES_PER_REQUEST = 200

/** An app that is opened again and again asks no more often than this. */
private const val REFRESH_INTERVAL_MS = 60_000L

/**
 * The messages in the current person's inbox: what you saved there with a push notification or an
 * automation, also for people who refused notifications. From `Voidhash.shared?.inbox`; you draw
 * the list.
 *
 * The SDK asks Voidhash for messages only when you call [getMessages] or collect [messages] or
 * [unreadCount]. They are kept on the device for the person they are for, and removed when that
 * person signs out. What the person reads or deletes counts at once and is delivered in the
 * background, also after an outage or a restart, so all of their devices agree.
 */
class VoidhashInbox internal constructor(
    private val enabled: Boolean,
    private val cache: CacheManager,
    private val api: VoidhashApiClient,
    private val distinctId: () -> String,
    private val foreground: StateFlow<Boolean>,
    private val scope: CoroutineScope,
    private val clock: SdkClock,
    private val diagnostics: DiagnosticEmitter,
    private val awaitStorage: suspend () -> Unit,
    private val persist: suspend () -> Unit,
) {
    /** One request at a time, so a list never lacks a change that was on its way when it was read. */
    private val requests = Mutex()

    /** The messages as the app sees them; `null` until the device knows any for the person. */
    private val shown = MutableStateFlow<List<InboxMessage>?>(null)
    private var worker: Job? = null

    /** Whether [worker] is waiting out a failure. */
    private var isResting = false
    private var expiry: Job? = null
    private var refresh: Job? = null

    /** Whether there may be messages the device was not told about, whenever it last asked. */
    private var isStale = true
    private var refreshedAt = 0L

    /**
     * The person's messages, the newest first: those kept on the device at once, then whenever a
     * message arrives, is read, is deleted or expires, and when another person signs in. While it
     * is collected the SDK asks Voidhash for new ones whenever the app is opened and when a push
     * that was saved to the inbox arrives.
     */
    val messages: Flow<List<InboxMessage>> = shown.onStart { if (enabled) scope.launch { opened() } }.filterNotNull()

    /** How many of [messages] the person has not read, kept current in the same way. */
    val unreadCount: Flow<Int> = messages.map { list -> list.count { !it.isRead } }.distinctUntilChanged()

    /**
     * The person's messages, the newest first, at most 100, asked for now. While Voidhash cannot
     * be reached these are the ones kept on the device, and this throws only when there are none.
     */
    suspend fun getMessages(): List<InboxMessage> {
        if (!enabled) return emptyList()
        awaitStorage()
        return read()
    }

    /**
     * Marks a message read, on all of the person's devices. Returns once that is stored on this
     * one. The id of a push notification is that of its message, so a tapped one can be marked too.
     */
    suspend fun markRead(messageId: String) = change(listOf(messageId), READ)

    /** Marks every message read that is in the inbox on this device. */
    suspend fun markAllRead() {
        if (!enabled) return
        awaitStorage()
        val messages = synchronized(this) { stored(distinctId()) } ?: read()
        change(messages.filterNot { it.isRead }.map { it.id }, READ)
    }

    /** Deletes a message for good, on all of the person's devices. Returns once that is stored on this one. */
    suspend fun delete(messageId: String) = change(listOf(messageId), DELETED)

    private suspend fun change(ids: List<String>, change: String) {
        if (ids.any(String::isBlank)) throw VoidhashException("INVALID_ARGUMENT", "Expected an inbox message's id")
        if (!enabled || ids.isEmpty()) return
        awaitStorage()
        synchronized(this) {
            val owner = distinctId()
            val changes = changes()
            val deleted = changes.filter { it.owner == owner && it.kind == DELETED }.map { it.id }
            val added = ids.filterNot { it in deleted }
            // A message that is deleted needs no more telling that it was read.
            writeChanges(changes.filterNot { it.owner == owner && it.id in added } + added.map { Change(owner, it, change) })
            show()
        }
        persist()
        deliver()
    }

    /**
     * Follows the person now in effect: forgets the messages of anyone else, delivers what waits,
     * and asks for the person's messages if the app shows them.
     */
    internal fun follow() {
        if (!enabled) return
        synchronized(this) {
            val owner = distinctId()
            val kept = cache.getObject(INBOX_KEY)?.value
            if (kept != null && kept.optString("owner") != owner) cache.delete(INBOX_KEY)
            // Whoever sees the list must not see the previous person's until the new one's is there.
            if (shown.value != null) show(orElse = emptyList())
            isStale = true
        }
        deliver()
        refreshIfShown()
    }

    /** A push that was saved to the inbox arrived on this device, or was tapped. */
    internal fun arrived() {
        synchronized(this) { isStale = true }
        if (foreground.value) refreshIfShown()
    }

    /** The app was opened, or the network is back. */
    internal fun refreshIfShown() {
        if (shown.subscriptionCount.value > 0) refresh()
    }

    /** The app began to show the messages or their count. */
    private suspend fun opened() {
        try {
            awaitStorage()
        } catch (_: VoidhashException) {
            return
        }
        synchronized(this) { show() }
        refresh()
    }

    /** Asks for the messages in the background, unless it just did and nothing arrived since. */
    private fun refresh(): Unit = synchronized(this) {
        if (!isStale && clock.elapsed() - refreshedAt < REFRESH_INTERVAL_MS) return
        isStale = true
        // The one under way asks once more, as it may have been answered before the message came.
        if (refresh?.isActive == true) return
        refresh = scope.launch {
            while (true) {
                synchronized(this@VoidhashInbox) {
                    if (!isStale) {
                        refresh = null
                        return@launch
                    }
                }
                val asked = try {
                    awaitStorage()
                    ask(distinctId())
                } catch (error: VoidhashException) {
                    Result.failure(error)
                }
                if (asked.isFailure) {
                    // Asked for again when the app is opened or the network is back.
                    synchronized(this@VoidhashInbox) { refresh = null }
                    return@launch
                }
            }
        }
    }

    /** The person's messages, asked for now, or those kept on the device when that fails. */
    private suspend fun read(): List<InboxMessage> {
        val owner = distinctId()
        val asked = ask(owner)
        // Someone else signed in meanwhile, who must not get this person's.
        if (distinctId() != owner) return read()
        return synchronized(this) { stored(owner) }
            ?: asked.exceptionOrNull()?.let { throw it }
            ?: emptyList()
    }

    /** Asks for the messages of [owner], after delivering what was done to them. */
    private suspend fun ask(owner: String): Result<Unit> {
        synchronized(this) {
            isStale = false
            refreshedAt = clock.elapsed()
        }
        return requests.withLock {
            runCatchingFailure {
                deliverChanges()
                val messages = api.listInbox(owner)
                synchronized(this) {
                    if (distinctId() == owner) {
                        store(owner, messages)
                        show()
                    }
                }
            }
        }.onFailure { synchronized(this) { isStale = true } }
    }

    /** Delivers what waits in the background, now and until the API has judged all of it. */
    internal fun deliver(): Unit = synchronized(this) {
        if (changes().isEmpty()) return
        if (isResting) worker?.cancel() else if (worker?.isActive == true) return
        isResting = false
        worker = scope.launch {
            var attempts = 0
            while (true) {
                val waiting = requests.withLock { runCatchingFailure { deliverChanges() } }.getOrNull()
                val hasFailed = waiting == null || distinctId() in waiting
                synchronized(this@VoidhashInbox) {
                    ensureActive()
                    // Those of someone who signed out wait for the next call.
                    if (!hasFailed && changes().all { it.owner in waiting.orEmpty() }) {
                        worker = null
                        return@launch
                    }
                    isResting = hasFailed
                }
                if (!hasFailed) {
                    attempts = 0
                    continue
                }
                clock.sleep(backoffDelayMs(++attempts))
                synchronized(this@VoidhashInbox) {
                    ensureActive()
                    isResting = false
                }
            }
        }
    }

    /**
     * Sends what waits, oldest first, and throws at what the API could not take now. Call with
     * [requests] held.
     *
     * @return the people whose changes wait for their identity token. They hold up nobody else's.
     */
    private suspend fun deliverChanges(): Set<String> {
        val waiting = HashSet<String>()
        while (true) {
            val changes = synchronized(this) { changes() }
            val owner = changes.firstOrNull { it.owner !in waiting }?.owner ?: return waiting
            val batch = changes.filter { it.owner == owner }.take(CHANGES_PER_REQUEST)
            try {
                api.changeInbox(owner, batch.filter { it.kind == READ }.map { it.id }, batch.filter { it.kind == DELETED }.map { it.id })
            } catch (error: VoidhashException) {
                if (error is VoidhashApiException && error.isAwaitingIdentityToken) {
                    waiting += owner
                    continue
                }
                if (classifyFailure(error) != FailureClass.VERDICT) throw error
                diagnostics.emit(
                    VoidhashDiagnosticKind.TRANSPORT,
                    code = "INBOX_CHANGE_REFUSED",
                    operation = "inbox.change",
                    httpStatus = (error as? VoidhashApiException)?.status,
                    message = "Voidhash refused what was read or deleted in the inbox, so it was dropped.",
                )
                synchronized(this) {
                    writeChanges(changes() - batch.toSet())
                    show()
                }
                persist()
                continue
            }
            synchronized(this) {
                // The messages kept stay as they are shown once the changes leave the queue.
                stored(owner)?.let { store(owner, it) }
                writeChanges(changes() - batch.toSet())
            }
            persist()
        }
    }

    /** Publishes the current person's messages to who collects them, and again when the next expires. */
    private fun show(orElse: List<InboxMessage>? = null) {
        val messages = stored(distinctId()) ?: orElse
        shown.value = messages
        expiry?.cancel()
        val next = messages?.minOfOrNull { it.expiresAt } ?: return
        expiry = scope.launch {
            // Far-off waits are cut into hours: a device asleep doesn't count them down.
            while (clock.now() < next) clock.sleep((next - clock.now()).coerceAtMost(3_600_000))
            synchronized(this@VoidhashInbox) {
                ensureActive()
                show()
            }
        }
    }

    /** The messages kept for [owner] that have not expired, with what is still to deliver applied. */
    private fun stored(owner: String): List<InboxMessage>? {
        val kept = cache.getObject(INBOX_KEY)?.value ?: return null
        if (kept.optString("owner") != owner) return null
        val changes = changes().filter { it.owner == owner }.associate { it.id to it.kind }
        val now = clock.now()
        return decodeInbox(kept)?.mapNotNull {
            when {
                it.expiresAt <= now || changes[it.id] == DELETED -> null
                changes[it.id] == READ -> it.copy(isRead = true)
                else -> it
            }
        }
    }

    private fun store(owner: String, messages: List<InboxMessage>) {
        cache.set(INBOX_KEY, JSONObject().put("owner", owner).put("messages", JSONArray(messages.map(InboxMessage::toJson))))
    }

    private data class Change(val owner: String, val id: String, val kind: String)

    private fun changes(): List<Change> {
        val saved = cache.getArray(INBOX_CHANGES_KEY)?.value ?: return emptyList()
        return (0 until saved.length()).mapNotNull(saved::optJSONObject)
            .map { Change(it.optString("owner"), it.optString("id"), it.optString("change")) }
    }

    private fun writeChanges(changes: List<Change>) {
        if (changes.isEmpty()) return cache.delete(INBOX_CHANGES_KEY)
        val encoded = changes.map { JSONObject().put("owner", it.owner).put("id", it.id).put("change", it.kind) }
        cache.set(INBOX_CHANGES_KEY, JSONArray(encoded))
    }

    /** Like `runCatching`, for the SDK's own failures only: a cancellation goes on. */
    private inline fun <T> runCatchingFailure(block: () -> T): Result<T> =
        try {
            Result.success(block())
        } catch (error: VoidhashException) {
            Result.failure(error)
        }

    private companion object {
        const val READ = "read"
        const val DELETED = "deleted"
    }
}
