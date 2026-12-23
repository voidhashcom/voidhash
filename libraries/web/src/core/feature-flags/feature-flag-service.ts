import * as Fiber from "effect/Fiber";
import * as Clock from "effect/Clock";
import * as Effect from "effect/Effect";
import * as Arr from "effect/Array";
import * as Context from "effect/Context";
import * as Deferred from "effect/Deferred";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as Result from "effect/Result";
import * as Str from "effect/String";

import { mapSequential } from "../sequential";
import type {
  FeatureFlagContext,
  FeatureFlagDefault,
  FeatureFlagEntry,
  FeatureFlagsResult,
  ResolvedVoidhashConfig,
} from "../../types";
import { CacheManager, digest } from "../caching/cache-manager";
import { Diagnostics } from "../diagnostics";
import { EventBusProvider } from "../event-bus";
import { isJsonObject, isStringArray, parseJson } from "../json";
import { IdentityManager } from "../identity/identity-manager";
import { IdentityTokens } from "../identity/identity-tokens";
import { ApiClient, type WebSdkHeaders, errorBodyOf, statusOf } from "../networking/api-client";
import { AuthGate } from "../networking/auth-gate";
import { CircuitBreaker } from "../networking/circuit-breaker";
import {
  FRESHNESS_BUDGET_MS,
  breakerKey,
  countsTowardsBreaker,
  isAuthStatus,
  isRefusal,
} from "../networking/network-policy";
import { requestOutcome } from "../networking/request-outcome";
import { SingleFlight } from "../networking/single-flight";
import { PlatformProvider } from "../platform/platform-provider";
import { SdkConfiguration } from "../sdk-configuration";

const ALL_KEYS = "all";
const serializeKeys = (keys?: ReadonlyArray<string>) => {
  if (keys && Arr.isReadonlyArrayNonEmpty(keys)) {
    return JSON.stringify(Arr.sort(keys, Str.Order));
  }

  return ALL_KEYS;
};

const deserializeKeys = (serializedKeys: string) => {
  if (serializedKeys === ALL_KEYS) {
    return undefined;
  }

  return Option.getOrUndefined(Option.filter(parseJson(serializedKeys), isStringArray));
};

const emptyFlags = (): FeatureFlagsResult => ({ flags: [], isExpired: true, isStale: true });

export const isFlagDefault = (value: unknown): value is FeatureFlagDefault =>
  P.isBoolean(value) || (isJsonObject(value) && P.isString(value.variantKey));

export const isFlagDefaults = (
  value: unknown,
): value is Readonly<Record<string, FeatureFlagDefault>> =>
  isJsonObject(value) && Object.values(value).every(isFlagDefault);

/** The entry a default or an override makes of a flag; no A/B test decides it. */
export const toFlagEntry = (key: string, value: FeatureFlagDefault): FeatureFlagEntry =>
  P.isBoolean(value)
    ? { enabled: value, key, payload: null, variantKey: null }
    : { enabled: true, key, payload: value.payload ?? null, variantKey: value.variantKey };

/**
 * What a flag reads as whatever was evaluated for it: its override, else
 * `evaluated`, else the variant its default names. A default that is only on or
 * off is no entry; `isEnabledFlag` answers it.
 */
export const readFlag = (
  { defaults, overrides }: ResolvedVoidhashConfig["featureFlags"],
  key: string,
  evaluated = Option.none<FeatureFlagEntry>(),
) =>
  Option.fromUndefinedOr(overrides.get(key)).pipe(
    Option.orElse(() => evaluated),
    Option.orElse(() =>
      Option.filter(Option.fromUndefinedOr(defaults.get(key)), (flag) => flag.variantKey !== null),
    ),
  );

/** Whether a flag is on: as `readFlag`, or its on or off default, or `false`. */
export const isEnabledFlag = (
  options: ResolvedVoidhashConfig["featureFlags"],
  key: string,
  evaluated = Option.none<FeatureFlagEntry>(),
) =>
  Option.match(readFlag(options, key, evaluated), {
    onNone: () => options.defaults.get(key)?.enabled ?? false,
    onSome: (flag) => flag.enabled,
  });

/**
 * What `setFlagContext()` gave. `id` names it without holding its values, so an
 * evaluation made with it can be stored and found again; none for an empty one.
 */
interface ActiveContext {
  readonly id: Option.Option<string>;
  readonly traits: FeatureFlagContext;
}

const NO_CONTEXT: ActiveContext = { id: Option.none(), traits: {} };

const toActiveContext = (traits: FeatureFlagContext): ActiveContext => {
  const entries = Arr.sort(Object.keys(traits), Str.Order).map((name) => [name, traits[name]]);
  const text = JSON.stringify(entries);
  return entries.length
    ? { id: Option.some(digest(text) + digest(`context:${text}`)), traits }
    : NO_CONTEXT;
};

const freshResult = (flags: ReadonlyArray<FeatureFlagEntry>): FeatureFlagsResult => ({
  flags,
  isExpired: false,
  isStale: false,
});

const buildEvaluatePayload = ({ id, traits }: ActiveContext, keys?: ReadonlyArray<string>) => ({
  // Fetching counts nobody in an A/B test that counts reads: the client reports them.
  reportsExposure: true,
  ...(keys && { flagKeys: [...keys] }),
  ...(Option.isSome(id) && { context: { traits } }),
});

export const makeFeatureFlagService = Effect.fnUntraced(function* makeFeatureFlagService() {
  const cacheManager = yield* CacheManager;
  const serviceScope = yield* Effect.scope;
  const apiClient = yield* ApiClient;
  const authGate = yield* AuthGate;
  const breaker = yield* CircuitBreaker;
  const diagnostics = yield* Diagnostics;
  const eventBus = yield* EventBusProvider;
  const identityManager = yield* IdentityManager;
  const identityTokens = yield* IdentityTokens;
  const platform = yield* PlatformProvider;
  const singleFlight = yield* SingleFlight;
  const config = yield* SdkConfiguration;

  const apiBreakerKey = breakerKey("api", config.baseUrl);

  const latestFlags = new Map<string, FeatureFlagEntry>();
  const trackedKeySets = new Set<string>();
  /**
   * The exposures of the current person reported since the page loaded, so a
   * component that renders again, or several that read one flag, send nothing.
   */
  const reportedExposures = new Set<string>();
  // Reads made before a change of consent may not have been kept.
  eventBus.on("analytics-consent-changed", () => reportedExposures.clear());
  let isRefreshWaitingForCircuit = false;

  const buildHeaders = (distinctId: string): WebSdkHeaders => ({
    ...platform.getSdkHeaders(config.publishableKey),
    "x-distinct-id": distinctId,
  });

  /**
   * What `setFlagContext()` gave, for the current person alone and in memory
   * only. Evaluations made with it are stored apart, under its id, so they
   * answer nobody else and no other context.
   */
  let context = NO_CONTEXT;

  const contextPrefix = (distinctId: string) => `feature-flags:${distinctId}:context:`;

  const buildCacheKey = (distinctId: string, keys?: ReadonlyArray<string>, under = context) => {
    const scope = serializeKeys(keys);
    return Option.match(under.id, {
      onNone: () => `feature-flags:${distinctId}:${scope}`,
      onSome: (id) => `${contextPrefix(distinctId)}${id}:${scope}`,
    });
  };

  const { overrides } = config.featureFlags;

  /** `result`, the evaluation of `keys`, with the flags this browser overrides. */
  const withOverrides = (
    result: FeatureFlagsResult,
    keys?: ReadonlyArray<string>,
  ): FeatureFlagsResult =>
    overrides.size === 0
      ? result
      : {
          ...result,
          flags: [
            ...result.flags.filter((flag) => !overrides.has(flag.key)),
            ...[...overrides.values()].filter((flag) => !keys?.length || keys.includes(flag.key)),
          ],
        };

  const rememberFlags = (flags: ReadonlyArray<FeatureFlagEntry>) => {
    Arr.forEach(flags, (flag) => latestFlags.set(flag.key, flag));
  };

  // Sync accessors (plain functions, not Effects). A flag without an evaluated
  // value reads as its configured default.
  const isEnabled = (key: string) =>
    isEnabledFlag(config.featureFlags, key, Option.fromUndefinedOr(latestFlags.get(key)));

  const getVariant = (key: string) =>
    readFlag(config.featureFlags, key, Option.fromUndefinedOr(latestFlags.get(key)));

  /**
   * What to report for a flag the app read, unless this page has: nothing for
   * a flag no A/B test decides, or whose value this browser overrides. It
   * counts as reported until `release`.
   */
  const takeExposure = (key: string) => {
    if (overrides.has(key)) return undefined;
    const exposure = latestFlags.get(key)?.exposure;
    if (!exposure || reportedExposures.has(exposure.id)) return undefined;
    reportedExposures.add(exposure.id);
    return { release: () => reportedExposures.delete(exposure.id), token: exposure.token };
  };

  // With `featureFlags.persist` off, evaluations live in memory for the page.
  const memoryCache = new Map<
    string,
    { readonly result: FeatureFlagsResult; readonly at: number }
  >();

  /** Reads an evaluation, from storage or, with persistence off, from memory. */
  const readCache = (cacheKey: string) =>
    config.featureFlags.persist
      ? cacheManager.get<FeatureFlagsResult>(cacheKey)
      : Effect.map(Clock.currentTimeMillis, (now) =>
          Option.map(Option.fromUndefinedOr(memoryCache.get(cacheKey)), ({ at, result }) => ({
            isExpired: false,
            isStale: now - at > config.featureFlags.ttlMs,
            value: result,
          })),
        );

  const writeCache = (cacheKey: string, result: FeatureFlagsResult) =>
    config.featureFlags.persist
      ? cacheManager.set(cacheKey, result, { staleTime: config.featureFlags.ttlMs })
      : Effect.map(Clock.currentTimeMillis, (at) => {
          memoryCache.set(cacheKey, { at, result });
        });

  /**
   * The evaluation stored for the context in effect. Without one, what was
   * evaluated for the person before the context answers, as a stale value the
   * read refreshes: an outage must not turn their flags back to the defaults.
   */
  const readStored = (distinctId: string, keys?: ReadonlyArray<string>) =>
    Effect.gen(function* readStored() {
      const stored = yield* readCache(buildCacheKey(distinctId, keys));
      if (Option.isSome(stored) || context === NO_CONTEXT) return stored;
      const plain = yield* readCache(buildCacheKey(distinctId, keys, NO_CONTEXT));
      return Option.map(plain, (hit) => ({ ...hit, isStale: true }));
    });

  /**
   * One network refresh, gated by the circuit breaker and bounded by the
   * per-attempt timeout. Never fails: `Option.none()` means "serve what you
   * have".
   */
  const fetchFlags = (
    distinctId: string,
    cacheKey: string,
    evaluatedUnder: ActiveContext,
    keys?: ReadonlyArray<string>,
  ): Effect.Effect<Option.Option<FeatureFlagsResult>> =>
    Effect.gen(function* fetchFlags() {
      const authProbe = authGate.isPaused() ? yield* authGate.probe() : false;
      if (authGate.isPaused() && !authProbe) {
        return Option.none<FeatureFlagsResult>();
      }

      const mayAttempt = yield* breaker.canAttempt(apiBreakerKey, "featureFlags.refresh");
      if (!mayAttempt) {
        if (authProbe) yield* authGate.completeProbe(false);
        yield* refreshWhenCircuitReopens();
        return Option.none<FeatureFlagsResult>();
      }

      const outcome = yield* requestOutcome(
        apiClient.sdk.evaluateFeatureFlags({
          headers: buildHeaders(distinctId),
          payload: buildEvaluatePayload(evaluatedUnder, keys),
        }),
      );

      if (Result.isFailure(outcome)) {
        const status = statusOf(outcome.failure);
        const body = errorBodyOf(outcome.failure);
        // Evaluated again once the person's identity token arrives.
        if (identityTokens.isAwaited(body)) {
          if (authProbe) yield* authGate.completeProbe(true);
          return Option.none<FeatureFlagsResult>();
        }
        if (authProbe) {
          yield* authGate.completeProbe(
            Option.exists(status, (httpStatus) => !isAuthStatus(httpStatus)),
          );
        }
        const authStatus = Option.filter(status, isAuthStatus);
        if (Option.isSome(authStatus)) {
          yield* authGate.pause({
            httpStatus: authStatus.value,
            operation: "featureFlags.refresh",
          });
          return Option.none<FeatureFlagsResult>();
        }

        if (Option.isNone(status) || countsTowardsBreaker(status.value, body, "api")) {
          yield* breaker.recordFailure(
            apiBreakerKey,
            "featureFlags.refresh",
            Option.isSome(status),
          );
        }
        yield* diagnostics.report({
          code: "TRANSPORT_FAILED",
          ...Option.match(status, {
            onNone: () => ({}),
            onSome: (httpStatus) => ({ httpStatus }),
          }),
          kind: "transport",
          message: "Feature flag refresh failed; cached flags are served instead.",
          operation: "featureFlags.refresh",
          retryable: !Option.exists(status, (code) => isRefusal(code, body, "api")),
        });
        return Option.none<FeatureFlagsResult>();
      }

      if (authProbe) yield* authGate.completeProbe(true);
      yield* breaker.recordSuccess(apiBreakerKey);
      const result = freshResult(outcome.success.flags);
      // The identity switched while the request was out: the answer is for
      // the previous person, so it must not become the current person's flags.
      if (!Option.contains(identityManager.getDistinctId(), distinctId)) {
        return Option.some(result);
      }
      // The context changed while the request was out: the answer is not for
      // the one in effect. One made without a context is still the person's.
      const isCurrent = evaluatedUnder === context;
      if (!isCurrent && evaluatedUnder !== NO_CONTEXT) return Option.some(result);
      if (isCurrent) rememberFlags(result.flags);
      // Flags go stale after the configured TTL but never expire: an offline
      // read must still be answered from the last known evaluation.
      yield* writeCache(cacheKey, result);
      if (isCurrent) {
        eventBus.emit("feature-flags-updated", {
          distinctId,
          keys,
          result: withOverrides(result, keys),
        });
      }
      return Option.some(result);
    }).pipe(Effect.ensuring(breaker.releaseProbe(apiBreakerKey)));

  const asStale = (result: FeatureFlagsResult, isExpired: boolean): FeatureFlagsResult => ({
    flags: result.flags,
    isExpired,
    isStale: true,
  });

  /**
   * Cache-first read. A fresh entry is returned immediately; a stale or expired
   * entry is returned after waiting at most the freshness budget for the
   * in-flight refresh. With no cached value at all the read waits at most
   * `featureFlags.maxWaitMs`, then answers with no flags, so a page that waits
   * for its flags is not held up for the whole request timeout when Voidhash
   * hangs. Either way the refresh continues in the background, and its answer
   * is stored and announced with `feature-flags-updated`. `waitMs` replaces
   * both waits.
   */
  const getOrRefreshFeatureFlags = (
    forceRefresh: boolean,
    keys?: ReadonlyArray<string>,
    waitMs?: number,
  ): Effect.Effect<FeatureFlagsResult> =>
    Effect.gen(function* readOrRefresh() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) {
        return emptyFlags();
      }

      const readUnder = context;
      const cacheKey = buildCacheKey(distinctId.value, keys);
      trackedKeySets.add(serializeKeys(keys));

      const cached = yield* readStored(distinctId.value, keys);
      if (readUnder !== context) {
        return yield* getOrRefreshFeatureFlags(forceRefresh, keys, waitMs);
      }
      if (Option.isSome(cached)) {
        rememberFlags(cached.value.value.flags);
      }

      if (
        !forceRefresh &&
        Option.isSome(cached) &&
        !cached.value.isExpired &&
        !cached.value.isStale
      ) {
        return withOverrides(freshResult(cached.value.value.flags), keys);
      }

      const refresh = singleFlight.run(
        fetchFlags(distinctId.value, cacheKey, readUnder, keys),
        `flags:${cacheKey}`,
      );

      // The refresh is forked into the service scope, so its result still
      // lands for the next read when this one stops waiting for it.
      const settled = yield* Deferred.make<Option.Option<FeatureFlagsResult>>();
      yield* Effect.forkIn(
        Effect.flatMap(refresh, (result) => Deferred.succeed(settled, result)),
        serviceScope,
        { startImmediately: true },
      );
      const budget =
        waitMs ?? (Option.isSome(cached) ? FRESHNESS_BUDGET_MS : config.featureFlags.maxWaitMs);
      const fetched = yield* Effect.timeoutOption(Deferred.await(settled), budget);
      // Another context took effect meanwhile: a read answers for that one, so
      // the older answer never replaces it.
      if (
        readUnder !== context &&
        Option.contains(identityManager.getDistinctId(), distinctId.value)
      ) {
        return yield* getOrRefreshFeatureFlags(false, keys, waitMs);
      }
      const resolved = Option.flatten(fetched);
      if (Option.isSome(resolved)) {
        return withOverrides(resolved.value, keys);
      }

      return withOverrides(
        Option.match(cached, {
          onNone: emptyFlags,
          onSome: (hit) => asStale(hit.value, hit.isExpired),
        }),
        keys,
      );
    });

  /** Cache-first read with stale-while-revalidate semantics. */
  const getFeatureFlags = (keys?: ReadonlyArray<string>) => getOrRefreshFeatureFlags(false, keys);

  /**
   * Forces a refresh, still falling back to the cached value when the network
   * or the server is unavailable.
   */
  const refreshFeatureFlags = (keys?: ReadonlyArray<string>) =>
    getOrRefreshFeatureFlags(true, keys);

  /**
   * Evaluates the flags this page reads once the circuit admits a request
   * again. A page that started while another page's circuit was open would
   * otherwise keep its defaults until something else asked, and nothing may:
   * `useFeatureFlags` waits for `feature-flags-updated`. One such refresh
   * waits at a time, in the service scope; after a probe already in flight,
   * it waits at least a second.
   */
  const refreshWhenCircuitReopens = (): Effect.Effect<void> =>
    Effect.gen(function* refreshWhenCircuitReopens() {
      const reopensAt = breaker.reopensAt(apiBreakerKey);
      if (isRefreshWaitingForCircuit || Option.isNone(reopensAt)) return;
      isRefreshWaitingForCircuit = true;
      const now = yield* Clock.currentTimeMillis;
      yield* Effect.forkIn(
        Effect.sleep(Math.max(reopensAt.value - now, 1_000)).pipe(
          Effect.andThen(
            Effect.sync(() => {
              isRefreshWaitingForCircuit = false;
            }),
          ),
          Effect.andThen(refreshTrackedKeySets()),
        ),
        serviceScope,
      );
    });

  const refreshTrackedKeySets = (): Effect.Effect<void> =>
    Effect.gen(function* refreshTrackedKeySets() {
      if (trackedKeySets.size === 0) return;

      const requests = yield* mapSequential(trackedKeySets, (serializedKeys) =>
        Effect.forkChild(refreshFeatureFlags(deserializeKeys(serializedKeys)), {
          startImmediately: true,
        }),
      );
      yield* mapSequential(requests, (fiber) => Fiber.join(fiber));
    });

  /** Points the synchronous reads at what is stored for the current person and context. */
  const reloadLatestFlags = () =>
    Effect.gen(function* reloadLatestFlags() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) return;
      const stored = yield* mapSequential(new Set([ALL_KEYS, ...trackedKeySets]), (serialized) =>
        readStored(distinctId.value, deserializeKeys(serialized)),
      );
      latestFlags.clear();
      Arr.forEach(stored, (hit) => {
        if (Option.isSome(hit)) rememberFlags(hit.value.value.flags);
      });
    });

  /**
   * Replaces the context flags are evaluated with. What was evaluated under
   * another one stops answering at once and is dropped from the browser.
   */
  const applyContext = (given: FeatureFlagContext) =>
    Effect.gen(function* applyContext() {
      const next = toActiveContext(given);
      if (Option.getOrUndefined(next.id) === Option.getOrUndefined(context.id)) return;
      context = next;
      yield* reloadLatestFlags();
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) return;
      const isOutdated = (key: string) =>
        key.startsWith(contextPrefix(distinctId.value)) &&
        !Option.exists(next.id, (id) => key.startsWith(`${contextPrefix(distinctId.value)}${id}:`));
      Arr.forEach(Arr.filter([...memoryCache.keys()], isOutdated), (key) =>
        memoryCache.delete(key),
      );
      yield* mapSequential(
        Arr.filter(yield* cacheManager.getCacheKeys(), isOutdated),
        cacheManager.delete,
      );
    });

  /**
   * Evaluates every flag, and the key sets this page reads, with the context in
   * effect, unless that was done lately. Waits at most `featureFlags.maxWaitMs`.
   */
  const evaluateForContext = () =>
    Effect.gen(function* evaluateForContext() {
      trackedKeySets.add(ALL_KEYS);
      const reads = yield* mapSequential([...trackedKeySets], (serialized) =>
        Effect.forkChild(
          getOrRefreshFeatureFlags(
            false,
            deserializeKeys(serialized),
            config.featureFlags.maxWaitMs,
          ),
          { startImmediately: true },
        ),
      );
      yield* mapSequential(reads, (fiber) => Fiber.join(fiber));
    });

  /** Announces what the key sets this page reads are now, after an override changed. */
  const announceOverrides = () =>
    Effect.gen(function* announceOverrides() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) return;
      yield* mapSequential(new Set([ALL_KEYS, ...trackedKeySets]), (serialized) =>
        Effect.gen(function* announceKeySet() {
          const keys = deserializeKeys(serialized);
          const stored = yield* readStored(distinctId.value, keys);
          const result = Option.match(stored, {
            onNone: emptyFlags,
            onSome: ({ isExpired, isStale, value }) => ({ flags: value.flags, isExpired, isStale }),
          });
          eventBus.emit("feature-flags-updated", {
            distinctId: distinctId.value,
            keys,
            result: withOverrides(result, keys),
          });
        }),
      );
    });

  /**
   * Drops cached flags. Passing a distinct id clears only that identity's
   * entries: a sign-out, a reset, or a switch to another user must not hand
   * one person's flags to the next, nor what the app said of them in
   * `setFlagContext()`. A visitor who signs in keeps theirs, see
   * {@link carryOverFlags}.
   */
  const clearCachedFlags = (distinctId?: string) =>
    Effect.gen(function* clearCachedFlags() {
      latestFlags.clear();
      reportedExposures.clear();
      context = NO_CONTEXT;
      Arr.forEach(Array.from(memoryCache.keys()), (key) => {
        if (distinctId === undefined || key.startsWith(`feature-flags:${distinctId}:`)) {
          memoryCache.delete(key);
        }
      });
      yield* cacheManager.clearPrefix(
        distinctId ? `feature-flags:${distinctId}:` : "feature-flags:",
      );
    });

  /**
   * Hands the flags evaluated for an anonymous visitor to the user the visitor
   * signed in as, who is the same person. They answer, as stale values the
   * next read refreshes, until the user's evaluation arrives, rather than
   * every flag falling back to its default for as long as Voidhash takes to
   * answer, which during an outage is until it is back. The visitor's entries
   * are removed, and a flag context stays in effect. Flags of one user are never handed to another person:
   * `clearCachedFlags` handles those switches.
   */
  const carryOverFlags = (visitorDistinctId: string, userDistinctId: string) =>
    Effect.gen(function* carryOverFlags() {
      const visitorPrefix = `feature-flags:${visitorDistinctId}:`;
      const userKeyOf = (key: string) =>
        `feature-flags:${userDistinctId}:${key.slice(visitorPrefix.length)}`;

      Arr.forEach(Array.from(memoryCache.entries()), ([key, entry]) => {
        if (!key.startsWith(visitorPrefix)) return;
        // Evaluated "long ago", so the next read refreshes it.
        if (!memoryCache.has(userKeyOf(key))) memoryCache.set(userKeyOf(key), { ...entry, at: 0 });
        memoryCache.delete(key);
      });
      if (!config.featureFlags.persist) return;

      const visitorKeys = Arr.filter(yield* cacheManager.getCacheKeys(), (key) =>
        key.startsWith(visitorPrefix),
      );
      yield* mapSequential(visitorKeys, (key) =>
        Effect.gen(function* carryOverEntry() {
          const visitorEntry = yield* cacheManager.get<FeatureFlagsResult>(key);
          const userEntry = yield* cacheManager.get<FeatureFlagsResult>(userKeyOf(key));
          if (Option.isSome(visitorEntry) && Option.isNone(userEntry)) {
            yield* cacheManager.set(userKeyOf(key), visitorEntry.value.value, { isStale: true });
          }
        }),
      );
      yield* cacheManager.clearPrefix(visitorPrefix);
    });

  return {
    announceOverrides,
    applyContext,
    carryOverFlags,
    clearCachedFlags,
    evaluateForContext,
    getFeatureFlags,
    getVariant,
    isEnabled,
    refreshFeatureFlags,
    refreshTrackedKeySets,
    takeExposure,
  };
});

export class FeatureFlagService extends Context.Service<
  FeatureFlagService,
  Effect.Success<ReturnType<typeof makeFeatureFlagService>>
>()("web-voidhash/FeatureFlagService") {}
