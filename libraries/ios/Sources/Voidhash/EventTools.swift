import Foundation
import VoidhashCore

/// An analytics event as it will be stored and sent, given to ``VoidhashOptions/beforeSend``.
public struct VoidhashAnalyticsEvent: Sendable, Equatable {
    /// The event's name: one you capture, or one the SDK records, such as `$screen`.
    public let name: String
    /// Your properties and defaults with the SDK's `$` properties.
    public var properties: [String: JSONValue]
    /// The event's own id, which Voidhash records it once by.
    public let eventId: String
    /// Who the event is recorded for.
    public let distinctId: String
    /// The analytics session it belongs to; `nil` for none.
    public let sessionId: String?
    /// When it happened, by the device's clock.
    public let timestamp: Date
}

/// Sees every analytics event before it is stored; see ``VoidhashOptions/beforeSend``.
public typealias VoidhashBeforeSend =
    @Sendable (_ event: VoidhashAnalyticsEvent) -> VoidhashAnalyticsEvent?

/// Measures how long something takes; from ``VoidhashClient/startTimer(_:)``. Lives in memory
/// only: it does not survive the process.
public final class VoidhashEventTimer: Sendable {
    static let durationProperty = "$duration"

    private let clock: any VoidhashClock
    private let startedAt: Double
    private let finished = AtomicBool(false)
    private let record: @Sendable ([String: JSONValue]) async -> Void

    init(clock: any VoidhashClock, record: @escaping @Sendable ([String: JSONValue]) async -> Void)
    {
        self.clock = clock
        startedAt = clock.monotonicNow()
        self.record = record
    }

    /// Records the event with the time since the timer started, in milliseconds, as `$duration`.
    /// Only the first call records: the timer is finished after it.
    public func capture(_ properties: [String: JSONValue] = [:]) async {
        let elapsed = max(0, clock.monotonicNow() - startedAt).rounded()
        guard !finished.exchange(true) else {
            return
        }
        var properties = properties
        properties[VoidhashEventTimer.durationProperty] = .number(elapsed)
        await record(properties)
    }

    /// Finishes the timer without recording anything.
    public func cancel() {
        finished.value = true
    }
}

/// How long ago Voidhash still stores an event at its own time.
private let maxEventAgeMilliseconds: Double = 24 * 60 * 60 * 1000

/// The time in milliseconds to record an event under that the app says happened at `timestamp`:
/// that time, but never one in the future. Reports a time that Voidhash will not store.
func resolveEventTime(
    _ timestamp: Date, of eventName: String, now: Double, diagnostics: DiagnosticEmitter
) -> Double {
    let given = timestamp.timeIntervalSince1970 * 1000
    let problem: String?
    // A clock read a moment apart is no mistake worth a report.
    if !given.isFinite || given - now > 1000 {
        problem = "is in the future, so now was used"
    } else if now - given > maxEventAgeMilliseconds {
        problem = "is more than 24 hours old; Voidhash stores the event 24 hours before it arrives"
    } else {
        problem = nil
    }
    if let problem {
        diagnostics.emit(
            .eviction, code: "EVENT_TIMESTAMP_ADJUSTED", operation: "analytics.capture",
            message: "The timestamp of \(eventName) \(problem)")
    }
    return given.isFinite ? min(max(0, given), now) : now
}

/// Which of the events the SDK records itself a host keeps, and with which properties, for a host
/// whose own hook cannot see them.
public struct VoidhashNativeEventFilter: Sendable {
    /// The names to keep; `nil` for all.
    public var allow: Set<String>?
    /// The names to leave out, also when ``allow`` has them.
    public var block: Set<String>
    /// The properties to keep; `nil` for all. The `$` properties every event carries, such as
    /// `$app_version`, always stay.
    public var allowProperties: Set<String>?
    /// The properties to leave out, whichever they are.
    public var blockProperties: Set<String>

    @_spi(VoidhashHost)
    public init(
        allow: Set<String>? = nil, block: Set<String> = [], allowProperties: Set<String>? = nil,
        blockProperties: Set<String> = []
    ) {
        self.allow = allow
        self.block = block
        self.allowProperties = allowProperties
        self.blockProperties = blockProperties
    }

    func keeps(_ eventName: String) -> Bool {
        return allow?.contains(eventName) != false && !block.contains(eventName)
    }

    func filter(
        _ properties: [String: JSONValue], standard: [String: JSONValue]
    ) -> [String: JSONValue] {
        return properties.filter { key, _ in
            !blockProperties.contains(key)
                && (allowProperties?.contains(key) != false || standard[key] != nil)
        }
    }
}
