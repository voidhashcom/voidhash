import VoidhashCore

/// What to report when the app reads a flag an A/B test decides, from the latest evaluations of
/// one identity, and what was reported already, so reading a flag again sends nothing.
struct FlagExposureLedger {
    /// The event a read is reported as. Voidhash turns it into the person's exposure to the test
    /// and stores no event of this name.
    static let event = "$feature_flag_read"
    /// The property proving which arm of which test the person was given.
    static let tokenProperty = "exposureToken"

    private var distinctId = ""
    private var exposures: [String: SdkFeatureFlagExposure] = [:]
    private var reported: Set<String> = []

    /// Keeps the exposures of `flags`, an evaluation of `keys` (every flag when `nil` or empty)
    /// for `distinctId`. Another identity's are dropped.
    mutating func keep(_ flags: [SdkFeatureFlagResult], keys: [String]?, distinctId: String) {
        if distinctId != self.distinctId {
            self = FlagExposureLedger()
            self.distinctId = distinctId
        }
        if let keys, !keys.isEmpty {
            keys.forEach { exposures[$0] = nil }
        } else {
            exposures = [:]
        }
        for flag in flags {
            exposures[flag.key] = flag.exposure
        }
    }

    func exposure(of flagKey: String, for distinctId: String) -> SdkFeatureFlagExposure? {
        return distinctId == self.distinctId ? exposures[flagKey] : nil
    }

    /// Marks `exposure` as reported; `false` when it was already.
    mutating func take(_ exposure: SdkFeatureFlagExposure) -> Bool {
        return reported.insert(exposure.id).inserted
    }

    /// Lets every exposure be reported again: a change of consent may have discarded the reports.
    mutating func forgetReported() {
        reported = []
    }
}
