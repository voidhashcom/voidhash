package com.voidhash.sdk.flows

import android.app.Activity
import android.view.MotionEvent
import android.view.ViewConfiguration
import android.view.Window

/** A gesture is only installed for debuggable apps configured with a test key. */
internal fun previewGestureEnabled(debuggable: Boolean, key: String) =
    debuggable && key.startsWith("vh_pk_test_")

/** Observe touches without consuming them or replacing the activity's own gesture handlers. */
internal class PreviewGesture(
    private val activity: Activity,
    private var open: ((Activity) -> Unit)?,
    private val previous: Window.Callback = activity.window.callback,
) : Window.Callback by previous {
    private val decor = activity.window.decorView
    private val slop = ViewConfiguration.get(activity).scaledTouchSlop
    private var start: MotionEvent? = null
    private val trigger = Runnable {
        reset()
        if (decor.hasWindowFocus() && !activity.isFinishing && !activity.isDestroyed) open?.invoke(activity)
    }

    init {
        activity.window.callback = this
    }

    fun belongsTo(other: Activity) = activity === other

    override fun dispatchTouchEvent(event: MotionEvent): Boolean {
        if (open == null) return previous.dispatchTouchEvent(event)
        when {
            event.actionMasked == MotionEvent.ACTION_POINTER_DOWN && event.pointerCount == 2 -> {
                reset()
                start = MotionEvent.obtain(event)
                decor.postDelayed(trigger, 2_000)
            }
            event.actionMasked == MotionEvent.ACTION_MOVE && event.pointerCount == 2 -> {
                start?.let { first ->
                    for (pointer in 0..1) {
                        val index = event.findPointerIndex(first.getPointerId(pointer))
                        if (index < 0 ||
                            kotlin.math.abs(event.getX(index) - first.getX(pointer)) > slop ||
                            kotlin.math.abs(event.getY(index) - first.getY(pointer)) > slop
                        ) {
                            reset()
                            break
                        }
                    }
                }
            }
            else -> reset()
        }
        return previous.dispatchTouchEvent(event)
    }

    private fun reset() {
        if (start == null) return
        decor.removeCallbacks(trigger)
        start?.recycle()
        start = null
    }

    fun detach() {
        // A host may have wrapped our callback while resumed. Leave only a pass-through.
        open = null
        reset()
        if (activity.window.callback === this) activity.window.callback = previous
    }
}
