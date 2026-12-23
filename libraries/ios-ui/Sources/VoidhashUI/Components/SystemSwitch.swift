#if os(iOS)
    import UIKit

    /// The flow's system switch (`vh/switch`, version 1) shown as UIKit's own `UISwitch`.
    ///
    /// The flow owns the value: `on` comes in with the props, and a flip by the end user goes
    /// out as the `changed` event with the value it asks for. The flow answers with its value
    /// in its next frame; when it keeps the old one (it refused the change, or the switch is
    /// bound to something it cannot change) the switch goes back to it. `label` is what
    /// VoiceOver reads; size, colours, Dynamic Type, Reduce Motion and the accessibility actions
    /// are UIKit's. Its view is light or dark for what the switch stands on
    /// (``ExternalNodeView``).
    @MainActor
    final class SystemSwitch: VoidhashNativeComponentView {
        /// The id and version every registry of the SDK provides.
        nonisolated static let definitionId = "vh/switch"

        /// How long the switch waits for the flow's answer before it shows the flow's value
        /// again. A frame is enough; this covers a busy main thread.
        private static let answerWait: TimeInterval = 0.3

        private let context: VoidhashNativeComponentContext
        private let control = UISwitch()
        /// The value the flow last gave.
        private var given = false
        private var awaitingAnswer: DispatchWorkItem?

        var view: UIView { control }

        init(context: VoidhashNativeComponentContext) {
            self.context = context
            control.addAction(
                UIAction { [weak self] _ in self?.flipped() }, for: .valueChanged)
        }

        func update(props: [String: VoidhashNativeComponentValue]) {
            awaitingAnswer?.cancel()
            awaitingAnswer = nil
            given = props["on"]?.bool ?? false
            let label = props["label"]?.string ?? ""
            control.accessibilityLabel = label.isEmpty ? nil : label
            control.isEnabled = !context.isDisabled
            if control.isOn != given {
                control.setOn(given, animated: control.window != nil)
            }
        }

        func dispose() {
            awaitingAnswer?.cancel()
            awaitingAnswer = nil
        }

        /// The end user flipped the switch (a tap, a drag or VoiceOver's activation).
        private func flipped() {
            context.emit("changed", payload: ["on": .bool(control.isOn)])
            awaitingAnswer?.cancel()
            let answer = DispatchWorkItem { [weak self] in
                guard let self else {
                    return
                }
                self.awaitingAnswer = nil
                if self.control.isOn != self.given {
                    self.control.setOn(self.given, animated: true)
                }
            }
            awaitingAnswer = answer
            DispatchQueue.main.asyncAfter(deadline: .now() + Self.answerWait, execute: answer)
        }
    }
#endif
