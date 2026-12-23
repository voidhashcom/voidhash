/**
 * Stable, machine-matchable error codes surfaced on every {@link VoidhashError}
 * via `error.code`. Match on these when recovery differs; report the full error
 * for everything else.
 */
export const VOIDHASH_ERROR_CODES = [
  "FAILED_TO_INITIALIZE_VOIDHASH_CLIENT",
  "FAILED_TO_CAPTURE_STARTUP_EVENTS",
  "FAILED_TO_TRANSFER_ANALYTICS_EVENTS",
  "FAILED_TO_SETUP_LIFECYCLE_EVENTS",
  "FAILED_TO_END_VOIDHASH_CLIENT",
  "FAILED_TO_FETCH_SCHEMA",
  "FAILED_TO_GET_CURRENT_PERSON",
  "FAILED_TO_SET_PERSON_ATTRIBUTES",
  "FAILED_TO_SET_PERSON_ATTRIBUTES_SYNC",
  /** `setFlagContext()` failed, or this native build has none. */
  "FAILED_TO_SET_FLAG_CONTEXT",
  /** `overrideFeatureFlag()` failed, or this native build has none. */
  "FAILED_TO_OVERRIDE_FEATURE_FLAG",
  /** An `updatePerson()` call could not be queued on the device, or this native build has no `updatePerson()`. */
  "FAILED_TO_UPDATE_PERSON",
  /** 500 `updatePerson()` calls wait for Voidhash to be reached; this one was not queued. */
  "PERSON_QUEUE_FULL",
  "FAILED_TO_RESET_PERSON_CACHE",
  "FAILED_TO_GET_DISTINCT_ID",
  "FAILED_TO_IDENTIFY",
  "FAILED_TO_RESET",
  "FAILED_TO_SIGN_OUT",
  "FAILED_TO_SET_GROUP",
  "FAILED_TO_RESET_GROUPS",
  "FAILED_TO_GET_FEATURE_FLAGS",
  "FAILED_TO_GET_FLOW_FOR_LOCATION",
  "FLOW_DISABLED",
  "FLOW_NOT_ASSIGNED",
  "FLOW_UNAVAILABLE",
  "FLOW_RENDERER_MISSING",
  "FLOW_UNSUPPORTED_PACKAGE",
  /**
   * The flow sells a product the store returned no price for, or the
   * store's products could not be read; nothing was shown.
   */
  "FLOW_PRODUCTS_UNAVAILABLE",
  "FLOW_PRESENTATION_FAILED",
  "AUTHENTICATION_FAILED",
  "FAILED_TO_GET_PRODUCTS",
  /**
   * A purchase failed. `error.reason` says why when the store did:
   * `paymentDeclined` or `ineligibleForOffer`.
   */
  "FAILED_TO_PURCHASE",
  /** Another purchase was still running; nothing was bought. */
  "PURCHASE_IN_PROGRESS",
  /** A purchase named an offer that cannot be bought now; nothing was bought. */
  "OFFER_UNAVAILABLE",
  /** The Google Play account does not own the subscription a purchase was to replace; nothing was bought. */
  "REPLACED_SUBSCRIPTION_NOT_OWNED",
  /** Google Play refused to replace a subscription, before its sheet opened; nothing was bought. */
  "SUBSCRIPTION_REPLACEMENT_REFUSED",
  "FAILED_TO_RESTORE_PURCHASES",
  "FAILED_TO_SYNC_PURCHASES",
  "FAILED_TO_REPORT_TRANSACTION",
  "FAILED_TO_FLUSH_ANALYTICS",
  "FAILED_TO_GET_ATTRIBUTION",
  "FAILED_TO_HANDLE_DEEP_LINK",
  /**
   * There is no link. `error.reason` says why when there is something to do about it:
   * `offline`, `rateLimited`, `noDestination` or `archived`.
   */
  "FAILED_TO_CREATE_LINK",
  /**
   * What the person shares can't be read. `error.reason` says why when there is something to do
   * about it: `offline`, `rateLimited`, `programNotFound`, `noDestination` or `archived`.
   */
  "FAILED_TO_GET_REFERRAL",
  /** The code was not entered: `error.reason` is `offline` or `rateLimited`, or not known. */
  "FAILED_TO_APPLY_REFERRAL_CODE",
  /** Voidhash could not say what became of a redemption link. `error.reason` may be `offline`. */
  "FAILED_TO_REDEEM_LINK",
  "FAILED_TO_GET_TRACKING_AUTHORIZATION_STATUS",
  "FAILED_TO_REQUEST_TRACKING_AUTHORIZATION",
  "TRACKING_USAGE_DESCRIPTION_MISSING",
  "FAILED_TO_REGISTER_PUSH_TOKEN",
  "FAILED_TO_UNREGISTER_PUSH_TOKEN",
  "FAILED_TO_GET_TOPICS",
  "FAILED_TO_SET_TOPIC",
  "FAILED_TO_GET_INBOX",
  "FAILED_TO_CHANGE_INBOX",
  "FAILED_TO_GET_PUSH_PERMISSION",
  "FAILED_TO_REQUEST_PUSH_PERMISSION",
  "FAILED_TO_SET_PUSH_ENABLED",
  "FAILED_TO_GET_PUSH_ENABLED",
  "FAILED_TO_SET_BADGE_COUNT",
  "FAILED_TO_TRACK_AD_REVENUE",
  "FAILED_TO_SET_EVENT_PROPERTIES",
  "FAILED_TO_UPDATE_CONVERSION_VALUE",
  /**
   * `setConsent()` could not record some of the choices, which its message and
   * `ConsentNotStoredError.choices` name; the others were recorded.
   */
  "CONSENT_NOT_STORED",
  "FAILED_TO_SET_CONSENT",
  /** An analytics consent applies to this process but could not be stored on the device. */
  "FAILED_TO_SET_AD_ATTRIBUTION_CONSENT",
  "FAILED_TO_SET_ANALYTICS_CONSENT",
  "FAILED_TO_PRESENT_CODE_REDEMPTION",
  "FAILED_TO_SHOW_MANAGE_SUBSCRIPTIONS",
  "FAILED_TO_GET_STOREFRONT",
  "FAILED_TO_CHECK_CAN_MAKE_PAYMENTS",
  "FAILED_TO_BEGIN_REFUND_REQUEST",
  "FAILED_TO_GET_SUBSCRIPTION_STATUS",
  "FAILED_TO_GET_CURRENT_ENTITLEMENTS",
  "FAILED_TO_GET_APP_TRANSACTION",
  "FAILED_TO_SHOW_IN_APP_MESSAGES",
  "FAILED_TO_QUERY_PURCHASES",
  "FAILED_TO_CHECK_FEATURE_SUPPORT",
  "INVALID_ARGUMENT",
  "VOIDHASH_CLIENT_NOT_INITIALIZED",
  "READ_ONLY_PURCHASE_NOT_ALLOWED",
  "SCHEME_NOT_SET",
  "UNSUPPORTED_PLATFORM",
  "UNKNOWN",
] as const;

export type VoidhashErrorCode = (typeof VOIDHASH_ERROR_CODES)[number];

/**
 * Why a call failed. Why a purchase did, when the store said:
 *
 * - `paymentDeclined`: Google Play only. The payment method was declined,
 *   such as for insufficient funds; StoreKit reports no declined payment.
 * - `ineligibleForOffer`: the store account cannot get the offer, such as a
 *   free trial it already used on Google Play, or a promotional or win-back
 *   offer the App Store refuses it. Nothing was bought; the products reload
 *   without it, and buying again charges the regular price.
 *
 * Why `createLink()` made no link, or `redeem()` has no answer:
 *
 * - `offline`: Voidhash could not be reached. Try again when the device is
 *   back online.
 *
 * Only of `createLink()`:
 *
 * - `rateLimited`: too many new links at once. Try again later.
 * - `noDestination`: the app has no store connected and no web address for
 *   links created in the app, so the link would lead nowhere.
 * - `archived`: your team archived the link this person has for the same
 *   content.
 *
 * Why `getReferral()` or `applyReferralCode()` failed: one of the reasons of
 * `createLink()`, for the person's invite link, or
 *
 * - `programNotFound`: the app has no referral program with this key, or it
 *   is off.
 */
export type VoidhashErrorReason =
  | "paymentDeclined"
  | "ineligibleForOffer"
  | "offline"
  | "rateLimited"
  | "noDestination"
  | "archived"
  | "programNotFound";

export class VoidhashError extends Error {
  readonly code: VoidhashErrorCode;
  /** Why it failed, when that is known; see {@link VoidhashErrorReason}. */
  readonly reason?: VoidhashErrorReason;

  constructor(
    code: VoidhashErrorCode,
    message?: string,
    options?: { cause?: unknown; reason?: VoidhashErrorReason },
  ) {
    super(message ?? code, options);
    this.name = "VoidhashError";
    this.code = code;
    if (options?.reason !== undefined) this.reason = options.reason;
  }
}

/**
 * `setConsent()` could not record the choices named in `choices`: ad data
 * sharing or ad personalization was granted without analytics consent. Every
 * other choice was recorded.
 */
export class ConsentNotStoredError extends VoidhashError {
  readonly choices: ReadonlyArray<string>;

  constructor(choices: ReadonlyArray<string>) {
    super("CONSENT_NOT_STORED", `CONSENT_NOT_STORED: not recorded: ${choices.join(", ")}`);
    this.name = "ConsentNotStoredError";
    this.choices = choices;
  }
}

export class FailedToInitializeNativeAdapterError extends VoidhashError {
  constructor(message?: string, options?: { cause?: unknown }) {
    super("FAILED_TO_INITIALIZE_VOIDHASH_CLIENT", message, options);
    this.name = "FailedToInitializeNativeAdapterError";
  }
}

export class FailedToEndNativeAdapterError extends VoidhashError {
  constructor(message?: string, options?: { cause?: unknown }) {
    super("FAILED_TO_END_VOIDHASH_CLIENT", message, options);
    this.name = "FailedToEndNativeAdapterError";
  }
}

export class FailedToFetchSchemaError extends VoidhashError {
  constructor(message?: string, options?: { cause?: unknown }) {
    super("FAILED_TO_FETCH_SCHEMA", message, options);
    this.name = "FailedToFetchSchemaError";
  }
}

/**
 * No flow configuration has ever been cached for a location and the
 * server cannot be reached. Distinct from a failure: there is simply nothing
 * to show yet, so callers hide the flow and try again later.
 */
export class FlowUnavailableError extends VoidhashError {
  constructor(message?: string, options?: { cause?: unknown }) {
    super("FLOW_UNAVAILABLE", message, options);
    this.name = "FlowUnavailableError";
  }
}

/**
 * The publishable key was rejected by the server. Surfaced once, on the first
 * read that had no cached value to answer with — every other operation keeps
 * its data queued and reports through the diagnostics hook instead.
 */
export class AuthenticationFailedError extends VoidhashError {
  constructor(message?: string, options?: { cause?: unknown }) {
    super("AUTHENTICATION_FAILED", message, options);
    this.name = "AuthenticationFailedError";
  }
}

/**
 * A method or option received a value it can never work with, such as a blank
 * distinct id or an API origin without an `http(s)://` scheme. A programmer
 * error: fix the call site rather than retrying.
 */
export class InvalidArgumentError extends VoidhashError {
  constructor(message: string) {
    super("INVALID_ARGUMENT", message);
    this.name = "InvalidArgumentError";
  }
}

export class NotInitializedError extends VoidhashError {
  constructor() {
    super(
      "VOIDHASH_CLIENT_NOT_INITIALIZED",
      "Voidhash Client was not initialized. Call init() before calling this method.",
    );
    this.name = "NotInitializedError";
  }
}

export class SchemeNotSetError extends VoidhashError {
  constructor() {
    super(
      "SCHEME_NOT_SET",
      "Scheme is not set. Pass `scheme` to createVoidhashClient or register a URL scheme in the app config.",
    );
    this.name = "SchemeNotSetError";
  }
}

export class UnsupportedPlatformError extends VoidhashError {
  constructor(platform: string, detail?: string) {
    super(
      "UNSUPPORTED_PLATFORM",
      `UNSUPPORTED_PLATFORM: ${detail ?? `unsupported platform ${platform}`}`,
    );
    this.name = "UnsupportedPlatformError";
  }
}

/** A purchase was started while another one still ran; nothing was bought. */
export class PurchaseInProgressError extends VoidhashError {
  constructor() {
    super(
      "PURCHASE_IN_PROGRESS",
      "PURCHASE_IN_PROGRESS: another purchase is still running; wait for it to finish",
    );
    this.name = "PurchaseInProgressError";
  }
}

export class ReadOnlyModePurchaseNotAllowedError extends VoidhashError {
  constructor() {
    super(
      "READ_ONLY_PURCHASE_NOT_ALLOWED",
      "Read-only mode is enabled. Purchasing is disabled for observer-only operation.",
    );
    this.name = "ReadOnlyModePurchaseNotAllowedError";
  }
}

export class UnknownVoidhashError extends VoidhashError {
  constructor(cause?: unknown) {
    super("UNKNOWN", "Unknown Voidhash error", { cause });
    this.name = "UnknownVoidhashError";
  }
}
