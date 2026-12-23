import Foundation

/// How long this device may keep showing the preview it has. A new lease comes from polling again
/// without the last delivery's id, which answers with the same delivery signed anew.
struct FlowPreviewLease {
    /// How long before the end a new lease is asked for: time for several polls to fail.
    private static let renewal: Int64 = 120_000

    private let trust: FlowDeliveryTrust
    private var expiresAt: Int64?

    init(trust: FlowDeliveryTrust) {
        self.trust = trust
    }

    /// Whether the build may be shown. A refused one leaves the lease already held as it was.
    mutating func accept(
        _ build: FlowPreviewBuild, for request: FlowDeliveryTrust.PreviewRequest, now: Double
    ) -> Bool {
        guard let end = try? trust.verifyPreview(build, for: request, now: now) else { return false }
        expiresAt = end
        return true
    }

    mutating func drop() {
        expiresAt = nil
    }

    func needsRenewal(now: Double) -> Bool {
        expiresAt.map { now >= Double($0) - Double(Self.renewal) } ?? false
    }

    func isExpired(now: Double) -> Bool {
        expiresAt.map { now >= Double($0) } ?? false
    }
}
