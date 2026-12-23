package com.voidhash.ui

import kotlin.math.abs
import kotlin.math.max

/** The dragged layer a touch on a scroll view may go to, as the core answers it. */
internal data class DragAround(
    /** The `onPointer` handler of the layer's view. */
    val handler: Long,
    /** It takes the touch before the scroll view does. */
    val first: Boolean,
    /** The ends of the content at which it takes over. */
    val atStart: Boolean = true,
    val atEnd: Boolean = true,
) {
    companion object {
        /** Reads the packed answer of [ViewsNative.nativeDragAround]; `null` when it is negative. */
        fun unpack(packed: Long): DragAround? = if (packed < 0) {
            null
        } else {
            DragAround(packed and 0xffffffffL, packed shr 32 and 1L != 0L, packed shr 33 and 1L != 0L, packed shr 34 and 1L != 0L)
        }
    }
}

/** The movements of a touch that a layer takes, as bits ([ViewsNative.nativeContactAxes]). */
internal const val AXIS_HORIZONTAL = 1
internal const val AXIS_VERTICAL = 2

/** The layer the touch landed on hears every move. */
internal const val AXIS_EVERY = 4

/** A dragged layer takes the touch as it lands. */
internal const val AXIS_LANDING = 8

/** What the core does with a touch ([ViewsNative.nativeClosedContact]). */
internal enum class ContactClaim {
    /** It has ended, also when the core ended it. */
    ENDED,
    UNDECIDED,

    /** A layer has it until it lifts. */
    OWNED,

    /** No layer moves with it. */
    FREE,
}

/**
 * Who gets a touch that scroll views and dragged layers may both move with (the component model's
 * "Who owns a contact"): what the host settles itself, from what it saw as the touch landed. The
 * core decides between the layers.
 */
internal class ContactPlan(
    /** The scroll views the touch landed in, innermost first. */
    val scrolls: List<Scroll>,
    /** How many of [scrolls], from the innermost, may scroll with it: none around a layer that hears every move. */
    val reach: Int = scrolls.size,
) {
    class Scroll(
        val horizontal: Boolean,
        /** It lies between the point and the layer that hears the touch. */
        val inside: Boolean,
        /** Its content was at that end as the touch landed. Content that fits is at both. */
        val atStart: Boolean,
        val atEnd: Boolean,
        val around: DragAround?,
    )

    sealed interface Verdict {
        /** It has not moved far enough to tell. */
        data object Undecided : Verdict

        /** The core decides which layer moves, if any. */
        data object Layers : Verdict

        /** The layer with [handler] takes it from the scroll view at [index] of [scrolls]. */
        data class HandOver(val handler: Long, val index: Int) : Verdict

        /** The scroll view at [index] of [scrolls] may have it; -1 for none. */
        data class Scrolls(val index: Int) : Verdict
    }

    /** Whether the core waits for the scroll views in the way to say whether they want the touch. */
    val scrollsInside: Boolean get() = scrolls.any { it.inside }

    /** Who has the touch once it moved by [dx], [dy] dp since it landed. */
    fun verdict(dx: Float, dy: Float): Verdict {
        if (max(abs(dx), abs(dy)) < SLOP) return Verdict.Undecided
        // A scroll view between the point and the layer that hears the touch has what moves along
        // it before that layer does.
        return if (scrolls.any { it.inside && along(it, dx, dy) }) scrolling(dx, dy) else Verdict.Layers
    }

    /**
     * Who has it when no layer the core knows takes it: from the inside out, the first scroll view
     * along the movement that can still scroll that way, or the layer around one that can't.
     */
    fun scrolling(dx: Float, dy: Float): Verdict {
        for ((index, scroll) in scrolls.withIndex()) {
            if (!along(scroll, dx, dy)) continue
            val around = scroll.around
            if (around?.first == true) return Verdict.HandOver(around.handler, index)
            // Moving the content's start further in shows what is before it: past the start.
            val pastStart = (if (scroll.horizontal) dx else dy) > 0
            if (!(if (pastStart) scroll.atStart else scroll.atEnd)) return Verdict.Scrolls(index)
            // Without a layer around it, the scroll view around it comes next, as the platform has it.
            if (around == null) continue
            return if (if (pastStart) around.atStart else around.atEnd) Verdict.HandOver(around.handler, index) else Verdict.Scrolls(index)
        }
        return Verdict.Scrolls(scrolls.indexOfFirst { along(it, dx, dy) })
    }

    /** Whether a touch that moved by [dx], [dy] dp is a scroll view's, also at the end of its content. */
    fun scrolls(dx: Float, dy: Float): Boolean =
        scrolls.take(reach).any { along(it, dx, dy) && !(it.atStart && it.atEnd) }

    /** The plan of a touch that scrolls: the ends are where [atStart] and [atEnd] say they are now. */
    fun now(atStart: (Int) -> Boolean, atEnd: (Int) -> Boolean) = ContactPlan(
        scrolls.mapIndexed { index, scroll ->
            // Whether a layer goes first was settled as the touch landed.
            Scroll(scroll.horizontal, scroll.inside, atStart(index), atEnd(index), scroll.around?.copy(first = false))
        },
        reach,
    )

    companion object {
        /** How far a touch moves before anything is decided, in dp, as in the core. */
        const val SLOP = 10f

        private fun along(scroll: Scroll, dx: Float, dy: Float) =
            if (scroll.horizontal) abs(dx) > abs(dy) else abs(dy) > abs(dx)
    }
}
