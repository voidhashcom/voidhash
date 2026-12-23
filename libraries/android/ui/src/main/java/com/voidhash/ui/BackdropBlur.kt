package com.voidhash.ui

import android.annotation.TargetApi
import android.graphics.Canvas
import android.graphics.Color
import android.graphics.Matrix
import android.graphics.Paint
import android.graphics.RectF
import android.graphics.RenderEffect
import android.graphics.RenderNode
import android.graphics.Shader
import android.os.Build
import android.view.View
import android.view.ViewGroup
import kotlin.math.abs
import kotlin.math.ceil
import kotlin.math.max
import kotlin.math.roundToInt

/** A view group between the flow's root and a view with a `backdropBlur`, that can paint again what is under that view. */
internal interface PaintsUnder {
    /** Paints this view's own drawing and the subviews below [child], as they are on screen. */
    fun paintUnder(canvas: Canvas, child: View)
}

/**
 * `backdropBlur` of one view: what the flow painted before it, blurred within its border box,
 * under its own background.
 *
 * From API 31 the graphics processor blurs a second drawing of the views behind. That drawing
 * refers to their recorded content, so it costs no layout and repeats none of their code. It is
 * recorded again only when something behind the view changed ([changedBehind]).
 *
 * Where that is not possible (API 30 and older, a canvas in software, no memory left for it) the
 * view gets a nearly solid tint of its own fill instead, so that what is on it stays readable. A
 * view with nothing to read on it, such as one that dims the screen, keeps to its fill.
 */
internal class BackdropBlur(private val view: NodeView) {
    /** The blur's standard deviation in logical pixels. */
    var sigma = 0f

    /** Pixels of the view per pixel of the blurred drawing; 0 without memory for one. */
    var reduction = 1
        private set

    private var holdsContent = false
    private var blurred: BlurredBehind? = null
    private val tint = Paint(Paint.ANTI_ALIAS_FLAG)

    /** Views that were nowhere near this one when they last changed. */
    private val away = HashSet<View>()
    private var invalidating = false

    /**
     * Takes the blur's memory from [budget]. A blurred picture holds no detail finer than its
     * blur, so a strong blur is drawn small and enlarged; a view too large for the budget is drawn
     * smaller still, before the blur is given up. A view that is not on screen (`null`) keeps the
     * smallest drawing, ready to come into view. Also looks whether anything on the view needs the
     * tint, should that be drawn instead.
     */
    fun fit(budget: FlowSurfaceBudget?, density: Float) {
        var next = naturalReduction(sigma * density)
        if (budget == null) {
            next = MAX_REDUCTION
        } else {
            while (!budget.admit(ceilDiv(view.width, next), ceilDiv(view.height, next), 0.0)) {
                if (next == MAX_REDUCTION) {
                    next = 0
                    break
                }
                next *= 2
            }
        }
        val content = view.kind == NodeKind.TEXT_INPUT || holdsContent(view)
        if (next == reduction && content == holdsContent) return
        reduction = next
        holdsContent = content
        view.invalidate()
    }

    /** Paints the blur, or the tint in its place, below the view's own decoration. */
    fun draw(canvas: Canvas, density: Float) {
        if (sigma <= 0f || view.width <= 0 || view.height <= 0) return
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.S && canvas.isHardwareAccelerated && reduction > 0) {
            val node = blurred ?: BlurredBehind(view).also { blurred = it }
            if (node.record(sigma * density, reduction)) {
                val saved = canvas.save()
                canvas.clipPath(view.shapePath)
                node.draw(canvas)
                canvas.restoreToCount(saved)
            }
            return
        }
        if (!holdsContent) return
        tint.color = standInTint(view, sigma)
        if (Color.alpha(tint.color) > 0) canvas.drawPath(view.shapePath, tint)
    }

    /**
     * [target], a view of the same tree, changed or moved: draws the blur again when that can show
     * through it. What is in this view or painted after it cannot.
     */
    fun changedBehind(target: View) {
        if (invalidating || sigma <= 0f || !isBehind(target)) return
        if (target is NodeView && target.paintsNearItsFrame) {
            if (!nearThis(target)) {
                // Away before the change and after it. The first time, where it was is unknown.
                if (!away.add(target)) return
            } else {
                away.remove(target)
            }
        } else {
            // It may have moved any number of views.
            away.clear()
        }
        invalidating = true
        view.invalidate()
        invalidating = false
    }

    /** Whether [target] holds this view or is painted before it. */
    private fun isBehind(target: View): Boolean {
        val above = HashSet<View>()
        var current: View? = target
        while (current != null) {
            if (current === view) return target === view
            above.add(current)
            current = current.parent as? View
        }
        var child: View = view
        while (true) {
            val parent = child.parent as? ViewGroup ?: return false
            if (parent in above) {
                if (parent === target) return true
                for (index in 0 until parent.childCount) {
                    val sibling = parent.getChildAt(index)
                    if (sibling === child) return false
                    if (sibling in above) return true
                }
                return false
            }
            child = parent
        }
    }

    private fun nearThis(target: NodeView): Boolean {
        val reach = target.paintReach
        val theirs = RectF(-reach, -reach, target.width + reach, target.height + reach)
        val ours = RectF(0f, 0f, view.width.toFloat(), view.height.toFloat())
        matrixToRoot(target).mapRect(theirs)
        matrixToRoot(view).mapRect(ours)
        return RectF.intersects(theirs, ours)
    }

    companion object {
        const val MAX_REDUCTION = 8

        /** How opaque the stand-in and the view's fill are together, at full strength. */
        const val STAND_IN_OPACITY = 0.9f

        /** The blur from which the stand-in has its full strength, in logical pixels. */
        const val STAND_IN_FULL_SIGMA = 8f

        private fun ceilDiv(value: Int, by: Int) = (value + by - 1) / by

        /** The coarsest drawing in which a blur of [sigma] pixels still spans four. */
        fun naturalReduction(sigma: Float): Int {
            var reduction = 1
            while (reduction < MAX_REDUCTION && sigma / (reduction * 2) >= 4f) reduction *= 2
            return reduction
        }

        /** Whether text, a picture or a field lies on [view] with no solid or blurred view between them. */
        private fun holdsContent(view: NodeView): Boolean = view.childNodes.any { child ->
            child.visibility == View.VISIBLE && when (child.kind) {
                NodeKind.TEXT, NodeKind.PATH, NodeKind.IMAGE, NodeKind.EXTERNAL, NodeKind.TEXT_INPUT -> true
                else -> child.backdropBlur == null &&
                    (fillColor(child.props)?.let(Color::alpha) ?: 0) < STAND_IN_OPACITY * 255 && holdsContent(child)
            }
        }

        /**
         * What goes under [view]'s fill in place of a blur of [sigma]: the fill's own colour, as
         * opaque as makes the two [STAND_IN_OPACITY], less for a slight blur, so a blur that grows
         * brings the tint in gradually. A view without a fill takes the colour of the nearest one
         * it lies on.
         */
        fun standInTint(view: NodeView, sigma: Float): Int {
            val own = fillColor(view.props)
            val color = own
                ?: generateSequence(view.parentNode) { it.parentNode }.firstNotNullOfOrNull { fillColor(it.props) }
                ?: Color.WHITE
            val fill = if (own == null) 0f else Color.alpha(own) / 255f
            val wanted = STAND_IN_OPACITY * (sigma / STAND_IN_FULL_SIGMA).coerceIn(0f, 1f)
            if (fill >= wanted) return Color.TRANSPARENT
            val alpha = 1f - (1f - wanted) / (1f - fill)
            return Color.argb((alpha * 255).roundToInt(), Color.red(color), Color.green(color), Color.blue(color))
        }

        /** The colour a view's fill comes to, a gradient's on average; `null` when it has none. */
        private fun fillColor(props: Map<String, PropValue>): Int? {
            val solid = props["backgroundColor"]?.color?.takeIf { Color.alpha(it) > 0 }
            val stops = props["backgroundGradient"]?.get("colors")?.numbers.orEmpty().map { rgbaColor(it) }
            val weight = stops.sumOf { Color.alpha(it) }
            if (weight == 0) return solid
            fun mean(channel: (Int) -> Int) = stops.sumOf { channel(it) * Color.alpha(it) } / weight
            val gradient = weight / stops.size / 255f
            val under = if (solid == null) 0f else Color.alpha(solid) / 255f
            val both = 1f - (1f - gradient) * (1f - under)
            return Color.argb((both * 255).roundToInt(), mean(Color::red), mean(Color::green), mean(Color::blue))
        }

        /** Takes a point in [view]'s pixels to the topmost view over it. */
        fun matrixToRoot(view: View): Matrix {
            val matrix = Matrix()
            var current = view
            while (true) {
                matrix.postConcat(current.matrix)
                val parent = current.parent as? View ?: return matrix
                matrix.postTranslate((current.left - parent.scrollX).toFloat(), (current.top - parent.scrollY).toFloat())
                current = parent
            }
        }
    }
}

/** What is painted before [view], drawn a second time through a blur. */
@TargetApi(Build.VERSION_CODES.S)
private class BlurredBehind(private val view: NodeView) {
    private val node = RenderNode("backdropBlur")
    private var effect = 0f

    /** The part of the view the drawing covers, in the view's pixels. */
    private val part = RectF()

    /**
     * Records the views behind at a [reduction]th of their size, blurred by [sigma] pixels of the
     * view; `false` when nothing is behind it: it is squeezed to nothing or outside the flow.
     */
    fun record(sigma: Float, reduction: Int): Boolean {
        val toView = Matrix()
        val inRoot = Matrix()
        val path = generateSequence<View>(view) { if ((it as? NodeView)?.nodeId == 0) null else it.parent as? View }.toList().asReversed()
        for (index in 1 until path.size) place(inRoot, path[index - 1], path[index])
        if (!inRoot.invert(toView)) return false

        // Only the part inside the flow: past its edge nothing is painted, and that would thin out
        // the blur of a view partly outside, such as one sliding in.
        part.set(0f, 0f, path[0].width.toFloat(), path[0].height.toFloat())
        toView.mapRect(part)
        if (!part.intersect(0f, 0f, view.width.toFloat(), view.height.toFloat())) return false
        node.setPosition(0, 0, ceil(part.width() / reduction).toInt(), ceil(part.height() / reduction).toInt())
        val reduced = sigma / reduction
        if (reduced != effect) {
            effect = reduced
            val radius = BoxDecoration.blurMaskRadius(reduced * 2).coerceAtLeast(0.01f)
            // Mirrored at the edges, as browsers do: a colour outside the view never bleeds in.
            node.setRenderEffect(RenderEffect.createBlurEffect(radius, radius, Shader.TileMode.MIRROR))
        }
        val canvas = node.beginRecording()
        try {
            // Stretched to whole pixels, so that none at the far edges is half empty.
            canvas.scale(node.width / part.width(), node.height / part.height())
            canvas.translate(-part.left, -part.top)
            canvas.concat(toView)
            for (index in 0 until path.size - 1) {
                val current = path[index]
                if (index > 0) {
                    val matrix = Matrix()
                    place(matrix, path[index - 1], current)
                    canvas.concat(matrix)
                }
                // A group's opacity and blend mode hold for what it paints here too.
                val paint = NodeView.blendPaint((current as? NodeView)?.props?.get("blendMode")?.string)
                if (paint != null || current.alpha < 1f) {
                    canvas.saveLayer(null, (paint ?: Paint()).apply { alpha = (current.alpha * 255).roundToInt() })
                }
                (current as? PaintsUnder)?.paintUnder(canvas, path[index + 1])
            }
        } finally {
            node.endRecording()
        }
        return true
    }

    fun draw(canvas: Canvas) {
        canvas.translate(part.left, part.top)
        canvas.scale(part.width() / node.width, part.height() / node.height)
        canvas.drawRenderNode(node)
    }

    /** Adds to [matrix] the way from [child]'s pixels to those of [parent], where [child] is shown. */
    private fun place(matrix: Matrix, parent: View, child: View) {
        matrix.preTranslate((child.left - parent.scrollX).toFloat(), (child.top - parent.scrollY).toFloat())
        matrix.preConcat(child.matrix)
    }
}

/** Whether the view, one without subviews, paints only within [paintReach] of its frame. */
private val NodeView.paintsNearItsFrame: Boolean
    get() = childNodes.isEmpty() && kind != NodeKind.EXTERNAL && kind != NodeKind.SCROLL_VIEW

/** How far outside its frame a view's shadows, outline, blur and glyphs reach, in pixels. */
private val NodeView.paintReach: Float
    get() {
        val shadows = props["shadows"]?.array.orEmpty().maxOfOrNull { shadow ->
            fun length(key: String) = abs(shadow[key]?.number ?: 0.0)
            length("blur") * 2 + length("spread") + max(length("x"), length("y"))
        } ?: 0.0
        val outline = props["outline"]?.let { (it["width"]?.number ?: 0.0) + (it["offset"]?.number ?: 0.0) } ?: 0.0
        val blur = (props["layerBlur"]?.number ?: 0.0) * 3
        val glyphs = if (kind == NodeKind.TEXT || kind == NodeKind.PATH) 8.0 else 0.0
        val density = host?.density ?: resources.displayMetrics.density
        return ceil((max(shadows, outline) + blur + glyphs + 1) * density).toFloat()
    }
