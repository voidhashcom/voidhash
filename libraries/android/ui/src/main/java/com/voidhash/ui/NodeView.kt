@file:OptIn(ExperimentalNativeComponents::class)

package com.voidhash.ui

import android.content.Context
import android.graphics.Bitmap
import android.graphics.BlendMode
import android.graphics.Canvas
import android.graphics.Color
import android.graphics.Matrix
import android.graphics.Paint
import android.graphics.Path
import android.graphics.PorterDuff
import android.graphics.PorterDuffXfermode
import android.graphics.Rect
import android.graphics.RenderEffect
import android.graphics.Shader
import android.os.Build
import android.os.Bundle
import android.view.KeyEvent
import android.view.MotionEvent
import android.view.View
import android.view.ViewGroup
import android.view.accessibility.AccessibilityEvent
import android.view.accessibility.AccessibilityNodeInfo
import java.text.NumberFormat
import kotlin.math.atan2
import kotlin.math.hypot
import kotlin.math.roundToInt

/** The node kinds of batch version 1 (views protocol, "Node kinds"). */
internal enum class NodeKind(val code: Int) {
    VIEW(1),
    TEXT(2),
    PRESSABLE(3),
    SAFE_AREA(4),
    SCROLL_VIEW(5),
    PATH(6),
    IMAGE(7),
    EXTERNAL(8),
    TEXT_INPUT(9),
    STACK(10),
    SCREEN(11),
    ;

    companion object {
        /** The kind of [code]; a kind this host does not know shows a plain view. */
        fun of(code: Int): NodeKind = values().firstOrNull { it.code == code } ?: VIEW
    }
}

/** What node views need from the view hosting the tree: shared resources, and the way back to the core. */
internal interface NodeHost {
    val textSystem: TextSystem
    val supportsAdjustments: Boolean get() = false

    /** Device pixels per logical pixel. */
    val density: Float

    /** A loaded image, `null` until it is. */
    fun image(url: String): Bitmap?

    fun press(handler: Long)

    /**
     * Reports a raw pointer event to [handler], at [x], [y] in the view's logical pixels. [presses]
     * is false for a pointer that moved a layer, which presses nothing when it lifts.
     */
    fun pointer(handler: Long, pointerId: Long, phase: Int, x: Float, y: Float, presses: Boolean)

    /** Settles which layer or scroll view moves with a touch. */
    val contacts: FlowContacts? get() = null

    /** The dragged layer a touch on scroll view [node] may go to. */
    fun dragAround(node: Int): DragAround? = null

    /** The movements of a touch on [node] that a layer takes: `AXIS_` bits. */
    fun contactAxes(node: Int): Int = 0

    /** Runs a frame, which delivers what [contacts] keeps for it. */
    fun nextFrame() {}

    /** Gives a touch a scroll view had to the layer with [handler]; the points are in its view's logical pixels. Whether it took it. */
    fun handOver(handler: Long, pointerId: Long, fromX: Float, fromY: Float, x: Float, y: Float): Boolean = false

    /** What the core does with a reported touch. */
    fun contactClaim(pointerId: Long): ContactClaim = ContactClaim.ENDED

    fun sampleTime(millis: Long) {}

    /** An id for a pointer that went down, never reported before. */
    fun newPointerId(): Long

    fun accessibilityAction(handler: Long, name: String): Boolean

    /** Returns true only when the focused control consumed the arrow. */
    fun arrow(node: Int, key: String): Boolean = false

    /** The platform gave [field] the keyboard. */
    fun textFocused(field: TextInputNodeView)

    /** The platform took the keyboard from [field] and gave it to no other field. */
    fun textBlurred(field: TextInputNodeView)

    /**
     * [field] changed to [state], by [edit] when the platform named it (`text_edited`), else by
     * an edit it did not name or a moved selection (`text_changed`); returns its revision after
     * the change, `null` when the core has no such field.
     */
    fun textChanged(field: TextInputNodeView, state: TextFieldState, edit: TextEdit?, byUser: Boolean): Long?

    /** [field]'s return key, as `text_action` names it. */
    fun textAction(field: TextInputNodeView, action: String)

    /** The factory the app provides native component [renderer] with, or `null`. */
    fun componentFactory(renderer: String): NativeComponentFactory?

    /** An `external` view names [renderer], which the app does not provide: it shows nothing. */
    fun componentMissing(renderer: String)

    /** The native component of `external` view [nodeId] emitted [name] with [payload], a JSON object. */
    fun componentEvent(nodeId: Int, name: String, payload: String)

    /** The native component of `external` view [nodeId] wrote its prop [key], [value] the new value's JSON. */
    fun componentWrite(nodeId: Int, key: String, value: String)

    /**
     * The native component of `external` view [nodeId] wants [width] × [height] in logical
     * pixels; `NaN` leaves an axis to the layout.
     */
    fun componentSize(nodeId: Int, width: Float, height: Float)

    /** The content of scroll view [node] moved. */
    fun scrolled(node: NodeView) {}
}

/**
 * One view of the tree: frame, transform, opacity, decoration, clipping, hit-testing and
 * accessibility. Kinds with their own content subclass it.
 *
 * Frames arrive in logical pixels and are laid out in device pixels; the transform's pivot is the
 * view's top-left corner, as the protocol defines it. Children may draw outside their bounds
 * (shadows, outlines, overflow) unless a view `clips`. Touches travel through Android's dispatch;
 * each view hands them to the subview [hitTest] picks (see [TouchDispatch]), so that subviews
 * outside a parent's bounds take touches as on the web.
 */
internal open class NodeView(context: Context, val nodeId: Int, val kind: NodeKind, val host: NodeHost?) : ViewGroup(context), PaintsUnder {
    val props = HashMap<String, PropValue>()

    /** The frame in the parent, before the transform. */
    var nodeFrame: ViewFrame = ViewFrame.ZERO
        private set

    /** Subviews in paint order. */
    val childNodes = ArrayList<NodeView>()
    var parentNode: NodeView? = null

    protected val decoration = BoxDecoration()

    /** What a live region last read, to announce only changes. */
    var spokenLiveText: String? = null

    /** The `accessibilityActions` ids handed to assistive technology, by action name. */
    private var actionIds = emptyMap<Int, String>()

    /** Prop keys merged since the last [refresh], and whether it is the first. */
    private val pendingKeys = HashSet<String>()
    private var pendingEverything = true

    /**
     * What changed on the view, so that a refresh rebuilds only that: style transitions change
     * a few props on every frame.
     */
    class Change(private val keys: Set<String>, private val resized: Boolean, private val everything: Boolean) {
        /** Whether any of [keys] changed, or the size when [orSize]. */
        fun touches(keys: Set<String>, orSize: Boolean = true): Boolean =
            everything || (orSize && resized) || keys.any { it in this.keys }

        companion object {
            /** Only the size changed. */
            val RESIZED = Change(emptySet(), resized = true, everything = false)
        }
    }

    /** Screen transitions' part of the view's state, over what its props say. */
    var navigation = NavigationState()
        private set

    /** The drags and backdrop taps of a presentation's host, which see its touches first. */
    var screenGestures: ScreenGestures? = null

    /** The translation the `transform` prop asks for, in pixels, before [navigation]'s offset. */
    private var transformX = 0f
    private var transformY = 0f
    private var dimPaint: Paint? = null

    /** Blurs what is behind the view while it has a `backdropBlur`. */
    var backdropBlur: BackdropBlur? = null
        private set

    /**
     * What screen transitions set on a view (a screen, a presentation's stack, a shared
     * element), kept apart from its props so a batch's [refresh] does not undo it. Offsets are
     * logical pixels.
     */
    data class NavigationState(
        /** Moves the view after its `transform`. */
        val offsetX: Float = 0f,
        val offsetY: Float = 0f,
        /** Multiplies its `opacity`. */
        val alpha: Float = 1f,
        /** A presentation's backdrop: black at this opacity over the view, under its subviews. */
        val dim: Float = 0f,
        /** Another screen covers it, or it is on its way out: it takes no touches. */
        val covered: Boolean = false,
        /** The screen covering it hides it from assistive technology. */
        val hiddenFromAccessibility: Boolean = false,
        /** A shared element whose flight shows in its place. */
        val hiddenForFlight: Boolean = false,
    )

    init {
        setWillNotDraw(false)
        clipChildren = false
        clipToPadding = false
        pivotX = 0f
        pivotY = 0f
        importantForAccessibility = IMPORTANT_FOR_ACCESSIBILITY_NO
    }

    /** Where subviews go. */
    open val contentHost: ViewGroup get() = this

    protected val density: Float get() = host?.density ?: resources.displayMetrics.density

    // region Operations

    /** Merges a `PROPS` delta; `null` returns a key to its default. */
    fun merge(delta: Map<String, PropValue>) {
        for ((key, value) in delta) {
            if (value == PropValue.Null || value == PropValue.Undefined) props.remove(key) else props[key] = value
        }
        if ("onAccessibilityFocus" in delta) isFocusable = handler("onAccessibilityFocus") != null
        pendingKeys.addAll(delta.keys)
    }

    fun place(frame: ViewFrame) {
        nodeFrame = frame.sanitized()
    }

    /** Makes [children] the subviews, in this order; subviews not listed leave the view but stay alive. */
    fun setChildren(children: List<NodeView>) {
        for (old in childNodes) {
            if (old.parentNode === this && children.none { it === old }) {
                (old.parent as? ViewGroup)?.removeViewInLayout(old)
                old.parentNode = null
            }
        }
        for (child in children) {
            val previous = child.parentNode
            if (previous != null && previous !== this) previous.childNodes.removeAll { it === child }
            child.parentNode = this
        }
        childNodes.clear()
        childNodes.addAll(children)
        placeChildren()
    }

    /** Puts the subviews into [contentHost] in paint order. */
    private fun placeChildren() {
        val host = contentHost
        val current = (0 until host.childCount).map { host.getChildAt(it) }
        if (current.size == childNodes.size && current.indices.all { current[it] === childNodes[it] }) return
        host.removeAllViewsInLayout()
        for (child in childNodes) {
            (child.parent as? ViewGroup)?.removeViewInLayout(child)
            host.addView(child, LayoutParams(LayoutParams.WRAP_CONTENT, LayoutParams.WRAP_CONTENT))
            child.applyFrame()
        }
        host.invalidate()
    }

    /** Called when the view leaves the tree for good. */
    fun detachFromParent() {
        parentNode?.childNodes?.removeAll { it === this }
        parentNode = null
        (parent as? ViewGroup)?.removeViewInLayout(this)
    }

    // endregion

    // region Applying props and frames

    /**
     * Applies the props and frame after a batch changed them, rebuilding only what the changed
     * props feed; a changed size rebuilds through [onSizeChanged] while the frame is applied.
     */
    fun refresh() {
        val change = Change(HashSet(pendingKeys), resized = false, everything = pendingEverything)
        pendingKeys.clear()
        pendingEverything = false
        applyFrame()
        if (change.touches(setOf("transform"))) applyTransform()
        applyNavigation()
        if (change.touches(DECORATION_KEYS)) updateDecoration()
        if (change.touches(setOf("layerBlur", "blendMode"))) applyLayerEffects(false)
        if (change.touches(setOf("backdropBlur"), orSize = false)) {
            val sigma = (props["backdropBlur"]?.number ?: 0.0).toFloat()
            backdropBlur = if (sigma > 0f) (backdropBlur ?: BackdropBlur(this)).also { it.sigma = sigma } else null
        }
        refreshContent(change)
        invalidate()
    }

    fun setNavigation(change: NavigationState.() -> NavigationState) {
        val state = navigation.change()
        if (state == navigation) return
        val redraw = state.dim != navigation.dim
        navigation = state
        applyNavigation()
        if (redraw) invalidate()
    }

    private fun applyNavigation() {
        translationX = transformX + navigation.offsetX * density
        translationY = transformY + navigation.offsetY * density
        alpha = (props["opacity"]?.number ?: 1.0).toFloat().coerceIn(0f, 1f) * navigation.alpha
        visibility = if (props["hidden"]?.bool == true || navigation.hiddenForFlight) INVISIBLE else VISIBLE
    }

    /** Kind-specific content; called at the end of [refresh] with what changed, and when the size changes. */
    open fun refreshContent(change: Change) {}

    /** An image this view may show finished loading. */
    open fun imageLoaded(url: String) {}

    /** The border box with its corners, in pixels. */
    val shape: RoundedRect get() = decoration.shape

    /** [shape] as a path, for clipping. */
    val shapePath: Path get() = decoration.shapePath

    /** Lays the view out at its frame, in device pixels. */
    fun applyFrame() {
        val frame = nodeFrame
        val scale = density
        val left = (frame.x * scale).roundToInt()
        val top = (frame.y * scale).roundToInt()
        val right = ((frame.x + frame.width) * scale).roundToInt()
        val bottom = ((frame.y + frame.height) * scale).roundToInt()
        if (left != this.left || top != this.top || right != this.right || bottom != this.bottom || isLayoutRequested) {
            layout(left, top, right, bottom)
        }
    }

    /**
     * `transform` `[a, b, c, d, tx, ty]` as translation, rotation and scale about the top-left
     * corner; a negative scale is a flip, and skew is dropped.
     */
    private fun applyTransform() {
        val values = props["transform"]?.numbers?.takeIf { it.size == 6 }
        if (values == null) {
            transformX = 0f
            transformY = 0f
            rotation = 0f
            scaleX = 1f
            scaleY = 1f
            return
        }
        val (a, b, c, d) = values
        val determinant = a * d - b * c
        // A mirrored transform flips on x, so a flip shows as a flip rather than a half turn.
        val scaleX = if (determinant < 0) -hypot(a, b) else hypot(a, b)
        val angle = if (scaleX != 0.0) atan2(b / scaleX, a / scaleX) else 0.0
        val scaleY = if (scaleX != 0.0) determinant / scaleX else d
        transformX = values[4].toFloat() * density
        transformY = values[5].toFloat() * density
        rotation = Math.toDegrees(angle).toFloat()
        this.scaleX = scaleX.toFloat()
        this.scaleY = scaleY.toFloat()
    }

    private var shadowsSuppressed = false
    private var layerEnabled = false

    val hasSurfaces: Boolean
        get() = props["layerBlur"] != null || props["blendMode"] != null || props["shadows"] != null || layerEnabled

    private fun updateDecoration() {
        decoration.update(if (shadowsSuppressed) props - "shadows" else props, width.toFloat(), height.toFloat(), density)
    }

    /** Charge padded shadow masks and hardware layers against the same presentation limit. */
    fun updateSurfaces(budget: FlowSurfaceBudget?) {
        val shadows = props["shadows"]?.array.orEmpty()
        if (shadows.isNotEmpty()) {
            val allowed = budget != null && shadows.all { shadow ->
                val reach = (maxOf(0.0, shadow["blur"]?.number ?: 0.0) * 2 +
                    kotlin.math.abs(shadow["spread"]?.number ?: 0.0) +
                    kotlin.math.abs(shadow["x"]?.number ?: 0.0) +
                    kotlin.math.abs(shadow["y"]?.number ?: 0.0)) * density + 4
                budget.admit(width, height, reach)
            }
            if (shadowsSuppressed == allowed) {
                shadowsSuppressed = !allowed
                updateDecoration()
                invalidate()
            }
        }
        val sigma = props["layerBlur"]?.number ?: 0.0
        val allowed = (sigma > 0 || props["blendMode"] != null) &&
            budget?.admit(width, height, kotlin.math.ceil(maxOf(0.0, sigma) * 3) * density) == true
        if (layerEnabled != allowed) applyLayerEffects(allowed)
    }

    /**
     * `layerBlur` (API 31) and `blendMode` (API 29; before it the modes Porter-Duff has),
     * both through the view's layer.
     */
    private fun applyLayerEffects(allowed: Boolean) {
        layerEnabled = allowed
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.S) {
            val sigma = (props["layerBlur"]?.number ?: 0.0).toFloat() * density
            setRenderEffect(
                if (allowed && sigma > 0f) {
                    val radius = BoxDecoration.blurMaskRadius(sigma * 2).coerceAtLeast(0.01f)
                    RenderEffect.createBlurEffect(radius, radius, Shader.TileMode.DECAL)
                } else {
                    null
                },
            )
        }
        val paint = if (allowed) blendPaint(props["blendMode"]?.string) else null
        if (paint != null) {
            setLayerType(LAYER_TYPE_HARDWARE, paint)
        } else if (layerType != LAYER_TYPE_NONE) {
            setLayerType(LAYER_TYPE_NONE, null)
        }
    }

    // endregion

    // region Drawing

    override fun onMeasure(widthMeasureSpec: Int, heightMeasureSpec: Int) {
        setMeasuredDimension(width, height)
    }

    override fun onLayout(changed: Boolean, l: Int, t: Int, r: Int, b: Int) {
        val host = contentHost
        if (host !== this) host.layout(0, 0, r - l, b - t)
        for (index in 0 until host.childCount) (host.getChildAt(index) as? NodeView)?.applyFrame()
    }

    override fun onSizeChanged(w: Int, h: Int, oldw: Int, oldh: Int) {
        super.onSizeChanged(w, h, oldw, oldh)
        updateDecoration()
        refreshContent(Change.RESIZED)
    }

    override fun onDraw(canvas: Canvas) {
        backdropBlur?.draw(canvas, density)
        decoration.draw(canvas)
        drawContent(canvas)
        if (navigation.dim > 0f) {
            val paint = dimPaint ?: Paint().also { dimPaint = it }
            paint.color = Color.argb((navigation.dim.coerceIn(0f, 1f) * 255).roundToInt(), 0, 0, 0)
            canvas.drawRect(0f, 0f, width.toFloat(), height.toFloat(), paint)
        }
    }

    /** Kind-specific drawing over the decoration and below the subviews. */
    protected open fun drawContent(canvas: Canvas) {}

    override fun dispatchDraw(canvas: Canvas) {
        if (props["clips"]?.bool == true && clipsWithContainer) {
            val saved = canvas.save()
            canvas.clipPath(decoration.shapePath)
            super.dispatchDraw(canvas)
            canvas.restoreToCount(saved)
        } else {
            super.dispatchDraw(canvas)
        }
    }

    override fun paintUnder(canvas: Canvas, child: View) {
        onDraw(canvas)
        if (props["clips"]?.bool == true || (this as? ScrollNodeView)?.scrolls == true) canvas.clipPath(decoration.shapePath)
        for (index in 0 until indexOfChild(child)) {
            getChildAt(index).takeIf { it.visibility == VISIBLE }?.let { drawChild(canvas, it, drawingTime) }
        }
    }

    /** Whether `clips` clips the subviews here; a scroll view clips its content itself. */
    protected open val clipsWithContainer: Boolean get() = true

    // endregion

    // region Hit-testing

    /** `pointerEvents`: `none`, `box-none`, `box-only` or `null` for auto. */
    val pointerEvents: String? get() = props["pointerEvents"]?.string

    /**
     * The deepest view taking a touch at [x], [y] in this view's pixels, by the protocol's rules:
     * a transparent view still takes touches, subviews outside the bounds take them unless the
     * view clips, and `pointerEvents` limits who does.
     */
    open fun hitTest(x: Float, y: Float): NodeView? {
        if (visibility != VISIBLE || pointerEvents == "none" || navigation.covered) return null
        val within = inside(x, y)
        if (pointerEvents != "box-only" && (within || props["clips"]?.bool != true)) {
            hitTestChildren(x, y)?.let { return it }
        }
        if (pointerEvents == "box-none") return null
        return if (within) this else null
    }

    /** The deepest view under the topmost subview the point hits. */
    protected open fun hitTestChildren(x: Float, y: Float): NodeView? {
        val host = contentHost
        val point = floatArrayOf(x, y)
        if (host !== this) toChild(this, host, point)
        return touchedChild(host, childNodes, point[0], point[1])?.second
    }

    protected fun inside(x: Float, y: Float) = x >= 0 && y >= 0 && x < width && y < height

    // endregion

    // region Touches

    private val touches = TouchDispatch(this)

    /** The pointers the view takes itself, with the ids reported for them. */
    private val ownPointers = HashMap<Int, OwnPointer>()

    private class OwnPointer(
        val id: Long,
        /** This view reports it; otherwise [FlowContacts] does. */
        val reports: Boolean,
    ) {
        /** The core has not said yet whether a layer moves with it. */
        var undecided = false

        /** It moved a layer, so it presses nothing. */
        var dragged = false
    }

    override fun dispatchTouchEvent(event: MotionEvent): Boolean {
        val gestures = screenGestures ?: return touches.dispatch(event, ::touchTarget, ::ownTouch)
        if (gestures.takes(event)) {
            // Taken from the subviews midway, as a parent's interception does.
            touches.cancel(event, ::ownTouch)
            return true
        }
        return touches.dispatch(event, ::touchTarget, ::ownTouch) || gestures.follows
    }

    /**
     * The subview a pointer going down at [x], [y] in this view's pixels goes to: the topmost
     * one [hitTest] finds the point in. The view's parent only hands it pointers it hit-tests.
     */
    protected open fun touchTarget(x: Float, y: Float): View? {
        if (contentHost !== this || pointerEvents == "box-only") return null
        if (!inside(x, y) && props["clips"]?.bool == true) return null
        return touchedChild(this, childNodes, x, y)?.first
    }

    /**
     * Takes the pointers no subview took when the view has `onPress` or `onPointer`: reports
     * them to `onPointer`, and a pointer lifted inside the view as a press.
     */
    protected open fun ownTouch(event: MotionEvent): Boolean {
        val host = host ?: return false
        host.sampleTime(event.eventTime)
        when (event.actionMasked) {
            MotionEvent.ACTION_DOWN, MotionEvent.ACTION_POINTER_DOWN -> {
                if (handler("onPointer") == null && !takesPresses) return false
                val index = event.actionIndex
                val adopted = host.contacts?.adopt(event.getPointerId(index), this)
                val own = OwnPointer(adopted ?: host.newPointerId(), reports = adopted == null)
                ownPointers[event.getPointerId(index)] = own
                if (own.reports) {
                    reportPointer(own, PHASE_DOWN, event.getX(index), event.getY(index))
                    own.undecided = host.contactClaim(own.id) == ContactClaim.UNDECIDED
                }
            }
            MotionEvent.ACTION_MOVE -> for (index in 0 until event.pointerCount) {
                val own = ownPointers[event.getPointerId(index)]?.takeIf { it.reports } ?: continue
                reportPointer(own, PHASE_MOVE, event.getX(index), event.getY(index))
                if (own.undecided) {
                    val claim = host.contactClaim(own.id)
                    own.undecided = claim == ContactClaim.UNDECIDED
                    own.dragged = claim == ContactClaim.OWNED
                }
            }
            MotionEvent.ACTION_UP, MotionEvent.ACTION_POINTER_UP -> {
                val index = event.actionIndex
                val pointer = event.getPointerId(index)
                val own = ownPointers.remove(pointer) ?: return true
                val x = event.getX(index)
                val y = event.getY(index)
                if (own.reports) reportPointer(own, PHASE_UP, x, y)
                // A tap: lifted inside the view, not cancelled by a scroll view, a layer it drags or
                // the system.
                if (!own.dragged && inside(x, y) && host.contacts?.presses(pointer) != false) pressHandler(x, y)?.let(host::press)
            }
            MotionEvent.ACTION_CANCEL -> {
                for ((pointer, own) in ownPointers) {
                    val index = event.findPointerIndex(pointer)
                    if (!own.reports) host.contacts?.lost(pointer) else reportPointer(own, PHASE_CANCEL, if (index >= 0) event.getX(index) else 0f, if (index >= 0) event.getY(index) else 0f)
                }
                ownPointers.clear()
            }
        }
        return true
    }

    /** Whether a tap on the view may press a handler. */
    protected val takesPresses: Boolean get() = handler("onPress") != null

    /** The handler a tap at [x], [y] in the view's pixels presses. */
    fun pressHandler(x: Float, y: Float): Long? = handler("onPress")

    private fun reportPointer(own: OwnPointer, phase: Int, x: Float, y: Float) {
        val handler = handler("onPointer") ?: return
        host?.pointer(handler, own.id, phase, x / density, y / density, !own.dragged)
    }

    // A node view never intercepts touches; the request is for the views above it, and for a
    // presentation's drag.
    override fun requestDisallowInterceptTouchEvent(disallowIntercept: Boolean) {
        screenGestures?.disallowIntercept(disallowIntercept)
        parent?.requestDisallowInterceptTouchEvent(disallowIntercept)
    }

    // A presentation's host is the nested scrolling parent of the scroll views in it, which
    // move the sheet before they scroll; other views pass nested scrolling on to their parents.
    override fun onStartNestedScroll(child: View, target: View, nestedScrollAxes: Int): Boolean =
        screenGestures?.startNestedScroll(nestedScrollAxes) == true

    override fun onNestedPreScroll(target: View, dx: Int, dy: Int, consumed: IntArray) {
        screenGestures?.nestedPreScroll(dy, consumed)
    }

    override fun onNestedPreFling(target: View, velocityX: Float, velocityY: Float): Boolean =
        screenGestures?.nestedPreFling() == true

    override fun onStopNestedScroll(child: View) {
        screenGestures?.stopNestedScroll()
        super.onStopNestedScroll(child)
    }

    // endregion

    // region Accessibility

    /**
     * Whether assistive technology sees the view as one element, by React Native's rules: as
     * `accessible` says, else text and pressables are, other views are not.
     */
    val accessibleElement: Boolean
        get() = props["accessible"]?.bool ?: (
            kind == NodeKind.TEXT || kind == NodeKind.TEXT_INPUT || kind == NodeKind.PRESSABLE || props["onPress"] != null
            )

    override fun addChildrenForAccessibility(outChildren: ArrayList<View>) {
        val first = outChildren.size
        super.addChildrenForAccessibility(outChildren)
        removeHiddenForAccessibility(this, outChildren, first)
    }

    /**
     * Whether the view, an element, keeps nodes of its own after it: a developer's native
     * component's views (`accessibilityKeepsComponents`), or the controls inside it ([holdsControls]),
     * which assistive technology must reach on their own. Any other element is one node, its
     * subviews hidden.
     */
    val keepsComponents: Boolean
        get() = accessibleElement && (props["accessibilityKeepsComponents"]?.bool == true || holdsControls)

    /** A control assistive technology reaches on its own, also inside an element: a text field, or a view taking presses. */
    val isControl: Boolean get() = kind == NodeKind.TEXT_INPUT || handler("onPress") != null || handler("onAccessibilityFocus") != null

    /** Whether a shown subview, or one under it, is a [isControl]. */
    val holdsControls: Boolean
        get() = childNodes.any { child ->
            child.visibility == VISIBLE && child.props["accessibilityElementsHidden"]?.bool != true && (child.isControl || child.holdsControls)
        }

    /** Text the view itself shows. */
    open val ownText: String? get() = null

    /**
     * What the view reads as: its label, or the text it and its subviews show, a line each, as
     * the engine's semantics join them, so assistive technology pauses between them. A control
     * inside it reads on its own, not as part of it.
     */
    val spokenText: String?
        get() {
            props["accessibilityLabel"]?.string?.let { return it }
            val parts = ArrayList<String>()
            ownText?.takeIf { it.isNotEmpty() }?.let(parts::add)
            for (child in childNodes) {
                if (child.visibility != VISIBLE || child.props["accessibilityElementsHidden"]?.bool == true || child.isControl) continue
                child.spokenText?.takeIf { it.isNotEmpty() }?.let(parts::add)
            }
            return if (parts.isEmpty()) null else parts.joinToString("\n")
        }

    /** The handler a prop names, or `null`. */
    fun handler(key: String): Long? = props[key]?.number?.takeIf { it >= 0 && it <= 4294967295.0 }?.toLong()

    private fun declaredActions(): List<Pair<String, String?>> =
        props["accessibilityActions"]?.array.orEmpty().mapNotNull { action ->
            action["name"]?.string?.let { it to action["label"]?.string }
        }

    override fun getAccessibilityClassName(): CharSequence = when (props["accessibilityRole"]?.string) {
        "button", "togglebutton", "imagebutton", "menuitem", "tab" -> "android.widget.Button"
        "link" -> LinkAccessibility.CLASS_NAME
        "checkbox" -> "android.widget.CheckBox"
        "radio" -> "android.widget.RadioButton"
        "switch" -> "android.widget.Switch"
        "adjustable" -> "android.widget.SeekBar"
        "timer" -> if (host?.supportsAdjustments == true) "android.widget.Chronometer" else defaultAccessibilityClass
        "image" -> "android.widget.ImageView"
        "search" -> "android.widget.EditText"
        "tablist" -> "android.widget.TabWidget"
        else -> defaultAccessibilityClass
    }

    private val defaultAccessibilityClass: String
        get() = if (kind == NodeKind.TEXT) "android.widget.TextView" else "android.view.View"

    override fun onInitializeAccessibilityNodeInfo(info: AccessibilityNodeInfo) {
        super.onInitializeAccessibilityNodeInfo(info)
        val role = props["accessibilityRole"]?.string
        val state = props["accessibilityState"]
        info.contentDescription = if (accessibleElement) spokenText else props["accessibilityLabel"]?.string
        props["accessibilityHint"]?.string?.let { hint ->
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) info.hintText = hint
        }
        if (role == "header" && Build.VERSION.SDK_INT >= Build.VERSION_CODES.P) info.isHeading = true
        info.isEnabled = state?.get("disabled")?.bool != true
        // A radio button's checked state is also its selection, as on iOS.
        info.isSelected = state?.get("selected")?.bool == true || role == "radio" && state?.get("checked")?.bool == true
        // A checkable node's state is the platform's to announce, so the value leaves it out.
        val checkable = state?.get("checked") is PropValue.Bool
        if (checkable) {
            info.isCheckable = true
            info.isChecked = state?.get("checked")?.bool == true
        }
        accessibilityValue(props["accessibilityValue"], state, announcesChecked = !checkable)?.let { value ->
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
                info.stateDescription = value
            } else {
                info.contentDescription = listOfNotNull(info.contentDescription, value).joinToString(", ")
            }
        }
        // A link reads as its words, which are one clickable span (see [LinkAccessibility]); a
        // description would be read in their place, without the link.
        if (role == "link") {
            info.className = LinkAccessibility.CLASS_NAME
            info.contentDescription?.takeIf { it.isNotEmpty() }?.toString()?.let { words ->
                val span = linkSpan?.takeIf { it.first == words }?.second
                    ?: LinkAccessibility.span { performAccessibilityAction(AccessibilityNodeInfo.ACTION_CLICK, null) }
                        .also { linkSpan = words to it }
                info.text = LinkAccessibility.text(words, span)
                info.contentDescription = null
            }
        }
        val value = props["accessibilityValue"]
        val now = value?.get("now")?.number
        val min = value?.get("min")?.number
        val max = value?.get("max")?.number
        if (now != null && min != null && max != null && max > min) {
            info.rangeInfo = AccessibilityNodeInfo.RangeInfo.obtain(
                AccessibilityNodeInfo.RangeInfo.RANGE_TYPE_FLOAT,
                min.toFloat(),
                max.toFloat(),
                now.toFloat(),
            )
        }
        if (handler("onPress") != null) {
            info.isClickable = true
            info.addAction(AccessibilityNodeInfo.AccessibilityAction.ACTION_CLICK)
        }
        // An element its component's nodes follow is still one stop of its own.
        if (keepsComponents && Build.VERSION.SDK_INT >= Build.VERSION_CODES.P) info.isScreenReaderFocusable = true
        val ids = HashMap<Int, String>()
        if (role == "adjustable" && host?.supportsAdjustments != true) {
            // Moved by assistive technology although the runtime declared no actions.
            ids[AccessibilityNodeInfo.ACTION_SCROLL_FORWARD] = "increment"
            ids[AccessibilityNodeInfo.ACTION_SCROLL_BACKWARD] = "decrement"
            info.addAction(AccessibilityNodeInfo.AccessibilityAction.ACTION_SCROLL_FORWARD)
            info.addAction(AccessibilityNodeInfo.AccessibilityAction.ACTION_SCROLL_BACKWARD)
        }
        var custom = 0
        for ((name, label) in declaredActions()) {
            val standard = when (name) {
                "activate" -> AccessibilityNodeInfo.AccessibilityAction.ACTION_CLICK
                "increment" -> AccessibilityNodeInfo.AccessibilityAction.ACTION_SCROLL_FORWARD
                "decrement" -> AccessibilityNodeInfo.AccessibilityAction.ACTION_SCROLL_BACKWARD
                "longpress" -> AccessibilityNodeInfo.AccessibilityAction.ACTION_LONG_CLICK
                else -> null
            }
            if (standard != null) {
                ids[standard.id] = name
                info.addAction(standard)
            } else {
                val id = CUSTOM_ACTION_BASE + custom
                custom += 1
                ids[id] = name
                info.addAction(AccessibilityNodeInfo.AccessibilityAction(id, label ?: name))
            }
        }
        actionIds = ids
    }

    /**
     * The clickable span of a view whose role is `link`, with the words it was made for: kept
     * while they stay, so Android finds it again when the links menu clicks it (see
     * [LinkAccessibility]).
     */
    private var linkSpan: Pair<String, android.text.style.ClickableSpan>? = null

    private fun reportFocus(focused: Boolean) {
        val handler = handler("onAccessibilityFocus") ?: return
        host?.accessibilityAction(handler, if (focused) "focus" else "blur")
    }

    override fun onFocusChanged(gainFocus: Boolean, direction: Int, previouslyFocusedRect: Rect?) {
        super.onFocusChanged(gainFocus, direction, previouslyFocusedRect)
        reportFocus(gainFocus)
    }

    override fun sendAccessibilityEvent(eventType: Int) {
        super.sendAccessibilityEvent(eventType)
        when (eventType) {
            AccessibilityEvent.TYPE_VIEW_ACCESSIBILITY_FOCUSED -> reportFocus(true)
            AccessibilityEvent.TYPE_VIEW_ACCESSIBILITY_FOCUS_CLEARED -> reportFocus(false)
        }
    }

    override fun onKeyDown(keyCode: Int, event: KeyEvent): Boolean {
        if (isFocused && event.hasNoModifiers() && handler("onAccessibilityFocus") != null) {
            val key = when (keyCode) {
                KeyEvent.KEYCODE_DPAD_RIGHT -> "ArrowRight"
                KeyEvent.KEYCODE_DPAD_LEFT -> "ArrowLeft"
                KeyEvent.KEYCODE_DPAD_UP -> "ArrowUp"
                KeyEvent.KEYCODE_DPAD_DOWN -> "ArrowDown"
                else -> null
            }
            if (key != null && host?.arrow(nodeId, key) == true) return true
        }
        return super.onKeyDown(keyCode, event)
    }

    override fun performAccessibilityAction(action: Int, arguments: Bundle?): Boolean {
        val host = host ?: return super.performAccessibilityAction(action, arguments)
        if (action == AccessibilityNodeInfo.ACTION_CLICK) {
            handler("onPress")?.let {
                host.press(it)
                return true
            }
        }
        val name = actionIds[action] ?: declaredName(action) ?: return super.performAccessibilityAction(action, arguments)
        val handler = handler("onAccessibilityAction") ?: return false
        return host.accessibilityAction(handler, name)
    }

    /**
     * The action a standard action id stands for, before the node info was asked for: a
     * declared one, or `increment` and `decrement` of an `adjustable` element.
     */
    private fun declaredName(action: Int): String? {
        val name = when (action) {
            AccessibilityNodeInfo.ACTION_CLICK -> "activate"
            AccessibilityNodeInfo.ACTION_SCROLL_FORWARD -> "increment"
            AccessibilityNodeInfo.ACTION_SCROLL_BACKWARD -> "decrement"
            AccessibilityNodeInfo.ACTION_LONG_CLICK -> "longpress"
            else -> return null
        }
        val adjusts = (name == "increment" || name == "decrement") &&
            props["accessibilityRole"]?.string == "adjustable" && host?.supportsAdjustments != true
        return name.takeIf { declared -> adjusts || declaredActions().any { it.first == declared } }
    }

    // endregion

    companion object {
        /**
         * The topmost of [children], subviews of [group] in paint order, that takes a touch at
         * [x], [y] in [group]'s pixels, with the deepest view under it that does.
         */
        fun touchedChild(group: ViewGroup, children: List<NodeView>, x: Float, y: Float): Pair<NodeView, NodeView>? {
            for (child in children.asReversed()) {
                if (child.parent !== group) continue
                val local = floatArrayOf(x, y)
                toChild(group, child, local)
                child.hitTest(local[0], local[1])?.let { return child to it }
            }
            return null
        }

        /**
         * The first id of the accessibility actions a flow declares beyond the standard ones,
         * clear of the standard actions' bits and of framework resource ids.
         */
        private const val CUSTOM_ACTION_BASE = 0x56480000

        /**
         * Maps [point] from [parent]'s coordinates (pixels, before its own scroll) into [child]'s,
         * through the child's position, the parent's scroll and the child's transform.
         */
        fun toChild(parent: View, child: View, point: FloatArray) {
            point[0] += parent.scrollX - child.left
            point[1] += parent.scrollY - child.top
            val matrix = child.matrix
            if (!matrix.isIdentity) {
                val inverse = Matrix()
                if (matrix.invert(inverse)) inverse.mapPoints(point)
            }
        }

        /** The props the decoration paints from. */
        private val DECORATION_KEYS = setOf(
            "backgroundColor", "backgroundGradient", "borderWidths", "borderColors", "borderStyle",
            "cornerRadii", "shadows", "outline",
        )

        /**
         * `accessibilityValue` (its text, or `now` as a percentage of `min`…`max`), followed by the
         * checked state when [announcesChecked] and the expanded state, as React Native reads them.
         */
        fun accessibilityValue(value: PropValue?, state: PropValue?, announcesChecked: Boolean = true): String? {
            val parts = ArrayList<String>()
            val text = value?.get("text")?.string
            val now = value?.get("now")?.number
            if (text != null) {
                parts.add(text)
            } else if (now != null) {
                val min = value?.get("min")?.number
                val max = value?.get("max")?.number
                parts.add(
                    if (min != null && max != null && max > min) {
                        NumberFormat.getPercentInstance().format((now - min) / (max - min))
                    } else {
                        NumberFormat.getNumberInstance().format(now)
                    },
                )
            }
            when (val checked = state?.get("checked")) {
                is PropValue.Bool -> if (announcesChecked) parts.add(if (checked.value) "checked" else "unchecked")
                is PropValue.Text -> if (checked.value == "mixed") parts.add("mixed")
                else -> {}
            }
            state?.get("expanded")?.bool?.let { parts.add(if (it) "expanded" else "collapsed") }
            return if (parts.isEmpty()) null else parts.joinToString(", ")
        }

        /**
         * The layer paint of a CSS `mix-blend-mode` keyword: every mode from API 29, the
         * Porter-Duff ones before it; `null` for `normal` and unknown modes.
         */
        fun blendPaint(mode: String?): Paint? {
            mode ?: return null
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
                val blend = when (mode) {
                    "multiply" -> BlendMode.MULTIPLY
                    "screen" -> BlendMode.SCREEN
                    "overlay" -> BlendMode.OVERLAY
                    "darken" -> BlendMode.DARKEN
                    "lighten" -> BlendMode.LIGHTEN
                    "color-dodge" -> BlendMode.COLOR_DODGE
                    "color-burn" -> BlendMode.COLOR_BURN
                    "hard-light" -> BlendMode.HARD_LIGHT
                    "soft-light" -> BlendMode.SOFT_LIGHT
                    "difference" -> BlendMode.DIFFERENCE
                    "exclusion" -> BlendMode.EXCLUSION
                    "hue" -> BlendMode.HUE
                    "saturation" -> BlendMode.SATURATION
                    "color" -> BlendMode.COLOR
                    "luminosity" -> BlendMode.LUMINOSITY
                    "plus-lighter" -> BlendMode.PLUS
                    else -> return null
                }
                return Paint().apply { blendMode = blend }
            }
            val porterDuff = when (mode) {
                "multiply" -> PorterDuff.Mode.MULTIPLY
                "screen" -> PorterDuff.Mode.SCREEN
                "overlay" -> PorterDuff.Mode.OVERLAY
                "darken" -> PorterDuff.Mode.DARKEN
                "lighten" -> PorterDuff.Mode.LIGHTEN
                "plus-lighter" -> PorterDuff.Mode.ADD
                else -> return null
            }
            return Paint().apply { xfermode = PorterDuffXfermode(porterDuff) }
        }
    }
}

/**
 * Removes from [children], from index [first] on, the views [parent] listed for accessibility
 * that are, or lie inside, a view hiding its descendants from assistive technology. The platform
 * lists every shown child to a service that asks for views not important for accessibility (as
 * tools reading the node tree do), whatever their importance; this keeps what the flow hides (a
 * covered screen, a closing or hidden view) out of the tree for every service.
 */
internal fun removeHiddenForAccessibility(parent: View, children: ArrayList<View>, first: Int) {
    for (index in children.size - 1 downTo first) {
        var view: View? = children[index]
        while (view != null && view !== parent) {
            if (view.importantForAccessibility == View.IMPORTANT_FOR_ACCESSIBILITY_NO_HIDE_DESCENDANTS) {
                children.removeAt(index)
                break
            }
            view = view.parent as? View
        }
    }
}

/** Padded mask, blur intermediate and output, including row alignment. */
internal class FlowSurfaceBudget {
    var remaining = 12 * 1024 * 1024
        private set

    fun admit(width: Int, height: Int, margin: Double): Boolean {
        val w = kotlin.math.ceil(width + 2 * margin).toInt()
        val h = kotlin.math.ceil(height + 2 * margin).toInt()
        if (width <= 0 || height <= 0 || w !in 1..8192 || h !in 1..8192) return false
        val bytes = (w * 4 + 255) / 256 * 256 * h * 3
        if (bytes > remaining) return false
        remaining -= bytes
        return true
    }
}
