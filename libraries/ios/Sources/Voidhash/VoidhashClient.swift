import CryptoKit
import Foundation
import StoreKit
@_spi(VoidhashFlows) import VoidhashCore

#if canImport(UIKit)
    import UIKit
#endif

/// The Voidhash SDK client.
///
/// Created through ``Voidhash/configure(publishableKey:options:)``. Every method is `async`;
/// initialization (store connection, schema resolution, reconciliation of transactions observed
/// while the app was away) runs once and is awaited implicitly by the first call that needs it.
///
/// When the client was configured with `enabled: false` every method is inert: no requests are
/// made, no StoreKit observer, timer or lifecycle observer starts, nothing is written to storage,
/// `getProducts()` returns an empty list and `getCurrentPerson()` returns `nil`.
///
/// Persisted state is loaded only once the device has been unlocked since it booted. Until then
/// (an app launched in the background before the first unlock) reads return cold values without
/// waiting, and writes are held in memory and applied once the state has loaded.
public actor VoidhashClient {
    /// Injection seam for tests and for hosts that supply their own store.
    struct Dependencies: Sendable {
        var session: URLSession = NetworkPolicy.defaultSession
        var cacheAdapter: (any CacheAdapter)?
        var tcfDefaults: @Sendable () -> UserDefaults = { .standard }
        /// Adapter over the pre-namespace key layout, migrated across on first run. Defaults to
        /// the same `UserDefaults` the SDK has always written to; `nil` skips the migration.
        var legacyCacheAdapter: (any CacheAdapter)? = UserDefaultsCacheAdapter(
            keyPrefix: CacheMigration.legacyKeyPrefix)
        /// Durable backing for the analytics queue; defaults to a file in Application Support.
        var analyticsStore: (any RecordStore)?
        /// Durable backing for the transaction outbox.
        var outboxStore: (any RecordStore)?
        /// Durable backing for the identify and person-trait writes waiting for the backend.
        var personWritesStore: (any RecordStore)?
        /// Durable backing for the receipts the backend accepted.
        var acceptedReceiptsStore: (any RecordStore)?
        var clock: any VoidhashClock = SystemVoidhashClock()
        var connectivityMonitor: any ConnectivityMonitoring = DefaultConnectivityMonitor.current
        /// Longest an interactive read waits on an in-flight refresh before serving stale state.
        var freshnessBudgetMilliseconds: Double = NetworkPolicy.freshnessBudgetMilliseconds
        /// Suspends for the freshness budget. Separate from the analytics clock so tests can keep
        /// backoff deterministic while still exercising a real race.
        var budgetSleep: @Sendable (Double) async -> Void = { milliseconds in
            await NetworkPolicy.sleep(milliseconds: milliseconds)
        }
        /// Longest a call the app awaits waits on Voidhash, see
        /// ``NetworkPolicy/awaitedCallBudgetMilliseconds``.
        var awaitedCallBudgetMilliseconds: Double = NetworkPolicy.awaitedCallBudgetMilliseconds
        /// Random extra added to each circuit-breaker cooldown, see ``CircuitBreaker``.
        var breakerJitter: @Sendable () -> Double = { Double.random(in: 0..<0.25) }
        var engine: (any StoreKitEngineProtocol)?
        /// Where flow packages are cached for a storage namespace; `nil` keeps none on disk.
        var flowPackageDirectory: @Sendable (String) -> URL? = { namespace in
            FlowPackageStore.cachesDirectory(namespace: namespace)
        }
        /// Where the images flows show are kept for a storage namespace; `nil` keeps none.
        var flowImageDirectory: @Sendable (String) -> URL? = { namespace in
            FlowImageStore.cachesDirectory(namespace: namespace)
        }
        /// The flows the app bundles, read only when a presentation falls back to one.
        var bundledFlows: @Sendable () -> BundledFlows = { BundledFlows.main() }
        var device: SdkDeviceInfo = SdkDeviceInfo.current()
        var analyticsNow: @Sendable () -> Double = { Date().timeIntervalSince1970 * 1000 }
        var analyticsSleep: @Sendable (Double) async -> Void = { milliseconds in
            await NetworkPolicy.sleep(milliseconds: milliseconds)
        }
        var openExternalUrl: (@Sendable (String, _ written: Bool) async -> Void)?
        var startAutoFlush = true
        /// Whether the background refresh triggers run: the boot warm-up and the post-purchase
        /// grant refresh. Tests that assert on exact request sequences turn them off.
        var runBackgroundRefreshes = true
        var lifecycleObserver: any AppLifecycleObserving = VoidhashClient.defaultLifecycleObserver
        var crashDiagnostics: any CrashDiagnosticObserving =
            VoidhashClient.defaultCrashDiagnostics
        /// The process that runs, by which a crash is told from one of this launch.
        var processId: @Sendable () -> Int32 = { ProcessInfo.processInfo.processIdentifier }
        /// The notification settings of the device; only ``live()`` reaches the system's.
        var pushDevice: any PushDevice = NoPushDevice()
        /// The app's reason for tracking. Tests set it, as Xcode's own test process names one.
        var trackingPurpose: @Sendable () -> String? = FlowPermissions.appTrackingPurpose
        /// Where notifications the system reports wait for the client; the shared one in an app.
        var pushInbox = PushInbox()
        var backgroundTaskRunner: any BackgroundTaskRunning =
            VoidhashClient.defaultBackgroundTaskRunner
        /// Whether this process has reported `$app_opened`, whichever client did. Shared by every
        /// client in the process, so a client configured again does not report a second one.
        var appOpenedInProcess: AtomicBool = VoidhashClient.appOpenedInProcess
        /// Whether persisted state can be read yet; tests simulate a launch before first unlock.
        var protectedData: any ProtectedDataAvailability = SystemProtectedDataAvailability()
        /// Where ``VoidhashOptions/appGroup`` leads, and whether this process is the app.
        var appGroup = AppGroupAccess()
        /// Shutdown of the client this one replaces. Persisted state, which the two share, is
        /// read only once it has handed everything over.
        var predecessorShutdown: Task<Void, Never>?
        /// Set by ``VoidhashClient/makeEmbedded(publishableKey:options:)``: no identity, no
        /// initialization, and nothing persisted.
        var embedded = false
        /// Set by ``Voidhash/configure(publishableKey:options:)``, which starts the client itself
        /// on a task of its own that a first call can overtake.
        var startsWhenConfigured = false
        /// Whether the client takes the storage of its publishable key and API origin over from
        /// the live client holding it, retiring that one. `nil` decides by whether any of the
        /// storage is the shared default, which two clients must never hold at once.
        var claimsNamespaceStorage: Bool?
        /// What a host SDK adds, see ``VoidhashHostOptions``; `nil` for an app's own client.
        var host: VoidhashHostOptions?
        /// Fetches the Apple Ads attribution token, blocking its thread. `nil` means the client
        /// never reads install attribution: nothing but ``live()`` reaches Apple on its own.
        var adServicesToken: (@Sendable () throws -> String)?
        /// Whether the app was updated since it was installed. Asked once per install, on the
        /// first launch that contains Voidhash.
        var appWasUpdated: @Sendable () -> Bool = { false }
        /// Runs once Apple's answer is decoded, before it is recorded, so a test can withdraw
        /// consent at exactly that point.
        var installAttributionAnswered: (@Sendable () async -> Void)?
        /// Whether the client listens to App Store messages and purchase intents, which only a
        /// real app receives.
        var observesAppStoreEvents = false
        /// The id that stays on the device when the app is reinstalled, see ``ReferralDevice``.
        var referralDeviceId: @Sendable () -> String? = { nil }
        /// The renderer used when ``VoidhashOptions/flowRenderer`` names none. A real app finds
        /// the one it linked; tests link a stand-in provider, so they find none unless they ask.
        var linkedFlowRenderer: @Sendable () -> (any FlowRenderer)? = { nil }
        /// The keys signed flows are verified with. A real app has those built into the SDK; tests
        /// provide their own.
        var flowDeliveryRoots: [FlowDeliveryTrust.Root] = []
        /// Where signed flow decisions are kept; `nil` for the Keychain.
        var flowDeliveryStorage: FlowDeliveryTrust.Storage?

        /// The dependencies of a client in a real app.
        static func live() -> Dependencies {
            var dependencies = Dependencies()
            dependencies.adServicesToken = InstallMeasurement.systemTokenFetch
            dependencies.appWasUpdated = InstallMeasurement.systemAppWasUpdated
            dependencies.linkedFlowRenderer = { FlowRendererDiscovery.linkedRenderer() }
            dependencies.observesAppStoreEvents = true
            #if DEBUG
                dependencies.flowDeliveryRoots = FlowDeliveryTrust.roots(isDebugConfiguration: true)
            #else
                dependencies.flowDeliveryRoots = FlowDeliveryTrust.roots(isDebugConfiguration: false)
            #endif
            dependencies.pushInbox = .shared
            dependencies.referralDeviceId = ReferralDevice.id
            #if os(iOS)
                if ExtensionSafeApplication.hasNotificationCenter {
                    dependencies.pushDevice = SystemPushDevice()
                }
            #endif
            return dependencies
        }

        /// The dependencies without what an extension leaves to its app, see
        /// ``AppGroupMembership``.
        func followingApp() -> Dependencies {
            var dependencies = self
            dependencies.legacyCacheAdapter = nil
            dependencies.adServicesToken = nil
            dependencies.observesAppStoreEvents = false
            dependencies.crashDiagnostics = NoopCrashDiagnosticObserver()
            dependencies.backgroundTaskRunner = ExpiringActivityRunner()
            return dependencies
        }
    }

    /// Which client holds each storage namespace.
    static let storageOwners = StorageOwners()

    /// Whether the process has reported `$app_opened`; see ``Dependencies/appOpenedInProcess``.
    static let appOpenedInProcess = AtomicBool(false)

    private static let personCacheTtlMilliseconds: Double = 1000 * 60 * 60 * 24 * 2
    private static let flagsCacheStaleTimeMilliseconds: Double = 1000 * 60 * 5
    private static let paywallCacheTtlMilliseconds: Double = 1000 * 60 * 60 * 24 * 7
    /// How long a location's answer of a flow counts as fresh: a release withdrawn or a location
    /// switched off reaches an online device within this window, at its next presentation or
    /// foreground.
    private static let paywallCacheStaleTimeMilliseconds: Double = 1000 * 60 * 5
    /// How long a location's answer of "nothing here" counts as fresh: a paywall published at
    /// the location, or a build the app can draw deployed to it, reaches an online device within
    /// this window, at its next presentation or foreground. Shorter than a flow's, since an app
    /// that got nothing shows its own screen until then; no shorter than the foreground refresh's
    /// interval, so an app presenting the location over and over asks at most once a minute.
    private static let emptyPaywallCacheStaleTimeMilliseconds: Double = 1000 * 60
    /// Debounce between foreground-triggered refreshes.
    private static let foregroundRefreshDebounceMilliseconds: Double = 60_000
    /// Locations remembered for preload on the next launch.
    static let maxKnownLocations = 20
    /// Cache key of the locations this device has resolved before.
    static let knownLocationsCacheKey = "paywall:placements"

    private static func normalizeKnownLocations(_ locations: [String]) -> [String] {
        var normalized: [String] = []
        for location in locations where !location.isEmpty {
            normalized.removeAll { $0 == location }
            normalized.append(location)
        }
        return Array(normalized.suffix(maxKnownLocations))
    }

    /// Cache key of the `{appBuild, appVersion}` pair seen on the previous launch.
    ///
    /// The `voidhash:` in the key is historical — it was the whole namespace before keys were
    /// scoped per publishable key and origin — and is kept so the one-time migration in
    /// ``CacheMigration`` can carry the entry across without a device re-reporting
    /// `$app_installed`.
    static let lastSeenAppReleaseCacheKey = "voidhash:analytics:last-seen-app-release"

    /// Cache key of the time up to which crash reports were handled, in epoch milliseconds: the
    /// newest report sent, or the moment analytics consent was last granted.
    static let lastReportedCrashCacheKey = "voidhash:analytics:last-reported-crash"

    /// Cache key of the ``CrashTimeline``.
    static let crashTimelineCacheKey = "voidhash:analytics:crash-timeline"

    struct AppReleaseInfo: Codable, Sendable, Equatable {
        let appBuild: String
        let appVersion: String
    }

    private struct CachedPaywallState: Sendable {
        let value: SdkResolvedFlow?
        let isStale: Bool
        let isExpired: Bool
    }

    /// The backend's answer to a person read: its snapshot, or `nil` when it has no person for
    /// the identity.
    private struct PersonRefresh: Sendable {
        let person: SdkPerson?
    }
    private static let personCacheStaleTimeMilliseconds: Double = 1000 * 60 * 5

    /// Read planes whose refreshes back off independently after a failure.
    private enum RefreshPlane: Hashable {
        case person
        case flags
        case paywall
        case schema
    }

    /// Refresh backoff of one ``RefreshPlane``, on the clock's monotonic reading.
    private struct RefreshBackoff {
        let attempts: Int
        let retryAt: Double
        /// Whether the server asked for the wait through `Retry-After`, which even a forced read
        /// honours.
        let requestedByServer: Bool
    }

    let options: VoidhashOptions
    private let dependencies: Dependencies
    /// Storage namespace of the publishable key and API origin, which a replacing client over
    /// the same queue files shares.
    private nonisolated let namespace: String
    /// Whether the UIKit swizzle reports screens to this client: enabled with automatic tracking.
    nonisolated let tracksScreensAutomatically: Bool
    /// ``ScreenTrackingOptions/isAppScreenClass``, read by the UIKit swizzle on the main thread.
    nonisolated let isAppScreenClass: (@Sendable (AnyClass) -> Bool)?
    private let warn: VoidhashWarningHandler
    /// Whether any flow can be shown: only through a configured native renderer. Resolving,
    /// remembering and warming locations all follow it, so no location costs a request while
    /// nothing can show it.
    private var paywallsEnabled: Bool {
        return options.flowRenderer != nil || dependencies.host?.resolvesFlows == true
    }
    private let readOnlyFlag: AtomicBool
    /// The end user's analytics consent, read synchronously by the header builder and the
    /// analytics queue.
    private let analyticsConsentState: AnalyticsConsentState
    private let adAttributionConsentState: AdAttributionConsentState
    private let adConsentState: AdConsentState
    private let tcfObservation: Task<Void, Never>?
    private let measurement: Measurement
    private let redemptionLinks: Redemptions
    private let pushRegistration: PushRegistration
    nonisolated let pushHandling: PushHandling
    private let pushTopics: PushTopics
    private let pushDeliveries: PushDeliveries
    private let inboxMessages: InboxMessages
    private let conversions: ConversionValues
    private let conversionEvents = SerialTaskQueue()
    private var pushStart: Task<Void, Never>?
    private var deviceRefresh: Task<Void, Never>?
    /// Whether `ANALYTICS_CONSENT_DENIED` was reported since consent was last granted.
    private let reportedConsentSkip = AtomicBool(false)
    /// Set when a launch without analytics consent skipped the install and update check, which
    /// then runs once consent is granted.
    private var appReleaseCheckDeferred = false
    /// Development mode: purchases run against a mock store and are recorded under the
    /// development environment. Only ever true in debug builds.
    private let isDevelopmentMode: Bool
    private let cacheManager: CacheManager
    private let cacheAdapter: any CacheAdapter
    /// What the client shares through ``VoidhashOptions/appGroup``; `nil` without one.
    private let appGroup: AppGroupMembership?
    /// Whether the client runs in an extension and follows its app; see ``AppGroupMembership``.
    private nonisolated var followsApp: Bool { appGroup?.isExtension == true }
    private let identityStore: IdentityStore
    private let apiClient: VoidhashApiClient
    private let identityTokens: IdentityTokens?
    private let engine: any StoreKitEngineProtocol
    private let schemaManager: SchemaManager
    private let headerFactory: SdkHeaderFactory
    private let flowTrust: FlowDeliveryTrust
    private let flowSubject = FlowSubjectGeneration()
    let sessionManager: AnalyticsSessionManager
    let analytics: AnalyticsClient

    private var orchestratorStorage: PurchaseOrchestrator?
    private var flowCoordinatorStorage: FlowCoordinator?
    private var flowImageStore: FlowImageStore?
    #if os(iOS)
        private let previewDevice = FlowPreviewDevice()
    #endif
    private var flowPackageStoreStorage: FlowPackageStore?
    private var flowDownloadSessionStorage: URLSession?
    private var initializationTask: Task<RuntimeSchema, any Error>?
    /// What initialization writes to persisted state on its way up: collected analytics dropped
    /// without consent, the startup events and the release they record. Retirement waits for it
    /// rather than for all of ``initializationTask``, which also waits on the main thread.
    private var startupWrites: Task<Void, Never>?
    private var storeConnectionTask: Task<Void, any Error>?
    private var storeConnected = false
    /// Resolves once the client knows whether it can read persisted state now: after the
    /// predecessor handed it over, whether protected data was available.
    private let protectedDataProbe: Task<Bool, Never>
    /// Loads persisted state, started in `init`: waits for protected data, runs the one-time move
    /// of the pre-namespace cache entries and loads the identity, so no call reads identity,
    /// session or queue state before then. Calls check ``loadIdentity()`` rather than awaiting
    /// it, since before the first unlock it waits for as long as the device stays locked.
    private let identityInitializationTask: Task<Void, Never>
    private let launchWithdrawal: Task<Void, Never>
    /// Set once ``identityInitializationTask`` has loaded the persisted identity.
    private let stateLoaded: AtomicBool
    /// A write made while protected data was unavailable.
    private struct HeldWrite {
        /// An analytics capture, which the cap on held captures may drop. Identity changes,
        /// traits, consent and receipts are always kept.
        let isCapture: Bool
        let apply: @Sendable (VoidhashClient) async -> Void
    }

    /// Captures held while protected data is unavailable; past this the oldest is dropped, as
    /// for events taken before the client started.
    static let maxHeldCaptures = HostIntake.maxHeldBeforeStart

    /// Writes made while protected data was unavailable, applied in order once state has loaded.
    private var heldWrites: [HeldWrite] = []
    private var heldCaptureCount = 0
    private var droppedHeldCaptures = 0
    /// Applies ``heldWrites`` once state has loaded; `nil` while nothing is held.
    private var heldWritesReplay: Task<Void, Never>?
    /// An event that happened while analytics consent was pending, see
    /// ``VoidhashOptions/analyticsWhilePending``.
    private struct PendingEvent {
        let name: String
        let properties: [String: JSONValue]
        let capturedAt: Double
        let joinsSession: Bool
        let fromHost: Bool
    }

    /// Events held while analytics consent is pending; past this the oldest is dropped.
    static let maxPendingEvents = 100

    /// Events held, in memory only, until consent is granted, which records them, or denied,
    /// which discards them.
    private var pendingEvents: [PendingEvent] = []
    private var droppedPendingEvents = 0
    /// Records the held events after a grant; captures made meanwhile wait for it, so they land
    /// behind the events that happened before them.
    private var pendingEventsReplay: Task<Void, Never>?
    private let identityChanges = SerialTaskQueue()
    /// The last identify the backend confirmed in this process.
    private var lastIdentifiedId: String?
    /// Set by ``shutdown()``: the client was retired and does no more work of its own.
    private let retirement: AtomicBool
    private var shutdownTask: Task<Void, Never>?
    /// What a disabled or retired client, or one waiting for protected data, reports as its
    /// distinct id and session id. Never persisted.
    private let inertDistinctId =
        IdentityStore.anonymousDistinctIdPrefix + UUID().uuidString.lowercased()
    private var hasStarted: Bool
    private var didWarnNeverStarted = false
    private var currentSchema: RuntimeSchema?
    private var lifecycleTracker = LifecycleTracker()
    private var lifecycleSubscription: (any AppLifecycleSubscription)?
    private var crashSubscription: (any CrashDiagnosticSubscription)?
    private let lifecycleQueue = SerialTaskQueue()
    private let errorLimiter = ErrorLimiter()
    /// The stored ``CrashTimeline`` once it is read.
    private var crashTimeline: CrashTimeline?
    private var screenTracker: ScreenTracker
    private var manualScreenCounter = 0

    private let clock: any VoidhashClock
    /// When Voidhash last changed the ad credited to this install, in epoch milliseconds; `0`
    /// when it has not since the launch.
    private var targetingChangedAt: Double = 0
    private let diagnostics: DiagnosticEmitter
    /// Delivers events to a host SDK, see ``VoidhashHostOptions/events``.
    private let hostEvents: HostEventSink
    /// The identity and the synchronous capture intake, readable without the actor.
    private let intake = HostIntake()
    /// Whether the schema was given by the host and is never fetched.
    private let schemaIsFixed: Bool
    private let breaker: CircuitBreaker
    private let gate: OutboundGate
    private let outbox: TransactionOutbox
    /// Breaker key of receipt delivery: an outage of the reads or of ingest must not hold up
    /// purchases, nor refused receipts the reads.
    private let transactionsBreakerHost: String
    /// How long a simulated purchase still waiting for Voidhash waits before the receipt timer
    /// sends it again.
    static let developmentRetryMilliseconds: Double = 5_000
    /// Receipts the backend accepted, which scans and host reports do not send again.
    private let acceptedReceipts: AcceptedReceiptLedger
    /// Identify and person-trait writes waiting for the backend.
    private let personWrites: PersonWriteOutbox
    /// Per distinct id, bumped when a person write for it goes out and when its answer is in, and
    /// when the backend accepted a receipt that may have granted it something. A person read that
    /// finds it changed over its own request may predate the change, and leaves the cache to the
    /// write's answer or to the next read; a read started after the change does not join it.
    private var personWriteGenerations: [String: Int] = [:]
    /// Recovery timers, armed only while the app is in the foreground.
    private let scheduler: ForegroundScheduler
    private let personFlight = SingleFlight<PersonRefresh?>()
    private let flagsFlight = SingleFlight<[SdkFeatureFlagResult]>()
    private var flagExposures = FlagExposureLedger()
    /// What ``setFlagContext(_:)`` gave; read it with ``flagContext(for:)``.
    private var givenFlagContext: FlagContext?
    private var flagOverrides = FlagOverrides()
    private let allowsFlagOverrides: Bool
    private let paywallFlight = SingleFlight<SdkResolvedFlow?>()
    private var connectivitySubscription: (any ConnectivitySubscription)?
    /// The person refreshes following an accepted receipt, see ``scheduleGrantRefreshes(afterDelays:)``.
    private var grantRefreshes: Task<Void, Never>?
    /// This launch's read of install attribution, once it started. Withdrawing consent cancels and
    /// clears it, so it runs again once consent is granted. One that found no answer stays, and
    /// the next launch asks again.
    private var installAttributionTask: Task<Void, Never>?
    /// Last foreground refresh, for the once-a-minute debounce.
    private var lastForegroundRefreshAt: Double?
    /// Last connectivity-restored refresh. Its own window: a foreground that found the network
    /// down must not cost the flush that connectivity coming back a moment later triggers.
    private var lastConnectivityRefreshAt: Double?
    /// Planes whose last refresh failed. Until `retryAt` a stale read serves its cache instead of
    /// asking again, so throttling or an outage the breaker does not see (a `429`, a verdict)
    /// costs one request per backoff window rather than one per host read.
    private var refreshBackoff: [RefreshPlane: RefreshBackoff] = [:]
    /// How the last request for each paywall answer failed, by its cache key; cleared by an
    /// answer. A presentation falls back to the flow the app bundles only after a failure of the
    /// network.
    private var paywallFailures: [String: NetworkPolicy.FailureClass] = [:]
    /// Last connectivity report, so only an offline-to-online edge triggers a refresh.
    private var wasOnline: Bool?
    private var didSurfaceAuthFailure = false
    /// Flag key sets whose read an open circuit breaker turned away, refreshed once it admits a
    /// probe; see ``refreshWhenCircuitReopens(_:)``.
    private var flagKeySetsAwaitingCircuit: Set<[String]?> = []
    /// Whether a person read was turned away by an open circuit breaker.
    private var personAwaitsCircuit = false
    /// Identify requests in flight, see ``trackIdentifySend(_:)``.
    private var identifySends: [UUID: (alias: String?, target: String, task: Task<Void, Never>)] =
        [:]
    private var knownLocations: [String] = []
    /// The interface revision each location was last presented with in this process, which a
    /// background refresh of a location ``VoidhashOptions/flowRevisions`` does not name uses.
    private var presentedFlowRevisions: [String: Int] = [:]
    /// Set while ``purchase(_:options:)`` runs, which takes one purchase at a time.
    private var purchaseInFlight = false
    /// Waiting for the purchase in flight to end, see ``waitForPurchaseInFlight()``.
    private var purchaseEndWaiters: [CheckedContinuation<Void, Never>] = []
    /// The transactions ``purchase(_:options:)`` returned lately, at most 50.
    private var boughtHere: [String] = []
    /// The transactions ``transactionUpdates()`` reported this session, the latest 200.
    private var announcedTransactions: [String] = []
    /// Feeds ``personUpdates()``.
    private nonisolated let personBroadcaster = UpdateBroadcaster<SdkPerson?>(replaysLatest: true)
    /// Feeds ``transactionUpdates()``. Keeps a few for the first stream, so a purchase approved
    /// before the app listens still reaches it.
    private nonisolated let transactionBroadcaster = UpdateBroadcaster<VoidhashTransactionUpdate>(
        keepsWhileUnsubscribed: 10)
    /// The snapshot ``personUpdates()`` saw last; `nil` before the first.
    private var publishedPerson: SdkPerson??
    /// The identity ``personUpdates()`` and ``FeatureFlagOptions/onUpdate`` describe: set by the
    /// first publish after the identity loads and by every identity switch, as it publishes.
    private var publishedIdentity: String?
    /// Identity switches between their change of the identity and their announcement, during
    /// which nothing read for an identity is published; see ``mayPublish(for:)``.
    private var identitySwitchesInFlight = 0
    /// Feeds ``VoidhashAppStore/purchaseIntents()``.
    nonisolated let purchaseIntentBroadcaster = UpdateBroadcaster<VoidhashPurchaseIntent>(
        keepsWhileUnsubscribed: 10)
    /// The loops listening to App Store messages and purchase intents.
    private var appStoreEvents: [Task<Void, Never>] = []
    /// Flows being presented, which App Store messages wait for.
    private var flowsOnScreen = 0
    /// App Store messages waiting for the flows on screen to end, or for a scene in the
    /// foreground to show them on.
    private var heldMessages: [any DeferredAppStoreMessage] = []

    #if canImport(UIKit)
        private let presentationTarget = PresentationTargetBox()
    #endif

    /// Creates a client without starting it.
    ///
    /// Call ``start()`` or ``waitForInitialization()`` before using it: until then no StoreKit
    /// observer, flush loop or lifecycle observation runs.
    /// ``Voidhash/configure(publishableKey:options:)`` creates and starts the shared client and is
    /// what most apps want. Hosts that only need the embedded surface use
    /// ``makeEmbedded(publishableKey:options:)`` instead.
    ///
    /// One client at a time works over the state of a publishable key and API origin. Creating
    /// another one over the same pair, here or through `configure`, retires the client before it
    /// (see ``shutdown()``), whose writes then go to the new one.
    ///
    /// - Parameter publishableKey: Project publishable key from the dashboard. Without one, `nil`
    ///   or blank, the client is inert, as with ``VoidhashOptions/enabled`` off.
    public init(publishableKey: String?, options: VoidhashOptions = VoidhashOptions()) {
        self.init(publishableKey: publishableKey, options: options, dependencies: .live())
    }

    /// Creates a client for a host that embeds it as its backend transport and owns identity,
    /// caching and store observation itself.
    ///
    /// Nothing is persisted and nothing runs on its own: no identity is allocated, the cache and
    /// queues live in memory, and the client is never started, so no StoreKit observer, flush
    /// loop, lifecycle or connectivity observation begins. Use the embedded surface, which takes
    /// the distinct id on every call; ``fetchSchema(distinctId:)`` always asks the backend.
    public static func makeEmbedded(
        publishableKey: String, options: VoidhashOptions = VoidhashOptions()
    ) -> VoidhashClient {
        return makeEmbedded(
            publishableKey: publishableKey, options: options, dependencies: Dependencies())
    }

    /// ``makeEmbedded(publishableKey:options:)`` over injected transport and store doubles.
    static func makeEmbedded(
        publishableKey: String, options: VoidhashOptions, dependencies: Dependencies
    ) -> VoidhashClient {
        var dependencies = dependencies
        dependencies.embedded = true
        dependencies.cacheAdapter = InMemoryCacheAdapter()
        dependencies.legacyCacheAdapter = nil
        dependencies.analyticsStore = InMemoryRecordStore()
        dependencies.outboxStore = InMemoryRecordStore()
        dependencies.personWritesStore = InMemoryRecordStore()
        dependencies.acceptedReceiptsStore = InMemoryRecordStore()
        dependencies.startAutoFlush = false
        dependencies.runBackgroundRefreshes = false
        return VoidhashClient(
            publishableKey: publishableKey, options: options, dependencies: dependencies)
    }

    init(publishableKey: String?, options: VoidhashOptions, dependencies: Dependencies) {
        // A real key is used exactly as given; only its absence changes anything.
        let publishableKey = publishableKey ?? ""
        let joinsApp =
            options.appGroup != nil && dependencies.appGroup.isExtension && !dependencies.embedded
        let dependencies = joinsApp ? dependencies.followingApp() : dependencies
        let hasKey = !publishableKey.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty
        let options = { (options: VoidhashOptions) -> VoidhashOptions in
            var options = options
            options.enabled = options.enabled && hasKey
            options.flowRenderer = options.flowRenderer ?? dependencies.linkedFlowRenderer()
            return joinsApp ? AppGroupMembership.extensionOptions(options) : options
        }(options)
        self.options = options
        self.dependencies = dependencies
        tracksScreensAutomatically = options.enabled && options.screenTracking.automatic
        isAppScreenClass = options.screenTracking.isAppScreenClass
        hasStarted = dependencies.startsWhenConfigured
        screenTracker = ScreenTracker(options: options.screenTracking)
        let warn = options.onWarning ?? VoidhashWarnings.standard
        self.warn = warn
        readOnlyFlag = AtomicBool(options.readOnly)
        let analyticsConsentState = AnalyticsConsentState(options.analyticsConsent)
        self.analyticsConsentState = analyticsConsentState
        let adAttributionConsentState = AdAttributionConsentState(
            options.adAttributionConsent, analytics: analyticsConsentState)
        self.adAttributionConsentState = adAttributionConsentState
        // The app's own backend is trusted for flow downloads over https in every build,
        // whatever its address, as the flow URL policy says.
        FlowUrlPolicy.trustBackend(options.baseUrl)
        // Development mode is a debug-build-only affordance: the flag alone is never enough,
        // so it can never reach a production release.
        #if DEBUG
            let developmentMode = options.dev
            let isDebugConfiguration = true
            // Only a debug build downloads flows over http, from the device itself or the host
            // of an http base URL; every other flow download is https.
            FlowUrlPolicy.acceptLocalBaseUrl(options.baseUrl)
        #else
            let developmentMode = false
            let isDebugConfiguration = false
        #endif
        isDevelopmentMode = developmentMode
        allowsFlagOverrides = FlagOverrides.areAllowed(
            isDebugConfiguration: isDebugConfiguration, publishableKey: publishableKey)
        // The backend accepts development purchases only from requests marked as a debug build,
        // so the header follows the build configuration and development mode, not only the
        // logging option.
        let isDebugBuild = isDebugConfiguration || options.debug || developmentMode
        let hostEvents = HostEventSink(handler: dependencies.host?.events)
        self.hostEvents = hostEvents
        let onDiagnostic = options.onDiagnostic
        let forwardToHost: VoidhashDiagnosticHandler = { diagnostic in
            onDiagnostic?(diagnostic)
            hostEvents.emit(.diagnostic(diagnostic))
        }
        let diagnostics = DiagnosticEmitter(hostEvents.isActive ? forwardToHost : onDiagnostic)
        self.diagnostics = diagnostics
        schemaIsFixed = dependencies.host?.internalSchema != nil
        currentSchema = dependencies.host?.internalSchema
        clock = dependencies.clock
        let clientBox = WeakClientBox()
        // Whichever request finds the key rejected, the analytics queue, the outbox or a read, the
        // client is the one that schedules the probe.
        gate = OutboundGate(
            clock: dependencies.clock,
            onPause: { [clientBox] in
                guard let client = clientBox.get() else {
                    return
                }
                Task { await client.scheduleAuthProbe() }
            })
        breaker = CircuitBreaker(
            clock: dependencies.clock, diagnostics: diagnostics, jitter: dependencies.breakerJitter)
        scheduler = ForegroundScheduler(clock: dependencies.clock)
        let namespace = CacheNamespace.prefix(
            publishableKey: publishableKey, baseUrl: options.baseUrl)
        self.namespace = namespace
        let ownAdapter =
            dependencies.cacheAdapter
            ?? UserDefaultsCacheAdapter(
                publishableKey: publishableKey, baseUrl: options.baseUrl)
        let appGroup =
            dependencies.embedded
            ? nil
            : AppGroupMembership(
                publishableKey: publishableKey, options: options, namespace: namespace, access: dependencies.appGroup,
                diagnostics: diagnostics)
        self.appGroup = appGroup
        let adapter = appGroup?.cache(over: ownAdapter) ?? ownAdapter
        cacheAdapter = adapter
        cacheManager = CacheManager(
            adapter: adapter, now: dependencies.analyticsNow, diagnostics: diagnostics)
        identityStore = IdentityStore(cacheManager: cacheManager)
        let adConsentState = AdConsentState(cache: cacheManager)
        self.adConsentState = adConsentState
        let stateLoaded = AtomicBool(false)
        self.stateLoaded = stateLoaded
        let retirement = AtomicBool(false)
        self.retirement = retirement
        let protectedData: any ProtectedDataAvailability =
            joinsApp ? appGroup?.availability ?? dependencies.protectedData : dependencies.protectedData
        // A disabled client reads and writes nothing, and an embedded one keeps its state in
        // memory, so neither waits for protected data.
        let persistsState = options.enabled && !dependencies.embedded
        // Two live clients over one set of files would each hold their own copy of the queues,
        // send the same receipts and events twice, and rewrite the files without what the other
        // just wrote. A client created over files another one holds takes them over, as
        // reconfiguring does: the previous one is retired and hands everything over first.
        let claimsStorage =
            persistsState
            && (dependencies.claimsNamespaceStorage
                ?? (dependencies.cacheAdapter == nil || dependencies.analyticsStore == nil
                    || dependencies.outboxStore == nil || dependencies.personWritesStore == nil
                    || dependencies.acceptedReceiptsStore == nil))
        let replacedOwner =
            claimsStorage ? VoidhashClient.storageOwners.claim(namespace, for: clientBox) : nil
        let configuredPredecessor = dependencies.predecessorShutdown
        let predecessorShutdown =
            replacedOwner.map { replaced in
                Task {
                    await configuredPredecessor?.value
                    await replaced.shutdown()
                }
            } ?? configuredPredecessor
        let protectedDataProbe =
            persistsState
            ? Task {
                await predecessorShutdown?.value
                return await protectedData.isAvailable()
            } : Task { true }
        self.protectedDataProbe = protectedDataProbe
        let legacyCacheAdapter = dependencies.legacyCacheAdapter
        let prepareStorage = dependencies.host?.prepareStorage
        let appVersion = dependencies.device.appVersion
        let embedded = dependencies.embedded
        // With the option off too: a later release that turns it on, or a consent given then,
        // could not tell a fresh install any more.
        let appWasUpdated =
            dependencies.adServicesToken == nil ? nil : dependencies.appWasUpdated
        let personWrites = PersonWriteOutbox(
            store: dependencies.personWritesStore
                ?? VoidhashClient.defaultRecordStore(
                    namespace: namespace, name: "person-writes", adapter: adapter,
                    diagnostics: diagnostics),
            clock: dependencies.clock,
            diagnostics: diagnostics)
        self.personWrites = personWrites
        let identityTokens = options.identityToken.map { [identityStore] provider in
            IdentityTokens(
                provider: provider, onFailure: options.onIdentityTokenFailure,
                currentPerson: { await identityStore.getDistinctId() },
                onArrival: { [clientBox] person in
                    guard let client = clientBox.get() else {
                        return
                    }
                    Task { await client.identityTokenArrived(for: person) }
                },
                clock: dependencies.clock)
        }
        self.identityTokens = identityTokens
        apiClient = VoidhashApiClient(
            baseUrl: options.baseUrl, session: dependencies.session,
            identityTokens: identityTokens)
        let sdkName = dependencies.host?.sdkName ?? SdkHeaders.sdkName
        let sdkVersion = dependencies.host?.sdkVersion ?? Voidhash.sdkVersion
        headerFactory = SdkHeaderFactory(
            publishableKey: publishableKey,
            sdkName: sdkName,
            sdkVersion: sdkVersion,
            device: dependencies.device,
            isDebugBuild: isDebugBuild,
            identityStore: identityStore,
            readOnly: readOnlyFlag,
            analyticsConsent: analyticsConsentState
        )
        // The installation exactly as every request reports it, a host SDK's name included.
        flowTrust = FlowDeliveryTrust(
            publishableKey: publishableKey, roots: dependencies.flowDeliveryRoots,
            storage: dependencies.flowDeliveryStorage,
            installation: FlowDeliveryTrust.Installation(
                platform: SdkHeaders.platformName, flavor: "native", sdk: headerFactory.sdkName,
                sdkVersion: headerFactory.sdkVersion, bundleId: headerFactory.device.bundleId,
                storefront: nil),
            warn: warn)
        let sessionManager = AnalyticsSessionManager(
            cacheManager: cacheManager, now: dependencies.analyticsNow)
        self.sessionManager = sessionManager
        analytics = AnalyticsClient(
            publishableKey: publishableKey,
            ingestUrl: options.ingestUrl ?? options.baseUrl,
            session: dependencies.session,
            distinctIdProvider: { [identityStore] in await identityStore.getDistinctId() },
            groupsProvider: { [identityStore] in identityStore.groups },
            sessionIdProvider: { await sessionManager.current() },
            analyticsConsent: { analyticsConsentState.value },
            standardProperties: AnalyticsClient.standardProperties(
                device: dependencies.device,
                sdkVersion: sdkVersion,
                sdkName: sdkName),
            now: dependencies.analyticsNow,
            sleep: dependencies.analyticsSleep,
            store: dependencies.analyticsStore ?? (joinsApp ? appGroup?.handover : nil)
                ?? VoidhashClient.defaultRecordStore(
                    namespace: namespace, name: "analytics-queue", adapter: adapter,
                    diagnostics: diagnostics),
            gate: gate,
            breaker: breaker,
            diagnostics: diagnostics,
            identityTokens: identityTokens,
            debug: options.debug,
            warn: options.onWarning ?? VoidhashWarnings.standard,
            beforeSend: options.beforeSend,
            nativeEvents: dependencies.host?.nativeEvents
        )
        let installCache =
            dependencies.cacheAdapter == nil
            ? CacheManager(
                adapter: InstallStorage(namespace: namespace, diagnostics: diagnostics),
                now: dependencies.analyticsNow, diagnostics: diagnostics)
            : cacheManager
        let conversions = ConversionValues(
            cache: installCache, clock: dependencies.clock,
            allowed: {
                options.installAttribution && options.conversionValues
                    && adAttributionConsentState.value == .granted
                    && !retirement.value && !embedded
            })
        self.conversions = conversions
        let push = PushRegistration(
            cache: installCache, api: apiClient, headers: headerFactory,
            clock: dependencies.clock, gate: gate, consent: adAttributionConsentState,
            measuresInstalls: options.installAttribution,
            permission: { [device = dependencies.pushDevice] in await device.permission() })
        pushRegistration = push
        pushHandling = PushHandling(
            device: dependencies.pushDevice, cache: installCache, clock: dependencies.clock,
            files: appGroup?.pushFiles, warn: warn)
        pushDeliveries = PushDeliveries(
            cache: installCache, api: apiClient, headers: headerFactory,
            clock: dependencies.clock, gate: gate, files: appGroup?.pushFiles,
            mayReport: { analyticsConsentState.value == .granted })
        self.pushTopics = PushTopics(
            cache: cacheManager, api: apiClient, headers: headerFactory,
            clock: dependencies.clock, gate: gate, diagnostics: diagnostics)
        self.inboxMessages = InboxMessages(
            cache: cacheManager, api: apiClient, headers: headerFactory,
            clock: dependencies.clock, gate: gate, diagnostics: diagnostics)
        let measurement = Measurement(
            cache: installCache, legacy: cacheManager, api: apiClient,
            headers: headerFactory, analytics: analytics, sessions: sessionManager,
            consent: adAttributionConsentState, clock: dependencies.clock, gate: gate,
            collectAdvertisingId: options.collectAdvertisingId, conversions: conversions, push: push,
            referralDeviceId: dependencies.referralDeviceId)
        self.measurement = measurement
        redemptionLinks = Redemptions(
            cache: cacheManager, clock: dependencies.clock, warn: warn,
            redeem: { [clientBox] link in
                guard let client = clientBox.get() else { throw CancellationError() }
                return try await client.redeemForCurrentPerson(link)
            })
        let needsWithdrawal = AtomicBool(false)
        identityInitializationTask = Task { [identityStore, cacheManager, analytics] in
            guard options.enabled else { return }
            guard !embedded else {
                stateLoaded.value = true
                return
            }
            if !(await protectedDataProbe.value) {
                diagnostics.emit(
                    .cache, code: "PROTECTED_DATA_UNAVAILABLE", operation: "client.initialize",
                    retryable: true,
                    message:
                        "Persisted state is unreadable until the device is unlocked; it loads then, and writes made meanwhile are held in memory"
                )
                await protectedData.waitUntilAvailable()
            }
            // Retired while waiting: the replacing client owns the persisted state.
            guard !retirement.value, !Task.isCancelled else { return }
            await prepareStorage?()
            guard !retirement.value, !Task.isCancelled else { return }
            if let legacyCacheAdapter {
                await CacheMigration.run(
                    target: adapter, legacy: legacyCacheAdapter, appVersion: appVersion,
                    diagnostics: diagnostics)
            }
            // Before anything below stores an identity: the one stored now is an earlier launch's.
            if let appWasUpdated {
                await InstallMeasurement.prepare(
                    cacheManager: cacheManager,
                    hasStoredIdentity: await identityStore.getDistinctIdFromCache() != nil,
                    appWasUpdated: appWasUpdated, now: dependencies.analyticsNow())
            }
            var linkedAlias: String?
            if let pinned = options.distinctId {
                if let reason = IdentityStore.invalidDistinctIdReason(pinned) {
                    // Every request made as it would be refused, receipts included.
                    warn(
                        "Ignoring the distinctId option: a distinct id \(reason). The SDK keeps its own identity"
                    )
                } else {
                    // An anonymous id this device used before is linked onto the pinned one, so
                    // its purchases and history merge into the pinned person rather than being
                    // orphaned. The identify is queued, not sent: the drain delivers it.
                    if let stored = await identityStore.getDistinctIdFromCache(),
                        stored != pinned, IdentityStore.isAnonymous(stored)
                    {
                        linkedAlias = stored
                        await personWrites.enqueue(.identify(alias: stored, target: pinned))
                        await VoidhashClient.carryAnonymousSnapshot(
                            from: stored, to: pinned, in: cacheManager)
                        await VoidhashClient.carryAnonymousFlags(
                            from: stored, to: pinned, in: cacheManager)
                        await VoidhashClient.invalidatePerIdentityCache(
                            previousDistinctId: stored, in: cacheManager)
                    }
                    await identityStore.identify(distinctId: pinned)
                }
            }
            // Applied before anything that collects analytics can run: held captures, startup
            // events and lifecycle observation all wait for the state to load.
            if let stored = await cacheManager.get(
                AnalyticsConsentState.cacheKey, as: String.self)?.value,
                let consent = AnalyticsConsent(rawValue: stored)
            {
                analyticsConsentState.adoptPersisted(
                    consent,
                    implied: await cacheManager.get(
                        AnalyticsConsentState.impliedCacheKey, as: Bool.self)?.value == true)
            }
            if let stored = await cacheManager.get(
                AdAttributionConsentState.cacheKey, as: String.self)?.value,
                let consent = AdAttributionConsent(rawValue: stored)
            {
                adAttributionConsentState.adoptPersisted(consent)
            }
            await adConsentState.load(
                for: await identityStore.getDistinctId(), linkedFrom: linkedAlias)
            // Before measurement and held events, just like a choice from an earlier launch.
            if options.tcfConsent, let answer = TcfAnswer.read(dependencies.tcfDefaults()) {
                let previous = await cacheManager.get(TcfAnswer.cacheKey, as: TcfAnswer.self)?.value
                if previous?.sharing != answer.sharing {
                    adAttributionConsentState.adoptPersisted(answer.sharing ? .granted : .denied)
                    await cacheManager.set(
                        AdAttributionConsentState.cacheKey, value: adAttributionConsentState.value.rawValue)
                }
                if answer != previous {
                    let applied = await answer.enqueueChanges(
                        since: previous, for: identityStore.getDistinctId(),
                        analytics: analyticsConsentState, outbox: personWrites,
                        adConsent: adConsentState)
                    if previous != applied { await cacheManager.set(TcfAnswer.cacheKey, value: applied) }
                }
            }
            needsWithdrawal.value =
                adAttributionConsentState.value != .granted && appWasUpdated != nil
            async let configured: Void = analytics.configureMeasurement(
                cache: cacheManager, consent: adAttributionConsentState,
                conversions: options.conversionValues && options.installAttribution
                    && appWasUpdated != nil ? conversions : nil)
            _ = await identityStore.getDistinctId()
            await identityStore.loadGroups()
            await configured
            await (adapter as? PublishingCacheAdapter)?.publish()
            stateLoaded.value = true
        }
        // Only measurement waits for a withdrawal left by a previous launch.
        launchWithdrawal = Task { [identityInitializationTask] in
            await identityInitializationTask.value
            if needsWithdrawal.value { await measurement.withdraw() }
        }
        engine =
            dependencies.engine
            ?? (developmentMode
                ? DevelopmentStoreEngine()
                : StoreKitEngine(onUnverified: { [diagnostics] operation, message in
                    diagnostics.emit(
                        .transport, code: "STOREKIT_TRANSACTION_UNVERIFIED",
                        operation: operation, message: message)
                }))
        schemaManager = SchemaManager(
            apiClient: GuardedSchemaFetcher { [clientBox] headers in
                guard let client = clientBox.get() else {
                    throw CancellationError()
                }
                return try await client.fetchGuardedSchema(headers: headers)
            },
            cacheManager: cacheManager,
            appVersion: dependencies.device.appVersion,
            diagnostics: diagnostics,
            gate: gate,
            onSchemaUpdated: { [clientBox] schema in
                guard let client = clientBox.get() else {
                    return
                }
                Task { await client.publishSchema(schema) }
            }
        )
        let apiClient = self.apiClient
        let acceptedReceipts = AcceptedReceiptLedger(
            store: dependencies.acceptedReceiptsStore
                ?? VoidhashClient.defaultRecordStore(
                    namespace: namespace, name: "accepted-receipts", adapter: adapter,
                    diagnostics: diagnostics),
            clock: dependencies.clock)
        self.acceptedReceipts = acceptedReceipts
        let transactionsBreakerHost = "transactions:\(VoidhashClient.host(of: options.baseUrl))"
        self.transactionsBreakerHost = transactionsBreakerHost
        outbox = TransactionOutbox(
            store: dependencies.outboxStore
                ?? VoidhashClient.defaultRecordStore(
                    namespace: namespace, name: "transaction-outbox", adapter: adapter,
                    diagnostics: diagnostics),
            sync: { [headerFactory, clientBox] body, distinctId in
                var headers = headerFactory.build(distinctId: distinctId)
                // A stored refusal is unknown until the state loads.
                if stateLoaded.value, adAttributionConsentState.value == .granted {
                    headers[SdkHeaders.adAttributionConsentHeader] = "granted"
                }
                let accepted = try await apiClient.syncTransaction(
                    headers: headers, body: body
                ).accepted
                if accepted {
                    await clientBox.get()?.noteReceiptAccepted(sentUnder: distinctId)
                }
                return accepted
            },
            clock: dependencies.clock,
            gate: gate,
            breaker: breaker,
            breakerHost: transactionsBreakerHost,
            diagnostics: diagnostics,
            currentDistinctId: { [identityStore] in await identityStore.getDistinctId() },
            acceptedReceipts: acceptedReceipts,
            beforeDrain: { [clientBox] distinctIds in
                await clientBox.get()?.awaitIdentifySends(linking: distinctIds)
                await clientBox.get()?.drainDuePersonWrites()
            },
            onDrainFinished: { [clientBox] deliveredIds in
                guard let client = clientBox.get() else {
                    return
                }
                Task {
                    await client.armReceiptRetry()
                    await client.finishDeliveredTransactions(deliveredIds)
                }
            }
        )
        if persistsState && options.tcfConsent {
            tcfObservation = Task { [identityInitializationTask] in
                await identityInitializationTask.value
                guard !Task.isCancelled, stateLoaded.value else { return }
                let changes = NotificationCenter.default.notifications(
                    named: UserDefaults.didChangeNotification)
                // Read again after subscribing so no change in between is lost.
                let defaults = dependencies.tcfDefaults()
                var observed = TcfAnswer.read(defaults)
                if let observed { await clientBox.get()?.refreshTcf(observed) }
                await clientBox.get()?.kickPersonWriteDrain()
                for await _ in changes {
                    guard !Task.isCancelled else { break }
                    // Defaults also posts for unrelated keys, including our own cache writes.
                    let answer = TcfAnswer.read(defaults)
                    guard answer != observed else { continue }
                    observed = answer
                    if let answer { await clientBox.get()?.refreshTcf(answer) }
                }
            }
        } else {
            tcfObservation = nil
        }
        clientBox.set(self)
        if options.enabled, !dependencies.embedded { dependencies.pushInbox.attach(self) }
        #if os(iOS) && DEBUG
            if options.enabled, !dependencies.embedded, publishableKey.hasPrefix("vh_pk_test_") {
                Task { @MainActor [clientBox, previewDevice, warn] in
                    previewDevice.observe {
                        Task {
                            do {
                                try await clientBox.get()?.presentPreview()
                            } catch {
                                warn("Open the device preview from a visible app screen.")
                            }
                        }
                    }
                }
            }
        #endif
    }

    deinit {
        tcfObservation?.cancel()
    }

    /// Kicks off initialization without waiting for it.
    ///
    /// A no-op on a disabled, embedded or retired client. A start that lands after
    /// ``shutdown()`` would otherwise resubscribe to lifecycle and connectivity and restart the
    /// flush loop on a client that was replaced.
    public func start() {
        guard options.enabled, !isShutDown, !dependencies.embedded else {
            return
        }
        _ = ensureInitializationTask()
    }

    /// Awaits initialization, returning the resolved runtime schema.
    ///
    /// Never fails because the backend is unreachable: with no cached schema and no connectivity
    /// it returns ``RuntimeSchema/empty`` and refreshes in the background. Analytics capture,
    /// lifecycle observation and identity are already running by the time it returns.
    ///
    /// Returns the current schema (``RuntimeSchema/empty`` before one resolved) without waiting
    /// on a disabled, embedded or retired client, and before the first unlock after a reboot, when
    /// initialization completes once the device is unlocked.
    @discardableResult
    public func waitForInitialization() async throws -> RuntimeSchema {
        return try await ensureInitialized()
    }

    // MARK: - Products and purchases

    /// Returns every product configured in Studio that the App Store sells, sorted by slug, with
    /// the prices and the offers the current user can have.
    ///
    /// Waits for the StoreKit connection initialization opens. A device that has never fetched
    /// the dashboard products asks the backend for them first, unless it is known to be down or
    /// to refuse the publishable key: then the list is empty straight away.
    ///
    /// Each call asks the App Store again, so a purchase or another identity is reflected at
    /// once: who can have an introductory or promotional offer changes with both. A product the
    /// App Store does not return is left out and reported once per call as the
    /// `PRODUCT_NOT_FOUND` diagnostic, with its slug. So is one the App Store sells as a type
    /// that contradicts Studio's, as `PRODUCT_TYPE_MISMATCH` with both types: a Studio
    /// subscription needs an auto-renewable subscription, a Studio consumable a consumable, and a
    /// Studio one-time product a non-consumable or a non-renewing subscription.
    public func getProducts() async throws -> [VoidhashProduct] {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return []
        }
        let schema = try await resolvedSchemaForProducts()
        return try await loadProducts(
            Array(schema.products.values), schema: schema, reportsUnsold: false)
    }

    /// ``getProducts()`` for a flow. While the schema could not be fetched that answers an empty
    /// list, which a flow would take for a store that sells none of its products, so this throws.
    private func productsForFlow() async throws -> [VoidhashProduct] {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return []
        }
        let schema = try await resolvedSchemaForProducts()
        guard !schema.isEmpty || schemaIsFixed else {
            await armFlowProductRetry()
            throw Self.unknownProducts
        }
        return try await loadProducts(
            Array(schema.products.values), schema: schema, reportsUnsold: false)
    }

    /// The products with `slugs`, in the order given: `nil` for a slug Studio has no product for,
    /// or one the App Store does not sell (reported as for ``getProducts()``).
    public func getProducts(slugs: [String]) async throws -> [VoidhashProduct?] {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return slugs.map { _ in nil }
        }
        let schema = try await resolvedSchemaForProducts()
        let definitions = Set(slugs).compactMap { schema.products[$0] }
        for slug in Set(slugs) where schema.products[slug] == nil {
            diagnostics.emit(
                .store, code: "PRODUCT_NOT_FOUND", operation: "products.load",
                message: "No product with the slug \"\(slug)\" is configured in Studio")
        }
        let bySlug = Dictionary(
            uniqueKeysWithValues: try await loadProducts(
                definitions, schema: schema, reportsUnsold: true
            ).map {
                ($0.slug, $0)
            })
        return slugs.map { bySlug[$0] }
    }

    /// The schema products are loaded from, fetched first on a device that has none.
    private func resolvedSchemaForProducts() async throws -> RuntimeSchema {
        var schema = try await ensureInitialized()
        if schema.isEmpty, !schemaIsFixed, isRefreshDue(.schema), await canReachNetwork(),
            let refreshed = await schemaManager.refresh(headers: await headerFactory.build())
        {
            schema = refreshed
        }
        return schema
    }

    /// The products of `definitions` the store sells, sorted by slug, reporting the ones it did
    /// not return as `PRODUCT_NOT_FOUND`, and the ones it sells as another type than Studio's as
    /// `PRODUCT_TYPE_MISMATCH`.
    ///
    /// - Parameter reportsUnsold: Also reports the products Studio does not sell in this store,
    ///   such as Google Play only ones, which the app asked for by slug.
    private func loadProducts(
        _ definitions: [RuntimeProductDefinition], schema: RuntimeSchema, reportsUnsold: Bool
    ) async throws -> [VoidhashProduct] {
        // The development store synthesizes products from the schema's computed development
        // metadata: no store round-trip, works on any simulator.
        if isDevelopmentMode {
            return definitions.compactMap { definition -> VoidhashProduct? in
                guard let configuration = definition.configuration.providers.development else {
                    if reportsUnsold {
                        reportProductNotFound(
                            definition, reason: "it has no development configuration")
                    }
                    return nil
                }
                return VoidhashProduct(definition: definition, development: configuration)
            }
            .sorted { $0.slug < $1.slug }
        }

        let sold = definitions.filter { $0.configuration.providers.appleAppStore != nil }
        for definition in definitions
        where reportsUnsold && definition.configuration.providers.appleAppStore == nil {
            reportProductNotFound(definition, reason: "it has no App Store product in Studio")
        }
        let skus = Set(sold.compactMap { $0.configuration.providers.appleAppStore?.productId })
        guard !skus.isEmpty else {
            return []
        }

        try await ensureStoreConnected()
        let storeProducts = try await engine.getItems(
            skus: skus.sorted(),
            appAccountToken: AccountToken.derive(distinctId: await identityStore.getDistinctId()))
        let storeProductsById = Dictionary(
            storeProducts.map { ($0.id, $0) }, uniquingKeysWith: { first, _ in first })
        return sold.compactMap { definition -> VoidhashProduct? in
            guard let storeProductId = definition.configuration.providers.appleAppStore?.productId,
                let storeProduct = storeProductsById[storeProductId]
            else {
                reportProductNotFound(
                    definition,
                    reason:
                        "the App Store did not return it: check the product id, that it is cleared for sale, and the Paid Apps agreement"
                )
                return nil
            }
            guard
                let product = VoidhashProduct(definition: definition, storeProduct: storeProduct)
            else {
                diagnostics.emit(
                    .store, code: "PRODUCT_TYPE_MISMATCH", operation: "products.load",
                    message:
                        "Product \"\(definition.slug)\" is left out: it is a \(definition.type) product in Studio, but the App Store sells \(storeProductId) as \(storeProduct.appStore.productType.rawValue)"
                )
                return nil
            }
            return product
        }
        .sorted { $0.slug < $1.slug }
    }

    private func reportProductNotFound(_ definition: RuntimeProductDefinition, reason: String) {
        diagnostics.emit(
            .store, code: "PRODUCT_NOT_FOUND", operation: "products.load",
            message: "Product \"\(definition.slug)\" is left out: \(reason)")
    }

    /// Buys `product`, syncs the transaction with Voidhash and finishes it with the store.
    ///
    /// By default (``VoidhashOfferSelection/automatic``) a subscription is bought with its
    /// introductory offer when the user can have it. A promotional offer is signed by Voidhash for
    /// the person and applied by the App Store; a win-back offer needs iOS 18. An offer that
    /// cannot be applied throws `OFFER_UNAVAILABLE`: the product is never bought at its regular
    /// price instead.
    ///
    /// Unavailable in observer mode, as set when the purchase starts: an observer never owns a
    /// transaction, so it must never start one it would then be unable to finish. Only one
    /// purchase runs at a time: another one throws `PURCHASE_IN_PROGRESS`.
    ///
    /// Once the store has handed the transaction over, the call waits on Voidhash for at most
    /// one request timeout, the person refresh after an accepted receipt included. When Voidhash
    /// is slower than that or unreachable, the call returns `synced: false`, the receipt stays
    /// queued and the transaction unfinished until Voidhash accepts it, and the person is
    /// refreshed then.
    ///
    /// - Returns: ``VoidhashPurchaseResult/purchased(transaction:synced:)`` once the store charged
    ///   the user; ``VoidhashPurchaseResult/pending`` for a purchase waiting for approval, which
    ///   completes through ``transactionUpdates()``; ``VoidhashPurchaseResult/cancelled`` when the
    ///   user closed the sheet. A disabled client, a retired one without a successor and one
    ///   before the first unlock buy nothing and answer ``VoidhashPurchaseResult/disabled``.
    /// - Throws: `INVALID_ARGUMENT` for a quantity other than 1 of a product that is not a
    ///   consumable, `READ_ONLY_PURCHASE_NOT_ALLOWED`, `PURCHASE_IN_PROGRESS`,
    ///   `OFFER_UNAVAILABLE` and the store's failures as ``VoidhashStoreError``.
    public func purchase(
        _ product: VoidhashProduct, options: VoidhashPurchaseOptions = VoidhashPurchaseOptions()
    ) async throws -> VoidhashPurchaseResult {
        try await purchase(product, options: options, flowContext: nil)
    }

    /// ``purchase(_:options:)`` started from a flow, whose receipt names the paywall.
    func purchase(
        _ product: VoidhashProduct, options: VoidhashPurchaseOptions,
        flowContext: SdkPurchaseFlowContext?
    ) async throws -> VoidhashPurchaseResult {
        guard self.options.enabled else {
            return .disabled
        }
        guard !readOnlyFlag.value else {
            throw VoidhashStoreError.readOnlyPurchaseNotAllowed
        }
        // Claimed before the first suspension, so two calls never both get through.
        guard !purchaseInFlight else {
            throw VoidhashStoreError.purchaseInProgress
        }
        purchaseInFlight = true
        defer {
            purchaseInFlight = false
            let waiters = purchaseEndWaiters
            purchaseEndWaiters = []
            for waiter in waiters {
                waiter.resume()
            }
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.purchase(
                product, options: options, flowContext: flowContext)
        case .retired, .held:
            return .disabled
        }
        let schema = try await ensureInitialized()
        let bought = BoughtTransaction()
        let outcome: PurchaseOrchestrator.PurchaseOutcome
        do {
            outcome = try await orchestrator().purchase(
                product: product, schema: schema, options: options,
                flowContext: flowContext, deliveryDeadline: requestTimeoutDeadline(1),
                bought: { bought.id = $0 })
        } catch {
            await handOverPurchaseIfRetired(bought.id)
            throw error
        }
        await handOverPurchaseIfRetired(bought.id)
        switch outcome {
        case .purchased(let storeTransaction, let synced):
            rememberBoughtHere(storeTransaction.transactionId)
            if !isDevelopmentMode, self.options.installAttribution, self.options.conversionValues,
                dependencies.adServicesToken != nil, adAttributionConsent == .granted
            {
                conversionEvents.enqueue { [conversions] in
                    let trial = storeTransaction.offer?.paymentMode == .freeTrial
                    let currency = storeTransaction.chargedCurrency ?? product.price.currencyCode
                    // StoreKit's transaction price already covers the full quantity.
                    let price =
                        storeTransaction.chargedPrice ?? product.price.amount
                        * Decimal(storeTransaction.quantity)
                    let scale = pow(10.0, Double(VoidhashPrice.minorUnits(of: currency)))
                    let minor = (NSDecimalNumber(decimal: price).doubleValue * scale).rounded()
                    await conversions.record(
                        trial ? "$trial_started" : "$purchase",
                        minor: trial ? 0 : minor, currency: currency)
                }
            }
            // A simulated purchase Voidhash has not recorded waits for the receipt timer, as
            // a receipt does.
            if isDevelopmentMode, !synced {
                await armReceiptRetry()
            }
            return .purchased(
                transaction: VoidhashTransaction(storeTransaction, schema: schema), synced: synced)
        case .pending:
            return .pending
        case .cancelled:
            return .cancelled
        }
    }

    /// The transactions ``purchase(_:options:)`` returned lately, which ``transactionUpdates()``
    /// does not report again should the store observer hand them over too.
    private func rememberBoughtHere(_ transactionId: String) {
        boughtHere.append(transactionId)
        if boughtHere.count > 50 {
            boughtHere.removeFirst()
        }
    }

    /// How many calls wait in ``waitForPurchaseInFlight()``.
    var purchaseInFlightWaiters: Int { purchaseEndWaiters.count }

    /// Returns once no ``purchase(_:options:)`` runs, or the client shut down.
    private func waitForPurchaseInFlight() async {
        guard purchaseInFlight, !isShutDown else {
            return
        }
        await withCheckedContinuation { purchaseEndWaiters.append($0) }
    }

    /// Reports `update` through ``transactionUpdates()``, unless it reported the transaction
    /// already this session: the store hands an unfinished transaction over twice at launch, and
    /// an offer code redeemed both to the sheet and to the observer.
    private func announceTransaction(_ update: VoidhashTransactionUpdate) {
        guard !announcedTransactions.contains(update.transaction.id) else {
            return
        }
        announcedTransactions.append(update.transaction.id)
        if announcedTransactions.count > 200 {
            announcedTransactions.removeFirst()
        }
        transactionBroadcaster.yield(update)
    }

    /// The id of the transaction a purchase's store sheet handed over, once it did.
    private final class BoughtTransaction: @unchecked Sendable {
        private let lock = NSLock()
        private var storage: String?

        var id: String? {
            get { lock.withLock { storage } }
            set { lock.withLock { storage = newValue } }
        }
    }

    /// Lets the client that replaced this one take over a purchase this one started before it
    /// was retired: a retired client sends nothing, and the store hands a purchase back to the
    /// call that made it, not to the replacement's observer. The replacement picks it up from
    /// the store's unfinished transactions, sends its receipt and finishes it, once.
    ///
    /// The purchase was started in owner mode (a purchase in observer mode is refused), so the
    /// replacement finishes it whatever its own mode is now.
    /// Only the transaction the purchase produced is handed over: other unfinished ones, of the
    /// same product included, this SDK may not have started, and stay with the observer.
    private func handOverPurchaseIfRetired(_ transactionId: String?) async {
        guard let transactionId, isShutDown, let successor = successor() else {
            return
        }
        await successor.takeOverPurchase(transactionId, readOnly: false)
    }

    /// Sends and finishes the unfinished store transaction `transactionId` a replaced client
    /// bought, in the mode the purchase started in.
    private func takeOverPurchase(_ transactionId: String, readOnly: Bool) async {
        guard options.enabled, !isShutDown, (try? await ensureStoreConnected()) != nil else {
            return
        }
        guard let schema = try? await ensureInitialized(),
            let storeTransaction = await engine.retainUnfinishedTransaction(transactionId)
        else {
            return
        }
        let transaction = ReceiptTransaction(storeTransaction: storeTransaction)
        let purchases = orchestrator()
        let claimingPurchase = await purchases.claimsPurchase(transaction)
        if (try? await purchases.processTransaction(
            transaction, schema: schema, readOnlyOverride: readOnly,
            claimingPurchase: claimingPurchase)) == true
        {
            scheduleGrantRefresh()
        }
    }

    /// Restores purchases for the current identity, refreshing App Store history and revalidating
    /// transactions with Voidhash. Call only after a user action; StoreKit may request sign-in.
    /// Throws ``ReconcileTransactionsError`` if any eligible transaction cannot be accepted.
    ///
    /// In observer mode, as set when the call starts, the host's restore flow owns the App Store
    /// refresh, so the call does not refresh App Store history or ask for sign-in: it sends what
    /// the device's history already holds. A host whose restore flow does not refresh it calls
    /// `AppStore.sync()` before this. The Restore button of a Voidhash paywall always refreshes
    /// it.
    ///
    /// Returns the person once Voidhash accepted the receipts and the person was refreshed:
    /// check its entitlements for access, which say whether anything was restored. When the
    /// refresh gets no answer, the snapshot cached for the person is returned instead, and the
    /// restore still succeeds; `nil` when there is none.
    ///
    /// It resubmits receipts already accepted for another user, so the project's paid access
    /// sharing setting can share or move their access to the current one. Being the user's request,
    /// it sends every receipt now: a receipt waiting out a retry, or parked after Voidhash refused
    /// it, goes at once, and a circuit breaker that stopped requests after an outage lets a probe
    /// through. It sends the latest transaction of each subscription or purchase, not its whole
    /// history. Identify calls and traits still queued go first, so an anonymous purchase is
    /// restored to the account the anonymous id was merged into rather than transferred.
    ///
    /// Once the store has handed its history over, the restore waits on Voidhash for at most two
    /// request timeouts, and fails at the first receipt that cannot reach it rather than sending
    /// the others into the same outage. The receipts not accepted by then fail the restore; the
    /// one being sent stays queued and is delivered in the background.
    ///
    /// A retired client forwards the call to the client that replaced it. Before the first unlock
    /// after a reboot, when no user can ask for a restore, and on a disabled client, it returns
    /// `nil` without restoring.
    @discardableResult
    public func restorePurchases() async throws -> SdkPerson? {
        return try await restorePurchases(refreshingStore: !readOnlyFlag.value)
    }

    /// ``restorePurchases()``, refreshing App Store history first when `refreshingStore` is set:
    /// a restore the SDK's own interface started has no host restore flow before it.
    @discardableResult
    func restorePurchases(refreshingStore: Bool) async throws -> SdkPerson? {
        guard options.enabled else { return nil }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.restorePurchases(refreshingStore: refreshingStore)
        case .retired, .held:
            return nil
        }
        let distinctId = try await restoreReceipts(
            refreshingStore: refreshingStore, refreshingPerson: true
        ).distinctId
        // The restore refreshed the person already: this is the cache, or the snapshot served
        // when the refresh got no answer.
        return await cachedPerson(distinctId: distinctId)?.value ?? nil
    }

    /// Sends the end user's receipts as a restore, refreshing App Store history first when
    /// `refreshingStore` is set, and the person after them when `refreshingPerson` is.
    ///
    /// - Returns: The identity restored to, and how many of the receipts Voidhash accepted can
    ///   still grant access, as ``PurchaseOrchestrator`` counts them.
    private func restoreReceipts(
        refreshingStore: Bool, refreshingPerson: Bool
    ) async throws -> (distinctId: String, grantingReceipts: Int) {
        let schema = try await ensureInitialized()
        let distinctId = await identityStore.getDistinctId()
        try await ensureStoreConnected()
        await breaker.halfOpenAll()
        // An identify still queued for this user goes before the receipts however long it has
        // been backing off: sent first, the restore finds one person where the backend would
        // otherwise see two and apply paid access sharing between them.
        await personWrites.endBackoff()
        let accepted = try await orchestrator().restorePurchases(
            schema: schema, distinctId: distinctId, refreshingStore: refreshingStore,
            deliveryDeadline: requestTimeoutDeadline(2), refreshingPerson: refreshingPerson)
        return (distinctId, accepted)
    }

    /// The restore a flow's Restore button starts, which must tell the end user whether it
    /// found anything, so it answers only with what Voidhash said.
    ///
    /// Restores as ``restorePurchases()`` does, refreshing App Store history, then reads the
    /// person from Voidhash. Throws when no restore ran (a disabled, retired or held client) or
    /// when that read fails or settles nothing: the cache cannot say nothing was restored.
    func restorePurchasesForFlow() async throws -> FlowRestore {
        guard options.enabled else {
            throw FlowActionError(
                code: "ACTION_FAILED", message: "Voidhash is disabled, so nothing was restored")
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.restorePurchasesForFlow()
        case .retired, .held:
            throw FlowActionError(
                code: "ACTION_FAILED",
                message: "The restore could not run: this Voidhash client is no longer active")
        }
        let (distinctId, grantingReceipts) = try await restoreReceipts(
            refreshingStore: true, refreshingPerson: false)
        guard !isShutDown else {
            throw VoidhashClient.inactiveClient
        }
        let person = try await readPersonAfterRestore(distinctId: distinctId)
        // Access the restore granted can land a moment after the backend accepted its receipt:
        // with no grant yet but a receipt that can still grant access, the flow reads the person
        // again on the same schedule as the follow-up refreshes would, which it replaces.
        if grantingReceipts > 0, person?.entitlements.grants.contains(where: \.isActive) != true {
            return FlowRestore(person: person, grantingReceipts: grantingReceipts) {
                [client = self] in
                try await client.awaitRestoredGrant(distinctId: distinctId)
            }
        }
        scheduleGrantRefreshes(afterDelays: Self.grantRefreshDelays)
        return FlowRestore(person: person, grantingReceipts: grantingReceipts) { person }
    }

    private static let restoreIdentityChanged = FlowActionError(
        code: "ACTION_FAILED",
        message: "The restore could not be confirmed: the signed-in user changed while it ran")

    /// Reads the person `distinctId` restored to from Voidhash, throwing when there is no answer,
    /// the answer settles nothing (an identify linking an alias is still queued), or the identity
    /// is no longer `distinctId`: the end user signed in or out since, and what is read now is
    /// not what the restore found.
    private func readPersonAfterRestore(distinctId: String) async throws -> SdkPerson? {
        guard await identityStore.getDistinctId() == distinctId else {
            throw Self.restoreIdentityChanged
        }
        let refresh = try await refreshPerson()
        guard await identityStore.getDistinctId() == distinctId else {
            throw Self.restoreIdentityChanged
        }
        guard let refresh else {
            throw FlowActionError(
                code: "ACTION_FAILED",
                message: "The person could not be read after the restore: an identify is still pending")
        }
        return refresh.person
    }

    /// Reads the person `distinctId` again after ``grantRefreshDelays`` until it holds an active
    /// grant, and returns the first that does or else the last read. A read that fails is skipped
    /// unless it is the last, which then throws; an identity no longer `distinctId` throws at
    /// once. Cancelled, it leaves the reads still due to the background follow-up refreshes, at
    /// the times they were due.
    private func awaitRestoredGrant(distinctId: String) async throws -> SdkPerson? {
        grantRefreshes?.cancel()
        grantRefreshes = nil
        let delays = Self.grantRefreshDelays
        var person: SdkPerson?
        for (index, delay) in delays.enumerated() {
            let sleptAt = clock.monotonicNow()
            await clock.sleep(milliseconds: delay)
            guard !Task.isCancelled else {
                let left = max(0, delay - (clock.monotonicNow() - sleptAt))
                scheduleGrantRefreshes(afterDelays: [left] + delays[(index + 1)...])
                throw CancellationError()
            }
            guard !isShutDown else {
                throw VoidhashClient.inactiveClient
            }
            do {
                person = try await readPersonAfterRestore(distinctId: distinctId)
            } catch {
                // Only a read that failed on its own is skipped: one that found another person
                // signed in ends the wait.
                if index == delays.count - 1
                    || error as? FlowActionError == Self.restoreIdentityChanged
                {
                    throw error
                }
                continue
            }
            if person?.entitlements.grants.contains(where: \.isActive) == true {
                return person
            }
        }
        return person
    }

    /// Reports a verified StoreKit result, with the JWS StoreKit verified it from. Unverified
    /// results throw; the host remains responsible for finishing. `isRestore` as for a reported
    /// ``VoidhashTransaction``.
    public func reportTransaction(
        _ result: VerificationResult<StoreKit.Transaction>, isRestore: Bool = false
    ) async throws {
        guard options.enabled else { return }
        try await reportReceipt(
            ReceiptTransaction(
                storeTransaction: StoreKitTransactionInfo(
                    transaction: try result.payloadValue,
                    jwsRepresentation: result.jwsRepresentation)),
            isRestore: isRestore)
    }

    /// Reports a StoreKit transaction. The host owns local verification and finishing.
    ///
    /// The transaction's ID is sent for server verification, with its JWS, which the SDK reads
    /// from the device's purchase history. The device keeps its product, original transaction,
    /// purchase date and revocation, so a receipt Voidhash accepted is not sent again while a
    /// refund of it is, and neither is an older renewal of a subscription whose latest one
    /// Voidhash accepted. An upgrade or crossgrade is another product and is sent. A
    /// transaction from a local StoreKit configuration in Xcode is not sent at all: the App
    /// Store cannot verify it. `isRestore` as for a reported ``VoidhashTransaction``.
    public func reportTransaction(_ transaction: StoreKit.Transaction, isRestore: Bool = false)
        async throws
    {
        guard options.enabled else { return }
        try await reportReceipt(
            ReceiptTransaction(
                storeTransaction: StoreKitTransactionInfo(
                    transaction: transaction, jwsRepresentation: "")),
            isRestore: isRestore)
    }

    /// Reports a store transaction ID, using the current SDK identity automatically. `isRestore`
    /// as for a reported ``VoidhashTransaction``.
    ///
    /// `signedTransaction` is the transaction's JWS, as the host's purchase or restore flow
    /// returned it: it is sent as the proof that this Apple Account holds the transaction. One
    /// whose payload names another transaction, or that is not a JWS, is ignored. Without a usable
    /// one, the JWS is read from the device's purchase history.
    ///
    /// Capture is durable before return unless storage fails (reported as the
    /// `TRANSACTION_CAPTURE_NOT_DURABLE` diagnostic); delivery failures stay queued in the
    /// background.
    public func reportTransaction(
        transactionId: String, signedTransaction: String? = nil, isRestore: Bool = false
    ) async throws {
        guard options.enabled else { return }
        try await reportReceipt(
            ReceiptTransaction(
                transactionId: transactionId, productId: "", purchaseDate: 0, quantity: 1,
                signedTransaction: signedTransaction.flatMap {
                    VoidhashClient.signature($0, of: transactionId)
                }),
            isRestore: isRestore)
    }

    /// `signedTransaction` trimmed, when it is a JWS whose payload names `transactionId`; `nil`
    /// otherwise. A proof the host passed for another transaction would spend this one's purchase
    /// claim on a request Voidhash refuses.
    static func signature(_ signedTransaction: String, of transactionId: String) -> String? {
        let jws = signedTransaction.trimmingCharacters(in: .whitespacesAndNewlines)
        let parts = jws.split(separator: ".", omittingEmptySubsequences: false)
        guard parts.count == 3 else {
            return nil
        }
        var payload = parts[1].replacingOccurrences(of: "-", with: "+")
            .replacingOccurrences(of: "_", with: "/")
        payload += String(repeating: "=", count: (4 - payload.count % 4) % 4)
        guard let data = Data(base64Encoded: payload),
            let claims = try? JSONSerialization.jsonObject(with: data) as? [String: Any]
        else {
            return nil
        }
        return claims["transactionId"] as? String == transactionId ? jws : nil
    }

    /// Reporting a transaction also tells the SDK that finishing it is yours: the SDK never
    /// finishes a transaction you reported, in or out of observer mode, on this launch or a
    /// later one. It remembers the 500 transactions reported most recently.
    ///
    /// Reports a transaction the SDK handed over, such as one of
    /// ``VoidhashAppStore/currentEntitlements()``. Its transaction ID and JWS are sent; the
    /// product ID, original transaction ID, purchase date and revocation date stay on the device
    /// to recognise a receipt Voidhash already accepted. The host retains store finalization.
    ///
    /// A report is a purchase the host made: it goes to the current identity, even when an
    /// earlier purchase of the Apple Account, or this transaction, belongs to another user. It is
    /// sent once as a purchase, also when Voidhash accepted the transaction before, and keeps
    /// that intent across retries and relaunches. Reported again, after another user signed in
    /// for instance, it stays where it went. Voidhash moves only a purchase the App Store made in
    /// the last 24 hours, proven by the transaction's JWS; when the device has no JWS for it, the
    /// report is recorded for the current owner and a `TRANSACTION_SIGNATURE_UNAVAILABLE`
    /// diagnostic is emitted.
    ///
    /// Pass `isRestore` for a transaction the host's own restore flow returned after the user
    /// asked to restore purchases. It is sent as an explicit restore for the current identity,
    /// like ``restorePurchases()``, even when Voidhash accepted it before, and keeps that intent
    /// across retries and relaunches: the project's paid access sharing setting then decides
    /// whether a purchase another user has is shared, moved or kept.
    public func reportTransaction(_ input: VoidhashTransaction, isRestore: Bool = false)
        async throws
    {
        guard options.enabled else { return }
        guard input.store == .appStore else {
            throw VoidhashStoreError(
                code: "INVALID_TRANSACTION", message: "Only App Store transactions can be reported")
        }
        try await reportReceipt(
            ReceiptTransaction(
                transactionId: input.id, productId: input.storeProductId,
                purchaseDate: input.purchasedAt.timeIntervalSince1970 * 1000, quantity: 1,
                originalTransactionId: input.originalId,
                revocationDate: input.appStore?.revocationDate.map {
                    $0.timeIntervalSince1970 * 1000
                }, environment: input.environment,
                signedTransaction: input.appStore?.jwsRepresentation),
            isRestore: isRestore)
    }

    /// Captures a host-reported transaction durably, then delivers it in the background: a
    /// restore with `isRestore`, else this device's first purchase claim on it, else a sync. A
    /// pending one is ignored.
    func reportReceipt(_ input: ReceiptTransaction, isRestore: Bool = false) async throws {
        guard input.purchaseState == .purchased else { return }
        guard !input.transactionId.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty else {
            throw VoidhashStoreError(
                code: "INVALID_TRANSACTION", message: "A store transaction ID is required")
        }
        var reported = ReceiptTransaction(
            transactionId: input.transactionId, productId: input.productId,
            purchaseDate: input.purchaseDate, quantity: 1,
            originalTransactionId: input.originalTransactionId,
            revocationDate: input.revocationDate, environment: input.environment,
            signedTransaction: input.signedTransaction)
        guard await !orchestrator().skipsLocalTesting(reported) else {
            return
        }
        // Only a claim sends the JWS: one already claimed or revoked is a sync, which needs none.
        if reported.signedTransaction == nil {
            var mayClaim = isRestore
            if !isRestore, reported.revocationDate == nil {
                mayClaim = !(await acceptedReceipts.isPurchaseClaimed(reported.transactionId))
            }
            if mayClaim {
                reported = await withDeviceSignature(reported)
            }
        }
        let transaction = reported
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.reportReceipt(transaction, isRestore: isRestore)
        case .retired:
            await stageOnRetiredClient(transaction, isRestore: isRestore)
            return
        case .held:
            reportCaptureNotDurable(
                transaction.transactionId,
                reason: "storage is unreadable until the device is unlocked; it is held in memory")
            holdUntilStateLoads { client in
                try? await client.reportReceipt(transaction, isRestore: isRestore)
            }
            return
        }
        warnIfNeverStarted("reportTransaction")

        let distinctId = await identityStore.getDistinctId()
        let schema = currentSchema ?? RuntimeSchema.empty
        let processingKey = PurchaseOrchestrator.processingKey(transaction)
        let processedCacheKey = PurchaseOrchestrator.processedCacheKey(processingKey)
        let restoreDistinctId = isRestore ? distinctId : nil
        // Claimed here, before anything is queued, so the same transaction never goes out as a
        // purchase twice from this device, whoever reports it.
        var purchaseDistinctId: String?
        if !isRestore, await orchestrator().claimsPurchase(transaction) {
            purchaseDistinctId = distinctId
        }
        let isClaim = restoreDistinctId != nil || purchaseDistinctId != nil
        // A receipt Voidhash accepted is not sent again, unless it now arrives revoked or the host
        // restored or claimed it.
        if let cached = await cacheManager.get(
            processedCacheKey, as: PurchaseOrchestrator.TransactionProcessingState.self)
        {
            if cached.isExpired {
                await cacheManager.delete(processedCacheKey)
            } else if cached.value.backendAccepted, transaction.revocationDate == nil, !isClaim {
                return
            }
        }
        if !isClaim, await acceptedReceipts.covers(transaction.receiptReference) {
            return
        }
        // The report is the host's claim on the transaction: recorded durably before anything
        // can deliver the receipt, so no later scan, observation or delivery finishes it, on
        // this launch or another. It also goes on the queued receipt and into the marker below,
        // which a drain already running reads the moment the receipt is queued.
        await acceptedReceipts.claimForHost(transaction.transactionId)
        await cacheManager.set(
            processedCacheKey,
            value: PurchaseOrchestrator.TransactionProcessingState(
                backendAccepted: false,
                storeFinalized: false,
                externallyManaged: true
            ),
            ttl: PurchaseOrchestrator.processedTransactionTtlMilliseconds
        )
        let durable = await outbox.stage(
            PurchaseOrchestrator.syncPayload(
                transaction, products: schema.products,
                intent: isRestore ? .restore : purchaseDistinctId != nil ? .purchase : nil),
            distinctId: distinctId, restoreDistinctId: restoreDistinctId,
            receipt: transaction.receiptReference, hostClaimed: true,
            purchaseDistinctId: purchaseDistinctId
        )
        if !durable {
            reportCaptureNotDurable(
                transaction.transactionId,
                reason: "it could not be written to storage; it is kept in memory and retried")
        }
        await orchestrator().retainHostOwnership(transaction)

        Task { [weak self, purchaseDistinctId] in
            await self?.deliverReportedTransaction(
                transaction, schema: schema, restoreDistinctId: restoreDistinctId,
                purchaseDistinctId: purchaseDistinctId)
        }
    }

    /// `transaction` with the JWS StoreKit verified it from on this device, which a purchase or
    /// restore claim needs. Without one the report goes out as a sync, which records the purchase
    /// for its current owner, and `TRANSACTION_SIGNATURE_UNAVAILABLE` says so.
    private func withDeviceSignature(_ transaction: ReceiptTransaction) async
        -> ReceiptTransaction
    {
        guard
            let signed = await engine.signedTransaction(
                transactionId: transaction.transactionId), !signed.isEmpty
        else {
            diagnostics.emit(
                .store, code: "TRANSACTION_SIGNATURE_UNAVAILABLE", operation: "reportTransaction",
                message:
                    "This device has no signed App Store transaction \(transaction.transactionId), so it is reported without one: Voidhash records it for the user who has it and does not move it to the current one"
            )
            return transaction
        }
        return ReceiptTransaction(
            transactionId: transaction.transactionId, productId: transaction.productId,
            purchaseDate: transaction.purchaseDate, quantity: transaction.quantity,
            originalTransactionId: transaction.originalTransactionId,
            revocationDate: transaction.revocationDate, environment: transaction.environment,
            signedTransaction: signed)
    }

    /// Reports pending purchases and current store entitlements to Voidhash.
    /// Recovery fallback when a host callback exposes no transaction values. Prefer
    /// `reportTransaction` for purchases, especially already finished consumables. In observer mode the host
    /// retains transaction ownership. Delivery failures stay queued and emit diagnostics;
    /// returning successfully does not imply server acceptance.
    ///
    /// Every receipt the scan finds is written to disk before the first is sent. The call then
    /// waits on their delivery for at most one request timeout, after which delivery carries on
    /// in the background. When it completes in time, the person is refreshed before the call
    /// returns, so a person read right after it carries what the backend just accepted.
    ///
    /// A retired client forwards the call to the client that replaced it. Before the first unlock
    /// after a reboot it returns without scanning; initialization scans once the device unlocks.
    public func syncPurchases() async throws {
        guard options.enabled else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.syncPurchases()
        case .retired, .held:
            return
        }
        let schema = try await ensureInitialized()
        try await ensureStoreConnected()
        try await orchestrator().syncPurchases(
            schema: schema, deliveryDeadline: requestTimeoutDeadline(1))
    }

    // MARK: - Identity

    /// Returns the person snapshot for the current distinct id.
    ///
    /// Cache-first: a cached snapshot is returned immediately, and a stale one triggers a
    /// background refresh this call waits on for at most the freshness budget. A snapshot is
    /// served at any age while the backend is unreachable, so entitlements survive an outage.
    ///
    /// - Parameter forceFetch: Bypasses the cached snapshot when the network is usable, waiting
    ///   for the backend's answer up to the request timeout. It asks even while an earlier
    ///   refresh's failure holds reads back, unless the server asked for the wait through
    ///   `Retry-After`. Without an answer, the cached snapshot is returned, which
    ///   ``getCurrentPersonState(forceFetch:)`` reports as stale.
    public func getCurrentPerson(forceFetch: Bool = false) async throws -> SdkPerson? {
        return try await getCurrentPersonState(forceFetch: forceFetch).value
    }

    /// ``getCurrentPerson(forceFetch:)`` with the freshness of the value it returned.
    ///
    /// Apps gating high-value content should branch on `isExpired`: the value is still the last
    /// state the backend confirmed, but it has outlived its trust window.
    ///
    /// Before the first unlock after a reboot the cached snapshot cannot be read yet, so the
    /// answer is `nil`, stale and expired, without waiting.
    public func getCurrentPersonState(forceFetch: Bool = false) async throws -> Stale<SdkPerson?> {
        guard options.enabled, !isShutDown else {
            return Stale(value: nil, reason: .noCache)
        }
        guard await loadIdentity() else {
            return Stale(value: nil, isStale: true, isExpired: true, reason: .noCache)
        }

        let distinctId = await identityStore.getDistinctId()
        let cached = await cachedPerson(distinctId: distinctId)

        if !forceFetch, let cached, !cached.isStale {
            return Stale(
                value: cached.value, isStale: false, isExpired: cached.isExpired, reason: .fresh)
        }

        guard await canReachNetwork(), isRefreshDue(.person, forced: forceFetch) else {
            try surfaceAuthFailureIfUnserved(hasCache: cached != nil)
            await refreshWhenCircuitReopens(.person)
            return Stale(
                value: cached?.value, isStale: true, isExpired: cached?.isExpired ?? true,
                reason: cached == nil ? .noCache : .refreshFailed)
        }

        let refresh = Task { try await self.refreshPerson() }
        // With a value in hand an unforced read never waits on the network longer than the
        // budget. A forced read asked for the backend's answer, and a cold one has nothing to
        // serve, so for both the request timeout is the budget. A value the refresh did not
        // confirm is stale, even when a forced read bypassed a fresh one, and so is one the
        // backend's answer does not settle yet.
        let waitsForAnswer = forceFetch || cached == nil
        let answer = await value(of: refresh, withinBudget: !waitsForAnswer)
        if case .success(let fresh?)? = answer {
            return Stale(value: fresh.person, reason: .fresh)
        }
        // `nil`: the budget ran out with the refresh still running. A refresh that settled
        // nothing (an identify still queued) or failed leaves the cached value unconfirmed.
        let reason: StaleReason = answer == nil ? .refreshInFlight : .refreshFailed
        if let cached {
            return Stale(
                value: cached.value, isStale: true, isExpired: cached.isExpired, reason: reason)
        }
        return Stale(value: nil, isStale: true, isExpired: true, reason: .noCache)
    }

    /// Drops the cached person snapshot of the current identity, so the next read asks the
    /// backend. A read already in flight does not put its answer back. ``personUpdates()`` gets
    /// `nil` until the next read answers.
    public func resetPersonCache() async {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return
        }
        let distinctId = await identityStore.getDistinctId()
        personWriteGenerations[distinctId, default: 0] += 1
        await cacheManager.delete(VoidhashClient.personCacheKey(distinctId))
        await cacheManager.delete(VoidhashClient.missingPersonCacheKey(distinctId))
        refreshBackoff[.person] = nil
        announcePerson(
            Stale(value: nil, isStale: true, isExpired: true, reason: .noCache),
            distinctId: distinctId)
        // What is cached for the identity now: nothing, until the next read answers.
        publishPerson(nil, of: distinctId)
    }

    /// The cached answer for `distinctId`: its snapshot, or the backend's confirmation that it
    /// has no person, with the freshness of the entry it came from.
    private func cachedPerson(distinctId: String) async -> Stale<SdkPerson?>? {
        if let hit = await cacheManager.get(
            VoidhashClient.personCacheKey(distinctId), as: SdkPerson.self)
        {
            return Stale(value: hit.value, isStale: hit.isStale, isExpired: hit.isExpired)
        }
        if let missing = await cacheManager.get(
            VoidhashClient.missingPersonCacheKey(distinctId), as: Bool.self)
        {
            return Stale(value: nil, isStale: missing.isStale, isExpired: missing.isExpired)
        }
        return nil
    }

    /// Fetches and caches the person for the current identity, single-flighted.
    @discardableResult
    private func refreshPerson() async throws -> PersonRefresh? {
        guard await loadIdentity() else {
            throw VoidhashClient.identityUnavailable
        }
        let distinctId = await identityStore.getDistinctId()
        let generation = personWriteGenerations[distinctId, default: 0]
        return try await personFlight.run(key: "\(generation):\(distinctId)") { [weak self] in
            guard let self else {
                return nil
            }
            return try await self.fetchAndCachePerson(distinctId: distinctId)
        }
    }

    /// Fetches the person for `distinctId` and caches the answer.
    ///
    /// - Returns: `nil` when the answer settles nothing because an identify linking an alias
    ///   onto `distinctId` is still queued, so the answer predates the merge: the backend has no
    ///   person for the id yet, or it has one while the cache holds the snapshot carried over
    ///   from that alias, which still names it. Whatever is cached keeps being served then, until
    ///   the identify's own answer replaces it.
    private func fetchAndCachePerson(
        distinctId: String, authenticationProbe: Bool = false
    ) async throws -> PersonRefresh? {
        let generation = personWriteGenerations[distinctId, default: 0]
        let headers = headerFactory.build(distinctId: distinctId)
        let person: SdkPerson?
        do {
            person = try await guarded("person.fetch", authenticationProbe: authenticationProbe) {
                [apiClient] in
                try await apiClient.getPerson(
                    headers: headers, isAuthenticationProbe: authenticationProbe)
            }
            refreshBackoff[.person] = nil
        } catch {
            backOffRefresh(.person, after: error)
            throw error
        }
        let pendingAliases = await personWrites.pendingWrites()
            .filter { $0.kind == .identify && $0.target == distinctId }
            .compactMap(\.alias)
        if !pendingAliases.isEmpty {
            guard person != nil else {
                return nil
            }
            // A person the backend already had, created on the web or another device, lacks
            // what the alias bought until the merge lands: it must not replace the snapshot that
            // carries it.
            if let cached = await cacheManager.get(
                VoidhashClient.personCacheKey(distinctId), as: SdkPerson.self),
                pendingAliases.contains(cached.value.distinctId)
            {
                return nil
            }
        }
        // A person write that went out while this request was in flight answers with the newer
        // state, which this response may predate: its caller gets it, the cache does not.
        guard personWriteGenerations[distinctId, default: 0] == generation else {
            return PersonRefresh(person: person)
        }
        // An answer for an identity signed out or switched away from meanwhile must not come
        // back into the cache that change cleared, where nothing would delete it again.
        guard await identityStore.getDistinctId() == distinctId else {
            return PersonRefresh(person: person)
        }
        if let person {
            await cachePerson(person, distinctId: distinctId)
        } else {
            // The backend says this identity has no person. Keeping the old snapshot would keep
            // serving grants for someone who no longer exists, and remembering the answer spares
            // an anonymous user a request on every read until it goes stale.
            await cacheManager.delete(VoidhashClient.personCacheKey(distinctId))
            await cacheManager.set(
                VoidhashClient.missingPersonCacheKey(distinctId),
                value: true,
                ttl: VoidhashClient.personCacheTtlMilliseconds,
                staleTime: VoidhashClient.personCacheStaleTimeMilliseconds
            )
            announcePerson(Stale(value: nil, reason: .fresh), distinctId: distinctId)
            publishPerson(nil, of: distinctId)
        }
        return PersonRefresh(person: person)
    }

    /// Switches the current identity to `externalUserId` and returns the merged person.
    ///
    /// The switch is applied locally first, so it takes effect whether or not the backend is
    /// reachable. `nil` means the backend has not confirmed the merge yet, not that it failed;
    /// use ``identifyState(externalUserId:email:name:)`` when you need to tell the two apart.
    @discardableResult
    public func identify(externalUserId: String, email: String? = nil, name: String? = nil)
        async throws -> SdkPerson?
    {
        return try await identifyState(externalUserId: externalUserId, email: email, name: name)
            .person
    }

    /// ``identify(externalUserId:email:name:)`` reporting whether the backend confirmed the merge.
    ///
    /// The identity switches locally and the identify is written to a durable queue before the
    /// request goes out, so neither an outage, a cancelled caller nor a killed process loses the
    /// merge: the SDK delivers it as soon as the backend is reachable, before any queued store
    /// receipt, across relaunches. The result is `deferred` until then, carrying the anonymous
    /// person's snapshot (served as stale) when nothing was cached for `externalUserId` yet, so a
    /// customer who bought before signing in keeps their access; the visitor's flag evaluations
    /// are carried over the same way. The call waits on Voidhash for at most 2 seconds: a slower
    /// answer is applied in the background, and the call returns `deferred`. A verdict arriving
    /// after that keeps the identity, without the merge, and is reported as
    /// `PERSON_WRITE_REJECTED`. It never throws for
    /// transport, an unreadable answer or a rejected publishable key, and it lifts a pause after
    /// a rejected key, as ``reset()`` does.
    ///
    /// A `409` from the backend means the anonymous id is already linked to another identified
    /// user. Nothing is thrown then: the identity stays `externalUserId`, without that anonymous
    /// id's history and purchases, which stay with the other user; the result is `confirmed` and
    /// a `PERSON_WRITE_REJECTED` diagnostic is emitted.
    ///
    /// The request runs outside the queue that orders identity changes, so a ``reset()`` or
    /// another identify right after this one never waits on the network.
    ///
    /// - Throws: ``VoidhashStoreError`` with `INVALID_ARGUMENT` when `externalUserId` is one the
    ///   API refuses: empty or whitespace only, longer than 255 characters (code points),
    ///   containing NUL, or starting with an anonymous prefix, `vh_anon_` or `vh:anon:`. The
    ///   identity is left unchanged. A ``VoidhashApiError`` for any other verdict the API will
    ///   repeat (a `400`) that arrives within the 2 seconds the call waits, after which the
    ///   previous identity is restored; one arriving later keeps the identity, drops the queued
    ///   identify and is reported as `PERSON_WRITE_REJECTED` instead. `CancellationError` when the
    ///   caller is cancelled: a cancel before the switch changes nothing, one after it leaves the
    ///   identify queued.
    @discardableResult
    public func identifyState(
        externalUserId: String, email: String? = nil, name: String? = nil
    ) async throws -> PersonWriteResult {
        guard options.enabled else {
            return PersonWriteResult(status: .deferred, person: nil)
        }
        guard !leavesToApp("identify") else {
            return PersonWriteResult(status: .skipped, person: try? await getCurrentPerson())
        }
        if let reason = IdentityStore.invalidDistinctIdReason(externalUserId) {
            throw VoidhashStoreError.invalidDistinctId(reason: reason)
        }
        guard !IdentityStore.isAnonymous(externalUserId) else {
            throw VoidhashStoreError.invalidDistinctId(
                reason:
                    "must not start with \(IdentityStore.anonymousDistinctIdPrefix) or \(IdentityStore.legacyAnonymousDistinctIdPrefix), which mark the SDK's anonymous ids"
            )
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.identifyState(
                externalUserId: externalUserId, email: email, name: name)
        case .retired:
            return PersonWriteResult(status: .deferred, person: nil)
        case .held:
            holdUntilStateLoads { client in
                _ = try? await client.identifyState(
                    externalUserId: externalUserId, email: email, name: name)
            }
            return PersonWriteResult(status: .deferred, person: nil)
        }
        liftAuthPause()
        let switched = identityChanges.submit {
            let result = try await self.switchIdentity(externalUserId: externalUserId, email: email, name: name)
            if self.analyticsConsentState.isImplied {
                await self.releaseTcfGrants()
            }
            return result
        }
        let identitySwitch = try await withTaskCancellationHandler {
            try await switched.value
        } onCancel: {
            switched.cancel()
        }
        switch identitySwitch {
        case .settled(let result):
            return result
        case .switched(let request):
            // The identify is on disk already: past the budget the caller learns it is deferred,
            // and its answer is applied in the background when it arrives.
            let sending = Task { try await self.sendIdentify(request) }
            trackIdentifySend(
                sending, alias: request.queued.alias, target: request.queued.target)
            guard
                let outcome = await outcomeWithinCallBudget(
                    of: sending, wait: request.callerWait)
            else {
                return PersonWriteResult(
                    status: .deferred,
                    person: await cacheManager.get(
                        Self.personCacheKey(request.queued.target), as: SdkPerson.self)?.value)
            }
            return try outcome.get()
        }
    }

    /// Remembers an identify request in flight until it settles, so a receipt drain waits for the
    /// merge it carries even after the caller of `identify` stopped waiting for it.
    private func trackIdentifySend(
        _ sending: Task<PersonWriteResult, any Error>, alias: String?, target: String
    ) {
        let id = UUID()
        identifySends[id] = (
            alias: alias,
            target: target,
            task: Task { [weak self] in
                _ = await sending.result
                await self?.forgetIdentifySend(id)
            }
        )
    }

    private func forgetIdentifySend(_ id: UUID) {
        identifySends[id] = nil
    }

    /// Waits for the identify requests in flight that link an anonymous id onto a user, when a
    /// receipt is sent under either of the two. One captured under the anonymous id must reach
    /// the backend after the merge, or it is recorded for the anonymous person alone. One sent
    /// under the user, a restore right after signing in for instance, must as well: before the
    /// merge the backend holds two people, and would share or move the purchase between them.
    /// Sends for other people are not waited for.
    private func awaitIdentifySends(linking distinctIds: Set<String>) async {
        for send in identifySends.values {
            if send.alias.map(distinctIds.contains) == true || distinctIds.contains(send.target) {
                await send.task.value
            }
        }
    }

    /// The outcome of `task` when it finishes within the awaited-call budget; `nil` past it,
    /// when `task` carries on in the background. Cancelling the caller cancels `task`.
    ///
    /// - Parameter wait: Decides between `task` and the deadline: the deadline only ends the
    ///   wait when `task` has not claimed its outcome for the caller yet; once it has, the
    ///   caller waits for it however late it lands.
    private func outcomeWithinCallBudget<Value: Sendable>(
        of task: Task<Value, any Error>, wait: CallerWait
    ) async -> Result<Value, any Error>? {
        let budget = dependencies.awaitedCallBudgetMilliseconds
        let sleep = dependencies.budgetSleep
        let deadline = Task {
            await sleep(budget)
            if !Task.isCancelled {
                _ = wait.stop()
            }
        }
        defer { deadline.cancel() }
        let outcome = await withTaskCancellationHandler {
            await firstOutcome(of: task, before: deadline)
        } onCancel: {
            task.cancel()
        }
        if outcome == nil, !wait.isStopped {
            return await VoidhashClient.outcome(of: task)
        }
        return outcome
    }

    /// The local half of an identify, applied in order with the other identity changes.
    private enum IdentitySwitch: Sendable {
        /// Nothing is left to send: the identity already was the target, or the identify joins
        /// one already queued for it.
        case settled(PersonWriteResult)
        /// The identity switched to the target; the request is the caller's to send.
        case switched(IdentifyRequest)
    }

    /// An identify applied locally whose request its caller sends.
    private struct IdentifyRequest: Sendable {
        /// The queued write, claimed so no drain sends it meanwhile.
        let queued: PersonWrite
        let previousDistinctId: String
        /// Whether the anonymous person's snapshot was carried over to the target.
        let carriedSnapshot: Bool
        /// Whether the anonymous visitor's flag evaluations were carried over to the target.
        let carriedFlags: Bool
        /// Decides whether the caller sees the answer or was told the identify is deferred; a
        /// verdict the caller no longer waits for keeps the identity the app was told it has.
        let callerWait = CallerWait()
    }

    private func switchIdentity(
        externalUserId: String, email: String?, name: String?
    ) async throws -> IdentitySwitch {
        await identityInitializationTask.value
        // A cancel that lands before the switch leaves everything as it was.
        try Task.checkCancellation()

        if options.grantConsentOnIdentify, analyticsConsentState.grantImplied() {
            // Before the switch: what was held while consent was pending is recorded under the
            // anonymous id, which the identify then links to the person.
            reportedConsentSkip.value = false
            hostEvents.emit(.consent(.granted))
            await settleAnalyticsConsent(.granted, previous: .pending, inIdentityChange: true)
        }

        let previousDistinctId = await identityStore.getDistinctId()
        let pending = await personWrites.pendingIdentify(target: externalUserId)
        let profile = IdentifiedProfile(
            distinctId: externalUserId, digest: Self.profileDigest(email: email, name: name))
        if previousDistinctId == externalUserId,
            await cacheManager.get(Self.identifiedProfileCacheKey, as: IdentifiedProfile.self)?
                .value == profile
        {
            // The same person with the same profile as the last identify, no email and no name
            // twice included: nothing to say again, whatever this launch has cached.
            // One still queued carries exactly this, and the drain delivers it.
            if pending != nil {
                kickPersonWriteDrain()
            }
            let person = await cacheManager.get(
                Self.personCacheKey(externalUserId), as: SdkPerson.self)?
                .value
            return .settled(
                PersonWriteResult(
                    status: pending == nil && person != nil ? .confirmed : .deferred,
                    person: person))
        }
        if previousDistinctId == externalUserId && email == nil && name == nil && pending == nil {
            let person = await cacheManager.get(
                Self.personCacheKey(externalUserId), as: SdkPerson.self)?
                .value
            if person != nil || lastIdentifiedId == externalUserId {
                return .settled(
                    PersonWriteResult(
                        status: person == nil ? .deferred : .confirmed, person: person))
            }
        }
        // An anonymous id is linked onto the user it becomes. Otherwise an identify still queued
        // for this user keeps its alias: a fresh one would stand in for it, and the anonymous
        // purchases behind the queued one would never be merged.
        let aliasDistinctId =
            IdentityStore.isAnonymous(previousDistinctId)
            ? previousDistinctId
            : pending?.alias
                ?? IdentityStore.anonymousDistinctIdPrefix + UUID().uuidString.lowercased()
        if let pending, pending.alias == aliasDistinctId, email == nil, name == nil {
            if previousDistinctId != externalUserId {
                await changeIdentity(
                    from: previousDistinctId,
                    samePerson: IdentityStore.isAnonymous(previousDistinctId)
                ) {
                    await identityStore.identify(distinctId: externalUserId)
                }
                await Self.invalidatePerIdentityCache(
                    previousDistinctId: previousDistinctId, in: cacheManager)
            }
            kickPersonWriteDrain()
            return .settled(
                PersonWriteResult(
                    status: .deferred,
                    person: await cacheManager.get(
                        Self.personCacheKey(externalUserId), as: SdkPerson.self)?.value))
        }

        // Local first: the app asked to be this user, and that must hold regardless of the
        // network. The write is on disk before the switch and the request, which is what makes a
        // cancelled caller or a killed process safe: the drain delivers it.
        let queued = await personWrites.enqueue(
            .identify(alias: aliasDistinctId, target: externalUserId, email: email, name: name),
            claim: true)
        await cacheManager.set(Self.identifiedProfileCacheKey, value: profile)
        await changeIdentity(
            from: previousDistinctId, samePerson: IdentityStore.isAnonymous(previousDistinctId)
        ) {
            await identityStore.identify(distinctId: externalUserId)
        }
        let carriesAnonymousState = aliasDistinctId == previousDistinctId
        let carriedSnapshot =
            carriesAnonymousState
            ? await Self.carryAnonymousSnapshot(
                from: previousDistinctId, to: externalUserId, in: cacheManager) : false
        let carriedFlags =
            carriesAnonymousState
            ? await Self.carryAnonymousFlags(
                from: previousDistinctId, to: externalUserId, in: cacheManager) : false
        return .switched(
            IdentifyRequest(
                queued: queued, previousDistinctId: previousDistinctId,
                carriedSnapshot: carriedSnapshot, carriedFlags: carriedFlags))
    }

    /// The profile of the last identify queued, kept so a repeat of it sends nothing.
    private struct IdentifiedProfile: Codable, Sendable, Equatable {
        let distinctId: String
        /// ``profileDigest(email:name:)`` of what the identify carried.
        let digest: String
    }

    /// Cache key of the ``IdentifiedProfile``. Cleared when the identity leaves that person.
    static let identifiedProfileCacheKey = "identify:profile"

    private static func profileDigest(email: String?, name: String?) -> String {
        let encoder = JSONEncoder()
        encoder.outputFormatting = [.sortedKeys]
        let canonical = (try? encoder.encode(["email": email, "name": name])) ?? Data()
        return SHA256.hash(data: canonical).map { String(format: "%02x", $0) }.joined()
    }

    /// Sends an identify switched to already, outside the identity-change queue, so a sign-out
    /// or another identify meanwhile does not wait on the network. Its answer is then applied in
    /// order with those changes.
    private func sendIdentify(_ request: IdentifyRequest) async throws -> PersonWriteResult {
        let write = request.queued
        personWriteGenerations[write.target, default: 0] += 1
        defer { personWriteGenerations[write.target, default: 0] += 1 }
        let outcome: Result<SdkPerson, any Error>
        do {
            outcome = .success(
                try await guarded("person.identify", drainsPersonWrites: false) {
                    [apiClient, headerFactory, identityTokens] in
                    // Signing in is reason enough to ask the app for a token it had none of before.
                    await identityTokens?.resume(write.target)
                    return try await apiClient.identify(
                        headers: headerFactory.build(distinctId: write.alias ?? ""),
                        body: SdkIdentifyBody(
                            distinctId: write.target, email: write.email, name: write.name)
                    )
                })
        } catch {
            outcome = .failure(error)
        }
        let result = try await identityChanges.submit {
            try await self.settleIdentify(request, outcome: outcome)
        }.value
        if case .failure = outcome, Task.isCancelled {
            throw CancellationError()
        }
        return result
    }

    /// Applies the backend's answer to an identify, unless a sign-out or another identify has
    /// moved the identity on since: the identity that change set is kept, and only the queued
    /// write and the caches of the identity left behind are settled.
    private func settleIdentify(
        _ request: IdentifyRequest, outcome: Result<SdkPerson, any Error>
    ) async throws -> PersonWriteResult {
        let target = request.queued.target
        let previousDistinctId = request.previousDistinctId
        let currentDistinctId = await identityStore.getDistinctId()
        switch outcome {
        case .success(let person):
            await personWrites.remove(request.queued)
            // Anything evaluated for the previous id would otherwise leak into the identified
            // session: flags in particular are per person.
            if currentDistinctId != previousDistinctId {
                await Self.invalidatePerIdentityCache(
                    previousDistinctId: previousDistinctId, in: cacheManager)
            }
            if currentDistinctId == target {
                lastIdentifiedId = target
                await cachePerson(person, distinctId: target)
                // The visitor's carried evaluations keep answering, stale, until the user's own
                // evaluation replaces them; dropping them now would turn every sign-in back to
                // the defaults, for good when that evaluation fails.
                Task { [weak self] in
                    _ = try? await self?.refreshFlags(keys: nil)
                }
            }
            // Traits queued behind the identify can go now.
            kickPersonWriteDrain()
            return PersonWriteResult(status: .confirmed, person: person)
        case .failure(let error as VoidhashApiError)
        where error.tag == VoidhashApiError.personAlreadyIdentifiedTag:
            // The alias belongs to another user for good. Putting it back would serve that
            // user's person here and send every later identify from it into the same refusal,
            // so the identity stays the target, without the alias's history.
            await personWrites.remove(request.queued)
            if request.carriedSnapshot {
                await cacheManager.delete(Self.personCacheKey(target))
            }
            if request.carriedFlags {
                await cacheManager.deleteByPrefix("flags:\(target):")
            }
            if currentDistinctId != previousDistinctId {
                await Self.invalidatePerIdentityCache(
                    previousDistinctId: previousDistinctId, in: cacheManager)
            }
            diagnostics.emit(
                .eviction, code: "PERSON_WRITE_REJECTED", operation: "person.identify",
                httpStatus: error.statusCode,
                message:
                    "Identified \(target) without merging the previous anonymous id, which already belongs to another identified user"
            )
            kickPersonWriteDrain()
            return PersonWriteResult(
                status: .confirmed,
                person: await cacheManager.get(Self.personCacheKey(target), as: SdkPerson.self)?
                    .value)
        case .failure(let error as VoidhashApiError)
        where (error.isVerdict || error.isLocal) && !request.callerWait.claimForCaller():
            // The app was told the identify is deferred and has moved on as this user: switching
            // the identity back under it now would be a surprise sign-out. The identity stays,
            // without the merge, as a queued identify the API refuses does.
            await personWrites.remove(request.queued)
            await forgetIdentifiedProfile(of: request.queued)
            if request.carriedSnapshot {
                await cacheManager.delete(Self.personCacheKey(target))
            }
            if request.carriedFlags {
                await cacheManager.deleteByPrefix("flags:\(target):")
            }
            if currentDistinctId != previousDistinctId {
                await Self.invalidatePerIdentityCache(
                    previousDistinctId: previousDistinctId, in: cacheManager)
            }
            diagnostics.emit(
                .eviction, code: "PERSON_WRITE_REJECTED", operation: "person.identify",
                httpStatus: error.statusCode,
                message:
                    "Identified \(target) without merging the previous anonymous id, which the API refused: \(error.message)"
            )
            throw error
        case .failure(let error as VoidhashApiError) where error.isVerdict || error.isLocal:
            // The API will never accept this alias: keeping the switch would strand the device on
            // an identity nothing else knows, serving grants that were never merged into it.
            await personWrites.remove(request.queued)
            await forgetIdentifiedProfile(of: request.queued)
            if currentDistinctId == target {
                if previousDistinctId != target {
                    await changeIdentity(
                        from: target, samePerson: IdentityStore.isAnonymous(previousDistinctId)
                    ) {
                        await identityStore.identify(distinctId: previousDistinctId)
                    }
                }
                if request.carriedSnapshot {
                    await cacheManager.delete(Self.personCacheKey(target))
                }
                if request.carriedFlags {
                    await cacheManager.deleteByPrefix("flags:\(target):")
                }
            } else if currentDistinctId != previousDistinctId {
                await Self.invalidatePerIdentityCache(
                    previousDistinctId: previousDistinctId, in: cacheManager)
            }
            throw error
        case .failure(let error):
            // Transport, an unreadable answer, a rejected key or a cancelled caller: the switch
            // holds and the queued identify is delivered by the drain.
            await personWrites.release(request.queued, after: error)
            if currentDistinctId != previousDistinctId {
                await Self.invalidatePerIdentityCache(
                    previousDistinctId: previousDistinctId, in: cacheManager)
            }
            await armPersonWriteRetry()
            return PersonWriteResult(
                status: .deferred,
                person: await cacheManager.get(Self.personCacheKey(target), as: SdkPerson.self)?
                    .value)
        }
    }

    /// Forgets the profile of an identify the API refused, so the app's next identify with it is
    /// sent, not taken for a repeat. A later identify's profile is kept.
    private func forgetIdentifiedProfile(of write: PersonWrite) async {
        let refused = IdentifiedProfile(
            distinctId: write.target,
            digest: Self.profileDigest(email: write.email, name: write.name))
        if await cacheManager.get(Self.identifiedProfileCacheKey, as: IdentifiedProfile.self)?
            .value == refused
        {
            await cacheManager.delete(Self.identifiedProfileCacheKey)
        }
    }

    /// Sets person traits, reporting whether the backend confirmed them.
    ///
    /// Traits are what the app says about the person, not what the SDK observes, so they are
    /// sent whatever the analytics consent. `$ad_data_sharing` is the exception, see
    /// ``setAdDataSharing(_:)``: agreeing needs consent, and is left out of the write without
    /// it; `false` is always queued, and a write holding nothing else reports `deferred`.
    ///
    /// A string named `email` or `name` sets the person's email or name, as
    /// ``identify(externalUserId:email:name:)`` does, instead of a trait of that name.
    ///
    /// Trait values are flat: strings, numbers, booleans or `null`; non-finite numbers are sent as
    /// `null`. When the backend cannot confirm them now (an outage, a rejected publishable key, a
    /// cancelled caller), or an identify or earlier traits for the current person are still
    /// queued, the traits are queued durably behind them and the cached person is returned,
    /// flagged `deferred`. The traits are written to that queue before the request goes out, and
    /// the call waits on Voidhash for at most 2 seconds; past that it returns `deferred` while
    /// the request carries on, and the queue delivers the traits if it fails in transit. A
    /// refusal arriving after the call returned drops them and is reported as
    /// `PERSON_WRITE_REJECTED`. Never throws for transport.
    ///
    /// Empty `attributes` send and queue nothing: the cached person is returned, `confirmed`
    /// unless a write for the current person is still queued.
    ///
    /// - Throws: ``VoidhashStoreError`` with `INVALID_ARGUMENT` when a value is an object or an
    ///   array, before anything is sent or queued. A ``VoidhashApiError`` verdict the API will
    ///   repeat for the payload.
    @discardableResult
    public func setPersonAttributesState(_ attributes: [String: JSONValue]) async throws
        -> PersonWriteResult
    {
        guard options.enabled else {
            return PersonWriteResult(status: .deferred, person: nil)
        }
        let nestedKeys = attributes.compactMap { key, value -> String? in
            switch value {
            case .array, .object:
                return key
            case .null, .bool, .number, .string:
                return nil
            }
        }
        guard nestedKeys.isEmpty else {
            throw VoidhashStoreError.invalidPersonTraits(keys: nestedKeys.sorted())
        }
        let requested = attributes
        let attributes = await settlingAdDataSharing(in: requested)
        if attributes.isEmpty,
            PersonWrite.adConsentTraits.contains(where: { requested[$0] == .bool(false) })
        {
            guard await loadIdentity() else {
                return PersonWriteResult(status: .deferred, person: nil)
            }
            return PersonWriteResult(
                status: .deferred,
                person: await cacheManager.get(
                    Self.personCacheKey(await identityStore.getDistinctId()), as: SdkPerson.self)?
                    .value)
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.setPersonAttributesState(attributes)
        case .retired:
            return PersonWriteResult(status: .deferred, person: nil)
        case .held:
            holdUntilStateLoads { client in
                _ = try? await client.setPersonAttributesState(attributes)
            }
            return PersonWriteResult(status: .deferred, person: nil)
        }

        let distinctId = await identityStore.getDistinctId()
        // Nothing to write, and the backend refuses a traits request carrying nothing for an id
        // it has not seen yet.
        guard !attributes.isEmpty else {
            // Something was asked for and consent left none of it: an agreement to ad data sharing.
            guard requested.isEmpty else {
                return PersonWriteResult(
                    status: .skipped,
                    person: await cacheManager.get(
                        Self.personCacheKey(distinctId), as: SdkPerson.self)?.value)
            }
            return PersonWriteResult(
                status: await personWrites.hasPendingWrite(for: distinctId) ? .deferred : .confirmed,
                person: await cacheManager.get(
                    Self.personCacheKey(distinctId), as: SdkPerson.self)?.value)
        }
        var revocationInFlight = false
        for trait in PersonWrite.adConsentTraits where attributes[trait] == .bool(true) {
            if await personWrites.cancelAdDataSharingRevocation(for: distinctId, trait: trait) {
                revocationInFlight = true
            }
        }
        let traits = replacingNonFiniteNumbers(in: attributes, operation: "person.traits")
        // On disk before the request goes out, so `deferred` always means queued. Traits for a
        // person with a write still queued or in flight queue behind it: sent now, they could
        // reach the backend before the identify that links the person, or be overwritten by the
        // older traits arriving after them. An agreement whose revocation a drain may be sending
        // right now is left to the drain as well, so it lands after the revocation.
        let write = PersonWrite.traits(traits, for: distinctId)
        let claimed: PersonWrite?
        if revocationInFlight {
            await personWrites.enqueue(write)
            claimed = nil
        } else {
            claimed = await personWrites.enqueueClaimingIfFirst(write)
        }
        await adConsentState.record(attributes, for: distinctId)
        guard let claimed else {
            kickPersonWriteDrain()
            return PersonWriteResult(
                status: .deferred,
                person: await cacheManager.get(
                    Self.personCacheKey(distinctId), as: SdkPerson.self)?.value)
        }

        // Past the budget the caller learns the traits are deferred; the request carries on, and
        // the drain delivers them if it fails.
        let callerWait = CallerWait()
        guard
            let outcome = await outcomeWithinCallBudget(
                of: Task {
                    try await self.sendTraits(claimed, callerWait: callerWait)
                },
                wait: callerWait)
        else {
            return PersonWriteResult(
                status: .deferred,
                person: await cacheManager.get(
                    Self.personCacheKey(distinctId), as: SdkPerson.self)?.value)
        }
        return try outcome.get()
    }

    /// Sends `claimed`, traits queued and claimed for this send, and settles the queued write:
    /// removed once applied or refused with a verdict, handed back to the drain otherwise. Traits
    /// merged into it meanwhile stay queued and go next, in order.
    ///
    /// - Parameter callerWait: Whether the caller still waits for the answer; a refusal it no
    ///   longer waits for is reported as `PERSON_WRITE_REJECTED`, since nobody sees the throw.
    private func sendTraits(
        _ claimed: PersonWrite, callerWait: CallerWait
    ) async throws -> PersonWriteResult {
        let distinctId = claimed.target
        personWriteGenerations[distinctId, default: 0] += 1
        defer { personWriteGenerations[distinctId, default: 0] += 1 }
        do {
            let person = try await guarded("person.traits", drainsPersonWrites: false) {
                [apiClient, headerFactory] in
                try await apiClient.setPersonTraits(
                    headers: headerFactory.build(distinctId: distinctId),
                    body: SdkPersonTraitsBody(attributes: claimed.traits)
                )
            }
            await personWrites.remove(claimed)
            kickPersonWriteDrain()
            // A sign-out or an identify since the traits went out owns the identity now, and
            // cleared what was cached for this one.
            if await identityStore.getDistinctId() == distinctId {
                await cachePerson(person, distinctId: distinctId)
            }
            return PersonWriteResult(status: .confirmed, person: person)
        } catch let error as VoidhashApiError
            where (error.isVerdict || error.isLocal)
            && error.tag != VoidhashApiError.personNotFoundTag
        {
            // Decided before anything is awaited, so the deadline cannot tell the caller
            // "deferred" for traits this refusal drops.
            let callerSees = callerWait.claimForCaller()
            await personWrites.remove(claimed)
            kickPersonWriteDrain()
            if !callerSees {
                diagnostics.emit(
                    .eviction, code: "PERSON_WRITE_REJECTED", operation: "person.traits",
                    httpStatus: error.statusCode,
                    message: "Dropped traits for \(distinctId) the API refused: \(error.message)")
            }
            throw error
        } catch {
            // Transport, an unreadable answer, a rejected key, a person the backend has not seen
            // yet or a cancelled caller: the traits stay queued, never lost.
            await personWrites.release(claimed, after: error)
            await armPersonWriteRetry()
            if Task.isCancelled {
                throw CancellationError()
            }
            return PersonWriteResult(
                status: .deferred,
                person: await cacheManager.get(
                    Self.personCacheKey(distinctId), as: SdkPerson.self)?.value)
        }
    }

    /// Takes `$ad_data_sharing` out of a trait write where it does not travel with the other
    /// traits, and returns the rest: a revocation is queued on its own, whatever the consent, and
    /// an agreement needs analytics consent, without which it is left out.
    private func settlingAdDataSharing(
        in attributes: [String: JSONValue]
    ) async -> [String: JSONValue] {
        var remaining = attributes
        for trait in PersonWrite.adConsentTraits where attributes[trait] != nil {
            let revoke = attributes[trait] == .bool(false)
            if revoke || (options.tcfConsent && attributes[trait] == .bool(true)) {
                await settleManualPreference(trait, revoke: revoke)
            }
            if revoke {
                remaining[trait] = nil
            } else if analyticsConsentState.value != .granted {
                remaining[trait] = nil
            }
        }
        return remaining
    }

    /// A later manual choice settles only its own pending CMP write. Withdrawals remain
    /// durable even when the client has been replaced or storage is still locked.
    private func settleManualPreference(_ trait: String, revoke: Bool) async {
        switch await writeRoute() {
        case .direct:
            _ = try? await identityChanges.submit {
                if self.options.tcfConsent,
                    var answer = await self.cacheManager.get(TcfAnswer.cacheKey, as: TcfAnswer.self)?.value,
                    answer.pending.remove(trait) != nil
                {
                    await self.cacheManager.set(TcfAnswer.cacheKey, value: answer)
                }
                if revoke {
                    let distinctId = await self.identityStore.getDistinctId()
                    await self.personWrites.enqueueAdDataSharingRevocation(
                        for: distinctId, trait: trait)
                    await self.adConsentState.record([trait: .bool(false)], for: distinctId)
                }
            }.value
            if revoke { kickPersonWriteDrain() }
        case .forward(let successor):
            await successor.settleManualPreference(trait, revoke: revoke)
        case .retired:
            guard revoke, stateLoaded.value else { return }
            let distinctId = await identityStore.getDistinctId()
            await personWrites.enqueueAdDataSharingRevocation(for: distinctId, trait: trait)
            await adConsentState.record([trait: .bool(false)], for: distinctId)
        case .held:
            holdUntilStateLoads { client in await client.settleManualPreference(trait, revoke: revoke) }
        }
    }

    /// Records whether the end user agreed to you sharing their purchases with ad platforms, as
    /// the person trait `$ad_data_sharing`. Voidhash sends a person's purchases to a Conversions
    /// API you turned on only when it is `true`.
    ///
    /// `true` is sent like any other person attribute, but only with analytics consent: without it
    /// the agreement is left out, and the call reports what an empty write does.
    /// When it is written, it also drops a revocation still queued for the person.
    ///
    /// `false` is a revocation, which analytics consent neither blocks nor discards: it is on disk
    /// when this returns, reported as `deferred`, and sent and retried in the background until
    /// Voidhash has written it, or for 48 hours while Voidhash has no such person. It records no
    /// analytics. Withdrawing analytics consent does not take the agreement back by itself, so when
    /// someone rejects everything, call this next to ``setAnalyticsConsent(_:)``.
    ///
    /// ``setPersonAttributesState(_:)`` treats `$ad_data_sharing` the same way.
    ///
    /// ``setConsent(_:)`` records this choice too, together with the others.
    @discardableResult
    public func setAdDataSharing(_ granted: Bool) async throws -> PersonWriteResult {
        return try await setPersonAttributesState([PersonWrite.adDataSharingTrait: .bool(granted)])
    }

    /// Sets person traits and returns the person the SDK now holds.
    ///
    /// Offline the traits are queued rather than lost and the cached person comes back unchanged;
    /// ``setPersonAttributesState(_:)`` reports which of the two happened and lists what it
    /// throws.
    @discardableResult
    public func setPersonAttributes(_ attributes: [String: JSONValue]) async throws -> SdkPerson? {
        return try await setPersonAttributesState(attributes).person
    }

    /// Changes the current person's attributes by what they hold: adds to numbers, changes lists,
    /// and sets or removes attributes. The whole call applies or none of it, and once, however
    /// often it has to be sent.
    ///
    /// Returns once the call is on disk. It is then sent in the background, after the writes before
    /// it, for the person who was current when it was made, also after a sign-out or an app
    /// restart, and whatever the analytics consent.
    ///
    /// - Throws: ``VoidhashStoreError`` with `INVALID_ARGUMENT` for a call Voidhash could apply to
    ///   nobody, such as one naming an attribute twice, and with `PERSON_QUEUE_FULL` while 500 calls
    ///   wait to be sent. A call that does not fit what the person holds, such as adding to a number
    ///   where they have text, is dropped when it is sent, with the `PERSON_WRITE_REJECTED`
    ///   diagnostic.
    public func updatePerson(_ operations: PersonOperations) async throws {
        if let mistake = operations.mistake {
            throw VoidhashStoreError.invalidArgument(mistake)
        }
        guard options.enabled else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.updatePerson(operations)
        case .retired:
            // Appended to the file it handed over, for the next client over it to send.
            guard stateLoaded.value else {
                return
            }
        case .held:
            holdUntilStateLoads { client in try? await client.updatePerson(operations) }
            return
        }
        let isQueued = try await identityChanges.submit { () async -> Bool in
            let distinctId = await self.identityStore.getDistinctId()
            return await self.personWrites.enqueueOperations(
                operations.json, id: UUID().uuidString, for: distinctId)
        }.value
        guard isQueued else {
            throw VoidhashStoreError(
                code: "PERSON_QUEUE_FULL",
                message:
                    "\(PersonWriteOutbox.maxQueuedOperations) person updates are waiting to be sent, so this one was not made"
            )
        }
        kickPersonWriteDrain()
    }

    /// Starts over as a fresh visitor: signs the identified person out, exactly as ``signOut()``
    /// does, and when nobody is signed in replaces the anonymous identity with a new one. Made
    /// for shared devices, a guest's "start over" and tests; an app whose own session ended
    /// calls ``signOut()``.
    ///
    /// Signing out captures `$sign_out` under the identity and session being left, with its
    /// groups, then persists a fresh anonymous distinct id, clears the groups and everything
    /// cached for the identity, and starts a new analytics session. State that is not tied to a
    /// person — the schema, remembered locations, the install marker — stays cached, so a
    /// sign-out offline does not turn the next launch into a cold start or re-report
    /// `$app_installed`. So does the analytics consent the end user decided: it belongs to the
    /// device's user, not to the identity. A consent implied by an identify
    /// (``VoidhashOptions/grantConsentOnIdentify``) returns to `pending`: the events recorded
    /// while signed in, `$sign_out` included, are sent first, waiting on Voidhash for at most 2
    /// seconds as ``flush()`` does, since the return to `pending` drops what is still queued.
    /// Without consent no `$sign_out` is captured and no new session is started.
    ///
    /// For an anonymous identity nothing is signed out: no `$sign_out` is captured and nothing
    /// is sent; the new identity and the new session are all there is.
    ///
    /// Lifts a pause after a rejected publishable key, so the next request tries the key again.
    public func reset() async {
        guard options.enabled, !leavesToApp("reset") else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return await successor.reset()
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in await client.reset() }
            return
        }
        liftAuthPause()
        _ = try? await identityChanges.submit { await self.performReset() }.value
    }

    /// Lifts the pause a rejected publishable key put on outbound traffic, as configuring the SDK
    /// again does, and as the other Voidhash SDKs do on a sign-in or sign-out. What the pause
    /// held goes now; a key still rejected pauses traffic again and is reported again.
    private func liftAuthPause() {
        guard gate.isPaused else {
            return
        }
        gate.resume()
        didSurfaceAuthFailure = false
        Task { [weak self] in
            _ = await self?.drainPendingWork(freshEvidence: false)
        }
    }

    /// Signs the identified person out; see ``reset()``, which does exactly the same for someone
    /// signed in.
    ///
    /// Does nothing while the identity is anonymous, so it is safe to call wherever the app's
    /// own session ends, however often: no `$sign_out`, no new anonymous id, the groups stay and
    /// no request is made. Use ``reset()`` to start over as a fresh visitor then.
    public func signOut() async {
        guard options.enabled, !leavesToApp("signOut") else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return await successor.signOut()
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in await client.signOut() }
            return
        }
        _ = try? await identityChanges.submit {
            guard !IdentityStore.isAnonymous(await self.identityStore.getDistinctId()) else {
                return
            }
            await self.liftAuthPause()
            await self.performReset()
        }.value
    }

    /// Leaves the current identity for a fresh anonymous one and a new analytics session. Someone
    /// signed in is signed out first: `$sign_out` is captured, and what an implied consent
    /// collected is sent before that consent ends. An anonymous visitor leaves nothing behind.
    private func performReset() async {
        await identityInitializationTask.value
        let signsOut = !IdentityStore.isAnonymous(await identityStore.getDistinctId())
        if signsOut, options.automaticLifecycleEvents {
            // Never held while consent is pending: recorded after a later grant it would name the
            // visitor who came after the person signing out.
            await settlePendingEvents()
            await analytics.capture(AutomaticEvents.signOut)
        }
        // A grant implied by signing in ends with the sign-in.
        if analyticsConsentState.isImplied {
            // What was recorded while signed in is sent before the return to pending drops it.
            // Only the analytics queue: a full flush also waits for an identify in flight, whose
            // answer is applied behind this reset.
            if signsOut {
                _ = await waitBriefly(for: Task { await self.analytics.flush() })
            }
            if analyticsConsentState.withdrawImplied() {
                hostEvents.emit(.consent(.pending))
                await settleAnalyticsConsent(.pending, previous: .granted)
            }
        }
        await analytics.clearEventProperties()
        let previousDistinctId = await identityStore.getDistinctIdFromCache()
        await cacheManager.delete(Self.identifiedProfileCacheKey)
        await changeIdentity(from: previousDistinctId ?? "", samePerson: false) {
            await identityStore.forgetDistinctId()
        }
        await redemptionLinks.forgetResults()
        if let previousDistinctId {
            await Self.invalidatePerIdentityCache(
                previousDistinctId: previousDistinctId, in: cacheManager)
        }
        if analyticsConsentState.value == .granted {
            await sessionManager.rotate()
        } else {
            await sessionManager.discard()
        }
        if options.tcfConsent {
            if let answer = TcfAnswer.read(dependencies.tcfDefaults()) {
                await applyTcf(answer, reset: true)
            } else if var previous = await cacheManager.get(TcfAnswer.cacheKey, as: TcfAnswer.self)?.value {
                previous.pending = Set(PersonWrite.adConsentTraits)
                await cacheManager.set(TcfAnswer.cacheKey, value: previous)
            }
        }
    }

    /// Returns the current distinct id, allocating an anonymous one when needed.
    ///
    /// A disabled or retired client, and one waiting for the first unlock after a reboot, returns
    /// an anonymous id of its own that is never persisted and never sent.
    public func getDistinctId() async -> String {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return inertDistinctId
        }
        return await identityStore.getDistinctId()
    }

    /// Returns the analytics session id the next captured event will carry.
    ///
    /// Sessions end after 30 minutes without a capture and on ``reset()``; reading the id does
    /// not extend the session. A disabled or retired client, one waiting for the first unlock
    /// after a reboot, and one without analytics consent have no session and return an empty
    /// string.
    public func sessionId() async -> String {
        guard options.enabled, !isShutDown, analyticsConsentState.value == .granted,
            await loadIdentity()
        else {
            return ""
        }
        return await sessionManager.peek()
    }

    // MARK: - Groups

    /// Puts the end user in a group, such as the company or workspace they use your app as part
    /// of. Every later event carries it in `$groups`, until ``resetGroups()``, ``reset()`` or
    /// ``signOut()``; it is stored on the device with the distinct id, one group per type.
    ///
    /// `properties` set the group's own properties, such as its `name` and `plan`: strings,
    /// numbers or booleans, other values are left out with a warning. They are sent as a
    /// `$groupidentify` event when given, or when the end user's group of that type changed, so
    /// the group is known before any other event names it. A group and its properties are what
    /// the app says about the end user, so they are sent whatever the analytics consent: without
    /// it the event goes out at once in a request of its own, carrying nothing but the group and
    /// the distinct id, and is neither stored nor retried. The call then waits on Voidhash for at
    /// most 2 seconds.
    ///
    /// A group type is a lower-case letter followed by up to 63 lower-case letters, digits or
    /// underscores, such as `company`, and a key has 1 to 256 characters. A call with any other is
    /// ignored with a warning.
    public func group(type: String, key: String, properties: [String: JSONValue]? = nil) async {
        guard options.enabled, !leavesToApp("group") else {
            return
        }
        if let reason = IdentityStore.invalidGroupReason(type: type, key: key) {
            warn("Ignoring group(type: \"\(type)\"): \(reason)")
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return await successor.group(type: type, key: key, properties: properties)
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in
                await client.group(type: type, key: key, properties: properties)
            }
            return
        }
        let groupSet = properties.map { groupProperties($0, type: type) }
        let calledAt = dependencies.analyticsNow()
        // In order with identity changes: a group set before a sign-out belongs to the user
        // signing out, and one set after it to the next.
        let description = GroupDescription(type: type, key: key, set: groupSet, digest: nil)
        let unsent = try? await identityChanges.submit { () -> UnsentGroupDescriptions? in
            let changed = await self.identityStore.setGroup(type: type, key: key)
            guard changed || groupSet != nil,
                !(await self.queueGroupIdentify(description, capturedAt: calledAt))
            else {
                return nil
            }
            return UnsentGroupDescriptions(
                groups: [description], distinctId: await self.identityStore.getDistinctId())
        }.value
        if let unsent {
            await sendGroupDescriptions(unsent, capturedAt: calledAt)
        }
    }

    /// Replaces every group the end user belongs to, by group type, in one call. Made to be called
    /// wherever the app learns its groups, as often as it likes: a call that changes nothing
    /// sends and stores nothing.
    ///
    /// A type missing from `groups` is left, without an event; an empty dictionary behaves like
    /// ``resetGroups()``. A `$groupidentify` event is sent for a type only when its id changed,
    /// or its properties differ from the ones this method last sent for that id. As with
    /// ``group(type:key:properties:)`` it is sent whatever the analytics consent; one whose
    /// request without consent failed is sent again by the next call.
    ///
    /// Types, ids and properties follow the rules of ``group(type:key:properties:)``: an entry
    /// with an invalid type or id is ignored with a warning, as if it were missing.
    public func setGroups(_ groups: [String: VoidhashGroup]) async {
        guard options.enabled, !leavesToApp("setGroups") else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return await successor.setGroups(groups)
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in await client.setGroups(groups) }
            return
        }
        var accepted: [String: VoidhashGroup] = [:]
        for (type, group) in groups {
            if let reason = IdentityStore.invalidGroupReason(type: type, key: group.id) {
                warn("Ignoring the group of type \"\(type)\" in setGroups: \(reason)")
                continue
            }
            accepted[type] = VoidhashGroup(
                id: group.id, properties: groupProperties(group.properties, type: type))
        }
        let calledAt = dependencies.analyticsNow()
        let replaced = accepted
        let unsent = try? await identityChanges.submit { () -> UnsentGroupDescriptions? in
            await self.identityStore.replaceGroups(replaced.mapValues(\.id))
            let sent = await self.identityStore.sentGroupDigests()
            var queued: [String: String] = [:]
            var unsent: [GroupDescription] = []
            for (type, group) in replaced.sorted(by: { $0.key < $1.key })
            where sent[type] != group.digest {
                let description = GroupDescription(
                    type: type, key: group.id,
                    set: group.properties.isEmpty ? nil : group.properties, digest: group.digest)
                if await self.queueGroupIdentify(description, capturedAt: calledAt) {
                    queued[type] = group.digest
                } else {
                    unsent.append(description)
                }
            }
            await self.identityStore.recordGroupDigests(queued)
            guard !unsent.isEmpty else {
                return nil
            }
            return UnsentGroupDescriptions(
                groups: unsent, distinctId: await self.identityStore.getDistinctId())
        }.value
        if let unsent {
            await sendGroupDescriptions(unsent, capturedAt: calledAt)
        }
    }

    /// Takes the end user out of every group; later events carry no `$groups`.
    public func resetGroups() async {
        guard options.enabled, !leavesToApp("resetGroups") else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return await successor.resetGroups()
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in await client.resetGroups() }
            return
        }
        _ = try? await identityChanges.submit { await self.identityStore.resetGroups() }.value
    }

    /// The groups the end user belongs to, by group type, as ``group(type:key:properties:)`` and
    /// ``setGroups(_:)`` set them. Empty when they belong to none, and on a disabled or retired client or one waiting
    /// for the first unlock after a reboot.
    public var groups: [String: String] {
        get async {
            guard options.enabled, !isShutDown, await loadIdentity() else {
                return [:]
            }
            return identityStore.groups
        }
    }

    /// The flat values of a group's `properties`, which a group can keep; the rest is left out
    /// with a warning.
    private func groupProperties(_ properties: [String: JSONValue], type: String)
        -> [String: JSONValue]
    {
        let kept = properties.filter { _, value in
            switch value {
            case .string, .number, .bool:
                return true
            case .null, .array, .object:
                return false
            }
        }
        if kept.count < properties.count {
            let left = properties.keys.filter { kept[$0] == nil }.sorted()
            warn(
                "Leaving out the group properties \(left.joined(separator: ", ")) of group type \"\(type)\": a group property is a string, a number or a boolean"
            )
        }
        return kept
    }

    /// A `$groupidentify` to send: a group and the properties to set on it.
    private struct GroupDescription: Sendable {
        let type: String
        let key: String
        let set: [String: JSONValue]?
        /// What ``setGroups(_:)`` records once the description is sent; `nil` from
        /// ``group(type:key:properties:)``, which records none.
        let digest: String?

        var properties: [String: JSONValue] {
            var properties: [String: JSONValue] = [
                "$group_type": .string(type), "$group_key": .string(key),
            ]
            if let set {
                properties["$group_set"] = .object(set)
            }
            return properties
        }
    }

    /// Group descriptions the analytics queue did not take, for lack of consent, and the identity
    /// they were made under.
    private struct UnsentGroupDescriptions: Sendable {
        let groups: [GroupDescription]
        let distinctId: String
    }

    /// Queues a group description as an analytics event, with consent.
    ///
    /// - Returns: `false` without consent, when the queue takes nothing and the description is
    ///   sent on its own, see ``sendGroupDescriptions(_:capturedAt:)``.
    private func queueGroupIdentify(_ group: GroupDescription, capturedAt: Double) async -> Bool {
        guard analyticsConsentState.value == .granted else {
            return false
        }
        warnIfNeverStarted("group")
        await record(
            AnalyticsClient.groupIdentifyEvent, properties: group.properties,
            capturedAt: capturedAt)
        return true
    }

    /// Sends group descriptions made without analytics consent, each in a request of its own,
    /// outside the analytics queue and the events held for a consent decision: nothing is stored
    /// and a failed request is not retried. The digest of one Voidhash accepted is recorded, so
    /// ``setGroups(_:)`` sends a failed one again.
    ///
    /// Runs outside the queue that orders identity changes, which never waits on the network,
    /// and the caller waits for it for at most the awaited-call budget.
    private func sendGroupDescriptions(
        _ unsent: UnsentGroupDescriptions, capturedAt: Double
    ) async {
        let sending = Task<Void, any Error> { [analytics, identityStore, identityChanges] in
            var recorded: [String: String] = [:]
            for group in unsent.groups {
                let sent = await analytics.sendGroupIdentify(
                    properties: group.properties, distinctId: unsent.distinctId,
                    capturedAt: capturedAt)
                if sent, let digest = group.digest {
                    recorded[group.type] = digest
                }
            }
            let digests = recorded
            guard !digests.isEmpty else {
                return
            }
            _ = try? await identityChanges.submit {
                await identityStore.recordGroupDigests(digests)
            }.value
        }
        let budget = dependencies.awaitedCallBudgetMilliseconds
        let sleep = dependencies.budgetSleep
        let deadline = Task { await sleep(budget) }
        defer { deadline.cancel() }
        _ = await firstOutcome(of: sending, before: deadline)
    }

    /// Toggles observer mode. Purchases already in flight still finish with the store.
    ///
    /// `nonisolated` so embedding hosts (the React Native engine) can flip the mode
    /// synchronously; the flag is an atomic the header factory and orchestrator already share.
    public nonisolated func setReadOnly(_ readOnly: Bool) {
        readOnlyFlag.value = readOnly
    }

    /// Whether the SDK currently runs in observer mode.
    public nonisolated var isReadOnly: Bool {
        return readOnlyFlag.value
    }

    /// Records the end user's analytics consent, and persists it so later launches start from it
    /// instead of ``VoidhashOptions/analyticsConsent``. ``reset()`` keeps it.
    ///
    /// Takes effect as soon as it is called. While consent is `denied` or `pending` no custom,
    /// screen, lifecycle or paywall event is collected, queued or sent, and every request carries
    /// `x-analytics-consent`. Withdrawing consent also drops what was
    /// collected and not sent yet, a batch in flight included, and ends the analytics session.
    /// Granting it collects from then on; nothing skipped meanwhile is replayed, except the
    /// events held under ``VoidhashOptions/analyticsWhilePending``, which a grant records first
    /// and a denial discards.
    ///
    /// The decision is the end user's own: it replaces a grant implied by an identify
    /// (``VoidhashOptions/grantConsentOnIdentify``), and a sign-out keeps it.
    ///
    /// Consent covers what the SDK observes, not what the app says about the person: purchases,
    /// restores, entitlements, ``identify(externalUserId:email:name:)``, person traits, groups and
    /// their properties, feature flags, paywalls and taking the agreement to ad data sharing back
    /// through ``setAdDataSharing(_:)`` work the same whatever the consent.
    ///
    /// ``setConsent(_:)`` records this choice too, together with the others.
    public nonisolated func setAnalyticsConsent(_ consent: AnalyticsConsent) async {
        guard !leavesToApp("setAnalyticsConsent") else { return }
        let previous = switchAnalyticsConsent(to: consent)
        await applyAnalyticsConsent(consent, previous: previous)
    }

    /// Puts `consent` in effect and returns the one it replaces. Called before the client is
    /// reached: captures and requests already queued on the actor see the new value.
    private nonisolated func switchAnalyticsConsent(to consent: AnalyticsConsent)
        -> AnalyticsConsent
    {
        let previous = analyticsConsentState.value
        analyticsConsentState.set(consent)
        if consent == .granted {
            reportedConsentSkip.value = false
        }
        if previous != consent {
            hostEvents.emit(.consent(consent))
        }
        return previous
    }

    /// The end user's analytics consent in effect: the last ``setAnalyticsConsent(_:)``, the
    /// decision persisted by an earlier launch, or ``VoidhashOptions/analyticsConsent``.
    public nonisolated var analyticsConsent: AnalyticsConsent {
        return analyticsConsentState.value
    }

    private func applyAnalyticsConsent(
        _ consent: AnalyticsConsent, previous: AnalyticsConsent
    ) async {
        guard options.enabled else {
            return
        }
        switch await writeRoute() {
        case .direct:
            await settleAnalyticsConsent(consent, previous: previous)
        case .forward(let successor):
            await successor.setAnalyticsConsent(consent)
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in
                await client.settleAnalyticsConsent(consent, previous: previous)
            }
        }
    }

    /// Brings persisted state in line with a consent decision: records the consent in effect for
    /// later launches, then either drops what analytics collected or, once granted, runs the
    /// install and update check a launch without consent skipped.
    ///
    /// A withdrawal always drops what was collected, even when consent was granted again before
    /// this ran: what was collected before it must never be sent. A grant moves the crash marker
    /// to now, since a crash from the time without consent stays unreported, as anything else
    /// skipped meanwhile does.
    private func settleAnalyticsConsent(
        _ decision: AnalyticsConsent, previous: AnalyticsConsent, inIdentityChange: Bool = false
    ) async {
        flagExposures.forgetReported()
        await cacheManager.set(
            AnalyticsConsentState.cacheKey, value: analyticsConsentState.value.rawValue)
        if analyticsConsentState.isImplied {
            await cacheManager.set(AnalyticsConsentState.impliedCacheKey, value: true)
        } else {
            await cacheManager.delete(AnalyticsConsentState.impliedCacheKey)
        }
        await pushDeliveries.refresh()
        guard decision == .granted else {
            // Unless the app separated it, ad attribution consent was withdrawn with this one.
            if adAttributionConsentState.followsAnalytics {
                await stopInstallAttribution()
            }
            if decision == .denied {
                discardPendingEvents()
            }
            crashTimeline = nil
            await cacheManager.delete(VoidhashClient.crashTimelineCacheKey)
            await discardCollectedAnalytics()
            return
        }
        // Before anything else the grant records.
        await settlePendingEvents()
        if previous != .granted, options.automaticLifecycleEvents || options.crashReports {
            await cacheManager.set(
                VoidhashClient.lastReportedCrashCacheKey, value: dependencies.analyticsNow())
            await noteCrashTimeline()
        }
        startInstallAttribution()
        // Already inside identityChanges, the caller releases them: after an identify's switch.
        if options.tcfConsent, previous != .granted, !inIdentityChange {
            _ = try? await identityChanges.submit { await self.releaseTcfGrants() }.value
        }
    }

    private func releaseTcfGrants() async {
        // The app may grant analytics before the defaults notification reaches the observer.
        if options.tcfConsent, let answer = TcfAnswer.read(dependencies.tcfDefaults()) {
            await applyTcf(answer, reset: false)
        }
    }

    /// Records the end user's answers, all at once or one by one: only the choices it names change.
    ///
    /// Analytics and ad attribution belong to the device: they take effect as soon as this is
    /// called, and stay when someone signs in or out. Ad data sharing, ad personalization and
    /// refund data belong to the person: they apply in order with identity changes, and go with a
    /// visitor into the user they sign in as. This never waits for the network.
    ///
    /// The order inside one call does not matter. Granting ad data sharing or ad personalization
    /// needs analytics consent, given before or in the same call; refund data never does. A refusal
    /// is always recorded, and sent and retried until Voidhash has it. `pending` means no answer:
    /// an agreement given on this device earlier is taken back, as is a refusal of refund data, and
    /// otherwise Voidhash is told nothing.
    ///
    /// With ``VoidhashOptions/tcfConsent``, the last answer wins, from the consent platform or from
    /// here.
    ///
    /// - Throws: ``VoidhashConsentError`` naming the choices that could not be recorded; the
    ///   others were. A call held until the device's first unlock throws nothing.
    public nonisolated func setConsent(_ choices: ConsentChoices) async throws {
        guard !leavesToApp("setConsent") else { return }
        // Both before anything is awaited, so of two calls the later one's answers hold.
        if let consent = choices.adAttribution {
            adAttributionConsentState.set(consent.adAttribution)
        }
        let previous =
            choices.analytics.map { switchAnalyticsConsent(to: $0.analytics) }
            ?? analyticsConsentState.value
        try await applyConsent(
            choices, previous: previous,
            wasAllowed: stateLoaded.value && analyticsConsentState.value == .granted)
    }

    /// Every choice in effect on this device now. The analytics and ad attribution choices are the
    /// device's, as ``analyticsConsent`` and ``adAttributionConsent`` read them: they stay when
    /// someone signs in or out. The others are what the current person answered on this device,
    /// and `pending` when it does not know: before the persisted state has loaded, for another user
    /// who signed in, after ``signOut()`` or ``reset()``, after a reinstall, and for an answer given
    /// on another device.
    public nonisolated var consent: ConsentState {
        return ConsentState(
            analytics: Consent(analyticsConsent),
            adAttribution: Consent(adAttributionConsent),
            adDataSharing: adConsentState.value(PersonWrite.adDataSharingTrait),
            adPersonalization: adConsentState.value(PersonWrite.adPersonalizationTrait),
            refundData: adConsentState.value(PersonWrite.refundDataTrait))
    }

    /// Records what ``setConsent(_:)`` put in effect.
    ///
    /// - Parameter wasAllowed: Whether analytics consent allowed an agreement when the call was
    ///   made: one that a later withdrawal stops is no failure of it.
    private func applyConsent(
        _ choices: ConsentChoices, previous: AnalyticsConsent, wasAllowed: Bool
    ) async throws {
        guard options.enabled, choices != ConsentChoices() else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.setConsent(choices)
        case .retired:
            // The refusals still have to hold on the next launch.
            if let consent = choices.adAttribution {
                await applyAdAttributionConsent(consent.adAttribution)
            }
            for choice in choices.ofPerson where choice.answer == .denied {
                if choice.trait != PersonWrite.refundDataTrait {
                    await settleManualPreference(choice.trait, revoke: true)
                } else if stateLoaded.value {
                    await settleRefundData(.denied, for: await identityStore.getDistinctId())
                }
            }
            var lost = choices.ofPerson.filter { $0.answer != .denied }.map { $0.name }
            if choices.adAttribution != nil, choices.adAttribution != .denied {
                lost.insert("adAttribution", at: 0)
            }
            if choices.analytics != nil {
                lost.insert("analytics", at: 0)
            }
            if !lost.isEmpty {
                throw VoidhashConsentError(choices: lost)
            }
            return
        case .held:
            holdUntilStateLoads { client in
                try? await client.applyConsent(choices, previous: previous, wasAllowed: wasAllowed)
            }
            return
        }
        let refused = try await identityChanges.submit {
            await self.settleConsent(choices, previous: previous, wasAllowed: wasAllowed)
        }.value
        kickPersonWriteDrain()
        if !refused.isEmpty {
            throw VoidhashConsentError(choices: refused)
        }
    }

    /// ``applyConsent(_:previous:wasAllowed:)`` in its turn among the identity changes. Returns the
    /// names of the choices analytics consent refused.
    private func settleConsent(
        _ choices: ConsentChoices, previous: AnalyticsConsent, wasAllowed: Bool
    ) async -> [String] {
        // First, so that the consent platform's agreements waiting for analytics are not released
        // where the person now answered otherwise.
        if options.tcfConsent,
            var answer = await cacheManager.get(TcfAnswer.cacheKey, as: TcfAnswer.self)?.value
        {
            let pending = answer.pending.subtracting(choices.ofPerson.map { $0.trait })
            if pending != answer.pending {
                answer.pending = pending
                await cacheManager.set(TcfAnswer.cacheKey, value: answer)
            }
        }
        if let consent = choices.analytics {
            await settleAnalyticsConsent(
                consent.analytics, previous: previous, inIdentityChange: true)
            if analyticsConsentState.value == .granted, previous != .granted {
                let adAttribution = adAttributionConsentState.value
                await releaseTcfGrants()
                // An answer of the platform read only now is older than the one given here.
                if choices.adAttribution != nil {
                    adAttributionConsentState.set(adAttribution)
                }
            }
        }
        if let consent = choices.adAttribution {
            await settleAdAttributionConsent(consent.adAttribution)
        }
        let distinctId = await identityStore.getDistinctId()
        var refused: [String] = []
        for choice in choices.ofPerson {
            if choice.trait == PersonWrite.refundDataTrait {
                await settleRefundData(choice.answer, for: distinctId)
                continue
            }
            switch choice.answer {
            case .granted:
                guard analyticsConsentState.value == .granted else {
                    if !wasAllowed {
                        refused.append(choice.name)
                    }
                    continue
                }
                let agreement: [String: JSONValue] = [choice.trait: .bool(true)]
                await personWrites.enqueuePersonTraits(agreement, for: distinctId)
                await adConsentState.record(agreement, for: distinctId)
            case .denied, .pending:
                // Voidhash is not told of `pending`: a person who never answered must stay one it
                // has no answer from. Only an agreement known here is taken back, as a refusal is.
                if choice.answer == .denied || adConsentState.value(choice.trait) == .granted {
                    await personWrites.enqueueAdDataSharingRevocation(
                        for: distinctId, trait: choice.trait)
                }
                await adConsentState.record(
                    [choice.trait: choice.answer == .denied ? .bool(false) : .null], for: distinctId)
            }
        }
        return refused
    }

    /// Queues the person's answer about sharing their purchases for a refund request. To the queue
    /// it is a trait like any other, which analytics consent neither blocks nor discards. `pending`
    /// takes back the answer known here; without one, there is nothing to tell Voidhash.
    private func settleRefundData(_ answer: Consent, for distinctId: String) async {
        let trait = PersonWrite.refundDataTrait
        guard answer != .pending || adConsentState.value(trait) != .pending else {
            return
        }
        let traits: [String: JSONValue] = [
            trait: answer == .pending ? .null : .bool(answer == .granted)
        ]
        await personWrites.enqueuePersonTraits(traits, for: distinctId)
        await adConsentState.record(traits, for: distinctId)
    }

    /// Records whether the end user agrees to Voidhash reading which ad brought this install, and
    /// persists it so later launches start from it instead of
    /// ``VoidhashOptions/adAttributionConsent``. ``reset()`` and ``signOut()`` keep it.
    ///
    /// Unless it is `granted`, no Apple Ads attribution token is fetched and Apple is not asked.
    /// Granting it attributes the install on this launch, however late: after an
    /// ``identify(externalUserId:email:name:)``, and after launches on which the consent was
    /// `pending` or `denied`. An install is read once. Taking the consent back cancels a read or a
    /// send in progress and deletes pending evidence and advertising identifiers. A previously
    /// delivered installation receives one revocation by install id. A later grant cancels an
    /// outstanding revocation and sends a full update.
    ///
    /// After this call the decision is independent of analytics consent. With analytics denied,
    /// attribution consent permits only the install reports and campaign touches.
    ///
    /// ``setConsent(_:)`` records this choice too, together with the others.
    public nonisolated func setAdAttributionConsent(_ consent: AdAttributionConsent) async {
        guard !leavesToApp("setAdAttributionConsent") else { return }
        adAttributionConsentState.set(consent)
        await applyAdAttributionConsent(consent)
    }

    /// The end user's ad attribution consent in effect: the last ``setAdAttributionConsent(_:)``,
    /// the decision persisted by an earlier launch, or ``VoidhashOptions/adAttributionConsent``.
    /// While the app has set none of them, it follows ``analyticsConsent``.
    public nonisolated var adAttributionConsent: AdAttributionConsent {
        return adAttributionConsentState.value
    }

    private func refreshTcf(_ answer: TcfAnswer) async {
        _ = try? await identityChanges.submit { await self.applyTcf(answer, reset: false) }.value
    }

    private func applyTcf(_ answer: TcfAnswer, reset: Bool) async {
        let previous = await cacheManager.get(TcfAnswer.cacheKey, as: TcfAnswer.self)?.value
        guard !isShutDown, reset || previous != answer else { return }
        if previous?.sharing != answer.sharing {
            await setAdAttributionConsent(answer.sharing ? .granted : .denied)
        }
        let applied = await answer.enqueueChanges(
            since: reset ? nil : previous, for: identityStore.getDistinctId(),
            analytics: analyticsConsentState, outbox: personWrites, adConsent: adConsentState)
        if previous != applied { await cacheManager.set(TcfAnswer.cacheKey, value: applied) }
        kickPersonWriteDrain()
    }

    private func applyAdAttributionConsent(_ consent: AdAttributionConsent) async {
        guard options.enabled else {
            return
        }
        switch await writeRoute() {
        case .direct:
            await settleAdAttributionConsent(consent)
        case .forward(let successor):
            await successor.setAdAttributionConsent(consent)
        case .retired:
            // A refusal made during the shutdown still has to hold on the next launch, which then
            // deletes a touch left behind.
            guard consent != .granted, stateLoaded.value else { return }
            await cacheManager.set(AdAttributionConsentState.cacheKey, value: consent.rawValue)
        case .held:
            holdUntilStateLoads { client in
                await client.settleAdAttributionConsent(consent)
            }
        }
    }

    /// Records the consent in effect for later launches, then stops or starts the read. Anything
    /// but a grant always stops it, even when consent was granted again before this ran.
    private func settleAdAttributionConsent(_ decision: AdAttributionConsent) async {
        await cacheManager.set(
            AdAttributionConsentState.cacheKey, value: adAttributionConsentState.value.rawValue)
        if decision != .granted {
            await stopInstallAttribution()
        }
        startInstallAttribution()
    }

    /// Cancels this launch's read and deletes a touch not delivered yet.
    private func stopInstallAttribution() async {
        installAttributionTask?.cancel()
        installAttributionTask = nil
        await launchWithdrawal.value
        await measurement.withdraw()
        await analytics.discardLinkCampaigns()
    }

    /// Starts this launch's read of install attribution, off every launch path, once the client
    /// has started and with ad attribution consent.
    private func startInstallAttribution() {
        guard options.installAttribution, let fetchToken = dependencies.adServicesToken,
            hasStarted, stateLoaded.value, !isShutDown, !dependencies.embedded,
            adAttributionConsentState.value == .granted, installAttributionTask == nil
        else {
            return
        }
        let reader = InstallMeasurement(
            fetchToken: fetchToken, session: dependencies.session,
            clock: clock, diagnostics: diagnostics)
        // A launch in the background, for a push or a task, is not someone using the app.
        let isVisible = lifecycleTracker.previousState != LifecycleTracker.background
        installAttributionTask = Task {
            [weak self, measurement, dependencies, launchWithdrawal] in
            await launchWithdrawal.value
            guard !Task.isCancelled else { return }
            await measurement.start(
                reader: reader, isVisible: isVisible,
                answered: dependencies.installAttributionAnswered,
                creditedAdChanged: { [weak self] in await self?.creditedAdChanged() })
        }
    }

    private func discardCollectedAnalytics() async {
        await measurement.discardAnalytics()
        await analytics.clearEventProperties()
        await analytics.discardQueuedEvents()
        await personWrites.discardAdDataSharingAgreements()
        await sessionManager.discard()
    }

    /// Whether analytics consent is pending and the events that happen meanwhile are held for it.
    private var holdsPendingEvents: Bool {
        return options.analyticsWhilePending == .buffer && analyticsConsentState.value == .pending
    }

    /// Whether an event that happens now is kept: recorded with consent, or held for it.
    private var collectsAnalytics: Bool {
        return analyticsConsentState.value == .granted || holdsPendingEvents
    }

    /// Records an event that happened at `capturedAt`, or holds it in memory while consent is
    /// pending and ``VoidhashOptions/analyticsWhilePending`` asks for that. Dropped otherwise
    /// without consent.
    private func record(
        _ eventName: String, properties: [String: JSONValue] = [:], capturedAt: Double,
        joinsSession: Bool = true, fromHost: Bool = false
    ) async {
        guard holdsPendingEvents else {
            await settlePendingEvents()
            await analytics.capture(
                eventName, properties: properties, capturedAt: capturedAt,
                sessionId: joinsSession ? nil : "", fromHost: fromHost)
            return
        }
        pendingEvents.append(
            PendingEvent(
                name: eventName, properties: properties, capturedAt: capturedAt,
                joinsSession: joinsSession, fromHost: fromHost))
        if pendingEvents.count > VoidhashClient.maxPendingEvents {
            pendingEvents.removeFirst()
            droppedPendingEvents += 1
        }
    }

    /// Settles what waited for a consent decision with the consent in effect now. A grant runs the
    /// install and update check a launch without consent skipped, then records the events held
    /// while consent was pending, in order, each at its own time, under the identity, groups and
    /// session of this moment; a denial discards them. Returns once those being recorded are in
    /// the queue.
    private func settlePendingEvents() async {
        switch analyticsConsentState.value {
        case .pending:
            break
        case .denied:
            discardPendingEvents()
        case .granted:
            if !pendingEvents.isEmpty || appReleaseCheckDeferred {
                reportDroppedPendingEvents()
                let events = pendingEvents
                pendingEvents = []
                // The install or update a launch without consent left to the grant comes first,
                // at the time of the earliest event it precedes.
                let checksAppRelease = appReleaseCheckDeferred
                appReleaseCheckDeferred = false
                let earlier = pendingEventsReplay
                pendingEventsReplay = Task { [analytics] in
                    await earlier?.value
                    if checksAppRelease {
                        await self.captureAppReleaseEvents(
                            appOpened: false, capturedAt: events.map(\.capturedAt).min())
                    }
                    for event in events {
                        await analytics.capture(
                            event.name, properties: event.properties, capturedAt: event.capturedAt,
                            sessionId: event.joinsSession ? nil : "", fromHost: event.fromHost)
                    }
                }
            }
        }
        if let replay = pendingEventsReplay {
            await replay.value
            if pendingEventsReplay == replay {
                pendingEventsReplay = nil
            }
        }
    }

    private func discardPendingEvents() {
        reportDroppedPendingEvents()
        pendingEvents = []
    }

    private func reportDroppedPendingEvents() {
        guard droppedPendingEvents > 0 else {
            return
        }
        diagnostics.emit(
            .eviction, code: "ANALYTICS_EVENT_DROPPED", operation: "capture",
            message:
                "Dropped the \(droppedPendingEvents) oldest event(s) captured while analytics consent was pending; it keeps \(VoidhashClient.maxPendingEvents)"
        )
        droppedPendingEvents = 0
    }

    /// Reports the first analytics call skipped since consent was last granted.
    private func reportAnalyticsConsentSkip(operation: String) {
        guard !reportedConsentSkip.exchange(true) else {
            return
        }
        diagnostics.emit(
            .consent, code: "ANALYTICS_CONSENT_DENIED", operation: operation,
            message:
                "Analytics consent is \(analyticsConsentState.value.rawValue): analytics events are not collected"
        )
    }

    // MARK: - Feature flags and analytics

    /// Evaluates feature flags for the current identity.
    ///
    /// Cache-first with a 5 minute stale window; cached results are served indefinitely while the
    /// backend is unreachable, so a flag never flips back to its default during an outage. With
    /// nothing cached the read waits at most ``FeatureFlagOptions/maxWaitMilliseconds``; the
    /// evaluation then carries on in the background and is announced through
    /// ``FeatureFlagOptions/onUpdate``. A requested key without an evaluated value is answered
    /// with its default in ``FeatureFlagOptions``, when it has one.
    ///
    /// It counts nobody in an A/B test, so it can load flags ahead of time: read a flag a test
    /// decides with ``getFeatureFlag(_:recordsExposure:)``, or call ``recordExposure(_:)`` where
    /// the flag changes something.
    ///
    /// - Parameter keys: Flag keys to evaluate; `nil` evaluates every flag.
    public func getFeatureFlags(_ keys: [String]? = nil) async throws -> [SdkFeatureFlagResult] {
        return try await getFeatureFlagsState(keys).value
    }

    /// Reads one flag as ``getFeatureFlags(_:)`` does; `nil` when it is unknown, or not evaluated
    /// yet and without a default.
    ///
    /// When an A/B test decides the flag, reading it counts the person in the test, once, from
    /// this moment. Read it where the flag changes something, or pass `recordsExposure: false` and
    /// call ``recordExposure(_:)`` there.
    public func getFeatureFlag(_ key: String, recordsExposure: Bool = true) async throws
        -> SdkFeatureFlagResult?
    {
        let flag = try await getFeatureFlags([key]).first { $0.key == key }
        if recordsExposure, let exposure = flag?.exposure {
            await report(exposure, readAt: dependencies.analyticsNow())
        }
        return flag
    }

    /// Counts the current person in the A/B test that decides a flag, from this moment. Call it
    /// where the flag changes something for them, after reading the flag with
    /// `recordsExposure: false` or among many. The test counts a person once, so calling it again
    /// is harmless.
    ///
    /// Never throws. Nothing is recorded for a flag this launch has not read or evaluated yet or
    /// no A/B test decides, nor without analytics consent: someone who refused it is in no test's
    /// results. An exposure recorded offline is sent later, with the time it was recorded at.
    public func recordExposure(_ flagKey: String) async {
        await recordExposure(flagKey, readAt: dependencies.analyticsNow())
    }

    /// ``recordExposure(_:)`` for a flag the host's app read at `readAt`.
    @_spi(VoidhashHost)
    public func recordExposure(_ flagKey: String, readAt: Double) async {
        guard options.enabled else {
            return
        }
        switch await writeRoute() {
        case .direct:
            guard flagOverrides.flags[flagKey] == nil else {
                return
            }
            let distinctId = await identityStore.getDistinctId()
            if let exposure = flagExposures.exposure(of: flagKey, for: distinctId) {
                await report(exposure, readAt: readAt)
            }
        case .forward(let successor):
            await successor.recordExposure(flagKey, readAt: readAt)
        case .retired, .held:
            return
        }
    }

    private func report(_ exposure: SdkFeatureFlagExposure, readAt: Double) async {
        guard collectsAnalytics, flagExposures.take(exposure) else {
            return
        }
        await capture(
            FlagExposureLedger.event,
            properties: [FlagExposureLedger.tokenProperty: .string(exposure.token)],
            capturedAt: readAt)
    }

    /// Evaluates flags with attributes Voidhash has not stored, such as the plan the end user just
    /// picked, for the targeting rules and A/B test audiences that name them. An attribute given
    /// here answers before the stored one of the same name; `null` counts as not set.
    ///
    /// ```swift
    /// try await voidhash.setFlagContext(["plan": .string("pro"), "seats": .number(12)])
    /// ```
    ///
    /// Each call replaces the context, and an empty one removes it. It is kept in memory only:
    /// until ``reset()``, ``signOut()``, a switch to another user or the app's next launch. It is
    /// never saved to the person, recorded with events or used for access and flows;
    /// ``setPersonAttributes(_:)`` does the first.
    ///
    /// Returns once the flags were evaluated with it, after at most
    /// ``FeatureFlagOptions/maxWaitMilliseconds``: when Voidhash cannot be reached, flags read as
    /// they last did and the next refresh uses the context.
    ///
    /// - Throws: ``VoidhashStoreError`` with `INVALID_ARGUMENT` for a context Voidhash would refuse:
    ///   up to 100 attributes, each text of up to 1024 characters, a number, a boolean or `null`,
    ///   with names that do not start with `$`.
    public func setFlagContext(_ context: [String: JSONValue]) async throws {
        let traits = try FlagContext.checked(context)
        guard options.enabled else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.setFlagContext(traits)
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in try? await client.setFlagContext(traits) }
            return
        }
        // In order with the identity changes, so the context is the person's the app had then.
        _ = try? await identityChanges.submit { await self.applyFlagContext(traits) }.value
        // A rejected key fails the app's own reads; the context is in effect all the same.
        _ = try? await readFeatureFlags(nil)
    }

    private func applyFlagContext(_ traits: [String: JSONValue]) async {
        let distinctId = await identityStore.getDistinctId()
        let context = FlagContext(traits, owner: distinctId)
        guard context?.id != flagContext(for: distinctId)?.id else {
            return
        }
        givenFlagContext = context
        let contexts = "flags:\(distinctId):context:"
        for key in await cacheManager.getCacheKeys() where key.hasPrefix(contexts) {
            guard let context, key.hasPrefix("\(contexts)\(context.id):") else {
                await cacheManager.delete(key)
                continue
            }
        }
        let stored = await storedFlags(nil, distinctId: distinctId)
        flagExposures.keep(stored?.value ?? [], keys: nil, distinctId: distinctId)
        if stored != nil {
            await announceStoredFlags()
        }
    }

    /// The context `distinctId`'s flags are evaluated with.
    private func flagContext(for distinctId: String) -> FlagContext? {
        return givenFlagContext?.owner == distinctId ? givenFlagContext : nil
    }

    /// Makes a flag read as on or off in this app, to try what it changes, until
    /// `overrideFeatureFlag(key, to: nil)`. Every way to read the flag answers with it, and reading
    /// it counts nobody in an A/B test.
    ///
    /// It works only in a debug build or with a test publishable key (`vh_pk_test_`), so a released
    /// app cannot be made to ignore its flags; elsewhere the call is ignored and reported as the
    /// `FLAG_OVERRIDE_IGNORED` diagnostic. To change a flag for one person in production, add an
    /// override for them in Studio. Kept in memory until the app's next launch, for whoever is
    /// signed in.
    public func overrideFeatureFlag(_ key: String, to isEnabled: Bool) async {
        await overrideFlag(key, to: SdkFeatureFlagResult(enabled: isEnabled, key: key))
    }

    /// Makes a flag read as on with `variant`, or as evaluated again with `nil`.
    public func overrideFeatureFlag(_ key: String, to variant: FeatureFlagVariant?) async {
        await overrideFlag(key, to: variant?.flag(key))
    }

    private func overrideFlag(_ key: String, to flag: SdkFeatureFlagResult?) async {
        guard !isShutDown else {
            await successor()?.overrideFlag(key, to: flag)
            return
        }
        guard options.enabled else {
            return
        }
        guard allowsFlagOverrides else {
            diagnostics.emit(
                .eviction, code: "FLAG_OVERRIDE_IGNORED", operation: "featureFlags.override",
                message:
                    "Ignored the override of \(key): overrides work only in a debug build or with a test publishable key (vh_pk_test_)"
            )
            return
        }
        flagOverrides.set(key, to: flag)
        await announceStoredFlags()
    }

    /// Tells the app and the host what every flag reads as now, without a new evaluation.
    private func announceStoredFlags() async {
        guard stateLoaded.value, !isShutDown else {
            return
        }
        let distinctId = await identityStore.getDistinctId()
        let stored = await storedFlags(nil, distinctId: distinctId)
        guard mayPublish(for: distinctId) else {
            return
        }
        announceFlags(
            stored ?? Stale(value: [], isStale: true, isExpired: true), keys: nil,
            distinctId: distinctId)
    }

    private func announceFlags(
        _ evaluation: Stale<[SdkFeatureFlagResult]>, keys: [String]?, distinctId: String
    ) {
        let state = evaluation.map { flagOverrides.applied(to: $0, keys: keys) }
        options.featureFlags.onUpdate?(keys, state.value)
        if let identity = intake.currentIdentity, identity.distinctId == distinctId {
            hostEvents.emit(
                .flags(
                    VoidhashFlagsAnswer(
                        distinctId: distinctId, generation: identity.generation, keys: keys,
                        state: state)))
        }
    }

    /// ``getFeatureFlags(_:)`` with the freshness of the values it returned.
    ///
    /// Before the first unlock after a reboot the cached flags cannot be read yet, so the answer is
    /// an empty list, stale and expired, without waiting.
    public func getFeatureFlagsState(_ keys: [String]? = nil) async throws -> Stale<
        [SdkFeatureFlagResult]
    > {
        return try await readFeatureFlags(keys).map { flags in
            options.featureFlags.completing(
                flagOverrides.applied(to: flags, keys: keys), keys: keys)
        }
    }

    /// The evaluation of `keys` cached for `distinctId` and the context in effect; without one, what
    /// was evaluated for them before the context, as a stale value: an outage must not turn their
    /// flags back to the defaults.
    private func storedFlags(_ keys: [String]?, distinctId: String) async -> Stale<
        [SdkFeatureFlagResult]
    >? {
        let context = flagContext(for: distinctId)
        if let stored = await storedFlags(keys, distinctId: distinctId, context: context) {
            return stored
        }
        guard context != nil else {
            return nil
        }
        return await storedFlags(keys, distinctId: distinctId, context: nil).map {
            Stale(value: $0.value, isStale: true, isExpired: $0.isExpired)
        }
    }

    private func storedFlags(
        _ keys: [String]?, distinctId: String, context: FlagContext?
    ) async -> Stale<[SdkFeatureFlagResult]>? {
        let exact = await cacheManager.get(
            VoidhashClient.flagsCacheKey(
                distinctId: distinctId, keys: keys, contextId: context?.id),
            as: [SdkFeatureFlagResult].self)
        // The full evaluation answers a subset too unless the subset is newer: the carried copy
        // of a visitor's subset must not outlive the user's own evaluation.
        if let keys, !keys.isEmpty,
            let all = await cacheManager.get(
                VoidhashClient.flagsCacheKey(
                    distinctId: distinctId, keys: nil, contextId: context?.id),
                as: [SdkFeatureFlagResult].self),
            exact.map({ all.createdAt >= $0.createdAt }) ?? true
        {
            return Stale(
                value: all.value.filter { keys.contains($0.key) },
                isStale: needsRefresh(all), isExpired: all.isExpired)
        }
        return exact.map {
            Stale(value: $0.value, isStale: needsRefresh($0), isExpired: $0.isExpired)
        }
    }

    /// Reads flags as evaluated, before overrides and defaults. When another context takes effect
    /// meanwhile, the read answers for that one.
    private func readFeatureFlags(_ keys: [String]?) async throws -> Stale<[SdkFeatureFlagResult]>
    {
        let before = givenFlagContext
        let read = try await readFlagsInContext(keys)
        let after = givenFlagContext
        // A switch to somebody else changes the context too; the read was for the one before.
        guard before?.id != after?.id, let owner = (before ?? after)?.owner,
            after == nil || after?.owner == owner,
            await identityStore.getDistinctId() == owner
        else {
            return read
        }
        return try await readFeatureFlags(keys)
    }

    private func readFlagsInContext(
        _ keys: [String]?
    ) async throws -> Stale<[SdkFeatureFlagResult]> {
        guard options.enabled, !isShutDown else {
            return Stale(value: [])
        }
        guard await loadIdentity() else {
            return Stale(value: [], isStale: true, isExpired: true)
        }

        let distinctId = await identityStore.getDistinctId()
        let context = flagContext(for: distinctId)
        let cached = await storedFlags(keys, distinctId: distinctId, context: context)
        // Evaluated before the context was given: it only stands in while Voidhash does not answer.
        let standIn =
            cached == nil && context != nil
            ? await storedFlags(keys, distinctId: distinctId, context: nil) : nil
        if let shown = cached ?? standIn, flagContext(for: distinctId)?.id == context?.id {
            flagExposures.keep(shown.value, keys: keys, distinctId: distinctId)
        }

        if let cached, !cached.isStale {
            return Stale(value: cached.value, isStale: false, isExpired: cached.isExpired)
        }

        guard await canReachNetwork(), isRefreshDue(.flags) else {
            let answeredByDefaults =
                keys?.contains { options.featureFlags.defaultFlag($0) != nil } ?? false
            let served = cached ?? standIn
            try surfaceAuthFailureIfUnserved(hasCache: served != nil || answeredByDefaults)
            await refreshWhenCircuitReopens(.flags(keys))
            return Stale(
                value: served?.value ?? [], isStale: true, isExpired: served?.isExpired ?? true)
        }

        let refresh = Task { try await self.refreshFlags(keys: keys) }
        if cached != nil, case .success(let fresh)? = await value(of: refresh, withinBudget: true) {
            return Stale(value: fresh)
        }
        if let cached {
            return Stale(value: cached.value, isStale: true, isExpired: cached.isExpired)
        }
        // Nothing to serve: wait for the evaluation, but no longer than the app allows. It keeps
        // running, lands in the cache and is announced through `onUpdate`.
        // A wait past the request timeout could only end with it; a negative one waits none.
        let requestTimeout = dependencies.session.configuration.timeoutIntervalForRequest * 1000
        let configuredWait = options.featureFlags.maxWaitMilliseconds
        let maxWait =
            configuredWait.isFinite ? min(max(configuredWait, 0), requestTimeout) : requestTimeout
        let sleep = dependencies.budgetSleep
        let deadline = Task { await sleep(maxWait) }
        defer { deadline.cancel() }
        if case .success(let fresh)? = await firstOutcome(of: refresh, before: deadline) {
            return Stale(value: fresh)
        }
        return Stale(
            value: standIn?.value ?? [], isStale: true, isExpired: standIn?.isExpired ?? true)
    }

    @discardableResult
    private func refreshFlags(keys: [String]?) async throws -> [SdkFeatureFlagResult] {
        guard await loadIdentity() else {
            throw VoidhashClient.identityUnavailable
        }
        let distinctId = await identityStore.getDistinctId()
        let context = flagContext(for: distinctId)
        let cacheKey = VoidhashClient.flagsCacheKey(
            distinctId: distinctId, keys: keys, contextId: context?.id)
        return try await flagsFlight.run(key: cacheKey) { [weak self] in
            guard let self else {
                return []
            }
            return try await self.fetchAndCacheFlags(
                distinctId: distinctId, keys: keys, context: context, cacheKey: cacheKey)
        }
    }

    private func fetchAndCacheFlags(
        distinctId: String, keys: [String]?, context: FlagContext?, cacheKey: String
    ) async throws -> [SdkFeatureFlagResult] {
        let headers = headerFactory.build(distinctId: distinctId)
        let response: SdkFeatureFlagsResponse
        let creditedAt = targetingChangedAt
        let askedAt = clock.monotonicNow()
        do {
            let attribution = await measurement.targeting
            response = try await guarded("flags.evaluate") { [apiClient] in
                try await apiClient.evaluateFlags(
                    headers: headers, flagKeys: keys, attribution: attribution,
                    reportsExposure: true, context: context?.traits)
            }
            refreshBackoff[.flags] = nil
        } catch {
            backOffRefresh(.flags, after: error)
            throw error
        }
        // An evaluation for an identity signed out meanwhile must neither come back into the
        // cache that sign-out cleared nor be announced for the user who is signed in now.
        guard await identityStore.getDistinctId() == distinctId else {
            return response.flags
        }
        // Nor may one made in a context that was replaced meanwhile, except into the cache when it
        // was made without any: it stays the person's, for when there is none again.
        let isCurrent = flagContext(for: distinctId)?.id == context?.id
        guard isCurrent || context == nil else {
            return response.flags
        }
        if isCurrent {
            flagExposures.keep(response.flags, keys: keys, distinctId: distinctId)
        }
        await cacheManager.set(
            cacheKey,
            value: response.flags,
            staleTime: staleTime(
                VoidhashClient.flagsCacheStaleTimeMilliseconds, askedAt: askedAt, creditedAt: creditedAt)
        )
        // The identity or the context may have switched while the cache was written.
        guard mayPublish(for: distinctId), flagContext(for: distinctId)?.id == context?.id else {
            return response.flags
        }
        announceFlags(
            Stale(value: response.flags, reason: .fresh), keys: keys, distinctId: distinctId)
        return response.flags
    }

    /// Queues an analytics event. Dropped while analytics consent is not granted, unless consent
    /// is pending and ``VoidhashOptions/analyticsWhilePending`` holds events for it. The name is
    /// trimmed; a blank one is ignored and reported as `ANALYTICS_EVENT_INVALID`.
    public func capture(_ eventName: String, properties: [String: JSONValue] = [:]) async {
        await capture(eventName, properties: properties, happenedAt: nil)
    }

    /// ``capture(_:properties:)`` for an event that happened at `timestamp`, such as one your app
    /// recorded while it did not run the SDK.
    ///
    /// The time is by the device's clock, which Voidhash corrects when it is wrong. A time in the
    /// future becomes now, and Voidhash stores an event at most 24 hours before it arrives; both
    /// are reported as `EVENT_TIMESTAMP_ADJUSTED`. An event more than 30 minutes old belongs to no
    /// session. The event is recorded for the end user of now, with the groups and defaults of now.
    public func capture(
        _ eventName: String, properties: [String: JSONValue] = [:], timestamp: Date
    ) async {
        await capture(eventName, properties: properties, happenedAt: timestamp)
    }

    private func capture(
        _ eventName: String, properties: [String: JSONValue], happenedAt timestamp: Date?
    ) async {
        guard options.enabled else {
            return
        }
        guard collectsAnalytics else {
            reportAnalyticsConsentSkip(operation: "capture")
            return
        }
        warnIfNeverStarted("capture")
        let now = dependencies.analyticsNow()
        let capturedAt =
            timestamp.map {
                resolveEventTime($0, of: eventName, now: now, diagnostics: diagnostics)
            } ?? now
        await capture(
            eventName, properties: properties, capturedAt: capturedAt,
            joinsSession: VoidhashClient.joinsSession(capturedAt, now: now))
    }

    /// Whether an event of `capturedAt` belongs to the session of now: not when it is older than a
    /// session without activity lasts.
    private static func joinsSession(_ capturedAt: Double, now: Double) -> Bool {
        return now - capturedAt <= AnalyticsSessionManager.inactivityTimeoutMilliseconds
    }

    /// Starts measuring how long something takes. ``VoidhashEventTimer/capture(_:)`` records
    /// `eventName` with the time since this call as `$duration`, in milliseconds, and
    /// ``VoidhashEventTimer/cancel()`` drops it.
    ///
    /// The clock is monotonic, so a changed device clock does not matter, and it counts all the
    /// time that passes, also while your app is in the background or the device sleeps. A timer
    /// does not survive the process. Nothing is recorded before its `capture`, which counts as any
    /// other event then, under the identity and the analytics consent of that moment.
    public nonisolated func startTimer(_ eventName: String) -> VoidhashEventTimer {
        return VoidhashEventTimer(clock: clock) { properties in
            await self.capture(eventName, properties: properties)
        }
    }

    /// Queues an event that happened at `capturedAt`: here, on the client that replaced this one,
    /// or once persisted state has loaded.
    private func capture(
        _ eventName: String, properties: [String: JSONValue], capturedAt: Double,
        joinsSession: Bool = true, fromHost: Bool = false
    ) async {
        switch await writeRoute() {
        case .direct:
            await record(
                eventName, properties: properties, capturedAt: capturedAt,
                joinsSession: joinsSession, fromHost: fromHost)
        case .forward(let successor):
            await successor.capture(
                eventName, properties: properties, capturedAt: capturedAt,
                joinsSession: joinsSession, fromHost: fromHost)
        case .retired:
            return
        case .held:
            holdUntilStateLoads(isCapture: true) { client in
                await client.capture(
                    eventName, properties: properties, capturedAt: capturedAt,
                    joinsSession: joinsSession, fromHost: fromHost)
            }
        }
    }

    /// Reports an error the app handled itself, as an `$error` event Voidhash groups into issues.
    ///
    /// ```swift
    /// do { try await checkout() } catch { voidhash.captureError(error) }
    /// ```
    ///
    /// It holds the error's type, what it says of itself, where it was reported and up to three
    /// underlying errors, but not the values the error carries. Credentials, email addresses and
    /// similar are removed from its texts on the device. An error that repeats is sent five times
    /// and then once a minute, with a count of those left out. Dropped while analytics consent is
    /// not granted, like ``capture(_:properties:)``. Never blocks.
    ///
    /// - Parameters:
    ///   - properties: Sent with the error. Leave personal data out.
    ///   - fingerprint: Groups the error with every other of the same fingerprint, for errors
    ///     Voidhash groups too finely or too coarsely.
    public nonisolated func captureError(
        _ error: any Error, properties: [String: JSONValue] = [:],
        level: VoidhashErrorLevel = .error, fingerprint: String? = nil,
        fileID: String = #fileID, function: String = #function, line: UInt = #line
    ) {
        guard options.enabled else {
            return
        }
        let now = dependencies.analyticsNow()
        let report = ErrorReport(error, fileID: fileID, function: function, line: line)
        guard let omitted = errorLimiter.admit(fingerprint ?? report.limitKey, now: now) else {
            return
        }
        let properties = report.properties(
            properties, level: level, fingerprint: fingerprint, omitted: omitted)
        // In call order, as an error is reported from anywhere.
        lifecycleQueue.enqueue { await self.recordError(properties, capturedAt: now) }
    }

    private func recordError(_ properties: [String: JSONValue], capturedAt: Double) async {
        guard collectsAnalytics else {
            reportAnalyticsConsentSkip(operation: "captureError")
            return
        }
        warnIfNeverStarted("captureError")
        await capture(ErrorReport.event, properties: properties, capturedAt: capturedAt)
    }

    /// Reports that the end user opened a notification, as `$push_opened` naming its send. Call it
    /// from your own notification handling, with the opened notification's `userInfo`:
    ///
    /// ```swift
    /// func userNotificationCenter(
    ///     _ center: UNUserNotificationCenter, didReceive response: UNNotificationResponse
    /// ) async {
    ///     voidhash.trackPushOpened(userInfo: response.notification.request.content.userInfo)
    /// }
    /// ```
    ///
    /// An app that hands its notifications to ``VoidhashPush`` does not need this. A notification
    /// not sent through Voidhash is ignored, and so is one whose open was recorded before. Dropped
    /// while analytics consent is not granted.
    public nonisolated func trackPushOpened(userInfo: [AnyHashable: Any]) {
        guard let sendId = userInfo[PushOpenedEvent.sendIdDataKey] as? String,
            !sendId.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty
        else {
            return
        }
        let openedAt = dependencies.analyticsNow()
        // In call order, behind the lifecycle transitions reported before it: a task per report
        // could let another notification's report in between two reports of the same one, and
        // the duplicate check would then count it twice.
        lifecycleQueue.enqueue {
            await self.capturePushOpened(sendId: sendId, actionId: nil, openedAt: openedAt)
        }
    }

    /// Records the open and gives it to ``VoidhashPush/opened()``, each once.
    nonisolated func pushOpened(_ push: PushOpened, deliveredAt: Double, openedAt: Double) {
        // Also of a push that no extension told of: an app without one, or one iOS didn't run.
        pushArrived(push.message, at: deliveredAt)
        lifecycleQueue.enqueue {
            await self.capturePushOpened(
                sendId: push.id, actionId: push.actionId, openedAt: openedAt)
            await self.writeWhenLoaded { client in
                guard await client.pushHandling.opens.claimDelivery(push.id) else { return }
                client.pushHandling.opened.yield(push)
            }
        }
    }

    /// Reports that this device got a push.
    nonisolated func pushArrived(_ message: PushMessage, at time: Double) {
        if message.isInInbox {
            lifecycleQueue.enqueue {
                await self.writeWhenLoaded { client in await client.inboxMessages.arrived() }
            }
        }
        guard let deliveryId = message.deliveryId else { return }
        lifecycleQueue.enqueue {
            await self.writeWhenLoaded { client in
                await client.pushDeliveries.arrived(deliveryId, at: time)
            }
        }
    }

    private func capturePushOpened(sendId: String, actionId: String?, openedAt: Double) async {
        guard options.enabled else {
            return
        }
        guard collectsAnalytics else {
            reportAnalyticsConsentSkip(operation: "trackPushOpened")
            return
        }
        warnIfNeverStarted("trackPushOpened")
        await writeWhenLoaded { client in
            guard await client.pushHandling.opens.claimRecord(sendId) else { return }
            var properties: [String: JSONValue] = [
                PushOpenedEvent.sendIdProperty: .string(sendId)
            ]
            properties[PushOpenedEvent.actionIdProperty] = actionId.map(JSONValue.string)
            await client.capture(
                AutomaticEvents.pushOpened, properties: properties, capturedAt: openedAt)
        }
    }

    /// Sends everything queued: identify and person-trait writes, then store receipts waiting for
    /// the backend, then analytics events.
    ///
    /// A flush is a request to resume traffic now: it gives a circuit breaker that stopped
    /// requests after an outage its probe, probes a pause after a rejected publishable key when
    /// the last probe was at least a minute ago, and sends queued work without waiting out the
    /// retry backoff. A server's `Retry-After` is still honoured, and a receipt Voidhash refused
    /// for good waits for the next launch, six hours or ``restorePurchases()``.
    ///
    /// Never throws: an unreachable backend leaves everything on disk. The returned status
    /// describes the analytics queue; ``pendingTransactionCount()`` reports the receipts. Only
    /// one analytics flush runs at a time; concurrent callers join the running one.
    ///
    /// Waits on Voidhash for at most 2 seconds. When the backend is slower than that, the call
    /// returns with what is still queued reported as `pending`, and the delivery carries on in
    /// the background. One flush sends at most ``AnalyticsClient/maxBatchesPerFlush`` analytics
    /// batches; the periodic flush sends the rest.
    @discardableResult
    public func flush() async -> FlushStatus {
        guard options.enabled else {
            return FlushStatus(flushed: 0, pending: 0)
        }
        switch await writeRoute() {
        case .direct:
            return await waitBriefly(
                for: Task {
                    await self.breaker.halfOpenAll()
                    await self.probeAuthPauseIfDue()
                    return await self.drainPendingWork(freshEvidence: true)
                })
        case .forward(let successor):
            return await successor.flush()
        case .retired:
            return FlushStatus(flushed: 0, pending: 0)
        case .held:
            return FlushStatus(
                flushed: 0, pending: 0,
                lastError: "Persisted state is unreadable until the device is unlocked")
        }
    }

    /// Sends everything queued and returns how much is left, for code the system stops as soon as
    /// it returns: a widget's timeline, an App Intent, a share extension, a background task.
    ///
    /// Unlike ``flush()``, which waits 2 seconds and sends a part, this waits until nothing is
    /// queued, nothing more gets through, or `timeout` seconds passed. Everything is stored on
    /// the device first, so what is left goes out later: the next time this extension or, with
    /// ``VoidhashOptions/appGroup``, the app runs.
    ///
    /// - Returns: Events, person changes and receipts Voidhash has not accepted yet.
    @discardableResult
    public func flushBeforeExit(timeout: TimeInterval = 5) async -> Int {
        guard options.enabled else { return 0 }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return await successor.flushBeforeExit(timeout: timeout)
        case .retired:
            return 0
        case .held:
            return heldWrites.count
        }
        await drainIntake()
        await analytics.persist()
        let runner = dependencies.backgroundTaskRunner
        let delivery = Task<Void, any Error> {
            await runner.run("com.voidhash.flush-before-exit") {
                await self.deliverEverything()
            }
        }
        let sleep = dependencies.budgetSleep
        let deadline = Task { await sleep(max(0, timeout) * 1000) }
        defer { deadline.cancel() }
        _ = await firstOutcome(of: delivery, before: deadline)
        return await undeliveredCount()
    }

    /// Drains the queues until they are empty or a pass sent nothing.
    private func deliverEverything() async {
        await breaker.halfOpenAll()
        await probeAuthPauseIfDue()
        var left = await undeliveredCount()
        while left > 0, !Task.isCancelled {
            await drainPendingWork(freshEvidence: true)
            let now = await undeliveredCount()
            guard now < left else { return }
            left = now
        }
    }

    private func undeliveredCount() async -> Int {
        let writes = await personWrites.pendingWrites().count
        let receipts = await outbox.pendingCount()
        return await analytics.queueLength() + writes + receipts
    }

    /// Captures a `$screen` event for a screen the SDK cannot see on its own (custom
    /// navigation, onboarding steps, pager pages).
    ///
    /// Every call is a new screen instance, so calling it twice with the same name emits twice.
    /// The name is trimmed; a blank one is ignored and reported as `ANALYTICS_EVENT_INVALID`.
    /// `properties` are merged under the reserved `$screen_*` properties. Dropped while
    /// analytics consent is not granted.
    public func screen(_ name: String, properties: [String: JSONValue] = [:]) async {
        guard options.enabled else {
            return
        }
        let name = name.trimmingCharacters(in: .whitespacesAndNewlines)
        guard !name.isEmpty else {
            diagnostics.emit(
                .eviction, code: "ANALYTICS_EVENT_INVALID", operation: "analytics.screen",
                message: "Ignored a screen with a blank name")
            warn("Ignored a screen with a blank name")
            return
        }
        guard collectsAnalytics else {
            reportAnalyticsConsentSkip(operation: "screen")
            return
        }
        if isShutDown {
            await successor()?.screen(name, properties: properties)
            return
        }
        manualScreenCounter += 1
        let view = ScreenView(
            identity: "manual:\(name):\(manualScreenCounter)", name: name, source: .manual)
        await trackScreen(view, properties: properties)
    }

    /// Retires the client. ``Voidhash/configure(publishableKey:options:)`` calls this on the
    /// client it replaces.
    ///
    /// Ends the StoreKit connection and stops lifecycle and connectivity observation and every
    /// background loop, then waits for the identity load, the startup events and queue work in
    /// flight and writes the analytics queue, the queued person writes and the receipt outbox
    /// through, so a client configured over the same storage starts from everything this one
    /// held. Calling it again waits for the first call.
    ///
    /// A retired client does no work of its own. Writes (`capture`, `screen`, `identify`,
    /// `setPersonAttributes`, `reset`, `flush`, `reportTransaction`, `syncStoreTransaction`,
    /// `restorePurchases`, `syncPurchases`) go to ``Voidhash/shared`` when it is enabled and uses
    /// the same publishable key and API origin. Otherwise a reported transaction is still
    /// captured durably for the next client over this storage, and other writes do nothing. Reads
    /// return the same inert values as a disabled client.
    public func shutdown() async {
        if let shutdownTask {
            return await shutdownTask.value
        }
        retirement.value = true
        guard options.enabled else {
            return
        }
        let task = Task { await self.retire() }
        shutdownTask = task
        await task.value
    }

    private func retire() async {
        #if os(iOS)
            await previewDevice.shutdown()
        #endif
        personBroadcaster.finish()
        transactionBroadcaster.finish()
        purchaseIntentBroadcaster.finish()
        pushHandling.opened.finish()
        for task in appStoreEvents {
            task.cancel()
        }
        appStoreEvents = []
        // A retired client is no way to keep a flow: the one on screen is closed and one still
        // loading is not shown. Not waited for: handing the storage over must not depend on
        // how long a flow takes to leave the screen. Its images are no longer fetched ahead.
        Task { [flowCoordinatorStorage, flowImageStore] in
            await flowImageStore?.stopPrefetching()
            await flowCoordinatorStorage?.shutDown()
        }
        initializationTask?.cancel()
        // Ends a wait for protected data: the replacing client loads the persisted state.
        identityInitializationTask.cancel()
        tcfObservation?.cancel()
        await tcfObservation?.value
        scheduler.stop()
        grantRefreshes?.cancel()
        installAttributionTask?.cancel()
        lifecycleSubscription?.cancel()
        lifecycleSubscription = nil
        crashSubscription?.cancel()
        crashSubscription = nil
        connectivitySubscription?.cancel()
        connectivitySubscription = nil
        if let storeConnectionTask {
            _ = try? await storeConnectionTask.value
        }
        if storeConnected {
            storeConnected = false
            _ = try? await engine.endConnection()
        }
        // The identity being loaded and the startup events being captured end before the
        // storage changes hands: a replacement that read it in between would make a second
        // anonymous id on a fresh install, and report the install twice. Neither waits on the
        // network, and the cancel above ended a wait for protected data.
        await identityInitializationTask.value
        await startupWrites?.value
        // Every loop, timer and queue the client owns stops here, before the replacement reads
        // the storage they share.
        deviceRefresh?.cancel()
        await launchWithdrawal.value
        await measurement.shutdown()
        await pushRegistration.shutdown()
        await pushTopics.shutdown()
        await pushDeliveries.shutdown()
        await redemptionLinks.shutdown()
        await inboxMessages.shutdown()
        await pushStart?.value
        await deviceRefresh?.value
        await installAttributionTask?.value
        await analytics.retire()
        await personWrites.retire()
        await outbox.retire()
        await acceptedReceipts.retire()
        // Events still held for a consent decision go to the client that replaced this one, which
        // holds, records or drops them by its own consent. Not waited for: that client reads its
        // storage only once this retirement has finished.
        if !pendingEvents.isEmpty, let successor = successor() {
            let events = pendingEvents
            pendingEvents = []
            Task {
                for event in events {
                    await successor.capture(
                        event.name, properties: event.properties, capturedAt: event.capturedAt,
                        joinsSession: event.joinsSession, fromHost: event.fromHost)
                }
            }
        }
    }

    // MARK: - Screen tracking

    /// Feeds a view through the screen tracker and captures `$screen` when it is a new screen.
    func trackScreen(_ view: ScreenView, properties: [String: JSONValue] = [:]) async {
        let now = dependencies.analyticsNow()
        guard options.enabled, !isShutDown, collectsAnalytics,
            let screenProperties = screenTracker.transition(view, now: now)
        else {
            return
        }
        await capture(
            AutomaticEvents.screen,
            properties: properties.merging(screenProperties) { _, reserved in reserved },
            capturedAt: now)
    }

    /// Entry point of the UIKit swizzle; applies the automatic-capture filter first.
    func trackAutomaticScreen(_ descriptor: ScreenControllerDescriptor) async {
        guard options.screenTracking.automatic,
            let view = ScreenControllerDescriptor.screenView(
                for: descriptor, suppressHostingControllers: screenTracker.hasSwiftUIScreen)
        else {
            return
        }
        await trackScreen(view)
    }

    // MARK: - Store actions

    /// Shows the App Store's subscription management, opened on the subscription group of
    /// `product` from iOS 17.
    ///
    /// The person is refreshed after the sheet closes, and twice shortly after, so a change the
    /// user made there shows once the App Store has told Voidhash.
    public func showManageSubscriptions(product: VoidhashProduct? = nil) async throws {
        guard options.enabled, !isShutDown else {
            return
        }
        try await engine.showManageSubscriptions(
            subscriptionGroupId: product?.subscription?.groupId)
        scheduleGrantRefresh()
    }

    /// Shows the App Store's sheet for redeeming an offer code.
    ///
    /// From iOS 27 the sheet hands the transaction of the code redeemed back, which is sent to
    /// Voidhash and finished like a purchase, and returned. Before that the transaction arrives
    /// through the store observer and ``transactionUpdates()``, and this returns `nil`, as it does
    /// when the user closes the sheet. Needs iOS 16.
    @discardableResult
    public func presentCodeRedemption() async throws -> VoidhashTransaction? {
        guard options.enabled, !isShutDown else {
            return nil
        }
        try await ensureStoreConnected()
        guard let storeTransaction = try await engine.presentCodeRedemption() else {
            return nil
        }
        // The schema names the product redeemed; a device without one fetches it first.
        let schema = try await resolvedSchemaForProducts()
        let synced =
            (try? await orchestrator().processTransaction(
                ReceiptTransaction(storeTransaction: storeTransaction), schema: schema)) == true
        if synced {
            scheduleGrantRefresh()
        }
        let transaction = VoidhashTransaction(storeTransaction, schema: schema)
        announceTransaction(VoidhashTransactionUpdate(transaction: transaction, synced: synced))
        return transaction
    }

    /// The App Store storefront the user buys in: its country as ISO 3166-1 alpha-2, and from
    /// iOS 17 its currency. `nil` when the App Store cannot say, and on a disabled client.
    public func getStorefront() async -> VoidhashStorefront? {
        guard options.enabled, !isShutDown else {
            return nil
        }
        return await engine.storefront()
    }

    /// Whether the user may make payments: Screen Time can turn them off. `false` on a disabled
    /// client.
    public func canMakePayments() -> Bool {
        guard options.enabled, !isShutDown else {
            return false
        }
        return engine.canMakePayments()
    }

    // MARK: - Updates

    /// The person snapshot every time it changes: after a read, a purchase, a restore, an
    /// identity switch. Starts with the snapshot last known: once the client has started, the one
    /// cached on the device for the identity, offline too, or `nil` when nothing is cached. A
    /// read for an identity the app switched away from is never published after the switch.
    ///
    /// Each call makes a stream of its own, which ends when the task iterating it is cancelled.
    /// Check access with the snapshot's entitlements.
    public nonisolated func personUpdates() -> AsyncStream<SdkPerson?> {
        guard options.enabled else {
            return AsyncStream { continuation in
                continuation.yield(nil)
                continuation.finish()
            }
        }
        return personBroadcaster.stream()
    }

    /// Purchases completing outside ``purchase(_:options:)``: Ask to Buy approvals, renewals the
    /// device sees, offer codes redeemed, App Store promotions bought.
    ///
    /// A transaction arrives once the SDK has handled it: its receipt accepted by Voidhash
    /// (``VoidhashTransactionUpdate/synced``), or queued for it. Each transaction arrives once a
    /// session; one the receipt of which Voidhash has not accepted yet stays unfinished, and the
    /// next launch reports it again. Refunds, revocations and subscriptions the user upgraded
    /// from are not purchases and do not arrive; they reach the person snapshot. Up to 10 that
    /// arrive while no stream is open are kept for the next stream made.
    ///
    /// It is a signal for the interface, not a delivery guarantee: access comes from the
    /// person's entitlements, see ``personUpdates()``. Each call makes a stream of its own, which
    /// ends when the task iterating it is cancelled.
    public nonisolated func transactionUpdates() -> AsyncStream<VoidhashTransactionUpdate> {
        guard options.enabled else {
            return AsyncStream { $0.finish() }
        }
        return transactionBroadcaster.stream()
    }

    // MARK: - App Store

    /// The App Store's own features: refunds, subscription status, entitlements, the app
    /// transaction, App Store messages and purchases started on the App Store.
    public nonisolated var appStore: VoidhashAppStore {
        return VoidhashAppStore(client: self)
    }

    func beginRefundRequest(transactionId: String) async throws -> VoidhashRefundRequestStatus {
        guard options.enabled, !isShutDown else {
            throw VoidhashStoreError.storeKitNotInitialized
        }
        return try await engine.beginRefundRequest(transactionId: transactionId)
    }

    func subscriptionStatus(groupId: String) async throws -> [VoidhashAppStoreSubscriptionStatus] {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return []
        }
        let schema = currentSchema ?? RuntimeSchema.empty
        let statuses = try await engine.subscriptionStatuses(
            groupId: groupId,
            appAccountToken: AccountToken.derive(distinctId: await identityStore.getDistinctId()))
        return statuses.map { status in
            VoidhashAppStoreSubscriptionStatus(
                state: status.state, transaction: VoidhashTransaction(status.transaction, schema: schema),
                renewalInfo: status.renewalInfo)
        }
    }

    func currentEntitlements() async throws -> [VoidhashTransaction] {
        guard options.enabled, !isShutDown else {
            return []
        }
        let schema = currentSchema ?? RuntimeSchema.empty
        return try await engine.currentEntitlements().map {
            VoidhashTransaction($0, schema: schema)
        }
    }

    func appTransaction() async throws -> VoidhashAppTransaction {
        guard options.enabled, !isShutDown else {
            throw VoidhashStoreError.storeKitNotInitialized
        }
        return try await engine.appTransaction()
    }

    /// Starts listening to App Store messages and purchase intents, as the options say, once
    /// the store is connected. Never in development mode, where nothing is sold through the App
    /// Store, nor in observer mode for purchase intents, which another integration buys.
    private func observeAppStoreEvents() {
        guard dependencies.observesAppStoreEvents, !isDevelopmentMode, appStoreEvents.isEmpty,
            !isShutDown
        else {
            return
        }
        #if os(iOS) || os(visionOS)
            if #available(iOS 16.0, *), options.appStoreMessages == .deferWhileFlowPresented {
                appStoreEvents.append(
                    Task { [weak self] in
                        for await message in Message.messages {
                            guard let self else { return }
                            await self.receive(VoidhashAppStoreMessage(message))
                        }
                    })
            }
        #endif
        #if os(iOS)
            if #available(iOS 16.4, *), !readOnlyFlag.value {
                appStoreEvents.append(
                    Task { [weak self] in
                        for await intent in PurchaseIntent.intents {
                            guard let self else { return }
                            await self.receive(intent)
                        }
                    })
            }
        #endif
    }

    /// Shows an App Store message now, or once the flows on screen have ended.
    func receive(_ message: any DeferredAppStoreMessage) async {
        heldMessages.append(message)
        await showHeldMessages()
    }

    /// Shows the held App Store messages, unless a flow is on screen. One that finds no scene in
    /// the foreground to show it on stays held, and is shown when the app next becomes active.
    ///
    /// Only for this process: StoreKit hands a message over once, so one the app is killed
    /// holding is not shown.
    private func showHeldMessages() async {
        while flowsOnScreen == 0, !isShutDown, !heldMessages.isEmpty {
            let message = heldMessages.removeFirst()
            do {
                try await MainActor.run { try message.display() }
            } catch let error as VoidhashStoreError where error == .windowSceneNotFound {
                heldMessages.insert(message, at: 0)
                return
            } catch {
                warn("Could not show the App Store message (\(message.reasonName)): \(error)")
            }
        }
    }

    /// Shows the App Store messages held while flows were on screen, once none is.
    private func flowLeftScreen() async {
        flowsOnScreen -= 1
        await showHeldMessages()
    }

    #if os(iOS)
        /// Hands a purchase the user started on the App Store to ``handle(_:)`` once the client
        /// has initialized. An intent for a product Studio does not sell, or with an offer the
        /// user cannot have, is reported and dropped: it is never bought at another price than the
        /// one the App Store showed.
        @available(iOS 16.4, *)
        private func receive(_ intent: PurchaseIntent) async {
            guard !isShutDown, (try? await ensureInitialized()) != nil else {
                return
            }
            let products: [VoidhashProduct]
            do {
                products = try await getProducts()
            } catch {
                warn("Dropped the App Store purchase of \(intent.product.id): \(error)")
                return
            }
            guard let product = products.first(where: { $0.storeProductId == intent.product.id })
            else {
                diagnostics.emit(
                    .store, code: "PRODUCT_NOT_FOUND", operation: "purchaseIntent",
                    message:
                        "Dropped the App Store purchase of \(intent.product.id): no product in Studio sells it")
                return
            }
            var offer: VoidhashOffer?
            if #available(iOS 18.0, *), let intentOffer = intent.offer {
                // The App Store names the offer by its own identifier, and an introductory one
                // by none.
                guard let match = product.offer(appStoreOfferId: intentOffer.id) else {
                    diagnostics.emit(
                        .store, code: "OFFER_UNAVAILABLE", operation: "purchaseIntent",
                        message:
                            "Dropped the App Store purchase of \(product.slug): the user cannot have its offer \(intentOffer.id ?? "introductory")")
                    return
                }
                offer = match
            }
            await handle(VoidhashPurchaseIntent(product: product, offer: offer))
        }
    #endif

    /// Hands a purchase the user started on the App Store to
    /// ``VoidhashAppStore/purchaseIntents()``, or buys it as ``VoidhashOptions/purchaseIntents``
    /// says. One that arrives while another purchase runs is bought once that one has ended.
    func handle(_ purchaseIntent: VoidhashPurchaseIntent) async {
        switch options.purchaseIntents {
        case .manual:
            purchaseIntentBroadcaster.yield(purchaseIntent)
        case .purchaseWhenReady:
            let product = purchaseIntent.product
            while !isShutDown {
                await waitForPurchaseInFlight()
                do {
                    if case .purchased(let transaction, let synced) = try await purchase(
                        product, options: purchaseIntent.purchaseOptions)
                    {
                        announceTransaction(
                            VoidhashTransactionUpdate(transaction: transaction, synced: synced))
                    }
                    return
                } catch let error as VoidhashStoreError where error == .purchaseInProgress {
                    // Another purchase claimed the store first; this one waits for it.
                    continue
                } catch {
                    warn("The App Store purchase of \(product.slug) failed: \(error)")
                    return
                }
            }
        }
    }

    // MARK: - Flows

    #if os(iOS)
        /// Opens a pairing panel for trying builds from Studio without making purchases or
        /// calling the app's handlers. In a debug build configured with a test key a two-finger
        /// hold opens the same panel. Only expose this call from an internal testing menu.
        public func presentPreview() async throws {
            guard options.enabled, !isShutDown, !dependencies.embedded else { throw FlowError.disabled }
            guard let renderer = options.flowRenderer else { throw FlowError.rendererMissing }
            try await previewDevice.present(
                renderer: renderer, client: apiClient, headers: headerFactory,
                session: flowDownloadSession(), trust: flowTrust, now: { [clock] in clock.monotonicNow() }, log: warn)
        }
    #endif

    /// Presents the flow assigned to `location` and returns how it ended.
    ///
    /// Returns once the flow has ended and left the screen. Every ending has the same shape:
    /// ``FlowResult/outcome`` is ``FlowResult/purchased``, ``FlowResult/restored``,
    /// ``FlowResult/dismissed`` or the outcome the flow finished with, and
    /// ``FlowResult/output`` holds the flow's outputs whichever it was.
    ///
    /// A location cached on this device presents without waiting on the backend. Presenting a
    /// flow while another is on screen closes that one first. Cancelling the calling task closes
    /// the flow, or keeps one that is still loading from being shown; the call then returns
    /// ``FlowResult/dismissed``.
    ///
    /// A flow that is not ready to show within 15 seconds of the call
    /// (``NetworkPolicy/flowPresentationDeadlineSeconds``), because the location resolves or
    /// its package downloads too slowly, is not shown at all: the call throws
    /// ``FlowError/unavailable``, and the package is still downloaded for the next presentation.
    ///
    /// ``shutdown()`` ends the presentation too: a flow on screen is closed and the call returns
    /// ``FlowResult/dismissed``; one still loading is not shown, and the call throws
    /// ``FlowError/disabled``, as every presentation on a shut-down client does.
    ///
    /// - Parameters:
    ///   - location: The slug of the location in the app where the flow is shown.
    ///   - revision: The revision of the location's interface the app was built against. When
    ///     `nil`, the one ``VoidhashOptions/flowRevisions`` names for the location, else 0.
    ///   - input: The values the app passes to the flow, by name. An input that is not passed
    ///     keeps its default.
    ///   - actions: Handlers of the app actions the flow may call, by name. A handler receives
    ///     the call's arguments and returns the reply; when it throws, or when the flow calls
    ///     an action that has no handler, the call fails in the flow, which carries on. A
    ///     handler still running when the flow ends is cancelled.
    /// - Throws: ``FlowError`` when the flow could not be presented, or could no longer be
    ///   drawn while it was shown.
    public func presentFlow(
        location: String, revision: Int? = nil, input: [String: FlowValue] = [:],
        actions: [String: FlowActionHandler] = [:]
    ) async throws -> FlowResult {
        guard options.enabled, !isShutDown else {
            throw FlowError.disabled
        }
        guard paywallsEnabled else {
            warn(FlowError.rendererMissing.description)
            throw FlowError.rendererMissing
        }
        let revision = revision ?? flowRevision(of: location)
        presentedFlowRevisions[location] = revision
        // Resolving the location waits for initialization, inside the coordinator, where
        // `dismissFlow()` and cancellation end the wait.
        // App Store messages wait while a flow is on screen.
        flowsOnScreen += 1
        do {
            let result = try await flowCoordinator().present(
                location: location, revision: revision, input: input, actions: actions)
            await flowLeftScreen()
            return result
        } catch {
            await flowLeftScreen()
            throw error
        }
    }

    #if canImport(UIKit)
        /// Presents the flow assigned to `location` from `viewController`, or from the top view
        /// controller of the key window when it is `nil`, and returns how it ended.
        ///
        /// - Throws: ``FlowError`` when the flow could not be presented.
        public func presentFlow(
            location: String, revision: Int? = nil, input: [String: FlowValue] = [:],
            actions: [String: FlowActionHandler] = [:], from viewController: UIViewController?
        ) async throws -> FlowResult {
            // Released only while it is still this call's: a presentation that replaces this
            // one names its own target before this call returns.
            let claim = presentationTarget.claim(viewController)
            defer { presentationTarget.release(claim) }
            return try await presentFlow(
                location: location, revision: revision, input: input, actions: actions)
        }
    #endif

    /// Changes inputs of the flow on screen, by name; the inputs it does not name keep their
    /// values. Does nothing when no flow is shown.
    public func updateFlowInput(_ values: [String: FlowValue]) async {
        guard options.enabled, paywallsEnabled, !isShutDown else {
            return
        }
        await flowCoordinatorStorage?.updateInput(values)
    }

    /// Closes the presented flow, and keeps a flow that is still loading from being shown; its
    /// ``presentFlow(location:revision:input:actions:)`` returns ``FlowResult/dismissed``.
    /// Returns once the flow has left the screen. It closes a flow of a client that was shut
    /// down as well.
    public func dismissFlow() async {
        guard options.enabled, paywallsEnabled else {
            return
        }
        // A shut-down client has a flow to close only if it ever presented one.
        await (isShutDown ? flowCoordinatorStorage : flowCoordinator())?.dismiss()
    }

    /// The revision of the interface at `location` the app is built against, as far as the
    /// client knows: the one the options name, else the one the location was last presented
    /// with in this process, else 0.
    private func flowRevision(of location: String) -> Int {
        return options.flowRevisions[location] ?? presentedFlowRevisions[location] ?? 0
    }

    /// Resolves the flow assigned to `location` without presenting it.
    ///
    /// Cache-first with a 7 day lifetime and a 5 minute stale window, so a location the device
    /// has seen before resolves offline and, after a boot preload or a foreground, with no
    /// request at all. A stale answer waits at most the freshness budget for the backend's.
    ///
    /// Handing the answer to the app counts the person in the A/B test that chose it, as
    /// presenting it would: an answer that carries the test's exposure token is reported as
    /// `$paywall_handed_off`, on every call that returns it, also one made only to see what the
    /// location shows.
    ///
    /// Embedded hosts (for example the React Native SDK) use this together with their own
    /// presenter; the returned envelope carries everything a renderer needs.
    ///
    /// - Parameter revision: The revision of the location's interface the app was built
    ///   against. When `nil`, the one ``VoidhashOptions/flowRevisions`` names for the location,
    ///   else the one it was last presented with, else 0.
    public func getFlow(location: String, revision: Int? = nil) async throws
        -> SdkResolvedFlow?
    {
        return try await getFlowState(location: location, revision: revision).value
    }

    /// ``getFlow(location:revision:)`` with the freshness of the configuration it returned.
    public func getFlowState(location: String, revision: Int? = nil) async throws
        -> Stale<SdkResolvedFlow?>
    {
        let state = try await readPaywall(location: location, revision: revision)
        if let answer = state.value, let token = answer.showing.exposureToken {
            var properties = FlowPresentationReport.flowProperties(location: location, answer: answer)
            properties["exposureToken"] = .string(token.value)
            await capture(FlowPresentationReport.handedOffEvent, properties: properties)
        }
        return state
    }

    /// What `location` shows, cache-first, without reporting anything: for presenting, where
    /// the presentation reports, and for every read the SDK makes on its own.
    private func readPaywall(location: String, revision: Int?) async throws
        -> Stale<SdkResolvedFlow?>
    {
        guard options.enabled, paywallsEnabled, !isShutDown else {
            return Stale(value: nil)
        }
        guard await loadIdentity() else {
            return Stale(value: nil, isStale: true, isExpired: true)
        }
        _ = try await ensureInitialized()
        let revision = revision ?? flowRevision(of: location)
        let distinctId = await identityStore.getDistinctId()
        let engine = options.flowRenderer?.engineCapabilities
        let generation = await flowSubjectGeneration(for: distinctId, engine: engine)

        let unassigned = await cacheManager.get(
            VoidhashClient.unassignedPaywallCacheKey(
                distinctId: distinctId, location: location, engine: engine, revision: revision),
            as: Bool.self)
        let assigned =
            unassigned == nil
            ? await cacheManager.get(
                VoidhashClient.paywallCacheKey(
                    distinctId: distinctId, location: location, engine: engine,
                    revision: revision),
                as: SdkResolvedFlow.self)
            : nil
        let cached: CachedPaywallState?
        if let unassigned {
            cached = CachedPaywallState(
                value: nil, isStale: needsRefresh(unassigned), isExpired: unassigned.isExpired)
        } else if let assigned,
            let permit = try? flowTrust.verify(
                assigned.value, subject: distinctId, location: location, revision: revision,
                engine: engine, now: .init(clock), generation: generation)
        {
            // How long a signed answer may be shown is the permit's to say: the cache's dates
            // follow the device's clock, which may be wrong.
            cached = CachedPaywallState(
                value: assigned.value, isStale: permit.stale || needsRefresh(assigned),
                isExpired: !flowTrust.required && assigned.isExpired)
        } else {
            cached = nil
        }
        if cached?.value != nil {
            await rememberLocation(location)
        }

        if let cached, !cached.isStale {
            return Stale(value: cached.value, isStale: false, isExpired: cached.isExpired)
        }

        guard await canReachNetwork(), isRefreshDue(.paywall) else {
            try surfaceAuthFailureIfUnserved(hasCache: cached != nil)
            return Stale(
                value: cached?.value, isStale: true, isExpired: cached?.isExpired ?? true)
        }

        let refresh = Task {
            try await self.refreshPaywall(
                location: location, revision: revision, distinctId: distinctId)
        }
        if cached != nil, case .success(let fresh)? = await value(of: refresh, withinBudget: true) {
            return Stale(value: fresh)
        }
        if let cached {
            // The answer may have been refused, or replaced by one about to land, meanwhile.
            guard flowTrust.required, let value = cached.value else {
                return Stale(value: cached.value, isStale: true, isExpired: cached.isExpired)
            }
            do {
                _ = try flowTrust.verify(value, subject: distinctId, location: location, revision: revision,
                    engine: engine, now: .init(clock), generation: generation)
                return Stale(value: value, isStale: true, isExpired: cached.isExpired)
            } catch {
                guard case .success(let fresh)? = await self.value(of: refresh, withinBudget: false)
                else { throw error }
                return Stale(value: fresh)
            }
        }
        if case .success(let fresh)? = await value(of: refresh, withinBudget: false) {
            return Stale(value: fresh)
        }
        return Stale(value: nil, isStale: true, isExpired: true)
    }

    /// The subject generation `distinctId` reports for an engine that runs signed flows, made and
    /// persisted on first use. `nil` for any other engine, which is shown no signed flow, and when
    /// the identity changed while it was read, which refuses the signed flow.
    private func flowSubjectGeneration(for distinctId: String, engine: FlowEngineCapabilities?)
        async -> String?
    {
        guard engine?.runsSignedFlows == true else { return nil }
        if let value = flowSubject.value(for: distinctId) { return value }
        let rotation = flowSubject.rotation
        let key = FlowSubjectGeneration.cacheKey
        if let stored = await cacheManager.get(key, as: FlowSubjectGeneration.Record.self)?.value,
            stored.owner == FlowSubjectGeneration.owner(of: distinctId),
            !stored.value.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty
        {
            return flowSubject.adopt(stored, since: rotation)
        }
        let minted = FlowSubjectGeneration.make(for: distinctId)
        guard let value = flowSubject.adopt(minted, since: rotation) else { return nil }
        guard value == minted.value else { return value }
        await cacheManager.set(key, value: minted)
        // A change while it was written leaves nothing for a later launch to adopt.
        if flowSubject.rotation != rotation { await cacheManager.delete(key) }
        return value
    }

    /// Resolves a location for presentation, distinguishing "nothing is assigned here" from
    /// "this device has never seen this location and cannot reach the backend".
    ///
    /// - Throws: ``FlowActionError`` in the second case, which the coordinator turns into
    ///   ``FlowError/unavailable``.
    private func resolvePaywallForPresentation(location: String, revision: Int) async throws
        -> FlowAssignment?
    {
        guard await loadIdentity() else { throw FlowError.unavailable }
        let subject = await identityStore.getDistinctId()
        let identity = currentIdentity
        let engine = options.flowRenderer?.engineCapabilities
        let key = Self.paywallCacheKey(
            distinctId: subject, location: location, engine: engine, revision: revision)
        let state = try await readPaywall(location: location, revision: revision)
        guard await identityStore.getDistinctId() == subject,
            identity == nil || identity == currentIdentity,
            !gate.isPaused, paywallFailures[key].map({ $0 == .transient }) ?? true
        else { throw FlowError.unavailable }
        guard state.value != nil else {
            if state.isExpired, state.isStale {
                throw FlowActionError(code: "FLOW_UNAVAILABLE", message: "No cached configuration")
            }
            return nil
        }
        do {
            return try await admitPaywall(
                location: location, revision: revision, subject: subject, key: key)
        } catch {
            // A refresh landing just now records its decision before its answer: the answer read
            // is refused already, and the one that replaces it is there once the refresh is done.
            if let refresh = await paywallFlight.task(for: key) { _ = try? await refresh.value }
            return try await admitPaywall(
                location: location, revision: revision, subject: subject, key: key)
        }
    }

    /// Admits the newest answer cached for `location`, which may have landed since the one the
    /// presentation read; `nil` when that newest answer is that nothing is assigned.
    ///
    /// An admitted flow stays admitted. A newer answer, the end of this one's time and a change
    /// of identity decide what the next presentation shows; only the withdrawal of its package
    /// takes the permission back.
    private func admitPaywall(
        location: String, revision: Int, subject: String, key: String
    ) async throws -> FlowAssignment? {
        let engine = options.flowRenderer?.engineCapabilities
        guard let hit = await cacheManager.get(key, as: SdkResolvedFlow.self) else {
            let unassigned = await cacheManager.get(
                VoidhashClient.unassignedPaywallCacheKey(
                    distinctId: subject, location: location, engine: engine, revision: revision),
                as: Bool.self)
            guard unassigned != nil else { throw FlowError.unavailable }
            return nil
        }
        var assignment = try await admit(
            hit, location: location, revision: revision, subject: subject, key: key)
        assignment.previous = { [weak self] in
            await self?.shownPaywall(
                location: location, revision: revision, subject: subject, key: key)
        }
        return assignment
    }

    /// The flow this device last showed at `location`, which stands in while the package of the
    /// answer in force cannot be downloaded. It is shown as the answer it is: with its own signed
    /// assignment and products, to the same person, for as long as it was signed for. `nil` when
    /// there is none, or its package was withdrawn.
    private func shownPaywall(
        location: String, revision: Int, subject: String, key: String
    ) async -> FlowAssignment? {
        guard let hit = await cacheManager.get(key + ":shown", as: SdkResolvedFlow.self) else {
            return nil
        }
        return try? await admit(
            hit, location: location, revision: revision, subject: subject, key: key, shown: true)
    }

    private func admit(
        _ hit: CacheHit<SdkResolvedFlow>, location: String, revision: Int, subject: String,
        key: String, shown: Bool = false
    ) async throws -> FlowAssignment {
        let answer = hit.value
        let engine = options.flowRenderer?.engineCapabilities
        let generation = await flowSubjectGeneration(for: subject, engine: engine)
        guard answer.location.slug == location, flowTrust.required || !hit.isExpired,
            await identityStore.getDistinctId() == subject, !isShutDown
        else { throw FlowError.unavailable }
        let permit = try flowTrust.verify(answer, subject: subject, location: location, revision: revision,
            engine: engine, now: .init(clock), generation: generation, shown: shown)
        let store = flowPackageStore()
        let access = store.access
        let hash = answer.showing.flowRelease?.flowPackage?.sha256.lowercased()
        let allowed: @Sendable () -> Bool = { permit.allowed() && !access.refuses(hash ?? "") }
        return FlowAssignment(
            answer: answer, allowed: allowed,
            confirm: { [cacheManager] in
                guard allowed(), permit.confirm() else { return }
                await cacheManager.setStale(
                    key + ":shown", value: answer, expiresAt: hit.expiresAt, createdAt: hit.createdAt)
                if let hash { await store.shown(sha256: hash, at: location) }
            },
            quarantine: { if let hash { access.refuse([hash]) } },
            journalScope: permit.journalScope)
    }

    // Every paywall helper below checks `paywallsEnabled` itself, so no background caller can
    // resolve a location, remember it or warm a paywall that cannot be shown.
    @discardableResult
    private func refreshPaywall(
        location: String,
        revision: Int,
        distinctId: String
    ) async throws -> SdkResolvedFlow? {
        guard paywallsEnabled else {
            return nil
        }
        let cacheKey = VoidhashClient.paywallCacheKey(
            distinctId: distinctId, location: location,
            engine: options.flowRenderer?.engineCapabilities, revision: revision)
        return try await paywallFlight.run(key: cacheKey) { [weak self] in
            guard let self else {
                return nil
            }
            do {
                let resolved = try await self.fetchAndCachePaywall(
                    location: location, revision: revision, distinctId: distinctId)
                await self.flowCoordinatorStorage?.packagesWithdrawn()
                return resolved
            } catch {
                // An answer that is refused still counts for what it withdraws.
                await self.flowCoordinatorStorage?.packagesWithdrawn()
                throw error
            }
        }
    }

    private func fetchAndCachePaywall(
        location: String,
        revision: Int,
        distinctId: String
    ) async throws -> SdkResolvedFlow? {
        guard paywallsEnabled else {
            return nil
        }
        let before = try flowTrust.observe(subject: distinctId, location: location)
        var headers = headerFactory.build(distinctId: distinctId)
        let engine = options.flowRenderer?.engineCapabilities
        let generation = await flowSubjectGeneration(for: distinctId, engine: engine)
        headers[FlowSubjectGeneration.header] = generation
        let resolved: SdkResolvedFlow?
        let failureKey = VoidhashClient.paywallCacheKey(
            distinctId: distinctId, location: location, engine: engine, revision: revision)
        let creditedAt = targetingChangedAt
        let askedAt = clock.monotonicNow()
        do {
            let attribution = await measurement.targeting
            resolved = try await guarded("flow.resolve") { [apiClient, headers] in
                try await apiClient.resolveFlow(
                    headers: headers, locationSlug: location, engine: engine,
                    interfaceRevision: revision, reportsExposure: true, attribution: attribution)
            }
            if let resolved {
                _ = try flowTrust.verify(resolved, subject: distinctId, location: location,
                    revision: revision, engine: engine, now: .init(clock), nonce: headers["x-nonce"] ?? "",
                    generation: generation)
            }
        } catch {
            // An answer that arrived after a newer one changes nothing here but what it withdraws,
            // which the check above recorded.
            guard !(error is CancellationError || error is FlowDeliveryTrust.OutOfOrder) else { throw error }
            let apiError = error as? VoidhashApiError
            // Only Voidhash's own refusal ends the flow this device holds. An answer that is
            // unreadable, unproven or for another engine counts as no answer at all.
            // One that waits for the person's identity token says nothing about the flow either.
            let failure =
                apiError?.isAwaitingIdentityToken == true
                ? .transient
                : NetworkPolicy.classify(statusCode: apiError?.statusCode, tag: apiError?.tag)
            if failure != .transient {
                guard try flowTrust.deny(before) else { throw error }
                await cacheManager.delete(failureKey + ":shown")
            }
            backOffRefresh(.paywall, after: error)
            paywallFailures[failureKey] = failure
            throw error
        }
        if resolved == nil {
            guard try flowTrust.deny(before) else { throw FlowError.unavailable }
        }
        refreshBackoff[.paywall] = nil
        paywallFailures[failureKey] = nil
        // An answer for an identity signed out or switched away from meanwhile must not come
        // back into the cache that change cleared.
        guard await identityStore.getDistinctId() == distinctId else {
            return resolved
        }
        // Stored under the engine and the interface revision the request reported, the ones the
        // answer was decided for.
        let assignedKey = VoidhashClient.paywallCacheKey(
            distinctId: distinctId, location: location, engine: engine, revision: revision)
        let unassignedKey = VoidhashClient.unassignedPaywallCacheKey(
            distinctId: distinctId, location: location, engine: engine, revision: revision)
        if let resolved {
            // Refuse withdrawals across locations before publishing the new assignment.
            await flowPackageStore().answered(
                serving: resolved.showing.flowRelease?.flowPackage?.sha256,
                withdrawn: resolved.withdrawnPackages ?? [], at: location)
            await cacheManager.set(
                assignedKey,
                value: resolved,
                ttl: VoidhashClient.paywallCacheTtlMilliseconds,
                staleTime: staleTime(
                    VoidhashClient.paywallCacheStaleTimeMilliseconds, askedAt: askedAt, creditedAt: creditedAt)
            )
            await cacheManager.delete(unassignedKey)
        } else {
            await cacheManager.delete(assignedKey + ":shown")
            await cacheManager.set(
                unassignedKey,
                value: true,
                ttl: VoidhashClient.paywallCacheTtlMilliseconds,
                staleTime: staleTime(
                    VoidhashClient.emptyPaywallCacheStaleTimeMilliseconds, askedAt: askedAt, creditedAt: creditedAt)
            )
            await cacheManager.delete(assignedKey)
        }
        await rememberLocation(location)
        return resolved
    }

    /// Downloads the flow package a cached location points at.
    ///
    /// Best effort: a cached configuration whose assets never loaded would still render, just
    /// slower, so a failure here is reported without failing initialization.
    private func prefetchPaywallAssets(location: String, resolved: SdkResolvedFlow?) async {
        guard paywallsEnabled, let release = resolved?.showing.flowRelease else {
            return
        }
        do {
            try await flowCoordinator().preload(
                location: location, release: release,
                withdrawn: resolved?.withdrawnPackages ?? [])
        } catch {
            // The configuration is still cached and will render; only the warm start is lost.
            diagnostics.emit(
                .transport, code: "FLOW_ASSET_PREFETCH_FAILED", operation: "flow.prefetch",
                retryable: true,
                message:
                    "Could not warm the flow for \(location): \(error.localizedDescription)"
            )
        }
    }

    /// Records that this device resolved `location`, so the next launch preloads it.
    private func rememberLocation(_ location: String) async {
        guard paywallsEnabled, knownLocations.last != location else {
            return
        }
        knownLocations.removeAll { $0 == location }
        knownLocations.append(location)
        if knownLocations.count > VoidhashClient.maxKnownLocations {
            knownLocations.removeFirst(knownLocations.count - VoidhashClient.maxKnownLocations)
        }
        await cacheManager.set(VoidhashClient.knownLocationsCacheKey, value: knownLocations)
    }

    /// Adopts an externally supplied schema without a server round-trip.
    ///
    /// Escape hatch for preview and testing hosts; the next background refresh replaces it.
    public func injectInternalSchema(_ schema: RuntimeSchema) {
        publishSchema(schema)
    }

    // MARK: - Embedded-engine surface

    // Stateless data-plane operations for hosts embedding the client as their backend
    // transport, see `makeEmbedded`. Each takes the distinct id explicitly instead of reading
    // the persisted identity, so the host stays the single source of truth. On a disabled or
    // retired client each returns its inert value; the two that have none throw
    // `CONFIGURATION_MISSING`.

    private func headers(for distinctId: String) async -> [String: String] {
        return headerFactory.build(distinctId: distinctId)
    }

    /// Fetches the runtime schema. Deliberately does not run initialization: the embedded
    /// surface is data-plane only and must never start the store's transaction observer,
    /// which the host already owns.
    ///
    /// An embedded client always asks the backend, since its host caches the schema; so does a
    /// client that cannot read its own storage yet.
    public func fetchSchema(distinctId: String) async throws -> RuntimeSchema {
        guard options.enabled, !isShutDown else {
            return RuntimeSchema.empty
        }
        guard !dependencies.embedded, await loadIdentity() else {
            return try await apiClient.getSchema(headers: headers(for: distinctId))
        }
        return try await schemaManager.resolveSchema(headers: headers(for: distinctId))
    }

    /// Fetches the person snapshot; `nil` when the backend has none yet.
    public func fetchPerson(distinctId: String) async throws -> SdkPerson? {
        guard options.enabled, !isShutDown else {
            return nil
        }
        return try await apiClient.getPerson(headers: headers(for: distinctId))
    }

    /// Aliases `distinctId` onto `externalUserId` and returns the merged person.
    public func identifyPerson(
        distinctId: String,
        externalUserId: String,
        email: String?,
        name: String?
    ) async throws -> SdkPerson {
        guard options.enabled, !isShutDown else {
            throw VoidhashClient.inactiveClient
        }
        return try await apiClient.identify(
            headers: headers(for: distinctId),
            body: SdkIdentifyBody(distinctId: externalUserId, email: email, name: name)
        )
    }

    /// Writes person traits and returns the updated person. Non-finite numbers are sent as
    /// `null`.
    public func setPersonTraits(
        distinctId: String,
        traits: [String: JSONValue]
    ) async throws -> SdkPerson {
        guard options.enabled, !isShutDown else {
            throw VoidhashClient.inactiveClient
        }
        return try await apiClient.setPersonTraits(
            headers: headers(for: distinctId),
            body: SdkPersonTraitsBody(
                attributes: replacingNonFiniteNumbers(in: traits, operation: "person.traits"))
        )
    }

    /// Evaluates feature flags; `keys == nil` evaluates every flag. Nothing here can report that a
    /// flag was read, so an A/B test that decides one counts `distinctId` right away.
    public func evaluateFeatureFlags(
        distinctId: String,
        keys: [String]?
    ) async throws -> [SdkFeatureFlagResult] {
        guard options.enabled, !isShutDown else {
            return []
        }
        let response = try await apiClient.evaluateFlags(
            headers: headers(for: distinctId), flagKeys: keys,
            attribution: await measurement.targeting)
        return response.flags
    }

    /// Resolves the flow assigned to `location`; `nil` when nothing is showing. Nothing is
    /// cached and nothing reported: the backend counts the person in an A/B test on resolving,
    /// as it does for SDKs that do not report exposure themselves.
    public func resolveFlowConfig(
        distinctId: String,
        locationSlug: String
    ) async throws -> SdkResolvedFlow? {
        guard options.enabled, paywallsEnabled, !isShutDown else {
            return nil
        }
        let before = try flowTrust.observe(subject: distinctId, location: locationSlug)
        var headers = await headers(for: distinctId)
        let engine = options.flowRenderer?.engineCapabilities
        let generation = await flowSubjectGeneration(for: distinctId, engine: engine)
        headers[FlowSubjectGeneration.header] = generation
        let result = try await apiClient.resolveFlow(
            headers: headers, locationSlug: locationSlug,
            engine: engine, reportsExposure: false, attribution: await measurement.targeting)
        guard let result else {
            guard try flowTrust.deny(before) else { throw FlowError.unavailable }
            return nil
        }
        _ = try flowTrust.verify(result, subject: distinctId, location: locationSlug, revision: 0,
            engine: engine, now: .init(clock), nonce: headers["x-nonce"] ?? "", generation: generation)
        return result
    }

    /// Records a store transaction in the durable outbox and tries to sync it.
    ///
    /// The receipt is written to disk before any network call, so an outage or a process death
    /// between the store handing the transaction over and the backend recording it cannot lose
    /// the purchase. `false` means "not acknowledged yet", never "lost": the outbox retries on
    /// its own timer while the app is in the foreground, and on ``flush()``,
    /// ``syncPendingWork()``, a foreground, connectivity coming back and the next launch. A body
    /// whose intent is ``SdkSyncTransactionIntent/restore`` is delivered as an explicit restore.
    /// A disabled client returns `false` without recording anything.
    ///
    /// A receipt that could not be written is kept in memory, still sent, and reported as the
    /// `TRANSACTION_CAPTURE_NOT_DURABLE` diagnostic; the write is retried before the next drain.
    ///
    /// Once the receipt is captured the call waits on Voidhash for at most one request timeout,
    /// as ``purchase(_:options:)`` does: person writes queued ahead of the receipt, a drain
    /// already in flight and the send itself all count towards it. Past it the call returns
    /// `false` and delivery carries on in the background.
    @discardableResult
    public func syncStoreTransaction(
        _ body: SdkSyncTransactionBody,
        distinctId: String
    ) async throws -> Bool {
        guard options.enabled else {
            return false
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.syncStoreTransaction(body, distinctId: distinctId)
        case .retired:
            if !(await outbox.stage(body, distinctId: distinctId)) {
                reportCaptureNotDurable(
                    body.transactionId, operation: "syncStoreTransaction",
                    reason: "it could not be written to storage")
            }
            return false
        case .held:
            reportCaptureNotDurable(
                body.transactionId, operation: "syncStoreTransaction",
                reason: "storage is unreadable until the device is unlocked; it is held in memory")
            holdUntilStateLoads { client in
                _ = try? await client.syncStoreTransaction(body, distinctId: distinctId)
            }
            return false
        }
        if !(await outbox.stage(body, distinctId: distinctId)) {
            reportCaptureNotDurable(
                body.transactionId, operation: "syncStoreTransaction",
                reason: "it could not be written to storage; it is kept in memory and retried")
        }
        let delivery = Task<OutboxDrainResult, any Error> { [outbox] in await outbox.drain() }
        let deadline = Task { [wait = requestTimeoutDeadline(1)] in await wait() }
        defer { deadline.cancel() }
        // A cancelled caller stops waiting at once, as one past the deadline does.
        let outcome = await withTaskCancellationHandler {
            await firstOutcome(of: delivery, before: deadline)
        } onCancel: {
            deadline.cancel()
        }
        guard case .success(let result)? = outcome else {
            return false
        }
        // Strictly this transaction: a drain that happened to deliver an older receipt says
        // nothing about the one the caller just handed over.
        let accepted = result.didAcknowledge(body.transactionId)
        if accepted {
            scheduleGrantRefresh()
        }
        return accepted
    }

    /// Receipts still waiting for a backend acknowledgement; `0` on a disabled or retired
    /// client, and while its storage is unreadable before the first unlock.
    public func pendingTransactionCount() async -> Int {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return 0
        }
        return await outbox.pendingCount()
    }

    /// Drains the queued person writes, the transaction outbox and then the analytics queue,
    /// without waiting out the retry backoff, for hosts that want to force a sync.
    ///
    /// Sends nothing on a disabled or retired client, or while its storage is unreadable. Waits
    /// on Voidhash for at most 2 seconds, as ``flush()`` does; delivery carries on in the
    /// background.
    @discardableResult
    public func syncPendingWork() async -> FlushStatus {
        guard options.enabled, !isShutDown, await loadIdentity() else {
            return FlushStatus(flushed: 0, pending: 0)
        }
        return await waitBriefly(for: Task { await self.drainPendingWork(freshEvidence: true) })
    }

    /// Waits on `delivery` for at most the awaited-call budget. Past it the delivery carries on
    /// in the background, and the status reports what the analytics queue still holds.
    private func waitBriefly(for delivery: Task<FlushStatus, any Error>) async -> FlushStatus {
        let budget = dependencies.awaitedCallBudgetMilliseconds
        let sleep = dependencies.budgetSleep
        let deadline = Task { await sleep(budget) }
        defer { deadline.cancel() }
        if case .success(let status)? = await firstOutcome(of: delivery, before: deadline) {
            return status
        }
        return FlushStatus(
            flushed: 0, pending: await analytics.queueLength(),
            lastError:
                "Voidhash did not answer within 2 seconds; delivery continues in the background")
    }

    /// Delivers what the durable queues hold: person writes first, so a receipt captured under an
    /// anonymous id lands after the identify that merges that id, then receipts, since the user's
    /// access waits on them, then analytics. In development mode the simulated purchases Voidhash
    /// has not recorded yet go with the receipts, and the person is refreshed once one is recorded.
    ///
    /// - Parameter freshEvidence: The caller has news that the backend may be reachable again (a
    ///   flush, a foreground, connectivity coming back, a probe that got through), so work only
    ///   waiting out the retry backoff goes now.
    /// - Returns: The analytics queue's status.
    @discardableResult
    private func drainPendingWork(freshEvidence: Bool) async -> FlushStatus {
        if freshEvidence {
            await personWrites.endBackoff()
            await outbox.endBackoff()
            await analytics.endBackoff()
        }
        await drainPersonWrites()
        await outbox.drain()
        await deliverDevelopmentPurchases()
        return await analytics.flush()
    }

    /// Delivers the queued identify and person-trait writes through the gate and the breaker,
    /// then arms the retry timer for what is left.
    private func drainPersonWrites() async {
        guard !isShutDown else {
            return
        }
        let result = await personWrites.drain(
            identify: { [weak self] write in
                guard let self else {
                    throw CancellationError()
                }
                try await self.deliverQueuedIdentify(write)
            },
            setTraits: { [weak self] write in
                guard let self else {
                    throw CancellationError()
                }
                try await self.deliverQueuedTraits(write)
            })
        // A merge that will never happen must not keep answering reads with the snapshot carried
        // over for it.
        for target in result.rejectedIdentifyTargets {
            await cacheManager.delete(Self.personCacheKey(target))
            await cacheManager.deleteByPrefix("flags:\(target):")
        }
        await armPersonWriteRetry()
    }

    private func deliverQueuedIdentify(_ write: PersonWrite) async throws {
        guard let alias = write.alias else {
            throw VoidhashApiError.requestEncodingFailed("A queued identify carries no alias")
        }
        personWriteGenerations[write.target, default: 0] += 1
        defer { personWriteGenerations[write.target, default: 0] += 1 }
        let person = try await guarded("person.identify", drainsPersonWrites: false) {
            [apiClient, headerFactory] in
            try await apiClient.identify(
                headers: headerFactory.build(distinctId: alias),
                body: SdkIdentifyBody(
                    distinctId: write.target, email: write.email, name: write.name)
            )
        }
        // A sign-out or another identify since the write was queued owns the identity now.
        guard await identityStore.getDistinctId() == write.target else {
            return
        }
        lastIdentifiedId = write.target
        await cachePerson(person, distinctId: write.target)
        Task { [weak self] in
            _ = try? await self?.refreshFlags(keys: nil)
        }
    }

    private func deliverQueuedTraits(_ write: PersonWrite) async throws {
        if let operations = write.operations {
            return try await deliverQueuedOperations(operations, of: write)
        }
        // A withdrawal takes a queued agreement to ad data sharing out of the queue; one it could
        // not reach, claimed for a send or on a store not yet readable, is not sent without
        // consent either. Returning settles a write that holds nothing else.
        var traits = write.traits
        if analyticsConsentState.value != .granted {
            for trait in PersonWrite.adConsentTraits where traits[trait] != .bool(false) {
                traits[trait] = nil
            }
            guard !traits.isEmpty else {
                return
            }
        }
        personWriteGenerations[write.target, default: 0] += 1
        defer { personWriteGenerations[write.target, default: 0] += 1 }
        let person = try await guarded("person.traits", drainsPersonWrites: false) {
            [apiClient, headerFactory, traits] in
            try await apiClient.setPersonTraits(
                headers: headerFactory.build(distinctId: write.target),
                body: SdkPersonTraitsBody(attributes: traits))
        }
        guard await identityStore.getDistinctId() == write.target else {
            return
        }
        await cachePerson(person, distinctId: write.target)
    }

    private func deliverQueuedOperations(_ operations: JSONValue, of write: PersonWrite)
        async throws
    {
        personWriteGenerations[write.target, default: 0] += 1
        defer { personWriteGenerations[write.target, default: 0] += 1 }
        let timestamp = clock.now()
        let body = SdkPersonOperationsBody(
            operations: operations, operationId: write.operationId ?? "",
            // The clock may have gone back since.
            operationAgeMs: Int64(max(0, timestamp - (write.queuedAt ?? timestamp))))
        let person = try await guarded("person.update", drainsPersonWrites: false) {
            [apiClient, headerFactory] in
            try await apiClient.updatePerson(
                headers: headerFactory.build(distinctId: write.target), body: body)
        }
        guard await identityStore.getDistinctId() == write.target else {
            return
        }
        await cachePerson(person, distinctId: write.target)
    }

    /// Drains the person writes off the caller's task when one of them could go now.
    private func kickPersonWriteDrain() {
        guard stateLoaded.value, !isShutDown else {
            return
        }
        Task { [weak self] in
            await self?.drainDuePersonWrites()
        }
    }

    /// Drains the person writes when one of them could go now. Every receipt drain runs it
    /// first, so a receipt lands after the identify merging the identity it was captured under.
    private func drainDuePersonWrites() async {
        guard stateLoaded.value, !isShutDown, await personWrites.hasDueWrites() else {
            return
        }
        await drainPersonWrites()
    }

    /// Arms the timer that drains the person writes once the next of them may go, while the app
    /// is in the foreground: when the backoff after a failed delivery ends, or when the circuit
    /// breaker that refused one lets a probe through.
    ///
    /// Nothing is armed when nothing is queued, or while a rejected key pauses traffic: the probe
    /// that lifts the pause drains them.
    private func armPersonWriteRetry() async {
        guard dependencies.runBackgroundRefreshes, !isShutDown, !gate.isPaused,
            let nextAttemptAt = await personWrites.nextAttemptAt()
        else {
            return
        }
        let breakerReopensAt = await breaker.nextAttemptAt(
            host: VoidhashClient.host(of: options.baseUrl))
        let delay = max(
            nextAttemptAt - clock.now(),
            (breakerReopensAt ?? 0) - clock.monotonicNow(),
            NetworkPolicy.minRetryAfterMilliseconds)
        scheduler.schedule(
            .personWrites,
            at: clock.monotonicNow() + min(delay, NetworkPolicy.maxPostponementMilliseconds)
        ) { [weak self] in
            await self?.drainPersonWrites()
        }
    }

    /// Arms the timer that drains the receipt outbox once its next receipt may go, while the app
    /// is in the foreground: when the backoff after a failed delivery ends, or when the circuit
    /// breaker that refused one lets a probe through.
    ///
    /// Called after every drain. Nothing is armed when no receipt could go (none is queued, or only
    /// parked ones), or while a rejected key pauses traffic: the probe that lifts the pause drains
    /// the outbox.
    private func armReceiptRetry() async {
        guard dependencies.runBackgroundRefreshes, !isShutDown, !gate.isPaused else {
            return
        }
        // A simulated purchase still waiting is retried as often as the Android SDK's retry
        // timer ticks, behind the same circuit breaker as the receipts.
        var developmentRetryAt: Double?
        if isDevelopmentMode, await orchestrator().hasPendingDevelopmentPurchases() {
            developmentRetryAt = clock.now() + Self.developmentRetryMilliseconds
        }
        guard
            let nextAttemptAt = [await outbox.nextAttemptAt(), developmentRetryAt]
                .compactMap({ $0 }).min()
        else {
            return
        }
        let breakerReopensAt = await breaker.nextAttemptAt(host: transactionsBreakerHost)
        let delay = max(
            nextAttemptAt - clock.now(),
            (breakerReopensAt ?? 0) - clock.monotonicNow(),
            NetworkPolicy.minRetryAfterMilliseconds)
        scheduler.schedule(
            .receipts,
            at: clock.monotonicNow() + min(delay, NetworkPolicy.maxPostponementMilliseconds)
        ) { [weak self] in
            await self?.retryReceipts()
        }
    }

    /// Whether the flow on screen waits for a schema this client may still fetch by itself.
    private func flowAwaitsSchema() async -> Bool {
        guard dependencies.runBackgroundRefreshes, !isShutDown, !gate.isPaused, !schemaIsFixed,
            currentSchema?.isEmpty ?? true, analyticsConsentState.value != .denied
        else {
            return false
        }
        return await flowCoordinatorStorage?.awaitsProducts ?? false
    }

    /// Arms the timer that fetches the schema again for a flow on screen whose products are not
    /// known, while the app is in the foreground: when the backoff after the failed fetch ends, or
    /// when the circuit breaker that refused it lets a probe through.
    private func armFlowProductRetry() async {
        guard await flowAwaitsSchema() else {
            return
        }
        let breakerReopensAt = await breaker.nextAttemptAt(
            host: VoidhashClient.host(of: options.baseUrl))
        scheduler.schedule(
            .flowProducts,
            at: max(
                refreshBackoff[.schema]?.retryAt ?? 0, breakerReopensAt ?? 0,
                clock.monotonicNow() + NetworkPolicy.minRetryAfterMilliseconds)
        ) { [weak self] in
            await self?.retryFlowProducts()
        }
    }

    /// The timer's fetch. A schema that arrives is published, which gives the flow its prices.
    private func retryFlowProducts() async {
        guard await flowAwaitsSchema() else {
            return
        }
        // Another trigger may have failed meanwhile and pushed the next fetch out.
        if isRefreshDue(.schema), await canReachNetwork() {
            await refreshSchemaIfNeeded()
        }
        await armFlowProductRetry()
    }

    /// Finishes the store transactions whose receipts a drain delivered after the call that
    /// handed them over had returned, such as a purchase that ended deferred during an outage.
    /// Observer mode and a host's claim leave a transaction unfinished, as for a scan.
    private func finishDeliveredTransactions(_ transactionIds: Set<String>) async {
        guard !transactionIds.isEmpty, !isShutDown, storeConnected else {
            return
        }
        await orchestrator().finishDelivered(
            transactionIds, schema: currentSchema ?? RuntimeSchema.empty)
    }

    /// The receipt timer's drain; finishing it arms the next timer when receipts are still waiting.
    private func retryReceipts() async {
        guard !isShutDown else {
            return
        }
        await outbox.drain()
        await deliverDevelopmentPurchases()
    }

    /// Sends the simulated purchases of development mode that Voidhash has not recorded yet,
    /// where receipts go: refreshes the person once one is recorded, and arms the receipt timer
    /// for the ones still waiting.
    private func deliverDevelopmentPurchases() async {
        guard isDevelopmentMode, !isShutDown else {
            return
        }
        let delivery = await orchestrator().deliverPendingDevelopmentPurchases()
        if delivery.recorded > 0 {
            scheduleGrantRefresh()
        }
        if !delivery.waitingIds.isEmpty {
            await armReceiptRetry()
        }
    }

    /// Refreshes the person and waits for it, for the calls a host awaits before it reads
    /// entitlements (a restore, a sync, a purchase), then schedules the follow-up refreshes.
    ///
    /// Runs whether or not background refreshes do, and never fails the call: the request timeout
    /// and the circuit breaker bound it, and without an answer the snapshot the accepted receipt
    /// marked stale is served as such.
    private func refreshPersonAfterPurchase() async {
        // A refresh the purchase left running past its deadline must not act for a client that
        // was retired meanwhile.
        guard !isShutDown else {
            return
        }
        _ = try? await refreshPerson()
        scheduleGrantRefreshes(afterDelays: Self.grantRefreshDelays)
    }

    /// The follow-up refreshes after the person read straight after an accepted receipt: 2 s
    /// and 5 s after it.
    private static let grantRefreshDelays: [Double] = [2000, 3000]

    /// Refreshes the person off the caller's task after the backend accepted a receipt the store
    /// observer or the host reported, followed by the same follow-ups.
    private func scheduleGrantRefresh() {
        scheduleGrantRefreshes(afterDelays: [0, 2000, 3000])
    }

    // A grant can land a moment after the backend accepted the receipt that bought it, so the
    // person read straight after the ack may still predate it. Refreshes spaced by these delays,
    // at 2 s and 5 s after the first like the other SDKs, absorb that without a poll loop, off the
    // caller's task so nothing the host awaits waits on them. A new series replaces the one
    // running, so an ack reported by both the drain and the purchase flow costs one series.
    private func scheduleGrantRefreshes(afterDelays delays: [Double]) {
        guard dependencies.runBackgroundRefreshes, !isShutDown else {
            return
        }
        grantRefreshes?.cancel()
        grantRefreshes = Task { [weak self, clock] in
            for delay in delays {
                if delay > 0 {
                    await clock.sleep(milliseconds: delay)
                }
                guard !Task.isCancelled, let self, !self.isShutDown else {
                    return
                }
                _ = try? await self.refreshPerson()
            }
        }
    }

    /// Makes what is cached for the person `distinctId` read as stale, and keeps a person read
    /// already in flight from caching its answer, after the backend accepted a receipt sent under
    /// it or under the identity merged into it: the grant it bought postdates both.
    ///
    /// Whichever drain delivered the receipt (a purchase, a flush, a retry timer, a foreground),
    /// the person is then refreshed in the background, and a read no longer waits out the backoff
    /// of reads that failed before: the answer just in shows the backend is reachable.
    private func noteReceiptAccepted(sentUnder distinctId: String) async {
        let current = await identityStore.getDistinctIdFromCache()
        for id in Set([distinctId, current].compactMap { $0 }) {
            personWriteGenerations[id, default: 0] += 1
            let personKey = Self.personCacheKey(id)
            if let hit = await cacheManager.get(personKey, as: SdkPerson.self), !hit.isStale {
                await cacheManager.setStale(personKey, value: hit.value, expiresAt: hit.expiresAt)
            }
            let missingKey = Self.missingPersonCacheKey(id)
            if let hit = await cacheManager.get(missingKey, as: Bool.self), !hit.isStale {
                await cacheManager.setStale(missingKey, value: hit.value, expiresAt: hit.expiresAt)
            }
        }
        if refreshBackoff[.person]?.requestedByServer == false {
            refreshBackoff[.person] = nil
        }
        scheduleGrantRefresh()
    }

    /// Fetches the schema for ``SchemaManager`` under the same admission as the other reads:
    /// nothing is sent while a rejected key pauses traffic, a rejection pauses it, and the fetch
    /// takes a permit from, and counts towards, the circuit breaker of the host's reads. Its
    /// outcome drives the schema's read backoff; the manager reports the failures.
    private func fetchGuardedSchema(headers: [String: String]) async throws -> RuntimeSchema {
        do {
            let schema = try await guarded("schema.refresh", reportsTransportFailure: false) {
                [apiClient] in
                try await apiClient.getSchema(headers: headers)
            }
            refreshBackoff[.schema] = nil
            return schema
        } catch {
            backOffRefresh(.schema, after: error)
            throw error
        }
    }

    /// Asks the backend to sign a promotional offer under the same admission as the other
    /// requests: nothing is sent while a rejected key pauses traffic or the circuit breaker of
    /// the host is open, and the outcome counts towards that breaker.
    private func signGuardedOffer(
        headers: [String: String], body: SdkPromotionalOfferSignatureBody
    ) async throws -> SdkPromotionalOfferSignature {
        return try await guarded("purchase.offer") { [apiClient] in
            try await apiClient.signPromotionalOffer(headers: headers, body: body)
        }
    }

    /// Records a development purchase through the development gateway.
    ///
    /// - Returns: Whether the backend explicitly accepted the simulated transaction.
    public func recordDevelopmentPurchase(
        _ body: SdkDevelopmentPurchaseBody,
        distinctId: String
    ) async throws -> Bool {
        guard options.enabled, !isShutDown else {
            return false
        }
        return try await apiClient.developmentPurchase(
            headers: headers(for: distinctId), body: body)
    }

    // MARK: - Internals

    /// Adopts a schema resolved outside ``runInitialization`` — the stale-while-revalidate
    /// refresh — so a warm-cache session stops running on the stale schema.
    private func publishSchema(_ schema: RuntimeSchema) {
        // A schema the host gave stays: a cached or fetched one never replaces it.
        if schemaIsFixed, currentSchema != nil, schema != currentSchema {
            return
        }
        let wasMissing = currentSchema?.isEmpty ?? true
        currentSchema = schema
        if wasMissing, !schema.isEmpty, let coordinator = flowCoordinatorStorage {
            Task { await coordinator.productsKnown() }
        }
        (engine as? DevelopmentStoreEngine)?.updateCatalog(schema)
        if hostEvents.isActive, let json = VoidhashClient.schemaJson(schema) {
            hostEvents.emit(.schema(json))
        }
    }

    static func schemaJson(_ schema: RuntimeSchema) -> String? {
        guard let data = try? JSONEncoder().encode(schema) else {
            return nil
        }
        return String(decoding: data, as: UTF8.self)
    }

    /// Awaits the running initialization, dropping it when it fails so the next call retries.
    ///
    /// Returns the current schema without waiting on a client that does not initialize: disabled,
    /// embedded or retired. Before the first unlock it starts initialization, which completes once
    /// the device is unlocked, and returns without waiting for it.
    private func ensureInitialized() async throws -> RuntimeSchema {
        guard options.enabled, !isShutDown, !dependencies.embedded else {
            return currentSchema ?? RuntimeSchema.empty
        }
        let task = ensureInitializationTask()
        guard await loadIdentity() else {
            return currentSchema ?? RuntimeSchema.empty
        }
        do {
            _ = try await task.value
        } catch {
            forgetFailedInitializationTask(task)
            throw error
        }
        // A background refresh that landed after initialization already published a newer schema;
        // returning the memoized one would pin the session to the cold-start placeholder.
        return currentSchema ?? RuntimeSchema.empty
    }

    private func ensureInitializationTask() -> Task<RuntimeSchema, any Error> {
        hasStarted = true
        if let initializationTask {
            return initializationTask
        }
        let task = Task { try await self.runInitialization() }
        initializationTask = task
        return task
    }

    // Only clears the failure that was actually awaited: a caller that lost the race must not
    // discard the fresh initialization another caller already started.
    private func forgetFailedInitializationTask(_ task: Task<RuntimeSchema, any Error>) {
        if initializationTask == task {
            initializationTask = nil
        }
    }

    private func runInitialization() async throws -> RuntimeSchema {
        // Before the first unlock this waits for the device to be unlocked, however long that is.
        await identityInitializationTask.value
        // A shutdown that landed while this was suspended means the client was replaced; it
        // must not come back to life on its own (see `start()`), nor fail a caller for it.
        guard options.enabled, stateLoaded.value, !isShutDown else {
            return currentSchema ?? RuntimeSchema.empty
        }
        await publishLoadedPerson()
        await noteCrashTimeline()

        // Analytics, lifecycle observation and connectivity come up first and unconditionally.
        // Everything below them can fail on a cold-cache offline launch, and none of it is a
        // reason for the app to lose a session's worth of events. Each subscription is guarded:
        // a `shutdown()` that landed while this was suspended means the client was replaced,
        // and a replaced client must not come back to life on its own.
        let launchState = await dependencies.lifecycleObserver.currentState()
        // Retired while asking the application: the replacing client owns the persisted state.
        guard !isShutDown else {
            return currentSchema ?? RuntimeSchema.empty
        }
        let startupWrites = Task {
            // What an earlier process collected before consent went away, or before the app
            // started passing a denying option, is never sent.
            if self.analyticsConsentState.value != .granted {
                await self.discardCollectedAnalytics()
            }
            if self.options.automaticLifecycleEvents {
                await self.captureStartupEvents(launchState: launchState)
            }
        }
        self.startupWrites = startupWrites
        await startupWrites.value
        await takeOverExtensionEvents()
        // Observed whether or not lifecycle events are captured: the app's state also decides when
        // the SDK recovers (the foreground refresh), persists and flushes (backgrounding) and runs
        // its timers. Observation starts the flush loop and the timers when the app is in the
        // foreground.
        if !isShutDown {
            await observeLifecycle(launchState: launchState)
        }
        if !isShutDown {
            observeConnectivity()
        }
        startInstallAttribution()
        pushStart = Task {
            [pushRegistration, pushTopics, pushDeliveries, inboxMessages, redemptionLinks] in
            await redemptionLinks.start()
            await inboxMessages.follow()
            await pushRegistration.refresh()
            await pushTopics.sync()
            await pushDeliveries.refresh()
        }

        let schema: RuntimeSchema
        if let currentSchema {
            schema = currentSchema
        } else {
            schema = await schemaManager.resolveSchemaTolerant(
                headers: await headerFactory.build())
        }
        if currentSchema == nil {
            currentSchema = schema
        }

        knownLocations = VoidhashClient.normalizeKnownLocations(
            await cacheManager.get(
                VoidhashClient.knownLocationsCacheKey, as: [String].self)?.value ?? [])

        if dependencies.runBackgroundRefreshes {
            Task { [weak self] in
                await self?.runBootRefresh()
            }
        }

        Task { [weak self] in
            await self?.connectAndReconcileStore()
        }

        // A launch in the background observes them from its first activation instead.
        if launchState != LifecycleTracker.background {
            observeCrashDiagnostics()
        }

        return currentSchema ?? schema
    }

    /// Subscribes to the crash reports the operating system delivers, once the client has started
    /// and the app is in the foreground. A launch in the background, for a push or a fetch, neither
    /// reaches MetricKit nor opens an analytics session for a report.
    private func observeCrashDiagnostics() {
        guard options.automaticLifecycleEvents || options.crashReports, crashSubscription == nil,
            !isShutDown
        else {
            return
        }
        crashSubscription = dependencies.crashDiagnostics.subscribe(
            readsDetails: options.crashReports
        ) { [weak self, lifecycleQueue] crashes in
            guard let self else {
                return
            }
            lifecycleQueue.enqueue { await self.reportCrashes(crashes) }
        }
    }

    /// Notes who uses the app from now on, for the crash reports a later launch is handed.
    private func noteCrashTimeline() async {
        guard options.crashReports, analyticsConsentState.value == .granted, !isShutDown else {
            return
        }
        let distinctId = await identityStore.getDistinctId()
        if crashTimeline == nil {
            let stored = await cacheManager.get(
                VoidhashClient.crashTimelineCacheKey, as: CrashTimeline.self)?.value
            crashTimeline = crashTimeline ?? stored
        }
        guard analyticsConsentState.value == .granted else {
            crashTimeline = nil
            return
        }
        var timeline = crashTimeline ?? CrashTimeline()
        timeline.note(
            CrashTimeline.Entry(
                since: dependencies.analyticsNow(), distinctId: distinctId,
                appVersion: dependencies.device.appVersion, processId: dependencies.processId()))
        crashTimeline = timeline
        await cacheManager.set(VoidhashClient.crashTimelineCacheKey, value: timeline)
    }

    /// Captures `$app_crashed` for the reports newer than the marker, then moves it to the newest.
    ///
    /// Only the marker as it was before this delivery counts: the crashes of one report share its
    /// time window, and each is reported. The event time is the report's window, not the delivery,
    /// which can be much later, and its version the one the report names.
    private func reportCrashes(_ crashes: [CrashDiagnostic]) async {
        guard !isShutDown, analyticsConsentState.value == .granted else {
            return
        }
        let reportedUpTo =
            await cacheManager.get(VoidhashClient.lastReportedCrashCacheKey, as: Double.self)?.value
            ?? 0
        let unreported = crashes.filter { $0.occurredAt > reportedUpTo }
        guard let newest = unreported.map(\.occurredAt).max() else {
            return
        }
        let now = dependencies.analyticsNow()
        for crash in unreported {
            let occurredAt = min(crash.occurredAt, now)
            guard let details = crash.details else {
                await analytics.capture(
                    AutomaticEvents.appCrashed, properties: ["crash_kind": .string("crash")],
                    capturedAt: occurredAt, appVersion: crash.appVersion)
                continue
            }
            var properties = details.properties(occurredAt: occurredAt)
            properties["crash_kind"] = .string("crash")
            let person = crashTimeline?.person(
                of: crash, runningProcessId: dependencies.processId())
            if person == nil {
                properties["$process_person_profile"] = .bool(false)
            }
            // The session and groups of the crash are not known: those of this launch are not its.
            await analytics.capture(
                AutomaticEvents.appCrashed, properties: properties, capturedAt: occurredAt,
                distinctId: person ?? ErrorReport.unknownPerson, sessionId: "", groups: [:],
                appVersion: crash.appVersion, appBuild: details.appBuild)
        }
        // As with the app release: the marker must never reach storage ahead of the events.
        await analytics.afterPersisting { [analyticsConsentState, cacheManager] in
            guard analyticsConsentState.value == .granted else {
                return
            }
            await cacheManager.set(VoidhashClient.lastReportedCrashCacheKey, value: newest)
        }
    }

    private func connectAndReconcileStore() async {
        guard options.enabled, !isShutDown, !followsApp else { return }
        do {
            try await ensureStoreConnected()
        } catch {
            warn("Failed to connect to the store: \(error)")
            diagnostics.emit(
                .transport, code: "STORE_CONNECTION_FAILED", operation: "client.initialize",
                retryable: true, message: String(describing: error))
            return
        }
        observeAppStoreEvents()
        await reconcileStore()
        // Once a launch, after the scan read what it needed: the markers left behind by earlier
        // sessions mean nothing once they expire, and a flow's answers are kept no longer.
        await cacheManager.deleteExpiredEntries(
            withPrefix: PurchaseOrchestrator.processedCacheKey(""))
        await cacheManager.deleteExpiredEntries(
            withPrefix: PurchaseOrchestrator.restoredIdentityCacheKeyPrefix)
        await cacheManager.deleteExpiredEntries(withPrefix: "flow-state:")
    }

    private func ensureStoreConnected() async throws {
        guard options.enabled, !isShutDown else {
            throw VoidhashStoreError.storeKitNotInitialized
        }
        if storeConnected { return }
        if let storeConnectionTask {
            return try await storeConnectionTask.value
        }
        let listener: StoreKitTransactionListener = { [weak self] storeTransaction in
            guard let self else { return }
            Task { await self.handleObservedTransaction(storeTransaction) }
        }
        let task = Task {
            _ = try await engine.initConnection(onTransaction: listener)
            // A shutdown that landed while the connection opened found nothing to end.
            guard !isShutDown else {
                _ = try? await engine.endConnection()
                throw VoidhashStoreError.storeKitNotInitialized
            }
            storeConnected = true
        }
        storeConnectionTask = task
        defer { storeConnectionTask = nil }
        try await task.value
    }

    private func reconcileStore() async {
        guard options.enabled, !isShutDown else { return }
        do {
            try await ensureStoreConnected()
            try await orchestrator().reconcileObservedTransactions(
                schema: currentSchema ?? RuntimeSchema.empty)
        } catch {
            warn("Failed to reconcile observed transactions: \(error)")
            diagnostics.emit(
                .transport, code: "STORE_RECONCILIATION_FAILED", operation: "syncPurchases",
                retryable: true, message: String(describing: error))
        }
    }

    /// Warms everything the app is likely to ask for, in the order it is likely to ask.
    ///
    /// Runs after local state is loaded and never blocks a caller: `waitForInitialization` has
    /// already returned by the time this makes its first request.
    private func runBootRefresh() async {
        guard options.enabled, !isShutDown else {
            return
        }
        let canRefresh = await canReachNetwork()
        if canRefresh {
            await drainPendingWork(freshEvidence: false)
            _ = try? await refreshPerson()
            _ = try? await refreshFlags(keys: nil)
            // The launch's own schema resolve asked already; right behind a failure it would only
            // fail again.
            await schemaManager.awaitBackgroundRefresh()
            if isRefreshDue(.schema) {
                await refreshSchemaIfNeeded()
            }
        }

        // While no flow can be shown there is nothing to resolve or warm: no request per
        // location, no package download on the launch path.
        guard paywallsEnabled else {
            return
        }
        var locations = options.preloadLocations
        for location in knownLocations where !locations.contains(location) {
            locations.append(location)
        }
        let distinctId = await identityStore.getDistinctId()
        for location in locations {
            let revision = flowRevision(of: location)
            let refreshed =
                canRefresh
                ? try? await refreshPaywall(
                    location: location, revision: revision, distinctId: distinctId) : nil
            let resolved: SdkResolvedFlow?
            if let refreshed {
                resolved = refreshed
            } else {
                resolved = await cacheManager.get(
                    VoidhashClient.paywallCacheKey(
                        distinctId: distinctId, location: location,
                        engine: options.flowRenderer?.engineCapabilities, revision: revision),
                    as: SdkResolvedFlow.self
                )?.value
            }
            if let resolved {
                let engine = options.flowRenderer?.engineCapabilities
                let generation = await flowSubjectGeneration(for: distinctId, engine: engine)
                guard (try? flowTrust.verify(resolved, subject: distinctId, location: location,
                    revision: revision, engine: engine, now: .init(clock), generation: generation)) != nil
                else { continue }
            }
            await prefetchPaywallAssets(location: location, resolved: resolved)
        }
    }

    // Mirrors `captureAutomaticStartupEvents` in the React Native SDK. The adapter cannot
    // fail, so a present-but-undecodable entry is the degraded case: it costs the
    // install/update event, never the `$app_opened` that marks the session.
    //
    // `$app_opened` belongs to the process's first foreground. A process launched in the
    // background, for a push, a background fetch or a location update, opens nothing until the
    // user brings the app up; `handleLifecycleState` reports it then.
    //
    // Without analytics consent the install marker is left alone, so the check runs once consent
    // is granted; the process's open is still spent, so a grant later in the session reports none.
    private func captureStartupEvents(launchState: String?) async {
        let appOpened =
            launchState != LifecycleTracker.background
            && !dependencies.appOpenedInProcess.exchange(true)
        guard analyticsConsentState.value == .granted else {
            appReleaseCheckDeferred = true
            if appOpened {
                await record(AutomaticEvents.appOpened, capturedAt: dependencies.analyticsNow())
            }
            return
        }
        await captureAppReleaseEvents(appOpened: appOpened)
    }

    /// Captures `$app_installed` or `$app_updated` when the release differs from the one the
    /// marker records, and `$app_opened` when asked, then moves the marker to this release.
    ///
    /// - Parameter capturedAt: When the events happened, for a check a launch without consent
    ///   left to the grant; `nil` for now.
    private func captureAppReleaseEvents(appOpened: Bool, capturedAt: Double? = nil) async {
        let current = AppReleaseInfo(
            appBuild: dependencies.device.appBuild ?? "",
            appVersion: dependencies.device.appVersion ?? ""
        )
        let key = VoidhashClient.lastSeenAppReleaseCacheKey
        // Read the raw entry first: a corrupt one is dropped by the decode below, and an install
        // event must not be attributed to a device that simply had an unreadable envelope.
        let hasEntry = await cacheAdapter.get(key) != nil
        let previous = await cacheManager.get(key, as: AppReleaseInfo.self)?.value

        var eventNames: [String] = []
        if let previous {
            if previous != current {
                eventNames.append(AutomaticEvents.appUpdated)
            }
        } else if !hasEntry {
            eventNames.append(AutomaticEvents.appInstalled)
        }
        if appOpened {
            eventNames.append(AutomaticEvents.appOpened)
        }

        let capturedAt = capturedAt ?? dependencies.analyticsNow()
        for eventName in eventNames {
            await analytics.capture(eventName, properties: [:], capturedAt: capturedAt)
        }
        // The marker must never reach storage ahead of the event it records: a crash in between
        // would lose the install or update for good, since the next launch trusts the marker.
        await analytics.afterPersisting { await self.rememberAppRelease(current) }
    }

    private func rememberAppRelease(_ release: AppReleaseInfo) async {
        // Consent withdrawn meanwhile dropped the events; the check waits for the next grant.
        guard analyticsConsentState.value == .granted else {
            appReleaseCheckDeferred = true
            return
        }
        await cacheManager.set(VoidhashClient.lastSeenAppReleaseCacheKey, value: release)
    }

    /// Subscribes to application state transitions after applying the state the app is in now.
    ///
    /// Both go through the lifecycle queue, the launch state first, so a transition that arrives
    /// meanwhile is applied after it.
    private func observeLifecycle(launchState: String?) async {
        guard lifecycleSubscription == nil, !isShutDown else {
            return
        }
        let launch = lifecycleQueue.submit { await self.applyLaunchState(launchState) }
        lifecycleSubscription = dependencies.lifecycleObserver.subscribe { [weak self, lifecycleQueue] state in
            guard let self else {
                return
            }
            lifecycleQueue.enqueue { await self.handleLifecycleState(state) }
        }
        _ = try? await launch.value
    }

    /// Starts the foreground work unless the app was launched in the background, where the
    /// user's first activation is then a real `$app_became_active`.
    private func applyLaunchState(_ state: String?) async {
        guard state != LifecycleTracker.background else {
            lifecycleTracker = LifecycleTracker(previousState: LifecycleTracker.background)
            return
        }
        await startForegroundWork()
    }

    private func handleLifecycleState(_ state: String) async {
        // Transitions queued before the subscription was cancelled belong to a replaced client.
        guard !isShutDown else {
            return
        }
        // The lifecycle event is captured before any network work: a foreground refresh that
        // waits on a dead backend must not delay — or, on a kill, lose — `$app_became_active`.
        let transitionEvent = lifecycleTracker.transition(to: state)
        if state == LifecycleTracker.active {
            deviceRefresh?.cancel()
            deviceRefresh = Task {
                [push = pushRegistration, pushTopics, pushDeliveries, inboxMessages, measurement] in
                await inboxMessages.refreshIfShown()
                await push.refresh()
                await pushTopics.sync()
                await inboxMessages.sync()
                await pushDeliveries.refresh()
                await measurement.foreground()
            }
        }
        if options.automaticLifecycleEvents {
            // The first activation of a process launched in the background is its `$app_opened`,
            // reported in place of `$app_became_active`.
            let now = dependencies.analyticsNow()
            if state == LifecycleTracker.active, !dependencies.appOpenedInProcess.exchange(true) {
                await record(AutomaticEvents.appOpened, capturedAt: now)
            } else if let transitionEvent {
                await record(transitionEvent, capturedAt: now)
            }
        }
        if state == LifecycleTracker.background {
            scheduler.suspend()
            // The persist-behind window is the only place events live in memory alone; close it
            // before the process can be suspended or killed.
            await analytics.persist()
            // Everything queued is worth sending while the platform still grants execution time:
            // identify calls and traits, receipts, then analytics. It runs off the lifecycle
            // queue so a quick return to the foreground is not held up.
            Task { [runner = dependencies.backgroundTaskRunner] in
                await runner.run("com.voidhash.analytics.flush") {
                    _ = await self.drainPendingWork(freshEvidence: false)
                }
            }
            // Nothing wakes a backgrounded process on the SDK's behalf; the loop and the timers
            // come back with the app.
            await analytics.stopAutoFlush()
        }
        if state == LifecycleTracker.active {
            await startForegroundWork()
            observeCrashDiagnostics()
            await showHeldMessages()
            Task { [weak self] in
                await self?.handleForeground()
            }
        }
    }

    /// Starts what runs only while the app is in the foreground: the recovery timers, re-armed
    /// for work still pending, and the periodic analytics flush.
    private func startForegroundWork() async {
        guard !isShutDown else {
            return
        }
        scheduler.resume()
        scheduleAuthProbe()
        await armReadsAfterCircuit()
        await armPersonWriteRetry()
        await armReceiptRetry()
        await armFlowProductRetry()
        if dependencies.startAutoFlush {
            await analytics.startAutoFlush()
        }
    }

    /// Sends and finishes a transaction the store reported on its own, then tells
    /// ``transactionUpdates()``, unless ``purchase(_:options:)`` returned it already or it is no
    /// purchase: a refund or revocation, or a subscription the user upgraded from, which the
    /// store reports again with the change.
    private func handleObservedTransaction(_ storeTransaction: StoreKitTransactionInfo) async {
        // The replacing client observes the same transaction through its own connection.
        guard !isShutDown, let schema = currentSchema else {
            return
        }
        var synced = false
        do {
            synced = try await orchestrator().processObservedTransaction(
                ReceiptTransaction(storeTransaction: storeTransaction), schema: schema)
        } catch {
            warn(
                "Failed to process the observed transaction \(storeTransaction.transactionId): \(error)"
            )
        }
        guard !boughtHere.contains(storeTransaction.transactionId),
            storeTransaction.appStore.revocationDate == nil, !storeTransaction.appStore.isUpgraded
        else {
            return
        }
        announceTransaction(
            VoidhashTransactionUpdate(
                transaction: VoidhashTransaction(storeTransaction, schema: schema), synced: synced))
    }

    /// Delivers a receipt already persisted by `reportTransaction` without letting a transport or
    /// backend failure escape the host's purchase callback.
    private func deliverReportedTransaction(
        _ transaction: ReceiptTransaction,
        schema: RuntimeSchema,
        restoreDistinctId: String?,
        purchaseDistinctId: String?
    ) async {
        guard !isShutDown else { return }
        do {
            try await orchestrator().reportTransaction(
                transaction, schema: schema, restoreDistinctId: restoreDistinctId,
                purchaseDistinctId: purchaseDistinctId)
        } catch is CancellationError {
            return
        } catch {
            warn("Failed to deliver reported transaction \(transaction.transactionId): \(error)")
            diagnostics.emit(
                .transport,
                code: "TRANSACTION_SYNC_DEFERRED",
                operation: "reportTransaction",
                retryable: true,
                message: "Receipt remains queued: \(error)"
            )
        }
    }

    // MARK: - Lifetime and persisted state

    /// How a write reaches persisted state.
    private enum WriteRoute {
        /// The persisted identity has loaded: the write applies to this client.
        case direct
        /// This client was retired: the write belongs to the client that replaced it.
        case forward(VoidhashClient)
        /// This client was retired and nothing replaced it over the same storage.
        case retired
        /// Protected data is unavailable: the write waits in memory for the persisted identity.
        case held
    }

    /// Raised by an internal refresh on a client that cannot use its persisted identity. Nothing
    /// was sent.
    private static let identityUnavailable = VoidhashApiError(
        code: "IDENTITY_UNAVAILABLE",
        message: "The persisted identity is not available to this client", isLocal: true)

    /// Raised for a flow whose products the device could not learn yet.
    private static let unknownProducts = VoidhashStoreError(
        code: "CONFIGURATION_MISSING", message: "The project's products could not be fetched yet")

    /// Raised by the embedded calls that have no inert value, on a disabled or retired client.
    private static let inactiveClient = VoidhashStoreError(
        code: "CONFIGURATION_MISSING", message: "The client is disabled or was replaced")

    nonisolated var isShutDown: Bool {
        return retirement.value
    }

    /// Waits for the persisted identity to load and returns whether this client may use it.
    ///
    /// `false` on a retired client, and while protected data is unavailable before the first
    /// unlock: no call waits that out, since it can last as long as the device stays locked.
    private func loadIdentity() async -> Bool {
        if !stateLoaded.value {
            guard await protectedDataProbe.value else {
                return false
            }
            await identityInitializationTask.value
        }
        if followsApp, stateLoaded.value { await followApp() }
        return stateLoaded.value && !isShutDown
    }

    /// Adopts who the app says the person is now, and what they agreed to: they may have signed in
    /// or out since this extension last looked.
    private func followApp() async {
        if await identityStore.adoptStored() {
            publishedIdentity = await identityStore.getDistinctId()
        }
        if let stored = await cacheManager.get(
            AnalyticsConsentState.cacheKey, as: String.self)?.value,
            let consent = AnalyticsConsent(rawValue: stored)
        {
            analyticsConsentState.adoptPersisted(consent, implied: false)
        }
    }

    /// Queues the events extensions captured and were stopped before sending.
    private func takeOverExtensionEvents() async {
        guard let handover = appGroup?.handover, !followsApp, !isShutDown else { return }
        let left = await handover.load()
        guard !left.lines.isEmpty, await analytics.takeIn(left.lines) else { return }
        await handover.clear()
    }

    /// Whether `operation` is one an extension that shares its app's person leaves to the app.
    private nonisolated func leavesToApp(_ operation: String) -> Bool {
        guard followsApp else { return false }
        warn(
            "\(operation) does nothing in an extension that follows its app through an App Group. Call it in the app"
        )
        return true
    }

    private func writeRoute() async -> WriteRoute {
        if await loadIdentity() {
            return .direct
        }
        guard isShutDown else {
            return .held
        }
        return successor().map(WriteRoute.forward) ?? .retired
    }

    /// Replays a storage write against the live client after its persisted state is available.
    private func writeWhenLoaded(
        _ write: @escaping @Sendable (isolated VoidhashClient) async -> Void
    ) async {
        guard options.enabled else { return }
        switch await writeRoute() {
        case .direct:
            await write(self)
        case .forward(let successor):
            await successor.writeWhenLoaded(write)
        case .held:
            holdUntilStateLoads { client in await client.writeWhenLoaded(write) }
        case .retired:
            return
        }
    }

    /// The client that replaced this one over the same storage: the one that took it over, or
    /// ``Voidhash/shared``, when it is live, enabled and configured with the same publishable key
    /// and API origin.
    private func successor() -> VoidhashClient? {
        return [VoidhashClient.storageOwners.owner(of: namespace), Voidhash.shared]
            .compactMap { $0 }
            .first { client in
                client !== self && !client.isShutDown && client.options.enabled
                    && client.namespace == namespace
            }
    }

    /// Queues `write` to run, in order with the other held writes, once persisted state has
    /// loaded; on a client retired meanwhile it is routed as any write to a retired client.
    ///
    /// - Parameter isCapture: The write is an analytics capture. The device can stay locked for
    ///   as long as the process lives, so at most ``maxHeldCaptures`` of them are held.
    private func holdUntilStateLoads(
        isCapture: Bool = false, _ write: @escaping @Sendable (VoidhashClient) async -> Void
    ) {
        heldWrites.append(HeldWrite(isCapture: isCapture, apply: write))
        if isCapture {
            heldCaptureCount += 1
            if heldCaptureCount > VoidhashClient.maxHeldCaptures,
                let oldest = heldWrites.firstIndex(where: \.isCapture)
            {
                heldWrites.remove(at: oldest)
                heldCaptureCount -= 1
                droppedHeldCaptures += 1
            }
        }
        guard heldWritesReplay == nil else {
            return
        }
        heldWritesReplay = Task { [weak self, identityInitializationTask] in
            await identityInitializationTask.value
            await self?.applyHeldWrites()
        }
    }

    private func applyHeldWrites() async {
        if droppedHeldCaptures > 0 {
            diagnostics.emit(
                .eviction, code: "ANALYTICS_EVENT_DROPPED", operation: "capture",
                message:
                    "Dropped the \(droppedHeldCaptures) oldest event(s) captured before the device was unlocked; it keeps \(VoidhashClient.maxHeldCaptures)"
            )
            droppedHeldCaptures = 0
        }
        while !heldWrites.isEmpty {
            let write = heldWrites.removeFirst()
            if write.isCapture {
                heldCaptureCount -= 1
            }
            await write.apply(self)
        }
        heldWritesReplay = nil
    }

    /// Captures a reported transaction durably on a retired client that nothing replaced over
    /// the same storage, for the next client configured over it to deliver.
    private func stageOnRetiredClient(_ transaction: ReceiptTransaction, isRestore: Bool) async {
        guard stateLoaded.value else {
            reportCaptureNotDurable(
                transaction.transactionId,
                reason: "the client was replaced before its storage became readable")
            return
        }
        let distinctId = await identityStore.getDistinctId()
        // The claim travels with the queued receipt: this client's ledger was handed over, and
        // the client that delivers the receipt records the claim in its own.
        let durable = await outbox.stage(
            PurchaseOrchestrator.syncPayload(
                transaction, products: (currentSchema ?? RuntimeSchema.empty).products,
                intent: isRestore ? .restore : nil),
            distinctId: distinctId, restoreDistinctId: isRestore ? distinctId : nil,
            receipt: transaction.receiptReference, hostClaimed: true)
        if !durable {
            reportCaptureNotDurable(
                transaction.transactionId, reason: "it could not be written to storage")
        }
    }

    private func reportCaptureNotDurable(
        _ transactionId: String, operation: String = "reportTransaction", reason: String
    ) {
        diagnostics.emit(
            .cache, code: "TRANSACTION_CAPTURE_NOT_DURABLE", operation: operation,
            retryable: true, message: "Receipt \(transactionId) is not on disk yet: \(reason)")
    }

    /// Warns once when a public write runs on a client nobody started, whose StoreKit observer,
    /// flush loop and lifecycle observation therefore never run.
    private func warnIfNeverStarted(_ operation: String) {
        guard !hasStarted, !didWarnNeverStarted, !dependencies.embedded else {
            return
        }
        didWarnNeverStarted = true
        warn(
            "\(operation) ran on a client that was never started. Call start() or waitForInitialization(), which Voidhash.configure does for you, or no StoreKit observer, flush loop or lifecycle observation runs."
        )
    }

    private func orchestrator() -> PurchaseOrchestrator {
        if let orchestratorStorage {
            return orchestratorStorage
        }

        let orchestrator = PurchaseOrchestrator(
            engine: engine,
            api: OutboxTransactionSync(outbox: outbox),
            // Simulated purchases go under the gate and the receipts' circuit breaker, as
            // receipts do: an outage holds both back alike.
            developmentApi: GuardedDevelopmentPurchasing { [weak self] headers, body in
                guard let self else {
                    throw CancellationError()
                }
                return try await self.guarded(
                    "transactions.development", breakerHost: self.transactionsBreakerHost
                ) { [apiClient = self.apiClient] in
                    try await apiClient.developmentPurchase(headers: headers, body: body)
                }
            },
            offerSigner: GuardedOfferSigner { [weak self] headers, body in
                guard let self else {
                    throw CancellationError()
                }
                return try await self.signGuardedOffer(headers: headers, body: body)
            },
            isDevelopmentMode: isDevelopmentMode,
            cacheManager: cacheManager,
            headersProvider: { [headerFactory] in await headerFactory.build() },
            distinctIdProvider: { [identityStore] in await identityStore.getDistinctId() },
            isReadOnly: { [readOnlyFlag] in readOnlyFlag.value },
            refreshPerson: { [weak self] in
                await self?.refreshPersonAfterPurchase()
            },
            schedulePersonRefresh: { [weak self] in
                await self?.scheduleGrantRefresh()
            },
            acceptedReceipts: acceptedReceipts,
            diagnostics: diagnostics
        )
        orchestratorStorage = orchestrator
        return orchestrator
    }

    /// The session flow packages and images are downloaded with.
    private func flowDownloadSession() -> URLSession {
        if let flowDownloadSessionStorage {
            return flowDownloadSessionStorage
        }
        let session = VoidhashClient.downloadSession(like: dependencies.session)
        flowDownloadSessionStorage = session
        return session
    }

    /// Where flow packages are kept on the device, per project.
    private func flowPackageStore() -> FlowPackageStore {
        if let flowPackageStoreStorage {
            return flowPackageStoreStorage
        }
        let store = FlowPackageStore(
            directory: dependencies.embedded ? nil : dependencies.flowPackageDirectory(namespace),
            baseUrl: options.baseUrl,
            download: FlowPackageStore.download(using: flowDownloadSession()),
            warn: warn)
        flowPackageStoreStorage = store
        return store
    }

    private func flowCoordinator() -> FlowCoordinator {
        if let flowCoordinatorStorage {
            return flowCoordinatorStorage
        }

        // Per project, like the packages, and not per person: images are not personal, so a
        // sign-out leaves them where they are.
        let images = FlowImageStore(
            directory: dependencies.embedded ? nil : dependencies.flowImageDirectory(namespace),
            download: FlowImageStore.download(using: flowDownloadSession()))
        flowImageStore = images
        let connectivity = dependencies.connectivityMonitor
        let presenter = makeFlowPresenter(imageStore: images)
        let store = flowPackageStore()
        let warn = self.warn
        let permissionHandlers = options.flowPermissionHandlers
        let trackingPurpose = dependencies.trackingPurpose
        let handler: @Sendable (String) -> FlowPermissionHandler? = { permission in
            FlowPermissions.handler(
                of: permission, app: permissionHandlers, trackingPurpose: trackingPurpose, warn: warn)
        }
        let host = FlowHost(
            capabilities: options.flowCapabilities,
            liveFeedback: !isDevelopmentMode,
            commerce: FlowCommerce(
                owner: { [weak self] in
                    guard let self, !self.isShutDown else { return nil }
                    return await self.identityStore.getDistinctId()
                },
                foreground: { [lifecycle = dependencies.lifecycleObserver] in
                    await lifecycle.currentState() == LifecycleTracker.active
                }),
            getProducts: { [weak self] in
                return try await self?.productsForFlow() ?? []
            },
            // A client that is gone or was shut down buys and restores nothing, which a flow
            // must hear as a failure: answered with nothing, it would report a purchase or a
            // restore that never happened.
            purchase: { [weak self] product, offerId, flowContext in
                try await VoidhashClient.live(self).purchase(
                    product, options: VoidhashPurchaseOptions(offer: offerId.map { .id($0) } ?? .automatic),
                    flowContext: flowContext)
            },
            // A paywall's Restore button is the only restore the user asked for: no host restore
            // flow refreshed the App Store before it, in observer mode either.
            restorePurchases: { [weak self] in
                try await VoidhashClient.live(self).restorePurchasesForFlow()
            },
            capture: { [weak self] name, properties in
                await self?.capture(name, properties: properties)
            },
            screen: { [weak self] name, properties in
                await self?.screen(name, properties: properties)
            },
            setAttribute: { [weak self] name, value in
                _ = try await self?.setPersonAttributesState([name: value])
            },
            permissionStatus: { permission in
                await handler(permission)?.status() ?? .unavailable
            },
            requestPermission: { permission in
                guard let handler = handler(permission) else {
                    warn(
                        "A flow asked for the \(permission) permission, which the SDK cannot ask for: register a handler for it in flowPermissionHandlers. The flow hears it is unavailable."
                    )
                    return .unavailable
                }
                return await handler.request()
            },
            becameActive: VoidhashClient.appBecameActive,
            openUrl: dependencies.openExternalUrl ?? VoidhashClient.defaultOpenExternalUrl,
            state: FlowStateStore(
                person: { [weak self] in
                    await self?.flowStatePerson()
                },
                load: { [weak self] person, key in
                    await self?.loadFlowState(of: person, key: key)
                },
                save: { [weak self] person, key, variables in
                    await self?.saveFlowState(of: person, key: key, variables: variables)
                },
                clear: { [weak self] person, key in
                    await self?.cacheManager.delete(Self.flowStateCacheKey(person, key))
                }
            ),
            locale: dependencies.device.locales.first,
            warn: warn
        )
        let coordinator = FlowCoordinator(
            presenter: presenter,
            loadPackage: { location, package, withdrawn in
                let loaded = try await store.load(
                    location: location, package: package, withdrawn: withdrawn)
                let bytes = loaded.data
                // The images the package lists are fetched behind its presentation or preload,
                // which neither waits for them nor fails with them: a flow shown later, with
                // their host unreachable, still has them. Not on cellular or in Low Data Mode,
                // where nobody asked for them yet: a flow on screen still downloads its own.
                if !connectivity.isExpensiveOrConstrained {
                    Task {
                        await images.prefetch(package: package.sha256) {
                            FlowPackageImages(package: bytes)
                        }
                    }
                }
                return loaded
            },
            resolveFlow: { [weak self] location, revision in
                return try await self?.resolvePaywallForPresentation(
                    location: location, revision: revision)
            },
            host: host,
            presentationDeadline: { [sleep = dependencies.budgetSleep] in
                await sleep(NetworkPolicy.flowPresentationDeadlineSeconds * 1000)
            },
            productRefreshBudget: { [sleep = dependencies.budgetSleep] in
                await sleep(NetworkPolicy.flowProductRefreshBudgetSeconds * 1000)
            },
            productLookupBudget: { [sleep = dependencies.budgetSleep] in
                await sleep(NetworkPolicy.flowProductLookupBudgetSeconds * 1000)
            },
            now: { [clock] in clock.monotonicNow() },
            bundledFlow: { [weak self] location, revision in
                return await self?.bundledFlow(location: location, revision: revision)
            }
        )
        flowCoordinatorStorage = coordinator
        return coordinator
    }

    /// The flow the app bundles for `location` at `revision`, for a presentation that could not
    /// resolve the location: none when Voidhash answered that the location shows nothing, however
    /// long ago, and none whose package an answer listed as withdrawn.
    private func bundledFlow(location: String, revision: Int) async -> FlowAssignment? {
        guard paywallsEnabled, !flowTrust.required else {
            return nil
        }
        let distinctId = await identityStore.getDistinctId()
        let engine = options.flowRenderer?.engineCapabilities
        let key = Self.paywallCacheKey(
            distinctId: distinctId, location: location, engine: engine, revision: revision)
        let access = flowPackageStore().access
        guard await cacheManager.get(key, as: SdkResolvedFlow.self) == nil else { return nil }
        // An empty answer cached here, however old, was Voidhash's; its key is per person and
        // engine.
        let unassigned = await cacheManager.get(
            VoidhashClient.unassignedPaywallCacheKey(
                distinctId: distinctId, location: location, engine: engine, revision: revision),
            as: Bool.self)
        guard unassigned == nil else {
            return nil
        }
        // Only a failure of the network: no answer reached the device. A rejected key, or any
        // other answer of the API, is not one.
        let failure = paywallFailures[
            VoidhashClient.paywallCacheKey(
                distinctId: distinctId, location: location, engine: engine, revision: revision)]
        if gate.isPaused || (failure != nil && failure != .transient) {
            warn(
                "The flow bundled for \"\(location)\" is not shown: Voidhash refused the request for its answer"
            )
            return nil
        }
        let now = Date(timeIntervalSince1970: clock.now() / 1000)
        let directory = dependencies.bundledFlows
        let warn = self.warn
        // Off the client's actor: it reads up to a whole package and hashes it.
        let read = Task.detached(priority: .userInitiated) {
            directory().flow(location: location, revision: revision, now: now, warn: warn)
        }
        guard let flow = await read.value,
            let sha256 = flow.answer.showing.flowRelease?.flowPackage?.sha256
        else {
            return nil
        }
        // The rule the network path's verification applies: an engine that runs signed flows is
        // shown no unsigned flow, of any format.
        guard FlowDeliveryTrust.unsignedAllowed(flow.answer, engine) else {
            warn("The flow bundled for \"\(location)\" is not shown: it is shown only when Voidhash assigns it")
            return nil
        }
        guard await !flowPackageStore().isWithdrawn(sha256: sha256) else {
            warn("The flow bundled for \"\(location)\" is not shown: its package was withdrawn")
            return nil
        }
        return FlowAssignment(
            answer: flow.answer, bundled: flow.package,
            allowed: { !access.refuses(sha256) },
            quarantine: { access.refuse([sha256.lowercased()]) })
    }

    /// `client` while it can act for a flow.
    ///
    /// - Throws: A `CONFIGURATION_MISSING` ``VoidhashStoreError`` for a client that is gone or
    ///   was shut down.
    private static func live(_ client: VoidhashClient?) throws -> VoidhashClient {
        guard let client, !client.isShutDown else {
            throw inactiveClient.withNothingBought()
        }
        return client
    }

    private func makeFlowPresenter(imageStore: FlowImageStore) -> (any FlowPresenting)? {
        guard let renderer = options.flowRenderer else {
            return nil
        }
        #if canImport(UIKit)
            let target = presentationTarget
            var context = FlowRendererContext(
                warn: warn,
                presentingViewController: {
                    target.viewController ?? FlowRendererContext.keyWindowTopViewController()
                },
                imageStore: imageStore)
        #else
            var context = FlowRendererContext(warn: warn, imageStore: imageStore)
        #endif
        context.onImageMismatch = { [weak self] url in
            Task { await self?.flowCoordinatorStorage?.imageRefused(url: url) }
        }
        return renderer.makePresenter(context: context)
    }

    // MARK: - Flow state

    /// A flow's saved answers belong to the person who gave them, and are kept for 90 days.
    private static let flowStateTtlMilliseconds: Double = 1000 * 60 * 60 * 24 * 90

    private static func flowStateCacheKey(_ person: String, _ key: String) -> String {
        return "flow-state:\(person):\(key)"
    }

    private func flowStatePerson() async -> String? {
        guard !dependencies.embedded, await loadIdentity() else {
            return nil
        }
        return await identityStore.getDistinctId()
    }

    /// The cache serves expired entries; answers this old are deleted instead.
    private func loadFlowState(of person: String, key: String) async -> [String: JSONValue]? {
        let cacheKey = Self.flowStateCacheKey(person, key)
        await cacheManager.deleteExpiredEntries(withPrefix: cacheKey)
        return await cacheManager.get(cacheKey, as: [String: JSONValue].self)?.value
    }

    private func saveFlowState(
        of person: String, key: String, variables: [String: JSONValue]
    ) async {
        guard await flowStatePerson() == person else {
            return
        }
        let cacheKey = Self.flowStateCacheKey(person, key)
        await cacheManager.set(
            cacheKey, value: variables, ttl: VoidhashClient.flowStateTtlMilliseconds)
        // An identity that changed meanwhile may have dropped its entries before this one landed.
        if await identityStore.getDistinctId() != person {
            await cacheManager.delete(cacheKey)
        }
    }

    private func cachePerson(_ person: SdkPerson, distinctId: String) async {
        await cacheManager.set(
            VoidhashClient.personCacheKey(distinctId),
            value: person,
            ttl: VoidhashClient.personCacheTtlMilliseconds,
            staleTime: VoidhashClient.personCacheStaleTimeMilliseconds
        )
        await cacheManager.delete(VoidhashClient.missingPersonCacheKey(distinctId))
        announcePerson(Stale(value: person, reason: .fresh), distinctId: distinctId)
        publishPerson(person, of: distinctId)
    }

    /// Tells ``personUpdates()`` `person`, read for `distinctId`, when it changed and
    /// ``mayPublish(for:)`` allows it.
    private func publishPerson(_ person: SdkPerson?, of distinctId: String) {
        guard mayPublish(for: distinctId) else {
            return
        }
        publishedIdentity = distinctId
        guard publishedPerson != .some(person) else {
            return
        }
        publishedPerson = .some(person)
        personBroadcaster.yield(person)
    }

    /// Whether what was read for `distinctId` may reach the app's update callbacks now: no
    /// identity switch is under way, and `distinctId` is the identity they describe. A read for
    /// an identity switched away from finishes after the switch, and is never published then.
    ///
    /// Checked on the actor right before publishing, with no suspension in between, while every
    /// switch counts itself in ``identitySwitchesInFlight`` before it changes the identity.
    private func mayPublish(for distinctId: String) -> Bool {
        return identitySwitchesInFlight == 0 && (publishedIdentity ?? distinctId) == distinctId
    }

    /// Tells ``personUpdates()`` the cached person of the identity that loaded, unless something
    /// was published for it already, so a launch without a network still starts the stream:
    /// with `nil` when nothing is cached.
    private func publishLoadedPerson() async {
        guard publishedIdentity == nil else {
            return
        }
        let distinctId = await identityStore.getDistinctId()
        let cached = await cachedPerson(distinctId: distinctId)
        // A read or a switch that published meanwhile is newer.
        guard publishedIdentity == nil else {
            return
        }
        publishPerson(cached?.value ?? nil, of: distinctId)
    }

    /// Changes the identity with `change`, then records the identity it switched to under the
    /// next generation and tells the host and ``personUpdates()``, before anything is read or
    /// sent for it. Nothing read for an identity is published until then, see
    /// ``mayPublish(for:)``. The host hears nothing before `hostStart()` announced the identity it
    /// loaded, which then carries the latest one.
    ///
    /// `samePerson` says an anonymous person signed in, or that this is taken back: a flow on
    /// screen then keeps saving its answers. Identity changes run one at a time, on
    /// ``identityChanges``.
    private func changeIdentity(
        from previousDistinctId: String, samePerson: Bool, _ change: () async -> Void
    ) async {
        identitySwitchesInFlight += 1
        await change()
        let current = await identityStore.getDistinctId()
        if current != previousDistinctId {
            // A visitor's answers go into the user they sign in as, with the link. So do they back
            // when the link is refused. Another user's stay theirs.
            // What the app said of a visitor for their flags goes with them too.
            givenFlagContext = flagContext(for: previousDistinctId).flatMap {
                samePerson ? FlagContext($0.traits, owner: current) : nil
            }
            await adConsentState.follow(to: current, isSamePerson: samePerson)
            await inboxMessages.follow()
            await flowCoordinatorStorage?.personChanged(
                from: previousDistinctId, to: current, same: samePerson)
            // Signed flows of the identity left behind no longer verify. A client whose engine
            // runs no signed flows never made a generation, so it has none to delete.
            flowSubject.rotate()
            if flowSubject.adopted || options.flowRenderer?.engineCapabilities?.runsSignedFlows == true {
                await cacheManager.delete(FlowSubjectGeneration.cacheKey)
            }
            await pushRegistration.sync()
            await pushTopics.sync()
            await measurement.identityChanged()
            await noteCrashTimeline()
        }
        if let known = intake.currentIdentity, current != known.distinctId {
            let identityChange = VoidhashIdentityChange(
                distinctId: current, previousDistinctId: previousDistinctId,
                generation: IdentityGenerations.next())
            intake.setIdentity(identityChange)
            hostEvents.emit(.identity(identityChange))
        }
        // `personUpdates()` hears of the switch too: the person is now whoever is cached for
        // the new identity, or nobody yet.
        let person = await cachedPerson(distinctId: current)?.value ?? nil
        identitySwitchesInFlight -= 1
        publishedIdentity = current
        if current != previousDistinctId {
            publishPerson(person, of: current)
        }
    }

    /// Tells the host about the person of `distinctId`, when it is the current identity.
    private func announcePerson(_ state: Stale<SdkPerson?>, distinctId: String) {
        guard let identity = intake.currentIdentity, identity.distinctId == distinctId else {
            return
        }
        hostEvents.emit(
            .person(
                VoidhashPersonAnswer(
                    distinctId: distinctId, generation: identity.generation, state: state)))
    }

    /// Replaces non-finite numbers in host-supplied `attributes` with `null`, reporting them once,
    /// so neither the request body nor a queued `$set` can fail to encode.
    private func replacingNonFiniteNumbers(
        in attributes: [String: JSONValue], operation: String
    ) -> [String: JSONValue] {
        let sanitized = JSONValue.replacingNonFiniteNumbers(in: attributes)
        if !sanitized.nonFiniteKeyPaths.isEmpty {
            diagnostics.emit(
                .eviction, code: "NON_FINITE_NUMBER_REPLACED", operation: operation,
                message:
                    "Replaced non-finite numbers with null: \(sanitized.nonFiniteKeyPaths.joined(separator: ", "))"
            )
        }
        return sanitized.properties
    }

    static func personCacheKey(_ distinctId: String) -> String {
        return "person:\(distinctId)"
    }

    /// Records the backend's answer that `distinctId` has no person.
    static func missingPersonCacheKey(_ distinctId: String) -> String {
        return "person-none:\(distinctId)"
    }

    /// Flags are cached per identity and per requested key set, so a narrow `getFeatureFlags(["a"])`
    /// never answers a later `getFeatureFlags()` from a partial result.
    /// ``flagsCacheKey(distinctId:keys:)``, for an importer carrying another SDK's evaluations.
    @_spi(VoidhashHost)
    public static func hostFlagsCacheKey(distinctId: String, keys: [String]?) -> String {
        return flagsCacheKey(distinctId: distinctId, keys: keys)
    }

    static func flagsCacheKey(
        distinctId: String, keys: [String]?, contextId: String? = nil
    ) -> String {
        let person = "flags:\(distinctId):" + (contextId.map { "context:\($0):" } ?? "")
        guard let keys, !keys.isEmpty else {
            return "\(person)all"
        }
        let serialized = keys.sorted().map { "\($0.utf8.count):\($0)" }.joined()
        return "\(person)\(CacheNamespace.hash(serialized))"
    }

    /// Paywall answers are cached per identity, per engine, per interface revision and per
    /// location: the backend answers by what the engine can run (see
    /// ``FlowEngineCapabilities/cacheKey``) and by the revision of the location's interface the
    /// app was built against, so an app update that brings a newer engine or a newer revision
    /// starts from a fresh answer instead of one cached for the old one. Revision 0 leaves the
    /// key as it was before revisions existed, which keeps the answers cached until then.
    static func paywallCacheKey(
        distinctId: String, location: String, engine: FlowEngineCapabilities?, revision: Int = 0
    ) -> String {
        return "paywall:\(distinctId):\(paywallCacheVariant(engine: engine, revision: revision)):\(location)"
    }

    static func unassignedPaywallCacheKey(
        distinctId: String, location: String, engine: FlowEngineCapabilities?, revision: Int = 0
    ) -> String {
        return
            "paywall-unassigned:\(distinctId):\(paywallCacheVariant(engine: engine, revision: revision)):\(location)"
    }

    private static func paywallCacheVariant(engine: FlowEngineCapabilities?, revision: Int)
        -> String
    {
        let engineKey = engine?.cacheKey ?? "none"
        return revision == 0 ? engineKey : "\(engineKey)-r\(revision)"
    }

    // MARK: - Freshness, transport gating and refresh triggers

    /// Whether an outbound request is worth attempting: enabled, not paused by a rejected key,
    /// and not behind an open circuit breaker.
    ///
    /// Side-effect free — it consumes no breaker probe, so a read can use it to decide whether to
    /// serve cache without wedging a half-open host.
    private func canReachNetwork() async -> Bool {
        guard options.enabled, gate.allowsOutbound() else {
            return false
        }
        return await breaker.shouldAttempt(host: VoidhashClient.host(of: options.baseUrl))
    }

    /// Runs `work` under a circuit-breaker permit, releasing it on every exit.
    ///
    /// A half-open breaker hands out exactly one permit, so a path that returned without giving
    /// it back — a cancelled task, a deallocated client — would hold the host shut for the life
    /// of the process.
    ///
    /// - Parameter drainsPersonWrites: Whether a success drains the queued person writes, for
    ///   which it is fresh evidence that the backend is reachable. Person writes pass `false`
    ///   and settle the queue themselves.
    /// - Parameter reportsTransportFailure: Whether a failure that is not a rejected key is
    ///   reported as a diagnostic here; `false` for a caller that reports it itself.
    private func guarded<Value: Sendable>(
        _ operation: String,
        authenticationProbe: Bool = false,
        drainsPersonWrites: Bool = true,
        reportsTransportFailure: Bool = true,
        breakerHost: String? = nil,
        _ work: @Sendable () async throws -> Value
    ) async throws -> Value {
        let host = breakerHost ?? VoidhashClient.host(of: options.baseUrl)
        guard options.enabled, gate.allowsOutbound(probe: authenticationProbe) else {
            throw VoidhashApiError(
                code: VoidhashApiError.outboundPausedCode,
                message: "Outbound requests are paused: the publishable key was rejected")
        }
        guard let permit = await breaker.acquire(host: host) else {
            throw VoidhashApiError(
                code: VoidhashApiError.circuitOpenCode,
                message: "Requests to \(host) are paused while it recovers")
        }

        do {
            let value = try await work()
            await breaker.release(permit, retryableFailure: nil)
            if gate.isPaused {
                // A request that got through while the gate was paused (one that left before the
                // rejection landed, or the probe) proves the key works.
                gate.endProbe(succeeded: true)
                // The probe reports its own recovery; any other request resumes everything the
                // pause held, as a probe would.
                if !authenticationProbe {
                    didSurfaceAuthFailure = false
                    diagnostics.emit(
                        .auth, code: "AUTHENTICATION_RECOVERED", operation: operation,
                        message:
                            "The publishable key is accepted again; outbound requests resumed")
                    Task { [weak self] in
                        _ = await self?.drainPendingWork(freshEvidence: true)
                    }
                }
            }
            if drainsPersonWrites {
                kickPersonWriteDrain()
            }
            // A read the circuit turned away, one that lost the half-open probe to this request
            // included, goes now rather than when its timer fires.
            if !flagKeySetsAwaitingCircuit.isEmpty || personAwaitsCircuit {
                Task { [weak self] in
                    await self?.refreshReadsAfterCircuit()
                }
            }
            return value
        } catch is CancellationError {
            await breaker.abandon(permit)
            throw CancellationError()
        } catch {
            await recordNetworkFailure(
                error, operation: operation, permit: permit,
                reportsTransportFailure: reportsTransportFailure)
            throw error
        }
    }

    private func recordNetworkFailure(
        _ error: any Error, operation: String, permit: CircuitBreakerPermit,
        reportsTransportFailure: Bool = true
    ) async {
        let apiError = error as? VoidhashApiError

        if apiError?.isAuthFailure == true {
            // A rejected key is a configuration problem, not an outage: pausing keeps the SDK
            // from burning a user's session on requests that can only fail, and the breaker is
            // deliberately left closed so a key rotation takes effect immediately. Reported once
            // per pause, not for every request or failed probe that finds it paused already.
            if gate.pause() {
                diagnostics.emit(
                    .auth, code: "AUTHENTICATION_FAILED", operation: operation,
                    httpStatus: apiError?.statusCode,
                    message: "The publishable key was rejected; outbound requests are paused")
            }
            gate.endProbe(succeeded: false)
            await breaker.release(permit, retryableFailure: false)
            return
        }
        if apiError?.isLocal == true {
            // Nothing was sent, so the host's health is unknown; the caller gets the error.
            await breaker.abandon(permit)
            return
        }

        await breaker.release(
            permit, retryableFailure: apiError?.countsTowardsCircuitBreaker ?? true)
        guard reportsTransportFailure else {
            return
        }
        diagnostics.emit(
            .transport, code: apiError?.code ?? "NETWORK_ERROR", operation: operation,
            retryable: apiError?.isRetryable ?? true, httpStatus: apiError?.statusCode,
            message: String(describing: error))
    }

    /// Surfaces a rejected publishable key exactly once, and only to a read that had nothing to
    /// serve. A read backed by cache stays a success: the app keeps working.
    private func surfaceAuthFailureIfUnserved(hasCache: Bool) throws {
        guard gate.isPaused, !hasCache, !didSurfaceAuthFailure else {
            return
        }
        didSurfaceAuthFailure = true
        // Stands for the backend's tagged rejection that paused the gate, so it classifies as one.
        throw VoidhashApiError(
            code: "AUTHENTICATION_FAILED",
            message:
                "The publishable key was rejected. Requests are paused; queued data is retained.",
            statusCode: 401,
            tag: VoidhashApiError.authenticationTag
        )
    }

    /// Awaits `task` for at most the freshness budget, leaving it running when the budget wins.
    ///
    /// The refresh keeps going and lands in the cache for the next read, which is what makes a
    /// stale-but-present value feel instant without serving it forever.
    // The outcome is wrapped in a `Result` rather than an optional: `try?` collapses nested
    // optionals, which would make a successful `nil` person indistinguishable from a failed
    // fetch and silently turn an outage into "this user does not exist".
    private func value<Value: Sendable>(
        of task: Task<Value, any Error>,
        withinBudget: Bool
    ) async -> Result<Value, any Error>? {
        guard withinBudget else {
            return await VoidhashClient.outcome(of: task)
        }
        let budget = dependencies.freshnessBudgetMilliseconds
        let sleepForBudget = dependencies.budgetSleep
        let deadline = Task { await sleepForBudget(budget) }
        defer { deadline.cancel() }
        return await firstOutcome(of: task, before: deadline)
    }

    /// Suspends for `multiple` request timeouts of the client's session, which bounds how long a
    /// purchase call the host awaits waits on receipt delivery.
    private func requestTimeoutDeadline(_ multiple: Double) -> @Sendable () async -> Void {
        let milliseconds =
            dependencies.session.configuration.timeoutIntervalForRequest * 1000 * multiple
        let sleep = dependencies.budgetSleep
        return { await sleep(milliseconds) }
    }

    /// Drops every entry keyed by `previousDistinctId`: its person, flags, paywall resolutions
    /// and saved flow state. Paywalls are assigned per person, so the old identity's entries can never
    /// answer a read again and would otherwise sit in the store for good.
    private static func invalidatePerIdentityCache(
        previousDistinctId: String, in cacheManager: CacheManager
    ) async {
        await cacheManager.delete(VoidhashClient.personCacheKey(previousDistinctId))
        await cacheManager.delete(VoidhashClient.missingPersonCacheKey(previousDistinctId))
        await cacheManager.deleteByPrefix("flags:\(previousDistinctId):")
        await cacheManager.deleteByPrefix("paywall:\(previousDistinctId):")
        await cacheManager.deleteByPrefix("paywall-unassigned:\(previousDistinctId):")
        await cacheManager.deleteByPrefix("flow-state:\(previousDistinctId):")
    }

    /// Copies the anonymous person's snapshot to `externalUserId`, already stale so its first
    /// read revalidates, when nothing is cached for that id yet.
    ///
    /// The backend merges the anonymous person into the identified one, so until it has the
    /// alias the anonymous snapshot is the best answer for the new identity: without it a
    /// customer who bought anonymously and signs in while Voidhash is unreachable loses access.
    ///
    /// - Returns: Whether a snapshot was carried over.
    @discardableResult
    private static func carryAnonymousSnapshot(
        from anonymousDistinctId: String, to externalUserId: String, in cacheManager: CacheManager
    ) async -> Bool {
        guard
            await cacheManager.get(
                VoidhashClient.personCacheKey(externalUserId), as: SdkPerson.self) == nil,
            let snapshot = await cacheManager.get(
                VoidhashClient.personCacheKey(anonymousDistinctId), as: SdkPerson.self)
        else {
            return false
        }
        await cacheManager.setStale(
            VoidhashClient.personCacheKey(externalUserId), value: snapshot.value,
            expiresAt: snapshot.expiresAt)
        await cacheManager.delete(VoidhashClient.missingPersonCacheKey(externalUserId))
        return true
    }

    /// Copies the anonymous visitor's flag evaluations to `externalUserId`, already stale, for
    /// each key set nothing is cached for under that id yet.
    ///
    /// Flags are evaluated per person, so the visitor's answer for a user who just signed in is
    /// the best one until the user's own evaluation arrives: without it a sign-in while Voidhash
    /// is unreachable turns every flag back to its default. A stale entry is revalidated by the
    /// next read; sign-out and a switch to another user drop the entries with the rest of the
    /// identity's cache.
    ///
    /// - Returns: Whether any evaluation was carried over.
    @discardableResult
    private static func carryAnonymousFlags(
        from anonymousDistinctId: String, to externalUserId: String, in cacheManager: CacheManager
    ) async -> Bool {
        let prefix = "flags:\(anonymousDistinctId):"
        var carried = false
        for key in await cacheManager.getCacheKeys() where key.hasPrefix(prefix) {
            let targetKey = "flags:\(externalUserId):" + key.dropFirst(prefix.count)
            guard
                await cacheManager.get(targetKey, as: [SdkFeatureFlagResult].self) == nil,
                let evaluation = await cacheManager.get(key, as: [SdkFeatureFlagResult].self)
            else {
                continue
            }
            // The evaluation's own age, so the user's reads still tell the newer of a carried
            // full evaluation and a carried subset apart.
            await cacheManager.setStale(
                targetKey, value: evaluation.value, expiresAt: evaluation.expiresAt,
                createdAt: evaluation.createdAt)
            carried = true
        }
        return carried
    }

    private func observeConnectivity() {
        guard connectivitySubscription == nil else {
            return
        }
        connectivitySubscription = dependencies.connectivityMonitor.observe {
            [weak self, lifecycleQueue] isOnline in
            guard let self else {
                return
            }
            lifecycleQueue.enqueue { await self.handleConnectivityChange(isOnline: isOnline) }
        }
    }

    /// Reacts to the offline-to-online edge only: the path monitor reports every satisfied path
    /// update, and the initial report at subscription time is the current state, not a recovery.
    ///
    /// The recovery runs off the lifecycle queue: a backend that is slow to answer must not hold
    /// up the lifecycle transitions queued behind it.
    private func handleConnectivityChange(isOnline: Bool) async {
        guard !isShutDown else {
            return
        }
        // Failures without a usable path are the device's, not the backend's.
        await breaker.setDeviceOnline(isOnline)
        let previous = wasOnline
        wasOnline = isOnline
        guard isOnline, previous == false else {
            return
        }
        Task { [weak self] in
            await self?.handleConnectivityRestored()
        }
    }

    /// Flushes the queues and refreshes stale state the moment a usable path comes back, at most
    /// once a minute together with the foreground refresh so a flapping link cannot re-probe.
    ///
    /// Queued work goes before the store scan, which sends what it finds itself: a receipt the
    /// scan just failed to deliver is not sent a second time in the same recovery.
    private func handleConnectivityRestored() async {
        guard dependencies.runBackgroundRefreshes, !isShutDown,
            claimRecoveryRefresh(lastRefreshAt: &lastConnectivityRefreshAt)
        else {
            return
        }
        await breaker.halfOpenAll()
        await probeAuthPauseIfDue()
        await takeOverExtensionEvents()
        let canRefresh = await canReachNetwork()
        if canRefresh {
            await inboxMessages.sync()
            await inboxMessages.refreshIfShown()
            await drainPendingWork(freshEvidence: true)
            await refreshSchemaIfNeeded()
        }
        await reconcileStore()
        guard canRefresh else {
            return
        }
        _ = try? await refreshPerson()
        _ = try? await refreshFlags(keys: nil)
        // A device that was offline picks up a withdrawn release or a location switched off as
        // soon as it is back, not at the next foreground.
        await refreshStalePaywalls()
    }

    /// Refreshes the schema when the device has none, or the cached one is stale or was fetched
    /// for another app version, and adopts it at once so the scan that follows classifies with it.
    ///
    /// A launch that could not fetch the schema, or an app update whose first refresh failed,
    /// recovers here instead of running the whole session on what it had.
    private func refreshSchemaIfNeeded() async {
        guard !schemaIsFixed else {
            return
        }
        if let schema = await schemaManager.refreshIfNeeded(headers: await headerFactory.build()) {
            publishSchema(schema)
        }
    }

    /// A read an open circuit breaker turned away.
    private enum CircuitBlockedRead {
        case flags([String]?)
        case person
    }

    /// Remembers `read` for a refresh once the API circuit breaker admits a probe again, so an
    /// app that read nothing during the outage gets its flags announced through
    /// ``FeatureFlagOptions/onUpdate`` and finds the person refreshed, without waiting for a
    /// foreground or reconnect. Nothing is remembered when no breaker is holding the host shut.
    private func refreshWhenCircuitReopens(_ read: CircuitBlockedRead) async {
        guard dependencies.runBackgroundRefreshes, !isShutDown, !gate.isPaused,
            await breaker.nextAttemptAt(host: VoidhashClient.host(of: options.baseUrl)) != nil
        else {
            return
        }
        switch read {
        case .flags(let keys):
            flagKeySetsAwaitingCircuit.insert(keys)
        case .person:
            personAwaitsCircuit = true
        }
        await armReadsAfterCircuit()
    }

    /// Arms the timer that refreshes the reads an open circuit turned away, for when the breaker
    /// admits a request again. Nothing is armed while none waits, or no breaker holds the host.
    private func armReadsAfterCircuit() async {
        guard !flagKeySetsAwaitingCircuit.isEmpty || personAwaitsCircuit,
            dependencies.runBackgroundRefreshes, !isShutDown, !gate.isPaused,
            let reopensAt = await breaker.nextAttemptAt(
                host: VoidhashClient.host(of: options.baseUrl))
        else {
            return
        }
        scheduler.schedule(.readsAfterCircuit, at: reopensAt) { [weak self] in
            await self?.refreshReadsAfterCircuit()
        }
    }

    /// The app gave an identity token for `person`, whose requests waited for one: what is queued
    /// goes now, and the person and flags are refreshed when they are signed in.
    private func identityTokenArrived(for person: String) async {
        guard !isShutDown else {
            return
        }
        await pushTopics.sync()
        await inboxMessages.follow()
        await drainPendingWork(freshEvidence: true)
        guard await identityStore.getDistinctId() == person else {
            return
        }
        _ = try? await refreshPerson()
        _ = try? await refreshFlags(keys: nil)
    }

    /// Refreshes every read the circuit turned away. One the breaker refused again, or whose
    /// probe failed, waits for the breaker's next opening: an outage can outlast many cooldowns.
    private func refreshReadsAfterCircuit() async {
        guard !isShutDown else {
            return
        }
        let keySets = flagKeySetsAwaitingCircuit
        let refreshesPerson = personAwaitsCircuit
        flagKeySetsAwaitingCircuit = []
        personAwaitsCircuit = false
        if refreshesPerson {
            do {
                _ = try await refreshPerson()
            } catch let error where VoidhashClient.isTurnedAwayByCircuit(error) {
                personAwaitsCircuit = true
            } catch {}
        }
        for keys in keySets {
            do {
                _ = try await refreshFlags(keys: keys)
            } catch let error where VoidhashClient.isTurnedAwayByCircuit(error) {
                flagKeySetsAwaitingCircuit.insert(keys)
            } catch {}
        }
        await armReadsAfterCircuit()
    }

    /// Whether a request failed because the circuit refused it, or failed in a way that keeps the
    /// circuit shut: worth trying again once the breaker opens again.
    private static func isTurnedAwayByCircuit(_ error: any Error) -> Bool {
        guard let apiError = error as? VoidhashApiError else {
            return false
        }
        return apiError.code == VoidhashApiError.circuitOpenCode
            || apiError.countsTowardsCircuitBreaker
    }

    /// Tries one request to find out whether a rejected key has since been fixed.
    ///
    /// The auth pause is not a latch: a key that was rotated, a clock skew that resolved or a
    /// backend that briefly rejected the key would otherwise keep the SDK silent until the app is
    /// killed. One probe a minute costs nothing and recovers on its own. A probe the backend
    /// rejects again, or one that got no answer of the backend's (a transport failure, a `5xx`,
    /// an untagged `4xx`, a `2xx` whose body is not a JSON object, such as a proxy's or a
    /// maintenance page), schedules the next one.
    ///
    /// - Returns: Whether a probe ran and reopened the gate.
    @discardableResult
    private func probeAuthPauseIfDue() async -> Bool {
        guard gate.beginProbe() else {
            return false
        }
        let distinctId = await identityStore.getDistinctId()
        do {
            _ = try await fetchAndCachePerson(
                distinctId: distinctId, authenticationProbe: true)
        } catch let error as VoidhashApiError
            where error.isVerdict || error.isAwaitingIdentityToken
            || error.statusCode.map((200..<300).contains) == true
        {
            // The backend answered the request itself, with a verdict or with a person this SDK
            // could not decode, which carries its `2xx` status only when the body was a JSON
            // object: it accepted the key, which is all the probe asks.
        } catch {
            gate.endProbe(succeeded: false)
            scheduleAuthProbe()
            return false
        }
        gate.endProbe(succeeded: true)
        didSurfaceAuthFailure = false
        diagnostics.emit(
            .auth, code: "AUTHENTICATION_RECOVERED", operation: "client.probe",
            message: "The publishable key is accepted again; outbound requests resumed")
        return true
    }

    /// Arms the timer that probes the paused gate once the next probe is allowed, so a session
    /// that stays in the foreground recovers without waiting for a foreground or connectivity
    /// event. Nothing is armed while the gate is open, a probe is in flight, the app is in the
    /// background or the client was retired.
    private func scheduleAuthProbe() {
        guard dependencies.runBackgroundRefreshes, !isShutDown, let dueAt = gate.nextProbeAt
        else {
            return
        }
        scheduler.schedule(.authProbe, at: dueAt) { [weak self] in
            await self?.probeAuthPauseOnTimer()
        }
    }

    /// The timer's probe: on success it sends what the pause held back and refreshes the person,
    /// whose entitlements may have changed meanwhile.
    private func probeAuthPauseOnTimer() async {
        guard !isShutDown else {
            return
        }
        guard await probeAuthPauseIfDue() else {
            // Not due yet, or another trigger's probe is in flight; its outcome re-arms.
            scheduleAuthProbe()
            return
        }
        await drainPendingWork(freshEvidence: true)
        _ = try? await refreshPerson()
    }

    /// Foreground handler: half-opens the breaker, flushes and refreshes, at most once a minute.
    ///
    /// Queued work goes before the store scan, as in ``handleConnectivityRestored()``. Only
    /// locations whose cached answer is stale (older than 5 minutes) are re-resolved, one at a
    /// time: a fresh one would be a request per remembered location on every foreground for
    /// nothing. A failed resolve backs the rest off, as a read's refresh would.
    private func handleForeground() async {
        guard dependencies.runBackgroundRefreshes, !isShutDown,
            claimRecoveryRefresh(lastRefreshAt: &lastForegroundRefreshAt)
        else {
            return
        }
        await breaker.halfOpenAll()
        await probeAuthPauseIfDue()
        await takeOverExtensionEvents()
        let canRefresh = await canReachNetwork()
        if canRefresh {
            await drainPendingWork(freshEvidence: true)
            await refreshSchemaIfNeeded()
        }
        await reconcileStore()
        guard canRefresh else {
            return
        }
        _ = try? await refreshPerson()
        _ = try? await refreshFlags(keys: nil)
        await refreshStalePaywalls()
    }

    /// Re-resolves the remembered locations whose cached answer is stale, one at a time; a
    /// failed resolve backs the rest off. Run on a foreground and when connectivity returns, each
    /// at most once a minute.
    private func refreshStalePaywalls() async {
        guard paywallsEnabled else {
            return
        }
        let distinctId = await identityStore.getDistinctId()
        for location in knownLocations where isRefreshDue(.paywall) {
            let revision = flowRevision(of: location)
            guard await isPaywallStale(location, revision: revision, distinctId: distinctId)
            else {
                continue
            }
            _ = try? await refreshPaywall(
                location: location, revision: revision, distinctId: distinctId)
        }
    }

    /// Whether a cached flag evaluation or paywall answer has to be asked for again: it is stale,
    /// or it predates the credited ad, which its rules may match.
    private func needsRefresh<Value>(_ hit: CacheHit<Value>) -> Bool {
        hit.isStale || hit.createdAt <= targetingChangedAt
    }

    /// How long an answer asked for at `askedAt` stays fresh, counted from the asking: one that was
    /// on its way while the app was suspended is as old as that time. Not at all when the ad
    /// credited at `creditedAt` changed meanwhile.
    private func staleTime(_ milliseconds: Double, askedAt: Double, creditedAt: Double) -> Double {
        guard creditedAt == targetingChangedAt else { return 1 }
        let left = milliseconds - (clock.monotonicNow() - askedAt)
        // The cache takes 0 for "never stale", and a deadline already past as it is.
        return left > 0 ? left : -1
    }

    /// Voidhash credited this install to another ad than the flags and paywalls on this device
    /// were decided for, so they are decided again. Happens about once per install. Internal for tests.
    func creditedAdChanged() async {
        targetingChangedAt = clock.now()
        guard dependencies.runBackgroundRefreshes, !isShutDown, await canReachNetwork() else {
            return
        }
        _ = try? await refreshFlags(keys: nil)
        await refreshStalePaywalls()
    }

    private func isPaywallStale(_ location: String, revision: Int, distinctId: String) async
        -> Bool
    {
        let engine = options.flowRenderer?.engineCapabilities
        if let assigned = await cacheManager.get(
            VoidhashClient.paywallCacheKey(
                distinctId: distinctId, location: location, engine: engine, revision: revision),
            as: SdkResolvedFlow.self)
        {
            return needsRefresh(assigned)
        }
        if let unassigned = await cacheManager.get(
            VoidhashClient.unassignedPaywallCacheKey(
                distinctId: distinctId, location: location, engine: engine, revision: revision),
            as: Bool.self)
        {
            return needsRefresh(unassigned)
        }
        return true
    }

    /// Whether a recovery refresh may run now for the trigger owning `lastRefreshAt`; claims
    /// the window.
    private func claimRecoveryRefresh(lastRefreshAt: inout Double?) -> Bool {
        let timestamp = clock.monotonicNow()
        if let previous = lastRefreshAt,
            timestamp - previous < VoidhashClient.foregroundRefreshDebounceMilliseconds
        {
            return false
        }
        lastRefreshAt = timestamp
        return true
    }

    /// Whether a read may start a refresh for `plane`, rather than serving its cache until the
    /// backoff after the plane's last failed refresh has passed.
    ///
    /// - Parameter forced: The read asked for the backend's answer, so only a wait the server
    ///   asked for through `Retry-After` holds it back.
    private func isRefreshDue(_ plane: RefreshPlane, forced: Bool = false) -> Bool {
        guard let backoff = refreshBackoff[plane] else {
            return true
        }
        if forced && !backoff.requestedByServer {
            return true
        }
        return clock.monotonicNow() >= backoff.retryAt
    }

    /// Pushes the next read-triggered refresh of `plane` out after a failed one: by the server's
    /// `Retry-After` when it sent one, otherwise by the jittered config backoff. A failure that
    /// sent nothing (a paused gate, an open breaker, a cancelled caller) or a rejected key, which
    /// the gate handles, does not count.
    private func backOffRefresh(_ plane: RefreshPlane, after error: (any Error)?) {
        if error is CancellationError {
            return
        }
        let apiError = error as? VoidhashApiError
        if let apiError, apiError.isAuthFailure || apiError.isLocal || apiError.isRefusedLocally {
            return
        }
        let attempts = (refreshBackoff[plane]?.attempts ?? 0) + 1
        let delay =
            apiError?.retryAfterMilliseconds
            ?? NetworkPolicy.backoffMilliseconds(
                attempt: attempts, cap: NetworkPolicy.configBackoffCapMilliseconds)
        refreshBackoff[plane] = RefreshBackoff(
            attempts: attempts, retryAt: clock.monotonicNow() + delay,
            requestedByServer: apiError?.retryAfterMilliseconds != nil)
    }

    fileprivate static func outcome<Value: Sendable>(of task: Task<Value, any Error>) async
        -> Result<Value, any Error>
    {
        do {
            return .success(try await task.value)
        } catch {
            return .failure(error)
        }
    }

    /// A session like `session` whose whole-request timeout fits a flow package download, which
    /// can need longer than an API call on a slow network: the shared
    /// ``NetworkPolicy/downloadSession`` for the SDK's own session, one derived from an injected
    /// session otherwise.
    private static func downloadSession(like session: URLSession) -> URLSession {
        if session === NetworkPolicy.defaultSession {
            return NetworkPolicy.downloadSession
        }
        let configuration = session.configuration
        configuration.timeoutIntervalForResource = max(
            configuration.timeoutIntervalForResource,
            NetworkPolicy.downloadResourceTimeoutSeconds)
        return URLSession(configuration: configuration)
    }

    private static func host(of url: URL) -> String {
        return url.host ?? url.absoluteString
    }

    /// A file-backed record store, falling back to the cache adapter where no writable
    /// Application Support directory exists.
    private static func defaultRecordStore(
        namespace: String, name: String, adapter: any CacheAdapter, diagnostics: DiagnosticEmitter
    ) -> any RecordStore {
        if let store = FileRecordStore.applicationSupport(
            namespace: CacheNamespace.hash(namespace), name: name, diagnostics: diagnostics)
        {
            return store
        }
        return CacheAdapterRecordStore(adapter: adapter, key: "queue:\(name)")
    }

    private static var defaultBackgroundTaskRunner: any BackgroundTaskRunning {
        #if canImport(UIKit)
            return UIApplicationBackgroundTaskRunner()
        #else
            return NoopBackgroundTaskRunner()
        #endif
    }

    private static var defaultLifecycleObserver: any AppLifecycleObserving {
        #if canImport(UIKit)
            return NotificationCenterLifecycleObserver()
        #else
            return NoopAppLifecycleObserver()
        #endif
    }

    private static var defaultCrashDiagnostics: any CrashDiagnosticObserving {
        #if os(iOS) && canImport(MetricKit)
            return MetricKitCrashDiagnosticObserver()
        #else
            return NoopCrashDiagnosticObserver()
        #endif
    }

    private static let defaultOpenExternalUrl: @Sendable (String, Bool) async -> Void = { urlString, written in
        #if canImport(UIKit)
            await MainActor.run {
                guard let application = ExtensionSafeApplication.shared,
                    FlowLinkPolicy.permits(
                        urlString, origins: FlowLinkPolicy.listedOrigins(in: .main),
                        active: application.applicationState == .active, written: written),
                    let url = URL(string: urlString)
                else { return }
                application.open(url)
            }
        #endif
    }

    /// Yields each time the app becomes active again, until the task iterating it is cancelled.
    private static let appBecameActive: @Sendable () -> AsyncStream<Void> = {
        #if canImport(UIKit) && !os(watchOS)
            return AsyncStream { continuation in
                let task = Task {
                    for await _ in NotificationCenter.default.notifications(
                        named: UIApplication.didBecomeActiveNotification)
                    {
                        continuation.yield()
                    }
                    continuation.finish()
                }
                continuation.onTermination = { _ in task.cancel() }
            }
        #else
            return AsyncStream { $0.finish() }
        #endif
    }

    // MARK: - Host SDK surface

    /// Creates a client a host SDK drives, see ``VoidhashHostOptions``. Like
    /// ``init(publishableKey:options:)`` it retires the client holding the same storage.
    @_spi(VoidhashHost)
    public init(publishableKey: String?, options: VoidhashOptions, host: VoidhashHostOptions) {
        var dependencies = Dependencies.live()
        dependencies.host = host
        self.init(publishableKey: publishableKey, options: options, dependencies: dependencies)
    }

    /// Starts the client from local state and announces it to the host: waits for the device's
    /// first unlock and for initialization (which never waits on the network), then delivers,
    /// in this order, the loaded identity, the consent in effect, the schema when there is one
    /// and the cached person when there is one, followed by what happened meanwhile. Events the
    /// synchronous intake took before are handed to the queue under the loaded identity.
    @_spi(VoidhashHost)
    public func hostStart() async {
        guard options.enabled, !isShutDown, !dependencies.embedded else {
            return
        }
        start()
        await identityInitializationTask.value
        _ = try? await ensureInitialized()
        guard !isShutDown, stateLoaded.value else {
            return
        }
        await sessionManager.load()
        let distinctId = await identityStore.getDistinctId()
        let identity = VoidhashIdentityChange(
            distinctId: distinctId, previousDistinctId: "",
            generation: IdentityGenerations.next())
        intake.setIdentity(identity)
        var announcements: [VoidhashClientEvent] = [
            .identity(identity), .consent(analyticsConsentState.value),
        ]
        if let currentSchema, !currentSchema.isEmpty,
            let json = VoidhashClient.schemaJson(currentSchema)
        {
            announcements.append(.schema(json))
        }
        if let cached = await cachedPerson(distinctId: distinctId) {
            announcements.append(
                .person(
                    VoidhashPersonAnswer(
                        distinctId: distinctId, generation: identity.generation, state: cached)))
        }
        let droppedEvents = hostEvents.announce(announcements)
        if droppedEvents > 0 {
            diagnostics.emit(
                .eviction, code: "HOST_EVENT_DROPPED", operation: "client.start",
                message:
                    "Dropped the \(droppedEvents) oldest client event(s) held before the client started; it keeps \(HostEventSink.maxHeldBeforeAnnouncement)"
            )
        }
        let opened = intake.open(distinctId: distinctId)
        if opened.dropped > 0 {
            diagnostics.emit(
                .eviction, code: "ANALYTICS_EVENT_DROPPED", operation: "capture",
                message:
                    "Dropped the \(opened.dropped) oldest event(s) captured before the client started; it keeps \(HostIntake.maxHeldBeforeStart)"
            )
        }
        if opened.drains {
            Task { await self.drainIntake() }
        }
    }

    /// Queues person traits for the current identity without waiting on the network: they are
    /// queued behind any write for the same person when this returns, and the queue delivers
    /// them. They are on disk then too unless the queue's file could not be written, in which
    /// case they are kept in memory and written with the next write. Queued whatever the
    /// analytics consent, except an agreement to ad data sharing, which is left out without it,
    /// as in ``setPersonAttributesState(_:)``. The identity is read in order with identity changes, so traits queued before a
    /// switch belong to the identity switched away from, and those after it to the new one.
    ///
    /// - Throws: ``VoidhashStoreError`` with `INVALID_ARGUMENT` for a nested value.
    @_spi(VoidhashHost)
    public func queuePersonAttributes(_ attributes: [String: JSONValue]) async throws {
        guard options.enabled else {
            return
        }
        let nestedKeys = attributes.compactMap { key, value -> String? in
            switch value {
            case .array, .object:
                return key
            case .null, .bool, .number, .string:
                return nil
            }
        }
        guard nestedKeys.isEmpty else {
            throw VoidhashStoreError.invalidPersonTraits(keys: nestedKeys.sorted())
        }
        let attributes = await settlingAdDataSharing(in: attributes)
        guard !attributes.isEmpty else {
            return
        }
        switch await writeRoute() {
        case .direct:
            break
        case .forward(let successor):
            return try await successor.queuePersonAttributes(attributes)
        case .retired:
            return
        case .held:
            holdUntilStateLoads { client in try? await client.queuePersonAttributes(attributes) }
            return
        }
        let traits = replacingNonFiniteNumbers(in: attributes, operation: "person.traits")
        _ = try? await identityChanges.submit {
            let distinctId = await self.identityStore.getDistinctId()
            await self.personWrites.enqueuePersonTraits(traits, for: distinctId)
            await self.adConsentState.record(traits, for: distinctId)
        }.value
        kickPersonWriteDrain()
    }

    /// The identity the client adopted last, under its generation; `nil` before ``hostStart()``.
    @_spi(VoidhashHost)
    public nonisolated var currentIdentity: VoidhashIdentityChange? {
        return intake.currentIdentity
    }

    /// The groups the end user belongs to, read synchronously; empty before ``hostStart()``.
    @_spi(VoidhashHost)
    public nonisolated var currentGroups: [String: String] {
        guard options.enabled, !isShutDown, intake.isStarted else {
            return [:]
        }
        return identityStore.groups
    }

    /// Whether this client was retired, by ``shutdown()`` or by a newer client over the same
    /// storage. A retired client does no work of its own.
    @_spi(VoidhashHost)
    public nonisolated var isRetired: Bool {
        return retirement.value
    }

    /// Queues an event synchronously, stamped with the identity, groups, session and time of the
    /// call, in call order. Before ``hostStart()`` it is kept in memory, at most
    /// ``HostIntake/maxHeldBeforeStart`` of them, and attributed to the identity start loads.
    /// The standardized `$`-properties are added as ``capture(_:properties:)`` adds them.
    ///
    /// - Parameter capturedAt: When the event happened, for one the host held back; `nil` for now.
    @_spi(VoidhashHost)
    public nonisolated func captureNow(
        _ eventName: String, properties: [String: JSONValue], capturedAt: Double? = nil
    ) {
        guard options.enabled, !isShutDown else {
            return
        }
        let capturedAt = capturedAt ?? dependencies.analyticsNow()
        var capture = StampedCapture(
            name: eventName, properties: properties, capturedAt: capturedAt, distinctId: nil,
            sessionId: nil)
        if !VoidhashClient.joinsSession(capturedAt, now: dependencies.analyticsNow()) {
            capture.sessionId = ""
        }
        if intake.isStarted {
            capture.distinctId = intake.currentIdentity?.distinctId
            capture.groups = identityStore.groups
            if analyticsConsentState.value == .granted, capture.sessionId == nil {
                capture.sessionId = sessionManager.stampNow(at: capturedAt)
            }
        }
        if intake.take(capture) {
            Task { await self.drainIntake() }
        }
    }

    /// ``captureNow(_:properties:capturedAt:)`` for an error the app does not survive: returns once
    /// the event is stored on the device, or after a quarter of a second.
    @_spi(VoidhashHost)
    public nonisolated func captureFatalNow(
        _ eventName: String, properties: [String: JSONValue]
    ) {
        guard options.enabled, !isShutDown, intake.isStarted,
            analyticsConsentState.value == .granted
        else {
            captureNow(eventName, properties: properties)
            return
        }
        let capturedAt = dependencies.analyticsNow()
        let distinctId = intake.currentIdentity?.distinctId
        let groups = identityStore.groups
        let sessionId = sessionManager.stampNow(at: capturedAt)
        let stored = DispatchSemaphore(value: 0)
        Task.detached(priority: .userInitiated) { [analytics] in
            await analytics.capture(
                eventName, properties: properties, capturedAt: capturedAt, distinctId: distinctId,
                sessionId: sessionId, groups: groups, fromHost: true)
            await analytics.persist()
            stored.signal()
        }
        _ = stored.wait(timeout: .now() + 0.25)
    }

    private func drainIntake() async {
        while let capture = intake.next() {
            // Held while consent is pending like any other event, and then recorded under the
            // identity, groups and session of the grant, not the ones it was stamped with.
            if holdsPendingEvents {
                await record(
                    capture.name, properties: capture.properties, capturedAt: capture.capturedAt,
                    joinsSession: capture.sessionId != "", fromHost: true)
                continue
            }
            await settlePendingEvents()
            await analytics.capture(
                capture.name, properties: capture.properties, capturedAt: capture.capturedAt,
                distinctId: capture.distinctId, sessionId: capture.sessionId,
                groups: capture.groups, fromHost: true)
        }
    }

    /// The active analytics session id, read synchronously; empty when there is none, before
    /// ``hostStart()`` and without analytics consent.
    @_spi(VoidhashHost)
    public nonisolated func currentSessionId() -> String {
        guard options.enabled, !isShutDown, intake.isStarted,
            analyticsConsentState.value == .granted
        else {
            return ""
        }
        return sessionManager.activeIdNow(at: dependencies.analyticsNow()) ?? ""
    }

    /// ``getCurrentPersonState(forceFetch:)`` with the identity the answer was read under.
    @_spi(VoidhashHost)
    public func hostPersonState(forceFetch: Bool) async throws -> VoidhashPersonAnswer {
        let identity = intake.currentIdentity
        let state = try await getCurrentPersonState(forceFetch: forceFetch)
        return VoidhashPersonAnswer(
            distinctId: identity?.distinctId ?? "", generation: identity?.generation ?? 0,
            state: state)
    }

    /// ``getFeatureFlagsState(_:)`` with the identity the answer was read under.
    @_spi(VoidhashHost)
    public func hostFeatureFlags(_ keys: [String]?) async throws -> VoidhashFlagsAnswer {
        let identity = intake.currentIdentity
        let state = try await getFeatureFlagsState(keys)
        return VoidhashFlagsAnswer(
            distinctId: identity?.distinctId ?? "", generation: identity?.generation ?? 0,
            keys: keys, state: state)
    }

    /// Flushes for at most ``NetworkPolicy/awaitedCallBudgetMilliseconds``, then retires the
    /// client as ``shutdown()`` does, persisting what was not delivered for the next client.
    @_spi(VoidhashHost)
    public func shutdownAfterFlush() async -> FlushStatus {
        let status = isShutDown ? FlushStatus(flushed: 0, pending: 0) : await flush()
        await shutdown()
        return status
    }
}

/// Whether a person write reached the backend.
public enum PersonWriteStatus: String, Sendable, Equatable {
    /// The backend confirmed the write.
    case confirmed
    /// The write is queued and will be applied when the queue drains.
    case deferred
    /// Not sent and not queued: the only trait was an agreement to ad data sharing, which
    /// waits for analytics consent. Every other trait is sent whatever the consent.
    case skipped
}

/// Outcome of ``VoidhashClient/identifyState(externalUserId:email:name:)`` and
/// ``VoidhashClient/setPersonAttributesState(_:)``.
public struct PersonWriteResult: Sendable, Equatable {
    /// Whether the backend confirmed the write.
    public let status: PersonWriteStatus
    /// The person the SDK now holds; `nil` when nothing is cached and nothing was confirmed.
    public let person: SdkPerson?

    public init(status: PersonWriteStatus, person: SdkPerson?) {
        self.status = status
        self.person = person
    }
}

/// The outcome of `task` when it finishes before `deadline` does, `nil` when `deadline` finishes
/// first. `task` keeps running either way.
// Not a task group: a group awaits its children before returning, and `task` is meant to carry on
// past the deadline.
func firstOutcome<Value: Sendable>(
    of task: Task<Value, any Error>, before deadline: Task<Void, Never>
) async -> Result<Value, any Error>? {
    let race = FirstAcrossTheLine<Result<Value, any Error>?>()
    return await withCheckedContinuation { continuation in
        Task {
            race.resume(continuation, with: await VoidhashClient.outcome(of: task))
        }
        Task {
            await deadline.value
            race.resume(continuation, with: nil)
        }
    }
}

/// Resumes a continuation exactly once, whichever racer gets there first.
final class FirstAcrossTheLine<Value: Sendable>: @unchecked Sendable {
    private let lock = NSLock()
    private var isResumed = false

    func resume(_ continuation: CheckedContinuation<Value, Never>, with value: Value) {
        let shouldResume = lock.withLock { () -> Bool in
            guard !isResumed else {
                return false
            }
            isResumed = true
            return true
        }
        if shouldResume {
            continuation.resume(returning: value)
        }
    }
}

/// The schema source ``VoidhashClient`` hands its ``SchemaManager``: every fetch runs under the
/// client's outbound gate and circuit breaker.
private struct GuardedSchemaFetcher: SchemaFetching {
    let fetch: @Sendable ([String: String]) async throws -> RuntimeSchema

    func fetchSchema(headers: [String: String]) async throws -> RuntimeSchema {
        return try await fetch(headers)
    }
}

/// The development gateway ``VoidhashClient`` hands its ``PurchaseOrchestrator``: every request
/// runs under the client's outbound gate and the receipts' circuit breaker.
private struct GuardedDevelopmentPurchasing: DevelopmentPurchasing {
    let record: @Sendable ([String: String], SdkDevelopmentPurchaseBody) async throws -> Bool

    func developmentPurchase(headers: [String: String], body: SdkDevelopmentPurchaseBody)
        async throws -> Bool
    {
        return try await record(headers, body)
    }
}

/// The promotional offer signer ``VoidhashClient`` hands its ``PurchaseOrchestrator``: every
/// request runs under the client's outbound gate and circuit breaker.
private struct GuardedOfferSigner: PromotionalOfferSigning {
    let sign:
        @Sendable ([String: String], SdkPromotionalOfferSignatureBody) async throws
            -> SdkPromotionalOfferSignature

    func signPromotionalOffer(headers: [String: String], body: SdkPromotionalOfferSignatureBody)
        async throws -> SdkPromotionalOfferSignature
    {
        return try await sign(headers, body)
    }
}

/// Routes every orchestrator sync through the durable outbox.
///
/// The receipt is on disk before the request goes out, so an outage between the store handing a
/// transaction over and the backend recording it costs a retry, never the purchase. The outbox
/// sends the intent of the record the receipt is queued in.
struct OutboxTransactionSync: TransactionSyncing {
    let outbox: TransactionOutbox

    func restoreTransaction(headers: [String: String], body: SdkSyncTransactionBody) async throws
        -> SdkSyncTransactionResponse
    {
        return try await restoreTransaction(
            headers: headers, body: body,
            receipt: ReceiptReference(transactionId: body.transactionId))
    }

    func syncTransaction(headers: [String: String], body: SdkSyncTransactionBody) async throws
        -> SdkSyncTransactionResponse
    {
        return try await syncTransaction(
            headers: headers, body: body,
            receipt: ReceiptReference(transactionId: body.transactionId))
    }

    /// - Throws: ``VoidhashApiError`` when the receipt's send failed in transit, so a restore can
    ///   stop sending receipts into the outage. The receipt stays queued.
    func restoreTransaction(
        headers: [String: String], body: SdkSyncTransactionBody, receipt: ReceiptReference
    ) async throws -> SdkSyncTransactionResponse {
        let result = await outbox.restore(
            body, distinctId: OutboxTransactionSync.distinctId(in: headers), receipt: receipt)
        if result.transientFailureIds.contains(body.transactionId) {
            throw VoidhashApiError(
                code: "TRANSACTION_SYNC_DEFERRED",
                message: "Receipt \(body.transactionId) did not reach Voidhash; it stays queued")
        }
        return SdkSyncTransactionResponse(accepted: result.didAcknowledge(body.transactionId))
    }

    func captureTransaction(
        headers: [String: String], body: SdkSyncTransactionBody, receipt: ReceiptReference
    ) async {
        await outbox.stage(
            body, distinctId: OutboxTransactionSync.distinctId(in: headers), receipt: receipt)
    }

    func syncTransaction(
        headers: [String: String], body: SdkSyncTransactionBody, receipt: ReceiptReference
    ) async throws -> SdkSyncTransactionResponse {
        let result = await outbox.enqueue(
            body, distinctId: OutboxTransactionSync.distinctId(in: headers), receipt: receipt)
        return SdkSyncTransactionResponse(accepted: result.didAcknowledge(body.transactionId))
    }

    private static func distinctId(in headers: [String: String]) -> String {
        return headers.first { $0.key.caseInsensitiveCompare("x-distinct-id") == .orderedSame }?
            .value ?? ""
    }
}

#if canImport(UIKit)
    /// Holds the view controller a `presentFlow(location:revision:input:actions:from:)` call
    /// named, if any.
    final class PresentationTargetBox: @unchecked Sendable {
        private let lock = NSLock()
        private weak var storage: UIViewController?
        private var claims = 0

        var viewController: UIViewController? {
            return lock.withLock { storage }
        }

        /// Names the view controller the next flow is presented from.
        ///
        /// - Returns: The claim to ``release(_:)`` it with.
        func claim(_ viewController: UIViewController?) -> Int {
            return lock.withLock {
                claims += 1
                storage = viewController
                return claims
            }
        }

        /// Forgets the view controller `claim` named, unless a later presentation has named its
        /// own since: a flow that replaces another is presented after the call that presented
        /// the first has returned.
        func release(_ claim: Int) {
            lock.withLock {
                if claims == claim {
                    storage = nil
                }
            }
        }
    }

#endif

extension VoidhashClient {
    /// Awaits the schema manager's background refresh. Test affordance.
    func awaitSchemaRefreshForTesting() async {
        await schemaManager.awaitBackgroundRefresh()
    }

    /// Races two resumptions of one continuation. Test affordance for the freshness budget.
    static func raceForTesting(
        first: @escaping @Sendable () async -> Int,
        second: @escaping @Sendable () async -> Int
    ) async -> Int {
        let race = FirstAcrossTheLine<Int>()
        return await withCheckedContinuation { continuation in
            Task { race.resume(continuation, with: await first()) }
            Task { race.resume(continuation, with: await second()) }
        }
    }
}

extension VoidhashClient {
    /// Returns the current answer, or pending after at most the given number of milliseconds.
    public func getAttribution(timeoutMs: Int = 3000) async -> InstallAttribution {
        guard options.enabled, !isShutDown, options.installAttribution, !dependencies.embedded
        else {
            return .init(status: .unavailable)
        }
        start()
        let started = clock.monotonicNow()
        if !stateLoaded.value {
            let deadline = Task { await NetworkPolicy.sleep(milliseconds: Double(timeoutMs)) }
            defer { deadline.cancel() }
            let identity = Task<Bool, any Error> { await self.loadIdentity() }
            guard case .success(true) = await firstOutcome(of: identity, before: deadline) else {
                return .init(status: .pending)
            }
        }
        guard adAttributionConsent == .granted else { return .denied }
        startInstallAttribution()
        let elapsed = max(0, clock.monotonicNow() - started)
        return await measurement.result(timeoutMs: max(0, timeoutMs) - Int(elapsed))
    }

    /// Replays the latest answer and emits changes, including enrichment from Voidhash.
    public nonisolated func attributionUpdates() -> AsyncStream<InstallAttribution> {
        measurement.updates.stream()
    }

    /// Delivers links to every subscriber, replaying earlier opens once to the first listener.
    public nonisolated func deepLinks() -> AsyncStream<DeepLink> {
        measurement.links.stream()
    }

    /// Handles an incoming URL without taking over routing or throwing for malformed input.
    ///
    /// A link to a web purchase is redeemed instead: it answers with an empty path, does not reach
    /// ``deepLinks()``, and ``redemptions()`` says what came of it.
    @discardableResult
    public func handleDeepLink(_ url: URL) async -> DeepLink {
        guard options.enabled, await loadIdentity(), !dependencies.embedded else {
            return DeepLink(
                url: url, path: url.path, params: [:], isDeferred: false, linkId: nil, data: [:],
                campaign: nil, reengagement: nil)
        }
        start()
        if let link = redemptionLink(url) {
            await redemptionLinks.open(link)
            return DeepLink(
                url: url, path: "", params: [:], isDeferred: false, linkId: nil, data: [:],
                campaign: nil, reengagement: nil)
        }
        startInstallAttribution()
        await launchWithdrawal.value
        return await measurement.open(
            url, measure: options.installAttribution && dependencies.adServicesToken != nil)
    }

    /// Handles a universal link received by a scene or app delegate.
    @discardableResult
    @MainActor public func handleDeepLink(_ activity: NSUserActivity) async -> DeepLink? {
        guard activity.activityType == NSUserActivityTypeBrowsingWeb, let url = activity.webpageURL
        else { return nil }
        return await handleDeepLink(url)
    }

    /// What came of links to web purchases the app was opened with, which the SDK redeems itself.
    ///
    /// Every stream gets each result. The first also gets those from before it was made, such as
    /// that of the link which launched the app.
    public nonisolated func redemptions() -> AsyncStream<RedemptionResult> {
        let stream = redemptionLinks.results.stream()
        Task { [redemptionLinks] in await redemptionLinks.resultsWereHeard() }
        return stream
    }

    /// Redeems a link to a web purchase your app got another way, such as from a scanned code.
    ///
    /// The purchase becomes the current person's, who needs no account. Links your app is opened
    /// with need no call; see ``redemptions()``. Redeeming a link again as the same person answers
    /// the same, so it can be retried.
    ///
    /// - Returns: What came of it, ``RedemptionResult/invalid`` at once for an address that is no
    ///   such link.
    /// - Throws: When Voidhash cannot be reached or refuses for now. A disabled client throws
    ///   `CONFIGURATION_MISSING`.
    public func redeem(_ url: URL) async throws -> RedemptionResult {
        guard options.enabled, !isShutDown else { throw VoidhashClient.inactiveClient }
        guard let link = redemptionLink(url) else { return .invalid }
        return try await redeemForCurrentPerson(link)
    }

    private func redeemForCurrentPerson(_ link: URL) async throws -> RedemptionResult {
        guard await loadIdentity() else { throw VoidhashClient.identityUnavailable }
        let distinctId = await identityStore.getDistinctId()
        let headers = headerFactory.build(distinctId: distinctId)
        // Its own circuit: a limit on redemptions must not hold up anything else.
        let result: RedemptionResult = try await guarded(
            "links.redeem", breakerHost: "redemptions:" + VoidhashClient.host(of: options.baseUrl)
        ) { [apiClient] in
            let answer = try await apiClient.redeem(headers: headers, url: link.absoluteString)
            do {
                return try JSONDecoder().decode(RedemptionAnswer.self, from: answer).result()
            } catch {
                throw VoidhashApiError.invalidResponse("Missing redemption status", statusCode: 200)
            }
        }
        if case .redeemed(let person, _) = result,
            await identityStore.getDistinctId() == distinctId
        {
            // A person read under way may predate the purchase.
            personWriteGenerations[distinctId, default: 0] += 1
            await cachePerson(person, distinctId: distinctId)
        }
        return result
    }

    /// Makes a short link the current person can share.
    ///
    /// It opens your app at `path` with `data`, and for someone without the app the right store,
    /// after which their first launch gets both through ``deepLinks()``. Asking again for the same
    /// content returns the same link, also after the person signs in, so call it whenever they tap
    /// share.
    ///
    /// - Parameters:
    ///   - path: The path to open in your app, beginning with a single slash, without a query or
    ///     fragment.
    ///   - data: Values your app gets back with the path, up to 32 and 8 KB in all. Anyone with
    ///     the link can read them.
    ///   - campaign: A name for this kind of sharing, such as `recipe_share`, by which reports
    ///     group installs.
    ///   - channel: Where the person shares it, such as `messages`.
    ///   - preview: The card messengers show; without it they show the page the link leads to.
    /// - Throws: ``VoidhashLinkError`` with the reason there is no link, such as
    ///   ``VoidhashLinkError/Reason/offline``: creating a link needs the network. A disabled
    ///   client throws `CONFIGURATION_MISSING`.
    public func createLink(
        path: String, data: [String: String] = [:], campaign: String? = nil,
        channel: String? = nil, preview: LinkPreview? = nil
    ) async throws -> VoidhashLink {
        guard options.enabled, !isShutDown else { throw VoidhashClient.inactiveClient }
        guard await loadIdentity() else { throw VoidhashClient.identityUnavailable }
        let headers = headerFactory.build(distinctId: await identityStore.getDistinctId())
        let body = linkRequest(
            path: path, data: data, campaign: campaign, channel: channel, preview: preview)
        do {
            // Its own circuit: a limit on new links must not hold up anything else.
            return try await guarded(
                "links.create",
                breakerHost: "links:" + VoidhashClient.host(of: options.baseUrl)
            ) { [apiClient] in
                let answer = try await apiClient.createLink(headers: headers, body: body)
                do {
                    return try JSONDecoder().decode(VoidhashLink.self, from: answer)
                } catch {
                    throw VoidhashApiError.invalidResponse("Missing link", statusCode: 200)
                }
            }
        } catch let error as VoidhashApiError {
            throw VoidhashLinkError(error)
        }
    }

    /// Returns what the current person shares to invite friends with a referral program: their
    /// link and code, which stay the same, how many friends joined, and their own rewards.
    ///
    /// - Parameter program: The program's key, as Studio shows it.
    /// - Throws: ``VoidhashReferralError`` with the reason, such as
    ///   ``VoidhashReferralError/Reason/programNotFound`` while the program is off. A disabled
    ///   client throws `CONFIGURATION_MISSING`.
    public func getReferral(program: String) async throws -> Referral {
        return try await aboutReferrals("referral.get") { [apiClient, dependencies] headers in
            try await apiClient.referral(
                program: program, deviceId: dependencies.referralDeviceId(), headers: headers)
        }
    }

    /// Has the current person join with the referral code a friend gave them. Upper and lower
    /// case, spaces and dashes don't matter, and entering a code again is safe.
    ///
    /// Ask for it before the paywall: only what the person does after joining earns the rewards.
    ///
    /// - Returns: What came of the code. One that does not count is an answer, not an error.
    /// - Throws: ``VoidhashReferralError`` with the reason, such as
    ///   ``VoidhashReferralError/Reason/offline``: the code was not entered, so ask again. A
    ///   disabled client throws `CONFIGURATION_MISSING`.
    public func applyReferralCode(_ code: String) async throws -> ReferralCodeAnswer {
        let answer = try await aboutReferrals("referral.apply") { [apiClient, dependencies] headers in
            try await apiClient.applyReferralCode(
                code, deviceId: dependencies.referralDeviceId(), headers: headers)
        }
        // A reward without a waiting period may be theirs already.
        if answer == .applied { scheduleGrantRefresh() }
        return answer
    }

    /// Runs a request about referrals as the current person. Each kind has its own circuit: a
    /// limit on entering codes must not hold up anything else.
    private func aboutReferrals<Value: Sendable>(
        _ operation: String, _ request: @Sendable ([String: String]) async throws -> Value
    ) async throws -> Value {
        guard options.enabled, !isShutDown else { throw VoidhashClient.inactiveClient }
        guard await loadIdentity() else { throw VoidhashClient.identityUnavailable }
        let headers = headerFactory.build(distinctId: await identityStore.getDistinctId())
        do {
            return try await guarded(
                operation, breakerHost: "\(operation):" + VoidhashClient.host(of: options.baseUrl)
            ) { try await request(headers) }
        } catch let error as VoidhashApiError {
            throw VoidhashReferralError(error)
        }
    }

    /// Current ATT decision. Reading it never prompts.
    public nonisolated var trackingAuthorizationStatus: TrackingAuthorizationStatus { .current }

    /// Reads the current ATT status without prompting.
    public nonisolated func getTrackingAuthorizationStatus() -> TrackingAuthorizationStatus {
        trackingAuthorizationStatus
    }

    /// Asks once when undetermined. Throws TRACKING_USAGE_DESCRIPTION_MISSING for an unconfigured app.
    public func requestTrackingAuthorization() async throws -> TrackingAuthorizationStatus {
        guard options.enabled, !isShutDown else { return .notDetermined }
        let purpose = dependencies.trackingPurpose()
        guard FlowPermissions.canRequestTracking(purpose: purpose) else {
            throw VoidhashStoreError(
                code: "TRACKING_USAGE_DESCRIPTION_MISSING",
                message:
                    "Add NSUserTrackingUsageDescription to Info.plist before requesting tracking.")
        }
        _ = await FlowPermissions.requestTracking(purpose: purpose, warn: warn)
        await measurement.foreground()
        return trackingAuthorizationStatus
    }

    /// Queues a conversion update, subject to project settings, consent and Apple's active window.
    ///
    /// - Parameters:
    ///   - target: Whose postbacks report it: the install's, or on iOS 18 and later those of the
    ///     re-engagement ad that last opened the app.
    ///   - tag: The re-engagement ad's tag, from the `AdAttributionKitReengagementOpen` parameter of
    ///     the link it opened. Only needed when your app does not pass its links to
    ///     ``handleDeepLink(_:)-(URL)``.
    public func updateConversionValue(
        fine: Int, coarse: ConversionValue, lockWindow: Bool = false,
        target: ConversionTarget = .install, tag: String? = nil
    ) async {
        guard options.enabled, options.installAttribution, options.conversionValues,
            dependencies.adServicesToken != nil, await loadIdentity(),
            adAttributionConsent == .granted
        else { return }
        await launchWithdrawal.value
        await measurement.ready()
        switch target {
        case .install:
            await conversions.update(fine: fine, coarse: coarse, lockWindow: lockWindow)
        case .reengagement:
            await conversions.updateReengagement(
                fine: fine, coarse: coarse, lockWindow: lockWindow, tag: tag)
        }
        await conversions.waitForDelivery()
    }

    /// Registers an APNs token encoded in hex, or an FCM or Expo token. Retries survive relaunch.
    public func registerPushToken(_ token: String, provider: PushProvider = .apns) async {
        guard !token.isEmpty, !dependencies.embedded else { return }
        await writeWhenLoaded { client in
            guard !client.dependencies.embedded else { return }
            await client.pushRegistration.set(token, provider: provider)
        }
    }

    /// Stops pushes to the last registered device, retrying an offline unregister.
    public func unregisterPushToken() async {
        guard !dependencies.embedded else { return }
        await writeWhenLoaded { client in
            guard !client.dependencies.embedded else { return }
            await client.pushRegistration.set(nil)
        }
    }

    /// What your app's push notifications can be about, and which of it the current person gets.
    ///
    /// While Voidhash cannot be reached it answers with the topics last read on this device, and
    /// throws only when there are none.
    public func getTopics() async throws -> [Topic] {
        guard options.enabled, !dependencies.embedded else { return [] }
        guard await loadIdentity() else {
            if let successor = successor() { return try await successor.getTopics() }
            throw VoidhashClient.identityUnavailable
        }
        return try await pushTopics.list()
    }

    /// Subscribes the current person to a push topic, or unsubscribes them.
    ///
    /// Returns once the choice is stored on the device; it is delivered in the background, retried
    /// after an outage or a relaunch. A choice Voidhash refuses, as for a topic that no longer
    /// exists, is dropped and reported as the `PUSH_TOPIC_CHOICE_REFUSED` diagnostic.
    public func setTopic(_ topicId: String, subscribed: Bool) async {
        guard !topicId.isEmpty, !dependencies.embedded else { return }
        await writeWhenLoaded { client in
            await client.pushTopics.set(topicId, isSubscribed: subscribed)
        }
    }

    /// Push notifications in the app: the permission, what a tap opens, what shows while the app is
    /// open and the app's own switch.
    public nonisolated var push: VoidhashPush {
        return VoidhashPush(client: self)
    }

    /// The messages in the current person's inbox, which your app shows.
    public nonisolated var inbox: VoidhashInbox {
        return VoidhashInbox(client: self)
    }

    /// What `read` finds in the inbox of the live client; `nil` where there is no inbox.
    func readInbox<Value: Sendable>(
        _ read: @escaping @Sendable (InboxMessages) async throws -> Value
    ) async throws -> Value? {
        guard options.enabled, !dependencies.embedded else { return nil }
        guard await loadIdentity() else {
            if let successor = successor() { return try await successor.readInbox(read) }
            throw VoidhashClient.identityUnavailable
        }
        return try await read(inboxMessages)
    }

    func changeInbox(_ messageIds: [String], _ kind: InboxMessages.Change.Kind) async {
        let messageIds = messageIds.filter { !$0.isEmpty }
        guard !messageIds.isEmpty, !dependencies.embedded else { return }
        await writeWhenLoaded { client in await client.inboxMessages.change(messageIds, kind) }
    }

    nonisolated func inboxUpdates() -> AsyncStream<[InboxMessage]> {
        guard options.enabled, !dependencies.embedded else { return AsyncStream { $0.finish() } }
        let updates = inboxMessages.updates.stream()
        Task { await self.writeWhenLoaded { client in await client.inboxMessages.opened() } }
        return updates
    }

    func pushPermissionChanged() async {
        await writeWhenLoaded { client in await client.pushRegistration.refresh() }
    }

    func setPushEnabled(_ enabled: Bool) async {
        await writeWhenLoaded { client in await client.pushRegistration.setEnabled(enabled) }
    }

    func isPushEnabled() async -> Bool {
        guard options.enabled, await loadIdentity() else { return true }
        return await pushRegistration.isEnabled
    }

    /// Records a paid ad impression when analytics consent is granted. One without a network, a
    /// known currency or an amount is ignored and reported as `ANALYTICS_EVENT_INVALID`.
    public func trackAdRevenue(_ revenue: AdRevenue) async {
        guard options.enabled, await loadIdentity(), analyticsConsent == .granted else { return }
        guard !revenue.adNetwork.isEmpty, revenue.hasValidCurrency, revenue.revenueMicros >= 0,
            Double(exactly: revenue.revenueMicros) != nil
        else {
            diagnostics.emit(
                .eviction, code: "ANALYTICS_EVENT_INVALID", operation: "analytics.adRevenue",
                message: "Ignored ad revenue without a network, an ISO 4217 currency or an amount")
            return
        }
        await analytics.capture("$ad_revenue", properties: revenue.properties)
        await analytics.persist()
    }

    /// Adds defaults to later events until cleared or reset. Reserved names beginning with $ are ignored.
    ///
    /// - Parameter once: Keeps the value of a property that is already set and only adds the others.
    ///   A value holds until it is unset or cleared, also after a restart; ``reset()``,
    ///   ``signOut()`` and a withdrawal of analytics consent clear it.
    public func setEventProperties(_ properties: [String: JSONValue], once: Bool = false) async {
        await writeWhenLoaded { client in
            await client.analytics.setEventProperties(properties, once: once)
        }
    }

    /// Removes one event default.
    public func unsetEventProperty(_ name: String) async {
        await writeWhenLoaded { client in
            await client.analytics.unsetEventProperty(name)
        }
    }

    /// Removes all persisted event defaults.
    public func clearEventProperties() async {
        await writeWhenLoaded { client in
            await client.analytics.clearEventProperties()
        }
    }

    /// Records the ad personalization decision. A revocation always goes through.
    ///
    /// ``setConsent(_:)`` records this choice too, together with the others.
    @discardableResult
    public func setAdPersonalization(_ granted: Bool) async throws -> PersonWriteResult {
        try await setPersonAttributesState([PersonWrite.adPersonalizationTrait: .bool(granted)])
    }
}
