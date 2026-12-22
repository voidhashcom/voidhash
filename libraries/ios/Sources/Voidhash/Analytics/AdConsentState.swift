import Foundation
import VoidhashCore

/// What this device knows of the current person's answers, about ad platforms and about sharing
/// their purchases for a refund request, by person trait, persisted with the distinct id they are
/// for. Voidhash holds the answers themselves, so this only says what was written from here:
/// `pending` when it does not know.
///
/// A grant stays until it is taken back, also when analytics consent is withdrawn: what Voidhash
/// received still stands, and calling it anything else would hide that sharing is on.
final class AdConsentState: @unchecked Sendable {
    static let cacheKey = "consent:ad-choices"

    private struct Known: Codable, Equatable, Sendable {
        let distinctId: String
        var answers: [String: Bool]
    }

    private let cache: CacheManager
    private let lock = NSLock()
    /// Absent until persisted state has loaded.
    private var known: Known?

    init(cache: CacheManager) {
        self.cache = cache
    }

    /// The current person's answer to `trait`.
    func value(_ trait: String) -> Consent {
        switch lock.withLock({ known?.answers[trait] }) {
        case true?: return .granted
        case false?: return .denied
        case nil: return .pending
        }
    }

    /// Adopts the answers persisted for `distinctId`, or for the anonymous id linked onto it now.
    func load(for distinctId: String, linkedFrom alias: String?) async {
        let stored = await cache.get(Self.cacheKey, as: Known.self)?.value
        let isTheirs = stored.map { $0.distinctId == distinctId || $0.distinctId == alias } ?? false
        await replace(
            with: Known(distinctId: distinctId, answers: isTheirs ? stored?.answers ?? [:] : [:]),
            persisted: stored)
    }

    /// Remembers the answers among `traits`, written for `distinctId`; ignored when that is no
    /// longer the current person. Any value but a boolean is no answer.
    func record(_ traits: [String: JSONValue], for distinctId: String) async {
        let (previous, next) = lock.withLock { () -> (Known?, Known?) in
            guard let previous = known, previous.distinctId == distinctId else {
                return (nil, nil)
            }
            var next = previous
            for trait in PersonWrite.adConsentTraits + [PersonWrite.refundDataTrait] {
                guard let value = traits[trait] else {
                    continue
                }
                if case .bool(let answer) = value {
                    next.answers[trait] = answer
                } else {
                    next.answers[trait] = nil
                }
            }
            known = next
            return (previous, next)
        }
        if let next, next != previous {
            await cache.set(Self.cacheKey, value: next)
        }
    }

    /// Follows a change of identity: the answers go along when `isSamePerson`, and are forgotten
    /// otherwise.
    func follow(to distinctId: String, isSamePerson: Bool) async {
        let previous = lock.withLock { known }
        await replace(
            with: Known(distinctId: distinctId, answers: isSamePerson ? previous?.answers ?? [:] : [:]),
            persisted: previous)
    }

    private func replace(with next: Known, persisted: Known?) async {
        lock.withLock { known = next }
        if next.answers.isEmpty {
            if persisted?.answers.isEmpty == false {
                await cache.delete(Self.cacheKey)
            }
        } else if next != persisted {
            await cache.set(Self.cacheKey, value: next)
        }
    }
}
