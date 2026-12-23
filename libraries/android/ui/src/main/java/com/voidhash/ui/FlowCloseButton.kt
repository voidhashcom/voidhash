package com.voidhash.ui

import android.animation.Animator
import android.animation.AnimatorListenerAdapter
import android.animation.ObjectAnimator
import android.content.Context
import android.graphics.Canvas
import android.graphics.Color
import android.graphics.ColorFilter
import android.graphics.Paint
import android.graphics.PixelFormat
import android.graphics.drawable.Drawable
import android.os.Build
import android.os.SystemClock
import android.view.Gravity
import android.view.View
import android.view.ViewGroup
import android.view.WindowInsets
import android.widget.FrameLayout
import android.widget.ImageButton

/**
 * The SDK's close button: a close glyph on a round backing, in a 48 dp touch target, as the
 * loading state shows it and as a flow shows it on a screen without a way out ([FallbackClose]).
 * Its layout parameters put it in the top end corner of a [FrameLayout].
 */
internal fun closeButton(context: Context, glyph: CloseGlyph, description: String, onClick: () -> Unit): ImageButton {
    val button = ImageButton(context)
    button.setImageDrawable(glyph)
    button.background = null
    button.contentDescription = description
    button.setOnClickListener { onClick() }
    val size = (TOUCH_TARGET_DP * context.resources.displayMetrics.density).toInt()
    button.layoutParams = FrameLayout.LayoutParams(size, size, Gravity.TOP or Gravity.END)
    return button
}

/** The side of the close button's touch target, in dp. */
private const val TOUCH_TARGET_DP = 48

/** How far the close button keeps from the system bars and display cutouts, in dp. */
internal const val CLOSE_MARGIN_DP = 4

/**
 * A close glyph, an × in [color] on a disc of [disc], 30 dp across, centred in its bounds. The
 * loading state draws it in the theme's text colour on a faint disc of it ([faint]).
 */
internal class CloseGlyph(color: Int, disc: Int, private val density: Float) : Drawable() {
    private val discPaint = Paint(Paint.ANTI_ALIAS_FLAG)
    private val stroke = Paint(Paint.ANTI_ALIAS_FLAG).apply {
        style = Paint.Style.STROKE
        strokeWidth = 2 * density
        strokeCap = Paint.Cap.ROUND
    }

    /** The glyph's colour. */
    var color: Int = color
        private set

    /** The colour of the disc behind it. */
    var disc: Int = disc
        private set

    init {
        recolor(color, disc)
    }

    /** Draws the glyph in [color] on a disc of [disc] from now on. */
    fun recolor(color: Int, disc: Int) {
        this.color = color
        this.disc = disc
        stroke.color = color
        discPaint.color = disc
        invalidateSelf()
    }

    override fun draw(canvas: Canvas) {
        val x = bounds.exactCenterX()
        val y = bounds.exactCenterY()
        canvas.drawCircle(x, y, 15 * density, discPaint)
        val arm = 5 * density
        canvas.drawLine(x - arm, y - arm, x + arm, y + arm, stroke)
        canvas.drawLine(x - arm, y + arm, x + arm, y - arm, stroke)
    }

    override fun getIntrinsicWidth(): Int = (30 * density).toInt()

    override fun getIntrinsicHeight(): Int = (30 * density).toInt()

    override fun setAlpha(alpha: Int) {
        stroke.alpha = alpha
    }

    override fun setColorFilter(colorFilter: ColorFilter?) {
        stroke.colorFilter = colorFilter
        discPaint.colorFilter = colorFilter
    }

    @Deprecated("Deprecated in Java")
    override fun getOpacity(): Int = PixelFormat.TRANSLUCENT

    companion object {
        /** [color] at an eighth of its opacity, the loading state's disc. */
        fun faint(color: Int): Int = Color.argb(31, Color.red(color), Color.green(color), Color.blue(color))
    }
}

/**
 * The close button a flow shows on a screen that gives the end user no way to leave without
 * buying (see [com.voidhash.sdk.flows.FlowRendererSession.showFallbackClose]), in [container]
 * above the flow's view: the top end corner inside the system bars and display cutouts, in the
 * flow's layout direction where the flow declares one ([direction]), whether or not the app
 * supports right to left, else in the app's.
 *
 * It sits on any design, so it reads by what the flow draws under it, which the presenter reads
 * as it reads what is under the system bars ([SystemBarContrast.watchOverlay]): a dark glyph on a
 * light backing over a light background ([lightBackground] `true`), a light glyph on a dark
 * backing over a dark one. It changes only when told ([lightBackground]), never frame by frame.
 *
 * It fades in and out by the system's animator duration scale, and not at all with animations
 * turned off; the first time it is set it is simply there, or not, so a flow whose first screen
 * shows it has it from its first frame. Pressing it calls [onPress]; a second press within
 * [PRESS_GUARD_MS] of it asks nothing, whatever the flow answers meanwhile: a second request would
 * close outright, skipping a close attempt the design shows first, and the flow reports that
 * attempt's screen within a frame of the first press, so a double tap would otherwise get through.
 * After that a press works again, as when a purchase in flight made the flow ignore the request.
 * The window starts only when a press reaches the button while it shows. Time is read from
 * [SystemClock.uptimeMillis], which tests advance with the main looper. TalkBack reads it first,
 * as the `voidhash_flow_close` string, as a button. Main thread.
 */
internal class FallbackClose(
    private val container: FrameLayout,
    /** The flow's own view, which TalkBack reads after the button. */
    flowView: View,
    lightBackground: Boolean,
    onPress: () -> Unit,
) {
    private val density = container.resources.displayMetrics.density
    private val glyph = CloseGlyph(Color.BLACK, Color.TRANSPARENT, density)

    /** The button, while it is shown or fading out; [View.GONE] otherwise. */
    val button: ImageButton = closeButton(container.context, glyph, container.context.getString(R.string.voidhash_flow_close)) {
        val now = SystemClock.uptimeMillis()
        val guarded = pressedAt?.let { now - it < PRESS_GUARD_MS } == true
        if (shows && !guarded) {
            pressedAt = now
            onPress()
        }
    }

    /** When a press last asked the flow to close; presses within [PRESS_GUARD_MS] of it ask nothing. */
    private var pressedAt: Long? = null

    /** Whether it is shown, or fading in. */
    var shows = false
        private set

    /** Whether it was shown or hidden before; the first time it is set it does not fade. */
    private var set = false

    /** Whether it reads as over a light background: a dark glyph on a light backing. */
    var lightBackground: Boolean = lightBackground
        set(light) {
            field = light
            recolor()
        }

    init {
        recolor()
        button.visibility = View.GONE
        if (flowView.id == View.NO_ID) flowView.id = View.generateViewId()
        button.id = View.generateViewId()
        // Read first: the end user hears there is a way out before the screen.
        button.accessibilityTraversalBefore = flowView.id
        // Until the window's insets arrive, and in a window without system bars.
        val margin = (CLOSE_MARGIN_DP * density).toInt()
        (button.layoutParams as FrameLayout.LayoutParams).setMargins(margin, margin, margin, 0)
        button.setOnApplyWindowInsetsListener { view, insets ->
            val margin = (CLOSE_MARGIN_DP * density).toInt()
            val params = view.layoutParams as FrameLayout.LayoutParams
            val (left, top, right) = safeInsets(insets)
            params.setMargins(left + margin, top + margin, right + margin, 0)
            view.layoutParams = params
            insets
        }
        container.addView(button)
    }

    /** The fade running now, if any. */
    private var fade: ObjectAnimator? = null

    /**
     * Shows or hides the button; it fades unless this is the first time or [fades] is off. It leaves a press's
     * guard window as it is: the flow's answer to a press does not let the next one through.
     */
    fun show(shows: Boolean, fades: Boolean = true) {
        if (shows == this.shows && set) return
        val atOnce = !set || !fades
        set = true
        this.shows = shows
        fade?.cancel()
        fade = null
        if (shows) {
            if (button.visibility != View.VISIBLE) button.alpha = 0f
            button.visibility = View.VISIBLE
            button.importantForAccessibility = View.IMPORTANT_FOR_ACCESSIBILITY_YES
            if (atOnce) button.alpha = 1f else fadeTo(1f)
        } else {
            // Gone for TalkBack at once; pressing it while it fades does nothing.
            button.importantForAccessibility = View.IMPORTANT_FOR_ACCESSIBILITY_NO_HIDE_DESCENDANTS
            if (atOnce || button.visibility != View.VISIBLE) {
                button.alpha = 0f
                button.visibility = View.GONE
            } else {
                fadeTo(0f)
            }
        }
    }

    /**
     * Fades the button to [alpha] on the main thread's animator, which follows the system's
     * animator duration scale and ends at once with animations turned off; gone once faded out.
     */
    private fun fadeTo(alpha: Float) {
        val animator = ObjectAnimator.ofFloat(button, View.ALPHA, alpha).setDuration(FADE_MS)
        animator.addListener(object : AnimatorListenerAdapter() {
            private var cancelled = false

            override fun onAnimationCancel(animation: Animator) {
                cancelled = true
            }

            override fun onAnimationEnd(animation: Animator) {
                if (!cancelled && !shows) button.visibility = View.GONE
            }
        })
        fade = animator
        animator.start()
    }

    /**
     * Puts the button in the top end corner of [direction] ([View.LAYOUT_DIRECTION_LTR] or
     * [View.LAYOUT_DIRECTION_RTL]), the flow's, whatever the app declares; `null` follows the
     * app's direction.
     */
    fun direction(direction: Int?) {
        val params = button.layoutParams as FrameLayout.LayoutParams
        val horizontal = when (direction) {
            View.LAYOUT_DIRECTION_RTL -> Gravity.LEFT
            View.LAYOUT_DIRECTION_LTR -> Gravity.RIGHT
            else -> Gravity.END
        }
        if (params.gravity == Gravity.TOP or horizontal) return
        params.gravity = Gravity.TOP or horizontal
        button.layoutParams = params
    }

    private fun recolor() {
        if (lightBackground) glyph.recolor(DARK_GLYPH, LIGHT_BACKING) else glyph.recolor(LIGHT_GLYPH, DARK_BACKING)
    }

    companion object {
        /** How long it fades in or out at the normal animation speed. */
        const val FADE_MS = 150L

        /** How long after a press the button asks nothing more, whatever the flow answers. */
        const val PRESS_GUARD_MS = 1000L

        /** Over a light background: a near-black glyph on a translucent light backing. */
        val DARK_GLYPH = Color.rgb(32, 33, 36)
        val LIGHT_BACKING = Color.argb(204, 241, 243, 244)

        /** Over a dark background: a white glyph on a translucent dark backing. */
        val LIGHT_GLYPH = Color.WHITE
        val DARK_BACKING = Color.argb(153, 48, 49, 52)
    }
}

/** The left, top and right insets of the system bars and display cutouts in [insets]. */
internal fun safeInsets(insets: WindowInsets): Triple<Int, Int, Int> =
    if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
        val safe = insets.getInsets(WindowInsets.Type.systemBars() or WindowInsets.Type.displayCutout())
        Triple(safe.left, safe.top, safe.right)
    } else {
        @Suppress("DEPRECATION")
        Triple(insets.systemWindowInsetLeft, insets.systemWindowInsetTop, insets.systemWindowInsetRight)
    }

/** A [FrameLayout] holding [view] full size, for a view that gets a [FallbackClose] above it. */
internal fun frameAround(view: View): FrameLayout = FrameLayout(view.context).apply {
    addView(view, FrameLayout.LayoutParams(ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT))
}
