package com.voidhash.sdk.analytics

import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.fields
import com.voidhash.sdk.diagnostics.DiagnosticEmitter
import com.voidhash.sdk.diagnostics.VoidhashDiagnosticKind
import com.voidhash.sdk.network.formatIsoTimestamp
import com.voidhash.sdk.platform.PlatformInfo
import com.voidhash.sdk.storage.PersistenceWriter
import kotlinx.coroutines.currentCoroutineContext
import kotlinx.coroutines.ensureActive
import org.json.JSONObject

/**
 * Cache key of the install attribution state. Outside the `voidhash:analytics:` keys: withdrawing
 * consent does not make an install fresh again.
 */
internal const val INSTALL_ATTRIBUTION_CACHE_KEY = "voidhash:attribution:install-touch"

/** Launches an install keeps asking on, so a device that can never get an answer stops asking. */
internal const val INSTALL_ATTRIBUTION_MAX_ATTEMPTS = 10

private const val STATUS_PENDING = "pending"

/** The referrers were read and the touch they carried is stored in the state, not delivered yet. */
private const val STATUS_READ = "read"
internal const val STATUS_DONE = "done"

/**
 * The once-per-install read of the store referrers: what is asked, what the answer means, and the
 * touch until Voidhash has it. [com.voidhash.sdk.VoidhashClient] decides when it runs (consent,
 * foreground, lifetime) and sends the touch.
 *
 * Only an install this SDK saw from its first launch is read. The store referrer of any other
 * describes a click from long ago, so it is marked done without asking: an install that already
 * held an identity when the state below was first written, and one whose app was updated since it
 * was installed, which ran without Voidhash before. A fresh install is recorded as pending at once,
 * whatever the consent and with [enabled] off, as nothing else could tell it from an old one by the
 * time consent arrives on a later launch.
 *
 * Android restores the SDK's storage onto a reinstall or a new device, which makes the install
 * fresh. [firstInstallTime] tells restored state apart from this install's own, as for
 * `$app_installed`. A restored identity without any state is told by the app never having been
 * updated: every launch of this install ran this code, so it would have written the state.
 *
 * The touch is kept here rather than in the analytics queue, which analytics consent empties: the
 * two consents are given and withdrawn apart.
 *
 * @param enabled whether the app wants installs attributed. When off, nothing is ever read.
 * @param hadIdentityBeforeThisLaunch whether storage held a distinct id before this launch could
 *   mint one, `null` when storage could not be read to tell, which settles nothing. Only asked once
 *   the cache warmed.
 * @param metaAppId the Meta app id to ask Meta's apps about, `null` to skip them.
 */
internal class InstallAttribution(
    val enabled: Boolean,
    private val cacheManager: CacheManager,
    private val hadIdentityBeforeThisLaunch: () -> Boolean?,
    private val firstInstallTime: Long?,
    private val lastUpdateTime: Long?,
    private val metaAppId: String?,
    private val metaProviders: MetaProviderLookup,
    private val playConnection: () -> PlayReferrerConnection,
    now: () -> Long,
    private val diagnostics: DiagnosticEmitter,
    private val writer: PersistenceWriter? = null,
    val installId: suspend () -> String,
    val deviceFacts: suspend (PlatformInfo, Set<String>) -> JSONObject,
) {
    private val launchedAt = now()

    /** Hears Google Play's referrer as soon as it was read, before the answer is stored. */
    @Volatile
    var onPlayReferrer: (PlayReferrerDetails) -> Unit = {}

    @Synchronized
    fun prepare() {
        val state = readState()
        if (state != null && !restoredFromAnotherInstall(state)) {
            if (!state.has("openedAt")) save(state.put("openedAt", launchedAt))
            return
        }
        // The entire push registration, including any interrupted request, belongs to the old phone.
        if (state != null) cacheManager.delete(PUSH_KEY)
        val fresh = if (state != null) true else when (hadIdentityBeforeThisLaunch()) {
            true -> wasUpdated() == false
            false -> wasUpdated() != true
            null -> return
        }
        save(JSONObject().put("openedAt", launchedAt).put("firstInstallTime", firstInstallTime)
            .put("status", if (fresh) STATUS_PENDING else STATUS_DONE).put("attempts", 0))
    }

    private fun save(state: JSONObject) = cacheManager.set(INSTALL_ATTRIBUTION_CACHE_KEY, state)

    /** Reads each source until it gives a definitive answer. A later launch keeps earlier answers. */
    suspend fun sources(disabled: Set<String>): JSONObject? {
        val state = readState() ?: return null
        val opened = state.getLong("openedAt")
        val sources = state.optJSONObject("sources") ?: JSONObject()
        disabled.forEach { sources.remove(it) }
        val attempts = state.optInt("attempts")
        if (attempts >= INSTALL_ATTRIBUTION_MAX_ATTEMPTS) {
            diagnostics.emit(
                VoidhashDiagnosticKind.TRANSPORT,
                code = "INSTALL_ATTRIBUTION_ABANDONED",
                operation = "attribution.install",
                message = "Stopped asking the store after $attempts launches without an answer",
            )
            return sources
        }
        state.put("attempts", attempts + 1).put("sources", sources)
        val context = currentCoroutineContext()
        fun checkpoint() = synchronized(this) {
            context.ensureActive()
            save(state)
        }
        checkpoint()
        var deferred: String? = null
        if (TOUCH_SOURCE_META !in disabled && !sources.has(TOUCH_SOURCE_META)) {
            val meta = metaAppId?.let { readMetaReferrers(metaProviders, it) }
            if (meta?.failed == true && meta.touch == null) {
                deferred = "A Meta app could not answer"
            } else {
                sources.put(TOUCH_SOURCE_META, sourceAnswer(meta?.touch, meta?.supported == true))
                checkpoint()
            }
        }
        context.ensureActive()
        if (TOUCH_SOURCE_PLAY !in disabled && !sources.has(TOUCH_SOURCE_PLAY)) {
            when (val answer = readPlayReferrer(playConnection())) {
                is PlayReferrerAnswer.Found -> {
                    context.ensureActive()
                    onPlayReferrer(answer.details)
                    sources.put(TOUCH_SOURCE_PLAY, answer.details.answer(opened))
                }
                is PlayReferrerAnswer.Refused -> {
                    sources.put(TOUCH_SOURCE_PLAY, sourceAnswer(null, false))
                    if (deferred == null) diagnostics.emit(
                        VoidhashDiagnosticKind.TRANSPORT,
                        code = "INSTALL_ATTRIBUTION_ABANDONED",
                        operation = "attribution.install",
                        message = "Google Play will not provide this install's referrer: ${answer.responseCode}",
                    )
                }
                is PlayReferrerAnswer.Unavailable -> deferred = answer.reason
            }
            checkpoint()
        }
        if (deferred != null) {
            reportDeferred(deferred)
            return null
        }
        return sources
    }

    fun needsSources() = readState()?.optString("status") == STATUS_PENDING

    /** Store the install and its winning touch together, before either can leave the device. */
    suspend fun stage(
        platform: PlatformInfo,
        sdkVersion: String,
        facts: JSONObject,
        sources: JSONObject?,
        analytics: AnalyticsClient,
        deferred: JSONObject?,
    ) {
        val snapshot = readState() ?: return
        val opened = snapshot.getLong("openedAt")
        val ids = facts.optJSONObject("ad_identifiers") ?: JSONObject()
        val version = platform.appVersion.orEmpty()
        if (sources == null && snapshot.optString("version") == version &&
            snapshot.optJSONObject("identifiers")?.fields() == ids.fields()) return
        val install = facts.put("install_id", installId()).put("platform", "android")
            .put("opened_at", formatIsoTimestamp(opened))
            .put("app_version", version).put("os_version", platform.systemVersion.orEmpty())
            .put("sdk_version", sdkVersion).put("sources", sources).put("ad_identifiers", ids)
        val context = currentCoroutineContext()
        synchronized(this) {
            context.ensureActive()
            val state = readState() ?: return
            if (sources != null) {
                val result = creditInstall(sources, opened)
                state.put("result", result)
                result.optStringOrNull("source")?.let { source ->
                    val touch = creditedTouch(source, sources.getJSONObject(source))
                    val event = analytics.touchEvent(touchEventProperties(touch)) ?: return
                    state.put("touch", event.toRecord() ?: return)
                }
                state.remove("sources")
                state.put("deferred", deferred)
            }
            val name = if (sources == null) APP_INSTALL_UPDATE else APP_INSTALL
            val event = analytics.touchEvent(mapOf("\$process_person_profile" to true, "\$install" to install), name)
                ?: return
            state.put("install", event.toRecord() ?: return)
            state.put("status", STATUS_READ).put("version", version).put("identifiers", ids)
            save(state)
        }
    }

    suspend fun awaitStored() { writer?.drain() }

    /** Recheck identifier access and disabled sources without changing the queued event's UUID. */
    @Synchronized
    fun refreshPending(disabled: Set<String>, facts: JSONObject) {
        val state = readState() ?: return
        if (state.optString("status") != STATUS_READ) return
        val event = AnalyticsEvent.fromRecord(state.optString("install"))
        val install = event?.properties?.get("\$install") as? JSONObject
        val ids = facts.optJSONObject("ad_identifiers") ?: JSONObject()
        if (disabled.isEmpty() && state.optJSONObject("identifiers")?.fields() == ids.fields()) return
        if (install != null) {
            install.put("ad_identifiers", ids)
            state.put("identifiers", ids)
        }
        val sources = install?.optJSONObject("sources")
        if (sources != null && disabled.isNotEmpty()) {
            for (name in disabled) sources.remove(name)
            if (TOUCH_SOURCE_PLAY in disabled || DEFERRED_LINK in disabled) {
                sources.remove(DEFERRED_LINK)
                state.remove("deferred")
            }
            state.put("result", creditInstall(sources, state.getLong("openedAt")))
        }
        if (install != null) state.put("install", event.toRecord())
        val touch = AnalyticsEvent.fromRecord(state.optString("touch"))
        val latest = touch?.properties?.get("\$set") as? JSONObject
        val source = latest?.optStringOrNull("\$latest_touch_source")
        if (source in disabled || source == DEFERRED_LINK && TOUCH_SOURCE_PLAY in disabled) {
            val winner = state.optJSONObject("result")?.optStringOrNull("source")
            if (sources != null && winner != null && touch != null) {
                val values = creditedTouch(winner, sources.getJSONObject(winner))
                state.put("touch", touch.copy(properties = touch.properties + touchEventProperties(values)).toRecord())
            } else {
                state.remove("touch")
            }
        }
        if (!state.has("touch") && !state.has("install")) state.put("status", STATUS_DONE)
        save(state)
    }

    /** Old releases may have only a touch in the read state. Never ask the store again for it. */
    fun undelivered(revoking: Boolean): AnalyticsEvent? {
        val state = readState() ?: return null
        if (revoking) return AnalyticsEvent.fromRecord(state.optString("revocation"))
        return AnalyticsEvent.fromRecord(state.optString("touch")) ?: AnalyticsEvent.fromRecord(state.optString("install"))
    }

    @Synchronized
    fun settle(event: AnalyticsEvent, revoking: Boolean) {
        val state = readState() ?: return
        val key = when {
            revoking -> "revocation"
            event.name == TOUCH_EVENT -> "touch"
            else -> "install"
        }
        if (AnalyticsEvent.fromRecord(state.optString(key))?.uuid != event.uuid) return
        state.remove(key)
        // An install withdrawn before its answer came is still to be reported after a later grant.
        if (revoking) state.put("revoked", true)
        else if (!state.has("touch") && !state.has("install")) state.put("status", STATUS_DONE)
        save(state)
    }

    /**
     * Stores who the install is first sent as, before the request: Voidhash may hold it even if no
     * answer comes. Only a withdrawal naming them finds it, whoever uses the app by then.
     */
    @Synchronized
    fun markSending(event: AnalyticsEvent) {
        val state = readState() ?: return
        if (state.has("sentAs") || !event.properties.containsKey("\$install")) return
        save(state.put("sentAs", event.distinctId))
    }

    /** Only an install that was sent can have identifiers to remove on the server. */
    suspend fun stageRevocation(analytics: AnalyticsClient): Boolean {
        val state = readState() ?: return false
        val owner = state.optStringOrNull("sentAs") ?: return false
        if (state.optBoolean("revoked")) return false
        if (state.has("revocation")) return true
        val id = installId()
        val context = currentCoroutineContext()
        synchronized(this) {
            context.ensureActive()
            val event = analytics.revocation(id, owner)
            save(state.put("revocation", event.toRecord() ?: return false))
        }
        return true
    }

    /** Clearing the stored identifier snapshot on withdrawal forces a full update on grant. */
    @Synchronized
    fun cancelRevocation() {
        if (!cacheManager.isWarm) return
        val state = readState() ?: return
        if (!state.has("revocation") && !state.has("revoked")) return
        state.remove("revocation")
        state.remove("revoked")
        save(state)
    }

    @Synchronized
    fun storeServerAnswer(answer: JSONObject, owner: String) {
        val state = readState() ?: return
        save(state.put("result", answer).put("resultOwner", owner))
    }

    /** Whether the stored credit is the server's answer for [person], not only this device's own. */
    @Synchronized
    fun isServerAnswerFor(person: String): Boolean = readState()?.optStringOrNull("resultOwner") == person

    /** Local credit belongs to the installation. Only the server's answer belongs to a person. */
    @Synchronized
    fun discardOtherAnswer(person: String): Boolean {
        val state = readState() ?: return false
        val owner = state.optStringOrNull("resultOwner") ?: return false
        if (owner == person) return false
        state.remove("resultOwner")
        state.remove("result")
        save(state)
        return true
    }

    @Synchronized
    fun markDeferredRecorded() {
        val state = readState() ?: return
        state.optJSONObject("deferred")?.put("recorded", true)
        save(state)
    }

    @Synchronized
    fun consumeDeferred() {
        val state = readState() ?: return
        if (state.remove("deferred") != null) save(state)
    }

    /** Keep the independent attribution grant, but permanently drop analytics attached to queued writes. */
    @Synchronized
    fun discardAnalytics() {
        if (!cacheManager.isWarm) return
        val state = readState() ?: return
        if (state.optString("status") != STATUS_READ) return
        for (key in listOf("touch", "install")) {
            val event = AnalyticsEvent.fromRecord(state.optString(key)) ?: continue
            state.put(key, event.withoutAnalytics().toRecord())
        }
        save(state)
    }

    @Synchronized
    fun discardTouch() {
        if (!cacheManager.isWarm) return
        val state = readState() ?: return
        if (restoredFromAnotherInstall(state)) return
        val update = AnalyticsEvent.fromRecord(state.optString("install"))?.name == APP_INSTALL_UPDATE
        if (state.optString("status") == STATUS_READ) state.put("status", if (update) STATUS_DONE else STATUS_PENDING)
        val sensitive = listOf("touch", "sources", "install", "result", "resultOwner", "identifiers", "deferred")
        if (sensitive.none(state::has)) return
        for (key in sensitive) state.remove(key)
        save(state)
    }

    /** Reports that the install stays pending, and why. */
    fun reportDeferred(reason: String) {
        diagnostics.emit(
            VoidhashDiagnosticKind.TRANSPORT,
            code = "INSTALL_ATTRIBUTION_DEFERRED",
            operation = "attribution.install",
            retryable = true,
            message = "$reason; a later launch asks again",
        )
    }

    fun readState(): JSONObject? = cacheManager.getObject(INSTALL_ATTRIBUTION_CACHE_KEY)?.value

    private fun restoredFromAnotherInstall(state: JSONObject): Boolean =
        firstInstallTime != null && state.has("firstInstallTime") && state.optLong("firstInstallTime") != firstInstallTime

    /** Whether the app was updated since it was installed, `null` when Android does not tell. */
    private fun wasUpdated(): Boolean? =
        if (firstInstallTime == null || lastUpdateTime == null) null else lastUpdateTime > firstInstallTime
}
