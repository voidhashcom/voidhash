package com.voidhash.sdk.push

import android.app.Activity
import android.content.Intent
import android.os.Handler
import android.os.Looper
import com.voidhash.sdk.VoidhashClient
import java.lang.ref.WeakReference
import java.lang.reflect.Proxy
import java.util.WeakHashMap
import java.util.concurrent.atomic.AtomicBoolean

/** Taps an activity received before the SDK was configured, for the client configured next. */
internal object EarlyPushTaps {
    private val waiting = ArrayDeque<Intent>()

    @Synchronized
    fun add(intent: Intent) {
        // Nobody may ever configure the SDK in this process.
        if (waiting.size >= 10) waiting.removeFirst()
        waiting.addLast(intent)
    }

    @Synchronized
    fun take(): List<Intent> = waiting.toList().also { waiting.clear() }
}

/**
 * Finds tapped notifications in the intents the app's activities start with or receive, and knows
 * the activity open now.
 *
 * @param activityShown set once the process showed an activity: a tap before that started the app.
 *   Kept by the process, so it outlives a client configured again.
 */
internal class PushTaps(
    private val client: () -> VoidhashClient?,
    private val activityShown: AtomicBoolean,
) {
    private val read = WeakHashMap<Activity, WeakReference<Intent>>()

    @Volatile
    private var open = WeakReference<Activity>(null)

    val currentActivity: Activity? get() = open.get()?.takeUnless { it.isFinishing || it.isDestroyed }

    /**
     * Whether no activity was shown yet. Android restores the activity of an app it closed in the
     * background and only then hands it the tap, as a new intent and before it shows it.
     */
    val isLaunching: Boolean get() = !activityShown.get()

    /**
     * Reads what the SDK missed before it was configured: the taps handed to
     * [VoidhashPush.onNewIntent], and the intent of the activity already open.
     */
    fun configuredIn(activity: () -> Activity?) {
        Handler(Looper.getMainLooper()).post {
            EarlyPushTaps.take().forEach { client()?.push?.opened(it, launchedApp = isLaunching) }
            activity()?.let { observe(it) }
        }
    }

    /**
     * Reads the intent of an activity that was created or, once [shown], resumed, unless it was
     * read before.
     */
    fun observe(activity: Activity, restored: Boolean = false, shown: Boolean = true) {
        open = WeakReference(activity)
        val launched = isLaunching
        if (shown) activityShown.set(true)
        val intent = activity.intent
        if (!read.containsKey(activity)) {
            listenForNewIntents(activity) { client()?.push?.opened(it, launchedApp = isLaunching) }
        }
        val known = read.put(activity, WeakReference(intent))
        // A restored activity brings back the intent that once started it.
        if (restored || intent == null || known?.get() === intent) return
        client()?.push?.opened(intent, launchedApp = launched)
    }

    fun destroyed(activity: Activity) {
        read.remove(activity)
    }
}

/**
 * Hears of every new intent of an AndroidX [activity], through its `addOnNewIntentListener`. By
 * reflection, as the SDK depends on no AndroidX activity; the SDK's shrinking rules keep both names.
 * Without it — a plain activity, or an AndroidX one older than the listener — a new intent is read
 * once the activity passes it to `setIntent` or `handleIntent`.
 */
private fun listenForNewIntents(activity: Activity, onIntent: (Intent) -> Unit) {
    try {
        val consumer = Class.forName("androidx.core.util.Consumer", false, activity.javaClass.classLoader)
        val listener = Proxy.newProxyInstance(consumer.classLoader, arrayOf(consumer)) { proxy, method, arguments ->
            when (method.name) {
                "accept" -> (arguments?.firstOrNull() as? Intent)?.let(onIntent)
                "equals" -> proxy === arguments?.firstOrNull()
                "hashCode" -> System.identityHashCode(proxy)
                else -> "Voidhash new-intent listener"
            }
        }
        activity.javaClass.getMethod("addOnNewIntentListener", consumer).invoke(activity, listener)
    } catch (_: ReflectiveOperationException) {
    } catch (_: LinkageError) {
    }
}
