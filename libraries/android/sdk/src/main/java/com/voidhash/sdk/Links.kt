package com.voidhash.sdk

import com.voidhash.sdk.api.optStringOrNull
import org.json.JSONObject

/**
 * The card messengers and social apps show for a link.
 *
 * @property title up to 255 characters.
 * @property description up to 1000 characters.
 * @property imageUrl address of a picture, beginning with `https://` or `http://`.
 */
data class LinkPreview(
    val title: String,
    val description: String? = null,
    val imageUrl: String? = null,
)

/**
 * A short link of the person using the app.
 *
 * @property url the address to share.
 */
data class VoidhashLink(
    val id: String,
    val url: String,
)

/** Why [VoidhashClient.createLink] made no link. */
enum class LinkFailureReason {
    /**
     * The app has no store connected and no web address for links created in the app, so the link
     * would lead nowhere.
     */
    NO_DESTINATION,

    /** Your team archived the link this person has for the same content. */
    ARCHIVED,

    /** Too many new links at once. Try again later. */
    RATE_LIMITED,

    /** Voidhash could not be reached. Try again when the device is back online. */
    OFFLINE,
}

/**
 * [VoidhashClient.createLink] made no link.
 *
 * @property reason what to do about it; `null` when Voidhash could not answer, which another
 *   attempt later may change.
 */
class VoidhashLinkException(
    description: String,
    cause: Throwable? = null,
    val reason: LinkFailureReason? = null,
) : VoidhashException(if (reason == null) "LINK_FAILED" else "LINK_${reason.name}", description, cause)

/** The body that asks for a link. Voidhash checks it, so every SDK refuses the same content. */
internal fun linkRequest(
    path: String,
    data: Map<String, String>,
    campaign: String?,
    channel: String?,
    preview: LinkPreview?,
): JSONObject = JSONObject()
    .put("path", path)
    .put("data", if (data.isEmpty()) null else JSONObject(data))
    .put("campaign", campaign)
    .put("channel", channel)
    .put(
        "preview",
        preview?.let {
            JSONObject().put("title", it.title).put("description", it.description).put("imageUrl", it.imageUrl)
        },
    )

/** What a failed request for a link tells the app. */
internal fun linkFailure(error: VoidhashException): VoidhashException {
    val answer = error as? VoidhashApiException
    val reason = when {
        answer?.tag != null && answer.status == 400 ->
            return VoidhashException("INVALID_ARGUMENT", answer.description, error)
        answer?.tag == "Api/SdkLinkDestinationMissingError" -> LinkFailureReason.NO_DESTINATION
        answer?.tag == "Api/SdkLinkArchivedError" -> LinkFailureReason.ARCHIVED
        answer?.status == 429 -> LinkFailureReason.RATE_LIMITED
        error is VoidhashNetworkException -> LinkFailureReason.OFFLINE
        else -> null
    }
    return VoidhashLinkException(error.description, error, reason)
}

internal fun linkOf(json: JSONObject?): VoidhashLink? {
    val id = json?.optStringOrNull("id") ?: return null
    return json.optStringOrNull("url")?.let { VoidhashLink(id, it) }
}
