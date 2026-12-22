package com.facebook.react.bridge

import android.app.Activity
import android.content.Context
import android.content.ContextWrapper
import android.content.Intent

/** JVM stand-in for React Native's application context. */
open class ReactApplicationContext(base: Context) : ContextWrapper(base) {
    open val currentActivity: Activity? get() = null

    private val listeners = mutableSetOf<BaseActivityEventListener>()

    fun addActivityEventListener(listener: BaseActivityEventListener) {
        listeners += listener
    }

    fun removeActivityEventListener(listener: BaseActivityEventListener) {
        listeners -= listener
    }

    /** What React Native does when its activity receives [intent]. */
    fun onNewIntent(intent: Intent) = listeners.toList().forEach { it.onNewIntent(intent) }
}
