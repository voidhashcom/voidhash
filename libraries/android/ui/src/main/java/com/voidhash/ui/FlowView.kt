@file:OptIn(ExperimentalNativeComponents::class)

package com.voidhash.ui

import android.annotation.TargetApi
import android.content.Context
import android.content.ComponentCallbacks2
import android.content.res.Configuration
import android.database.ContentObserver
import android.graphics.Bitmap
import android.graphics.BitmapFactory
import android.graphics.Canvas
import android.os.Build
import android.os.Handler
import android.os.Looper
import android.provider.Settings
import android.util.AttributeSet
import android.graphics.Rect
import android.graphics.RectF
import android.view.Choreographer
import android.view.HapticFeedbackConstants
import android.view.MotionEvent
import android.view.View
import android.view.ViewGroup
import android.view.accessibility.AccessibilityEvent
import com.voidhash.sdk.flows.FlowPackageImages
import com.voidhash.sdk.flows.FlowImageReply
import com.voidhash.sdk.flows.FlowUrlPolicy
import java.io.File
import java.io.IOException
import org.json.JSONException
import org.json.JSONObject
import kotlin.math.hypot
import kotlin.math.max
import kotlin.math.min
import kotlin.math.roundToInt

/** Failed frames in a row after which a paywall counts as failed. */
private const val FAILED_FRAME_LIMIT = 3

/**
 * How many frames complete the views a frame created: one draws and places by their sizes, and one
 * draws what that placed.
 */
private const val FOLLOWING_FRAMES = 2

/** Images larger than this on either side are decoded at a smaller size. */
private const val MAX_IMAGE_SIDE = 4096

/** How far a tap may move, in dp (views protocol, `text_tap_outside`). */
private const val TAP_SLOP = 10f

/**
 * Shows a flow package with Android's own views.
 *
 * The views core interprets and lays out the package; after every frame it hands the view the
 * operations that bring its subviews up to date, and the view draws them with
 * `android.graphics`, measures and draws text itself, scrolls with the platform's scroll views,
 * and serves accessibility services from its subviews. Touches reach the paywall's views through
 * Android's dispatch, so a parent the view is embedded in can take them over as usual. Load a package with [loadPackage] and exchange paywall bridge envelopes
 * through [postMessage] and [Listener.onMessage]. The view runs frames while the paywall
 * animates or something changed, and when a component's timer is due; an idle paywall runs none.
 * The window's system bars and display cutout become the paywall's safe area. The view reports
 * the device's locale, dark theme and Remove animations setting to the paywall, and again
 * whenever one changes while it is attached.
 *
 * The flow's text inputs are the platform's own [android.widget.EditText]s. While the keyboard is
 * shown, what the flow shows ends above it: the view reports the keyboard's height to the flow
 * on every step of its animation (Android 11 and later; before, as the window's insets change)
 * and scrolls the focused field into view. It expects a window that neither resizes nor pans
 * for the keyboard, as the SDK's presentation sets it up. Main thread only.
 *
 * Most apps never use the view directly: the SDK presents flows with [FlowViewRenderer].
 */
class FlowView internal constructor(
    context: Context,
    attrs: AttributeSet?,
    /** The registry of the renderer creating the view, whose components its flows show; `null` for none. */
    componentRegistry: ComponentRegistry?,
    /** The native components the app provides, by renderer: those [componentRegistry] holds. */
    private val components: Map<String, NativeComponentFactory>,
    /** The flow that ran in a view before this one, to go on with ([takeOver]); `null` to load one. */
    retained: FlowSurface? = null,
) : ViewGroup(context, attrs) {
    /**
     * A view whose flows show no native component of the app's, each showing the fallback its flow
     * defines, and the platform's own controls where the flow names one.
     */
    @JvmOverloads
    constructor(context: Context, attrs: AttributeSet? = null) : this(
        context,
        attrs,
        if (ViewsNative.isAvailable && SystemControls.factories.isNotEmpty()) ComponentRegistry() else null,
        SystemControls.factories,
    )

    /** Receives what the paywall reports, on the main thread. */
    interface Listener {
        /** A bridge envelope the paywall emitted (`ready`, `purchase`, `close`, …). */
        fun onMessage(message: String)

        /** A problem the paywall recovered from, such as an image that failed to load. */
        fun onWarning(message: String) {}

        /** The paywall cannot keep running and stopped. Reported once. */
        fun onFailure(message: String)
    }

    /** Where the paywall's messages go; `null` drops them. */
    var listener: Listener? = null

    /**
     * Loads the paywall's images in place of the view's own download when it takes a request
     * (returns `true`): it reports the image, or why there is none, on the main thread. The SDK's
     * renderer sets it, so images come from those the SDK keeps on the device before the network.
     * Without one, or for a request it does not take, the view downloads the image itself and
     * keeps it only for as long as the view lives. Either way an image the package pins is shown
     * only as the bytes its build recorded: the SDK checks what it hands over against the package
     * it presents, the view what it downloads itself.
     */
    internal var imageSource: ((url: String, onResult: (Result<ByteArray>) -> Unit) -> Boolean)? = null

    /** Told of an image from [imageSource] the paywall could not decode, so it stops keeping it. */
    internal var imageRejected: ((url: String) -> Unit)? = null

    /** Renderers the flow showed that the app does not provide, each reported once. */
    private val missingComponents = HashSet<String>()

    /** Names of component events the core failed to take, each reported once. */
    private val failedComponentEvents = HashSet<String>()

    /** Keys of component props the core refused a write of, each reported once. */
    private val failedComponentWrites = HashSet<String>()

    /** Safe-area insets in pixels (top, right, bottom, left) used instead of the window's. */
    internal var safeAreaOverride: IntArray? = null
        set(value) {
            field = value
            updateViewport()
        }

    /**
     * Whether the flow's time stands still. While it is held, nothing in the flow that waits on
     * time moves on: an app call's timeout, a timed step, an animation. Touches still reach the
     * flow, at the held moment. When it is released, the flow's time runs on from where it stood.
     * Hosts that stand in for the app, such as a preview where a person answers app calls by
     * hand, hold it while the person answers. Main thread only.
     */
    var isClockHeld: Boolean
        get() = clock.isHeld
        set(value) {
            if (clock.hold(value)) scheduleFrame()
        }

    private val surface = retained ?: FlowSurface(context, componentRegistry)
    private val clock get() = surface.clock

    /** Measures and draws text, for the core's layout and for the text views alike. */
    internal val textSystem: TextSystem get() = surface.textSystem
    internal val textHost: ViewsTextHost get() = surface.textHost
    private val nodeHost = Host()

    /** The tree the operations built. */
    internal val viewTree = ViewTree(context, nodeHost)

    /** Settles which layer or scroll view moves with a touch. */
    private val contacts = FlowContacts(this, viewTree.root, nodeHost)

    /** Moves screens in and out, and the drags and back gestures that move them. */
    internal val transitions = TransitionCoordinator(this).apply {
        onDismissed = { screen -> screenEvent(screen.nodeId, "dismissed", closing = false) }
        onSettled = { onWatchedAreaChange?.invoke() }
    }

    /**
     * Called when what the flow shows in [watchedAreas] may have changed: a screen came, went or
     * settled, a view there changed, scrolled or showed its image, or the view changed size. Not
     * for what changes elsewhere, such as an animation away from the areas.
     */
    internal var onWatchedAreaChange: (() -> Unit)? = null

    /** Called when a screen came, went or changed its props, such as its layout direction. */
    internal var onScreensChange: (() -> Unit)? = null

    /**
     * The areas, in the view's pixels, whose changes [onWatchedAreaChange] reports: the system bars,
     * and the SDK's close button over the flow while it shows.
     */
    internal var watchedAreas: () -> List<Rect> = { emptyList() }

    /** Whether [view] shows anything in [watchedAreas]. */
    private fun showsInWatchedAreas(view: View): Boolean {
        if (!view.isShown) return false
        val areas = watchedAreas()
        if (areas.isEmpty()) return false
        val origin = IntArray(2).also(::getLocationInWindow)
        val location = IntArray(2).also(view::getLocationInWindow)
        val left = location[0] - origin[0]
        val top = location[1] - origin[1]
        val bounds = Rect(left, top, left + view.width, top + view.height)
        return areas.any { Rect.intersects(it, bounds) }
    }

    /** A completed predictive back gesture waits for the flow's answer to the `back` it posted. */
    private var awaitingBack = false

    /** Follows the predictive back gesture of the dialog presenting the view. */
    internal val predictiveBack = object : PredictiveBack {
        override fun started() {
            // The gesture takes the pointer: touches in progress end without a press.
            postMessage("""{"version":1,"type":"context","payload":{"focused":false}}""")
            transitions.startBack()
        }

        override fun progressed(fraction: Float) = transitions.progressBack(fraction)

        override fun cancelled() = transitions.cancelBack()

        override fun invoked() {
            transitions.commitBack()
            awaitingBack = true
        }
    }
    /** The core's surface; 0 without the core, and once the view let it go. */
    private var handle = surface.handle
    private var failed = false
    private var topology = ViewTopology()
    internal var canDisplay: () -> Boolean = { true }
    internal var inForeground: () -> Boolean = { false }
    private var firstDisplay = true
    private var feedbackFacts = -1

    /** The last frame created views. */
    private var createdViews = false

    /** The presses that reached the core, for the checkout a frame after one sends. */
    private val presses = PressWindow()

    /** Told the request id of a `purchase` or `restore` that followed a fresh press, before the message. */
    internal var onCheckoutPressed: ((requestId: String) -> Unit)? = null

    /**
     * Told `true` once the configured flow, which the end user has yet to see, is on the display
     * while something else has the focus, such as the notification shade, and `false` when its
     * window is hidden after that.
     */
    internal var onDisplayedBehind: ((Boolean) -> Unit)? = null
    private var displayedBehind = false

    /** From [takeOver] until the window has the focus: the flow has not left the end user. */
    private var takingOver = false

    /** The window had the focus since the view was attached to it. */
    private var hadFocus = false

    /** Whether the window shows the flow to the end user, as last told to the flow; `null` before. */
    private var postedForeground: Boolean? = null

    /** From the flow's last report on ([reportAnswers]): every message but a `state` is dropped. */
    private var onlyState = false

    /**
     * Loads a package through [load], which binds what it needs itself, on the live surface; for
     * tests that load packages the shipped core does not.
     */
    internal fun loadForTest(bytes: ByteArray, load: (Long) -> Unit) {
        check(handle != 0L && !released && !failed)
        load(handle)
        shown(bytes)
        postContext(resources.configuration)
    }

    private var pendingView: String? by surface::pendingView
    private var awaitingCommit: Runnable? = null
    private var released = false
    private var failedFrames = 0

    private val images = HashMap<String, Bitmap>()
    private var listedImages = emptySet<String>()
    private var imageSha256 = emptyMap<String, String>()
    private val wantedImages = LinkedHashMap<String, Int>()
    private val refusedImages = HashSet<String>()
    private val requests = HashMap<String, FlowImageLoader.Request>()
    private val imageBudget = FlowImageBudget()

    /** Safe-area insets in pixels: top, right, bottom, left. */
    private var insets = intArrayOf(0, 0, 0, 0)

    /** The last `context` envelope sent, so unchanged settings are not sent again. */
    private var postedContext: String? = null
    private var lastPointerId = 0L

    private var framePosted = false

    /** Whether a frame is due at the next display refresh. */
    internal val runsFrames: Boolean get() = framePosted

    /** The text field that has the keyboard. */
    internal var focusedField: TextInputNodeView? = null
        private set

    /** How much of the view's bottom the keyboard covers, in dp. */
    internal var keyboardInset = 0f
        private set

    /** The focused field is kept clear of the keyboard after the next frame: the keyboard or the focus moved. */
    private var revealPending = false

    /** Where the pointer of a possible tap outside every text field went down, in pixels. */
    private var tapStart: Pair<Float, Float>? = null

    private val keyboard = KeyboardInsetObserver(
        view = this,
        onOverlap = { pixels -> keyboardInsetChanged(pixels / resources.displayMetrics.density) },
        onVisibility = { visible ->
            // An input method that hid itself while a field has it: the end user dismissed it.
            if (!visible) focusedField?.takeIf { it.field.isFocused }?.clearFieldFocus()
        },
    )

    /** Runs a frame when a component's timer is due while the paywall is otherwise idle. */
    private val wakeHandler = Handler(Looper.getMainLooper())
    private val wake = Runnable { scheduleFrame() }
    private val frameCallback = Choreographer.FrameCallback { frameTimeNanos -> showFrame(frameTimeNanos) }

    /** "Remove animations" sets the animator duration scale to zero; nothing broadcasts it. */
    private val animationScaleObserver = object : ContentObserver(Handler(Looper.getMainLooper())) {
        override fun onChange(selfChange: Boolean) = postContext(resources.configuration)
    }

    init {
        clipChildren = true
        addView(viewTree.root)
        setOnApplyWindowInsetsListener { _, windowInsets ->
            insets = safeAreaInsets(windowInsets)
            updateViewport()
            keyboard.update()
            windowInsets
        }
        viewTree.onScrollSample = { scroll -> reportScroll(scroll, scroll.settledKey) }
        viewTree.onPageSettled = { id, key -> (viewTree.node(id) as? ScrollNodeView)?.let { reportScroll(it, key) } }
    }

    /** Tells the flow where scroll view [scroll] is, and the page it settled on ([key]). */
    private fun reportScroll(scroll: ScrollNodeView, key: Int?) {
        if (handle == 0L || released || failed) return
        val x = if (scroll.horizontal) scroll.offset else 0.0
        val y = if (scroll.horizontal) 0.0 else scroll.offset
        if (ViewsNative.nativeScroll(handle, scroll.nodeId, x, y, scroll.progress, key ?: 0)) scheduleFrame()
    }

    /**
     * Shows the flow package [bytes], replacing the one shown before. It has no attempt journal
     * and no app endpoints: a flow that draws an assignment fails to load.
     */
    fun loadPackage(bytes: ByteArray) = loadPackage(bytes, runtimeSha256 = "")

    /**
     * Shows [bytes] with the runtime module [FlowViewRenderer.runtimeMode] prepared for its
     * release, whose module is [runtimeSha256] (hex); empty runs the linked runtime. The surface
     * gets the text shaper, then the journal and the endpoints of [inputs], before the load; a
     * step that fails fails the flow, which is then never shown.
     */
    internal fun loadPackage(
        bytes: ByteArray,
        runtimeSha256: String,
        inputs: FlowSurfaceInputs = FlowSurfaceInputs(journalDirectory(context), null, emptyList()),
    ) {
        if (failed || released) return
        if (handle == 0L) return fail("the views core is not available on this device")
        loadSurface(ViewsSurfaceCore, handle, bytes, runtimeSha256, surface.measurements, inputs)?.let { return fail(it) }
        pendingView = null
        shown(bytes)
    }

    /**
     * Goes on with the flow the view was created with, whose package is [bytes]: shows it where
     * the end user was, before the first frame. The flow starts nothing again.
     */
    internal fun takeOver(bytes: ByteArray) {
        if (failed || released) return
        if (handle == 0L || !ViewsNative.nativeReattach(handle)) return fail("The flow could not be shown again.")
        takingOver = true
        shown(bytes)
        val operations = readOperations(snapshot = true)
        if (operations == null || !applyOperations(operations)) fail("The flow view could not be restored.")
    }

    /**
     * Whether a window of [visibility] with the focus ([focused]) shows the flow to the end user.
     * A window gets the focus some frames after it is first drawn. The flow starts in the first of
     * them, or what its code sets as it starts, such as where a carousel stands, would show late.
     */
    private fun showsFlow(visibility: Int = windowVisibility, focused: Boolean = hasWindowFocus()): Boolean =
        isAttachedToWindow && visibility == VISIBLE && (focused || (!hadFocus && inForeground()))

    /** The flow started in a window that has yet to get the focus: nothing is pressed there. */
    private val awaitsFocus: Boolean get() = postedForeground == true && !hadFocus

    /**
     * Tells the flow whether its window shows it to the end user ([active]), when that changed.
     * Leaving ends the touches in progress and the press a checkout needs.
     */
    private fun reportForeground(active: Boolean = showsFlow()) {
        if (handle == 0L || released || failed || postedForeground == active) return
        if (takingOver && !active) return
        takingOver = false
        postedForeground = active
        postMessage("""{"version":1,"type":"context","payload":{"foreground":$active,"now":${System.currentTimeMillis()}}}""")
    }

    /**
     * Has a flow about to leave the screen report the answers that changed since its last report,
     * in one last frame ([FlowSurface.askForState]). Nothing else it says there reaches the app.
     */
    internal fun reportAnswers() {
        val time = surface.lastFrame ?: return
        if (handle == 0L || released || failed) return
        postedForeground = false
        surface.askForState()
        onlyState = true
        runFrame(time)
    }

    /** Starts showing the package [bytes] the surface just loaded. */
    private fun shown(bytes: ByteArray) {
        topology = ViewTopology()
        installImages(FlowPackageImages.of(bytes))
        failedFrames = 0
        postedForeground = null
        presses.reset()
        reportForeground()
        scheduleFrame()
    }

    /**
     * For tests: stops timing the canvas frames of packages loaded from now on, so a canvas does
     * not pause because the machine running the test was busy.
     */
    internal fun untimeCanvasFramesForTests() {
        if (handle != 0L) ViewsNative.nativeUntimeCanvasFramesForTests(handle)
    }

    /** Delivers a host → paywall bridge envelope (`configure`, `status`). */
    fun postMessage(message: String) {
        if (handle == 0L || released || failed) return
        ViewsNative.nativePostMessage(handle, withPresenterFacts(message) { settings(context.resources.configuration) })?.let { listener?.onWarning("The flow rejected a message: $it") }
        scheduleFrame()
    }

    /** Stops the paywall for good and frees its core; the view shows nothing more afterwards. */
    fun release() = release { false }

    /**
     * Stops showing the flow. [retain] is offered what runs it and returns whether it takes it, for
     * the view that goes on with it ([takeOver]); otherwise the flow ends.
     */
    internal fun release(retain: (FlowSurface) -> Boolean) {
        if (released) return
        val retained = handle != 0L && !failed && retain(surface)
        // A flow that goes on in the next view has not left the end user: a field keeps the keyboard.
        if (!retained) reportForeground(false)
        released = true
        stopFrames()
        transitions.reset()
        topology = ViewTopology()
        // Release retained commands even if the app keeps this view alive.
        for (node in viewTree.views.values) {
            if (node is ExternalNodeView) node.show(ByteArray(0), emptyList())
        }
        viewTree.disposeComponents()
        handle = 0L
        if (!retained) surface.close()
        trimImages()
    }

    // Shared element flights are pictures of what the flow shows: no node of their own.
    override fun addChildrenForAccessibility(outChildren: ArrayList<View>) {
        val first = outChildren.size
        super.addChildrenForAccessibility(outChildren)
        removeHiddenForAccessibility(this, outChildren, first)
    }

    // region Layout and settings

    override fun onMeasure(widthMeasureSpec: Int, heightMeasureSpec: Int) {
        setMeasuredDimension(
            getDefaultSize(suggestedMinimumWidth, widthMeasureSpec),
            getDefaultSize(suggestedMinimumHeight, heightMeasureSpec),
        )
    }

    override fun onLayout(changed: Boolean, l: Int, t: Int, r: Int, b: Int) {
        val density = resources.displayMetrics.density
        viewTree.layoutRoot((r - l) / density, (b - t) / density)
        updateViewport()
        keyboard.update()
    }

    override fun onAttachedToWindow() {
        super.onAttachedToWindow()
        context.applicationContext.registerComponentCallbacks(pressure)
        updateImages()
        firstDisplay = true
        hadFocus = hasWindowFocus()
        requestApplyInsets()
        context.contentResolver.registerContentObserver(
            Settings.Global.getUriFor(Settings.Global.ANIMATOR_DURATION_SCALE),
            false,
            animationScaleObserver,
        )
        postContext(resources.configuration)
        scheduleFrame()
    }

    override fun onDetachedFromWindow() {
        takingOver = false
        reportForeground(false)
        if (handle != 0L) ViewsNative.nativeCancelContacts(handle)
        context.applicationContext.unregisterComponentCallbacks(pressure)
        trimImages()
        awaitingCommit = null
        stopFrames()
        // No keyboard covers a view that is not on screen.
        keyboard.detached()
        context.contentResolver.unregisterContentObserver(animationScaleObserver)
        super.onDetachedFromWindow()
    }

    // Reaches the view only when the activity handles the change itself (`android:configChanges`
    // naming `uiMode`, `locale` or `fontScale`); otherwise the view goes with its window, and the
    // one that replaces it reports the new settings when it is attached.
    override fun onConfigurationChanged(newConfig: Configuration) {
        super.onConfigurationChanged(newConfig)
        postContext(newConfig)
    }

    private fun updateViewport() {
        if (handle == 0L || width == 0 || height == 0) return
        val density = resources.displayMetrics.density
        val safe = safeAreaOverride ?: insets
        ViewsNative.nativeSetViewport(
            handle,
            width / density,
            height / density,
            safe[0] / density,
            safe[1] / density,
            safe[2] / density,
            safe[3] / density,
            density,
        )
        scheduleFrame()
    }

    /**
     * Sends the paywall the settings ABI 2 components read as `$context`, and the font size its
     * texts follow.
     */
    private fun postContext(configuration: Configuration) {
        val message = settings(configuration)
        if (message == postedContext) return
        postedContext = message
        postMessage(message)
    }

    private fun settings(configuration: Configuration): String {
        val (scale, curve) = fontScaleOf(context, configuration)
        return contextMessage(reducedMotion(context), darkTheme(configuration), primaryLocale(configuration), scale, curve)
    }

    // endregion

    // region Frames

    /**
     * Runs the frame that is due now rather than at the next vsync, so the first frame the window
     * draws already shows the flow; the system bars' first reading is taken from it.
     */
    internal fun runPendingFrame() {
        if (!framePosted) return
        Choreographer.getInstance().removeFrameCallback(frameCallback)
        showFrame(System.nanoTime(), opening = true)
    }

    private fun scheduleFrame() {
        wakeHandler.removeCallbacks(wake)
        if (framePosted || handle == 0L || failed) return
        framePosted = true
        Choreographer.getInstance().postFrameCallback(frameCallback)
    }

    /** Runs the next frame at [atSeconds] on the flow's clock; nothing falls due while it is held. */
    private fun scheduleWake(atSeconds: Double) {
        wakeHandler.removeCallbacks(wake)
        val delayMillis = clock.millisUntil(atSeconds) ?: return
        wakeHandler.postDelayed(wake, delayMillis)
    }

    private fun stopFrames() {
        wakeHandler.removeCallbacks(wake)
        if (!framePosted) return
        framePosted = false
        Choreographer.getInstance().removeFrameCallback(frameCallback)
    }

    /**
     * Runs what the display shows next, and schedules the frame after it. The core draws a canvas,
     * and places what code moves, by the sizes the frame before laid out, so views a frame created
     * are complete some frames later. Those run now: nothing is shown before its first drawing and
     * its place are there. So do those after the window's [opening] frame, the first laid out in
     * it. Each runs a moment later, so each has the time a frame's drawing may take.
     */
    private fun showFrame(timeNanos: Long, opening: Boolean = false) {
        framePosted = false
        val timestamp = clock.flowTime(timeNanos / 1_000_000_000.0)
        var wantsNext = runFrame(timestamp) ?: return
        if (opening || createdViews) {
            for (follow in 1..FOLLOWING_FRAMES) {
                if (!wantsNext || failedFrames > 0) break
                wantsNext = runFrame(timestamp + follow / 1000.0) ?: return
            }
        }
        if (wantsNext) {
            scheduleFrame()
        } else {
            scheduleWake(ViewsNative.nativeWakeTime(handle))
        }
    }

    /**
     * Runs one frame of the core at [timestamp] (seconds on the flow's clock), applies
     * its operations and handles its messages. Returns whether the core wants another frame, or
     * `null` when it runs none until something changes.
     *
     * One failed frame can be transient, so it runs again at the next display refresh;
     * [FAILED_FRAME_LIMIT] in a row fail the paywall.
     */
    internal fun runFrame(timestamp: Double): Boolean? {
        if (handle == 0L || failed) return null
        val foreground = inForeground() && isAttachedToWindow && windowVisibility == VISIBLE
        val frontmost = hasWindowFocus() && isShown && !firstDisplay && !isClockHeld
        val enabled = isHapticFeedbackEnabled
        val facts = (if (foreground) 1 else 0) or (if (frontmost) 2 else 0) or (if (enabled) 4 else 0)
        if (facts != feedbackFacts) {
            val message = """{"version":1,"type":"viewFeedback","payload":{"haptics":1,"foreground":$foreground,"frontmost":$frontmost,"enabled":$enabled}}"""
            ViewsNative.nativePostMessage(handle, message)
            feedbackFacts = facts
        }
        contacts.deliverMove()
        val pressed = presses.frameStarted()
        createdViews = false
        surface.lastFrame = timestamp
        val flags = ViewsNative.nativeFrame(handle, timestamp)
        if (flags and ViewsFrameFlags.ERROR != 0) {
            val reason = ViewsNative.nativeLastError(handle) ?: "unknown error"
            if (flags and ViewsFrameFlags.FATAL != 0) {
                fail(reason)
                return null
            }
            failedFrames += 1
            if (failedFrames >= FAILED_FRAME_LIMIT) {
                fail("the flow failed $FAILED_FRAME_LIMIT frames in a row: $reason")
                return null
            }
            if (failedFrames == 1) listener?.onWarning("The flow failed a frame; running it again: $reason")
            return true
        }
        val operations = if (flags and ViewsFrameFlags.HAS_OPERATIONS != 0) {
            readOperations() ?: if (ViewsNative.nativeResync(handle)) readOperations(snapshot = true) else null
        } else {
            emptyList()
        }
        if (operations == null) {
            fail("The flow view could not be restored.")
            return null
        }
        val count = flags ushr ViewsFrameFlags.MESSAGE_SHIFT
        val messages = readFrameMessages(count) { ViewsNative.nativeTakeMessage(handle) }
        if (messages == null || (count > 0) != (flags and ViewsFrameFlags.HAS_MESSAGES != 0)) {
            fail("A flow message was lost.")
            return null
        }
        if (operations.isNotEmpty() && !applyOperations(operations)) {
            fail("A required view operation failed.")
            return null
        }
        failedFrames = 0
        var sourcesChanged = false
        for (message in messages) {
            if (failed || released) return null
            val type = messageType(message)
            if (onlyState && type != "state") continue
            when (type) {
                "loadImage" -> {
                    val url = imageRequestUrl(message)
                    // The core withholds the source until acknowledged. Let it name the layer
                    // so we can size it. Only verified pixels reach the native view.
                    if (url != null) {
                        ViewsNative.nativeImageLoaded(handle, url)
                        sourcesChanged = true
                    }
                }
                "track" -> if (JSONObject(message).optJSONObject("payload")?.optString("name") == "\$paywall_viewed") {
                    pendingView = message
                    awaitingCommit = null
                    invalidate()
                } else {
                    listener?.onMessage(message)
                }
                "purchase", "restore" -> {
                    pressedCheckout(message, pressed)?.let { onCheckoutPressed?.invoke(it) }
                    listener?.onMessage(message)
                }
                else -> listener?.onMessage(message)
            }
        }
        if (revealPending) {
            revealPending = false
            revealFocusedField()
        }
        // The flow answers `back` in the first frame after it: a screen held by the gesture that
        // it did not close goes back.
        if (awaitingBack) {
            awaitingBack = false
            transitions.backAnswered()
        }
        if (handle == 0L || failed) return null
        return sourcesChanged || flags and ViewsFrameFlags.WANTS_NEXT_FRAME != 0
    }

    private fun readOperations(snapshot: Boolean = false): List<ViewOperation>? = try {
        ViewsNative.nativeTakeOperations(handle)?.let { topology.accept(it, snapshot) }
    } catch (_: OperationBatchException) {
        null
    }

    private fun applyOperations(operations: List<ViewOperation>): Boolean {
        val changes = viewTree.apply(operations)
        createdViews = changes.created
        if (changes.issues.isNotEmpty()) return false
        if (changes.reset) transitions.reset()
        for (screen in changes.deletedScreens) transitions.remove(screen)
        for (screen in changes.enteredScreens) transitions.enter(screen)
        for (screen in changes.closingScreens) {
            transitions.leave(screen) { screenEvent(screen.nodeId, "transitionEnd", closing = true) }
        }
        transitions.update(viewTree.screens)
        updateImages()
        viewTree.updateAccessibility()
        transitions.moveAccessibilityFocus()
        if (changes.reset || changes.enteredScreens.isNotEmpty() || changes.closingScreens.isNotEmpty()) {
            sendAccessibilityEvent(AccessibilityEvent.TYPE_WINDOW_STATE_CHANGED)
        }
        val screensMoved = changes.reset || changes.enteredScreens.isNotEmpty() ||
            changes.closingScreens.isNotEmpty() || changes.deletedScreens.isNotEmpty()
        if (screensMoved || changes.changed.any(::showsInWatchedAreas)) onWatchedAreaChange?.invoke()
        if (screensMoved || changes.changed.any { it.kind == NodeKind.SCREEN }) onScreensChange?.invoke()
        changes.haptic?.let { effect ->
            if (!failed && !released && inForeground() && hasVisibleScreen() && canDisplay() && !reducedMotion(context)) {
                // No override flags. Android applies the user's system and view settings.
                performHapticFeedback(
                    when (effect) {
                        HapticEffect.TICK -> HapticFeedbackConstants.CLOCK_TICK
                        HapticEffect.LIGHT -> HapticFeedbackConstants.KEYBOARD_TAP
                        HapticEffect.MEDIUM -> HapticFeedbackConstants.CONTEXT_CLICK
                        HapticEffect.SUCCESS -> if (Build.VERSION.SDK_INT >= 30) HapticFeedbackConstants.CONFIRM else HapticFeedbackConstants.VIRTUAL_KEY
                        HapticEffect.WARNING -> HapticFeedbackConstants.LONG_PRESS
                        HapticEffect.ERROR -> if (Build.VERSION.SDK_INT >= 30) HapticFeedbackConstants.REJECT else HapticFeedbackConstants.LONG_PRESS
                    },
                )
            }
        }
        return true
    }

    /** Whether the flow has drawn a screen, or does in the frame running now. */
    internal val hasScreen: Boolean get() = viewTree.screens.isNotEmpty()

    /**
     * The direction the flow lays its screens out in ([View.LAYOUT_DIRECTION_LTR] or
     * [View.LAYOUT_DIRECTION_RTL]), as the screen arriving or shown declares it
     * ([ViewTree.layoutDirection]); `null` before a screen declares one.
     */
    internal val flowLayoutDirection: Int?
        get() = viewTree.layoutDirection

    private fun screenEvent(id: Int, event: String, closing: Boolean) {
        if (handle == 0L) return
        ViewsNative.nativeScreenEvent(handle, id, event, closing)?.let { listener?.onWarning("A screen transition was not taken: $it") }
        scheduleFrame()
    }

    override fun onWindowVisibilityChanged(visibility: Int) {
        super.onWindowVisibilityChanged(visibility)
        reportForeground(showsFlow(visibility = visibility))
        if (visibility != VISIBLE && displayedBehind) {
            displayedBehind = false
            if (pendingView != null) onDisplayedBehind?.invoke(false)
        }
    }

    override fun onWindowFocusChanged(hasWindowFocus: Boolean) {
        super.onWindowFocusChanged(hasWindowFocus)
        if (hasWindowFocus) hadFocus = true
        reportForeground(showsFlow(focused = hasWindowFocus))
        if (hasWindowFocus && pendingView != null) invalidate()
    }

    private fun hasVisibleScreen(): Boolean = hasWindowFocus() && displaysScreen()

    private fun displaysScreen(): Boolean = isAttachedToWindow && windowVisibility == VISIBLE &&
        viewTree.screens.any { screen ->
            screen.props["closing"]?.bool != true && !screen.navigation.covered && screen.pointerEvents != "none" &&
                screen.isShown && screen.getGlobalVisibleRect(Rect()) &&
                generateSequence<View>(screen) { it.parent as? View }.all { it.alpha > 0.01f && it.isEnabled }
        }

    override fun dispatchDraw(canvas: Canvas) {
        if ((firstDisplay || pendingView != null) && !canDisplay()) {
            fail("The flow is no longer available")
            return
        }
        firstDisplay = false
        super.dispatchDraw(canvas)
        val message = pendingView ?: return
        if (awaitingCommit != null || !(if (displayedBehind) hasVisibleScreen() else displaysScreen())) return
        lateinit var committed: Runnable
        committed = Runnable {
            if (awaitingCommit !== committed) return@Runnable
            awaitingCommit = null
            if (message === pendingView && !failed && !released && displaysScreen()) {
                if (!canDisplay()) {
                    fail("The flow is no longer available")
                    return@Runnable
                }
                if (hasWindowFocus()) {
                    pendingView = null
                    listener?.onMessage(message)
                } else if (!displayedBehind) {
                    displayedBehind = true
                    onDisplayedBehind?.invoke(true)
                }
            }
        }
        awaitingCommit = committed
        if (Build.VERSION.SDK_INT >= 29 && isHardwareAccelerated) {
            viewTreeObserver.registerFrameCommitCallback(committed)
            // The renderer may already have collected callbacks for this traversal.
            postInvalidateOnAnimation()
        } else {
            postOnAnimation(committed)
        }
    }

    private fun fail(message: String) {
        if (failed) return
        failed = true
        trimImages()
        pendingView = null
        stopFrames()
        listener?.onFailure(message)
    }

    // endregion

    // region Text fields and the keyboard

    /** Tells the flow how much of its bottom the keyboard covers, and keeps the focused field clear of it. */
    internal fun keyboardInsetChanged(height: Float) {
        if (height == keyboardInset) return
        keyboardInset = height
        revealPending = true
        if (handle == 0L) return
        ViewsNative.nativeSetKeyboardInset(handle, height)
        scheduleFrame()
    }

    /**
     * Watches every touch for a tap whose pointer went down on no `textInput` view, and reports
     * it before the views below see the tap's release, so before the press of the same tap.
     */
    override fun dispatchTouchEvent(event: MotionEvent): Boolean {
        if (awaitsFocus) return false
        when (event.actionMasked) {
            MotionEvent.ACTION_DOWN -> tapStart = if (landsOnTextInput(event.x, event.y)) null else event.x to event.y
            MotionEvent.ACTION_POINTER_DOWN, MotionEvent.ACTION_CANCEL -> tapStart = null
            MotionEvent.ACTION_MOVE -> if (!withinTap(event)) tapStart = null
            MotionEvent.ACTION_UP -> {
                if (tapStart != null && withinTap(event)) tappedOutsideTextFields()
                tapStart = null
            }
        }
        return contacts.dispatch(event) { super.dispatchTouchEvent(it) }
    }

    private fun withinTap(event: MotionEvent): Boolean {
        val (x, y) = tapStart ?: return false
        return hypot(event.x - x, event.y - y) <= TAP_SLOP * resources.displayMetrics.density
    }

    /** Whether a pointer going down at [x], [y] in this view's pixels lands on a text input. */
    private fun landsOnTextInput(x: Float, y: Float): Boolean {
        val root = viewTree.root
        val point = floatArrayOf(x, y)
        NodeView.toChild(this, root, point)
        var node = root.hitTest(point[0], point[1])
        while (node != null && node !is TextInputNodeView) node = node.parentNode
        return node != null
    }

    private fun tappedOutsideTextFields() {
        if (handle == 0L || focusedField?.field?.isFocused != true) return
        ViewsNative.nativeTextTapOutside(handle)
        scheduleFrame()
    }

    /**
     * Scrolls the focused field into view within its nearest vertical scroll view, above the
     * keyboard. The flow already ends its content at the keyboard's top, so this only moves a
     * scroll view's offset; nothing else avoids the keyboard.
     */
    internal fun revealFocusedField() {
        val field = focusedField?.takeIf { it.field.isFocused } ?: return
        var ancestor = field.parentNode
        while (ancestor != null && (ancestor as? ScrollNodeView)?.scrolls != true) ancestor = ancestor.parentNode
        val scrollNode = ancestor as? ScrollNodeView ?: return
        if (scrollNode.props["scrollDirection"]?.string == "horizontal") return
        val scroller = scrollNode.scroller
        val visible = frameInView(scroller)
        val bottom = min(visible.bottom, height - keyboardInset * resources.displayMetrics.density)
        val frame = frameInView(field)
        val delta = when {
            // Its bottom above the keyboard, unless that pushes its top out of view.
            frame.bottom > bottom -> min(frame.bottom - bottom, frame.top - visible.top)
            frame.top < visible.top -> frame.top - visible.top
            else -> 0f
        }
        if (delta == 0f) return
        val extent = scroller.getChildAt(0)?.height ?: return
        val maxOffset = max(0, extent - scroller.height)
        scroller.scrollTo(scroller.scrollX, (scroller.scrollY + delta).roundToInt().coerceIn(0, maxOffset))
    }

    /** [view]'s bounds in this view's pixels, through every position, scroll and transform in between. */
    private fun frameInView(view: View): RectF {
        val rect = RectF(0f, 0f, view.width.toFloat(), view.height.toFloat())
        var current: View = view
        while (current !== this) {
            if (!current.matrix.isIdentity) current.matrix.mapRect(rect)
            val parent = current.parent as? View ?: break
            rect.offset((current.left - parent.scrollX).toFloat(), (current.top - parent.scrollY).toFloat())
            current = parent
        }
        return rect
    }

    // endregion

    // region Images

    internal fun installImages(manifest: FlowPackageImages) {
        listedImages = manifest.urls.toSet()
        refusedImages.clear()
        wantedImages.clear()
        for (request in requests.values.toList()) cancelImage(request)
        for (url in images.keys.toList()) {
            if (url !in listedImages || (manifest.sha256[url] != null && manifest.sha256[url] != imageSha256[url])) evictImage(url)
        }
        imageSha256 = manifest.sha256
    }

    private fun cancelImage(request: FlowImageLoader.Request) {
        request.cancel()
        // A running decoder keeps its reservation until it returns, including after cancellation.
        if (!request.working) {
            requests.remove(request.url)
            imageBudget.finish(request.url, 0)
        }
    }

    private fun evictImage(url: String) {
        images.remove(url)
        imageBudget.evict(url)
        // The initial acknowledgement only made the URL available for layout.
        if (handle != 0L) ViewsNative.nativeImageLoaded(handle, url)
        viewTree.imageLoaded(url)
    }

    internal fun trimImages() {
        wantedImages.clear()
        for (request in requests.values.toList()) cancelImage(request)
        for (url in images.keys.toList()) evictImage(url)
        for (node in viewTree.views.values) node.updateSurfaces(null)
    }

    private val pressure = object : ComponentCallbacks2 {
        override fun onConfigurationChanged(newConfig: Configuration) {}
        override fun onLowMemory() = trimImages()
        override fun onTrimMemory(level: Int) = trimImages()
    }

    private fun visible(node: NodeView): Boolean {
        val rect = frameInView(node)
        if (!rect.intersect(0f, 0f, viewTree.root.width.toFloat(), viewTree.root.height.toFloat())) return false
        var view: View = node
        while (view !== this) {
            if (view.visibility != VISIBLE || view.alpha <= 0f || (view as? NodeView)?.navigation?.covered == true) return false
            view = view.parent as? View ?: return false
            if (view is ViewGroup && view !== this && view.clipChildren && !rect.intersect(frameInView(view))) return false
        }
        return true
    }

    /** Resolve one demand per URL at its largest visible use, including canvas draws. */
    internal fun updateImages() {
        if (failed || released) return
        wantedImages.clear()
        val surfaces = FlowSurfaceBudget()
        backdropBlurs = viewTree.views.values.mapNotNull { it.backdropBlur }
        for (node in viewTree.views.values) {
            if (node !is ImageNodeView && node !is ExternalNodeView && !node.hasSurfaces && node.backdropBlur == null) continue
            val visible = visible(node)
            node.backdropBlur?.fit(if (visible) surfaces else null, resources.displayMetrics.density)
            if (node.hasSurfaces) node.updateSurfaces(if (visible) surfaces else null)
            if (!visible) continue
            val urls = when (node) {
                is ExternalNodeView -> node.images
                is ImageNodeView -> listOfNotNull(node.props["source"]?.string)
                else -> continue
            }
            val rect = frameInView(node)
            val side = kotlin.math.ceil(max(rect.width(), rect.height())).toInt().coerceIn(1, MAX_IMAGE_SIDE)
            for (url in urls) {
                if (url in listedImages) wantedImages[url] = max(wantedImages[url] ?: 0, side)
            }
        }
        for (request in requests.values.toList()) if (request.url !in wantedImages) cancelImage(request)
        for (url in images.keys.toList()) if (url !in wantedImages) evictImage(url)
        startImages()
    }

    /** The background blurs of the views in the tree. */
    private var backdropBlurs = emptyList<BackdropBlur>()

    @TargetApi(Build.VERSION_CODES.O)
    override fun onDescendantInvalidated(child: View, target: View) {
        super.onDescendantInvalidated(child, target)
        for (blur in backdropBlurs) blur.changedBehind(target)
    }

    private var startingImages = false

    private fun startImages() {
        if (startingImages) return
        startingImages = true
        try {
            for ((url, side) in wantedImages.toList()) {
                if (url !in wantedImages || released || failed) continue
                if (url in refusedImages) continue
                val target = imageBudget.begin(url, side) ?: continue
                val request = FlowImageLoader.Request(url, imageSha256[url], target)
                requests[url] = request
                val owner = java.lang.ref.WeakReference(this)
                val result: (Result<Bitmap?>) -> Unit = { owner.get()?.finishImage(request, it) }
                if (!url.startsWith("data:")) {
                    if (FlowUrlPolicy.permitted(url, request.pin != null) == null) {
                        result(Result.failure(IOException("image URL refused")))
                        continue
                    }
                    val reply = FlowImageReply { answer ->
                        if (!request.cancelled && !request.working) {
                            answer.fold(
                                onSuccess = { FlowImageLoader.decode(request, it, result) },
                                onFailure = { result(Result.failure(it)) },
                            )
                        }
                    }
                    request.reply = reply
                    if (imageSource?.invoke(url, reply) == true) continue
                }
                FlowImageLoader.decode(request, null, result)
            }
        } finally {
            startingImages = false
        }
    }

    private fun finishImage(request: FlowImageLoader.Request, result: Result<Bitmap?>) {
        val url = request.url
        if (requests[url] !== request) return
        requests.remove(url)
        val image = result.getOrNull()
        if (request.cancelled || released || failed) {
            imageBudget.finish(url, 0)
        } else if (imageBudget.finish(url, image?.allocationByteCount ?: 0) && image != null) {
            images[url] = image
            showLoadedImage(url)
        } else {
            refusedImages.add(url)
            val name = if (url.startsWith("data:")) "inline image" else url
            listener?.onWarning("Could not load $name: ${result.exceptionOrNull()?.message ?: "invalid image"}")
            if (result.isSuccess && !url.startsWith("data:")) imageRejected?.invoke(url)
        }
        startImages()
    }

    internal fun showLoadedImage(url: String) {
        // The initial acknowledgement only made the URL available for layout.
        if (handle != 0L) ViewsNative.nativeImageLoaded(handle, url)
        viewTree.imageLoaded(url)
        onWatchedAreaChange?.invoke()
        scheduleFrame()
    }

    /** Supplies a test image instead of the host's pending response in contract tests. */
    internal fun provideDecodedImage(url: String, image: Bitmap) {
        requests[url]?.let { finishImage(it, Result.success(image)) }
    }

    // endregion

    /** What node views reach the core and the view's resources through. */
    private inner class Host : NodeHost {
        override val supportsAdjustments: Boolean get() = handle != 0L
        override val textSystem: TextSystem get() = this@FlowView.textSystem

        override val density: Float get() = resources.displayMetrics.density

        override fun image(url: String): Bitmap? = images[url]

        override fun press(handler: Long) {
            if (handle == 0L || awaitsFocus) return
            presses.press()
            ViewsNative.nativePress(handle, handler)
            scheduleFrame()
        }

        override fun sampleTime(millis: Long) {
            if (handle != 0L) ViewsNative.nativeSampleTime(handle, clock.flowTime(millis / 1000.0))
        }

        override val contacts: FlowContacts get() = this@FlowView.contacts

        override fun nextFrame() = scheduleFrame()

        override fun dragAround(node: Int): DragAround? =
            if (handle == 0L) null else DragAround.unpack(ViewsNative.nativeDragAround(handle, node))

        override fun contactAxes(node: Int): Int = if (handle == 0L) 0 else ViewsNative.nativeContactAxes(handle, node)

        override fun handOver(handler: Long, pointerId: Long, fromX: Float, fromY: Float, x: Float, y: Float): Boolean {
            if (handle == 0L) return false
            scheduleFrame()
            return ViewsNative.nativeHandOver(handle, handler, pointerId, fromX, fromY, x, y)
        }

        override fun contactClaim(pointerId: Long): ContactClaim =
            if (handle == 0L) ContactClaim.ENDED else ContactClaim.entries[ViewsNative.nativeClosedContact(handle, pointerId)]

        override fun pointer(handler: Long, pointerId: Long, phase: Int, x: Float, y: Float, presses: Boolean) {
            if (handle == 0L) return
            // A lifted pointer may press the view it went down on.
            if (phase == PHASE_UP && presses) this@FlowView.presses.press()
            ViewsNative.nativePointer(handle, handler, pointerId, phase, x, y)
            scheduleFrame()
        }

        override fun newPointerId(): Long {
            lastPointerId += 1
            return lastPointerId
        }

        override fun arrow(node: Int, key: String): Boolean {
            if (handle == 0L || released || failed) return false
            val target = ViewsNative.nativeArrow(handle, node, key)
            if (target == 0) return false
            if (target != node) viewTree.node(target)?.requestFocus()
            scheduleFrame()
            return true
        }

        override fun accessibilityAction(handler: Long, name: String): Boolean {
            if (handle == 0L) return false
            if (name == "activate") presses.press()
            val taken = ViewsNative.nativeAccessibilityAction(handle, handler, name)
            scheduleFrame()
            return taken
        }

        override fun textFocused(field: TextInputNodeView) {
            focusedField = field
            revealPending = true
            if (handle == 0L) return
            ViewsNative.nativeTextFocused(handle, field.nodeId)
            scheduleFrame()
        }

        override fun textBlurred(field: TextInputNodeView) {
            if (focusedField === field) focusedField = null
            if (handle == 0L) return
            // False when the surface already moved the keyboard on; nothing to do then.
            ViewsNative.nativeTextBlurred(handle, field.nodeId)
            scheduleFrame()
        }

        override fun textChanged(field: TextInputNodeView, state: TextFieldState, edit: TextEdit?, byUser: Boolean): Long? {
            if (handle == 0L) return null
            val revision = if (edit == null) {
                ViewsNative.nativeTextChanged(
                    handle,
                    field.nodeId,
                    state.text,
                    state.selectionBase,
                    state.selectionExtent,
                    state.composing,
                    byUser,
                )
            } else {
                ViewsNative.nativeTextEdited(
                    handle,
                    field.nodeId,
                    state.text,
                    state.selectionBase,
                    state.selectionExtent,
                    edit.start,
                    edit.end,
                    edit.inserted,
                    state.composing,
                    byUser,
                )
            }
            scheduleFrame()
            return revision.takeIf { it != -1L }
        }

        override fun textAction(field: TextInputNodeView, action: String) {
            if (handle == 0L) return
            ViewsNative.nativeTextAction(handle, field.nodeId, action)
            scheduleFrame()
        }

        override fun componentFactory(renderer: String): NativeComponentFactory? = components[renderer]

        override fun componentMissing(renderer: String) {
            if (!missingComponents.add(renderer)) return
            listener?.onWarning("The flow shows native component $renderer, which this app does not provide; it shows nothing in its place")
        }

        override fun componentEvent(nodeId: Int, name: String, payload: String) {
            if (handle == 0L) return
            // An event the flow takes no more (it ended, or the component stopped running) is
            // dropped. A failure is reported without its payload, which may hold the app's data.
            val result = ViewsNative.nativeDeliverComponentEvent(handle, nodeId, name, payload)
            if (result == ViewsNative.COMPONENT_EVENT_FAILED && failedComponentEvents.add(name)) {
                listener?.onWarning("The flow could not take the event \"$name\" of a native component; later failures of it are not reported")
            }
            scheduleFrame()
        }

        override fun componentWrite(nodeId: Int, key: String, value: String) {
            if (handle == 0L) return
            // A value the prop holds already, or one the flow no longer takes, changes nothing. A
            // refusal is reported without the value, which may hold the app's data.
            val result = ViewsNative.nativeWriteComponentProp(handle, nodeId, key, value)
            if (result == ViewsNative.COMPONENT_PROP_FAILED && failedComponentWrites.add(key)) {
                listener?.onWarning("The flow refused a native component's write of \"$key\"; later failures of it are not reported")
            }
            scheduleFrame()
        }

        override fun scrolled(node: NodeView) {
            updateImages()
            if (showsInWatchedAreas(node)) onWatchedAreaChange?.invoke()
        }

        override fun componentSize(nodeId: Int, width: Float, height: Float) {
            if (handle == 0L) return
            // False only for a view that shows no component of the app's any more, which a frame
            // deletes, or a size the measure never gives.
            ViewsNative.nativeSetComponentSize(handle, nodeId, width, height)
            scheduleFrame()
        }
    }

    companion object {
        /** Newest flow package format version this renderer reads; 0 without its native library. */
        @JvmStatic
        val packageAbiVersion: Int
            get() = if (ViewsNative.isAvailable) ViewsNative.nativePackageAbiVersion() else 0

        /** Oldest flow package format version this renderer reads; 0 without its native library. */
        @JvmStatic
        val minPackageAbiVersion: Int
            get() = if (ViewsNative.isAvailable) ViewsNative.nativeMinPackageAbiVersion() else 0

        /**
         * Decodes an image off the main thread, at most [MAX_IMAGE_SIDE] pixels on a side;
         * `null` when the bytes are not an image Android decodes.
         */
        internal fun decode(bytes: ByteArray, displaySide: Int): Bitmap? {
            val bounds = BitmapFactory.Options().apply { inJustDecodeBounds = true }
            BitmapFactory.decodeByteArray(bytes, 0, bytes.size, bounds)
            if (bounds.outWidth <= 0 || bounds.outHeight <= 0 ||
                bounds.outWidth.toLong() * bounds.outHeight > 8192L * 8192 || displaySide <= 0
            ) return null
            var sample = 1
            while (max(bounds.outWidth, bounds.outHeight).toLong() > displaySide.toLong() * sample) sample *= 2
            return BitmapFactory.decodeByteArray(bytes, 0, bytes.size, BitmapFactory.Options().apply { inSampleSize = sample })
        }
    }
}

/** The `type` of a bridge envelope, or `null` when it is not JSON. */
internal fun messageType(message: String): String? = try {
    JSONObject(message).optString("type")
} catch (error: JSONException) {
    null
}

/** The `url` of a `loadImage` envelope's payload, or `null` when it has none. */
private fun imageRequestUrl(message: String): String? = try {
    JSONObject(message).getJSONObject("payload").getString("url")
} catch (error: JSONException) {
    null
}


/** Stage the complete outbox before delivering anything, even when a later read fails. */
internal inline fun readFrameMessages(count: Int, take: () -> String?): List<String>? {
    if (count == 0) return emptyList()
    val messages = ArrayList<String>()
    repeat(count) { messages.add(take()?.takeIf { it.isNotEmpty() } ?: return null) }
    return messages
}

/**
 * Presses that reached the core: a tap lifted on a view, a key or a screen reader's activation.
 * The core runs a press in the next frame, so a checkout the flow sends in that frame followed it;
 * one sent in a later frame, from a timer, a gesture, an app's reply or a restored state, did not.
 */
internal class PressWindow {
    private var presses = 0L
    private var beforeFrame = 0L

    fun press() {
        presses += 1
    }

    /** Called as a frame starts: whether a press came since the frame before started. */
    fun frameStarted(): Boolean = (presses != beforeFrame).also { beforeFrame = presses }

    fun reset() {
        presses = 0L
        beforeFrame = 0L
    }
}

/**
 * The request id of [message] when it is a `purchase` or `restore` sent in a frame that followed a
 * fresh press ([pressed]); `null` for any other message, or one that followed no press.
 */
internal fun pressedCheckout(message: String, pressed: Boolean): String? {
    if (!pressed) return null
    return try {
        val envelope = JSONObject(message)
        envelope.optString("requestId").takeIf {
            it.isNotEmpty() && envelope.optString("type") in setOf("purchase", "restore")
        }
    } catch (error: JSONException) {
        null
    }
}

/** Where a view's flows keep their attempt journal: the app's private storage, kept out of backups. */
internal fun journalDirectory(context: Context): File = File(context.noBackupFilesDir, "voidhash-flow-journal")

/**
 * [message] with the accessibility a presenter of this module provides added to a `configure`
 * envelope's capabilities: the flow's elements and their range values reach accessibility
 * services and hardware keys. It also carries the text size and reduced motion of [settings], the
 * device's `context` envelope, so that the first frame is drawn with them.
 */
internal fun withPresenterFacts(message: String, settings: () -> String): String {
    if (!message.contains("\"configure\"")) return message
    val envelope = try {
        JSONObject(message)
    } catch (_: JSONException) {
        return message // The core reports the malformed envelope.
    }
    if (envelope.optString("type") != "configure") return message
    val payload = envelope.optJSONObject("payload") ?: return message
    val capabilities = payload.optJSONArray("capabilities") ?: org.json.JSONArray()
    for (name in listOf("closed-accessibility-1", "closed-accessibility-2")) {
        if ((0 until capabilities.length()).none { capabilities.optString(it) == name }) capabilities.put(name)
    }
    payload.put("capabilities", capabilities)
    val device = JSONObject(settings()).getJSONObject("payload")
    if (!payload.has("reducedMotion")) payload.put("reducedMotion", device.get("reducedMotion"))
    if (!payload.has("fontScale")) {
        for (name in listOf("fontScale", "fontScaleCurve")) payload.putOpt(name, device.opt(name))
    }
    return envelope.toString()
}
