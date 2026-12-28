// swift-tools-version: 6.0
import PackageDescription

// Swift Package Manager installs the SDK from this repository's URL. The local manifest in
// libraries/ios builds the same client and core for tests without downloading the renderer.
let package = Package(
    name: "Voidhash",
    platforms: [.iOS(.v15), .macOS(.v13)],
    products: [
        .library(name: "VoidhashCore", targets: ["VoidhashCore"]),
        .library(name: "Voidhash", targets: ["Voidhash", "VoidhashUI"]),
        // For an app's Notification Service Extension: it needs nothing of the others.
        .library(
            name: "VoidhashNotificationService", targets: ["VoidhashNotificationService"]),
    ],
    targets: [
        .target(
            name: "VoidhashCore",
            path: "libraries/ios/Sources/VoidhashCore",
            resources: [.copy("PrivacyInfo.xcprivacy")]
        ),
        .target(
            name: "Voidhash",
            dependencies: ["VoidhashCore"],
            path: "libraries/ios/Sources/Voidhash"
        ),
        .target(
            name: "VoidhashNotificationService",
            path: "libraries/ios/Sources/VoidhashNotificationService"
        ),
    ]
)

// Each release pins its prebuilt renderer here. Voidhash includes the renderer, and the
// separate product stays available for apps importing its view types directly.
let voidhashUICore: (url: String, checksum: String)? = (
    url: "https://github.com/voidhashcom/voidhash/releases/download/0.8.0/VoidhashUICore.xcframework.zip",
    checksum: "ee89f02c72e2bef63d1ef483595153b805ad32a1cb6f21e38fea192328d24162"
)

if let voidhashUICore {
    package.products.append(.library(name: "VoidhashUI", targets: ["VoidhashUI"]))
    package.targets += [
        .binaryTarget(
            name: "VoidhashUICore",
            url: voidhashUICore.url,
            checksum: voidhashUICore.checksum
        ),
        .target(
            name: "VoidhashUI",
            dependencies: [
                "Voidhash",
                "VoidhashCore",
                .target(name: "VoidhashUICore", condition: .when(platforms: [.iOS])),
            ],
            path: "libraries/ios-ui/Sources/VoidhashUI",
            linkerSettings: [
                .linkedFramework("CoreText"),
                .linkedFramework("QuartzCore", .when(platforms: [.iOS])),
            ]
        ),
    ]
}
