package com.margelo.nitro.voidhash

import android.app.Activity
import android.content.Context
import androidx.lifecycle.Lifecycle
import androidx.lifecycle.LifecycleEventObserver
import com.margelo.nitroui.runtime.NitroActivity
import com.margelo.nitroui.runtime.NitroActivityInitializer
import java.lang.ref.WeakReference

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
