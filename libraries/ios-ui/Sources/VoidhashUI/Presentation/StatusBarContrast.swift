#if os(iOS)
    import UIKit

    /// Keeps the status bar readable over what a full-screen controller's view shows under it, as
    /// the Android renderer does over a flow: dark content over a light background, light content
    /// over a dark one.
    ///
    /// It reads what is shown, not what a screen declares: a colour, a gradient, an image, content
    /// scrolled under the bar, the loading state. The background under the bar is the average of
    /// what is shown there, over ``base`` where nothing is, and is light above a luminance of one
    /// half. The system's own choice follows light or dark mode on iOS 18 and earlier, not the
    /// paywall, so the style is always set from what is shown; where the system adapts to the
    /// content itself it reaches the same answer.
    ///
    /// It reads only when told that what is under the bar may have changed (``changed()``): at
    /// most once every ``sampleInterval``, once more after the last change, and never on its own.
    /// So a decorative animation elsewhere on the screen costs nothing.
    ///
    /// One reading is bounded by the size of the bar, not by the views: on screen, the render
    /// server draws the bar's strip of what it shows, at an eighth of its size, so video, Metal,
    /// blur and a screen mid-transition read as the end user sees them. Off screen, before the
    /// view's first appearance, its layers are drawn instead, which leaves out what only the
    /// render server draws (video, Metal, blur): those read as ``base``.
    ///
    /// The status bar takes the style only in apps whose status bar appearance is view-controller
    /// based, the default; an app that turned that off sets its status bar itself.
    @MainActor
    final class StatusBarContrast {
        /// How often at most what is under the status bar is read again while it changes.
        static let sampleInterval: TimeInterval = 0.1
        /// The size of the picture read, relative to the status bar's area.
        private static let sampleScale: CGFloat = 0.125

        /// The status bar style for what is shown now.
        private(set) var style: UIStatusBarStyle
        /// Called when ``style`` changed.
        var onChange: (() -> Void)?
        /// How many times what is shown was read.
        private(set) var samples = 0

        private weak var view: UIView?
        private let base: UIColor
        private let barArea: @MainActor (UIView) -> CGRect?
        private let now: () -> CFTimeInterval
        private var timer: Timer?
        private var sampledAt: CFTimeInterval = -.infinity

        /// - Parameters:
        ///   - view: The view whose content is read.
        ///   - base: What shows where `view` draws nothing.
        ///   - barArea: The status bar's area in `view`'s coordinates; `nil` when none is shown.
        init(
            view: UIView, base: UIColor = .black,
            barArea: @escaping @MainActor (UIView) -> CGRect?,
            now: @escaping () -> CFTimeInterval = CACurrentMediaTime
        ) {
            self.view = view
            self.base = base
            self.barArea = barArea
            self.now = now
            style = Self.style(forLuminance: Self.luminance(of: base))
        }

        /// Whether `luminance`, from `0` to `1`, takes dark content.
        static func isLight(_ luminance: Double) -> Bool {
            return luminance > 0.5
        }

        /// The style for a background of `luminance`.
        static func style(forLuminance luminance: Double) -> UIStatusBarStyle {
            return isLight(luminance) ? .darkContent : .lightContent
        }

        /// The status bar's area over the view now, in its coordinates.
        var area: CGRect? {
            return view.flatMap(barArea)
        }

        /// What is under the status bar may have changed: it is read once, within
        /// ``sampleInterval`` of the last reading. Changes meanwhile wait for the same reading.
        func changed() {
            guard timer == nil else {
                return
            }
            let wait = max(0, sampledAt + Self.sampleInterval - now())
            let timer = Timer(timeInterval: wait, repeats: false) { [weak self] _ in
                MainActor.assumeIsolated {
                    self?.timer = nil
                    self?.sample()
                }
            }
            // Common modes, so it also reads while a scroll tracks the touch.
            RunLoop.main.add(timer, forMode: .common)
            self.timer = timer
        }

        /// Drops a reading that is due.
        func stop() {
            timer?.invalidate()
            timer = nil
        }

        /// Reads what is under the status bar now and takes the style for it. Keeps the style
        /// when there is no bar or nothing could be read.
        func sample() {
            guard let view, view.bounds.width > 0, view.bounds.height > 0 else {
                return
            }
            sampledAt = now()
            samples += 1
            guard let area = barArea(view), let luminance = luminanceUnder(area, in: view) else {
                return
            }
            let next = Self.style(forLuminance: luminance)
            guard next != style else {
                return
            }
            style = next
            onChange?()
        }

        /// The average luminance of what is shown of `view` in `area` over ``base``, from a
        /// picture an eighth of its size; `nil` when the area is empty.
        private func luminanceUnder(_ area: CGRect, in view: UIView) -> Double? {
            let clipped = area.intersection(view.bounds)
            guard !clipped.isNull, clipped.width >= 1, clipped.height >= 1 else {
                return nil
            }
            let width = max(1, Int((clipped.width * Self.sampleScale).rounded(.up)))
            let height = max(1, Int((clipped.height * Self.sampleScale).rounded(.up)))
            guard
                let context = CGContext(
                    data: nil, width: width, height: height, bitsPerComponent: 8,
                    bytesPerRow: width * 4, space: CGColorSpace(name: CGColorSpace.sRGB)!,
                    bitmapInfo: CGImageAlphaInfo.premultipliedLast.rawValue)
            else {
                return nil
            }
            context.setFillColor(base.resolvedColor(with: view.traitCollection).cgColor)
            context.fill(CGRect(x: 0, y: 0, width: width, height: height))
            // UIKit's coordinates: the origin at the top left, the strip filling the picture.
            context.translateBy(x: 0, y: CGFloat(height))
            context.scaleBy(
                x: CGFloat(width) / clipped.width, y: -CGFloat(height) / clipped.height)
            context.translateBy(x: -clipped.minX, y: -clipped.minY)
            context.clip(to: clipped)
            if !drawShown(view, in: context) {
                // Not on screen yet: its layers, as `layerBlur` snapshots draw them, without the
                // text of a secure field.
                TextInputNodeView.withSecureTextHidden(in: view) {
                    view.layer.render(in: context)
                }
            }
            guard let data = context.data else {
                return nil
            }
            let pixels = data.bindMemory(to: UInt8.self, capacity: width * height * 4)
            var total = 0.0
            for index in 0..<(width * height) {
                let red = Double(pixels[index * 4])
                let green = Double(pixels[index * 4 + 1])
                let blue = Double(pixels[index * 4 + 2])
                total += (0.2126 * red + 0.7152 * green + 0.0722 * blue) / 255
            }
            return total / Double(width * height)
        }

        /// Draws what the render server last showed of `view` into `context`; `false` when it
        /// shows nothing of it, off screen.
        private func drawShown(_ view: UIView, in context: CGContext) -> Bool {
            guard view.window != nil else {
                return false
            }
            UIGraphicsPushContext(context)
            defer { UIGraphicsPopContext() }
            return view.drawHierarchy(in: view.bounds, afterScreenUpdates: false)
        }

        /// The luminance of `color`, from `0` (black) to `1` (white), over black for what is
        /// see-through.
        static func luminance(of color: UIColor) -> Double {
            var red: CGFloat = 0
            var green: CGFloat = 0
            var blue: CGFloat = 0
            var alpha: CGFloat = 0
            guard color.getRed(&red, green: &green, blue: &blue, alpha: &alpha) else {
                return 0
            }
            return Double(alpha * (0.2126 * red + 0.7152 * green + 0.0722 * blue))
        }

        /// The status bar's area over `view`, which fills `window` or is in it, in `view`'s
        /// coordinates; `nil` when none is shown, as in landscape on an iPhone. A view about to
        /// be presented full screen has no window yet: the window it will fill answers for it.
        static func statusBarArea(of view: UIView, in window: UIWindow?) -> CGRect? {
            guard let window,
                let frame = window.windowScene?.statusBarManager?.statusBarFrame,
                !frame.isEmpty
            else {
                return nil
            }
            let inWindow = window.convert(frame, from: nil)
            guard view.window === window else {
                return inWindow
            }
            return view.convert(inWindow, from: window)
        }
    }
#endif
