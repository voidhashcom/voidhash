package com.voidhash.sdk.analytics

import com.voidhash.sdk.DeepLinkReengagement
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.VoidhashApiClient
import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.network.FailureClass
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.classifyFailure
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.launch
import org.json.JSONArray
import org.json.JSONObject

private const val APP_USE = "voidhash:attribution:app-use"
private const val PENDING_OPENS = "voidhash:attribution:pending-opens"

private const val HOUR_MS = 3_600_000L
private const val DAY_MS = 24 * HOUR_MS

/** A pause this long ends a visit, as it ends an analytics session. */
private const val VISIT_GAP_MS = HOUR_MS / 2

/**
 * How soon after a visit begins a link still counts as what began it. Apps built on a web or
 * JavaScript runtime pass the link on only once that has started.
 */
private const val LAUNCH_MS = 60_000L

/**
 * Links that bring back someone who already had the app: how long they were away, what the app is
 * told, and the opens Voidhash has yet to hear of. Everything here is kept with ad attribution
 * consent alone, and dropped when it is withdrawn.
 */
internal class Reengagements(
    private val cache: CacheManager,
    private val api: VoidhashApiClient,
    private val distinctId: () -> String,
    private val install: InstallAttribution?,
    private val clock: SdkClock,
    private val scope: CoroutineScope,
    private val canAttribute: () -> Boolean,
) {
    private var reporting: Job? = null

    /** Notes that the person has the app open. */
    @Synchronized
    fun visited() {
        if (!canAttribute() || !cache.isWarm) return
        mark(clock.now())
        resume()
    }

    private fun mark(now: Long) {
        val use = cache.getObject(APP_USE)?.value ?: JSONObject().put("visit", now).put("last", now)
        val away = now - use.optLong("last")
        if (away > VISIT_GAP_MS) use.put("away", away).put("visit", now)
        cache.set(APP_USE, use.put("last", now))
    }

    /**
     * How long the person had not used the app when a link opened it at [now], `null` during the
     * first visit this SDK saw, where nobody knows. Opening the link is a use of its own.
     */
    @Synchronized
    fun idle(now: Long): Long? {
        val use = cache.getObject(APP_USE)?.value
        mark(now)
        if (use == null) return null
        val since = maxOf(0, now - use.optLong("last"))
        if (since > VISIT_GAP_MS || now - use.optLong("visit") !in 0 until LAUNCH_MS) return since
        return if (use.has("away")) use.optLong("away") else null
    }

    /** Until an install was reported and its first hour is over, the install itself is being credited. */
    fun isInstallSettled(now: Long): Boolean {
        val state = install?.readState() ?: return false
        return state.optString("status") == STATUS_DONE && now - state.optLong("openedAt") >= HOUR_MS
    }

    /**
     * What an ad's own link earns by the project's [rules]. The app is told at once, also offline;
     * Voidhash applies the same rules when it hears of the open, and decides what is credited.
     */
    fun credit(values: Map<String, String>, now: Long, idle: Long?, rules: JSONObject?): DeepLinkReengagement? {
        if (rules == null || "ad_network" !in values || !isInstallSettled(now)) return null
        val ignored = (rules.opt("ignoreActiveWithinDays") as? Number)?.toLong()
        if (ignored != null && (idle == null || idle < ignored * DAY_MS)) return null
        return DeepLinkReengagement(
            values["utm_campaign"] ?: values["ad_campaign_id"],
            now + rules.optLong("windowDays") * DAY_MS,
        )
    }

    /** Keeps an ad's link by its [values], or a short link that could not be resolved by its [url]. */
    @Synchronized
    fun keep(url: String?, values: Map<String, String>?, openedAt: Long, idle: Long?) {
        val opens = cache.getArray(PENDING_OPENS)?.value ?: JSONArray()
        opens.put(
            JSONObject().put("url", url).put("campaign", values?.let { JSONObject(it) })
                .put("openedAt", openedAt).put("idleMs", idle),
        )
        if (opens.length() > 20) opens.remove(0)
        cache.set(PENDING_OPENS, opens)
        resume()
    }

    /** Reports the opens Voidhash has not heard of, oldest first. What fails waits for the next visit. */
    @Synchronized
    fun resume() {
        if (reporting?.isActive == true || !canAttribute() || cache.getArray(PENDING_OPENS) == null) return
        // Without a reported install Voidhash cannot tell who was brought back.
        if (install?.readState()?.optString("status") != STATUS_DONE) return
        reporting = scope.launch {
            while (true) {
                val open = synchronized(this@Reengagements) { cache.getArray(PENDING_OPENS)?.value?.optJSONObject(0) }
                    ?: return@launch
                val age = openAge(open.optLong("openedAt"), if (open.has("idleMs")) open.optLong("idleMs") else null)
                try {
                    val url = open.optStringOrNull("url")
                    if (url != null) {
                        api.resolveLink(distinctId(), install.installId(), url, age, waitsForToken = true)
                    } else {
                        api.reportOpenedAd(distinctId(), install.installId(), open.optJSONObject("campaign"), age)
                    }
                } catch (error: VoidhashException) {
                    // One refused for good would only hold up the ones after it.
                    if (classifyFailure(error) != FailureClass.VERDICT) return@launch
                } catch (_: java.io.IOException) {
                    return@launch
                }
                synchronized(this@Reengagements) {
                    ensureActive()
                    val opens = cache.getArray(PENDING_OPENS)?.value ?: return@launch
                    if (opens.optJSONObject(0)?.toString() == open.toString()) opens.remove(0)
                    if (opens.length() == 0) cache.delete(PENDING_OPENS) else cache.set(PENDING_OPENS, opens)
                }
            }
        }
    }

    /** How long ago a link was opened rather than when, so a clock that is set wrong is harmless. */
    fun openAge(openedAt: Long, idle: Long?): JSONObject =
        JSONObject().put("openedAgoMs", maxOf(0, clock.now() - openedAt)).put("idleMs", idle)

    @Synchronized
    fun withdraw() {
        reporting?.cancel()
        reporting = null
        cache.delete(APP_USE)
        cache.delete(PENDING_OPENS)
    }
}
