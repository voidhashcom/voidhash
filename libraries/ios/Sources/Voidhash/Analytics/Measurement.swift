import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// Owns the install record from first read to acknowledgement. The original state and its touch
/// decode unchanged. A released `read` or `done` record needs just one install update.
actor Measurement {
    let cache: CacheManager
    let legacy: CacheManager
    let api: VoidhashApiClient
    let headers: SdkHeaderFactory
    let analytics: AnalyticsClient
    let sessions: AnalyticsSessionManager
    let consent: AdAttributionConsentState
    let clock: any VoidhashClock
    let gate: OutboundGate
    let collectAdvertisingId: Bool
    let conversions: ConversionValues
    private let push: PushRegistration
    let referralDeviceId: @Sendable () -> String?
    let updates = UpdateBroadcaster<InstallAttribution>(replaysLatest: true)
    let links = UpdateBroadcaster<DeepLink>(keepsWhileUnsubscribed: 100)
    var state = InstallMeasurement.State(status: .pending, attempts: 0)
    var config = MeasurementConfig()
    var recentLinks: [Data: Double] = [:]
    var resolving = Set<PendingLink>()
    var linkRequests: [UUID: Task<LinkResponse, any Error>] = [:]
    private var restored = false
    private var bootstrap: Task<Void, Never>?
    private var delivery: Task<Void, Never>?
    private var refresh: Task<Void, Never>?
    private var closed = false
    var generation = 0
    var adOpenReport: Task<Void, Never>?
    var reportingAdOpens = false
    private var current: InstallAttribution?
    /// Run when Voidhash credits the install to another ad than this person was targeted by.
    private var creditedAdChanged: @Sendable () async -> Void = {}
    private var facts: DeviceMeasurement?
    private var reporting = false
    private var changed = false
    private let configKey = "attribution:config"
    private let storageWrites = SerialTaskQueue()

    init(
        cache: CacheManager, legacy: CacheManager, api: VoidhashApiClient,
        headers: SdkHeaderFactory,
        analytics: AnalyticsClient, sessions: AnalyticsSessionManager,
        consent: AdAttributionConsentState,
        clock: any VoidhashClock, gate: OutboundGate, collectAdvertisingId: Bool,
        conversions: ConversionValues, push: PushRegistration,
        referralDeviceId: @escaping @Sendable () -> String?
    ) {
        self.cache = cache
        self.legacy = legacy
        self.api = api
        self.headers = headers
        self.analytics = analytics
        self.sessions = sessions
        self.consent = consent
        self.clock = clock
        self.gate = gate
        self.collectAdvertisingId = collectAdvertisingId
        self.conversions = conversions
        self.push = push
        self.referralDeviceId = referralDeviceId
    }

    var allowed: Bool { !closed && consent.value == .granted && !Task.isCancelled }
    var active: Bool { allowed && bootstrap != nil && state.installId != nil }

    func ready() async {
        guard allowed else { return }
        if bootstrap == nil {
            if state.revoked == true { cancel() }
            updates.forgetReplay()
            bootstrap = Task { await self.load() }
        }
        await bootstrap?.value
    }

    private func storedRecord() async -> InstallMeasurement.State? {
        var stored = await cache.get(
            InstallMeasurement.cacheKey, as: InstallMeasurement.State.self)?.value
        if stored == nil {
            stored = await legacy.get(
                InstallMeasurement.cacheKey, as: InstallMeasurement.State.self)?.value
        }
        // A legacy read already attributed the install. Its queued touch still goes first.
        if stored?.status == .read, stored?.installId == nil { stored?.status = .done }
        return stored
    }

    private func restore() async {
        guard allowed, !restored else { return }
        let epoch = generation
        guard let stored = await storedRecord(), allowed, epoch == generation, !restored else {
            return
        }
        restored = true
        state = stored
    }

    // A denied launch can precede measurement startup. Sanitize the durable queue without
    // starting a source read or waiting for the configuration request.
    func discardAnalytics() async {
        await restore()
        guard allowed, restored, state.touch != nil || state.events?.isEmpty == false else {
            return
        }
        await save(discardAnalytics: true)
    }

    private func load() async {
        await restore()
        guard allowed, restored else { return }
        state.revocation = nil
        state.revoked = nil
        // A withdrawal keeps the id of an install that was sent, and nothing else of it.
        if state.installId == nil || (state.status == .pending && state.isNew == nil) {
            state.installId = state.installId ?? UUID().uuidString.lowercased()
            state.isNew = state.status != .done
            // Consent may arrive days later. The session at grant is then no longer the first.
            if state.status == .pending, headers.analyticsConsent.value == .granted,
                let opened = state.openedAt,
                clock.now() - opened <= AnalyticsSessionManager.inactivityTimeoutMilliseconds
            {
                state.firstSession = await sessions.current()
            }
        }
        guard allowed else { return }
        if state.openedAt == nil { state.openedAt = clock.now() }
        await save()
        let cached = await cache.get(configKey, as: MeasurementConfig.self)?.value
        guard allowed else { return }
        if let cached { config = cached }
        if gate.allowsOutbound() {
            let request = Task {
                let data = try await api.deviceRequest(
                    "measurement-config", headers: headers.build())
                return try JSONDecoder().decode(MeasurementConfig.self, from: data)
            }
            let deadline = Task { await NetworkPolicy.sleep(milliseconds: 2000) }
            let outcome = await withTaskCancellationHandler {
                await firstOutcome(of: request, before: deadline)
            } onCancel: {
                request.cancel()
                deadline.cancel()
            }
            deadline.cancel()
            request.cancel()
            guard allowed else { return }
            if case .success(let fresh) = outcome {
                config = fresh
                await cache.set(configKey, value: fresh)
            }
        }
        guard allowed else { return }
        if config.disabledSources.contains("deferred_link") { state.pendingLinks = nil }
        for source in config.disabledSources {
            state.sources?[source] = nil
            if state.result?.source == source { state.result = nil }
        }
        if let owner = state.resultOwner, owner != (await headers.identityStore.getDistinctId()) {
            state.result = nil
            state.resultOwner = nil
        }
        if let result = state.result { publish(result) }
        if let opened = state.openedAt {
            await conversions.configure(config.conversionValues, openedAt: opened)
        }
        let fresh = await DeviceMeasurement.read(
            device: headers.device, collectAdvertisingId: collectAdvertisingId, consent: consent)
        guard allowed else { return }
        facts = fresh
        // Never replay old identifiers, ATT status or disabled sources after an offline launch.
        if let touch = state.touch, disabledTouch(touch) { state.touch = nil }
        state.events = state.events?.filter { !disabledTouch($0) }.map { updatedEvent($0) }
    }

    private func disabledTouch(_ event: AnalyticsClient.QueuedEvent) -> Bool {
        guard case .object(let values) = event.properties["$set"],
            let source = values["$latest_touch_source"]?.text
        else { return false }
        return config.disabledSources.contains(source)
    }

    private func updatedEvent(_ event: AnalyticsClient.QueuedEvent) -> AnalyticsClient.QueuedEvent {
        guard case .object(var install) = event.properties["$install"], let facts else {
            return event
        }
        var copy = event
        install["att_status"] = .string(facts.att.rawValue)
        install["ad_identifiers"] = .object(facts.identifiers)
        if case .object(let sources) = install["sources"] {
            install["sources"] = .object(
                sources.filter { !config.disabledSources.contains($0.key) })
        }
        copy.properties["$install"] = .object(install)
        return copy
    }

    func start(
        reader: InstallMeasurement, isVisible: Bool, answered: (@Sendable () async -> Void)?,
        creditedAdChanged: @escaping @Sendable () async -> Void
    ) async {
        self.creditedAdChanged = creditedAdChanged
        await ready()
        guard active else { return }
        if isVisible { markUse(clock.now()) }
        let pending = state.pendingLinks ?? []
        for link in pending where !resolving.contains(link) {
            await resume(link)
        }
        guard allowed else { return }
        if state.status == .pending {
            if !config.disabledSources.contains("apple_ads") {
                if state.sources == nil { state.sources = [:] }
                if state.attempts >= InstallMeasurement.maxAttempts {
                    reader.diagnostics.emit(
                        .transport, code: "INSTALL_ATTRIBUTION_ABANDONED",
                        operation: "attribution.install",
                        message: "Stopped asking Apple Ads after repeated failures")
                    state.sources?["apple_ads"] = ["status": .string("unsupported")]
                } else {
                    state.attempts += 1
                    await save()
                    guard allowed, let outcome = try? await reader.read() else { return }
                    await answered?()
                    guard allowed else { return }
                    let apple: [String: JSONValue]
                    switch outcome {
                    case .tryLater: return
                    case .unsupported: apple = ["status": .string("unsupported")]
                    case .answered(let evidence): apple = evidence
                    }
                    state.sources?["apple_ads"] = apple
                }
            }
            guard allowed else { return }
            await credit()
            guard allowed else { return }
            state.status = .read
            await conversions.record("$app_install")
            guard allowed else { return }
        } else if state.status == .done, state.result == nil {
            publish(.init(status: .unavailable))
        }
        await report()
        await reportAdOpens()
    }

    func credit() async {
        guard let opened = state.openedAt else { return }
        let result = InstallAttribution.credit(state.sources ?? [:], openedAt: opened)
        let previous = state.result
        if previous?.source == result.source, previous?.touchedAt == result.touchedAt,
            previous?.status == result.status
        {
            return
        }
        state.resultOwner = nil
        publish(result)
        guard let source = result.source, let evidence = state.sources?[source] else { return }
        let touch = await makeTouch(evidence, source: source)
        guard allowed else { return }
        if state.touch == nil { state.touch = touch } else { enqueue(touch) }
    }

    func makeTouch(_ evidence: [String: JSONValue], source: String) async
        -> AnalyticsClient.QueuedEvent
    {
        var values = evidence.compactMapValues(\.text)
        values["touch_source"] = source
        values["touch_kind"] = values["kind"]
        values["touch_at"] = values["touched_at"]
        return await analytics.touchEvent(InstallMeasurement.touchEventProperties(values))
    }

    func enqueue(_ event: AnalyticsClient.QueuedEvent) {
        if state.events == nil { state.events = [] }
        state.events?.append(event)
    }

    func foreground() async {
        guard active else { return }
        await ready()
        guard allowed else { return }
        let epoch = generation
        let updated = await DeviceMeasurement.read(
            device: headers.device, collectAdvertisingId: collectAdvertisingId, consent: consent)
        guard allowed, epoch == generation else { return }
        facts = updated
        markUse(clock.now())
        await conversions.foreground()
        if state.status != .pending { await report() }
        for link in state.pendingLinks ?? [] where !resolving.contains(link) {
            await resume(link)
        }
        await reportAdOpens()
    }

    private func snapshot() -> [String: JSONValue]? {
        guard let id = state.installId, let opened = state.openedAt, let facts else { return nil }
        return [
            "install_id": .string(id), "platform": .string("ios"),
            "opened_at": .string(AnalyticsClient.iso8601(opened)),
            "app_version": .string(headers.device.appVersion ?? ""),
            "os_version": .string(headers.device.systemVersion ?? ""),
            "sdk_version": .string(headers.sdkVersion),
            "att_status": .string(facts.att.rawValue), "device": .object(facts.facts),
            "ad_identifiers": .object(facts.identifiers),
            "sources": .object((state.sources ?? [:]).mapValues(JSONValue.object)),
        ]
    }

    func report() async {
        guard allowed, state.status != .pending else { return }
        if reporting {
            changed = true
            return
        }
        reporting = true
        defer { reporting = false }
        repeat {
            changed = false
            guard allowed, let install = snapshot() else { return }
            let previous =
                state.events?.last(where: { $0.properties["$install"] != nil })?.properties[
                    "$install"]
                ?? state.lastSent.map(JSONValue.object)
            if case .object(let old) = previous,
                ["app_version", "att_status", "ad_identifiers", "sources"].allSatisfy({
                    old[$0] == install[$0]
                })
            {
                break
            }
            let name =
                state.status == .read && previous == nil ? "$app_install" : "$app_install_update"
            let event = await analytics.touchEvent(
                ["$install": .object(install), "$process_person_profile": .bool(true)], name: name)
            guard allowed else { return }
            enqueue(event)
        } while changed
        await save()
        deliver()
    }

    func save(discardAnalytics: Bool = false) async {
        guard allowed else { return }
        // Consent can change while a new event awaits the session or identity.
        if discardAnalytics || headers.analyticsConsent.value != .granted {
            state.touch = state.touch?.attributionOnly()
            state.events = state.events?.map { $0.attributionOnly() }
        }
        let record = state
        _ = try? await storageWrites.submit { [cache, legacy] in
            await cache.set(InstallMeasurement.cacheKey, value: record)
            if cache !== legacy, record.status == .done {
                let marker = InstallMeasurement.State(
                    status: .done, attempts: record.attempts, openedAt: record.openedAt)
                await legacy.set(InstallMeasurement.cacheKey, value: marker)
            }
        }.value
        // A withdrawal can run while an adapter is writing.
        if consent.value != .granted { await erase() }
    }

    func deliver() {
        guard !closed, delivery == nil, allowed || state.revocation != nil else { return }
        let epoch = generation
        delivery = Task { [weak self, analytics, clock] in
            var attempt = 0
            while !Task.isCancelled, let (event, revoking) = await self?.next(epoch) {
                if !revoking { await self?.markSending(event) }
                let outcome = await analytics.sendTouch(event, revoking: revoking)
                switch outcome {
                case .accepted, .refused:
                    await self?.acknowledge(event, epoch: epoch)
                    attempt = 0
                case .retry:
                    attempt += 1
                    await self?.letOthersPass(event)
                    await clock.sleep(
                        milliseconds: NetworkPolicy.backoffMilliseconds(attempt: attempt))
                }
            }
        }
    }

    private func next(_ epoch: Int) -> (AnalyticsClient.QueuedEvent, Bool)? {
        guard !closed, epoch == generation else { return nil }
        if !allowed {
            if let revocation = state.revocation { return (revocation, true) }
            delivery = nil
            return nil
        }
        if let event = state.touch ?? state.events?.first { return (updatedEvent(event), false) }
        delivery = nil
        if state.status == .done { refreshResult() }
        return nil
    }

    /// Puts a touch that waits for the identity token of someone who signed out behind the others.
    private func letOthersPass(_ event: AnalyticsClient.QueuedEvent) async {
        guard let person = event.distinctId, event.properties["$install"] == nil,
            await analytics.isAwaitingIdentityToken(of: person),
            await headers.identityStore.getDistinctId() != person
        else { return }
        if state.touch?.id == event.id, let touch = state.touch {
            state.touch = nil
            state.events = (state.events ?? []) + [touch]
        } else if let index = state.events?.firstIndex(where: { $0.id == event.id }),
            let touch = state.events?.remove(at: index)
        {
            state.events?.append(touch)
        }
    }

    private func markSending(_ event: AnalyticsClient.QueuedEvent) async {
        guard state.sentAs == nil, event.properties["$install"] != nil else { return }
        state.sentAs = event.distinctId
        await save()
    }

    private func acknowledge(_ event: AnalyticsClient.QueuedEvent, epoch: Int) async {
        guard !closed, generation == epoch else { return }
        if state.revocation?.id == event.id {
            state.revocation = nil
            await cache.set(InstallMeasurement.cacheKey, value: state)
            return
        }
        guard allowed else { return }
        if state.touch?.id == event.id {
            state.touch = nil
        } else {
            state.events?.removeAll { $0.id == event.id }
        }
        if case .object(let sent) = event.properties["$install"] {
            state.lastSent = sent
            state.status = .done
        }
        await save()
    }

    func identityChanged() {
        guard active, state.status == .done else { return }
        if state.resultOwner != nil {
            state.resultOwner = nil
            publish(.init(status: .unavailable))
        }
        refreshResult()
    }

    private func refreshResult() {
        guard allowed, let id = state.installId, gate.allowsOutbound() else { return }
        refresh?.cancel()
        refresh = Task { [weak self, headers, api] in
            for attempt in 0..<4 {
                if attempt > 0 { await NetworkPolicy.sleep(milliseconds: Double(500 << attempt)) }
                guard !Task.isCancelled else { return }
                do {
                    let owner = await headers.identityStore.getDistinctId()
                    var requestHeaders = headers.build(distinctId: owner)
                    requestHeaders[SdkHeaders.adAttributionConsentHeader] = "granted"
                    let data = try await api.deviceRequest(
                        "attribution?installId=" + id, headers: requestHeaders)
                    let result = try JSONDecoder().decode(InstallAttribution.self, from: data)
                    if result.status == .pending { continue }
                    await self?.accept(result, owner: owner)
                    return
                } catch is DecodingError { return } catch { if Task.isCancelled { return } }
            }
        }
    }

    private func accept(_ result: InstallAttribution, owner: String) async {
        guard owner == (await headers.identityStore.getDistinctId()), allowed,
            !config.disabledSources.contains(result.source ?? "")
        else { return }
        // What Voidhash already targeted this person by. Credit found only on this device counts
        // when it is organic: the ids of an ad may still be corrected.
        let known = state.resultOwner == owner || current?.status == .organic ? current : nil
        state.resultOwner = owner
        publish(result)
        await save()
        guard allowed else { return }
        await push.installConfirmed()
        if known?.targeting != result.targeting { await creditedAdChanged() }
    }

    private func publish(_ value: InstallAttribution) {
        guard allowed else { return }
        state.result = value
        if current != value {
            current = value
            updates.yield(value)
        }
    }

    func result(timeoutMs: Int) async -> InstallAttribution {
        guard allowed else { return .denied }
        if let current { return current }
        guard timeoutMs > 0 else { return .init(status: .pending) }
        let stream = updates.stream()
        return await withTaskGroup(of: InstallAttribution.self) { group in
            group.addTask {
                for await value in stream {
                    if value.reason != "consent" || self.consent.value != .granted { return value }
                }
                return .init(status: .unavailable)
            }
            group.addTask {
                await NetworkPolicy.sleep(milliseconds: Double(timeoutMs))
                return .init(status: .pending)
            }
            defer { group.cancelAll() }
            return await group.next() ?? .init(status: .pending)
        }
    }

    var targeting: [String: JSONValue]? { allowed ? current?.targeting : nil }

    private func cancel() {
        generation += 1
        bootstrap?.cancel()
        bootstrap = nil
        restored = false
        delivery?.cancel()
        delivery = nil
        refresh?.cancel()
        refresh = nil
        adOpenReport?.cancel()
        adOpenReport = nil
        for request in linkRequests.values { request.cancel() }
        linkRequests.removeAll()
    }

    func shutdown() async {
        closed = true
        cancel()
        links.finish()
        updates.finish()
        await conversions.stop(withdraw: false)
        _ = try? await storageWrites.submit {}.value
    }

    func withdraw() async {
        await push.forgetInstall()
        if state.revoked == true, consent.value != .granted {
            deliver()
            return
        }
        cancel()
        current = nil
        facts = nil
        recentLinks.removeAll()
        links.forgetReplay()
        updates.yield(.denied)
        await conversions.stop(withdraw: true)
        await erase()
    }

    private func erase() async {
        guard let record = await storedRecord(), !closed else { return }
        var cleared = InstallMeasurement.State(
            status: record.status == .done ? .done : .pending,
            attempts: record.attempts, openedAt: record.openedAt, sawFirstLink: record.sawFirstLink)
        if let owner = record.sentAs, let id = record.installId {
            cleared.installId = id
            cleared.sentAs = owner
            cleared.revoked = true
            if record.revoked == true {
                cleared.revocation = record.revocation
            } else {
                cleared.revocation = await analytics.revocationEvent(
                    installId: id, sentAs: owner)
            }
        }
        state = cleared
        if cleared != record { await cache.set(InstallMeasurement.cacheKey, value: cleared) }
        if legacy !== cache {
            // The marker in preferences can be backed up. No id, payload or credential belongs there.
            let marker = InstallMeasurement.State(
                status: cleared.status, attempts: cleared.attempts, openedAt: cleared.openedAt)
            await legacy.set(InstallMeasurement.cacheKey, value: marker)
        }
        if consent.value != .granted, cleared.revocation != nil { deliver() }
    }
}
