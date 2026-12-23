import Foundation

/// Who used the app, in which version and when, kept on the device while crash reports are on.
///
/// The system hands a crash over at a later launch, when someone else may be signed in and the app
/// updated. A crash is credited only to someone who can be told from this; to nobody otherwise.
struct CrashTimeline: Codable, Sendable, Equatable {
    struct Entry: Codable, Sendable, Equatable {
        /// When the launch or the sign-in was, in epoch milliseconds. It lasts until the next one.
        let since: Double
        let distinctId: String
        let appVersion: String?
        let processId: Int32
    }

    private static let maxEntries = 20
    /// MetricKit keeps reports for days at most; whoever left before then is forgotten.
    private static let maxAgeMilliseconds: Double = 30 * 24 * 60 * 60 * 1000

    private(set) var entries: [Entry] = []

    mutating func note(_ entry: Entry) {
        if let last = entries.last, last.distinctId == entry.distinctId,
            last.appVersion == entry.appVersion, last.processId == entry.processId
        {
            return
        }
        entries = Array(
            (entries.filter { entry.since - $0.since <= CrashTimeline.maxAgeMilliseconds }
                + [entry]).suffix(CrashTimeline.maxEntries))
    }

    /// The one person `crash` can have happened to, or `nil` when it is nobody known or could be
    /// one of several.
    func person(of crash: CrashDiagnostic, runningProcessId: Int32) -> String? {
        let candidates = entries.indices.filter { index in
            let entry = entries[index]
            let until = index + 1 < entries.count ? entries[index + 1].since : .infinity
            // The process that runs now has not crashed.
            return entry.processId != runningProcessId
                && (entry.appVersion ?? "") == crash.appVersion
                && (crash.details?.processId ?? entry.processId) == entry.processId
                && entry.since <= crash.occurredAt
                && until >= (crash.began ?? crash.occurredAt)
        }
        let people = Set(candidates.map { entries[$0].distinctId })
        return people.count == 1 ? people.first : nil
    }
}
