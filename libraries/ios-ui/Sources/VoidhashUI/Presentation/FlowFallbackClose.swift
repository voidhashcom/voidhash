#if os(iOS)
    import UIKit

    /// The SDK's own close control over a flow, shown while the flow is on a screen that gives the
    /// end user no way to leave without buying (see `FlowPresenting.showFallbackClose`).
    ///
    /// It sits on top of any paywall, so it is the SDK's close button (``FlowCloseButton``), the
    /// one the loading state shows, placed as there: in the top trailing corner of the safe area.
    /// Its appearance is light or dark by what the flow draws under it, which the controller reads
    /// as it reads what is under the status bar.
    @MainActor
    final class FlowFallbackClose: UIView {
        /// The touch target's side.
        static let size = FlowCloseButton.size
        /// How long it fades in or out, unless Reduce Motion is on.
        static let fadeDuration: TimeInterval = 0.2

        let button = FlowCloseButton()
        /// Answers the VoiceOver escape gesture while the button has the focus, as the flow does.
        var onEscape: (() -> Bool)?
        /// Whether it is shown, or on its way in.
        private(set) var shows = false

        init(onClose: @escaping @MainActor () -> Void) {
            super.init(frame: CGRect(x: 0, y: 0, width: Self.size, height: Self.size))
            button.frame = bounds
            button.autoresizingMask = [.flexibleWidth, .flexibleHeight]
            button.addAction(UIAction { _ in onClose() }, for: .primaryActionTriggered)
            addSubview(button)
            alpha = 0
            isHidden = true
            accessibilityElementsHidden = true
            isUserInteractionEnabled = false
        }

        @available(*, unavailable)
        required init?(coder: NSCoder) {
            fatalError("init(coder:) has not been implemented")
        }

        /// Shows or hides it: a brief fade when `animated`, unless Reduce Motion is on or it is
        /// not on screen, else at once.
        func show(_ shows: Bool, animated: Bool) {
            guard shows != self.shows else {
                return
            }
            self.shows = shows
            accessibilityElementsHidden = !shows
            isUserInteractionEnabled = shows
            layer.removeAllAnimations()
            guard animated, window != nil, !UIAccessibility.isReduceMotionEnabled else {
                alpha = shows ? 1 : 0
                isHidden = !shows
                return
            }
            isHidden = false
            UIView.animate(
                withDuration: Self.fadeDuration, delay: 0,
                options: [.beginFromCurrentState, .allowUserInteraction],
                animations: { self.alpha = shows ? 1 : 0 },
                completion: { [weak self] _ in
                    guard let self, !self.shows else {
                        return
                    }
                    self.isHidden = true
                })
        }

        /// Takes the appearance that stays legible over a light (`true`) or dark background.
        func setBackground(isLight: Bool) {
            overrideUserInterfaceStyle = isLight ? .light : .dark
        }

        override func accessibilityPerformEscape() -> Bool {
            return onEscape?() ?? false
        }

        /// Where it goes in a view of `bounds` with `safeArea`: the top trailing corner, the
        /// leading one in a layout running right to left.
        static func frame(in bounds: CGRect, safeArea: UIEdgeInsets, rightToLeft: Bool) -> CGRect {
            let inset = FlowCloseButton.trailingInset
            let x =
                rightToLeft
                ? bounds.minX + safeArea.left + inset
                : bounds.maxX - safeArea.right - inset - size
            return CGRect(
                x: x, y: bounds.minY + safeArea.top + FlowCloseButton.topInset, width: size, height: size)
        }
    }
#endif
