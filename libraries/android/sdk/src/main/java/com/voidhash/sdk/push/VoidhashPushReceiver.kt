package com.voidhash.sdk.push

import android.app.Activity
import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.os.Build
import android.os.Process
import android.os.SystemClock
import com.voidhash.sdk.Voidhash
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.CoroutineStart
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.SupervisorJob
import kotlinx.coroutines.launch
import kotlinx.coroutines.withTimeoutOrNull

/** Android stops a receiver after this long, and what it shows with it. */
private const val ANDROID_LIMIT_MS = 10_000L
private const val BUDGET_MS = 8_000L

/**
 * How long a receiver may take in a process of this age. Android counts from when it began to start
 * the process for the push, and an app can take seconds to start.
 */
internal fun receiverBudget(processAgeMs: Long): Long =
    if (processAgeMs >= ANDROID_LIMIT_MS) BUDGET_MS else (BUDGET_MS - processAgeMs).coerceAtLeast(0)

private fun processAgeMs(): Long =
    if (Build.VERSION.SDK_INT < Build.VERSION_CODES.N) ANDROID_LIMIT_MS
    else SystemClock.elapsedRealtime() - Process.getStartElapsedRealtime()

/**
 * Shows what Android and Firebase leave to the app of notifications sent through Voidhash: every
 * one that arrives while the app is open, and the buttons of one that arrives while it isn't. It
 * also reports that they arrived. Declare it in your manifest to use it; the SDK does not add it by
 * itself:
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
 * Firebase's and takes only the Voidhash notifications above; your `FirebaseMessagingService` does
 * not hear of those. Everything else goes on to Firebase as if this receiver were not there.
 *
 * A notification shows its text at once. Its image follows when it is on `https`, at most 10 MB and
 * there within 6 seconds, and is left out otherwise.
 */
class VoidhashPushReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent) {
        val client = Voidhash.shared
        // Android starts the process for a push, and not every app configures the SDK in it.
        val push = (if (client != null) client.push.received(intent) else readReceivedPush(intent)) ?: return
        val isOpen = client?.isAppInForeground == true
        val device = AndroidPushDevice(context.applicationContext, { null }, {})
        val deliveries = PushDeliveries(context.applicationContext)
        // One the end user turned notifications off for reaches the app, but not them.
        if (device.showsNotifications) deliveries.arrived(push.deliveryId, System.currentTimeMillis())

        if (!isOpen && push.buttons.isEmpty()) {
            // Firebase's receiver waits for this one to end, so the report goes beside it. Is the
            // process stopped first, the next push or the app reports it.
            scope.launch { deliveries.report() }
            return
        }
        if (isOrderedBroadcast) {
            // As Firebase's receiver answers Play services for a message it took.
            resultCode = Activity.RESULT_OK
            abortBroadcast()
        }
        val pending = goAsync()
        // The text is there before this returns, whatever becomes of the process after.
        val start = if (isOpen) CoroutineStart.DEFAULT else CoroutineStart.UNDISPATCHED
        val work = scope.launch(start = start) {
            launch { deliveries.report() }
            if (isOpen) client?.push?.present(push) else device.show(push)
        }
        scope.launch {
            // An image not there by then can still come, for as long as Android keeps the process.
            withTimeoutOrNull(receiverBudget(processAgeMs())) { work.join() }
            pending.finish()
        }
    }

    private companion object {
        val scope = CoroutineScope(SupervisorJob() + Dispatchers.Default)
    }
}
