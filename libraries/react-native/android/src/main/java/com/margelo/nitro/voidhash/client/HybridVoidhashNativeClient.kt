@file:OptIn(VoidhashHostApi::class)

package com.margelo.nitro.voidhash

import android.app.Activity
import android.content.Context
import android.content.Intent
import androidx.annotation.Keep
import com.facebook.proguard.annotations.DoNotStrip
import com.facebook.react.bridge.BaseActivityEventListener
import com.margelo.nitro.NitroModules
import com.margelo.nitro.core.Promise
import com.voidhash.sdk.PlatformServices
import com.voidhash.sdk.VoidhashHostApi
import kotlinx.coroutines.CoroutineDispatcher
import kotlinx.coroutines.Dispatchers
import java.util.concurrent.Executor

/**
 * The React Native client: [SdkBackedNativeClient] in a React Native app, which Nitro constructs
 * for `VoidhashNativeClient`. The context and the current activity are React Native's, and the
 * callbacks are Nitro 0.37's Kotlin functions.
 */
@Keep
@DoNotStrip
class HybridVoidhashNativeClient internal constructor(
    contextProvider: () -> Context?,
    activityProvider: () -> Activity?,
    platform: PlatformServices,
    delivery: Executor,
    callDispatcher: CoroutineDispatcher = Dispatchers.Default,
) : SdkBackedNativeClient(
    sdkName = "react-native",
    hostName = "React Native",
    contextProvider = contextProvider,
    activityProvider = activityProvider,
    platform = platform,
    delivery = delivery,
    callDispatcher = callDispatcher,
) {
    constructor() : this(
        contextProvider = { NitroModules.applicationContext },
        activityProvider = { NitroModules.applicationContext?.currentActivity },
        platform = PlatformServices(),
        delivery = deliveryQueue("voidhash-react-native-client"),
    )

    /**
     * React Native keeps a new intent of its activity to itself: it neither calls the activity's
     * own listeners nor `setIntent`, so a notification tapped while the app runs is read here.
     */
    private val newIntents = object : BaseActivityEventListener() {
        override fun onNewIntent(intent: Intent) = this@HybridVoidhashNativeClient.onNewIntent(intent)
    }

    init {
        NitroModules.applicationContext?.addActivityEventListener(newIntents)
    }

    override fun dispose() {
        NitroModules.applicationContext?.removeActivityEventListener(newIntents)
        super.dispose()
    }

    override fun setEventListener(listener: (event: NativeClientEvent) -> Unit) {
        setListener(listener)
    }

    override fun setIdentityTokenCallbacks(
        getToken: (distinctId: String) -> Promise<Promise<String>>,
        onFailure: (distinctId: String, reason: String, message: String) -> Unit,
    ) {
        signRequestsWith({ distinctId -> getToken(distinctId).await().await() }, onFailure)
    }

    override fun presentFlow(
        location: String,
        presentation: NativeFlowPresentation,
        onAction: (name: String, argsJson: String) -> Promise<Promise<String>>,
    ): Promise<String> = presentFlowAnswering(location, presentation) { name, argsJson ->
        // Nitro 0.37 answers a JavaScript function that returns a promise with a promise of it.
        onAction(name, argsJson).await().await()
    }
}
