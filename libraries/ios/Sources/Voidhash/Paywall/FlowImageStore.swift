import CryptoKit
import Foundation
import VoidhashCore

/// Keeps the images flows show on the device, so a flow whose package is cached still shows its
/// backgrounds, product art and icons when the host serving them cannot be reached.
///
/// The renderer reads an image here before it asks the network and stores what it downloads;
/// loading a flow's package fetches the images the package lists ahead of its presentation. An
/// image is kept under a hash of its URL, with a digest of its bytes in front of them: a file
/// that was cut short or damaged does not match and is discarded rather than shown. Only `http`
/// and `https` images are kept, none larger than ``maxImageBytes``, and only bytes that start
/// as one of the formats the renderer decodes: a page a proxy or a failing origin served in an
/// image's place is not. An image the renderer still cannot decode is taken out again with
/// ``remove(at:)``.
///
/// The store holds at most ``maxStoreBytes``: room is made by dropping the images shown longest
/// ago. The order they were shown in is kept in an index of the store's own rather than read
/// off the files' dates. Fetching ahead never makes room at the expense of an image stored or
/// shown since the process started, so flows that list more than the store holds do not push
/// each other's images out on every launch.
///
/// An image its flow's build pinned (``FlowPackageImages/sha256``) is stored and handed back only
/// as the bytes the build recorded: one that hashes to anything else is refused with
/// ``FlowImageMismatch`` rather than stored, and a stored copy that does not hash to it is
/// discarded on reading. Any other image is kept as it arrived.
///
/// Images are not personal. The store belongs to the project, like the flow packages next to
/// it, and a sign-out leaves it alone. An image stays as stored for as long as it is kept, so a
/// URL should not be given other content.
public actor FlowImageStore {
    /// Fetches the bytes at a URL, `pinned` when its package pins the image there; throws on
    /// transport failures and non-success statuses.
    public typealias Download = @Sendable (_ url: URL, _ pinned: Bool) async throws -> Data

    /// Largest image a flow shows.
    public static let maxImageBytes = 10 * 1024 * 1024
    /// Most the store keeps on disk.
    public static let maxStoreBytes = 64 * 1024 * 1024

    private static let fileExtension = "img"
    private static let indexFileName = "shown.json"
    private static let digestLength = SHA256.byteCount

    /// `nil` when no directory is available: nothing is kept, and every image is downloaded
    /// when it is shown.
    private let directory: URL?
    private let download: Download
    private let maxBytes: Int
    /// When each image, by file name, was last stored or shown: a count that grows with every
    /// use, so the lowest is the one shown longest ago. Loaded from the index on first use.
    private var shown: [String: Int]?
    /// The images, by file name, stored, shown or found in place by a fetch ahead since the
    /// process started: the ones a fetch ahead never drops.
    private var usedThisRun: Set<String> = []
    /// The packages whose images were fetched ahead since the process started.
    private var prefetchedPackages: Set<String> = []
    /// The batches of images still to fetch ahead, and the one task working through them, so
    /// packages loaded together fetch one image at a time between them.
    private var queuedBatches: [FlowPackageImages] = []
    private var prefetching: Task<Void, Never>?
    private var isStopped = false

    /// - Parameters:
    ///   - directory: Where images are written.
    ///   - download: Fetches an image for ``prefetch(package:imageUrls:)``.
    ///   - maxBytes: Most the store keeps on disk.
    public init(
        directory: URL?, download: @escaping Download,
        maxBytes: Int = FlowImageStore.maxStoreBytes
    ) {
        self.directory = directory
        self.download = download
        self.maxBytes = maxBytes
    }

    /// `Caches/voidhash/<namespace>/flow-images`, next to the project's flow packages.
    public static func cachesDirectory(namespace: String) -> URL? {
        return FileManager.default.urls(for: .cachesDirectory, in: .userDomainMask).first?
            .appendingPathComponent("voidhash/\(namespace)/flow-images", isDirectory: true)
    }

    /// A ``Download`` over `session` that fails on any non-2xx status and on an image larger
    /// than ``maxImageBytes``.
    public static func download(using session: URLSession) -> Download {
        return { url, pinned in
            try await FlowDownload.data(
                from: url, using: session, maxBytes: FlowImageStore.maxImageBytes, pinned: pinned)
        }
    }

    /// The URL of an image a flow may download: one ``FlowUrlPolicy`` permits, `https` from a
    /// host on the internet, the app's backend or, `pinned`, the host the package pins it at,
    /// apart from a local development server. A flow names its images itself, so anything else,
    /// a `file:` URL or a private network address for instance, is refused.
    public static func remoteUrl(_ urlString: String, pinned: Bool = false) -> URL? {
        guard let url = URL(string: urlString), FlowUrlPolicy.permits(url, pinned: pinned) else {
            return nil
        }
        return url
    }

    /// Whether `data` starts as an image of a format the renderer decodes: PNG, JPEG, WebP or
    /// GIF, told by the same leading bytes the renderer goes by.
    public static func isImage(_ data: Data) -> Bool {
        imageType(data) != nil
    }

    /// The encoded type, independent of file extension or server response headers.
    @_spi(VoidhashFlows)
    public static func imageType(_ data: Data) -> String? {
        let head = [UInt8](data.prefix(12))
        if head.starts(with: [0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a]) { return "image/png" }
        if head.starts(with: [0xff, 0xd8, 0xff]) { return "image/jpeg" }
        if head.starts(with: "GIF87a".utf8) || head.starts(with: "GIF89a".utf8) { return "image/gif" }
        if head.starts(with: "RIFF".utf8), head.dropFirst(8).starts(with: "WEBP".utf8) { return "image/webp" }
        return nil
    }

    /// Throws ``FlowImageMismatch`` unless `image` hashes to `sha256`, the hex SHA-256 its flow's
    /// build recorded for it; checks nothing for an image the build did not pin (`nil`), which
    /// cannot be verified. For a host that loads a flow's images without a store.
    @_spi(VoidhashFlows)
    public static func verify(_ image: Data, sha256: String?) throws {
        if let sha256, FlowPackageStore.sha256(image) != sha256.lowercased() {
            throw FlowImageMismatch()
        }
    }

    /// The image stored for `urlString`; `nil` when there is none, or none that is intact or,
    /// for an image its flow's build pinned to `sha256`, none that hashes to it. Reading it
    /// counts as showing it.
    public func image(at urlString: String, sha256: String?) -> Data? {
        guard let file = file(for: urlString),
            let handle = try? FileHandle(forReadingFrom: file) else { return nil }
        defer { try? handle.close() }
        let limit = Self.maxImageBytes + Self.digestLength
        guard let stored = try? handle.read(upToCount: limit + 1), stored.count <= limit else {
            try? FileManager.default.removeItem(at: file)
            return nil
        }
        let image = stored.dropFirst(FlowImageStore.digestLength)
        let digest = SHA256.hash(data: image)
        guard stored.count > FlowImageStore.digestLength,
            Data(digest) == stored.prefix(FlowImageStore.digestLength), Self.isImage(image),
            sha256 == nil || FlowPackageStore.hex(digest) == sha256?.lowercased()
        else {
            try? FileManager.default.removeItem(at: file)
            return nil
        }
        markShown([file])
        return Data(image)
    }

    /// Keeps `image` for `urlString`, dropping the images shown longest ago when the store
    /// would hold more than it may. The image is hashed once, to verify it against `sha256`, the
    /// hex SHA-256 its flow's build recorded for it (`nil` for one it did not pin), and to keep
    /// its digest with it.
    ///
    /// - Returns: Whether it was stored: not an image of another scheme, bytes that are not an
    ///   image, one larger than ``maxImageBytes``, or when it could not be written.
    /// - Throws: ``FlowImageMismatch`` for an image that does not hash to `sha256`, which is not
    ///   stored.
    @discardableResult
    public func store(_ image: Data, at urlString: String, sha256: String?) throws -> Bool {
        let digest = SHA256.hash(data: image)
        if let sha256, FlowPackageStore.hex(digest) != sha256.lowercased() {
            throw FlowImageMismatch()
        }
        guard let directory, let file = file(for: urlString), FlowImageStore.isImage(image),
            image.count <= FlowImageStore.maxImageBytes
        else {
            return false
        }
        do {
            try FileManager.default.createDirectory(
                at: directory, withIntermediateDirectories: true,
                attributes: FlowImageStore.directoryAttributes)
            try (Data(digest) + image).write(to: file, options: FlowImageStore.writingOptions)
        } catch {
            return false
        }
        markShown([file], always: true)
        makeRoom(in: directory)
        return true
    }

    /// Takes the image stored for `urlString` out, for the renderer to call when it cannot
    /// decode what the store handed it: kept, the same bytes would fail every later
    /// presentation, read before the network is asked again.
    public func remove(at urlString: String) {
        guard let file = file(for: urlString) else {
            return
        }
        try? FileManager.default.removeItem(at: file)
        usedThisRun.remove(file.lastPathComponent)
        var order = loadShown()
        if order.removeValue(forKey: file.lastPathComponent) != nil {
            writeShown(order)
        }
    }

    /// Fetches the images of the flow package `sha256` the store does not hold yet, one at a
    /// time, for a flow that is about to be shown or was preloaded. Returns when the batch is
    /// done.
    ///
    /// A package's images are fetched ahead once per process, and a batch writes at most half
    /// of what the store holds. It never drops an image stored or shown since the process
    /// started to make room: it ends instead, and the renderer downloads what is missing when
    /// the flow is shown. Images it finds in place count as shown, so they are not the first
    /// to go.
    ///
    /// Nothing here fails: an image the server refuses, that is too large or is not an image
    /// is skipped, and when the server cannot be reached the rest of the batch is left to the
    /// renderer.
    ///
    /// An image its build pinned is stored only as the bytes the build recorded; other bytes are
    /// skipped, like an image the server refuses.
    ///
    /// - Parameter images: The images the package lists; asked for only when the package's
    ///   images are fetched.
    @_spi(VoidhashFlows)
    public func prefetch(package sha256: String, images: @Sendable () -> FlowPackageImages) async {
        guard directory != nil, !isStopped, prefetchedPackages.insert(sha256).inserted else {
            return
        }
        let listed = images()
        guard !listed.urls.isEmpty else {
            return
        }
        queuedBatches.append(listed)
        if prefetching == nil {
            prefetching = Task { await self.fetchQueuedBatches() }
        }
        await prefetching?.value
    }

    /// Ends the fetching ahead, the download in flight included, for a client that was shut
    /// down. Nothing is fetched ahead afterwards.
    public func stopPrefetching() {
        isStopped = true
        queuedBatches.removeAll()
        prefetching?.cancel()
    }

    private func fetchQueuedBatches() async {
        while !queuedBatches.isEmpty, !isStopped {
            await fetchMissing(queuedBatches.removeFirst())
        }
        prefetching = nil
    }

    private func fetchMissing(_ images: FlowPackageImages) async {
        var seen: Set<String> = []
        let wanted = images.urls.compactMap { urlString -> (urlString: String, url: URL, file: URL)? in
            guard seen.insert(urlString).inserted,
                let url = FlowImageStore.remoteUrl(
                    urlString, pinned: images.sha256[urlString] != nil),
                let file = file(for: urlString)
            else {
                return nil
            }
            return (urlString, url, file)
        }
        // Whatever is in place already belongs to a flow of this run: it must not be what the
        // next image stored, for this flow or another, pushes out.
        markShown(wanted.map(\.file).filter { FileManager.default.fileExists(atPath: $0.path) })

        var writtenBytes = 0
        for image in wanted where !FileManager.default.fileExists(atPath: image.file.path) {
            guard !isStopped, !Task.isCancelled, roomWithoutDroppingThisRun() > 0 else {
                return
            }
            let bytes: Data
            do {
                bytes = try await download(image.url, images.sha256[image.urlString] != nil)
            } catch is FlowDownloadError {
                continue
            } catch {
                return
            }
            guard !isStopped, !Task.isCancelled else {
                return
            }
            guard FlowImageStore.isImage(bytes) else {
                continue
            }
            // Storing it would push out an image of this run: the store is full of what the
            // flows shown or preloaded now need.
            guard bytes.count + FlowImageStore.digestLength <= roomWithoutDroppingThisRun() else {
                return
            }
            if (try? store(bytes, at: image.urlString, sha256: images.sha256[image.urlString]))
                == true
            {
                writtenBytes += bytes.count
            }
            if writtenBytes >= maxBytes / 2 {
                return
            }
        }
    }

    /// How much can still be stored before an image used since the process started would have
    /// to go.
    private func roomWithoutDroppingThisRun() -> Int {
        guard let directory else {
            return 0
        }
        let used = usedThisRun.reduce(0) { total, name in
            let file = directory.appendingPathComponent(name)
            return total + ((try? file.resourceValues(forKeys: [.fileSizeKey]))?.fileSize ?? 0)
        }
        return maxBytes - used
    }

    /// The file of the image at `urlString`; `nil` without a directory and for a URL that is
    /// not an image a flow may show, even pinned.
    private func file(for urlString: String) -> URL? {
        guard let directory, FlowImageStore.remoteUrl(urlString, pinned: true) != nil else {
            return nil
        }
        let name = SHA256.hash(data: Data(urlString.utf8))
            .map { String(format: "%02x", $0) }.joined()
        return directory.appendingPathComponent("\(name).\(FlowImageStore.fileExtension)")
    }

    private func loadShown() -> [String: Int] {
        if let shown {
            return shown
        }
        var loaded: [String: Int] = [:]
        if let directory,
            let data = try? Data(
                contentsOf: directory.appendingPathComponent(FlowImageStore.indexFileName))
        {
            loaded = (try? JSONDecoder().decode([String: Int].self, from: data)) ?? [:]
        }
        shown = loaded
        return loaded
    }

    /// Records `files` as the images shown last, in their order. Written through only when
    /// that changes the order, so showing the same image again costs no write.
    private func markShown(_ files: [URL], always: Bool = false) {
        guard !files.isEmpty else {
            return
        }
        var order = loadShown()
        var latest = order.values.max() ?? 0
        var changed = always
        for file in files {
            let name = file.lastPathComponent
            usedThisRun.insert(name)
            if order[name] != latest || latest == 0 {
                latest += 1
                order[name] = latest
                changed = true
            }
        }
        if changed {
            writeShown(order)
        }
    }

    private func writeShown(_ order: [String: Int]) {
        shown = order
        guard let directory, let data = try? JSONEncoder().encode(order) else {
            return
        }
        // Losing the index costs the order, not an image: an image it does not list counts as
        // the one shown longest ago.
        try? data.write(
            to: directory.appendingPathComponent(FlowImageStore.indexFileName),
            options: FlowImageStore.writingOptions)
    }

    private func makeRoom(in directory: URL) {
        var order = loadShown()
        let files =
            ((try? FileManager.default.contentsOfDirectory(
                at: directory, includingPropertiesForKeys: [.fileSizeKey])) ?? [])
            .filter { $0.pathExtension == FlowImageStore.fileExtension }
            .map { file -> (url: URL, bytes: Int, shown: Int) in
                let bytes = (try? file.resourceValues(forKeys: [.fileSizeKey]))?.fileSize ?? 0
                return (file, bytes, order[file.lastPathComponent] ?? 0)
            }
        // What the index lists and the directory no longer holds was discarded as damaged.
        let present = Set(files.map(\.url.lastPathComponent))
        var changed = order.keys.contains { !present.contains($0) }
        order = order.filter { present.contains($0.key) }
        var total = files.reduce(0) { $0 + $1.bytes }
        for file in files.sorted(by: { $0.shown < $1.shown }) where total > maxBytes {
            if (try? FileManager.default.removeItem(at: file.url)) != nil {
                total -= file.bytes
                order[file.url.lastPathComponent] = nil
                usedThisRun.remove(file.url.lastPathComponent)
                changed = true
            }
        }
        if changed {
            writeShown(order)
        }
    }

    #if os(macOS)
        // macOS has no per-file data protection classes.
        private static let writingOptions: Data.WritingOptions = .atomic
        private static var directoryAttributes: [FileAttributeKey: Any]? {
            return nil
        }
    #else
        // Like the SDK's other files: readable from the first unlock on, so a flow shown while
        // the device is locked again still finds its images.
        private static let writingOptions: Data.WritingOptions = [
            .atomic, .completeFileProtectionUntilFirstUserAuthentication,
        ]
        private static var directoryAttributes: [FileAttributeKey: Any]? {
            return [.protectionKey: FileProtectionType.completeUntilFirstUserAuthentication]
        }
    #endif
}

/// The bytes of an image its flow's build pinned are not the ones the build recorded: swapped or
/// damaged at rest or on the way. The image is not shown and not kept.
@_spi(VoidhashFlows)
public struct FlowImageMismatch: LocalizedError, Equatable {
    public init() {}

    public var errorDescription: String? {
        return "its bytes are not the ones the flow's build recorded"
    }
}
