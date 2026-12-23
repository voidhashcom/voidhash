package com.voidhash.ui

import android.view.MotionEvent
import android.view.View
import android.view.ViewGroup
import kotlin.math.abs

/**
 * Settles with the core whether a dragged layer or a scroll view moves with a touch
 * ([ContactPlan]). It sees the touches of [flow] before the views do, and follows only those a
 * layer may drag with; every other touch goes on at once, so scrolling starts as it does without it.
 *
 * Until it is settled the scroll views under the touch don't scroll ([holds]): Android's touch
 * slop is smaller than the distance at which the core decides. A layer that takes the touch ends
 * it for the views under it, as a parent that intercepts does, and so ends any press. While a
 * scroll view has the touch, a layer around it may still take over at the end of the content.
 *
 * A layer around the one it landed on that hears every move ([Contact.listeners]) hears it too.
 * Once the finger moves and nothing inside that layer scrolls, the touch is the layer's: no press
 * comes of it, and nothing around the layer scrolls. A text field is like a button until it has the
 * focus, and keeps its touches from then on. A native component always keeps its own: the layer
 * hears a tap on it land and lift, and no more once the finger moves.
 *
 * Only the finger's movement reaches a layer. A fling and a wheel are the scroll view's.
 *
 * Android gathers the moves of a frame and shifts the last one ahead of the finger, which suits
 * scrolling. A finger that lifts would then seem to jump back, and the layer hear a speed the
 * finger never had. So a layer's touch is asked for unshifted ([unshifted]), and what the finger
 * did since the last frame reaches the layer once, before the next one or its lift ([deliverMove]).
 */
internal class FlowContacts(private val flow: ViewGroup, private val root: NodeView, private val host: NodeHost) {
    private enum class Stage {
        /** Nothing moves yet. */
        UNDECIDED,

        /** Its layer had it as it landed, and it may still be a tap on what is under it. */
        EVERY,

        /** A layer has it until it lifts, and the views have heard it end. */
        TAKEN,

        /** A scroll view may have it. */
        RELEASED,
    }

    private companion object {
        /** Just more than the distance from which the core drags, in dp, so rounding never leaves it short. */
        const val DRAGS = ContactPlan.SLOP + 0.1f
    }

    private class Contact(
        val pointer: Int,
        val id: Long,
        /** The innermost view under it that hears pointers; `null` for a component that keeps its touches. */
        val landed: NodeView?,
        /** The layers around [landed] that hear every move, whichever layer moves, innermost first. */
        val listeners: List<NodeView>,
        /** The text field it landed on, which has it once a long press focuses it. */
        val field: TextInputNodeView?,
        val scrolls: List<ScrollNodeView>,
        val plan: ContactPlan,
        /** The presentation that may drag with it. */
        val presentation: ScreenGestures?,
        val downX: Float,
        val downY: Float,
        var stage: Stage,
    ) {
        /** The view it is reported to. */
        var target = landed

        /** It is still reported to the core for [target]. */
        var reported = landed != null

        /** It is still reported to the core for [listeners]. */
        var heard = listeners.isNotEmpty()

        /** A layer takes it as it lands, but what is under it comes first: the core hears nothing yet. */
        var waits = false

        /** The view it landed on has the touch too, and presses if it stays a tap. */
        var adopted = false

        /** It moved, which a layer heard: a scroll view that has it at the end of its content doesn't end a press itself. */
        var spent = false

        /** The scroll view that has it, while a layer may still take over. */
        var scroll = -1

        /** How far it went past the end of that one's content, in pixels: positive past the start. */
        var past = 0f
        var lastX = downX
        var lastY = downY
    }

    private var contact: Contact? = null

    /** Where the finger is, which the layer that has it hasn't heard yet. */
    private var latest: MotionEvent? = null

    /** The gesture goes on with other fingers after a layer had it: the views were told it ended. */
    private var swallows = false
    private val density: Float get() = host.density.takeIf { it > 0 } ?: 1f

    /** Whether [scroll] must not start with the touch in progress. */
    fun holds(scroll: ScrollNodeView): Boolean {
        val contact = contact ?: return false
        val index = contact.scrolls.indexOf(scroll)
        return index >= 0 && (contact.stage != Stage.RELEASED || index >= contact.plan.reach)
    }

    /** [view] got the touch of [pointer]; returns the id it is already reported with, if this reports it. */
    fun adopt(pointer: Int, view: NodeView): Long? {
        val contact = contact?.takeIf { it.pointer == pointer && it.landed === view && it.reported } ?: return null
        contact.adopted = true
        return contact.id
    }

    /** Whether [pointer] may still press the view it landed on. */
    fun presses(pointer: Int): Boolean = contact?.takeIf { it.pointer == pointer }?.spent != true

    /** The view [pointer] landed on lost it, to a scroll view or someone above. */
    fun lost(pointer: Int) {
        contact?.takeIf { it.pointer == pointer && it.stage != Stage.TAKEN }?.let(::drop)
    }

    /** Dispatches [event], in [flow]'s pixels; [pass] gives it to the views. */
    fun dispatch(event: MotionEvent, pass: (MotionEvent) -> Boolean): Boolean {
        when (event.actionMasked) {
            MotionEvent.ACTION_DOWN -> {
                end()
                val contact = land(event)
                this.contact = contact
                if (contact != null && contact.scrolls.isEmpty() && contact.presentation == null) unshifted(event)
                if (contact != null) {
                    // The core keeps the last view it hears of as the one it landed on.
                    listen(contact, event, PHASE_DOWN)
                    report(contact, event, PHASE_DOWN)
                    if (contact.stage == Stage.UNDECIDED && !contact.waits && contact.reported &&
                        host.contactClaim(contact.id) == ContactClaim.OWNED
                    ) {
                        // A presentation that drags still goes first, as it does before every view in it.
                        contact.stage = if (contact.presentation == null) Stage.TAKEN else Stage.EVERY
                    }
                    if (contact.stage == Stage.TAKEN) {
                        flow.parent?.requestDisallowInterceptTouchEvent(true)
                        return true
                    }
                }
                val taken = pass(event)
                return taken || contact != null
            }
            MotionEvent.ACTION_CANCEL -> {
                val passes = !swallows && contact?.stage != Stage.TAKEN
                end()
                return !passes || pass(event)
            }
        }
        if (swallows) return true
        val contact = contact ?: return pass(event)
        if (event.actionMasked == MotionEvent.ACTION_MOVE) return moved(contact, event, pass)
        val lifts = event.getPointerId(event.actionIndex) == contact.pointer
        val taken = contact.stage == Stage.TAKEN
        if (lifts) {
            deliverMove()
            listen(contact, event, PHASE_UP)
            report(contact, event, PHASE_UP)
        }
        val handled = taken || pass(event)
        if (lifts) {
            this.contact = null
            swallows = taken
        }
        return handled
    }

    private fun moved(contact: Contact, event: MotionEvent, pass: (MotionEvent) -> Boolean): Boolean {
        val index = event.findPointerIndex(contact.pointer)
        if (index < 0) return contact.stage == Stage.TAKEN || pass(event)
        if (contact.stage == Stage.TAKEN) {
            latest?.recycle()
            latest = MotionEvent.obtain(event)
            host.nextFrame()
            return true
        }
        if (contact.field?.field?.isFocused == true) release(contact, -1)
        listen(contact, event, PHASE_MOVE)
        when (contact.stage) {
            Stage.TAKEN -> return true
            Stage.EVERY, Stage.UNDECIDED -> {
                // A presentation that drags goes first, as it does before every view in it.
                if (contact.presentation != null) {
                    val handled = pass(event)
                    if (contact.presentation.holdsTouch) drop(contact) else decide(contact, event, index, pass)
                    return handled
                }
                decide(contact, event, index, pass)
                if (contact.stage == Stage.TAKEN) return true
            }
            Stage.RELEASED -> {
                report(contact, event, PHASE_MOVE)
                takeOver(contact, event, index, pass)
                if (contact.stage == Stage.TAKEN) return true
            }
        }
        contact.lastX = event.getX(index)
        contact.lastY = event.getY(index)
        return pass(event)
    }

    /** Tells the layer that has the touch where the finger is now, before a frame is drawn. */
    fun deliverMove() {
        val event = latest ?: return
        latest = null
        contact?.let {
            listen(it, event, PHASE_MOVE)
            report(it, event, PHASE_MOVE)
        }
        event.recycle()
    }

    /** The rest of the touch of [event] arrives as the finger moved. */
    private fun unshifted(event: MotionEvent) = flow.requestUnbufferedDispatch(event)

    private fun decide(contact: Contact, event: MotionEvent, index: Int, pass: (MotionEvent) -> Boolean) {
        if (this.contact !== contact || !contact.reported && !contact.heard) return
        val x = event.getX(index)
        val y = event.getY(index)
        val dx = (x - contact.downX) / density
        val dy = (y - contact.downY) / density
        var verdict = contact.plan.verdict(dx, dy)
        // What is used with the finger's movement keeps it.
        if (contact.landed == null) return if (verdict == ContactPlan.Verdict.Undecided) Unit else release(contact, -1)
        // The view it landed on sees it move, unless a scroll view in it may have it.
        if (contact.stage == Stage.EVERY) {
            report(contact, event, PHASE_MOVE)
            if (verdict == ContactPlan.Verdict.Layers) return take(contact, event, pass)
        } else if (verdict == ContactPlan.Verdict.Layers ||
            verdict == ContactPlan.Verdict.Undecided && !contact.plan.scrollsInside && !contact.waits
        ) {
            if (contact.waits) {
                contact.waits = false
                report(contact, event, PHASE_DOWN, contact.downX, contact.downY)
            }
            report(contact, event, PHASE_MOVE)
            val claim = host.contactClaim(contact.id)
            if (claim == ContactClaim.OWNED) return take(contact, event, pass)
            if (verdict == ContactPlan.Verdict.Layers) {
                verdict = if (claim == ContactClaim.UNDECIDED) ContactPlan.Verdict.Undecided else contact.plan.scrolling(dx, dy)
            }
        }
        when (verdict) {
            is ContactPlan.Verdict.HandOver -> {
                if (!presentationDrags(contact, verdict.index) &&
                    handOver(contact, event, verdict.handler, contact.downX, contact.downY, x, y)
                ) {
                    take(contact, event, pass)
                } else {
                    settle(contact, event, verdict.index, dx, dy, pass)
                }
            }
            is ContactPlan.Verdict.Scrolls -> settle(contact, event, verdict.index, dx, dy, pass)
            else -> {}
        }
    }

    /** No layer moves with [contact]: the scroll view at [scroll] has it, or else the layer around it that hears every move. */
    private fun settle(contact: Contact, event: MotionEvent, scroll: Int, dx: Float, dy: Float, pass: (MotionEvent) -> Boolean) {
        val every = contact.stage == Stage.EVERY
        if (!contact.heard && !every) return release(contact, scroll)
        contact.spent = true
        if (contact.plan.scrolls(dx, dy)) {
            quiet(contact)
            return release(contact, scroll)
        }
        if (!every) quiet(contact)
        take(contact, event, pass)
    }

    /** Gives the layer around the scroll view that has the touch the rest of it, once the finger moves past the content's end. */
    private fun takeOver(contact: Contact, event: MotionEvent, index: Int, pass: (MotionEvent) -> Boolean) {
        val scroll = contact.plan.scrolls.getOrNull(contact.scroll) ?: return
        if (contact.plan.scrolls.none { it.around != null } || presentationDrags(contact, contact.scroll)) return
        val x = event.getX(index)
        val y = event.getY(index)
        val by = contact.past + if (scroll.horizontal) x - contact.lastX else y - contact.lastY
        if (by == 0f) return
        val verdict = contact.plan.now({ contact.scrolls[it].atStart }, { contact.scrolls[it].atEnd })
            .scrolling(if (scroll.horizontal) by else 0f, if (scroll.horizontal) 0f else by)
        if (verdict !is ContactPlan.Verdict.HandOver) {
            contact.past = 0f
            return
        }
        // A finger wavers, and samples of it may arrive out of order.
        contact.past = by
        if (abs(by) < ContactPlan.SLOP * density) return
        // It drags from here: the way it scrolled until now is not the layer's.
        val back = if (by > 0) -DRAGS * density else DRAGS * density
        val fromX = if (scroll.horizontal) x + back else x
        val fromY = if (scroll.horizontal) y else y + back
        if (handOver(contact, event, verdict.handler, fromX, fromY, x, y)) take(contact, event, pass)
    }

    /** Whether the presentation around the scroll view at [index] moves along it, and so comes first. */
    private fun presentationDrags(contact: Contact, index: Int): Boolean =
        contact.presentation != null && contact.plan.scrolls.getOrNull(index)?.horizontal == false

    private fun handOver(
        contact: Contact, event: MotionEvent, handler: Long, fromX: Float, fromY: Float, x: Float, y: Float,
    ): Boolean {
        val target = generateSequence(contact.landed) { it.parentNode }.firstOrNull { it.handler("onPointer") == handler } ?: return false
        val from = local(target, fromX, fromY) ?: return false
        val at = local(target, x, y) ?: return false
        host.sampleTime(event.eventTime)
        if (!host.handOver(handler, contact.id, from[0], from[1], at[0], at[1])) return false
        contact.target = target
        contact.reported = true
        contact.waits = false
        return true
    }

    /** A layer has the touch until it lifts: nothing scrolls and nothing is pressed. */
    private fun take(contact: Contact, event: MotionEvent, pass: (MotionEvent) -> Boolean) {
        contact.stage = Stage.TAKEN
        unshifted(event)
        val cancel = MotionEvent.obtain(event).apply { action = MotionEvent.ACTION_CANCEL }
        pass(cancel)
        cancel.recycle()
        // The app's own scroll views around the flow had their chance before.
        flow.parent?.requestDisallowInterceptTouchEvent(true)
    }

    /** The scroll view at [scroll] of the plan may have the touch now. */
    private fun release(contact: Contact, scroll: Int) {
        contact.stage = Stage.RELEASED
        contact.scroll = scroll
        listen(contact, null, PHASE_CANCEL)
        // The view it landed on hears the rest of it, unless a scroll view in it has the touch.
        if (!contact.adopted) quiet(contact)
    }

    /** Ends every report of [contact] to the core without a press. */
    private fun drop(contact: Contact) {
        listen(contact, null, PHASE_CANCEL)
        quiet(contact)
    }

    /** Ends the report of [contact] for its view without a press. */
    private fun quiet(contact: Contact) {
        report(contact, null, PHASE_CANCEL)
        contact.reported = false
    }

    private fun end() {
        latest?.recycle()
        latest = null
        contact?.let(::drop)
        contact = null
        swallows = false
    }

    /** Tells the layers around it that hear every move. */
    private fun listen(contact: Contact, event: MotionEvent?, phase: Int) {
        if (!contact.heard) return
        // The view it landed on is the one that may be pressed.
        for (layer in contact.listeners) deliver(contact, layer, event, phase, presses = false)
        if (phase == PHASE_CANCEL) contact.heard = false
    }

    private fun report(contact: Contact, event: MotionEvent?, phase: Int, x: Float? = null, y: Float? = null) {
        if (contact.waits || !contact.reported) return
        contact.target?.let { deliver(contact, it, event, phase, contact.stage != Stage.TAKEN, x, y) }
    }

    private fun deliver(
        contact: Contact, view: NodeView, event: MotionEvent?, phase: Int, presses: Boolean, x: Float? = null, y: Float? = null,
    ) {
        val handler = view.handler("onPointer") ?: return
        val index = event?.findPointerIndex(contact.pointer) ?: -1
        val at = if (event != null && index >= 0) local(view, x ?: event.getX(index), y ?: event.getY(index)) else null
        event?.let { host.sampleTime(it.eventTime) }
        if (at == null) {
            // Cancelled, or the view is gone or has no size: nothing says where the finger is on it.
            host.pointer(handler, contact.id, PHASE_CANCEL, 0f, 0f, presses)
        } else {
            host.pointer(handler, contact.id, phase, at[0], at[1], presses)
        }
    }

    /** [x], [y] in [flow]'s pixels as [view]'s logical pixels; `null` once it left the flow. */
    private fun local(view: View, x: Float, y: Float): FloatArray? {
        val path = generateSequence(view) { it.parent as? View }.takeWhile { it !== flow }.toList()
        if (path.last().parent !== flow) return null
        val point = floatArrayOf(x, y)
        var parent: View = flow
        for (child in path.asReversed()) {
            NodeView.toChild(parent, child, point)
            parent = child
        }
        if (!point[0].isFinite() || !point[1].isFinite()) return null
        return floatArrayOf(point[0] / density, point[1] / density)
    }

    /** What the touch going down with [event] may move; `null` when no layer moves with it. */
    private fun land(event: MotionEvent): Contact? {
        val point = floatArrayOf(event.x, event.y)
        NodeView.toChild(flow, root, point)
        val hit = root.hitTest(point[0], point[1]) ?: return null
        val field = hit as? TextInputNodeView
        if (field?.field?.isFocused == true) return null
        val component = (hit as? ExternalNodeView)?.componentView != null
        val link = (hit as? TextNodeView)?.let { text ->
            local(text, event.x, event.y)?.let { (x, y) -> text.pressableRun(x * density, y * density) }
        } != null
        var landed: NodeView? = null
        val around = ArrayList<NodeView>()
        var presentation: ScreenGestures? = null
        val scrolls = ArrayList<Pair<ScrollNodeView, NodeView?>>()
        for (node in generateSequence(hit) { it.parentNode }) {
            if (node.handler("onPointer") != null) if (landed == null && !component) landed = node else around.add(node)
            if (node is ScrollNodeView && node.scrolls) scrolls.add(node to landed)
            presentation = presentation ?: node.screenGestures?.takeIf { it.drags }
        }
        val axes = landed?.let { host.contactAxes(it.nodeId) } ?: 0
        val every = axes and AXIS_EVERY != 0
        val listeners = around.filter { host.contactAxes(it.nodeId) and AXIS_EVERY != 0 }
        if (landed == null && listeners.isEmpty()) return null
        // Nothing around the innermost layer that hears every move scrolls with it.
        val hears = if (every) landed else listeners.firstOrNull()
        val plan = ContactPlan(
            scrolls.map { (scroll, heardBy) ->
                ContactPlan.Scroll(
                    scroll.horizontal, heardBy == null && landed != null, scroll.atStart, scroll.atEnd,
                    if (every || landed == null) null else host.dragAround(scroll.nodeId),
                )
            },
            if (hears == null) scrolls.size else scrolls.count { (scroll, _) -> scroll.inside(hears) },
        )
        if (axes == 0 && listeners.isEmpty() && plan.scrolls.all { it.around == null }) return null
        return Contact(
            event.getPointerId(0), host.newPointerId(), landed, listeners, field, scrolls.map { it.first }, plan, presentation,
            event.x, event.y, if (every) Stage.EVERY else Stage.UNDECIDED,
        ).apply {
            // A text field and a link have a press of their own, which a button around them doesn't show.
            waits = axes and AXIS_LANDING != 0 && plan.scrollsInside || !every && landed != null && (field != null || link)
        }
    }

    private fun NodeView.inside(layer: NodeView) = generateSequence(parentNode) { it.parentNode }.any { it === layer }
}
