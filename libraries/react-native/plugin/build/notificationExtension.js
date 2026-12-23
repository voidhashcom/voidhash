"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.withNotificationExtension = void 0;
/* oxlint-disable effect/use-path-service, effect/use-filesystem-service, effect/avoid-node-imports, effect/avoid-native-object-helpers, effect/imperative-loops, effect/avoid-sync-fs, effect/prefer-effect-is, effect/prefer-option-over-null -- Expo plugins run in CommonJS and cannot import the ESM-only Effect runtime. */
const node_fs_1 = require("node:fs");
const node_path_1 = require("node:path");
const config_plugins_1 = require("expo/config-plugins");
/** Name of the target, of its folder and, as its module, of the class iOS starts. */
const TARGET = "VoidhashNotificationService";
const INFO_PLIST = `${TARGET}-Info.plist`;
const ENTITLEMENTS = `${TARGET}.entitlements`;
/** The Swift files of the iOS SDK's extension, which this package carries a copy of. */
const SOURCES = (0, node_path_1.resolve)(__dirname, "../notification-service");
const propertyListValue = (value) => {
  if (typeof value === "string") {
    const text = value.replaceAll("&", "&amp;").replaceAll("<", "&lt;").replaceAll(">", "&gt;");
    return `<string>${text}</string>`;
  }
  if (Array.isArray(value)) return `<array>${value.map(propertyListValue).join("")}</array>`;
  const entries = Object.entries(value).map(
    ([key, entry]) => `<key>${key}</key>${propertyListValue(entry)}`,
  );
  return `<dict>\n${entries.join("\n")}\n</dict>`;
};
/** Expo's own writer is no dependency an app is sure to have where this can find it. */
const propertyList = (value) => `<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE plist PUBLIC "-//Apple//DTD PLIST 1.0//EN" "http://www.apple.com/DTDs/PropertyList-1.0.dtd">
<plist version="1.0">
${propertyListValue(value)}
</plist>
`;
/**
 * Adds the target of the Notification Service Extension with its files, entitlements and signing.
 * Its sources are compiled into it, so it links nothing: iOS gives it 24 MB of memory.
 */
const withNotificationExtension = (config, { appGroup }) => {
  const entitlements =
    appGroup === undefined ? {} : { "com.apple.security.application-groups": [appGroup] };
  const appId = config.ios?.bundleIdentifier;
  if (appId === undefined) throw new TypeError("notificationExtension needs ios.bundleIdentifier");
  const extensionId = `${appId}.${TARGET}`;
  // EAS Build makes the provisioning profile of every target it is told of.
  config.extra ??= {};
  const ios = ((((config.extra.eas ??= {}).build ??= {}).experimental ??= {}).ios ??= {});
  const extensions = (ios.appExtensions ??= []);
  if (!extensions.some((extension) => extension.targetName === TARGET)) {
    extensions.push({ targetName: TARGET, bundleIdentifier: extensionId, entitlements });
  }
  const withFiles = (0, config_plugins_1.withDangerousMod)(config, [
    "ios",
    (modConfig) => {
      const directory = (0, node_path_1.resolve)(modConfig.modRequest.platformProjectRoot, TARGET);
      (0, node_fs_1.mkdirSync)(directory, { recursive: true });
      for (const name of (0, node_fs_1.readdirSync)(SOURCES)) {
        (0, node_fs_1.copyFileSync)(
          (0, node_path_1.resolve)(SOURCES, name),
          (0, node_path_1.resolve)(directory, name),
        );
      }
      const info = {
        CFBundleDevelopmentRegion: "$(DEVELOPMENT_LANGUAGE)",
        CFBundleDisplayName: TARGET,
        CFBundleExecutable: "$(EXECUTABLE_NAME)",
        CFBundleIdentifier: "$(PRODUCT_BUNDLE_IDENTIFIER)",
        CFBundleInfoDictionaryVersion: "6.0",
        CFBundleName: "$(PRODUCT_NAME)",
        CFBundlePackageType: "$(PRODUCT_BUNDLE_PACKAGE_TYPE)",
        // Apple refuses an extension of another version than its app.
        CFBundleShortVersionString: modConfig.version ?? "1.0.0",
        CFBundleVersion: modConfig.ios?.buildNumber ?? "1",
        NSExtension: {
          NSExtensionPointIdentifier: "com.apple.usernotifications.service",
          NSExtensionPrincipalClass: `$(PRODUCT_MODULE_NAME).${TARGET}`,
        },
        ...(appGroup === undefined ? {} : { VoidhashAppGroup: appGroup }),
      };
      (0, node_fs_1.writeFileSync)(
        (0, node_path_1.resolve)(directory, INFO_PLIST),
        propertyList(info),
      );
      (0, node_fs_1.writeFileSync)(
        (0, node_path_1.resolve)(directory, ENTITLEMENTS),
        propertyList(entitlements),
      );
      return modConfig;
    },
  ]);
  return (0, config_plugins_1.withXcodeProject)(withFiles, (projectConfig) => {
    const project = projectConfig.modResults;
    // A later prebuild over the same project finds it there.
    const known = project.pbxTargetByName(TARGET) ?? project.pbxTargetByName(`"${TARGET}"`);
    if (!known) {
      const files = (0, node_fs_1.readdirSync)(SOURCES);
      const group = project.addPbxGroup([...files, INFO_PLIST, ENTITLEMENTS], TARGET, TARGET);
      const main = project.getFirstProject().firstProject.mainGroup;
      project.addToPbxGroup(group.uuid, main);
      // Absent from a project with a single target, and expected by `addTarget`.
      const objects = project.hash.project.objects;
      objects.PBXTargetDependency ??= {};
      objects.PBXContainerItemProxy ??= {};
      const target = project.addTarget(TARGET, "app_extension", TARGET, extensionId);
      project.addBuildPhase(files, "PBXSourcesBuildPhase", "Sources", target.uuid);
      project.addBuildPhase([], "PBXFrameworksBuildPhase", "Frameworks", target.uuid);
      project.addBuildPhase([], "PBXResourcesBuildPhase", "Resources", target.uuid);
    }
    const team = projectConfig.ios?.appleTeamId;
    const settings = {
      APPLICATION_EXTENSION_API_ONLY: "YES",
      CODE_SIGN_ENTITLEMENTS: `${TARGET}/${ENTITLEMENTS}`,
      CODE_SIGN_STYLE: "Automatic",
      ...(team === undefined ? {} : { DEVELOPMENT_TEAM: team }),
      INFOPLIST_FILE: `${TARGET}/${INFO_PLIST}`,
      IPHONEOS_DEPLOYMENT_TARGET: "15.1",
      PRODUCT_BUNDLE_IDENTIFIER: `"${extensionId}"`,
      SWIFT_VERSION: "5.0",
      TARGETED_DEVICE_FAMILY: '"1,2"',
    };
    const configurations = project.pbxXCBuildConfigurationSection();
    for (const { buildSettings } of Object.values(configurations)) {
      const name = buildSettings?.PRODUCT_NAME?.replaceAll('"', "");
      if (buildSettings !== undefined && name === TARGET) Object.assign(buildSettings, settings);
    }
    return projectConfig;
  });
};
exports.withNotificationExtension = withNotificationExtension;
