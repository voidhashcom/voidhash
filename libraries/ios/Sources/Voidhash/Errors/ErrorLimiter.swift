import Foundation

/// Decides which errors are sent, so that one thrown in a loop floods neither the network nor the
/// queue: each error a few times at once and then once a minute, and all together likewise.
final class ErrorLimiter: @unchecked Sendable {
    private struct Bucket {
        var left: Int
        var refilledAt: Double
        /// Errors like this one left out since the last that was sent.
        var omitted = 0
        var seen = 0

        mutating func refill(to most: Int, at now: Double) {
            let minutes = ((now - refilledAt) / 60_000).rounded(.down)
            // A clock set back starts the minute again rather than stopping the refill until it
            // catches up.
            if minutes < 0 {
                refilledAt = now
            }
            guard minutes > 0 else {
                return
            }
            left = Int(min(Double(most), Double(left) + minutes))
            refilledAt += minutes * 60_000
        }
    }

    private static let perError = 5
    private static let overall = 30
    /// How many different errors are counted at once; the longest unseen is forgotten first.
    private static let maxCounted = 50

    private let lock = NSLock()
    private var overall: Bucket?
    private var counted: [String: Bucket] = [:]
    private var seen = 0

    /// How many errors like this one were left out since the last that was sent, or `nil` to leave
    /// this one out too.
    func admit(_ key: String, now: Double) -> Int? {
        return lock.withLock {
            var overall = self.overall ?? Bucket(left: ErrorLimiter.overall, refilledAt: now)
            var bucket = counted[key] ?? Bucket(left: ErrorLimiter.perError, refilledAt: now)
            overall.refill(to: ErrorLimiter.overall, at: now)
            bucket.refill(to: ErrorLimiter.perError, at: now)
            seen += 1
            bucket.seen = seen
            defer {
                self.overall = overall
                counted[key] = bucket
                if counted.count > ErrorLimiter.maxCounted,
                    let oldest = counted.min(by: { $0.value.seen < $1.value.seen })
                {
                    counted[oldest.key] = nil
                }
            }
            guard overall.left > 0, bucket.left > 0 else {
                bucket.omitted += 1
                return nil
            }
            overall.left -= 1
            bucket.left -= 1
            let omitted = bucket.omitted
            bucket.omitted = 0
            return omitted
        }
    }
}
