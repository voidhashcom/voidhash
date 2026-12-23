// swift-tools-version: 6.0
import PackageDescription

// Local tests build the client and core without a renderer binary. The repository manifest
// includes the native renderer in the Voidhash product customers install.
let package = Package(
    name: "Voidhash",
    platforms: [.iOS(.v15), .macOS(.v13)],
    products: [
        .library(name: "VoidhashCore", targets: ["VoidhashCore"]),
        .library(name: "Voidhash", targets: ["Voidhash"]),
        .library(
            name: "VoidhashNotificationService", targets: ["VoidhashNotificationService"]),
    ],
    targets: [
        .target(name: "VoidhashCore", resources: [.copy("PrivacyInfo.xcprivacy")]),
        .target(name: "Voidhash", dependencies: ["VoidhashCore"]),
        .target(name: "VoidhashNotificationService"),
    ]
)
