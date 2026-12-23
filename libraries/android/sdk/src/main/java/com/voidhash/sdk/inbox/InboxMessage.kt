package com.voidhash.sdk.inbox

import com.voidhash.sdk.analytics.parseReferrerTouchAt
import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.fields
import com.voidhash.sdk.network.formatIsoTimestamp
import org.json.JSONArray
import org.json.JSONObject

/**
 * A message in the person's inbox.
 *
 * @property id the id of the push notification it was saved with, if there was one.
 * @property title the title; empty when the message was written without one.
 * @property body the text; empty when the message was written without one.
 * @property url what opening it leads to: a web address or one of your app's. What the sender
 *   wrote, so open only what your app knows.
 * @property data your custom data, as you sent it.
 * @property actions its buttons, in the order they were written.
 * @property isRead whether the person read it, on any of their devices.
 * @property sentAt when it came into the inbox, in epoch milliseconds.
 * @property expiresAt when it leaves the inbox, in epoch milliseconds.
 */
data class InboxMessage(
    val id: String,
    val title: String,
    val body: String,
    val imageUrl: String?,
    val url: String?,
    val data: Map<String, Any?>,
    val actions: List<InboxAction>,
    val isRead: Boolean,
    val sentAt: Long,
    val expiresAt: Long,
)

/** A button of an [InboxMessage]; [url] is `null` when it leads where the message does. */
data class InboxAction(val id: String, val title: String, val url: String?)

/** Reads `{"messages": [...]}`; `null` when it is not such a list, or a message of it is unreadable. */
internal fun decodeInbox(json: JSONObject?): List<InboxMessage>? {
    val messages = json?.optJSONArray("messages") ?: return null
    return (0 until messages.length()).map { decodeMessage(messages.optJSONObject(it)) ?: return null }
}

private fun decodeMessage(json: JSONObject?): InboxMessage? {
    val actions = json?.optJSONArray("actions") ?: JSONArray()
    return InboxMessage(
        id = json?.optStringOrNull("id") ?: return null,
        title = json.optString("title"),
        body = json.optString("body"),
        imageUrl = json.optStringOrNull("imageUrl"),
        url = json.optStringOrNull("url"),
        data = json.optJSONObject("data")?.fields().orEmpty(),
        actions = (0 until actions.length()).mapNotNull(actions::optJSONObject)
            .map { InboxAction(it.optString("id"), it.optString("title"), it.optStringOrNull("url")) },
        isRead = json.opt("isRead") as? Boolean ?: return null,
        sentAt = parseReferrerTouchAt(json.optString("sentAt")) ?: return null,
        expiresAt = parseReferrerTouchAt(json.optString("expiresAt")) ?: return null,
    )
}

/** As the API writes a message. */
internal fun InboxMessage.toJson(): JSONObject = JSONObject()
    .put("id", id).put("title", title).put("body", body).put("imageUrl", imageUrl).put("url", url)
    .put("data", JSONObject.wrap(data))
    .put("actions", JSONArray(actions.map { JSONObject().put("id", it.id).put("title", it.title).put("url", it.url) }))
    .put("isRead", isRead).put("sentAt", formatIsoTimestamp(sentAt)).put("expiresAt", formatIsoTimestamp(expiresAt))
