import Foundation
import VoidhashCore

/// One answer of the end user, for ``VoidhashClient/setConsent(_:)``.
public enum Consent: String, CaseIterable, Sendable {
    /// They agreed.
    case granted
    /// They refused.
    case denied
    /// They gave no answer: nothing is recorded or shared.
    case pending

    init(_ consent: AnalyticsConsent) {
        self = Consent(rawValue: consent.rawValue) ?? .pending
    }

    init(_ consent: AdAttributionConsent) {
        self = Consent(rawValue: consent.rawValue) ?? .pending
    }

    var analytics: AnalyticsConsent {
        return AnalyticsConsent(rawValue: rawValue) ?? .pending
    }

    var adAttribution: AdAttributionConsent {
        return AdAttributionConsent(rawValue: rawValue) ?? .pending
    }
}

/// The answers ``VoidhashClient/setConsent(_:)`` records. One left out, or `nil`, stays as it is.
public struct ConsentChoices: Equatable, Sendable {
    /// Usage analytics. Kept on the device, whoever is signed in.
    public var analytics: Consent?
    /// Which ad brought this install. Kept on the device; follows ``analytics`` until it is
    /// answered.
    public var adAttribution: Consent?
    /// Sharing the person's purchases with ad platforms. Belongs to the person, and granting it
    /// needs ``analytics``.
    public var adDataSharing: Consent?
    /// Personalized ads. Belongs to the person, and granting it needs ``analytics``.
    public var adPersonalization: Consent?
    /// Telling a store about a purchase when the person asks that store for a refund. Belongs to
    /// the person, and does not depend on ``analytics``. A refusal is final over the project's
    /// setting; without an answer, that setting decides.
    public var refundData: Consent?

    public init(
        analytics: Consent? = nil, adAttribution: Consent? = nil, adDataSharing: Consent? = nil,
        adPersonalization: Consent? = nil, refundData: Consent? = nil
    ) {
        self.analytics = analytics
        self.adAttribution = adAttribution
        self.adDataSharing = adDataSharing
        self.adPersonalization = adPersonalization
        self.refundData = refundData
    }

    /// The person's answers this names, each with its name here and the person trait that holds it.
    var ofPerson: [(name: String, trait: String, answer: Consent)] {
        let choices: [(name: String, trait: String, answer: Consent?)] = [
            ("adDataSharing", PersonWrite.adDataSharingTrait, adDataSharing),
            ("adPersonalization", PersonWrite.adPersonalizationTrait, adPersonalization),
            ("refundData", PersonWrite.refundDataTrait, refundData),
        ]
        return choices.compactMap { choice in
            choice.answer.map { (name: choice.name, trait: choice.trait, answer: $0) }
        }
    }
}

/// Every choice of ``ConsentChoices`` in effect on this device, see ``VoidhashClient/consent``.
public struct ConsentState: Equatable, Sendable {
    public let analytics: Consent
    public let adAttribution: Consent
    public let adDataSharing: Consent
    public let adPersonalization: Consent
    public let refundData: Consent
}

/// ``VoidhashClient/setConsent(_:)`` could not record the answers named in ``choices``: sharing
/// with ad platforms was granted without analytics consent, or the client was shut down. Every
/// other answer was recorded.
public struct VoidhashConsentError: Error, Equatable, Sendable, CustomStringConvertible,
    LocalizedError
{
    /// The names of the ``ConsentChoices`` that were not recorded.
    public let choices: [String]

    /// Stable uppercase error code: `CONSENT_NOT_STORED`.
    public var code: String {
        return "CONSENT_NOT_STORED"
    }

    public var message: String {
        return "Consent was not recorded for: \(choices.joined(separator: ", "))"
    }

    public var description: String {
        return "\(code): \(message)"
    }

    public var errorDescription: String? {
        return description
    }
}
