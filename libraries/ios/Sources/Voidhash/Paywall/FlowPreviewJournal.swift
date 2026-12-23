import Foundation

/// The attempt journal of one run of a draft in Studio's on-device preview: a scope of its own,
/// with a fresh subject generation and the build as its release, in a temporary directory that
/// is removed when the run ends. Nothing a preview records reaches the app's own journal.
struct FlowPreviewJournal {
    /// The scope, a JSON array of five non-blank strings: organization, project and
    /// environment (unknown to a preview device, so named `preview`), a fresh subject
    /// generation, and the build.
    let scope: String
    let directory: URL

    /// A journal for build `buildId` in a new directory under `base`. Throws when the build has
    /// no usable id or the directory cannot be created; the draft is then not shown.
    init(buildId: String, in base: URL = FileManager.default.temporaryDirectory) throws {
        let elements = ["preview", "preview", "preview", UUID().uuidString.lowercased(), buildId]
        guard elements.allSatisfy(FlowDeliveryTrust.isJournalScopeElement) else {
            throw FlowError.unavailable
        }
        let encoder = JSONEncoder()
        encoder.outputFormatting = .withoutEscapingSlashes
        scope = String(decoding: try encoder.encode(elements), as: UTF8.self)
        directory = base.appendingPathComponent(
            "voidhash-flow-preview-\(UUID().uuidString.lowercased())", isDirectory: true)
        try FileManager.default.createDirectory(at: directory, withIntermediateDirectories: true)
    }

    /// What the renderer is handed to show the draft with this journal, approving the app calls
    /// the build simulates.
    func display(endpoints: [String]) -> FlowDisplay {
        var display = FlowDisplay()
        display.journalScope = scope
        display.journalDirectory = directory
        display.endpoints = endpoints
        return display
    }

    /// Removes the directory and everything recorded in it.
    func remove() {
        try? FileManager.default.removeItem(at: directory)
    }
}
