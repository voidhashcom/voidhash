import Foundation
import VoidhashCore

/// The end user's ad attribution consent.
///
/// As for ``AnalyticsConsentState``, a decision made at runtime is persisted and wins over the
/// `adAttributionConsent` option on every later launch. An app that does neither has not separated
/// the two consents, and its installs are attributed under the analytics consent, as before this
/// one existed.
final class AdAttributionConsentState: @unchecked Sendable {
    /// Cache key of the persisted decision. Absent until the app made one at runtime.
    static let cacheKey = "consent:ad-attribution"

    private let analytics: AnalyticsConsentState
    private let lock = NSLock()
    private var own: AdAttributionConsent?
    private var setInThisProcess = false

    init(_ initial: AdAttributionConsent?, analytics: AnalyticsConsentState) {
        own = initial
        self.analytics = analytics
    }

    /// Whether the app has not separated this consent from the analytics consent.
    var followsAnalytics: Bool {
        return lock.withLock { own == nil }
    }

    /// The consent in effect.
    var value: AdAttributionConsent {
        if let own = lock.withLock({ own }) {
            return own
        }
        switch analytics.value {
        case .granted: return .granted
        case .denied: return .denied
        case .pending: return .pending
        }
    }

    /// Stores the host's decision, which a persisted one no longer replaces.
    func set(_ consent: AdAttributionConsent) {
        lock.withLock {
            own = consent
            setInThisProcess = true
        }
    }

    /// Adopts the decision persisted by an earlier launch, unless the host set one since this
    /// process started.
    func adoptPersisted(_ consent: AdAttributionConsent) {
        lock.withLock {
            guard !setInThisProcess else {
                return
            }
            own = consent
        }
    }
}
