package com.voidhash.sdk.push

import android.app.Activity
import android.content.Intent
import com.voidhash.sdk.Voidhash
import com.voidhash.sdk.VoidhashException
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.launch
import kotlinx.coroutines.withTimeoutOrNull
import java.util.concurrent.atomic.AtomicReference

/** Whether the end user lets the app show notifications. [value] is the name every SDK uses. */
enum class PushPermission(val value: String) {
    /** The app may show notifications. */
    GRANTED("granted"),

    /** The end user refused, or turned the app's notifications off in the settings. */
    DENIED("denied"),

    /** Nobody asked yet. Android 12 and earlier never answer this: notifications start allowed there. */
    NOT_DETERMINED("not_determined"),
}

/**
 * A push notification sent through Voidhash.
 *
 * @property id the id of the send, the same on every device it reached.
 * @property title the title, when Android tells it: not for a tap on a notification Android showed.
 * @property body the text, as [title].
 * @property url `url` of the notification's custom data, to open your screen for it.
 * @property data the notification's custom data. FCM carries every value as text, so a value that
 *   was not text when you sent it is JSON here.
 */
data class PushMessage(
    val id: String,
    val title: String? = null,
    val body: String? = null,
    val url: String? = null,
    val data: Map<String, String> = emptyMap(),
)

/**
 * A notification the end user tapped.
 *
 * @property message the notification.
 * @property actionId the id of the button pressed; `null` when the notification itself was tapped.
 * @property launchedApp whether the tap started the app, rather than returning to it.
 * @property url the URL of the button pressed, or of the notification when the button has none of
 *   its own. Like [data] it is what the sender wrote: open only what your app knows.
 */
data class PushOpened(
    val message: PushMessage,
    val actionId: String? = null,
    val launchedApp: Boolean = false,
    val url: String? = message.url,
) {
    val id: String get() = message.id
    val data: Map<String, String> get() = message.data
}

/** What becomes of a notification that arrives while the app is open. */
enum class PushPresentation { SHOW, HIDE }

/** Decides about a notification that arrives while the app is open. */
fun interface PushForegroundHandler {
    suspend fun onMessage(message: PushMessage): PushPresentation
}

/** How long a [PushForegroundHandler] may take before the notification is shown without it. */
internal const val FOREGROUND_ANSWER_MS = 2_000L

/** How long the settings may take to cover the app once asked to open, on a slow device too. */
private const val SETTINGS_OPEN_MS = 10_000L

/**
 * Push notifications in the app: the permission, what a tap opens, what shows while the app is open
 * and the app's own switch. From `Voidhash.shared?.push`.
 *
 * It concerns only notifications sent through Voidhash and leaves every other library's alone.
 */
class VoidhashPush internal constructor(
    private val enabled: Boolean,
    private val closed: () -> Boolean,
    private val device: PushDevice?,
    private val foreground: StateFlow<Boolean>,
    private val opens: PushOpens,
    private val choice: PushChoice,
    private val deliveries: PushDeliveries?,
    private val mayReport: () -> Boolean,
    private val scope: CoroutineScope,
    private val awaitStorage: suspend () -> Unit,
    private val persist: suspend () -> Unit,
    private val onWarning: (String) -> Unit,
    /** A push that is in the person's inbox too arrived or was tapped. */
    private val onInboxPush: () -> Unit = {},
) {
    private val handler = AtomicReference<PushForegroundHandler?>(null)
    private var reporting: Job? = null

    /**
     * Whether the app may show notifications. A refusal can be told from a question nobody asked
     * only while an activity of the app is open; without one this answers what the SDK saw last.
     */
    suspend fun getPermission(): PushPermission =
        device?.permission() ?: choice.lastPermission ?: PushPermission.NOT_DETERMINED

    /**
     * Asks the end user to allow notifications, above [activity], and answers what they chose.
     *
     * Android 13 and later show the system's prompt, for which your app declares
     * `android.permission.POST_NOTIFICATIONS`; it stops showing it once the end user refused twice.
     * Earlier versions have no prompt. With [openSettingsIfDenied], where no prompt can appear any
     * more the app's notification settings open instead, and the answer comes when the end user is
     * back.
     */
    suspend fun requestPermission(activity: Activity, openSettingsIfDenied: Boolean = false): PushPermission {
        val device = device
        if (!enabled || device == null) return getPermission()
        val answer = device.request(activity)
        var permission = answer.permission
        if (permission != PushPermission.GRANTED && openSettingsIfDenied && !answer.prompted &&
            device.openSettings(activity)
        ) {
            // Settings beside the app, as in split screen, leave it open: answer without waiting.
            if (withTimeoutOrNull(SETTINGS_OPEN_MS) { foreground.first { !it } } != null) foreground.first { it }
            permission = device.permission() ?: permission
        }
        if (cacheReady()) choice.permission(permission)
        return permission
    }

    /**
     * Decides whether a notification that arrives while the app is open is shown. Without a
     * handler, or when it takes longer than two seconds or throws, the notification is shown.
     *
     * Android gives a notification that arrives while the app is open to the app instead of
     * showing it. The SDK gets it from `VoidhashPushReceiver` in your manifest, or from
     * [handleMessage] in your own messaging service.
     */
    fun setForegroundHandler(handler: PushForegroundHandler?) {
        this.handler.set(handler)
    }

    /** Keeps the handler set on a client configured before the device was unlocked. */
    internal fun takeHandlerOf(other: VoidhashPush) {
        handler.compareAndSet(null, other.handler.get())
    }

    /**
     * The notifications the end user tapped. The first collector also gets the ones tapped before
     * it, so the tap that started the app reaches it however late it collects. Each tap is given
     * once, and its `$push_opened` is recorded for you.
     */
    val opened: Flow<PushOpened> get() = opens.opened

    /**
     * The app's own switch for push notifications on this device. While it is off Voidhash sends
     * this device nothing. It stays off through a new token, a restart and another end user
     * signing in, until you turn it on. Retried until Voidhash knows it.
     */
    suspend fun setEnabled(enabled: Boolean) {
        if (!this.enabled) return
        awaitStorage()
        choice.enabled(enabled)
        persist()
    }

    /** The switch [setEnabled] sets; `true` until it is turned off. */
    suspend fun isEnabled(): Boolean {
        if (!enabled) return true
        awaitStorage()
        return choice.isEnabled
    }

    /**
     * Android has no way to set the number on an app's icon: launchers count the notifications
     * shown. Answers `false`; it exists so that code shared with iOS needs no branch.
     */
    @Suppress("UNUSED_PARAMETER")
    fun setBadgeCount(count: Int): Boolean = false

    /**
     * Reads a tapped notification from an intent your activity received, and answers whether it was
     * one of Voidhash's. The SDK reads the intents of your activities itself; call this from
     * `onNewIntent` only in an activity that is not a `ComponentActivity` and does not call
     * `setIntent`.
     */
    fun handleIntent(intent: Intent?): Boolean = opened(intent, launchedApp = device?.isLaunching == true)

    /**
     * Handles a notification your own `FirebaseMessagingService` received, and answers whether it
     * was one of Voidhash's: then the SDK shows or hides it, and your service has nothing to do.
     *
     * ```kotlin
     * override fun onMessageReceived(message: RemoteMessage) {
     *     if (Voidhash.shared?.push?.handleMessage(message.toIntent()) == true) return
     *     // Other notifications.
     * }
     * ```
     */
    fun handleMessage(message: Intent?): Boolean {
        val received = received(message) ?: return false
        if (device?.showsNotifications == true) reportArrival(received.deliveryId)
        scope.launch { present(received) }
        return true
    }

    /** The Voidhash notification [intent] carries for this app to show, if it has one. */
    internal fun received(intent: Intent?): ReceivedPush? {
        if (!enabled || closed() || device == null) return null
        return readReceivedPush(intent)?.also { if (it.isInInbox) onInboxPush() }
    }

    internal suspend fun present(push: ReceivedPush) {
        if (choice.isKnownOff) return
        val handler = handler.get()
        val presentation = if (handler == null) {
            PushPresentation.SHOW
        } else {
            withTimeoutOrNull(FOREGROUND_ANSWER_MS) { quietly { handler.onMessage(push.message) } }
                ?: PushPresentation.SHOW
        }
        if (presentation == PushPresentation.SHOW) device?.show(push)
    }

    internal fun opened(intent: Intent?, launchedApp: Boolean): Boolean {
        if (!enabled || closed()) return false
        val tap = readOpenedPush(intent) ?: return false
        // Android closes a notification that was tapped, but not one whose button was pressed.
        if (tap.actionId != null) tap.tag?.let { device?.dismiss(it) }
        reportArrival(tap.deliveryId)
        if (tap.isInInbox) onInboxPush()
        opens.opened(PushOpened(tap.message, tap.actionId, launchedApp, tap.url))
        return true
    }

    private fun reportArrival(deliveryId: String?) {
        if (deliveries == null || deliveryId == null) return
        val time = System.currentTimeMillis()
        scope.launch {
            quietly {
                // The consent stored on the device is known only now.
                awaitStorage()
                deliveries.follow(mayReport())
                deliveries.arrived(deliveryId, time)
                deliveries.report()
            }
        }
    }

    /** The end user's consent to analytics changed. */
    internal fun onConsent() {
        if (!enabled || closed() || deliveries == null) return
        scope.launch {
            quietly {
                awaitStorage()
                deliveries.follow(mayReport())
            }
        }
    }

    /** Tells Voidhash a permission changed in the system's settings, which nothing announces. */
    internal fun onForeground() {
        if (!enabled || device == null) return
        synchronized(this) {
            if (reporting?.isActive == true) return
            reporting = scope.launch {
                quietly {
                    awaitStorage()
                    device.permission()?.let { choice.permission(it) }
                }
                quietly {
                    awaitStorage()
                    deliveries?.follow(mayReport())
                    deliveries?.report()
                }
            }
        }
    }

    /** Tells Voidhash the permission after a flow above [activity] asked for it. */
    internal fun onFlowAsked(activity: Activity) {
        if (!enabled || device == null) return
        scope.launch {
            quietly {
                awaitStorage()
                device.permission(activity)?.let { choice.permission(it) }
            }
        }
    }

    private suspend fun cacheReady(): Boolean = try {
        awaitStorage()
        true
    } catch (_: VoidhashException) {
        // The client was shut down meanwhile; the end user's answer still stands.
        false
    }

    /** Runs the app's or the platform's code, a failure of which must not end the caller. */
    private suspend fun <T> quietly(run: suspend () -> T): T? = try {
        run()
    } catch (error: CancellationException) {
        throw error
    } catch (error: Exception) {
        onWarning("Push notifications: ${error.message ?: error.javaClass.simpleName}")
        null
    }

    companion object {
        /**
         * Keeps a tapped notification your activity received before the SDK was configured, for
         * the client you configure next; with a client already there it is as [handleIntent].
         *
         * Only for an app that configures the SDK after its activity started, as a React Native
         * app does from JavaScript. When Android closed such an app in the background, a tap
         * reaches its activity first, and nothing else keeps it. Call it from `onNewIntent`.
         * Other intents are ignored.
         */
        @JvmStatic
        fun onNewIntent(intent: Intent?) {
            val client = Voidhash.shared
            if (client != null) {
                client.push.handleIntent(intent)
            } else if (intent != null && readOpenedPush(intent) != null) {
                EarlyPushTaps.add(intent)
            }
        }
    }
}
