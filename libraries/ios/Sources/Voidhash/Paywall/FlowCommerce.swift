import Foundation
import VoidhashCore

/// What a flow's checkout asks of the client besides the products and the purchase itself.
struct FlowCommerce: Sendable {
    /// Whether a flow's store call is running anywhere in the process.
    static let storeCall = AtomicBool(false)

    /// Held only while the store call runs, so two presses never open two sheets. Everything
    /// after it is the store's and the transaction observer's: the store refuses a subscription
    /// or non-consumable the end user has, and a late result reaches the observer.
    var checkout = FlowCommerce.storeCall
    /// The person a checkout would be for; `nil` when the client can start none.
    let owner: @Sendable () async -> String?
    let foreground: @Sendable () async -> Bool
}

extension VoidhashProduct {
    /// The public fields alone cross the bridge. The exact product, including its
    /// eligible offers and their store identifiers, stays on the native side.
    ///
    /// A quote is a one-time purchase, a plan that renews, or that plan behind a free trial or
    /// behind a paid introduction. `price` is the amount it settles at, never an introductory or
    /// free one, and `terms` the whole of it. The runtime sells no quote whose parts disagree.
    func flowQuotes(in words: FlowPeriodWords) -> [[String: Any]] {
        guard !price.currencyCode.isEmpty, !price.formatted.isEmpty,
            type != .subscription || subscription != nil
        else { return [] }
        let standard = price.formatted + (subscription.map { " / " + words.period($0.period) } ?? "")
        func quote(_ offer: VoidhashOffer?, automatic: Bool) -> [String: Any] {
            let phases = offer?.phases ?? []
            let settled = offer?.price ?? price
            let amounts = phases.map { phase in
                phase.cycles == 1
                    ? phase.price.formatted + " / " + words.length([phase.period])
                    : phase.price.formatted + " / " + words.period(phase.period)
                        + " × " + String(phase.cycles)
            }
            let terms = (amounts + [offer?.price?.formatted ?? standard]).joined(separator: " → ")
            var result: [String: Any] = [
                "productId": slug, "title": displayName, "reason": "ready", "terms": terms,
                "price": settled.formatted, "button": displayName + " · " + terms,
                "currency": settled.currencyCode,
            ]
            // Through text: the shortest number that reads as the store's amount.
            result["amount"] = Double(settled.amount.description)
            if let offer, !automatic { result["offerId"] = offer.id }
            if let subscription {
                result["period"] = words.period(subscription.period)
                result["pricePerMonth"] = subscription.pricePerMonth.formatted
                result["pricePerWeek"] = subscription.pricePerWeek.formatted
                result["amountPerMonth"] = Double(
                    subscription.period.perMonth(settled.amount).description)
            }
            if phases.count == 1, phases[0].paymentMode == .freeTrial, phases[0].price.amount == 0 {
                result["trialPeriod"] = words.length([phases[0].duration])
            } else if !phases.isEmpty {
                result["introPrice"] =
                    phases.count > 1
                    ? amounts.joined(separator: " → ")
                    : phases[0].cycles == 1
                        ? phases[0].price.formatted
                        : phases[0].price.formatted + " / " + words.period(phases[0].period)
                result["introPeriod"] = words.length(phases.map(\.duration))
            }
            return result
        }
        return [quote(subscription?.introOffer, automatic: true)]
            + offers.filter { !$0.id.isEmpty }.map { quote($0, automatic: false) }
    }
}

/// How long something lasts in the words of a flow's language, from the system's formatter:
/// "year", "3 months", "7 days".
struct FlowPeriodWords: Sendable {
    let locale: Locale

    /// - Parameters:
    ///   - device: The locale the flow is told to show itself in.
    ///   - languages: The languages the flow is written in, the one it falls back to first.
    ///
    /// The runtime shows a text written in the device's own locale or its language, and otherwise
    /// in the first of `languages`, so these words follow the same choice.
    init(device: String?, languages: [String]) {
        guard let device else {
            locale = Locale(identifier: languages.first ?? "en")
            return
        }
        let language = device.split(whereSeparator: { $0 == "-" || $0 == "_" }).first.map(String.init)
        let written = languages.contains {
            $0.caseInsensitiveCompare(device) == .orderedSame
                || $0.caseInsensitiveCompare(language ?? device) == .orderedSame
        }
        locale = Locale(identifier: written ? device : languages.first ?? device)
    }

    /// How often a price is paid, as it follows the price: "month" for one, "3 months" for more.
    func period(_ period: VoidhashPeriod) -> String {
        let counted = words(for: components([period], daysForWeeks: false))
        // Japanese keeps the one: "1 か月" is a month, and "か月" is not a word.
        guard period.count == 1, locale.languageCode != "ja" else {
            return counted
        }
        let numbers = NumberFormatter()
        numbers.locale = locale
        // Languages that write no space after it, such as Chinese, keep it too.
        guard let one = numbers.string(from: 1), counted.hasPrefix(one),
            let next = counted.dropFirst(one.count).first, next.isWhitespace
        else {
            return counted
        }
        return String(counted.dropFirst(one.count + 1))
    }

    /// How long `periods` last together, always with their count: "7 days", "1 month".
    func length(_ periods: [VoidhashPeriod]) -> String {
        return words(for: components(periods, daysForWeeks: true))
    }

    private func components(_ periods: [VoidhashPeriod], daysForWeeks: Bool) -> DateComponents {
        var total = DateComponents()
        for period in periods {
            switch period.unit {
            case .day: total.day = (total.day ?? 0) + period.count
            case .week where daysForWeeks: total.day = (total.day ?? 0) + period.count * 7
            case .week: total.weekOfMonth = (total.weekOfMonth ?? 0) + period.count
            case .month: total.month = (total.month ?? 0) + period.count
            case .year: total.year = (total.year ?? 0) + period.count
            }
        }
        return total
    }

    private func words(for components: DateComponents) -> String {
        var calendar = Calendar(identifier: .gregorian)
        calendar.locale = locale
        let formatter = DateComponentsFormatter()
        formatter.calendar = calendar
        formatter.unitsStyle = .full
        formatter.allowedUnits = [
            components.year == nil ? [] : .year, components.month == nil ? [] : .month,
            components.weekOfMonth == nil ? [] : .weekOfMonth, components.day == nil ? [] : .day,
        ]
        return formatter.string(from: components) ?? ""
    }
}

extension VoidhashPeriod {
    /// What `amount`, paid once every period, comes to in a month, unrounded: flows compare plans
    /// by it, and never show it as a price.
    fileprivate func perMonth(_ amount: Decimal) -> Decimal {
        let perYear: Decimal
        switch unit {
        case .day: perYear = 365
        case .week: perYear = 52
        case .month: perYear = 12
        case .year: perYear = 1
        }
        return amount * perYear / (12 * Decimal(count))
    }
}
