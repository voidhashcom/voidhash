import * as R from "effect/Record";
import * as Arr from "effect/Array";
import * as Clock from "effect/Clock";
import * as Context from "effect/Context";
import * as Effect from "effect/Effect";
import * as Exit from "effect/Exit";
import * as Fiber from "effect/Fiber";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as Scope from "effect/Scope";

import { mapSequential } from "./core/sequential";
import {
  VoidhashConfigurationError,
  VoidhashInvalidArgumentError,
  VoidhashLinkError,
} from "./errors";
import type {
  AnalyticsConsent,
  AnalyticsFlushStatus,
  FeatureFlagContext,
  ResolvedVoidhashConfig,
  VoidhashClientOptions,
  VoidhashConsent,
  VoidhashCreateLinkOptions,
  VoidhashEventContext,
  VoidhashGroupProperties,
  VoidhashPersonAttributes,
  VoidhashPersonOperations,
  VoidhashTraits,
} from "./types";
import {
  AD_ATTRIBUTION_CONSENT_KEY,
  AD_DATA_SHARING_REVOCATIONS_KEY,
  ANALYTICS_CONSENT_KEY,
  TCF_KEY,
  PERSISTED_CONSENT_KEYS,
  isAnalyticsConsent,
  AnalyticsConsentState,
} from "./core/analytics/analytics-consent";
import {
  type Touch,
  allowedTouch,
  readRecordedTouches,
  FB_TRAITS_KEY,
  forgetHeldTouches,
  LATEST_TOUCH_KEY,
  parseTouch,
  touchProperties,
  touchTraits,
  readCookie,
  readTouchState,
  resolveFbc,
  touchSignature,
  touchStateKey,
  writeTouchState,
} from "./core/analytics/attribution";
import { normalizeAnalyticsRecord } from "./core/analytics/analytics-context";
import {
  AnalyticsService,
  type EnqueueOptions,
  makeAnalyticsService,
} from "./core/analytics/analytics-service";
import { CacheAdapter } from "./core/caching/cache-adapter";
import { CacheManager, makeCacheManager } from "./core/caching/cache-manager";
import { makeBrowserCacheAdapter } from "./core/caching/adapters/browser-cache-adapter";
import { type DeviceConsent, PERSON_CHOICES, type PersonChoice } from "./core/consent";
import { Diagnostics, makeDiagnostics } from "./core/diagnostics";
import { type EventBus, EventBusProvider } from "./core/event-bus";
import {
  FeatureFlagService,
  isFlagDefaults,
  makeFeatureFlagService,
  toFlagEntry,
} from "./core/feature-flags/feature-flag-service";
import { isAnonymousDistinctId } from "./core/identity/anonymous-id";
import {
  AD_CONSENT_KEY,
  type AdPreference,
  OUTBOX_KEY,
  GROUP_IDENTIFY_EVENT,
  IdentityManager,
  makeIdentityManager,
  permittedTraits,
  recordDigest,
} from "./core/identity/identity-manager";
import { IdentityTokens, makeIdentityTokens } from "./core/identity/identity-tokens";
import { toPersonTraits } from "./core/identity/person-traits";
import { isJsonObject, isStringRecord, parseJson } from "./core/json";
import {
  ApiClient,
  errorBodyOf,
  makeApiClient,
  SdkRequestError,
  statusOf,
} from "./core/networking/api-client";
import { AuthGate, makeAuthGate } from "./core/networking/auth-gate";
import { CircuitBreaker, makeCircuitBreaker } from "./core/networking/circuit-breaker";
import { HttpTransport, makeHttpTransport } from "./core/networking/http";
import { isVoidhashError } from "./core/networking/network-policy";
import { SingleFlight, makeSingleFlight } from "./core/networking/single-flight";
import { InboxService, makeInboxService } from "./core/inbox/inbox-service";
import { PushTopicService, makePushTopicService } from "./core/push-topics/push-topic-service";
import { PlatformProvider, browserPlatformProvider } from "./core/platform/platform-provider";
import { DEFAULT_BASE_URL } from "./core/constants";
import { SdkConfiguration } from "./core/sdk-configuration";

const SECRET_KEY_PREFIX = "vh_sk_";

const assertPositiveInteger = (name: string, value: number) => {
  if (!Number.isInteger(value) || value < 1) {
    throw new VoidhashConfigurationError(`${name} must be a positive integer.`);
  }
};

/**
 * Parses an absolute `http(s)` URL option. A relative path or another scheme
 * would send requests somewhere unexpected, so it is a configuration error.
 */
const parseBaseUrl = (name: string, value: string) => {
  const url = Option.filter(
    Option.liftThrowable(() => new URL(value))(),
    (parsed) => parsed.protocol === "https:" || parsed.protocol === "http:",
  );
  if (Option.isNone(url)) {
    throw new VoidhashConfigurationError(
      `${name} must be an absolute http:// or https:// URL, such as https://www.example.com/vh.`,
    );
  }
  return url.value.toString();
};

/**
 * A string option, trimmed. Blank, missing, and non-string values count as not
 * set; plain JavaScript callers can pass an unset environment variable.
 */
const nonBlank = (value: unknown) => (P.isString(value) ? value.trim() || undefined : undefined);

export const resolveVoidhashConfig = (options: VoidhashClientOptions): ResolvedVoidhashConfig => {
  // Without a key the client is inert; see `VoidhashClientOptions.publishableKey`.
  const publishableKey = nonBlank(options.publishableKey) ?? "";
  // A secret key grants full access to the project; a web page publishes it.
  if (publishableKey.startsWith(SECRET_KEY_PREFIX)) {
    throw new VoidhashConfigurationError(
      "publishableKey is a secret key. Use the project's vh_pk_ publishable key in the browser, and rotate the secret key.",
    );
  }
  const base = nonBlank(options.baseUrl);
  const baseUrl = base ? parseBaseUrl("baseUrl", base) : DEFAULT_BASE_URL;
  // Ingest is served by the API origin, under `/i/v1`, unless overridden.
  const ingest = nonBlank(options.analytics?.baseUrl);
  const analyticsBaseUrl = ingest ? parseBaseUrl("analytics.baseUrl", ingest) : baseUrl;
  const maxBatchSize = options.analytics?.maxBatchSize ?? 20;
  const maxBatchBytes = options.analytics?.maxBatchBytes ?? 262_144;
  const maxQueueSize = options.analytics?.maxQueueSize ?? 1_000;
  const flushIntervalMs = options.analytics?.flushIntervalMs ?? 5_000;
  const ttlMs = options.featureFlags?.ttlMs ?? 300_000;
  const maxWaitMs = options.featureFlags?.maxWaitMs ?? 2_000;
  if (!Number.isInteger(maxWaitMs) || maxWaitMs < 0) {
    throw new VoidhashConfigurationError(
      "featureFlags.maxWaitMs must be zero or a positive integer.",
    );
  }
  const capturePageViews = options.analytics?.capturePageViews ?? true;
  const flagDefaults: unknown = options.featureFlags?.defaults ?? {};
  if (!isFlagDefaults(flagDefaults)) {
    throw new VoidhashConfigurationError(
      'featureFlags.defaults must map flag keys to true, false or a variant, such as { variantKey: "short" }.',
    );
  }
  const analyticsConsentSource = options.analyticsConsentSource ?? "sdk";
  if (analyticsConsentSource !== "sdk" && analyticsConsentSource !== "app") {
    throw new VoidhashConfigurationError('analyticsConsentSource must be "sdk" or "app".');
  }
  const adAttributionConsentSource = options.adAttributionConsentSource ?? "sdk";
  if (adAttributionConsentSource !== "sdk" && adAttributionConsentSource !== "app") {
    throw new VoidhashConfigurationError('adAttributionConsentSource must be "sdk" or "app".');
  }
  const analyticsWhilePending = options.analyticsWhilePending ?? "drop";
  if (analyticsWhilePending !== "drop" && analyticsWhilePending !== "buffer") {
    throw new VoidhashConfigurationError('analyticsWhilePending must be "drop" or "buffer".');
  }
  // With the app as the source, nothing is recorded before it answers.
  const analyticsConsent =
    options.analyticsConsent ?? (analyticsConsentSource === "app" ? "pending" : "granted");
  const beforeSendOption = options.analytics?.beforeSend ?? [];
  const beforeSend = P.isFunction(beforeSendOption) ? [beforeSendOption] : beforeSendOption;
  if (!Array.isArray(beforeSend) || beforeSend.some((hook) => !P.isFunction(hook))) {
    throw new VoidhashConfigurationError(
      "analytics.beforeSend must be a function or a list of functions.",
    );
  }
  const sanitizeUrl = options.analytics?.sanitizeUrl;
  if (sanitizeUrl !== undefined && !P.isFunction(sanitizeUrl)) {
    throw new VoidhashConfigurationError("analytics.sanitizeUrl must be a function.");
  }

  const { identityToken, onIdentityTokenFailure } = options;
  if (identityToken !== undefined && !P.isFunction(identityToken)) {
    throw new VoidhashConfigurationError("identityToken must be a function.");
  }
  if (onIdentityTokenFailure !== undefined && !P.isFunction(onIdentityTokenFailure)) {
    throw new VoidhashConfigurationError("onIdentityTokenFailure must be a function.");
  }

  const { captureUnhandled = false, ignore = [] } = options.errors ?? {};
  if (!P.isBoolean(captureUnhandled) && !["errors", "rejections"].includes(captureUnhandled)) {
    throw new VoidhashConfigurationError(
      'errors.captureUnhandled must be true, false, "errors" or "rejections".',
    );
  }
  if (!Array.isArray(ignore) || !ignore.every((rule) => P.isString(rule) || P.isRegExp(rule))) {
    throw new VoidhashConfigurationError("errors.ignore must be a list of texts and expressions.");
  }

  assertPositiveInteger("analytics.maxBatchSize", maxBatchSize);
  assertPositiveInteger("analytics.maxBatchBytes", maxBatchBytes);
  assertPositiveInteger("analytics.maxQueueSize", maxQueueSize);
  assertPositiveInteger("analytics.flushIntervalMs", flushIntervalMs);
  assertPositiveInteger("featureFlags.ttlMs", ttlMs);
  if (
    options.adAttributionConsent !== undefined &&
    !isAnalyticsConsent(options.adAttributionConsent)
  ) {
    throw new VoidhashConfigurationError(
      'adAttributionConsent must be "granted", "denied", or "pending".',
    );
  }
  if (!isAnalyticsConsent(analyticsConsent)) {
    throw new VoidhashConfigurationError(
      'analyticsConsent must be "granted", "denied", or "pending".',
    );
  }

  return {
    analytics: {
      baseUrl: analyticsBaseUrl,
      beforeSend,
      captureOutboundClicks: options.analytics?.captureOutboundClicks ?? true,
      // A page leave closes a page view, so it follows the page views.
      capturePageLeaves: options.analytics?.capturePageLeaves ?? capturePageViews,
      capturePageViews,
      // An inert client records nothing, so its consent reads as `denied`.
      enabled: publishableKey !== "" && (options.analytics?.enabled ?? true),
      flushIntervalMs,
      maxBatchBytes,
      maxBatchSize,
      maxQueueSize,
      ...(sanitizeUrl !== undefined && { sanitizeUrl }),
    },
    analyticsConsent,
    // With the app as the source, ad attribution never follows analytics: it waits for its answer.
    adAttributionConsent:
      options.adAttributionConsent ??
      (adAttributionConsentSource === "app" ? "pending" : undefined),
    adAttributionConsentSource,
    analyticsConsentSource,
    analyticsWhilePending,
    baseUrl,
    errors: { captureUnhandled, ignore: [...ignore] },
    tcfConsent: options.tcfConsent === true,
    grantConsentOnIdentify: options.grantConsentOnIdentify === true,
    crossSubdomainIdentity: options.crossSubdomainIdentity ?? false,
    featureFlags: {
      defaults: new Map(
        Object.entries(flagDefaults).map(([key, value]) => [key, toFlagEntry(key, value)]),
      ),
      maxWaitMs,
      overrides: new Map(),
      persist: options.featureFlags?.persist ?? true,
      prefetchOnInit: options.featureFlags?.prefetchOnInit ?? false,
      refreshOnOnline: options.featureFlags?.refreshOnOnline ?? true,
      refreshOnVisibility: options.featureFlags?.refreshOnVisibility ?? true,
      ttlMs,
    },
    distinctId: nonBlank(options.distinctId),
    ...(options.identityToken ? { identityToken: options.identityToken } : {}),
    ...(options.onIdentityTokenFailure
      ? { onIdentityTokenFailure: options.onIdentityTokenFailure }
      : {}),
    ...(options.onDiagnostic ? { onDiagnostic: options.onDiagnostic } : {}),
    publishableKey,
    storeBeforeConsent: options.storeBeforeConsent ?? true,
  };
};

/** Every service a client's effects can use. */
export type SdkServices =
  | AnalyticsConsentState
  | AnalyticsService
  | ApiClient
  | AuthGate
  | CacheAdapter
  | CacheManager
  | CircuitBreaker
  | Diagnostics
  | EventBusProvider
  | FeatureFlagService
  | HttpTransport
  | IdentityManager
  | IdentityTokens
  | InboxService
  | PlatformProvider
  | PushTopicService
  | SdkConfiguration
  | SingleFlight;

/* oxlint-disable effect/effect-run-in-body -- the client's runtime: where its effects are run. */

/**
 * Builds the services of one client, each from the ones it depends on. They
 * are built together, synchronously, on the first use, inside `scope`, which
 * holds the work the services start in the background.
 */
const buildServices = (
  config: ResolvedVoidhashConfig,
  eventBus: EventBus,
  analyticsConsent: AnalyticsConsentState["Service"],
  scope: Scope.Scope,
): Context.Context<SdkServices> => {
  const base = Context.make(SdkConfiguration, config).pipe(
    Context.add(EventBusProvider, eventBus),
    Context.add(AnalyticsConsentState, analyticsConsent),
    Context.add(PlatformProvider, browserPlatformProvider),
    Context.add(
      CacheAdapter,
      makeBrowserCacheAdapter({
        // Without `storeBeforeConsent`, only the consent choice reaches the
        // device before analytics consent is granted.
        mayPersist: (storageKey) =>
          config.storeBeforeConsent ||
          analyticsConsent.choice() === "granted" ||
          PERSISTED_CONSENT_KEYS.some((key) => storageKey.endsWith(`:${key}`)),
      }),
    ),
    Context.add(SingleFlight, Effect.runSync(makeSingleFlight)),
    // Takes the `fetch` of the page when the client starts.
    Context.add(HttpTransport, makeHttpTransport(globalThis.fetch)),
  );
  const build = <S, R>(make: Effect.Effect<S, never, R>, context: Context.Context<R>) =>
    Effect.runSync(Effect.provideContext(make, context));
  const diagnostics = Context.add(base, Diagnostics, build(makeDiagnostics(), base));
  const cache = Context.add(diagnostics, CacheManager, build(makeCacheManager(), diagnostics));
  // The breaker reads the circuits other pages of the site left open.
  const breaker = Context.add(cache, CircuitBreaker, build(makeCircuitBreaker(), cache));
  const authGate = Context.add(breaker, AuthGate, build(makeAuthGate(), breaker));
  const tokens = Context.add(authGate, IdentityTokens, build(makeIdentityTokens(), authGate));
  const api = Context.add(tokens, ApiClient, build(makeApiClient(), tokens));
  const identity = Context.add(api, IdentityManager, build(makeIdentityManager(), api));
  const flags = Context.add(
    identity,
    FeatureFlagService,
    build(makeFeatureFlagService(), Context.add(identity, Scope.Scope, scope)),
  );
  const pushTopics = Context.add(
    flags,
    PushTopicService,
    build(makePushTopicService(), Context.add(flags, Scope.Scope, scope)),
  );
  const inbox = Context.add(
    pushTopics,
    InboxService,
    build(makeInboxService(), Context.add(pushTopics, Scope.Scope, scope)),
  );
  return Context.add(inbox, AnalyticsService, build(makeAnalyticsService(), inbox));
};

/**
 * Runs a client's effects against its services, as a `ManagedRuntime` does.
 * The services are built on the first run. Every run joins the client's
 * scope, so `dispose` interrupts the runs still going, aborting their
 * requests, with the work the services started in the background; a run
 * after `dispose` is interrupted at once.
 */
export const createSdkRuntime = (
  config: ResolvedVoidhashConfig,
  eventBus: EventBus,
  analyticsConsent: AnalyticsConsentState["Service"],
) => {
  const scope = Scope.makeUnsafe();
  const runOptions = { onFiberStart: Fiber.runIn(Scope.forkUnsafe(scope, "parallel")) };
  let services = Option.none<Context.Context<SdkServices>>();
  const withServices = <A, E>(effect: Effect.Effect<A, E, SdkServices>) =>
    // Built inside the run, so a build that throws rejects that run.
    Effect.suspend(() =>
      Effect.provideContext(
        effect,
        Option.getOrElse(services, () => {
          const built = buildServices(config, eventBus, analyticsConsent, scope);
          services = Option.some(built);
          return built;
        }),
      ),
    );
  return {
    dispose: () => Effect.runPromise(Scope.close(scope, Exit.void)),
    runPromise: <A, E>(effect: Effect.Effect<A, E, SdkServices>) =>
      Effect.runPromise(withServices(effect), runOptions),
    runSync: <A, E>(effect: Effect.Effect<A, E, SdkServices>) =>
      Effect.runSync(withServices(effect)),
  };
};

/* oxlint-enable effect/effect-run-in-body */

// Effects that run against the runtime
export const initializeEffect = (initialDistinctId?: string) =>
  Effect.gen(function* initialize() {
    const identityManager = yield* IdentityManager;
    const analyticsService = yield* AnalyticsService;
    const authGate = yield* AuthGate;
    // A re-initialization may carry a corrected key, so the pause is lifted.
    yield* authGate.resume();
    // Before identity, so the first identify request already carries the
    // stored consent.
    yield* analyticsService.restoreConsent();
    const distinctId = yield* identityManager.initialize(initialDistinctId);
    // Choices an earlier page could not deliver.
    yield* retryTopicChoicesEffect();
    yield* followInboxEffect();
    return distinctId;
  });

/**
 * Sends a request the flows make for `person` with their identity token, replacing one Voidhash
 * refuses once. `isOptional` says that Voidhash answers it without a token too. Fails as `request`
 * does, or with `undefined` where the request waits for a token and was not sent.
 */
export const sendForPersonEffect = (
  person: string,
  // oxlint-disable-next-line effect/prefer-option-over-null -- flows run on plain promises and need no Effect.
  request: (token: string | undefined) => Promise<Response>,
  isOptional: boolean,
) =>
  Effect.gen(function* sendForPerson() {
    const identityTokens = yield* IdentityTokens;
    // oxlint-disable-next-line effect/prefer-option-over-null -- flows run on plain promises and need no Effect.
    let answer: Response | undefined;
    const { json } = yield* identityTokens.send(
      person,
      (token) =>
        Effect.gen(function* attempt() {
          const response = yield* Effect.tryPromise({
            catch: (error) => error,
            try: () => request(Option.getOrUndefined(token)),
          });
          answer = response;
          // Only a refusal can be about the token; the caller reads any other answer itself.
          const isRefusal = response.status === 400 || response.status === 401;
          const text = isRefusal
            ? yield* Effect.tryPromise(() => response.clone().text()).pipe(
                Effect.orElseSucceed(() => ""),
              )
            : "";
          return { headers: {}, json: parseJson(text), status: response.status };
        }),
      isOptional,
    );
    return { answer, isAwaited: identityTokens.isAwaited(Option.getOrUndefined(json)) };
  });

/**
 * Switches the device to `distinctId` and queues the link or the profile
 * update Voidhash needs; nothing here waits for the network. Events already
 * queued keep the id they were recorded with. An anonymous visitor's flags
 * answer for the user they signed in as until the user's arrive; another
 * user's flags are dropped. The caller refreshes them in the background.
 *
 * With `grantConsentOnIdentify`, a consent still `pending` is granted first, so
 * what was held for the answer is recorded under the visitor the link then
 * merges into the user.
 *
 * Resolves with whether it did anything: identifying the current user again
 * with the profile last queued for them does not.
 */
export const identifyEffect = (distinctId: string, traits?: VoidhashTraits) =>
  Effect.gen(function* identify() {
    const analyticsService = yield* AnalyticsService;
    const config = yield* SdkConfiguration;
    const consent = yield* AnalyticsConsentState;
    const identityManager = yield* IdentityManager;
    const featureFlags = yield* FeatureFlagService;
    const authGate = yield* AuthGate;
    // A new identity is a reason to try a paused key again.
    yield* authGate.resume();
    if (traits) yield* applyTcf(undefined, false, traits);
    const implied = config.grantConsentOnIdentify && consent.current() === "pending";
    if (implied) {
      yield* analyticsService.applyConsent("granted", { implied: true, persist: true });
    }
    const previousDistinctId = identityManager.getDistinctId();
    const changed = yield* identityManager.identify(
      distinctId,
      traits && permittedTraits(consent.current(), traits),
    );
    if (implied) yield* applyTcf();
    if (!changed) return false;
    if (Option.contains(previousDistinctId, distinctId)) return true;
    // Someone who is back: their choices may have waited for an identity token.
    yield* retryTopicChoicesEffect();
    const visitor = Option.filter(previousDistinctId, isAnonymousDistinctId);
    yield* Option.isSome(visitor)
      ? featureFlags.carryOverFlags(visitor.value, distinctId)
      : featureFlags.clearCachedFlags(Option.getOrUndefined(previousDistinctId));
    return true;
  });

/**
 * Records the current page: its campaign touch, if the URL carries one, and a
 * `$pageview` when `pageView` is set.
 *
 * A touch becomes person traits on a `$set` event: `$initial_*` through
 * `$set_once` and `$latest_*` through `$set`, together with Meta's `$fbc` and
 * `$fbp` when they are available. The `$pageview` of the touch carries its
 * values as `$`-prefixed properties.
 *
 * When either choice is pending, hold the click in memory and, unless
 * `storeBeforeConsent` is false, in sessionStorage. Record only the parts
 * already permitted. A grant releases the rest on the next public page.
 *
 * Nothing is recorded or held while the app paused analytics, or on a page
 * `analytics.sanitizeUrl` keeps private: a touch would carry its address as
 * the landing path.
 */
export const recordPageEffect = (options: {
  readonly pageView: boolean;
  readonly release?: boolean;
}) =>
  Effect.gen(function* recordPage() {
    const analyticsService = yield* AnalyticsService;
    const cacheManager = yield* CacheManager;
    const config = yield* SdkConfiguration;
    const consent = yield* AnalyticsConsentState;
    const identityManager = yield* IdentityManager;
    const { heldTouches } = identityManager;
    const stateKey = touchStateKey(config.publishableKey);
    const current = consent.current();
    const attribution = consent.attribution();
    const analytics = current === "granted";
    const ads = attribution === "granted";
    const pending = current === "pending" || attribution === "pending";
    if (current === "denied" && attribution === "denied") {
      heldTouches.state = {};
      writeTouchState(stateKey, {});
      return;
    }
    const state = { ...readTouchState(stateKey), ...heldTouches.state };
    const keep = (touch?: Touch) =>
      allowedTouch(touch, current !== "denied", attribution !== "denied");
    const page = consent.isPaused() ? undefined : yield* analyticsService.readPage();
    if (!page || Option.isNone(page.url)) {
      // A private page can still receive a withdrawal.
      if ((current === "denied" || attribution === "denied") && state.latest) {
        heldTouches.state = { ...state, first: keep(state.first), latest: keep(state.latest) };
        writeTouchState(stateKey, config.storeBeforeConsent ? heldTouches.state : {});
      }
      return;
    }

    // oxlint-disable-next-line effect/use-clock-service -- formats the time read from the Clock service.
    const now = new Date(yield* Clock.currentTimeMillis);
    const seen = options.release
      ? undefined
      : Option.getOrUndefined(
          parseTouch({
            now,
            referrer: Option.getOrUndefined(page.referrerUrl)?.href ?? "",
            url: page.url.value,
            analytics: current !== "denied",
            ads: attribution !== "denied",
          }),
        );
    const signature = seen ? touchSignature(seen) : state.signature;
    const fresh = signature !== state.signature ? seen : undefined;
    const firstHeld = keep(state.first) ?? fresh;
    const latestHeld = fresh ?? keep(state.latest);
    // When just one choice is pending, record the allowed part once. Keep
    // the original click together so a later grant can complete that touch.
    const released = `${analytics}/${ads}`;
    const release = state.released !== released;
    const latest = allowedTouch(release ? latestHeld : fresh, analytics, ads);
    const first = allowedTouch(release ? firstHeld : fresh, analytics, ads);
    heldTouches.state =
      pending && latestHeld
        ? { first: firstHeld, latest: latestHeld, signature, released }
        : { signature };
    writeTouchState(stateKey, pending && !config.storeBeforeConsent ? {} : heldTouches.state);

    const distinctId = Option.getOrUndefined(identityManager.getDistinctId()) ?? "";
    // oxlint-disable-next-line effect/use-clock-service -- parses the stored click time.
    const clickedAt = Date.parse(latest?.touch_at ?? "");
    const fbTraits =
      analytics && ads
        ? R.getSomes({
            $fbc: resolveFbc({
              clickedAt: Number.isNaN(clickedAt) ? now.getTime() : clickedAt,
              cookie: readCookie("_fbc"),
              fbclid: Option.fromUndefinedOr(latest?.fbclid),
              now: now.getTime(),
            }),
            $fbp: readCookie("_fbp"),
          })
        : {};
    const sent = R.isEmptyRecord(fbTraits)
      ? undefined
      : Option.getOrUndefined(yield* cacheManager.get<unknown>(FB_TRAITS_KEY))?.value;
    const changedFbTraits = R.filter(
      fbTraits,
      (value, key) =>
        !isStringRecord(sent) || sent.distinctId !== distinctId || sent[key] !== value,
    );
    if (latest || first || !R.isEmptyRecord(changedFbTraits)) {
      const queued = yield* analyticsService.enqueue(
        "$set",
        {
          $process_person_profile: true,
          $set: {
            ...(latest && touchTraits(latest, "$latest_", analytics, ads)),
            ...changedFbTraits,
          },
          $set_once: first ? touchTraits(first, "$initial_", analytics, ads) : {},
        },
        { attributionOnly: !analytics },
      );
      if (queued !== undefined) {
        if (!R.isEmptyRecord(changedFbTraits))
          yield* cacheManager.set(FB_TRAITS_KEY, { ...fbTraits, distinctId });
        if (latest) {
          const previous = yield* recordedTouchesEffect();
          const initial = previous.first;
          yield* cacheManager.set(LATEST_TOUCH_KEY, {
            first: (initial && (!state.first || !release || initial.touch_at !== first?.touch_at)
              ? initial
              : (first ?? latest)
            ).store_referrer,
            current: latest.store_referrer,
          });
        }
      }
    }
    if (
      options.pageView &&
      (analytics || (current === "pending" && config.analyticsWhilePending === "buffer"))
    ) {
      const view = analytics ? latest : latestHeld;
      yield* analyticsService.enqueue("$pageview", view ? touchProperties(view) : {});
    }
  });

/** The page a page view is on, as its `$pageleave` reports it. */
export type PageViewContext = Pick<VoidhashEventContext, "page_title" | "url_origin" | "url_path">;

/**
 * Reads the page a page view about to start is on, kept for its `$pageleave`: a
 * client-side navigation moves the address on before the page view ends. None
 * where no page view is recorded either: on a private page and during a pause.
 */
export const readPageViewContextEffect = () =>
  Effect.gen(function* readPageViewContext() {
    const analyticsService = yield* AnalyticsService;
    const consent = yield* AnalyticsConsentState;
    const platform = yield* PlatformProvider;
    if (consent.isPaused()) return Option.none<PageViewContext>();
    const page = yield* analyticsService.readPage();
    if (Option.isNone(page.url)) return Option.none<PageViewContext>();
    const { page_title, url_origin, url_path } = platform.buildAnalyticsContext(page);
    return Option.some<PageViewContext>({ page_title, url_origin, url_path });
  });

/**
 * Queues the `$pageleave` of a page view, in the session of its page view; see
 * `AnalyticsService.lastSessionId`.
 */
export const recordPageLeaveEffect = (
  view: PageViewContext,
  engagement: Record<string, unknown>,
  provisional?: boolean,
) =>
  Effect.gen(function* recordPageLeave() {
    const analyticsService = yield* AnalyticsService;
    yield* analyticsService.enqueue(
      "$pageleave",
      { ...engagement, url_origin: view.url_origin, url_path: view.url_path },
      { context: view, provisional, sessionId: analyticsService.lastSessionId() },
    );
  });

/** See `AnalyticsService.settleProvisionalLeave`. */
export const settleProvisionalLeaveEffect = (outcome: "send" | "drop") =>
  Effect.flatMap(AnalyticsService, (service) => service.settleProvisionalLeave(outcome));

/**
 * Queues the `$outbound_click` of a link to `targetOrigin`. A private page
 * records none, as it records no page view.
 */
export const recordOutboundClickEffect = (targetOrigin: string) =>
  Effect.gen(function* recordOutboundClick() {
    const analyticsService = yield* AnalyticsService;
    const page = yield* analyticsService.readPage();
    if (Option.isSome(page.url)) {
      yield* analyticsService.enqueue("$outbound_click", { target_origin: targetOrigin });
    }
  });

/**
 * Read the campaigns afresh in case another tab recorded or removed a touch.
 */
export const recordedTouchesEffect = () =>
  Effect.gen(function* recordedTouches() {
    const cache = yield* CacheManager;
    const consent = yield* AnalyticsConsentState;
    const analytics = consent.current() === "granted";
    const ads = consent.attribution() === "granted";
    if (!analytics && !ads) return { first: undefined, current: undefined };
    return yield* readRecordedTouches(cache, analytics, ads);
  });

/**
 * Starts a new anonymous identity and session. Events already queued keep the
 * id they were recorded with. The caller refreshes flags in the background.
 *
 * For a signed-in user this is their sign-out: `$sign_out` is recorded first,
 * with the id, groups and session being left. For an anonymous visitor it only
 * starts a fresh one, and records nothing.
 *
 * A consent `identify()` implied was the user's who is leaving, so it returns
 * to `pending` first, as `setAnalyticsConsent("pending")` would set it. That
 * discards or holds what is still queued, so a sign-out sends the queue before,
 * for at most {@link FLUSH_WAIT_MS}.
 */
export const resetEffect = () =>
  Effect.gen(function* reset() {
    const analyticsService = yield* AnalyticsService;
    const cacheManager = yield* CacheManager;
    const config = yield* SdkConfiguration;
    const identityManager = yield* IdentityManager;
    const featureFlags = yield* FeatureFlagService;
    const authGate = yield* AuthGate;
    yield* authGate.resume();
    const previousDistinctId = identityManager.getDistinctId();
    const isSignedIn = Option.exists(previousDistinctId, (id) => !isAnonymousDistinctId(id));
    if (isSignedIn) yield* analyticsService.enqueue("$sign_out");
    if (yield* analyticsService.isConsentImplied()) {
      if (isSignedIn) yield* Effect.timeoutOption(analyticsService.flush(), FLUSH_WAIT_MS);
      yield* analyticsService.applyConsent("pending", { persist: true });
    }
    yield* identityManager.reset();
    // The next end user on this device starts a session of their own, and
    // takes on no campaign of the one before.
    yield* analyticsService.rotateSession();
    yield* cacheManager.delete(LATEST_TOUCH_KEY);
    yield* analyticsService.setEventProperties();
    forgetHeldTouches(touchStateKey(config.publishableKey), identityManager.heldTouches);
    yield* featureFlags.clearCachedFlags(Option.getOrUndefined(previousDistinctId));
  });

/**
 * Signs the signed-in user out, as {@link resetEffect} does. Does nothing, and
 * resolves with `false`, when nobody is signed in: that is the one difference
 * between the two.
 */
export const signOutEffect = () =>
  Effect.gen(function* signOut() {
    const identityManager = yield* IdentityManager;
    if (!Option.exists(identityManager.getDistinctId(), (id) => !isAnonymousDistinctId(id))) {
      return false;
    }
    yield* resetEffect();
    return true;
  });

export const getSessionIdEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.getSessionId());

/**
 * Splits person attributes into the reserved `email`/`name` fields and the
 * remaining free-form traits.
 */
const splitPersonAttributes = (attributes: VoidhashPersonAttributes) => {
  const { email, name, ...rest } = attributes;
  const traits = R.filter(
    rest,
    (value): value is Exclude<typeof value, undefined> => value !== undefined,
  );
  return { email, name, traits };
};

/** Returns the traits record, or `undefined` when it carries no entries. */
const nonEmptyTraits = (traits: VoidhashTraits) => (R.isEmptyRecord(traits) ? undefined : traits);

/**
 * Updates the current person's profile, whatever the analytics consent: the
 * attributes are what the app says about the person, which flags and cohorts
 * depend on. Fire-and-forget either way. Under consent they are a `$set`
 * analytics event, queued and flushed by the normal pipeline. Without it no
 * event may be recorded, so they are queued as a person write of their own; see
 * `IdentityManager.queuePersonWrite`. Nothing is written while the app paused
 * analytics.
 */
export const setPersonAttributesEffect = (attributes: VoidhashPersonAttributes, manual = true) =>
  Effect.gen(function* setPersonAttributes() {
    const analyticsService = yield* AnalyticsService;
    const consent = yield* AnalyticsConsentState;
    const identityManager = yield* IdentityManager;
    const { email, name, traits } = splitPersonAttributes(attributes);
    if (manual) yield* applyTcf(undefined, false, traits);
    const $set: Record<string, unknown> = toPersonTraits(traits);
    if (email !== undefined) {
      $set.email = email;
    }
    if (name !== undefined) {
      $set.name = name;
    }
    if (consent.isPaused()) return;
    yield* identityManager.recordAdConsent(permittedTraits(consent.current(), $set));
    const distinctId = identityManager.getDistinctId();
    if (consent.current() !== "granted" && Option.isSome(distinctId)) {
      return yield* identityManager.queuePersonWrite(distinctId.value, $set);
    }
    yield* analyticsService.enqueue(
      "$set",
      { $set, $process_person_profile: true },
      { personWrite: true },
    );
  });

/**
 * Queues changes to the current person by what they hold, whatever the analytics consent, as
 * {@link setPersonAttributesEffect} writes attributes. Always a write of its own, as an event
 * can be sampled or discarded. Nothing is written while the app paused analytics.
 */
export const updatePersonEffect = (operations: VoidhashPersonOperations) =>
  Effect.gen(function* updatePerson() {
    const consent = yield* AnalyticsConsentState;
    const identityManager = yield* IdentityManager;
    if (!consent.isPaused()) yield* identityManager.updatePerson(operations);
  });

/**
 * Puts the end user in a group of a type, such as their company, which every later event carries
 * in `$groups`. Sends a `$groupidentify` with the group's properties when there are some, or when
 * the end user's group of that type changed, so the group is known even before any other event.
 */
export const groupEffect = (
  groupType: string,
  groupKey: string,
  properties?: VoidhashGroupProperties,
) =>
  Effect.gen(function* group() {
    const identityManager = yield* IdentityManager;
    const isChanged = yield* identityManager.setGroup(groupType, groupKey);
    if (!isChanged && properties === undefined) return;
    const digest = yield* sendGroup(groupType, { key: groupKey, properties });
    yield* identityManager.storeGroupDigests({
      ...(yield* identityManager.readGroupDigests()),
      [groupType]: digest,
    });
  });

/** A group as `setGroups()` holds it: its key, and its properties when it has some. */
interface GroupInput {
  readonly key: string;
  readonly properties?: Record<string, unknown>;
}

/** What tells one `$groupidentify` of a group type from another; see `storeGroupDigests`. */
const groupDigest = (group: GroupInput) =>
  recordDigest(group.key, normalizeAnalyticsRecord(group.properties ?? {}));

/**
 * Sends the `$groupidentify` of a group, and resolves with what to remember as sent: the group's
 * digest, or an empty text when it was not, so the next `setGroups()` sends it. Under analytics
 * consent it is sent once it is queued; without consent it is not an event to queue, and is sent
 * only when Voidhash answered that it took it; see `AnalyticsService.describeGroup`.
 */
const sendGroup = (groupType: string, group: GroupInput) =>
  Effect.gen(function* sendGroup() {
    const analyticsService = yield* AnalyticsService;
    const consent = yield* AnalyticsConsentState;
    const properties = {
      $group_type: groupType,
      $group_key: group.key,
      ...(group.properties !== undefined && { $group_set: group.properties }),
    };
    const isSent =
      consent.current() === "granted"
        ? (yield* analyticsService.enqueue(GROUP_IDENTIFY_EVENT, properties)) !== undefined
        : yield* analyticsService.describeGroup(properties);
    return isSent ? groupDigest(group) : "";
  });

/**
 * Replaces the groups the end user belongs to with `groups`, by group type. A type left out is
 * dropped, without an event. A `$groupidentify` is sent for a group whose key differs from the one
 * held for its type, or whose properties differ from the ones last sent for it, so the same call
 * again sends nothing. No groups at all is `resetGroups()`.
 */
export const setGroupsEffect = (groups: Readonly<Record<string, GroupInput>>) =>
  Effect.gen(function* setGroups() {
    const identityManager = yield* IdentityManager;
    if (R.isEmptyRecord(groups)) return yield* identityManager.resetGroups();
    const held = identityManager.getGroups();
    const sent = yield* identityManager.readGroupDigests();
    yield* identityManager.replaceGroups(R.map(groups, (group) => group.key));
    const digests = yield* mapSequential(R.toEntries(groups), ([groupType, group]) => {
      const lastSent = Option.fromUndefinedOr(sent[groupType]);
      // A group held from before its digest was kept is described again only with properties.
      const isUnchanged =
        held[groupType] === group.key &&
        Option.match(lastSent, {
          onNone: () => group.properties === undefined,
          onSome: (digest) => digest === groupDigest(group),
        });
      return Effect.map(
        isUnchanged ? Effect.succeed(lastSent) : Effect.asSome(sendGroup(groupType, group)),
        (digest) => Option.map(digest, (value): [string, string] => [groupType, value]),
      );
    });
    yield* identityManager.storeGroupDigests(R.fromEntries(Arr.getSomes(digests)));
  });

/** Takes the end user out of every group; later events carry no `$groups`. */
export const resetGroupsEffect = () =>
  Effect.gen(function* resetGroups() {
    yield* (yield* IdentityManager).resetGroups();
  });

/** Follows groups another tab changed. */
export const syncGroupsEffect = () =>
  Effect.gen(function* syncGroups() {
    yield* (yield* IdentityManager).syncGroupsFromStorage();
  });

/** The groups the end user belongs to, by group type. */
export const getGroupsEffect = () =>
  Effect.gen(function* getGroups() {
    return (yield* IdentityManager).getGroups();
  });

/**
 * Records whether the end user agreed to sharing with ad platforms. Taking it
 * back is queued apart from analytics, which consent can block or discard; the
 * event is what carries it in order with an agreement still in the queue, under
 * consent. Agreeing needs consent. Anything but `true` takes it back. Resolves with whether
 * the answer was recorded.
 */
export const setAdDataSharingEffect = (granted: boolean, trait: AdPreference, manual = true) =>
  Effect.gen(function* setAdDataSharing() {
    const analyticsService = yield* AnalyticsService;
    const identityManager = yield* IdentityManager;
    const traits = { [trait]: granted === true };
    if (manual) yield* applyTcf(undefined, false, traits);
    const isRecorded =
      granted !== true || (yield* analyticsService.permits("person.setAdDataSharing"));
    if (granted !== true) {
      yield* identityManager.revokeAdDataSharing(trait);
    } else if (isRecorded) {
      yield* identityManager.cancelAdDataSharingRevocation(trait);
    }
    if ((yield* AnalyticsConsentState).current() === "granted") {
      yield* setPersonAttributesEffect(traits, false);
    }
    return isRecorded;
  });

/** The person's choices `setConsent()` was given. */
export type PersonConsent = Partial<Pick<VoidhashConsent, PersonChoice>>;

/** The current person's choices as this device knows them. */
export const getPersonConsentEffect = () =>
  Effect.gen(function* getPersonConsent() {
    const { getAdConsent } = yield* IdentityManager;
    return {
      adDataSharing: yield* getAdConsent(PERSON_CHOICES.adDataSharing),
      adPersonalization: yield* getAdConsent(PERSON_CHOICES.adPersonalization),
      refundData: yield* getAdConsent(PERSON_CHOICES.refundData),
    };
  });

/**
 * Applies the device's choices in order, and resolves with those the browser refused to store,
 * which hold for this page only.
 */
export const setDeviceConsentEffect = (steps: ReadonlyArray<DeviceConsent>) =>
  Effect.gen(function* setDeviceConsent() {
    const cacheManager = yield* CacheManager;
    yield* mapSequential(steps, ({ choice, consent }) =>
      setAnalyticsConsentEffect(consent, choice === "adAttribution"),
    );
    return steps
      .map(({ choice }) => choice)
      .filter(
        (choice) =>
          !cacheManager.isStored(
            choice === "analytics" ? ANALYTICS_CONSENT_KEY : AD_ATTRIBUTION_CONSENT_KEY,
          ),
      );
  });

/**
 * Records the person's answer about sharing their purchases for a refund request, and resolves with
 * whether the browser stored it. It is sent as a request of its own, whatever the analytics
 * consent, and never as an event, which a later refusal of analytics would discard. `pending` takes
 * back the answer this device knows of; without one, there is nothing to tell Voidhash.
 */
const setRefundDataEffect = (answer: AnalyticsConsent) =>
  Effect.gen(function* setRefundData() {
    const cacheManager = yield* CacheManager;
    const { getAdConsent, getDistinctId, queuePersonWrite, recordAdConsent } =
      yield* IdentityManager;
    const distinctId = getDistinctId();
    if (
      Option.isNone(distinctId) ||
      (answer === "pending" && (yield* getAdConsent("$refund_data")) === "pending")
    ) {
      return Option.isSome(distinctId);
    }
    // oxlint-disable-next-line effect/prefer-option-over-null -- null is how a trait is cleared.
    const traits = { $refund_data: answer === "pending" ? null : answer === "granted" };
    yield* recordAdConsent(traits);
    yield* queuePersonWrite(distinctId.value, traits);
    return cacheManager.isStored(AD_CONSENT_KEY) && cacheManager.isStored(OUTBOX_KEY);
  });

/**
 * Applies the person's choices: those about ads as `setAdDataSharing()` and
 * `setAdPersonalization()` do. Resolves with the choices not recorded.
 *
 * For the choices about ads, Voidhash is not told of `pending`: a person who never answered must
 * stay one it has no answer from. Only an agreement this device knows of is taken back, as a
 * refusal is.
 */
export const setPersonConsentEffect = (choices: PersonConsent) =>
  Effect.gen(function* setPersonConsent() {
    const cacheManager = yield* CacheManager;
    const { getAdConsent, recordAdConsent } = yield* IdentityManager;
    const results = yield* mapSequential(
      R.keys(PERSON_CHOICES).filter((choice) => choices[choice] !== undefined),
      (choice) =>
        Effect.gen(function* setPersonChoice() {
          if (choice === "refundData") {
            return {
              choice,
              isRecorded: yield* setRefundDataEffect(choices.refundData ?? "pending"),
            };
          }
          const trait = PERSON_CHOICES[choice];
          const isPending = choices[choice] === "pending";
          const wasGranted = (yield* getAdConsent(trait)) === "granted";
          const isRecorded =
            isPending && !wasGranted
              ? yield* Effect.as(applyTcf(undefined, false, { [trait]: false }), true)
              : yield* setAdDataSharingEffect(choices[choice] === "granted", trait);
          if (isPending) yield* recordAdConsent({ [trait]: undefined });
          const isStored =
            cacheManager.isStored(AD_CONSENT_KEY) &&
            (choices[choice] === "granted" ||
              cacheManager.isStored(AD_DATA_SHARING_REVOCATIONS_KEY));
          return { choice, isRecorded: isRecorded && isStored };
        }),
    );
    return results.filter(({ isRecorded }) => !isRecorded).map(({ choice }) => choice);
  });

/**
 * Synchronously persists person attributes to the server and returns the
 * resulting person snapshot. Without analytics consent, only withdrawals
 * can change either ad preference. With nothing left to write, or
 * while the app paused analytics, the person is returned unchanged.
 */
export const setPersonAttributesSyncEffect = (attributes: VoidhashPersonAttributes) =>
  Effect.gen(function* setPersonAttributesSync() {
    const identityManager = yield* IdentityManager;
    const consent = yield* AnalyticsConsentState;
    const { email, name, traits } = splitPersonAttributes(attributes);
    yield* applyTcf(undefined, false, traits);
    const allowed = permittedTraits(consent.current(), traits);
    const written = { email, name, traits: nonEmptyTraits(allowed) };
    if (consent.isPaused() || (email === undefined && name === undefined && !written.traits)) {
      return yield* identityManager.getPerson();
    }
    const person = yield* identityManager.setPersonAttributesSync(written);
    yield* identityManager.recordAdConsent(allowed);
    return person;
  });

/** What Voidhash's answer to a new link, or the lack of one, tells the app. */
const toLinkError = (cause: SdkRequestError) => {
  const status = Option.getOrUndefined(statusOf(cause));
  const body = errorBodyOf(cause);
  // A proxy in front of Voidhash may answer too, and its answer says nothing about the link.
  const isAnswer = isVoidhashError(body, "api") && isJsonObject(body);
  const message =
    isAnswer && P.isString(body.message) ? body.message : "Voidhash could not create the link.";
  if (isAnswer && status === 400) return new VoidhashInvalidArgumentError(message, { cause });
  const refusal = P.isTagged(body, "Api/SdkLinkArchivedError") ? "archived" : "noDestination";
  return new VoidhashLinkError(message, {
    cause,
    reason:
      status === undefined
        ? "offline"
        : status === 429
          ? "rateLimited"
          : isAnswer && status === 422
            ? refusal
            : undefined,
  });
};

/** The current person's short link for the content; see `VoidhashWebClient.createLink`. */
export const createLinkEffect = ({
  path,
  data,
  campaign,
  channel,
  preview,
}: VoidhashCreateLinkOptions) =>
  Effect.flatMap(IdentityManager, (service) =>
    service.createLink({ path, data, campaign, channel, preview }),
  ).pipe(Effect.mapError(toLinkError));

/**
 * Queues an event and resolves with how many queued events are due, none when analytics
 * consent kept it out. Never sends anything itself: the caller decides
 * whether a full batch is worth an early flush.
 */
export const trackEffect = (
  eventName: string,
  properties?: Record<string, unknown>,
  options?: EnqueueOptions,
) =>
  Effect.gen(function* track() {
    const analyticsService = yield* AnalyticsService;
    return Option.fromUndefinedOr(yield* analyticsService.enqueue(eventName, properties, options));
  });

/** Update the defaults separately from the properties already queued on earlier events. */
export const eventPropertiesEffect = (update?: Record<string, unknown> | string, once = false) =>
  Effect.flatMap(AnalyticsService, (service) => service.setEventProperties(update, once));

/** Records the end user's analytics consent and applies it immediately. */
export const setAnalyticsConsentEffect = (consent: AnalyticsConsent, attribution = false) =>
  Effect.gen(function* setAnalyticsConsent() {
    if (!isAnalyticsConsent(consent)) {
      return yield* Effect.fail(
        new VoidhashConfigurationError(
          'Analytics consent must be "granted", "denied", or "pending".',
        ),
      );
    }
    const analyticsService = yield* AnalyticsService;
    if (attribution) {
      if (yield* analyticsService.applyAttribution(consent, true))
        yield* recordPageEffect({ pageView: false, release: true });
    } else yield* analyticsService.applyConsent(consent, { persist: true });
  });

/** "held" records a CMP grant analytics has yet to allow. A manual choice settles it
 * without changing the last answer we compare the CMP to, even after a restart. */
export const applyTcf = (
  answer?: readonly [boolean, boolean],
  reset = false,
  manual?: VoidhashTraits,
): Effect.Effect<void, unknown, SdkServices> =>
  Effect.gen(function* () {
    const config = yield* SdkConfiguration;
    if (!config.tcfConsent) return;
    if (manual && !P.isBoolean(manual.$ad_data_sharing) && !P.isBoolean(manual.$ad_personalization))
      return;
    const cache = yield* CacheManager;
    const [attribution, sharing, personal] = yield* cache.readStoredList(TCF_KEY);
    if (reset && !answer) {
      if (attribution !== undefined) yield* cache.set(TCF_KEY, [attribution]);
      return;
    }
    // With the app as the source, a new page waits for the platform to repeat its answer.
    const isWaiting =
      config.adAttributionConsentSource === "app" &&
      (yield* AnalyticsConsentState).attribution() === "pending";
    if (answer && (isWaiting || attribution !== answer[0]))
      yield* setAnalyticsConsentEffect(answer[0] ? "granted" : "denied", true);
    const granted = (yield* AnalyticsConsentState).current() === "granted";
    function* choice(
      trait: AdPreference,
      last: unknown,
      value = last === "held" ? true : undefined,
    ) {
      if (manual) return last === "held" && P.isBoolean(manual[trait]) ? true : last;
      if (value === undefined || (!reset && last === value)) return last;
      if (value && !granted) return "held";
      yield* setAdDataSharingEffect(value, trait, false);
      return value;
    }
    const a = yield* choice("$ad_data_sharing", sharing, answer?.[0]);
    const b = yield* choice("$ad_personalization", personal, answer?.[1]);
    if (a !== sharing || b !== personal)
      yield* cache.set(TCF_KEY, [answer?.[0] ?? attribution, a, b]);
  });

/** Records what was held for the consent answer; see `AnalyticsService.replayBuffered`. */
export const replayBufferedEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.replayBuffered());

/** Applies a consent change that another tab stored. */
export const syncAnalyticsConsentEffect = (adsOnly: boolean, isAdAnswer: boolean) =>
  Effect.gen(function* syncAnalyticsConsent() {
    const analyticsService = yield* AnalyticsService;
    if (yield* analyticsService.syncConsentFromStorage(adsOnly, isAdAnswer))
      yield* recordPageEffect({ pageView: false, release: true });
  });

export const getFeatureFlagsEffect = (keys?: ReadonlyArray<string>) =>
  Effect.flatMap(FeatureFlagService, (service) => service.getFeatureFlags(keys));

export const refreshFeatureFlagsEffect = (keys?: ReadonlyArray<string>) =>
  Effect.flatMap(FeatureFlagService, (service) => service.refreshFeatureFlags(keys));

export const applyFlagContextEffect = (given: FeatureFlagContext) =>
  Effect.flatMap(FeatureFlagService, (service) => service.applyContext(given));

export const announceOverridesEffect = () =>
  Effect.flatMap(FeatureFlagService, (service) => service.announceOverrides());

export const evaluateForContextEffect = () =>
  Effect.flatMap(FeatureFlagService, (service) => service.evaluateForContext());

/**
 * Prepares the transport for a fresh attempt after a foreground or
 * connectivity trigger: open circuits move to half-open, and an authentication
 * pause that has held for at least a minute is lifted for one probe.
 */
export const halfOpenCircuitsEffect = () =>
  Effect.flatMap(CircuitBreaker, (service) => service.halfOpenAll());

export const refreshTrackedKeySetsEffect = () =>
  Effect.flatMap(FeatureFlagService, (service) => service.refreshTrackedKeySets());

/**
 * Clears the retry backoff so a queue held back during an outage is sent as
 * soon as connectivity returns.
 */
export const resetAnalyticsBackoffEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.resetBackoff());

export const flushAnalyticsEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.flush());

/**
 * How long `flushAnalytics()` and `destroy()` wait for delivery. Pages call
 * them on the way to another page, often a checkout, which must not wait out
 * an unreachable Voidhash's request timeouts; what is not delivered by then
 * stays queued.
 */
export const FLUSH_WAIT_MS = 2_000;

/**
 * Waits for `delivery` at most {@link FLUSH_WAIT_MS}. When it takes longer,
 * resolves with what was accepted so far and what is still queued, and
 * `delivery` carries on in the background.
 */
export const boundedFlushEffect = <E>(delivery: Effect.Effect<AnalyticsFlushStatus, E>) =>
  Effect.gen(function* boundedFlush() {
    const analyticsService = yield* AnalyticsService;
    const acceptedBefore = yield* analyticsService.acceptedEvents();
    const finished = yield* Effect.timeoutOption(delivery, FLUSH_WAIT_MS);
    return yield* Option.match(finished, {
      onNone: () => analyticsService.statusSince(acceptedBefore),
      onSome: Effect.succeed,
    });
  });

export const startAnalyticsEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.start());

export const stopAnalyticsEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.stop());

/** Another tab stored its analytics queue, which may shrink this tab's share. */
export const otherQueueChangedEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.otherQueueChanged());

/**
 * The page was hidden, which on a phone can be the last thing it sees before
 * the browser discards it: queued events not stored yet are stored now.
 */
export const persistAnalyticsEffect = () =>
  Effect.flatMap(AnalyticsService, (service) => service.persistPending());

/** The page is hidden for a navigation; see `AnalyticsService.leavePage`. */
export const leavePageEffect = (options: { readonly isUnloading: boolean }) =>
  Effect.flatMap(AnalyticsService, (service) => service.leavePage(options));

/**
 * Sends the identity writes still queued and resolves with how many remain,
 * which is more than zero when Voidhash cannot be reached.
 */
export const flushIdentityEffect = () =>
  Effect.flatMap(IdentityManager, (service) => service.deliverOutbox());

/** The app's push topics as the current person has them. */
export const getTopicsEffect = () =>
  Effect.flatMap(PushTopicService, (service) => service.getTopics());

export const setTopicEffect = (topicId: string, isSubscribed: boolean) =>
  Effect.flatMap(PushTopicService, (service) => service.setTopic(topicId, isSubscribed));

/** Delivers the stored topic choices now, without waiting for the network. */
export const retryTopicChoicesEffect = () =>
  Effect.flatMap(PushTopicService, (service) => service.retryNow());

/** Shows, keeps and asks for the inbox of the person now in effect, and nobody else's. */
export const followInboxEffect = () => Effect.flatMap(InboxService, (service) => service.follow());

/** Delivers what was read and deleted in the inbox, and refreshes one the page shows. */
export const resumeInboxEffect = () => Effect.flatMap(InboxService, (service) => service.resume());

/** Retries queued identity writes now, after a connectivity or visibility change. */
export const retryIdentityEffect = () =>
  Effect.flatMap(IdentityManager, (service) => service.retryNow());

/** Stops background identity delivery; queued writes stay for the next page. */
export const stopIdentityEffect = () =>
  Effect.flatMap(IdentityManager, (service) => service.stop());

/**
 * Follows an identity switch another tab made. As in the tab that made it, an
 * anonymous visitor's flags answer for the user they signed in as, and any
 * other switch drops the previous person's flags; the caller refreshes them
 * in the background. A user who signed out there leaves no touch held here for
 * the next person. An id a sign-in on another subdomain retired is given up here
 * too, as the page may never start again. Resolves with whether the identity
 * changed.
 */
export const syncIdentityEffect = () =>
  Effect.gen(function* syncIdentity() {
    const config = yield* SdkConfiguration;
    const identityManager = yield* IdentityManager;
    const featureFlags = yield* FeatureFlagService;
    const followed = yield* identityManager.syncFromStorage();
    const givenUp = yield* identityManager.reconcileSharedId({ retiredOnly: true });
    const previous = Option.orElse(followed, () => givenUp);
    if (Option.isNone(previous)) return false;
    if (!isAnonymousDistinctId(previous.value)) {
      forgetHeldTouches(touchStateKey(config.publishableKey), identityManager.heldTouches);
    }
    const current = identityManager.getDistinctId();
    const isSignIn =
      isAnonymousDistinctId(previous.value) &&
      Option.exists(current, (distinctId) => !isAnonymousDistinctId(distinctId));
    yield* isSignIn && Option.isSome(current)
      ? featureFlags.carryOverFlags(previous.value, current.value)
      : featureFlags.clearCachedFlags(previous.value);
    return true;
  });
