import Foundation
import VoidhashCore

/// A variant of a feature flag, for ``FeatureFlagOptions/variantDefaults`` and
/// `VoidhashClient.overrideFeatureFlag(_:to:)`.
public struct FeatureFlagVariant: Sendable, Equatable {
    /// The variant's key, as in Studio.
    public var key: String
    /// The variant's value: any JSON.
    public var payload: JSONValue?

    public init(key: String, payload: JSONValue? = nil) {
        self.key = key
        self.payload = payload
    }

    /// The flag `flagKey` as it reads while it is on with this variant and nothing evaluated it.
    func flag(_ flagKey: String) -> SdkFeatureFlagResult {
        return SdkFeatureFlagResult(
            enabled: true, key: flagKey, variantKey: key, payload: payload)
    }
}

extension FeatureFlagOptions {
    /// What a flag reads as while it has no evaluated value; `nil` without a default.
    func defaultFlag(_ key: String) -> SdkFeatureFlagResult? {
        return variantDefaults[key]?.flag(key)
            ?? defaults[key].map { SdkFeatureFlagResult(enabled: $0, key: key) }
    }

    /// `flags` with a result for every key in `keys` that has none but a default.
    func completing(_ flags: [SdkFeatureFlagResult], keys: [String]?) -> [SdkFeatureFlagResult] {
        var completed = flags
        for key in keys ?? [] where !completed.contains(where: { $0.key == key }) {
            if let flag = defaultFlag(key) {
                completed.append(flag)
            }
        }
        return completed
    }
}

/// What ``VoidhashClient/setFlagContext(_:)`` gave for one person, in memory only.
struct FlagContext: Sendable {
    /// The attributes, as ``checked(_:)`` returned them.
    let traits: [String: JSONValue]
    /// Whose context it is: nobody else's flags are evaluated with it.
    let owner: String
    /// Names the attributes without holding them, so an evaluation made with them can be cached
    /// and found again.
    let id: String

    /// `nil` for no attributes, which is no context.
    init?(_ traits: [String: JSONValue], owner: String) {
        guard !traits.isEmpty else {
            return nil
        }
        let encoder = JSONEncoder()
        encoder.outputFormatting = [.sortedKeys]
        // Finite numbers, text, booleans and null always encode.
        let text = (try? encoder.encode(traits)).map { String(decoding: $0, as: UTF8.self) } ?? ""
        self.traits = traits
        self.owner = owner
        id = CacheNamespace.hash(text) + CacheNamespace.hash("context:" + text)
    }

    /// `traits`, unless Voidhash would refuse them as a person's attributes.
    ///
    /// - Throws: ``VoidhashStoreError`` with `INVALID_ARGUMENT`.
    static func checked(_ traits: [String: JSONValue]) throws -> [String: JSONValue] {
        if !traits.isEmpty, let mistake = PersonOperations(set: traits).mistake {
            throw VoidhashStoreError.invalidArgument(mistake)
        }
        return traits
    }
}

/// The flags the app overrides on this device, in memory only.
struct FlagOverrides: Sendable {
    /// Overrides are for the people who build and test an app: a release build has a production
    /// key.
    static func areAllowed(isDebugConfiguration: Bool, publishableKey: String?) -> Bool {
        return isDebugConfiguration || publishableKey?.hasPrefix("vh_pk_test_") == true
    }

    private(set) var flags: [String: SdkFeatureFlagResult] = [:]

    /// Makes `key` read as `flag`, or as evaluated with `nil`.
    mutating func set(_ key: String, to flag: SdkFeatureFlagResult?) {
        flags[key] = flag
    }

    /// `evaluated`, the evaluation of `keys` (every flag when `nil` or empty), with the overrides
    /// in it.
    func applied(to evaluated: [SdkFeatureFlagResult], keys: [String]?) -> [SdkFeatureFlagResult] {
        guard !flags.isEmpty else {
            return evaluated
        }
        let overriding = flags.values.filter { flag in
            guard let keys, !keys.isEmpty else {
                return true
            }
            return keys.contains(flag.key)
        }
        return evaluated.filter { flags[$0.key] == nil } + overriding.sorted { $0.key < $1.key }
    }
}
