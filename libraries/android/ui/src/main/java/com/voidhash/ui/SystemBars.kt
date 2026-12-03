package com.voidhash.ui

import android.graphics.Bitmap
import android.graphics.Canvas
import android.graphics.Color
import android.graphics.Rect
import android.os.Build
import android.os.Handler
import android.os.Looper
import android.os.SystemClock
import android.view.View
import android.view.ViewTreeObserver
import android.view.Window
import android.view.WindowInsets
import android.view.WindowInsetsController
import kotlin.math.ceil
import kotlin.math.max

/**
 * Whether the status bar and the navigation bar draw dark icons, for a light background behind
 * them (`true`), or light ones, for a dark background.
 */
internal data class SystemBarIcons(val darkStatusBar: Boolean, val darkNavigationBar: Boolean) {
    companion object {
        /** Icons for [color] behind both bars. */
        fun over(color: Int): SystemBarIcons = isLight(luminance(color)).let { SystemBarIcons(it, it) }

        /** Whether a background of [luminance], from `0` to `1`, takes dark icons. */
        fun isLight(luminance: Double): Boolean = luminance > 0.5
    }
}

/**
 * Keeps [window]'s system bar icons readable over what [content] draws behind them, as iOS does
 * over a flow: dark icons over a light background, light ones over a dark one, for the status bar
 * and the navigation bar each.
 *
 * It reads what is drawn, not what a screen declares: a colour, a gradient, an image, content
 * scrolled under a bar, a screen moving in. The background under a bar is the average of what is
 * drawn there, over [base] where [content] draws nothing, and is light above a luminance of one
 * half. It reads it again whenever the window draws, at most every [SAMPLE_INTERVAL_MS], and once
 * more after the last change, so the icons follow screens, transitions and images as they land.
 *
 * The window's own theme (an app theme asking for light bars, say) no longer decides: the icons
 * start as they are for [base] and follow what is drawn from the first frame. The appearance is
 * the window's own: it never reaches the activity's window, whose bars are as the app set them
 * again once this window is gone. Main thread.
 */
internal class SystemBarContrast(
    private val window: Window,
    private val content: View,
    private val base: Int,
    /** The status bar's and the navigation bar's areas in [content]'s pixels; `null` for one not shown. */
    private val barAreas: (View) -> Pair<Rect?, Rect?> = ::systemBarAreas,
) {
    /** The icons the bars draw now. */
    var icons: SystemBarIcons = SystemBarIcons.over(base)
        private set

    /** Icons set from outside, which stay until [follow]; `null` while following what is drawn. */
    private var held: SystemBarIcons? = null

    private val handler = Handler(Looper.getMainLooper())
    private val sampling = Runnable {
        pending = false
        sample()
    }
    private var pending = false
    private var sampledAt = Long.MIN_VALUE / 2

    /** A small picture of a bar's area, reused between samples. */
    private var picture: Bitmap? = null

    /** Before every frame the window draws, which a traversal skips when nothing changed. */
    private val onDraw = ViewTreeObserver.OnPreDrawListener {
        schedule()
        true
    }
    private val attachment = object : View.OnAttachStateChangeListener {
        override fun onViewAttachedToWindow(view: View) {
            view.viewTreeObserver.addOnPreDrawListener(onDraw)
            schedule()
        }

        override fun onViewDetachedFromWindow(view: View) {
            view.viewTreeObserver.removeOnPreDrawListener(onDraw)
            handler.removeCallbacks(sampling)
            pending = false
        }
    }

    init {
        useIcons(window, icons)
        content.addOnAttachStateChangeListener(attachment)
        if (content.isAttachedToWindow) attachment.onViewAttachedToWindow(content)
    }

    /** Shows [icons] whatever is drawn, until [follow]; for a window something else shows through. */
    fun hold(icons: SystemBarIcons) {
        held = icons
        show(icons)
    }

    /** Follows what is drawn again, from now. */
    fun follow() {
        held = null
        sampledAt = Long.MIN_VALUE / 2
        schedule()
    }

    private fun schedule() {
        if (pending || held != null) return
        pending = true
        val wait = (sampledAt + SAMPLE_INTERVAL_MS - SystemClock.uptimeMillis()).coerceAtLeast(0)
        handler.postDelayed(sampling, wait)
    }

    /** Reads what is drawn under the bars now and sets their icons for it. */
    internal fun sample() {
        if (held != null || !content.isAttachedToWindow || content.width == 0 || content.height == 0) return
        sampledAt = SystemClock.uptimeMillis()
        val (statusBar, navigationBar) = barAreas(content)
        val status = statusBar?.let(::luminanceUnder)
        val navigation = navigationBar?.let(::luminanceUnder)
        show(
            SystemBarIcons(
                status?.let(SystemBarIcons::isLight) ?: icons.darkStatusBar,
                navigation?.let(SystemBarIcons::isLight) ?: icons.darkNavigationBar,
            ),
        )
    }

    private fun show(next: SystemBarIcons) {
        if (next == icons) return
        icons = next
        useIcons(window, next)
    }

    /**
     * The average luminance of what [content] draws in [area] over [base], from a picture an
     * eighth of its size; `null` when the area is empty or cannot be drawn in software (an app's
     * view holding a hardware bitmap).
     */
    private fun luminanceUnder(area: Rect): Double? {
        val clipped = Rect(area)
        if (!clipped.intersect(0, 0, content.width, content.height)) return null
        val width = max(1, ceil(clipped.width() * SAMPLE_SCALE).toInt())
        val height = max(1, ceil(clipped.height() * SAMPLE_SCALE).toInt())
        val bitmap = picture?.takeIf { it.width == width && it.height == height }
            ?: Bitmap.createBitmap(width, height, Bitmap.Config.ARGB_8888).also { picture = it }
        bitmap.eraseColor(base)
        val canvas = Canvas(bitmap)
        canvas.scale(width / clipped.width().toFloat(), height / clipped.height().toFloat())
        canvas.translate(-clipped.left.toFloat(), -clipped.top.toFloat())
        try {
            content.draw(canvas)
        } catch (error: IllegalArgumentException) {
            return null
        }
        val pixels = IntArray(width * height)
        bitmap.getPixels(pixels, 0, width, 0, 0, width, height)
        return pixels.sumOf(::luminance) / pixels.size
    }

    companion object {
        /** How often at most what is drawn under the bars is read again while the window keeps drawing. */
        const val SAMPLE_INTERVAL_MS = 100L

        /** The size of the picture read, relative to the bar's area. */
        private const val SAMPLE_SCALE = 0.125f
    }
}

/** Sets [window]'s system bar icons to [icons], on every API level the SDK runs on. */
internal fun useIcons(window: Window, icons: SystemBarIcons) {
    if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
        val appearance = (if (icons.darkStatusBar) WindowInsetsController.APPEARANCE_LIGHT_STATUS_BARS else 0) or
            (if (icons.darkNavigationBar) WindowInsetsController.APPEARANCE_LIGHT_NAVIGATION_BARS else 0)
        window.insetsController?.setSystemBarsAppearance(
            appearance,
            WindowInsetsController.APPEARANCE_LIGHT_STATUS_BARS or WindowInsetsController.APPEARANCE_LIGHT_NAVIGATION_BARS,
        )
    }
    // Android 11 also reads the flags a theme's light bars set, and before it they are all there is.
    if (Build.VERSION.SDK_INT > Build.VERSION_CODES.R) return
    @Suppress("DEPRECATION")
    val lightNavigation = if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) View.SYSTEM_UI_FLAG_LIGHT_NAVIGATION_BAR else 0
    @Suppress("DEPRECATION")
    val flags = window.decorView.systemUiVisibility and (View.SYSTEM_UI_FLAG_LIGHT_STATUS_BAR or lightNavigation).inv()
    @Suppress("DEPRECATION")
    window.decorView.systemUiVisibility = flags or
        (if (icons.darkStatusBar) View.SYSTEM_UI_FLAG_LIGHT_STATUS_BAR else 0) or
        (if (icons.darkNavigationBar) lightNavigation else 0)
}

/** The status bar's and the navigation bar's areas over [view], in its pixels; `null` for a bar not shown. */
internal fun systemBarAreas(view: View): Pair<Rect?, Rect?> {
    val insets = view.rootWindowInsets ?: return null to null
    val (status, navigation) = if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
        val status = insets.getInsets(WindowInsets.Type.statusBars())
        val navigation = insets.getInsets(WindowInsets.Type.navigationBars())
        intArrayOf(status.left, status.top, status.right, status.bottom) to
            intArrayOf(navigation.left, navigation.top, navigation.right, navigation.bottom)
    } else {
        // Stable insets leave out the keyboard; the status bar is the top one.
        @Suppress("DEPRECATION")
        intArrayOf(0, insets.stableInsetTop, 0, 0) to
            intArrayOf(insets.stableInsetLeft, 0, insets.stableInsetRight, insets.stableInsetBottom)
    }
    val location = IntArray(2).also(view::getLocationInWindow)
    val window = view.rootView
    val width = window.width
    val height = window.height
    fun area(sides: IntArray): Rect? {
        val (left, top, right, bottom) = sides.toList()
        val rect = when {
            top > 0 -> Rect(0, 0, width, top)
            bottom > 0 -> Rect(0, height - bottom, width, height)
            left > 0 -> Rect(0, 0, left, height)
            right > 0 -> Rect(width - right, 0, width, height)
            else -> return null
        }
        rect.offset(-location[0], -location[1])
        return rect
    }
    return area(status) to area(navigation)
}

/** The luminance of [color], from `0` (black) to `1` (white), over black for what is see-through. */
internal fun luminance(color: Int): Double {
    val alpha = Color.alpha(color) / 255.0
    return alpha * (0.2126 * Color.red(color) + 0.7152 * Color.green(color) + 0.0722 * Color.blue(color)) / 255
}
