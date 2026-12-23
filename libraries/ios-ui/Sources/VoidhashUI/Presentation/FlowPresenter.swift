import Foundation
@_spi(VoidhashFlows) import Voidhash
import VoidhashCore

#if os(iOS)
    import UIKit

    /// A view that shows one flow package and speaks the flow bridge: what every way of
    /// drawing a flow offers the full-screen presenter.
    @MainActor
    package protocol FlowViewHost: UIView {
        /// Receives every envelope the flow emits, as JSON.
        var onMessage: ((String) -> Void)? { get set }
        /// Receives renderer failures that do not stop the flow.
        var onError: ((String) -> Void)? { get set }
        /// Receives the reason, once, when the flow can no longer be shown.
        var onFailure: ((String) -> Void)? { get set }
        /// Receives the URL of an image the package pins that arrived as other bytes.
        var onImageMismatch: ((String) -> Void)? { get set }
        /// Called when what the view shows in ``watchedArea`` may have changed.
        var onWatchedAreaChange: (() -> Void)? { get set }
        /// The area, in the view's coordinates, whose changes ``onWatchedAreaChange`` reports.
        var watchedArea: CGRect? { get set }
        /// Shows the first frame now, laid out at `size` within `safeArea`, before the view is in
        /// the window it is about to fill.
        func drawFirstFrame(size: CGSize, safeArea: UIEdgeInsets)
        /// Validates `package` and shows it.
        func load(package: Data) throws
        /// Shows `package` with `runtimeModule`, which ``prepareRuntimeModule(_:)`` got ready,
        /// or, for `nil`, as ``load(package:)`` does.
        func load(package: Data, runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule?)
            throws
        /// Shows `package` for `presentation`, the SDK's verified presentation of it; by
        /// default as ``load(package:runtimeModule:)`` does.
        func load(
            package: Data, runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule?,
            presentation: FlowDisplay
        ) throws
        /// Delivers a host → flow bridge envelope.
        func postMessage(_ message: String)
        /// Has the flow report, through ``onMessage``, the answers it did not report yet, before
        /// it leaves the screen without having ended itself.
        func reportAnswers()
        /// The direction the flow lays its screens out in, once it shows one; `nil` when it
        /// declares none, and the app's direction applies.
        var flowLayoutDirection: UIUserInterfaceLayoutDirection? { get }
        /// The runtime module the release `flowPackage` describes is shown with, or `nil` when
        /// none has to be prepared; the release is then shown only if the view reads its
        /// package's format.
        nonisolated static func runtimeModule(
            for flowPackage: SdkResolvedFlow.FlowPackage
        ) -> SdkResolvedFlow.FlowPackage.RuntimeModule?
        /// Gets `runtimeModule` ready to show a release with, before the release is presented.
        ///
        /// - Throws: When no module that runs the release is available.
        nonisolated static func prepareRuntimeModule(
            _ runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule
        ) async throws
    }

    extension FlowViewHost {
        package func reportAnswers() {}

        /// Shows every package as ``load(package:)`` does.
        package func load(
            package: Data, runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule?
        ) throws {
            try load(package: package)
        }

        package func load(
            package: Data, runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule?,
            presentation: FlowDisplay
        ) throws {
            try load(package: package, runtimeModule: runtimeModule)
        }

        package nonisolated static func runtimeModule(
            for flowPackage: SdkResolvedFlow.FlowPackage
        ) -> SdkResolvedFlow.FlowPackage.RuntimeModule? {
            return nil
        }

        package nonisolated static func prepareRuntimeModule(
            _ runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule
        ) async throws {}

        package var flowLayoutDirection: UIUserInterfaceLayoutDirection? {
            return nil
        }
    }

    /// Presents flow packages full screen, one at a time, in a `View`. The SDK's flow
    /// coordinator handles every message; this only relays them.
    ///
    /// While presentations wait for their flow, it shows its ``FlowLoading`` state once they have
    /// waited ``FlowLoading/delay``, in the controller the flow then takes over: the flow replaces
    /// the loading state without a second transition.
    ///
    /// UIKit silently drops a transition that overlaps another one or starts from a controller
    /// that cannot present, and calls no completion handler for it. So no transition is taken
    /// for granted here: `show` answers whether the flow really got on screen, `dismiss` returns
    /// once it really left, and neither waits forever for a handler UIKit may never call.
    package final class FlowPresenter<View: FlowViewHost>: FlowPresenting,
        @unchecked Sendable
    {
        // Sendable by hand: the SDK calls the presenter from any task, and every member it
        // reads off the main actor is immutable; `presented` is only touched on the main actor.

        /// How long a transition is waited for before its outcome is read off the controllers
        /// instead. Several times what an animated transition takes.
        private static var transitionTimeout: TimeInterval { 2 }

        private let context: FlowRendererContext
        private let packageAbiVersions: ClosedRange<Int>
        private let makeView: @MainActor @Sendable (FlowImageStore?) -> View
        private let loading: FlowLoading
        private let loadingDelay: TimeInterval
        /// Main-thread state. Weak, because UIKit owns a presented controller and releases it
        /// when it left the screen, whoever dismissed it.
        private weak var presented: FlowViewController<View>?
        private var dismissal: Task<Void, Never>?
        /// Main-thread state: the presentations waiting for their flow, with what cancels each.
        private var waiting: [Int: FlowLoadingCancelledHandler] = [:]
        /// Main-thread state: shows the loading state once the presentations have waited for it.
        private var loadingDue: Task<Void, Never>?
        /// Main-thread state: presentations whose loading ended before it began on the main
        /// thread, which then does not begin.
        private var endedEarly: Set<Int> = []
        /// Main-thread state: flows on their way to the screen. No loading state is presented
        /// meanwhile: it would take the transition the flow is about to start.
        private var arriving = 0
        /// A flow on its way to the screen, from before the SDK is asked for its configuration.
        @MainActor
        private final class ArrivingFlow {
            let locationSlug: String
            /// Its view, once that is loaded and has its configuration.
            private var view: View?
            /// What the SDK sent before then, in order.
            private var kept: [String] = []

            init(locationSlug: String) {
                self.locationSlug = locationSlug
            }

            func postMessage(_ message: String) {
                if let view {
                    view.postMessage(message)
                } else {
                    kept.append(message)
                }
            }

            /// Hands `view` its configuration, then what was kept, then every later message.
            /// Without a configuration what was kept is dropped: the flow is configured once it
            /// sends `ready`, with everything as it is by then, and can use nothing before that.
            func arrive(in view: View, configuration: String?) {
                if let configuration {
                    view.postMessage(configuration)
                    kept.forEach(view.postMessage)
                }
                kept = []
                self.view = view
            }
        }

        /// Main-thread state: the flow on its way to the screen. What the SDK sends its location
        /// meanwhile, such as prices or an input the app changed, is for this flow and not for one
        /// still on screen: the SDK sends nothing to a flow that ended.
        private var arrivingFlow: ArrivingFlow?
        /// Main-thread state: the location whose flow shows the close control, as the SDK last
        /// said; it applies to that flow from its first frame.
        private var fallbackCloseLocation: String?
        /// How long a loading state that appeared stays at least, so it never flashes.
        private static var minimumLoadingTime: TimeInterval { 0.3 }

        /// - Parameters:
        ///   - packageAbiVersions: The flow package versions `View` reads.
        ///   - loading: What is shown while a presentation waits for its flow.
        ///   - loadingDelay: How long a presentation waits before that shows.
        ///   - makeView: Creates the view a flow is shown in, with the SDK's image store.
        package init(
            context: FlowRendererContext, packageAbiVersions: ClosedRange<Int>,
            loading: FlowLoading = .none, loadingDelay: TimeInterval = FlowLoading.delay,
            makeView: @escaping @MainActor @Sendable (FlowImageStore?) -> View
        ) {
            self.context = context
            self.packageAbiVersions = packageAbiVersions
            self.loading = loading
            self.loadingDelay = loadingDelay
            self.makeView = makeView
        }

        package func supportsFlowPackage(abiVersion: Int) -> Bool {
            return packageAbiVersions.contains(abiVersion)
        }

        /// A release shown with a runtime module is shown whatever its package's format: the
        /// module reads its package, not this SDK.
        package func supportsFlowPackage(_ flowPackage: SdkResolvedFlow.FlowPackage) -> Bool {
            if View.runtimeModule(for: flowPackage) != nil {
                return true
            }
            return supportsFlowPackage(abiVersion: flowPackage.abiVersion)
        }

        package func show(
            locationSlug: String,
            package: Data,
            onBridgeEvent: FlowMessageHandler?,
            onDismiss: FlowDismissedHandler?,
            onFailure: FlowFailedHandler?
        ) async throws -> Bool {
            return try await present(
                locationSlug: locationSlug, package: package, runtimeModule: nil,
                onBridgeEvent: onBridgeEvent, onDismiss: onDismiss, onFailure: onFailure)
        }

        package func show(
            locationSlug: String,
            package: Data,
            flowPackage: SdkResolvedFlow.FlowPackage,
            onBridgeEvent: FlowMessageHandler?,
            onDismiss: FlowDismissedHandler?,
            onFailure: FlowFailedHandler?
        ) async throws -> Bool {
            let runtimeModule = View.runtimeModule(for: flowPackage)
            if let runtimeModule {
                do {
                    try await View.prepareRuntimeModule(runtimeModule)
                } catch {
                    context.warn(
                        "The flow runtime for \"\(locationSlug)\" is not available: \(error)")
                    return false
                }
            }
            return try await present(
                locationSlug: locationSlug, package: package, runtimeModule: runtimeModule,
                onBridgeEvent: onBridgeEvent, onDismiss: onDismiss, onFailure: onFailure)
        }

        package func dismiss() async throws {
            await dismissPresented()
        }

        package func postMessage(locationSlug: String, data: String) {
            Task { @MainActor in
                if let arrivingFlow = self.arrivingFlow, arrivingFlow.locationSlug == locationSlug {
                    arrivingFlow.postMessage(data)
                    return
                }
                guard let presented = self.presented, presented.locationSlug == locationSlug
                else {
                    return
                }
                presented.flowView?.postMessage(data)
            }
        }

        // MARK: - Close control

        package func showFallbackClose(_ shows: Bool, locationSlug: String) async {
            await showFallbackCloseOnMain(shows, locationSlug: locationSlug)
        }

        @MainActor
        private func showFallbackCloseOnMain(_ shows: Bool, locationSlug: String) {
            if shows {
                fallbackCloseLocation = locationSlug
            } else if fallbackCloseLocation == locationSlug {
                fallbackCloseLocation = nil
            }
            guard let presented, !presented.isLoading, presented.locationSlug == locationSlug
            else {
                return
            }
            presented.showFallbackClose(shows, animated: true)
        }

        // MARK: - Loading

        package func beginLoading(
            presentation: Int, locationSlug: String,
            onCancel: @escaping FlowLoadingCancelledHandler
        ) {
            guard loading.shows else {
                return
            }
            Task { @MainActor in
                guard self.endedEarly.remove(presentation) == nil else {
                    return
                }
                self.waiting[presentation] = onCancel
                self.scheduleLoading()
            }
        }

        package func endLoading(presentation: Int) async {
            guard loading.shows else {
                return
            }
            await endLoadingOnMain(presentation)
        }

        @MainActor
        private func endLoadingOnMain(_ presentation: Int) async {
            if waiting.removeValue(forKey: presentation) == nil {
                endedEarly.insert(presentation)
            }
            guard waiting.isEmpty else {
                return
            }
            loadingDue?.cancel()
            loadingDue = nil
            if presented?.isLoading == true {
                await dismissPresented()
            }
        }

        /// Shows the loading state once the waiting presentations have waited for it, unless a
        /// flow is on screen by then.
        @MainActor
        private func scheduleLoading() {
            guard loadingDue == nil, presented == nil else {
                return
            }
            let delay = loadingDelay
            loadingDue = Task { @MainActor [weak self] in
                try? await Task.sleep(nanoseconds: UInt64(delay * 1_000_000_000))
                guard !Task.isCancelled, let self else {
                    return
                }
                self.loadingDue = nil
                await self.presentLoading()
            }
        }

        @MainActor
        private func presentLoading() async {
            // Not over a flow, nor from a controller UIKit would not present from: the
            // presentation still shows its flow when it is ready.
            guard !waiting.isEmpty, presented == nil, arriving == 0,
                let presenting = context.presentingViewController(),
                presenting.viewIfLoaded?.window != nil, presenting.presentedViewController == nil,
                presenting.transitionCoordinator == nil,
                let loadingView = loading.makeView(cancel: { [weak self] in
                    self?.endUserLeftLoading()
                })
            else {
                return
            }
            let controller = FlowViewController<View>(
                loadingView: loadingView,
                onEscape: { [weak self] in self?.endUserLeftLoading() })
            await Self.transition { completion in
                presenting.present(controller, animated: true, completion: completion)
                guard controller.presentingViewController != nil else {
                    return false
                }
                self.presented = controller
                controller.loadingShownAt = CACurrentMediaTime()
                // Taken off the screen by the app or the system: the presentations go on
                // waiting, and their flow is presented anew when it is ready.
                controller.onLeftScreen = { [weak self, weak controller] in
                    Task { @MainActor in
                        if let self, let controller, self.presented === controller {
                            self.presented = nil
                        }
                    }
                }
                return true
            }
            if presented === controller, controller.isLoading {
                let focus =
                    (loadingView as? StandardFlowLoadingView)?.firstAccessibilityElement
                    ?? loadingView
                UIAccessibility.post(notification: .screenChanged, argument: focus)
            }
        }

        /// Shows `flowView` in place of the loading state on screen, once that has been up long
        /// enough to be read; `false`, with nothing changed, when there is none to take over or it
        /// is on its way off the screen.
        @MainActor
        private func takeOverLoading(
            flowView: View, locationSlug: String, onDismiss: FlowDismissedHandler?
        ) async -> Bool {
            func loadingOnScreen() -> FlowViewController<View>? {
                guard let controller = presented, controller.isLoading, !controller.isLeaving else {
                    return nil
                }
                return controller
            }
            guard let controller = loadingOnScreen() else {
                return false
            }
            if let shownAt = controller.loadingShownAt {
                let remaining = Self.minimumLoadingTime - (CACurrentMediaTime() - shownAt)
                if remaining > 0 {
                    try? await Task.sleep(nanoseconds: UInt64(remaining * 1_000_000_000))
                }
            }
            // Closed meanwhile: the presentation was cancelled, and the controller is leaving.
            guard !Task.isCancelled, FlowDisplay.current.allowed(), loadingOnScreen() === controller else {
                return false
            }
            controller.onLeftScreen = onDismiss
            controller.show(flowView: flowView, locationSlug: locationSlug)
            if loading.shows { controller.keepLoadingClose(delay: loadingDelay) }
            // At once: the loading state showed its own close in the same place.
            controller.showFallbackClose(fallbackCloseLocation == locationSlug, animated: false)
            return true
        }

        /// The end user left the loading state: every presentation behind it is cancelled, and
        /// each one's end takes the loading state down.
        @MainActor
        private func endUserLeftLoading() {
            for cancel in waiting.values {
                cancel()
            }
        }

        @MainActor
        private func present(
            locationSlug: String,
            package: Data,
            runtimeModule: SdkResolvedFlow.FlowPackage.RuntimeModule?,
            onBridgeEvent: FlowMessageHandler?,
            onDismiss: FlowDismissedHandler?,
            onFailure: FlowFailedHandler?
        ) async throws -> Bool {
            // Before the configuration is asked for: what changes from then on is sent apart, and
            // can get here first.
            let arrival = ArrivingFlow(locationSlug: locationSlug)
            arrivingFlow = arrival
            defer {
                if arrivingFlow === arrival { arrivingFlow = nil }
            }
            // Read before anything is shown, so the first frame has the flow's language, inputs,
            // saved answers and prices; the loading state stays, or still appears, meanwhile.
            let configuration = await FlowDisplay.current.configuration()
            guard !Task.isCancelled, FlowDisplay.current.allowed() else { return false }
            // A loading state due now would take the transition this flow is about to start.
            arriving += 1
            defer { arriving -= 1 }
            loadingDue?.cancel()
            loadingDue = nil
            let flowView = makeView(context.imageStore)
            let warn = context.warn
            flowView.onMessage = { message in onBridgeEvent?(message) }
            flowView.onError = { message in warn("[\(locationSlug)] \(message)") }
            (flowView as? FlowView)?.presentationVisible = false
            (flowView as? FlowView)?.canDisplay = FlowDisplay.current.allowed
            flowView.onFailure = { [weak self, weak flowView] message in
                guard let self, let flowView, flowView.onFailure != nil else { return }
                flowView.onFailure = nil
                flowView.onMessage = nil
                // The runtime cannot answer a close request, even during checkout.
                // UIKit links a newly presented controller after its first layout.
                Task { @MainActor in
                    guard let controller = self.presented, controller.flowView === flowView,
                        !controller.isLeaving
                    else { return }
                    controller.onLeftScreen = nil
                    onFailure?(message)
                    await self.dismissPresented()
                }
            }
            flowView.onImageMismatch = context.onImageMismatch.map { report in { url in report(url) } }
            do {
                try flowView.load(
                    package: package, runtimeModule: runtimeModule, presentation: FlowDisplay.current)
            } catch {
                FlowDisplay.current.quarantine()
                warn("The flow for \"\(locationSlug)\" could not be shown: \(error)")
                return false
            }
            arrival.arrive(in: flowView, configuration: configuration)

            if await takeOverLoading(
                flowView: flowView, locationSlug: locationSlug, onDismiss: onDismiss)
            {
                return true
            }

            guard !Task.isCancelled, FlowDisplay.current.allowed() else { return false }
            // The SDK dismisses a flow before it shows the next, so normally nothing is here.
            await dismissPresented()

            let controller = FlowViewController(locationSlug: locationSlug, flowView: flowView)
            context.installPreviewControls?(controller) { [weak flowView] held in
                (flowView as? FlowView)?.isClockHeld = held
            }
            controller.showFallbackClose(fallbackCloseLocation == locationSlug, animated: false)

            guard let candidate = context.presentingViewController() else {
                throw VoidhashStoreError.presenterNotAvailable
            }
            // A transition the controller is part of has to end first, such as the dismissal
            // of a screen the app closed just before. What is on top can differ afterwards.
            await Self.settle(candidate.presentedViewController ?? candidate)
            // A loading state presented meanwhile is taken over rather than presented over.
            if await takeOverLoading(
                flowView: flowView, locationSlug: locationSlug, onDismiss: onDismiss)
            {
                return true
            }
            guard !Task.isCancelled, FlowDisplay.current.allowed() else { return false }
            guard let presenting = context.presentingViewController() else {
                throw VoidhashStoreError.presenterNotAvailable
            }
            // UIKit presents only from a controller that is on screen and presents nothing.
            guard presenting.viewIfLoaded?.window != nil,
                presenting.presentedViewController == nil
            else {
                warn(
                    "The flow for \"\(locationSlug)\" could not be presented from \(type(of: presenting)): it is not on screen, or is presenting another view controller"
                )
                return false
            }

            let presented = await Self.transition { completion in
                guard !Task.isCancelled, FlowDisplay.current.allowed() else { return false }
                if self.loading.shows { controller.keepLoadingClose(delay: self.loadingDelay) }
                presenting.present(controller, animated: true, completion: completion)
                // UIKit links the two controllers before `present` returns, unless it dropped
                // the presentation.
                guard controller.presentingViewController != nil else {
                    return false
                }
                self.presented = controller
                controller.onLeftScreen = onDismiss
                return true
            }
            if !presented {
                warn(
                    "The flow for \"\(locationSlug)\" could not be presented from \(type(of: presenting))"
                )
            }
            return presented
        }

        /// Takes the presented flow off the screen and returns once it has left.
        @MainActor
        private func dismissPresented() async {
            guard let controller = presented else {
                return
            }
            if let dismissal {
                await dismissal.value
                return
            }
            controller.isLeaving = true
            controller.flowView?.reportAnswers()
            (controller.flowView as? FlowView)?.presentationVisible = false
            let task = Task { @MainActor in await self.remove(controller) }
            dismissal = task
            await task.value
            dismissal = nil
        }

        @MainActor
        private func remove(_ controller: FlowViewController<View>) async {
            // A dismissal UIKit dropped is asked for once more, without animation, which leaves
            // nothing for another transition to overlap.
            for animated in [true, false] {
                // A transition in flight has to end first, such as one of the app's own on
                // top of the flow.
                await Self.settle(controller)
                guard let presenting = controller.presentingViewController else {
                    break
                }
                // Through the presenting controller, so the flow itself goes, together with
                // whatever the app presented on top of it. `controller.dismiss` would dismiss
                // only what is on top and leave the flow on screen.
                await Self.transition { completion in
                    presenting.dismiss(animated: animated, completion: completion)
                    return true
                }
            }
            guard controller.presentingViewController == nil else {
                context.warn(
                    "The flow for \"\(controller.locationSlug ?? "loading")\" could not be dismissed")
                return
            }
            presented = nil
            controller.leftScreen()
        }

        /// Waits for the transition `controller` is part of, if there is one.
        @MainActor
        private static func settle(_ controller: UIViewController) async {
            await transition { completion in
                guard let coordinator = controller.transitionCoordinator else {
                    return false
                }
                return coordinator.animate(alongsideTransition: nil) { _ in completion() }
            }
        }

        /// Starts a UIKit transition and waits for its completion handler.
        ///
        /// UIKit calls the handler at most once, and never for a transition it dropped or
        /// whose controllers went away halfway. So `start` answers whether the transition
        /// began, and the wait ends after ``transitionTimeout`` at the latest.
        ///
        /// - Returns: Whether the transition began.
        @MainActor
        @discardableResult
        private static func transition(
            _ start: (_ completion: @escaping @MainActor () -> Void) -> Bool
        ) async -> Bool {
            let wait = TransitionWait()
            let timeout = transitionTimeout
            return await withCheckedContinuation { continuation in
                wait.continuation = continuation
                guard start({ wait.finish(began: true) }) else {
                    wait.finish(began: false)
                    return
                }
                Task { @MainActor in
                    try? await Task.sleep(nanoseconds: UInt64(timeout * 1_000_000_000))
                    wait.finish(began: true)
                }
            }
        }
    }

    /// Resumes whoever waits for a transition once, whichever comes first: its completion
    /// handler or the timeout.
    @MainActor
    private final class TransitionWait {
        var continuation: CheckedContinuation<Bool, Never>?

        func finish(began: Bool) {
            continuation?.resume(returning: began)
            continuation = nil
        }
    }

    /// The view of a flow controller: the flow or its loading state, filling it, and the SDK's
    /// close control above them while it shows. The VoiceOver escape gesture leaves the loading
    /// state, whichever view shows it, and does nothing here once a flow replaced it: the flow
    /// answers it.
    private final class FlowContainerView: UIView {
        var onEscape: (@MainActor () -> Void)?
        /// The close control, once it was first shown.
        var fallbackClose: FlowFallbackClose? {
            didSet { setNeedsLayout() }
        }
        /// The direction the flow lays its screens out in, if it declares one.
        var flowLayoutDirection: (@MainActor () -> UIUserInterfaceLayoutDirection?)?
        /// The safe area of the window the view is about to fill, until it is in it.
        var safeAreaBeforeWindow: UIEdgeInsets?

        override func accessibilityPerformEscape() -> Bool {
            guard let onEscape else {
                return false
            }
            onEscape()
            return true
        }

        override func didMoveToWindow() {
            super.didMoveToWindow()
            if window != nil {
                safeAreaBeforeWindow = nil
                setNeedsLayout()
            }
        }

        override func layoutSubviews() {
            super.layoutSubviews()
            guard !bounds.isEmpty else {
                return
            }
            for view in subviews where view !== fallbackClose {
                view.frame = bounds
            }
            fallbackClose?.frame = fallbackCloseFrame
        }

        /// Where the close control goes: the top trailing corner of the safe area, by the flow's
        /// layout direction, else the app's.
        var fallbackCloseFrame: CGRect {
            let direction = flowLayoutDirection?() ?? effectiveUserInterfaceLayoutDirection
            return FlowFallbackClose.frame(
                in: bounds, safeArea: safeAreaBeforeWindow ?? safeAreaInsets,
                rightToLeft: direction == .rightToLeft)
        }

        /// The close control first while it shows, so assistive technology reaches it before
        /// the flow; otherwise the subviews as UIKit orders them.
        override var accessibilityElements: [Any]? {
            get {
                guard let fallbackClose, fallbackClose.shows else {
                    return nil
                }
                return [fallbackClose] + subviews.filter { $0 !== fallbackClose }
            }
            set {}
        }
    }

    /// Full-screen host of a flow's view. The flow draws its own close control, and on a screen
    /// that gives the end user no way out the SDK's own is drawn above it
    /// (``showFallbackClose(_:animated:)``). It can start with a loading state, which the flow
    /// then replaces.
    package final class FlowViewController<View: FlowViewHost>: UIViewController,
        FlowHostingViewController
    {
        /// The flow's view; `nil` while the controller shows a loading state.
        package private(set) var flowView: View?
        package private(set) var locationSlug: String?
        /// The loading state shown until a flow replaces it.
        private var loadingView: UIView?
        /// Called once when the controller has left the screen, whoever dismissed it. Set once
        /// UIKit accepted its presentation. Also read in `deinit`, which is not main-actor
        /// isolated; UIKit releases view controllers on the main thread.
        package nonisolated(unsafe) var onLeftScreen: FlowDismissedHandler?

        /// Whether it shows a loading state rather than a flow.
        package var isLoading: Bool {
            return flowView == nil
        }

        /// Whether the presenter is taking it off the screen.
        package var isLeaving = false

        /// When the loading state appeared, in `CACurrentMediaTime()`; `nil` before.
        package var loadingShownAt: CFTimeInterval?

        /// Leaves the loading state on the VoiceOver escape gesture, whatever view the app gave it.
        private var onEscape: (@MainActor () -> Void)?

        /// The status bar style for what the controller draws under it, from the loading state's
        /// first frame to the flow's last; see ``StatusBarContrast``.
        private var statusBar: StatusBarContrast?
        /// Where the status bar is over the controller's view; tests set their own before the view
        /// loads. Before the view is in its window, the window it is presented in answers.
        lazy var statusBarArea: @MainActor (UIView) -> CGRect? = { [weak self] view in
            StatusBarContrast.statusBarArea(of: view, in: view.window ?? self?.windowToFill)
        }
        /// How many times what is drawn under the status bar was read.
        var statusBarSamples: Int { statusBar?.samples ?? 0 }

        /// Whether the SDK's close control is to show over the flow.
        package private(set) var showsFallbackClose = false
        private var screenNeedsClose = false
        private var cancelLoading: FlowLoadingCancelledHandler?
        /// The standard loading state while it fades out over the flow.
        private weak var leavingLoadingView: StandardFlowLoadingView?
        private var loadingCloseDue: Task<Void, Never>?
        /// The SDK's close control, once it was first shown.
        private(set) var fallbackClose: FlowFallbackClose?
        /// Reads what the flow draws under the close control, which takes a light or dark
        /// appearance by it, as the status bar does by what is under it.
        private var fallbackCloseContrast: StatusBarContrast?
        /// When the close control last asked the flow to close, in ``uptime``; for
        /// ``closeRequestTimeout`` after it a press asks nothing.
        private var closeRequestedAt: TimeInterval?
        /// How long after a press of the close control the next one asks nothing, whatever the
        /// flow answers meanwhile. After it a press asks again, since the flow ignores the request
        /// while a purchase or restore runs.
        static var closeRequestTimeout: TimeInterval { 1 }
        /// The clock a press of the close control is timed by; tests set their own.
        var uptime: () -> TimeInterval = { ProcessInfo.processInfo.systemUptime }

        private var container: FlowContainerView? {
            return viewIfLoaded as? FlowContainerView
        }

        /// Light or dark content by what is drawn under the status bar, on every iOS version:
        /// on iOS 18 and earlier the system's default follows light or dark mode instead, which a
        /// dark paywall in light mode would make unreadable.
        override package var preferredStatusBarStyle: UIStatusBarStyle {
            return statusBar?.style ?? .default
        }

        package init(locationSlug: String, flowView: View) {
            self.locationSlug = locationSlug
            self.flowView = flowView
            super.init(nibName: nil, bundle: nil)
            modalPresentationStyle = .fullScreen
        }

        /// A controller showing `loadingView` until ``show(flowView:locationSlug:)``; `onEscape`
        /// answers the VoiceOver escape gesture meanwhile. It fades in, which Reduce Motion keeps.
        package init(loadingView: UIView, onEscape: (@MainActor () -> Void)? = nil) {
            self.loadingView = loadingView
            self.onEscape = onEscape
            super.init(nibName: nil, bundle: nil)
            modalPresentationStyle = .fullScreen
            modalTransitionStyle = .crossDissolve
        }

        @available(*, unavailable)
        required init?(coder: NSCoder) {
            fatalError("init(coder:) has not been implemented")
        }

        deinit {
            // Released without having disappeared: dismissed while a full-screen controller
            // of the app covered it, or torn down with its window.
            onLeftScreen?()
        }

        override package func loadView() {
            let container = FlowContainerView()
            container.onEscape = onEscape
            container.backgroundColor = flowView == nil ? .systemBackground : .black
            container.flowLayoutDirection = { [weak self] in self?.flowView?.flowLayoutDirection }
            if let content = flowView ?? loadingView {
                content.frame = container.bounds
                container.addSubview(content)
            }
            view = container
        }

        override package func viewDidLoad() {
            super.viewDidLoad()
            let statusBar = StatusBarContrast(view: view, barArea: statusBarArea)
            statusBar.onChange = { [weak self] in self?.setNeedsStatusBarAppearanceUpdate() }
            self.statusBar = statusBar
            flowView?.onWatchedAreaChange = { [weak self] in self?.watchedAreaChanged() }
            updateFallbackClose(animated: false)
        }

        // MARK: - Close control

        /// A view can occupy the window before it has a configured, interactive frame.
        /// Keep the native escape available even when the flow cannot answer a close request. It
        /// shows until the flow's first screen is drawn, which has a way out or needs the control.
        package func keepLoadingClose(delay: TimeInterval) {
            guard let flow = flowView as? FlowView, let cancel = FlowDisplay.current.cancelLoading else { return }
            let remaining = max(0, delay - FlowDisplay.current.elapsed())
            loadingCloseDue = Task { @MainActor [weak self] in
                try? await Task.sleep(nanoseconds: UInt64(remaining * 1_000_000_000))
                guard !Task.isCancelled, let self, !self.isLeaving else { return }
                self.cancelLoading = cancel
                self.showFallbackClose(self.screenNeedsClose, animated: false)
            }
            flow.onFirstDisplay = { [weak self] in
                guard let self else { return }
                self.loadingCloseDue?.cancel()
                self.loadingCloseDue = nil
                self.cancelLoading = nil
                self.showFallbackClose(self.screenNeedsClose, animated: false)
            }
        }

        /// Shows or hides the SDK's close control over the flow, fading briefly when `animated`
        /// and the flow is on screen. Before that, it is simply there with the flow's first frame.
        package func showFallbackClose(_ required: Bool, animated: Bool) {
            screenNeedsClose = required
            let shows = required || (cancelLoading != nil && !flowHasScreen)
            guard shows != showsFallbackClose else {
                return
            }
            showsFallbackClose = shows
            updateFallbackClose(animated: animated && !isAppearing)
        }

        private var flowHasScreen: Bool { (flowView as? FlowView)?.hasScreen == true }

        private func updateFallbackClose(animated: Bool) {
            guard let container, let flowView, showsFallbackClose || fallbackClose != nil else {
                return
            }
            let close = fallbackClose ?? makeFallbackClose(in: container, over: flowView)
            if showsFallbackClose {
                close.frame = container.fallbackCloseFrame
                // Read before it shows, so it shows in the appearance it keeps.
                fallbackCloseContrast?.stop()
                fallbackCloseContrast?.sample()
            }
            close.show(showsFallbackClose, animated: animated)
            flowView.watchedArea = watchedArea
            if animated {
                // VoiceOver reaches what appeared, and leaves what went.
                UIAccessibility.post(notification: .layoutChanged, argument: nil)
            }
        }

        private func makeFallbackClose(in container: FlowContainerView, over flowView: View)
            -> FlowFallbackClose
        {
            let close = FlowFallbackClose(onClose: { [weak self] in self?.requestClose() })
            // The escape gesture works as it does anywhere in the flow.
            close.onEscape = { [weak self] in self?.flowView?.accessibilityPerformEscape() ?? false }
            container.addSubview(close)
            container.fallbackClose = close
            fallbackClose = close
            // Only the flow is read, never the control itself.
            let contrast = StatusBarContrast(
                view: flowView,
                barArea: { [weak container] flow in
                    container.map { $0.convert($0.fallbackCloseFrame, to: flow) }
                })
            contrast.onChange = { [weak self] in self?.fallbackCloseContrastChanged() }
            fallbackCloseContrast = contrast
            fallbackCloseContrastChanged()
            return close
        }

        private func fallbackCloseContrastChanged() {
            guard let style = fallbackCloseContrast?.style else {
                return
            }
            fallbackClose?.setBackground(isLight: style == .darkContent)
        }

        /// The close control was pressed: the flow is asked to close as a platform's own
        /// dismissal asks it, from whichever screen it shows. A close attempt the design sets is
        /// shown first, and nothing happens while a purchase or restore runs, as with the escape
        /// gesture; the flow's `close` then ends the presentation as dismissed.
        ///
        /// The flow spends a close attempt on the first request and starts showing its screen
        /// within a frame, so a quick second press would close outright: a second press within
        /// ``closeRequestTimeout`` of the last request asks nothing, whatever the flow answered.
        private func requestClose() {
            guard !isLeaving, let flowView else {
                return
            }
            if let cancelLoading {
                cancelLoading()
                return
            }
            let now = uptime()
            if let requested = closeRequestedAt, now - requested < Self.closeRequestTimeout {
                return
            }
            closeRequestedAt = now
            flowView.postMessage(#"{"version":1,"type":"requestClose","payload":{}}"#)
        }

        /// What the flow reports changes of: what is under the status bar, and under the close
        /// control while it shows, in the flow's coordinates, which are the controller view's.
        private var watchedArea: CGRect? {
            let bar = statusBar?.area
            guard showsFallbackClose, let container else {
                return bar
            }
            let close = container.fallbackCloseFrame
            return bar.map { $0.union(close) } ?? close
        }

        /// Whether the controller is on its way onto the screen. What is under the status bar
        /// then is the presentation's, not yet the flow's: the flow's first frame was read before
        /// it began, and the screen is read again once it ended.
        private var isAppearing = false

        private func watchedAreaChanged() {
            if flowHasScreen, !screenNeedsClose {
                // In the frame that draws the first screen, so no control sits on its way out.
                leavingLoadingView?.closeButton.isHidden = true
                if cancelLoading != nil {
                    showFallbackClose(false, animated: false)
                }
            }
            if showsFallbackClose {
                // The flow's layout direction is known once it shows a screen.
                container?.setNeedsLayout()
            }
            if !isAppearing {
                statusBar?.changed()
                if showsFallbackClose {
                    fallbackCloseContrast?.changed()
                }
            }
        }

        /// The window the controller fills once presented, before its view is in it.
        private var windowToFill: UIWindow? {
            return presentingViewController?.viewIfLoaded?.window
        }

        override package func viewWillAppear(_ animated: Bool) {
            super.viewWillAppear(animated)
            isAppearing = true
            // UIKit asks for the style as the presentation begins, before the view is on screen:
            // the flow shows its first frame now, at the size it will have, so that the style is
            // read from what the end user will see first.
            if view.window == nil, let window = windowToFill {
                container?.safeAreaBeforeWindow = window.safeAreaInsets
                view.frame = window.bounds
                view.layoutIfNeeded()
                flowView?.drawFirstFrame(size: window.bounds.size, safeArea: window.safeAreaInsets)
                // The flow's first frame says its layout direction.
                view.setNeedsLayout()
                view.layoutIfNeeded()
            }
            flowView?.watchedArea = watchedArea
            // Read now, which answers every change so far.
            statusBar?.stop()
            statusBar?.sample()
            if showsFallbackClose {
                fallbackCloseContrast?.stop()
                fallbackCloseContrast?.sample()
            }
        }

        override package func viewDidAppear(_ animated: Bool) {
            super.viewDidAppear(animated)
            isAppearing = false
            (flowView as? FlowView)?.presentationVisible = true
            statusBar?.changed()
            if showsFallbackClose {
                fallbackCloseContrast?.changed()
            }
        }

        override package func viewDidLayoutSubviews() {
            super.viewDidLayoutSubviews()
            let area = watchedArea
            if let flowView, flowView.watchedArea != area {
                flowView.watchedArea = area
                watchedAreaChanged()
            }
        }

        /// Shows `flowView` in place of the loading state: a quick cross-fade, or at once with
        /// Reduce Motion. The flow leaves the screen as a flow presented directly does.
        package func show(flowView: View, locationSlug: String) {
            self.flowView = flowView
            self.locationSlug = locationSlug
            onEscape = nil
            container?.onEscape = nil
            modalTransitionStyle = .coverVertical
            flowView.onWatchedAreaChange = { [weak self] in self?.watchedAreaChanged() }
            flowView.watchedArea = watchedArea
            statusBar?.changed()
            flowView.frame = view.bounds
            guard let loadingView else {
                view.addSubview(flowView)
                (flowView as? FlowView)?.presentationVisible = true
                return
            }
            self.loadingView = nil
            leavingLoadingView = loadingView as? StandardFlowLoadingView
            view.insertSubview(flowView, belowSubview: loadingView)
            loadingView.isUserInteractionEnabled = false
            loadingView.accessibilityElementsHidden = true
            if UIAccessibility.isReduceMotionEnabled || view.window == nil {
                loadingView.removeFromSuperview()
                (flowView as? FlowView)?.presentationVisible = true
            } else {
                UIView.animate(
                    withDuration: 0.2, animations: { loadingView.alpha = 0 },
                    completion: { [weak statusBar] _ in
                        loadingView.removeFromSuperview()
                        (flowView as? FlowView)?.presentationVisible = true
                        // The loading state has left: what is under the bar is the flow's.
                        statusBar?.changed()
                    })
            }
            UIAccessibility.post(notification: .screenChanged, argument: nil)
        }

        override package func viewDidDisappear(_ animated: Bool) {
            super.viewDidDisappear(animated)
            isAppearing = false
            statusBar?.stop()
            fallbackCloseContrast?.stop()
            // The view also disappears under a full-screen controller the app presents on top
            // of the flow, which is still presented then.
            if isBeingDismissed || presentedViewController == nil {
                leftScreen()
            }
        }

        /// Reports, once, that the controller left the screen.
        package func leftScreen() {
            loadingCloseDue?.cancel()
            guard let handler = onLeftScreen else { return }
            onLeftScreen = nil
            // The app or the system may have taken the window away without asking the presenter.
            flowView?.reportAnswers()
            handler()
        }
    }
#else
    /// Stand-in where no renderer is available: presents nothing.
    package final class UnsupportedPlatformPresenter: FlowPresenting {
        package init() {}

        package func supportsFlowPackage(abiVersion: Int) -> Bool {
            return false
        }

        package func show(
            locationSlug: String,
            package: Data,
            onBridgeEvent: FlowMessageHandler?,
            onDismiss: FlowDismissedHandler?,
            onFailure: FlowFailedHandler?
        ) async throws -> Bool {
            return false
        }

        package func dismiss() async throws {}

        package func postMessage(locationSlug: String, data: String) {}
    }
#endif
