import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// Actions available to flows by default. An explicit list at setup restricts them.
///
/// Purchases, restores, closing and analytics need no grant. An action needing a capability the
/// app did not grant is dropped with a warning.
public enum FlowCapability: String, CaseIterable, Sendable, Hashable {
    /// Ask the user to allow notifications.
    case notifications
    /// Ask for App Tracking Transparency permission when the app has a usage description.
    case tracking
    /// Set attributes on the current person.
    case attributes
    /// Open links outside the app.
    case links
}

/// Why a flow could not be presented, or stopped being shown.
public enum FlowError: Error, Sendable, Equatable, CustomStringConvertible {
    /// The SDK is disabled or shut down.
    case disabled
    /// No published flow is assigned to the location for the current person.
    case notAssigned
    /// Nothing is cached for the location and the backend cannot be reached, the flow's package
    /// could not be downloaded, or the build on screen was withdrawn.
    case unavailable
    /// This SDK build cannot find its native renderer.
    case rendererMissing
    /// The flow's build uses a package format this SDK build cannot read; `abiVersion` names it.
    case unsupportedPackage(abiVersion: Int)
    /// There was nothing to present from, the renderer could not show the flow, or it could no
    /// longer draw a flow it was showing.
    case presentationFailed(String)
    /// The store answered and has none of the products the flow sells, so the flow is not shown:
    /// `missing` names them. A store that is slow or cannot be reached does not keep a flow from
    /// being shown, so `lookupError`, which would describe such a failure, is `nil`.
    case productsUnavailable(missing: [String], lookupError: String?)

    public var description: String {
        switch self {
        case .disabled:
            return "FLOW_DISABLED: Voidhash is disabled or shut down"
        case .notAssigned:
            return "FLOW_NOT_ASSIGNED: no flow is assigned to this location"
        case .unavailable:
            return
                "FLOW_UNAVAILABLE: the flow is not cached on this device and could not be loaded"
        case .rendererMissing:
            return
                "FLOW_RENDERER_MISSING: the native renderer is missing from this build of the SDK"
        case .unsupportedPackage(let abiVersion):
            return
                "FLOW_UNSUPPORTED_PACKAGE: the flow uses package format \(abiVersion), which this SDK build cannot read; report it with abiVersion \(abiVersion)"
        case .presentationFailed(let message):
            return "FLOW_PRESENTATION_FAILED: \(message)"
        case .productsUnavailable(let missing, let lookupError?):
            return
                "FLOW_PRODUCTS_UNAVAILABLE: the products the flow sells (\(missing.joined(separator: ", "))) could not be looked up: \(lookupError)"
        case .productsUnavailable(let missing, nil):
            return
                "FLOW_PRODUCTS_UNAVAILABLE: the store has no price for \(missing.joined(separator: ", "))"
        }
    }
}

/// Keeps the answers a person gave a flow between presentations. They are the runtime's own
/// record, handed back to it when the flow is presented again; an app reads a flow's outputs from
/// its ``FlowResult``.
struct FlowStateStore: Sendable {
    /// Whose answers are saved now: the distinct id in effect, `nil` while there is none.
    var person: @Sendable () async -> String?
    var load: @Sendable (_ person: String, _ key: String) async -> [String: JSONValue]?
    /// Saves nothing once someone else is in effect.
    var save: @Sendable (_ person: String, _ key: String, _ variables: [String: JSONValue]) async -> Void
    var clear: @Sendable (_ person: String, _ key: String) async -> Void

    init(
        person: @escaping @Sendable () async -> String?,
        load: @escaping @Sendable (_ person: String, _ key: String) async -> [String: JSONValue]?,
        save:
            @escaping @Sendable (
                _ person: String, _ key: String, _ variables: [String: JSONValue]
            ) async -> Void,
        clear: @escaping @Sendable (_ person: String, _ key: String) async -> Void
    ) {
        self.person = person
        self.load = load
        self.save = save
        self.clear = clear
    }
}

/// What a flow can reach in the app presenting it, which ``VoidhashClient`` builds over its own
/// purchase, analytics and person APIs.
struct FlowHost: Sendable {
    var capabilities: Set<FlowCapability>
    let liveFeedback: Bool
    let commerce: FlowCommerce
    /// The store products a flow can offer. Throws while it is not known which products the
    /// project has; ``FlowCoordinator/productsKnown()`` is called once it is.
    var getProducts: @Sendable () async throws -> [VoidhashProduct]
    /// Buys a product the flow chose, with the offer the flow names (`nil` for the automatic
    /// choice), naming the paywall it was started from so its revenue is credited to it. An
    /// offer that cannot be bought must fail the purchase, never buy the product at its regular
    /// price instead.
    var purchase:
        @Sendable (
            VoidhashProduct, _ offerId: String?, _ flowContext: SdkPurchaseFlowContext
        ) async throws -> VoidhashPurchaseResult
    /// Restores the end user's purchases and reads the person from Voidhash after it; throws when
    /// no restore ran or that read failed.
    var restorePurchases: @Sendable () async throws -> FlowRestore
    /// Queues an analytics event: one the flow tracks, or one the coordinator reports about a
    /// presentation: `$paywall_viewed`, `$paywall_load_failed`, `$paywall_load_cancelled`,
    /// `$paywall_completed` and `$paywall_dismissed`.
    var capture: @Sendable (_ event: String, _ properties: [String: JSONValue]) async -> Void
    var screen: @Sendable (_ name: String, _ properties: [String: JSONValue]) async -> Void
    var setAttribute: @Sendable (_ name: String, _ value: JSONValue) async throws -> Void
    /// A system permission's status, without asking: the app's handler of it, else the SDK's.
    var permissionStatus: @Sendable (String) async -> FlowPermissionStatus
    /// Asks the user for a system permission: the app's handler of it, else the SDK's.
    var requestPermission: @Sendable (String) async -> FlowPermissionResult
    /// Yields each time the app becomes active again, when a permission the user changed in the
    /// system settings meanwhile is read again; it finishes with the presentation's task.
    var becameActive: @Sendable () -> AsyncStream<Void>
    /// Opens a link; `written` when its address is one the signed flow holds, rather than one it
    /// worked out while it ran.
    var openUrl: @Sendable (String, _ written: Bool) async -> Void
    var state: FlowStateStore
    /// Locale identifier reported to the flow.
    var locale: String?
    var warn: VoidhashWarningHandler

    init(
        capabilities: Set<FlowCapability>,
        liveFeedback: Bool = false,
        commerce: FlowCommerce,
        getProducts: @escaping @Sendable () async throws -> [VoidhashProduct],
        purchase:
            @escaping @Sendable (VoidhashProduct, String?, SdkPurchaseFlowContext) async throws
            -> VoidhashPurchaseResult,
        restorePurchases: @escaping @Sendable () async throws -> FlowRestore,
        capture: @escaping @Sendable (String, [String: JSONValue]) async -> Void,
        screen: @escaping @Sendable (String, [String: JSONValue]) async -> Void,
        setAttribute: @escaping @Sendable (String, JSONValue) async throws -> Void,
        permissionStatus: @escaping @Sendable (String) async -> FlowPermissionStatus,
        requestPermission: @escaping @Sendable (String) async -> FlowPermissionResult,
        becameActive: @escaping @Sendable () -> AsyncStream<Void> = { AsyncStream { $0.finish() } },
        openUrl: @escaping @Sendable (String, Bool) async -> Void,
        state: FlowStateStore,
        locale: String?,
        warn: @escaping VoidhashWarningHandler
    ) {
        self.capabilities = capabilities
        self.liveFeedback = liveFeedback
        self.commerce = commerce
        self.getProducts = getProducts
        self.purchase = purchase
        self.restorePurchases = restorePurchases
        self.capture = capture
        self.screen = screen
        self.setAttribute = setAttribute
        self.permissionStatus = permissionStatus
        self.requestPermission = requestPermission
        self.becameActive = becameActive
        self.openUrl = openUrl
        self.state = state
        self.locale = locale
        self.warn = warn
    }
}

/// What a restore a flow started found, as Voidhash answered it.
struct FlowRestore: Sendable {
    /// The person Voidhash returned after the restore; `nil` when it has none.
    let person: SdkPerson?
    /// How many of the receipts Voidhash accepted can still grant access: those StoreKit counts
    /// among the current entitlements, and simulated purchases in development mode. Expired or
    /// refunded history is sent all the same but not counted. `0` when nothing restored can grant
    /// access, so there is no grant to wait for.
    let grantingReceipts: Int
    /// Reads the person again on the follow-up schedule, for access that lands a moment after
    /// its receipt was accepted, and returns the first holding an active grant or the last read.
    /// Throws when the last read fails; cancelled with the flow.
    let awaitGrant: @Sendable () async throws -> SdkPerson?

    init(
        person: SdkPerson?, grantingReceipts: Int,
        awaitGrant: @escaping @Sendable () async throws -> SdkPerson?
    ) {
        self.person = person
        self.grantingReceipts = grantingReceipts
        self.awaitGrant = awaitGrant
    }

    /// Whether `person` holds an active entitlement grant.
    static func grantsAccess(_ person: SdkPerson?) -> Bool {
        return person?.entitlements.grants.contains(where: \.isActive) == true
    }
}

/// A display check follows the show task through runtime preparation and is
/// captured by its view for subsequent window attachments.
@_spi(VoidhashFlows)
public struct FlowDisplay: Sendable {
    @TaskLocal public static var current = FlowDisplay()
    public var allowed: @Sendable () -> Bool = { true }
    public var quarantine: @Sendable () -> Void = {}
    public var elapsed: @Sendable () -> TimeInterval = { 0 }
    public var cancelLoading: FlowLoadingCancelledHandler?
    /// The journal scope of a signed assignment, a JSON array of five strings; `nil` for an
    /// unsigned one, which a renderer of signed flows refuses to load.
    public var journalScope: String?
    /// The app calls the app registered for this presentation, which the flow may call.
    public var endpoints: [String] = []
    /// Where the renderer vouches for the purchases and restores the end user pressed.
    public var presses = FlowPresses()
    /// The directory of the attempt journal; `nil` for the app's own. Only Studio's on-device
    /// preview names one, a temporary directory removed when the preview ends.
    public var journalDirectory: URL?
    /// The flow's `configure`, which the renderer hands the loaded flow before it draws its first
    /// frame; `nil` when there is none to wait for, and the flow is configured once it sends
    /// `ready`. Whoever asks is taken to deliver it: the first `ready` is then not answered.
    public var configuration: @Sendable () async -> String? = { nil }
}

/// The purchases and restores of one presentation that followed an ordinary press on the
/// flow's own control. A signed flow starts a checkout only for a request the renderer vouched
/// for, once: a timer, a gesture, an app reply or restored state is never a press.
@_spi(VoidhashFlows)
public final class FlowPresses: @unchecked Sendable {
    private let lock = NSLock()
    private var vouched: Set<String> = []

    public init() {}

    /// Vouches that the flow asked for checkout request `requestId` in answer to a press.
    public func vouch(_ requestId: String) {
        lock.lock()
        defer { lock.unlock() }
        vouched.insert(requestId)
    }

    /// Whether request `requestId` was vouched for; a vouch is spent by its first check.
    func spend(_ requestId: String) -> Bool {
        lock.lock()
        defer { lock.unlock() }
        return vouched.remove(requestId) != nil
    }
}

/// A resolver may authorize an alternative for one request. Disabled by default.
/// Preflight runs before any presentation state or exposure is created.
struct AuthorizedFlowAlternative: Sendable {
    let preferredBytes: Data
    let admit: @Sendable (Data) -> Bool
    let alternative: @Sendable () -> FlowAssignment
}

struct FlowAssignment: Sendable {
    let answer: SdkResolvedFlow
    var bundled: Data?
    var allowed: @Sendable () -> Bool = { true }
    var confirm: @Sendable () async -> Void = {}
    var quarantine: @Sendable () -> Void = {}
    var authorizedAlternative: AuthorizedFlowAlternative?
    /// The choice journal scope of a signed assignment; `nil` for an unsigned one.
    var journalScope: String?
    /// The flow this device showed here before, with an assignment of its own, for while this
    /// one's package cannot be downloaded; `nil` when there is none it may still show.
    var previous: @Sendable () async -> FlowAssignment? = { nil }
}

/// Presents flows and answers every message they send.
///
/// The first screen can appear while products load. The `configure` envelope provides the
/// current products, granted capabilities and saved state; the renderer asks for it before it
/// draws the first frame, and a presenter that does not gets it in answer to `ready`. Later
/// product snapshots update the available quotes. Both `purchase` and `restore` run through the host's single
/// purchase and restore entry points and report their progress, and `finish`, `close`, a
/// completed purchase or restore end the flow with a ``FlowResult``. An `appAction` runs the
/// handler the presentation registered for it and is answered with its reply. Permissions,
/// attributes, links, analytics and saved state go to the ``FlowHost``. The renderer only relays
/// messages.
///
/// Each presentation reports to analytics through the host's `capture`: its first event (viewed,
/// failed or cancelled before its first frame) and, once viewed, how it ended. A preload reports
/// nothing.
///
/// One flow is on screen at a time, and the presenter is never asked for two transitions at
/// once: a flow is dismissed only after its presentation finished, the next one is presented only
/// after the one before it left the screen, and a presentation returns its result only then.
actor FlowCoordinator {
    /// Loads the verified bytes of a location's flow package, never falling back to a package
    /// `withdrawn` lists.
    typealias PackageLoader =
        @Sendable (
            _ location: String, _ package: SdkResolvedFlow.FlowPackage, _ withdrawn: [String]
        ) async throws -> LoadedFlowPackage

    /// Resolves what is assigned to a location for an app built against `revision` of the
    /// location's interface.
    typealias PaywallResolver =
        @Sendable (_ location: String, _ revision: Int) async throws -> FlowAssignment?

    /// The flow the app bundles for a location at `revision` of its interface, for a
    /// presentation whose location could not be resolved; `nil` when there is none to show.
    typealias BundledFlowLoader =
        @Sendable (_ location: String, _ revision: Int) async -> FlowAssignment?

    /// How a presentation ended, or why nothing was presented.
    private typealias Ending = Result<FlowResult, FlowError>

    /// A permission's system prompt being shown, and the requests waiting for its answer, by
    /// session and request id.
    private final class PermissionPrompt {
        var task: Task<Void, Never>?
        var waiters: [String: CheckedContinuation<FlowPermissionResult, Never>] = [:]
    }

    /// The `state` messages of a flow no one read yet, in the order it sent them. Kept beside the
    /// other messages, so what the flow reports as it leaves the screen is never behind one that
    /// takes its time.
    private final class ReportedStates: @unchecked Sendable {
        private let lock = NSLock()
        private var messages: [String] = []

        func add(_ message: String) {
            lock.withLock { messages.append(message) }
        }

        func take() -> [String] {
            return lock.withLock {
                defer { messages = [] }
                return messages
            }
        }
    }

    /// One flow handed to the presenter. Only one holds the screen at a time.
    private final class Session {
        let id: Int
        let location: String
        let flowId: String?
        /// What the presentation reports to analytics.
        let report: FlowPresentationReport
        /// The paywall a purchase started here names.
        let flowContext: SdkPurchaseFlowContext
        /// Key of the flow's saved answers.
        let stateKey: String
        /// Whose saved answers the flow reads and writes; `nil` before it is configured, and once
        /// someone else took over.
        var keeper: String?
        /// The answers as the runtime last reported them, or as they were saved before.
        var answers: [String: JSONValue]?
        /// Reads the saved answers, while that is under way.
        var answersReading: Task<Void, Never>?
        let productIds: [String]
        /// The products the flow sells, as the store last returned each. Empty until prices arrive.
        var products: [VoidhashProduct]
        /// Paywalls end after a purchase or restore; onboarding flows continue.
        let shouldEndFlowOnPurchase: Bool
        /// The screens, by index, that give the end user no way to leave without buying; the
        /// presenter draws its own close control while the flow shows one.
        let screensWithoutExit: Set<Int>
        /// Whether the presenter was last told to show its close control.
        var showsFallbackClose = false
        /// The app's handlers by action name.
        let actions: [String: FlowActionHandler]
        /// The app's inputs, as last set.
        var input: [String: FlowValue]
        /// Whether the flow has its `configure`: from then on a changed input is sent to it.
        var isConfigured = false
        /// Whether the flow has its `configure` from before its first frame, and has not sent the
        /// `ready` that asks for it yet.
        var isConfiguredBeforeReady = false
        /// The outputs the flow last reported.
        var output: [String: FlowValue] = [:]
        let states = ReportedStates()
        /// App action handlers still running, by the `requestId` of their call; cancelled when
        /// the flow ends.
        var appActions: [String: Task<Void, Never>] = [:]
        /// How the flow ended, set as soon as that is decided: its messages are ignored from
        /// then on, other than the answers it still reports. The caller hears it once the flow has
        /// left the screen.
        var result: Ending?
        /// The presenter showing the flow; yields whether it got on screen.
        var presentation: Task<Bool, any Error>?
        let assignment: FlowAssignment
        /// The addresses written in the flow, which open without the app listing them.
        let links: Set<String>
        /// The words for how long a plan or an offer runs, in the language the flow shows.
        let words: FlowPeriodWords
        var displayDeadline: Task<Void, Never>?
        /// Takes the flow off the screen and then returns `result` to the caller.
        var ending: Task<Void, Never>?
        var continuation: CheckedContinuation<Ending, Never>?
        var grantWait: Task<SdkPerson?, any Error>?
        var requests: Set<String> = []
        var deadlines: [String: Task<Void, Never>] = [:]
        /// The lookup of the products that ran alongside the package, while its answer is still to
        /// be sent to the flow.
        var productLookup: Task<[VoidhashProduct], any Error>?
        /// Whether a purchase or restore of this flow is running.
        var actionInFlight = false
        var revision = UUID().uuidString
        var storeStatus = PaywallBridgeStatus.loading
        /// Never locked: a purchase that waits, or whose result is unknown, holds up no other. The
        /// store refuses what the end user has, and the transaction observer takes a late result.
        var commerce: [String: Any] {
            [
                "commerceRevision": revision, "storeStatus": storeStatus.rawValue, "locked": false,
                "quotes": products.flatMap { $0.flowQuotes(in: words) },
            ]
        }
        /// Answers the flow's `ready`; a purchase or restore waits for it.
        var configuring: Task<Void, Never>?
        /// Reads the store's products again after the last purchase or restore and sends them to
        /// the flow; cancelled by the next one and when the flow ends.
        var productRefresh: Task<Void, Never>?
        /// Feeds the flow's messages to the coordinator; finished when the session ends, which
        /// ends the task reading them.
        var messages: AsyncStream<String>.Continuation?
        /// Answers the flow's permission requests still waiting for the user, by request id;
        /// cancelled when the flow ends.
        var permissionRequests: [String: Task<Void, Never>] = [:]
        /// The permission statuses the flow was last told, by name; read again whenever the app
        /// becomes active, until the flow ends.
        var permissionStatuses: [String: String] = [:]
        /// The read of the statuses that ran alongside the package.
        var permissionLookup: Task<[String: String], Never>?
        var permissionWatch: Task<Void, Never>?
        /// The checkout requests the renderer vouched an ordinary press for.
        let presses = FlowPresses()

        init(
            id: Int, location: String, flowId: String?, report: FlowPresentationReport,
            assignment: FlowAssignment, links: Set<String>, words: FlowPeriodWords,
            flowContext: SdkPurchaseFlowContext, stateKey: String, productIds: [String],
            products: [VoidhashProduct], shouldEndFlowOnPurchase: Bool,
            screensWithoutExit: Set<Int>, input: [String: FlowValue],
            actions: [String: FlowActionHandler]
        ) {
            self.id = id
            self.location = location
            self.flowId = flowId
            self.assignment = assignment
            self.links = links
            self.words = words
            self.report = report
            self.flowContext = flowContext
            self.stateKey = stateKey
            self.productIds = productIds
            self.products = products
            self.shouldEndFlowOnPurchase = shouldEndFlowOnPurchase
            self.screensWithoutExit = screensWithoutExit
            self.input = input
            self.actions = actions
        }
    }

    /// A presentation with nothing on screen yet: it is resolving its location, loading its
    /// package or waiting for the flow before it to leave the screen.
    private final class PendingPresentation {
        var isCancelled = false
        /// How the presentation ends once cancelled: dismissed, unless the client was shut
        /// down under it or it ran out of time.
        var cancelledResult = FlowCoordinator.dismissedUnshown
        /// Whether it was cancelled for running out of time, rather than by the app.
        var timedOut = false
        /// Who cancelled it: the app, unless the end user left the presenter's loading state.
        var canceller = FlowPresentationReport.Canceller.app
        /// What the presentation reports to analytics.
        let report: FlowPresentationReport
        /// Cancels the presentation when it has taken too long to reach the presenter.
        var deadline: Task<Void, Never>?
        /// The session to present and its package, or why there is none, once resolved and
        /// loaded.
        var loaded: Result<Loaded, FlowError>?
        /// Resumed when `loaded` is set or the presentation is cancelled, whichever is first.
        var loading: CheckedContinuation<Void, Never>?

        init(report: FlowPresentationReport) {
            self.report = report
        }
    }

    private let presenter: (any FlowPresenting)?
    private let loadPackage: PackageLoader
    private let resolveFlow: PaywallResolver
    private let host: FlowHost
    private let presentationDeadline: @Sendable () async -> Void
    /// Returns once a purchase or restore has waited its time for the store's products read again.
    private let productRefreshBudget: @Sendable () async -> Void
    /// Returns once a flow ready to be shown has waited its time for the store's first answer.
    private let productLookupBudget: @Sendable () async -> Void
    private let appReplyDeadline: @Sendable (UInt64) async throws -> Void
    /// Monotonic milliseconds, which a presentation's load time is measured in.
    private let now: @Sendable () -> Double
    private let bundledFlow: BundledFlowLoader?
    /// The analytics the flows reported last, which the next report waits for: the events of a
    /// presentation are captured in the order they happened.
    private var reporting: Task<Void, Never>?
    /// The session holding the screen, from before its presentation until it has left.
    private var active: Session?
    /// The images reported refused, as `<package sha256>\n<url>`: each is reported once per
    /// package while the process lives, however often a flow asks for it again.
    private var refusedImages: Set<String> = []
    private var pending: [Int: PendingPresentation] = [:]
    private var nextSessionId = 0
    private var isShutDown = false
    /// The system prompt of each permission being asked for, by name: a second request for it,
    /// from any flow, waits for the same answer instead of asking again. A prompt no live
    /// presentation waits for any more is forgotten, so one that never returns holds up only
    /// the presentations that asked while it was up.
    private var permissionPrompts: [String: PermissionPrompt] = [:]
    /// Tasks still reading a flow's messages: one per flow whose session has not ended. Test
    /// affordance.
    private(set) var runningMessageLoops = 0

    /// - Parameters:
    ///   - presenter: The renderer's presenter. A build without a renderer passes `nil` and
    ///     every presentation fails with ``FlowError/rendererMissing``.
    ///   - loadPackage: Loads a flow package's verified bytes.
    ///   - resolveFlow: Resolves what is assigned to a location for the interface revision
    ///     the presentation names; throws when nothing is cached and the backend cannot be
    ///     reached.
    ///   - host: What flows can reach in the app.
    ///   - presentationDeadline: Returns once a presentation has had its time to reach the
    ///     screen, ``NetworkPolicy/flowPresentationDeadlineSeconds`` unless a test says
    ///     otherwise.
    ///   - productRefreshBudget: Returns once a purchase or restore in a flow that goes on has
    ///     waited long enough for the products read again before the flow hears its result,
    ///     ``NetworkPolicy/flowProductRefreshBudgetSeconds`` unless a test says otherwise.
    ///   - productLookupBudget: Returns once a flow that is ready to be shown has waited long
    ///     enough for the products it sells, and once more for what else it is configured with,
    ///     ``NetworkPolicy/flowProductLookupBudgetSeconds`` unless a test says otherwise.
    ///   - appReplyDeadline: Waits the requested milliseconds unless cancelled by a reply.
    ///   - now: Monotonic milliseconds, for the load time a presentation reports.
    ///   - bundledFlow: The flow the app bundles for a location, shown when `resolveFlow`
    ///     throws and the presenter reads its package; `nil` for none.
    init(
        presenter: (any FlowPresenting)?,
        loadPackage: @escaping PackageLoader,
        resolveFlow: @escaping PaywallResolver,
        host: FlowHost,
        presentationDeadline: @escaping @Sendable () async -> Void = {
            await NetworkPolicy.sleep(
                milliseconds: NetworkPolicy.flowPresentationDeadlineSeconds * 1000)
        },
        productRefreshBudget: @escaping @Sendable () async -> Void = {
            await NetworkPolicy.sleep(
                milliseconds: NetworkPolicy.flowProductRefreshBudgetSeconds * 1000)
        },
        productLookupBudget: @escaping @Sendable () async -> Void = {
            await NetworkPolicy.sleep(
                milliseconds: NetworkPolicy.flowProductLookupBudgetSeconds * 1000)
        },
        appReplyDeadline: @escaping @Sendable (UInt64) async throws -> Void = {
            try await Task.sleep(nanoseconds: $0 * 1_000_000)
        },
        now: @escaping @Sendable () -> Double = { SystemVoidhashClock().monotonicNow() },
        bundledFlow: BundledFlowLoader? = nil
    ) {
        self.presenter = presenter
        self.loadPackage = loadPackage
        self.resolveFlow = resolveFlow
        self.host = host
        self.presentationDeadline = presentationDeadline
        self.productRefreshBudget = productRefreshBudget
        self.productLookupBudget = productLookupBudget
        self.appReplyDeadline = appReplyDeadline
        self.now = now
        self.bundledFlow = bundledFlow
    }

    /// Loads the package `release` would be shown with, so the next presentation needs no
    /// download. A preload is not a presentation: it reports nothing.
    ///
    /// - Parameter withdrawn: The packages the answer naming `release` lists as withdrawn.
    func preload(
        location: String, release: SdkResolvedFlow.Release, withdrawn: [String] = []
    ) async throws {
        guard let presenter, let flowPackage = release.flowPackage,
            presenter.supportsFlowPackage(flowPackage)
        else {
            return
        }
        _ = try await loadPackage(location, flowPackage, withdrawn)
    }

    /// Presents the flow assigned to `location` and returns how it ended, once it has left
    /// the screen.
    ///
    /// A flow already on screen is closed first; its presentation ends as
    /// ``FlowResult/dismissed``. Cancelling the calling task, or ``dismiss()``, closes the flow,
    /// or keeps it from being shown while it is still loading; the presentation then ends as
    /// ``FlowResult/dismissed``.
    ///
    /// A flow without a displayed, configured frame within
    /// ``NetworkPolicy/flowPresentationDeadlineSeconds`` of this call is not shown, then or
    /// later: by then the user is doing something else. The presentation fails with
    /// ``FlowError/unavailable``, while its package is still downloaded and cached for the next
    /// one. Once the configured flow is visible, no deadline applies.
    ///
    /// - Parameters:
    ///   - location: The slug of the location.
    ///   - revision: The revision of the location's interface the app was built against, 0
    ///     for none. The location is resolved for it.
    ///   - input: The app's inputs by name, sent to the flow when it is configured.
    ///   - actions: Handlers of the app actions the flow may call, by name. A handler runs on a
    ///     task that is cancelled when the flow ends. A call with no handler, and a handler
    ///     that throws, fail the call in the flow.
    ///
    /// The products the flow sells are looked up while its package loads. A flow whose products the
    /// store does not have fails with ``FlowError/productsUnavailable(missing:lookupError:)``; one
    /// whose store is slow or cannot be reached is shown, and gets its prices once they arrive.
    ///
    /// - Throws: ``FlowError`` when the flow could not be presented, or could no longer be
    ///   drawn while it was shown.
    func present(
        location: String, revision: Int = 0, input: [String: FlowValue] = [:],
        actions: [String: FlowActionHandler] = [:]
    ) async throws -> FlowResult {
        guard !isShutDown else {
            throw FlowError.disabled
        }
        guard let presenter else {
            host.warn(FlowError.rendererMissing.description)
            throw FlowError.rendererMissing
        }

        nextSessionId += 1
        let id = nextSessionId
        let presentation = PendingPresentation(
            report: FlowPresentationReport(location: location, startedAt: now()))
        pending[id] = presentation
        presentation.deadline = Task { [presentationDeadline] in
            await presentationDeadline()
            guard !Task.isCancelled else {
                return
            }
            await self.presentationTookTooLong(id, location: location)
        }
        // Ended on every path of `present(id:request:presenter:)`.
        presenter.beginLoading(presentation: id, locationSlug: location) { [weak self] in
            Task { await self?.endUserLeftLoading(id) }
        }
        let request = Request(
            location: location, revision: revision, input: representable(input, in: location),
            actions: actions)
        return try await withTaskCancellationHandler {
            let ending = await present(id: id, request: request, presenter: presenter)
            // The caller hears how it ended once its events are queued.
            await reporting?.value
            return try ending.get()
        } onCancel: {
            Task { await self.cancel(id) }
        }
    }

    /// A presentation's session with its verified package, ready for the presenter.
    private struct Loaded {
        let session: Session
        let package: Data
        let flowPackage: SdkResolvedFlow.FlowPackage
    }

    /// What a presentation was asked to show.
    private struct Request: Sendable {
        let location: String
        let revision: Int
        let input: [String: FlowValue]
        let actions: [String: FlowActionHandler]
    }

    private func present(id: Int, request: Request, presenter: any FlowPresenting) async
        -> Ending
    {
        guard let presentation = pending[id] else {
            return FlowCoordinator.dismissedUnshown
        }
        defer {
            presentation.deadline?.cancel()
            pending[id] = nil
        }
        guard let loaded = await load(id: id, request: request, presenter: presenter) else {
            reportCancelled(presentation)
            await presenter.endLoading(presentation: id)
            return presentation.cancelledResult
        }
        let session: Session
        let package: Data
        let flowPackage: SdkResolvedFlow.FlowPackage
        switch loaded {
        case .success(let loaded):
            (session, package, flowPackage) = (loaded.session, loaded.package, loaded.flowPackage)
        case .failure(let error):
            if let reason = presentation.report.loadFailure {
                report(presentation.report.failed(reason, at: now()))
            }
            await presenter.endLoading(presentation: id)
            return .failure(error)
        }

        // Calls can overlap, and each wait below lets another one in: the screen is taken only
        // when no session holds it, checked again after every wait.
        while let previous = active, pending[id]?.isCancelled == false {
            await end(previous, outcome: FlowResult.dismissed, as: .app)
        }
        guard pending[id]?.isCancelled == false, !Task.isCancelled else {
            reportCancelled(presentation)
            await presenter.endLoading(presentation: id)
            return presentation.cancelledResult
        }
        // Keep the original deadline through module preparation and display.
        session.displayDeadline = presentation.deadline
        pending[id] = nil
        active = session

        // The presenter asks for the configuration before the flow's first frame. The flow
        // announces `ready` with that frame, through the handler registered here, and is
        // configured in answer when the presenter did not ask.
        let onBridgeEvent = messageHandler(for: session)
        let onDismiss: FlowDismissedHandler = { [weak self] in
            Task { await self?.presenterDidDismiss(sessionId: id) }
        }
        let onFailure: FlowFailedHandler = { [weak self] message in
            Task { await self?.presenterDidFail(sessionId: id, message: message) }
        }
        // The flow starts on its first screen, which it reports as no move: the presenter knows
        // whether that one needs the close control before the flow is on screen, so the control
        // is simply there from the first frame.
        session.showsFallbackClose = session.screensWithoutExit.contains(0)
        let showsFallbackClose = session.showsFallbackClose
        // On its own task, so cancelling the caller cannot interrupt the presentation halfway
        // and ending the session can wait for it.
        let location = request.location
        let display = FlowDisplay(
            allowed: session.assignment.allowed, quarantine: session.assignment.quarantine,
            elapsed: { [now, start = session.report.startedAt] in (now() - start) / 1000 },
            cancelLoading: { [weak self] in Task { await self?.endUserLeftLoading(id) } },
            journalScope: session.assignment.journalScope, endpoints: session.actions.keys.sorted(),
            presses: session.presses,
            configuration: { [weak self] in await self?.firstConfiguration(sessionId: id) })
        let showing = Task {
            await presenter.showFallbackClose(showsFallbackClose, locationSlug: location)
            guard !Task.isCancelled, display.allowed() else { return false }
            return try await FlowDisplay.$current.withValue(display) {
                try await presenter.show(
                    locationSlug: location, package: package, flowPackage: flowPackage,
                    onBridgeEvent: onBridgeEvent, onDismiss: onDismiss, onFailure: onFailure)
            }
        }
        session.presentation = showing
        // The presenter shows the flow in place of its loading state, or takes that down when
        // the flow could not be shown, before the session ends and may dismiss the flow.
        _ = try? await showing.value
        await presenter.endLoading(presentation: id)
        do {
            if try await !showing.value {
                await end(
                    session,
                    with: .failure(.presentationFailed("the renderer could not show the flow")),
                    as: .error)
            }
        } catch {
            await end(session, with: .failure(.presentationFailed(describe(error))), as: .error)
        }
        return await result(of: session)
    }

    // MARK: - Analytics

    /// Captures `event` after every event reported before it.
    private func report(_ event: FlowAnalyticsEvent?) {
        guard let event else {
            return
        }
        let previous = reporting
        reporting = Task { [host] in
            await previous?.value
            await host.capture(event.name, event.properties)
        }
    }

    /// Records a `$screen` of the flow after every event reported before it.
    private func reportScreen(_ name: String, _ properties: [String: JSONValue]) {
        let previous = reporting
        reporting = Task { [host] in
            await previous?.value
            await host.screen(name, properties)
        }
    }

    /// A presentation with nothing on screen yet was cancelled: by the app, or by its deadline.
    private func reportCancelled(_ presentation: PendingPresentation) {
        let outcome = presentation.report
        report(
            presentation.timedOut
                ? outcome.failed(.timeout, at: now())
                : outcome.cancelled(by: presentation.canceller, at: now()))
    }

    /// The renderer refused the image at `url` of the flow on screen: it is not the bytes its
    /// build recorded. Reported as the flow's health once per image and package.
    func imageRefused(url: String) {
        guard let session = active, let sha256 = session.report.packageSha256,
            refusedImages.insert("\(sha256)\n\(url)").inserted
        else {
            return
        }
        report(session.report.imageIntegrityFailed(url: url))
    }

    /// Waits until every event reported so far is captured. Test affordance.
    func reportsCaptured() async {
        await reporting?.value
    }

    /// Waits until the saved answers being read for the flow are read. Test affordance.
    func savedAnswersRead() async {
        await active?.answersReading?.value
    }

    /// The identity changed from `previous` to `person`, the `same` one when they signed in. The
    /// flow on screen keeps its answers. They are saved on for that same person; for anyone else,
    /// or for nobody, they are saved no more.
    func personChanged(from previous: String, to person: String, same: Bool) async {
        guard let session = active else {
            return
        }
        // What the store offers can depend on who asks: the flow is told what it offers now.
        if session.productIds.isEmpty || session.result != nil {
            // It sells nothing, or is over.
        } else if session.isConfigured {
            session.productRefresh?.cancel()
            session.productRefresh = Task { await self.sendProductsAgain(to: session) }
        } else {
            session.productLookup?.cancel()
            session.productLookup = nil
            session.storeStatus = .loading
        }
        guard session.keeper == previous else {
            return
        }
        session.keeper = same ? person : nil
        await host.state.clear(previous, session.stateKey)
        if same, let answers = session.answers {
            await host.state.save(person, session.stateKey, answers)
        }
    }

    /// The flow is done: its next presentation starts afresh.
    private func forgetAnswers(_ session: Session) async {
        guard let person = session.keeper else {
            return
        }
        session.keeper = nil
        await host.state.clear(person, session.stateKey)
    }

    /// Changes inputs of the flow on screen; does nothing when none is shown. A flow that is
    /// not configured yet receives them with its configuration.
    func updateInput(_ values: [String: FlowValue]) {
        guard let session = active, session.result == nil else {
            return
        }
        let values = representable(values, in: session.location)
        guard !values.isEmpty else {
            return
        }
        session.input.merge(values) { _, changed in changed }
        if session.isConfigured {
            post(session, PaywallBridgeProtocol.inputMessage(values))
        }
    }

    /// `values` without the numbers JSON cannot carry, each reported.
    private func representable(_ values: [String: FlowValue], in location: String)
        -> [String: FlowValue]
    {
        return values.filter { name, value in
            if !value.isRepresentable {
                host.warn(
                    "Flow \"\(location)\": input \"\(name)\" is not a finite number and is not passed")
            }
            return value.isRepresentable
        }
    }

    /// Closes the presented flow and cancels every presentation that is still loading; each
    /// ends as ``FlowResult/dismissed``. Returns once the flow has left the screen.
    func dismiss() async {
        for presentation in pending.values {
            cancel(presentation)
        }
        guard let active else {
            return
        }
        await end(active, outcome: FlowResult.dismissed, as: .app)
    }

    /// Called once the device learned which packages are withdrawn: a flow on screen whose own is
    /// among them ends as ``FlowError/unavailable``. Its saved answers stay.
    func packagesWithdrawn() async {
        guard let active else { return }
        await endIfWithdrawn(active)
    }

    /// Whether the flow on screen sells products and has none yet.
    var awaitsProducts: Bool {
        guard let active, active.result == nil else { return false }
        return active.products.isEmpty && active.storeStatus != .ready
    }

    /// Called once the device learned which products the project has: a flow on screen without
    /// prices, because they could not be asked for before, reads them now. One that is not
    /// configured yet reads them when it is.
    func productsKnown() async {
        guard let active, active.result == nil, active.productRefresh != nil,
            active.storeStatus != .ready
        else {
            return
        }
        await refreshProducts(active)
    }

    /// A purchase or restore under way settles first, and ends the flow in its place if it does.
    private func endIfWithdrawn(_ session: Session) async {
        guard session.result == nil, !session.actionInFlight, !session.assignment.allowed() else {
            return
        }
        await end(session, with: .failure(.unavailable), as: .error)
    }

    /// Ends every flow of a client that was shut down, which is no way to keep one: the flow on
    /// screen is closed and its presentation ends as ``FlowResult/dismissed``, and a presentation
    /// still loading, like every later one, fails with ``FlowError/disabled``. Returns once the
    /// flow has left the screen.
    func shutDown() async {
        isShutDown = true
        for presentation in pending.values {
            presentation.cancelledResult = .failure(.disabled)
            cancel(presentation)
        }
        guard let active else {
            return
        }
        await end(active, outcome: FlowResult.dismissed, as: .app)
    }

    // MARK: - Loading

    /// The session of presentation `id` and the package to present, or why there is none; `nil`
    /// when the presentation was cancelled first.
    private func load(id: Int, request: Request, presenter: any FlowPresenting) async
        -> Result<Loaded, FlowError>?
    {
        guard pending[id]?.isCancelled == false else {
            return nil
        }
        // The presentation is read through `pending` on both sides of the wait rather than held
        // in a local: the closure runs on this actor, and a captured non-sendable local would be
        // a value sent into it.
        await withCheckedContinuation { continuation in
            guard let presentation = self.pending[id] else {
                continuation.resume()
                return
            }
            presentation.loading = continuation
            // On its own task: a cancelled presentation returns at once, while a download
            // already running finishes and leaves the package cached for the next one.
            Task { await self.resolveSession(id: id, request: request, presenter: presenter) }
        }
        guard let presentation = pending[id], !presentation.isCancelled else {
            return nil
        }
        return presentation.loaded
    }

    private func resolveSession(id: Int, request: Request, presenter: any FlowPresenting)
        async
    {
        guard let report = pending[id]?.report else {
            return
        }
        let loaded = await makeSession(
            id: id, request: request, presenter: presenter, report: report)
        guard let presentation = pending[id] else {
            return
        }
        presentation.loaded = loaded
        presentation.loading?.resume()
        presentation.loading = nil
    }

    /// Resolves and loads what presentation `id` shows. Once the answer names a flow package,
    /// `report` reports on it, and on a failure it says why loading failed.
    private func makeSession(
        id: Int, request: Request, presenter: any FlowPresenting, report: FlowPresentationReport
    ) async -> Result<Loaded, FlowError> {
        let location = request.location
        var assignment: FlowAssignment?
        // The package the app bundles, when the location could not be resolved.
        var bundled: Data?
        do {
            assignment = try await resolveFlow(location, request.revision)
        } catch {
            host.warn("Flow \"\(location)\" is unavailable: \(describe(error))")
            guard (error as? FlowActionError)?.code == "FLOW_UNAVAILABLE",
                let flow = await bundledFlow?(location, request.revision),
                let bytes = flow.bundled,
                let flowPackage = flow.answer.showing.flowRelease?.flowPackage
            else {
                return .failure(.unavailable)
            }
            // A bundled package this build cannot read is no fallback: the location stays
            // unavailable, as without one.
            guard presenter.supportsFlowPackage(flowPackage) else {
                host.warn(
                    "The flow bundled for \"\(location)\" uses package format \(flowPackage.abiVersion), which this SDK cannot read; it is not shown"
                )
                return .failure(.unavailable)
            }
            host.warn("Showing the flow bundled with the app for \"\(location)\"")
            assignment = flow
            bundled = bytes
        }
        if let preferred = assignment, let choice = preferred.authorizedAlternative {
            guard bundled == nil, preferred.allowed(), pending[id]?.isCancelled == false,
                let primary = preferred.answer.showing.flowRelease?.flowPackage,
                primary.abiVersion == 19,
                primary.sha256 == FlowPackageStore.sha256(choice.preferredBytes),
                preferred.answer.withdrawnPackages?.contains(primary.sha256) != true
            else { return .failure(.unavailable) }
            if !choice.admit(choice.preferredBytes) || !presenter.supportsFlowPackage(primary) {
                let alternative = choice.alternative()
                guard preferred.allowed(), let fallback = alternative.answer.showing.flowRelease?.flowPackage,
                    fallback.sha256 != primary.sha256,
                    preferred.answer.withdrawnPackages?.contains(fallback.sha256) != true,
                    alternative.answer.withdrawnPackages?.contains(fallback.sha256) != true
                else { return .failure(.unavailable) }
                assignment = alternative
            }
        }
        guard let assignment else {
            return .failure(.notAssigned)
        }
        return await load(
            assignment, bundled: bundled, id: id, request: request, presenter: presenter,
            report: report)
    }

    /// Loads the package `assignment` names, or `bundled`, and what the flow in it needs. When
    /// the package cannot be downloaded now, the flow shown here before stands in, under the
    /// assignment of its own, and is the one reported on.
    private func load(
        _ assignment: FlowAssignment, bundled: Data?, id: Int, request: Request,
        presenter: any FlowPresenting, report: FlowPresentationReport
    ) async -> Result<Loaded, FlowError> {
        let location = request.location
        guard let release = assignment.answer.showing.flowRelease else {
            return .failure(.notAssigned)
        }
        let answer = assignment.answer
        let showing = answer.showing
        guard let flowPackage = release.flowPackage else {
            host.warn("The release assigned to \"\(location)\" has no flow package")
            return .failure(.notAssigned)
        }
        report.show(answer)
        guard assignment.allowed() else {
            report.loadFailure = .other
            return .failure(.unavailable)
        }
        guard presenter.supportsFlowPackage(flowPackage) else {
            let error = FlowError.unsupportedPackage(abiVersion: flowPackage.abiVersion)
            host.warn("Flow \"\(location)\": \(error)")
            report.loadFailure = .packageUnsupported
            return .failure(error)
        }

        // The products the flow sells are looked up while its package loads; a flow that sells
        // none does not wait on the store.
        let productIds = flowPackage.productIds
        var productLookup =
            productIds.isEmpty ? nil : Task { [host] in try await host.getProducts() }
        // The app answers for its permissions, which can take its time.
        var permissionLookup =
            grantedPermissions.isEmpty ? nil : Task { await self.permissionStatuses() }
        // A session takes the lookups over; until then a presentation that ends here ends them too.
        defer {
            productLookup?.cancel()
            permissionLookup?.cancel()
        }
        let package: Data
        do {
            if let bundled {
                package = bundled
                report.packageSource = "bundled"
            } else {
                let loaded = try await loadPackage(
                    location, flowPackage, answer.withdrawnPackages ?? [])
                package = loaded.data
                report.packageSource = loaded.fromCache ? "cache" : "network"
            }
        } catch {
            host.warn("Flow \"\(location)\" is unavailable: \(describe(error))")
            if (error as? FlowPackageLoadError)?.failure == .download, assignment.allowed(),
                let previous = await assignment.previous()
            {
                host.warn("Showing the build \"\(location)\" showed before")
                if case .success(let loaded) = await load(
                    previous, bundled: nil, id: id, request: request, presenter: presenter,
                    report: report)
                {
                    return .success(loaded)
                }
                report.show(answer)
            }
            switch (error as? FlowPackageLoadError)?.failure {
            case .download?:
                report.loadFailure = .packageDownloadFailed
            case .integrity?:
                report.loadFailure = .packageIntegrityFailed
            case .withdrawn?, nil:
                report.loadFailure = .other
            }
            return .failure(.unavailable)
        }

        guard assignment.allowed(), pending[id]?.isCancelled == false else {
            report.loadFailure = .other
            return .failure(.unavailable)
        }
        let found = await answered(productLookup)
        let products = productIds.compactMap { id in
            Self.findProduct((try? found?.get()) ?? [], id: id)
        }
        if case .success? = found, products.isEmpty {
            let error = FlowError.productsUnavailable(missing: productIds, lookupError: nil)
            host.warn("Flow \"\(location)\" is not shown: \(error)")
            report.loadFailure = .productsUnavailable
            return .failure(error)
        }
        let flowId = showing.flowId ?? showing.flow?.id
        let session = Session(
            id: id, location: location, flowId: flowId, report: report,
            assignment: assignment, links: FlowPackageMetadata.links(in: package),
            words: FlowPeriodWords(
                device: host.locale, languages: FlowPackageMetadata.languages(in: package)),
            flowContext: SdkPurchaseFlowContext(
                showingId: showing.id, placement: location, flowId: flowId,
                flowReleaseId: showing.flowReleaseId ?? release.releaseId,
                source: bundled == nil ? nil : "bundled"),
            stateKey: flowId ?? location, productIds: productIds, products: products,
            shouldEndFlowOnPurchase: flowPackage.shouldEndFlowOnPurchase ?? true,
            screensWithoutExit: Set(flowPackage.screensWithoutExit ?? []),
            input: request.input, actions: request.actions)
        if productIds.isEmpty || !products.isEmpty { session.storeStatus = .ready }
        // The store has not answered yet: the flow gets what it says once it is configured.
        if found == nil {
            session.productLookup = productLookup
            productLookup = nil
        }
        session.permissionLookup = permissionLookup
        permissionLookup = nil
        return .success(Loaded(session: session, package: package, flowPackage: flowPackage))
    }

    /// What `lookup` came back with, or `nil` when it has not within ``productLookupBudget`` or
    /// before the calling task was cancelled.
    private func answered<Value: Sendable>(_ lookup: Task<Value, any Error>?) async
        -> Result<Value, any Error>?
    {
        guard let lookup else {
            return nil
        }
        let (answers, answer) = AsyncStream<Result<Value, any Error>?>.makeStream()
        let waiting = Task { answer.yield(await lookup.result) }
        let budget = Task { [productLookupBudget] in
            await productLookupBudget()
            answer.yield(nil)
        }
        defer {
            answer.finish()
            waiting.cancel()
            budget.cancel()
        }
        for await result in answers {
            return result
        }
        return nil
    }

    /// The task awaiting presentation `id` was cancelled.
    private func cancel(_ id: Int) async {
        if let presentation = pending[id] {
            cancel(presentation)
        } else if let active, active.id == id {
            await end(active, outcome: FlowResult.dismissed, as: .app)
        }
    }

    /// The end user left the presenter's loading state while presentation `id` waited: it ends
    /// as ``FlowResult/dismissed``, cancelled by the end user, as when the app cancels it.
    private func endUserLeftLoading(_ id: Int) async {
        if let session = session(id), !session.report.isViewed {
            session.presentation?.cancel()
            report(session.report.cancelled(by: .endUser, at: now()))
            await end(session, with: Self.dismissedUnshown, as: .system)
            return
        }
        guard let presentation = pending[id], !presentation.isCancelled else {
            return
        }
        presentation.canceller = .endUser
        cancel(presentation)
    }

    /// Presentation `id` has not displayed its first configured frame.
    private func presentationTookTooLong(_ id: Int, location: String) async {
        if let session = session(id), !session.report.isViewed {
            session.presentation?.cancel()
            report(session.report.failed(.timeout, at: now()))
            await end(session, with: .failure(.unavailable), as: .error)
            return
        }
        guard let presentation = pending[id], !presentation.isCancelled else {
            return
        }
        host.warn(
            "Flow \"\(location)\" was not ready within \(Int(NetworkPolicy.flowPresentationDeadlineSeconds)) seconds and is not shown; its package is still loaded for the next presentation"
        )
        presentation.cancelledResult = .failure(.unavailable)
        presentation.timedOut = true
        cancel(presentation)
    }

    /// Keeps a presentation with nothing on screen yet from showing anything.
    private func cancel(_ presentation: PendingPresentation) {
        presentation.isCancelled = true
        presentation.loading?.resume()
        presentation.loading = nil
    }

    // MARK: - Session lifetime

    private static let dismissed = Ending.success(FlowResult(outcome: FlowResult.dismissed))
    /// How a presentation that ended before its flow reached the screen ends, unless it failed.
    private static let dismissedUnshown = Ending.success(
        FlowResult(outcome: FlowResult.dismissed, wasShown: false))

    private func result(of session: Session) async -> Ending {
        if session.ending == nil {
            return await withCheckedContinuation { continuation in
                session.continuation = continuation
            }
        }
        await session.ending?.value
        return session.result ?? FlowCoordinator.dismissed
    }

    /// Ends `session` with `outcome` and the outputs the flow last reported, unless `output`
    /// names the ones it ended with.
    private func end(
        _ session: Session, outcome: String, output: [String: FlowValue]? = nil,
        productId: String? = nil, as ending: FlowPresentationReport.Ending
    ) async {
        await end(
            session,
            with: .success(
                FlowResult(
                    outcome: outcome, output: output ?? session.output, productId: productId)),
            as: ending)
    }


    /// Ends `session` with `result` and returns once it has left the screen; of several ends
    /// the first decides the result.
    ///
    /// The flow's messages are ignored from the first call on. The caller of
    /// ``present(location:revision:input:actions:)`` hears the result only after the dismissal
    /// completed, so whatever it presents next does not run into the dismissal, and with the
    /// answers the flow reported as it left when it did not end itself. The app action
    /// handlers still running are cancelled: nothing is left to answer. The first call reports
    /// `ending` to analytics.
    private func end(
        _ session: Session, with result: Ending, as ending: FlowPresentationReport.Ending
    ) async {
        if session.ending == nil {
            session.displayDeadline?.cancel()
            if !session.report.isViewed { session.presentation?.cancel() }
            report(session.report.ended(ending, at: now()))
            session.result = result
            for handling in session.appActions.values {
                handling.cancel()
            }
            session.appActions = [:]
            for task in session.deadlines.values { task.cancel() }
            session.deadlines.removeAll()
            session.grantWait?.cancel()
            session.grantWait = nil
            session.productRefresh?.cancel()
            session.productRefresh = nil
            session.productLookup?.cancel()
            session.productLookup = nil
            stopWaitingForPermissions(session)
            session.permissionLookup?.cancel()
            session.permissionLookup = nil
            session.permissionWatch?.cancel()
            session.permissionWatch = nil
            // On its own task: the dismissal runs to its end whoever asked for it.
            session.ending = Task { await self.leaveScreen(session, as: ending) }
        }
        await session.ending?.value
    }

    private func leaveScreen(_ session: Session, as ending: FlowPresentationReport.Ending) async {
        // The presentation finishes first: the presenter is never asked for two transitions at
        // once. A flow the presenter reported as gone is dismissed all the same, which costs
        // nothing when it is gone and takes it down when it is not: a flow left on screen
        // after its session ended could not be closed.
        let presented = (try? await session.presentation?.value) ?? false
        if presented, let presenter {
            do {
                try await presenter.dismiss()
            } catch {
                host.warn("Could not dismiss flow \"\(session.location)\": \(describe(error))")
            }
        }
        // A flow that did not end itself reports what changed since its last report as it
        // leaves the screen. Read before the next flow may start, which can be the same one.
        await takeStates(of: session)
        if [.app, .system, .close].contains(ending), case .success(let result)? = session.result,
            result.wasShown
        {
            session.result = .success(
                FlowResult(
                    outcome: result.outcome, output: session.output, productId: result.productId))
        }
        if active === session {
            active = nil
        }
        // Nothing of the flow is answered any more; this ends the task reading its messages.
        session.messages?.finish()
        session.messages = nil
        session.continuation?.resume(returning: session.result ?? FlowCoordinator.dismissed)
        session.continuation = nil
    }

    /// The flow left the screen without the coordinator dismissing it: the end user did, where
    /// the presenter lets them, else the app or the system took its window away.
    private func presenterDidDismiss(sessionId: Int) async {
        guard let session = session(sessionId) else {
            return
        }
        await end(
            session, outcome: FlowResult.dismissed,
            as: presenter?.endUserCanDismiss == true ? .system : .app)
    }

    private func presenterDidFail(sessionId: Int, message: String) async {
        guard let session = session(sessionId) else {
            return
        }
        if !session.report.isViewed, session.assignment.allowed() {
            session.assignment.quarantine()
        }
        host.warn("Flow \"\(session.location)\" failed: \(message)")
        await end(session, with: .failure(.presentationFailed(message)), as: .error)
    }

    private func session(_ id: Int) -> Session? {
        guard let active, active.id == id, active.result == nil else {
            return nil
        }
        return active
    }

    private func post(_ session: Session, _ message: String) {
        guard active === session, session.result == nil else {
            return
        }
        presenter?.postMessage(locationSlug: session.location, data: message)
    }

    // MARK: - Messages

    /// Feeds a presentation's messages to ``dispatch(sessionId:rawMessage:)`` in the order the
    /// flow emitted them.
    private func messageHandler(for session: Session) -> FlowMessageHandler {
        let sessionId = session.id
        let (messages, continuation) = AsyncStream<String>.makeStream()
        // A stream does not finish when its continuation is released, so the session finishes
        // it when it ends; until then this task waits for the flow's next message.
        session.messages = continuation
        runningMessageLoops += 1
        Task { [weak self] in
            for await message in messages {
                await self?.dispatch(sessionId: sessionId, rawMessage: message)
            }
            await self?.messageLoopEnded()
        }
        let states = session.states
        return { message in
            // The message is parsed when it is read; anything else that says so is passed over then.
            if message.contains(#""state""#) { states.add(message) }
            continuation.yield(message)
        }
    }

    private func messageLoopEnded() {
        runningMessageLoops -= 1
    }

    /// Handles a message in the order the flow sent it, without letting a slow one hold up the
    /// messages behind it.
    ///
    /// `ready` is answered on its own task, because the saved state and the permission statuses
    /// it can be answered with are read from the app, which can take its time. Purchases and
    /// restores run on their own task too, after the `configure` they depend on. So a `close` or a second action
    /// is answered while any of them is in progress.
    private func dispatch(sessionId: Int, rawMessage: String) async {
        let type = try? PaywallBridgeProtocol.parse(rawMessage).type
        if type == .state {
            if let session = session(sessionId) { await takeStates(of: session) }
            return
        }
        guard type == .ready || type == .purchase || type == .restore,
            let session = session(sessionId)
        else {
            await handle(sessionId: sessionId, rawMessage: rawMessage)
            return
        }
        let configuring = session.configuring
        let handling = Task {
            await configuring?.value
            await self.handle(sessionId: sessionId, rawMessage: rawMessage)
        }
        if type == .ready {
            session.configuring = handling
        }
    }

    /// Handles one flow → host message of presentation `sessionId`.
    func handle(sessionId: Int, rawMessage: String) async {
        guard let session = session(sessionId) else {
            return
        }
        let envelope: PaywallBridgeEnvelope
        do {
            envelope = try PaywallBridgeProtocol.parse(rawMessage)
        } catch {
            host.warn("Ignoring an unreadable flow message: \(error)")
            return
        }

        switch envelope.type {
        case .ready:
            // The first one asks for the configuration the flow got before it.
            guard !session.isConfiguredBeforeReady else {
                session.isConfiguredBeforeReady = false
                return
            }
            await configure(session, requestId: envelope.requestId)
        case .close:
            if let output = envelope.object("output") {
                session.output = FlowValue.values(in: output)
            }
            await end(session, outcome: FlowResult.dismissed, as: .close)
        case .refresh:
            guard let request = envelope.requestId, session.requests.insert(request).inserted else { return }
            guard !session.actionInFlight else {
                post(
                    session, PaywallBridgeProtocol.statusMessage(.unavailable, requestId: envelope.requestId))
                return
            }
            await refreshProducts(session)
            post(
                session,
                PaywallBridgeProtocol.statusMessage(
                    session.storeStatus == .ready ? .ready : .unavailable,
                    requestId: envelope.requestId, locked: false))
        case .purchase, .restore:
            await runAction(session, envelope: envelope)
        case .finish:
            await forgetAnswers(session)
            await end(
                session, outcome: envelope.string("result") ?? "",
                output: envelope.object("output").map(FlowValue.values(in:)), as: .endStep)
        case .appAction:
            runAppAction(session, envelope: envelope)
        case .openExternal:
            guard granted(.links, for: session, action: "open a link"),
                let url = envelope.string("url")
            else {
                return
            }
            // A signed flow opens the address its build wrote, when it is still one a signed
            // flow may open; any other flow, only an https link.
            let opens =
                session.assignment.journalScope != nil
                ? FlowExternalLink.url(url) != nil : FlowLinkPolicy.origin(url) != nil
            guard opens else {
                host.warn("Flow \"\(session.location)\" asked to open a link it may not open; it was not opened")
                return
            }
            await host.openUrl(
                url, session.assignment.journalScope != nil && session.links.contains(url))
        case .requestPermission:
            requestPermission(session, envelope: envelope)
        case .setAttribute:
            guard granted(.attributes, for: session, action: "set an attribute"),
                let name = envelope.string("name")
            else {
                return
            }
            let value = envelope.payload?["value"] ?? .null
            switch value {
            case .array, .object:
                host.warn(
                    "Flow \"\(session.location)\" set attribute \"\(name)\" to a list or object; attributes are flat values"
                )
                return
            default:
                break
            }
            do {
                try await host.setAttribute(name, value)
            } catch {
                host.warn("Flow \"\(session.location)\" could not set \"\(name)\": \(describe(error))")
            }
        case .track:
            guard let name = envelope.string("name") else {
                return
            }
            var properties = envelope.object("properties") ?? [:]
            // The runtime tracks its view on its first configured frame, which is the
            // presentation's view, with the screen it shows. The presentation's other events,
            // and the hand-off, are the SDK's alone.
            if name == FlowPresentationReport.viewedEvent {
                guard !session.report.isViewed else { return }
                guard session.assignment.allowed() else {
                    await end(session, with: .failure(.unavailable), as: .error)
                    return
                }
                session.displayDeadline?.cancel()
                report(
                    session.report.viewed(
                        at: now(),
                        screen: properties.filter {
                            $0.key == "flow_screen_index" || $0.key == "flow_screen_name"
                        }))
                if session.report.isViewed { await session.assignment.confirm() }
                return
            }
            guard !FlowPresentationReport.reservedEvents.contains(name) else {
                return
            }
            properties.merge(session.report.context) { _, context in context }
            report(FlowAnalyticsEvent(name: name, properties: properties))
        case .screen:
            let index = envelope.number("index") ?? 0
            await showFallbackClose(session, onScreen: Int(exactly: index))
            guard let name = envelope.string("name") else {
                return
            }
            var properties = session.report.context
            properties["flow_screen_index"] = .number(index)
            reportScreen(name, properties)
        case .state:
            await keep(envelope, of: session)
        case .log:
            let level = envelope.string("level") ?? "info"
            guard level != "debug", level != "info", let message = envelope.string("message")
            else {
                return
            }
            host.warn("Flow \"\(session.location)\": \(message)")
        }
    }

    /// Keeps what the flow reported and no one read yet.
    private func takeStates(of session: Session) async {
        for message in session.states.take() {
            guard let envelope = try? PaywallBridgeProtocol.parse(message), envelope.type == .state
            else { continue }
            await keep(envelope, of: session)
        }
    }

    /// Keeps a `state`: the outputs for the app's result, the answers for the next presentation.
    private func keep(_ state: PaywallBridgeEnvelope, of session: Session) async {
        if let output = state.object("output") {
            session.output = FlowValue.values(in: output)
        }
        // A state without variables reports outputs alone.
        guard let variables = state.object("variables") else { return }
        session.answers = variables
        if let person = session.keeper {
            await host.state.save(person, session.stateKey, variables)
        }
    }

    /// Tells the presenter whether the flow, now on screen `index`, needs the SDK's own close
    /// control: on a screen that gives the end user no way to leave, unless the release lists
    /// none. Told only of a change.
    private func showFallbackClose(_ session: Session, onScreen index: Int?) async {
        let shows = index.map(session.screensWithoutExit.contains) ?? false
        guard shows != session.showsFallbackClose, let presenter else {
            return
        }
        session.showsFallbackClose = shows
        await presenter.showFallbackClose(shows, locationSlug: session.location)
    }

    /// Handles a message of the flow on screen as if it arrived now. Test affordance.
    func handleActiveMessage(_ rawMessage: String) async {
        guard let active else {
            return
        }
        await handle(sessionId: active.id, rawMessage: rawMessage)
    }

    /// The runtime already drops actions the app did not grant; this keeps the host from ever
    /// running one.
    private func granted(_ capability: FlowCapability, for session: Session, action: String)
        -> Bool
    {
        guard host.capabilities.contains(capability) else {
            host.warn(
                "Flow \"\(session.location)\" tried to \(action), but the app did not grant the \"\(capability.rawValue)\" capability"
            )
            return false
        }
        return true
    }

    /// Answers `ready` with the products the flow sells, as the store last returned them, the
    /// granted capabilities, the app's inputs and the saved state. Prices still missing follow.
    private func configure(_ session: Session, requestId: String?) async {
        await answersReading(for: session)?.value
        session.permissionStatuses = await permissionStatuses()
        post(session, configureMessage(for: session, requestId: requestId))
        didConfigure(session)
    }

    /// The `configure` of the flow of `sessionId` for before its first frame, which its first
    /// `ready` is then not answered with again; `nil` when the flow ended, or when its saved
    /// answers are not read within ``productLookupBudget``: it is then shown without, and
    /// configured in answer to `ready`. Permissions not read by then are left out, and the flow is
    /// told them once they are.
    private func firstConfiguration(sessionId: Int) async -> String? {
        guard let session = session(sessionId), !session.isConfigured else {
            return nil
        }
        let answers = answersReading(for: session)
        let permissions = session.permissionLookup
        let reading: Task<[String: String], any Error> = Task {
            await answers?.value
            return await permissions?.value ?? [:]
        }
        let statuses = try? await answered(reading)?.get()
        guard !Task.isCancelled, active === session, session.result == nil,
            session.answersReading == nil
        else {
            return nil
        }
        session.permissionStatuses = statuses ?? [:]
        session.isConfiguredBeforeReady = true
        let message = configureMessage(for: session, requestId: nil)
        // The statuses were read while the package loaded, or not at all yet.
        didConfigure(session, readsPermissionsAgain: true)
        return message
    }

    /// Reads the flow's saved answers unless it has some; one read at a time, so a person who
    /// changes while they are read is known to all who wait for them.
    private func answersReading(for session: Session) -> Task<Void, Never>? {
        guard session.answers == nil else {
            return nil
        }
        if let reading = session.answersReading {
            return reading
        }
        let reading = Task {
            await self.readAnswers(of: session)
            session.answersReading = nil
        }
        session.answersReading = reading
        return reading
    }

    private func readAnswers(of session: Session) async {
        guard let person = await host.state.person() else {
            return
        }
        session.keeper = person
        let saved = await host.state.load(person, session.stateKey)
        // Someone else may have taken over while the answers were read, or this person signed in.
        guard let keeper = session.keeper else {
            return
        }
        session.answers = saved
        if keeper != person, let saved {
            await host.state.save(keeper, session.stateKey, saved)
        }
    }

    /// The `configure` of the flow as things are now.
    private func configureMessage(for session: Session, requestId: String?) -> String {
        var configuration = FlowConfiguration.make(
            products: session.products,
            capabilities: host.capabilities,
            input: session.input,
            savedVariables: session.answers,
            platform: SdkHeaders.platformName,
            locale: host.locale
        )
        configuration.permissions = session.permissionStatuses
        configuration.liveFeedback = host.liveFeedback
        return PaywallBridgeProtocol.configureMessage(
            configuration, requestId: requestId, commerce: session.commerce, warn: host.warn)
    }

    /// The flow has its configuration: from here on it is told what changes, first of all the
    /// prices it does not have.
    private func didConfigure(_ session: Session, readsPermissionsAgain: Bool = false) {
        session.isConfigured = active === session && session.result == nil
        if session.isConfigured, session.productRefresh == nil, session.storeStatus != .ready {
            session.productRefresh = Task { await self.sendProductsAgain(to: session) }
        }
        if session.isConfigured, session.permissionWatch == nil, !grantedPermissions.isEmpty {
            let sessionId = session.id
            let activations = host.becameActive()
            session.permissionWatch = Task { [weak self] in
                if readsPermissionsAgain {
                    await self?.readPermissionsAgain(sessionId: sessionId)
                }
                for await _ in activations {
                    await self?.readPermissionsAgain(sessionId: sessionId)
                }
            }
        }
    }

    // MARK: - Permissions

    /// The names of the permissions an app grants flows, which a flow may ask for and read.
    private var grantedPermissions: [String] {
        return host.capabilities.compactMap { capability in
            switch capability {
            case .notifications, .tracking:
                return capability.rawValue
            case .attributes, .links:
                return nil
            }
        }
        .sorted()
    }

    /// The status of each permission the app lets flows ask for, as `configure` and `context`
    /// report them. Only those are read: an app that grants none reads nothing.
    private func permissionStatuses() async -> [String: String] {
        var statuses: [String: String] = [:]
        for permission in grantedPermissions {
            statuses[permission] = await host.permissionStatus(permission).rawValue
        }
        return statuses
    }

    /// Reads the permissions again once the app is active again, and tells the flow of those
    /// that changed: the user may have changed one in the system settings.
    private func readPermissionsAgain(sessionId: Int) async {
        guard let session = session(sessionId) else {
            return
        }
        let statuses = await permissionStatuses()
        let changed = statuses.filter { session.permissionStatuses[$0.key] != $0.value }
        guard !changed.isEmpty, session.result == nil else {
            return
        }
        session.permissionStatuses.merge(changed) { _, now in now }
        post(session, PaywallBridgeProtocol.permissionsContextMessage(changed))
    }

    /// Answers a flow's `requestPermission` with how the user answered, on a task of its own so
    /// the flow's other messages are answered while the system prompt is up. A permission the
    /// app does not let flows ask for, or that no handler knows, is `unavailable`, asked nothing.
    private func requestPermission(_ session: Session, envelope: PaywallBridgeEnvelope) {
        let permission = envelope.string("permission") ?? ""
        guard let requestId = envelope.requestId else {
            host.warn(
                "Flow \"\(session.location)\" asked for the \(permission) permission without a request id; it cannot be answered"
            )
            return
        }
        guard grantedPermissions.contains(permission) else {
            host.warn(
                "Flow \"\(session.location)\" tried to ask for \(permission), but the app did not grant the \"\(permission)\" capability"
            )
            post(session, Self.permissionAnswer(.unavailable, requestId: requestId))
            return
        }
        guard session.permissionRequests[requestId] == nil else {
            return
        }
        let sessionId = session.id
        let waiter = "\(sessionId)/\(requestId)"
        session.permissionRequests[requestId] = Task {
            let result = await self.answer(of: permission, for: waiter)
            self.permissionAnswered(
                sessionId: sessionId, requestId: requestId, permission: permission,
                result: result)
        }
    }

    /// Waits for the answer of `permission`'s prompt, showing it unless it is up already.
    private func answer(of permission: String, for waiter: String) async -> FlowPermissionResult {
        return await withCheckedContinuation { continuation in
            let prompt = permissionPrompts[permission] ?? showPrompt(permission)
            prompt.waiters[waiter] = continuation
        }
    }

    private func showPrompt(_ permission: String) -> PermissionPrompt {
        let prompt = PermissionPrompt()
        permissionPrompts[permission] = prompt
        let host = host
        prompt.task = Task {
            let result = await host.requestPermission(permission)
            self.promptAnswered(permission, prompt: prompt, result: result)
        }
        return prompt
    }

    /// Hands `result` to every request waiting for `prompt`.
    private func promptAnswered(
        _ permission: String, prompt: PermissionPrompt, result: FlowPermissionResult
    ) {
        if permissionPrompts[permission] === prompt {
            permissionPrompts[permission] = nil
        }
        let waiters = prompt.waiters
        prompt.waiters = [:]
        for continuation in waiters.values {
            continuation.resume(returning: result)
        }
    }

    /// Stops the requests of `session`, which ended, from waiting for an answer, which then
    /// reaches it no more; a prompt no request waits for any more is forgotten, and the next
    /// request for its permission asks again.
    private func stopWaitingForPermissions(_ session: Session) {
        let requests = session.permissionRequests
        session.permissionRequests = [:]
        for (requestId, request) in requests {
            request.cancel()
            let waiter = "\(session.id)/\(requestId)"
            for (permission, prompt) in permissionPrompts {
                guard let continuation = prompt.waiters.removeValue(forKey: waiter) else {
                    continue
                }
                continuation.resume(returning: .unavailable)
                if prompt.waiters.isEmpty {
                    permissionPrompts[permission] = nil
                    prompt.task?.cancel()
                }
            }
        }
    }

    /// Answers request `requestId` of the flow of `sessionId` with `result`, once: a flow that
    /// ended meanwhile is answered nothing.
    private func permissionAnswered(
        sessionId: Int, requestId: String, permission: String, result: FlowPermissionResult
    ) {
        guard let session = session(sessionId),
            session.permissionRequests.removeValue(forKey: requestId) != nil
        else {
            return
        }
        session.permissionStatuses[permission] = result.rawValue
        post(session, Self.permissionAnswer(result, requestId: requestId))
    }

    private static func permissionAnswer(_ result: FlowPermissionResult, requestId: String)
        -> String
    {
        return PaywallBridgeProtocol.successResponse(
            .requestPermission, requestId: requestId, data: ["result": result.rawValue])
    }

    // MARK: - App actions

    /// Runs the app's handler of the action a flow called and answers the call with its reply.
    ///
    /// The handler runs on a task of its own, so the flow's other messages are answered
    /// meanwhile, and the task is cancelled when the flow ends. A call the app has no handler
    /// for and a handler that throws are answered as failed, which runs the flow's failure
    /// action; the answer of a flow that has ended is dropped.
    private func runAppAction(_ session: Session, envelope: PaywallBridgeEnvelope) {
        let name = envelope.string("name") ?? ""
        guard let requestId = envelope.requestId else {
            host.warn(
                "Flow \"\(session.location)\" called the app action \"\(name)\" without a request id; it cannot be answered"
            )
            return
        }
        guard session.requests.insert(requestId).inserted else { return }
        guard let handler = session.actions[name] else {
            #if DEBUG
                host.warn(
                    "Flow \"\(session.location)\" called the app action \"\(name)\", but no handler is registered for it. Pass one in `actions` when presenting \"\(session.location)\"; the call failed in the flow."
                )
            #endif
            post(
                session,
                PaywallBridgeProtocol.appActionResponse(
                    requestId: requestId,
                    .failure(
                        FlowActionError(
                            code: "missing",
                            message: "The app has no handler for the action \"\(name)\""))))
            return
        }
        let arguments = FlowValue.values(in: envelope.object("args"))
        let timeout = min(30000, max(1000, envelope.number("timeoutMs") ?? 10000))
        session.deadlines[requestId] = Task {
            do { try await appReplyDeadline(UInt64(timeout)) } catch { return }
            session.appActions[requestId]?.cancel()
            self.answerAppAction(
                session, name: name, requestId: requestId,
                .failure(FlowActionError(code: "timedOut", message: "The action timed out")))
        }
        session.appActions[requestId] = Task {
            let answer: Result<[String: FlowValue], FlowActionError>
            do {
                answer = .success(try await handler(arguments))
            } catch is CancellationError {
                answer = .failure(FlowActionError(code: "cancelled", message: "The action was cancelled"))
            } catch {
                answer = .failure(FlowActionError(code: "failed", message: "The app action failed"))
            }
            self.answerAppAction(session, name: name, requestId: requestId, answer)
        }
    }

    private func answerAppAction(
        _ session: Session, name: String, requestId: String,
        _ answer: Result<[String: FlowValue], FlowActionError>
    ) {
        // An ended flow has nothing left to answer.
        guard active === session, session.result == nil else {
            return
        }
        guard session.appActions.removeValue(forKey: requestId) != nil else { return }
        session.deadlines.removeValue(forKey: requestId)?.cancel()
        var answer = answer
        switch answer {
        case .success(let reply):
            if let unsendable = reply.first(where: { !$0.value.isRepresentable }) {
                answer = .failure(
                    FlowActionError(
                        code: "malformed",
                        message:
                            "The reply field \"\(unsendable.key)\" is not a finite number"))
                host.warn(
                    "Flow \"\(session.location)\": the handler of \"\(name)\" replied with \"\(unsendable.key)\" that is not a finite number; the call failed in the flow"
                )
            }
        case .failure(let error):
            host.warn(
                "Flow \"\(session.location)\": the handler of the app action \"\(name)\" failed: \(error.message)"
            )
        }
        post(session, PaywallBridgeProtocol.appActionResponse(requestId: requestId, answer))
    }

    // MARK: - Purchases

    /// Runs one purchase or restore the flow asked for. A second one is refused while it runs.
    private func runAction(_ session: Session, envelope: PaywallBridgeEnvelope) async {
        guard let request = envelope.requestId, !request.isEmpty,
            session.requests.insert(request).inserted
        else { return }
        guard !session.actionInFlight else {
            post(
                session,
                PaywallBridgeProtocol.statusMessage(.refused, requestId: request, reason: "ACTION_BUSY"))
            return
        }
        // A signed flow checks out only for a request its renderer saw the end user press for.
        guard session.assignment.journalScope == nil || session.presses.spend(request) else {
            post(
                session,
                PaywallBridgeProtocol.statusMessage(
                    .refused, requestId: request, reason: "NOT_AUTHORIZED"))
            return
        }
        session.actionInFlight = true
        // The action says whether the flow is done; one that does not follows the flow (a paywall
        // is done, an onboarding carries on).
        let ends = envelope.bool("endsFlow") ?? session.shouldEndFlowOnPurchase
        if envelope.type == .restore {
            await runRestore(session, request: request, ends: ends)
        } else {
            await runPurchase(session, envelope: envelope, request: request, ends: ends)
        }
        session.actionInFlight = false
        // Withdrawn meanwhile: what the store answered was told first.
        await endIfWithdrawn(session)
    }

    /// Restores whatever the store has for this person. It needs no more than the press: not the
    /// store's prices, nor a package that is still served.
    private func runRestore(_ session: Session, request: String, ends: Bool) async {
        post(session, PaywallBridgeProtocol.statusMessage(.restoring, requestId: request))
        do {
            // The flow hears that nothing was restored only on Voidhash's word: nothing the store
            // had can still grant access, or what can still grants nothing once the follow-up
            // reads are done.
            let restore = try await host.restorePurchases()
            var person = restore.person
            if !FlowRestore.grantsAccess(person), restore.grantingReceipts > 0 {
                guard active === session, session.result == nil else { return }
                let wait = Task { try await restore.awaitGrant() }
                session.grantWait = wait
                defer { session.grantWait = nil }
                person = try await wait.value
            }
            guard FlowRestore.grantsAccess(person) else {
                post(session, PaywallBridgeProtocol.statusMessage(.empty, requestId: request))
                return
            }
        } catch {
            let code = (error as? VoidhashStoreError)?.code
            if active === session, session.result == nil, code != "USER_CANCELLED" {
                host.warn("Flow \"\(session.location)\" restore failed: \(describe(error))")
            }
            post(
                session,
                PaywallBridgeProtocol.statusMessage(
                    code == "USER_CANCELLED" ? .cancelled : .unreadable,
                    requestId: request, reason: code))
            return
        }
        if !ends { await refreshProducts(session) }
        post(session, PaywallBridgeProtocol.statusMessage(.restored, requestId: request, locked: false))
        post(session, PaywallBridgeProtocol.successResponse(.restore, requestId: request))
        guard ends else { return }
        await forgetAnswers(session)
        await end(session, outcome: FlowResult.restored, as: .restore)
    }

    /// How a purchase a flow asked for came out, in the words the flow hears.
    private struct Settlement {
        let status: PaywallBridgeStatus
        var reason: String?
    }

    private func runPurchase(
        _ session: Session, envelope: PaywallBridgeEnvelope, request: String, ends: Bool
    ) async {
        // Whoever is signed in at the press buys, at the terms the flow showed them.
        guard let buyer = await host.commerce.owner(), await host.commerce.foreground(),
            maySell(session), session.report.isViewed,
            envelope.string("commerceRevision") == session.revision
        else {
            post(
                session,
                PaywallBridgeProtocol.statusMessage(
                    .refused, requestId: request, reason: "NOT_AUTHORIZED"))
            return
        }
        let id = envelope.string("productId") ?? ""
        let offer = envelope.string("offerId")
        guard let shown = Self.findProduct(session.products, id: id),
            offer.map({ name in !name.isEmpty && shown.offers.contains { $0.id == name } }) ?? true
        else {
            post(
                session,
                PaywallBridgeProtocol.statusMessage(
                    .unavailable, requestId: request, reason: "OFFER_UNAVAILABLE"))
            return
        }
        post(session, PaywallBridgeProtocol.statusMessage(.buying, requestId: request, productId: id))
        let fresh: [VoidhashProduct]
        do {
            fresh = try await host.getProducts()
        } catch {
            host.warn("Flow \"\(session.location)\" purchase failed: \(describe(error))")
            post(session, PaywallBridgeProtocol.statusMessage(.unavailable, requestId: request))
            return
        }
        guard let product = Self.findProduct(fresh, id: id), product == shown,
            await host.commerce.owner() == buyer
        else {
            post(session, PaywallBridgeProtocol.statusMessage(.changed, requestId: request))
            // One the store no longer has is not offered again at the price it had.
            session.products = session.productIds.compactMap { id in
                Self.findProduct(fresh, id: id)
                    ?? Self.findProduct(session.products, id: id).flatMap { $0 == shown ? nil : $0 }
            }
            publishProducts(session)
            return
        }
        guard maySell(session) else {
            post(
                session,
                PaywallBridgeProtocol.statusMessage(
                    .refused, requestId: request, reason: "NOT_AUTHORIZED"))
            return
        }
        let settlement = await callStore(session, product: product, offer: offer)
        guard active === session, session.result == nil else { return }
        if settlement.status == .purchased, !ends { await refreshProducts(session) }
        post(
            session,
            PaywallBridgeProtocol.statusMessage(
                settlement.status, requestId: request, productId: product.slug,
                reason: settlement.reason, locked: false))
        switch settlement.status {
        case .purchased:
            post(
                session,
                PaywallBridgeProtocol.successResponse(
                    .purchase, requestId: request, data: ["productId": product.slug]))
            guard ends else { return }
            await forgetAnswers(session)
            await end(session, outcome: FlowResult.purchased, productId: product.slug, as: .purchase)
        case .pending, .uncertain:
            // The runtime sells nothing more until the next products; the message stays.
            publishProducts(session)
        default:
            break
        }
    }

    /// Whether the flow may still start a purchase: it is on screen and its package was not
    /// withdrawn.
    private func maySell(_ session: Session) -> Bool {
        return active === session && session.result == nil && session.assignment.allowed()
    }

    /// Buys `product`. What the store's purchase returns settles it: nothing read afterwards,
    /// of the sync, the person's access or who is signed in, turns a payment into anything else.
    private func callStore(_ session: Session, product: VoidhashProduct, offer: String?) async
        -> Settlement
    {
        guard !host.commerce.checkout.exchange(true) else {
            return Settlement(status: .refused, reason: "ACTION_BUSY")
        }
        defer { host.commerce.checkout.value = false }
        do {
            switch try await host.purchase(product, offer, session.flowContext) {
            case .purchased:
                return Settlement(status: .purchased)
            case .cancelled:
                return Settlement(status: .cancelled)
            case .pending:
                return Settlement(status: .pending)
            case .disabled:
                return Settlement(status: .failure, reason: "CONFIGURATION_MISSING")
            }
        } catch {
            let failure = error as? VoidhashStoreError
            let reason = failure?.reason?.rawValue ?? failure?.code
            switch failure?.code {
            case "USER_CANCELLED":
                return Settlement(status: .cancelled, reason: reason)
            case "PURCHASE_PENDING":
                return Settlement(status: .pending, reason: reason)
            case "READ_ONLY_PURCHASE_NOT_ALLOWED", "OFFER_UNAVAILABLE", "INVALID_PRODUCT_ID",
                "PURCHASE_IN_PROGRESS", "STOREKIT_NOT_INITIALIZED":
                host.warn("Flow \"\(session.location)\" purchase failed: \(describe(error))")
                return Settlement(status: .failure, reason: reason)
            default:
                host.warn("Flow \"\(session.location)\" purchase failed: \(describe(error))")
                // Failed only when nothing was bought for certain; else the person may have paid.
                let nothingBought = failure?.reason != nil || failure?.nothingBought == true
                return Settlement(status: nothingBought ? .failure : .uncertain, reason: reason)
            }
        }
    }

    /// Reads the store's products again for a flow that goes on after a purchase or restore that
    /// went through, which may have changed what the store says of them (an introductory offer
    /// the end user just took), and sends them.
    ///
    /// Returns once they are sent or once ``productRefreshBudget`` passed, whichever is first,
    /// so the flow hears the result with the products as they are now unless the store is slow;
    /// products that come later are sent when they come. A refresh of an earlier purchase or
    /// restore still running is cancelled: what it read may be older.
    private func refreshProducts(_ session: Session) async {
        session.productRefresh?.cancel()
        // Whichever ends first, the refresh or the budget, lets the result through; a task group
        // would not, since it waits for every child, and so for a refresh the store holds up.
        let (settled, settle) = AsyncStream<Void>.makeStream()
        session.productRefresh = Task {
            await self.sendProductsAgain(to: session)
            settle.yield()
        }
        let budget = Task { [productRefreshBudget] in
            await productRefreshBudget()
            settle.yield()
        }
        for await _ in settled {
            break
        }
        settle.finish()
        budget.cancel()
    }

    /// Sends the flow the store's products as they are now, first of all those looked up while its
    /// package loaded. A store that fails, or answers with none of them, changes no price the flow
    /// has, and a product the store leaves out keeps the one the flow had.
    private func sendProductsAgain(to session: Session) async {
        let products: [VoidhashProduct]
        do {
            if let lookup = session.productLookup {
                session.productLookup = nil
                products = try await lookup.value
            } else {
                products = try await host.getProducts()
            }
        } catch {
            guard !Task.isCancelled, active === session, session.result == nil else { return }
            host.warn(
                session.products.isEmpty
                    ? "Flow \"\(session.location)\" has no prices: the store could not load them: \(describe(error))"
                    : "Flow \"\(session.location)\" keeps the products it had: they could not be read again: \(describe(error))"
            )
            if session.products.isEmpty { publishProducts(session) }
            return
        }
        guard !Task.isCancelled, active === session, session.result == nil else { return }
        session.products = session.productIds.compactMap { id in
            Self.findProduct(products, id: id) ?? Self.findProduct(session.products, id: id)
        }
        publishProducts(session)
    }

    private func publishProducts(_ session: Session) {
        session.revision = UUID().uuidString
        session.storeStatus = session.products.isEmpty ? .unavailable : .ready
        if let message = PaywallBridgeProtocol.productsMessage(
            FlowConfiguration.entries(for: session.products), commerce: session.commerce, warn: host.warn)
        {
            post(session, message)
        }
    }

    /// Resolves a product a flow names: by slug, which flows name products by, then by store
    /// product id, which packages built before slug references name.
    static func findProduct(_ products: [VoidhashProduct], id: String) -> VoidhashProduct? {
        return products.first { $0.slug == id } ?? products.first { $0.storeProductId == id }
    }

    private nonisolated func describe(_ error: any Error) -> String {
        return String(describing: error)
    }
}

/// An action a flow requested that could not run; reported back to the flow.
struct FlowActionError: Error, Sendable, Equatable, CustomStringConvertible {
    let code: String
    let message: String

    var description: String {
        return message
    }
}
