import Foundation
import VoidhashCore

/// Only the two independent choices are persisted. The TC string stays with the CMP.
struct TcfAnswer: Codable, Equatable, Sendable {
    static let cacheKey = "consent:tcf"

    let sharing: Bool
    let personalization: Bool
    // Person choices still waiting for analytics consent or a new visitor's first CMP answer.
    var pending: Set<String> = []

    static func read(_ defaults: UserDefaults) -> Self? {
        let applies = defaults.object(forKey: "IABTCF_gdprApplies")
        guard (applies as? NSNumber) == 1 || (applies as? String) == "1"
            || (applies as? String)?.lowercased() == "true",
            let tc = defaults.object(forKey: "IABTCF_TCString") as? String,
            !tc.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty,
            let purposes = defaults.object(forKey: "IABTCF_PurposeConsents") as? String,
            purposes.utf8.count >= 7, purposes.utf8.allSatisfy({ $0 == 48 || $0 == 49 })
        else { return nil }
        let bits = Array(purposes.prefix(7))
        return Self(
            sharing: bits[0] == "1" && bits[6] == "1",
            personalization: bits[0] == "1" && bits[2] == "1" && bits[3] == "1")
    }

    /// The same durable writes as queuePersonAttributes, already ordered with identity changes.
    func enqueueChanges(
        since previous: Self?, for distinctId: String, analytics: AnalyticsConsentState,
        outbox: PersonWriteOutbox, adConsent: AdConsentState
    ) async -> Self {
        var applied = self
        var traits: [String: JSONValue] = [:]
        if previous?.sharing != sharing || previous?.pending.contains(PersonWrite.adDataSharingTrait) == true {
            traits[PersonWrite.adDataSharingTrait] = .bool(sharing)
        }
        if previous?.personalization != personalization
            || previous?.pending.contains(PersonWrite.adPersonalizationTrait) == true
        {
            traits[PersonWrite.adPersonalizationTrait] = .bool(personalization)
        }
        for trait in PersonWrite.adConsentTraits where traits[trait] != nil {
            if traits[trait] == .bool(false) {
                await outbox.enqueueAdDataSharingRevocation(for: distinctId, trait: trait)
                await adConsent.record([trait: .bool(false)], for: distinctId)
                traits[trait] = nil
            } else if analytics.value != .granted {
                applied.pending.insert(trait)
                traits[trait] = nil
            }
        }
        if !traits.isEmpty {
            await outbox.enqueuePersonTraits(traits, for: distinctId)
            await adConsent.record(traits, for: distinctId)
        }
        return applied
    }
}

extension PersonWriteOutbox {
    func enqueuePersonTraits(_ traits: [String: JSONValue], for distinctId: String) async {
        for trait in PersonWrite.adConsentTraits where traits[trait] == .bool(true) {
            await cancelAdDataSharingRevocation(for: distinctId, trait: trait)
        }
        await enqueue(PersonWrite.traits(traits, for: distinctId))
    }
}
