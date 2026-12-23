import Foundation
import VoidhashCore

/// Runs the app's ``VoidhashOptions/beforeSend`` on events one at a time, in the order they were
/// captured, on a queue of its own and never on the thread that captured them. A slow hook delays
/// the events behind it and nothing else. Until the hook has run, nothing of an event reaches the
/// analytics queue or the disk.
final class BeforeSendLane: @unchecked Sendable {
    /// Properties Voidhash issued itself and needs back unchanged: they say which send a
    /// notification came from and which experiment variant was shown. A kept event keeps them.
    private static let requiredProperties: Set<String> = [
        PushOpenedEvent.sendIdProperty, "exposureToken",
    ]

    /// Set in the hook and in every task it starts, whose own events would never end.
    @TaskLocal static var isInsideHook = false

    private let hook: VoidhashBeforeSend
    /// How long a flush waits for the hook before it sends what is already queued.
    private let waitMilliseconds: Double
    private let diagnostics: DiagnosticEmitter
    private let steps = SerialTaskQueue()
    // Not a task: the hook is the app's code and may block its thread.
    private let hookQueue = DispatchQueue(label: "com.voidhash.before-send", qos: .utility)
    private let slowReported = AtomicBool(false)

    private let lock = NSLock()
    /// The sequence numbers of the events waiting for the hook, in order.
    private var waiting: [Int] = []
    private var eventInHook = false

    init(hook: @escaping VoidhashBeforeSend, waitMilliseconds: Double, diagnostics: DiagnosticEmitter)
    {
        self.hook = hook
        self.waitMilliseconds = waitMilliseconds
        self.diagnostics = diagnostics
    }

    /// Events the hook has not finished with.
    var count: Int {
        return lock.withLock { waiting.count + (eventInHook ? 1 : 0) }
    }

    /// Gives `event`, captured at `capturedAt`, to the hook after every event before it, and what
    /// the hook kept to `deliver`.
    func submit(
        _ event: AnalyticsClient.QueuedEvent, capturedAt: Double,
        deliver: @escaping @Sendable (AnalyticsClient.QueuedEvent) async -> Void
    ) {
        let evicts = lock.withLock { () -> Bool in
            waiting.append(event.sequence)
            guard waiting.count > AnalyticsClient.maxQueuedEvents else {
                return false
            }
            waiting.removeFirst()
            return true
        }
        if evicts {
            report("ANALYTICS_EVENT_DROPPED", "Dropped an event: too many wait for beforeSend")
        }
        steps.enqueue { [self] in
            guard take(event.sequence) else {
                return
            }
            let kept = await withCheckedContinuation {
                (continuation: CheckedContinuation<AnalyticsClient.QueuedEvent?, Never>) in
                hookQueue.async {
                    continuation.resume(returning: self.apply(event, capturedAt: capturedAt))
                }
            }
            if let kept {
                await deliver(kept)
            }
            lock.withLock { eventInHook = false }
        }
    }

    /// Runs `action` once the hook has seen every event submitted before this call.
    func afterSubmitted(_ action: @escaping @Sendable () async -> Void) {
        steps.enqueue(action)
    }

    /// Suspends until the hook has seen every event submitted before this call, but no longer than
    /// the wait the lane was made with, past which a slow hook is reported once.
    func waitForSubmitted() async {
        guard count > 0 else {
            return
        }
        let seen = steps.submit {}
        let wait = waitMilliseconds
        let deadline = Task { await NetworkPolicy.sleep(milliseconds: wait) }
        defer { deadline.cancel() }
        if await firstOutcome(of: seen, before: deadline) == nil, !slowReported.exchange(true) {
            report(
                "BEFORE_SEND_SLOW",
                "beforeSend has not returned for \(Int(wait)) ms; the events behind it wait for it")
        }
    }

    /// Forgets the events the hook has not seen, for when analytics consent is withdrawn.
    func discard() {
        lock.withLock { waiting = [] }
    }

    /// Whether the event is still wanted: neither evicted nor discarded.
    private func take(_ sequence: Int) -> Bool {
        return lock.withLock {
            guard let index = waiting.firstIndex(of: sequence) else {
                return false
            }
            waiting.remove(at: index)
            eventInHook = true
            return true
        }
    }

    private func apply(
        _ event: AnalyticsClient.QueuedEvent, capturedAt: Double
    ) -> AnalyticsClient.QueuedEvent? {
        let given = VoidhashAnalyticsEvent(
            name: event.name, properties: event.properties, eventId: event.id,
            distinctId: event.distinctId ?? "",
            sessionId: event.sessionId.isEmpty ? nil : event.sessionId,
            timestamp: Date(timeIntervalSince1970: capturedAt / 1000))
        guard let kept = BeforeSendLane.$isInsideHook.withValue(true, operation: { hook(given) })
        else {
            return nil
        }
        var result = event
        // The hook's own values may hold a number that is not finite, which cannot be stored.
        result.properties = JSONValue.replacingNonFiniteNumbers(in: kept.properties).properties
        for key in BeforeSendLane.requiredProperties {
            if let issued = event.properties[key] {
                result.properties[key] = issued
            }
        }
        return result
    }

    func reportCaptureInsideHook(_ name: String) {
        report("BEFORE_SEND_FAILED", "Ignored the \(name) event, which beforeSend captured itself")
    }

    private func report(_ code: String, _ message: String) {
        diagnostics.emit(
            .eviction, code: code, operation: "analytics.beforeSend", message: message)
    }
}
