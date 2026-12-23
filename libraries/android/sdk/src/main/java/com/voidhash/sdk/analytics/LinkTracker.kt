package com.voidhash.sdk.analytics

import com.voidhash.sdk.DeepLink
import com.voidhash.sdk.DeepLinkCampaign
import com.voidhash.sdk.DeepLinkReengagement
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.VoidhashApiClient
import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.fields
import com.voidhash.sdk.network.FailureClass
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.backoffDelayMs
import com.voidhash.sdk.network.classifyFailure
import com.voidhash.sdk.network.formatIsoTimestamp
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.async
import kotlinx.coroutines.channels.Channel
import kotlinx.coroutines.currentCoroutineContext
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.flow
import kotlinx.coroutines.launch
import kotlinx.coroutines.sync.Mutex
import kotlinx.coroutines.sync.withLock
import org.json.JSONArray
import org.json.JSONObject
import java.net.URI
import java.security.MessageDigest

internal const val DEEP_LINK_OPENED = "\$deep_link_opened"
internal val LINK_CAMPAIGN_PROPERTIES = UTM_PARAMS + listOf("\$ad_network", "\$ad_campaign_id", "\$link_id")
private const val PENDING_ROUTES = "voidhash:analytics:pending-routes"
private const val LINK_TOUCHES = "voidhash:attribution:link-touches"
private val SHORT_PATH = Regex("/l/[A-Za-z0-9_-]{1,255}")

private fun campaignValues(params: Map<String, String>, link: JSONObject?): Map<String, String> {
    val campaign = link?.optJSONObject("campaign")
    val values = params.filterValues { "://" !in it }.toMutableMap()
    campaign?.keys()?.forEach { key -> campaign.optStringOrNull(key)?.takeUnless { "://" in it }?.let { values[key] = it } }
    return buildMap {
        for (key in TOUCH_PARAMS) values[key]?.let { put(key, it.take(1000)) }
        (link?.optStringOrNull("adNetwork") ?: values["ad_network"] ?: adNetworkOf(values))?.let { put("ad_network", it) }
        (values["campaignId"] ?: values["ad_campaign_id"] ?: adCampaignIdOf(values))?.let { put("ad_campaign_id", it) }
        (values["adsetId"] ?: values["ad_adset_id"] ?: values["adset_id"])?.let { put("ad_adset_id", it) }
        (values["adId"] ?: values["ad_id"])?.let { put("ad_id", it) }
        remove("campaign_id")
        remove("adset_id")
    }
}

private fun Map<String, String>.campaign(): DeepLinkCampaign? =
    if (isEmpty()) null else DeepLinkCampaign(get("ad_network"), get("ad_campaign_id"), get("ad_adset_id"), get("ad_id"))

private fun JSONObject.credit(): DeepLinkReengagement? =
    optStringOrNull("creditedUntil")?.let(::parseReferrerTouchAt)?.let { DeepLinkReengagement(optStringOrNull("campaign"), it) }

/** Route links independently of analytics. Only a short link's canonical host and code leave the app. */
internal class LinkTracker(
    private val cache: CacheManager,
    private val api: VoidhashApiClient,
    private val distinctId: () -> String,
    private val install: InstallAttribution?,
    private val config: MeasurementConfig,
    private val analytics: AnalyticsClient,
    private val clock: SdkClock,
    private val scope: CoroutineScope,
    private val canAttribute: () -> Boolean,
    private val canCapture: () -> Boolean,
) {
    private val openings = Mutex()
    private val recent = mutableMapOf<java.nio.ByteBuffer, Pair<Long, DeepLink>>()
    private val waiting = ArrayDeque<DeepLink>()
    private var restored = false
    private val listeners = mutableSetOf<Channel<DeepLink>>()
    private var generation = 0L
    private var delivery: Job? = null
    private var resolving: Job? = null
    val reengagements = Reengagements(cache, api, distinctId, install, clock, scope, canAttribute)

    val links: Flow<DeepLink> = flow {
        cache.awaitWarm()
        val listener = Channel<DeepLink>(Channel.UNLIMITED)
        synchronized(this@LinkTracker) {
            restoreRoutes()
            listeners.add(listener)
            while (waiting.isNotEmpty()) listener.trySend(waiting.removeFirst())
            cache.delete(PENDING_ROUTES)
        }
        try {
            for (link in listener) {
                if (link.isDeferred) install?.consumeDeferred()
                emit(link)
            }
        } finally {
            synchronized(this@LinkTracker) { listeners.remove(listener) }
            listener.close()
        }
    }

    // Only the route survives a restart. URL parameters may hold credentials, and a deferred
    // link already has its own durable record in the install state.
    private fun restoreRoutes() {
        if (restored) return
        restored = true
        if (!canCapture()) return
        val paths = cache.getArray(PENDING_ROUTES)?.value ?: return
        for (index in 0 until paths.length()) {
            routePath(paths.optString(index))?.let { waiting.addLast(DeepLink("", it)) }
        }
    }

    private fun publish(link: DeepLink) {
        if (listeners.isEmpty()) {
            restoreRoutes()
            if (waiting.size >= 64) waiting.removeFirst()
            waiting.addLast(link.copy(url = link.url.substringBefore('?').substringBefore('#')))
            if (!link.isDeferred && canCapture()) {
                val paths = cache.getArray(PENDING_ROUTES)?.value ?: JSONArray()
                routePath(link.path)?.let { paths.put(it) }
                if (paths.length() > 64) paths.remove(0)
                cache.set(PENDING_ROUTES, paths)
            }
        } else {
            listeners.forEach { it.trySend(link) }
        }
    }

    suspend fun open(url: String): DeepLink = openings.withLock {
        cache.awaitWarm()
        val key = java.nio.ByteBuffer.wrap(MessageDigest.getInstance("SHA-256").digest(url.toByteArray()))
        val now = clock.elapsed()
        val epoch = synchronized(this) {
            recent.entries.removeAll { now - it.value.first >= 2_000 }
            recent[key]?.let { return it.second.copy(url = url) }
            generation
        }
        val uri = try { URI(url.substringBefore('?').substringBefore('#')) } catch (_: java.net.URISyntaxException) { null }
        val host = uri?.host?.lowercase()
        val path = uri?.rawPath.orEmpty()
        val query = url.substringBefore('#').substringAfter('?', "")
        var answer: JSONObject? = null
        val atOpen = canAttribute()
        val openedAt = clock.now()
        val idle = if (atOpen && install != null) reengagements.idle(openedAt) else null
        var short: String? = null
        if (install != null && uri?.scheme.equals("https", true) && host != null &&
            uri?.rawUserInfo == null && uri?.port == -1 && SHORT_PATH.matches(path) &&
            host in config.load().stringSet("linkHosts").map { it.lowercase() }) {
            val address = "https://$host$path"
            short = address
            val request = synchronized(this) {
                if (generation != epoch) null else scope.async {
                    api.resolveLink(
                        distinctId(), install.installId(), address, reengagements.openAge(openedAt, idle), atOpen,
                    )
                }.also { resolving = it }
            }
            answer = try {
                request?.await()
            } catch (_: VoidhashException) {
                null
            } catch (_: java.io.IOException) {
                null
            } catch (_: CancellationException) {
                currentCoroutineContext().ensureActive()
                null
            } finally {
                request?.cancel()
                synchronized(this) { resolving = null }
            }
        }
        val isAd = atOpen && short == null && adNetworkOf(parseReferrerQuery(query)) != null
        val rules = if (isAd && reengagements.isInstallSettled(openedAt)) {
            config.load().optJSONObject("reengagement")
        } else null
        synchronized(this) {
            val granted = atOpen && canAttribute() && generation == epoch
            val resolved = answer?.optJSONObject("link").takeIf { generation == epoch }
            val params = parseReferrerQuery(query).filterKeys {
                granted || (it !in TOUCH_PARAMS && !it.startsWith("utm_") && !it.startsWith("ad_") && !it.startsWith("vh_"))
            }
            val campaign = if (granted) campaignValues(params, resolved) else emptyMap()
            val reengagement = when {
                !granted -> null
                short == null -> reengagements.credit(campaign, openedAt, idle, rules)
                    ?.also { reengagements.keep(null, campaign, openedAt, idle) }
                else -> {
                    // The app already has its route. What the link earned is still to be recorded.
                    if (answer == null) reengagements.keep(short, null, openedAt, idle)
                    answer?.optJSONObject("reengagement")?.credit()
                }
            }
            val link = DeepLink(
                url, resolved?.optStringOrNull("deepLinkPath")?.let(::routePath) ?: if (resolved == null) path else "/", params,
                linkId = resolved?.optStringOrNull("id"), data = resolved?.optJSONObject("data")?.fields().orEmpty(),
                campaign = campaign.campaign(), reengagement = reengagement,
            )
            recent[key] = clock.elapsed() to link.copy(url = "")
            if (campaign.isNotEmpty()) {
                val touch = campaign + mapOf(
                    "touch_source" to "deep_link", "touch_kind" to "click",
                    "touch_at" to (resolved?.optStringOrNull("clickedAt") ?: formatIsoTimestamp(clock.now())),
                )
                analytics.touchEvent(touchEventProperties(touch))?.toRecord()?.let { record ->
                    val queued = cache.getArray(LINK_TOUCHES)?.value ?: JSONArray()
                    queued.put(record)
                    cache.set(LINK_TOUCHES, queued)
                    resumeTouches()
                }
            }
            recordOpening(link, host, campaign)
            publish(link)
            link
        }
    }

    @Synchronized
    fun resumeTouches() {
        if (delivery?.isActive == true || !canAttribute() || cache.getArray(LINK_TOUCHES) == null) return
        delivery = scope.launch {
            var attempts = 0
            while (true) {
                val event = synchronized(this@LinkTracker) {
                    val record = cache.getArray(LINK_TOUCHES)?.value?.optString(0)
                    if (record == null) {
                        delivery = null
                        return@launch
                    }
                    AnalyticsEvent.fromRecord(record)
                }
                install?.awaitStored()
                if (event != null && analytics.sendTouch(event) == MeasurementDelivery.RETRY) {
                    // One waiting for the identity token of someone who signed out lets the others by.
                    if (event.distinctId != distinctId() && analytics.identityTokens?.isAwaiting(event.distinctId) == true) {
                        synchronized(this@LinkTracker) {
                            ensureActive()
                            val queue = cache.getArray(LINK_TOUCHES)?.value ?: return@launch
                            queue.put(queue.remove(0))
                            cache.set(LINK_TOUCHES, queue)
                        }
                    }
                    clock.sleep(backoffDelayMs(++attempts))
                    continue
                }
                synchronized(this@LinkTracker) {
                    ensureActive()
                    val queue = cache.getArray(LINK_TOUCHES)?.value ?: return@launch
                    queue.remove(0)
                    if (queue.length() == 0) cache.delete(LINK_TOUCHES) else cache.set(LINK_TOUCHES, queue)
                    attempts = 0
                }
            }
        }
    }

    /**
     * The token is replayable by this install. Leave it pending if the claim cannot reach the server.
     * A token the server refuses for good must not keep the install itself from being reported.
     */
    suspend fun claim(sources: JSONObject, installId: String): JSONObject? {
        val play = sources.optJSONObject(TOUCH_SOURCE_PLAY) ?: return null
        val token = play.optStringOrNull("link_token")
        val link = token?.let {
            try {
                api.claimLink(distinctId(), installId, it)
            } catch (error: VoidhashException) {
                if (classifyFailure(error) != FailureClass.VERDICT) throw error
                null
            }
        }
        val path = link?.optStringOrNull("deepLinkPath")?.let(::routePath)
            ?: play.optStringOrNull("deep_link_path") ?: if (link != null) "/" else return null
        val values = campaignValues(play.fields().mapNotNull { (k, v) -> (v as? String)?.let { k to it } }.toMap(), link)
        if (link != null) {
            val source = sourceAnswer(values + mapOf("touch_source" to DEFERRED_LINK), true)
                .put("touched_at", link.optStringOrNull("clickedAt"))
                .put("link_id", link.optStringOrNull("id")).put("deep_link_path", path)
            sources.put(DEFERRED_LINK, source)
        }
        return JSONObject().put("path", path).put("campaign", JSONObject(values))
            .put("linkId", link?.optStringOrNull("id")).put("data", link?.optJSONObject("data"))
    }

    @Synchronized
    fun deferred(value: JSONObject) {
        if (!canAttribute()) return
        val fields = value.optJSONObject("campaign") ?: JSONObject()
        val campaign = fields.keys().asSequence().associateWith { fields.getString(it) }
        val link = DeepLink("", value.getString("path"), isDeferred = true, linkId = value.optStringOrNull("linkId"),
            data = value.optJSONObject("data")?.fields().orEmpty(), campaign = campaign.campaign())
        if (!value.optBoolean("recorded")) {
            recordOpening(link, null, campaign)
            install?.markDeferredRecorded()
        }
        publish(link)
    }

    private fun recordOpening(link: DeepLink, host: String?, campaign: Map<String, String>) {
        if (!canCapture()) return
        analytics.capture(DEEP_LINK_OPENED, buildMap {
            put("\$url_host", host)
            put("\$url_path", link.path)
            put("\$is_deferred", link.isDeferred)
            if (canAttribute()) link.linkId?.let { put("\$link_id", it) }
            campaign["ad_network"]?.let { put("\$ad_network", it) }
            campaign["ad_campaign_id"]?.let { put("\$ad_campaign_id", it) }
            for (key in UTM_PARAMS) campaign[key]?.let { put(key, it) }
        }, scope)
    }

    @Synchronized
    fun discardAnalytics() {
        cache.delete(PENDING_ROUTES)
        if (!cache.isWarm) return
        val queue = cache.getArray(LINK_TOUCHES)?.value ?: return
        for (index in 0 until queue.length()) {
            val event = AnalyticsEvent.fromRecord(queue.optString(index)) ?: continue
            queue.put(index, event.withoutAnalytics().toRecord())
        }
        cache.set(LINK_TOUCHES, queue)
    }

    @Synchronized
    fun withdraw() {
        if (!canCapture()) cache.delete(PENDING_ROUTES)
        generation++
        resolving?.cancel()
        delivery?.cancel()
        delivery = null
        recent.clear()
        val routes = waiting.filterNot { it.isDeferred }.map { link ->
            link.copy(params = emptyMap(), campaign = null, linkId = null, data = emptyMap(), reengagement = null)
        }
        waiting.clear()
        waiting.addAll(routes)
        cache.delete(LINK_TOUCHES)
        reengagements.withdraw()
        analytics.discardLinkCampaigns()
    }
}
