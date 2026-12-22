package com.voidhash.sdk.push

import android.content.Intent
import android.os.Bundle
import com.voidhash.sdk.analytics.PUSH_SEND_ID_DATA_KEY

/** A notification that arrived while the app was open, with what Firebase says about showing it. */
internal class ReceivedPush(val message: PushMessage, val extras: Bundle) {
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
        key == "from" || key == "message_type" || key == "collapse_key" || key == PUSH_SEND_ID_DATA_KEY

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

/** The Voidhash notification whose tap started an activity with [intent]. */
internal fun readOpenedPush(intent: Intent?): PushMessage? {
    // An activity brought back from the recents list keeps the intent that once started it.
    if (intent == null || intent.flags and Intent.FLAG_ACTIVITY_LAUNCHED_FROM_HISTORY != 0) return null
    return readPush(intent)?.let { (id, extras) -> extras.toMessage(id) }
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
