import Foundation
import NitroModules
import VoidhashCore

@_spi(VoidhashHost) import Voidhash

/// Maps the native client's answers onto the structs and enums Nitro generates from
/// `src/specs/VoidhashNativeClient.nitro.ts`. Every package with this bridge compiles it unchanged
/// against its own generated bindings, so it names nothing that differs between Nitro versions.
extension HybridVoidhashNativeClient {
    static func consent(_ consent: NativeAnalyticsConsent) -> AnalyticsConsent {
        return AnalyticsConsent(rawValue: consent.stringValue) ?? .pending
    }

    static func consent(_ consent: AnalyticsConsent) -> NativeAnalyticsConsent {
        return NativeAnalyticsConsent(fromString: consent.rawValue) ?? .pending
    }

    static func consent(_ consent: NativeAdAttributionConsent) -> AdAttributionConsent {
        return AdAttributionConsent(rawValue: consent.stringValue) ?? .pending
    }

    static func consent(_ consent: AdAttributionConsent) -> NativeAdAttributionConsent {
        return NativeAdAttributionConsent(fromString: consent.rawValue) ?? .pending
    }

    static func writeStatus(_ status: PersonWriteStatus) -> NativeWriteStatus {
        return NativeWriteStatus(fromString: status.rawValue) ?? .deferred
    }

    static func identity(_ change: VoidhashIdentityChange) -> NativeIdentityChange {
        return NativeIdentityChange(
            distinctId: change.distinctId, previousDistinctId: change.previousDistinctId,
            generation: Double(change.generation))
    }

    static func person(_ person: NativePersonPayload) -> NativePersonState {
        return NativePersonState(
            distinctId: person.distinctId, generation: Double(person.generation),
            personJson: person.personJson, isStale: person.isStale, isExpired: person.isExpired,
            reason: NativeFreshnessReason(fromString: person.reason.rawValue) ?? .refreshfailed)
    }

    static func flags(_ flags: NativeFlagsPayload) -> NativeFeatureFlagsResult {
        return NativeFeatureFlagsResult(
            distinctId: flags.distinctId, generation: Double(flags.generation),
            flagKeys: flags.flagKeys,
            flags: flags.flags.map { flag in
                NativeFeatureFlag(
                    key: flag.key, enabled: flag.enabled, variantKey: flag.variantKey,
                    payloadJson: flag.payloadJson)
            },
            isStale: flags.isStale)
    }

    static func topic(_ topic: Topic) -> NativeTopic {
        return NativeTopic(
            id: topic.id, name: topic.name, description: topic.description,
            isSubscribed: topic.isSubscribed)
    }

    static func inboxMessage(_ message: InboxMessage) -> NativeInboxMessage {
        return NativeInboxMessage(
            id: message.id, title: message.title, body: message.body, imageUrl: message.imageUrl,
            url: message.url, dataJson: VoidhashNativeClientCore.json(message.data) ?? "{}",
            actions: message.actions.map {
                NativeInboxAction(id: $0.id, title: $0.title, url: $0.url)
            },
            isRead: message.isRead, sentAt: message.sentAt.timeIntervalSince1970 * 1000,
            expiresAt: message.expiresAt.timeIntervalSince1970 * 1000)
    }

    static func flushStatus(_ status: FlushStatus) -> NativeFlushStatus {
        return NativeFlushStatus(
            flushed: Double(status.flushed), pending: Double(status.pending),
            lastErrorMessage: status.lastError)
    }

    static func price(_ price: VoidhashPrice) -> NativePrice {
        return NativePrice(
            amount: NativeStoreJson.number(price.amount),
            amountMicros: Double(price.amountMicros), currencyCode: price.currencyCode,
            formatted: price.formatted)
    }

    static func period(_ period: VoidhashPeriod) -> NativePeriod {
        return NativePeriod(
            unit: NativePeriodUnit(fromString: period.unit.rawValue) ?? .unknown,
            count: Double(period.count), iso8601: period.iso8601)
    }

    static func offer(_ offer: VoidhashOffer) -> NativeOffer {
        return NativeOffer(
            id: offer.id, kind: NativeOfferKind(fromString: offer.kind.rawValue) ?? .unknown,
            phases: offer.phases.map { phase in
                NativePricingPhase(
                    paymentMode: NativePaymentMode(fromString: phase.paymentMode.rawValue)
                        ?? .unknown,
                    price: price(phase.price), period: period(phase.period),
                    cycles: Double(phase.cycles))
            },
            price: offer.price.map(price))
    }

    static func product(_ product: VoidhashProduct) -> NativeProduct {
        return NativeProduct(
            productId: product.productId, slug: product.slug,
            store: NativeStore(fromString: product.store.rawValue) ?? .unknown,
            storeProductId: product.storeProductId,
            type: NativeProductType(fromString: product.type.rawValue) ?? .unknown,
            name: product.name, displayName: product.displayName,
            description: product.description, price: price(product.price),
            subscription: product.subscription.map { subscription in
                NativeSubscriptionInfo(
                    period: period(subscription.period), groupId: subscription.groupId,
                    introOffer: subscription.introOffer.map(offer),
                    pricePerDay: price(subscription.pricePerDay),
                    pricePerWeek: price(subscription.pricePerWeek),
                    pricePerMonth: price(subscription.pricePerMonth),
                    pricePerYear: price(subscription.pricePerYear))
            },
            offers: product.offers.map(offer),
            appStoreJson: product.appStore.map(NativeStoreJson.product), googlePlayJson: nil)
    }

    static func millis(_ date: Date) -> Double {
        return (date.timeIntervalSince1970 * 1000).rounded()
    }

    static func transaction(_ transaction: VoidhashTransaction) -> NativeTransaction {
        return NativeTransaction(
            id: transaction.id, originalId: transaction.originalId,
            productSlug: transaction.productSlug, storeProductId: transaction.storeProductId,
            store: NativeStore(fromString: transaction.store.rawValue) ?? .unknown,
            purchasedAt: millis(transaction.purchasedAt),
            expiresAt: transaction.expiresAt.map(millis),
            quantity: Double(transaction.quantity), isRenewal: transaction.isRenewal,
            offer: transaction.offer.map { offer in
                NativeTransactionOffer(
                    id: offer.id,
                    kind: offer.kind.map {
                        NativeTransactionOfferKind(fromString: $0.rawValue) ?? .unknown
                    },
                    paymentMode: offer.paymentMode.map {
                        NativePaymentMode(fromString: $0.rawValue) ?? .unknown
                    })
            },
            environment: NativeEnvironment(fromString: transaction.environment.rawValue)
                ?? .unknown,
            appStoreJson: transaction.appStore.map(NativeStoreJson.transaction),
            googlePlayJson: nil)
    }

    static func diagnostic(_ diagnostic: VoidhashDiagnostic) -> NativeDiagnostic {
        return NativeDiagnostic(
            kind: NativeDiagnosticKind(
                fromString: VoidhashNativeClientCore.diagnosticKind(diagnostic.kind))
                ?? .configuration,
            code: diagnostic.code,
            operation: VoidhashNativeClientCore.diagnosticOperation(diagnostic.operation),
            retryable: diagnostic.retryable, httpStatus: diagnostic.httpStatus.map(Double.init),
            message: diagnostic.message)
    }

    static func attribution(_ answer: InstallAttribution) -> NativeInstallAttribution {
        NativeInstallAttribution(
            status: NativeAttributionStatus(fromString: answer.status.rawValue) ?? .unavailable,
            reason: answer.reason, source: answer.source, adNetwork: answer.adNetwork,
            campaignId: answer.campaignId, campaignName: answer.campaignName,
            adsetId: answer.adsetId, adsetName: answer.adsetName, adId: answer.adId,
            adName: answer.adName, kind: answer.kind, touchedAt: answer.touchedAt,
            isReinstall: answer.isReinstall, deepLinkPath: answer.deepLinkPath,
            dataJson: VoidhashNativeClientCore.json(answer.data) ?? "{}")
    }

    static func deepLink(_ link: DeepLink) -> NativeDeepLink {
        NativeDeepLink(
            url: link.url.absoluteString, path: link.path, params: link.params,
            isDeferred: link.isDeferred, linkId: link.linkId,
            dataJson: VoidhashNativeClientCore.json(link.data) ?? "{}",
            campaign: link.campaign.map {
                NativeDeepLinkCampaign(
                    adNetwork: $0.adNetwork, campaignId: $0.campaignId,
                    adsetId: $0.adsetId, adId: $0.adId)
            },
            reengagement: link.reengagement.map {
                NativeReengagement(
                    campaign: $0.campaign,
                    creditedUntil: ($0.creditedUntil.timeIntervalSince1970 * 1000).rounded())
            })
    }

    static func redemption(_ result: RedemptionResult) -> NativeRedemption {
        let status: String
        var personJson: String?
        var answersJson: String?
        var maskedEmail: String?
        switch result {
        case .redeemed(let person, let answers):
            status = "redeemed"
            personJson = VoidhashNativeClientCore.json(person)
            answersJson = VoidhashNativeClientCore.json(answers)
        case .expired(let address):
            status = "expired"
            maskedEmail = address
        case .alreadyRedeemed: status = "alreadyRedeemed"
        case .belongsToAnotherPerson: status = "belongsToAnotherPerson"
        case .invalid: status = "invalid"
        }
        return NativeRedemption(
            status: status, personJson: personJson, answersJson: answersJson,
            maskedEmail: maskedEmail)
    }

    static func adRevenue(_ value: NativeAdRevenue) -> AdRevenue {
        AdRevenue(
            adNetwork: value.adNetwork, revenueMicros: Int64(exactly: value.revenueMicros) ?? -1,
            currency: value.currency, mediation: value.mediation, adUnitId: value.adUnitId,
            placement: value.placement, format: value.format, impressionId: value.impressionId,
            precision: value.precision.flatMap(AdRevenue.Precision.init(rawValue:)) ?? .unknown)
    }

    static func pushPermission(_ permission: PushPermission) -> NativePushPermission {
        switch permission {
        case .granted: return .granted
        case .provisional: return .provisional
        case .denied: return .denied
        case .notDetermined: return .notDetermined
        }
    }

    private static func push(
        _ message: PushMessage, url: String?, actionId: String? = nil, launchedApp: Bool = false
    ) -> NativePush {
        return NativePush(
            id: message.id, title: message.title, body: message.body, url: url,
            dataJson: VoidhashNativeClientCore.json(message.data) ?? "{}", actionId: actionId,
            launchedApp: launchedApp)
    }

    static func event(_ event: NativeClientCoreEvent) -> NativeClientEvent {
        var identity: NativeIdentityChange?
        var person: NativePersonState?
        var flags: NativeFeatureFlagsResult?
        var schemaJson: String?
        var consent: NativeAnalyticsConsent?
        var diagnostic: NativeDiagnostic?
        var transaction: NativeTransactionUpdate?
        var purchaseIntent: NativePurchaseIntent?
        var subscriptionId: Double?
        var attribution: NativeInstallAttribution?
        var deepLink: NativeDeepLink?
        var redemption: NativeRedemption?
        var push: NativePush?
        var pushRequestId: Double?
        var inbox: [NativeInboxMessage]?
        let type: NativeClientEventType
        switch event {
        case .attribution(let id, let answer):
            type = .attribution
            subscriptionId = id
            attribution = Self.attribution(answer)
        case .deepLink(let id, let link):
            type = .deeplink
            subscriptionId = id
            deepLink = Self.deepLink(link)
        case .redemption(let id, let result):
            type = .redemption
            subscriptionId = id
            redemption = Self.redemption(result)
        case .pushOpened(let id, let opened):
            type = .pushopened
            subscriptionId = id
            push = Self.push(
                opened.message, url: opened.url, actionId: opened.actionId,
                launchedApp: opened.launchedApp)
        case .inbox(let id, let messages):
            type = .inbox
            subscriptionId = id
            inbox = messages.map(Self.inboxMessage)
        case .pushForeground(let id, let message):
            type = .pushforeground
            pushRequestId = id
            push = Self.push(message, url: message.url)
        case .identity(let change):
            type = .identity
            identity = Self.identity(change)
        case .person(let state):
            type = .person
            person = Self.person(state)
        case .flags(let result):
            type = .flags
            flags = Self.flags(result)
        case .schema(let json):
            type = .schema
            schemaJson = json
        case .consent(let value):
            type = .consent
            consent = Self.consent(value)
        case .diagnostic(let value):
            type = .diagnostic
            diagnostic = Self.diagnostic(value)
        case .transaction(let update):
            type = .transaction
            transaction = NativeTransactionUpdate(
                transaction: Self.transaction(update.transaction), synced: update.synced)
        case .purchaseIntent(let intent):
            type = .purchaseintent
            purchaseIntent = NativePurchaseIntent(
                productSlug: intent.product.slug, offer: intent.offer.map(Self.offer))
        }
        return NativeClientEvent(
            type: type, identity: identity, person: person, flags: flags, schemaJson: schemaJson,
            consent: consent, diagnostic: diagnostic, transaction: transaction,
            purchaseIntent: purchaseIntent, subscriptionId: subscriptionId, attribution: attribution,
            deepLink: deepLink, redemption: redemption, push: push, pushRequestId: pushRequestId,
            inbox: inbox)
    }
}
