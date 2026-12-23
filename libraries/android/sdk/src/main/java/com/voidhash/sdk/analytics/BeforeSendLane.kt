package com.voidhash.sdk.analytics

import com.voidhash.sdk.VoidhashAnalyticsEvent
import com.voidhash.sdk.VoidhashBeforeSend
import com.voidhash.sdk.diagnostics.DiagnosticEmitter
import com.voidhash.sdk.diagnostics.VoidhashDiagnosticKind
import kotlinx.coroutines.CompletableDeferred
import kotlinx.coroutines.CoroutineDispatcher
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.SupervisorJob
import kotlinx.coroutines.launch
import kotlinx.coroutines.withTimeoutOrNull
import java.util.Date
import java.util.concurrent.atomic.AtomicBoolean

/** How long a flush waits for the app's hook before it sends what is already queued. */
internal const val BEFORE_SEND_WAIT_MS = 2_000L

/**
 * Properties Voidhash issued itself and needs back unchanged: they say which send a notification
 * came from and which experiment variant was shown. A kept event keeps them.
 */
private val REQUIRED_PROPERTIES = setOf(PUSH_SEND_ID_PROPERTY, "exposureToken")

/**
 * Runs the app's [hook] on events one at a time, in the order they were captured, on [dispatcher]
 * and never on the thread that captured them: those are often the main thread, also while the app
 * launches. A slow hook delays the events behind it and nothing else. Until the hook has run,
 * nothing of an event reaches the queue or the disk.
 */
internal class BeforeSendLane(
    private val hook: VoidhashBeforeSend,
    dispatcher: CoroutineDispatcher,
    private val diagnostics: DiagnosticEmitter,
) {
    private class Step(val event: AnalyticsEvent?, val run: () -> Unit)

    private val scope = CoroutineScope(SupervisorJob() + dispatcher)
    private val waiting = ArrayDeque<Step>()
    private var waitingEvents = 0
    private var eventInHook = false
    private var working = false
    private val slowReported = AtomicBoolean(false)

    /** Set on the thread the hook runs on while it does. */
    private val insideHook = ThreadLocal<Boolean>()

    /** Whether the calling thread is running the hook, whose own captures would never end. */
    val isInsideHook: Boolean get() = insideHook.get() == true

    /** Events the hook has not finished with. */
    val size: Int get() = synchronized(waiting) { waitingEvents + if (eventInHook) 1 else 0 }

    /** Gives [event] to the hook after every event before it, and what the hook kept to [deliver]. */
    fun submit(event: AnalyticsEvent, deliver: (AnalyticsEvent) -> Unit) {
        val evicted = synchronized(waiting) {
            waiting.addLast(Step(event) { apply(event)?.let(deliver) })
            if (waitingEvents == ANALYTICS_QUEUE_CAPACITY) {
                waiting.removeAt(waiting.indexOfFirst { it.event != null }).event
            } else {
                waitingEvents += 1
                null
            }
        }
        if (evicted != null) {
            report("ANALYTICS_EVENT_DROPPED", "Dropped ${evicted.name}: too many events wait for beforeSend")
        }
        work()
    }

    /** Runs [action] once the hook has seen every event submitted before this call. */
    fun afterSubmitted(action: () -> Unit) {
        synchronized(waiting) { waiting.addLast(Step(event = null, action)) }
        work()
    }

    /** Suspends until the hook has seen every event submitted before this call. */
    suspend fun awaitSubmitted() {
        val done = CompletableDeferred<Unit>()
        afterSubmitted { done.complete(Unit) }
        done.await()
    }

    /** [awaitSubmitted] for at most [BEFORE_SEND_WAIT_MS], past which a slow hook is reported once. */
    suspend fun awaitSubmittedBriefly() {
        if (withTimeoutOrNull(BEFORE_SEND_WAIT_MS) { awaitSubmitted() } != null) return
        if (!slowReported.compareAndSet(false, true)) return
        report("BEFORE_SEND_SLOW", "beforeSend has not returned for 2 s; the events behind it wait for it")
    }

    /** Forgets the events the hook has not seen, for when analytics consent is withdrawn. */
    fun discard() {
        synchronized(waiting) {
            waiting.removeAll { it.event != null }
            waitingEvents = 0
        }
    }

    private fun work() {
        synchronized(waiting) {
            if (working || waiting.isEmpty()) return
            working = true
        }
        scope.launch {
            while (true) {
                val step = synchronized(waiting) {
                    waiting.removeFirstOrNull().also { next ->
                        eventInHook = next?.event != null
                        if (eventInHook) waitingEvents -= 1
                        if (next == null) working = false
                    }
                } ?: break
                try {
                    step.run()
                } catch (error: Throwable) {
                    report("ANALYTICS_EVENT_DROPPED", "Failed to queue an event: ${error.javaClass.name}")
                }
            }
        }
    }

    private fun apply(event: AnalyticsEvent): AnalyticsEvent? {
        val given = VoidhashAnalyticsEvent(
            name = event.name,
            properties = event.properties,
            eventId = event.uuid,
            distinctId = event.distinctId,
            sessionId = event.sessionId.ifEmpty { null },
            timestamp = Date(event.timestamp),
        )
        insideHook.set(true)
        val kept = try {
            // Copied here, so a map the hook handed out and changes later is not the event's.
            hook.beforeSend(given)?.properties?.toMap() ?: return null
        } catch (error: Throwable) {
            // The app's code. An event it could not clean may hold what it wanted out, so it is
            // dropped rather than sent as it was.
            report("BEFORE_SEND_FAILED", "beforeSend threw ${error.javaClass.name}, so the ${event.name} event was dropped")
            return null
        } finally {
            insideHook.remove()
        }
        return event.copy(properties = kept + event.properties.filterKeys { it in REQUIRED_PROPERTIES })
    }

    fun reportCaptureInsideHook(name: String) =
        report("BEFORE_SEND_FAILED", "Ignored the $name event, which beforeSend captured itself")

    private fun report(code: String, message: String) {
        diagnostics.emit(
            VoidhashDiagnosticKind.EVICTION,
            code = code,
            operation = "analytics.beforeSend",
            message = message,
        )
    }
}
