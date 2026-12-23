import Foundation

/// What the paywall engine an app links can run.
///
/// The SDK sends it when it resolves a paywall, so the backend serves only flows the engine can
/// show; a flow that needs more is answered as a location with nothing showing. An app without
/// the engine sends nothing and is served only flows the first engine release could show.
public struct FlowEngineCapabilities: Sendable, Equatable {
    /// Header carrying ``packageAbiVersion``.
    public static let packageAbiHeader = "x-ui-package-abi"
    /// Header carrying ``guestAbiVersion``.
    public static let guestAbiHeader = "x-ui-guest-abi"
    /// Header carrying ``nativeComponents``, comma-separated.
    public static let nativeComponentsHeader = "x-ui-native-components"
    /// Header carrying ``runtimeBridgeVersion``.
    public static let runtimeBridgeHeader = "x-ui-runtime-bridge"
    /// Header carrying ``family``.
    public static let familyHeader = "x-ui-family"
    /// Header carrying ``packageFlags``.
    public static let packageFlagsHeader = "x-ui-package-flags"
    /// Header carrying ``drawList``.
    public static let drawListHeader = "x-ui-draw-list"
    /// Header carrying ``features``, comma-separated.
    public static let featuresHeader = "x-ui-features"

    /// The only flow family, package format and package flags a signed flow is delivered in.
    @_spi(VoidhashFlows) public static let deliveredFamily = "flow:1"
    @_spi(VoidhashFlows) public static let deliveredPackageAbi = 19
    @_spi(VoidhashFlows) public static let deliveredPackageFlags = 1

    /// Every feature an engine may declare, in the order the header lists them.
    static let knownFeatures = [
        "as-buffer-1", "as-draw-1", "as-draw-2", "as-ports-1", "closed-accessibility-1",
        "closed-accessibility-2", "closed-logic", "feedback-1", "keyed-paging-1", "store-results",
    ]

    /// Newest flow package format version the engine reads.
    public let packageAbiVersion: Int
    /// Newest code component ABI version the engine runs; it runs every older one.
    public let guestAbiVersion: Int
    /// The native components the engine provides, as `id@version`.
    public let nativeComponents: [String]
    /// Newest runtime bridge the engine hosts when it runs the flow runtime as a downloaded
    /// module, else `nil`. Such an engine reads no package format itself, so the backend serves
    /// it any release a runtime module is offered for.
    public let runtimeBridgeVersion: Int?
    /// The flow family the engine runs, such as `flow:1`; `nil` for an engine that reports none.
    public let family: String?
    /// The package flags the engine reads; `nil` for an engine that reports none.
    public let packageFlags: Int?
    /// The drawing list version the engine paints: 3 with weighted text, 2 for basic drawing,
    /// 0 without drawing; `nil` for an engine that reports none.
    public let drawList: Int?
    /// The optional runtime features the engine provides, in the order it reports them.
    public let features: [String]

    public init(
        packageAbiVersion: Int, guestAbiVersion: Int, nativeComponents: [String],
        runtimeBridgeVersion: Int? = nil, family: String? = nil, packageFlags: Int? = nil,
        drawList: Int? = nil, features: [String] = []
    ) {
        self.packageAbiVersion = packageAbiVersion
        self.guestAbiVersion = guestAbiVersion
        self.nativeComponents = nativeComponents
        self.runtimeBridgeVersion = runtimeBridgeVersion
        self.family = family
        self.packageFlags = packageFlags
        self.drawList = drawList
        self.features = features
    }

    /// The `resolve-paywall` headers that report the engine.
    public var headers: [String: String] {
        var headers = [
            Self.packageAbiHeader: String(packageAbiVersion),
            Self.guestAbiHeader: String(guestAbiVersion),
            Self.nativeComponentsHeader: nativeComponents.joined(separator: ","),
        ]
        if let runtimeBridgeVersion {
            headers[Self.runtimeBridgeHeader] = String(runtimeBridgeVersion)
        }
        if let family {
            headers[Self.familyHeader] = family
        }
        if let packageFlags {
            headers[Self.packageFlagsHeader] = String(packageFlags)
        }
        if let drawList {
            headers[Self.drawListHeader] = String(drawList)
        }
        if !features.isEmpty {
            headers[Self.featuresHeader] = features.joined(separator: ",")
        }
        return headers
    }

    /// Whether the engine reports exactly what a signed flow is delivered for: the linked flow
    /// runtime (no downloaded module), family `flow:1`, package format 19 with flags 1, code
    /// components of ABI 5 or none, a known drawing list, and a well-formed feature list that
    /// includes `closed-logic` and only features whose prerequisites it also reports.
    ///
    /// An engine that reports anything else is never shown a signed flow, and is never shown an
    /// unsigned flow of format 19 either.
    public var runsSignedFlows: Bool {
        guard runtimeBridgeVersion == nil, family == Self.deliveredFamily,
            packageAbiVersion == Self.deliveredPackageAbi, packageFlags == Self.deliveredPackageFlags,
            guestAbiVersion == 0 || guestAbiVersion == 5, let drawList, [0, 2, 3].contains(drawList),
            Set(features).count == features.count, features.allSatisfy(Self.knownFeatures.contains),
            features.contains("closed-logic"), Set(nativeComponents).count == nativeComponents.count,
            nativeComponents.count <= 256,
            nativeComponents.allSatisfy({ !$0.isEmpty && !$0.contains(",") && $0.contains("@") })
        else { return false }
        let has = Set(features)
        if has.contains("as-ports-1") || has.contains("as-buffer-1"), guestAbiVersion != 5 { return false }
        if has.contains("as-draw-1"), guestAbiVersion != 5 || drawList < 2 { return false }
        if has.contains("as-draw-2"), !has.contains("as-draw-1") || drawList != 3 { return false }
        return true
    }

    /// Identifies these capabilities in the key of a cached `resolve-paywall` answer.
    ///
    /// The backend answers by what the engine can run, so an answer cached for one engine must
    /// not serve another: after an app update brings a newer engine, a "nothing showing" cached
    /// for the old one would otherwise hide a paywall the new one can show. Native components are
    /// sorted, so their order does not matter.
    public var cacheKey: String {
        let natives = nativeComponents.sorted().joined(separator: ",")
        // An engine running modules is served by other rules, so its answers are its own; the
        // key of an engine running the linked runtime is unchanged.
        let runtime = runtimeBridgeVersion.map { "|r\($0)" } ?? ""
        // An engine that reports the delivered family is answered with signed flows bound to the
        // exact report, so every reported field and the feature order are part of its key. The
        // key of an engine that reports no family is unchanged.
        let delivery =
            family.map {
                "|f\($0)|p\(packageFlags.map(String.init) ?? "")|d\(drawList.map(String.init) ?? "")|"
                    + features.joined(separator: ",")
            } ?? ""
        return "e"
            + CacheNamespace.hash(
                "\(packageAbiVersion)|\(guestAbiVersion)|\(natives)\(runtime)\(delivery)")
    }
}
