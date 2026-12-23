import type { VoidhashWebClient } from "./client";

/**
 * The client methods an app may call before `initialize()`. In a browser they
 * wait for it and then run in the order they were called; on a server, where
 * the client cannot start, they reject. `setAnalyticsConsent()`,
 * `setAdAttributionConsent()` and those two choices in `setConsent()` apply at once,
 * also before `initialize()`. The script-tag loader queues the same calls
 * before the SDK file arrives.
 */
export const METHODS_BEFORE_INITIALIZE = [
  "capture",
  "captureError",
  "group",
  "identify",
  "page",
  "reset",
  "resetGroups",
  "setAdDataSharing",
  "setAdPersonalization",
  "setConsent",
  "setEventProperties",
  "unsetEventProperty",
  "clearEventProperties",
  "setFlagContext",
  "setGroups",
  "setPersonAttributes",
  "signOut",
  "track",
  "updatePerson",
] as const satisfies ReadonlyArray<keyof VoidhashWebClient>;

export type MethodBeforeInitialize = (typeof METHODS_BEFORE_INITIALIZE)[number];
