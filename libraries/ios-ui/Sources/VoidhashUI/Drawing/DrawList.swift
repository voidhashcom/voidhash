import CoreGraphics
import CoreText
import Foundation

/// Draws legacy and versioned canvas lists with Core Graphics.
///
/// The context is in the canvas's logical pixels with the origin at its top-left corner and y
/// pointing down. Opacity (`op 12`) multiplies into colours and images and is saved and restored
/// with the graphics state. Legacy lists retain their open-save behaviour. Versioned lists
/// are validated before any CGContext mutation.
package enum DrawList {
    static let lineBreaks = CharacterSet(charactersIn: "\r\n\u{2028}\u{2029}")

    /// A delta is accepted only against this exact committed drawing. A
    /// rejected patch causes the existing batch recovery to ask for a snapshot.
    struct Mask {
        var list: [UInt8]
        let images: [String]
        let generation: UInt64
        var revision: UInt64
        let tiles: Range<Int>

        mutating func patch(_ bytes: [UInt8]) throws {
            var reader = ByteReader(bytes.dropFirst(3))
            guard bytes.prefix(2) == list.prefix(2), reader.u64() == generation, reader.u64() == revision,
                revision < .max, let next = reader.u64(), next == revision + 1,
                let count = reader.u16(), (1...512).contains(count)
            else { throw OperationBatchError.invalid }
            var updated = list
            var end = 0
            for _ in 0..<count {
                guard let offset = reader.u16(), Int(offset) >= end,
                    let length = reader.u16(), length > 0,
                    Int(offset) + Int(length) <= tiles.count,
                    let values = reader.take(Int(length)), values.allSatisfy({ $0 <= 1 })
                else { throw OperationBatchError.invalid }
                end = Int(offset) + Int(length)
                updated.replaceSubrange(
                    (tiles.lowerBound + Int(offset))..<(tiles.lowerBound + end), with: values)
            }
            guard reader.remaining == 0 else { throw OperationBatchError.invalid }
            updated.replaceSubrange((tiles.lowerBound - 8)..<tiles.lowerBound, with: bytes[19..<27])
            revision = next
            list = updated
        }
    }

    /// The core flattens curves once. No platform tessellator ever sees a
    /// control point, and no prefix is drawn until the whole list is valid.
    private struct PaintReader {
        var reader: ByteReader
        var operations = 0
        var segments = 0
        var matrix = CGAffineTransform.identity
        var clips = 0
        var replay = false
        let invalid = OperationBatchError.invalid

        mutating func number(_ limit: CGFloat = 100000) throws -> CGFloat {
            guard let value = reader.f32(), value.isFinite, abs(CGFloat(value)) <= limit else {
                throw invalid
            }
            return CGFloat(value)
        }

        mutating func word() throws -> UInt32 {
            guard let value = reader.u32() else { throw invalid }
            return value
        }

        mutating func point() throws -> CGPoint {
            try CGPoint(x: number(), y: number())
        }

        func check(_ p: CGPoint, padding: CGFloat = 0) throws {
            if replay { return }
            let q = p.applying(matrix)
            guard abs(q.x) + padding * hypot(matrix.a, matrix.c) <= 100000,
                abs(q.y) + padding * hypot(matrix.b, matrix.d) <= 100000
            else { throw invalid }
        }

        mutating func rect(positive: Bool) throws -> CGRect {
            let p = try point()
            let w = try number()
            let h = try number()
            guard w >= 0, h >= 0, !positive || (w > 0 && h > 0) else { throw invalid }
            let right = CGFloat(Float(p.x) + Float(w))
            let bottom = CGFloat(Float(p.y) + Float(h))
            try check(p)
            try check(CGPoint(x: right, y: p.y))
            try check(CGPoint(x: p.x, y: bottom))
            try check(CGPoint(x: right, y: bottom))
            return CGRect(x: p.x, y: p.y, width: w, height: h)
        }

        mutating func path(_ context: CGContext?, alpha: CGFloat) throws {
            let path = context == nil ? nil : CGMutablePath()
            var points: [CGPoint] = []
            var open = false
            var empty = false
            var implicit = 0
            while let code = reader.u8() {
                operations += 1
                guard clips <= 16, operations <= 2048 else { throw invalid }
                switch code {
                case 15:
                    guard !empty else { throw invalid }
                    if open { implicit += 1 }
                    let p = try point()
                    path?.move(to: p)
                    points.append(p)
                    open = true
                    empty = true
                case 26:
                    let count = try word()
                    guard open, count > 0, Int(count) + segments <= 8192 else { throw invalid }
                    segments += Int(count)
                    for _ in 0..<count {
                        let p = try point()
                        points.append(p)
                        path?.addLine(to: p)
                    }
                    empty = false
                case 20:
                    guard open, !empty, segments < 8192 else { throw invalid }
                    segments += 1
                    path?.closeSubpath()
                    open = false
                case 21, 22, 24:
                    guard !points.isEmpty, !empty else { throw invalid }
                    let rgba = code == 24 ? 0 : try word()
                    if code == 22 {
                        let width = try number()
                        let cap = try word()
                        let join = try word()
                        guard width > 0, cap <= 2, join <= 2 else { throw invalid }
                        for p in points { try check(p, padding: width * (join == 0 ? 2 : 1)) }
                        context?.setStrokeColor(DrawList.color(rgba, alpha))
                        context?.setLineWidth(width)
                        context?.setMiterLimit(4)
                        context?.setLineCap([CGLineCap.butt, .round, .square][Int(cap)])
                        context?.setLineJoin([CGLineJoin.miter, .round, .bevel][Int(join)])
                        if let path { context?.addPath(path) }
                        context?.strokePath()
                    } else {
                        segments += implicit + (open ? 1 : 0)
                        let rule = try word()
                        guard rule <= 1, segments <= 8192 else { throw invalid }
                        for p in points { try check(p) }
                        if let path { context?.addPath(path) }
                        if code == 24 {
                            clips += 1
                            context?.clip(using: rule == 1 ? .evenOdd : .winding)
                        } else {
                            context?.setFillColor(DrawList.color(rgba, alpha))
                            context?.fillPath(using: rule == 1 ? .evenOdd : .winding)
                        }
                    }
                    return
                default: throw invalid
                }
            }
            throw invalid
        }

        mutating func mask(_ list: [UInt8], images: [String], context: CGContext?) throws -> Mask {
            let cols = Int(try word())
            let rows = Int(try word())
            let box = try rect(positive: true)
            guard (1...256).contains(cols), (1...256).contains(rows), cols * rows <= 4096,
                let generation = reader.u64(), let revision = reader.u64(),
                let tiles = reader.take(cols * rows), tiles.allSatisfy({ $0 <= 1 })
            else { throw invalid }
            if let context {
                let path = CGMutablePath()
                for (i, tile) in tiles.enumerated() where tile == 0 {
                    let x = i % cols
                    let y = i / cols
                    let w = box.width / CGFloat(cols)
                    let h = box.height / CGFloat(rows)
                    path.addRect(
                        CGRect(
                            x: box.minX + CGFloat(x) * w, y: box.minY + CGFloat(y) * h, width: w,
                            height: h))
                }
                if path.isEmpty {
                    context.clip(to: .zero)
                } else {
                    context.addPath(path)
                    context.clip()
                }
            }
            return Mask(
                list: list, images: images, generation: generation, revision: revision,
                tiles: tiles.indices
            )
        }

        mutating func validate(_ list: [UInt8], images: [String], imageCount: Int) throws -> Mask? {
            guard list.count <= 131090, reader.u8() == 0, let version = reader.u8(), version == 2 || version == 3 else { throw invalid }
            var stack: [(CGAffineTransform, Int)] = []
            var mask: Mask?
            var weighted = false
            while let code = reader.u8() {
                operations += 1
                guard clips <= 16, operations <= 2048 else { throw invalid }
                if code == 5 || code == 13 {
                    guard let image = reader.u16(), Int(image) < imageCount else { throw invalid }
                }
                switch code {
                case 1, 2, 5:
                    let box = try rect(positive: false)
                    if code == 2 {
                        let r = try number()
                        guard r >= 0, r <= min(box.width, box.height) / 2 else { throw invalid }
                    }
                    if code == 5 {
                        guard try number(1) >= 0 else { throw invalid }
                    } else {
                        _ = try word()
                    }
                case 3:
                    let p = try point()
                    let r = try number()
                    guard r >= 0 else { throw invalid }
                    try check(p, padding: r)
                    _ = try word()
                case 4:
                    let a = try point()
                    let b = try point()
                    let w = try number()
                    guard w > 0 else { throw invalid }
                    try check(a, padding: w / 2)
                    try check(b, padding: w / 2)
                    _ = try word()
                case 6, 27:
                    let p = try point()
                    let size = try number()
                    try check(p, padding: size)
                    _ = try word()
                    if code == 27 {
                        weighted = true
                        let weight = try word()
                        guard version == 3, (100...900).contains(weight), weight % 100 == 0 else { throw invalid }
                    }
                    guard size >= 1, let length = reader.u16(),
                        let bytes = reader.take(Int(length)),
                        let text = String(bytes: bytes, encoding: .utf8),
                        text.rangeOfCharacter(from: DrawList.lineBreaks) == nil
                    else { throw invalid }
                case 7:
                    guard stack.count < 16 else { throw invalid }
                    stack.append((matrix, clips))
                case 8:
                    guard let saved = stack.popLast() else { throw invalid }
                    (matrix, clips) = saved
                case 9:
                    matrix = try matrix.translatedBy(x: number(), y: number())
                    try check(.zero)
                case 10:
                    matrix = try matrix.rotated(by: number(.greatestFiniteMagnitude))
                case 11:
                    matrix = try matrix.scaledBy(x: number(1000), y: number(1000))
                case 12:
                    guard try number(1) >= 0 else { throw invalid }
                case 13:
                    let count = Int(try word())
                    operations += count
                    guard (1...500).contains(count), operations <= 2048 else { throw invalid }
                    for _ in 0..<count {
                        let p = try point()
                        let size = try number()
                        _ = try number(.greatestFiniteMagnitude)
                        guard size >= 0, try number(1) >= 0 else { throw invalid }
                        try check(p, padding: CGFloat(Float(size) * (1 / Float(2).squareRoot())))
                    }
                case 14: try path(nil, alpha: 1)
                case 23:
                    clips += 1
                    _ = try rect(positive: true)
                case 25:
                    clips += 1
                    guard mask == nil else { throw invalid }
                    mask = try self.mask(list, images: images, context: nil)
                default: throw invalid
                }
                guard max(abs(matrix.a), abs(matrix.b), abs(matrix.c), abs(matrix.d)) <= 1000.0001
                else {
                    throw invalid
                }
            }
            guard (version == 3) == weighted, clips <= 16, stack.isEmpty, list.count <= 131074 + (mask == nil ? 0 : 16) else {
                throw invalid
            }
            return mask
        }
    }

    static func validate(_ list: [UInt8], images: [String]) throws -> Mask? {
        var paint = PaintReader(reader: ByteReader(list[...]))
        return try paint.validate(list, images: images, imageCount: images.count)
    }

    package static func draw(
        _ list: [UInt8], in context: CGContext, images: (Int) -> CGImage?, fonts: FontRegistry
    ) {
        var reader = ByteReader(list[...])
        let extended = list.first == 0
        if extended {
            var preflight = PaintReader(reader: reader)
            do { _ = try preflight.validate(list, images: [], imageCount: 65536) } catch { return }
            _ = reader.take(2)
        }
        var alpha: CGFloat = 1
        var saved: [CGFloat] = []
        context.saveGState()
        defer {
            for _ in saved {
                context.restoreGState()
            }
            context.restoreGState()
        }
        while let code = reader.u8() {
            switch code {
            case 1:
                guard let x = reader.f32(), let y = reader.f32(), let w = reader.f32(),
                    let h = reader.f32(), let color = reader.u32()
                else { return }
                context.setFillColor(Self.color(color, alpha))
                context.fill(
                    CGRect(x: CGFloat(x), y: CGFloat(y), width: CGFloat(w), height: CGFloat(h)))
            case 2:
                guard let x = reader.f32(), let y = reader.f32(), let w = reader.f32(),
                    let h = reader.f32(), let radius = reader.f32(), let color = reader.u32()
                else { return }
                let rect = CGRect(
                    x: CGFloat(x), y: CGFloat(y), width: CGFloat(w), height: CGFloat(h)
                )
                .standardized
                let corner = min(max(0, CGFloat(radius)), rect.width / 2, rect.height / 2)
                context.setFillColor(Self.color(color, alpha))
                context.addPath(
                    CGPath(
                        roundedRect: rect, cornerWidth: corner, cornerHeight: corner, transform: nil
                    ))
                context.fillPath()
            case 3:
                guard let cx = reader.f32(), let cy = reader.f32(), let r = reader.f32(),
                    let color = reader.u32()
                else { return }
                let radius = max(0, CGFloat(r))
                context.setFillColor(Self.color(color, alpha))
                context.fillEllipse(
                    in: CGRect(
                        x: CGFloat(cx) - radius, y: CGFloat(cy) - radius, width: radius * 2,
                        height: radius * 2))
            case 4:
                guard let x1 = reader.f32(), let y1 = reader.f32(), let x2 = reader.f32(),
                    let y2 = reader.f32(), let width = reader.f32(), let color = reader.u32()
                else { return }
                context.setStrokeColor(Self.color(color, alpha))
                context.setLineWidth(CGFloat(width))
                context.setLineCap(.butt)
                context.strokeLineSegments(between: [
                    CGPoint(x: CGFloat(x1), y: CGFloat(y1)),
                    CGPoint(x: CGFloat(x2), y: CGFloat(y2)),
                ])
            case 5:
                guard let index = reader.u16(), let x = reader.f32(), let y = reader.f32(),
                    let w = reader.f32(), let h = reader.f32(), let opacity = reader.f32()
                else { return }
                if let image = images(Int(index)) {
                    Self.drawImage(
                        image,
                        in: CGRect(
                            x: CGFloat(x), y: CGFloat(y), width: CGFloat(w), height: CGFloat(h)),
                        alpha: CGFloat(opacity) * alpha, context: context)
                }
            case 6, 27:
                guard code == 6 || extended, let x = reader.f32(), let y = reader.f32(), let size = reader.f32(),
                    let color = reader.u32(), let weight = code == 27 ? reader.u32() : 400, let length = reader.u16(),
                    let bytes = reader.take(Int(length))
                else { return }
                Self.drawText(
                    String(decoding: bytes, as: UTF8.self),
                    at: CGPoint(x: CGFloat(x), y: CGFloat(y)),
                    size: CGFloat(size), weight: Int(weight), color: Self.color(color, alpha), fonts: fonts,
                    context: context)
            case 7:
                context.saveGState()
                saved.append(alpha)
            case 8:
                if let previous = saved.popLast() {
                    context.restoreGState()
                    alpha = previous
                }
            case 9:
                guard let x = reader.f32(), let y = reader.f32() else { return }
                context.translateBy(x: CGFloat(x), y: CGFloat(y))
            case 10:
                guard let radians = reader.f32() else { return }
                context.rotate(by: CGFloat(radians))
            case 11:
                guard let sx = reader.f32(), let sy = reader.f32() else { return }
                context.scaleBy(x: CGFloat(sx), y: CGFloat(sy))
            case 12:
                guard let factor = reader.f32() else { return }
                alpha *= min(max(CGFloat(factor), 0), 1)
            case 13:
                guard let index = reader.u16(), let count = reader.u32(),
                    Int(count) <= reader.remaining / 20
                else { return }
                let image = images(Int(index))
                for _ in 0..<count {
                    guard let x = reader.f32(), let y = reader.f32(), let size = reader.f32(),
                        let rotation = reader.f32(), let opacity = reader.f32()
                    else { return }
                    guard let image else { continue }
                    let side = CGFloat(size)
                    context.saveGState()
                    context.translateBy(x: CGFloat(x), y: CGFloat(y))
                    context.rotate(by: CGFloat(rotation))
                    Self.drawImage(
                        image, in: CGRect(x: -side / 2, y: -side / 2, width: side, height: side),
                        alpha: CGFloat(opacity) * alpha, context: context)
                    context.restoreGState()
                }
            case 14, 23, 25:
                guard extended else { return }
                var paint = PaintReader(reader: reader, replay: true)
                do {
                    if code == 14 { try paint.path(context, alpha: alpha) }
                    if code == 23 { context.clip(to: try paint.rect(positive: true)) }
                    if code == 25 { _ = try paint.mask(list, images: [], context: context) }
                } catch { return }
                reader = paint.reader
            default:
                // Not an operation of ABI 1: nothing after it can be read.
                return
            }
        }
    }

    /// `0xRRGGBBAA` with straight alpha, its alpha multiplied by `alpha`.
    package static func color(_ rgba: UInt32, _ alpha: CGFloat = 1) -> CGColor {
        let channel = { (shift: UInt32) in CGFloat((rgba >> shift) & 0xFF) / 255 }
        return CGColor(
            srgbRed: channel(24), green: channel(16), blue: channel(8),
            alpha: channel(0) * min(max(alpha, 0), 1))
    }

    /// Draws `image` upright into `rect` of a y-down context.
    private static func drawImage(
        _ image: CGImage, in rect: CGRect, alpha: CGFloat, context: CGContext
    ) {
        guard alpha > 0 else {
            return
        }
        context.saveGState()
        context.setAlpha(min(alpha, 1))
        context.translateBy(x: rect.minX, y: rect.maxY)
        context.scaleBy(x: 1, y: -1)
        context.interpolationQuality = .high
        context.draw(image, in: CGRect(origin: .zero, size: rect.size))
        context.restoreGState()
    }

    /// Draws one line of text in the default font with its baseline at `point`.
    private static func drawText(
        _ text: String, at point: CGPoint, size: CGFloat, weight: Int, color: CGColor, fonts: FontRegistry,
        context: CGContext
    ) {
        guard size > 0, !text.isEmpty else {
            return
        }
        let line = textLine(text, size: size, weight: weight, fonts: fonts)
        context.saveGState()
        context.setFillColor(color)
        context.textMatrix = .identity
        context.translateBy(x: point.x, y: point.y)
        context.scaleBy(x: 1, y: -1)
        context.textPosition = .zero
        CTLineDraw(line, context)
        context.restoreGState()
    }

    /// The width, ascent and descent of `text` as ``textLine(_:size:weight:fonts:)`` sets it:
    /// what a closed flow's port text measures, so its layout matches what is painted. `nil`
    /// for a size that is negative or not finite.
    static func textMetrics(_ text: String, size: CGFloat, weight: Int, fonts: FontRegistry)
        -> (width: Double, ascent: Double, descent: Double)?
    {
        guard size.isFinite, size >= 0 else { return nil }
        var ascent: CGFloat = 0
        var descent: CGFloat = 0
        let width = CTLineGetTypographicBounds(
            textLine(text, size: size, weight: weight, fonts: fonts), &ascent, &descent, nil)
        return (width, Double(ascent), Double(descent))
    }

    static func textLine(_ text: String, size: CGFloat, weight: Int, fonts: FontRegistry) -> CTLine {
        let font = fonts.font(family: "", weight: weight, italic: false, size: size)
        return CTLineCreateWithAttributedString(
            NSAttributedString(
                string: text,
                attributes: [
                    NSAttributedString.Key(kCTFontAttributeName as String): font,
                    NSAttributedString.Key(kCTForegroundColorFromContextAttributeName as String):
                        true,
                ]))
    }
}
