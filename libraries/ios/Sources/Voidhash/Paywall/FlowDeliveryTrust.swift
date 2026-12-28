import CryptoKit
import Foundation
import Security
@_spi(VoidhashFlows) import VoidhashCore

/// Signing keys are provisioned in the SDK, never learned from a resolve or package.
final class FlowDeliveryTrust: @unchecked Sendable {
    ///
    /// One root serves every project. What it signs names the organization, project, environment
    /// and the hash of the publishable key it is for, and is checked with this app's own key, so
    /// an answer for another project or environment never verifies here.
    struct Root: Sendable {
        let keyId: String
        let release, assignment: Data // DER SubjectPublicKeyInfo
        var validFrom: Int64 = 0
        var validUntil: Int64 = .max
    }

    private static func spki(_ base64: String) -> Data { Data(base64Encoded: base64) ?? Data() }

    /// The keys flows of released apps are signed with: the one in use, and one kept offline to
    /// change to without an app update.
    static let production: [Root] = [
        Root(keyId: "flow-2026-12",
             release: spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEbl76Ng6ghU+dLKGEx7uO14zCRVAHt7NBy2pS5YNv+q9naeq/jhVC4Y24Xtd0KkiVJMz2nNg9aCh+N6o6yGFaoA=="),
             assignment: spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEtaBYGbEnVZps4iwq/+iYDdY83UGaaFsRVR3yEddOj0JiI2/ZGJbVCv8SHBcEoQy9SBdXsoJOi8E6XhC/Kg9kzw==")),
        Root(keyId: "flow-2026-12-backup",
             release: spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEfsWeC+DWVhkfC6wAW0oKFb46q9pTB9CfPmkEQfHvyWGn8Kvt3G+bF5ihhlDQRh+OzSThi0nNxJsYbtIJCXLe1w=="),
             assignment: spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEwehI+RHkKBVPyCIl7vU7bLdtQWfVslHlbjo1QeZy00Jiqn6KYlcWS0y5GP+hoO6Th/Eme0+AINtKkj1biVSEaA==")),
    ]
    /// Signs for servers under development. It is no secret, so only a debug build trusts it.
    static let development =
        Root(keyId: "development",
             release: spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEldbNJW59COYxDDEsfKoTlJDDgFUOvk7xOxlR3WrenhyZPeuDK3fbaqgYfD/0OxefTkpgU8UDjCtfJ310e50VPg=="),
             assignment: spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEa4jLZ5liSQzy42WRLvfUjDR5cvKBqaeh88w94zUn+gZuy6ypPu99gICPsqTSJSXRm/tcZe1dcNerNe+APxAjow=="))

    /// The roots an app trusts by default.
    static func roots(isDebugConfiguration: Bool) -> [Root] {
        isDebugConfiguration ? production + [development] : production
    }

    private let roots: [Root]
    var required: Bool { !roots.isEmpty }
    /// The environment this app's own key belongs to; never one an answer names.
    let environment: String

    struct Permit: Sendable {
        let stale: Bool
        /// The scope of the presentation's choice journal, a JSON array of five strings; `nil`
        /// for an unsigned flow, which has no journal.
        let journalScope: String?
        /// Whether the package has not been withdrawn since. Everything else is settled once, when
        /// the answer is verified: a newer answer or the end of this one's time decides what the
        /// next presentation shows, never what an open flow may do.
        let allowed: @Sendable () -> Bool
        let confirm: @Sendable () -> Bool
    }

    /// A moment on this device. The wall clock may be wrong or be changed at any time; the time
    /// since the last start of the device only runs forward, and begins again at a restart.
    struct Moment: Codable, Sendable, Equatable {
        /// Milliseconds since 1970 by the device's clock.
        let wall: Double
        /// Milliseconds since the device started, including its sleep.
        let uptime: Double

        init(wall: Double, uptime: Double) {
            self.wall = wall
            self.uptime = uptime
        }

        init(_ clock: any VoidhashClock) {
            self.init(wall: clock.now(), uptime: clock.monotonicNow())
        }
    }

    /// An answer this device holds, aged by the time that passed since it arrived. The server
    /// dates an answer; the device's own date is never compared with the server's.
    private struct Held: Codable, Equatable {
        /// SHA-256 of the signed assignment.
        let id: String
        /// SHA-256 of its flow package.
        let package: String
        /// The time that had passed since it arrived, as of `seen`.
        var age: Double
        var seen: Moment

        /// The time that has passed for certain. After a restart of the device it is not less
        /// than the time since then, and the clock says how long the device was off.
        func age(at now: Moment) -> Double {
            now.uptime >= seen.uptime
                ? age + now.uptime - seen.uptime
                : age + max(now.uptime, now.wall - seen.wall)
        }

        /// Whether the answer may be five minutes old: asking again is all that follows, so a
        /// clock that was set counts as well.
        func isStale(at now: Moment) -> Bool {
            let elapsed = now.wall - seen.wall
            return age(at: now) >= 300_000 || age + elapsed >= 300_000 || elapsed < -60_000
        }

        /// Whether the time that has passed is worth recording, so that a restart or a changed
        /// clock loses at most an hour of it.
        func needsMark(at now: Moment) -> Bool {
            now.uptime < seen.uptime || now.uptime - seen.uptime >= 3_600_000
        }

        func marked(at now: Moment) -> Held {
            Held(id: id, package: package, age: age(at: now), seen: now)
        }
    }

    private struct Decision: Codable {
        var epoch: Int64
        /// The answer in force; `nil` once the server said there is none.
        var current: Held?
        /// The answer whose flow was last drawn here. It stands in while the package of the one
        /// in force cannot be downloaded.
        var shown: Held?
    }

    private struct Ledger: Codable {
        /// How many withdrawn packages are remembered, newest first. Far more than an app ever
        /// withdraws; one an answer held here names is never forgotten.
        static let maxWithdrawn = 1000

        var decisions: [String: Decision] = [:]
        var withdrawn: [String] = []

        mutating func withdraw(_ packages: [String]) -> Bool {
            let added = packages.filter { !withdrawn.contains($0) }
            guard !added.isEmpty else { return false }
            withdrawn = added + withdrawn
            if withdrawn.count > Self.maxWithdrawn {
                let held = Set(decisions.values.flatMap { [$0.current?.package, $0.shown?.package] })
                withdrawn = withdrawn.enumerated()
                    .filter { $0.offset < Self.maxWithdrawn || held.contains($0.element) }
                    .map(\.element)
            }
            return true
        }
    }

    /// The answer arrived after a newer one of the same location. It proves nothing false, so
    /// what the device holds stays in force.
    struct OutOfOrder: Error {}

    /// Independent of the package and response caches. A missing or damaged record can only be
    /// initialized by a live, nonce-bound answer, never by restored cache data. `read` throws
    /// while the record cannot be read yet, as before the device is first unlocked.
    struct Storage: Sendable {
        let id: String
        let read: @Sendable () throws -> Data?
        let write: @Sendable (Data) throws -> Void

        /// What the developer is told when the Keychain refuses the record. Flows need it to know
        /// which answer is newest, so none is shown without it.
        static func refusal(_ status: OSStatus) -> String {
            if status == errSecMissingEntitlement {
                return
                    "No flow can be shown: this app has no access to the Keychain (status \(status)) because the build is not signed. Sign it, also for the simulator, where \"Sign to Run Locally\" (CODE_SIGN_IDENTITY = \"-\") needs no team, and don't set CODE_SIGNING_ALLOWED to NO."
            }
            let reason = SecCopyErrorMessageString(status, nil).map { ": \($0)" } ?? ""
            return "No flow can be shown now: the Keychain refused the SDK (status \(status)\(reason))"
        }

        static func keychain(_ account: String, warn: @escaping @Sendable (String) -> Void) -> Self {
            @Sendable func refused(_ status: OSStatus) -> FlowError {
                warn(refusal(status))
                return .unavailable
            }
            @Sendable func query() -> [String: Any] {
                [kSecClass as String: kSecClassGenericPassword,
                 kSecAttrService as String: "com.voidhash.flow-delivery.v1",
                 kSecAttrAccount as String: account]
            }
            return Self(id: account, read: {
                var lookup = query()
                lookup[kSecReturnData as String] = true
                var item: CFTypeRef?
                let status = SecItemCopyMatching(lookup as CFDictionary, &item)
                if status == errSecItemNotFound || status == errSecDecode { return nil }
                guard status == errSecSuccess, let data = item as? Data else { throw refused(status) }
                return data
            }, write: { data in
                var entry = query()
                let changes = [kSecValueData as String: data]
                var status = SecItemUpdate(entry as CFDictionary, changes as CFDictionary)
                if status == errSecSuccess { return }
                if status == errSecDecode {
                    // A damaged record cannot be updated.
                    status = SecItemDelete(entry as CFDictionary)
                    if status == errSecSuccess { status = errSecItemNotFound }
                }
                entry[kSecAttrAccessible as String] = kSecAttrAccessibleAfterFirstUnlockThisDeviceOnly
                entry[kSecValueData as String] = data
                if status == errSecItemNotFound { status = SecItemAdd(entry as CFDictionary, nil) }
                guard status == errSecSuccess else { throw refused(status) }
            })
        }
    }

    private let credential: String
    private let storage: Storage
    private let installation: Installation?
    private static let lock = NSLock()
    // All clients sharing this credential see a superseding decision immediately.
    /// The packages known to be withdrawn, by ledger, for the flows that are open.
    nonisolated(unsafe) private static var withdrawn: [String: Set<String>] = [:]

    init(
        publishableKey: String, roots: [Root] = [], storage: Storage? = nil,
        installation: Installation? = nil, warn: @escaping @Sendable (String) -> Void = { _ in }
    ) {
        self.roots = roots
        self.installation = installation
        environment = publishableKey.hasPrefix("vh_pk_test_") ? "test" : "production"
        credential = roots.isEmpty ? "" : Self.hash(publishableKey)
        self.storage = storage ?? .keychain(credential, warn: warn)
    }

    private static func hash(_ text: String) -> String {
        FlowPackageStore.sha256(Data(text.utf8))
    }

    private static func message(_ fields: [String]) -> Data {
        Data(fields.map { "\($0.utf8.count):\($0)" }.joined().utf8)
    }

    private func scope(_ subject: String, _ location: String) -> String {
        FlowPackageStore.sha256(Self.message([subject, location]))
    }

    /// What a change of the ledger asks for: nothing, a record without which it is not in force,
    /// or one worth trying.
    private enum Change { case none, required, preferred }

    private func update(_ change: (inout Ledger) throws -> Change) throws {
        try Self.lock.withLock {
            // A damaged record says nothing, as a missing one: the next live answer writes it anew.
            var state =
                try storage.read().flatMap { try? JSONDecoder().decode(Ledger.self, from: $0) } ?? Ledger()
            let asked = Result { try change(&state) }
            // In force from here on, even when it cannot be stored.
            Self.withdrawn[storage.id, default: []].formUnion(state.withdrawn)
            switch try asked.get() {
            case .none: return
            case .required:
                try storage.write(JSONEncoder().encode(state))
            case .preferred:
                try? storage.write(JSONEncoder().encode(state))
            }
        }
    }

    // Interface revisions resolve independently but share the same signed decision.
    // Confirming a frame does not change which decision the request observed.
    struct Observation: Sendable {
        fileprivate let key: String
        fileprivate let epoch: Int64?
        fileprivate let id: String?
    }

    func observe(subject: String, location: String) throws -> Observation? {
        guard required else { return nil }
        let key = scope(subject, location)
        var decision: Decision?
        try update { ledger in
            decision = ledger.decisions[key]
            return .none
        }
        return Observation(key: key, epoch: decision?.epoch, id: decision?.current?.id)
    }

    /// An empty answer or failure may revoke only the decision it started with.
    func deny(_ before: Observation?) throws -> Bool {
        guard let before else { return !required }
        var current = false
        try update { ledger in
            let decision = ledger.decisions[before.key]
            current = decision?.epoch == before.epoch && decision?.current?.id == before.id
            guard current, decision?.current != nil || decision?.shown != nil else { return .none }
            ledger.decisions[before.key]?.current = nil
            ledger.decisions[before.key]?.shown = nil
            return .required
        }
        return current
    }

    /// The installation a signed flow is delivered to, as the resolve request reports it: the
    /// SDK and app headers that the release and assignment signatures cover besides the engine.
    struct Installation: Sendable, Equatable {
        let platform, flavor, sdk, sdkVersion, bundleId: String
        let storefront: String?
    }

    private struct Requirements: Decodable {
        struct Native: Decodable {
            /// The interface a provided native must implement; only its version is compared.
            struct Contract: Decodable {
                let version: String
            }
            let id: String
            let minRuntime: Int
            let module, fallback: Bool
            let contract: Contract?
        }
        let family: String
        let packageFlags, guestAbi, drawList: Int
        let features: [String]
        let natives: [Native]
        let platforms: [String]?
        /// Whether the requirements name a downloaded runtime, which no signed flow may.
        let namesRuntime: Bool

        private enum CodingKeys: String, CodingKey {
            case family, packageFlags, guestAbi, drawList, features, natives, platforms, runtime
        }

        init(from decoder: any Decoder) throws {
            let container = try decoder.container(keyedBy: CodingKeys.self)
            family = try container.decode(String.self, forKey: .family)
            packageFlags = try container.decode(Int.self, forKey: .packageFlags)
            guestAbi = try container.decode(Int.self, forKey: .guestAbi)
            drawList = try container.decode(Int.self, forKey: .drawList)
            features = try container.decode([String].self, forKey: .features)
            natives = try container.decode([Native].self, forKey: .natives)
            platforms = try container.decodeIfPresent([String].self, forKey: .platforms)
            namesRuntime = container.contains(.runtime)
        }
    }

    /// The flow package an answer names, if any. With no signing roots an engine that runs
    /// signed flows is never shown an unsigned one, and no engine is shown an unsigned package of
    /// format 19 or later, so roots that are absent never let an unsigned flow through.
    static func unsignedAllowed(_ answer: SdkResolvedFlow, _ engine: FlowEngineCapabilities?)
        -> Bool
    {
        guard let pkg = answer.showing.flowRelease?.flowPackage else { return true }
        return pkg.abiVersion < FlowEngineCapabilities.deliveredPackageAbi && engine?.runsSignedFlows != true
    }

    /// Whether `element` may stand in a journal scope: not blank by Unicode's White_Space
    /// property, and at most 1024 bytes of UTF-8, as the runtime requires.
    static func isJournalScopeElement(_ element: String) -> Bool {
        element.utf8.count <= 1024 && !element.unicodeScalars.allSatisfy(\.properties.isWhitespace)
    }

    /// A nonce is present only for a live resolve. Cache reads must match the durable decision.
    ///
    /// `generation` is the subject generation the request reported; an answer for any other
    /// generation is refused. `shown` asks for the answer whose flow was last drawn here rather
    /// than the one in force.
    func verify(
        _ answer: SdkResolvedFlow, subject: String, location: String, revision: Int,
        engine: FlowEngineCapabilities?, now: Moment, nonce: String? = nil, stale: Bool = false,
        generation: String? = nil, shown: Bool = false
    ) throws -> Permit {
        guard required else {
            guard Self.unsignedAllowed(answer, engine) else { throw FlowError.unavailable }
            return Permit(stale: stale, journalScope: nil, allowed: { true }, confirm: { true })
        }
        let showing = answer.showing
        guard let proof = answer.proof, let engine, engine.runsSignedFlows, let installation,
            installation.platform == "ios", installation.flavor == "native",
            !installation.bundleId.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty,
            let generation, !generation.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty,
            !proof.nonce.isEmpty, nonce == nil || nonce == proof.nonce,
            proof.environment == environment,
            let root = roots.first(where: { $0.keyId == proof.keyId }),
            proof.epoch > 0, proof.epoch <= 9_007_199_254_740_991,
            proof.issuedAt >= 0, proof.issuedAt >= root.validFrom,
            proof.expiresAt <= root.validUntil, proof.expiresAt > proof.issuedAt,
            proof.expiresAt - proof.issuedAt <= 604_800_000,
            proof.experimentId.isEmpty == proof.arm.isEmpty,
            answer.location.slug.utf8.elementsEqual(location.utf8), let interface = answer.location.interfaceRevision,
            let build = showing.flowRelease, build.releaseId == showing.flowReleaseId,
            let version = Int(exactly: build.version), let paywall = showing.flowId,
            showing.flow.map({ $0.id == paywall }) ?? true,
            let pkg = build.flowPackage, let kind = pkg.kind, let ends = pkg.shouldEndFlowOnPurchase,
            pkg.abiVersion == FlowEngineCapabilities.deliveredPackageAbi, pkg.runtime == nil,
            let requirements = try? JSONDecoder().decode(Requirements.self, from: Data(proof.requirements.utf8)),
            Self.satisfies(requirements, engine: engine, installation: installation)
        else { throw FlowError.unavailable }

        let tenant = [proof.keyId, proof.organizationId, proof.projectId, proof.environment, credential]
        let headers = engine.headers
        let reported = [
            installation.platform, installation.flavor, installation.sdk, installation.sdkVersion,
            installation.bundleId, installation.storefront ?? "",
            headers[FlowEngineCapabilities.familyHeader] ?? "",
            headers[FlowEngineCapabilities.featuresHeader] ?? "",
            headers[FlowEngineCapabilities.packageAbiHeader] ?? "",
            headers[FlowEngineCapabilities.packageFlagsHeader] ?? "",
            headers[FlowEngineCapabilities.guestAbiHeader] ?? "",
            headers[FlowEngineCapabilities.drawListHeader] ?? "",
            headers[FlowEngineCapabilities.nativeComponentsHeader] ?? "",
            headers[FlowEngineCapabilities.runtimeBridgeHeader] ?? "",
        ]
        var release = ["vh.flow.release.2"] + tenant + reported
        release += [paywall, build.releaseId, String(version), pkg.sha256, String(pkg.abiVersion),
                    proof.requirements, pkg.url, kind, String(ends), String(pkg.productIds.count)]
        release += pkg.productIds
        release += [(pkg.screensWithoutExit ?? []).map(String.init).joined(separator: ","),
                    build.publishedAt ?? ""]
        var lease = ["vh.flow.assignment.2"] + tenant
        lease += [proof.release, answer.location.id, location, String(interface), showing.id, showing.type,
                  showing.startedAt, showing.exposureToken?.value ?? "", proof.experimentId, proof.arm,
                  Self.hash(subject), generation]
        lease += reported
        lease += [String(revision), proof.nonce, String(proof.issuedAt), String(proof.expiresAt), String(proof.epoch)]
        lease += answer.withdrawnPackages ?? []
        let assignment = Self.message(lease)
        guard Self.valid(root.release, proof.release, Self.message(release)),
              Self.valid(root.assignment, proof.assignment, assignment)
        else { throw FlowError.unavailable }
        // Organization, project, environment, subject generation and the signed flow: the scope
        // of the presentation's durable choice journal. The release stays out of it, so deploying
        // the flow again keeps what a person was given. The campaign comes from the package.
        // The runtime opens no journal for a scope with a blank element or one over 1024 bytes,
        // so such a delivery is refused here rather than admitted without one.
        let journalScope = [proof.organizationId, proof.projectId, proof.environment, generation, paywall]
        guard journalScope.allSatisfy(Self.isJournalScopeElement) else { throw FlowError.unavailable }
        let encoder = JSONEncoder()
        encoder.outputFormatting = .withoutEscapingSlashes
        let journal = try String(decoding: encoder.encode(journalScope), as: UTF8.self)

        let key = scope(subject, location)
        let id = FlowPackageStore.sha256(assignment)
        let lifetime = Double(proof.expiresAt - proof.issuedAt)
        var stale = stale
        var refusal: (any Error)?
        try update { state in
            var decision = state.decisions[key] ?? Decision(epoch: 0)
            if nonce != nil {
                // The server proved this answer, so what it withdraws is withdrawn in any order.
                let withdrew = state.withdraw(answer.withdrawnPackages ?? [])
                if proof.epoch > decision.epoch {
                    decision.epoch = proof.epoch
                    decision.current = Held(id: id, package: pkg.sha256, age: 0, seen: now)
                    state.decisions[key] = decision
                    return .required
                }
                if proof.epoch != decision.epoch || decision.current?.id != id { refusal = OutOfOrder() }
                return withdrew ? .required : .none
            }
            guard let held = shown ? decision.shown : decision.current, held.id == id,
                shown || decision.epoch == proof.epoch, held.age(at: now) < lifetime
            else { throw FlowError.unavailable }
            stale = stale || held.isStale(at: now)
            guard held.needsMark(at: now) else { return .none }
            if decision.current?.id == id { decision.current = held.marked(at: now) }
            if decision.shown?.id == id { decision.shown = decision.shown?.marked(at: now) }
            state.decisions[key] = decision
            return .preferred
        }
        if let refusal { throw refusal }

        let allowed: @Sendable () -> Bool = { [id = storage.id] in
            Self.lock.withLock { Self.withdrawn[id]?.contains(pkg.sha256) != true }
        }
        guard allowed() else { throw FlowError.unavailable }
        return Permit(stale: stale, journalScope: journal, allowed: allowed, confirm: { [self] in
            do {
                try update { state in
                    guard var decision = state.decisions[key], !state.withdrawn.contains(pkg.sha256)
                    else { throw FlowError.unavailable }
                    if decision.shown?.id == id { return .none }
                    guard let current = decision.current, current.id == id else { throw FlowError.unavailable }
                    decision.shown = current
                    state.decisions[key] = decision
                    return .required
                }
                return true
            } catch { return false }
        })
    }

    /// What one preview poll sent, which its answer's lease must be for.
    struct PreviewRequest: Sendable {
        let code, token, distinctId, nonce: String
    }

    /// Whether this device may show the build `answer` delivers, and until when, on the clock
    /// `now` was read from. The lease answers this poll, so its time runs from here: neither
    /// clock is compared with the server's. Without a key there is nothing to check it with, and no
    /// end. With one, a build without a valid lease is refused.
    func verifyPreview(_ build: FlowPreviewBuild, for request: PreviewRequest, now: Double) throws -> Int64 {
        guard required else { return .max }
        let pkg = build.flowPackage
        guard let lease = build.lease, let installation,
            !request.nonce.isEmpty, lease.nonce == request.nonce, lease.environment == environment,
            let root = roots.first(where: { $0.keyId == lease.keyId }),
            lease.issuedAt >= 0, lease.issuedAt >= root.validFrom,
            lease.expiresAt <= root.validUntil, lease.expiresAt > lease.issuedAt,
            pkg.runtime == nil, let ends = pkg.shouldEndFlowOnPurchase
        else { throw FlowError.unavailable }
        var fields = [
            "vh.flow.preview.1", lease.keyId, lease.organizationId, lease.projectId, lease.environment, credential,
            installation.platform, installation.flavor, installation.sdk, installation.sdkVersion,
            installation.bundleId, installation.storefront ?? "",
            request.code, Self.hash(request.token), Self.hash(request.distinctId),
            build.id, String(build.number),
            pkg.sha256, String(pkg.abiVersion), pkg.url, String(ends), String(pkg.productIds.count),
        ]
        fields += pkg.productIds
        fields += [lease.nonce, String(lease.issuedAt), String(lease.expiresAt)]
        guard Self.valid(root.assignment, lease.signature, Self.message(fields)) else { throw FlowError.unavailable }
        return Int64(now) + lease.expiresAt - lease.issuedAt
    }

    /// The signed requirements against the engine and installation the answer is for: the
    /// delivered family and flags, a code component ABI and drawing list the engine provides,
    /// only reported features and exact native contracts. Neither the store nor the products of a
    /// flow decide whether it is shown.
    private static func satisfies(
        _ requirements: Requirements, engine: FlowEngineCapabilities, installation: Installation
    ) -> Bool {
        let features = requirements.features
        // The drawing list a release needs follows from its features, as the server derives it.
        let impliedDrawList = features.contains("as-draw-2") ? 3 : features.contains("as-draw-1") ? 2 : 0
        guard requirements.family == FlowEngineCapabilities.deliveredFamily,
            requirements.packageFlags == FlowEngineCapabilities.deliveredPackageFlags,
            !requirements.namesRuntime,
            requirements.guestAbi == 0 || (requirements.guestAbi == 5 && engine.guestAbiVersion == 5),
            requirements.drawList == impliedDrawList, let drawList = engine.drawList,
            requirements.drawList <= drawList,
            Set(features).count == features.count,
            features.contains("closed-logic"),
            features.allSatisfy({ feature in
                engine.features.contains(feature)
                    || (feature == "closed-accessibility-1" && engine.features.contains("closed-accessibility-2"))
            }),
            requirements.platforms.map({ platforms in
                platforms.contains(installation.platform)
                    && platforms.allSatisfy(["ios", "android", "web"].contains)
            }) ?? true
        else { return false }
        let provided = Dictionary(
            engine.nativeComponents.compactMap { entry -> (String, String)? in
                guard let at = entry.lastIndex(of: "@") else { return nil }
                return (String(entry[..<at]), String(entry[entry.index(after: at)...]))
            }, uniquingKeysWith: { first, _ in first })
        // Each native is provided on a runtime at least its minimum (under its contract's
        // version, when it names one), or embedded as a module, or has a fallback.
        for native in requirements.natives {
            let providedHere = provided[native.id].map { version in
                engine.guestAbiVersion >= native.minRuntime
                    && native.contract.map { $0.version == version } ?? true
            } ?? false
            guard providedHere || native.module || native.fallback else { return false }
        }
        return true
    }

    private static func valid(_ key: Data, _ signature: String, _ data: Data) -> Bool {
        guard let raw = Data(base64Encoded: signature),
              let signed = try? P256.Signing.ECDSASignature(rawRepresentation: raw),
              let publicKey = try? P256.Signing.PublicKey(derRepresentation: key)
        else { return false }
        return publicKey.isValidSignature(signed, for: data)
    }
}
