import Foundation
import VoidhashCore

#if canImport(AdServices)
    import AdServices
#endif

/// The once-per-install read of Apple Ads attribution: what is asked, what the answer means, and the
/// touch until Voidhash has it. ``VoidhashClient`` decides when it runs (consent, lifetime) and sends
/// the touch.
///
/// Only an install this SDK saw from its first launch is read. Apple's answer about any other would
/// describe a tap from long ago, so it is marked done without asking: an install that already held
/// an identity when the state below was first written, and one whose app was updated since it was
/// installed, which ran without Voidhash before. A fresh install is recorded as pending at once,
/// whatever the consent and the option, as nothing else could tell it from an old one by the time
/// consent arrives on a later launch.
///
/// The touch is kept here rather than in the analytics queue, which analytics consent empties: the
/// two consents are given and withdrawn apart.
struct InstallMeasurement: Sendable {
    /// Cache key of the state. Kept apart from the `analytics:` keys: withdrawing consent does not
    /// make an install fresh again.
    static let cacheKey = "attribution:install-touch"
    /// Reserved event that writes a touch onto the person, as the web SDK sends it.
    static let touchEvent = AutomaticEvents.set
    /// Launches an install keeps asking on, so a device that can never get an answer stops asking.
    static let maxAttempts = 10
    /// Attempts at one token when Apple has no record of it yet, and the wait between them.
    static let maxRequestAttempts = 3
    static let retryDelayMilliseconds: Double = 5000

    static let attributionEndpoint = URL(string: "https://api-adservices.apple.com/api/v1/")!

    /// Where Apple's blocking token call runs, one at a time.
    static let tokenQueue = DispatchQueue(label: "com.voidhash.attribution.token", qos: .utility)

    /// Every value a native touch carries, written under both trait prefixes.
    static let touchKeys = [
        "utm_source", "utm_medium", "utm_campaign", "utm_term", "utm_content", "utm_id", "fbclid",
        "gclid", "gbraid", "wbraid", "gad_source", "gad_campaignid", "dclid", "ttclid", "msclkid",
        "twclid", "li_fat_id", "ScCid", "rdt_cid", "epik", "ad_network", "ad_campaign_id",
        "ad_adset_id", "ad_id", "touch_source", "touch_kind", "touch_at",
    ]

    /// What the install's attribution has come to.
    struct State: Codable, Sendable, Equatable {
        enum Status: String, Codable, Sendable {
            case pending
            /// Apple answered and the touch is stored here, not delivered yet.
            case read
            case done
        }

        var status: Status
        var attempts: Int
        var touch: AnalyticsClient.QueuedEvent?
        var openedAt: Double?
        var installId: String?
        var sources: InstallSources?
        var lastSent: [String: JSONValue]?
        var events: [AnalyticsClient.QueuedEvent]?
        var result: InstallAttribution?
        var resultOwner: String?
        var firstSession: String?
        var sawFirstLink: Bool?
        var pendingLinks: [PendingLink]?
        var isNew: Bool?
        var use: AppUse?
        var adOpens: [AdOpen]?
        /// Who the install was first sent as, stored before the request: Voidhash may hold it even
        /// if no answer came. Only a withdrawal naming them finds it, whoever uses the app by then.
        var sentAs: String?
        var revoked: Bool?
        var revocation: AnalyticsClient.QueuedEvent?
    }

    /// How one attempt ended.
    enum Outcome: Sendable, Equatable {
        /// A definitive answer, including an explicit negative response.
        case answered([String: JSONValue])
        /// The source is unavailable on this device.
        case unsupported
        /// No answer yet; a later launch asks again.
        case tryLater
    }

    /// Fetches the attribution token; blocks its thread on the network, as Apple's call does.
    let fetchToken: @Sendable () throws -> String
    let session: URLSession
    let clock: any VoidhashClock
    let diagnostics: DiagnosticEmitter

    /// Settles whether this install is ever read, on every launch, before the launch can store an
    /// identity.
    static func prepare(
        cacheManager: CacheManager, hasStoredIdentity: Bool, appWasUpdated: () -> Bool, now: Double
    ) async {
        guard await cacheManager.get(cacheKey, as: State.self) == nil else {
            return
        }
        let predatesAttribution = hasStoredIdentity || appWasUpdated()
        await cacheManager.set(
            cacheKey,
            value: State(status: predatesAttribution ? .done : .pending, attempts: 0, openedAt: now)
        )
    }

    /// Whether the app was updated since it was installed: iOS gives each version a new bundle
    /// directory and keeps the data container of the first. `false` where that cannot be told,
    /// which is every platform whose apps are not installed this way.
    static func systemAppWasUpdated() -> Bool {
        #if os(iOS) && !targetEnvironment(macCatalyst)
            func creationDate(_ url: URL?) -> Date? {
                return url.flatMap { try? $0.resourceValues(forKeys: [.creationDateKey]) }?
                    .creationDate
            }
            let documents = FileManager.default.urls(
                for: .documentDirectory, in: .userDomainMask
            ).first
            guard let bundleCreated = creationDate(Bundle.main.bundleURL),
                let dataCreated = creationDate(documents)
            else {
                return false
            }
            return wasUpdated(bundleCreated: bundleCreated, dataCreated: dataCreated)
        #else
            return false
        #endif
    }

    /// An installation makes both directories, in no promised order; an update comes later.
    static func wasUpdated(bundleCreated: Date, dataCreated: Date) -> Bool {
        return bundleCreated.timeIntervalSince(dataCreated) > 10 * 60
    }

    /// Fetches a fresh token and asks Apple what it attributes the install to.
    ///
    /// - Throws: `CancellationError` only.
    func read() async throws -> Outcome {
        let token: String
        do {
            token = try await waitForToken()
        } catch is CancellationError {
            throw CancellationError()
        } catch {
            guard !Self.isPermanentTokenFailure(error) else {
                diagnostics.emit(
                    .transport, code: "INSTALL_ATTRIBUTION_ABANDONED",
                    operation: "attribution.install",
                    message: "This device cannot provide an Apple Ads attribution token")
                return .unsupported
            }
            reportDeferred("The Apple Ads attribution token is not available")
            return .tryLater
        }

        var request = URLRequest(url: Self.attributionEndpoint)
        request.httpMethod = "POST"
        request.setValue("text/plain", forHTTPHeaderField: "Content-Type")
        request.httpBody = Data(token.utf8)

        for attempt in 1...Self.maxRequestAttempts {
            let data: Data
            let response: URLResponse
            do {
                (data, response) = try await session.data(for: request)
            } catch {
                // A cancelled request answers with a `URLError`, not a `CancellationError`.
                try Task.checkCancellation()
                reportDeferred("Apple Ads could not be reached")
                return .tryLater
            }
            let status = (response as? HTTPURLResponse)?.statusCode
            switch status {
            case 200:
                return answer(data: data)
            case 400:
                diagnostics.emit(
                    .transport, code: "INSTALL_ATTRIBUTION_ABANDONED",
                    operation: "attribution.install", httpStatus: status,
                    message: "Apple Ads refused the attribution token")
                return .unsupported
            case 404 where attempt < Self.maxRequestAttempts:
                await clock.sleep(milliseconds: Self.retryDelayMilliseconds)
                try Task.checkCancellation()
            default:
                reportDeferred("Apple Ads did not answer", httpStatus: status)
                return .tryLater
            }
        }
        return .tryLater
    }

    /// Reports that the install stays pending, and why.
    func reportDeferred(_ reason: String, httpStatus: Int? = nil) {
        diagnostics.emit(
            .transport, code: "INSTALL_ATTRIBUTION_DEFERRED", operation: "attribution.install",
            retryable: true, httpStatus: httpStatus, message: "\(reason); a later launch asks again"
        )
    }

    private func answer(data: Data) -> Outcome {
        guard let body = try? JSONSerialization.jsonObject(with: data) as? [String: Any],
            let attributed = body["attribution"] as? Bool
        else {
            reportDeferred("Apple Ads sent an answer that could not be read", httpStatus: 200)
            return .tryLater
        }
        var evidence = Self.appleAnswer(body).mapValues(JSONValue.string)
        evidence["is_attributed"] = .bool(attributed)
        return .answered(evidence)
    }

    static func appleAnswer(_ body: [String: Any]) -> [String: String] {
        var source = ["status": "answered"]
        if body["attribution"] as? Bool == true { source["ad_network"] = "apple_ads" }
        for (field, key) in [
            ("campaignId", "ad_campaign_id"), ("adGroupId", "ad_adset_id"), ("adId", "ad_id"),
            ("orgId", "org_id"), ("keywordId", "keyword_id"),
            ("countryOrRegion", "country_or_region"),
            ("claimType", "claim_type"), ("conversionType", "conversion_type"),
            ("supplyPlacement", "supply_placement"),
        ] { source[key] = identifier(body[field]) }
        source["click_at"] = date(body["clickDate"]).map(AnalyticsClient.iso8601)
        source["impression_at"] = date(body["impressionDate"]).map(AnalyticsClient.iso8601)
        // Missing dates are common on standard payloads. Do not invent a recent tap.
        switch source["claim_type"] {
        case "Impression": source["kind"] = "view"
        case "Click": source["kind"] = "click"
        default:
            if source["click_at"] != nil {
                source["kind"] = "click"
            } else if source["impression_at"] != nil {
                source["kind"] = "view"
            }
        }
        source["touched_at"] = source[source["kind"] == "view" ? "impression_at" : "click_at"]
        return source
    }

    /// Apple sends ids as numbers; a touch's values are strings.
    private static func identifier(_ value: Any?) -> String? {
        if let text = value as? String {
            return text.isEmpty ? nil : text
        }
        return (value as? NSNumber)?.stringValue
    }

    /// The millisecond epoch of one of Apple's dates, minute precision as in `2021-11-30T19:35Z`.
    static func date(_ value: Any?) -> Double? {
        guard let text = value as? String else {
            return nil
        }
        let formatter = DateFormatter()
        formatter.locale = Locale(identifier: "en_US_POSIX")
        formatter.timeZone = TimeZone(identifier: "UTC")
        for format in [
            "yyyy-MM-dd'T'HH:mmXXXXX", "yyyy-MM-dd'T'HH:mm:ssXXXXX",
            "yyyy-MM-dd'T'HH:mm:ss.SSSXXXXX",
        ] {
            formatter.dateFormat = format
            if let date = formatter.date(from: text) {
                return date.timeIntervalSince1970 * 1000
            }
        }
        return nil
    }

    /// The properties of a ``touchEvent`` that are the touch, apart from what every event carries.
    static let touchEventKeys: Set<String> = [
        "$process_person_profile", "$set", "$set_once", "$install",
    ]

    /// The properties of a touch's ``touchEvent``: the web SDK's wire format, every key under both
    /// prefixes. A key the touch lacks is written as `null`, since person traits are folded key by
    /// key and a key left out would keep the value of another touch.
    static func touchEventProperties(_ touch: [String: String]) -> [String: JSONValue] {
        func traits(prefix: String) -> JSONValue {
            return .object(
                Dictionary(
                    uniqueKeysWithValues: touchKeys.map { key in
                        (prefix + key, touch[key].map(JSONValue.string) ?? .null)
                    }))
        }
        return [
            "$process_person_profile": .bool(true),
            "$set": traits(prefix: "$latest_"),
            "$set_once": traits(prefix: "$initial_"),
        ]
    }

    /// Runs ``fetchToken`` on a thread of its own and stops waiting for it when the task is
    /// cancelled: Apple's call cannot be cancelled, and a shutdown must not wait on the network.
    private func waitForToken() async throws -> String {
        try Task.checkCancellation()
        let wait = TokenWait()
        return try await withTaskCancellationHandler {
            try await withCheckedThrowingContinuation { continuation in
                wait.begin(continuation)
                InstallMeasurement.tokenQueue.async { [fetchToken] in
                    wait.finish(Result { try fetchToken() })
                }
            }
        } onCancel: {
            wait.finish(.failure(CancellationError()))
        }
    }

    /// Whether this device will never have a token, rather than not having one right now.
    private static func isPermanentTokenFailure(_ error: any Error) -> Bool {
        #if canImport(AdServices)
            return (error as? AAAttributionError)?.code == .platformNotSupported
        #else
            return false
        #endif
    }

    /// What fetches the token in a real app; `nil` where there is no AdServices, and in an app
    /// extension, which is not the install an ad brought.
    static var systemTokenFetch: (@Sendable () throws -> String)? {
        #if canImport(AdServices)
            guard !Bundle.main.bundlePath.hasSuffix(".appex") else {
                return nil
            }
            return { try AAAttribution.attributionToken() }
        #else
            return nil
        #endif
    }
}

/// A wait for a token that ends with whichever of the token and a cancellation comes first.
private final class TokenWait: @unchecked Sendable {
    private let lock = NSLock()
    private var continuation: CheckedContinuation<String, any Error>?
    private var result: Result<String, any Error>?

    func begin(_ continuation: CheckedContinuation<String, any Error>) {
        let ready = lock.withLock { () -> Result<String, any Error>? in
            if result == nil {
                self.continuation = continuation
            }
            return result
        }
        if let ready {
            continuation.resume(with: ready)
        }
    }

    func finish(_ outcome: Result<String, any Error>) {
        let waiting = lock.withLock { () -> CheckedContinuation<String, any Error>? in
            guard result == nil else {
                return nil
            }
            result = outcome
            defer { continuation = nil }
            return continuation
        }
        waiting?.resume(with: outcome)
    }
}
