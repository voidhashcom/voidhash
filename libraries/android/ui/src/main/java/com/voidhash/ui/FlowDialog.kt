package com.voidhash.ui

import android.app.Activity
import android.app.Application
import android.app.Dialog
import android.graphics.Color
import android.graphics.Rect
import android.graphics.drawable.ColorDrawable
import android.os.Build
import android.os.Bundle
import android.view.KeyEvent
import android.view.View
import android.view.ViewGroup
import android.view.Window
import android.view.WindowManager
import android.window.BackEvent
import android.window.OnBackAnimationCallback
import android.window.OnBackInvokedDispatcher
import com.voidhash.sdk.VoidhashHostApi
import com.voidhash.sdk.flows.FlowPreviewHost
import com.voidhash.sdk.flows.FlowRendererHost
import com.voidhash.sdk.flows.FlowRendererSession

/**
 * Presents a renderer's flow [view] the way every renderer of this module does: in a
 * fullscreen dialog above [activity], drawn edge to edge with the system bars as its safe area.
 *
 * The back button goes to the flow as the `back` envelope through [postMessage]; the flow goes
 * back through its screens and asks to close from its first one, so the dialog does not cancel
 * itself. The dialog goes with its activity: one destroyed underneath the paywall dismisses it,
 * and the SDK presents the flow again above an activity recreated for a configuration change.
 * Dismissing it, however it happens, calls [release] and then [FlowRendererHost.onDismiss].
 *
 * [start] runs before the dialog is shown, with the function that reports a failure to the host
 * and dismisses the dialog: it connects the view's callbacks and loads the package.
 *
 * Over [overLoading], a loading state that is showing, the window stays clear until the loading
 * state ends, which the SDK does once the flow has drawn: the loading state shows through until
 * then instead of an empty window.
 *
 * The system bar icons are dark over a light background and light over a dark one, by what is
 * drawn under each bar (see [SystemBarContrast]): the loading state's until it ends, then the
 * flow's, screen by screen. The activity's own bars are untouched.
 *
 * With [predictiveBack], the predictive back gesture (API 34, in apps that opt into it) is told to
 * it as it moves, and the `back` envelope follows its completion.
 *
 * Above the flow it keeps the SDK's close button for a screen without a way out ([FallbackClose]),
 * hidden until the session shows it ([FlowRendererSession.showFallbackClose]). It reads by what
 * the flow draws under it, as the bar icons read what is under the bars, and pressing it posts
 * the `requestClose` envelope: the flow tries to close
 * whichever screen it shows, running the design's close attempt first if it has one, and does
 * nothing while a purchase or restore waits for its result, as for back. [barAreas] are the
 * system bars' areas over [view], replaced only by tests.
 */
@OptIn(VoidhashHostApi::class)
internal fun presentInDialog(
    activity: Activity,
    view: View,
    host: FlowRendererHost,
    postMessage: (String) -> Unit,
    release: () -> Unit,
    predictiveBack: PredictiveBack? = null,
    overLoading: LoadingDialog? = null,
    barAreas: (View) -> Pair<Rect?, Rect?> = ::systemBarAreas,
    start: (fail: (String) -> Unit) -> Unit,
): FlowRendererSession {
    val dialog = Dialog(activity, android.R.style.Theme_Black_NoTitleBar)
    val content = frameAround(view)
    dialog.setContentView(
        content,
        ViewGroup.LayoutParams(ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT),
    )
    dialog.window?.let(::drawEdgeToEdge)
    // The icons follow what the flow draws under the bars, over the window's black, whatever the
    // app's theme asks of its own bars.
    val initialIcons = iconsOf(activity.window)
    val bars = dialog.window?.let { window ->
        SystemBarContrast(
            window, view, Color.BLACK,
            barAreas = barAreas,
            beforeFirstReading = { (view as? FlowView)?.runPendingFrame() },
            initial = initialIcons,
        )
    }
    if (view is FlowView && bars != null) {
        view.watchedAreas = bars::areas
        view.onWatchedAreaChange = bars::changed
    }
    var loadingClose = false
    var screenClose = false
    val close = FallbackClose(content, view, lightBackground = (bars?.icons ?: initialIcons).darkStatusBar) {
        if (loadingClose) overLoading?.cancel() else postMessage(REQUEST_CLOSE_MESSAGE)
    }
    // Until what is under the button is read, which comes before the flow's first frame when it
    // shows from the first screen, it reads as the status bar's icons.
    bars?.watchOverlay(close.button) { light -> close.lightBackground = light }
    val flowView = view as? FlowView
    if (host is FlowPreviewHost && flowView != null) {
        host.attachControls(content) { held -> flowView.isClockHeld = held }
    }
    flowView?.canDisplay = host::canDisplay
    flowView?.inForeground = host::isForeground
    // The loading state's button stays while there is nothing to see of the flow. Its first screen
    // replaces it with its own way out, or with the button it needs, in the frame that draws it.
    fun showClose(fades: Boolean) =
        close.show(screenClose || (loadingClose && flowView?.hasScreen != true), fades)
    flowView?.onScreensChange = {
        close.direction(flowView.flowLayoutDirection)
        if (flowView.hasScreen) overLoading?.hideClose()
        if (loadingClose) showClose(fades = false)
    }
    overLoading?.handOver { waiting ->
        loadingClose = waiting
        showClose(fades = true)
    }
    if (overLoading?.isShowing == true) {
        dialog.window?.setBackgroundDrawable(ColorDrawable(Color.TRANSPARENT))
        // Until the loading state ends it is what shows under the bars.
        overLoading.barIcons?.let { icons -> bars?.hold(icons) }
        overLoading.afterEnd {
            dialog.window?.setBackgroundDrawable(ColorDrawable(Color.BLACK))
            bars?.follow()
        }
    }

    // Before the flow leaves the screen for good. One that goes on above the recreated activity
    // reports to that one.
    fun reportAnswers() {
        if (!activity.isChangingConfigurations) flowView?.reportAnswers()
    }

    // A dialog cannot outlive its activity; one destroyed underneath the paywall (a
    // configuration change, `finish()`) dismisses it instead of leaking its window. After a
    // configuration change the SDK presents the flow again above the recreated activity.
    val lifecycle = object : EmptyActivityLifecycleCallbacks() {
        override fun onActivityDestroyed(destroyed: Activity) {
            if (destroyed !== activity) return
            // Now, not when the dismissal is delivered: the next activity, which may show the
            // flow again, starts before that.
            reportAnswers()
            release()
            dialog.dismiss()
        }
    }
    activity.application.registerActivityLifecycleCallbacks(lifecycle)

    fun back() {
        if (loadingClose) overLoading?.cancel() else postMessage(BACK_MESSAGE)
    }

    // Back is the flow's to answer: from its first screen it asks to close (a `close` message), or
    // for the app to go to the background when it can't be closed, so the dialog does not cancel
    // itself.
    dialog.setCancelable(false)
    dialog.setOnKeyListener { _, keyCode, event ->
        if (keyCode != KeyEvent.KEYCODE_BACK) return@setOnKeyListener false
        if (event.action == KeyEvent.ACTION_UP && !event.isCanceled) {
            back()
        }
        true
    }
    // Apps that opt into predictive back receive it here instead of as a key event.
    if (predictiveBack != null && Build.VERSION.SDK_INT >= Build.VERSION_CODES.UPSIDE_DOWN_CAKE) {
        dialog.onBackInvokedDispatcher.registerOnBackInvokedCallback(
            OnBackInvokedDispatcher.PRIORITY_DEFAULT,
            object : OnBackAnimationCallback {
                override fun onBackStarted(backEvent: BackEvent) = predictiveBack.started()

                override fun onBackProgressed(backEvent: BackEvent) = predictiveBack.progressed(backEvent.progress)

                override fun onBackCancelled() = predictiveBack.cancelled()

                override fun onBackInvoked() {
                    predictiveBack.invoked()
                    back()
                }
            },
        )
    } else if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
        dialog.onBackInvokedDispatcher.registerOnBackInvokedCallback(
            OnBackInvokedDispatcher.PRIORITY_DEFAULT,
        ) { back() }
    }
    var terminated = false
    dialog.setOnDismissListener {
        activity.application.unregisterActivityLifecycleCallbacks(lifecycle)
        release()
        if (!terminated) {
            terminated = true
            host.onDismiss()
        }
    }

    start { message ->
        if (!terminated) {
            terminated = true
            try {
                host.onFailure(message)
            } finally {
                dialog.dismiss()
            }
        }
    }
    try {
        // A load can fail synchronously. A dialog never shown has no dismiss callback.
        if (!terminated && !host.canDisplay()) {
            terminated = true
            host.onFailure("The flow is no longer available")
        }
        if (terminated) {
            activity.application.unregisterActivityLifecycleCallbacks(lifecycle)
            release()
        } else {
            dialog.show()
        }
    } catch (error: RuntimeException) {
        activity.application.unregisterActivityLifecycleCallbacks(lifecycle)
        release()
        throw error
    }

    val deliver = postMessage
    return object : FlowRendererSession {
        override fun postMessage(message: String) { if (!terminated) deliver(message) }

        override fun dismiss() {
            // Now, not when the dismissal is delivered: nobody listens to the flow by then.
            if (!terminated) reportAnswers()
            dialog.dismiss()
        }

        override fun showFallbackClose(shows: Boolean) {
            flowView?.let { close.direction(it.flowLayoutDirection) }
            // Not read under the button yet: as the status bar's icons, until it is.
            if (shows && bars != null && bars.overlayOverLight == null) close.lightBackground = bars.icons.darkStatusBar
            screenClose = shows
            showClose(fades = !loadingClose)
        }
    }
}

/** Draws [window] full screen, edge to edge, behind transparent system bars. */
internal fun drawEdgeToEdge(window: Window) {
    window.setLayout(ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT)
    window.setBackgroundDrawable(ColorDrawable(Color.BLACK))
    window.addFlags(WindowManager.LayoutParams.FLAG_DRAWS_SYSTEM_BAR_BACKGROUNDS)
    // The flow makes room for the keyboard itself; a panned window would move it as well.
    @Suppress("DEPRECATION")
    window.setSoftInputMode(WindowManager.LayoutParams.SOFT_INPUT_ADJUST_RESIZE)
    @Suppress("DEPRECATION")
    window.statusBarColor = Color.TRANSPARENT
    @Suppress("DEPRECATION")
    window.navigationBarColor = Color.TRANSPARENT
    if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.P) {
        window.attributes = window.attributes.apply {
            layoutInDisplayCutoutMode = WindowManager.LayoutParams.LAYOUT_IN_DISPLAY_CUTOUT_MODE_SHORT_EDGES
        }
    }
    if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
        window.setDecorFitsSystemWindows(false)
    } else {
        @Suppress("DEPRECATION")
        window.decorView.systemUiVisibility = View.SYSTEM_UI_FLAG_LAYOUT_STABLE or
            View.SYSTEM_UI_FLAG_LAYOUT_FULLSCREEN or
            View.SYSTEM_UI_FLAG_LAYOUT_HIDE_NAVIGATION
    }
}

/**
 * Follows the predictive back gesture before the flow answers the `back` it ends with: a
 * renderer previews going back by it.
 */
internal interface PredictiveBack {
    fun started()

    /** The gesture is [fraction] of the way, from `0` to `1`. */
    fun progressed(fraction: Float)

    fun cancelled()

    /** The gesture completed; the `back` envelope is posted right after. */
    fun invoked()
}

/**
 * The bridge envelope reporting the platform's back button or gesture to the flow. `background`:
 * the SDK can send the app to the background, which a flow that can't be closed asks for from its
 * first screen.
 */
internal const val BACK_MESSAGE = """{"version":1,"type":"back","payload":{"background":true}}"""

/**
 * The bridge envelope asking the flow to close whichever screen it shows, as the SDK's close
 * button does; `back` would only go back a screen from any but the first.
 */
internal const val REQUEST_CLOSE_MESSAGE = """{"version":1,"type":"requestClose","payload":{}}"""

internal open class EmptyActivityLifecycleCallbacks : Application.ActivityLifecycleCallbacks {
    override fun onActivityCreated(activity: Activity, savedInstanceState: Bundle?) {}

    override fun onActivityStarted(activity: Activity) {}

    override fun onActivityResumed(activity: Activity) {}

    override fun onActivityPaused(activity: Activity) {}

    override fun onActivityStopped(activity: Activity) {}

    override fun onActivitySaveInstanceState(activity: Activity, outState: Bundle) {}

    override fun onActivityDestroyed(activity: Activity) {}
}
