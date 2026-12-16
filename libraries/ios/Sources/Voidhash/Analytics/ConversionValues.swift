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

    func send() async throws {
        #if os(iOS) && !targetEnvironment(macCatalyst)
            // Both APIs require a fine argument even in windows where Apple ignores it.
            let value = fine ?? 0
            var failure: (any Error)?
            #if canImport(AdAttributionKit)
                if #available(iOS 17.4, *),
                    let level = CoarseConversionValue(rawValue: coarse.rawValue)
                {
                    do {
                        try await Postback.updateConversionValue(
                            value, coarseConversionValue: level, lockPostback: locked)
                    } catch { failure = error }
                }
            #endif
            try Task.checkCancellation()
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
    private let key = "attribution:conversion"
    private var configured = false
    private var earlyEvents: [(String, Double?, String?)] = []

    init(
        cache: CacheManager, clock: any VoidhashClock, allowed: @escaping @Sendable () -> Bool,
        updater: @escaping @Sendable (ConversionUpdate) async throws -> Void = {
            try await $0.send()
        }
    ) {
        self.cache = cache
        self.clock = clock
        self.allowed = allowed
        self.updater = updater
    }

    func configure(_ config: ConversionRules, openedAt: Double) async {
        let saved = await cache.get(key, as: Progress.self)?.value
        guard allowed(), !Task.isCancelled else { return }
        configured = true
        self.openedAt = config.isEnabled ? openedAt : nil
        rules = config.rules
        progress = saved
        let waiting = earlyEvents
        earlyEvents.removeAll()
        if config.isEnabled {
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
        if withdraw { await cache.delete(key) }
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
            locked: lockWindow)
        if current != next {
            let mark = Progress(update: next, delivered: false)
            progress = mark
            await cache.set(key, value: mark)
        }
        retry()
    }

    func waitForDelivery() async { await delivery?.value }

    func retry() {
        guard delivery == nil, allowed(), let progress, !progress.delivered,
            progress.update.window == window
        else { return }
        delivery = Task { [weak self, updater, allowed] in
            guard allowed(), !Task.isCancelled else { return }
            do {
                try await updater(progress.update)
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
