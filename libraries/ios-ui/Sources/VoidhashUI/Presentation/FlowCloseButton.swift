#if os(iOS)
    import UIKit

    /// The SDK's close button: an × on a round backing of the system's material, in a touch
    /// target, as the loading state shows it and as a flow shows it on a screen without a way out
    /// (``FlowFallbackClose``).
    ///
    /// It sits on any design, so it is drawn rather than the system's close button, which on
    /// iOS 26 is a bare glyph: a 30 pt disc of the system's glass there and of a thin blur before
    /// it, under the system close button's fill, so it reads over a photo as over a flat colour,
    /// with an × the size of the system's close glyph. Reduce Transparency and Increase Contrast reach it
    /// through the material and the system colours. Like the system's chrome it keeps its size
    /// with Dynamic Type, and shows itself in the large content viewer instead.
    ///
    /// VoiceOver reads it as the system's close button, in the app's language, with no
    /// translations of the SDK's own: its label is the one UIKit gives `UIButton(type: .close)`,
    /// which UIKit fills in only once assistive technology runs, and until then UIKit's own
    /// localized "Close".
    @MainActor
    final class FlowCloseButton: UIButton {
        /// The touch target's side.
        static let size: CGFloat = 44
        /// The disc's diameter.
        static let discDiameter: CGFloat = 30
        /// The distance from the safe area's trailing edge to the disc's.
        static let discTrailingMargin: CGFloat = 16
        /// The distance from the safe area's top edge to the disc's.
        static let discTopMargin: CGFloat = 11
        /// The touch target's distance from the safe area's trailing edge.
        static var trailingInset: CGFloat { discTrailingMargin - (size - discDiameter) / 2 }
        /// The touch target's distance from the safe area's top edge.
        static var topInset: CGFloat { discTopMargin - (size - discDiameter) / 2 }

        /// The backing.
        let disc: UIVisualEffectView
        /// The ×.
        let glyph: UIImageView
        /// The system's close button, kept for its label, which UIKit fills in only once
        /// assistive technology asks for it.
        private let systemClose = UIButton(type: .close)

        init() {
            disc = UIVisualEffectView(effect: Self.material())
            glyph = UIImageView(image: Self.glyphImage)
            super.init(frame: CGRect(x: 0, y: 0, width: Self.size, height: Self.size))
            disc.isUserInteractionEnabled = false
            disc.clipsToBounds = true
            disc.layer.cornerRadius = Self.discDiameter / 2
            disc.layer.cornerCurve = .circular
            #if compiler(>=6.2)
                if #available(iOS 26.0, *) {
                    disc.cornerConfiguration = .capsule()
                }
            #endif
            // The system close button's own fill over the material: a gray disc over white, a
            // lighter one over black, where the material alone would vanish into either.
            let fill = UIView(frame: disc.contentView.bounds)
            fill.autoresizingMask = [.flexibleWidth, .flexibleHeight]
            fill.backgroundColor = .tertiarySystemFill
            disc.contentView.addSubview(fill)
            glyph.tintColor = Self.glyphStyle.color
            glyph.contentMode = .center
            glyph.isUserInteractionEnabled = false
            addSubview(disc)
            addSubview(glyph)

            isPointerInteractionEnabled = true
            pointerStyleProvider = { button, _, _ in
                guard let button = button as? FlowCloseButton else {
                    return nil
                }
                let shape = UIPointerShape.roundedRect(button.disc.frame, radius: Self.discDiameter / 2)
                return UIPointerStyle(effect: .highlight(UITargetedPreview(view: button.disc)), shape: shape)
            }
            // As UIKit reads a button once assistive technology runs; set so that they hold
            // before it did.
            isAccessibilityElement = true
            accessibilityTraits = .button
            showsLargeContentViewer = true
            largeContentImage = UIImage(systemName: "xmark")
            addInteraction(UILargeContentViewerInteraction())
        }

        @available(*, unavailable)
        required init?(coder: NSCoder) {
            fatalError("init(coder:) has not been implemented")
        }

        /// The system's glass from iOS 26, else a thin blur.
        private static func material() -> UIVisualEffect {
            #if compiler(>=6.2)
                if #available(iOS 26.0, *) {
                    return UIGlassEffect(style: .regular)
                }
            #endif
            return UIBlurEffect(style: .systemThinMaterial)
        }

        /// The glyph's colour and weight: on glass, the label colour at the lighter weight the
        /// system's glass buttons draw their symbols in; else the system close button's.
        private static var glyphStyle: (color: UIColor, weight: UIImage.SymbolWeight) {
            #if compiler(>=6.2)
                if #available(iOS 26.0, *) {
                    return (.label, .semibold)
                }
            #endif
            return (.secondaryLabel, .bold)
        }

        /// An × the size of the system close button's, at a fixed size.
        private static var glyphImage: UIImage? {
            return UIImage(
                systemName: "xmark",
                withConfiguration: UIImage.SymbolConfiguration(pointSize: 15, weight: glyphStyle.weight))
        }

        override func layoutSubviews() {
            super.layoutSubviews()
            let disc = CGRect(
                x: bounds.midX - Self.discDiameter / 2, y: bounds.midY - Self.discDiameter / 2,
                width: Self.discDiameter, height: Self.discDiameter)
            // Its transform scales it while pressed; the frame stays put.
            self.disc.bounds = CGRect(origin: .zero, size: disc.size)
            self.disc.center = CGPoint(x: disc.midX, y: disc.midY)
            glyph.bounds = self.disc.bounds
            glyph.center = self.disc.center
        }

        /// Pressed, the disc dips and its glyph dims at once; let go, they come back briefly.
        override var isHighlighted: Bool {
            didSet {
                guard isHighlighted != oldValue else {
                    return
                }
                let pressed = { [self] in
                    let scale: CGFloat = isHighlighted ? 0.9 : 1
                    disc.transform = CGAffineTransform(scaleX: scale, y: scale)
                    glyph.transform = disc.transform
                    glyph.alpha = isHighlighted ? 0.5 : 1
                }
                guard !isHighlighted, window != nil, !UIAccessibility.isReduceMotionEnabled else {
                    pressed()
                    return
                }
                UIView.animate(
                    withDuration: 0.2, delay: 0, options: [.beginFromCurrentState, .allowUserInteraction],
                    animations: pressed)
            }
        }

        override var accessibilityLabel: String? {
            get {
                super.accessibilityLabel ?? systemClose.accessibilityLabel
                    ?? Bundle(for: UIView.self).localizedString(forKey: "Close", value: "Close", table: nil)
            }
            set { super.accessibilityLabel = newValue }
        }

        override var largeContentTitle: String? {
            get { super.largeContentTitle ?? accessibilityLabel }
            set { super.largeContentTitle = newValue }
        }
    }
#endif
