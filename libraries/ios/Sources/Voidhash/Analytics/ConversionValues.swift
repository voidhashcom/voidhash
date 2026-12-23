import Foundation
import VoidhashCore

#if os(iOS)
    import StoreKit
    #if canImport(AdAttributionKit)
        import AdAttributionKit
    #endif
#endif

/// The coarse value Apple can report in each conversion window.
public enum ConversionValue: String, Codable, Sendable, CaseIterable {
    case low, medium, high

    var rank: Int {
        switch self {
        case .low: return 0
        case .medium: return 1
        case .high: return 2
        }
    }
}

/// Whose postbacks a conversion value is for.
public enum ConversionTarget: String, Sendable, CaseIterable {
    /// The install, wherever it came from.
    case install
    /// The ad on Apple's network that last brought the person back. iOS 18 and later.
    case reengagement
}

struct ConversionRules: Codable, Sendable {
    struct Rule: Codable, Sendable {
        let event: String
        let fineValue: Int
        let coarseValue: ConversionValue
        let lockWindow: Bool
        var minRevenueMinor: Int?
        var currency: String?
    }

    let isEnabled: Bool
    let rules: [Rule]
}

struct ConversionUpdate: Codable, Equatable, Sendable {
    let window: Int
    let fine: Int?
    let coarse: ConversionValue
    let locked: Bool
    /// The tag of the re-engagement ad it is for. Nil for the install.
    var adTag: String?
    /// Whether Apple is measuring a re-engagement ad whose values the install's must not replace.
    var sparesAd: Bool?

    func send() async throws {
        #if os(iOS) && !targetEnvironment(macCatalyst)
            if let adTag { return try await send(forAd: adTag) }
            // Both APIs require a fine argument even in windows where Apple ignores it.
            let value = fine ?? 0
            var failure: (any Error)?
            #if canImport(AdAttributionKit)
                if #available(iOS 17.4, *),
                    let level = CoarseConversionValue(rawValue: coarse.rawValue)
                {
                    do {
                        try await updateAdAttributionKit(value, level)
                    } catch { failure = error }
                }
            #endif
            try Task.checkCancellation()
            // From iOS 18 what SKAdNetwork is told reaches AdAttributionKit too, for any type.
            if sparesAd == true, #available(iOS 18.0, *) {
                if let failure { throw failure }
                return
            }
            if #available(iOS 16.1, *) {
                let level: SKAdNetwork.CoarseConversionValue
                switch coarse {
                case .low: level = .low
                case .medium: level = .medium
                case .high: level = .high
                }
                try await SKAdNetwork.updatePostbackConversionValue(
                    value, coarseValue: level, lockWindow: locked)
            } else if let fine {
                if #available(iOS 15.4, *) {
                    try await SKAdNetwork.updatePostbackConversionValue(fine)
                } else {
                    SKAdNetwork.updateConversionValue(fine)
                }
            }
            if let failure { throw failure }
        #endif
    }

    #if os(iOS) && !targetEnvironment(macCatalyst) && canImport(AdAttributionKit)
        /// From iOS 18 an update that names no conversion type also overwrites the values of
        /// re-engagement ads, so what an install earned goes to its own postback alone.
        @available(iOS 17.4, *)
        private func updateAdAttributionKit(_ value: Int, _ level: CoarseConversionValue)
            async throws
        {
            #if compiler(>=6.0)
                if #available(iOS 18.0, *) {
                    return try await Postback.updateConversionValue(
                        PostbackUpdate(
                            fineConversionValue: value, lockPostback: locked,
                            coarseConversionValue: level, conversionTypes: [.install]))
                }
            #endif
            try await Postback.updateConversionValue(
                value, coarseConversionValue: level, lockPostback: locked)
        }
    #endif

    #if os(iOS) && !targetEnvironment(macCatalyst)
        /// Before iOS 18.4 Apple takes no tag and updates the latest re-engagement, which is the one
        /// the SDK keeps.
        private func send(forAd tag: String) async throws {
            #if canImport(AdAttributionKit) && compiler(>=6.0)
                guard #available(iOS 18.0, *),
                    let level = CoarseConversionValue(rawValue: coarse.rawValue)
                else { return }
                #if compiler(>=6.1)
                    if #available(iOS 18.4, *) {
                        return try await Postback.updateConversionValue(
                            PostbackUpdate(
                                fineConversionValue: fine ?? 0, lockPostback: locked,
                                conversionTag: tag, coarseConversionValue: level,
                                conversionTypes: [.reengagement]))
                    }
                #endif
                try await Postback.updateConversionValue(
                    PostbackUpdate(
                        fineConversionValue: fine ?? 0, lockPostback: locked,
                        coarseConversionValue: level, conversionTypes: [.reengagement]))
            #endif
        }
    #endif
}

/// A pending high-water mark is written before the Apple call so a killed process can retry it.
actor ConversionValues {
    private struct Progress: Codable, Sendable {
        var update: ConversionUpdate
        var delivered: Bool
    }

    private let cache: CacheManager
    private let clock: any VoidhashClock
    private let allowed: @Sendable () -> Bool
    private let updater: @Sendable (ConversionUpdate) async throws -> Void
    private var openedAt: Double?
    private var rules: [ConversionRules.Rule] = []
    private var progress: Progress?
    private var delivery: Task<Void, Never>?
    private let key: String
    private let ad: AppleReengagement?
    /// The values of the re-engagement ad that last opened the app, which Apple reports apart from
    /// the install's, in windows that start with that open.
    private var forAd: ConversionValues?
    private let adKey = "attribution:conversion:ad"
    private let adValuesKey = "attribution:conversion:ad-values"
    private var configured = false
    private var earlyEvents: [(String, Double?, String?)] = []

    init(
        cache: CacheManager, clock: any VoidhashClock, allowed: @escaping @Sendable () -> Bool,
        updater: @escaping @Sendable (ConversionUpdate) async throws -> Void = {
            try await $0.send()
        },
        ad: AppleReengagement? = nil
    ) {
        self.ad = ad
        key = ad == nil ? "attribution:conversion" : adValuesKey
        self.cache = cache
        self.clock = clock
        self.allowed = allowed
        self.updater = updater
    }

    func configure(_ config: ConversionRules, openedAt: Double) async {
        let saved = await cache.get(key, as: Progress.self)?.value
        let savedAd = ad == nil ? await cache.get(adKey, as: AppleReengagement.self)?.value : nil
        guard allowed(), !Task.isCancelled else { return }
        configured = true
        self.openedAt = config.isEnabled ? openedAt : nil
        rules = config.rules
        progress = saved
        let waiting = earlyEvents
        earlyEvents.removeAll()
        await forAd?.stop(withdraw: false)
        forAd = nil
        if config.isEnabled {
            if let savedAd, savedAd.isLive(at: clock.now()) { await measure(savedAd) }
            retry()
            for (event, minor, currency) in waiting {
                await record(event, minor: minor, currency: currency)
            }
        } else {
            delivery?.cancel()
        }
    }

    func stop(withdraw: Bool) async {
        delivery?.cancel()
        delivery = nil
        openedAt = nil
        configured = false
        earlyEvents.removeAll()
        progress = nil
        await forAd?.stop(withdraw: withdraw)
        forAd = nil
        if withdraw {
            await cache.delete(key)
            if ad == nil {
                await cache.delete(adKey)
                await cache.delete(adValuesKey)
            }
        }
    }

    private func measure(_ ad: AppleReengagement) async {
        let values = ConversionValues(
            cache: cache, clock: clock, allowed: allowed, updater: updater, ad: ad)
        forAd = values
        await values.configure(.init(isEnabled: true, rules: rules), openedAt: ad.openedAt)
    }

    /// A re-engagement ad opened the app. The project's rules now apply to it as well, starting
    /// over, and the first value goes out at once: Apple waits two days for it.
    func reengage(tag: String, at opened: Double) async {
        guard allowed(), openedAt != nil else { return }
        if let forAd, forAd.ad?.tag == tag, forAd.ad?.isLive(at: opened) == true { return }
        let open = AppleReengagement(tag: tag, openedAt: opened)
        await forAd?.stop(withdraw: true)
        await cache.set(adKey, value: open)
        guard allowed(), openedAt != nil else {
            await cache.delete(adKey)
            return
        }
        await measure(open)
        await forAd?.update(fine: 0, coarse: .low, lockWindow: false)
    }

    /// Does nothing until a re-engagement ad opened the app, or the caller names one by its tag.
    func updateReengagement(fine: Int, coarse: ConversionValue, lockWindow: Bool, tag: String?)
        async
    {
        if let tag, !tag.isEmpty { await reengage(tag: tag, at: clock.now()) }
        await forAd?.update(fine: fine, coarse: coarse, lockWindow: lockWindow)
    }

    func capture(_ name: String, properties: [String: JSONValue]) async {
        let currency = properties["$currency"]?.text ?? properties["currency"]?.text
        var minor: Double?
        if case .number(let amount) = properties["$revenue_minor"] ?? properties["revenueMinor"] {
            minor = amount
        } else if let currency {
            let scale = pow(10.0, Double(VoidhashPrice.minorUnits(of: currency)))
            if case .number(let micros) = properties["$ad_revenue_micros"] {
                minor = (micros * scale / 1_000_000).rounded()
            } else if case .number(let amount) = properties["$revenue"] ?? properties["revenue"] {
                minor = (amount * scale).rounded()
            }
        }
        await record(name, minor: minor, currency: currency)
    }

    func record(_ event: String, minor: Double? = nil, currency: String? = nil) async {
        guard allowed() else { return }
        guard configured else {
            if earlyEvents.count < 100 { earlyEvents.append((event, minor, currency)) }
            return
        }
        guard openedAt != nil else { return }
        for rule in rules where rule.event == event {
            if let code = rule.currency, currency?.uppercased() != code.uppercased() { continue }
            if let threshold = rule.minRevenueMinor, (minor ?? -.infinity) < Double(threshold) {
                continue
            }
            await update(
                fine: rule.fineValue, coarse: rule.coarseValue, lockWindow: rule.lockWindow)
        }
        await forAd?.record(event, minor: minor, currency: currency)
    }

    private var window: Int? {
        guard let openedAt else { return nil }
        let days = (clock.now() - openedAt) / 86_400_000
        guard (0..<35).contains(days) else { return nil }
        return days < 2 ? 0 : days < 7 ? 1 : 2
    }

    func update(fine: Int, coarse: ConversionValue, lockWindow: Bool) async {
        guard allowed(), let window, (0...63).contains(fine) else { return }
        let previous = progress?.update
        guard (previous?.window ?? 0) <= window else { return }
        let current = previous?.window == window ? previous : nil
        guard current?.locked != true else { return }
        let next = ConversionUpdate(
            window: window, fine: window == 0 ? max(current?.fine ?? 0, fine) : nil,
            coarse: (current?.coarse.rank ?? -1) > coarse.rank ? current?.coarse ?? coarse : coarse,
            locked: lockWindow, adTag: ad?.tag)
        if current != next {
            let mark = Progress(update: next, delivered: false)
            progress = mark
            await cache.set(key, value: mark)
        }
        retry()
    }

    func waitForDelivery() async {
        await delivery?.value
        await forAd?.waitForDelivery()
    }

    func foreground() async {
        retry()
        await forAd?.retry()
    }

    func retry() {
        guard delivery == nil, allowed(), let progress, !progress.delivered,
            progress.update.window == window
        else { return }
        var sent = progress.update
        if forAd?.ad?.isLive(at: clock.now()) == true { sent.sparesAd = true }
        delivery = Task { [weak self, updater, allowed, sent] in
            guard allowed(), !Task.isCancelled else { return }
            do {
                try await updater(sent)
                await self?.settle(progress.update, delivered: true)
            } catch {
                await self?.settle(progress.update, delivered: false)
            }
        }
    }

    private func settle(_ update: ConversionUpdate, delivered: Bool) async {
        guard !Task.isCancelled, allowed() else { return }
        delivery = nil
        guard progress?.update == update else {
            retry()
            return
        }
        if delivered {
            let mark = Progress(update: update, delivered: true)
            progress = mark
            await cache.set(key, value: mark)
        }
    }
}
