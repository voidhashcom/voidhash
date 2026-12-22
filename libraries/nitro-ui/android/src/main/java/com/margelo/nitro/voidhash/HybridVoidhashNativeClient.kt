@file:OptIn(VoidhashHostApi::class)

package com.margelo.nitro.voidhash

import androidx.annotation.Keep
import com.facebook.proguard.annotations.DoNotStrip
import com.margelo.nitro.core.Callback
import com.margelo.nitro.core.Promise
import com.margelo.nitro.core.callAndForget
import com.margelo.nitro.core.callAsync
import com.voidhash.sdk.PlatformServices
import com.voidhash.sdk.VoidhashHostApi
import kotlinx.coroutines.Dispatchers

/**
 * The NitroUI client: [SdkBackedNativeClient] in a NitroUI app, which Nitro constructs for
 * `VoidhashNativeClient` through [Companion.constructor]. The context and the current activity
 * come from [VoidhashNitroUIModule], and the callbacks are Nitro's `Callback`s.
 *
 * NitroUI runs JavaScript on the main thread: hybrid methods are called there, and a JavaScript
 * callback is posted there, in the order it was called. The listener is called with
 * `callAndForget` from the client's one delivery thread, which also settles its promises, so
 * events and settlements reach JavaScript in the order the client produced them.
 */
@Keep
@DoNotStrip
class HybridVoidhashNativeClient : SdkBackedNativeClient(
    sdkName = "nitro-ui",
    hostName = "NitroUI",
    contextProvider = { VoidhashNitroUIModule.applicationContext },
    activityProvider = { VoidhashNitroUIModule.currentActivity },
    platform = PlatformServices(),
    delivery = deliveryQueue("voidhash-nitro-ui-client"),
    callDispatcher = Dispatchers.Default,
    observeIncomingLinks = VoidhashNitroUIModule::observeLinks,
) {
    companion object : HybridVoidhashNativeClientSpec.Companion {
        override fun constructor(): HybridVoidhashNativeClient = HybridVoidhashNativeClient()
    }

    override fun setEventListener(listener: Callback<(event: NativeClientEvent) -> Unit>) {
        // Posted to the JavaScript thread; an error the listener throws goes to Nitro's handler.
        setListener { event -> listener.callAndForget(event) }
    }

    override fun setIdentityTokenCallbacks(
        getToken: Callback<(distinctId: String) -> Promise<String>>,
        onFailure: Callback<(distinctId: String, reason: String, message: String) -> Unit>,
    ) {
        signRequestsWith({ distinctId -> getToken.callAsync(distinctId).await().await() }) { distinctId, reason, message ->
            onFailure.callAndForget(distinctId, reason, message)
        }
    }

    override fun presentFlow(
        location: String,
        presentation: NativeFlowPresentation,
        onAction: Callback<(name: String, argsJson: String) -> Promise<String>>,
    ): Promise<String> = presentFlowAnswering(location, presentation) { name, argsJson ->
        // Runs the JavaScript function on its thread; its promise is the reply.
        onAction.callAsync(name, argsJson).await().await()
    }
}
