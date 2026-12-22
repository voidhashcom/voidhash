package com.voidhash.sdk.push

import android.app.Activity
import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import com.voidhash.sdk.Voidhash
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.launch

/**
 * Shows notifications sent through Voidhash while the app is open, which Android otherwise leaves
 * to the app. Declare it in your manifest to use it; the SDK does not add it by itself:
 *
 * ```xml
 * <receiver
 *     android:name="com.voidhash.sdk.push.VoidhashPushReceiver"
 *     android:exported="true"
 *     android:permission="com.google.android.c2dm.permission.SEND">
 *     <intent-filter android:priority="999">
 *         <action android:name="com.google.android.c2dm.intent.RECEIVE" />
 *     </intent-filter>
 * </receiver>
 * ```
 *
 * Play services hands a message to the app's receivers one after the other. This one runs before
 * Firebase's and takes only a Voidhash notification that arrives while the app is open; your
 * `FirebaseMessagingService` does not hear of that one. Everything else, and every message while
 * the app is in the background, goes on to Firebase as if this receiver were not there.
 */
class VoidhashPushReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent) {
        val client = Voidhash.shared ?: return
        if (!client.isAppInForeground) return
        val received = client.push.received(intent) ?: return
        if (isOrderedBroadcast) {
            // As Firebase's receiver answers Play services for a message it took.
            resultCode = Activity.RESULT_OK
            abortBroadcast()
        }
        val pending = goAsync()
        CoroutineScope(Dispatchers.Default).launch {
            try {
                client.push.present(received)
            } finally {
                pending.finish()
            }
        }
    }
}
