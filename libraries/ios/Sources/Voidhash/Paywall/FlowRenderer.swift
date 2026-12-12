import Foundation
import VoidhashCore

#if canImport(UIKit)
    import UIKit
#endif

/// A flow message, as JSON, from the presented flow to the SDK.
public typealias FlowMessageHandler = @Sendable (String) -> Void
/// Invoked once when the presented flow has left the screen, whoever dismissed it: the SDK, the
/// app, or the system taking its window away.
public typealias FlowDismissedHandler = @Sendable () -> Void
/// Invoked when the presented flow can no longer be drawn, with the reason. The SDK then ends
/// the flow and dismisses it.
public typealias FlowFailedHandler = @Sendable (String) -> Void
/// Invoked when the end user leaves a presenter's loading state. The SDK then cancels the
/// presentations waiting behind it.
public typealias FlowLoadingCancelledHandler = @Sendable () -> Void

/// A native renderer for flows published as flow packages.
///
/// The SDK includes the native `VoidhashUI` renderer and finds it automatically through
/// ``FlowRendererDiscovery``. Tests and custom hosts can override it with
/// ``VoidhashOptions/flowRenderer``. The SDK verifies and caches each package and handles every
/// message the flow sends (purchases, restores, permissions, attributes, analytics, saved state);
/// the renderer only draws the package and relays messages.
public protocol FlowRenderer: Sendable {
    /// Creates a presenter for live flows. Each device preview gets a separate presenter.
    func makePresenter(context: FlowRendererContext) -> any FlowPresenting

    /// What the renderer's engine can run, reported when the SDK resolves a paywall so the
    /// backend serves only flows it can show. `nil` reports nothing, and the backend then serves
    /// only flows the first engine release could show.
    var engineCapabilities: FlowEngineCapabilities? { get }
}

extension FlowRenderer {
    public var engineCapabilities: FlowEngineCapabilities? {
        return nil
    }
}

/// Implemented by the class a renderer module registers under
/// ``FlowRendererDiscovery/providerClassName``, so hosts that cannot name the module at compile
/// time (the client itself, and the React Native SDK) find the renderer when the app links it.
public protocol FlowRendererProviding: AnyObject {
    static func makeRenderer() -> any FlowRenderer
    /// A renderer that shows its loading state while a flow waits, or none with `showsLoading`
    /// `false` (the React Native `flowLoading` option); by default, ``makeRenderer()``.
    static func makeRenderer(showsLoading: Bool) -> any FlowRenderer
    /// Switches the renderer to flow runtime modules, process-wide. Called before the client
    /// resolves its first flow.
    static func useRuntimeModules()
}

extension FlowRendererProviding {
    public static func useRuntimeModules() {}

    public static func makeRenderer(showsLoading: Bool) -> any FlowRenderer {
        return makeRenderer()
    }
}

/// Finds a renderer the app linked without naming it.
public enum FlowRendererDiscovery {
    /// The Objective-C name of the `VoidhashUI` renderer's provider class.
    public static let providerClassName = "VoidhashFlowRendererProvider"

    /// The linked renderer, or `nil` for builds without the UI module; with `runtimeModules`,
    /// switched to flow runtime modules first (the React Native `flowRuntime` option), and
    /// without its loading state when `showsLoading` is `false` (the `flowLoading` option).
    public static func linkedRenderer(runtimeModules: Bool = false, showsLoading: Bool = true)
        -> (any FlowRenderer)?
    {
        guard
            let provider = NSClassFromString(providerClassName)
                as? any FlowRendererProviding.Type
        else { return nil }
        if runtimeModules {
            provider.useRuntimeModules()
        }
        return provider.makeRenderer(showsLoading: showsLoading)
    }
}

/// What a ``FlowRenderer`` needs from the client it presents for.
public struct FlowRendererContext: Sendable {
    /// Receives renderer diagnostics the paywall never sees.
    public let warn: VoidhashWarningHandler
    /// Where the images flows show are kept on the device. A renderer reads an image there
    /// before it downloads it, and stores what it downloads; `nil` keeps none.
    public let imageStore: FlowImageStore?
    /// Told the URL of an image the presented flow's build pinned that arrived as other bytes
    /// than it recorded, which the SDK reports as the flow's health. Set by the SDK.
    @_spi(VoidhashFlows)
    public var onImageMismatch: (@Sendable (_ url: String) -> Void)?

    #if canImport(UIKit)
        /// Installs the testing controls over an isolated device preview, including on hard paywalls.
        @_spi(VoidhashFlows)
        public var installPreviewControls:
            (@MainActor @Sendable (UIViewController, @escaping @MainActor (Bool) -> Void) -> Void)?

        /// Resolves the view controller to present from: the one passed to
        /// ``VoidhashClient/presentFlow(location:revision:input:actions:from:)``, or else the
        /// top view controller of the key window.
        public let presentingViewController: @MainActor @Sendable () -> UIViewController?

        public init(
            warn: @escaping VoidhashWarningHandler,
            presentingViewController: @escaping @MainActor @Sendable () -> UIViewController?,
            imageStore: FlowImageStore? = nil
        ) {
            self.warn = warn
            self.presentingViewController = presentingViewController
            self.imageStore = imageStore
        }
    #else
        public init(warn: @escaping VoidhashWarningHandler, imageStore: FlowImageStore? = nil) {
            self.warn = warn
            self.imageStore = imageStore
        }
    #endif
}

/// The surface a ``FlowRenderer`` presents flow packages on.
///
/// The presenter reports every envelope the flow emits through `onBridgeEvent` and delivers the
/// envelopes the SDK answers with through ``postMessage(locationSlug:data:)``.
///
/// The SDK shows one flow at a time and never overlaps two transitions: it calls
/// ``dismiss()`` only after the ``show(locationSlug:package:onBridgeEvent:onDismiss:onFailure:)``
/// before it returned, and shows the next flow only after the one before it left the screen.
public protocol FlowPresenting: AnyObject, Sendable {
    /// Whether this presenter reads flow packages of `abiVersion`.
    func supportsFlowPackage(abiVersion: Int) -> Bool
    /// Presents `package`, a verified flow package, for a location, and returns once the
    /// presentation finished.
    ///
    /// - Parameters:
    ///   - onDismiss: Called once when a flow that was presented has left the screen, also when
    ///     the SDK did not dismiss it. Never called when nothing was presented.
    ///   - onFailure: Called when the presented flow can no longer be drawn.
    /// - Returns: `false` when the flow could not be presented; nothing is on screen then.
    @discardableResult
    func show(
        locationSlug: String,
        package: Data,
        onBridgeEvent: FlowMessageHandler?,
        onDismiss: FlowDismissedHandler?,
        onFailure: FlowFailedHandler?
    ) async throws -> Bool
    /// Dismisses the presented flow and returns once it has left the screen.
    func dismiss() async throws
    /// Delivers an SDK → flow envelope (`configure`, `input`, `status`, `response`).
    func postMessage(locationSlug: String, data: String)
    /// Whether this presenter can show the release whose package is `flowPackage`. A presenter
    /// running the flow runtime as a downloaded module shows any release that names a runtime
    /// module; by default, whether it reads the package's format.
    func supportsFlowPackage(_ flowPackage: SdkResolvedPaywall.FlowPackage) -> Bool
    /// Presents `package`, the verified package `flowPackage` describes; see
    /// ``show(locationSlug:package:onBridgeEvent:onDismiss:onFailure:)``, which it calls by
    /// default. A presenter running the flow runtime as a module first gets the runtime module
    /// `flowPackage` names.
    @discardableResult
    func show(
        locationSlug: String,
        package: Data,
        flowPackage: SdkResolvedPaywall.FlowPackage,
        onBridgeEvent: FlowMessageHandler?,
        onDismiss: FlowDismissedHandler?,
        onFailure: FlowFailedHandler?
    ) async throws -> Bool
    /// Whether the end user can take a presented flow off the screen without the flow's own
    /// close action, as by swiping a sheet down. A dismissal the SDK did not ask for is then
    /// reported as the end user's; otherwise as the app's, since only the app or the system can
    /// take the window away. `false` by default: a flow presented full screen leaves only through
    /// the flow, the SDK or the app.
    var endUserCanDismiss: Bool { get }
    /// A presentation started and waits for its flow: its answer, its package, or the flow before
    /// it to leave the screen. The presenter may show a loading state for it, after a delay short
    /// enough to go unnoticed and long enough that a flow already on the device is shown first,
    /// until ``show(locationSlug:package:flowPackage:onBridgeEvent:onDismiss:onFailure:)`` takes
    /// its place or ``endLoading(presentation:)`` ends it. While several presentations wait, one
    /// loading state stands for them all. Does nothing by default.
    ///
    /// - Parameters:
    ///   - presentation: Identifies the presentation to ``endLoading(presentation:)``.
    ///   - onCancel: Called when the end user leaves the loading state: the SDK then cancels the
    ///     presentation as the end user's, through the same path as any other cancellation.
    func beginLoading(
        presentation: Int, locationSlug: String, onCancel: @escaping FlowLoadingCancelledHandler)
    /// The presentation ``beginLoading(presentation:locationSlug:onCancel:)`` was called for no
    /// longer waits: its flow was handed to the presenter, or it failed or was cancelled. The SDK
    /// calls it once for every presentation it began loading. Returns once a loading state no
    /// other presentation waits behind has left the screen, so the next transition never
    /// overlaps it. Does nothing by default.
    func endLoading(presentation: Int) async
    /// Shows or hides the renderer's own close control over the flow of `locationSlug`. The SDK
    /// shows it while the flow is on a screen that gives the end user no way to leave without
    /// buying (``SdkResolvedPaywall/FlowPackage/screensWithoutExit``) and hides it on any other:
    /// once before ``show(locationSlug:package:flowPackage:onBridgeEvent:onDismiss:onFailure:)``,
    /// for the flow's first screen, so a control the first screen needs is there from the first
    /// frame, and again whenever the flow moves to a screen that changes it.
    ///
    /// The control asks the flow to close with the `requestClose` envelope, as a platform's own
    /// dismissal does, so a close attempt the design shows first still shows and nothing happens
    /// while a purchase or restore runs; the presentation then ends as ``FlowResult/dismissed``.
    /// The flow spends a close attempt on the first request, so a second press within a second of
    /// it should ask nothing, whatever the flow answers meanwhile. A presenter that draws none
    /// does nothing, the default.
    func showFallbackClose(_ shows: Bool, locationSlug: String) async
}

extension FlowPresenting {
    public var endUserCanDismiss: Bool {
        return false
    }

    public func beginLoading(
        presentation: Int, locationSlug: String, onCancel: @escaping FlowLoadingCancelledHandler
    ) {}

    public func endLoading(presentation: Int) async {}

    public func showFallbackClose(_ shows: Bool, locationSlug: String) async {}

    public func supportsFlowPackage(_ flowPackage: SdkResolvedPaywall.FlowPackage) -> Bool {
        return supportsFlowPackage(abiVersion: flowPackage.abiVersion)
    }

    @discardableResult
    public func show(
        locationSlug: String,
        package: Data,
        flowPackage: SdkResolvedPaywall.FlowPackage,
        onBridgeEvent: FlowMessageHandler?,
        onDismiss: FlowDismissedHandler?,
        onFailure: FlowFailedHandler?
    ) async throws -> Bool {
        return try await show(
            locationSlug: locationSlug, package: package, onBridgeEvent: onBridgeEvent,
            onDismiss: onDismiss, onFailure: onFailure)
    }
}

#if canImport(UIKit)
    /// A view controller a renderer presents flows in. Automatic screen tracking skips it: the
    /// flow reports each of its own screens.
    public protocol FlowHostingViewController: UIViewController {}

    extension FlowRendererContext {
        /// The view controller a flow is presented from when the app names none: the top one of
        /// the key window of the scene in the foreground, or `nil` when there is none, as inside
        /// an app extension.
        ///
        /// A scene that is in the foreground but inactive counts when none is active: an app is
        /// inactive while it launches and while a system alert or the purchase sheet covers it.
        /// A controller that is being dismissed is not presented from: the one below it is.
        @MainActor
        public static func keyWindowTopViewController() -> UIViewController? {
            let scenes =
                ExtensionSafeApplication.shared?.connectedScenes.compactMap { $0 as? UIWindowScene }
                ?? []
            let scene =
                scenes.first(where: { $0.activationState == .foregroundActive })
                ?? scenes.first(where: { $0.activationState == .foregroundInactive })
            guard var top = scene?.windows.first(where: { $0.isKeyWindow })?.rootViewController
            else {
                return nil
            }
            while let presented = top.presentedViewController, !presented.isBeingDismissed {
                top = presented
            }
            return top
        }
    }
#endif
