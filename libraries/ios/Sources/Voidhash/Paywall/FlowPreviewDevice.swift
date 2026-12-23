#if os(iOS)
    import UIKit
    @_spi(VoidhashFlows) import VoidhashCore

    /// A preview has its own presenter. Neither a gesture nor a preview outlives the client.
    @MainActor
    final class FlowPreviewDevice {
        private var gesture: PreviewGesture?
        private weak var panel: FlowPreviewPanel?
        private var closed = false

        nonisolated init() {}

        func observe(open: @escaping @MainActor () -> Void) {
            guard !closed else { return }
            gesture = PreviewGesture(open: open)
        }

        func present(
            renderer: any FlowRenderer, client: VoidhashApiClient, headers: SdkHeaderFactory,
            session: URLSession, trust: FlowDeliveryTrust, now: @escaping @Sendable () -> Double,
            log: VoidhashWarningHandler
        ) throws {
            guard !closed else { throw FlowError.disabled }
            guard panel == nil else { return }
            guard let top = FlowRendererContext.keyWindowTopViewController(),
                top.viewIfLoaded?.window != nil, top.presentedViewController == nil
            else { throw FlowError.presentationFailed("Open previews from a visible screen.") }
            let panel = FlowPreviewPanel(
                renderer: renderer, client: client, headers: headers, session: session, trust: trust, now: now)
            if headers.isDebugBuild {
                log(trust.checksPreviews
                    ? "Device preview shows only builds signed for this device."
                    : "Device preview checks a build's contents, not its signature: this SDK version has no signing key for the \(trust.environment) environment.")
            }
            panel.modalPresentationStyle = .fullScreen
            self.panel = panel
            top.present(panel, animated: true)
        }

        func shutdown() {
            closed = true
            gesture?.remove()
            gesture = nil
            panel?.close()
        }
    }

    @MainActor
    private final class PreviewGesture: NSObject, UIGestureRecognizerDelegate {
        private let open: @MainActor () -> Void
        private let recognizer = UILongPressGestureRecognizer()

        init(open: @escaping @MainActor () -> Void) {
            self.open = open
            super.init()
            recognizer.minimumPressDuration = 2
            recognizer.numberOfTouchesRequired = 2
            recognizer.cancelsTouchesInView = false
            recognizer.delegate = self
            recognizer.addTarget(self, action: #selector(pressed))
            NotificationCenter.default.addObserver(
                self, selector: #selector(changedWindow), name: UIWindow.didBecomeKeyNotification, object: nil)
            install(on: FlowRendererContext.keyWindowTopViewController()?.viewIfLoaded?.window)
        }

        @objc private func changedWindow(_ notification: Notification) {
            install(on: notification.object as? UIWindow)
        }

        private func install(on window: UIWindow?) {
            guard let window, window.windowLevel == .normal, window.rootViewController != nil else { return }
            if recognizer.view !== window { window.addGestureRecognizer(recognizer) }
        }

        @objc private func pressed() {
            if recognizer.state == .began { open() }
        }

        func gestureRecognizer(
            _ gestureRecognizer: UIGestureRecognizer,
            shouldRecognizeSimultaneouslyWith otherGestureRecognizer: UIGestureRecognizer
        ) -> Bool { true }

        func remove() {
            NotificationCenter.default.removeObserver(self)
            recognizer.view?.removeGestureRecognizer(recognizer)
        }
    }

    /// The screen behind the native flow. Only this panel polls, and only while the app is active.
    @MainActor
    final class FlowPreviewPanel: UIViewController, FlowHostingViewController {
        private struct Session: Decodable, Sendable {
            let code: String
            let token: String
            var body: [String: JSONValue] { ["code": .string(code), "token": .string(token)] }
        }

        private struct Update: Decodable, Sendable {
            enum State: String, Decodable, Sendable { case waiting, paired, ended, withdrawn }
            let state: State
            let delivery: FlowPreviewBuild?
        }

        private let renderer: any FlowRenderer
        private let client: VoidhashApiClient
        private let headers: SdkHeaderFactory
        private let session: URLSession
        private let now: @Sendable () -> Double
        private let distinctId = "vh_anon_" + UUID().uuidString.lowercased()
        private var credentials: Session?
        private var lastDelivery: String?
        private var lease: FlowPreviewLease
        private var pollTask: Task<Void, Never>?
        private var ended = false
        private var closed = false
        private var run: FlowPreviewRun?
        private let heading = UILabel()
        private let message = UILabel()
        private let code = UILabel()
        private let retry = UIButton(type: .system)
        private let restart = UIButton(type: .system)

        init(
            renderer: any FlowRenderer, client: VoidhashApiClient, headers: SdkHeaderFactory, session: URLSession,
            trust: FlowDeliveryTrust, now: @escaping @Sendable () -> Double
        ) {
            self.renderer = renderer
            self.client = client
            self.headers = headers
            self.session = session
            self.now = now
            lease = FlowPreviewLease(trust: trust)
            super.init(nibName: nil, bundle: nil)
        }

        @available(*, unavailable)
        required init?(coder: NSCoder) { fatalError() }

        override func viewDidLoad() {
            super.viewDidLoad()
            view.backgroundColor = .systemBackground
            let exit = UIButton(type: .system)
            exit.setTitle("Exit preview", for: .normal)
            exit.addTarget(self, action: #selector(close), for: .touchUpInside)
            retry.setTitle("Get new code", for: .normal)
            retry.addTarget(self, action: #selector(pairAgain), for: .touchUpInside)
            restart.setTitle("Restart", for: .normal)
            restart.addTarget(self, action: #selector(restartFlow), for: .touchUpInside)
            for label in [heading, message, code] {
                label.numberOfLines = 0
                label.textAlignment = .center
                label.adjustsFontForContentSizeCategory = true
            }
            heading.font = .preferredFont(forTextStyle: .title2)
            heading.accessibilityTraits = .header
            message.font = .preferredFont(forTextStyle: .body)
            message.textColor = .secondaryLabel
            code.font = .monospacedDigitSystemFont(ofSize: 44, weight: .semibold)
            let stack = UIStackView(arrangedSubviews: [heading, message, code, restart, retry, exit])
            stack.axis = .vertical
            stack.spacing = 16
            stack.translatesAutoresizingMaskIntoConstraints = false
            let scroll = UIScrollView()
            scroll.translatesAutoresizingMaskIntoConstraints = false
            view.addSubview(scroll)
            scroll.addSubview(stack)
            let safeArea = view.safeAreaLayoutGuide
            let center = stack.centerYAnchor.constraint(equalTo: scroll.frameLayoutGuide.centerYAnchor)
            center.priority = .defaultHigh
            let width = stack.widthAnchor.constraint(equalTo: scroll.frameLayoutGuide.widthAnchor, constant: -48)
            width.priority = .defaultHigh
            NSLayoutConstraint.activate([
                width,
                scroll.contentLayoutGuide.widthAnchor.constraint(equalTo: scroll.frameLayoutGuide.widthAnchor),
                scroll.leadingAnchor.constraint(equalTo: safeArea.leadingAnchor),
                scroll.trailingAnchor.constraint(equalTo: safeArea.trailingAnchor),
                scroll.topAnchor.constraint(equalTo: safeArea.topAnchor),
                scroll.bottomAnchor.constraint(equalTo: safeArea.bottomAnchor),
                stack.centerXAnchor.constraint(equalTo: scroll.frameLayoutGuide.centerXAnchor),
                stack.widthAnchor.constraint(lessThanOrEqualToConstant: 360),
                stack.widthAnchor.constraint(lessThanOrEqualTo: scroll.frameLayoutGuide.widthAnchor, constant: -48),
                stack.topAnchor.constraint(greaterThanOrEqualTo: scroll.contentLayoutGuide.topAnchor, constant: 16),
                stack.bottomAnchor.constraint(equalTo: scroll.contentLayoutGuide.bottomAnchor, constant: -16),
                center,
            ])
            status("Preview on device", "Connecting to Studio…")
            NotificationCenter.default.addObserver(
                self, selector: #selector(resume), name: UIApplication.didBecomeActiveNotification, object: nil)
            NotificationCenter.default.addObserver(
                self, selector: #selector(pause), name: UIApplication.didEnterBackgroundNotification, object: nil)
        }

        override func viewDidAppear(_ animated: Bool) {
            super.viewDidAppear(animated)
            resume()
        }

        override func viewDidDisappear(_ animated: Bool) {
            super.viewDidDisappear(animated)
            if isBeingDismissed || presentingViewController == nil { close() }
        }

        private func status(_ title: String, _ detail: String, pairing: String? = nil, canRestart: Bool = false) {
            heading.text = title
            message.text = detail
            code.isHidden = pairing == nil
            if let pairing {
                code.text = String(pairing.prefix(3)) + " " + String(pairing.suffix(3))
                code.accessibilityLabel = pairing.map { String($0) }.joined(separator: " ")
            }
            restart.isHidden = !canRestart
            retry.isHidden = !ended
        }

        @objc private func pause() {
            pollTask?.cancel()
            pollTask = nil
        }

        @objc private func resume() {
            guard !closed, !ended, pollTask == nil, ExtensionSafeApplication.shared?.applicationState != .background
            else { return }
            pollTask = Task { [weak self] in
                var failures = 0
                while !Task.isCancelled {
                    do {
                        guard let interval = try await self?.poll() else { return }
                        failures = 0
                        try await Task.sleep(nanoseconds: interval)
                    } catch {
                        guard !Task.isCancelled else { return }
                        await self?.endExpiredPreview()
                        failures += 1
                        if failures >= 4 {
                            await self?.end("Couldn’t connect", "Check your network and the app’s publishable key, then try again.")
                            return
                        }
                        try? await Task.sleep(nanoseconds: UInt64(1 << failures) * 1_000_000_000)
                    }
                }
            }
        }

        private func poll() async throws -> UInt64? {
            let requestHeaders = headers.build(distinctId: distinctId)
            guard let credentials else {
                let data = try await client.flowPreview(
                    headers: requestHeaders, body: ["device": .string(UIDevice.current.model)])
                try Task.checkCancellation()
                let paired = try JSONDecoder().decode(Session.self, from: data)
                guard paired.code.count == 6, paired.code.allSatisfy(\.isNumber), !paired.token.isEmpty else {
                    throw FlowError.unavailable
                }
                self.credentials = paired
                status("Preview on device",
                    "In Studio, choose Preview on device and enter this code within two minutes. Keep this screen open.",
                    pairing: paired.code)
                return 1_000_000_000
            }
            var body = credentials.body
            // Without the id the server delivers the same build again, with a new lease.
            if let lastDelivery, !lease.needsRenewal(now: now()) { body["lastDeliveryId"] = .string(lastDelivery) }
            let data = try await client.flowPreview(headers: requestHeaders, body: body)
            try Task.checkCancellation()
            let update = try JSONDecoder().decode(Update.self, from: data)
            switch update.state {
            case .ended:
                self.credentials = nil
                await end("Preview ended", "Start a new session to pair this device again.")
                return nil
            case .withdrawn:
                lease.drop()
                await clear()
                status("Build withdrawn", "Send another build from Studio to continue.")
            case .paired:
                if let delivery = update.delivery {
                    let allowed = lease.accept(
                        delivery,
                        for: .init(
                            code: credentials.code, token: credentials.token, distinctId: distinctId,
                            nonce: requestHeaders["x-nonce"] ?? ""),
                        now: now())
                    if delivery.id != lastDelivery {
                        if allowed { try await show(delivery) } else { await refuse() }
                        lastDelivery = delivery.id
                    }
                }
            case .waiting: break
            }
            await endExpiredPreview()
            return lastDelivery == nil ? 1_000_000_000 : 2_000_000_000
        }

        private func refuse() async {
            lease.drop()
            await clear()
            status("Couldn’t check this build",
                "This build couldn’t be confirmed as sent to this device. Send it again from Studio.")
        }

        private func endExpiredPreview() async {
            if lease.isExpired(now: now()) { await refuse() }
        }

        private func show(_ build: FlowPreviewBuild) async throws {
            await clear()
            try Task.checkCancellation()
            status("Loading preview", "\(build.name) · Build \(build.number)")
            do {
                let bytes = try await Self.download(build.flowPackage, using: session)
                try Task.checkCancellation()
                guard !lease.isExpired(now: now()) else { return await refuse() }
                let run = FlowPreviewRun(
                    panel: self, build: build, bytes: bytes, renderer: renderer, session: session)
                self.run = run
                try await run.start()
            } catch {
                try Task.checkCancellation()
                await clear()
                status("Couldn’t open this build", "Check your network and SDK version, then send another build from Studio.")
            }
        }

        private nonisolated static func download(
            _ package: SdkResolvedFlow.FlowPackage, using session: URLSession
        ) async throws -> Data {
            guard let url = URL(string: package.url) else { throw FlowError.unavailable }
            let data = try await FlowPackageStore.download(using: session)(url)
            guard FlowPackageStore.sha256(data) == package.sha256.lowercased() else { throw FlowError.unavailable }
            return data
        }

        private func clear() async {
            let old = run
            run = nil
            await old?.dismiss()
        }

        func finished(_ source: FlowPreviewRun, result: String) {
            guard run === source, !closed else { return }
            status("Preview finished", "\(result). You can also send a new build from Studio.", canRestart: true)
        }

        @objc private func restartFlow() {
            run?.restart()
        }

        private func end(_ title: String, _ detail: String) async {
            ended = true
            await clear()
            status(title, detail)
        }

        @objc private func pairAgain() {
            pause()
            endSession()
            ended = false
            lastDelivery = nil
            lease.drop()
            status("Preview on device", "Connecting to Studio…")
            resume()
        }

        private func endSession() {
            guard let credentials else { return }
            self.credentials = nil
            var body = credentials.body
            body["end"] = .bool(true)
            let requestHeaders = headers.build(distinctId: distinctId)
            Task { [client, body] in
                // Closing works offline too. The server independently expires unreachable sessions.
                _ = try? await client.flowPreview(headers: requestHeaders, body: body)
            }
        }

        @objc func close() {
            guard !closed else { return }
            closed = true
            pause()
            NotificationCenter.default.removeObserver(self)
            endSession()
            Task {
                await clear()
                if presentingViewController != nil { dismiss(animated: true) }
            }
        }
    }
#endif
