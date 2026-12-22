/**
 * Prefix of the anonymous ids the SDK creates, `vh_anon_<uuid>`: only letters,
 * digits, `_` and `-`, so the id fits any payment provider's field.
 */
export const ANONYMOUS_DISTINCT_ID_PREFIX = "vh_anon_";

/** Prefix of the anonymous ids earlier SDK builds created, which a stored id may still carry. */
export const LEGACY_ANONYMOUS_DISTINCT_ID_PREFIX = "vh:anon:";

/**
 * Whether a distinct id is one the SDK made for an anonymous visitor: `vh_anon_<uuid>`, or the
 * `vh:anon:` form a browser may still hold from an earlier SDK build. `identify()` refuses both
 * as a user id.
 */
export const isAnonymousDistinctId = (distinctId: string) =>
  distinctId.startsWith(ANONYMOUS_DISTINCT_ID_PREFIX) ||
  distinctId.startsWith(LEGACY_ANONYMOUS_DISTINCT_ID_PREFIX);
