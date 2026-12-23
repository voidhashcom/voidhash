import Foundation

#if canImport(Glibc)
    import Glibc
#elseif canImport(Darwin)
    import Darwin
#endif

/// What the app and its notification extension share through the App Group about push.
///
/// - `settings.json` is the app's: whom to report to and whether the end user agreed to analytics.
/// - `delivered/<id>.json` says a push arrived. The extension writes one as it arrives; whoever
///   reported it, the extension or the app, removes it.
/// - `badge` is the number on the app's icon, which iOS tells an extension nothing about.
///
/// The app's side is `PushExtensionFiles` in the SDK, which must keep to these names.
struct PushGroup: Sendable {
    struct Settings: Codable, Equatable, Sendable {
        var version: Int
        var publishableKey: String
        var baseUrl: String
        /// Whether arrivals may be reported.
        var reportsDeliveries: Bool
    }

    struct Delivered: Codable, Equatable, Sendable {
        /// Milliseconds since 1970.
        var deliveredAt: Double
    }

    /// What one report takes, and how many wait at most when none gets through.
    static let reportSize = 100
    static let keptDeliveries = 500

    let directory: URL

    init(container: URL, appId: String) {
        directory = container.appendingPathComponent(
            "Library/Application Support/voidhash/push/\(appId)", isDirectory: true)
    }

    private var deliveredDirectory: URL {
        return directory.appendingPathComponent("delivered", isDirectory: true)
    }

    /// `nil` until the app was opened with the same App Group.
    func settings() -> Settings? {
        guard let data = try? Data(contentsOf: directory.appendingPathComponent("settings.json")),
            let settings = try? JSONDecoder().decode(Settings.self, from: data),
            settings.version == 1
        else { return nil }
        return settings
    }

    func recordDelivered(_ id: String, at time: Double) {
        guard deliveredIds().count < Self.keptDeliveries else { return }
        write(
            Delivered(deliveredAt: time),
            to: deliveredDirectory.appendingPathComponent("\(id).json"))
    }

    /// The pushes still to report, `first` ahead of the others.
    func delivered(first: String) -> [(id: String, deliveredAt: Double)] {
        let others = deliveredIds().filter { $0 != first }
        return ([first] + others).prefix(Self.reportSize).compactMap { id in
            let file = deliveredDirectory.appendingPathComponent("\(id).json")
            guard let data = try? Data(contentsOf: file),
                let delivered = try? JSONDecoder().decode(Delivered.self, from: data)
            else { return nil }
            return (id, delivered.deliveredAt)
        }
    }

    func forgetDelivered(_ ids: [String]) {
        for id in ids {
            try? FileManager.default.removeItem(
                at: deliveredDirectory.appendingPathComponent("\(id).json"))
        }
    }

    /// Sets the app icon's number, or raises it, and returns what it is then; `nil` when it can't
    /// be kept, since raising an unknown number would show a wrong one.
    func changeBadge(_ change: (Int) -> Int) -> Int? {
        try? FileManager.default.createDirectory(
            at: directory, withIntermediateDirectories: true, attributes: Self.directoryAttributes)
        // Two pushes at once, or the app beside one, must not both raise the same number.
        let lock = open(directory.appendingPathComponent("badge.lock").path, O_CREAT | O_RDWR, 0o600)
        guard lock >= 0 else { return nil }
        defer { close(lock) }
        // Held for a moment only. Whatever keeps it longer must not keep the notification.
        var isLocked = flock(lock, LOCK_EX | LOCK_NB) == 0
        for _ in 0..<50 where !isLocked {
            usleep(10_000)
            isLocked = flock(lock, LOCK_EX | LOCK_NB) == 0
        }
        guard isLocked else { return nil }
        defer { _ = flock(lock, LOCK_UN) }
        let file = directory.appendingPathComponent("badge")
        let current = (try? String(contentsOf: file, encoding: .utf8)).flatMap { Int($0) } ?? 0
        let next = max(0, change(current))
        guard (try? Data(String(next).utf8).write(to: file, options: Self.writing)) != nil else {
            return nil
        }
        return next
    }

    private func deliveredIds() -> [String] {
        let names =
            (try? FileManager.default.contentsOfDirectory(atPath: deliveredDirectory.path)) ?? []
        return names.compactMap { name in
            guard name.hasSuffix(".json") else { return nil }
            let id = String(name.dropLast(5))
            return RichPush.isId(id) ? id : nil
        }
    }

    private func write(_ value: some Encodable, to file: URL) {
        try? FileManager.default.createDirectory(
            at: file.deletingLastPathComponent(), withIntermediateDirectories: true,
            attributes: Self.directoryAttributes)
        try? JSONEncoder().encode(value).write(to: file, options: Self.writing)
    }

    // A push arrives while the device is locked.
    #if os(macOS) || os(Linux)
        static let writing: Data.WritingOptions = .atomic
        static var directoryAttributes: [FileAttributeKey: Any]? { return nil }
    #else
        static let writing: Data.WritingOptions = [
            .atomic, .completeFileProtectionUntilFirstUserAuthentication,
        ]
        static var directoryAttributes: [FileAttributeKey: Any]? {
            return [.protectionKey: FileProtectionType.completeUntilFirstUserAuthentication]
        }
    #endif
}
