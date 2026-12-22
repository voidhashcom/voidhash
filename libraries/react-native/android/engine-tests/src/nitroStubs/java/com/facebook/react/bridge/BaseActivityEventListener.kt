package com.facebook.react.bridge

import android.content.Intent

/** JVM stand-in for React Native's activity listener, with what the hybrid overrides. */
open class BaseActivityEventListener {
    open fun onNewIntent(intent: Intent) = Unit
}
