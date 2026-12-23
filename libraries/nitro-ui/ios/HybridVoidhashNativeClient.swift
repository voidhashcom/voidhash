import Foundation
import NitroModules
import VoidhashCore

@_spi(VoidhashHost) import Voidhash

/// The native Voidhash client behind one NitroUI `VoidhashClient`. The behaviour lives in
/// ``VoidhashNativeClientCore`` and the mapping of its answers in `NativeClientMapping.swift`,
/// both shared with the React Native SDK; this class adapts them to the Nitro this package
/// builds with, and reports every failure as a `"<CODE>: <detail>"` message.
///
/// NitroUI calls it on the main thread, where its JavaScript runs. Promise settlements and
/// listener calls are queued onto that thread in the order they are made, as under React Native.
final class HybridVoidhashNativeClient: HybridVoidhashNativeClientSpec {
    private let core = VoidhashNativeClientCore(sdkName: "nitro-ui")

    // MARK: - Lifecycle

    func contractVersion() throws -> Double {
        return Double(VoidhashNativeClientCore.contractVersion)
    }

    func configure(configuration: NativeClientConfiguration) throws {
        core.configure(
            NativeClientCoreConfiguration(
                publishableKey: configuration.publishableKey,
                baseUrl: configuration.baseUrl,
                ingestUrl: configuration.ingestUrl,
                debug: configuration.debug,
                developmentMode: configuration.developmentMode,
                distinctId: configuration.distinctId,
                readOnly: configuration.readOnly,
                analyticsConsent: Self.consent(configuration.analyticsConsent),
                chosenAnalyticsConsent: configuration.chosenAnalyticsConsent.map(Self.consent),
                analyticsWhilePending: PendingAnalytics(
                    rawValue: configuration.analyticsWhilePending.stringValue) ?? .drop,
                grantConsentOnIdentify: configuration.grantConsentOnIdentify,
                automaticLifecycleEvents: configuration.automaticLifecycleEvents,
                crashReports: configuration.crashReports ?? false,
                installAttribution: configuration.installAttribution,
                collectAdvertisingId: configuration.collectAdvertisingId,
                automaticDeepLinks: configuration.automaticDeepLinks,
                conversionValues: configuration.conversionValues,
                tcfConsent: configuration.tcfConsent,
                appGroup: configuration.appGroup,
                adAttributionConsent: configuration.adAttributionConsent.map(Self.consent),
                chosenAdAttributionConsent: configuration.chosenAdAttributionConsent.map(
                    Self.consent),
                preloadLocations: configuration.preloadLocations,
                flowRevisions: Dictionary(
                    configuration.flowRevisions.map { ($0.location, Int($0.revision)) },
                    uniquingKeysWith: { _, last in last }),
                flowCapabilities: Set(
                    configuration.flowCapabilities.compactMap {
                        FlowCapability(rawValue: $0.stringValue)
                    }),
                flowRuntimeModules: configuration.flowRuntime == .module,
                showsFlowLoading: configuration.flowLoading != NativeFlowLoading.none,
                screenTrackingEnabled: configuration.screenTrackingEnabled,
                nativeEventsJson: configuration.nativeEventsJson,
                featureFlagMaxWaitMilliseconds: configuration.featureFlagMaxWaitMs,
                featureFlagDefaults: configuration.featureFlagDefaults ?? [:],
                featureFlagVariantDefaultsJson: configuration.featureFlagVariantDefaultsJson,
                internalSchemaJson: configuration.internalSchemaJson,
                appStoreMessages: configuration.appStoreMessages == .automatic
                    ? .automatic : .deferWhileFlowPresented,
                purchaseIntents: configuration.purchaseIntents == .manual
                    ? .manual : .purchaseWhenReady,
                sdkVersion: configuration.sdkVersion))
    }

    func start() throws -> any Promise<Void> {
        // Settled from inside the start, so a shutdown() that overtook it resolves after the
        // start's rejection reached JavaScript.
        let promise: any Promise<Void> = .pending()
        Task { [core] in
            try? await core.start { result in
                switch result {
                case .success:
                    promise.resolve()
                case .failure(let error):
                    promise.reject(error: Self.bridged(error))
                }
            }
        }
        return promise
    }

    func shutdown() throws -> any Promise<NativeFlushStatus> {
        return .async(nil, Self.bridging { [core] in Self.flushStatus(try await core.shutdown()) })
    }

    func setEventListener(listener: any Callback<(NativeClientEvent), Void>) throws {
        core.setEventListener { event in listener.callAndForget(Self.event(event)) }
    }

    func setIdentityTokenCallbacks(
        getToken: any Callback<(String), any Promise<String>>,
        onFailure: any Callback<(String, String, String), Void>
    ) throws {
        core.setIdentityTokenCallbacks(
            NativeIdentityTokenCallbacks(
                // The call into JavaScript resolves once the app's callback was invoked, with the
                // promise it returned; the token is that promise's value.
                getToken: { distinctId in
                    try await getToken.callAsync(distinctId).await().await()
                },
                onFailure: { distinctId, reason, message in
                    onFailure.callAndForget((distinctId, reason, message))
                }))
    }

    func removeEventListener() throws {
        core.removeEventListener()
    }

    func dispose() {
        core.removeEventListener()
    }

    func onAttribution(subscriptionId: Double) throws {
        try core.onAttribution(subscriptionId)
    }

    func onDeepLink(subscriptionId: Double) throws {
        try core.onDeepLink(subscriptionId)
    }

    func removeMeasurementListener(subscriptionId: Double) throws {
        core.removeMeasurementListener(subscriptionId)
    }

    func claimInitialURL() throws -> Bool {
        core.claimInitialURL()
    }

    func getAttribution(timeoutMs: Double) throws -> any Promise<NativeInstallAttribution> {
        return .async(nil, Self.bridging { [core] in
            Self.attribution(try await core.getAttribution(timeoutMs))
        })
    }

    func handleDeepLink(url: String) throws -> any Promise<NativeDeepLink> {
        return .async(nil, Self.bridging { [core] in
            guard let parsed = URL(string: url) else {
                return NativeDeepLink(
                    url: url, path: "", params: [:], isDeferred: false, linkId: nil, dataJson: "{}",
                    campaign: nil, reengagement: nil)
            }
            return Self.deepLink(try await core.handleDeepLink(parsed))
        })
    }

    func redeem(url: String) throws -> any Promise<NativeRedemption> {
        return .async(nil, Self.bridging { [core] in
            guard let parsed = URL(string: url) else { return Self.redemption(.invalid) }
            return Self.redemption(try await core.redeem(parsed))
        })
    }

    func onRedemption(subscriptionId: Double) throws {
        try core.onRedemption(subscriptionId)
    }

    func createLink(options: NativeCreateLinkOptions) throws -> any Promise<NativeLink> {
        let (path, data) = (options.path, options.data)
        let (campaign, channel) = (options.campaign, options.channel)
        let preview = options.preview.map {
            LinkPreview(title: $0.title, description: $0.description, imageUrl: $0.imageUrl)
        }
        return .async(nil, Self.bridging { [core] in
            let link = try await core.createLink(
                path: path, data: data, campaign: campaign, channel: channel, preview: preview)
            return NativeLink(id: link.id, url: link.url.absoluteString)
        })
    }

    func getReferral(program: String) throws -> any Promise<NativeReferral> {
        return .async(nil, Self.bridging { [core] in
            Self.referral(try await core.getReferral(program))
        })
    }

    func applyReferralCode(code: String) throws -> any Promise<NativeReferralCodeAnswer> {
        return .async(nil, Self.bridging { [core] in
            let answer = try await core.applyReferralCode(code)
            return NativeReferralCodeAnswer(fromString: answer.rawValue) ?? .unknown
        })
    }

    /// A person's referral, as JavaScript reads it.
    private static func referral(_ referral: Referral) -> NativeReferral {
        let rewards = referral.rewards.map { reward in
            NativeReferralReward(
                id: reward.id, side: reward.side == .inviter ? .inviter : .friend,
                status: NativeReferralRewardStatus(fromString: reward.status.rawValue) ?? .waiting,
                perk: reward.perk, credits: reward.credits?.mapValues(Double.init),
                availableAt: reward.availableAt)
        }
        return NativeReferral(
            url: referral.url.absoluteString, code: referral.code,
            invitedCount: Double(referral.invitedCount), rewards: rewards)
    }

    func getTrackingAuthorizationStatus() throws -> any Promise<NativeTrackingAuthorizationStatus> {
        return .async(nil, Self.bridging { [core] in
            NativeTrackingAuthorizationStatus(fromString: try await core.getTrackingAuthorizationStatus().rawValue) ?? .notDetermined
        })
    }

    func requestTrackingAuthorization() throws -> any Promise<NativeTrackingAuthorizationStatus> {
        return .async(nil, Self.bridging { [core] in
            NativeTrackingAuthorizationStatus(fromString: try await core.requestTrackingAuthorization().rawValue) ?? .notDetermined
        })
    }

    func setAdPersonalization(granted: Bool) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.setAdPersonalization(granted)
        })
    }

    func registerPushToken(token: String, provider: String) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.registerPushToken(token, provider: provider)
        })
    }

    func unregisterPushToken() throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.unregisterPushToken()
        })
    }

    func getTopics() throws -> any Promise<[NativeTopic]> {
        return .async(nil, Self.bridging { [core] in
            try await core.getTopics().map(Self.topic)
        })
    }

    func setTopic(topicId: String, subscribed: Bool) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.setTopic(topicId, subscribed: subscribed)
        })
    }

    func getInboxMessages() throws -> any Promise<[NativeInboxMessage]> {
        return .async(nil, Self.bridging { [core] in
            try await core.getInboxMessages().map(Self.inboxMessage)
        })
    }

    func markInboxMessageRead(messageId: String) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.markInboxMessageRead(messageId)
        })
    }

    func markInboxRead() throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.markInboxRead()
        })
    }

    func deleteInboxMessage(messageId: String) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.deleteInboxMessage(messageId)
        })
    }

    func onInboxMessages(subscriptionId: Double) throws {
        try core.onInboxMessages(subscriptionId)
    }

    func getPushPermission() throws -> any Promise<NativePushPermission> {
        return .async(nil, Self.bridging { [core] in
            Self.pushPermission(try await core.getPushPermission())
        })
    }

    func requestPushPermission(openSettingsIfDenied: Bool, provisional: Bool) throws -> any Promise<NativePushPermission> {
        return .async(nil, Self.bridging { [core] in
            Self.pushPermission(
                try await core.requestPushPermission(
                    openSettingsIfDenied: openSettingsIfDenied, provisional: provisional))
        })
    }

    func setPushEnabled(enabled: Bool) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.setPushEnabled(enabled)
        })
    }

    func isPushEnabled() throws -> any Promise<Bool> {
        return .async(nil, Self.bridging { [core] in
            try await core.isPushEnabled()
        })
    }

    func setPushBadgeCount(count: Double) throws -> any Promise<Bool> {
        return .async(nil, Self.bridging { [core] in
            try await core.setPushBadgeCount(count)
        })
    }

    func onPushOpened(subscriptionId: Double) throws {
        try core.onPushOpened(subscriptionId)
    }

    func setPushForegroundHandler(handled: Bool) throws {
        try core.setPushForegroundHandler(handled)
    }

    func answerPushForeground(requestId: Double, show: Bool) throws {
        core.answerPushForeground(requestId, show: show)
    }

    func trackAdRevenue(revenue: NativeAdRevenue) throws -> any Promise<Void> {
        let value = Self.adRevenue(revenue)
        return .async(nil, Self.bridging { [core] in
            try await core.trackAdRevenue(value)
        })
    }

    func setEventProperties(propertiesJson: String) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.setEventProperties(propertiesJson)
        })
    }

    func unsetEventProperty(name: String) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.unsetEventProperty(name)
        })
    }

    func clearEventProperties() throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.clearEventProperties()
        })
    }

    func updateConversionValue(fine: Double, coarse: String, lockWindow: Bool) throws -> any Promise<String> {
        return .async(nil, Self.bridging { [core] in
            try await core.updateConversionValue(fine, coarse: coarse, lockWindow: lockWindow)
        })
    }

    func updateReengagementConversionValue(
        fine: Double, coarse: String, lockWindow: Bool, tag: String?
    ) throws -> any Promise<String> {
        return .async(nil, Self.bridging { [core] in
            try await core.updateConversionValue(
                fine, coarse: coarse, lockWindow: lockWindow, target: .reengagement, tag: tag)
        })
    }

    // MARK: - Identity and person

    func getDistinctId() throws -> any Promise<String> {
        return .async(nil, Self.bridging { [core] in try await core.getDistinctId() })
    }

    func identify(externalUserId: String, email: String?, name: String?) throws
        -> any Promise<NativeIdentifyResult>
    {
        // Submitted now, on the calling thread, so identity changes keep call order.
        let identifying = core.identify(externalUserId: externalUserId, email: email, name: name)
        return .async(nil, Self.bridging {
            let result = try await identifying.value
            return NativeIdentifyResult(
                identity: Self.identity(result.identity), status: Self.writeStatus(result.status),
                personJson: result.personJson)
        })
    }

    func reset() throws -> any Promise<NativeIdentityChange> {
        let resetting = core.reset()
        return .async(nil, Self.bridging { Self.identity(try await resetting.value) })
    }

    func signOut() throws -> any Promise<NativeIdentityChange> {
        let signingOut = core.signOut()
        return .async(nil, Self.bridging { Self.identity(try await signingOut.value) })
    }

    func group(groupType: String, groupKey: String, propertiesJson: String?) throws
        -> any Promise<Void>
    {
        let grouping = core.group(type: groupType, key: groupKey, propertiesJson: propertiesJson)
        return .async(nil, Self.bridging { try await grouping.value })
    }

    func setGroups(groupsJson: String) throws -> any Promise<Void> {
        let setting = core.setGroups(groupsJson: groupsJson)
        return .async(nil, Self.bridging { try await setting.value })
    }

    func resetGroups() throws -> any Promise<Void> {
        let resetting = core.resetGroups()
        return .async(nil, Self.bridging { try await resetting.value })
    }

    func getGroups() throws -> Dictionary<String, String> {
        return core.getGroups()
    }

    func setPersonAttributes(attributesJson: String) throws -> any Promise<Void> {
        let writing = core.setPersonAttributes(attributesJson)
        return .async(nil, Self.bridging { try await writing.value })
    }

    func updatePerson(operationsJson: String) throws -> any Promise<Void> {
        let writing = core.updatePerson(operationsJson)
        return .async(nil, Self.bridging { try await writing.value })
    }

    func setPersonAttributesState(attributesJson: String) throws
        -> any Promise<NativePersonWriteResult>
    {
        let writing = core.setPersonAttributesState(attributesJson)
        return .async(nil, Self.bridging {
            let result = try await writing.value
            return NativePersonWriteResult(
                status: Self.writeStatus(result.status), personJson: result.personJson)
        })
    }

    func getPersonState(forceFetch: Bool) throws -> any Promise<NativePersonState> {
        return .async(nil, Self.bridging { [core] in
            Self.person(try await core.getPersonState(forceFetch: forceFetch))
        })
    }

    func resetPersonCache() throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in try await core.resetPersonCache() })
    }

    // MARK: - Flags, paywalls and products

    func getFeatureFlags(flagKeys: [String]?) throws -> any Promise<NativeFeatureFlagsResult> {
        return .async(nil, Self.bridging { [core] in
            Self.flags(try await core.getFeatureFlags(flagKeys))
        })
    }

    func recordExposure(flagKey: String) throws {
        core.recordExposure(flagKey)
    }

    func setFlagContext(contextJson: String) throws -> any Promise<Void> {
        let setting = core.setFlagContext(contextJson)
        return .async(nil, Self.bridging { try await setting.value })
    }

    func overrideFeatureFlag(flagKey: String, valueJson: String?) throws -> any Promise<Void> {
        let overriding = core.overrideFeatureFlag(flagKey, valueJson: valueJson)
        return .async(nil, Self.bridging { try await overriding.value })
    }

    func getFlow(location: String) throws -> any Promise<String> {
        return .async(nil, Self.bridging { [core] in
            try await core.getFlow(location: location)
        })
    }

    func getProducts() throws -> any Promise<[NativeProduct]> {
        return .async(nil, Self.bridging { [core] in
            try await core.getProducts().map(Self.product)
        })
    }

    // MARK: - Purchases

    func purchase(productSlug: String, options: NativePurchaseOptions) throws
        -> any Promise<NativePurchaseResult>
    {
        // `replacing` and the Google Play options are for Google Play: the App Store moves a
        // subscriber between the products of one subscription group itself.
        let offer: NativePurchaseRequest.Offer
        switch options.offerSelection {
        case .automatic:
            offer = .automatic
        case .regularprice:
            offer = .regularPrice
        case .offer:
            offer = .offer(
                id: options.offerId ?? "",
                kind: options.offerKind.flatMap { VoidhashOfferKind(rawValue: $0.stringValue) })
        }
        let request = NativePurchaseRequest(
            offer: offer, quantity: options.quantity,
            simulatesAskToBuyInSandbox: options.appStore?.simulatesAskToBuyInSandbox ?? false)
        return .async(nil, Self.bridging { [core] in
            switch try await core.purchase(productSlug: productSlug, request: request) {
            case .purchased(let transaction, let synced):
                return NativePurchaseResult(
                    outcome: .purchased, transaction: Self.transaction(transaction),
                    synced: synced)
            case .pending:
                return NativePurchaseResult(outcome: .pending, transaction: nil, synced: nil)
            case .cancelled:
                return NativePurchaseResult(outcome: .cancelled, transaction: nil, synced: nil)
            case .disabled:
                // The core rejects a purchase that bought nothing.
                throw NativeClientError.notInitialized()
            }
        })
    }

    func restorePurchases() throws -> any Promise<NativePersonState> {
        return .async(nil, Self.bridging { [core] in
            Self.person(try await core.restorePurchases())
        })
    }

    func syncPurchases() throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in try await core.syncPurchases() })
    }

    func reportTransaction(transaction: NativeReportedTransaction, isRestore: Bool) throws
        -> any Promise<Void>
    {
        let payload = NativeReportedTransactionPayload(
            // The core takes the store as the platform it runs on.
            platform: transaction.platform == .appstore ? "ios" : "android",
            transactionId: transaction.transactionId,
            purchaseToken: transaction.purchaseToken,
            purchaseState: transaction.purchaseState?.stringValue,
            signedTransaction: transaction.signedTransaction)
        return .async(nil, Self.bridging { [core] in
            try await core.reportTransaction(payload, isRestore: isRestore)
        })
    }

    // MARK: - Store actions

    func showManageSubscriptions(productSlug: String?) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.showManageSubscriptions(productSlug: productSlug)
        })
    }

    func presentCodeRedemption(code: String?) throws -> any Promise<Void> {
        // The App Store's sheet takes no code: the end user types it in.
        return .async(nil, Self.bridging { [core] in try await core.presentCodeRedemption() })
    }

    func getStorefront() throws -> any Promise<NativeStorefront?> {
        return .async(nil, Self.bridging { [core] in
            try await core.getStorefront().map { storefront in
                NativeStorefront(
                    countryCode: storefront.countryCode, currencyCode: storefront.currencyCode)
            }
        })
    }

    func canMakePayments() throws -> any Promise<Bool> {
        return .async(nil, Self.bridging { [core] in try await core.canMakePayments() })
    }

    // MARK: - App Store

    func appStoreBeginRefundRequest(transactionId: String) throws
        -> any Promise<NativeRefundRequestStatus>
    {
        return .async(nil, Self.bridging { [core] in
            switch try await core.appStoreBeginRefundRequest(transactionId: transactionId) {
            case .success: return .success
            case .userCancelled: return .usercancelled
            }
        })
    }

    func appStoreSubscriptionStatus(groupId: String) throws
        -> any Promise<[NativeAppStoreSubscriptionStatus]>
    {
        return .async(nil, Self.bridging { [core] in
            try await core.appStoreSubscriptionStatus(groupId: groupId).compactMap { status in
                status.renewalInfo.map { renewalInfo in
                    NativeAppStoreSubscriptionStatus(
                        state: NativeAppStoreSubscriptionState(fromString: status.state.rawValue)
                            ?? .unknown,
                        transaction: Self.transaction(status.transaction),
                        renewalInfoJson: NativeStoreJson.renewalInfo(renewalInfo))
                }
            }
        })
    }

    func appStoreCurrentEntitlements() throws -> any Promise<[NativeTransaction]> {
        return .async(nil, Self.bridging { [core] in
            try await core.appStoreCurrentEntitlements().map(Self.transaction)
        })
    }

    func appStoreAppTransaction() throws -> any Promise<String> {
        return .async(nil, Self.bridging { [core] in try await core.appStoreAppTransaction() })
    }

    // MARK: - Google Play

    func googlePlayShowInAppMessages() throws -> any Promise<NativeInAppMessageResult> {
        return .rejected(with: Self.bridged(
            NativeClientError.unsupportedPlatform("googlePlay.showInAppMessages()")))
    }

    func googlePlayQueryPurchases(includeSuspended: Bool) throws
        -> any Promise<[NativeTransaction]>
    {
        return .rejected(with: Self.bridged(
            NativeClientError.unsupportedPlatform("googlePlay.queryPurchases()")))
    }

    func googlePlayIsFeatureSupported(feature: String) throws -> any Promise<Bool> {
        return .rejected(with: Self.bridged(
            NativeClientError.unsupportedPlatform("googlePlay.isFeatureSupported()")))
    }

    // MARK: - Configuration at runtime

    func setAnalyticsConsent(consent: NativeAnalyticsConsent) throws -> any Promise<Bool> {
        let consent = Self.consent(consent)
        return .async(nil, Self.bridging { [core] in try await core.setAnalyticsConsent(consent) })
    }

    func getAnalyticsConsent() throws -> NativeAnalyticsConsent {
        return Self.consent(core.getAnalyticsConsent())
    }

    func setAdAttributionConsent(consent: NativeAdAttributionConsent) throws -> any Promise<Bool> {
        let consent = Self.consent(consent)
        return .async(nil, Self.bridging { [core] in
            try await core.setAdAttributionConsent(consent)
        })
    }

    func getAdAttributionConsent() throws -> NativeAdAttributionConsent {
        do {
            return Self.consent(try core.getAdAttributionConsent())
        } catch {
            throw Self.bridged(error)
        }
    }

    func setConsent(choices: [String: String]) throws -> any Promise<[String]> {
        return .async(nil, Self.bridging { [core] in try await core.setConsent(choices) })
    }

    func getConsent() throws -> [String: String] {
        do {
            return try core.getConsent()
        } catch {
            throw Self.bridged(error)
        }
    }

    func setReadOnly(readOnly: Bool) throws {
        core.setReadOnly(readOnly)
    }

    func isReadOnly() throws -> Bool {
        return core.isReadOnly()
    }

    // MARK: - Analytics

    func capture(eventName: String, propertiesJson: String) throws {
        core.capture(eventName, propertiesJson: propertiesJson)
    }

    func captureFatal(eventName: String, propertiesJson: String) throws {
        core.captureFatal(eventName, propertiesJson: propertiesJson)
    }

    func screen(name: String, propertiesJson: String) throws {
        core.screen(name, propertiesJson: propertiesJson)
    }

    func captureAt(eventName: String, propertiesJson: String, capturedAt: Double) throws {
        core.capture(eventName, propertiesJson: propertiesJson, capturedAt: capturedAt)
    }

    func screenAt(name: String, propertiesJson: String, capturedAt: Double) throws {
        core.screen(name, propertiesJson: propertiesJson, capturedAt: capturedAt)
    }

    func flush() throws -> any Promise<NativeFlushStatus> {
        return .async(nil, Self.bridging { [core] in Self.flushStatus(try await core.flush()) })
    }

    func flushBeforeExit(timeoutMs: Double) throws -> any Promise<Double> {
        return .async(
            nil,
            Self.bridging { [core] in
                Double(try await core.flushBeforeExit(timeoutMs: timeoutMs))
            })
    }

    func getSessionId() throws -> String {
        return core.getSessionId()
    }

    // MARK: - Flows

    func presentFlow(
        location: String, presentation: NativeFlowPresentation,
        onAction: any Callback<(String, String), any Promise<String>>
    ) throws -> any Promise<String> {
        let revision = presentation.revision.map { Int($0) }
        let inputJson = presentation.inputJson
        let actions = presentation.actions
        return .async(nil, Self.bridging { [core] in
            try await core.presentFlow(
                location: location, revision: revision, inputJson: inputJson, actions: actions,
                // The call into JavaScript resolves once the handler was invoked, with the
                // promise the handler returned; the reply is that promise's value.
                onAction: { name, argumentsJson in
                    try await onAction.callAsync((name, argumentsJson)).await().await()
                })
        })
    }

    func updateFlowInput(valuesJson: String) throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in
            try await core.updateFlowInput(valuesJson: valuesJson)
        })
    }

    func presentPreview() throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in try await core.presentPreview() })
    }

    func dismissFlow() throws -> any Promise<Void> {
        return .async(nil, Self.bridging { [core] in try await core.dismissFlow() })
    }

    // MARK: - Promises

    /// `work` as the body of a Nitro promise (`.async`) whose rejection message is
    /// `"<CODE>: <detail>"`. Its result is `sending`, as `.async` takes it.
    private static func bridging<Value: Sendable>(
        _ work: @escaping @Sendable () async throws -> Value
    ) -> @Sendable () async throws -> sending Value {
        return {
            do {
                return try await work()
            } catch {
                throw bridged(error)
            }
        }
    }

    private static func bridged(_ error: any Error) -> RuntimeError {
        return RuntimeError(NativeClientError.from(error).description)
    }
}
