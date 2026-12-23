import Foundation
import VoidhashCore

/// Finds the App Group and which side of it this process is on; tests stand in for both.
struct AppGroupAccess: Sendable {
    /// The group's container; `nil` when the process lacks the entitlement.
    var container: @Sendable (_ appGroup: String) -> URL? = { appGroup in
        #if os(macOS)
            // macOS answers with a path whether or not the app may use it.
            return nil
        #else
            return FileManager.default.containerURL(
                forSecurityApplicationGroupIdentifier: appGroup)
        #endif
    }
    var isExtension = Bundle.main.bundlePath.hasSuffix(".appex")
    /// Bundle id of the app, which an extension's own bundle sits two folders inside.
    var appId: String? = {
        guard Bundle.main.bundlePath.hasSuffix(".appex") else { return Bundle.main.bundleIdentifier }
        let app = Bundle.main.bundleURL.deletingLastPathComponent().deletingLastPathComponent()
        return Bundle(url: app)?.bundleIdentifier
    }()
}

/// What a client does differently because its app and extensions share an App Group.
///
/// The app owns the person: it reads and writes its own storage as it does without a group and
/// publishes a copy. An extension follows that copy, and leaves signing in, consent, groups, the
/// store and install attribution to the app.
struct AppGroupMembership: Sendable {
    /// What extensions see of the app's storage.
    static let shared = SharedCacheKeys(
        appOwned: [
            IdentityStore.cacheKey, IdentityStore.groupsCacheKey, AnalyticsConsentState.cacheKey,
            AnalyticsConsentState.impliedCacheKey, AdAttributionConsentState.cacheKey,
        ],
        prefixes: ["person:", "person-none:", "flags:"])

    let isExtension: Bool
    /// Events of processes that share the group; `nil` without access to it.
    let handover: HandoverRecordStore?
    let availability: SharedStateAvailability
    private let file: SharedStateFile?
    /// What the app shares with its Notification Service Extension; `nil` in an extension.
    let pushFiles: PushExtensionFiles?

    /// `nil` for a client that was given no App Group. Without access to the group the app goes on
    /// by itself, and an extension answers nothing rather than as somebody new.
    init?(
        publishableKey: String, options: VoidhashOptions, namespace: String,
        access: AppGroupAccess,
        diagnostics: DiagnosticEmitter
    ) {
        guard options.enabled, let appGroup = options.appGroup else { return nil }
        isExtension = access.isExtension
        guard let container = access.container(appGroup), let appId = access.appId else {
            diagnostics.emit(
                .cache, code: "APP_GROUP_UNAVAILABLE", operation: "appGroup.open",
                message:
                    "\(appGroup) can't be opened, so \(access.isExtension ? "this extension has no person" : "extensions don't share this person"). Add it to the App Groups capability of the app and of the extension"
            )
            file = nil
            handover = nil
            pushFiles = nil
            availability = SharedStateAvailability(file: nil, diagnostics: diagnostics)
            return
        }
        let directory = AppGroupDirectory(container: container, namespace: namespace, appId: appId)
        let file = SharedStateFile(directory: directory, diagnostics: diagnostics)
        self.file = file
        handover = HandoverRecordStore(directory: directory, diagnostics: diagnostics)
        availability = SharedStateAvailability(file: file, diagnostics: diagnostics)
        pushFiles =
            access.isExtension
            ? nil
            : PushExtensionFiles(
                container: container, appId: appId, publishableKey: publishableKey,
                baseUrl: options.baseUrl)
    }

    /// The cache a client works with, over the storage it has without a group.
    func cache(over own: any CacheAdapter) -> any CacheAdapter {
        guard let file else { return own }
        if isExtension {
            return FollowingCacheAdapter(own: own, file: file, shared: Self.shared)
        }
        guard let own = own as? any EnumerableCacheAdapter else { return own }
        return PublishingCacheAdapter(own: own, file: file, shared: Self.shared)
    }

    /// `options` without what an extension leaves to its app.
    static func extensionOptions(_ options: VoidhashOptions) -> VoidhashOptions {
        var options = options
        options.distinctId = nil
        options.automaticLifecycleEvents = false
        options.grantConsentOnIdentify = false
        options.installAttribution = false
        options.conversionValues = false
        options.collectAdvertisingId = false
        options.tcfConsent = false
        options.screenTracking.automatic = false
        options.preloadLocations = []
        return options
    }
}

/// Keeps an extension running while `work` does, for the few seconds the system grants it.
struct ExpiringActivityRunner: BackgroundTaskRunning {
    func run(_ name: String, _ work: @escaping @Sendable () async -> Void) async {
        let task = Task { await work() }
        #if os(iOS) || os(tvOS) || os(watchOS)
            let done = DispatchSemaphore(value: 0)
            // Holds a thread of the system's own until the work ends. Told that the time is up, it
            // returns at once: what is still queued is on disk.
            ProcessInfo.processInfo.performExpiringActivity(withReason: name) { expired in
                guard !expired else {
                    task.cancel()
                    done.signal()
                    return
                }
                done.wait()
            }
            await task.value
            done.signal()
        #else
            await task.value
        #endif
    }
}
