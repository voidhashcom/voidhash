/* oxlint-disable effect/use-path-service, effect/prefer-effect-is, effect/prefer-option-over-null, effect/no-length-comparison, effect/prefer-arr-match, typescript/unbound-method -- Expo plugins run in CommonJS and cannot import the ESM-only Effect runtime. */
import { relative, resolve } from "node:path";
import type { AndroidConfig, ConfigPlugin } from "expo/config-plugins";
import {
  CodeGenerator,
  createRunOncePlugin,
  WarningAggregator,
  withAndroidManifest,
  withGradleProperties,
  withMainActivity,
  withPodfile,
  withSettingsGradle,
} from "expo/config-plugins";

import pkg from "../../package.json";
import { withNotificationExtension } from "./notificationExtension";

/** Options of the Voidhash config plugin. */
export interface VoidhashPluginOptions {
  /** Explanation shown with Apple's tracking request. */
  trackingUsageDescription?: string;
  /** HTTPS hosts the app handles as universal links and verified Android App Links. */
  linkDomains?: string[];
  /** Declare Google's AD_ID permission. Collection also needs the client option and consent. */
  collectAdvertisingId?: boolean;
  /**
   * Hands notifications sent through Voidhash to `client.push`, for `push.onOpened()` and
   * `push.setForegroundHandler()`. On iOS it adds the push capability and puts the SDK's
   * notification delegate in front of the app's; on Android it declares the notification
   * permission and a receiver for notifications that arrive while the app is open, and passes the
   * main activity's new intents on, for a tap that comes before JavaScript runs. Every other
   * notification still goes to `expo-notifications` or whichever library handles yours.
   */
  push?: boolean;
  /**
   * iOS App Group the app shares with its widgets and extensions, such as `group.com.example.app`.
   * Adds the App Groups entitlement to the app. Pass the same value as the client's `appGroup`
   * option, and give the entitlement to each extension target too.
   */
  appGroup?: string;
  /**
   * Adds a Notification Service Extension to the iOS app, which shows the images and buttons of
   * notifications sent through Voidhash and, with `appGroup`, reports that they arrived. An app has
   * one such extension: leave this out when another plugin adds one. Turning it off again takes
   * `expo prebuild --clean`.
   */
  notificationExtension?: boolean;
  /** @deprecated Paywalls are included in every build. This option is ignored. */
  renderer?: boolean | "views";
  /**
   * Builds the native SDKs from a checkout of their sources instead of
   * installing the released ones (Swift Package Manager on iOS, Maven Central on
   * Android). For working on the SDKs themselves; apps leave it out.
   */
  nativeSdk?: {
    /**
     * The directory that holds the native SDKs' sources (`ios`, `ios-ui` and
     * `android`), absolute or relative to the app's project root.
     */
    path: string;
  };
}

/** Podfile global that makes the podspec depend on pods the Podfile declares instead. */
const SOURCE_PODS_PODFILE_GLOBAL = "$VoidhashNativeSdkPods";

const PODFILE_ANCHORS = [/use_expo_modules!/, /use_native_modules!/];
const PODFILE_BLOCK_TAG = `${pkg.name}-core-pod`;
const SETTINGS_BLOCK_TAG = `${pkg.name}-native-sdk`;
const MAIN_ACTIVITY_BLOCK_TAG = `${pkg.name}-push`;

const PUSH_RECEIVER = "com.voidhash.sdk.push.VoidhashPushReceiver";

/** Declares the SDK's receiver of notifications that arrive while the app is open, or removes it. */
const withVoidhashPushReceiver: ConfigPlugin<boolean> = (config, enabled) =>
  withAndroidManifest(config, (manifestConfig) => {
    const application = manifestConfig.modResults.manifest.application?.[0];
    if (application === undefined) return manifestConfig;
    const others = (application.receiver ?? []).filter(
      (receiver) => receiver.$["android:name"] !== PUSH_RECEIVER,
    );
    // Only Play services holds the permission, and it asks receivers by priority: this one comes
    // before Firebase's, which has none. Expo's types leave the priority out.
    const filter: AndroidConfig.Manifest.ManifestIntentFilter & {
      $: { "android:priority": string };
    } = {
      $: { "android:priority": "999" },
      action: [{ $: { "android:name": "com.google.android.c2dm.intent.RECEIVE" } }],
    };
    const declaration = {
      $: {
        "android:name": PUSH_RECEIVER,
        "android:exported": "true" as const,
        "android:permission": "com.google.android.c2dm.permission.SEND",
      },
      "intent-filter": [filter],
    };
    application.receiver = enabled ? [...others, declaration] : others;
    return manifestConfig;
  });

/**
 * Passes the main activity's new intents to the SDK, or stops doing so. When Android closed the app
 * in the background, a tapped notification reaches the activity before React Native is ready, and
 * React Native drops the intent. An `onNewIntent` the app already has gets the call as its first
 * line; otherwise the activity gets one.
 */
const withVoidhashNewIntents: ConfigPlugin<boolean> = (config, enabled) =>
  withMainActivity(config, (activityConfig) => {
    const src = CodeGenerator.removeContents({
      src: activityConfig.modResults.contents,
      tag: MAIN_ACTIVITY_BLOCK_TAG,
    }).contents;
    activityConfig.modResults.contents = src;
    if (!enabled) return activityConfig;

    const kotlin = activityConfig.modResults.language === "kt";
    const end = kotlin ? "" : ";";
    const call = (intent: string) =>
      `    com.voidhash.sdk.push.VoidhashPush.onNewIntent(${intent})${end}`;
    const own = kotlin
      ? /fun\s+onNewIntent\s*\(\s*(\w+)\s*:[^)]*\)\s*\{\s*$/m
      : /void\s+onNewIntent\s*\(\s*(?:final\s+)?(?:[\w.]+\s+)(\w+)\s*\)\s*\{\s*$/m;
    const ownIntent = own.exec(src)?.[1];
    const method = kotlin
      ? [
          "  override fun onNewIntent(intent: android.content.Intent) {",
          "    super.onNewIntent(intent)",
          call("intent"),
          "  }",
        ]
      : [
          "  @Override",
          "  public void onNewIntent(android.content.Intent intent) {",
          "    super.onNewIntent(intent);",
          call("intent"),
          "  }",
        ];
    const anchor = ownIntent === undefined ? /class\s+MainActivity\b.*\{\s*$/m : own;
    if (!anchor.test(src)) {
      WarningAggregator.addWarningAndroid(
        pkg.name,
        `The main activity could not be changed, so a notification tapped after Android closed the app may be lost. Add this to it:\n${method.join("\n")}`,
      );
      return activityConfig;
    }
    activityConfig.modResults.contents = CodeGenerator.mergeContents({
      tag: MAIN_ACTIVITY_BLOCK_TAG,
      src,
      newSrc: ownIntent === undefined ? method.join("\n") : call(ownIntent),
      anchor,
      offset: 1,
      comment: "//",
    }).contents;
    return activityConfig;
  });

interface ResolvedOptions {
  /** `nativeSdk.path`, when the native SDKs are built from source. */
  nativeSdkPath: string | undefined;
}

/**
 * True when the Podfile declares `podName` outside this plugin's generated block — i.e. the app
 * manages it manually. The generated block itself must not count, or `mergeContents` could never
 * refresh a stale `:path` on subsequent prebuilds.
 */
const hasManualPodDeclaration = (contents: string, podName: string): boolean => {
  const contentsWithoutBlock = contents.replace(
    new RegExp(
      `# @generated begin ${PODFILE_BLOCK_TAG}.*# @generated end ${PODFILE_BLOCK_TAG}`,
      "s",
    ),
    "",
  );
  return (
    contentsWithoutBlock.includes(`pod "${podName}"`) ||
    contentsWithoutBlock.includes(`pod '${podName}'`)
  );
};

/** Source builds use the local SDK and renderer pods instead of Swift Package Manager. */
const withVoidhashPodfile: ConfigPlugin<ResolvedOptions> = (config, { nativeSdkPath }) =>
  withPodfile(config, (podfileConfig) => {
    const contents = podfileConfig.modResults.contents;
    const lines: string[] = [];
    if (nativeSdkPath !== undefined) {
      const nativeSdkDirectory = resolve(podfileConfig.modRequest.projectRoot, nativeSdkPath);
      lines.push(`  ${SOURCE_PODS_PODFILE_GLOBAL} = true`);
      const pods = [
        { directory: resolve(nativeSdkDirectory, "ios"), name: "VoidhashCore" },
        { directory: resolve(nativeSdkDirectory, "ios"), name: "Voidhash" },
        { directory: resolve(nativeSdkDirectory, "ios-ui"), name: "VoidhashUI" },
      ].filter((pod) => !hasManualPodDeclaration(contents, pod.name));
      lines.push(
        ...pods.map(
          (pod) =>
            `  pod "${pod.name}", :path => "${relative(podfileConfig.modRequest.platformProjectRoot, pod.directory)}"`,
        ),
      );
    }

    if (lines.length === 0) {
      podfileConfig.modResults.contents = CodeGenerator.removeContents({
        src: contents,
        tag: PODFILE_BLOCK_TAG,
      }).contents;
      return podfileConfig;
    }

    const anchor = PODFILE_ANCHORS.find((candidate) => candidate.test(contents));
    if (anchor === undefined) {
      // Without them, the build links a different set of native SDKs than configured.
      WarningAggregator.addWarningIOS(
        pkg.name,
        `The Podfile has no use_expo_modules! or use_native_modules! line, so the Voidhash settings were not added. Add these lines to the app target:\n${lines.join("\n")}`,
      );
      return podfileConfig;
    }

    podfileConfig.modResults.contents = CodeGenerator.mergeContents({
      tag: PODFILE_BLOCK_TAG,
      src: contents,
      newSrc: lines.join("\n"),
      anchor,
      offset: 0,
      comment: "#",
    }).contents;
    return podfileConfig;
  });

/**
 * Building from source, includes the Android SDK's modules as projects of the app, named after
 * the artifacts they publish; the React Native module depends on those projects then instead of
 * the `com.voidhash` artifacts. They join the app's own build rather than coming in as an included
 * build, so they build with the app's Android Gradle plugin, whatever version that is.
 */
const withVoidhashSettingsGradle: ConfigPlugin<ResolvedOptions> = (config, { nativeSdkPath }) =>
  withSettingsGradle(config, (settingsConfig) => {
    const { projectRoot, platformProjectRoot } = settingsConfig.modRequest;
    const removed = CodeGenerator.removeContents({
      src: settingsConfig.modResults.contents,
      tag: SETTINGS_BLOCK_TAG,
    });
    // Without the blank line the block was written after.
    const contents = removed.didClear ? `${removed.contents.trimEnd()}\n` : removed.contents;
    if (nativeSdkPath === undefined) {
      settingsConfig.modResults.contents = contents;
      return settingsConfig;
    }
    const sources = relative(platformProjectRoot, resolve(projectRoot, nativeSdkPath, "android"));
    const modules = [
      { project: ":voidhash-core", directory: "core" },
      { project: ":voidhash-sdk", directory: "sdk" },
      { project: ":voidhash-ui", directory: "ui" },
      { project: ":voidhash", directory: "bundle" },
    ];
    // The modules name each other by these project paths (see the Android SDK's settings).
    const projectPaths =
      settingsConfig.modResults.language === "kt"
        ? [
            "gradle.beforeProject {",
            '  extensions.extraProperties["voidhash.coreProjectPath"] = ":voidhash-core"',
            '  extensions.extraProperties["voidhash.sdkProjectPath"] = ":voidhash-sdk"',
            "}",
          ]
        : [
            "gradle.beforeProject { project ->",
            '  project.ext.set("voidhash.coreProjectPath", ":voidhash-core")',
            '  project.ext.set("voidhash.sdkProjectPath", ":voidhash-sdk")',
            "}",
          ];
    const block = [
      `include(${modules.map((module) => `"${module.project}"`).join(", ")})`,
      ...modules.map(
        (module) =>
          `project("${module.project}").projectDir = file("${sources}/${module.directory}")`,
      ),
      ...projectPaths,
    ].join("\n");
    settingsConfig.modResults.contents = [
      contents.trimEnd(),
      "",
      CodeGenerator.createGeneratedHeaderComment(block, SETTINGS_BLOCK_TAG, "//"),
      block,
      `// @generated end ${SETTINGS_BLOCK_TAG}`,
      "",
    ].join("\n");
    return settingsConfig;
  });

const withVoidhashReactNative: ConfigPlugin<VoidhashPluginOptions | void> = (config, options) => {
  const description = options?.trackingUsageDescription?.trim();
  if (description) {
    config.ios ??= {};
    config.ios.infoPlist ??= {};
    config.ios.infoPlist.NSUserTrackingUsageDescription = description;
  }
  options?.linkDomains?.forEach((domain) => {
    const host = domain.trim().toLowerCase();
    if (!/^[a-z0-9-]+(?:\.[a-z0-9-]+)+$/.test(host)) {
      throw new TypeError("linkDomains requires a hostname such as go.example.com");
    }
    config.ios ??= {};
    const domains = (config.ios.associatedDomains ??= []);
    if (!domains.includes(`applinks:${host}`)) domains.push(`applinks:${host}`);
    config.android ??= {};
    const filters = (config.android.intentFilters ??= []);
    if (
      !filters.some(
        (filter) =>
          filter.action === "VIEW" &&
          filter.autoVerify &&
          [filter.data]
            .flat()
            .some(
              (data) =>
                data?.scheme === "https" &&
                data.host === host &&
                !data.path &&
                !data.pathPrefix &&
                !data.pathPattern,
            ),
      )
    ) {
      filters.push({
        action: "VIEW",
        autoVerify: true,
        category: ["BROWSABLE", "DEFAULT"],
        data: [{ scheme: "https", host }],
      });
    }
  });
  if (options?.collectAdvertisingId === true) {
    config.android ??= {};
    const permissions = (config.android.permissions ??= []);
    const permission = "com.google.android.gms.permission.AD_ID";
    if (!permissions.includes(permission)) permissions.push(permission);
  }
  if (options?.push !== undefined) {
    config.ios ??= {};
    config.ios.infoPlist ??= {};
    config.ios.infoPlist.VoidhashPushDelegate = options.push;
  }
  if (options?.push === true) {
    // Xcode replaces it with "production" when it signs the app for distribution.
    config.ios ??= {};
    config.ios.entitlements ??= {};
    config.ios.entitlements["aps-environment"] ??= "development";
    config.android ??= {};
    const permissions = (config.android.permissions ??= []);
    const permission = "android.permission.POST_NOTIFICATIONS";
    if (!permissions.includes(permission)) permissions.push(permission);
  }
  const appGroup = options?.appGroup?.trim();
  if (appGroup) {
    if (!appGroup.startsWith("group.")) {
      throw new TypeError("appGroup starts with group., such as group.com.example.app");
    }
    config.ios ??= {};
    config.ios.entitlements ??= {};
    const key = "com.apple.security.application-groups";
    const groups: unknown = config.ios.entitlements[key];
    const existing = Array.isArray(groups) ? groups : [];
    if (!existing.includes(appGroup)) config.ios.entitlements[key] = [...existing, appGroup];
  }
  const resolved = { nativeSdkPath: options?.nativeSdk?.path };
  const withPush =
    options?.push === undefined
      ? config
      : withVoidhashNewIntents(withVoidhashPushReceiver(config, options.push), options.push);
  const withExtension =
    options?.notificationExtension === true
      ? withNotificationExtension(withPush, appGroup ? { appGroup } : {})
      : withPush;
  const native = withVoidhashSettingsGradle(withVoidhashPodfile(withExtension, resolved), resolved);
  // Remove the flag written by older versions on the next prebuild.
  return withGradleProperties(native, (gradleConfig) => {
    gradleConfig.modResults = gradleConfig.modResults.filter(
      (item) => item.type !== "property" || item.key !== "Voidhash_renderer",
    );
    return gradleConfig;
  });
};

export default createRunOncePlugin(withVoidhashReactNative, pkg.name, pkg.version);
