import Foundation
@_spi(VoidhashFlows) import VoidhashCore

#if os(iOS) && !targetEnvironment(macCatalyst) && canImport(AdAttributionKit)
    import AdAttributionKit
#endif

extension DeepLink {
    /// The link brought back someone who already had the app. What they buy until `creditedUntil`
    /// is credited to it apart from their install, which keeps its own credit.
    public struct Reengagement: Sendable, Equatable {
        /// The campaign's name, else its id, or nil when the link names none.
        public let campaign: String?
        public let creditedUntil: Date
    }
}

/// The project's rules for links that bring people back.
struct ReengagementRules: Codable, Sendable {
    let windowDays: Double
    var ignoreActiveWithinDays: Double?
}

/// When the person used the app, to tell how long they were away before they opened a link.
struct AppUse: Codable, Sendable, Equatable {
    private static let visitGap = AnalyticsSessionManager.inactivityTimeoutMilliseconds
    /// How soon after a visit begins a link still counts as what began it. Apps built on a web or
    /// JavaScript runtime pass the link on only once that has started.
    private static let launch = 60_000.0

    private var visitStarted: Double
    private var lastUsed: Double
    private var awayBefore: Double?

    init(now: Double) {
        visitStarted = now
        lastUsed = now
    }

    mutating func mark(_ now: Double) {
        if now - lastUsed > Self.visitGap {
            awayBefore = now - lastUsed
            visitStarted = now
        }
        lastUsed = now
    }

    /// How long the person had not used the app when a link opened it, nil during the first visit
    /// this SDK saw, where nobody knows.
    func idle(_ now: Double) -> Double? {
        let since = max(0, now - lastUsed)
        guard since <= Self.visitGap, (0..<Self.launch).contains(now - visitStarted) else {
            return since
        }
        return awayBefore
    }
}

/// An ad's own link that opened the app, kept until Voidhash knows of it.
struct AdOpen: Codable, Hashable, Sendable {
    let values: [String: String]
    let opened: Double
    let idle: Double?
}

struct ReengagementAnswer: Decodable, Sendable {
    struct Credit: Decodable, Sendable {
        let campaign: String?
        let creditedUntil: String

        var value: DeepLink.Reengagement? {
            InstallMeasurement.date(creditedUntil).map {
                .init(campaign: campaign, creditedUntil: Date(timeIntervalSince1970: $0 / 1000))
            }
        }
    }
    let reengagement: Credit?
}

/// Names the ad network behind a link's campaign values, by the rule every SDK and Voidhash apply
/// (`test-fixtures/touch-attribution.json`). Nil for a link that is no ad.
enum AdNetworkRule {
    private static let clickIds = [
        ("fbclid", "meta"), ("gclid", "google"), ("gbraid", "google"), ("wbraid", "google"),
        ("gad_source", "google"), ("gad_campaignid", "google"), ("dclid", "google"),
        ("ttclid", "tiktok"), ("msclkid", "microsoft"), ("twclid", "x"), ("li_fat_id", "linkedin"),
        ("ScCid", "snapchat"), ("rdt_cid", "reddit"), ("epik", "pinterest"),
    ]
    private static let sources = [
        "facebook": "meta", "fb": "meta", "instagram": "meta", "ig": "meta", "meta": "meta",
        "google": "google", "adwords": "google", "googleads": "google", "tiktok": "tiktok",
        "bing": "microsoft", "microsoft": "microsoft", "twitter": "x", "x": "x",
        "linkedin": "linkedin", "snapchat": "snapchat", "reddit": "reddit",
        "pinterest": "pinterest",
    ]
    private static let paidMedia: Set = [
        "cpc", "ppc", "paid", "paid_social", "paidsocial", "paid-social", "paid_search",
        "paidsearch", "paid-search", "cpm", "cpv", "display", "banner", "retargeting",
        "remarketing", "ad", "ads", "sem",
    ]

    static func network(_ values: [String: String]) -> String? {
        func value(_ key: String) -> String? {
            let text = values[key]?.trimmingCharacters(in: .whitespacesAndNewlines) ?? ""
            return text.isEmpty ? nil : text
        }
        if let clicked = clickIds.first(where: { value($0.0) != nil }) { return clicked.1 }
        if let named = value("ad_network") { return named }
        // A network name is stored in 32 characters.
        guard let source = value("utm_source")?.lowercased(), source.utf16.count <= 32 else {
            return nil
        }
        let medium = value("utm_medium")?.lowercased()
        let namesAd = ["ad_campaign_id", "ad_adset_id", "ad_id", "campaign_id", "adset_id"]
            .contains { value($0) != nil }
        if namesAd || medium.map(paidMedia.contains) == true { return sources[source] ?? source }
        return medium == nil ? sources[source] : nil
    }
}

/// A re-engagement ad on Apple's own network, by the tag Apple adds to the link it opens.
struct AppleReengagement: Codable, Sendable, Equatable {
    let tag: String
    let openedAt: Double

    /// Apple measures an ad for as long as an install: three windows, 35 days in all.
    func isLive(at now: Double) -> Bool { (0..<35 * 86_400_000.0).contains(now - openedAt) }

    static func tag(in url: URL) -> String? {
        URLComponents(url: url, resolvingAgainstBaseURL: false)?.queryItems?
            .first { $0.name == parameter }?.value.flatMap { (1...256).contains($0.count) ? $0 : nil }
    }

    private static var parameter: String {
        #if os(iOS) && !targetEnvironment(macCatalyst) && canImport(AdAttributionKit)
            #if compiler(>=6.0)
                if #available(iOS 18.0, *) { return Postback.reengagementOpenURLParameter }
            #endif
        #endif
        return "AdAttributionKitReengagementOpen"
    }
}

extension Measurement {
    /// Notes that the person has the app open, for projects that only credit links to people who
    /// were away.
    func markUse(_ now: Double) {
        if state.use == nil { state.use = AppUse(now: now) } else { state.use?.mark(now) }
    }

    /// What an ad's own link earns by the project's rules. The app is told at once, also offline;
    /// Voidhash applies the same rules when it hears of the open, and decides what is credited.
    func reengagement(by values: [String: String], opened: Double, idle: Double?)
        -> DeepLink.Reengagement?
    {
        guard AdNetworkRule.network(values) != nil, let rules = config.reengagement,
            // Until it was reported, and in its first hour, the install itself is being credited.
            state.status != .pending, let first = state.openedAt, opened - first >= 3_600_000
        else { return nil }
        if let days = rules.ignoreActiveWithinDays, (idle ?? -1) < days * 86_400_000 { return nil }
        let until = opened + rules.windowDays * 86_400_000
        return .init(
            campaign: values["utm_campaign"] ?? values["ad_campaign_id"],
            creditedUntil: Date(timeIntervalSince1970: until / 1000))
    }

    func keep(_ open: AdOpen) {
        if state.adOpens == nil { state.adOpens = [] }
        state.adOpens?.append(open)
        if let count = state.adOpens?.count, count > 20 { state.adOpens?.removeFirst(count - 20) }
    }

    /// Reports the ads' links opened since the last report, oldest first. One that cannot be
    /// delivered stays for the next time the app comes to the foreground.
    func reportAdOpens() async {
        // Without a reported install Voidhash cannot tell who was brought back.
        guard allowed, !reportingAdOpens, state.status == .done, let id = state.installId,
            gate.allowsOutbound()
        else { return }
        reportingAdOpens = true
        defer { reportingAdOpens = false }
        while allowed, let open = state.adOpens?.first {
            var body: [String: JSONValue] = [
                "installId": .string(id), "campaign": .object(open.values.mapValues(JSONValue.string)),
            ]
            body.merge(age(opened: open.opened, idle: open.idle)) { $1 }
            var fields = await headers.build()
            fields[SdkHeaders.adAttributionConsentHeader] = "granted"
            do {
                _ = try await api.deviceRequest("links/open", headers: fields, body: body)
            } catch let error as VoidhashApiError where error.isVerdict {
                // Refused for good: asking again would only hold up the ones after it.
            } catch { return }
            guard allowed, state.adOpens?.first == open else { return }
            state.adOpens?.removeFirst()
            await save()
        }
    }

    /// How long ago something happened rather than when, so a clock that is set wrong is harmless.
    func age(opened: Double, idle: Double?) -> [String: JSONValue] {
        var values: [String: JSONValue] = [
            "openedAgoMs": .number(max(0, clock.now() - opened).rounded())
        ]
        if let idle { values["idleMs"] = .number(idle.rounded()) }
        return values
    }
}
