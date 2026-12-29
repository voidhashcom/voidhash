/**
 * The script-tag build: the SDK as the `Voidhash` global, for pages without a
 * bundler.
 *
 * A `<script>` tag that carries `data-publishable-key`, or loads after a
 * loader snippet that set `window.voidhash.options`, also creates a client
 * from those options and its `data-*` attributes, starts it, and makes it
 * `window.voidhash`. Calls the loader snippet queued on `window.voidhash`
 * before the file arrived, such as `capture`, `identify` and `on`, are then
 * made on the client, in order.
 */
import * as P from "effect/Predicate";
import * as Result from "effect/Result";

import { createVoidhashClient, type VoidhashClientOptions } from "./client";
import { METHODS_BEFORE_INITIALIZE } from "./methods-before-initialize";
import { VoidhashConfigurationError, VoidhashError } from "./errors";
import { isAnalyticsConsent } from "./core/analytics/analytics-consent";

export * from "./index";

/**
 * The methods the loader snippet queues, such as `capture` and `identify`: the
 * ones a client takes before it started, and `on`. The others need a started
 * client.
 */
const QUEUEABLE_METHODS: ReadonlySet<string> = new Set([
  ...METHODS_BEFORE_INITIALIZE,
  "on",
  "setAnalyticsConsent",
  "setAdAttributionConsent",
]);

/**
 * Reports a failure of a call nobody can await, as the browser reports an
 * uncaught error, without stopping the calls after it.
 */
const report = (error: unknown) => {
  if (P.isFunction(globalThis.reportError)) {
    globalThis.reportError(error);
    return;
  }
  setTimeout(() => {
    throw error;
  }, 0);
};

/**
 * The client options the loader snippet left as `window.voidhash.options`,
 * for options a `data-*` attribute cannot carry, such as functions. Only the
 * shape is checked here; `createVoidhashClient` checks every option.
 */
const isSnippetOptions = (value: unknown): value is Partial<VoidhashClientOptions> =>
  P.isObject(value) && !Array.isArray(value) && !P.isFunction(value);

const startFromScriptTag = (script: HTMLScriptElement) => {
  const { dataset } = script;
  const queued: unknown = Reflect.get(globalThis, "voidhash");
  // Another copy of the script already started a client.
  if (queued !== undefined && !(P.hasProperty(queued, "q") && Array.isArray(queued.q))) return;

  const options =
    P.hasProperty(queued, "options") && isSnippetOptions(queued.options) ? queued.options : {};
  const publishableKey = dataset.publishableKey ?? options.publishableKey;
  if (publishableKey === undefined) return;

  // A misspelled consent must not fall back to the granted default.
  const invalid = (attribute: string, values: string) =>
    report(
      new VoidhashConfigurationError(
        `data-${attribute} must be ${values}. Voidhash did not start.`,
      ),
    );
  const consent = dataset.analyticsConsent;
  const adConsent = dataset.adAttributionConsent;
  const choices = '"granted", "denied", or "pending"';
  if (consent !== undefined && !isAnalyticsConsent(consent))
    return invalid("analytics-consent", choices);
  if (adConsent !== undefined && !isAnalyticsConsent(adConsent))
    return invalid("ad-attribution-consent", choices);
  const consentSource = dataset.analyticsConsentSource;
  if (consentSource !== undefined && consentSource !== "sdk" && consentSource !== "app")
    return invalid("analytics-consent-source", '"sdk" or "app"');
  const adConsentSource = dataset.adAttributionConsentSource;
  if (adConsentSource !== undefined && adConsentSource !== "sdk" && adConsentSource !== "app")
    return invalid("ad-attribution-consent-source", '"sdk" or "app"');
  const whilePending = dataset.analyticsWhilePending;
  if (whilePending !== undefined && whilePending !== "drop" && whilePending !== "buffer")
    return invalid("analytics-while-pending", '"drop" or "buffer"');
  // Only present attributes override the snippet. An empty attribute enables the flag.
  const flags = (...keys: string[]) =>
    Object.fromEntries(
      keys
        .filter((key) => dataset[key] !== undefined)
        .map((key) => [key, dataset[key] !== "false"]),
    );
  // The tag's attributes win over the snippet's options. A wrong option is
  // reported, and the page goes on without Voidhash rather than with an
  // exception thrown from the script.
  const created = Result.try({
    catch: (error) => error,
    try: () =>
      createVoidhashClient({
        ...options,
        ...flags(
          "tcfConsent",
          "grantConsentOnIdentify",
          "storeBeforeConsent",
          "crossSubdomainIdentity",
        ),
        publishableKey,
        baseUrl: dataset.baseUrl ?? options.baseUrl,
        analyticsConsent: consent ?? options.analyticsConsent,
        adAttributionConsent: adConsent ?? options.adAttributionConsent,
        adAttributionConsentSource: adConsentSource ?? options.adAttributionConsentSource,
        analyticsConsentSource: consentSource ?? options.analyticsConsentSource,
        analyticsWhilePending: whilePending ?? options.analyticsWhilePending,
        analytics: {
          ...options.analytics,
          ...flags("capturePageViews", "capturePageLeaves", "captureOutboundClicks"),
        },
      }),
  });
  if (Result.isFailure(created)) {
    report(created.failure);
    return;
  }
  const client = created.success;
  Reflect.set(globalThis, "voidhash", client);
  client.initialize().catch(report);

  // Calls made while the client starts wait for it, so they keep their order.
  const calls: ReadonlyArray<unknown> =
    P.hasProperty(queued, "q") && Array.isArray(queued.q) ? queued.q : [];
  calls.forEach((call) => {
    const [name, args]: ReadonlyArray<unknown> = Array.isArray(call) ? call : [];
    const method: unknown =
      P.isString(name) && QUEUEABLE_METHODS.has(name) ? Reflect.get(client, name) : undefined;
    if (!P.isFunction(method)) {
      report(new VoidhashError(`window.voidhash cannot queue ${String(name)} before it loads.`));
      return;
    }
    // The snippet queues each call's `arguments`, which is iterable.
    const result: unknown = Reflect.apply(method, client, P.isIterable(args) ? [...args] : []);
    if (result instanceof Promise) result.catch(report);
  });
};

if (!P.isUndefined(globalThis.document) && document.currentScript instanceof HTMLScriptElement) {
  startFromScriptTag(document.currentScript);
}
