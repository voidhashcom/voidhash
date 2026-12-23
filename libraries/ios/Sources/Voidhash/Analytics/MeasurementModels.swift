import Foundation
import VoidhashCore

/// The install credited on this device. A server answer can add campaign names or change the winner.
public struct InstallAttribution: Sendable, Codable, Equatable {
    /// Whether measurement is still running, found an ad, or could rule out a paid install.
    public enum Status: String, Sendable, Codable {
        case pending, attributed, organic, unavailable
    }

    public internal(set) var status: Status
    public internal(set) var reason: String?
    public internal(set) var source: String?
    public internal(set) var adNetwork: String?
    public internal(set) var campaignId: String?
    public internal(set) var campaignName: String?
    public internal(set) var adsetId: String?
    public internal(set) var adsetName: String?
    public internal(set) var adId: String?
    public internal(set) var adName: String?
    public internal(set) var kind: String?
    public internal(set) var touchedAt: String?
    public internal(set) var isReinstall: Bool?
    public internal(set) var deepLinkPath: String?
    public internal(set) var data: [String: JSONValue]?

    static let denied = Self(status: .unavailable, reason: "consent")

    var targeting: [String: JSONValue] {
        // An untrusted URL parameter must never invalidate a paywall or feature flag request.
        func field(_ value: String?, limit: Int = 64) -> JSONValue {
            guard let value, !value.isEmpty, value.utf16.count <= limit else { return .null }
            return .string(value)
        }
        return [
            "status": .string(status.rawValue), "adNetwork": field(adNetwork, limit: 32),
            "source": field(source), "campaignId": field(campaignId), "adsetId": field(adsetId),
            "adId": field(adId),
        ]
    }

    static func credit(_ sources: InstallSources, openedAt: Double, platform: String = "ios")
        -> Self
    {
        let order = [
            "play_install_referrer", "meta_install_referrer", "apple_ads", "custom_product_page",
            "deferred_link",
        ]
        var candidates = sources.filter { order.contains($0.key) }.compactMapValues {
            evidence -> InstallAttribution? in
            let values = evidence.compactMapValues(\.text)
            let kind = values["kind"] == "view" ? "view" : "click"
            guard values["status"] == "answered", let network = values["ad_network"],
                !network.isEmpty,
                let time = values["touched_at"], let timestamp = InstallMeasurement.date(time),
                (0...(kind == "click" ? 30 : 1) * 86_400_000.0).contains(openedAt - timestamp)
            else { return nil }
            return Self(
                status: .attributed, adNetwork: network, campaignId: values["ad_campaign_id"],
                adsetId: values["ad_adset_id"], adId: values["ad_id"], kind: kind,
                touchedAt: AnalyticsClient.iso8601(timestamp),
                deepLinkPath: values["deep_link_path"])
        }
        if candidates["deferred_link"] != nil
            || candidates["meta_install_referrer"] != nil
                && candidates["play_install_referrer"]?.adNetwork == "meta"
        {
            candidates["play_install_referrer"] = nil
        }
        guard
            let winner = candidates.max(by: {
                if $0.value.kind != $1.value.kind { return $0.value.kind == "view" }
                if $0.value.touchedAt != $1.value.touchedAt {
                    return ($0.value.touchedAt ?? "") < ($1.value.touchedAt ?? "")
                }
                return (order.firstIndex(of: $0.key) ?? order.count)
                    > (order.firstIndex(of: $1.key) ?? order.count)
            })
        else {
            let organic =
                platform == "android"
                && sources["play_install_referrer"]?["status"] == .string("answered")
            return Self(status: organic ? .organic : .unavailable)
        }
        var result = winner.value
        result.source = winner.key
        result.isReinstall = sources["apple_ads"]?["conversion_type"] == .string("Redownload")
        return result
    }
}

typealias InstallSources = [String: [String: JSONValue]]

extension JSONValue {
    var text: String? {
        if case .string(let value) = self { return value }
        return nil
    }
}

/// A link passed to the SDK, or the destination returned by a Voidhash link.
public struct DeepLink: Sendable, Equatable {
    /// Campaign identifiers supplied with a link, available only with attribution consent.
    public struct Campaign: Sendable, Equatable {
        public let adNetwork: String?
        public let campaignId: String?
        public let adsetId: String?
        public let adId: String?
    }

    public let url: URL
    public let path: String
    public let params: [String: String]
    public let isDeferred: Bool
    public let linkId: String?
    public let data: [String: JSONValue]
    public let campaign: Campaign?
    /// Set when the link brought back someone who already had the app, with attribution consent.
    public let reengagement: Reengagement?
}

/// Revenue reported by the ad SDK for one impression, in millionths of a currency unit.
public struct AdRevenue: Sendable {
    /// How the ad provider determined the amount.
    public enum Precision: String, Sendable {
        case exact, estimated, unknown
        case publisherDefined = "publisher_defined"
    }
    public let adNetwork: String
    public let revenueMicros: Int64
    public let currency: String
    public let mediation: String?
    public let adUnitId: String?
    public let placement: String?
    public let format: String?
    public let impressionId: String?
    public let precision: Precision

    /// Supply an ISO 4217 currency code, for example USD.
    public init(
        adNetwork: String, revenueMicros: Int64, currency: String, mediation: String? = nil,
        adUnitId: String? = nil, placement: String? = nil, format: String? = nil,
        impressionId: String? = nil, precision: Precision = .unknown
    ) {
        self.adNetwork = adNetwork
        self.revenueMicros = revenueMicros
        self.currency = currency.uppercased()
        self.mediation = mediation
        self.adUnitId = adUnitId
        self.placement = placement
        self.format = format
        self.impressionId = impressionId
        self.precision = precision
    }

    var hasValidCurrency: Bool {
        if #available(iOS 16, macOS 13, *) {
            return Locale.Currency.isoCurrencies.contains { $0.identifier == currency }
        } else {
            return Locale.isoCurrencyCodes.contains(currency)
        }
    }

    var properties: [String: JSONValue] {
        var values = [
            "$ad_network": adNetwork, "$ad_mediation": mediation, "$ad_unit_id": adUnitId,
            "$ad_placement": placement, "$ad_format": format, "$ad_impression_id": impressionId,
            "$currency": currency, "$ad_revenue_precision": precision.rawValue,
        ]
        .compactMapValues { $0.map(JSONValue.string) }
        values["$ad_revenue_micros"] = .number(Double(revenueMicros))
        return values
    }
}

struct MeasurementConfig: Codable, Sendable {
    var disabledSources: [String] = []
    var conversionValues = ConversionRules(isEnabled: false, rules: [])
    var linkHosts: [String] = []
    var reengagement: ReengagementRules?
}
