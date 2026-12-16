import Foundation
import VoidhashCore

/// The install id, queued evidence and push credential must not follow a backup to another phone.
actor InstallStorage: CacheAdapter {
    private let namespace: String
    private let diagnostics: DiagnosticEmitter

    init(namespace: String, diagnostics: DiagnosticEmitter) {
        self.namespace = namespace
        self.diagnostics = diagnostics
    }

    private func file(_ key: String, create: Bool) throws -> URL {
        let base = try FileManager.default.url(
            for: .applicationSupportDirectory, in: .userDomainMask,
            appropriateFor: nil, create: create)
        var directory = base.appendingPathComponent(
            "Voidhash/\(namespace)install", isDirectory: true)
        if create {
            try FileManager.default.createDirectory(
                at: directory, withIntermediateDirectories: true)
            var values = URLResourceValues()
            values.isExcludedFromBackup = true
            try directory.setResourceValues(values)
        }
        return directory.appendingPathComponent(key)
    }

    func get(_ key: String) -> String? {
        try? String(contentsOf: file(key, create: false), encoding: .utf8)
    }

    func set(_ key: String, value: String) {
        do {
            try Data(value.utf8).write(to: file(key, create: true), options: .atomic)
        } catch {
            diagnostics.emit(
                .cache, code: "INSTALL_STORAGE_WRITE_FAILED", operation: "install.persist",
                message: "Could not persist device-local state")
        }
    }

    func delete(_ key: String) {
        try? FileManager.default.removeItem(at: file(key, create: false))
    }
}
