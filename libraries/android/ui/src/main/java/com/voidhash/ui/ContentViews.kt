package com.voidhash.ui

import android.animation.Animator
import android.animation.AnimatorListenerAdapter
import android.animation.ValueAnimator
import android.content.Context
import android.os.SystemClock
import android.view.KeyEvent
import android.view.VelocityTracker
import android.view.animation.DecelerateInterpolator
import kotlin.math.abs
import android.graphics.Canvas
import android.graphics.Matrix
import android.graphics.Paint
import android.graphics.Path
import android.graphics.PorterDuff
import android.graphics.PorterDuffColorFilter
import android.graphics.Rect
import android.graphics.RectF
import android.os.Build
import android.os.Bundle
import android.view.MotionEvent
import android.view.View
import android.view.ViewGroup
import android.view.accessibility.AccessibilityEvent
import android.view.accessibility.AccessibilityManager
import android.view.accessibility.AccessibilityNodeInfo
import android.view.accessibility.AccessibilityNodeProvider
import android.widget.FrameLayout
import android.widget.HorizontalScrollView
import android.widget.ScrollView
import kotlin.math.ceil
import kotlin.math.floor
import kotlin.math.hypot
import kotlin.math.max
import kotlin.math.min
import kotlin.math.roundToInt

/**
 * A view group that only holds node views, laid out by their own frames, and hands touches to
 * them by the protocol's hit-testing (see [TouchDispatch]); it takes none itself.
 */
internal open class NodeHolder(context: Context) : ViewGroup(context), PaintsUnder {
    private val touches = TouchDispatch(this)

    init {
        clipChildren = false
        clipToPadding = false
        importantForAccessibility = IMPORTANT_FOR_ACCESSIBILITY_NO
    }

    override fun onMeasure(widthMeasureSpec: Int, heightMeasureSpec: Int) = setMeasuredDimension(width, height)

    override fun onLayout(changed: Boolean, l: Int, t: Int, r: Int, b: Int) {
        for (index in 0 until childCount) (getChildAt(index) as? NodeView)?.applyFrame()
    }

    override fun dispatchTouchEvent(event: MotionEvent): Boolean {
        val children = (0 until childCount).mapNotNull { getChildAt(it) as? NodeView }
        return touches.dispatch(event, { x, y -> NodeView.touchedChild(this, children, x, y)?.first }, null)
    }

    override fun paintUnder(canvas: Canvas, child: View) {
        for (index in 0 until indexOfChild(child)) {
            getChildAt(index).takeIf { it.visibility == VISIBLE }?.let { drawChild(canvas, it, drawingTime) }
        }
    }

    // A holder never intercepts touches; the request is for the views above it.
    override fun requestDisallowInterceptTouchEvent(disallowIntercept: Boolean) {
        parent?.requestDisallowInterceptTouchEvent(disallowIntercept)
    }
}

/**
 * How opaque a pressed run of a text draws, a share of its colour's own opacity: a link a pointer
 * is down on shows it is being pressed, as on the engine surface.
 */
internal const val PRESSED_RUN_OPACITY = 0.5f

/**
 * How far from a link's glyphs a pointer still presses it, in dp, where it is over no character:
 * a finger is wider than a glyph. The engine surface allows the same.
 */
internal const val LINK_SLOP_DP = 6f

/**
 * A `text` view: draws its paragraph with the same layout the core measured. Its runs with
 * their own `onPress` take the pointers that go down on their characters, show themselves
 * pressed while held, and are links of their own to assistive technology, with the text around
 * them in parts, as virtual views of the view (see [LinkProvider]).
 */
internal class TextNodeView(context: Context, nodeId: Int, kind: NodeKind, host: NodeHost?) : NodeView(context, nodeId, kind, host) {
    /** The children of a text view are not shown. */
    private val hiddenChildren = NodeHolder(context).apply { visibility = INVISIBLE }

    /** A run with its own press handler: its UTF-16 range of the text, and the handler. */
    class PressableRun(val start: Int, val end: Int, val handler: Long)

    private val linkProvider = LinkProvider()

    init {
        addView(hiddenChildren)
    }

    override val contentHost: ViewGroup get() = hiddenChildren

    override fun hitTestChildren(x: Float, y: Float): NodeView? = null

    override val ownText: String? get() = props["text"]?.string

    /** The `textRuns` prop: each run's style, and its press handler. */
    private val runs: List<Pair<TextRun, Long?>>
        get() = props["textRuns"]?.array.orEmpty().mapNotNull { value ->
            val start = value["start"]?.number ?: return@mapNotNull null
            val end = value["end"]?.number ?: return@mapNotNull null
            if (start < 0 || end < start || end > Int.MAX_VALUE) return@mapNotNull null
            val run = TextRun(
                start = start.toInt(),
                end = end.toInt(),
                weight = value["fontWeight"]?.number?.toInt()?.coerceIn(1, 1000),
                italic = value["italic"]?.bool,
                color = value["color"]?.color,
                underline = value["underline"]?.bool == true,
                lineThrough = value["lineThrough"]?.bool == true,
            )
            run to value["onPress"]?.number?.takeIf { it >= 0 && it <= 4294967295.0 }?.toLong()
        }

    /** The runs a tap or assistive technology presses. */
    val pressableRuns: List<PressableRun>
        get() = runs.mapNotNull { (run, handler) -> handler?.let { PressableRun(run.start, run.end, it) } }

    // region Pressed runs

    /** A pointer that went down on a pressable run: the run (its index in [runs]), and whether it is ignored, for going down while another pointer held a link. */
    private class RunPointer(val run: Int, val ignored: Boolean)

    /**
     * The pointers that went down on a pressable run, by pointer id. Such a pointer is the run's
     * alone: nothing around the text hears it, so a button the text is in neither shows itself
     * pressed nor takes the release.
     */
    private val runPointers = HashMap<Int, RunPointer>()

    /** The run drawn pressed: the one a pointer went down on, while the pointer is over it. */
    var pressedRun: Int? = null
        private set(value) {
            if (field != value) {
                field = value
                invalidate()
            }
        }

    /**
     * The run at [x], [y] in the view's pixels that takes presses, by its index in [runs]: the one
     * holding the character under it, or, over no character, the one whose glyphs are nearest
     * within [LINK_SLOP_DP].
     */
    fun pressableRun(x: Float, y: Float): Int? {
        val runs = runs
        if (runs.none { it.second != null }) return null
        val layout = drawnLayout ?: return null
        val box = textBox
        val (px, py) = x - box.left to y - box.top
        val pressable = runs.indices.filter { runs[it].second != null }
        layout.characterIndex(px, py, box.width())?.let { offset ->
            return pressable.firstOrNull { offset >= runs[it].first.start && offset < runs[it].first.end }
        }
        val slop = LINK_SLOP_DP * density
        var nearest: Pair<Int, Float>? = null
        for (index in pressable) {
            val run = runs[index].first
            for (rect in layout.rects(run.start, run.end, box.width())) {
                val dx = max(max(rect.left - px, 0f), px - rect.right)
                val dy = max(max(rect.top - py, 0f), py - rect.bottom)
                val distance = hypot(dx, dy)
                if (max(dx, dy) <= slop && distance < (nearest?.second ?: Float.POSITIVE_INFINITY)) nearest = index to distance
            }
        }
        return nearest?.first
    }

    override fun ownTouch(event: MotionEvent): Boolean {
        val index = event.actionIndex
        val pointer = event.getPointerId(index)
        when (event.actionMasked) {
            MotionEvent.ACTION_DOWN, MotionEvent.ACTION_POINTER_DOWN -> {
                // Any other pointer is the view's, or, when it takes none, the views' around it.
                val run = pressableRun(event.getX(index), event.getY(index)) ?: return super.ownTouch(event)
                val ignored = holdingLink?.get() != null
                runPointers[pointer] = RunPointer(run, ignored)
                if (!ignored) {
                    holdingLink = java.lang.ref.WeakReference(this)
                    pressedRun = run
                }
                return true
            }
            MotionEvent.ACTION_MOVE -> {
                for (at in 0 until event.pointerCount) {
                    val held = runPointers[event.getPointerId(at)]?.takeIf { !it.ignored } ?: continue
                    pressedRun = held.run.takeIf { pressableRun(event.getX(at), event.getY(at)) == it }
                }
            }
            MotionEvent.ACTION_UP, MotionEvent.ACTION_POINTER_UP -> {
                val held = runPointers.remove(pointer) ?: return super.ownTouch(event)
                // A tap: lifted over the run it went down on, not cancelled by a scroll view.
                if (!held.ignored && pressableRun(event.getX(index), event.getY(index)) == held.run &&
                    host?.contacts?.presses(pointer) != false
                ) {
                    runs[held.run].second?.let { host?.press(it) }
                }
                releaseLink()
                return true
            }
            MotionEvent.ACTION_CANCEL -> {
                runPointers.clear()
                releaseLink()
            }
        }
        return super.ownTouch(event)
    }

    /** Shows no run pressed and lets another text hold a link once no pointer here holds one. */
    private fun releaseLink() {
        if (runPointers.values.any { !it.ignored }) return
        pressedRun = null
        if (holdingLink?.get() === this) holdingLink = null
    }

    // A text leaving the window keeps no link held, which would leave every other link ignored.
    override fun onDetachedFromWindow() {
        super.onDetachedFromWindow()
        runPointers.clear()
        releaseLink()
    }

    // endregion

    /** The paragraph's style as layout measured it. */
    val textStyle: TextStyle
        get() {
            val size = (props["fontSize"]?.number ?: 14.0).toFloat()
            return TextStyle(
                family = props["fontFamily"]?.string.orEmpty(),
                size = size,
                weight = (props["fontWeight"]?.number ?: 400.0).toInt().coerceIn(1, 1000),
                italic = props["italic"]?.bool == true,
                lineHeight = props["lineHeight"]?.number?.toFloat() ?: (size * 1.2f),
                letterSpacing = (props["letterSpacing"]?.number ?: 0.0).toFloat(),
                alignment = when (props["textAlign"]?.string) {
                    "right" -> TextStyle.ALIGN_RIGHT
                    "center" -> TextStyle.ALIGN_CENTER
                    "justify" -> TextStyle.ALIGN_JUSTIFY
                    else -> TextStyle.ALIGN_LEFT
                },
                maxLines = props["numberOfLines"]?.number?.takeIf { it >= 1 }?.let { min(it, Int.MAX_VALUE.toDouble()).toInt() } ?: 0,
                runs = runs.map { it.first },
            )
        }

    /** Where the text box sits in the bounds, in pixels. */
    val textBox: RectF
        get() {
            val insets = props["textInsets"]?.numbers?.takeIf { it.size == 4 }?.map { it.toFloat() * density }
                ?: return RectF(0f, 0f, width.toFloat(), height.toFloat())
            return RectF(insets[3], insets[0], width - insets[1], height - insets[2])
        }

    /** The layout the view draws: the one measured for its text box (see [TextSystem.drawnLayout]). */
    val drawnLayout: TextLayout?
        get() {
            val host = host ?: return null
            val text = props["text"]?.string ?: return null
            val box = textBox
            return host.textSystem.drawnLayout(text, textStyle, max(0f, box.width()), max(0f, box.height()), host.density)
        }

    private val paint: TextPaint
        get() {
            val color = props["color"]?.color ?: 0xFF000000.toInt()
            val decoration = props["decoration"]?.takeIf { it["underline"]?.bool == true || it["lineThrough"]?.bool == true }
            val stroke = props["textStroke"]
            val shadow = props["textShadow"]
            return TextPaint(
                color = color,
                decoration = decoration?.let {
                    TextPaint.Decoration(
                        underline = it["underline"]?.bool == true,
                        lineThrough = it["lineThrough"]?.bool == true,
                        color = it["color"]?.color ?: color,
                        style = it["style"]?.string ?: "solid",
                    )
                },
                stroke = stroke?.get("width")?.number?.takeIf { it > 0 }?.let {
                    TextPaint.Stroke(it.toFloat(), stroke["color"]?.color ?: 0xFF000000.toInt())
                },
                shadow = shadow?.get("color")?.color?.let {
                    TextPaint.Shadow(
                        it,
                        (shadow["x"]?.number ?: 0.0).toFloat(),
                        (shadow["y"]?.number ?: 0.0).toFloat(),
                        (shadow["blur"]?.number ?: 0.0).toFloat(),
                    )
                },
            )
        }

    override fun refreshContent(change: Change) {
        if (change.touches(TEXT_KEYS + setOf("accessibilityLabel", "accessible", "onPress"))) linkProvider.textChanged()
    }

    override fun drawContent(canvas: Canvas) {
        var layout = drawnLayout ?: return
        val box = textBox
        val pressed = pressedRun
        val host = host
        if (pressed != null && host != null && pressed in layout.style.runs.indices) {
            // The same paragraph at the same width, its pressed run's colour faded.
            val runs = layout.style.runs.toMutableList()
            val color = runs[pressed].color ?: paint.color
            val alpha = ((color ushr 24) * PRESSED_RUN_OPACITY).roundToInt()
            runs[pressed] = runs[pressed].copy(color = (color and 0x00FFFFFF) or (alpha shl 24))
            layout = host.textSystem.layout(layout.text, layout.style.copy(runs = runs), layout.wrapWidth, layout.scale)
        }
        layout.draw(canvas, box.left, box.top, box.width(), paint)
    }

    // region Links

    /** While runs take presses, the virtual views of its parts and links in front of the paragraph's node. */
    override fun getAccessibilityNodeProvider(): AccessibilityNodeProvider? =
        if (pressableRuns.isEmpty()) super.getAccessibilityNodeProvider() else linkProvider

    override fun dispatchHoverEvent(event: MotionEvent): Boolean =
        linkProvider.hover(event) || super.dispatchHoverEvent(event)

    /** While runs take presses, the view's own node only holds its parts and links, which read the text. */
    override fun onInitializeAccessibilityNodeInfo(info: AccessibilityNodeInfo) {
        super.onInitializeAccessibilityNodeInfo(info)
        if (pressableRuns.isEmpty()) return
        info.contentDescription = null
        info.isClickable = false
        info.isFocusable = false
        info.isCheckable = false
        info.rangeInfo = null
        info.removeAction(AccessibilityNodeInfo.AccessibilityAction.ACTION_CLICK)
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) info.hintText = null
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.P) {
            info.isHeading = false
            info.isScreenReaderFocusable = false
        }
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) info.stateDescription = null
    }

    /**
     * What assistive technology reads of a text view whose runs take presses, in reading order:
     * each pressable run is a link of its own (its text as one clickable span, as
     * [LinkAccessibility] has it), framed by its glyphs (the union of their boxes when it wraps) and pressing the run; the
     * text between the links stays the view's, as parts that read and activate as the view. An
     * author's label reads as one part, before the links. The first part carries the view's
     * hint and value, so they are read once. Each is a virtual view of the text view.
     */
    inner class LinkProvider : AccessibilityNodeProvider() {
        /** The parts as last handed out, by virtual view id; rebuilt after the text changes. */
        private var parts: List<Part>? = null
        private var focused = HOST_VIEW_ID
        private var hovered = HOST_VIEW_ID

        /**
         * A link when [run] is set, otherwise a stretch of the view's own text (or its label). A
         * link's [span] lives as long as the part, so Android finds it again by its id.
         */
        inner class Part(val run: PressableRun?, val label: String, val bounds: Rect, val first: Boolean) {
            val span = run?.let { LinkAccessibility.span { press(this) } }
        }

        fun textChanged() {
            parts = null
        }

        /** The parts and links in reading order, each framed in the view's pixels. */
        fun parts(): List<Part> {
            parts?.let { return it }
            val text = props["text"]?.string.orEmpty()
            val layout = drawnLayout
            val box = textBox
            val built = ArrayList<Part>()
            fun frame(start: Int, end: Int): Rect? {
                val rects = layout?.rects(start, end, box.width()).orEmpty()
                if (rects.isEmpty()) return null
                val union = RectF(rects[0]).apply { for (rect in rects) union(rect) }
                union.offset(box.left, box.top)
                return Rect(floor(union.left).toInt(), floor(union.top).toInt(), ceil(union.right).toInt(), ceil(union.bottom).toInt())
            }
            val label = props["accessibilityLabel"]?.string
            val readsText = accessibleElement && label == null
            fun addPart(start: Int, end: Int) {
                val content = text.substring(start, end).trim()
                if (content.isEmpty()) return
                val bounds = frame(start, end) ?: return
                built.add(Part(null, content, bounds, first = built.none { it.run == null }))
            }
            if (accessibleElement && label != null) built.add(Part(null, label, Rect(0, 0, width, height), first = true))
            var cursor = 0
            for (run in pressableRuns.sortedBy { it.start }) {
                val start = run.start.coerceIn(cursor, text.length)
                val end = min(run.end, text.length)
                if (end <= start) continue
                val bounds = frame(start, end) ?: continue
                if (readsText && start > cursor) addPart(cursor, start)
                built.add(Part(run, text.substring(start, end), bounds, first = false))
                cursor = end
            }
            if (readsText && cursor < text.length) addPart(cursor, text.length)
            parts = built
            return built
        }

        override fun createAccessibilityNodeInfo(virtualViewId: Int): AccessibilityNodeInfo? {
            val view = this@TextNodeView
            if (virtualViewId == HOST_VIEW_ID) {
                val info = AccessibilityNodeInfo.obtain(view)
                onInitializeAccessibilityNodeInfo(info)
                for (index in parts().indices) info.addChild(view, index)
                return info
            }
            val part = parts().getOrNull(virtualViewId) ?: return null
            val info = AccessibilityNodeInfo.obtain(view, virtualViewId)
            info.packageName = context.packageName
            info.setParent(view)
            val run = part.run
            val span = part.span
            if (run != null && span != null) {
                // A link reads as its words, which are one clickable span; a description would be
                // read in their place, without the link.
                info.className = LinkAccessibility.CLASS_NAME
                info.text = LinkAccessibility.text(part.label, span)
            } else {
                info.contentDescription = part.label
                describePart(info, part)
            }
            @Suppress("DEPRECATION")
            info.setBoundsInParent(part.bounds)
            val location = IntArray(2)
            getLocationOnScreen(location)
            info.setBoundsInScreen(Rect(part.bounds).apply { offset(location[0], location[1]) })
            info.isVisibleToUser = isShown
            info.isEnabled = part.run != null || props["accessibilityState"]?.get("disabled")?.bool != true
            info.isFocusable = true
            if (part.run != null || handler("onPress") != null) {
                info.isClickable = true
                info.addAction(AccessibilityNodeInfo.AccessibilityAction.ACTION_CLICK)
            }
            if (focused == virtualViewId) {
                info.isAccessibilityFocused = true
                info.addAction(AccessibilityNodeInfo.AccessibilityAction.ACTION_CLEAR_ACCESSIBILITY_FOCUS)
            } else {
                info.addAction(AccessibilityNodeInfo.AccessibilityAction.ACTION_ACCESSIBILITY_FOCUS)
            }
            return info
        }

        /** A part of the view's own text reads with the view's role; the first also with its hint and value. */
        private fun describePart(info: AccessibilityNodeInfo, part: Part) {
            info.className = accessibilityClassName
            val role = props["accessibilityRole"]?.string
            if (role == "header" && Build.VERSION.SDK_INT >= Build.VERSION_CODES.P) info.isHeading = true
            if (!part.first) return
            props["accessibilityHint"]?.string?.let { hint ->
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) info.hintText = hint
            }
            accessibilityValue(props["accessibilityValue"], props["accessibilityState"])?.let { value ->
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
                    info.stateDescription = value
                } else {
                    info.contentDescription = "${part.label}, $value"
                }
            }
        }

        /** Presses what [part] stands for: its run for a link, the view for its own text. */
        private fun press(part: Part): Boolean {
            val host = host ?: return false
            host.press(part.run?.handler ?: handler("onPress") ?: return false)
            val index = parts().indexOf(part)
            if (index >= 0) send(index, AccessibilityEvent.TYPE_VIEW_CLICKED)
            return true
        }

        override fun performAction(virtualViewId: Int, action: Int, arguments: Bundle?): Boolean {
            if (virtualViewId == HOST_VIEW_ID) return performAccessibilityAction(action, arguments)
            val part = parts().getOrNull(virtualViewId) ?: return false
            return when (action) {
                AccessibilityNodeInfo.ACTION_CLICK -> press(part)
                AccessibilityNodeInfo.ACTION_ACCESSIBILITY_FOCUS -> {
                    if (focused == virtualViewId) return false
                    if (focused != HOST_VIEW_ID) send(focused, AccessibilityEvent.TYPE_VIEW_ACCESSIBILITY_FOCUS_CLEARED)
                    focused = virtualViewId
                    invalidate()
                    send(virtualViewId, AccessibilityEvent.TYPE_VIEW_ACCESSIBILITY_FOCUSED)
                    true
                }
                AccessibilityNodeInfo.ACTION_CLEAR_ACCESSIBILITY_FOCUS -> {
                    if (focused != virtualViewId) return false
                    focused = HOST_VIEW_ID
                    invalidate()
                    send(virtualViewId, AccessibilityEvent.TYPE_VIEW_ACCESSIBILITY_FOCUS_CLEARED)
                    true
                }
                else -> false
            }
        }

        /** Touch exploration over a part or a link reports it as hovered, so assistive technology focuses it. */
        fun hover(event: MotionEvent): Boolean {
            val manager = context.getSystemService(Context.ACCESSIBILITY_SERVICE) as? AccessibilityManager
            if (manager?.isEnabled != true || manager.isTouchExplorationEnabled.not() || pressableRuns.isEmpty()) return false
            val target = when (event.actionMasked) {
                MotionEvent.ACTION_HOVER_ENTER, MotionEvent.ACTION_HOVER_MOVE ->
                    parts().indexOfFirst { it.bounds.contains(event.x.toInt(), event.y.toInt()) }.takeIf { it >= 0 } ?: HOST_VIEW_ID
                else -> HOST_VIEW_ID
            }
            if (target != hovered) {
                val previous = hovered
                hovered = target
                if (target != HOST_VIEW_ID) send(target, AccessibilityEvent.TYPE_VIEW_HOVER_ENTER)
                if (previous != HOST_VIEW_ID) send(previous, AccessibilityEvent.TYPE_VIEW_HOVER_EXIT)
            }
            return target != HOST_VIEW_ID
        }

        private fun send(virtualViewId: Int, type: Int) {
            val manager = context.getSystemService(Context.ACCESSIBILITY_SERVICE) as? AccessibilityManager
            // Android refuses an event on the main thread while no service listens.
            if (manager?.isEnabled != true) return
            val parent = parent ?: return
            val part = parts().getOrNull(virtualViewId)
            val event = AccessibilityEvent.obtain(type)
            event.packageName = context.packageName
            event.className = if (part?.run != null) LinkAccessibility.CLASS_NAME else accessibilityClassName
            event.setSource(this@TextNodeView, virtualViewId)
            part?.let { if (it.run != null) event.text.add(it.label) else event.contentDescription = it.label }
            parent.requestSendAccessibilityEvent(this@TextNodeView, event)
        }
    }

    // endregion

    private companion object {
        /**
         * The text whose link a pointer holds: one link is pressed at a time, and a pointer going
         * down on any link meanwhile, in this text or another, is ignored. Main thread only.
         */
        var holdingLink: java.lang.ref.WeakReference<TextNodeView>? = null

        /** The props the paragraph is laid out and drawn from. */
        val TEXT_KEYS = setOf(
            "text", "fontFamily", "fontSize", "fontWeight", "italic", "lineHeight", "letterSpacing", "textAlign",
            "numberOfLines", "textInsets", "textRuns",
        )
    }
}

/** An `image` view: the loaded image in its resize mode, optionally tinted, clipped to the view's corners. */
internal class ImageNodeView(context: Context, nodeId: Int, kind: NodeKind, host: NodeHost?) : NodeView(context, nodeId, kind, host) {
    private val paint = Paint(Paint.ANTI_ALIAS_FLAG or Paint.FILTER_BITMAP_FLAG)

    /** Whether the image is loaded and shown. */
    val showsImage: Boolean get() = props["source"]?.string?.let { host?.image(it) } != null

    override fun imageLoaded(url: String) {
        if (props["source"]?.string == url) invalidate()
    }

    override fun drawContent(canvas: Canvas) {
        val url = props["source"]?.string ?: return
        val image = host?.image(url) ?: return
        val width = width.toFloat()
        val height = height.toFloat()
        if (width <= 0f || height <= 0f || image.width <= 0 || image.height <= 0) return
        val imageWidth = image.width.toFloat()
        val imageHeight = image.height.toFloat()
        val target = when (props["resizeMode"]?.string) {
            "cover", "contain" -> {
                val fit = if (props["resizeMode"]?.string == "cover") {
                    max(width / imageWidth, height / imageHeight)
                } else {
                    min(width / imageWidth, height / imageHeight)
                }
                centered(imageWidth * fit, imageHeight * fit, width, height)
            }
            // The image's pixels as logical pixels, as the engine sizes it.
            "center" -> centered(imageWidth * density, imageHeight * density, width, height)
            else -> RectF(0f, 0f, width, height)
        }
        paint.colorFilter = props["tintColor"]?.color?.let { PorterDuffColorFilter(it, PorterDuff.Mode.SRC_IN) }
        val saved = canvas.save()
        canvas.clipPath(decoration.shapePath)
        canvas.drawBitmap(image, null, target, paint)
        canvas.restoreToCount(saved)
    }

    private fun centered(width: Float, height: Float, boxWidth: Float, boxHeight: Float) =
        RectF((boxWidth - width) / 2, (boxHeight - height) / 2, (boxWidth + width) / 2, (boxHeight + height) / 2)
}

/**
 * A `path` view: SVG path data stretched from its view box to the frame, filled or stroked, with
 * its stroke's caps and joins, and trimmed to part of its outline.
 *
 * Style transitions change the colour, width and trim on every frame, so the geometry is parsed
 * and measured once per path, view box and size, and a trim only cuts the measured outline.
 */
internal class PathNodeView(context: Context, nodeId: Int, kind: NodeKind, host: NodeHost?) : NodeView(context, nodeId, kind, host) {
    private var parsed: Pair<String, Path>? = null

    /** The path stretched to the frame, and what it was stretched from. */
    internal var outline: PathOutline? = null
        private set
    private var outlineKey: List<Any?>? = null

    /** The path drawn, and the trim it was cut at (`null`: untrimmed). */
    private var shown: Path? = null
    private var shownTrim: Pair<Float, Float>? = null
    private val paint = Paint(Paint.ANTI_ALIAS_FLAG)

    /** The path the view draws, in its own pixels. */
    val shownPath: Path? get() = shown

    override fun refreshContent(change: Change) {
        val data = props["path"]?.string.orEmpty()
        val viewBox = props["viewBox"]?.numbers?.takeIf { it.size == 2 }
        val key = listOf(data, viewBox, width, height, density)
        var outline = outline
        if (outline == null || key != outlineKey) {
            val path = parsed?.takeIf { it.first == data }?.second ?: SvgPath.parse(data).also { parsed = data to it }
            val scaleX = viewBox?.get(0)?.takeIf { it > 0 }?.let { width / it.toFloat() } ?: density
            val scaleY = viewBox?.get(1)?.takeIf { it > 0 }?.let { height / it.toFloat() } ?: density
            val scaled = Path()
            path.transform(Matrix().apply { setScale(scaleX, scaleY) }, scaled)
            outline = PathOutline(scaled)
            this.outline = outline
            outlineKey = key
            shown = null
        }
        val start = props["pathTrimStart"]?.number
        val end = props["pathTrimEnd"]?.number
        val trim = if (start != null || end != null) {
            (start ?: 0.0).coerceIn(0.0, 1.0).toFloat() to (end ?: 1.0).coerceIn(0.0, 1.0).toFloat()
        } else {
            null
        }
        if (shown == null || trim != shownTrim) {
            shown = trim?.let { outline.trimmed(it.first, it.second) } ?: outline.path
            shownTrim = trim
        }
        paint.color = props["pathColor"]?.color ?: 0xFF000000.toInt()
        if (props["pathStyle"]?.string == "stroke") {
            paint.style = Paint.Style.STROKE
            paint.strokeWidth = (props["pathStrokeWidth"]?.number ?: 1.0).toFloat() * density
            paint.strokeCap = when (props["pathStrokeCap"]?.string) {
                "round" -> Paint.Cap.ROUND
                "square" -> Paint.Cap.SQUARE
                else -> Paint.Cap.BUTT
            }
            paint.strokeJoin = when (props["pathStrokeJoin"]?.string) {
                "round" -> Paint.Join.ROUND
                "bevel" -> Paint.Join.BEVEL
                else -> Paint.Join.MITER
            }
        } else {
            paint.style = Paint.Style.FILL
        }
    }

    override fun drawContent(canvas: Canvas) {
        shown?.let { canvas.drawPath(it, paint) }
    }
}

/** Core-provided policy in logical points. Key order is independent of paint order. */
internal data class PageStops(
    val distance: Double, val speed: Double, val slop: Double, val maximum: Double,
    val reversed: Boolean, val keys: List<Int>, val offsets: List<Double>,
) {
    fun logical(value: Double) = if (reversed) maximum - value else value

    fun release(index: Int, offset: Double, velocity: Double): Int {
        val delta = offset - offsets[index]
        if (abs(delta) < distance && (abs(velocity) < speed || delta * velocity < 0)) return index
        val direction = if (delta == 0.0) velocity else delta
        return (index + if (direction > 0) 1 else -1).coerceIn(keys.indices)
    }

    companion object {
        fun decode(value: PropValue): PageStops? {
            val a = value.numbers ?: return null
            if (a.size !in 7..205 || a.size % 2 == 0 || a[0] <= 0 || a[1] <= 0 || a[2] <= 0 ||
                a[3] < 0 || (a[4] != 0.0 && a[4] != 1.0)) return null
            val keys = ArrayList<Int>()
            val offsets = ArrayList<Double>()
            for (i in 5 until a.size step 2) {
                val id = a[i].toInt()
                val x = a[i + 1]
                if (id == 0 || id.toDouble() != a[i] || id in keys || x !in 0.0..a[3] ||
                    x <= (offsets.lastOrNull() ?: -1.0)) return null
                keys.add(id)
                offsets.add(x)
            }
            return PageStops(a[0], a[1], a[2], a[3], a[4] == 1.0, keys, offsets)
        }
    }
}

/**
 * A `scrollView`: the platform's own [ScrollView] or [HorizontalScrollView] along
 * `scrollDirection`, holding a content view of `contentSize` in which the subviews sit at their
 * frames. Offset, flings, edge effects, the scroll bar, wheel and keyboard scrolling,
 * accessibility scroll actions and nested scrolling are the platform's.
 */
internal class ScrollNodeView(context: Context, nodeId: Int, kind: NodeKind, host: NodeHost?) : NodeView(context, nodeId, kind, host) {
    private var pages: PageStops? = null
    private var index = 0
    val settledKey: Int? get() = pages?.keys?.get(index)
    var onPageSettled: ((Int) -> Unit)? = null
    var onScrollSample: ((ScrollNodeView) -> Unit)? = null

    fun cancelPageMotion() {
        if (pages != null) settle(index, animate = false)
    }

    fun releaseMotion() {
        interrupt()
        onPageSettled = null
        onScrollSample = null
    }
    var offset = 0.0
        private set
    var progress = 0.0
        private set
    var velocity = 0.0
        private set
    private var lastTime = 0L
    private var snap: ValueAnimator? = null
    private var tracker: VelocityTracker? = null
    private var pointer = -1
    private var downX = 0f
    private var downY = 0f
    private var locked: Boolean? = null
    val horizontal get() = scroller is HorizontalScrollView

    /**
     * Whether it scrolls now. One that scrolls only when needed is a plain view while its content
     * fits: it doesn't move, clip, or take a touch.
     */
    val scrolls: Boolean get() = props["scrolls"]?.bool != false

    /** Whether the content is at its start: at the left or the top. */
    val atStart: Boolean get() = !(if (horizontal) scroller.canScrollHorizontally(-1) else scroller.canScrollVertically(-1))

    /** Whether the content is at its end, as content that fits always is. */
    val atEnd: Boolean get() = !(if (horizontal) scroller.canScrollHorizontally(1) else scroller.canScrollVertically(1))

    /** Whether the scroll view leaves [event] alone until it is settled who moves with the touch. */
    private fun waits(event: MotionEvent) =
        event.actionMasked == MotionEvent.ACTION_MOVE && host?.contacts?.holds(this) == true

    // Platform flings lack an end callback. Publish rest after the final
    // change, cancelling the pending notification on every further sample.
    private val idle = Runnable {
        velocity = 0.0
        lastTime = 0
        onScrollSample?.invoke(this)
    }

    private fun sample() {
        val now = SystemClock.uptimeMillis()
        val point = (if (horizontal) scroller.scrollX else scroller.scrollY) / density.toDouble()
        val next = pages?.logical(point) ?: point
        if (lastTime != 0L && now > lastTime) velocity = (next - offset) * 1000 / (now - lastTime)
        lastTime = now
        offset = next
        val maximum = pages?.maximum ?: (if (horizontal) content.width - width else content.height - height) / density.toDouble()
        progress = if (maximum > 0) (next / maximum).coerceIn(0.0, 1.0) else 0.0
        if (pages == null && velocity != 0.0 && isAttachedToWindow) {
            removeCallbacks(idle)
            postOnAnimationDelayed(idle, 40)
        }
        onScrollSample?.invoke(this)
        host?.scrolled(this)
    }

    private fun interrupt() {
        removeCallbacks(idle)
        val moving = snap
        snap = null
        moving?.cancel()
        tracker?.recycle()
        tracker = null
        pointer = -1
        velocity = 0.0
        lastTime = 0
    }

    override fun onDetachedFromWindow() {
        interrupt()
        super.onDetachedFromWindow()
    }

    fun page(forward: Boolean): Boolean {
        val stops = pages ?: return false
        val next = index + if (forward) 1 else -1
        if (next !in stops.keys.indices) return false
        settle(next)
        return true
    }

    private fun settle(next: Int, animate: Boolean = true) {
        interrupt()
        val stops = pages ?: return
        val start = if (horizontal) scroller.scrollX else scroller.scrollY
        val end = (stops.logical(stops.offsets[next]) * density).roundToInt()
        fun move(x: Int) = if (horizontal) scroller.scrollTo(x, 0) else scroller.scrollTo(0, x)
        fun finish() {
            velocity = 0.0
            lastTime = 0
            if (index != next && (if (horizontal) scroller.scrollX else scroller.scrollY) == end) {
                index = next
                onPageSettled?.invoke(stops.keys[index])
                scroller.sendAccessibilityEvent(AccessibilityEvent.TYPE_VIEW_SCROLLED)
            }
            onScrollSample?.invoke(this)
        }
        if (!animate || start == end || (Build.VERSION.SDK_INT >= 26 && !ValueAnimator.areAnimatorsEnabled())) {
            move(end)
            finish()
            return
        }
        val animation = ValueAnimator.ofInt(start, end)
        snap = animation
        animation.duration = 260
        animation.interpolator = DecelerateInterpolator()
        animation.addUpdateListener { move(it.animatedValue as Int) }
        animation.addListener(object : AnimatorListenerAdapter() {
            override fun onAnimationEnd(animator: Animator) {
                if (snap !== animator) return
                snap = null
                finish()
            }
        })
        animation.start()
    }

    override fun dispatchTouchEvent(event: MotionEvent): Boolean {
        val stops = pages ?: return super.dispatchTouchEvent(event)
        if (event.actionMasked == MotionEvent.ACTION_DOWN) {
            interrupt()
            pointer = event.getPointerId(0)
            downX = event.x
            downY = event.y
            locked = null
            tracker = VelocityTracker.obtain()
        }
        tracker?.addMovement(event)
        val at = event.findPointerIndex(pointer)
        if (at >= 0 && event.actionMasked == MotionEvent.ACTION_MOVE && locked == null && !waits(event)) {
            val dx = abs(event.getX(at) - downX)
            val dy = abs(event.getY(at) - downY)
            if (max(dx, dy) >= stops.slop * density) {
                locked = if (horizontal) dx > dy else dy > dx
                if (locked == true) parent?.requestDisallowInterceptTouchEvent(true)
            }
        }
        val handled = super.dispatchTouchEvent(event)
        val action = event.actionMasked
        if (action == MotionEvent.ACTION_CANCEL || action == MotionEvent.ACTION_UP ||
            (action == MotionEvent.ACTION_POINTER_UP && at == event.actionIndex)) {
            tracker?.computeCurrentVelocity(1000)
            val speed = tracker?.let { if (horizontal) it.getXVelocity(pointer) else it.getYVelocity(pointer) } ?: 0f
            val logical = speed / density.toDouble() * (if (stops.reversed) 1 else -1)
            settle(if (action == MotionEvent.ACTION_UP && locked == true && at >= 0) stops.release(index, offset, logical) else index)
        }
        return handled
    }

    override fun dispatchKeyEvent(event: KeyEvent): Boolean {
        val stops = pages
        if (stops != null && event.action == KeyEvent.ACTION_DOWN) {
            when (event.keyCode) {
                KeyEvent.KEYCODE_PAGE_DOWN -> return page(true)
                KeyEvent.KEYCODE_PAGE_UP -> return page(false)
                KeyEvent.KEYCODE_DPAD_LEFT -> if (horizontal) return page(stops.reversed)
                KeyEvent.KEYCODE_DPAD_RIGHT -> if (horizontal) return page(!stops.reversed)
                KeyEvent.KEYCODE_DPAD_UP -> if (!horizontal) return page(false)
                KeyEvent.KEYCODE_DPAD_DOWN -> if (!horizontal) return page(true)
            }
        }
        return super.dispatchKeyEvent(event)
    }

    private val content = ScrollContent(context)
    /** The platform scroll view. */
    var scroller: FrameLayout = scroller(horizontal = false)
        private set

    init {
        addView(scroller)
    }

    override val contentHost: ViewGroup get() = content

    override val clipsWithContainer: Boolean get() = false

    private fun scroller(horizontal: Boolean): FrameLayout =
        (if (horizontal) object : HorizontalScrollView(context) {
            override fun onInterceptTouchEvent(event: MotionEvent): Boolean =
                scrolls && !waits(event) && (pages == null || event.actionMasked != MotionEvent.ACTION_MOVE || locked == true) &&
                    super.onInterceptTouchEvent(event)
            override fun onTouchEvent(event: MotionEvent): Boolean = scrolls && (waits(event) || super.onTouchEvent(event))
            override fun fling(velocityX: Int) { if (pages == null) super.fling(velocityX) }
        } else object : ScrollView(context) {
            override fun onInterceptTouchEvent(event: MotionEvent): Boolean =
                scrolls && !waits(event) && (pages == null || event.actionMasked != MotionEvent.ACTION_MOVE || locked == true) &&
                    super.onInterceptTouchEvent(event)
            override fun onTouchEvent(event: MotionEvent): Boolean = scrolls && (waits(event) || super.onTouchEvent(event))
            override fun fling(velocityY: Int) { if (pages == null) super.fling(velocityY) }
        }).apply {
            accessibilityDelegate = object : View.AccessibilityDelegate() {
                override fun onInitializeAccessibilityNodeInfo(host: View, info: AccessibilityNodeInfo) {
                    super.onInitializeAccessibilityNodeInfo(host, info)
                    if (!scrolls) info.className = View::class.java.name
                }

                override fun performAccessibilityAction(host: View, action: Int, args: Bundle?): Boolean {
                    if (pages != null) when (action) {
                        AccessibilityNodeInfo.ACTION_SCROLL_FORWARD -> return page(true)
                        AccessibilityNodeInfo.ACTION_SCROLL_BACKWARD -> return page(false)
                    }
                    return super.performAccessibilityAction(host, action, args)
                }
            }
            isNestedScrollingEnabled = true
            addView(content)
            setOnScrollChangeListener { _, _, _, _, _ -> sample() }
        }

    override fun refreshContent(change: Change) {
        if (!change.touches(setOf("scrollDirection", "showsIndicator", "contentSize", "pageStops", "scrolls"))) return
        val horizontal = props["scrollDirection"]?.string == "horizontal"
        val updated = props["pageStops"]?.let(PageStops::decode)
        val reset = updated != pages || horizontal != this.horizontal
        if (reset) {
            interrupt()
            val key = settledKey
            pages = updated
            index = updated?.keys?.indexOf(key)?.coerceAtLeast(0) ?: 0
        }
        if (horizontal != (scroller is HorizontalScrollView)) {
            scroller.removeView(content)
            removeView(scroller)
            scroller = scroller(horizontal)
            addView(scroller)
        }
        val indicator = props["showsIndicator"]?.bool != false
        scroller.isVerticalScrollBarEnabled = indicator && !horizontal
        scroller.isHorizontalScrollBarEnabled = indicator && horizontal
        scroller.clipChildren = scrolls
        scroller.clipToPadding = scrolls
        scroller.isFocusable = scrolls
        if (!scrolls) scroller.scrollTo(0, 0)
        val size = props["contentSize"]?.numbers?.takeIf { it.size == 2 }
        // At least the viewport, so that every point in it reaches the content.
        content.extentWidth = max(width, ((size?.get(0) ?: 0.0) * density).roundToInt())
        content.extentHeight = max(height, ((size?.get(1) ?: 0.0) * density).roundToInt())
        layoutScroller()
        if (reset && pages != null) {
            settle(index, animate = false)
            sample()
        }
    }

    override fun onLayout(changed: Boolean, l: Int, t: Int, r: Int, b: Int) = layoutScroller()

    private fun layoutScroller() {
        // Measured again for a changed extent, without asking the views above for a layout.
        content.forceLayout()
        scroller.forceLayout()
        scroller.measure(MeasureSpec.makeMeasureSpec(width, MeasureSpec.EXACTLY), MeasureSpec.makeMeasureSpec(height, MeasureSpec.EXACTLY))
        scroller.layout(0, 0, width, height)
    }

    /** The scroll view takes a touch anywhere in its bounds, its subviews only there. */
    override fun touchTarget(x: Float, y: Float): View? {
        if (pointerEvents == "box-only") return null
        if (!scrolls) return if (hitTestChildren(x, y) == null) null else scroller
        if (!inside(x, y)) return null
        if (pointerEvents == "box-none" && hitTestChildren(x, y) == null) return null
        return scroller
    }

    override fun hitTestChildren(x: Float, y: Float): NodeView? {
        if (scrolls && !inside(x, y)) return null
        val point = floatArrayOf(x, y)
        toChild(this, scroller, point)
        toChild(scroller, content, point)
        return touchedChild(content, childNodes, point[0], point[1])?.second
    }

    override fun dispatchDraw(canvas: Canvas) {
        if (!scrolls) return super.dispatchDraw(canvas)
        val saved = canvas.save()
        canvas.clipPath(decoration.shapePath)
        super.dispatchDraw(canvas)
        canvas.restoreToCount(saved)
    }

    /** The scrolled content: [extentWidth] × [extentHeight] pixels, holding the subviews. */
    private class ScrollContent(context: Context) : NodeHolder(context) {
        var extentWidth = 0
        var extentHeight = 0

        override fun onMeasure(widthMeasureSpec: Int, heightMeasureSpec: Int) = setMeasuredDimension(extentWidth, extentHeight)
    }
}
