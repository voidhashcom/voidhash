import Foundation

/// Whether the end user agreed to Voidhash reading which ad brought this install.
///
/// Only `granted` reads it: the Apple Ads attribution token is fetched and Apple is asked about it.
/// Under `denied` and `pending` neither happens, and nothing read before is sent. The consent is the
/// end user's answer to that one question: ``AnalyticsConsent`` covers what they do in the app, and
/// the agreement to ad data sharing covers sharing with ad platforms.
public enum AdAttributionConsent: String, Sendable, Equatable, CaseIterable {
    /// The install is attributed.
    case granted
    /// The end user declined; nothing is read.
    case denied
    /// The end user has not decided yet; nothing is read.
    case pending
}
