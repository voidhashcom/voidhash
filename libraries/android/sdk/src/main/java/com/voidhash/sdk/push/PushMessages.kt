package com.voidhash.sdk.push

import android.content.Intent
import android.os.Bundle
import com.voidhash.sdk.analytics.PUSH_SEND_ID_DATA_KEY
import org.json.JSONException
import org.json.JSONObject

/** Names this device's delivery of a push. */
private const val DELIVERY_ID_KEY = "voidhash_delivery_id"

/** The image and buttons, as JSON: FCM carries text only. */
private const val RICH_KEY = "voidhash_rich"

/** Whether the push is in the person's inbox too: "1". */
private const val INBOX_DATA_KEY = "voidhash_inbox"

/** Of a button, in the intent it starts the app with. */
internal const val ACTION_ID_KEY = "voidhash_action_id"
internal const val ACTION_URL_KEY = "voidhash_action_url"

/** The tag of the notification a button belongs to, which Android leaves open when it is pressed. */
internal const val TAG_KEY = "voidhash_tag"

/** Android shows no more of them. */
private const val MAX_BUTTONS = 3

/** A button under a notification; [url] is `null` when it leads where the notification does. */
internal class PushButton(val id: String, val title: String, val url: String?)

/** A notification that arrived, with what Firebase says about showing it. */
internal class ReceivedPush(val message: PushMessage, private val extras: Bundle) {
    val deliveryId: String? get() = extras.getString(DELIVERY_ID_KEY)
    val isInInbox: Boolean get() = extras.getString(INBOX_DATA_KEY) == "1"

    private val rich: JSONObject = try {
        JSONObject(extras.getString(RICH_KEY) ?: "{}")
    } catch (_: JSONException) {
        JSONObject()
    }

    val imageUrl: String? = rich.optString("imageUrl").ifEmpty { null } ?: field("image")

    /** Without the ones that can't be read, which never keep the rest from showing. */
    val buttons: List<PushButton> = rich.optJSONArray("actions").let { actions ->
        (0 until (actions?.length() ?: 0)).mapNotNull { index ->
            val action = actions?.optJSONObject(index) ?: return@mapNotNull null
            val id = action.optString("id")
            val title = action.optString("title")
            if (id.isEmpty() || title.isEmpty()) return@mapNotNull null
            PushButton(id, title, action.optString("url").ifEmpty { null })
        }.take(MAX_BUTTONS)
    }

    val tag: String get() = field("tag") ?: "voidhash:${message.id}"

    /** The notification's [name], under the prefix Firebase uses now or the one it used before. */
    fun field(name: String): String? = extras.notificationField(name)
}

private const val PREFIX = "gcm.n."
private const val OLD_PREFIX = "gcm.notification."

private fun Bundle.notificationField(name: String): String? =
    getString(PREFIX + name) ?: getString(OLD_PREFIX + name)

/**
 * The keys Firebase and Android add beside the custom data of a message; the rest is the
 * notification's own. As Firebase's `RemoteMessage.getData` leaves them out.
 */
private fun isReserved(key: String): Boolean =
    key.startsWith("google.") || key.startsWith("gcm.") || key.startsWith("com.google.firebase.") ||
        key == "from" || key == "message_type" || key == "collapse_key" || key.startsWith("voidhash_")

private fun Bundle.toMessage(id: String): PushMessage {
    // Extras another app put in the intent may be of any type; the custom data is text.
    val data = keySet().filterNot(::isReserved).mapNotNull { key ->
        @Suppress("DEPRECATION")
        (get(key) as? String)?.let { key to it }
    }.toMap()
    return PushMessage(
        id = id,
        title = notificationField("title"),
        body = notificationField("body"),
        url = data["url"]?.takeIf { it.isNotBlank() },
        data = data,
    )
}

/** A tap on a notification: the notification itself, or the button [actionId]. */
internal class PushTap(val message: PushMessage, extras: Bundle) {
    val actionId: String? = extras.getString(ACTION_ID_KEY)
    val url: String? = extras.getString(ACTION_URL_KEY) ?: message.url
    val tag: String? = extras.getString(TAG_KEY)
    val isInInbox: Boolean = extras.getString(INBOX_DATA_KEY) == "1"

    /** Only of a notification Android showed itself; the SDK reports its own as it shows them. */
    val deliveryId: String? = extras.getString(DELIVERY_ID_KEY)
}

/** The Voidhash notification whose tap started an activity with [intent]. */
internal fun readOpenedPush(intent: Intent?): PushTap? {
    // An activity brought back from the recents list keeps the intent that once started it.
    if (intent == null || intent.flags and Intent.FLAG_ACTIVITY_LAUNCHED_FROM_HISTORY != 0) return null
    return readPush(intent)?.let { (id, extras) -> PushTap(extras.toMessage(id), extras) }
}

/** The Voidhash notification Firebase delivered in [intent]; `null` for a message without one to show. */
internal fun readReceivedPush(intent: Intent?): ReceivedPush? {
    val (id, extras) = readPush(intent ?: return null) ?: return null
    if (extras.notificationField("e") != "1") return null
    return ReceivedPush(extras.toMessage(id), extras)
}

private fun readPush(intent: Intent): Pair<String, Bundle>? = try {
    val extras = intent.extras
    val id = extras?.getString(PUSH_SEND_ID_DATA_KEY)?.takeIf { it.isNotBlank() }
    if (extras == null || id == null) null else id to extras
} catch (_: RuntimeException) {
    // Extras can come from any app that starts the activity, and reading them unpacks them all.
    null
}
