import Foundation

// What an app shares with its extensions through an App Group.
//
// Every file has one writer at a time, so no two processes ever have to agree on its contents:
//
// - `shared.json` is written by the app alone. It is a copy: the app keeps reading and writing its
//   own storage, exactly as it does without an App Group, so turning the group on, off, or losing
//   its entitlement can't cost an install its identity.
// - `events/<owner>.ndjson` belongs to the process that created it. Another process may take it
//   over once its owner has been silent for a while, see ``HandoverRecordStore``.

/// The directory one app and its extensions share for one publishable key and API origin.
public struct AppGroupDirectory: Sendable {
    public let url: URL

    /// - Parameters:
    ///   - container: The App Group's container.
    ///   - namespace: The client's storage namespace, see ``CacheNamespace``.
    ///   - appId: Bundle id of the app, so two apps in one group don't share a person.
    public init(container: URL, namespace: String, appId: String) {
        url = container.appendingPathComponent(
            "Library/Application Support/voidhash/\(CacheNamespace.hash(namespace))/\(appId)",
            isDirectory: true)
    }

    var sharedState: URL { url.appendingPathComponent("shared.json") }
    var events: URL { url.appendingPathComponent("events", isDirectory: true) }
}

/// The cache entries the app publishes for its extensions, as the envelopes ``CacheManager`` wrote.
///
/// Replaced as a whole by an atomic rename, so a reader in another process sees the previous copy or
/// the new one and never part of either, whenever the app is killed.
public final class SharedStateFile: @unchecked Sendable {
    private struct Contents: Codable {
        var version: Int
        var entries: [String: String]
    }

    public enum Reading: Equatable, Sendable {
        /// The app has published nothing yet: it wasn't opened since it was installed or updated.
        case missing
        /// There is a copy that can't be read now, as before the device's first unlock.
        case unreadable
        case entries([String: String])
    }

    private static let version = 1

    private let url: URL
    private let diagnostics: DiagnosticEmitter
    private let queue = DispatchQueue(label: "com.voidhash.sdk.app-group")

    public init(directory: AppGroupDirectory, diagnostics: DiagnosticEmitter = DiagnosticEmitter(nil)) {
        url = directory.sharedState
        self.diagnostics = diagnostics
    }

    public func read() -> Reading {
        guard FileManager.default.fileExists(atPath: url.path) else { return .missing }
        guard let data = try? Data(contentsOf: url),
            let contents = try? JSONDecoder().decode(Contents.self, from: data),
            contents.version == SharedStateFile.version
        else { return .unreadable }
        return .entries(contents.entries)
    }

    /// Identifies one copy of the file; every publish makes another. `nil` when there is none.
    func signature() -> String? {
        guard let attributes = try? FileManager.default.attributesOfItem(atPath: url.path) else {
            return nil
        }
        let modified = (attributes[.modificationDate] as? Date)?.timeIntervalSince1970 ?? 0
        return "\(attributes[.systemFileNumber] ?? 0):\(modified):\(attributes[.size] ?? 0)"
    }

    /// Replaces the copy, in the order of the calls. The app goes on when it can't be written: its
    /// extensions then see the previous copy until the next change or launch.
    func write(_ entries: [String: String]) async {
        await withCheckedContinuation { continuation in
            queue.async {
                do {
                    try FileManager.default.createDirectory(
                        at: self.url.deletingLastPathComponent(), withIntermediateDirectories: true,
                        attributes: FileRecordStore.directoryAttributes)
                    let encoder = JSONEncoder()
                    encoder.outputFormatting = .sortedKeys
                    try encoder.encode(
                        Contents(version: SharedStateFile.version, entries: entries)
                    ).write(to: self.url, options: FileRecordStore.writingOptions)
                } catch {
                    self.diagnostics.emit(
                        .cache, code: "APP_GROUP_WRITE_FAILED", operation: "appGroup.publish",
                        retryable: true,
                        message:
                            "Extensions see an older person until this can be written: \(error.localizedDescription)"
                    )
                }
                continuation.resume()
            }
        }
    }
}

/// Which cache entries extensions get to see.
public struct SharedCacheKeys: Sendable {
    /// Only the app decides these: who is signed in and what they agreed to.
    let appOwned: Set<String>
    /// Answers of Voidhash, which an extension may have a newer one of.
    let prefixes: [String]

    public init(appOwned: Set<String>, prefixes: [String]) {
        self.appOwned = appOwned
        self.prefixes = prefixes
    }

    func contains(_ key: String) -> Bool {
        return appOwned.contains(key) || isAnswer(key)
    }

    func isAnswer(_ key: String) -> Bool {
        return prefixes.contains { key.hasPrefix($0) }
    }
}

/// The app's cache: its own storage as ever, with a copy of the shared entries published after each
/// change of them.
public actor PublishingCacheAdapter: EnumerableCacheAdapter {
    private let own: any EnumerableCacheAdapter
    private let file: SharedStateFile
    private let shared: SharedCacheKeys
    /// What the file holds; `nil` until ``publish()`` first ran.
    private var published: [String: String]?

    public init(own: any EnumerableCacheAdapter, file: SharedStateFile, shared: SharedCacheKeys) {
        self.own = own
        self.file = file
        self.shared = shared
    }

    /// Publishes everything shared, once the app's own state has loaded, and every change from then
    /// on. The app's storage always wins: an extension's copy, or one a crash or another version of
    /// the app left behind, is replaced.
    public func publish() async {
        var entries: [String: String] = [:]
        for key in await own.keys() where shared.contains(key) {
            entries[key] = await own.get(key)
        }
        published = entries
        if file.read() != .entries(entries) { await file.write(entries) }
    }

    public func get(_ key: String) async -> String? {
        return await own.get(key)
    }

    public func set(_ key: String, value: String) async {
        await own.set(key, value: value)
        await change(key, to: value)
    }

    public func delete(_ key: String) async {
        await own.delete(key)
        await change(key, to: nil)
    }

    public func keys() async -> [String] {
        return await own.keys()
    }

    private func change(_ key: String, to value: String?) async {
        guard shared.contains(key), published != nil, published?[key] != value else { return }
        published?[key] = value
        if let published { await file.write(published) }
    }
}

/// An extension's cache: who the person is comes from the app and can't be changed here; answers of
/// Voidhash are the newer of the app's and the extension's own; everything else is the extension's.
public actor FollowingCacheAdapter: CacheAdapter {
    private struct Written: Decodable { let createdAt: Double }

    private let own: any CacheAdapter
    private let file: SharedStateFile
    private let shared: SharedCacheKeys
    private var signature: String?
    private var entries: [String: String] = [:]

    public init(own: any CacheAdapter, file: SharedStateFile, shared: SharedCacheKeys) {
        self.own = own
        self.file = file
        self.shared = shared
    }

    /// Reads the app's copy again when it changed, and returns whether it had. A copy that can't be
    /// read leaves the last one in place.
    @discardableResult
    public func refresh() -> Bool {
        let current = file.signature()
        guard current != nil, current != signature, case .entries(let entries) = file.read() else {
            return false
        }
        // Taken before the read: a publish in between is then read again next time.
        signature = current
        self.entries = entries
        return true
    }

    public func get(_ key: String) async -> String? {
        guard shared.contains(key) else { return await own.get(key) }
        refresh()
        let fromApp = entries[key]
        guard shared.isAnswer(key), let mine = await own.get(key) else { return fromApp }
        guard let fromApp else { return mine }
        return Self.writtenAt(mine) > Self.writtenAt(fromApp) ? mine : fromApp
    }

    public func set(_ key: String, value: String) async {
        guard !shared.appOwned.contains(key) else { return }
        await own.set(key, value: value)
    }

    public func delete(_ key: String) async {
        guard !shared.appOwned.contains(key) else { return }
        await own.delete(key)
    }

    private static func writtenAt(_ envelope: String) -> Double {
        return (try? JSONDecoder().decode(Written.self, from: Data(envelope.utf8)))?.createdAt ?? 0
    }
}

/// An extension's state is there once the app has published who the person is. Until then the client
/// answers as before a first unlock, and never makes up a person of its own.
public struct SharedStateAvailability: ProtectedDataAvailability {
    private let file: SharedStateFile?
    private let diagnostics: DiagnosticEmitter

    /// - Parameter file: `nil` when the extension can't reach the App Group at all.
    public init(file: SharedStateFile?, diagnostics: DiagnosticEmitter) {
        self.file = file
        self.diagnostics = diagnostics
    }

    private var hasPerson: Bool {
        guard case .entries(let entries)? = file?.read() else { return false }
        return entries[IdentityStore.cacheKey] != nil
    }

    public func isAvailable() async -> Bool {
        if hasPerson { return true }
        if file != nil {
            diagnostics.emit(
                .cache, code: "APP_GROUP_NOT_READY", operation: "appGroup.read", retryable: true,
                message:
                    "The app hasn't shared its person yet. It does once it is opened after this install or update, with the same appGroup option"
            )
        }
        return false
    }

    public func waitUntilAvailable() async {
        while !Task.isCancelled, !hasPerson {
            try? await Task.sleep(nanoseconds: 1_000_000_000)
        }
    }
}
