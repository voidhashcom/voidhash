import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// Service that issued a device's push token.
public enum PushProvider: String, Sendable, Codable {
    case apns, fcm, expo
}

/// The app's own switch and the system's permission on this device. They outlive a removed or
/// replaced token and the end user who set them.
struct PushChoice: Codable, Equatable, Sendable {
    var enabled = true
    var permission: PushPermission?
}

actor PushRegistration {
    private struct Credential: Codable, Equatable, Sendable {
        let token: String
        let provider: PushProvider
        let environment: String?
    }
    private struct PendingRegistration: Codable, Sendable {
        let credential: Credential
        let owner: String
        /// `nil` in a registration an earlier release left unfinished.
        var choice: PushChoice?
    }
    private struct State: Codable, Sendable {
        var sending: PendingRegistration?
        var desired: Credential?
        var registered: Credential?
        var owner: String?
        var id: String?
        var choice: PushChoice?
        /// What the registration told Voidhash; `nil` when an earlier release made it.
        var registeredChoice: PushChoice?
        /// The language it was told, which decides a push's language; `nil` when an earlier release
        /// made the registration.
        var registeredLocale: String?
    }
    private struct Registration: Decodable { let pushDeviceTokenId: String }
    private let cache: CacheManager
    private let api: VoidhashApiClient
    private let headers: SdkHeaderFactory
    private let clock: any VoidhashClock
    private let gate: OutboundGate
    private let consent: AdAttributionConsentState
    private let measuresInstalls: Bool
    private let permission: @Sendable () async -> PushPermission?
    private var confirmed = false
    private var linked = false
    private let key = "push:registration"
    private var state = State()
    private var loaded = false
    private var closed = false
    private var worker: Task<Void, Never>?
    private var retry: Task<Void, Never>?
    private var attempts = 0

    init(
        cache: CacheManager, api: VoidhashApiClient, headers: SdkHeaderFactory,
        clock: any VoidhashClock, gate: OutboundGate, consent: AdAttributionConsentState,
        measuresInstalls: Bool, permission: @escaping @Sendable () async -> PushPermission?
    ) {
        self.cache = cache
        self.api = api
        self.headers = headers
        self.clock = clock
        self.gate = gate
        self.consent = consent
        self.measuresInstalls = measuresInstalls
        self.permission = permission
    }

    private func load() async {
        guard !loaded else { return }
        let stored = await cache.get(key, as: State.self)?.value
        if !loaded {
            loaded = true
            state = stored ?? State()
        }
    }

    func set(_ token: String?, provider: PushProvider = .apns) async {
        await load()
        guard !closed else { return }
        state.desired = token.map {
            Credential(
                token: $0, provider: provider,
                environment: provider == .apns ? Self.environment : nil)
        }
        await cache.set(key, value: state)
        await sync()
    }

    var isEnabled: Bool {
        get async {
            await load()
            return state.choice?.enabled ?? true
        }
    }

    func setEnabled(_ enabled: Bool) async {
        await choose { $0.enabled = enabled }
    }

    /// Syncs with the permission as it is now: nothing announces a change made in Settings.
    func refresh() async {
        if let permission = await permission() {
            await choose { $0.permission = permission }
        }
        await sync()
    }

    private func choose(_ change: (inout PushChoice) -> Void) async {
        await load()
        guard !closed else { return }
        let current = state.choice ?? PushChoice()
        var next = current
        change(&next)
        guard next != current else { return }
        state.choice = next
        await cache.set(key, value: state)
        await sync()
    }

    // A first registration can beat install ingestion. Link it once the server knows the install.
    func installConfirmed() async {
        guard measuresInstalls, consent.value == .granted else { return }
        confirmed = true
        await sync()
    }

    func forgetInstall() {
        confirmed = false
        linked = false
    }

    func sync() async {
        await load()
        guard !closed, worker == nil,
            state.sending != nil || state.desired != nil || state.id != nil
        else { return }
        retry?.cancel()
        worker = Task { await self.drain() }
    }

    private func drain() async {
        defer { worker = nil }
        while !closed && !Task.isCancelled {
            var installId: String?
            if measuresInstalls, consent.value == .granted, state.desired != nil {
                installId = await cache.get(
                    InstallMeasurement.cacheKey, as: InstallMeasurement.State.self
                )?.value.installId
            }
            let identity = await headers.identityStore.getDistinctId()
            let canLink = confirmed
            guard !closed else { return }
            do {
                guard gate.allowsOutbound() else { throw URLError(.notConnectedToInternet) }
                if state.sending == nil, let desired = state.desired {
                    let choice = state.choice ?? PushChoice()
                    guard desired != state.registered || identity != state.owner
                        || choice != state.registeredChoice
                        || headers.device.locales.first != state.registeredLocale
                        || (canLink && !linked && installId != nil)
                    else { return }
                    // If the response is lost, replay for this owner to recover the id for unregister.
                    state.sending = PendingRegistration(
                        credential: desired, owner: identity, choice: choice)
                    await cache.set(key, value: state)
                }
                if let sending = state.sending {
                    let desired = sending.credential
                    guard !closed else { return }
                    var body: [String: JSONValue] = [
                        "platform": .string("ios"),
                        "provider": .string(desired.provider.rawValue),
                        "platformToken": .string(desired.token),
                    ]
                    if desired.provider == .apns {
                        body["environment"] = desired.environment.map(JSONValue.string)
                        body["bundleId"] = .string(headers.device.bundleId)
                    }
                    if let choice = sending.choice {
                        body["enabled"] = .bool(choice.enabled)
                        body["permission"] = (choice.permission?.rawValue).map(JSONValue.string)
                    }
                    if state.owner == sending.owner {
                        body["previousPushDeviceTokenId"] = state.id.map(JSONValue.string)
                    }
                    var requestHeaders = headers.build(distinctId: sending.owner)
                    if let installId, consent.value == .granted, sending.owner == identity,
                        desired == state.desired
                    {
                        body["installId"] = .string(installId)
                        requestHeaders["x-ad-attribution-consent"] = "granted"
                    }
                    let data = try await api.deviceRequest(
                        "push-devices/register", headers: requestHeaders, body: body)
                    let id = try JSONDecoder().decode(Registration.self, from: data)
                        .pushDeviceTokenId
                    state.id = id
                    state.sending = nil
                    state.owner = sending.owner
                    state.registered = desired
                    state.registeredChoice = sending.choice
                    state.registeredLocale = headers.device.locales.first
                    linked = canLink && confirmed && body["installId"] != nil
                } else if let id = state.id, let owner = state.owner {
                    do {
                        _ = try await api.deviceRequest(
                            "push-devices/unregister", headers: headers.build(distinctId: owner),
                            body: ["pushDeviceTokenId": id])
                    } catch let error as VoidhashApiError
                        where error.tag == "Api/PushDeviceNotFoundError"
                    {}
                    state.id = nil
                    state.owner = nil
                    state.registered = nil
                    state.registeredChoice = nil
                    state.registeredLocale = nil
                } else {
                    return
                }
                attempts = 0
                await cache.set(key, value: state)
            } catch {
                guard !closed, !Task.isCancelled else { return }
                attempts += 1
                let apiError = error as? VoidhashApiError
                // A device registered for someone who signed out cannot wait for their identity token:
                // whoever is signed in now would get no notifications.
                let isLeftBehind =
                    apiError?.isAwaitingIdentityToken == true
                    && state.sending.map { $0.owner != identity } == true
                if apiError?.isVerdict == true || isLeftBehind {
                    if let sending = state.sending {
                        state.sending = nil
                        await cache.set(key, value: state)
                        if state.desired != sending.credential || identity != sending.owner
                            || state.choice ?? PushChoice() != sending.choice
                        {
                            continue
                        }
                    }
                    return
                }
                let delay =
                    apiError?.retryAfterMilliseconds
                    ?? NetworkPolicy.backoffMilliseconds(attempt: attempts)
                retry = Task { [weak self, clock] in
                    await clock.sleep(milliseconds: delay)
                    if !Task.isCancelled { await self?.sync() }
                }
                return
            }
        }
    }

    func shutdown() async {
        closed = true
        retry?.cancel()
        worker?.cancel()
        await worker?.value
    }

    // The host's signing profile decides APNs routing. SDK build flags can differ from the app's.
    static var environment: String {
        #if targetEnvironment(simulator)
            return "sandbox"
        #else
            guard
                let url = Bundle.main.url(
                    forResource: "embedded", withExtension: "mobileprovision"),
                let profile = try? Data(contentsOf: url)
            else { return "production" }
            return environment(profile: profile)
        #endif
    }

    static func environment(profile: Data) -> String {
        guard let start = profile.range(of: Data("<plist".utf8)),
            let end = profile.range(
                of: Data("</plist>".utf8), in: start.lowerBound..<profile.endIndex),
            let plist = try? PropertyListSerialization.propertyList(
                from: profile[start.lowerBound..<end.upperBound],
                format: nil) as? [String: Any],
            let entitlements = plist["Entitlements"] as? [String: Any],
            entitlements["aps-environment"] as? String == "development"
        else { return "production" }
        return "sandbox"
    }
}
