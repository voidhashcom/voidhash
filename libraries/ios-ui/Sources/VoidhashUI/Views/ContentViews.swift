#if os(iOS)
    import QuartzCore
    import UIKit

    /// Draws with Core Graphics above a node's decoration, which a view's own `draw(_:)`
    /// would paint under.
    final class DrawingView: UIView {
        var drawer: ((CGContext) -> Void)?

        override init(frame: CGRect) {
            super.init(frame: frame)
            contentMode = .redraw
            isOpaque = false
            isUserInteractionEnabled = false
        }

        @available(*, unavailable)
        required init?(coder: NSCoder) {
            fatalError("init(coder:) has not been implemented")
        }

        override func draw(_ rect: CGRect) {
            guard let context = UIGraphicsGetCurrentContext() else {
                return
            }
            drawer?(context)
        }
    }

    /// A `text` view: draws its paragraph with the same layout the core measured.
    final class TextNodeView: NodeView {
        /// The children of a text view are not shown.
        private let hiddenChildren = UIView()
        private let drawing = DrawingView()

        required init(id: Int32, kind: NodeKind, host: NodeHost?) {
            super.init(id: id, kind: kind, host: host)
            hiddenChildren.isHidden = true
            addSubview(drawing)
            addSubview(hiddenChildren)
            drawing.drawer = { [weak self] context in self?.drawText(in: context) }
        }

        override var contentHost: UIView {
            return hiddenChildren
        }

        override func hitTestChildren(_ point: CGPoint, with event: UIEvent?) -> UIView? {
            return nil
        }

        override var ownText: String? {
            return props["text"]?.string
        }

        override func refreshContent(_ change: Change) {
            guard change.touches(Self.textKeys) else {
                return
            }
            drawing.frame = CGRect(origin: .zero, size: nodeFrame.size)
            drawing.setNeedsDisplay()
            linkElements = nil
        }

        /// The props the paragraph is laid out and drawn from.
        private static let textKeys: Set<String> = [
            "text", "fontFamily", "fontSize", "fontWeight", "italic", "lineHeight",
            "letterSpacing", "textAlign", "color", "numberOfLines", "decoration", "textStroke",
            "textShadow", "textInsets", "textRuns",
        ]

        /// The `textRuns` prop: each run's style, and its press handler.
        private var runs: [(run: TextRun, onPress: UInt32?)] {
            return (props["textRuns"]?.array ?? []).compactMap { value in
                guard let start = value["start"]?.number, let end = value["end"]?.number,
                    start >= 0, end >= start, end <= Double(Int32.max)
                else {
                    return nil
                }
                let run = TextRun(
                    start: Int(start), end: Int(end),
                    weight: value["fontWeight"]?.number.map { UInt16(min(max($0, 1), 1000)) },
                    italic: value["italic"]?.bool,
                    color: value["color"]?.number.map { UInt32(clamping: Int($0)) },
                    underline: value["underline"]?.bool == true,
                    lineThrough: value["lineThrough"]?.bool == true)
                let press = value["onPress"]?.number.flatMap { handler in
                    handler >= 0 && handler <= Double(UInt32.max) ? UInt32(handler) : nil
                }
                return (run, press)
            }
        }

        /// The runs a tap or assistive technology presses.
        private var pressableRuns: [(range: Range<Int>, handler: UInt32)] {
            return runs.compactMap { entry in
                entry.onPress.map { (entry.run.start..<entry.run.end, $0) }
            }
        }

        // MARK: Pressed runs

        /// How opaque a pressed run draws, a share of its colour's own opacity: a link a touch
        /// is down on shows it is being pressed, as on the engine surface.
        static let pressedRunOpacity = 0.5

        /// How far from a link's glyphs a touch still presses it, in points, where it is over no
        /// character: a finger is wider than a glyph. The engine surface allows the same.
        static let linkSlop: CGFloat = 6

        /// A touch that went down on a pressable run: the run (its index in `runs`), and whether
        /// it is ignored, for going down while another touch held a link.
        private struct RunTouch {
            let run: Int
            let ignored: Bool
        }

        /// The touches that went down on a pressable run. Such a touch is the run's alone:
        /// nothing around the text hears it, so a button the text is in neither shows itself
        /// pressed nor takes the release.
        private var runTouches: [ObjectIdentifier: RunTouch] = [:]

        /// The text whose link a touch holds: one link is pressed at a time, and a touch going
        /// down on any link meanwhile, in this text or another, is ignored.
        private static weak var holdingLink: TextNodeView?

        /// The run drawn pressed: the one a touch went down on, while the touch is over it.
        private(set) var pressedRun: Int? {
            didSet {
                if pressedRun != oldValue {
                    drawing.setNeedsDisplay()
                }
            }
        }

        /// The run at `location` (in the view's coordinates) that takes presses, by its index in
        /// `runs`: the one holding the character under it, or, over no character, the one whose
        /// glyphs are nearest within ``linkSlop``.
        func pressableRun(at location: CGPoint) -> Int? {
            let runs = self.runs
            let box = textBox
            guard runs.contains(where: { $0.onPress != nil }), let layout = drawnLayout else {
                return nil
            }
            let point = CGPoint(x: location.x - box.minX, y: location.y - box.minY)
            let pressable = runs.indices.filter { runs[$0].onPress != nil }
            if let offset = layout.characterIndex(at: point, boxWidth: box.width) {
                return pressable.first { (runs[$0].run.start..<runs[$0].run.end).contains(offset) }
            }
            var nearest: (run: Int, distance: CGFloat)?
            for index in pressable {
                let run = runs[index].run
                for rect in layout.rects(for: run.start..<run.end, boxWidth: box.width) {
                    let dx = max(rect.minX - point.x, 0, point.x - rect.maxX)
                    let dy = max(rect.minY - point.y, 0, point.y - rect.maxY)
                    let distance = hypot(dx, dy)
                    if max(dx, dy) <= Self.linkSlop, distance < nearest?.distance ?? .infinity {
                        nearest = (index, distance)
                    }
                }
            }
            return nearest?.run
        }

        override func touchesBegan(_ touches: Set<UITouch>, with event: UIEvent?) {
            var others = Set<UITouch>()
            for touch in touches {
                guard let run = pressableRun(at: touch.location(in: self)) else {
                    others.insert(touch)
                    continue
                }
                let ignored = Self.holdingLink != nil
                runTouches[ObjectIdentifier(touch)] = RunTouch(run: run, ignored: ignored)
                if !ignored {
                    Self.holdingLink = self
                    pressedRun = run
                }
            }
            // Any other touch is the view's, or, when it takes none, the views' around it.
            if !others.isEmpty {
                super.touchesBegan(others, with: event)
            }
        }

        override func touchesMoved(_ touches: Set<UITouch>, with event: UIEvent?) {
            let others = touches.filter { runTouches[ObjectIdentifier($0)] == nil }
            for touch in touches {
                if let held = runTouches[ObjectIdentifier(touch)], !held.ignored {
                    let over = pressableRun(at: touch.location(in: self)) == held.run
                    pressedRun = over ? held.run : nil
                }
            }
            if !others.isEmpty {
                super.touchesMoved(others, with: event)
            }
        }

        override func touchesEnded(_ touches: Set<UITouch>, with event: UIEvent?) {
            let others = endRunTouches(touches, cancelled: false)
            if !others.isEmpty {
                super.touchesEnded(others, with: event)
            }
        }

        override func touchesCancelled(_ touches: Set<UITouch>, with event: UIEvent?) {
            let others = endRunTouches(touches, cancelled: true)
            if !others.isEmpty {
                super.touchesCancelled(others, with: event)
            }
        }

        /// A text leaving the window keeps no link held, which would leave every other link
        /// ignored.
        override func didMoveToWindow() {
            super.didMoveToWindow()
            if window == nil, !runTouches.isEmpty {
                runTouches.removeAll()
                pressedRun = nil
                if Self.holdingLink === self {
                    Self.holdingLink = nil
                }
            }
        }

        /// Ends the touches of `touches` that went down on a run, pressing the run when the one
        /// holding it is lifted over it; returns the others.
        private func endRunTouches(_ touches: Set<UITouch>, cancelled: Bool) -> Set<UITouch> {
            var others = Set<UITouch>()
            for touch in touches {
                guard let held = runTouches.removeValue(forKey: ObjectIdentifier(touch)) else {
                    others.insert(touch)
                    continue
                }
                // A tap: lifted over the run it went down on, not cancelled by a scroll.
                if !held.ignored, !cancelled,
                    pressableRun(at: touch.location(in: self)) == held.run,
                    let handler = runs[held.run].onPress
                {
                    host?.press(handler)
                }
            }
            if !runTouches.values.contains(where: { !$0.ignored }) {
                pressedRun = nil
                if Self.holdingLink === self {
                    Self.holdingLink = nil
                }
            }
            return others
        }

        // MARK: Accessibility

        /// The elements assistive technology sees while runs take presses, in reading order:
        /// each pressable run is a link of its own, and the text between them stays the view's,
        /// as parts that read and activate as the view (an author's label reads as one part,
        /// before the links). Built when first asked for after the text changed, so VoiceOver
        /// keeps its focus between batches.
        private var linkElements: [UIAccessibilityElement]?

        override var isAccessibilityElement: Bool {
            get { pressableRuns.isEmpty && accessibleElement }
            set {}
        }

        override var accessibilityElements: [Any]? {
            get {
                guard !pressableRuns.isEmpty else {
                    return nil
                }
                if let linkElements {
                    return linkElements
                }
                let elements = makeAccessibilityElements()
                linkElements = elements
                return elements
            }
            set {}
        }

        private func makeAccessibilityElements() -> [UIAccessibilityElement] {
            let text = (props["text"]?.string ?? "") as NSString
            let layout = drawnLayout
            let box = textBox
            /// The glyph boxes of `range`, in the view's coordinates.
            let rects = { (range: Range<Int>) -> [CGRect] in
                (layout?.rects(for: range, boxWidth: box.width) ?? []).map {
                    $0.offsetBy(dx: box.minX, dy: box.minY)
                }
            }
            var elements: [UIAccessibilityElement] = []
            let readsText = accessibleElement && props["accessibilityLabel"]?.string == nil
            /// The view's own text from `start` to `end`, as a part of the view.
            let addPart = { (start: Int, end: Int) in
                let content = text.substring(with: NSRange(location: start, length: end - start))
                    .trimmingCharacters(in: .whitespacesAndNewlines)
                guard !content.isEmpty else {
                    return
                }
                let part = TextParagraphElement(accessibilityContainer: self)
                part.view = self
                part.label = content
                part.isFirstPart = !elements.contains { $0 is TextParagraphElement }
                part.place(rects(start..<end), in: self)
                elements.append(part)
            }
            if accessibleElement, !readsText {
                let paragraph = TextParagraphElement(accessibilityContainer: self)
                paragraph.view = self
                paragraph.label = spokenText
                paragraph.isFirstPart = true
                paragraph.place([bounds], in: self)
                elements.append(paragraph)
            }
            var cursor = 0
            for run in pressableRuns.sorted(by: { $0.range.lowerBound < $1.range.lowerBound }) {
                let start = min(max(run.range.lowerBound, cursor), text.length)
                let end = min(run.range.upperBound, text.length)
                guard end > start else {
                    continue
                }
                let boxes = rects(start..<end)
                guard !boxes.isEmpty else {
                    continue
                }
                if readsText, start > cursor {
                    addPart(cursor, start)
                }
                let link = TextLinkElement(accessibilityContainer: self)
                link.view = self
                link.handler = run.handler
                link.accessibilityLabel = text.substring(
                    with: NSRange(location: start, length: end - start))
                link.accessibilityTraits = .link
                link.place(boxes, in: self)
                elements.append(link)
                cursor = end
            }
            if readsText, cursor < text.length {
                addPart(cursor, text.length)
            }
            return elements
        }

        /// Presses `handler` for assistive technology.
        fileprivate func pressRun(_ handler: UInt32) {
            host?.press(handler)
        }

        /// The paragraph's style as layout measured it.
        var textStyle: TextStyle {
            var style = TextStyle()
            style.family = props["fontFamily"]?.string ?? ""
            style.size = Float(props["fontSize"]?.number ?? 14)
            style.weight = UInt16(min(max(props["fontWeight"]?.number ?? 400, 1), 1000))
            style.italic = props["italic"]?.bool == true
            style.lineHeight = Float(props["lineHeight"]?.number ?? Double(style.size) * 1.2)
            style.letterSpacing = Float(props["letterSpacing"]?.number ?? 0)
            switch props["textAlign"]?.string {
            case "right": style.alignment = .right
            case "center": style.alignment = .center
            case "justify": style.alignment = .justify
            default: style.alignment = .left
            }
            if let lines = props["numberOfLines"]?.number, lines >= 1 {
                style.maxLines = UInt32(min(lines, Double(UInt32.max)))
            }
            style.runs = runs.map(\.run)
            return style
        }

        /// Where the text box sits in the bounds.
        var textBox: CGRect {
            let insets = props["textInsets"]?.numbers ?? []
            guard insets.count == 4 else {
                return bounds
            }
            return bounds.inset(
                by: UIEdgeInsets(top: insets[0], left: insets[3], bottom: insets[2], right: insets[1]))
        }

        private var paint: TextPaint {
            var paint = TextPaint()
            paint.color = DrawList.color(UInt32(clamping: Int(props["color"]?.number ?? 0xFF)))
            if let decoration = props["decoration"],
                decoration["underline"]?.bool == true || decoration["lineThrough"]?.bool == true
            {
                paint.decoration = TextPaint.Decoration(
                    underline: decoration["underline"]?.bool == true,
                    lineThrough: decoration["lineThrough"]?.bool == true,
                    color: decoration["color"]?.number.map { DrawList.color(UInt32(clamping: Int($0))) }
                        ?? paint.color,
                    style: decoration["style"]?.string.flatMap(TextPaint.Decoration.Style.init)
                        ?? .solid)
            }
            if let stroke = props["textStroke"], let width = stroke["width"]?.number, width > 0 {
                paint.stroke = TextPaint.Stroke(
                    width: CGFloat(width),
                    color: DrawList.color(UInt32(clamping: Int(stroke["color"]?.number ?? 0xFF))))
            }
            if let shadow = props["textShadow"], let color = shadow["color"]?.number {
                paint.shadow = TextPaint.Shadow(
                    color: DrawList.color(UInt32(clamping: Int(color))),
                    offset: CGSize(width: shadow["x"]?.number ?? 0, height: shadow["y"]?.number ?? 0),
                    blur: CGFloat(shadow["blur"]?.number ?? 0))
            }
            return paint
        }

        /// The layout the view draws: the one the core measured its text box from.
        var drawnLayout: TextLayout? {
            guard let host, let text = props["text"]?.string else {
                return nil
            }
            return host.textSystem.drawnLayout(
                text, style: textStyle, box: textBox.size, scale: host.displayScale)
        }

        private func drawText(in context: CGContext) {
            guard var layout = drawnLayout else {
                return
            }
            if let pressedRun, let host, let text = props["text"]?.string {
                // The same paragraph at the same width, its pressed run's colour faded.
                var style = textStyle
                if style.runs.indices.contains(pressedRun) {
                    let color = style.runs[pressedRun].color
                        ?? UInt32(clamping: Int(props["color"]?.number ?? 0xFF))
                    let alpha = (Double(color & 0xFF) * Self.pressedRunOpacity).rounded()
                    style.runs[pressedRun].color = (color & 0xFFFF_FF00) | UInt32(alpha)
                    layout = host.textSystem.layout(text, style: style, width: layout.wrapWidth)
                }
            }
            layout.draw(
                in: context, box: textBox, scale: host?.displayScale ?? 1, paint: paint)
        }
    }

    /// An `image` view: the loaded image in its resize mode, optionally tinted, clipped to the
    /// view's corners.
    final class ImageNodeView: NodeView {
        private let imageView = UIImageView()

        required init(id: Int32, kind: NodeKind, host: NodeHost?) {
            super.init(id: id, kind: kind, host: host)
            imageView.clipsToBounds = true
            imageView.isUserInteractionEnabled = false
            addSubview(imageView)
        }

        /// The image shown, `nil` while it loads.
        var shownImage: UIImage? {
            return imageView.image
        }

        override func refreshContent(_ change: Change) {
            guard change.touches(["source", "resizeMode", "tintColor", "cornerRadii"]) else {
                return
            }
            imageView.frame = CGRect(origin: .zero, size: nodeFrame.size)
            switch props["resizeMode"]?.string {
            case "cover": imageView.contentMode = .scaleAspectFill
            case "contain": imageView.contentMode = .scaleAspectFit
            case "center": imageView.contentMode = .center
            default: imageView.contentMode = .scaleToFill
            }
            NodeView.clip(imageView.layer, to: shape)
            showImage()
        }

        override func imageLoaded(_ url: String) {
            if props["source"]?.string == url {
                showImage()
            }
        }

        private var bottomEdge: (image: UIImage, shown: CGRect, edge: CGRect, color: CGColor?)?

        /// The average colour of the picture along the edge.
        override func colorAlongBottom(of area: NodeView) -> CGColor? {
            let fill = super.colorAlongBottom(of: area)
            guard let image = imageView.image, props["tintColor"] == nil, image.size.width > 0,
                image.size.height > 0
            else {
                return fill
            }
            let edge = convert(
                CGRect(x: 0, y: area.bounds.maxY - 1, width: area.bounds.width, height: 1), from: area)
            var size = bounds.size
            let scales = (size.width / image.size.width, size.height / image.size.height)
            switch imageView.contentMode {
            case .scaleToFill: break
            case .center: size = image.size
            case let mode:
                let scale =
                    mode == .scaleAspectFill ? max(scales.0, scales.1) : min(scales.0, scales.1)
                size = CGSize(width: image.size.width * scale, height: image.size.height * scale)
            }
            let shown = CGRect(
                x: bounds.midX - size.width / 2, y: bounds.midY - size.height / 2,
                width: size.width, height: size.height)
            // A picture that leaves the edge free shows what is beneath it there.
            guard shown.insetBy(dx: -0.5, dy: -0.5).contains(edge) else {
                return fill
            }
            if bottomEdge?.image !== image || bottomEdge?.shown != shown || bottomEdge?.edge != edge {
                bottomEdge = (image, shown, edge, Self.average(of: image, in: shown, along: edge))
            }
            return BoxDecoration.color(bottomEdge?.color, over: fill)
        }

        /// The average colour in `edge` of `image` drawn in `frame`, of samples along the edge: drawn
        /// into a single pixel, a wide picture is not averaged.
        private static func average(of image: UIImage, in frame: CGRect, along edge: CGRect) -> CGColor? {
            let samples = 64
            guard edge.width > 0, let space = CGColorSpace(name: CGColorSpace.sRGB),
                let context = CGContext(
                    data: nil, width: samples, height: 1, bitsPerComponent: 8, bytesPerRow: samples * 4,
                    space: space, bitmapInfo: CGImageAlphaInfo.premultipliedLast.rawValue)
            else {
                return nil
            }
            context.interpolationQuality = .high
            context.translateBy(x: 0, y: 1)
            context.scaleBy(x: CGFloat(samples) / edge.width, y: -1 / edge.height)
            context.translateBy(x: -edge.minX, y: -edge.minY)
            UIGraphicsPushContext(context)
            image.draw(in: frame)
            UIGraphicsPopContext()
            guard let data = context.data else {
                return nil
            }
            let pixels = UnsafeRawBufferPointer(start: data, count: samples * 4)
            let sums = (0..<4).map { channel in
                stride(from: channel, to: pixels.count, by: 4).reduce(CGFloat(0)) { $0 + CGFloat(pixels[$1]) }
            }
            guard sums[3] > 0 else {
                return nil
            }
            return CGColor(
                srgbRed: sums[0] / sums[3], green: sums[1] / sums[3], blue: sums[2] / sums[3],
                alpha: sums[3] / CGFloat(255 * samples))
        }

        private func showImage() {
            guard let url = props["source"]?.string, let image = host?.image(for: url) else {
                imageView.image = nil
                return
            }
            if let tint = props["tintColor"]?.number {
                imageView.image = image.withRenderingMode(.alwaysTemplate)
                imageView.tintColor = UIColor(cgColor: DrawList.color(UInt32(clamping: Int(tint))))
            } else {
                imageView.image = image
            }
        }
    }

    /// A `path` view: SVG path data stretched from its view box to the frame, filled or
    /// stroked, with its stroke's caps and joins, and trimmed to part of its outline.
    ///
    /// Style transitions change the colour, width and trim on every frame, so the geometry is
    /// parsed and measured once per path, view box and size, and a trim only cuts the measured
    /// outline.
    final class PathNodeView: NodeView {
        private let shapeLayer = CAShapeLayer()
        private var parsed: (data: String, path: CGPath)?
        /// The path stretched to the frame, measured for trimming when first trimmed.
        private var outline: PathOutline?

        required init(id: Int32, kind: NodeKind, host: NodeHost?) {
            super.init(id: id, kind: kind, host: host)
            layer.addSublayer(shapeLayer)
        }

        /// The path the view draws, in its own coordinates.
        var shownPath: CGPath? {
            return shapeLayer.path
        }

        override func refreshContent(_ change: Change) {
            if change.touches(["path", "viewBox"]) || outline == nil {
                let data = props["path"]?.string ?? ""
                let path: CGPath
                if let parsed, parsed.data == data {
                    path = parsed.path
                } else {
                    path = SVGPath.parse(data)
                    parsed = (data, path)
                }
                let size = nodeFrame.size
                let viewBox = props["viewBox"]?.numbers ?? []
                let scaleX = viewBox.count == 2 && viewBox[0] > 0 ? size.width / viewBox[0] : 1
                let scaleY = viewBox.count == 2 && viewBox[1] > 0 ? size.height / viewBox[1] : 1
                var scale = CGAffineTransform(scaleX: scaleX, y: scaleY)
                shapeLayer.frame = CGRect(origin: .zero, size: size)
                outline = PathOutline(path.copy(using: &scale) ?? path)
            }
            if change.touches(["path", "viewBox", "pathTrimStart", "pathTrimEnd"]), let outline {
                let start = props["pathTrimStart"]?.number
                let end = props["pathTrimEnd"]?.number
                if start != nil || end != nil {
                    shapeLayer.path = outline.trimmed(
                        from: CGFloat(min(max(start ?? 0, 0), 1)),
                        to: CGFloat(min(max(end ?? 1, 0), 1)))
                } else {
                    shapeLayer.path = outline.path
                }
            }
            let color = DrawList.color(UInt32(clamping: Int(props["pathColor"]?.number ?? 0xFF)))
            if props["pathStyle"]?.string == "stroke" {
                shapeLayer.fillColor = nil
                shapeLayer.strokeColor = color
                shapeLayer.lineWidth = CGFloat(props["pathStrokeWidth"]?.number ?? 1)
                switch props["pathStrokeCap"]?.string {
                case "round": shapeLayer.lineCap = .round
                case "square": shapeLayer.lineCap = .square
                default: shapeLayer.lineCap = .butt
                }
                switch props["pathStrokeJoin"]?.string {
                case "round": shapeLayer.lineJoin = .round
                case "bevel": shapeLayer.lineJoin = .bevel
                default: shapeLayer.lineJoin = .miter
                }
            } else {
                shapeLayer.fillColor = color
                shapeLayer.strokeColor = nil
            }
        }
    }

    /// A `scrollView`: UIKit scrolls the subviews, which are placed in content coordinates.
    final class ScrollNodeView: NodeView, UIScrollViewDelegate {
        final class PageScrollView: UIScrollView {
            weak var owner: ScrollNodeView?

            override func gestureRecognizerShouldBegin(_ gesture: UIGestureRecognizer) -> Bool {
                if gesture === panGestureRecognizer, let owner, owner.pages != nil {
                    let v = panGestureRecognizer.velocity(in: self)
                    let delta = panGestureRecognizer.translation(in: self)
                    let slop = owner.pages?.stops.slop ?? 0
                    let direction = max(abs(delta.x), abs(delta.y)) >= slop ? delta : v
                    if owner.horizontal ? abs(direction.x) <= abs(direction.y) : abs(direction.y) <= abs(direction.x) {
                        return false
                    }
                }
                return super.gestureRecognizerShouldBegin(gesture)
            }

            override func accessibilityScroll(_ direction: UIAccessibilityScrollDirection) -> Bool {
                guard let owner, let pages = owner.pages else { return super.accessibilityScroll(direction) }
                switch direction {
                case .next: return owner.page(forward: true)
                case .previous: return owner.page(forward: false)
                case .left where owner.horizontal, .right where owner.horizontal:
                    return owner.page(forward: (direction == .left) != pages.stops.reversed)
                case .up where !owner.horizontal, .down where !owner.horizontal: return owner.page(forward: direction == .up)
                default: return false
                }
            }

            override var keyCommands: [UIKeyCommand]? {
                guard let owner, owner.pages != nil else { return super.keyCommands }
                let keys = owner.horizontal ? [UIKeyCommand.inputLeftArrow, UIKeyCommand.inputRightArrow]
                    : [UIKeyCommand.inputUpArrow, UIKeyCommand.inputDownArrow]
                return keys.map { UIKeyCommand(input: $0, modifierFlags: [], action: #selector(step(_:))) }
            }

            @objc private func step(_ command: UIKeyCommand) {
                let next = command.input == UIKeyCommand.inputRightArrow || command.input == UIKeyCommand.inputDownArrow
                _ = owner?.page(forward: next != (owner?.pages?.stops.reversed == true))
            }
        }

        let scrollView = PageScrollView()
        private var horizontal: Bool { props["scrollDirection"]?.string == "horizontal" }
        var scrollsHorizontally: Bool { horizontal }
        /// Whether it scrolls now. One that scrolls only when needed is a plain view while its
        /// content fits: it doesn't move, clip, or take a touch.
        var scrolls: Bool { props["scrolls"]?.bool != false }
        /// Whether the content is at its start: at the left or the top, or pulled past it.
        var atStart: Bool {
            return (horizontal ? scrollView.contentOffset.x : scrollView.contentOffset.y) <= 0.5
        }
        /// Whether the content is at its end, as content that fits always is.
        var atEnd: Bool {
            let hidden =
                horizontal
                ? scrollView.contentSize.width - scrollView.bounds.maxX
                : scrollView.contentSize.height - scrollView.bounds.maxY
            return hidden <= 0.5
        }
        private var pageAxisHorizontal = false
        private(set) var pages: PageMotion?
        private(set) var offset = 0.0
        private(set) var progress = 0.0
        private(set) var velocity = 0.0
        private var lastTime: CFTimeInterval?
        var onPageSettled: ((Int32) -> Void)?
        var onScrollSample: ((ScrollNodeView) -> Void)?

        func cancelPageMotion() {
            guard let current = pages else { return }
            pages?.target = nil
            scrollView.setContentOffset(position(current.index, in: current), animated: false)
            velocity = 0
            lastTime = nil
        }

        private func position(_ index: Int, in pages: PageMotion) -> CGPoint {
            let value = pages.stops.logical(pages.stops.offsets[index])
            return horizontal ? CGPoint(x: value, y: 0) : CGPoint(x: 0, y: value)
        }

        @discardableResult
        func page(forward: Bool) -> Bool {
            guard let pages else { return false }
            let index = pages.index + (forward ? 1 : -1)
            guard pages.stops.keys.indices.contains(index) else { return false }
            snap(index)
            return true
        }

        private func snap(_ index: Int) {
            pages?.target = index
            guard let pages else { return }
            let point = position(index, in: pages)
            let animate = !UIAccessibility.isReduceMotionEnabled && point != scrollView.contentOffset
            scrollView.setContentOffset(point, animated: animate)
            if !animate { finishPage() }
        }

        private func finishPage() {
            velocity = 0
            lastTime = nil
            let key = pages?.finish(at: offset)
            onScrollSample?(self)
            if let key {
                onPageSettled?(key)
                UIAccessibility.post(notification: .pageScrolled, argument: nil)
            }
        }

        func scrollViewWillBeginDragging(_ scrollView: UIScrollView) {
            pages?.target = nil
            lastTime = nil
        }

        func scrollViewWillEndDragging(_ scrollView: UIScrollView, withVelocity velocity: CGPoint,
            targetContentOffset target: UnsafeMutablePointer<CGPoint>) {
            guard let current = pages else { return }
            let speed = (horizontal ? velocity.x : velocity.y) * 1000 * (current.stops.reversed ? -1 : 1)
            let index = current.stops.release(from: current.index, offset: offset, velocity: speed)
            pages?.target = index
            target.pointee = position(index, in: current)
        }

        func scrollViewDidEndDragging(_ scrollView: UIScrollView, willDecelerate decelerate: Bool) {
            guard let pages else {
                if !decelerate { finishPage() }
                return
            }
            if scrollView.panGestureRecognizer.state == .cancelled {
                snap(pages.index)
            } else if !decelerate || UIAccessibility.isReduceMotionEnabled {
                snap(pages.target ?? pages.index)
            }
        }

        func scrollViewDidEndDecelerating(_ scrollView: UIScrollView) { finishPage() }
        func scrollViewDidEndScrollingAnimation(_ scrollView: UIScrollView) { finishPage() }

        override func released() {
            scrollView.delegate = nil
            onPageSettled = nil
            onScrollSample = nil
            pages = nil
        }

        required init(id: Int32, kind: NodeKind, host: NodeHost?) {
            super.init(id: id, kind: kind, host: host)
            scrollView.contentInsetAdjustmentBehavior = .never
            scrollView.clipsToBounds = true
            scrollView.delegate = self
            scrollView.owner = self
            addSubview(scrollView)
        }

        func scrollViewDidScroll(_ scrollView: UIScrollView) {
            let point = horizontal ? scrollView.contentOffset.x : scrollView.contentOffset.y
            let next = pages?.stops.logical(point) ?? point
            let now = CACurrentMediaTime()
            if let lastTime, now > lastTime { velocity = (next - offset) / (now - lastTime) }
            lastTime = now
            offset = next
            let maximum = horizontal ? scrollView.contentSize.width - scrollView.bounds.width
                : scrollView.contentSize.height - scrollView.bounds.height
            progress = maximum > 0 ? min(1, max(0, next / maximum)) : 0
            onScrollSample?(self)
            host?.scrolled(self)
        }

        override var contentHost: UIView {
            return scrollView
        }

        override var clipsWithContainer: Bool {
            return false
        }

        override func refreshContent(_ change: Change) {
            let size = nodeFrame.size
            scrollView.frame = CGRect(origin: .zero, size: size)
            let scrolls = self.scrolls
            scrollView.isScrollEnabled = scrolls
            scrollView.clipsToBounds = scrolls
            if scrolls {
                NodeView.clip(scrollView.layer, to: shape)
            } else {
                scrollView.layer.cornerRadius = 0
                scrollView.layer.mask = nil
                if scrollView.contentOffset != .zero {
                    scrollView.setContentOffset(.zero, animated: false)
                }
            }
            let content = props["contentSize"]?.numbers ?? []
            let width = content.count == 2 ? CGFloat(content[0]) : 0
            let height = content.count == 2 ? CGFloat(content[1]) : 0
            let horizontal = props["scrollDirection"]?.string == "horizontal"
            // Only the scroll direction scrolls.
            scrollView.contentSize =
                horizontal ? CGSize(width: width, height: size.height) : CGSize(width: size.width, height: height)
            scrollView.alwaysBounceVertical = scrolls && !horizontal
            scrollView.alwaysBounceHorizontal = scrolls && horizontal
            let indicator = props["showsIndicator"]?.bool ?? true
            scrollView.showsVerticalScrollIndicator = !horizontal && indicator
            scrollView.showsHorizontalScrollIndicator = horizontal && indicator
            let stops = props["pageStops"].flatMap(PageStops.init)
            if stops != pages?.stops || (stops != nil && horizontal != pageAxisHorizontal) {
                pageAxisHorizontal = horizontal
                scrollView.panGestureRecognizer.isEnabled = false
                scrollView.panGestureRecognizer.isEnabled = true
                let key = pages?.key
                pages = stops.map { PageMotion($0, keeping: key) }
                scrollView.isDirectionalLockEnabled = pages != nil
                scrollView.decelerationRate = pages == nil ? .normal : .fast
                if let pages {
                    scrollView.setContentOffset(position(pages.index, in: pages), animated: false)
                    offset = pages.stops.offsets[pages.index]
                    progress = pages.stops.maximum > 0 ? offset / pages.stops.maximum : 0
                    velocity = 0
                    lastTime = nil
                }
            }
        }

        override func hitTestChildren(_ point: CGPoint, with event: UIEvent?) -> UIView? {
            guard scrolls else { return super.hitTestChildren(point, with: event) }
            let local = scrollView.convert(point, from: self)
            guard scrollView.point(inside: local, with: event) else {
                return nil
            }
            for child in childNodes.reversed() where child.superview != nil {
                if let hit = child.hitTest(child.convert(point, from: self), with: event) {
                    return hit
                }
            }
            // Touches between the subviews still scroll, unless they are for what is under it.
            return pointerEvents == "box-none" ? nil : scrollView
        }
    }

    /// Part of a text view's own text, beside its links: it reads its stretch of the text
    /// (or the view's label), and activates as the view would. The first part also carries the
    /// view's hint and value, so they are read once.
    final class TextParagraphElement: TextPartElement {
        weak var view: TextNodeView?
        var label: String?
        var isFirstPart = false

        override var accessibilityLabel: String? {
            get { label }
            set {}
        }

        override var accessibilityHint: String? {
            get { isFirstPart ? view?.props["accessibilityHint"]?.string : nil }
            set {}
        }

        override var accessibilityValue: String? {
            get {
                guard isFirstPart else {
                    return nil
                }
                return NodeView.value(
                    view?.props["accessibilityValue"], state: view?.props["accessibilityState"])
            }
            set {}
        }

        override var accessibilityTraits: UIAccessibilityTraits {
            get {
                NodeView.traits(
                    role: view?.props["accessibilityRole"]?.string,
                    state: view?.props["accessibilityState"])
            }
            set {}
        }

        override func accessibilityActivate() -> Bool {
            return view?.accessibilityActivate() ?? false
        }
    }

    /// A text run with its own press handler, as a link.
    final class TextLinkElement: TextPartElement {
        weak var view: TextNodeView?
        var handler: UInt32 = 0

        override func accessibilityActivate() -> Bool {
            guard let view else {
                return false
            }
            view.pressRun(handler)
            return true
        }
    }

    /// An element framed by the glyph boxes of a stretch of text, several when it wraps.
    class TextPartElement: UIAccessibilityElement {
        /// The boxes in the container view's coordinates, one per line the stretch reaches.
        private(set) var rects: [CGRect] = []
        private weak var container: UIView?

        func place(_ rects: [CGRect], in container: UIView) {
            self.rects = rects
            self.container = container
            accessibilityFrameInContainerSpace = rects.dropFirst().reduce(rects.first ?? .zero) {
                $0.union($1)
            }
        }

        override var accessibilityPath: UIBezierPath? {
            get {
                guard let container, rects.count > 1 else {
                    return nil
                }
                let path = UIBezierPath()
                for rect in rects {
                    path.append(UIBezierPath(rect: rect))
                }
                return UIAccessibility.convertToScreenCoordinates(path, in: container)
            }
            set {}
        }
    }
#endif

import Foundation

/// The core supplies the release thresholds, logical direction and every stop.
struct PageStops: Equatable {
    let distance: Double
    let speed: Double
    let slop: Double
    let maximum: Double
    let reversed: Bool
    let keys: [Int32]
    let offsets: [Double]

    init?(_ value: PropValue) {
        guard let a = value.numbers, (7...205).contains(a.count), !a.count.isMultiple(of: 2),
            a[0] > 0, a[1] > 0, a[2] > 0, a[3] >= 0, a[4] == 0 || a[4] == 1
        else { return nil }
        distance = a[0]
        speed = a[1]
        slop = a[2]
        maximum = a[3]
        reversed = a[4] == 1
        var ids: [Int32] = []
        var positions: [Double] = []
        for i in stride(from: 5, to: a.count, by: 2) {
            guard let id = Int32(exactly: a[i]), id != 0, !ids.contains(id),
                a[i+1] >= 0, a[i+1] <= maximum, a[i+1] > (positions.last ?? -1)
            else { return nil }
            ids.append(id)
            positions.append(a[i+1])
        }
        keys = ids
        offsets = positions
    }

    func logical(_ value: Double) -> Double { reversed ? maximum - value : value }

    func release(from index: Int, offset: Double, velocity: Double) -> Int {
        let delta = offset - offsets[index]
        guard abs(delta) >= distance || (abs(velocity) >= speed && velocity * delta >= 0) else {
            return index
        }
        return (delta == 0 ? velocity : delta) > 0 ? min(index + 1, keys.count - 1) : max(index - 1, 0)
    }
}

/// Committing a page requires the actual end offset, even after interruption.
struct PageMotion {
    let stops: PageStops
    private(set) var index: Int
    var target: Int?
    var key: Int32 { stops.keys[index] }

    init(_ stops: PageStops, keeping key: Int32?) {
        self.stops = stops
        index = key.flatMap { stops.keys.firstIndex(of: $0) } ?? 0
    }

    mutating func finish(at offset: Double) -> Int32? {
        guard let target, abs(stops.offsets[target] - offset) <= 0.5 else { return nil }
        self.target = nil
        guard index != target else { return nil }
        index = target
        return key
    }
}
