package com.voidhash.ui

import android.annotation.TargetApi
import android.graphics.Bitmap
import android.graphics.Canvas
import android.graphics.Color
import android.graphics.Rect
import android.os.Build
import android.os.Handler
import android.os.Looper
import android.os.SystemClock
import android.view.PixelCopy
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
 * Keeps [window]'s system bar icons readable over what [content] shows behind them, as iOS does
 * over a flow: dark icons over a light background, light ones over a dark one, for the status bar
 * and the navigation bar each.
 *
 * It reads what is shown, not what a screen declares: a colour, a gradient, an image, content
 * scrolled under a bar, a screen that moved in. The background under a bar is the average of what
 * is shown there, over [base] where [content] draws nothing, and is light above a luminance of one
 * half.
 *
 * It reads only when told that what is under a bar may have changed ([changed]; the flow view
 * tells it of a screen coming, going or settling, and of a view under a bar that changed,
 * scrolled or showed its image) and when [content] is laid out anew: at most every
 * [SAMPLE_INTERVAL_MS], once more after the last change, never frame by frame. So a decorative
 * animation elsewhere on the screen costs nothing.
 *
 * One reading is bounded by the size of the bars, not by the views: from Android 8, [PixelCopy]
 * copies each bar's strip of the window as it was last drawn, at an eighth of its size, so
 * hardware-drawn content (a blur, a hardware bitmap, a TextureView) reads as the end user sees
 * it. Before Android 8, and for the first reading, which comes before the window's first frame,
 * the views are drawn in software instead. What neither reaches (a SurfaceView, which has its own
 * surface) reads as [base]. A reading that fails keeps the icons as they are.
 *
 * It reads the background under one view drawn over [content] the same way ([watchOverlay]): the
 * SDK's close button, which reads as the bar icons do over what is under it. That area is always
 * drawn in software from [content] alone, so the button's own pixels are never read, and only
 * while the view shows; it is read with the bars, and when the view is laid out anew.
 *
 * The window's own theme (an app theme asking for light bars, say) no longer decides: the icons
 * start as they are for what is shown first and follow it. The appearance is the window's own: it
 * never reaches the activity's window, whose bars are as the app set them again once this window
 * is gone. Main thread.
 */
internal class SystemBarContrast(
    private val window: Window,
    private val content: View,
    private val base: Int,
    /** The status bar's and the navigation bar's areas in [content]'s pixels; `null` for one not shown. */
    private val barAreas: (View) -> Pair<Rect?, Rect?> = ::systemBarAreas,
    /** Brings [content] up to date before the first reading, such as a flow's first frame. */
    private val beforeFirstReading: () -> Unit = {},
    /**
     * The icons until the first reading, which comes before the window's first frame: those the
     * end user sees now, so that nothing changes before what is shown is known.
     */
    initial: SystemBarIcons = SystemBarIcons.over(base),
) {
    /** The icons the bars draw now. */
    var icons: SystemBarIcons = initial
        private set

    /** The view over [content] whose background is read too ([watchOverlay]); `null` for none. */
    private var overlay: View? = null

    /** Called with whether the background under [overlay] is light, as it is read and changes. */
    private var onOverlayBackground: (Boolean) -> Unit = {}

    /** Whether the background under [overlay] was light when last read; `null` before a reading. */
    var overlayOverLight: Boolean? = null
        private set

    /** How many times what is shown under the bars was read. */
    var samples = 0
        private set

    /** Icons set from outside, which stay until [follow]; `null` while following what is shown. */
    private var held: SystemBarIcons? = null

    private val handler = Handler(Looper.getMainLooper())
    private val sampling = Runnable {
        pending = false
        sample()
    }
    private var pending = false
    private var sampledAt = Long.MIN_VALUE / 2

    /** Whether the window has drawn since [content] was attached, so [PixelCopy] has it. */
    private var drawn = false

    /** Small pictures of a bar's area and of [overlay]'s, each reused between software readings. */
    private val pictures = arrayOfNulls<Bitmap>(2)

    /** Before the first frame: the first reading, in software, so the first frame has its icons. */
    private val firstFrame = object : ViewTreeObserver.OnPreDrawListener {
        override fun onPreDraw(): Boolean {
            content.viewTreeObserver.removeOnPreDrawListener(this)
            beforeFirstReading()
            sample()
            drawn = true
            return true
        }
    }
    private val layout = View.OnLayoutChangeListener { _, left, top, right, bottom, oldLeft, oldTop, oldRight, oldBottom ->
        // The first layout is read before the first frame.
        if (drawn && (left != oldLeft || top != oldTop || right != oldRight || bottom != oldBottom)) changed()
    }
    private val attachment = object : View.OnAttachStateChangeListener {
        override fun onViewAttachedToWindow(view: View) {
            drawn = false
            view.viewTreeObserver.addOnPreDrawListener(firstFrame)
        }

        override fun onViewDetachedFromWindow(view: View) {
            view.viewTreeObserver.removeOnPreDrawListener(firstFrame)
            handler.removeCallbacks(sampling)
            pending = false
        }
    }

    init {
        useIcons(window, icons)
        content.addOnAttachStateChangeListener(attachment)
        content.addOnLayoutChangeListener(layout)
        if (content.isAttachedToWindow) attachment.onViewAttachedToWindow(content)
    }

    /**
     * Reads what [content] draws under [view], a view drawn over it, as it reads what is under the
     * bars, and tells [onBackground] whether it is light whenever that changes. Read only while
     * [view] is visible: when the bars are, and when [view] is laid out anew (shown, moved).
     */
    fun watchOverlay(view: View, onBackground: (Boolean) -> Unit) {
        overlay = view
        onOverlayBackground = onBackground
        view.addOnLayoutChangeListener { laidOut, _, _, _, _, _, _, _, _ ->
            // The first layout is read before the first frame.
            if (drawn && laidOut.visibility == View.VISIBLE) changed()
        }
    }

    /** Shows [icons] whatever is shown, until [follow]; for a window something else shows through. */
    fun hold(icons: SystemBarIcons) {
        held = icons
        show(icons)
    }

    /** Follows what is shown again, from now. */
    fun follow() {
        held = null
        sampledAt = Long.MIN_VALUE / 2
        changed()
    }

    /**
     * What is under a bar may have changed: it is read once, within [SAMPLE_INTERVAL_MS] of the
     * last reading. Changes meanwhile wait for the same reading.
     */
    fun changed() {
        if (pending || held != null && overlayArea() == null) return
        pending = true
        val wait = (sampledAt + SAMPLE_INTERVAL_MS - SystemClock.uptimeMillis()).coerceAtLeast(0)
        handler.postDelayed(sampling, wait)
    }

    /** The bars' areas over [content] now, in its pixels, for the views that report changes under them. */
    fun areas(): List<Rect> =
        if (content.isAttachedToWindow) (barAreas(content).toList() + overlayArea()).filterNotNull() else emptyList()

    /** [overlay]'s area in [content]'s pixels while it shows; `null` otherwise. */
    private fun overlayArea(): Rect? {
        val view = overlay?.takeIf { it.visibility == View.VISIBLE && it.isAttachedToWindow && it.width > 0 } ?: return null
        val origin = IntArray(2).also(content::getLocationInWindow)
        val location = IntArray(2).also(view::getLocationInWindow)
        val left = location[0] - origin[0]
        val top = location[1] - origin[1]
        return Rect(left, top, left + view.width, top + view.height)
    }

    /** Reads what is shown under the bars and under [overlay] now, and sets the bars' icons for it. */
    internal fun sample() {
        val underOverlay = overlayArea()
        if (held != null && underOverlay == null || !content.isAttachedToWindow || content.width == 0 || content.height == 0) return
        sampledAt = SystemClock.uptimeMillis()
        samples += 1
        // Drawn from the flow alone, never copied from the window, where the overlay is drawn too.
        underOverlay?.let { area -> drawnLuminance(area, OVERLAY_PICTURE) }?.let { luminance ->
            val light = SystemBarIcons.isLight(luminance)
            if (overlayOverLight != light) {
                overlayOverLight = light
                onOverlayBackground(light)
            }
        }
        if (held != null) return
        val (statusBar, navigationBar) = barAreas(content)
        if (drawn && Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            statusBar?.let { area -> copy(area) { show(icons.copy(darkStatusBar = SystemBarIcons.isLight(it))) } }
            navigationBar?.let { area -> copy(area) { show(icons.copy(darkNavigationBar = SystemBarIcons.isLight(it))) } }
            return
        }
        val status = statusBar?.let { drawnLuminance(it, BAR_PICTURE) }
        val navigation = navigationBar?.let { drawnLuminance(it, BAR_PICTURE) }
        show(
            SystemBarIcons(
                status?.let(SystemBarIcons::isLight) ?: icons.darkStatusBar,
                navigation?.let(SystemBarIcons::isLight) ?: icons.darkNavigationBar,
            ),
        )
    }

    private fun show(next: SystemBarIcons) {
        if (held != null && next != held || next == icons) return
        icons = next
        useIcons(window, next)
    }

    /** The size an [area] is read at. */
    private fun pictureSize(area: Rect): Pair<Int, Int> =
        max(1, ceil(area.width() * SAMPLE_SCALE).toInt()) to max(1, ceil(area.height() * SAMPLE_SCALE).toInt())

    /**
     * Copies what the window last showed in [area], in [content]'s pixels, and hands its average
     * luminance over [base] to [read]; nothing when the copy fails.
     */
    @TargetApi(Build.VERSION_CODES.O)
    private fun copy(area: Rect, read: (Double) -> Unit) {
        val location = IntArray(2).also(content::getLocationInWindow)
        val source = Rect(area).apply { offset(location[0], location[1]) }
        val decor = window.decorView
        if (!source.intersect(0, 0, decor.width, decor.height)) return
        val (width, height) = pictureSize(source)
        val bitmap = Bitmap.createBitmap(width, height, Bitmap.Config.ARGB_8888)
        try {
            PixelCopy.request(window, source, bitmap, { result ->
                if (result == PixelCopy.SUCCESS && held == null) read(averageLuminance(bitmap))
            }, handler)
        } catch (error: IllegalArgumentException) {
            // The window has no surface any more.
        }
    }

    /**
     * The average luminance of what [content] draws in [area] over [base], drawn in software at an
     * eighth of its size, into the picture kept at [slot]; `null` when the area is empty or cannot
     * be drawn in software (an app's view holding a hardware bitmap).
     */
    private fun drawnLuminance(area: Rect, slot: Int): Double? {
        val clipped = Rect(area)
        if (!clipped.intersect(0, 0, content.width, content.height)) return null
        val (width, height) = pictureSize(clipped)
        val bitmap = pictures[slot]?.takeIf { it.width == width && it.height == height }
            ?: Bitmap.createBitmap(width, height, Bitmap.Config.ARGB_8888).also { pictures[slot] = it }
        bitmap.eraseColor(base)
        val canvas = Canvas(bitmap)
        canvas.scale(width / clipped.width().toFloat(), height / clipped.height().toFloat())
        canvas.translate(-clipped.left.toFloat(), -clipped.top.toFloat())
        try {
            content.draw(canvas)
        } catch (error: IllegalArgumentException) {
            return null
        }
        return averageLuminance(bitmap)
    }

    /** The average luminance of [bitmap]'s pixels, over [base] where they are see-through. */
    private fun averageLuminance(bitmap: Bitmap): Double {
        val pixels = IntArray(bitmap.width * bitmap.height)
        bitmap.getPixels(pixels, 0, bitmap.width, 0, 0, bitmap.width, bitmap.height)
        return pixels.sumOf { pixel -> luminance(over(pixel, base)) } / pixels.size
    }

    companion object {
        /** How often at most what is under the bars is read again while it changes. */
        const val SAMPLE_INTERVAL_MS = 100L

        /** The size of the picture read, relative to the bar's area. */
        private const val SAMPLE_SCALE = 0.125f

        private const val BAR_PICTURE = 0
        private const val OVERLAY_PICTURE = 1
    }
}

/** [color] over the opaque [background]. */
internal fun over(color: Int, background: Int): Int {
    val alpha = Color.alpha(color)
    if (alpha == 255) return color
    fun channel(top: Int, bottom: Int) = (top * alpha + bottom * (255 - alpha)) / 255
    return Color.rgb(
        channel(Color.red(color), Color.red(background)),
        channel(Color.green(color), Color.green(background)),
        channel(Color.blue(color), Color.blue(background)),
    )
}

/** The system bar icons [window] asks for now. */
internal fun iconsOf(window: Window): SystemBarIcons {
    if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
        val appearance = window.insetsController?.systemBarsAppearance ?: 0
        return SystemBarIcons(
            appearance and WindowInsetsController.APPEARANCE_LIGHT_STATUS_BARS != 0,
            appearance and WindowInsetsController.APPEARANCE_LIGHT_NAVIGATION_BARS != 0,
        )
    }
    @Suppress("DEPRECATION")
    val flags = window.decorView.systemUiVisibility
    @Suppress("DEPRECATION")
    val lightNavigation = Build.VERSION.SDK_INT >= Build.VERSION_CODES.O && flags and View.SYSTEM_UI_FLAG_LIGHT_NAVIGATION_BAR != 0
    @Suppress("DEPRECATION")
    return SystemBarIcons(flags and View.SYSTEM_UI_FLAG_LIGHT_STATUS_BAR != 0, lightNavigation)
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
