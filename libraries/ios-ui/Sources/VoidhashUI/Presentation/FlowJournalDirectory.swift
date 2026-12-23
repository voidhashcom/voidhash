import Foundation

/// Where closed flows keep their attempt journal: a directory of the app's own, in Application
/// Support, that backups leave out. Records are scoped inside it by the core, so one directory
/// serves every organization, project and signed-in person.
enum FlowJournalDirectory {
    static let name = "voidhash-flow-attempts"

    /// The directory under `base` (the app's Application Support by default), created when
    /// missing. Throws when it cannot be created or kept out of backups: a flow that records an
    /// attempt is then not shown.
    static func url(in base: URL? = nil) throws -> URL {
        let manager = FileManager.default
        let root =
            try base
            ?? manager.url(
                for: .applicationSupportDirectory, in: .userDomainMask, appropriateFor: nil,
                create: true)
        var directory = root.appendingPathComponent(name, isDirectory: true)
        var attributes: [FileAttributeKey: Any] = [:]
        #if os(iOS)
            attributes[.protectionKey] = FileProtectionType.completeUntilFirstUserAuthentication
        #endif
        try manager.createDirectory(
            at: directory, withIntermediateDirectories: true, attributes: attributes)
        var values = URLResourceValues()
        values.isExcludedFromBackup = true
        try directory.setResourceValues(values)
        return directory
    }
}
