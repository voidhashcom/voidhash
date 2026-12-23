package com.voidhash.sdk.analytics

import android.annotation.TargetApi
import android.app.ActivityManager
import android.app.ApplicationExitInfo
import android.content.Context
import android.os.Build
import com.voidhash.sdk.errors.CrashDetails
import com.voidhash.sdk.errors.mainThreadFrames
import com.voidhash.sdk.errors.readTombstone
import com.voidhash.sdk.errors.readTrace
import com.voidhash.sdk.errors.redactErrorText
import java.io.IOException

/**
 * A crash Android recorded for one of this app's processes.
 *
 * Holds when it happened and of what kind, and nothing else unless the app turned crash reports
 * on: an exit record's description and trace can hold private data and are otherwise never read.
 *
 * @property processId the process that crashed; 0 without [readDetails].
 * @property readDetails reads the record's trace, which can be large; `null` without crash reports.
 */
internal data class ProcessCrash(
    val timestamp: Long,
    val kind: String,
    val processId: Int = 0,
    val readDetails: (() -> CrashDetails)? = null,
)

/**
 * The crashes Android still remembers for this app, from `getHistoricalProcessExitReasons` on API
 * 30 and later; nothing earlier. The system records them itself: nothing here installs a signal or
 * uncaught exception handler in the app, which would conflict with its crash reporters. A binder
 * call, so never made on the launch path.
 */
internal fun readProcessCrashes(
    context: Context,
    withDetails: Boolean = false,
    sdkInt: Int = Build.VERSION.SDK_INT,
): List<ProcessCrash> {
    if (sdkInt < Build.VERSION_CODES.R) return emptyList()
    val manager = context.getSystemService(Context.ACTIVITY_SERVICE) as? ActivityManager
        ?: return emptyList()
    return ProcessExitRecords.crashes(manager, withDetails)
}

/** Holds what names an API 30 class apart, so that older devices never have to resolve it. */
@TargetApi(Build.VERSION_CODES.R)
private object ProcessExitRecords {
    fun crashes(manager: ActivityManager, withDetails: Boolean): List<ProcessCrash> =
        manager.getHistoricalProcessExitReasons(null, 0, 0).mapNotNull { record ->
            val kind = when (record.reason) {
                ApplicationExitInfo.REASON_CRASH -> "crash"
                ApplicationExitInfo.REASON_CRASH_NATIVE -> "native_crash"
                ApplicationExitInfo.REASON_ANR -> "anr"
                else -> null
            }
            when {
                kind == null -> null
                withDetails -> ProcessCrash(record.timestamp, kind, record.pid) { details(record, kind) }
                else -> ProcessCrash(record.timestamp, kind)
            }
        }

    /**
     * What [record] says of the crash. Android keeps the main thread's stack of an ANR and, from
     * Android 12, a native crash's; of an uncaught Java or Kotlin exception it keeps neither the
     * stack nor which one it was.
     */
    private fun details(record: ApplicationExitInfo, kind: String): CrashDetails {
        val trace = try {
            record.traceInputStream?.readTrace()
        } catch (_: IOException) {
            null
        }
        return when (kind) {
            "anr" -> CrashDetails(
                "ANR",
                redactErrorText(record.description.orEmpty()),
                trace?.let { mainThreadFrames(it.toString(Charsets.UTF_8)) }.orEmpty(),
            )
            "native_crash" -> trace?.let(::readTombstone) ?: CrashDetails("Native crash", "", emptyList())
            else -> CrashDetails("Uncaught exception", "", emptyList())
        }
    }
}
