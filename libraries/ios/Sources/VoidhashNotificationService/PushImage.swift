import Foundation

#if canImport(FoundationNetworking)
    import FoundationNetworking
#endif

/// Downloads a notification's image, within bounds that leave time to show the notification.
///
/// The address is the sender's, and what answers may be slow, huge or no image at all. Every such
/// case ends in `nil`, and the notification shows without one.
final class PushImage: NSObject, URLSessionDataDelegate, @unchecked Sendable {
    struct Limits: Sendable {
        /// iOS attaches images of up to 10 MB.
        var bytes = 10_000_000
        /// iOS gives an extension about 30 seconds in all.
        var seconds: TimeInterval = 15
        var redirects = 5
    }

    /// The image in a file of its own, named for what it holds, or `nil`.
    static func download(
        _ url: URL, limits: Limits = Limits(), configuration: URLSessionConfiguration = .ephemeral,
        into directory: URL = FileManager.default.temporaryDirectory
    ) async -> URL? {
        guard isAllowed(url) else { return nil }
        let file = directory.appendingPathComponent("voidhash-\(UUID().uuidString)")
        guard FileManager.default.createFile(atPath: file.path, contents: nil),
            let handle = try? FileHandle(forWritingTo: file)
        else { return nil }
        configuration.timeoutIntervalForRequest = limits.seconds
        configuration.timeoutIntervalForResource = limits.seconds
        let isComplete = await withCheckedContinuation { continuation in
            let download = PushImage(limits: limits, handle: handle) {
                continuation.resume(returning: $0)
            }
            let session = URLSession(
                configuration: configuration, delegate: download, delegateQueue: nil)
            let task = session.dataTask(with: url)
            task.resume()
            // A server that keeps sending a byte now and then is cut off too.
            DispatchQueue.global().asyncAfter(deadline: .now() + limits.seconds) { task.cancel() }
            session.finishTasksAndInvalidate()
        }
        guard isComplete, let type = type(of: file) else {
            try? FileManager.default.removeItem(at: file)
            return nil
        }
        // iOS tells the image's format by the file's name.
        let named = file.appendingPathExtension(type)
        do {
            try FileManager.default.moveItem(at: file, to: named)
            return named
        } catch {
            try? FileManager.default.removeItem(at: file)
            return nil
        }
    }

    static func isAllowed(_ url: URL?) -> Bool {
        return url?.scheme?.lowercased() == "https" && url?.host?.isEmpty == false
    }

    /// The format by the file's first bytes, whatever the server calls it.
    private static func type(of file: URL) -> String? {
        guard let handle = try? FileHandle(forReadingFrom: file) else { return nil }
        defer { try? handle.close() }
        let start = [UInt8](handle.readData(ofLength: 8))
        if start.starts(with: [0xFF, 0xD8, 0xFF]) { return "jpg" }
        if start.starts(with: [0x89, 0x50, 0x4E, 0x47, 0x0D, 0x0A, 0x1A, 0x0A]) { return "png" }
        if start.starts(with: Array("GIF87a".utf8)) || start.starts(with: Array("GIF89a".utf8)) {
            return "gif"
        }
        return nil
    }

    private let limits: Limits
    private let handle: FileHandle
    private let done: @Sendable (Bool) -> Void
    // The session calls its delegate from one queue, one call at a time.
    private var received = 0
    private var redirects = 0
    private var isAccepted = true

    private init(limits: Limits, handle: FileHandle, done: @escaping @Sendable (Bool) -> Void) {
        self.limits = limits
        self.handle = handle
        self.done = done
    }

    func urlSession(
        _ session: URLSession, task: URLSessionTask,
        willPerformHTTPRedirection response: HTTPURLResponse, newRequest request: URLRequest,
        completionHandler: @escaping (URLRequest?) -> Void
    ) {
        redirects += 1
        // Refused, the redirect itself is the answer, which is no image.
        completionHandler(
            redirects <= limits.redirects && Self.isAllowed(request.url) ? request : nil)
    }

    func urlSession(
        _ session: URLSession, dataTask: URLSessionDataTask, didReceive response: URLResponse,
        completionHandler: @escaping (URLSession.ResponseDisposition) -> Void
    ) {
        let status = (response as? HTTPURLResponse)?.statusCode ?? 0
        isAccepted =
            (200..<300).contains(status) && response.expectedContentLength <= Int64(limits.bytes)
        completionHandler(isAccepted ? .allow : .cancel)
    }

    func urlSession(_ session: URLSession, dataTask: URLSessionDataTask, didReceive data: Data) {
        received += data.count
        guard isAccepted, received <= limits.bytes else {
            isAccepted = false
            dataTask.cancel()
            return
        }
        do {
            try handle.write(contentsOf: data)
        } catch {
            isAccepted = false
            dataTask.cancel()
        }
    }

    func urlSession(
        _ session: URLSession, task: URLSessionTask, didCompleteWithError error: (any Error)?
    ) {
        try? handle.close()
        done(error == nil && isAccepted && received > 0)
    }
}
