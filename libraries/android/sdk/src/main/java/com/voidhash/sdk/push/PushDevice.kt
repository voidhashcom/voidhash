package com.voidhash.sdk.push

import android.Manifest
import android.app.Activity
import android.app.Notification
import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.ActivityNotFoundException
import android.content.Context
import android.content.Intent
import android.content.pm.PackageManager
import android.content.res.Resources
import android.graphics.Color
import android.graphics.drawable.AdaptiveIconDrawable
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.SystemClock
import android.provider.Settings
import com.voidhash.sdk.FlowPermissionResult
import com.voidhash.sdk.FlowPermissionStatus
import com.voidhash.sdk.analytics.PUSH_SEND_ID_DATA_KEY
import com.voidhash.sdk.flows.NotificationPermission

/** What the end user chose, and whether the system could still ask them. */
internal class PermissionAnswer(val permission: PushPermission, val prompted: Boolean)

/** What push notifications need of the device. */
internal interface PushDevice {
    /** Whether the app is starting and has shown nothing yet. */
    val isLaunching: Boolean

    /**
     * The permission now, read above [activity] or else the open one; `null` when only an activity
     * could tell a refusal from no question.
     */
    suspend fun permission(activity: Activity? = null): PushPermission?

    suspend fun request(activity: Activity): PermissionAnswer

    /** Opens the app's notification settings, and answers whether they could be opened. */
    fun openSettings(activity: Activity): Boolean

    fun show(push: ReceivedPush)
}

/** Where Firebase puts a notification that names no channel. Used too, so an app has one of them. */
private const val FALLBACK_CHANNEL = "fcm_fallback_notification_channel"
private const val META_CHANNEL = "com.google.firebase.messaging.default_notification_channel_id"
private const val META_ICON = "com.google.firebase.messaging.default_notification_icon"
private const val META_COLOR = "com.google.firebase.messaging.default_notification_color"

/**
 * Android answers a request it shows no prompt for faster than anyone could answer one. A slow
 * device may not: this decides only for an end user the SDK never saw refuse.
 */
private const val NO_PROMPT_MS = 1_000L

private const val MEMORY = "com.voidhash.sdk.push"
private const val REFUSED = "refused"

/** The device the app runs on, for the Android API level [sdk] (`Build.VERSION.SDK_INT`). */
internal class AndroidPushDevice(
    private val context: Context,
    private val currentActivity: () -> Activity?,
    onWarning: (String) -> Unit,
    private val sdk: Int = Build.VERSION.SDK_INT,
    private val elapsed: () -> Long = SystemClock::elapsedRealtime,
    private val launching: () -> Boolean = { false },
) : PushDevice {
    constructor(context: Context, taps: PushTaps, onWarning: (String) -> Unit) :
        this(context, taps::currentActivity, onWarning, launching = taps::isLaunching)

    override val isLaunching: Boolean get() = launching()

    private val system = NotificationPermission(
        onWarning = {
            onWarning(
                "The app asked to show notifications, but does not declare " +
                    "${Manifest.permission.POST_NOTIFICATIONS} in its manifest",
            )
        },
        sdk = sdk,
    )
    private val notifications: NotificationManager?
        get() = context.getSystemService(Context.NOTIFICATION_SERVICE) as? NotificationManager

    override suspend fun permission(activity: Activity?): PushPermission? {
        if (sdk < Build.VERSION_CODES.TIRAMISU) {
            // Before Android 7 notifications cannot be turned off per app through a public API.
            val allowed = sdk < Build.VERSION_CODES.N || notifications?.areNotificationsEnabled() != false
            return if (allowed) PushPermission.GRANTED else PushPermission.DENIED
        }
        if (isGranted()) return PushPermission.GRANTED
        return (activity ?: currentActivity())?.let { refusal(it) }
    }

    private fun isGranted(): Boolean =
        context.checkSelfPermission(Manifest.permission.POST_NOTIFICATIONS) == PackageManager.PERMISSION_GRANTED

    private suspend fun refusal(activity: Activity): PushPermission {
        refusedOnce(activity)
        return when (system.status(activity)) {
            FlowPermissionStatus.GRANTED -> PushPermission.GRANTED
            FlowPermissionStatus.NOT_DETERMINED -> PushPermission.NOT_DETERMINED
            else -> PushPermission.DENIED
        }
    }

    /**
     * Whether the end user refused once and Android would still ask again, which it wants
     * explained then. Remembered, as after the second refusal nothing tells it.
     */
    private fun refusedOnce(activity: Activity): Boolean {
        val refused = activity.shouldShowRequestPermissionRationale(Manifest.permission.POST_NOTIFICATIONS)
        if (refused) memory.edit().putBoolean(REFUSED, true).apply()
        return refused
    }

    private val memory get() = context.getSharedPreferences(MEMORY, Context.MODE_PRIVATE)

    override suspend fun request(activity: Activity): PermissionAnswer {
        if (sdk < Build.VERSION_CODES.TIRAMISU) {
            return PermissionAnswer(permission() ?: PushPermission.DENIED, prompted = false)
        }
        if (isGranted()) return PermissionAnswer(PushPermission.GRANTED, prompted = false)
        // Android never says whether it showed the prompt. After a second refusal it stops, and the
        // request is denied at once with no reason to explain it either before or after.
        val explainedBefore = refusedOnce(activity)
        val refusedBefore = memory.getBoolean(REFUSED, false)
        val askedAt = elapsed()
        return when (system.request(activity)) {
            FlowPermissionResult.GRANTED -> PermissionAnswer(PushPermission.GRANTED, prompted = true)
            // Undeclared in the manifest, which the warning says: the settings could not allow it.
            FlowPermissionResult.UNAVAILABLE -> PermissionAnswer(PushPermission.DENIED, prompted = true)
            else -> PermissionAnswer(
                PushPermission.DENIED,
                prompted = explainedBefore || refusedOnce(activity) ||
                    (!refusedBefore && elapsed() - askedAt >= NO_PROMPT_MS),
            )
        }
    }

    override fun openSettings(activity: Activity): Boolean {
        val details = Intent(Settings.ACTION_APPLICATION_DETAILS_SETTINGS, Uri.fromParts("package", context.packageName, null))
        val screens = if (sdk >= Build.VERSION_CODES.O) {
            val own = Intent(Settings.ACTION_APP_NOTIFICATION_SETTINGS)
                .putExtra(Settings.EXTRA_APP_PACKAGE, context.packageName)
            listOf(own, details)
        } else {
            listOf(details)
        }
        return screens.any { screen ->
            try {
                activity.startActivity(screen)
                true
            } catch (_: ActivityNotFoundException) {
                false
            }
        }
    }

    override fun show(push: ReceivedPush) {
        val manager = notifications ?: return
        val message = push.message
        // Nothing to show, and Android 13 drops what the end user did not allow by itself.
        if (message.title.isNullOrEmpty() && message.body.isNullOrEmpty()) return
        val meta = metaData()
        val builder = if (sdk >= Build.VERSION_CODES.O) {
            Notification.Builder(context, channel(manager, push, meta))
        } else {
            @Suppress("DEPRECATION")
            Notification.Builder(context).setDefaults(Notification.DEFAULT_ALL)
        }
        builder
            .setSmallIcon(icon(push, meta))
            .setContentTitle(message.title)
            .setContentText(message.body)
            .setStyle(Notification.BigTextStyle().bigText(message.body))
            .setAutoCancel(true)
            .setShowWhen(true)
            .setContentIntent(contentIntent(push))
        color(push, meta)?.let(builder::setColor)
        manager.notify(push.field("tag") ?: "voidhash:${message.id}", 0, builder.build())
    }

    /** What a notification Android shows itself starts: the app, with the notification's data. */
    private fun contentIntent(push: ReceivedPush): PendingIntent? {
        val action = push.field("click_action")
        val intent = if (action != null) {
            Intent(action).setPackage(context.packageName)
        } else {
            context.packageManager.getLaunchIntentForPackage(context.packageName) ?: return null
        }
        intent.addFlags(Intent.FLAG_ACTIVITY_CLEAR_TOP)
        val data = Bundle()
        push.message.data.forEach { (key, value) -> data.putString(key, value) }
        data.putString(PUSH_SEND_ID_DATA_KEY, push.message.id)
        intent.putExtras(data)
        return PendingIntent.getActivity(
            context,
            push.message.id.hashCode(),
            intent,
            PendingIntent.FLAG_ONE_SHOT or PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE,
        )
    }

    private fun channel(manager: NotificationManager, push: ReceivedPush, meta: Bundle): String {
        if (sdk < Build.VERSION_CODES.O) return ""
        listOfNotNull(push.field("android_channel_id"), meta.getString(META_CHANNEL))
            .firstOrNull { manager.getNotificationChannel(it) != null }
            ?.let { return it }
        if (manager.getNotificationChannel(FALLBACK_CHANNEL) == null) {
            val resources = context.resources
            val label = resources.getIdentifier("${FALLBACK_CHANNEL}_label", "string", context.packageName)
            val name = if (label != 0) resources.getString(label) else "Miscellaneous"
            manager.createNotificationChannel(
                NotificationChannel(FALLBACK_CHANNEL, name, NotificationManager.IMPORTANCE_DEFAULT),
            )
        }
        return FALLBACK_CHANNEL
    }

    private fun icon(push: ReceivedPush, meta: Bundle): Int {
        val resources = context.resources
        val named = push.field("icon")?.let { name ->
            resources.getIdentifier(name, "drawable", context.packageName).takeIf { it != 0 }
                ?: resources.getIdentifier(name, "mipmap", context.packageName)
        }
        return listOfNotNull(named, meta.getInt(META_ICON), context.applicationInfo.icon)
            .firstOrNull { it != 0 && isDrawable(it) }
            ?: android.R.drawable.sym_def_app_icon
    }

    /** Android 8.0 crashes its system UI on an adaptive icon in the status bar; 8.1 fixed it. */
    private fun isDrawable(icon: Int): Boolean {
        if (sdk != Build.VERSION_CODES.O) return true
        return try {
            context.getDrawable(icon) !is AdaptiveIconDrawable
        } catch (_: Resources.NotFoundException) {
            false
        }
    }

    private fun color(push: ReceivedPush, meta: Bundle): Int? {
        val named = try {
            push.field("color")?.let(Color::parseColor)
        } catch (_: IllegalArgumentException) {
            null
        }
        return named ?: meta.getInt(META_COLOR).takeIf { it != 0 }?.let { color ->
            context.getColor(color)
        }
    }

    private fun metaData(): Bundle = try {
        context.packageManager.getApplicationInfo(context.packageName, PackageManager.GET_META_DATA).metaData ?: Bundle()
    } catch (_: PackageManager.NameNotFoundException) {
        Bundle()
    }
}
