/**
 * Whether the end user agreed to usage analytics. `denied` and `pending` act
 * the same: nothing analytics-related is captured, stored or sent. Purchases,
 * restores, entitlements, identity, flags and paywalls are unaffected.
 */
export type AnalyticsConsent = "granted" | "denied" | "pending";

/** Whether `value` is one of the {@link AnalyticsConsent} values. */
export const isAnalyticsConsent = (value: unknown): value is AnalyticsConsent =>
  value === "granted" || value === "denied" || value === "pending";

/**
 * Whether the end user agreed to Voidhash reading which ad brought this
 * install. `denied` and `pending` act the same: neither Apple Ads, Google Play
 * nor Meta's apps are asked, and nothing read before is sent.
 */
export type AdAttributionConsent = "granted" | "denied" | "pending";

/** Whether `value` is one of the {@link AdAttributionConsent} values. */
export const isAdAttributionConsent = (value: unknown): value is AdAttributionConsent =>
  value === "granted" || value === "denied" || value === "pending";

/** What happens to analytics captured while consent is `"pending"`. */
export type AnalyticsWhilePending = "drop" | "buffer";
