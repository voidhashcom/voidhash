import Foundation
import ImageIO

/// Reserve before starting work, including the worst-case 16-bit pixel format and row padding.
/// Cancelled work keeps its reservation until the decoder has actually returned.
struct FlowImageBudget {
    static let limit = 24 * 1024 * 1024
    private var pending: [String: Int] = [:]
    private var resident: [String: Int] = [:]
    private(set) var bytes = 0

    mutating func begin(_ url: String, displaySide: Int) -> Int? {
        guard pending.count < 2, pending[url] == nil, resident[url] == nil, displaySide > 0 else {
            return nil
        }
        let available = Self.limit - bytes
        let capacity = Int(sqrt(Double(available / 8))) / 32 * 32
        let side = min(displaySide, capacity)
        // Wait for the other decode's actual size before sacrificing resolution.
        guard side > 0, pending.isEmpty || side == displaySide else { return nil }
        let reserved = ((side + 31) / 32 * 256) * side
        pending[url] = reserved
        bytes += reserved
        return side
    }

    @discardableResult
    mutating func finish(_ url: String, decodedBytes: Int) -> Bool {
        guard let reserved = pending.removeValue(forKey: url) else { return false }
        bytes -= reserved
        guard decodedBytes > 0, decodedBytes <= reserved else { return false }
        resident[url] = decodedBytes
        bytes += decodedBytes
        return true
    }

    mutating func evict(_ url: String) {
        bytes -= resident.removeValue(forKey: url) ?? 0
    }
}

/// Decodes the images a flow shows, never larger than a phone can hold for them.
enum FlowImageDecoding {
    /// Largest side, in pixels, an image is decoded at; a larger one is scaled down to it as
    /// it decodes. Android's renderer decodes at the same (`MAX_IMAGE_SIDE`).
    static let maxImageSide = 4096

    /// A small header can declare billions of pixels. Bound the source independently
    /// of the thumbnail and ask ImageIO to subsample during decode where supported.
    static let maxSourcePixels = (2 * maxImageSide) * (2 * maxImageSide)

    /// The image `data` holds, decoded now and at most ``maxImageSide`` on a side, turned as
    /// its orientation says; `nil` when it is no image ImageIO reads, or declares more than
    /// ``maxSourcePixels``.
    static func image(from data: Data, displaySide: Int = maxImageSide) -> CGImage? {
        guard
            let source = CGImageSourceCreateWithData(
                data as CFData, [kCGImageSourceShouldCache: false] as CFDictionary),
            CGImageSourceGetCount(source) > 0,
            let properties = CGImageSourceCopyPropertiesAtIndex(source, 0, nil)
                as? [CFString: Any],
            let width = properties[kCGImagePropertyPixelWidth] as? Int,
            let height = properties[kCGImagePropertyPixelHeight] as? Int,
            width > 0, height > 0, width <= maxSourcePixels / height
        else {
            return nil
        }
        let target = min(max(width, height), maxImageSide, displaySide)
        guard target > 0 else { return nil }
        var factor = 1
        while factor < 8, max(width, height) >= target * factor * 2 { factor *= 2 }
        let options: [CFString: Any] = [
            kCGImageSourceSubsampleFactor: factor,
            kCGImageSourceCreateThumbnailFromImageAlways: true,
            kCGImageSourceThumbnailMaxPixelSize: target,
            kCGImageSourceCreateThumbnailWithTransform: true,
            kCGImageSourceShouldCacheImmediately: true,
        ]
        return CGImageSourceCreateThumbnailAtIndex(source, 0, options as CFDictionary)
    }
}

/// Shared by the visible tree for one pass. Include row padding, the input mask,
/// the horizontal blur pass and its output before creating any snapshot.
struct FlowSurfaceBudget {
    private(set) var remaining = 12 * 1024 * 1024

    mutating func admit(size: CGSize, margin: CGFloat, scale: CGFloat, surfaces: Int = 3) -> Bool {
        let width = ((size.width + 2 * margin) * scale).rounded(.up)
        let height = ((size.height + 2 * margin) * scale).rounded(.up)
        guard size.width > 0, size.height > 0, width > 0, height > 0,
            width <= 8192, height <= 8192 else { return false }
        let bytes = ((Int(width) * 4 + 255) / 256 * 256) * Int(height) * surfaces
        guard bytes <= remaining else { return false }
        remaining -= bytes
        return true
    }
}
