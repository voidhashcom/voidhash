import Foundation
import Voidhash
import VoidhashCore

#if os(iOS)
    import UIKit
    import VoidhashUICore
#endif

/// Renders Voidhash flows with UIKit's own views.
///
/// The SDK includes this renderer and finds it through
/// ``VoidhashFlowRendererProvider``, and ``VoidhashClient/presentFlow(location:revision:input:actions:)``
/// shows flows full screen in a ``FlowView``:
///
/// ```swift
/// import Voidhash
///
/// let voidhash = Voidhash.configure(publishableKey: "vh_pk_…")
/// let result = try await voidhash.presentFlow(location: "onboarding")
/// ```
///
/// Pass one as ``VoidhashOptions/flowRenderer`` only to configure it, such as with the app's own
/// components.
///
/// It shows flows with the flow runtime linked into it, unless ``FlowView/runtimeMode`` is
/// ``FlowView/RuntimeMode/module``: it then reports its runtime bridge version, is served
/// releases by the runtime module they name, and shows each with that module.
///
/// While a flow waits for the network, it shows ``loading``.
public struct FlowViewRenderer: FlowRenderer {
    /// What the end user sees while a flow waits for the network, from
    /// ``FlowLoading/delay`` after the presentation began until the flow is shown:
    /// ``FlowLoading/standard`` unless the app sets another. A flow already on the device is
    /// shown before the delay is up, without it.
    ///
    /// ```swift
    /// var renderer = FlowViewRenderer()
    /// renderer.loading = .none
    /// let voidhash = Voidhash.configure(
    ///     publishableKey: "vh_pk_…", options: VoidhashOptions(flowRenderer: renderer))
    /// ```
    public var loading: FlowLoading = .standard

    #if os(iOS)
        /// The app's own components this renderer shows, as they were registered; see
        /// ``VoidhashNativeComponentView``.
        @_spi(NativeComponents)
        public let registrations: [VoidhashNativeComponentRegistration]

        /// The types of the components this renderer shows that were registered from a type
        /// (``init(components:)``, or ``VoidhashNativeComponentRegistration/init(_:)``).
        @_spi(NativeComponents)
        public var components: [any VoidhashNativeComponent.Type] {
            return registrations.compactMap(\.type)
        }

        // The default registry has no app state. Create it only when resolving or showing
        // a flow. Custom registrations are still validated as the renderer is constructed.
        private static let builtIn = NativeComponentRegistry(registering: [], refused: { _ in })
        private let customRegistry: NativeComponentRegistry?
        var registry: NativeComponentRegistry { customRegistry ?? Self.builtIn }

        public init() {
            registrations = []
            customRegistry = nil
        }

        /// A renderer that also shows the app's own components, which flows place by their
        /// definition ids. Create it before the SDK resolves a flow: it reports them so the
        /// server serves this build the flows that use them. Only the views this renderer
        /// presents show them; a renderer created without one shows what the flow falls back
        /// to.
        ///
        /// - Throws: ``VoidhashNativeComponentError`` for a component that cannot be
        ///   registered: an id that is not `namespace/name` or is in the `vh` or `voidhash`
        ///   namespace, a version that is not one, or two components with one id. Thrown
        ///   rather than logged, so the mistake shows when the app starts instead of as flows
        ///   that quietly fall back.
        @_spi(NativeComponents)
        public init(components: [any VoidhashNativeComponent.Type]) throws {
            try self.init(registrations: components.map(VoidhashNativeComponentRegistration.init))
        }

        /// A renderer that also shows the app's own components, each created by its
        /// registration's factory: what code registering views at run time passes, such as the
        /// registrations `voidhash types generate` writes for components marked for native
        /// rendering. Otherwise as ``init(components:)``.
        ///
        /// - Throws: ``VoidhashNativeComponentError`` for a registration that cannot be
        ///   registered, as ``init(components:)`` does.
        @_spi(NativeComponents)
        public init(registrations: [VoidhashNativeComponentRegistration]) throws {
            customRegistry = try NativeComponentRegistry(
                registering: registrations, refused: { throw $0 })
            self.registrations = registrations
        }

        /// What this renderer can run, read from its registry whenever the SDK resolves a
        /// paywall: the renderer's own components and the app's it was created with, and in
        /// module mode its runtime bridge version.
        public var engineCapabilities: FlowEngineCapabilities? {
            return registry.capabilities
        }
    #else
        public init() {}

        public var engineCapabilities: FlowEngineCapabilities? {
            return nil
        }
    #endif

    public func makePresenter(context: FlowRendererContext) -> any FlowPresenting {
        #if os(iOS)
            let registry = registry
            return FlowPresenter<FlowView>(
                context: context,
                packageAbiVersions: FlowView
                    .minPackageAbiVersion...FlowView.packageAbiVersion,
                loading: loading,
                makeView: { imageStore in
                    FlowView(imageStore: imageStore, registry: registry)
                })
        #else
            return UnsupportedPlatformPresenter()
        #endif
    }
}

#if os(iOS)
    extension FlowView: FlowViewHost {
        /// In module mode, the module the release names. A release naming none, and every
        /// release in linked mode, is loaded without one prepared.
        package nonisolated static func runtimeModule(
            for flowPackage: SdkResolvedPaywall.FlowPackage
        ) -> SdkResolvedPaywall.FlowPackage.RuntimeModule? {
            guard runtimeMode == .module else {
                return nil
            }
            return flowPackage.runtime
        }

        package nonisolated static func prepareRuntimeModule(
            _ runtimeModule: SdkResolvedPaywall.FlowPackage.RuntimeModule
        ) async throws {
            try await RuntimeModules.prepare(runtimeModule, using: .shared)
        }

        package func load(
            package: Data, runtimeModule: SdkResolvedPaywall.FlowPackage.RuntimeModule?
        ) throws {
            try load(package: package, runtimeSha256: runtimeModule?.sha256 ?? "")
        }

        /// The direction the flow lays out the screen it shows or is moving to
        /// (`layoutDirection`), once one is shown: the topmost screen that declares one and is
        /// not on its way out, so during a transition the arriving screen decides, never the one
        /// leaving or the one beneath. The Android renderer has the same rule.
        package var flowLayoutDirection: UIUserInterfaceLayoutDirection? {
            let topmost = viewTree.screens
                .filter {
                    $0.props["closing"]?.bool != true && $0.props["layoutDirection"]?.string != nil
                }
                .max { Self.drawingPath($0).lexicographicallyPrecedes(Self.drawingPath($1)) }
            switch topmost?.props["layoutDirection"]?.string {
            case "rtl": return .rightToLeft
            case "ltr": return .leftToRight
            default: return nil
            }
        }

        /// Where a view is drawn: its index and its ancestors' among their siblings, outermost
        /// first. A view drawn later, so above, has the greater path.
        private static func drawingPath(_ view: UIView) -> [Int] {
            var path: [Int] = []
            var current = view
            while let parent = current.superview {
                path.append(parent.subviews.firstIndex(of: current) ?? 0)
                current = parent
            }
            return path.reversed()
        }
    }
#endif

/// Lets the SDK find the renderer when the app links this module, without an option; see
/// ``FlowRendererDiscovery``.
@objc(VoidhashFlowRendererProvider)
public final class VoidhashFlowRendererProvider: NSObject, FlowRendererProviding {
    public static func makeRenderer() -> any FlowRenderer {
        return FlowViewRenderer()
    }

    /// The renderer, without its loading state when `showsLoading` is `false`.
    public static func makeRenderer(showsLoading: Bool) -> any FlowRenderer {
        var renderer = FlowViewRenderer()
        if !showsLoading {
            renderer.loading = .none
        }
        return renderer
    }

    /// Switches every flow view to runtime modules (``FlowView/runtimeMode``).
    public static func useRuntimeModules() {
        #if os(iOS)
            FlowView.runtimeMode = .module
        #endif
    }
}
