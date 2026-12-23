package com.voidhash.sdk

import com.voidhash.sdk.analytics.PlayReferrerDetails
import com.voidhash.sdk.analytics.parseReferrerQuery
import com.voidhash.sdk.api.VoidhashPerson
import com.voidhash.sdk.api.optJSONObjectOrNull
import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.network.FailureClass
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.backoffDelayMs
import com.voidhash.sdk.network.classifyFailure
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.channels.Channel
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.flow
import kotlinx.coroutines.launch
import org.json.JSONArray
import org.json.JSONObject
import java.net.URI
import java.net.URISyntaxException

/** What redeeming a link to a web purchase came to. */
sealed interface RedemptionResult {
    /**
     * The purchase is the current person's: redeemed now, or by them before.
     *
     * @property person the person with the access they have now, which [VoidhashClient.person] and
     *   [VoidhashClient.getPerson] answer with too.
     * @property answers what your server attached to the link, such as the answers of a web quiz.
     */
    data class Redeemed(val person: VoidhashPerson, val answers: Map<String, Any?>) : RedemptionResult

    /**
     * The link is older than an hour. The purchase is safe: your server can make a new link.
     *
     * @property maskedEmail the buyer's address as they can recognize it, such as `a•••@e•••.com`;
     *   `null` when your server gave none with the link.
     */
    data class Expired(val maskedEmail: String?) : RedemptionResult

    /** Someone else redeemed the link. */
    data object AlreadyRedeemed : RedemptionResult

    /** The buyer signed in to an account, which keeps the purchase. Sign in to it instead. */
    data object BelongsToAnotherPerson : RedemptionResult

    /** Not a link of this app, or nothing is left of the purchase, such as after a refund. */
    data object Invalid : RedemptionResult
}

private const val PENDING = "voidhash:redemptions:pending"
private const val MAX_PENDING = 8
private const val FORGET_AFTER_MS = 24 * 60 * 60 * 1000L
private const val RETRY_CAP_MS = 60_000L
private val REDEMPTION_PATH = Regex("/l/r\\.[A-Za-z0-9_-]{32}")
private val REDEMPTION_TOKEN = Regex("[A-Za-z0-9_-]{32}")

/** The part of [url] that redeems a web purchase; `null` for any other address. */
internal fun redemptionUrl(url: String): String? {
    val uri = try {
        URI(url.trim().substringBefore('?').substringBefore('#'))
    } catch (_: URISyntaxException) {
        return null
    }
    val host = uri.host ?: return null
    if (!uri.scheme.equals("https", ignoreCase = true) || !REDEMPTION_PATH.matches(uri.rawPath.orEmpty())) return null
    return "https://$host${if (uri.port == -1) "" else ":${uri.port}"}${uri.rawPath}"
}

internal fun redemptionOf(json: JSONObject): RedemptionResult? = when (json.optStringOrNull("status")) {
    null -> null
    "redeemed" -> json.optJSONObjectOrNull("person")?.let {
        RedemptionResult.Redeemed(VoidhashPerson.fromJson(it), json.optJSONObjectOrNull("answers")?.fields().orEmpty())
    }
    "expired" -> RedemptionResult.Expired(json.optStringOrNull("maskedEmail"))
    "alreadyRedeemed" -> RedemptionResult.AlreadyRedeemed
    "belongsToAnotherPerson" -> RedemptionResult.BelongsToAnotherPerson
    else -> RedemptionResult.Invalid
}

/**
 * The redemption links the SDK was opened with. Each is kept until the app heard what came of it,
 * so an offline device or an ended process loses neither the purchase nor its answers: asking again
 * as the same person answers the same.
 *
 * @param redeem asks Voidhash for the current person.
 */
internal class Redemptions(
    private val cache: CacheManager,
    private val clock: SdkClock,
    private val scope: CoroutineScope,
    private val awaitForeground: suspend () -> Unit,
    private val redeem: suspend (url: String) -> RedemptionResult,
    private val onWarning: (String) -> Unit,
) {
    /** What came of a pending link the app has not heard about, by its URL, in order. */
    private val settled = LinkedHashMap<String, RedemptionResult>()
    private val listeners = mutableSetOf<Channel<RedemptionResult>>()
    private var work: Job? = null

    val results: Flow<RedemptionResult> = flow {
        val listener = Channel<RedemptionResult>(Channel.UNLIMITED)
        synchronized(this@Redemptions) {
            listeners.add(listener)
            settled.values.forEach { listener.trySend(it) }
            forgetResults()
        }
        try {
            for (result in listener) emit(result)
        } finally {
            synchronized(this@Redemptions) { listeners.remove(listener) }
            listener.close()
        }
    }

    /** Redeems [url], one [redemptionUrl] made, as soon as Voidhash can be reached. */
    fun open(url: String) {
        scope.launch {
            cache.awaitWarm()
            synchronized(this@Redemptions) {
                val links = pending()
                if (links.none { it.getString("url") == url }) {
                    store((links + JSONObject().put("url", url).put("at", clock.now())).takeLast(MAX_PENDING))
                }
            }
            start()
        }
    }

    /**
     * Redeems the link that led to the store this install came from. Install attribution reads
     * [details], so an install it may not read about keeps none; see [AdAttributionConsent].
     */
    fun openInstallReferrer(details: PlayReferrerDetails) {
        // An app whose data was cleared reads the referrer of its installation again.
        val installedAt = maxOf(details.clickTimestampSeconds, details.installBeginSeconds) * 1000
        if (installedAt > 0 && clock.now() - installedAt > FORGET_AFTER_MS) return
        parseReferrerQuery(details.installReferrer.orEmpty())["vh_redeem"]
            ?.takeIf(REDEMPTION_TOKEN::matches)
            ?.let { open("https://api.voidhash.com/l/r.$it") }
    }

    /** Takes up what an earlier launch left. */
    @Synchronized
    fun start() {
        if (work?.isActive != true) work = scope.launch { settle() }
    }

    /** Forgets what came of links nobody heard about: they were another person's. */
    @Synchronized
    fun forgetResults() {
        if (settled.isEmpty()) return
        store(pending().filter { it.getString("url") !in settled })
        settled.clear()
    }

    private suspend fun settle() {
        cache.awaitWarm()
        var attempts = 0
        while (true) {
            val url = synchronized(this) {
                pending().map { it.getString("url") }.firstOrNull { it !in settled }.also { if (it == null) work = null }
            } ?: return
            awaitForeground()
            val result = try {
                redeem(url)
            } catch (error: VoidhashException) {
                if (classifyFailure(error) == FailureClass.VERDICT) {
                    onWarning("A redemption link was refused: ${error.message}")
                    synchronized(this) { store(pending().filter { it.getString("url") != url }) }
                    attempts = 0
                } else {
                    clock.sleep(backoffDelayMs(++attempts, RETRY_CAP_MS))
                }
                continue
            }
            attempts = 0
            synchronized(this) {
                settled[url] = result
                if (listeners.isNotEmpty()) {
                    listeners.forEach { it.trySend(result) }
                    forgetResults()
                }
            }
        }
    }

    private fun pending(): List<JSONObject> {
        val links = cache.getArray(PENDING)?.value ?: return emptyList()
        return List(links.length()) { links.getJSONObject(it) }.filter { clock.now() - it.getLong("at") < FORGET_AFTER_MS }
    }

    private fun store(links: List<JSONObject>) {
        if (links.isEmpty()) cache.delete(PENDING) else cache.set(PENDING, JSONArray(links))
    }
}
