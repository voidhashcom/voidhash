package com.voidhash.sdk.errors

import kotlin.math.min

private const val MINUTE_MS = 60_000L

/** One error is sent this often at once, then once a minute. */
private const val PER_ERROR = 5

/** All errors together are sent this often at once, then once a minute. */
private const val OVERALL = 30

/** How many different errors are counted at once; the longest unseen is forgotten first. */
private const val MAX_COUNTED = 50

/**
 * Decides which errors are sent, so that one thrown in a loop floods neither the network nor the
 * queue.
 */
internal class ErrorLimiter {
    private class Bucket(var left: Int, var refilledAt: Long) {
        /** Errors like this one left out since the last that was sent. */
        var omitted = 0

        fun refill(most: Int, now: Long) {
            val minutes = (now - refilledAt).floorDiv(MINUTE_MS)
            // A clock set back starts the minute again rather than stopping the refill until it
            // catches up.
            if (minutes < 0) refilledAt = now
            if (minutes <= 0) return
            left = min(most.toLong(), left + minutes).toInt()
            refilledAt += minutes * MINUTE_MS
        }
    }

    private var overall: Bucket? = null

    /** In the order they were last seen. */
    private val counted = object : LinkedHashMap<String, Bucket>(16, 0.75f, true) {
        override fun removeEldestEntry(eldest: MutableMap.MutableEntry<String, Bucket>): Boolean = size > MAX_COUNTED
    }

    /**
     * How many errors like this one were left out since the last that was sent, or `null` to leave
     * this one out too.
     */
    @Synchronized
    fun admit(key: String, now: Long): Int? {
        val overall = overall ?: Bucket(OVERALL, now).also { overall = it }
        val bucket = counted.getOrPut(key) { Bucket(PER_ERROR, now) }
        overall.refill(OVERALL, now)
        bucket.refill(PER_ERROR, now)
        if (overall.left == 0 || bucket.left == 0) {
            bucket.omitted += 1
            return null
        }
        overall.left -= 1
        bucket.left -= 1
        return bucket.omitted.also { bucket.omitted = 0 }
    }
}
