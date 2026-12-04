// swift-tools-version: 6.4

import Foundation
import PackageDescription

// The iOS side of @voidhash/nitro-ui, built from NitroUI's native module template. `nitro-ui
// prepare` copies this manifest into the app's `.nitro/native/app-nitrovoidhash/`, next to links
// to this package's folders, so paths here resolve from there: `../nitro-core` is NitroUI's.

let name = "NitroVoidhash"
let generated = "nitrogen/generated"

// The Voidhash iOS SDK this bridge runs on: the public repository at this package's native SDK
// version (`voidhash.nativeSdkVersion` in package.json, else its `version`), since the SDKs are
// released together. Written here rather than read from package.json: SwiftPM caches a manifest's
// evaluation by its text and environment, so an upgrade that changed only package.json would keep
// the old pin. A test checks that the two agree.
let voidhashSdkVersion = "0.5.0"

// To build against unreleased iOS SDK sources, set `VOIDHASH_IOS_SDK_PATH` in the environment that
// builds the app, for example `VOIDHASH_IOS_SDK_PATH=~/voidhash bun run ios`, to either:
//
// - a checkout of the public repository (the directory holding its root Package.swift): the SDK
//   and the renderer build from its sources, on the renderer core of the release it names; or
// - a directory holding a `VoidhashUI` package of the renderer (its sources in
//   `Sources/VoidhashUI`) beside the SDK's own package in `../ios`, such as one whose manifest
//   links a renderer core you built yourself.
//
// Xcode lists every file under the directory, so keep build output and dependencies out of it.
// A change takes effect on the next build; after switching to a directory of another name, run
// `nitro-ui prepare --clean` first, or Xcode keeps looking for the old package's products.
let voidhashSdkPath = Context.environment["VOIDHASH_IOS_SDK_PATH"].flatMap { path in
  path.isEmpty ? nil : URL(fileURLWithPath: NSString(string: path).expandingTildeInPath).path
}
let rendererPackagePath = voidhashSdkPath.flatMap { path in
  FileManager.default.fileExists(atPath: "\(path)/Sources/VoidhashUI") ? path : nil
}
let sdkPackagePath =
  rendererPackagePath.map { URL(fileURLWithPath: "\($0)/../ios").standardized.path }
  ?? voidhashSdkPath
let voidhashSdk: [Package.Dependency] =
  if let sdkPackagePath {
    [sdkPackagePath, rendererPackagePath].compactMap { $0 }.map { .package(path: $0) }
  } else {
    [
      .package(
        url: "https://github.com/voidhashcom/voidhash", exact: Version(stringLiteral: voidhashSdkVersion))
    ]
  }
// SwiftPM names a package after the last component of its URL or path.
func packageName(at path: String?) -> String {
  URL(fileURLWithPath: path ?? "voidhash").lastPathComponent.lowercased()
}
let voidhashSdkPackage = packageName(at: sdkPackagePath)
let rendererPackage = packageName(at: rendererPackagePath ?? sdkPackagePath)

let nitroDependencies: [Target.Dependency] = [
  .product(name: "NitroModules", package: "nitro-core")
]
// `VoidhashUI` is the flow renderer `presentFlow()` needs. It is linked for every app, so paywalls
// work without a step in Xcode; the SDK finds it at runtime by its Objective-C class name, which
// the bridge never references, so it is linked by product rather than by an import.
let voidhashDependencies: [Target.Dependency] = [
  .product(name: "Voidhash", package: voidhashSdkPackage),
  .product(name: "VoidhashCore", package: voidhashSdkPackage),
  .product(name: "VoidhashUI", package: rendererPackage),
]
let cxxSettings: [CXXSetting] = [
  .define("DEBUG", .when(configuration: .debug)),
  .define("NDEBUG", .when(configuration: .release)),
  .disableWarning("nullability-extension"),
]
// `ios/Shared` holds the sources shared with the React Native SDK, which the package's build copies
// in.
let swiftSources = ["ios", "\(generated)/apple/swift"]
let bridgeSources = ["c++", "\(name)-Swift-Cxx-Bridge.cpp", "\(name)Autolinking.cpp"]
let cxxSources = ["\(generated)/shared/c++"]

let package = Package(
  name: name,
  platforms: [.iOS(.v16), .macOS(.v13)],
  products: [
    .library(name: name, targets: ["\(name)Cxx", name, "\(name)SwiftBridge"])
  ],
  dependencies: [
    .package(path: "../nitro-core")
  ] + voidhashSdk,
  targets: [
    .target(
      name: "\(name)Cxx",
      dependencies: nitroDependencies,
      path: ".",
      exclude: excludes(in: ".", keeping: cxxSources),
      sources: cxxSources,
      publicHeadersPath: "\(generated)/shared/c++/include",
      cxxSettings: cxxSettings
    ),
    .target(
      name: "\(name)AppleCxx",
      dependencies: [.target(name: "\(name)Cxx")] + nitroDependencies,
      path: "\(generated)/apple/\(name)AppleCxx",
      cxxSettings: cxxSettings
    ),
    .target(
      name: name,
      dependencies: [.target(name: "\(name)AppleCxx")] + nitroDependencies + voidhashDependencies,
      path: ".",
      exclude: excludes(in: ".", keeping: swiftSources),
      sources: swiftSources,
      cxxSettings: cxxSettings,
      swiftSettings: [
        .swiftLanguageMode(.v6),
        // Not the template's InternalImportsByDefault: the shared sources keep plain imports and
        // declare public API over the SDK's types.
        .enableUpcomingFeature("MemberImportVisibility"),
        .interoperabilityMode(.Cxx),
        .unsafeFlags(["-Xfrontend", "-clang-header-expose-decls=has-expose-attr-or-stdlib"]),
        .unsafeFlags([
          "-Xfrontend", "-clang-header-expose-module",
          "-Xfrontend", "NitroModules=NitroModules-Swift.h",
        ]),
      ]
    ),
    .target(
      name: "\(name)SwiftBridge",
      dependencies: [.target(name: name), .target(name: "\(name)AppleCxx")] + nitroDependencies,
      path: "\(generated)/apple",
      exclude: excludes(in: "\(generated)/apple", keeping: bridgeSources) + ["c++/include"],
      sources: bridgeSources,
      publicHeadersPath: "c++/include",
      cxxSettings: cxxSettings + [
        .unsafeFlags(["-I${GENERATED_MODULEMAP_DIR}", "-fno-modules"])
      ]
    ),
  ],
  cxxLanguageStandard: .cxx20
)

/// Every entry under `path` that is not one of `sources` or a folder leading to one, so a target
/// rooted at the package compiles only its own sources.
func excludes(in path: String, keeping sources: [String]) -> [String] {
  var parents: Set<String> = [""]
  for source in sources {
    var components = source.split(separator: "/").dropLast()
    while !components.isEmpty {
      parents.insert(components.joined(separator: "/"))
      components = components.dropLast()
    }
  }
  let root = URL(fileURLWithPath: Context.packageDirectory).appendingPathComponent(path)
  return parents.sorted().flatMap { parent in
    let entries =
      (try? FileManager.default.contentsOfDirectory(
        atPath: root.appendingPathComponent(parent).path)) ?? []
    return entries.sorted().compactMap { entry in
      let entryPath = parent.isEmpty ? entry : "\(parent)/\(entry)"
      return entry.hasPrefix(".") || sources.contains(entryPath) || parents.contains(entryPath)
        ? nil : entryPath
    }
  }
}
