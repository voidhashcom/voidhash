#if os(iOS)
    import Foundation
    import OSLog
    import QuartzCore
    import UIKit
    @_spi(VoidhashFlows) import Voidhash
    import VoidhashCore
    import VoidhashUICore

    /// A view that shows a Voidhash flow package with UIKit's own views.
    ///
    /// The package is interpreted and laid out by the views core, which after every frame hands
    /// the view the operations that bring its subviews up to date; the view draws them with
    /// UIKit and Core Animation, measures and draws text with Core Text, scrolls with UIKit and
    /// serves VoiceOver from its subviews. It speaks the flow bridge envelopes
    /// (`{"version":1,"type":…}`): what the flow emits arrives in ``onMessage``, and
    /// ``postMessage(_:)`` delivers the host's `configure` and `status` answers. The view itself
    /// reports the device's locale, Reduce Motion setting and appearance to the flow, and
    /// again whenever one of them changes.
    ///
    /// Most apps never create one: ``FlowViewRenderer`` presents it for the SDK. Use
    /// it directly only to embed a flow in your own view hierarchy. The view must be used on
    /// the main thread; it runs frames while it is in a window.
    public final class FlowView: UIView {
        /// Newest flow package format version this renderer reads.
        public nonisolated static var packageAbiVersion: Int {
            return Int(vhv_package_abi_version())
        }

        /// Oldest flow package format version this renderer reads.
        public nonisolated static var minPackageAbiVersion: Int {
            return Int(vhv_min_package_abi_version())
        }

        /// What a view without app components can run, as the SDK reports it when resolving a
        /// paywall: the renderer's own components, and in module mode the runtime bridge
        /// version, so the server serves releases by the runtime module they name.
        /// ``FlowViewRenderer`` reports what its views show, its app components included.
        public nonisolated static var engineCapabilities: FlowEngineCapabilities {
            return NativeComponentRegistry.standard.capabilities
        }

        /// The flow runtime flows are shown with, process-wide: ``RuntimeMode/linked``, the one
        /// built into the SDK (the default), or ``RuntimeMode/module``, flow runtime modules the
        /// SDK downloads, verifies by signature and caches. Set it before the SDK resolves its
        /// first flow. It stays ``RuntimeMode/linked`` in a build that trusts no key that signs
        /// runtime modules.
        ///
        /// In module mode an app component cannot write its props back to the flow, and a text
        /// field in a package format only the module reads gets its keyboard set up when it is
        /// first focused. An SDK that trusts no production key bundles no module either: in a
        /// debug build, a flow whose release names no module then fails to load, saying so.
        public nonisolated static var runtimeMode: RuntimeMode {
            get {
                // The core grants module mode once it trusts a root; whether this build trusts
                // the development root is read here, when module mode is first asked about
                // (resolving or presenting a flow), not when the app sets the mode at launch.
                if vhv_runtime_mode() == 0, RuntimeModules.isModuleModeRequested {
                    RuntimeModules.trustDevelopmentRootIfAllowed()
                }
                return vhv_runtime_mode() == 1 ? .module : .linked
            }
            set {
                RuntimeModules.isModuleModeRequested = newValue == .module
                vhv_set_runtime_mode(newValue == .module ? 1 : 0)
            }
        }

        /// Which flow runtime shows flows; see ``runtimeMode``.
        public enum RuntimeMode: Sendable {
            /// The flow runtime built into the SDK.
            case linked
            /// Flow runtime modules: each release names the one it needs, which the SDK
            /// downloads once, verifies and caches, and runs in its interpreter.
            case module
        }

        /// Whether the flow's time stands still. While it is held, nothing in the flow that
        /// waits on time moves on: an app call's timeout, a timed step, an animation. Touches
        /// still reach the flow, at the held moment. When it is released, the flow's time runs
        /// on from where it stood. Hosts that stand in for the app, such as a preview where a
        /// person answers app calls by hand, hold it while the person answers.
        public var isClockHeld: Bool = false {
            didSet {
                guard isClockHeld != oldValue else {
                    return
                }
                let now = CACurrentMediaTime()
                if isClockHeld {
                    clockHeldSince = now
                } else if let heldSince = clockHeldSince {
                    clockOffset += now - heldSince
                    clockHeldSince = nil
                }
                requestFrames()
            }
        }

        /// When the flow's time was held, on the display link's clock; `nil` while it runs.
        private var clockHeldSince: CFTimeInterval?
        /// How long the flow's time stood still in all, which it lags the display link's clock by.
        private var clockOffset: CFTimeInterval = 0

        /// The flow's time of a moment on the display link's clock.
        func flowTime(_ real: CFTimeInterval) -> CFTimeInterval {
            return min(real, clockHeldSince ?? real) - clockOffset
        }

        /// Receives every envelope the flow emits, as JSON (`ready`, `purchase`, `finish`,
        /// `state`, …). Image requests are served by the view and not reported.
        public var onMessage: ((String) -> Void)?

        /// Receives renderer failures: a package that cannot be shown, a frame that failed, an
        /// image that could not be loaded, operations the view could not apply.
        public var onError: ((String) -> Void)?

        /// Told the URL of an image the package pins that arrived as other bytes than its build
        /// recorded, besides ``onError``; the SDK reports it as the flow's health.
        package var onImageMismatch: ((String) -> Void)?

        /// Called when what the flow shows in ``watchedArea`` may have changed: a screen came,
        /// went or settled, a view there changed, scrolled or showed its image, or the view
        /// changed size. Not for what changes elsewhere, such as an animation below the area.
        package var onWatchedAreaChange: (() -> Void)?

        /// The area, in the view's coordinates, whose changes ``onWatchedAreaChange`` reports:
        /// the presenter's status bar.
        package var watchedArea: CGRect?

        /// Receives the reason, once, when the flow can no longer be shown: several frames
        /// in a row failed. A flow in that state takes no input either, its own close
        /// control included, so take the view down. It changes nothing more until another
        /// package is loaded.
        public var onFailure: ((String) -> Void)?

        // Destroyed in `deinit`, which is not main-actor isolated; the view is only ever
        // released on the main thread, which is the thread the surface belongs to.
        private nonisolated(unsafe) var surface: OpaquePointer?
        private(set) nonisolated(unsafe) var displayLink: CADisplayLink?
        /// Resumes the paused display link when a component's timer is due.
        private nonisolated(unsafe) var wakeTimer: Timer?
        private(set) nonisolated(unsafe) var imageRequests: [String: Task<Void, Never>] = [:]
        private nonisolated(unsafe) var settingsObservers: [NSObjectProtocol] = []
        /// Measures and draws text, for the core's layout and for the text views alike. The
        /// surface's callbacks reach it through an unretained pointer, so it lives as long as
        /// the view, which destroys the surface first.
        let textSystem = TextSystem(fonts: FontRegistry(defaultFonts: FlowView.defaultFonts))
        private lazy var tree = ViewTree(host: self)
        /// Animates screens in and out, and moves them with gestures.
        private(set) lazy var transitions = TransitionCoordinator(container: self)
        private var images: [String: UIImage] = [:]
        /// The SHA-256 the loaded package's build recorded for each image it pinned, by URL: such
        /// an image is shown only as those bytes.
        private var imageSha256: [String: String] = [:]
        private var listedImages = Set<String>()
        private var wantedImages: [String: Int] = [:]
        private var refusedImages = Set<String>()
        private var imageBudget = FlowImageBudget()
        private var operationBuffer = [UInt8](repeating: 0, count: 64 * 1024)
        private var messageBuffer = [UInt8](repeating: 0, count: 4096)
        private let imageSession: URLSession
        private let imageStore: FlowImageStore?
        /// The last `context` envelope sent, so unchanged settings are not sent again.
        private var postedContext: String?
        private var frameFailures = FrameFailures()
        private var failed = false
        private var topology = ViewTopology()
        var onFirstDisplay: (() -> Void)?
        var canDisplay: @Sendable () -> Bool = { true }
        private var pendingView: String?
        private var awaitingRefresh = false
        private var feedbackFacts: (foreground: Bool, frontmost: Bool)?
        // The presenter keeps the acknowledgment behind its transition or loader.
        var presentationVisible = true {
            didSet {
                awaitingRefresh = false
                requestFrames()
            }
        }
        private var lastPointerId: Int64 = 0
        private(set) var contacts: ContactRecognizer?
        /// The app's components, by the renderer name the core gives their external views.
        private let components: [String: VoidhashNativeComponentRegistration]
        /// Components the view was given that its registry refused, reported on the first load.
        private var refusedComponents: [VoidhashNativeComponentError] = []
        /// Renderers no component provides, reported once.
        private var missingRenderers: Set<String> = []
        /// Something asked for a frame while one ran; the frame loop must not pause after it.
        private var framePending = false
        /// When the flow's last frame ran; `nil` before its first.
        private var lastFrame: CFTimeInterval?
        /// From the flow's last report on (``reportAnswers()``): only a `state` reaches the app.
        private var onlyState = false
        /// Follows the system keyboard, whose height the flow lays out above.
        private(set) var keyboardInset: FlowKeyboardInset?
        /// Hears taps outside every text field, before the press of the same tap.
        let tapOutside = TapOutsideRecognizer()
        /// How much of the bottom the flow was last told the keyboard covers.
        private var coveredBottom: CGFloat = 0
        /// How far below them the screens show their background.
        private var continuedBelow: CGFloat = 0
        /// The text field that has the keyboard.
        private(set) weak var focusedField: TextInputNodeView?
        /// The focused field is kept clear of the keyboard after the next batch: the keyboard
        /// or the focus moved.
        private var revealPending = false
        /// Safe-area insets used instead of the view's own, to render at fixed insets.
        var safeAreaOverride: UIEdgeInsets? {
            didSet { updateViewport() }
        }

        /// The safe area of the window the view is about to be shown in, until it is in it.
        private var safeAreaBeforeWindow: UIEdgeInsets?

        /// Creates the view and its views core.
        ///
        /// - Parameters:
        ///   - imageSession: Session the images the flow shows are downloaded with. Defaults
        ///     to the SDK's download session, which gives up on an image after 60 seconds. Only
        ///     `http` and `https` images are loaded, and none larger than 10 MB.
        ///   - imageStore: Where the SDK keeps flow images on the device. An image it holds
        ///     is shown without a request, so also while its host cannot be reached, and a
        ///     downloaded one is stored there. `nil`, the default, downloads every image.
        public convenience init(
            frame: CGRect = .zero, imageSession: URLSession = NetworkPolicy.downloadSession,
            imageStore: FlowImageStore? = nil
        ) {
            self.init(
                frame: frame, imageSession: imageSession, imageStore: imageStore, registrations: [])
        }

        /// Creates the view and its views core, also showing the app's own components, in a
        /// registry of the view's own; otherwise as ``init(frame:imageSession:imageStore:)``.
        /// A component the registry refuses (see
        /// ``FlowViewRenderer/init(components:)``) is reported to ``onError`` when
        /// the first package loads, and flows show what they fall back to instead.
        @_spi(NativeComponents)
        public convenience init(
            frame: CGRect = .zero, imageSession: URLSession = NetworkPolicy.downloadSession,
            imageStore: FlowImageStore? = nil, components: [any VoidhashNativeComponent.Type]
        ) {
            self.init(
                frame: frame, imageSession: imageSession, imageStore: imageStore,
                registrations: components.map(VoidhashNativeComponentRegistration.init))
        }

        /// Creates the view and its views core, showing the app's own components each created
        /// by its registration's factory; otherwise as
        /// ``init(frame:imageSession:imageStore:components:)``.
        @_spi(NativeComponents)
        public convenience init(
            frame: CGRect = .zero, imageSession: URLSession = NetworkPolicy.downloadSession,
            imageStore: FlowImageStore? = nil, registrations: [VoidhashNativeComponentRegistration]
        ) {
            var refused: [VoidhashNativeComponentError] = []
            let registry = NativeComponentRegistry(
                registering: registrations, refused: { refused.append($0) })
            self.init(
                frame: frame, imageSession: imageSession, imageStore: imageStore,
                registry: registry)
            refusedComponents = refused
        }

        /// A view showing the components of `registry`, which its surface keeps a reference
        /// to; the view itself does not keep the registry.
        init(
            frame: CGRect = .zero, imageSession: URLSession = NetworkPolicy.downloadSession,
            imageStore: FlowImageStore? = nil, registry: NativeComponentRegistry
        ) {
            self.imageSession = imageSession
            self.imageStore = imageStore
            components = registry.components
            super.init(frame: frame)
            isMultipleTouchEnabled = true
            backgroundColor = .black
            addSubview(tree.root)
            var host = VhvHost(
                context: Unmanaged.passUnretained(textSystem).toOpaque(),
                measure_text: { context, request in
                    guard let context, let request = request?.pointee else {
                        return VhvTextSize(width: 0, height: 0)
                    }
                    let system = Unmanaged<TextSystem>.fromOpaque(context).takeUnretainedValue()
                    let size = system.measure(
                        utf8(request.text, request.text_length),
                        style: TextStyle(request: request),
                        maxWidth: CGFloat(request.max_width))
                    return VhvTextSize(width: Float(size.width), height: Float(size.height))
                },
                register_font: { context, family, familyLength, data, length in
                    guard let context, let data, length > 0 else {
                        return false
                    }
                    let system = Unmanaged<TextSystem>.fromOpaque(context).takeUnretainedValue()
                    let registered = system.fonts.register(
                        family: utf8(family, familyLength), data: Data(bytes: data, count: length))
                    system.fontsChanged()
                    return registered
                })
            surface = vhv_surface_create(&host, registry.pointer)
            transitions.onDismissed = { [weak self] screen in
                self?.screenEvent(screen.id, "dismissed", closing: false)
            }
            transitions.onSettled = { [weak self] in self?.onWatchedAreaChange?() }
            keyboardInset = FlowKeyboardInset(view: self) { [weak self] in
                self?.keyboardInsetChanged()
            }
            tapOutside.onTap = { [weak self] in self?.tappedOutsideTextFields() }
            addGestureRecognizer(tapOutside)
            let contacts = ContactRecognizer(host: self)
            addGestureRecognizer(contacts)
            self.contacts = contacts
            observeSettings()
        }

        @available(*, unavailable)
        required init?(coder: NSCoder) {
            fatalError("init(coder:) has not been implemented")
        }

        deinit {
            for observer in settingsObservers {
                NotificationCenter.default.removeObserver(observer)
            }
            displayLink?.invalidate()
            wakeTimer?.invalidate()
            for request in imageRequests.values {
                request.cancel()
            }
            // The app's components are told they are disposed, as on a reset.
            if Thread.isMainThread {
                MainActor.assumeIsolated { tree.release() }
            }
            if let surface {
                vhv_surface_destroy(surface)
            }
        }

        /// Validates `package` and shows it. An invalid package leaves the current one on screen.
        ///
        /// A flow this renderer runs itself is shown only as the SDK delivers it, verified for
        /// this installation; bytes passed here are refused unless ``runtimeMode`` is
        /// ``RuntimeMode/module``.
        ///
        /// - Throws: ``FlowViewError`` with the core's reason.
        public func load(package: Data) throws {
            try load(package: package, runtimeSha256: "")
        }

        /// Shows `package` with the runtime its release needs: in module mode, the module
        /// ``RuntimeModules/prepare(_:using:)`` got for the release's module `runtimeSha256`
        /// (empty for a release naming none, which runs the module the SDK bundles, if any);
        /// otherwise as ``load(package:)``.
        ///
        /// - Throws: ``FlowViewError`` with the core's reason.
        public func load(package: Data, runtimeSha256: String) throws {
            guard Self.runtimeMode == .module else {
                throw FlowViewError(message: Self.undeliveredFlow)
            }
            try loadPackage(package, runtimeSha256: runtimeSha256)
        }

        static let undeliveredFlow = "A flow is shown only as the SDK delivers it"

        private static let log = Logger(subsystem: "com.voidhash.ui", category: "flow")

        /// Shows `package` as `presentation` describes it. A package the linked runtime runs
        /// is loaded only with the journal scope of its signed assignment: before it loads, the
        /// surface gets the platform's text shaper, the app's private attempt journal under that
        /// scope, and approval of its links, events and attributes and of the app calls the
        /// presentation registered. Without a scope nothing is shown. A journal that cannot be
        /// opened stops only a flow that records an attempt in it.
        package func load(
            package: Data, runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule?,
            presentation: FlowDisplay
        ) throws {
            guard runtimeModule == nil, Self.runtimeMode == .linked else {
                try loadPackage(package, runtimeSha256: runtimeModule?.sha256 ?? "")
                return
            }
            guard let scope = presentation.journalScope else {
                throw FlowViewError(message: Self.undeliveredFlow)
            }
            let surface = try requireSurface()
            try prepareClosedFlow(
                surface, directory: presentation.journalDirectory ?? (try? FlowJournalDirectory.url()),
                scope: scope,
                endpoints: presentation.endpoints)
            try loadPackage(package, runtimeSha256: "")
            closedFlow(presses: presentation.presses)
        }

        private func loadPackage(_ package: Data, runtimeSha256: String) throws {
            let surface = try requireSurface()
            for refused in refusedComponents {
                onError?(refused.description)
            }
            refusedComponents = []
            var sha256 = Array(runtimeSha256.utf8)
            let loaded = package.withUnsafeBytes { bytes in
                vhv_surface_load_package_for(
                    surface, bytes.bindMemory(to: UInt8.self).baseAddress, bytes.count,
                    &sha256, sha256.count)
            }
            guard loaded else {
                throw FlowViewError(message: Self.lastError())
            }
            closed = nil
            tree.onScrollSample = nil
            tree.onPageSettled = nil
            didLoad(package)
        }

        /// Gives `surface` what a closed flow needs before it loads, in this order: the text
        /// shaper, the attempt journal in `directory` under `scope` (a JSON array of five
        /// strings), and the approval of the links, events and attributes the flow declares and
        /// of the app calls in `endpoints`. Throws, and the flow is not loaded, when any of them
        /// is refused. Without a `directory` a flow that records attempts does not load.
        func prepareClosedFlow(
            _ surface: OpaquePointer, directory: URL?, scope: String, endpoints: [String]
        ) throws {
            guard vhv_surface_set_text_shaper(surface, closedShape, closedWeightedShape),
                vhv_surface_set_attempt_journal(surface, directory?.path, scope)
            else {
                throw FlowViewError(message: Self.lastError())
            }
            let ids = String(
                decoding: try JSONEncoder().encode(
                    ClosedFlowMessages.endpointApprovals(appActions: endpoints)),
                as: UTF8.self)
            guard vhv_surface_set_endpoints(surface, ids) else {
                throw FlowViewError(message: Self.lastError())
            }
        }

        /// The flow just loaded is closed: input reaches it through the closed surface calls,
        /// and its checkout requests are vouched for in `presses`.
        func closedFlow(presses: FlowPresses) {
            closed = ClosedFlow(presses: presses)
            tree.onScrollSample = { [weak self] view in self?.sampleScroll(view, key: view.pages?.key) }
            tree.onPageSettled = { [weak self] id, key in
                guard let self, let view = self.tree.node(id) as? ScrollNodeView else { return }
                self.sampleScroll(view, key: key)
            }
            postContext()
            postForeground()
        }

        /// What a loaded closed flow keeps; `nil` while the loaded flow is not closed.
        private struct ClosedFlow {
            let presses: FlowPresses
            /// An ordinary press reached the flow since the last frame: the checkout request
            /// the next frame drains is the end user's.
            var pressed = false
            /// The foreground state last told the flow.
            var foreground: Bool?
        }

        private var closed: ClosedFlow?

        private func sampleScroll(_ view: ScrollNodeView, key: Int32?) {
            guard let surface, closed != nil else { return }
            let horizontal = view.props["scrollDirection"]?.string == "horizontal"
            if vhv_surface_scroll(
                surface, view.id, horizontal ? view.offset : 0, horizontal ? 0 : view.offset,
                view.progress, key ?? 0)
            {
                requestFrames()
            }
        }

        /// Tells a closed flow whether its window is the active one, when that changed.
        private func postForeground() {
            guard closed != nil else { return }
            let active =
                window?.isKeyWindow == true && window?.windowScene?.activationState == .foregroundActive
            guard closed?.foreground != active else { return }
            closed?.foreground = active
            if !active, let surface { vhv_surface_cancel_contacts(surface) }
            postMessage(#"{"version":1,"type":"context","payload":{"foreground":\#(active)}}"#)
        }

        /// Has a flow about to leave the screen report the answers that changed since its last
        /// report, which it does by itself only some tenths of a second after a change. Leaving
        /// the foreground makes it report at once; it is told so for one frame. That frame runs at
        /// the time of the last one, so nothing falls due in it: no wait ends and no call to the
        /// app runs out of time. Then the flow moves on as it did until it is gone, but nothing
        /// it says other than its answers reaches the app any more. A drag in progress ends
        /// unheard: what code makes of a cancelled one is no answer of the person's.
        package func reportAnswers() {
            guard let closed, let surface, !failed, onFirstDisplay == nil, let lastFrame else {
                return
            }
            onlyState = true
            let foreground = closed.foreground
            postMessage(#"{"version":1,"type":"context","payload":{"foreground":false,"leaving":true}}"#)
            runFrame(at: lastFrame)
            guard foreground == true, self.surface == surface, !failed else { return }
            postMessage(#"{"version":1,"type":"context","payload":{"foreground":true}}"#)
        }

        private func didLoad(_ package: Data) {
            topology = ViewTopology()
            installImages(FlowPackageImages(package: package))
            failed = false
            pendingView = nil
            awaitingRefresh = false
            frameFailures = FrameFailures()
            if window != nil {
                startDisplayLink()
            }
            requestFrames()
        }

        /// For tests: stops timing the canvas frames of packages loaded from now on, so a canvas
        /// does not pause because the machine running the test was busy.
        func untimeCanvasFramesForTests() {
            if let surface {
                vhv_surface_untime_canvas_frames_for_tests(surface)
            }
        }

        /// Delivers a host → flow bridge envelope, such as `configure` or `status`.
        public func postMessage(_ envelope: String) {
            guard let surface, !failed else {
                return
            }
            let message =
                closed == nil
                ? envelope
                : ClosedFlowMessages.hostMessage(
                    envelope, settings: FlowBridge.contextPayload(for: traitCollection))
            var utf8 = Array(message.utf8)
            if !vhv_surface_post_message(surface, &utf8, utf8.count) {
                onError?("Rejected flow message: \(Self.lastError())")
            }
            requestFrames()
        }

        /// The default font, which the core carries compressed: the first view of the process
        /// whose text needs it has the core unpack it.
        private nonisolated static func defaultFonts() -> [FontRegistry.DefaultFont] {
            return (0..<vhv_default_font_count()).compactMap { index in
                var font = VhvFont()
                guard vhv_default_font(index, &font), let bytes = font.data else {
                    return nil
                }
                // The core keeps the bytes for the life of the process.
                let data = Data(
                    bytesNoCopy: UnsafeMutableRawPointer(mutating: bytes), count: font.length,
                    deallocator: .none)
                return FontRegistry.DefaultFont(weight: Int(font.weight), data: data)
            }
        }

        // MARK: - Layout

        override public func layoutSubviews() {
            super.layoutSubviews()
            if bounds.size != laidOutSize {
                laidOutSize = bounds.size
                onWatchedAreaChange?()
            }
            updateViewport()
        }

        /// The size the view was last laid out at.
        private var laidOutSize: CGSize = .zero

        /// Shows the flow's first frame now, laid out at `size` within `safeArea`, before the
        /// view is in the window it is about to fill, so what it shows can be read before the
        /// end user sees it. Does nothing once the view is in a window.
        package func drawFirstFrame(size: CGSize, safeArea: UIEdgeInsets) {
            guard window == nil, surface != nil else {
                return
            }
            safeAreaBeforeWindow = safeArea
            frame = CGRect(origin: .zero, size: size)
            layoutIfNeeded()
            updateViewport()
            runDisplayedFrame(at: CACurrentMediaTime(), opening: true)
        }

        override public func safeAreaInsetsDidChange() {
            super.safeAreaInsetsDidChange()
            updateViewport()
        }

        override public func didMoveToWindow() {
            super.didMoveToWindow()
            if window != nil {
                // A flow that has been shown stays, also when a sheet over it took it out of the
                // window for a while.
                guard onFirstDisplay == nil || canDisplay() else {
                    isHidden = true
                    fail("The flow is no longer available")
                    return
                }
                updateImages()
                safeAreaBeforeWindow = nil
                // The window decides the appearance the view inherits.
                postContext()
                postForeground()
                updateViewport()
                startDisplayLink()
            } else {
                awaitingRefresh = false
                if closed != nil, let surface { vhv_surface_cancel_contacts(surface) }
                closed?.foreground = nil
                trimImages()
                stopDisplayLink()
                // No keyboard covers a view that is not on screen.
                keyboardInset?.reset()
            }
        }

        private func updateViewport() {
            guard let surface, bounds.width > 0, bounds.height > 0 else {
                return
            }
            tree.layoutRoot(in: CGRect(origin: .zero, size: bounds.size))
            let insets = safeAreaOverride ?? safeAreaBeforeWindow ?? safeAreaInsets
            vhv_surface_set_viewport(
                surface,
                Float(bounds.width), Float(bounds.height),
                Float(insets.top), Float(insets.right), Float(insets.bottom), Float(insets.left),
                Float(displayScale))
            requestFrames()
        }

        // MARK: - Device settings

        private func observeSettings() {
            let center = NotificationCenter.default
            settingsObservers.append(
                center.addObserver(forName: UIScene.didActivateNotification, object: nil, queue: .main) {
                    [weak self] _ in
                    MainActor.assumeIsolated {
                        guard let self, self.pendingView != nil else { return }
                        self.requestFrames()
                    }
                })
            for name in [
                UIScene.willDeactivateNotification, UIScene.didActivateNotification,
                UIWindow.didResignKeyNotification, UIWindow.didBecomeKeyNotification,
            ] {
                settingsObservers.append(
                    center.addObserver(forName: name, object: nil, queue: .main) { [weak self] _ in
                        MainActor.assumeIsolated { self?.postForeground() }
                    })
            }
            settingsObservers.append(
                center.addObserver(forName: UIScene.willDeactivateNotification, object: nil, queue: .main) {
                    [weak self] notification in
                    let scene = notification.object as? UIScene
                    MainActor.assumeIsolated {
                        // The scene still counts as active, and UIKit may report the finger
                        // somewhere else until it is in the background.
                        guard let self, scene === self.window?.windowScene, self.closed != nil,
                            let surface = self.surface
                        else { return }
                        vhv_surface_cancel_contacts(surface)
                        self.requestFrames()
                    }
                })
            settingsObservers.append(
                center.addObserver(forName: UIApplication.didReceiveMemoryWarningNotification, object: nil, queue: .main) {
                    [weak self] _ in
                    MainActor.assumeIsolated { self?.trimImages() }
                })
            for name in FlowBridge.contextNotifications {
                settingsObservers.append(
                    center.addObserver(forName: name, object: nil, queue: .main) { [weak self] _ in
                        MainActor.assumeIsolated { self?.postContext() }
                    })
            }
            if #available(iOS 17.0, *) {
                registerForTraitChanges([
                    UITraitUserInterfaceStyle.self, UITraitPreferredContentSizeCategory.self,
                ]) { (view: FlowView, _: UITraitCollection) in
                    view.postContext()
                }
            }
            postContext()
        }

        @available(iOS, deprecated: 17.0, message: "Trait changes are registered for on iOS 17")
        override public func traitCollectionDidChange(_ previous: UITraitCollection?) {
            super.traitCollectionDidChange(previous)
            if traitCollection.userInterfaceStyle != previous?.userInterfaceStyle
                || traitCollection.preferredContentSizeCategory
                    != previous?.preferredContentSizeCategory
            {
                postContext()
            }
        }

        /// Sends the flow the settings ABI 2 components read as `$context`.
        private func postContext() {
            guard let message = FlowBridge.contextEnvelope(for: traitCollection),
                message != postedContext
            else {
                return
            }
            postedContext = message
            postMessage(message)
        }

        // MARK: - Frames

        private func startDisplayLink() {
            guard displayLink == nil, !failed else {
                return
            }
            let link = CADisplayLink(
                target: ViewsDisplayLinkTarget(view: self),
                selector: #selector(ViewsDisplayLinkTarget.tick(_:)))
            link.add(to: .main, forMode: .common)
            displayLink = link
        }

        private func stopDisplayLink() {
            displayLink?.invalidate()
            displayLink = nil
            wakeTimer?.invalidate()
            wakeTimer = nil
        }

        /// Resumes the display link after something changed that the next frame must show.
        private func requestFrames() {
            framePending = true
            wakeTimer?.invalidate()
            wakeTimer = nil
            displayLink?.isPaused = false
        }

        /// Keeps the display link paused until `wake` (on the flow's clock), when a
        /// component's timer is due; input, messages and layout changes resume it earlier.
        private func scheduleWake(at wake: CFTimeInterval) {
            wakeTimer?.invalidate()
            wakeTimer = nil
            // Nothing falls due while the flow's time stands still.
            guard wake.isFinite, displayLink != nil, clockHeldSince == nil else {
                return
            }
            let delay = max(0, wake + clockOffset - CACurrentMediaTime())
            let timer = Timer(timeInterval: delay, repeats: false) { [weak self] _ in
                MainActor.assumeIsolated { self?.requestFrames() }
            }
            // Common modes, so the timer also fires while a scroll tracks the touch.
            RunLoop.main.add(timer, forMode: .common)
            wakeTimer = timer
        }

        /// Whether the display link runs frames: it exists while the view is in a window, and
        /// runs while the core wants another frame.
        var runsFrames: Bool {
            return displayLink.map { !$0.isPaused } ?? false
        }

        func displayLinkFired(timestamp: CFTimeInterval) {
            guard surface != nil else {
                stopDisplayLink()
                return
            }
            guard let wantsNext = runDisplayedFrame(at: timestamp) else {
                // The display link keeps running: the next frame shows what this one could
                // not, or is the next failure in the row.
                if failed {
                    stopDisplayLink()
                }
                return
            }
            // Only a subsequent refresh can confirm the frame just submitted.
            if let message = pendingView, hasVisibleScreen {
                guard canDisplay() else {
                    isHidden = true
                    fail("The flow is no longer available")
                    return
                }
                if awaitingRefresh {
                    pendingView = nil
                    awaitingRefresh = false
                    onFirstDisplay?()
                    onFirstDisplay = nil
                    onMessage?(message)
                } else {
                    awaitingRefresh = true
                }
            } else {
                awaitingRefresh = false
            }
            let idle = !wantsNext && !framePending && !awaitingRefresh
            displayLink?.isPaused = idle
            if idle, let surface {
                scheduleWake(at: vhv_surface_wake_time(surface))
            }
        }

        /// Whether the flow has drawn a screen, or does in the frame running now.
        var hasScreen: Bool { !tree.screens.isEmpty }

        private var hasVisibleScreen: Bool {
            guard presentationVisible, let window, !window.isHidden, !bounds.isEmpty else { return false }
            if let scene = window.windowScene, scene.activationState != .foregroundActive { return false }
            return tree.screens.contains { screen in
                guard screen.window === window, screen.props["closing"]?.bool != true,
                    screen.convert(screen.bounds, to: window).intersects(window.bounds)
                else { return false }
                var ancestor: UIView? = screen
                while let view = ancestor {
                    if view.isHidden || !view.isUserInteractionEnabled || view.alpha <= 0.01 { return false }
                    ancestor = view.superview
                }
                return true
            }
        }

        private func fail(_ reason: String) {
            guard !failed else { return }
            failed = true
            trimImages()
            pendingView = nil
            stopDisplayLink()
            onFailure?(reason)
        }

        /// How many frames complete the views a frame created: one draws and places by their sizes,
        /// and one draws what that placed.
        private static let followingFrames = 2

        /// The last frame created views.
        private var createdViews = false

        /// Runs what the display shows next, as `runFrame(at:)` does. The core draws a canvas, and
        /// places what code moves, by the sizes the frame before laid out, so views a frame
        /// created are complete some frames later. Those run now: nothing is shown before its
        /// first drawing and its place are there. So do those after the `opening` frame, the first
        /// laid out at the window's size. Each runs a moment later, so each has the time a
        /// frame's drawing may take.
        @discardableResult
        private func runDisplayedFrame(at timestamp: CFTimeInterval, opening: Bool = false) -> Bool? {
            var wantsNext = runFrame(at: timestamp)
            guard opening || createdViews else { return wantsNext }
            for follow in 1...Self.followingFrames where wantsNext == true {
                wantsNext = runFrame(at: timestamp + Double(follow) / 1000)
            }
            return wantsNext
        }

        /// Runs one frame of the core at `timestamp` (seconds on `CACurrentMediaTime`'s clock,
        /// the flow's time while its clock is held), applies its operations and handles its
        /// messages. Returns whether the core wants
        /// another frame, or `nil` when the frame failed.
        @discardableResult
        func runFrame(at timestamp: CFTimeInterval) -> Bool? {
            if onFirstDisplay != nil && !canDisplay() {
                isHidden = true
                fail("The flow is no longer available")
                return nil
            }
            guard let surface, !failed else {
                return nil
            }
            framePending = false
            createdViews = false
            // The keyboard is sliding: the flow follows it frame by frame.
            let keyboardMoving = keyboardInset?.isAnimating == true
            if keyboardMoving, let keyboardInset {
                setCoveredBottom(keyboardInset.current, of: surface)
            }
            let foreground = window?.windowScene?.activationState == .foregroundActive
            let frontmost = presentationVisible && !isClockHeld && isFrontmost
            if feedbackFacts?.foreground != foreground || feedbackFacts?.frontmost != frontmost {
                let message = #"{"version":1,"type":"viewFeedback","payload":{"haptics":1,"foreground":\#(foreground),"frontmost":\#(frontmost),"enabled":true}}"#
                var bytes = Array(message.utf8)
                _ = vhv_surface_post_message(surface, &bytes, bytes.count)
                feedbackFacts = (foreground, frontmost)
            }
            lastFrame = timestamp
            let flags = vhv_surface_frame(surface, flowTime(timestamp))
            if flags & UInt32(VHV_FRAME_ERROR) != 0 {
                let reason = Self.lastError()
                awaitingRefresh = false
                if flags & UInt32(VHV_FRAME_FATAL) != 0 {
                    fail(reason)
                    return nil
                }
                onError?("Flow frame failed: \(reason)")
                if frameFailures.frameFailed() {
                    fail("\(FrameFailures.limit) frames in a row failed: \(reason)")
                }
                return nil
            }
            let operations: [ViewOperation]
            if flags & UInt32(VHV_FRAME_HAS_OPERATIONS) != 0 {
                do {
                    operations = try readOperations(surface)
                } catch {
                    guard vhv_surface_resync(surface),
                        let snapshot = try? readOperations(surface, snapshot: true)
                    else {
                        fail("The flow view could not be restored.")
                        return nil
                    }
                    operations = snapshot
                }
            } else {
                operations = []
            }
            let count = Int(flags >> UInt32(VHV_FRAME_MESSAGE_SHIFT))
            guard (count > 0) == (flags & UInt32(VHV_FRAME_HAS_MESSAGES) != 0),
                let messages = readMessages(surface, count: count)
            else {
                fail("A flow message was lost.")
                return nil
            }
            if !operations.isEmpty, !applyOperations(operations) {
                fail("A required view operation failed.")
                return nil
            }
            // The screens end above the keyboard, which is rounded and lets what is behind it
            // through.
            if coveredBottom != continuedBelow || (coveredBottom > 0 && !operations.isEmpty) {
                tree.continueScreens(below: coveredBottom)
                continuedBelow = coveredBottom
            }
            frameFailures.frameSucceeded()
            for message in messages {
                guard !failed else { return nil }
                if onlyState {
                    if ClosedFlowMessages.isState(message) { onMessage?(message) }
                    continue
                }
                if let url = FlowBridge.imageRequestUrl(message) {
                    // The core withholds the source until acknowledged. Let it name the layer
                    // so we can size it. Only verified pixels reach the native view.
                    var bytes = Array(url.utf8)
                    _ = vhv_surface_image_loaded(surface, &bytes, bytes.count)
                    requestFrames()
                } else if message.contains("$paywall_viewed"),
                    let envelope = try? JSONSerialization.jsonObject(with: Data(message.utf8)) as? [String: Any],
                    envelope["type"] as? String == "track",
                    (envelope["payload"] as? [String: Any])?["name"] as? String == "$paywall_viewed"
                {
                    pendingView = message
                } else if closed != nil,
                    !ClosedFlowMessages.delivers(
                        message, inFront: hasVisibleScreen && canDisplay() && isFrontmost)
                {
                    Self.log.debug("A flow's link was not opened: the flow is not in front")
                } else {
                    if closed?.pressed == true, let request = ClosedFlowMessages.checkoutRequest(message) {
                        closed?.pressed = false
                        closed?.presses.vouch(request)
                    }
                    onMessage?(message)
                }
            }
            // A press vouches only for what the frame right after it asks for.
            closed?.pressed = false
            if revealPending {
                revealFocusedField()
                revealPending = keyboardMoving
            }
            return flags & UInt32(VHV_FRAME_WANTS_NEXT) != 0 || framePending || keyboardMoving
        }

        private func readOperations(_ surface: OpaquePointer, snapshot: Bool = false) throws
            -> [ViewOperation]
        {
            var length = vhv_surface_take_operations(
                surface, &operationBuffer, operationBuffer.count)
            if length > operationBuffer.count {
                operationBuffer = [UInt8](repeating: 0, count: length)
                length = vhv_surface_take_operations(
                    surface, &operationBuffer, operationBuffer.count)
            }
            guard length > 0, length <= operationBuffer.count else { throw OperationBatchError.invalid }
            return try topology.accept(Array(operationBuffer.prefix(length)), snapshot: snapshot)
        }

        private func applyOperations(_ operations: [ViewOperation]) -> Bool {
            let changes = tree.apply(operations)
            createdViews = changes.created
            guard changes.issues.isEmpty else { return false }
            if changes.reset {
                transitions.reset()
                UIAccessibility.post(notification: .screenChanged, argument: nil)
            }
            for screen in changes.deletedScreens {
                transitions.remove(screen)
            }
            for screen in changes.enteredScreens {
                transitions.enter(screen)
            }
            for screen in changes.closingScreens {
                let id = screen.id
                transitions.leave(screen) { [weak self] in
                    self?.screenEvent(id, "transitionEnd", closing: true)
                }
            }
            transitions.update(screens: tree.screens)
            updateImages()
            let screensMoved =
                changes.reset || !changes.enteredScreens.isEmpty
                || !changes.closingScreens.isEmpty || !changes.deletedScreens.isEmpty
            if screensMoved || changes.changed.contains(where: showsInWatchedArea) {
                onWatchedAreaChange?()
            }
            if let effect = changes.haptic, !failed, hasVisibleScreen, canDisplay(), isFrontmost,
                !UIAccessibility.isReduceMotionEnabled
            {
                switch effect {
                case .tick: UISelectionFeedbackGenerator().selectionChanged()
                case .light: UIImpactFeedbackGenerator(style: .light).impactOccurred()
                case .medium: UIImpactFeedbackGenerator(style: .medium).impactOccurred()
                case .success: UINotificationFeedbackGenerator().notificationOccurred(.success)
                case .warning: UINotificationFeedbackGenerator().notificationOccurred(.warning)
                case .error: UINotificationFeedbackGenerator().notificationOccurred(.error)
                }
            }
            return true
        }

        // A sheet may cover the flow without changing the window or scene.
        private var isFrontmost: Bool {
            guard window?.isKeyWindow == true else { return false }
            var responder = next
            while let current = responder {
                if let controller = current as? UIViewController {
                    return controller.presentedViewController == nil && !controller.isBeingDismissed
                }
                responder = current.next
            }
            return false
        }

        /// Whether `view` shows anything in ``watchedArea``.
        private func showsInWatchedArea(_ view: UIView) -> Bool {
            guard let watchedArea, view.window === window, !view.isHidden else {
                return false
            }
            return view.convert(view.bounds, to: self).intersects(watchedArea)
        }

        // MARK: - Text fields and the keyboard

        /// Tells the flow how much of its bottom the keyboard covers, so its content ends above
        /// the keyboard, and keeps the focused field clear of it.
        private func keyboardInsetChanged() {
            guard let surface, let keyboardInset else {
                return
            }
            setCoveredBottom(keyboardInset.current, of: surface)
            revealPending = true
            requestFrames()
        }

        private func setCoveredBottom(_ height: CGFloat, of surface: OpaquePointer) {
            coveredBottom = height
            vhv_surface_set_keyboard_inset(surface, Float(height))
        }

        private func tappedOutsideTextFields() {
            guard let surface, focusedField?.field.isFirstResponder == true else {
                return
            }
            vhv_surface_text_tap_outside(surface)
            requestFrames()
        }

        /// Scrolls the focused field into view within its nearest scroll view, above the
        /// keyboard. The flow already ends its content at the keyboard's top, so this only
        /// moves a scroll view's offset; nothing else avoids the keyboard.
        private func revealFocusedField() {
            guard let field = focusedField, field.window != nil else {
                return
            }
            var ancestor = field.superview
            while let current = ancestor, (current as? ScrollNodeView)?.scrolls != true {
                ancestor = current.superview
            }
            guard let scrollNode = ancestor as? ScrollNodeView,
                scrollNode.props["scrollDirection"]?.string != "horizontal"
            else {
                return
            }
            let scroll = scrollNode.scrollView
            let visible = scroll.convert(scroll.bounds, to: self)
            let keyboardTop = bounds.height - (keyboardInset?.current ?? 0)
            let bottom = min(visible.maxY, keyboardTop)
            let frame = field.convert(field.bounds, to: self)
            var delta: CGFloat = 0
            if frame.maxY > bottom {
                // Its bottom above the keyboard, unless that pushes its top out of view.
                delta = min(frame.maxY - bottom, frame.minY - visible.minY)
            } else if frame.minY < visible.minY {
                delta = frame.minY - visible.minY
            }
            guard delta != 0 else {
                return
            }
            let maxOffset = max(
                -scroll.adjustedContentInset.top,
                scroll.contentSize.height + scroll.adjustedContentInset.bottom - scroll.bounds.height)
            scroll.contentOffset.y = min(
                max(scroll.contentOffset.y + delta, -scroll.adjustedContentInset.top), maxOffset)
        }

        // MARK: - Accessibility

        /// The escape gesture goes back, as Android's back does: from a screen pushed inside the
        /// flow to the one before, and from its first screen it asks the flow to close, which a
        /// close attempt the design sets may answer first. While a purchase or restore waits for
        /// the store, the flow does neither.
        override public func accessibilityPerformEscape() -> Bool {
            guard surface != nil else {
                return false
            }
            postMessage(#"{"version":1,"type":"back","payload":{}}"#)
            return true
        }

        private func screenEvent(_ id: Int32, _ event: String, closing: Bool) {
            guard let surface else {
                return
            }
            var bytes = Array(event.utf8)
            _ = vhv_surface_screen_event(surface, id, &bytes, bytes.count, closing)
            requestFrames()
        }

        private func readMessages(_ surface: OpaquePointer, count: Int) -> [String]? {
            var messages: [String] = []
            for _ in 0..<count {
                var length = vhv_surface_take_message(surface, &messageBuffer, messageBuffer.count)
                if length > messageBuffer.count {
                    messageBuffer = [UInt8](repeating: 0, count: length)
                    length = vhv_surface_take_message(surface, &messageBuffer, messageBuffer.count)
                }
                guard length > 0, length <= messageBuffer.count,
                    let message = String(bytes: messageBuffer.prefix(length), encoding: .utf8)
                else { return nil }
                messages.append(message)
            }
            return messages
        }

        // MARK: - Images

        func installImages(_ manifest: FlowPackageImages) {
            listedImages = Set(manifest.urls)
            for request in imageRequests.values { request.cancel() }
            wantedImages.removeAll()
            refusedImages.removeAll()
            for url in Array(images.keys) where !listedImages.contains(url)
                || (manifest.sha256[url] != nil && manifest.sha256[url] != imageSha256[url])
            {
                evictImage(url)
            }
            imageSha256 = manifest.sha256
        }

        private func evictImage(_ url: String) {
            images[url] = nil
            imageBudget.evict(url)
            // UIImageView retains the pixels independently of the cache.
            for node in tree.nodes.values { node.imageLoaded(url) }
        }

        private func trimImages() {
            wantedImages.removeAll()
            for request in imageRequests.values { request.cancel() }
            for url in Array(images.keys) { evictImage(url) }
            for node in tree.nodes.values { node.clearBlur() }
        }

        /// Resolve one demand per URL at the largest visible use, including canvas draws.
        func updateImages() {
            guard !failed else { return }
            var wanted: [String: Int] = [:]
            for node in tree.nodes.values {
                let urls: [String]
                if let canvas = node as? ExternalNodeView {
                    urls = canvas.images
                } else if node is ImageNodeView, let url = node.props["source"]?.string {
                    urls = [url]
                } else {
                    continue
                }
                guard node.visible(in: self) else { continue }
                let rect = node.convert(node.bounds, to: self)
                let pixels = max(rect.width, rect.height) * max(1, displayScale)
                guard pixels.isFinite, pixels > 0 else { continue }
                let side = Int(min(4096, pixels.rounded(.up)))
                for url in urls where listedImages.contains(url) {
                    wanted[url] = max(wanted[url] ?? 0, side)
                }
            }
            wantedImages = wanted
            for (url, task) in imageRequests where wanted[url] == nil { task.cancel() }
            for url in Array(images.keys) where wanted[url] == nil { evictImage(url) }
            startImages()
        }

        private func startImages() {
            for (url, side) in wantedImages where !refusedImages.contains(url) {
                guard let target = imageBudget.begin(url, displaySide: side) else { continue }
                let session = imageSession
                let store = imageStore
                let pin = imageSha256[url]
                imageRequests[url] = Task { [weak self] in
                    let result: Result<UIImage?, any Error>
                    do {
                        let data = try await FlowImageLoader.load(url, sha256: pin, using: session, store: store)
                        try Task.checkCancellation()
                        let image = await Self.decode(data, side: target)
                        if image == nil, !Task.isCancelled { await store?.remove(at: url) }
                        result = .success(image)
                    } catch {
                        result = .failure(error)
                    }
                    guard let self else { return }
                    self.imageRequests[url] = nil
                    defer { self.startImages() }
                    guard !Task.isCancelled else {
                        self.imageBudget.finish(url, decodedBytes: 0)
                        return
                    }
                    if case .success(let image?) = result, let cg = image.cgImage,
                        self.imageBudget.finish(url, decodedBytes: cg.bytesPerRow * cg.height)
                    {
                        self.images[url] = image
                        self.showLoadedImage(url)
                    } else {
                        self.imageBudget.finish(url, decodedBytes: 0)
                        self.refusedImages.insert(url)
                        let name = url.hasPrefix("data:") ? "inline image" : url
                        if case .failure(let error) = result {
                            self.onError?("Could not load flow image \(name): \(error.localizedDescription)")
                            if error is FlowImageMismatch, pin != nil { self.onImageMismatch?(url) }
                        } else {
                            self.onError?("Could not decode flow image \(name)")
                        }
                    }
                }
            }
        }

        private nonisolated static func decode(_ data: Data, side: Int) async -> UIImage? {
            guard !Task.isCancelled, FlowImageStore.isImage(data) else { return nil }
            return autoreleasepool {
                FlowImageDecoding.image(from: data, displaySide: side).map { UIImage(cgImage: $0) }
            }
        }

        func scrolled(_ node: NodeView) {
            updateImages()
            tree.renderBlurs()
            if showsInWatchedArea(node) {
                onWatchedAreaChange?()
            }
        }

        func showLoadedImage(_ url: String) {
            if closed != nil, let surface {
                var bytes = Array(url.utf8)
                _ = vhv_surface_image_loaded(surface, &bytes, bytes.count)
            }
            tree.imageLoaded(url)
            // It may be a screen's background, which goes on behind the keyboard.
            tree.continueScreens(below: continuedBelow)
            onWatchedAreaChange?()
            requestFrames()
        }

        /// The tree the operations built.
        var viewTree: ViewTree {
            return tree
        }

        // MARK: - Errors

        private func requireSurface() throws -> OpaquePointer {
            guard let surface else {
                throw FlowViewError(
                    message: "The views core could not be created: \(Self.lastError())")
            }
            return surface
        }

        nonisolated static func lastError() -> String {
            var buffer = [UInt8](repeating: 0, count: 512)
            var length = vhv_last_error(&buffer, buffer.count)
            if length > buffer.count {
                buffer = [UInt8](repeating: 0, count: length)
                length = vhv_last_error(&buffer, buffer.count)
            }
            guard length > 0 else {
                return "unknown error"
            }
            return String(decoding: buffer[0..<min(length, buffer.count)], as: UTF8.self)
        }
    }

    extension FlowView: NodeHost {
        var supportsAdjustments: Bool { closed != nil }

        var displayScale: CGFloat {
            return window?.screen.scale ?? traitCollection.displayScale
        }

        func image(for url: String) -> UIImage? { images[url] }

        func press(_ handler: UInt32) {
            guard let surface else {
                return
            }
            closed?.pressed = true
            vhv_surface_press(surface, handler)
            requestFrames()
        }

        func sampleTime(_ seconds: TimeInterval) {
            guard let surface else { return }
            vhv_surface_sample_time(surface, flowTime(seconds))
        }

        func pointer(_ handler: UInt32, pointer: Int64, phase: UInt8, at location: CGPoint) {
            guard let surface else {
                return
            }
            _ = vhv_surface_pointer(
                surface, handler, pointer, phase, Float(location.x), Float(location.y))
            requestFrames()
        }

        func dragAround(_ node: Int32) -> DragAround? {
            guard let surface else { return nil }
            return DragAround(packed: vhv_surface_drag_around(surface, node))
        }

        func contactAxes(_ node: Int32) -> ContactAxes {
            guard let surface else { return [] }
            return ContactAxes(rawValue: vhv_surface_contact_axes(surface, node))
        }

        func handOver(_ handler: UInt32, pointer: Int64, origin: CGPoint, at location: CGPoint) -> Bool {
            guard let surface else { return false }
            defer { requestFrames() }
            return vhv_surface_hand_over(
                surface, handler, pointer, Float(origin.x), Float(origin.y), Float(location.x),
                Float(location.y))
        }

        func contactClaim(_ pointer: Int64) -> ContactClaim {
            guard let surface else { return .ended }
            return ContactClaim(rawValue: vhv_surface_closed_contact(surface, pointer)) ?? .ended
        }

        func arrow(_ node: Int32, key: String) -> Bool {
            guard let surface, closed != nil else { return false }
            let bytes = Array(key.utf8)
            let target = vhv_surface_arrow(surface, node, bytes, bytes.count)
            guard target != 0 else { return false }
            if target != node, let view = tree.node(target), let system = UIFocusSystem.focusSystem(for: self) {
                system.requestFocusUpdate(to: view)
                system.updateFocusIfNeeded()
            }
            requestFrames()
            return true
        }

        func accessibilityAction(_ handler: UInt32, name: String) -> Bool {
            guard let surface else {
                return false
            }
            var bytes = Array(name.utf8)
            let taken = vhv_surface_accessibility_action(surface, handler, &bytes, bytes.count)
            requestFrames()
            return taken
        }

        func nativeComponent(renderer: String) -> VoidhashNativeComponentRegistration? {
            if let component = components[renderer] {
                return component
            }
            // Its props stay out of the report: they may hold the end user's data.
            if missingRenderers.insert(renderer).inserted {
                onError?(
                    "No native component registered with this view provides renderer "
                        + "\"\(renderer)\"; it shows nothing")
            }
            return nil
        }

        func componentEvent(_ id: Int32, name: String, payload: String) {
            guard let surface else {
                return
            }
            var nameBytes = Array(name.utf8)
            var payloadBytes = Array(payload.utf8)
            let result = vhv_surface_deliver_component_event(
                surface, id, &nameBytes, nameBytes.count, &payloadBytes, payloadBytes.count)
            // An ignored event (the flow ended, or the component stopped running) is dropped.
            // The payload stays out of the report: it may hold the end user's data.
            if Int(result) == Int(VHV_COMPONENT_EVENT_FAILED) {
                onError?(
                    "The flow could not take the event \"\(name)\" of a native component: "
                        + Self.lastError())
            }
            requestFrames()
        }

        func writeComponentProp(_ id: Int32, name: String, json: String) {
            guard let surface else {
                return
            }
            var nameBytes = Array(name.utf8)
            var jsonBytes = Array(json.utf8)
            let result = vhv_surface_write_component_prop(
                surface, id, &nameBytes, nameBytes.count, &jsonBytes, jsonBytes.count)
            // An ignored write (a prop it may not write, the value already held, the flow
            // ended) changes nothing. The value stays out of the report: it may hold the end
            // user's data.
            if Int(result) == Int(VHV_COMPONENT_PROP_FAILED) {
                onError?(
                    "The flow could not take the write of prop \"\(name)\" of a native "
                        + "component: " + Self.lastError())
            }
            requestFrames()
        }

        func componentSize(_ id: Int32, _ size: CGSize) {
            guard let surface else {
                return
            }
            guard vhv_surface_set_component_size(surface, id, Float(size.width), Float(size.height))
            else {
                onError?("The size of a native component was refused: \(Self.lastError())")
                return
            }
            requestFrames()
        }

        func nextPointerId() -> Int64 {
            lastPointerId += 1
            return lastPointerId
        }

        func textFocused(_ field: TextInputNodeView) {
            focusedField = field
            revealPending = true
            guard let surface else {
                return
            }
            _ = vhv_surface_text_focused(surface, field.id)
            requestFrames()
        }

        func textBlurred(_ field: TextInputNodeView) {
            if focusedField === field {
                focusedField = nil
            }
            guard let surface else {
                return
            }
            // False when the surface already moved the keyboard on; nothing to do then.
            _ = vhv_surface_text_blurred(surface, field.id)
            requestFrames()
        }

        func textChanged(
            _ field: TextInputNodeView, _ state: TextFieldState, edit: TextEdit?, byUser: Bool
        ) -> UInt64? {
            guard let surface else {
                return nil
            }
            var bytes = Array(state.text.utf8)
            let base = UInt32(clamping: state.selectionBase)
            let extent = UInt32(clamping: state.selectionExtent)
            let revision: UInt64
            if let edit {
                revision = vhv_surface_text_edited(
                    surface, field.id, &bytes, bytes.count, base, extent,
                    UInt32(clamping: edit.replaced.lowerBound),
                    UInt32(clamping: edit.replaced.upperBound),
                    UInt32(clamping: edit.insertedLength), state.composing, byUser)
            } else {
                revision = vhv_surface_text_changed(
                    surface, field.id, &bytes, bytes.count, base, extent, state.composing, byUser)
            }
            requestFrames()
            return revision == UInt64.max ? nil : revision
        }

        func textAction(_ field: TextInputNodeView, _ action: String) {
            guard let surface else {
                return
            }
            var bytes = Array(action.utf8)
            _ = vhv_surface_text_action(surface, field.id, &bytes, bytes.count)
            requestFrames()
        }
    }

    /// A failure reported by the flow's views core.
    public struct FlowViewError: Error, Sendable, Equatable,
        CustomStringConvertible
    {
        /// The core's reason.
        public let message: String

        public var description: String {
            return "FLOW_RENDER_FAILED: \(message)"
        }
    }

    /// Breaks the retain cycle between a display link, which retains its target, and the view.
    private final class ViewsDisplayLinkTarget: NSObject {
        private weak var view: FlowView?

        init(view: FlowView) {
            self.view = view
        }

        @MainActor @objc func tick(_ link: CADisplayLink) {
            guard let view else {
                link.invalidate()
                return
            }
            view.displayLinkFired(timestamp: link.timestamp)
        }
    }

    /// Measures closed flow text with the fonts the view draws with, at the regular weight.
    func closedShape(
        _ context: UnsafeMutableRawPointer?, _ text: UnsafePointer<UInt8>?, _ length: Int,
        _ size: Float, _ metrics: UnsafeMutablePointer<Double>?
    ) -> Bool {
        return closedWeightedShape(context, text, length, size, 400, metrics)
    }

    /// Measures closed flow text at `weight`: width, ascent and descent.
    func closedWeightedShape(
        _ context: UnsafeMutableRawPointer?, _ text: UnsafePointer<UInt8>?, _ length: Int,
        _ size: Float, _ weight: UInt16, _ metrics: UnsafeMutablePointer<Double>?
    ) -> Bool {
        guard let context, let metrics, length == 0 || text != nil else { return false }
        let system = Unmanaged<TextSystem>.fromOpaque(context).takeUnretainedValue()
        guard
            let (width, ascent, descent) = DrawList.textMetrics(
                utf8(text, length), size: CGFloat(size), weight: Int(weight), fonts: system.fonts)
        else { return false }
        metrics[0] = width
        metrics[1] = ascent
        metrics[2] = descent
        return true
    }

    /// UTF-8 bytes the core passed, valid during the call.
    private func utf8(_ bytes: UnsafePointer<UInt8>?, _ length: Int) -> String {
        guard let bytes, length > 0 else {
            return ""
        }
        return String(decoding: UnsafeBufferPointer(start: bytes, count: length), as: UTF8.self)
    }

    extension TextStyle {
        /// The style of a measure request.
        init(request: VhvTextRequest) {
            self.init()
            family = utf8(request.font_family, request.font_family_length)
            size = request.font_size
            weight = request.font_weight
            italic = request.italic != 0
            lineHeight = request.line_height
            letterSpacing = request.letter_spacing
            alignment = Alignment(rawValue: request.text_align) ?? .left
            maxLines = request.max_lines
            if let runs = request.runs, request.run_count > 0 {
                self.runs = UnsafeBufferPointer(start: runs, count: request.run_count).map { run in
                    TextRun(
                        start: Int(run.start), end: Int(run.end),
                        weight: run.font_weight == 0 ? nil : run.font_weight,
                        italic: run.italic == 0 ? nil : run.italic == 2,
                        color: run.has_color == 1 ? run.color : nil,
                        underline: UInt32(run.lines) & UInt32(VHV_TEXT_LINE_UNDERLINE) != 0,
                        lineThrough: UInt32(run.lines) & UInt32(VHV_TEXT_LINE_THROUGH) != 0)
                }
            }
        }
    }
#endif
