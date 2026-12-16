package com.voidhash.sdk.analytics

import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.network.formatIsoTimestamp
import org.json.JSONObject

internal const val DEFERRED_LINK = "deferred_link"
internal const val APP_INSTALL = "\$app_install"
internal const val APP_INSTALL_UPDATE = "\$app_install_update"

internal fun sourceAnswer(touch: Map<String, String>?, supported: Boolean): JSONObject =
    JSONObject().apply {
        put("status", if (supported) "answered" else "unsupported")
        if (touch == null) return@apply
        for ((key, value) in touch) {
            when (key) {
                "touch_source" -> Unit
                "touch_kind" -> put("kind", value)
                "touch_at" -> put("touched_at", value)
                else -> if ("://" !in value) put(key, value)
            }
        }
        if (touch["touch_source"] == TOUCH_SOURCE_META) {
            touch["touch_kind"]?.let { put("is_click_through", it == "click") }
        } else {
            put("kind", "click")
        }
    }

internal fun PlayReferrerDetails.answer(openedAt: Long): JSONObject {
    val params = parseReferrerQuery(installReferrer.orEmpty())
    val touch = playReferrerTouch(this, openedAt, params)
    return sourceAnswer(touch, true).apply {
        fun timestamp(seconds: Long) = seconds.takeIf { it > 0 }?.let { formatIsoTimestamp(it * 1000) }
        put("click_at", timestamp(clickTimestampSeconds))
        put("click_server_at", timestamp(clickTimestampServerSeconds))
        put("install_begin_at", timestamp(installBeginSeconds))
        put("install_begin_server_at", timestamp(installBeginServerSeconds))
        put("install_version", installVersion)
        put("is_instant", instant)
        put("link_token", params["vh_click"]?.takeIf { it.length <= 128 && "://" !in it })
        put("deep_link_path", params["vh_path"]?.let(::routePath))
    }
}

internal fun routePath(value: String): String? =
    value.substringBefore('?').substringBefore('#').takeIf {
        it.startsWith("/") && !it.startsWith("//") && '\\' !in it && it.length <= 2048
    }

/**
 * A counted link displaces Play's report: Play carried the link's token, so both are one tap, which
 * Play dates when the store opens. A counted native Meta touch displaces only Play's report of Meta.
 */
internal fun creditInstall(sources: JSONObject, openedAt: Long): JSONObject {
    data class Candidate(val source: String, val values: JSONObject, val clicked: Boolean, val time: Long)
    val candidates = listOf(TOUCH_SOURCE_PLAY, TOUCH_SOURCE_META, DEFERRED_LINK).mapNotNull { name ->
        val source = sources.optJSONObject(name) ?: return@mapNotNull null
        val network = source.optStringOrNull("ad_network") ?: return@mapNotNull null
        if (source.optString("status") != "answered" || network.isBlank() || network.length > 32) return@mapNotNull null
        val time = parseReferrerTouchAt(source.optString("touched_at")) ?: return@mapNotNull null
        val click = source.optString("kind") != "view"
        val window = if (click) 30L else 1L
        if (openedAt - time !in 0..window * 86_400_000L) return@mapNotNull null
        Candidate(name, source, click, time)
    }
    val hasLink = candidates.any { it.source == DEFERRED_LINK }
    val hasMeta = candidates.any { it.source == TOUCH_SOURCE_META }
    val winner = candidates.filterNot {
        it.source == TOUCH_SOURCE_PLAY && (hasLink || hasMeta && it.values.optString("ad_network") == "meta")
    }.maxWithOrNull(compareBy({ it.clicked }, { it.time }))
    val play = sources.optJSONObject(TOUCH_SOURCE_PLAY)
    val path = sources.optJSONObject(DEFERRED_LINK)?.optStringOrNull("deep_link_path") ?: play?.optStringOrNull("deep_link_path")
    return JSONObject().apply {
        put("deepLinkPath", path)
        if (winner == null) {
            put("status", if (play?.optString("status") == "answered") "organic" else "unavailable")
        } else {
            put("status", "attributed")
            put("source", winner.source)
            put("adNetwork", winner.values.opt("ad_network"))
            put("campaignId", winner.values.opt("ad_campaign_id"))
            // Meta's own referrer names the app that showed the ad there, such as `fb4a`.
            val fromMetaApp = winner.values.optString("utm_source") in setOf("apps.facebook.com", "apps.instagram.com")
            if (!fromMetaApp) put("campaignName", winner.values.opt("utm_campaign"))
            put("adsetId", winner.values.opt("ad_adset_id"))
            put("adId", winner.values.opt("ad_id"))
            put("kind", if (winner.clicked) "click" else "view")
            put("touchedAt", winner.values.opt("touched_at"))
        }
    }
}

internal fun creditedTouch(source: String, answer: JSONObject): Map<String, String> = buildMap {
    for (key in TOUCH_KEYS) answer.optStringOrNull(key)?.let { put(key, it) }
    put("touch_source", source)
    put("touch_at", answer.getString("touched_at"))
    // Play's historical $set wire format leaves the implicit click kind empty.
    if (source != TOUCH_SOURCE_PLAY) answer.optStringOrNull("kind")?.let { put("touch_kind", it) }
}

internal fun AnalyticsEvent.withoutAnalytics(): AnalyticsEvent = copy(
    sessionId = "",
    properties = properties.filterKeys { it in TOUCH_EVENT_PROPERTIES || it == "\$install" },
)
