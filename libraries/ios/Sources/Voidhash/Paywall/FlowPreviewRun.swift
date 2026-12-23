#if os(iOS)
    import UIKit
    import VoidhashCore

    /// A fresh bridge and renderer session for each restart, even if the package is unchanged.
    @MainActor
    final class FlowPreviewRun {
        private weak var panel: FlowPreviewPanel?
        private weak var controller: UIViewController?
        private let bytes: Data
        private let renderer: any FlowRenderer
        private let images: FlowImageStore
        private var simulation: FlowPreviewSimulation
        private var presenter: (any FlowPresenting)?
        private var journal: FlowPreviewJournal?
        private var holdClock: @MainActor (Bool) -> Void = { _ in }
        private var generation = 0
        private var receivedReady = false
        private var configured = false
        private var transition: Task<Void, Never>?
        private var controls: UIButton?
        private var notice: Task<Void, Never>?
        private var edge: NSLayoutConstraint?
        private var leading = false
        private var build: FlowPreviewBuild { simulation.build }

        init(panel: FlowPreviewPanel, build: FlowPreviewBuild, bytes: Data, renderer: any FlowRenderer, session: URLSession) {
            self.panel = panel
            self.bytes = bytes
            self.renderer = renderer
            self.images = FlowImageStore(directory: nil, download: FlowImageStore.download(using: session))
            self.simulation = FlowPreviewSimulation(build: build)
        }

        func start() async throws {
            generation += 1
            let current = generation
            var context = FlowRendererContext(
                warn: { _ in }, presentingViewController: { [weak self] in self?.panel }, imageStore: images)
            context.installPreviewControls = { [weak self] controller, hold in
                self?.attach(to: controller, hold: hold)
            }
            let presenter = renderer.makePresenter(context: context)
            guard presenter.supportsFlowPackage(build.flowPackage) else {
                throw FlowError.unsupportedPackage(abiVersion: build.flowPackage.abiVersion)
            }
            self.presenter = presenter
            receivedReady = false
            configured = false
            // Each run records in a journal of its own, which ends with it. A renderer that runs
            // signed flows shows the draft only with one.
            let journal = try FlowPreviewJournal(buildId: build.id)
            self.journal = journal
            var display = journal.display(endpoints: build.actions.map(\.name))
            display.configuration = { @MainActor [weak self] in
                guard let self, self.generation == current else { return nil }
                self.configured = true
                return self.simulation.configuration()
            }
            let shown = try await FlowDisplay.$current.withValue(display) {
                try await presenter.show(
                    locationSlug: build.id, package: bytes, flowPackage: build.flowPackage,
                    onBridgeEvent: { [weak self] raw in
                        Task { @MainActor in
                            guard let self, self.generation == current,
                                let event = try? PaywallBridgeProtocol.parse(raw)
                            else { return }
                            if event.type == .ready, !self.receivedReady {
                                self.receivedReady = true
                                return
                            }
                            self.apply(self.simulation.receive(event))
                        }
                    },
                    onDismiss: { [weak self] in
                        Task { @MainActor in
                            guard let self, self.generation == current else { return }
                            self.finish("Dismissed")
                        }
                    },
                    onFailure: { [weak self] _ in
                        Task { @MainActor in
                            guard let self, self.generation == current else { return }
                            self.finish("Couldn’t render this build")
                        }
                    })
            }
            guard shown else { throw FlowError.unavailable }
            guard current == generation else {
                try? await presenter.dismiss()
                journal.remove()
                return
            }
            if controller == nil, let presented = panel?.presentedViewController {
                attach(to: presented, hold: { _ in })
            }
            guard controller != nil else {
                // A custom renderer must also leave a way out of a hard paywall.
                throw FlowError.presentationFailed("No place to attach the preview controls.")
            }
            // A custom renderer may not have asked for the configuration, and its first ready can
            // arrive before it accepts messages. Configure once, then answer any later ready.
            if !configured { post(simulation.configuration()) }
        }

        private func post(_ message: String) {
            presenter?.postMessage(locationSlug: build.id, data: message)
        }

        func dismiss() async {
            generation += 1
            let pending = transition
            transition = nil
            pending?.cancel()
            await pending?.value
            await dismissFlow()
        }

        private func dismissFlow() async {
            notice?.cancel()
            notice = nil
            controls = nil
            edge = nil
            holdClock = { _ in }
            controller = nil
            let leaving = presenter
            presenter = nil
            try? await leaving?.dismiss()
            journal?.remove()
            journal = nil
        }

        func restart() {
            guard transition == nil else { return }
            generation += 1
            transition = Task {
                defer { transition = nil }
                await dismissFlow()
                guard !Task.isCancelled else { return }
                simulation = FlowPreviewSimulation(build: build, input: simulation.input)
                do {
                    try await start()
                } catch {
                    await dismissFlow()
                    panel?.finished(self, result: "Couldn’t restart this build")
                }
            }
        }

        private func finish(_ result: String) {
            guard transition == nil else { return }
            generation += 1
            transition = Task {
                defer { transition = nil }
                await dismissFlow()
                if !Task.isCancelled { panel?.finished(self, result: result) }
            }
        }

        private func apply(_ effects: [FlowPreviewSimulation.Effect]) {
            for effect in effects {
                switch effect {
                case .post(let text): post(text)
                case .finished(let result): finish(result)
                case .notice(let message):
                    // A link or attribute can be followed by a permission prompt in the same tap.
                    notice?.cancel()
                    controls?.configuration?.subtitle = message
                    UIAccessibility.post(notification: .announcement, argument: message)
                    notice = Task { [weak controls] in
                        try? await Task.sleep(nanoseconds: 2_500_000_000)
                        if !Task.isCancelled { controls?.configuration?.subtitle = nil }
                    }
                case .choose(let title, let options, let event):
                    let alert = UIAlertController(title: title, message: nil, preferredStyle: .alert)
                    holdClock(true)
                    for (index, option) in options.enumerated() {
                        alert.addAction(UIAlertAction(title: option, style: .default) { [weak self] _ in
                            guard let self else { return }
                            self.holdClock(false)
                            let answers = self.simulation.answer(event, choice: index)
                            self.apply(answers)
                        })
                    }
                    controller?.present(alert, animated: true)
                case .reply(let name, let fields, let requestId):
                    edit(title: "Simulate \(name)", fields: fields, requestId: requestId)
                }
            }
        }

        private func attach(to controller: UIViewController, hold: @escaping @MainActor (Bool) -> Void) {
            self.controller = controller
            holdClock = hold
            let button = UIButton(type: .system)
            var style = UIButton.Configuration.filled()
            style.title = "Preview · #\(build.number)"
            style.baseBackgroundColor = UIColor(white: 0.12, alpha: 1)
            style.baseForegroundColor = .white
            style.cornerStyle = .capsule
            style.background.strokeColor = UIColor(white: 0.5, alpha: 1)
            style.background.strokeWidth = 1
            style.buttonSize = .small
            button.configuration = style
            button.accessibilityLabel = "Preview controls, build \(build.number)"
            button.translatesAutoresizingMaskIntoConstraints = false
            controller.view.addSubview(button)
            controls = button
            NSLayoutConstraint.activate([
                button.heightAnchor.constraint(greaterThanOrEqualToConstant: 44),
                button.widthAnchor.constraint(
                    lessThanOrEqualTo: controller.view.safeAreaLayoutGuide.widthAnchor, constant: -24),
                button.topAnchor.constraint(equalTo: controller.view.safeAreaLayoutGuide.topAnchor, constant: 8),
            ])
            placeButton()
            var actions = [UIAction(title: "Restart") { [weak self] _ in self?.restart() }]
            if !build.inputs.isEmpty {
                actions.append(UIAction(title: "Edit inputs") { [weak self] _ in
                    guard let self else { return }
                    self.edit(title: "Edit inputs", fields: self.build.inputs, requestId: nil)
                })
            }
            actions.append(UIAction(title: "Move preview button") { [weak self] _ in
                self?.leading.toggle()
                self?.placeButton()
            })
            actions.append(UIAction(title: "Exit preview", attributes: .destructive) { [weak self] _ in
                self?.panel?.close()
            })
            button.menu = UIMenu(title: "\(build.name) · Build \(build.number)", children: actions)
            button.showsMenuAsPrimaryAction = true
        }

        private func placeButton() {
            guard let controls, let area = controller?.view.safeAreaLayoutGuide else { return }
            edge?.isActive = false
            edge = leading ? controls.leadingAnchor.constraint(equalTo: area.leadingAnchor, constant: 12)
                : controls.trailingAnchor.constraint(equalTo: area.trailingAnchor, constant: -12)
            edge?.isActive = true
        }

        private func edit(title: String, fields: [FlowPreviewField], requestId: String?) {
            holdClock(true)
            let labels = fields.map { "\($0.name) (\($0.type == "list" ? "comma-separated" : $0.type))" }
            let alert = UIAlertController(title: title, message: labels.joined(separator: "\n"), preferredStyle: .alert)
            for field in fields {
                let initial = field.text(for: requestId == nil ? simulation.input[field.name] : nil)
                alert.addTextField { editor in
                    editor.placeholder = field.name
                    editor.accessibilityLabel = field.name
                    editor.text = initial
                    editor.autocorrectionType = .no
                    editor.autocapitalizationType = .none
                }
            }
            alert.addAction(UIAlertAction(title: requestId == nil ? "Cancel" : "Fail", style: .cancel) { [weak self] _ in
                self?.holdClock(false)
                if let requestId {
                    self?.post(PaywallBridgeProtocol.appActionResponse(
                        requestId: requestId, .failure(FlowActionError(code: "ACTION_FAILED", message: "Simulated failure"))))
                }
            })
            let apply = UIAlertAction(title: requestId == nil ? "Apply" : "Reply", style: .default) { [weak self, weak alert] _ in
                guard let self else { return }
                self.holdClock(false)
                var values: [String: FlowValue] = [:]
                for (field, editor) in zip(fields, alert?.textFields ?? []) {
                    values[field.name] = field.read(editor.text ?? "")
                }
                if let requestId {
                    self.post(PaywallBridgeProtocol.appActionResponse(requestId: requestId, .success(values)))
                } else {
                    self.simulation.input = values
                    self.post(PaywallBridgeProtocol.inputMessage(values))
                }
            }
            for editor in alert.textFields ?? [] {
                editor.addAction(UIAction { [weak alert, weak apply] _ in
                    apply?.isEnabled = zip(fields, alert?.textFields ?? []).allSatisfy {
                        $0.0.read($0.1.text ?? "") != nil
                    }
                }, for: .editingChanged)
            }
            alert.addAction(apply)
            controller?.present(alert, animated: true)
        }
    }
#endif
