import * as Arr from "effect/Array";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as R from "effect/Record";
import { AtomRegistry } from "effect/reactivity";

import {
  type FeatureFlagsOptions,
  VoidhashClient,
  type VoidhashClientOptions,
  type VoidhashErrorsOptions,
} from "./client";
import { DIAGNOSTIC_CODES, makeDiagnosticEmitter } from "./core/diagnostics/diagnostics";
import { InvalidArgumentError } from "./errors";
import { isAdAttributionConsent, isAnalyticsConsent } from "./core/sdk-configuration";
import { makeIdentityTokenCallbacks } from "./core/identity/identity-tokens";
import type { NativeClientPort } from "./core/native/native-client";
import { isFeatureFlagDefault } from "./core/feature-flag-default";
import { DEFAULT_FLOW_CAPABILITIES } from "./core/flows/flows";
import { voidhashProviderFactory } from "./react/components/provider";
import { currentPersonHookFactory } from "./react/hooks/use-person";
import { featureFlagHookFactory } from "./react/hooks/use-feature-flag";
import { featureFlagsHookFactory } from "./react/hooks/use-feature-flags";
import { balanceHookFactory } from "./react/hooks/use-balance";
import { hasPerkHookFactory } from "./react/hooks/use-has-perk";
import { presentFlowHookFactory } from "./react/hooks/use-present-flow";
import { productsHookFactory } from "./react/hooks/use-products";
import { purchaseHookFactory } from "./react/hooks/use-purchase";
import { referralHookFactory } from "./react/hooks/use-referral";
import { restorePurchasesHookFactory } from "./react/hooks/use-restore-purchases";
import { subscriptionsHookFactory } from "./react/hooks/use-subscriptions";
import { inboxHookFactory } from "./react/hooks/use-inbox";
import { topicsHookFactory } from "./react/hooks/use-topics";

let nativeEngineWarningShown = false;

const DEFAULT_BASE_URL = "https://api.voidhash.com";

/**
 * An absolute `http(s)` URL with a host. Checked with a pattern rather than
 * `new URL()`: React Native's built-in `URL` accepts any string without
 * validating it, and apps may replace it with a stricter polyfill.
 */
const ABSOLUTE_HTTP_URL = /^https?:\/\/[^\s/?#]+(?:[/?#]\S*)?$/i;

/**
 * Resolves a configured origin, without the whitespace around it: a value read
 * from an environment file often ends with a newline, which the native URL
 * parsers refuse or turn into a host that never resolves. A missing or blank
 * value is absent. Anything else must be an absolute `http(s)` URL: requests
 * to a relative or scheme-less origin fail like an outage forever, so
 * development builds throw and release builds fall back to the default origin
 * and report it once.
 */
const resolveOrigin = (
  option: "baseUrl" | "ingestUrl",
  configured: Option.Option<string>,
  emitDiagnostic: ReturnType<typeof makeDiagnosticEmitter>,
): Option.Option<string> => {
  const value = Option.filter(
    Option.map(configured, (origin) => origin.trim()),
    (origin) => origin !== "",
  );
  if (Option.isNone(value) || ABSOLUTE_HTTP_URL.test(value.value)) return value;
  if (__DEV__) {
    throw new InvalidArgumentError(
      `${option} must be an absolute http(s) URL such as "https://api.example.com", got "${value.value}"`,
    );
  }
  emitDiagnostic({
    code: DIAGNOSTIC_CODES.INVALID_CONFIGURATION,
    kind: "configuration",
    message: `Ignored ${option} "${value.value}": it is not an absolute http(s) URL, so the default origin is used`,
    operation: "createVoidhashClient",
    retryable: false,
  });
  return Option.none();
};

/**
 * Validates the `featureFlags` option. A `maxWaitMs` that is not a
 * non-negative integer, or a default a flag cannot read as, throws an
 * `INVALID_ARGUMENT` error in development builds; release builds ignore it
 * (the native default wait, or no default for that flag) and report it once.
 */
const resolveFeatureFlagOptions = (
  options: FeatureFlagsOptions,
  emitDiagnostic: ReturnType<typeof makeDiagnosticEmitter>,
) => {
  const refuse = (message: string, fallback: string) => {
    if (__DEV__) throw new InvalidArgumentError(message);
    emitDiagnostic({
      code: DIAGNOSTIC_CODES.INVALID_CONFIGURATION,
      kind: "configuration",
      message: `Ignored ${message}; ${fallback}`,
      operation: "createVoidhashClient",
      retryable: false,
    });
  };
  const isValidWait = (wait: number) => Number.isInteger(wait) && wait >= 0;
  const maxWaitMs = Option.fromUndefinedOr(options.maxWaitMs);
  if (Option.isSome(maxWaitMs) && !isValidWait(maxWaitMs.value)) {
    refuse(
      `featureFlags.maxWaitMs must be zero or a positive integer, got ${String(maxWaitMs.value)}`,
      "the default wait is used",
    );
  }
  const configuredDefaults: Readonly<Record<string, unknown>> = options.defaults ?? {};
  R.toEntries(configuredDefaults).forEach(([key, value]) => {
    if (isFeatureFlagDefault(value)) return;
    refuse(
      `featureFlags.defaults["${key}"] must be true, false or a variant such as { variantKey: "short" }, got ${String(value)}`,
      "the flag has no default",
    );
  });
  const defaults = R.filter(configuredDefaults, isFeatureFlagDefault);
  return { defaults, maxWaitMs: Option.filter(maxWaitMs, isValidWait) };
};

const NATIVE_EVENT_LISTS = ["allow", "block", "allowProperties", "blockProperties"] as const;

/**
 * Validates the `beforeSend` and `nativeEvents` options. A mistake throws an `INVALID_ARGUMENT`
 * error in development builds. They are there to keep data in, so release builds report it and
 * drop the events rather than send what the app meant to keep back: a hook that is not a function
 * fails for every event, and a list that is not one of names keeps no native event.
 */
const resolveEventFilters = (
  options: VoidhashClientOptions,
  emitDiagnostic: ReturnType<typeof makeDiagnosticEmitter>,
) => {
  const refuse = (message: string, consequence: string) => {
    if (__DEV__) throw new InvalidArgumentError(message);
    emitDiagnostic({
      code: DIAGNOSTIC_CODES.INVALID_CONFIGURATION,
      kind: "configuration",
      message: `${message}; ${consequence}`,
      operation: "createVoidhashClient",
      retryable: false,
    });
  };
  const beforeSend = Arr.ensure(options.beforeSend ?? []);
  if (!beforeSend.every(P.isFunction)) {
    refuse(
      "beforeSend must be a function or a list of functions",
      "the events your app records are dropped",
    );
  }
  const nativeEvents = options.nativeEvents;
  const isInvalid =
    !P.isUndefined(nativeEvents) &&
    NATIVE_EVENT_LISTS.some((list) => {
      const names: unknown = nativeEvents[list];
      return !P.isUndefined(names) && !(Array.isArray(names) && names.every(P.isString));
    });
  if (isInvalid) {
    refuse(
      `nativeEvents takes lists of names under ${NATIVE_EVENT_LISTS.join(", ")}`,
      "the events the native SDK records itself are dropped",
    );
  }
  return {
    beforeSend,
    nativeEvents: isInvalid ? Option.some({ allow: [] }) : Option.fromUndefinedOr(nativeEvents),
  };
};

/**
 * Validates the `errors` option. A `captureUnhandled` of another value throws
 * an `INVALID_ARGUMENT` error in development builds; release builds then
 * report no unhandled errors and say so once.
 */
const resolveErrorsOptions = (
  options: VoidhashErrorsOptions,
  emitDiagnostic: ReturnType<typeof makeDiagnosticEmitter>,
): VoidhashErrorsOptions => {
  const captureUnhandled: unknown = options.captureUnhandled ?? false;
  if (
    P.isBoolean(captureUnhandled) ||
    captureUnhandled === "errors" ||
    captureUnhandled === "rejections"
  )
    return {
      captureUnhandled,
      crashReports: options.crashReports === true,
      ignore: options.ignore ?? [],
    };
  const message = `errors.captureUnhandled must be true, false, "errors" or "rejections", got "${String(captureUnhandled)}"`;
  if (__DEV__) throw new InvalidArgumentError(message);
  emitDiagnostic({
    code: DIAGNOSTIC_CODES.INVALID_CONFIGURATION,
    kind: "configuration",
    message: `Ignored ${message}; unhandled errors are not reported`,
    operation: "createVoidhashClient",
    retryable: false,
  });
  return { crashReports: options.crashReports === true };
};

/**
 * What an app framework gives the SDK: the platform the app runs on and how
 * to create the native client there. React Native and NitroUI each supply
 * their own; the option handling and the client are the same for both.
 */
export interface VoidhashHost {
  /**
   * The platform the app runs on, as the framework's `Platform.OS` names it.
   * The client is enabled on `"ios"` and `"android"` only; Android runs one
   * native client per process.
   */
  readonly platform: string;
  /**
   * A new native client, one per `VoidhashClient`, or `None` where the
   * installed binary has none. It must not throw: a creation that fails
   * yields `None`, so `init()` fails with a coded error instead of the bundle
   * failing to load.
   */
  readonly createNativeClient: () => Option.Option<NativeClientPort>;
  /** When supplied, this host owns incoming URLs instead of the native lifecycle. */
  readonly listenForLinks?: (
    open: (initial: boolean, url?: string) => void,
    failed: () => void,
  ) => () => void;
  /** The npm package the app installs, which a failure that needs a new native build names. */
  readonly packageName: string;
}

/**
 * Validates the options of `createVoidhashClient` and builds the client, its
 * provider and its hooks on `host`. Each framework's `createVoidhashClient`
 * documents the behaviour for app developers.
 */
export function createVoidhashClientOnHost(
  host: VoidhashHost,
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK input from non-Effect app code; an environment without a key naturally holds null or undefined.
  publishableKey: string | null | undefined,
  options: VoidhashClientOptions = {},
) {
  const key = publishableKey?.trim() ?? "";
  const emitDiagnostic = makeDiagnosticEmitter(Option.fromUndefinedOr(options.onDiagnostic));
  const baseUrl = Option.getOrElse(
    resolveOrigin("baseUrl", Option.fromUndefinedOr(options.baseUrl), emitDiagnostic),
    () => DEFAULT_BASE_URL,
  );
  const debug = options.debug ?? false;
  const dev = options.dev ?? false;
  const distinctId = Option.fromUndefinedOr(options.distinctId);
  const enabled =
    (options.enabled ?? true) &&
    key !== "" &&
    (host.platform === "ios" || host.platform === "android");
  const ingestUrl = resolveOrigin(
    "ingestUrl",
    Option.fromUndefinedOr(options.ingestUrl),
    emitDiagnostic,
  );
  const readOnly = options.readOnly ?? false;
  const analyticsConsent = options.analyticsConsent ?? "granted";
  if (!isAnalyticsConsent(analyticsConsent)) {
    const message = `analyticsConsent must be "granted", "denied" or "pending", got "${String(analyticsConsent)}"`;
    if (__DEV__) throw new InvalidArgumentError(message);
    emitDiagnostic({
      code: DIAGNOSTIC_CODES.INVALID_CONFIGURATION,
      kind: "configuration",
      message: `Ignored ${message}; "granted" is used`,
      operation: "createVoidhashClient",
      retryable: false,
    });
  }
  const adAttributionConsent = Option.fromUndefinedOr(options.adAttributionConsent);
  if (Option.isSome(adAttributionConsent) && !isAdAttributionConsent(adAttributionConsent.value)) {
    const message = `adAttributionConsent must be "granted", "denied" or "pending", got "${String(adAttributionConsent.value)}"`;
    if (__DEV__) throw new InvalidArgumentError(message);
    emitDiagnostic({
      code: DIAGNOSTIC_CODES.INVALID_CONFIGURATION,
      kind: "configuration",
      message: `Ignored ${message}; "pending" is used`,
      operation: "createVoidhashClient",
      retryable: false,
    });
  }
  const featureFlags = resolveFeatureFlagOptions(options.featureFlags ?? {}, emitDiagnostic);
  if (options.unstable_nativeEngine === true && __DEV__ && !nativeEngineWarningShown) {
    nativeEngineWarningShown = true;
    // oxlint-disable-next-line effect/use-console-service -- a one-time development notice for the app developer, printed before any SDK runtime exists.
    console.warn(
      "[voidhash] unstable_nativeEngine no longer has an effect; the SDK always runs on its native client.",
    );
  }

  const eventFilters = resolveEventFilters(options, emitDiagnostic);

  const client = new VoidhashClient({
    // An app that passed a value separated this consent, so a wrong one reads nothing.
    adAttributionConsent: Option.map(adAttributionConsent, (consent) =>
      isAdAttributionConsent(consent) ? consent : "pending",
    ),
    analyticsConsent: isAnalyticsConsent(analyticsConsent) ? analyticsConsent : "granted",
    analyticsWhilePending: options.analyticsWhilePending === "buffer" ? "buffer" : "drop",
    appStoreMessages:
      options.appStoreMessages === "automatic" ? "automatic" : "deferWhileFlowPresented",
    atomRegistry: AtomRegistry.make(),
    automaticLifecycleEvents: options.automaticLifecycleEvents ?? true,
    baseUrl,
    beforeSend: eventFilters.beforeSend,
    nativeEvents: eventFilters.nativeEvents,
    createNativeClient: host.createNativeClient,
    listenForLinks: host.listenForLinks,
    debug,
    developmentMode: __DEV__ && dev,
    // A blank configured id counts as absent: the SDK keeps (or mints) the
    // anonymous identity instead of adopting one no request can carry.
    distinctId: Option.filter(distinctId, (id) => P.isString(id) && id.trim() !== ""),
    enabled,
    errors: resolveErrorsOptions(options.errors ?? {}, emitDiagnostic),
    featureFlagDefaults: featureFlags.defaults,
    featureFlagMaxWaitMs: featureFlags.maxWaitMs,
    grantConsentOnIdentify: options.grantConsentOnIdentify ?? false,
    identityTokens: Option.map(Option.fromUndefinedOr(options.identityToken), (provider) =>
      makeIdentityTokenCallbacks(
        provider,
        Option.fromUndefinedOr(options.onIdentityTokenFailure),
        (error) =>
          emitDiagnostic({
            code: "HOST_CALLBACK_FAILED",
            kind: "configuration",
            message: `onIdentityTokenFailure threw: ${P.isError(error) ? error.message : String(error)}`,
            operation: "onIdentityTokenFailure",
            retryable: false,
          }),
      ),
    ),
    flowCapabilities: Arr.dedupe(options.flowCapabilities ?? DEFAULT_FLOW_CAPABILITIES),
    flowRevisions: options.flowRevisions ?? {},
    flowRuntime: options.flowRuntime === "module" ? "module" : "linked",
    flowLoading: options.flowLoading === "none" ? "none" : "standard",
    ingestUrl,
    installAttribution: options.installAttribution ?? true,
    automaticDeepLinks: options.automaticDeepLinks !== false,
    collectAdvertisingId: options.collectAdvertisingId === true,
    tcfConsent: options.tcfConsent === true,
    appGroup: Option.fromUndefinedOr(options.appGroup),
    conversionValues: options.conversionValues !== false,
    internalSchema: Option.fromUndefinedOr(options.unstable_internalSchema),
    metaAppId: Option.fromUndefinedOr(options.metaAppId),
    oneNativeClientPerProcess: host.platform === "android",
    onDiagnostic: Option.fromUndefinedOr(options.onDiagnostic),
    packageName: host.packageName,
    platform: host.platform,
    preloadLocations: options.preloadLocations ?? [],
    publishableKey: key,
    purchaseIntents: options.purchaseIntents === "manual" ? "manual" : "purchaseWhenReady",
    readOnly,
    scheme: options.scheme ?? "",
    screenTracking: options.screenTracking ?? {},
    unstableSwallowErrors: options.unstable_swallowErrors ?? false,
  });

  const { provider, context, useVoidhash } = voidhashProviderFactory(client);
  const useCurrentPerson = currentPersonHookFactory(client, context);

  return {
    Provider: provider,
    /** App Store actions, as `client.appStore`. */
    appStore: client.appStore,
    client,
    /** Google Play actions, as `client.googlePlay`. */
    googlePlay: client.googlePlay,
    useBalance: balanceHookFactory(currentPersonHookFactory(client, context, "useBalance")),
    useCurrentPerson,
    useFeatureFlag: featureFlagHookFactory(client, context),
    useFeatureFlags: featureFlagsHookFactory(client, context),
    useHasPerk: hasPerkHookFactory(client, context),
    useInbox: inboxHookFactory(client, context),
    usePresentFlow: presentFlowHookFactory(client, context),
    useProducts: productsHookFactory(client, context),
    usePurchase: purchaseHookFactory(client, context),
    useReferral: referralHookFactory(client, context),
    useRestorePurchases: restorePurchasesHookFactory(client, context),
    useSubscriptions: subscriptionsHookFactory(
      currentPersonHookFactory(client, context, "useSubscriptions"),
    ),
    useTopics: topicsHookFactory(client, context),
    useVoidhash,
  };
}
