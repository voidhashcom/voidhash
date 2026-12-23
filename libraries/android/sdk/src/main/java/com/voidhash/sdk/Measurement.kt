package com.voidhash.sdk

import com.voidhash.sdk.api.optStringOrNull
import org.json.JSONArray
import org.json.JSONObject

/**
 * The install's current credit. [status] is pending, attributed, organic or unavailable.
 * [reason] is "consent" when attribution is not allowed. Times are ISO 8601 UTC strings.
 * A local answer may lack names until the server has matched the install.
 */
data class InstallAttribution(
    val status: String,
    val source: String? = null,
    val adNetwork: String? = null,
    val campaignId: String? = null,
    val campaignName: String? = null,
    val adsetId: String? = null,
    val adsetName: String? = null,
    val adId: String? = null,
    val adName: String? = null,
    val kind: String? = null,
    val touchedAt: String? = null,
    val isReinstall: Boolean? = null,
    val deepLinkPath: String? = null,
    val data: Map<String, Any?> = emptyMap(),
    val reason: String? = null,
)

/** Campaign attached to a link with the end user's attribution consent. */
data class DeepLinkCampaign(
    val adNetwork: String?,
    val campaignId: String?,
    val adsetId: String?,
    val adId: String?,
)

/**
 * The link brought back someone who already had the app. What they buy until [creditedUntil], in
 * epoch milliseconds, is credited to it apart from their install, which keeps its own credit.
 * [campaign] is the campaign's name, else its id.
 */
data class DeepLinkReengagement(
    val campaign: String?,
    val creditedUntil: Long,
)

/**
 * A route opened directly or supplied after installation. [url] is empty for a deferred link or a path restored after a restart.
 * Only the app receives the original URL. [data] is the payload configured for a short link.
 * [reengagement] is set when the link brought the person back, with attribution consent.
 */
data class DeepLink(
    val url: String,
    val path: String,
    val params: Map<String, String> = emptyMap(),
    val isDeferred: Boolean = false,
    val linkId: String? = null,
    val data: Map<String, Any?> = emptyMap(),
    val campaign: DeepLinkCampaign? = null,
    val reengagement: DeepLinkReengagement? = null,
)

/**
 * Revenue from one ad impression. [revenueMicros] is in millionths of [currency] (ISO 4217).
 * [precision] is exact, estimated, publisher_defined or unknown.
 */
data class AdRevenue(
    val adNetwork: String,
    val revenueMicros: Long,
    val currency: String,
    val mediation: String? = null,
    val adUnitId: String? = null,
    val placement: String? = null,
    val format: String? = null,
    val impressionId: String? = null,
    val precision: String = "unknown",
)

internal fun JSONObject.fields(): Map<String, Any?> =
    keys().asSequence().associateWith { key -> decoded(opt(key)) }

private fun decoded(value: Any?): Any? = when (value) {
    JSONObject.NULL -> null
    is JSONObject -> value.fields()
    is JSONArray -> List(value.length()) { decoded(value.opt(it)) }
    else -> value
}

internal fun JSONObject.attributionResult() = InstallAttribution(
    status = optString("status", "pending"),
    source = optStringOrNull("source"),
    adNetwork = optStringOrNull("adNetwork"),
    campaignId = optStringOrNull("campaignId"),
    campaignName = optStringOrNull("campaignName"),
    adsetId = optStringOrNull("adsetId"),
    adsetName = optStringOrNull("adsetName"),
    adId = optStringOrNull("adId"),
    adName = optStringOrNull("adName"),
    kind = optStringOrNull("kind"),
    touchedAt = optStringOrNull("touchedAt"),
    isReinstall = opt("isReinstall") as? Boolean,
    deepLinkPath = optStringOrNull("deepLinkPath"),
    data = optJSONObject("data")?.fields().orEmpty(),
)
