package com.margelo.nitro.voidhash

import android.app.Activity
import android.content.Context
import android.content.Intent
import androidx.lifecycle.Lifecycle
import androidx.lifecycle.LifecycleEventObserver
import androidx.lifecycle.ViewModelStore
import com.margelo.nitroui.runtime.NitroActivity
import com.margelo.nitroui.runtime.NitroActivityInitializer
import com.voidhash.sdk.push.VoidhashPush
import java.lang.ref.WeakReference
import java.util.WeakHashMap

/**
 * Where the NitroUI client finds the application context and the activity it presents purchases
 * and flows over: NitroUI has no React context to ask. NitroUI calls [onCreate] on the main thread
 * for each `NitroActivity` it creates, before JavaScript starts (`nitroUI.android.activityInitializer`
 * in `package.json`).
 *
 * A JavaScript runtime outlives the activity recreated around it, and an app can show more than one
 * activity, so the current activity is the one resumed last among those not finished or destroyed.
 * Activities are held weakly and forgotten once destroyed.
 */
object VoidhashNitroUIModule : NitroActivityInitializer {
    private val lock = Any()

    /** The activities created and not yet destroyed, the one resumed last at the end. Guarded by [lock]. */
    private val activities = ArrayList<WeakReference<Activity>>()

    // Main thread only. NitroActivity starts JavaScript after its first layout, often after
    // onResume. Read that activity's intent on subscription, and new intents as they arrive.
    private var openLink: ((String) -> Unit)? = null
    // The store survives activity recreation and JavaScript reload. Keep no intent or URL.
    private val observedLaunches = WeakHashMap<ViewModelStore, Boolean>()

    internal fun observeLinks(open: (String) -> Unit): () -> Unit {
        openLink = open
        (currentActivity as? NitroActivity)?.let(::launchLink)
        return { if (openLink === open) openLink = null }
    }

    private fun launchLink(activity: NitroActivity) {
        if (openLink == null || observedLaunches.put(activity.viewModelStore, true) != null) return
        activity.intent?.let(::incomingLink)
    }

    private fun incomingLink(intent: Intent) {
        if (openLink == null || intent.action != Intent.ACTION_VIEW ||
            intent.flags and Intent.FLAG_ACTIVITY_LAUNCHED_FROM_HISTORY != 0
        ) return
        intent.dataString?.let { openLink?.invoke(it) }
    }

    @Volatile
    internal var applicationContext: Context? = null
        private set

    /** The activity resumed last that is still usable, if any. */
    internal val currentActivity: Activity?
        get() = synchronized(lock) {
            activities.asReversed().firstNotNullOfOrNull { reference ->
                reference.get()?.takeUnless { it.isFinishing || it.isDestroyed }
            }
        }

    override fun onCreate(activity: NitroActivity) {
        applicationContext = activity.applicationContext
        moveToFront(activity)
        activity.addOnNewIntentListener(::incomingLink)
        // A tap can come before JavaScript has configured the client.
        activity.addOnNewIntentListener { VoidhashPush.onNewIntent(it) }
        launchLink(activity)
        activity.lifecycle.addObserver(
            LifecycleEventObserver { _, event ->
                when (event) {
                    Lifecycle.Event.ON_RESUME -> moveToFront(activity)
                    Lifecycle.Event.ON_DESTROY -> forget(activity)
                    else -> Unit
                }
            },
        )
    }

    private fun moveToFront(activity: Activity) {
        synchronized(lock) {
            activities.removeAll { it.get().let { held -> held == null || held === activity } }
            activities += WeakReference(activity)
        }
    }

    private fun forget(activity: Activity) {
        synchronized(lock) {
            activities.removeAll { it.get().let { held -> held == null || held === activity } }
        }
    }
}
