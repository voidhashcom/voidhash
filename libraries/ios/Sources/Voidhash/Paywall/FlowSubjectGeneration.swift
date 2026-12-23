import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// The subject generation a signed flow is requested and verified under: an opaque random value,
/// never derived from the identity, that is replaced whenever the identity changes (a sign-in, a
/// sign-out, an identity the API refused), so an answer signed for an earlier generation fails
/// verification by itself.
///
/// The value in force is kept here, readable from any thread, and persisted by the client in its
/// cache next to the identity's other cached answers, under a digest of the identity it was made
/// for. Reads that started before a change can never adopt a value afterwards.
final class FlowSubjectGeneration: @unchecked Sendable {
    /// The request header that reports the generation.
    static let header = "x-ui-subject-generation"
    /// The cache key of the persisted ``Record``.
    static let cacheKey = "flow-subject-generation"

    struct Record: Codable, Sendable, Equatable {
        /// A digest of the identity the value was made for.
        let owner: String
        let value: String
    }

    private let lock = NSLock()
    private var record: Record?
    private var rotations = 0
    private var everAdopted = false

    /// The digest a ``Record`` names its identity by.
    static func owner(of distinctId: String) -> String {
        FlowPackageStore.sha256(Data("subject-generation:\(distinctId)".utf8))
    }

    /// A fresh value for `distinctId`.
    static func make(for distinctId: String) -> Record {
        Record(owner: owner(of: distinctId), value: UUID().uuidString.lowercased())
    }

    /// The value in force for `distinctId`, if one was adopted since the last change.
    func value(for distinctId: String) -> String? {
        let owner = Self.owner(of: distinctId)
        return lock.withLock { record?.owner == owner ? record?.value : nil }
    }

    /// Whether a value was ever adopted in this process, and so may be persisted.
    var adopted: Bool {
        lock.withLock { everAdopted }
    }

    /// Counts identity changes; read before a suspension and passed to ``adopt(_:since:)``.
    var rotation: Int {
        lock.withLock { rotations }
    }

    /// Whether `value` is still the generation in force.
    func isCurrent(_ value: String) -> Bool {
        lock.withLock { record?.value == value }
    }

    /// Adopts `candidate` unless the identity changed since `rotation`, or a value for the same
    /// identity was adopted meanwhile, which then stays.
    ///
    /// - Returns: The value in force for the candidate's identity; `nil` after a change.
    func adopt(_ candidate: Record, since rotation: Int) -> String? {
        guard !candidate.value.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty else {
            return nil
        }
        return lock.withLock {
            guard rotations == rotation else { return nil }
            if let record, record.owner == candidate.owner {
                return record.value
            }
            record = candidate
            everAdopted = true
            return candidate.value
        }
    }

    /// Forgets the value in force: the identity changed.
    func rotate() {
        lock.withLock {
            rotations += 1
            record = nil
        }
    }
}
