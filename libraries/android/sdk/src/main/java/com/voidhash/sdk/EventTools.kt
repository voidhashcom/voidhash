package com.voidhash.sdk

import com.voidhash.sdk.network.SdkClock
import java.util.Date
import java.util.concurrent.atomic.AtomicBoolean

/**
 * An analytics event as it will be stored and sent, given to [VoidhashOptions.beforeSend].
 *
 * @property name the event's name: one you capture, or one the SDK records, such as `$screen`.
 * @property properties your properties and defaults with the SDK's `$` properties.
 * @property eventId the event's own id, which Voidhash records it once by.
 * @property distinctId who the event is recorded for.
 * @property sessionId the analytics session it belongs to; `null` for none.
 * @property timestamp when it happened, by the device's clock.
 */
class VoidhashAnalyticsEvent internal constructor(
    val name: String,
    val properties: Map<String, Any?>,
    val eventId: String,
    val distinctId: String,
    val sessionId: String?,
    val timestamp: Date,
) {
    /** This event with [properties] in place of its own, to return from [VoidhashBeforeSend]. */
    fun withProperties(properties: Map<String, Any?>): VoidhashAnalyticsEvent =
        VoidhashAnalyticsEvent(name, properties.toMap(), eventId, distinctId, sessionId, timestamp)
}

/** Sees every analytics event before it is stored; see [VoidhashOptions.beforeSend]. */
fun interface VoidhashBeforeSend {
    /** Returns [event], or [VoidhashAnalyticsEvent.withProperties] of it, or `null` to drop it. */
    fun beforeSend(event: VoidhashAnalyticsEvent): VoidhashAnalyticsEvent?
}

/**
 * Measures how long something takes; from [VoidhashClient.startTimer]. Lives in memory only: it
 * does not survive the process.
 */
class VoidhashEventTimer internal constructor(
    private val clock: SdkClock,
    private val record: (properties: Map<String, Any?>) -> Unit,
) {
    private val startedAt = clock.elapsed()
    private val finished = AtomicBoolean(false)

    /**
     * Records the event with the time since the timer started, in milliseconds, as `$duration`.
     * Only the first call records: the timer is finished after it.
     */
    fun capture(properties: Map<String, Any?> = emptyMap()) {
        if (!finished.compareAndSet(false, true)) return
        record(properties + (DURATION_PROPERTY to (clock.elapsed() - startedAt).coerceAtLeast(0L)))
    }

    /** Finishes the timer without recording anything. */
    fun cancel() {
        finished.set(true)
    }
}

internal const val DURATION_PROPERTY = "\$duration"

/** How long ago Voidhash still stores an event at its own time. */
internal const val MAX_EVENT_AGE_MS = 24L * 60 * 60 * 1000

/**
 * Which of the events the SDK records itself a wrapping host keeps, and with which properties, for
 * a host whose own hook cannot see them. An event is recorded when [allow] is `null` or names it,
 * and [block] does not. Of its properties, those in [blockProperties] are left out, and with
 * [allowProperties] so is every one it does not name, but for the `$` properties every event
 * carries, such as `$app_version`.
 */
@VoidhashHostApi
class NativeEventFilter(
    private val allow: Set<String>? = null,
    private val block: Set<String> = emptySet(),
    private val allowProperties: Set<String>? = null,
    private val blockProperties: Set<String> = emptySet(),
) {
    internal fun keeps(name: String): Boolean = (allow == null || name in allow) && name !in block

    internal fun filter(properties: Map<String, Any?>, standard: Set<String>): Map<String, Any?> =
        properties.filterKeys { key ->
            key !in blockProperties && (allowProperties == null || key in allowProperties || key in standard)
        }
}
