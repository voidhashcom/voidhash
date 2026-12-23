import Foundation

#if canImport(Glibc)
    import Glibc
#elseif canImport(Darwin)
    import Darwin
#endif

/// The app's side of what it shares with its Notification Service Extension through the App Group.
///
/// The extension links no other part of the SDK, so its `PushGroup` spells the same names again;
/// `PushExtensionFilesTests` keeps the two together.
public struct PushExtensionFiles: Sendable {
    private struct Settings: Codable, Equatable {
        let version: Int
        let publishableKey: String
        let baseUrl: String
        let reportsDeliveries: Bool
    }
    private struct Delivered: Decodable { let deliveredAt: Double }

    private let directory: URL
    private let publishableKey: String
    private let baseUrl: String

    public init(container: URL, appId: String, publishableKey: String, baseUrl: URL) {
        directory = container.appendingPathComponent(
            "Library/Application Support/voidhash/push/\(appId)", isDirectory: true)
        self.publishableKey = publishableKey
        let address = baseUrl.absoluteString
        self.baseUrl = address.hasSuffix("/") ? String(address.dropLast()) : address
    }

    private var deliveredDirectory: URL {
        return directory.appendingPathComponent("delivered", isDirectory: true)
    }

    /// Tells the extension where to report, and whether the end user's consent lets it.
    public func publish(reportsDeliveries: Bool) {
        let file = directory.appendingPathComponent("settings.json")
        let settings = Settings(
            version: 1, publishableKey: publishableKey, baseUrl: baseUrl,
            reportsDeliveries: reportsDeliveries)
        let published = (try? Data(contentsOf: file)).flatMap {
            try? JSONDecoder().decode(Settings.self, from: $0)
        }
        guard published != settings else { return }
        makeDirectory()
        try? JSONEncoder().encode(settings).write(to: file, options: FileRecordStore.writingOptions)
    }

    /// The pushes the extension got and could not report, by delivery id.
    public func delivered() -> [String: Double] {
        let names =
            (try? FileManager.default.contentsOfDirectory(atPath: deliveredDirectory.path)) ?? []
        var delivered: [String: Double] = [:]
        for name in names where name.hasSuffix(".json") {
            guard
                let data = try? Data(contentsOf: deliveredDirectory.appendingPathComponent(name)),
                let file = try? JSONDecoder().decode(Delivered.self, from: data)
            else { continue }
            delivered[String(name.dropLast(5))] = file.deliveredAt
        }
        return delivered
    }

    public func forgetDelivered(_ ids: some Sequence<String>) {
        for id in ids {
            try? FileManager.default.removeItem(
                at: deliveredDirectory.appendingPathComponent("\(id).json"))
        }
    }

    public func forgetAllDelivered() {
        try? FileManager.default.removeItem(at: deliveredDirectory)
    }

    /// The number the extension raises when a push says to.
    public func setBadgeCount(_ count: Int) {
        makeDirectory()
        let lock = open(directory.appendingPathComponent("badge.lock").path, O_CREAT | O_RDWR, 0o600)
        guard lock >= 0 else { return }
        defer { close(lock) }
        // The extension holds it for a moment only; the app's number wins either way.
        let isLocked = flock(lock, LOCK_EX | LOCK_NB) == 0
        defer { if isLocked { _ = flock(lock, LOCK_UN) } }
        try? Data(String(count).utf8).write(
            to: directory.appendingPathComponent("badge"), options: FileRecordStore.writingOptions)
    }

    private func makeDirectory() {
        try? FileManager.default.createDirectory(
            at: directory, withIntermediateDirectories: true,
            attributes: FileRecordStore.directoryAttributes)
    }
}
