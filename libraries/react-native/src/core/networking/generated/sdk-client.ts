import type * as HttpClient from "effect/http/HttpClient";
import * as HttpClientError from "effect/http/HttpClientError";
import * as HttpClientRequest from "effect/http/HttpClientRequest";
import * as HttpClientResponse from "effect/http/HttpClientResponse";
import * as Data from "effect/Data";
import * as Effect from "effect/Effect";

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkGetMeasurementConfigParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkGetMeasurementConfigParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkGetMeasurementConfigParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkGetMeasurementConfigParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkGetMeasurementConfigParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkGetMeasurementConfigParamsXSdk =
  | "react-native"
  | "nitro-ui"
  | "web"
  | "ios"
  | "android";

export interface SdkGetMeasurementConfigParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkGetMeasurementConfigParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkGetMeasurementConfigParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkGetMeasurementConfigParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkGetMeasurementConfigParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkGetMeasurementConfigParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkGetMeasurementConfigParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

/**
 * Sources the SDK must skip, up to five. Empty by default.
 */
export type AttributionDisabledSources = ReadonlyArray<
  | "play_install_referrer"
  | "meta_install_referrer"
  | "apple_ads"
  | "custom_product_page"
  | "deferred_link"
>;

/**
 * Value for any window, low, medium or high.
 */
export type ConversionValueRuleCoarseValue = "low" | "medium" | "high";

/**
 * The conversion value to report when an event matches.
 */
export interface ConversionValueRule {
  /**
   * Event name, 1 to 255 characters.
   */
  readonly event: string;
  /**
   * Value from 0 to 63 for Apple's first measurement window.
   */
  readonly fineValue: number;
  /**
   * Value for any window, low, medium or high.
   */
  readonly coarseValue: ConversionValueRuleCoarseValue;
  /**
   * Whether to end the measurement window early.
   */
  readonly lockWindow: boolean;
  /**
   * Minimum revenue in currency minor units, or null for any event amount.
   */
  readonly minRevenueMinor: number | null;
  /**
   * ISO 4217 currency of the minimum, null when no minimum is set.
   */
  readonly currency: string | null;
}

/**
 * Hosts on which the app can recognize its attribution links.
 */
export type AttributionLinkHosts = ReadonlyArray<string>;

/**
 * Credit for links that bring back people who already have the app.
 */
export interface ReengagementSettings {
  /**
   * Days for which trials and purchases are credited to a link that brought someone back to the app, 1 to 90. 30 by default.
   */
  readonly windowDays: number;
  /**
   * Do not count someone who used the app within this many days, 1 to 365, as brought back. Null, the default, counts everyone who already had the app.
   */
  readonly ignoreActiveWithinDays: number | null;
}

/**
 * The project's current SDK measurement settings.
 */
export interface SdkMeasurementConfig {
  readonly disabledSources: AttributionDisabledSources;
  /**
   * Apple conversion value settings.
   */
  readonly conversionValues: {
    /**
     * Whether iOS should update Apple's conversion values. Off by default.
     */
    readonly isEnabled: boolean;
    /**
     * Up to 100 conversion rules. Only increases take effect.
     */
    readonly rules: ReadonlyArray<ConversionValueRule>;
  };
  readonly linkHosts: AttributionLinkHosts;
  readonly reengagement: ReengagementSettings;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkValidationErrorJsonEncodingTag = "Api/SdkValidationError";

export interface ApiSdkValidationErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkValidationErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkIdentityTokenRequiredErrorJsonEncodingTag = "Api/SdkIdentityTokenRequiredError";

export interface ApiSdkIdentityTokenRequiredErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkIdentityTokenRequiredErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkGetMeasurementConfig400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiAuthenticationErrorJsonEncodingTag = "Api/AuthenticationError";

export interface ApiAuthenticationErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiAuthenticationErrorJsonEncodingTag;
  /**
   * Why the credential was refused: a code such as `invalid_api_key`, `expired_api_key` or `credential_not_accepted`, or the same text as `message`.
   */
  readonly cause: string;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiNotAuthenticatedErrorJsonEncodingTag = "Api/NotAuthenticatedError";

export interface ApiNotAuthenticatedErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiNotAuthenticatedErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkIdentityTokenInvalidErrorJsonEncodingTag = "Api/SdkIdentityTokenInvalidError";

/**
 * Why the identity token was refused. `expired` calls for a new token; `wrong_person` means it was signed for another distinct id; the others are mistakes in how the backend signs.
 */
export type ApiSdkIdentityTokenInvalidErrorJsonEncodingReason =
  | "malformed"
  | "unsupported_algorithm"
  | "unknown_key"
  | "invalid_signature"
  | "wrong_project"
  | "wrong_person"
  | "lifetime_too_long"
  | "not_yet_valid"
  | "expired";

export interface ApiSdkIdentityTokenInvalidErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkIdentityTokenInvalidErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
  /**
   * Why the identity token was refused. `expired` calls for a new token; `wrong_person` means it was signed for another distinct id; the others are mistakes in how the backend signs.
   */
  readonly reason: ApiSdkIdentityTokenInvalidErrorJsonEncodingReason;
}

export type SdkGetMeasurementConfig401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkRateLimitedErrorJsonEncodingTag = "Api/SdkRateLimitedError";

export interface ApiSdkRateLimitedErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkRateLimitedErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkServiceErrorJsonEncodingTag = "Api/SdkServiceError";

export interface ApiSdkServiceErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkServiceErrorJsonEncodingTag;
  /**
   * A short reason, usually `Internal server error`; the details are logged on our side. Retry with backoff.
   */
  readonly cause: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiAuthServiceErrorJsonEncodingTag = "Api/AuthServiceError";

export interface ApiAuthServiceErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiAuthServiceErrorJsonEncodingTag;
  /**
   * Why the credential could not be checked.
   */
  readonly cause: string;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkGetMeasurementConfig500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkGetAttributionParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkGetAttributionParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkGetAttributionParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkGetAttributionParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkGetAttributionParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkGetAttributionParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkGetAttributionParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkGetAttributionParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkGetAttributionParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkGetAttributionParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkGetAttributionParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkGetAttributionParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkGetAttributionParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
  /**
   * The UUID of this installation.
   */
  readonly installId: string;
}

/**
 * The installation's attribution status.
 */
export type SdkInstallAttributionStatus = "pending" | "attributed" | "organic" | "unavailable";

export type SdkInstallAttributionKindEnum = "click" | "view";

export interface SdkInstallAttribution {
  /**
   * The installation's attribution status.
   */
  readonly status: SdkInstallAttributionStatus;
  /**
   * The credited source, or null.
   */
  readonly source: string | null;
  /**
   * The credited ad network, or null.
   */
  readonly adNetwork: string | null;
  /**
   * The campaign's platform id, or null.
   */
  readonly campaignId: string | null;
  /**
   * The ad set's platform id, or null.
   */
  readonly adsetId: string | null;
  /**
   * The ad's platform id, or null.
   */
  readonly adId: string | null;
  /**
   * The synced campaign name, or null.
   */
  readonly campaignName: string | null;
  /**
   * The synced ad set name, or null.
   */
  readonly adsetName: string | null;
  /**
   * The synced ad name, or null.
   */
  readonly adName: string | null;
  /**
   * The credited touch kind, or null.
   */
  readonly kind: SdkInstallAttributionKindEnum | null;
  /**
   * The credited touch in ISO 8601 format, or null.
   */
  readonly touchedAt: string | null;
  /**
   * Whether the store reports a redownload, null while pending.
   */
  readonly isReinstall: boolean | null;
  /**
   * The destination in the app, or null.
   */
  readonly deepLinkPath: string | null;
  /**
   * The claimed link's public data, empty without a link.
   */
  readonly data: Record<string, unknown>;
}

export type SdkGetAttribution400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkGetAttribution401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkGetAttribution500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkGetPersonParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkGetPersonParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkGetPersonParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkGetPersonParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkGetPersonParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkGetPersonParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkGetPersonParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkGetPersonParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkGetPersonParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkGetPersonParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkGetPersonParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkGetPersonParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkGetPersonParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

/**
 * What granted the perk: a `subscription`, a one-time `purchase`, or a `manual` grant.
 */
export type SdkEntitlementGrantJsonEncodingSource = "subscription" | "purchase" | "manual";

/**
 * `active` while the person has access, `expired` once it ended.
 */
export type SdkEntitlementGrantJsonEncodingStatus = "active" | "expired";

export interface SdkEntitlementGrantJsonEncoding {
  /**
   * When the access ends, as an ISO 8601 timestamp; null when it does not expire.
   */
  readonly expiresAt: string | null;
  /**
   * The id of the perk granted.
   */
  readonly perkId: string;
  /**
   * The slug of the perk granted, which apps check access by; absent when the perk was deleted.
   */
  readonly perkSlug?: string | null | undefined;
  /**
   * What granted the perk: a `subscription`, a one-time `purchase`, or a `manual` grant.
   */
  readonly source: SdkEntitlementGrantJsonEncodingSource;
  /**
   * The id of the subscription or purchase that granted the perk; null for a manual grant.
   */
  readonly sourceId: string | null;
  /**
   * The id of the person who owns it: the calling person, a person merged into them, or one who shares it with them.
   */
  readonly sourcePersonId: string;
  /**
   * `active` while the person has access, `expired` once it ended.
   */
  readonly status: SdkEntitlementGrantJsonEncodingStatus;
}

/**
 * `one_time` for a one-time product, `consumable` for a consumable one, `subscription` for a subscription's purchase.
 */
export type SdkPurchaseHistoryEntryJsonEncodingType = "one_time" | "consumable" | "subscription";

export interface SdkPurchaseHistoryEntryJsonEncoding {
  /**
   * When the purchase was recorded, as an ISO 8601 timestamp.
   */
  readonly createdAt: string;
  /**
   * The id of the product bought; null when its store product is not linked to one.
   */
  readonly productId: string | null;
  /**
   * The slug of the product bought; null when its store product is not linked to one.
   */
  readonly productSlug: string | null;
  /**
   * The store's id for the transaction, such as an App Store transaction id.
   */
  readonly providerKey: string;
  /**
   * The purchase's id.
   */
  readonly purchaseId: string;
  /**
   * When the purchase was refunded, as an ISO 8601 timestamp; null when it was not.
   */
  readonly refundedAt: string | null;
  /**
   * When the store withdrew the purchase without a refund, as for Family Sharing, as an ISO 8601 timestamp; null when it did not.
   */
  readonly revokedAt: string | null;
  /**
   * The id of the person who owns it: the calling person, a person merged into them, or one who shares it with them.
   */
  readonly sourcePersonId: string;
  /**
   * `one_time` for a one-time product, `consumable` for a consumable one, `subscription` for a subscription's purchase.
   */
  readonly type: SdkPurchaseHistoryEntryJsonEncodingType;
}

/**
 * `persisted` when the response shows only this person; `temporary_pending_transfer` when an identify is still moving the anonymous person's purchases over, and both are shown together until it finishes.
 */
export type SdkPersonJsonEncodingSnapshotContextMode = "persisted" | "temporary_pending_transfer";

/**
 * Where the purchase was made: `production`, a store `sandbox`, or `test` for simulated purchases.
 */
export type SdkSubscriptionJsonEncodingEnvironment = "production" | "sandbox" | "test";

export type SdkSubscriptionPendingPriceJsonEncodingAmountMicrosEnum =
  | "Infinity"
  | "-Infinity"
  | "NaN";

export type SdkSubscriptionPendingPriceJsonEncodingConsentEnum = "pending" | "accepted";

export interface SdkSubscriptionPendingPriceJsonEncoding {
  readonly amountMicros: number | SdkSubscriptionPendingPriceJsonEncodingAmountMicrosEnum;
  /**
   * `pending` while the store waits for the customer to agree to the new price, `accepted` once they did or when the change needs no consent; null when the store did not say.
   */
  readonly consent: SdkSubscriptionPendingPriceJsonEncodingConsentEnum | null;
  /**
   * The ISO 4217 code of the new price's currency.
   */
  readonly currency: string;
  /**
   * When the new price is first charged, as an ISO 8601 timestamp; null when the store did not say, which means at the next renewal.
   */
  readonly effectiveAt: string | null;
}

/**
 * How the current period is priced: `trial` (free), `intro` (an offer's discounted price) or `regular`.
 */
export type SdkSubscriptionJsonEncodingPeriodType = "trial" | "intro" | "regular";

/**
 * Where the subscription stands: `active`, `trialing` in a free trial, `in_grace_period` while the store retries a failed payment and access continues, `in_billing_retry` while it retries without access, `on_hold` while Google Play holds it after a failed payment, `paused` while Google Play pauses it, `expired` once it ended, or `revoked` once the store withdrew access, as for a refund. Access comes from `entitlements`, never from this.
 */
export type SdkSubscriptionJsonEncodingStatus =
  | "active"
  | "trialing"
  | "in_grace_period"
  | "in_billing_retry"
  | "on_hold"
  | "paused"
  | "expired"
  | "revoked";

/**
 * Where the subscription was bought: `app_store`, `google_play`, `stripe`, or `other` for any other payment source.
 */
export type SdkSubscriptionJsonEncodingStore = "app_store" | "google_play" | "stripe" | "other";

export interface SdkSubscriptionJsonEncoding {
  /**
   * When the store first failed to charge a renewal, as an ISO 8601 timestamp; null without a billing issue.
   */
  readonly billingIssueDetectedAt: string | null;
  /**
   * When auto-renew was turned off or the subscription was canceled, as an ISO 8601 timestamp; null while it renews.
   */
  readonly canceledAt: string | null;
  /**
   * Where the purchase was made: `production`, a store `sandbox`, or `test` for simulated purchases.
   */
  readonly environment: SdkSubscriptionJsonEncodingEnvironment;
  /**
   * When the current period ends, as an ISO 8601 timestamp; null when the store reported none.
   */
  readonly expiresAt: string | null;
  /**
   * When the store's billing grace period ends, as an ISO 8601 timestamp; null outside one. Google Play does not report the end of a grace period, so for Google Play this is the latest it can end; Google ends it sooner by putting the subscription on hold, ending it, or recovering the payment.
   */
  readonly gracePeriodExpiresAt: string | null;
  /**
   * Whether the person has access through App Store Family Sharing rather than their own purchase.
   */
  readonly isFamilyShared: boolean;
  /**
   * The store's id of the offer the current period was bought with; null without one. Google Play keeps naming the offer a subscription was bought with after its offer phases end.
   */
  readonly offerId: string | null;
  /**
   * A new price the store charges from a coming renewal; null when none is pending.
   */
  readonly pendingPrice: SdkSubscriptionPendingPriceJsonEncoding | null;
  /**
   * How the current period is priced: `trial` (free), `intro` (an offer's discounted price) or `regular`.
   */
  readonly periodType: SdkSubscriptionJsonEncodingPeriodType;
  /**
   * The id of the subscription's product; null when its store product is not linked to one.
   */
  readonly productId: string | null;
  /**
   * The slug of the subscription's product; null when its store product is not linked to one.
   */
  readonly productSlug: string | null;
  /**
   * When the charge of the current period was refunded, as an ISO 8601 timestamp; null when it was not. A Google Play refund alone does not end access.
   */
  readonly refundedAt: string | null;
  /**
   * The slug of the product the subscription renews into, after a downgrade or crossgrade the store applies at renewal; null when it renews as it is.
   */
  readonly renewsToProductSlug: string | null;
  /**
   * When a paused subscription resumes on its own, as an ISO 8601 timestamp; null when it is not paused or the store did not say.
   */
  readonly resumesAt: string | null;
  /**
   * When the store withdrew access before the period ended, as an ISO 8601 timestamp; null when it did not.
   */
  readonly revokedAt: string | null;
  /**
   * When the current period started, as an ISO 8601 timestamp.
   */
  readonly startsAt: string;
  /**
   * Where the subscription stands: `active`, `trialing` in a free trial, `in_grace_period` while the store retries a failed payment and access continues, `in_billing_retry` while it retries without access, `on_hold` while Google Play holds it after a failed payment, `paused` while Google Play pauses it, `expired` once it ended, or `revoked` once the store withdrew access, as for a refund. Access comes from `entitlements`, never from this.
   */
  readonly status: SdkSubscriptionJsonEncodingStatus;
  /**
   * Where the subscription was bought: `app_store`, `google_play`, `stripe`, or `other` for any other payment source.
   */
  readonly store: SdkSubscriptionJsonEncodingStore;
  /**
   * The subscription's id.
   */
  readonly subscriptionId: string;
  /**
   * Whether the store renews the subscription at the end of the current period, into `renewsToProductSlug` when set.
   */
  readonly willRenew: boolean;
}

/**
 * Where the subscription stands: `active`, `trialing` in a free trial, `in_grace_period` while the store retries a failed payment and access continues, `in_billing_retry` while it retries without access, `on_hold` while Google Play holds it after a failed payment, `paused` while Google Play pauses it, `expired` once it ended, or `revoked` once the store withdrew access, as for a refund. Access comes from `entitlements`, never from this.
 */
export type SdkSubscriptionHistoryEntryJsonEncodingStatus =
  | "active"
  | "trialing"
  | "in_grace_period"
  | "in_billing_retry"
  | "on_hold"
  | "paused"
  | "expired"
  | "revoked";

/**
 * Where the subscription was bought: `app_store`, `google_play`, `stripe`, or `other` for any other payment source.
 */
export type SdkSubscriptionHistoryEntryJsonEncodingStore =
  | "app_store"
  | "google_play"
  | "stripe"
  | "other";

export interface SdkSubscriptionHistoryEntryJsonEncoding {
  /**
   * When the subscription was canceled, as an ISO 8601 timestamp; null when it was not.
   */
  readonly canceledAt: string | null;
  /**
   * When the subscription's period ends or ended, as an ISO 8601 timestamp; null when the store reported none.
   */
  readonly expiresAt: string | null;
  /**
   * Whether the subscription is in a free trial period.
   */
  readonly isTrial: boolean;
  /**
   * The id of the subscription's product; null when its store product is not linked to one.
   */
  readonly productId: string | null;
  /**
   * The slug of the subscription's product; null when its store product is not linked to one.
   */
  readonly productSlug: string | null;
  /**
   * When the charge of the current period was refunded, as an ISO 8601 timestamp; null when it was not. A Google Play refund alone does not end access.
   */
  readonly refundedAt: string | null;
  /**
   * The id of the person who owns it: the calling person, a person merged into them, or one who shares it with them.
   */
  readonly sourcePersonId: string;
  /**
   * When the subscription's current period started, as an ISO 8601 timestamp.
   */
  readonly startsAt: string;
  /**
   * Where the subscription stands: `active`, `trialing` in a free trial, `in_grace_period` while the store retries a failed payment and access continues, `in_billing_retry` while it retries without access, `on_hold` while Google Play holds it after a failed payment, `paused` while Google Play pauses it, `expired` once it ended, or `revoked` once the store withdrew access, as for a refund. Access comes from `entitlements`, never from this.
   */
  readonly status: SdkSubscriptionHistoryEntryJsonEncodingStatus;
  /**
   * Where the subscription was bought: `app_store`, `google_play`, `stripe`, or `other` for any other payment source.
   */
  readonly store: SdkSubscriptionHistoryEntryJsonEncodingStore;
  /**
   * The subscription's id.
   */
  readonly subscriptionId: string;
}

export interface SdkPersonJsonEncoding {
  /**
   * The credits the person has left, by currency code. Lists every active currency, with 0 when the person has none.
   */
  readonly balances: Record<string, unknown>;
  /**
   * The distinct id the person is known by.
   */
  readonly distinctId: string;
  /**
   * The person's email address; null when unknown.
   */
  readonly email: string | null;
  /**
   * The person's access to perks.
   */
  readonly entitlements: {
    /**
     * The perks the person has or had, one entry per perk.
     */
    readonly grants: ReadonlyArray<SdkEntitlementGrantJsonEncoding>;
  };
  /**
   * The person's name; null when unknown.
   */
  readonly name: string | null;
  /**
   * The person's id, `person_...`.
   */
  readonly personId: string;
  /**
   * The person's purchases.
   */
  readonly purchases: {
    /**
     * Every purchase the person owns or shares, one entry per store transaction.
     */
    readonly history: ReadonlyArray<SdkPurchaseHistoryEntryJsonEncoding>;
  };
  /**
   * Which persons this response is built from.
   */
  readonly snapshotContext: {
    /**
     * The ids of the persons whose access and history this response includes.
     */
    readonly includedPersonIds: ReadonlyArray<string>;
    /**
     * The id of the transfer still moving another person's purchases to this one; null when none is running.
     */
    readonly migrationJobId: string | null;
    /**
     * `persisted` when the response shows only this person; `temporary_pending_transfer` when an identify is still moving the anonymous person's purchases over, and both are shown together until it finishes.
     */
    readonly mode: SdkPersonJsonEncodingSnapshotContextMode;
  };
  /**
   * The person's subscriptions.
   */
  readonly subscriptions: {
    /**
     * Every subscription that has not ended (neither `expired` nor `revoked`), including those in a grace period, billing retry, on hold or paused, best first as for `current`. What a screen to manage subscriptions lists; access comes from `entitlements`, never from this list.
     */
    readonly all: ReadonlyArray<SdkSubscriptionJsonEncoding>;
    /**
     * The subscription that matters most right now, the first of `all`: `active`, then `trialing`, `in_grace_period`, `in_billing_retry`, `on_hold` and `paused`, the latest to expire first; null when none has not ended.
     */
    readonly current: SdkSubscriptionJsonEncoding | null;
    /**
     * Every subscription the person owns or shares, ended ones included.
     */
    readonly history: ReadonlyArray<SdkSubscriptionHistoryEntryJsonEncoding>;
  };
}

export type SdkGetPerson400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkGetPerson401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkPersonNotFoundErrorJsonEncodingTag = "Api/SdkPersonNotFoundError";

export interface ApiSdkPersonNotFoundErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkPersonNotFoundErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkGetPerson500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkIdentifyPersonParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkIdentifyPersonParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkIdentifyPersonParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkIdentifyPersonParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkIdentifyPersonParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkIdentifyPersonParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkIdentifyPersonParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkIdentifyPersonParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkIdentifyPersonParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkIdentifyPersonParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkIdentifyPersonParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkIdentifyPersonParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkIdentifyPersonParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

/**
 * A person's traits: names mapped to a string, number, boolean or null.
 */
export type PersonAttributeValues = Record<string, unknown>;

export interface SdkIdentifyBodyJsonEncoding {
  /**
   * The distinct id to identify the end user as, such as your own user id. It cannot start with the anonymous prefix `vh_anon_`.
   */
  readonly distinctId: string;
  /**
   * The person's email address.
   */
  readonly email?: string | null | undefined;
  /**
   * The person's name.
   */
  readonly name?: string | null | undefined;
  /**
   * Traits to set on the person; the newest write of each trait wins.
   */
  readonly traits?: PersonAttributeValues | null | undefined;
}

export type SdkIdentifyPerson400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkIdentifyPerson401 =
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkPersonAlreadyIdentifiedErrorJsonEncodingTag =
  "Api/SdkPersonAlreadyIdentifiedError";

export interface ApiSdkPersonAlreadyIdentifiedErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkPersonAlreadyIdentifiedErrorJsonEncodingTag;
  /**
   * The distinct id the request identified as, which already belongs to another identified person; the two are not merged.
   */
  readonly distinctId: string;
}

export type SdkIdentifyPerson500 = ApiAuthServiceErrorJsonEncoding | ApiSdkServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkSyncPersonAttributesParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkSyncPersonAttributesParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkSyncPersonAttributesParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkSyncPersonAttributesParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkSyncPersonAttributesParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkSyncPersonAttributesParamsXSdk =
  | "react-native"
  | "nitro-ui"
  | "web"
  | "ios"
  | "android";

export interface SdkSyncPersonAttributesParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkSyncPersonAttributesParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkSyncPersonAttributesParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkSyncPersonAttributesParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkSyncPersonAttributesParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkSyncPersonAttributesParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkSyncPersonAttributesParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

/**
 * Text values by the name of the list they belong to.
 */
export type PersonListValues = Record<string, unknown>;

/**
 * Changes to a person's attributes, applied together or not at all. Each attribute can be named once in the whole call, up to 100 of them. Names have 1 to 128 characters and cannot start with `$`.
 */
export interface PersonOperationsJsonEncoding {
  /**
   * Attributes to set, whatever they hold. `email` and `name` set the person's own. Text can have 1,024 characters.
   */
  readonly set?: PersonAttributeValues | null | undefined;
  /**
   * Attributes to set only while the person has no value for them.
   */
  readonly setOnce?: PersonAttributeValues | null | undefined;
  /**
   * Numbers to add to, with how much to add; a negative amount subtracts. An attribute the person does not have starts at 0. Refused when it holds anything but a number.
   */
  readonly increment?: Record<string, unknown> | null | undefined;
  /**
   * Lists to add text values to. A value the list holds already is not added again, and a list the person does not have is started. A list holds up to 200 values of 256 characters. Refused when the attribute holds anything but a list.
   */
  readonly addToList?: PersonListValues | null | undefined;
  /**
   * Lists to remove text values from. A value the list does not hold is skipped. Refused when the attribute holds anything but a list.
   */
  readonly removeFromList?: PersonListValues | null | undefined;
  /**
   * Names of attributes to remove.
   */
  readonly unset?: ReadonlyArray<string> | null | undefined;
}

export interface SdkSyncPersonAttributesBodyJsonEncoding {
  /**
   * The person's email address.
   */
  readonly email?: string | null | undefined;
  /**
   * The person's name.
   */
  readonly name?: string | null | undefined;
  /**
   * Traits to set; the newest write of each trait wins.
   */
  readonly traits?: PersonAttributeValues | null | undefined;
  /**
   * Traits to set only when the person has none of that name yet; the earliest write wins, and a `traits` write still wins over them.
   */
  readonly setOnce?: PersonAttributeValues | null | undefined;
  /**
   * A stable id the SDK gives this write, so a retried or echoed copy of it is applied only once.
   */
  readonly clientEventId?: string | null | undefined;
  /**
   * Changes that depend on what the person holds, such as adding to a number. Sent on their own, without `email`, `name`, `traits` or `setOnce`, and with an `operationId`.
   */
  readonly operations?: PersonOperationsJsonEncoding | null | undefined;
  readonly operationId?: string | null | undefined;
  readonly operationAgeMs?: number | null | undefined;
}

export type SdkSyncPersonAttributes400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkSyncPersonAttributes401 =
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding;

export type SdkSyncPersonAttributes500 =
  | ApiAuthServiceErrorJsonEncoding
  | ApiSdkServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkSyncTransactionParamsXDistinctIdEncoding = "percent";

export interface SdkSyncTransactionParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkSyncTransactionParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers. At most 255 characters.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded"?: string | undefined;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build"?: string | undefined;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode"?: string | undefined;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform"?: string | undefined;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor"?: string | undefined;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk"?: string | undefined;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version"?: string | undefined;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

/**
 * An App Store transaction.
 */
export type SdkSyncIosTransactionBodyPlatform = "ios";

export type SdkSyncIosTransactionBodyIntentEnum = "sync" | "restore" | "purchase";

/**
 * The paywall a purchase was made on. The server checks the showing and derives the rest; a context it cannot use is dropped and the purchase still records.
 */
export interface SdkPurchasePaywallContext {
  /**
   * The id of the showing `POST /sdk/resolve-paywall` returned, which credits the purchase to the paywall that sold it.
   */
  readonly showingId: string;
  /**
   * The slug of the location the paywall was shown at; informational.
   */
  readonly placement?: string | null | undefined;
  /**
   * The id of the paywall shown; informational.
   */
  readonly paywallId?: string | null | undefined;
  /**
   * The id of the paywall release shown; informational.
   */
  readonly paywallReleaseId?: string | null | undefined;
  /**
   * `bundled` when the purchase was made on a flow the app ships, shown because the location could not be resolved. Such a purchase is credited to the showing, paywall and release as any other, but to no A/B test variant, and assigns nobody to one. Leave it out for a flow the location answered; any other value is treated the same.
   */
  readonly source?: string | null | undefined;
}

/**
 * An App Store transaction for the server to verify with Apple and record.
 */
export interface SdkSyncIosTransactionBody {
  /**
   * An App Store transaction.
   */
  readonly platform: SdkSyncIosTransactionBodyPlatform;
  /**
   * StoreKit's transaction id, a decimal integer.
   */
  readonly transactionId: string;
  /**
   * Why the SDK reports the transaction: `purchase` for a purchase the end user just made, which goes to this user even when the store account's earlier purchase belongs to another user; `restore` for a restore the end user asked for, which may share or move a purchase another user owns as the project's paid access sharing setting allows; `sync` (the default) for anything else, which records it for the user who owns it. On the App Store, `purchase` and `restore` need `signedTransaction`; without it, or for a purchase the store did not make in the last 24 hours, the server treats the report as `sync`.
   */
  readonly intent?: SdkSyncIosTransactionBodyIntentEnum | null | undefined;
  /**
   * The transaction as StoreKit signed it on the device (`jwsRepresentation`). It proves the device's Apple Account holds the purchase, which a `purchase` or `restore` needs to move it from another user; a transaction id alone does not.
   */
  readonly signedTransaction?: string | null | undefined;
  /**
   * The paywall the purchase was made on, when the SDK started it from one.
   */
  readonly paywallContext?: SdkPurchasePaywallContext | null | undefined;
}

/**
 * A Google Play purchase.
 */
export type SdkSyncAndroidTransactionBodyPlatform = "android";

export type SdkSyncAndroidTransactionBodyIntentEnum = "sync" | "restore" | "purchase";

/**
 * A Google Play purchase for the server to verify with Google and record.
 */
export interface SdkSyncAndroidTransactionBody {
  /**
   * A Google Play purchase.
   */
  readonly platform: SdkSyncAndroidTransactionBodyPlatform;
  /**
   * Google Play's opaque purchase token, up to 1024 characters.
   */
  readonly purchaseToken: string;
  /**
   * Why the SDK reports the transaction: `purchase` for a purchase the end user just made, which goes to this user even when the store account's earlier purchase belongs to another user; `restore` for a restore the end user asked for, which may share or move a purchase another user owns as the project's paid access sharing setting allows; `sync` (the default) for anything else, which records it for the user who owns it. On the App Store, `purchase` and `restore` need `signedTransaction`; without it, or for a purchase the store did not make in the last 24 hours, the server treats the report as `sync`.
   */
  readonly intent?: SdkSyncAndroidTransactionBodyIntentEnum | null | undefined;
  /**
   * Whether the SDK started this purchase itself, so the server acknowledges it with Google Play once it is recorded. Leave out or `false` for a purchase the app's own billing integration made: the server never acknowledges those.
   */
  readonly isStartedBySdk?: boolean | null | undefined;
  /**
   * The paywall the purchase was made on, when the SDK started it from one.
   */
  readonly paywallContext?: SdkPurchasePaywallContext | null | undefined;
}

export type SdkSyncTransactionRequest = SdkSyncIosTransactionBody | SdkSyncAndroidTransactionBody;

export interface SdkSyncTransactionResponseJsonEncoding {
  /**
   * Always `true`: the transaction was verified and recorded.
   */
  readonly accepted: boolean;
  /**
   * Whether the store product is not linked to a product yet. The purchase is kept and grants its perks once the store product is linked.
   */
  readonly pendingProductLink?: boolean | undefined;
}

export type SdkSyncTransaction400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkSyncTransaction401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkTransactionRejectedErrorJsonEncodingTag = "Api/SdkTransactionRejectedError";

export interface ApiSdkTransactionRejectedErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkTransactionRejectedErrorJsonEncodingTag;
  /**
   * Why the store transaction was refused, for diagnostics. Sending it again cannot succeed.
   */
  readonly reason: string;
}

export type SdkSyncTransaction500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkSignPromotionalOfferParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkSignPromotionalOfferParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkSignPromotionalOfferParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkSignPromotionalOfferParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkSignPromotionalOfferParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkSignPromotionalOfferParamsXSdk =
  | "react-native"
  | "nitro-ui"
  | "web"
  | "ios"
  | "android";

export interface SdkSignPromotionalOfferParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkSignPromotionalOfferParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkSignPromotionalOfferParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkSignPromotionalOfferParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkSignPromotionalOfferParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkSignPromotionalOfferParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkSignPromotionalOfferParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkPromotionalOfferSignatureBodyJsonEncoding {
  /**
   * The App Store product identifier the offer belongs to.
   */
  readonly productId: string;
  /**
   * The promotional offer's identifier, as the product's App Store mapping names it.
   */
  readonly offerId: string;
  /**
   * The id of any App Store transaction of the customer, such as their `appTransactionID`, which binds `signatureJws` to them. Apple recommends it; without it the JWS names no customer. Leave it out rather than sending an empty string.
   */
  readonly transactionId?: string | undefined;
}

export type SdkPromotionalOfferSignatureJsonEncodingTimestampEnum =
  | "Infinity"
  | "-Infinity"
  | "NaN";

export interface SdkPromotionalOfferSignatureJsonEncoding {
  /**
   * The offer's identifier in App Store Connect.
   */
  readonly offerIdentifier: string;
  /**
   * The id of the In-App Purchase key that signed the offer.
   */
  readonly keyIdentifier: string;
  /**
   * A lowercase UUID, new for every signature.
   */
  readonly nonce: string;
  /**
   * The Base64 DER ECDSA signature.
   */
  readonly signature: string;
  /**
   * When the offer was signed, in milliseconds since the Unix epoch.
   */
  readonly timestamp: number | SdkPromotionalOfferSignatureJsonEncodingTimestampEnum;
  /**
   * The lowercase app account token the signature was made for; the purchase must set it.
   */
  readonly appAccountToken: string;
  /**
   * The offer signed as the compact JWS StoreKit's `Product.PurchaseOption.promotionalOffer(_:compactJWS:)` takes, preferred over the legacy fields. Absent when the server cannot sign one, such as when the In-App Purchase key's issuer id is missing.
   */
  readonly signatureJws?: string | undefined;
}

export type SdkSignPromotionalOffer400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkSignPromotionalOffer401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkPromotionalOfferUnavailableErrorJsonEncodingTag =
  "Api/SdkPromotionalOfferUnavailableError";

export interface ApiSdkPromotionalOfferUnavailableErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkPromotionalOfferUnavailableErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkSignPromotionalOffer500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkDevelopmentPurchaseParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkDevelopmentPurchaseParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkDevelopmentPurchaseParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkDevelopmentPurchaseParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkDevelopmentPurchaseParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkDevelopmentPurchaseParamsXSdk =
  | "react-native"
  | "nitro-ui"
  | "web"
  | "ios"
  | "android";

export interface SdkDevelopmentPurchaseParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkDevelopmentPurchaseParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkDevelopmentPurchaseParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkDevelopmentPurchaseParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkDevelopmentPurchaseParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkDevelopmentPurchaseParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkDevelopmentPurchaseParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export type SdkDevelopmentPurchaseBodyJsonEncodingPurchaseDateEnum =
  | "Infinity"
  | "-Infinity"
  | "NaN";

export type SdkDevelopmentPurchaseBodyJsonEncodingQuantityEnum = "Infinity" | "-Infinity" | "NaN";

export interface SdkDevelopmentPurchaseBodyJsonEncoding {
  /**
   * An id the SDK gives the simulated purchase; sending the same id again records it only once.
   */
  readonly devTransactionId: string;
  /**
   * The slug of the product bought.
   */
  readonly productSlug: string;
  /**
   * When the purchase was made, in milliseconds since the Unix epoch.
   */
  readonly purchaseDate: number | SdkDevelopmentPurchaseBodyJsonEncodingPurchaseDateEnum;
  /**
   * How many units were bought, a positive whole number; more than 1 only for consumable products. Defaults to 1.
   */
  readonly quantity?:
    | number
    | SdkDevelopmentPurchaseBodyJsonEncodingQuantityEnum
    | null
    | undefined;
}

export interface SdkDevelopmentPurchaseResponseJsonEncoding {
  /**
   * Always `true`: the simulated purchase was recorded.
   */
  readonly accepted: boolean;
  /**
   * A note about how the purchase was simulated, such as a subscription without a duration billed monthly; null when there is none.
   */
  readonly warning: string | null;
}

export type SdkDevelopmentPurchase400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkDevelopmentPurchase401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkDevelopmentPurchase500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkEvaluateFeatureFlagsParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkEvaluateFeatureFlagsParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkEvaluateFeatureFlagsParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkEvaluateFeatureFlagsParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkEvaluateFeatureFlagsParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkEvaluateFeatureFlagsParamsXSdk =
  | "react-native"
  | "nitro-ui"
  | "web"
  | "ios"
  | "android";

export interface SdkEvaluateFeatureFlagsParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkEvaluateFeatureFlagsParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkEvaluateFeatureFlagsParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkEvaluateFeatureFlagsParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkEvaluateFeatureFlagsParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkEvaluateFeatureFlagsParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkEvaluateFeatureFlagsParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export type FeatureFlagEvaluationTraits = Record<string, unknown>;

/**
 * The installation's attribution status.
 */
export type SdkAttributionInputStatus = "pending" | "attributed" | "organic" | "unavailable";

/**
 * The device's attribution for targeting until the person's stored traits are available.
 */
export interface SdkAttributionInput {
  /**
   * The installation's attribution status.
   */
  readonly status: SdkAttributionInputStatus;
  readonly source?: string | null | null | undefined;
  readonly adNetwork?: string | null | null | undefined;
  readonly campaignId?: string | null | null | undefined;
  readonly adsetId?: string | null | null | undefined;
  readonly adId?: string | null | null | undefined;
}

export interface EvaluateFeatureFlagsBodyJsonEncoding {
  /**
   * The keys of the flags to evaluate; absent or empty evaluates every flag of the project. Unknown keys are left out of the answer.
   */
  readonly flagKeys?: ReadonlyArray<string> | null | undefined;
  /**
   * What the app knows of the person that Voidhash may not have stored yet, such as an answer they just gave. It decides which rules of flags and which audiences of A/B tests match in this evaluation, and nothing else.
   */
  readonly context?:
    | {
        readonly traits?: FeatureFlagEvaluationTraits | null | undefined;
      }
    | null
    | undefined;
  /**
   * Whether the SDK reports reading a flag that an A/B test sets, by sending the flag's `exposure.token` as the `exposureToken` property of a `$feature_flag_read` event when the app reads that flag. When true, a test that counts people as they read its flags records nothing for this request and answers an `exposure` with each of them. When absent or false, and for every other test, the person is counted by this request.
   */
  readonly reportsExposure?: boolean | null | undefined;
  readonly attribution?: SdkAttributionInput | null | undefined;
}

export interface SdkFeatureFlagExposure {
  /**
   * Opaque; the same for as long as the same test gives the person the same variant. An app needs to report it once per person.
   */
  readonly id: string;
  /**
   * Opaque; send it unchanged as the `exposureToken` property of a `$feature_flag_read` event, dated when the app read the flag. Sending it again, later or offline is safe: the person is counted once, at their first read. It expires 30 days after the answer.
   */
  readonly token: string;
}

export interface SdkFeatureFlagResultJsonEncoding {
  /**
   * Whether the flag is on for the person.
   */
  readonly enabled: boolean;
  /**
   * The flag's key.
   */
  readonly key: string;
  /**
   * The key of the variant the person is assigned; null when the flag has no variant for them.
   */
  readonly variantKey: string | null;
  /**
   * Present when a running A/B test gave the person this value and counts them once the app reads it, and the request set `reportsExposure`. Fetching the flag has counted nobody.
   */
  readonly exposure?: SdkFeatureFlagExposure | null | undefined;
}

export interface SdkFeatureFlagsResponseJsonEncoding {
  /**
   * One entry per evaluated flag.
   */
  readonly flags: ReadonlyArray<SdkFeatureFlagResultJsonEncoding>;
}

export type SdkEvaluateFeatureFlags400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkEvaluateFeatureFlags401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkEvaluateFeatureFlags500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkStartFlowPreviewParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkStartFlowPreviewParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkStartFlowPreviewParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkStartFlowPreviewParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkStartFlowPreviewParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkStartFlowPreviewParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkStartFlowPreviewParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkStartFlowPreviewParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkStartFlowPreviewParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkStartFlowPreviewParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkStartFlowPreviewParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkStartFlowPreviewParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkStartFlowPreviewParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkStartFlowPreviewBody {
  /**
   * A short device model to show in Studio, such as iPhone.
   */
  readonly device: string;
}

export interface SdkFlowPreviewSession {
  /**
   * The six digits displayed on the device. Only a signed-in Studio user can pair it.
   */
  readonly code: string;
  /**
   * The device's private session token. Never display it or include it in a URL.
   */
  readonly token: string;
  /**
   * How long the code can be used to pair.
   */
  readonly expiresInSeconds: number;
}

export type SdkStartFlowPreview400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkStartFlowPreview401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiActionForbiddenErrorJsonEncodingTag = "Api/ActionForbiddenError";

export interface ApiActionForbiddenErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiActionForbiddenErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkStartFlowPreview500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkPollFlowPreviewParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkPollFlowPreviewParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkPollFlowPreviewParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkPollFlowPreviewParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkPollFlowPreviewParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkPollFlowPreviewParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkPollFlowPreviewParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkPollFlowPreviewParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkPollFlowPreviewParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkPollFlowPreviewParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkPollFlowPreviewParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkPollFlowPreviewParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkPollFlowPreviewParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkPollFlowPreviewBody {
  /**
   * The six digits displayed on the device. Only a signed-in Studio user can pair it.
   */
  readonly code: string;
  /**
   * The device's private session token. Never display it or include it in a URL.
   */
  readonly token: string;
  /**
   * The last delivery the device received, so a retry never restarts a running flow.
   */
  readonly lastDeliveryId?: string | null | undefined;
  /**
   * End this session and discard its queued build.
   */
  readonly end?: boolean | null | undefined;
}

/**
 * Whether pairing is pending, the session is active, it ended, or its build was withdrawn.
 */
export type SdkFlowPreviewUpdateState = "waiting" | "paired" | "ended" | "withdrawn";

export type SdkFlowPreviewDeliveryFlowPackageAbiVersionEnum = "Infinity" | "-Infinity" | "NaN";

export type SdkFlowPreviewFieldType = "string" | "number" | "boolean" | "list";

export type SdkFlowPreviewDeliveryLeaseEnvironment = "production" | "test";

export interface SdkFlowPreviewDelivery {
  readonly id: string;
  readonly name: string;
  readonly number: number;
  readonly flowPackage: {
    /**
     * The package's format version.
     */
    readonly abiVersion: number | SdkFlowPreviewDeliveryFlowPackageAbiVersionEnum;
    /**
     * Always `paywall`. Flows have no type; SDKs only check that it is there.
     */
    readonly kind: string;
    /**
     * The store product ids the package can offer, for prefetching their prices.
     */
    readonly productIds: ReadonlyArray<string>;
    /**
     * Whether a successful purchase or restore closes the flow when the message from the flow does not say (`endsFlow`).
     */
    readonly shouldEndFlowOnPurchase: boolean;
    /**
     * The screens an end user has no way out of except by buying, by the index the flow reports a screen by: show a close button of your own on them. Empty when every screen has another way out, or when the flow is set to not be closable. Absent for releases built before it was recorded; read that as empty.
     */
    readonly screensWithoutExit?: ReadonlyArray<number> | null | undefined;
    /**
     * The SHA-256 hash of the package's bytes, as hex; verify the download against it.
     */
    readonly sha256: string;
    /**
     * Where to download the package; its content never changes, so cache it by `sha256`.
     */
    readonly url: string;
    /**
     * The flow runtime module the release needs, for SDKs that run the flow runtime as a downloaded module; null when none is offered for it. Other SDKs ignore it.
     */
    readonly runtime: {
      /**
       * The flow runtime version the release was built for, as `major.minor.patch`; a runtime module of the same major version and not older also runs it.
       */
      readonly version: string;
      /**
       * The SHA-256 hash of the runtime module's bytes, as hex; verify the download against it.
       */
      readonly sha256: string;
      /**
       * Where to download the runtime module; its content never changes, so cache it by `sha256`.
       */
      readonly url: string;
      /**
       * The runtime module's signature, as hex; empty for a module too old to be offered for download. SDKs run a downloaded module only when this signature verifies under a key built into the SDK, and otherwise show the flow with the runtime built into the SDK when it can.
       */
      readonly signature: string;
    } | null;
  };
  readonly inputs: ReadonlyArray<{
    readonly name: string;
    readonly type: SdkFlowPreviewFieldType;
    readonly default: string | number | boolean | ReadonlyArray<string>;
  }>;
  readonly actions: ReadonlyArray<{
    readonly name: string;
    readonly reply: ReadonlyArray<{
      readonly name: string;
      readonly type: SdkFlowPreviewFieldType;
    }>;
  }>;
  /**
   * Sample prices and offers for the products referenced by this build.
   */
  readonly products: ReadonlyArray<Record<string, unknown>>;
  /**
   * Signed permission to preview this build on this device, valid until expiresAt (Unix milliseconds). It covers the pairing, the app and SDK that asked and the package. Poll without `lastDeliveryId` for a new one. It never permits showing the flow at a location.
   */
  readonly lease: {
    readonly keyId: string;
    readonly organizationId: string;
    readonly projectId: string;
    readonly environment: SdkFlowPreviewDeliveryLeaseEnvironment;
    /**
     * The request's `x-nonce`.
     */
    readonly nonce: string;
    readonly issuedAt: number;
    readonly expiresAt: number;
    readonly signature: string;
  };
}

export interface SdkFlowPreviewUpdate {
  /**
   * Whether pairing is pending, the session is active, it ended, or its build was withdrawn.
   */
  readonly state: SdkFlowPreviewUpdateState;
  /**
   * The newest preview sent from Studio, or null until another is sent.
   */
  readonly delivery: SdkFlowPreviewDelivery | null;
}

export type SdkPollFlowPreview400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkPollFlowPreview401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkPollFlowPreview500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkResolvePaywallParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkResolvePaywallParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkResolvePaywallParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkResolvePaywallParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkResolvePaywallParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkResolvePaywallParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkResolvePaywallParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkResolvePaywallParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkResolvePaywallParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkResolvePaywallParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkResolvePaywallParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkResolvePaywallParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkResolvePaywallParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
  /**
   * The installed flow family, flow:1.
   */
  readonly "x-ui-family"?: string | undefined;
  /**
   * Comma-separated installed features. Include closed-logic and only supported extensions from as-ports-1, as-buffer-1, as-draw-1, as-draw-2, closed-accessibility-1, closed-accessibility-2, keyed-paging-1, feedback-1 and store-results.
   */
  readonly "x-ui-features"?: string | undefined;
  /**
   * The exact installed flow package format, 19.
   */
  readonly "x-ui-package-abi"?: string | undefined;
  /**
   * The exact supported package flags, 1.
   */
  readonly "x-ui-package-flags"?: string | undefined;
  /**
   * The installed guest ABI, 5 or 0 without a guest interpreter.
   */
  readonly "x-ui-guest-abi"?: string | undefined;
  /**
   * Installed draw list version, 0, 2 or 3. Weighted text requires 3.
   */
  readonly "x-ui-draw-list"?: string | undefined;
  /**
   * Opaque local identity generation. Rotate on sign-out or identity change and reject replies from previous generations.
   */
  readonly "x-ui-subject-generation"?: string | undefined;
  /**
   * The native components the SDK's paywall engine provides, as comma-separated `id@version` entries.
   */
  readonly "x-ui-native-components"?: string | undefined;
  /**
   * Omit for linked renderers. Module bridge 2 uses separate framing. Downloaded runtimes are disabled.
   */
  readonly "x-ui-runtime-bridge"?: string | undefined;
}

export interface SdkResolvePaywallBodyJsonEncoding {
  /**
   * The slug of the location to show a paywall at.
   */
  readonly locationSlug: string;
  /**
   * The revision of the location's interface the app was built against. A flow that calls an app action or ends with an outcome the location added later is not served: the person gets the newest earlier release the app can answer, or nothing. Absent means 0, an app that handles nothing a flow asks of it.
   */
  readonly interfaceRevision?: number | null | undefined;
  /**
   * Whether the SDK reports an A/B test exposure itself, by sending the answer's `showing.exposureToken` as the `exposureToken` property of the first event of each presentation of the answer (`$paywall_viewed`, `$paywall_load_failed` or `$paywall_load_cancelled`) and of `$paywall_handed_off` when it hands the answer to the app's own interface. When true no exposure is recorded on resolving, so a person is counted once a flow is presented or handed to the app, not when it is prefetched; when absent or false it is recorded on resolving and no token is answered.
   */
  readonly reportsExposure?: boolean | null | undefined;
  readonly attribution?: SdkAttributionInput | null | undefined;
}

export type SdkResolvedPaywallJsonEncodingLocationInterfaceRevisionEnum =
  | "Infinity"
  | "-Infinity"
  | "NaN";

export type SdkResolvedPaywallShowingJsonEncodingPaywallReleaseEnumFlowPackageAbiVersionEnum =
  | "Infinity"
  | "-Infinity"
  | "NaN";

export type SdkResolvedPaywallShowingJsonEncodingPaywallReleaseEnumVersionEnum =
  | "Infinity"
  | "-Infinity"
  | "NaN";

/**
 * How the showing was chosen: always `paywall_release`, also when an experiment picked the release.
 */
export type SdkResolvedPaywallShowingJsonEncodingType = "paywall_release" | "feature_flag";

/**
 * What the location shows the person now.
 */
export interface SdkResolvedPaywallShowingJsonEncoding {
  /**
   * The showing's id; send it as `paywallContext.showingId` with a purchase made on this paywall.
   */
  readonly id: string;
  /**
   * The paywall shown.
   */
  readonly paywall: {
    /**
     * The paywall's id.
     */
    readonly id: string;
    /**
     * The paywall's name.
     */
    readonly name: string;
    /**
     * The paywall's slug.
     */
    readonly slug: string;
  } | null;
  /**
   * The id of the paywall shown.
   */
  readonly paywallId: string | null;
  /**
   * The paywall release shown.
   */
  readonly paywallRelease: {
    /**
     * The release's compiled flow package.
     */
    readonly flowPackage: {
      /**
       * The package's format version.
       */
      readonly abiVersion: number | "Infinity" | "-Infinity" | "NaN";
      /**
       * Always `paywall`. Flows have no type; SDKs only check that it is there.
       */
      readonly kind: string;
      /**
       * The store product ids the package can offer, for prefetching their prices.
       */
      readonly productIds: ReadonlyArray<string>;
      /**
       * Whether a successful purchase or restore closes the flow when the message from the flow does not say (`endsFlow`).
       */
      readonly shouldEndFlowOnPurchase: boolean;
      /**
       * The screens an end user has no way out of except by buying, by the index the flow reports a screen by: show a close button of your own on them. Empty when every screen has another way out, or when the flow is set to not be closable. Absent for releases built before it was recorded; read that as empty.
       */
      readonly screensWithoutExit?: ReadonlyArray<number> | null | undefined;
      /**
       * The SHA-256 hash of the package's bytes, as hex; verify the download against it.
       */
      readonly sha256: string;
      /**
       * Where to download the package; its content never changes, so cache it by `sha256`.
       */
      readonly url: string;
      /**
       * The flow runtime module the release needs, for SDKs that run the flow runtime as a downloaded module; null when none is offered for it. Other SDKs ignore it.
       */
      readonly runtime: {
        /**
         * The flow runtime version the release was built for, as `major.minor.patch`; a runtime module of the same major version and not older also runs it.
         */
        readonly version: string;
        /**
         * The SHA-256 hash of the runtime module's bytes, as hex; verify the download against it.
         */
        readonly sha256: string;
        /**
         * Where to download the runtime module; its content never changes, so cache it by `sha256`.
         */
        readonly url: string;
        /**
         * The runtime module's signature, as hex; empty for a module too old to be offered for download. SDKs run a downloaded module only when this signature verifies under a key built into the SDK, and otherwise show the flow with the runtime built into the SDK when it can.
         */
        readonly signature: string;
      } | null;
    };
    /**
     * When the release was published, as an ISO 8601 timestamp; null when it was not.
     */
    readonly publishedAt: string | null;
    /**
     * The release's id.
     */
    readonly releaseId: string;
    /**
     * The release's version number within its paywall.
     */
    readonly version: number | "Infinity" | "-Infinity" | "NaN";
  } | null;
  /**
   * The id of the paywall release shown.
   */
  readonly paywallReleaseId: string | null;
  /**
   * When the location started showing it, as an ISO 8601 timestamp.
   */
  readonly startedAt: string;
  /**
   * How the showing was chosen: always `paywall_release`, also when an experiment picked the release.
   */
  readonly type: SdkResolvedPaywallShowingJsonEncodingType;
  /**
   * Present when an A/B test chose what is shown and the request set `reportsExposure`: an opaque value to send unchanged as the `exposureToken` property of the first event of every presentation of this answer, whether the flow is shown (`$paywall_viewed`), fails (`$paywall_load_failed`) or is cancelled (`$paywall_load_cancelled`) before its first frame, and of `$paywall_handed_off` each time the SDK hands this answer to the app's own interface. Never send it for a prefetch. Sending it again, later or offline is safe; the person is counted once. It expires 30 days after the answer; an event carrying an expired token is stored and counts nobody.
   */
  readonly exposureToken?: string | null | undefined;
}

export type SdkResolvedPaywallJsonEncodingProofEnumEnvironment = "production" | "test";

export interface SdkResolvedPaywallJsonEncoding {
  /**
   * The location the paywall is shown at.
   */
  readonly location: {
    /**
     * The location's id.
     */
    readonly id: string;
    readonly interfaceRevision:
      | number
      | SdkResolvedPaywallJsonEncodingLocationInterfaceRevisionEnum;
    /**
     * The location's display name.
     */
    readonly name: string;
    /**
     * The location's slug, which the app shows flows by.
     */
    readonly slug: string;
  };
  readonly showing: SdkResolvedPaywallShowingJsonEncoding;
  /**
   * Signed flow delivery v2. Verify the release against the exact requirements string, which says what an app needs to show the flow. Verify the assignment for this installation, audience, identity generation, nonce and location until expiresAt (Unix milliseconds).
   */
  readonly proof?:
    | {
        readonly keyId: string;
        readonly organizationId: string;
        readonly projectId: string;
        readonly environment: "production" | "test";
        readonly requirements: string;
        readonly experimentId: string;
        readonly arm: string;
        readonly nonce: string;
        readonly issuedAt: number;
        readonly expiresAt: number;
        readonly epoch: number;
        readonly release: string;
        readonly assignment: string;
      }
    | null
    | undefined;
  /**
   * SHA-256 hashes of withdrawn flow packages in hex, newest withdrawal first. Never show these packages, including from cache. The complete list contains up to 200 distinct hashes, up to 100 from the location's own flow and 100 from the flow served. It excludes the served package and is omitted when empty.
   */
  readonly withdrawnPackages?: ReadonlyArray<string> | null | undefined;
}

export type SdkResolvePaywall200 = SdkResolvedPaywallJsonEncoding | null;

export type SdkResolvePaywall400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkResolvePaywall401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkResolvePaywall500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkGetSdkSchemaParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkGetSdkSchemaParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkGetSdkSchemaParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkGetSdkSchemaParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkGetSdkSchemaParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkGetSdkSchemaParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkGetSdkSchemaParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkGetSdkSchemaParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkGetSdkSchemaParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkGetSdkSchemaParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkGetSdkSchemaParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkGetSdkSchemaParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkGetSdkSchemaParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkSchemaJsonEncoding {
  /**
   * The project's locations, keyed by slug.
   */
  readonly locations: Record<string, unknown>;
  /**
   * The project's perks, keyed by slug.
   */
  readonly perks: Record<string, unknown>;
  /**
   * The project's products, keyed by slug.
   */
  readonly products: Record<string, unknown>;
  /**
   * The schema's version, `sha256:<hex>`, which changes whenever code generated from the schema would: its perks, products, store mappings, locations or native component contracts. Enabling a store or another flow using a component leaves it as it is.
   */
  readonly version: string;
}

export type SdkGetSdkSchema400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkGetSdkSchema401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSchemaServiceErrorJsonEncodingTag = "Api/SchemaServiceError";

export interface ApiSchemaServiceErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSchemaServiceErrorJsonEncodingTag;
  /**
   * Always `Internal server error`; the details are logged on our side. Retry with backoff.
   */
  readonly cause: string;
}

export type SdkGetSdkSchema500 =
  | ApiSchemaServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkRegisterDeviceParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkRegisterDeviceParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkRegisterDeviceParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkRegisterDeviceParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkRegisterDeviceParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkRegisterDeviceParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkRegisterDeviceParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkRegisterDeviceParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkRegisterDeviceParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkRegisterDeviceParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkRegisterDeviceParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkRegisterDeviceParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkRegisterDeviceParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export type RegisterDeviceBodyJsonEncodingPlatformEnum = "ios" | "android";

/**
 * The push service that delivers to the device: `fcm` (Firebase), `apns` (Apple) or `expo` (Expo's push service).
 */
export type RegisterDeviceBodyJsonEncodingProvider = "fcm" | "apns" | "expo";

export type RegisterDeviceBodyJsonEncodingEnvironmentEnum = "sandbox" | "production";

export type DevicePushPermission = "granted" | "provisional" | "denied" | "not_determined";

export interface RegisterDeviceBodyJsonEncoding {
  /**
   * The device's platform. Required with `apns` and `fcm`. An `expo` device may leave it out and is then stored without one; registering the same Expo push token again without it keeps the platform it has.
   */
  readonly platform?: RegisterDeviceBodyJsonEncodingPlatformEnum | null | undefined;
  /**
   * The push service that delivers to the device: `fcm` (Firebase), `apns` (Apple) or `expo` (Expo's push service).
   */
  readonly provider: RegisterDeviceBodyJsonEncodingProvider;
  /**
   * The device's push credential: an FCM registration token, the APNs device token as hex, or an Expo push token (`ExponentPushToken[...]` or `ExpoPushToken[...]`). An Expo push token is accepted only with `expo`, and `expo` accepts only an Expo push token.
   */
  readonly platformToken: string;
  /**
   * The app's bundle id, which APNs delivers to; required with `apns`, ignored with `expo`.
   */
  readonly bundleId?: string | null | undefined;
  /**
   * The APNs environment the token belongs to: `sandbox` for development builds, `production` otherwise. Required with `apns`, ignored by FCM and Expo.
   */
  readonly environment?: RegisterDeviceBodyJsonEncodingEnvironmentEnum | null | undefined;
  /**
   * Installation UUID when ad attribution consent is granted. Unknown installs are ignored.
   */
  readonly installId?: string | null | undefined;
  /**
   * The device-token id an earlier install of the app registered, which is removed now that it is replaced.
   */
  readonly previousPushDeviceTokenId?: string | null | undefined;
  /**
   * Whether the app's own switch lets this device receive push notifications. With `false` the device stays registered and Voidhash sends it nothing. Left out, the device keeps the choice it has, or the one of the device it replaces.
   */
  readonly enabled?: boolean | null | undefined;
  /**
   * The system's notification permission on the device, shown with the person's devices. Left out, the device keeps the one it has. It does not stop deliveries.
   */
  readonly permission?: DevicePushPermission | null | undefined;
}

export interface RegisterDeviceResponseJsonEncoding {
  /**
   * The device's id, `push_tok_…`. Registering the same credential again returns the same id.
   */
  readonly pushDeviceTokenId: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiPushDeviceValidationErrorJsonEncodingTag = "Api/PushDeviceValidationError";

export interface ApiPushDeviceValidationErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiPushDeviceValidationErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkRegisterDevice400 =
  | ApiPushDeviceValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkRegisterDevice401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiPushDeviceNotFoundErrorJsonEncodingTag = "Api/PushDeviceNotFoundError";

export interface ApiPushDeviceNotFoundErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiPushDeviceNotFoundErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiPushDeviceServiceErrorJsonEncodingTag = "Api/PushDeviceServiceError";

export interface ApiPushDeviceServiceErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiPushDeviceServiceErrorJsonEncodingTag;
  /**
   * A short reason; the details are logged on our side. Retry with backoff.
   */
  readonly cause: string;
}

export type SdkRegisterDevice500 =
  | ApiPushDeviceServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkRefreshDeviceParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkRefreshDeviceParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkRefreshDeviceParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkRefreshDeviceParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkRefreshDeviceParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkRefreshDeviceParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkRefreshDeviceParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkRefreshDeviceParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkRefreshDeviceParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkRefreshDeviceParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkRefreshDeviceParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkRefreshDeviceParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkRefreshDeviceParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface RefreshDeviceBodyJsonEncoding {
  /**
   * Installation UUID when ad attribution consent is granted. Unknown installs are ignored.
   */
  readonly installId?: string | null | undefined;
  /**
   * The device-token id registration returned; it must belong to the calling person.
   */
  readonly pushDeviceTokenId: string;
  /**
   * The device's new push credential, which replaces the registered one.
   */
  readonly platformToken: string;
}

export type SdkRefreshDevice400 =
  | ApiPushDeviceValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkRefreshDevice401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkRefreshDevice500 =
  | ApiPushDeviceServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkUnregisterDeviceParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkUnregisterDeviceParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkUnregisterDeviceParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkUnregisterDeviceParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkUnregisterDeviceParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkUnregisterDeviceParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkUnregisterDeviceParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkUnregisterDeviceParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkUnregisterDeviceParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkUnregisterDeviceParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkUnregisterDeviceParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkUnregisterDeviceParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkUnregisterDeviceParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface UnregisterDeviceBodyJsonEncoding {
  /**
   * The device-token id registration returned; it must belong to the calling person.
   */
  readonly pushDeviceTokenId: string;
}

export type SdkUnregisterDevice400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkUnregisterDevice401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkUnregisterDevice500 =
  | ApiPushDeviceServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkListPushTopicsParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkListPushTopicsParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkListPushTopicsParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkListPushTopicsParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkListPushTopicsParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkListPushTopicsParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkListPushTopicsParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkListPushTopicsParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkListPushTopicsParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkListPushTopicsParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkListPushTopicsParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkListPushTopicsParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkListPushTopicsParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkPushTopicJsonEncoding {
  /**
   * The topic's id, `push_topic_...`.
   */
  readonly id: string;
  /**
   * The topic's name, as people see it in your app's settings.
   */
  readonly name: string;
  /**
   * What the topic's pushes are about, for people choosing; null without one.
   */
  readonly description: string | null;
  /**
   * Whether the person gets the topic's pushes: their choice, or else the default.
   */
  readonly isSubscribed: boolean;
}

export interface SdkPushTopicsResponseJsonEncoding {
  /**
   * The topics to offer, in the order they were created.
   */
  readonly topics: ReadonlyArray<SdkPushTopicJsonEncoding>;
}

export type SdkListPushTopics400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkListPushTopics401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkListPushTopics500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkSetPushTopicParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkSetPushTopicParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkSetPushTopicParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkSetPushTopicParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkSetPushTopicParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkSetPushTopicParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkSetPushTopicParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkSetPushTopicParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkSetPushTopicParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkSetPushTopicParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkSetPushTopicParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkSetPushTopicParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkSetPushTopicParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkSetPushTopicBodyJsonEncoding {
  /**
   * Whether the person wants the topic's pushes.
   */
  readonly isSubscribed: boolean;
  /**
   * When the person chose, as an ISO 8601 timestamp, for a choice reported later than it was made; the latest choice counts. A time ahead of the server's is taken as now, the default.
   */
  readonly chosenAt?: string | null | undefined;
}

export type SdkSetPushTopic400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkSetPushTopic401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiPushTopicNotFoundErrorJsonEncodingTag = "Api/PushTopicNotFoundError";

export interface ApiPushTopicNotFoundErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiPushTopicNotFoundErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkSetPushTopic500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

export interface SdkReportPushDeliveriesParams {
  /**
   * The end user's distinct id, or a delivery's id where the caller doesn't know it, as a notification extension doesn't. A report is about the device's deliveries, so nothing is looked up or stored for it.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: string | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id"?: string | undefined;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded"?: string | undefined;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build"?: string | undefined;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode"?: string | undefined;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform"?: string | undefined;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor"?: string | undefined;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk"?: string | undefined;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version"?: string | undefined;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkPushDeliveryJsonEncoding {
  /**
   * The delivery's id, from the push's data.
   */
  readonly id: string;
  /**
   * When the device got it, as an ISO 8601 timestamp. A time before the push or after the server's is moved between them; the default is now.
   */
  readonly deliveredAt?: string | null | undefined;
}

export interface SdkReportPushDeliveriesBodyJsonEncoding {
  /**
   * The push notifications the device got, 1 to 100.
   */
  readonly deliveries: ReadonlyArray<SdkPushDeliveryJsonEncoding>;
}

export type SdkReportPushDeliveries400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkReportPushDeliveries401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkReportPushDeliveries500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkGetReferralParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkGetReferralParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkGetReferralParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkGetReferralParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkGetReferralParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkGetReferralParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkGetReferralParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkGetReferralParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkGetReferralParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkGetReferralParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkGetReferralParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkGetReferralParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkGetReferralParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkReferralBodyJsonEncoding {
  /**
   * The program's key.
   */
  readonly program: string;
  /**
   * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person.
   */
  readonly deviceId?: string | null | undefined;
}

/**
 * Whether they get it for inviting (`inviter`) or for joining (`friend`).
 */
export type SdkReferralRewardJsonEncodingSideEnum = "inviter" | "friend";

/**
 * Whether they get it for inviting (`inviter`) or for joining (`friend`).
 */
export type SdkReferralRewardJsonEncodingSide = "inviter" | "friend";

/**
 * `waiting` until its waiting period is over, then `granted`, or `cancelled` and never given.
 */
export type SdkReferralRewardJsonEncodingStatus = "waiting" | "granted" | "cancelled";

export interface SdkReferralRewardJsonEncoding {
  /**
   * The reward's id, `ref_reward_...`.
   */
  readonly id: string;
  /**
   * Whether they get it for inviting (`inviter`) or for joining (`friend`).
   */
  readonly side: SdkReferralRewardJsonEncodingSide;
  /**
   * `waiting` until its waiting period is over, then `granted`, or `cancelled` and never given.
   */
  readonly status: SdkReferralRewardJsonEncodingStatus;
  /**
   * The slug of the perk it gives; null for credits, and for a perk deleted since.
   */
  readonly perk: string | null;
  /**
   * How many credits it gives, by currency code; null for a perk.
   */
  readonly credits: Record<string, unknown> | null;
  /**
   * When a waiting reward is given, as an ISO 8601 timestamp; null for any other.
   */
  readonly availableAt: string | null;
}

export interface SdkReferralJsonEncoding {
  /**
   * The invite link to share.
   */
  readonly url: string;
  /**
   * The code a friend can type instead, in three groups of three.
   */
  readonly code: string;
  /**
   * How many friends joined with it and count. Nothing here says who they are.
   */
  readonly invitedCount: number;
  /**
   * The person's own rewards in the program, for inviting and for joining, newest first, at most 50.
   */
  readonly rewards: ReadonlyArray<SdkReferralRewardJsonEncoding>;
}

export type SdkGetReferral400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkGetReferral401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkReferralProgramNotFoundErrorJsonEncodingTag =
  "Api/SdkReferralProgramNotFoundError";

export interface ApiSdkReferralProgramNotFoundErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkReferralProgramNotFoundErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkLinkArchivedErrorJsonEncodingTag = "Api/SdkLinkArchivedError";

export interface ApiSdkLinkArchivedErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkLinkArchivedErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

/**
 * The error's machine-readable code. Branch on it, never on the message.
 */
export type ApiSdkLinkDestinationMissingErrorJsonEncodingTag = "Api/SdkLinkDestinationMissingError";

export interface ApiSdkLinkDestinationMissingErrorJsonEncoding {
  /**
   * The error's machine-readable code. Branch on it, never on the message.
   */
  readonly _tag: ApiSdkLinkDestinationMissingErrorJsonEncodingTag;
  /**
   * What went wrong, written for a developer reading logs. It can change, so do not parse it.
   */
  readonly message: string;
}

export type SdkGetReferral422 =
  | ApiSdkLinkArchivedErrorJsonEncoding
  | ApiSdkLinkDestinationMissingErrorJsonEncoding;

export type SdkGetReferral500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkApplyReferralCodeParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkApplyReferralCodeParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkApplyReferralCodeParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkApplyReferralCodeParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkApplyReferralCodeParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkApplyReferralCodeParamsXSdk =
  | "react-native"
  | "nitro-ui"
  | "web"
  | "ios"
  | "android";

export interface SdkApplyReferralCodeParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkApplyReferralCodeParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkApplyReferralCodeParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkApplyReferralCodeParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkApplyReferralCodeParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkApplyReferralCodeParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkApplyReferralCodeParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkApplyReferralCodeBodyJsonEncoding {
  /**
   * The code as the person typed it; case, spaces and dashes don't matter.
   */
  readonly code: string;
  /**
   * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person.
   */
  readonly deviceId?: string | null | undefined;
}

/**
 * `applied`: they joined, now or with the same code before. `unknown`: nobody has this code, or its program is off. `own_code`: it is their own, or was made on this device. `already_referred`: they, or someone on this device, joined with another invitation. `not_new`: they used or bought the app before.
 */
export type SdkReferralCodeResultJsonEncodingStatus =
  | "applied"
  | "unknown"
  | "own_code"
  | "already_referred"
  | "not_new";

export interface SdkReferralCodeResultJsonEncoding {
  /**
   * `applied`: they joined, now or with the same code before. `unknown`: nobody has this code, or its program is off. `own_code`: it is their own, or was made on this device. `already_referred`: they, or someone on this device, joined with another invitation. `not_new`: they used or bought the app before.
   */
  readonly status: SdkReferralCodeResultJsonEncodingStatus;
}

export type SdkApplyReferralCode400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkApplyReferralCode401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkApplyReferralCode500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkListInboxMessagesParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkListInboxMessagesParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkListInboxMessagesParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkListInboxMessagesParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkListInboxMessagesParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkListInboxMessagesParamsXSdk =
  | "react-native"
  | "nitro-ui"
  | "web"
  | "ios"
  | "android";

export interface SdkListInboxMessagesParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkListInboxMessagesParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkListInboxMessagesParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkListInboxMessagesParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkListInboxMessagesParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkListInboxMessagesParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkListInboxMessagesParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface PushNotificationAction {
  /**
   * What the app is told was pressed: 1 to 64 letters, digits, dashes or underscores, unique within the push.
   */
  readonly id: string;
  /**
   * The button's text, at most 40 characters.
   */
  readonly title: string;
  /**
   * The address the app is given when it is pressed, instead of the push's `url`.
   */
  readonly url?: string | null | undefined;
  /**
   * Whether it does something that can't be undone; Apple devices show it in red. Defaults to `false`.
   */
  readonly isDestructive?: boolean | null | undefined;
}

export interface SdkInboxMessageJsonEncoding {
  /**
   * The message's id, `push_send_...`: that of the push it was saved by.
   */
  readonly id: string;
  /**
   * The title, in the language of `x-client-locale` when it was written in it.
   */
  readonly title: string;
  /**
   * The text, in the language of `x-client-locale` when it was written in it.
   */
  readonly body: string;
  /**
   * The `https` address of its image; null without one.
   */
  readonly imageUrl: string | null;
  /**
   * What opening it leads to: a web address or one of the app's own. Null without one.
   */
  readonly url: string | null;
  /**
   * Its custom data, as it was sent; `{}` without any.
   */
  readonly data: Record<string, unknown>;
  /**
   * Its buttons, in the order they were written.
   */
  readonly actions: ReadonlyArray<PushNotificationAction>;
  /**
   * Whether the person read it, on any of their devices.
   */
  readonly isRead: boolean;
  readonly sentAt: string;
  readonly expiresAt: string;
}

export interface SdkInboxResponseJsonEncoding {
  /**
   * The person's messages that are neither deleted nor expired, the newest first, at most 100.
   */
  readonly messages: ReadonlyArray<SdkInboxMessageJsonEncoding>;
}

export type SdkListInboxMessages400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkListInboxMessages401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkListInboxMessages500 =
  | ApiSdkServiceErrorJsonEncoding
  | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkChangeInboxParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkChangeInboxParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkChangeInboxParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkChangeInboxParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkChangeInboxParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkChangeInboxParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkChangeInboxParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkChangeInboxParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkChangeInboxParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkChangeInboxParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkChangeInboxParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkChangeInboxParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkChangeInboxParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkChangeInboxBodyJsonEncoding {
  /**
   * Ids of messages the person read, at most 200.
   */
  readonly readIds?: ReadonlyArray<string> | null | undefined;
  /**
   * Ids of messages the person deleted, at most 200. They never come back.
   */
  readonly deletedIds?: ReadonlyArray<string> | null | undefined;
}

export type SdkChangeInbox400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkChangeInbox401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkChangeInbox500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkLinksResolveParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkLinksResolveParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkLinksResolveParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkLinksResolveParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkLinksResolveParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkLinksResolveParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkLinksResolveParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkLinksResolveParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkLinksResolveParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkLinksResolveParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkLinksResolveParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkLinksResolveParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkLinksResolveParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
  /**
   * Only granted allows campaign data and deferred link claims.
   */
  readonly "x-ad-attribution-consent"?: string | undefined;
}

export interface SdkLinksResolveRequest {
  /**
   * The UUID of this installation.
   */
  readonly installId: string;
  /**
   * The short link, limited to its origin, path and campaign fields.
   */
  readonly url: string;
  readonly openedAgoMs?: number | null | undefined;
  readonly idleMs?: number | null | undefined;
}

export interface Objects9 {
  /**
   * The campaign's name, else its id, or null when the link names none.
   */
  readonly campaign: string | null;
  /**
   * ISO 8601 time until which trials and purchases are credited to the link.
   */
  readonly creditedUntil: string;
}

export interface SdkLinkResult {
  /**
   * Set when the link brought back someone who already had the app. Null otherwise, and without ad attribution consent.
   */
  readonly reengagement: Objects9 | null;
  /**
   * The active link or null when unavailable.
   */
  readonly link: {
    /**
     * The attribution link id.
     */
    readonly id: string;
    /**
     * Path to open in the app, or null for its first screen.
     */
    readonly deepLinkPath: string | null;
    /**
     * Public data configured on the link.
     */
    readonly data: Record<string, unknown>;
    /**
     * Campaign parameters and click ids, empty without ad attribution consent.
     */
    readonly campaign: Record<string, unknown>;
    /**
     * The ad network, or null if unknown or consent is absent.
     */
    readonly adNetwork: string | null;
    /**
     * ISO 8601 click time, or null without consent.
     */
    readonly clickedAt: string | null;
  } | null;
}

export type SdkLinksResolve400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkLinksResolve401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkLinksResolve500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkLinksClaimParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkLinksClaimParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkLinksClaimParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkLinksClaimParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkLinksClaimParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkLinksClaimParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkLinksClaimParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkLinksClaimParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkLinksClaimParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkLinksClaimParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkLinksClaimParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkLinksClaimParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkLinksClaimParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
  /**
   * Only granted allows campaign data and deferred link claims.
   */
  readonly "x-ad-attribution-consent"?: string | undefined;
}

export interface SdkLinksClaimRequest {
  /**
   * The UUID of this installation.
   */
  readonly installId: string;
  /**
   * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person when the link is a referral's.
   */
  readonly deviceId?: string | null | undefined;
  /**
   * The opaque token from vh_click or the open page.
   */
  readonly token: string;
  readonly openedAgoMs?: number | null | undefined;
  readonly idleMs?: number | null | undefined;
}

export type SdkLinksClaim400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkLinksClaim401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkLinksClaim500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkLinksOpenParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkLinksOpenParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkLinksOpenParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkLinksOpenParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkLinksOpenParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkLinksOpenParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkLinksOpenParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkLinksOpenParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkLinksOpenParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkLinksOpenParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkLinksOpenParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkLinksOpenParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkLinksOpenParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
  /**
   * Only granted allows campaign data and deferred link claims.
   */
  readonly "x-ad-attribution-consent"?: string | undefined;
}

export interface SdkLinksOpenRequest {
  /**
   * The UUID of this installation.
   */
  readonly installId: string;
  /**
   * The campaign parameters of the address, such as utm_campaign, ad_network and ad_campaign_id.
   */
  readonly campaign: Record<string, unknown>;
  readonly openedAgoMs?: number | null | undefined;
  readonly idleMs?: number | null | undefined;
}

export interface SdkLinkOpenResult {
  /**
   * Set when the link brought back someone who already had the app. Null otherwise, and without ad attribution consent.
   */
  readonly reengagement: Objects9 | null;
}

export type SdkLinksOpen400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkLinksOpen401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkLinksOpen500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkLinksCreateParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkLinksCreateParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkLinksCreateParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkLinksCreateParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkLinksCreateParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkLinksCreateParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkLinksCreateParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkLinksCreateParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkLinksCreateParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkLinksCreateParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkLinksCreateParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkLinksCreateParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkLinksCreateParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

/**
 * The card messengers and social apps show for a link.
 */
export interface AttributionLinkPreview {
  /**
   * The card's title, up to 255 characters.
   */
  readonly title: string;
  readonly description?: string | null | undefined;
  readonly imageUrl?: string | null | undefined;
}

export interface SdkCreateLinkInput {
  /**
   * The path to open in the app, beginning with a single slash, up to 1024 characters.
   */
  readonly path: string;
  readonly data?: Record<string, unknown> | null | undefined;
  readonly campaign?: string | null | undefined;
  readonly channel?: string | null | undefined;
  readonly preview?: AttributionLinkPreview | null | undefined;
}

export interface SdkCreatedLink {
  /**
   * The attribution link id.
   */
  readonly id: string;
  /**
   * The short link to share.
   */
  readonly url: string;
}

export type SdkLinksCreate400 =
  | ApiSdkValidationErrorJsonEncoding
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding;

export type SdkLinksCreate401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkLinksCreate422 =
  | ApiSdkLinkArchivedErrorJsonEncoding
  | ApiSdkLinkDestinationMissingErrorJsonEncoding;

export type SdkLinksCreate500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

/**
 * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
 */
export type SdkLinksRedeemParamsXDistinctIdEncoding = "percent";

/**
 * `true` when the app sent the request from the background, otherwise `false`.
 */
export type SdkLinksRedeemParamsXIsBackgrounded = "true" | "false";

/**
 * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
 */
export type SdkLinksRedeemParamsXIsDebugBuild = "true" | "false";

/**
 * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
 */
export type SdkLinksRedeemParamsXObserverMode = "true" | "false";

/**
 * `native` in an app, `browser` in a web page.
 */
export type SdkLinksRedeemParamsXPlatformFlavor = "native" | "browser";

/**
 * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
 */
export type SdkLinksRedeemParamsXSdk = "react-native" | "nitro-ui" | "web" | "ios" | "android";

export interface SdkLinksRedeemParams {
  /**
   * The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
   */
  readonly "x-distinct-id": string;
  /**
   * `percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
   */
  readonly "x-distinct-id-encoding"?: SdkLinksRedeemParamsXDistinctIdEncoding | undefined;
  /**
   * The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
   */
  readonly "x-identity-token"?: string | undefined;
  /**
   * The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
   */
  readonly "x-publishable-key": string;
  /**
   * The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
   */
  readonly "x-client-bundle-id": string;
  /**
   * The end user's most preferred locale, such as `en-US`.
   */
  readonly "x-client-locale"?: string | undefined;
  /**
   * The app's version, such as `2.4.1`.
   */
  readonly "x-client-version"?: string | undefined;
  /**
   * `true` when the app sent the request from the background, otherwise `false`.
   */
  readonly "x-is-backgrounded": SdkLinksRedeemParamsXIsBackgrounded;
  /**
   * `true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
   */
  readonly "x-is-debug-build": SdkLinksRedeemParamsXIsDebugBuild;
  /**
   * A random id, new for every request, such as a lowercase UUID.
   */
  readonly "x-nonce"?: string | undefined;
  /**
   * `true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
   */
  readonly "x-observer-mode": SdkLinksRedeemParamsXObserverMode;
  /**
   * The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
   */
  readonly "x-platform": string;
  /**
   * The device's manufacturer, such as `Apple` or `Google`.
   */
  readonly "x-platform-brand"?: string | undefined;
  /**
   * The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
   */
  readonly "x-platform-device"?: string | undefined;
  /**
   * `native` in an app, `browser` in a web page.
   */
  readonly "x-platform-flavor": SdkLinksRedeemParamsXPlatformFlavor;
  /**
   * The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
   */
  readonly "x-platform-flavor-version"?: string | undefined;
  /**
   * The operating system's version, such as `17.4`; in a browser, its user agent.
   */
  readonly "x-platform-version"?: string | undefined;
  /**
   * The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
   */
  readonly "x-preferred-locales"?: string | undefined;
  /**
   * The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
   */
  readonly "x-sdk": SdkLinksRedeemParamsXSdk;
  /**
   * The version of the SDK making the request, such as `1.4.0`.
   */
  readonly "x-sdk-version": string;
  /**
   * The app store storefront (country) the end user buys from, when the SDK knows it.
   */
  readonly "x-storefront"?: string | undefined;
}

export interface SdkLinksRedeemRequest {
  /**
   * The redemption link, without anything after its path.
   */
  readonly url: string;
}

/**
 * `redeemed`: the purchase is the person's now, or already was. `expired`: the link is older than an hour. `alreadyRedeemed`: someone else redeemed it. `belongsToAnotherPerson`: the buyer signed in to an account, which keeps the purchase. `invalid`: the project has no such link, or nothing is left of the purchase.
 */
export type SdkRedemptionResultStatus =
  | "redeemed"
  | "expired"
  | "alreadyRedeemed"
  | "belongsToAnotherPerson"
  | "invalid";

export interface SdkRedemptionResult {
  /**
   * `redeemed`: the purchase is the person's now, or already was. `expired`: the link is older than an hour. `alreadyRedeemed`: someone else redeemed it. `belongsToAnotherPerson`: the buyer signed in to an account, which keeps the purchase. `invalid`: the project has no such link, or nothing is left of the purchase.
   */
  readonly status: SdkRedemptionResultStatus;
  /**
   * The person with the access they have now; null unless redeemed.
   */
  readonly person: SdkPersonJsonEncoding | null;
  /**
   * What your server attached to the link; null unless redeemed.
   */
  readonly answers: Record<string, unknown> | null;
  /**
   * The buyer's email address with all but its first letters hidden, such as `a•••@e•••.com`; null unless expired and known.
   */
  readonly maskedEmail: string | null;
}

export type SdkLinksRedeem400 =
  | ApiSdkIdentityTokenRequiredErrorJsonEncoding
  | ApiSdkValidationErrorJsonEncoding;

export type SdkLinksRedeem401 =
  | ApiAuthenticationErrorJsonEncoding
  | ApiNotAuthenticatedErrorJsonEncoding
  | ApiSdkIdentityTokenInvalidErrorJsonEncoding;

export type SdkLinksRedeem500 = ApiSdkServiceErrorJsonEncoding | ApiAuthServiceErrorJsonEncoding;

export const make = (
  httpClient: HttpClient.HttpClient,
  options: {
    readonly transformClient?:
      | ((client: HttpClient.HttpClient) => Effect.Effect<HttpClient.HttpClient>)
      | undefined;
  } = {},
): VoidhashSdkClient => {
  const unexpectedStatus = (response: HttpClientResponse.HttpClientResponse) =>
    Effect.flatMap(
      Effect.orElseSucceed(response.json, () => "Unexpected status code"),
      (description) =>
        Effect.fail(
          new HttpClientError.HttpClientError({
            reason: new HttpClientError.StatusCodeError({
              request: response.request,
              response,
              description:
                typeof description === "string" ? description : JSON.stringify(description),
            }),
          }),
        ),
    );
  const withResponse: <A, E>(
    f: (response: HttpClientResponse.HttpClientResponse) => Effect.Effect<A, E>,
  ) => (request: HttpClientRequest.HttpClientRequest) => Effect.Effect<any, any> =
    options.transformClient
      ? (f) => (request) =>
          Effect.flatMap(
            Effect.flatMap(options.transformClient!(httpClient), (client) =>
              client.execute(request),
            ),
            f,
          )
      : (f) => (request) => Effect.flatMap(httpClient.execute(request), f);
  const decodeSuccess = <A>(response: HttpClientResponse.HttpClientResponse) =>
    response.json as Effect.Effect<A, HttpClientError.HttpClientError>;
  const decodeVoid = (_response: HttpClientResponse.HttpClientResponse) => Effect.void;
  const decodeError =
    <Tag extends string, E>(tag: Tag) =>
    (
      response: HttpClientResponse.HttpClientResponse,
    ): Effect.Effect<never, VoidhashSdkClientError<Tag, E> | HttpClientError.HttpClientError> =>
      Effect.flatMap(response.json as Effect.Effect<E, HttpClientError.HttpClientError>, (cause) =>
        Effect.fail(VoidhashSdkClientError(tag, cause, response)),
      );
  const onRequest = (successCodes: ReadonlyArray<string>, errorCodes?: Record<string, string>) => {
    const cases: any = { orElse: unexpectedStatus };
    for (const code of successCodes) {
      cases[code] = decodeSuccess;
    }
    if (errorCodes) {
      for (const [code, tag] of Object.entries(errorCodes)) {
        cases[code] = decodeError(tag);
      }
    }
    if (successCodes.length === 0) {
      cases["2xx"] = decodeVoid;
    }
    return withResponse(HttpClientResponse.matchStatus(cases) as any);
  };
  return {
    httpClient,
    sdkGetMeasurementConfig: (options) =>
      HttpClientRequest.get(`/api/v1/sdk/measurement-config`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options?.["x-client-locale"] ?? undefined,
          "x-client-version": options?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options?.["x-nonce"] ?? undefined,
          "x-observer-mode": options?.["x-observer-mode"] ?? undefined,
          "x-platform": options?.["x-platform"] ?? undefined,
          "x-platform-brand": options?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options?.["x-sdk"] ?? undefined,
          "x-sdk-version": options?.["x-sdk-version"] ?? undefined,
          "x-storefront": options?.["x-storefront"] ?? undefined,
        }),
        onRequest(["2xx"], {
          "400": "SdkGetMeasurementConfig400",
          "401": "SdkGetMeasurementConfig401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkGetMeasurementConfig500",
        }),
      ),
    sdkGetAttribution: (options) =>
      HttpClientRequest.get(`/api/v1/sdk/attribution`).pipe(
        HttpClientRequest.setUrlParams({ installId: options?.["installId"] as any }),
        HttpClientRequest.setHeaders({
          "x-distinct-id": options?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options?.["x-client-locale"] ?? undefined,
          "x-client-version": options?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options?.["x-nonce"] ?? undefined,
          "x-observer-mode": options?.["x-observer-mode"] ?? undefined,
          "x-platform": options?.["x-platform"] ?? undefined,
          "x-platform-brand": options?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options?.["x-sdk"] ?? undefined,
          "x-sdk-version": options?.["x-sdk-version"] ?? undefined,
          "x-storefront": options?.["x-storefront"] ?? undefined,
        }),
        onRequest(["2xx"], {
          "400": "SdkGetAttribution400",
          "401": "SdkGetAttribution401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkGetAttribution500",
        }),
      ),
    sdkGetPerson: (options) =>
      HttpClientRequest.get(`/api/v1/sdk/person`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options?.["x-client-locale"] ?? undefined,
          "x-client-version": options?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options?.["x-nonce"] ?? undefined,
          "x-observer-mode": options?.["x-observer-mode"] ?? undefined,
          "x-platform": options?.["x-platform"] ?? undefined,
          "x-platform-brand": options?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options?.["x-sdk"] ?? undefined,
          "x-sdk-version": options?.["x-sdk-version"] ?? undefined,
          "x-storefront": options?.["x-storefront"] ?? undefined,
        }),
        onRequest(["2xx"], {
          "400": "SdkGetPerson400",
          "401": "SdkGetPerson401",
          "404": "ApiSdkPersonNotFoundErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkGetPerson500",
        }),
      ),
    sdkIdentifyPerson: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/identify`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkIdentifyPerson400",
          "401": "SdkIdentifyPerson401",
          "404": "ApiSdkPersonNotFoundErrorJsonEncoding",
          "409": "ApiSdkPersonAlreadyIdentifiedErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkIdentifyPerson500",
        }),
      ),
    sdkSyncPersonAttributes: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/person/traits`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkSyncPersonAttributes400",
          "401": "SdkSyncPersonAttributes401",
          "404": "ApiSdkPersonNotFoundErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkSyncPersonAttributes500",
        }),
      ),
    sdkSyncTransaction: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/sync-transaction`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkSyncTransaction400",
          "401": "SdkSyncTransaction401",
          "422": "ApiSdkTransactionRejectedErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkSyncTransaction500",
        }),
      ),
    sdkSignPromotionalOffer: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/promotional-offer-signature`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkSignPromotionalOffer400",
          "401": "SdkSignPromotionalOffer401",
          "422": "ApiSdkPromotionalOfferUnavailableErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkSignPromotionalOffer500",
        }),
      ),
    sdkDevelopmentPurchase: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/development/purchase`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkDevelopmentPurchase400",
          "401": "SdkDevelopmentPurchase401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkDevelopmentPurchase500",
        }),
      ),
    sdkEvaluateFeatureFlags: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/evaluate-flags`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkEvaluateFeatureFlags400",
          "401": "SdkEvaluateFeatureFlags401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkEvaluateFeatureFlags500",
        }),
      ),
    sdkStartFlowPreview: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/flow-previews`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkStartFlowPreview400",
          "401": "SdkStartFlowPreview401",
          "403": "ApiActionForbiddenErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkStartFlowPreview500",
        }),
      ),
    sdkPollFlowPreview: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/flow-previews/poll`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkPollFlowPreview400",
          "401": "SdkPollFlowPreview401",
          "403": "ApiActionForbiddenErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkPollFlowPreview500",
        }),
      ),
    sdkResolvePaywall: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/resolve-paywall`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
          "x-ui-family": options.params?.["x-ui-family"] ?? undefined,
          "x-ui-features": options.params?.["x-ui-features"] ?? undefined,
          "x-ui-package-abi": options.params?.["x-ui-package-abi"] ?? undefined,
          "x-ui-package-flags": options.params?.["x-ui-package-flags"] ?? undefined,
          "x-ui-guest-abi": options.params?.["x-ui-guest-abi"] ?? undefined,
          "x-ui-draw-list": options.params?.["x-ui-draw-list"] ?? undefined,
          "x-ui-subject-generation": options.params?.["x-ui-subject-generation"] ?? undefined,
          "x-ui-native-components": options.params?.["x-ui-native-components"] ?? undefined,
          "x-ui-runtime-bridge": options.params?.["x-ui-runtime-bridge"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkResolvePaywall400",
          "401": "SdkResolvePaywall401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkResolvePaywall500",
        }),
      ),
    sdkGetSdkSchema: (options) =>
      HttpClientRequest.get(`/api/v1/sdk/schema`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options?.["x-client-locale"] ?? undefined,
          "x-client-version": options?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options?.["x-nonce"] ?? undefined,
          "x-observer-mode": options?.["x-observer-mode"] ?? undefined,
          "x-platform": options?.["x-platform"] ?? undefined,
          "x-platform-brand": options?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options?.["x-sdk"] ?? undefined,
          "x-sdk-version": options?.["x-sdk-version"] ?? undefined,
          "x-storefront": options?.["x-storefront"] ?? undefined,
        }),
        onRequest(["2xx"], {
          "400": "SdkGetSdkSchema400",
          "401": "SdkGetSdkSchema401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkGetSdkSchema500",
        }),
      ),
    sdkRegisterDevice: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/push-devices/register`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkRegisterDevice400",
          "401": "SdkRegisterDevice401",
          "403": "ApiActionForbiddenErrorJsonEncoding",
          "404": "ApiPushDeviceNotFoundErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkRegisterDevice500",
        }),
      ),
    sdkRefreshDevice: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/push-devices/refresh`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest([], {
          "400": "SdkRefreshDevice400",
          "401": "SdkRefreshDevice401",
          "403": "ApiActionForbiddenErrorJsonEncoding",
          "404": "ApiPushDeviceNotFoundErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkRefreshDevice500",
        }),
      ),
    sdkUnregisterDevice: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/push-devices/unregister`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest([], {
          "400": "SdkUnregisterDevice400",
          "401": "SdkUnregisterDevice401",
          "403": "ApiActionForbiddenErrorJsonEncoding",
          "404": "ApiPushDeviceNotFoundErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkUnregisterDevice500",
        }),
      ),
    sdkListPushTopics: (options) =>
      HttpClientRequest.get(`/api/v1/sdk/push-topics`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options?.["x-client-locale"] ?? undefined,
          "x-client-version": options?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options?.["x-nonce"] ?? undefined,
          "x-observer-mode": options?.["x-observer-mode"] ?? undefined,
          "x-platform": options?.["x-platform"] ?? undefined,
          "x-platform-brand": options?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options?.["x-sdk"] ?? undefined,
          "x-sdk-version": options?.["x-sdk-version"] ?? undefined,
          "x-storefront": options?.["x-storefront"] ?? undefined,
        }),
        onRequest(["2xx"], {
          "400": "SdkListPushTopics400",
          "401": "SdkListPushTopics401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkListPushTopics500",
        }),
      ),
    sdkSetPushTopic: (topicId, options) =>
      HttpClientRequest.put(`/api/v1/sdk/push-topics/${topicId}`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkSetPushTopic400",
          "401": "SdkSetPushTopic401",
          "404": "ApiPushTopicNotFoundErrorJsonEncoding",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkSetPushTopic500",
        }),
      ),
    sdkReportPushDeliveries: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/push-notifications/delivered`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest([], {
          "400": "SdkReportPushDeliveries400",
          "401": "SdkReportPushDeliveries401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkReportPushDeliveries500",
        }),
      ),
    sdkGetReferral: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/referral`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkGetReferral400",
          "401": "SdkGetReferral401",
          "404": "ApiSdkReferralProgramNotFoundErrorJsonEncoding",
          "422": "SdkGetReferral422",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkGetReferral500",
        }),
      ),
    sdkApplyReferralCode: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/referral/apply`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkApplyReferralCode400",
          "401": "SdkApplyReferralCode401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkApplyReferralCode500",
        }),
      ),
    sdkListInboxMessages: (options) =>
      HttpClientRequest.get(`/api/v1/sdk/inbox/messages`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options?.["x-client-locale"] ?? undefined,
          "x-client-version": options?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options?.["x-nonce"] ?? undefined,
          "x-observer-mode": options?.["x-observer-mode"] ?? undefined,
          "x-platform": options?.["x-platform"] ?? undefined,
          "x-platform-brand": options?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options?.["x-sdk"] ?? undefined,
          "x-sdk-version": options?.["x-sdk-version"] ?? undefined,
          "x-storefront": options?.["x-storefront"] ?? undefined,
        }),
        onRequest(["2xx"], {
          "400": "SdkListInboxMessages400",
          "401": "SdkListInboxMessages401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkListInboxMessages500",
        }),
      ),
    sdkChangeInbox: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/inbox/changes`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest([], {
          "400": "SdkChangeInbox400",
          "401": "SdkChangeInbox401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkChangeInbox500",
        }),
      ),
    sdkLinksResolve: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/links/resolve`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
          "x-ad-attribution-consent": options.params?.["x-ad-attribution-consent"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkLinksResolve400",
          "401": "SdkLinksResolve401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkLinksResolve500",
        }),
      ),
    sdkLinksClaim: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/links/claim`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
          "x-ad-attribution-consent": options.params?.["x-ad-attribution-consent"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkLinksClaim400",
          "401": "SdkLinksClaim401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkLinksClaim500",
        }),
      ),
    sdkLinksOpen: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/links/open`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
          "x-ad-attribution-consent": options.params?.["x-ad-attribution-consent"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkLinksOpen400",
          "401": "SdkLinksOpen401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkLinksOpen500",
        }),
      ),
    sdkLinksCreate: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/links`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkLinksCreate400",
          "401": "SdkLinksCreate401",
          "422": "SdkLinksCreate422",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkLinksCreate500",
        }),
      ),
    sdkLinksRedeem: (options) =>
      HttpClientRequest.post(`/api/v1/sdk/links/redeem`).pipe(
        HttpClientRequest.setHeaders({
          "x-distinct-id": options.params?.["x-distinct-id"] ?? undefined,
          "x-distinct-id-encoding": options.params?.["x-distinct-id-encoding"] ?? undefined,
          "x-identity-token": options.params?.["x-identity-token"] ?? undefined,
          "x-publishable-key": options.params?.["x-publishable-key"] ?? undefined,
          "x-client-bundle-id": options.params?.["x-client-bundle-id"] ?? undefined,
          "x-client-locale": options.params?.["x-client-locale"] ?? undefined,
          "x-client-version": options.params?.["x-client-version"] ?? undefined,
          "x-is-backgrounded": options.params?.["x-is-backgrounded"] ?? undefined,
          "x-is-debug-build": options.params?.["x-is-debug-build"] ?? undefined,
          "x-nonce": options.params?.["x-nonce"] ?? undefined,
          "x-observer-mode": options.params?.["x-observer-mode"] ?? undefined,
          "x-platform": options.params?.["x-platform"] ?? undefined,
          "x-platform-brand": options.params?.["x-platform-brand"] ?? undefined,
          "x-platform-device": options.params?.["x-platform-device"] ?? undefined,
          "x-platform-flavor": options.params?.["x-platform-flavor"] ?? undefined,
          "x-platform-flavor-version": options.params?.["x-platform-flavor-version"] ?? undefined,
          "x-platform-version": options.params?.["x-platform-version"] ?? undefined,
          "x-preferred-locales": options.params?.["x-preferred-locales"] ?? undefined,
          "x-sdk": options.params?.["x-sdk"] ?? undefined,
          "x-sdk-version": options.params?.["x-sdk-version"] ?? undefined,
          "x-storefront": options.params?.["x-storefront"] ?? undefined,
        }),
        HttpClientRequest.bodyJsonUnsafe(options.payload),
        onRequest(["2xx"], {
          "400": "SdkLinksRedeem400",
          "401": "SdkLinksRedeem401",
          "429": "ApiSdkRateLimitedErrorJsonEncoding",
          "500": "SdkLinksRedeem500",
        }),
      ),
  };
};

export interface VoidhashSdkClient {
  readonly httpClient: HttpClient.HttpClient;
  /**
   * Reads the SDK's measurement configuration before asking install sources.
   */
  readonly sdkGetMeasurementConfig: (
    options: SdkGetMeasurementConfigParams,
  ) => Effect.Effect<
    SdkMeasurementConfig,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkGetMeasurementConfig400", SdkGetMeasurementConfig400>
    | VoidhashSdkClientError<"SdkGetMeasurementConfig401", SdkGetMeasurementConfig401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkGetMeasurementConfig500", SdkGetMeasurementConfig500>
  >;
  /**
   * Reads the caller's installation. An unknown install or one belonging to anyone else is pending.
   */
  readonly sdkGetAttribution: (
    options: SdkGetAttributionParams,
  ) => Effect.Effect<
    SdkInstallAttribution,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkGetAttribution400", SdkGetAttribution400>
    | VoidhashSdkClientError<"SdkGetAttribution401", SdkGetAttribution401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkGetAttribution500", SdkGetAttribution500>
  >;
  /**
   * Reads the person `x-distinct-id` names, with the perks they can use and their subscriptions and purchases. Fails with `Api/SdkPersonNotFoundError` when no person has the distinct id. The SDKs call the client API for you; prefer them.
   */
  readonly sdkGetPerson: (
    options: SdkGetPersonParams,
  ) => Effect.Effect<
    SdkPersonJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkGetPerson400", SdkGetPerson400>
    | VoidhashSdkClientError<"SdkGetPerson401", SdkGetPerson401>
    | VoidhashSdkClientError<
        "ApiSdkPersonNotFoundErrorJsonEncoding",
        ApiSdkPersonNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkGetPerson500", SdkGetPerson500>
  >;
  /**
   * Identifies the anonymous person `x-distinct-id` names as `distinctId`, your id for the user, merging the two, and returns the identified person. From an identified distinct id it merges nothing and returns the person `distinctId` names, or fails with `Api/SdkPersonNotFoundError` when there is none. Fails with `Api/SdkPersonAlreadyIdentifiedError` when `distinctId` belongs to another identified person.
   */
  readonly sdkIdentifyPerson: (options: {
    readonly params: SdkIdentifyPersonParams;
    readonly payload: SdkIdentifyBodyJsonEncoding;
  }) => Effect.Effect<
    SdkPersonJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkIdentifyPerson400", SdkIdentifyPerson400>
    | VoidhashSdkClientError<"SdkIdentifyPerson401", SdkIdentifyPerson401>
    | VoidhashSdkClientError<
        "ApiSdkPersonNotFoundErrorJsonEncoding",
        ApiSdkPersonNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkPersonAlreadyIdentifiedErrorJsonEncoding",
        ApiSdkPersonAlreadyIdentifiedErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkIdentifyPerson500", SdkIdentifyPerson500>
  >;
  /**
   * Writes the email, name and traits of the person `x-distinct-id` names, or applies `operations` to them, and returns the person. A retried write with the same `clientEventId`, or `operations` with the same `operationId`, are applied once. Fails with `Api/SdkValidationError` for `operations` that break a limit or do not fit what the person holds, and changes nothing then.
   */
  readonly sdkSyncPersonAttributes: (options: {
    readonly params: SdkSyncPersonAttributesParams;
    readonly payload: SdkSyncPersonAttributesBodyJsonEncoding;
  }) => Effect.Effect<
    SdkPersonJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkSyncPersonAttributes400", SdkSyncPersonAttributes400>
    | VoidhashSdkClientError<"SdkSyncPersonAttributes401", SdkSyncPersonAttributes401>
    | VoidhashSdkClientError<
        "ApiSdkPersonNotFoundErrorJsonEncoding",
        ApiSdkPersonNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkSyncPersonAttributes500", SdkSyncPersonAttributes500>
  >;
  /**
   * Reports a store transaction from the device. Voidhash verifies it with the store, records the purchase and grants its perks. One client address may send 300 a minute per project; past that the answer is 429 with a `Retry-After` header. Fails with `Api/SdkTransactionRejectedError` when the store can never accept the transaction as sent.
   */
  readonly sdkSyncTransaction: (options: {
    readonly params: SdkSyncTransactionParams;
    readonly payload: SdkSyncTransactionRequest;
  }) => Effect.Effect<
    SdkSyncTransactionResponseJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkSyncTransaction400", SdkSyncTransaction400>
    | VoidhashSdkClientError<"SdkSyncTransaction401", SdkSyncTransaction401>
    | VoidhashSdkClientError<
        "ApiSdkTransactionRejectedErrorJsonEncoding",
        ApiSdkTransactionRejectedErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkSyncTransaction500", SdkSyncTransaction500>
  >;
  /**
   * Signs an App Store promotional offer for the person, so the app can buy the product at the offer's price. Fails with `Api/SdkPromotionalOfferUnavailableError` when the App Store is not set up for the app or the product's mapping lists no such offer; do not sell the product at its regular price instead.
   */
  readonly sdkSignPromotionalOffer: (options: {
    readonly params: SdkSignPromotionalOfferParams;
    readonly payload: SdkPromotionalOfferSignatureBodyJsonEncoding;
  }) => Effect.Effect<
    SdkPromotionalOfferSignatureJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkSignPromotionalOffer400", SdkSignPromotionalOffer400>
    | VoidhashSdkClientError<"SdkSignPromotionalOffer401", SdkSignPromotionalOffer401>
    | VoidhashSdkClientError<
        "ApiSdkPromotionalOfferUnavailableErrorJsonEncoding",
        ApiSdkPromotionalOfferUnavailableErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkSignPromotionalOffer500", SdkSignPromotionalOffer500>
  >;
  /**
   * Records a simulated purchase from a debug build in development mode, at the product's development price, as a test purchase. Use the test publishable key.
   */
  readonly sdkDevelopmentPurchase: (options: {
    readonly params: SdkDevelopmentPurchaseParams;
    readonly payload: SdkDevelopmentPurchaseBodyJsonEncoding;
  }) => Effect.Effect<
    SdkDevelopmentPurchaseResponseJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkDevelopmentPurchase400", SdkDevelopmentPurchase400>
    | VoidhashSdkClientError<"SdkDevelopmentPurchase401", SdkDevelopmentPurchase401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkDevelopmentPurchase500", SdkDevelopmentPurchase500>
  >;
  /**
   * Evaluates feature flags for the person `x-distinct-id` names: whether each flag is on, its variant and its value (`payload`).
   */
  readonly sdkEvaluateFeatureFlags: (options: {
    readonly params: SdkEvaluateFeatureFlagsParams;
    readonly payload: EvaluateFeatureFlagsBodyJsonEncoding;
  }) => Effect.Effect<
    SdkFeatureFlagsResponseJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkEvaluateFeatureFlags400", SdkEvaluateFeatureFlags400>
    | VoidhashSdkClientError<"SdkEvaluateFeatureFlags401", SdkEvaluateFeatureFlags401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkEvaluateFeatureFlags500", SdkEvaluateFeatureFlags500>
  >;
  /**
   * Opens a temporary device preview. Enter the returned code in Studio to send a build of this project.
   */
  readonly sdkStartFlowPreview: (options: {
    readonly params: SdkStartFlowPreviewParams;
    readonly payload: SdkStartFlowPreviewBody;
  }) => Effect.Effect<
    SdkFlowPreviewSession,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkStartFlowPreview400", SdkStartFlowPreview400>
    | VoidhashSdkClientError<"SdkStartFlowPreview401", SdkStartFlowPreview401>
    | VoidhashSdkClientError<
        "ApiActionForbiddenErrorJsonEncoding",
        ApiActionForbiddenErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkStartFlowPreview500", SdkStartFlowPreview500>
  >;
  /**
   * Checks a device's private preview session for a new build, or ends the session. Poll only while the preview is open.
   */
  readonly sdkPollFlowPreview: (options: {
    readonly params: SdkPollFlowPreviewParams;
    readonly payload: SdkPollFlowPreviewBody;
  }) => Effect.Effect<
    SdkFlowPreviewUpdate,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkPollFlowPreview400", SdkPollFlowPreview400>
    | VoidhashSdkClientError<"SdkPollFlowPreview401", SdkPollFlowPreview401>
    | VoidhashSdkClientError<
        "ApiActionForbiddenErrorJsonEncoding",
        ApiActionForbiddenErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkPollFlowPreview500", SdkPollFlowPreview500>
  >;
  /**
   * Resolves what a paywall location shows the person: the paywall and its deployed build (`paywallRelease`), with where to download it. Requires a publishable key, a fresh x-nonce and a complete installation report. Answers null without a compatible, approved build and signed assignment for this app.
   */
  readonly sdkResolvePaywall: (options: {
    readonly params: SdkResolvePaywallParams;
    readonly payload: SdkResolvePaywallBodyJsonEncoding;
  }) => Effect.Effect<
    SdkResolvePaywall200,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkResolvePaywall400", SdkResolvePaywall400>
    | VoidhashSdkClientError<"SdkResolvePaywall401", SdkResolvePaywall401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkResolvePaywall500", SdkResolvePaywall500>
  >;
  /**
   * Reads the project's products, perks and locations, keyed by slug, in the shape the SDKs use, with the schema's version. The `ETag` is a `sha256:<hex>` hash of the response, which changes with anything in it, including the products' ids, which the version leaves out. Answers `304` without a body when `If-None-Match` names the current `ETag`. `schema.get` serves the same schema to the management API.
   */
  readonly sdkGetSdkSchema: (
    options: SdkGetSdkSchemaParams,
  ) => Effect.Effect<
    SdkSchemaJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkGetSdkSchema400", SdkGetSdkSchema400>
    | VoidhashSdkClientError<"SdkGetSdkSchema401", SdkGetSdkSchema401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkGetSdkSchema500", SdkGetSdkSchema500>
  >;
  /**
   * Registers the device's push credential for the person `x-distinct-id` names, creating an anonymous person when there is none, and returns the device's id. Fails with `Api/ActionForbiddenError` when push notifications are not turned on for the team.
   */
  readonly sdkRegisterDevice: (options: {
    readonly params: SdkRegisterDeviceParams;
    readonly payload: RegisterDeviceBodyJsonEncoding;
  }) => Effect.Effect<
    RegisterDeviceResponseJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkRegisterDevice400", SdkRegisterDevice400>
    | VoidhashSdkClientError<"SdkRegisterDevice401", SdkRegisterDevice401>
    | VoidhashSdkClientError<
        "ApiActionForbiddenErrorJsonEncoding",
        ApiActionForbiddenErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiPushDeviceNotFoundErrorJsonEncoding",
        ApiPushDeviceNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkRegisterDevice500", SdkRegisterDevice500>
  >;
  /**
   * Replaces the push credential of a device the person registered, keeping its id. Fails with `Api/PushDeviceNotFoundError` when the id is unknown or another person's.
   */
  readonly sdkRefreshDevice: (options: {
    readonly params: SdkRefreshDeviceParams;
    readonly payload: RefreshDeviceBodyJsonEncoding;
  }) => Effect.Effect<
    void,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkRefreshDevice400", SdkRefreshDevice400>
    | VoidhashSdkClientError<"SdkRefreshDevice401", SdkRefreshDevice401>
    | VoidhashSdkClientError<
        "ApiActionForbiddenErrorJsonEncoding",
        ApiActionForbiddenErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiPushDeviceNotFoundErrorJsonEncoding",
        ApiPushDeviceNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkRefreshDevice500", SdkRefreshDevice500>
  >;
  /**
   * Stops push notifications to a device the person registered. Fails with `Api/PushDeviceNotFoundError` when the id is unknown or another person's.
   */
  readonly sdkUnregisterDevice: (options: {
    readonly params: SdkUnregisterDeviceParams;
    readonly payload: UnregisterDeviceBodyJsonEncoding;
  }) => Effect.Effect<
    void,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkUnregisterDevice400", SdkUnregisterDevice400>
    | VoidhashSdkClientError<"SdkUnregisterDevice401", SdkUnregisterDevice401>
    | VoidhashSdkClientError<
        "ApiActionForbiddenErrorJsonEncoding",
        ApiActionForbiddenErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiPushDeviceNotFoundErrorJsonEncoding",
        ApiPushDeviceNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkUnregisterDevice500", SdkUnregisterDevice500>
  >;
  /**
   * Lists what the app's push notifications can be about, and which of it the person `x-distinct-id` names gets. Someone who never chose has each topic's default, and so has someone Voidhash doesn't know yet.
   */
  readonly sdkListPushTopics: (
    options: SdkListPushTopicsParams,
  ) => Effect.Effect<
    SdkPushTopicsResponseJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkListPushTopics400", SdkListPushTopics400>
    | VoidhashSdkClientError<"SdkListPushTopics401", SdkListPushTopics401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkListPushTopics500", SdkListPushTopics500>
  >;
  /**
   * Subscribes the person `x-distinct-id` names to a push topic or unsubscribes them, creating an anonymous person when there is none, and returns the topic as they have it now. Repeating a choice is safe. The latest choice counts, by `chosenAt`, so one a device reports late does not undo a newer one. Fails with `Api/PushTopicNotFoundError` when the app has no such topic or it is archived.
   */
  readonly sdkSetPushTopic: (
    topicId: string,
    options: {
      readonly params: SdkSetPushTopicParams;
      readonly payload: SdkSetPushTopicBodyJsonEncoding;
    },
  ) => Effect.Effect<
    SdkPushTopicJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkSetPushTopic400", SdkSetPushTopic400>
    | VoidhashSdkClientError<"SdkSetPushTopic401", SdkSetPushTopic401>
    | VoidhashSdkClientError<
        "ApiPushTopicNotFoundErrorJsonEncoding",
        ApiPushTopicNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkSetPushTopic500", SdkSetPushTopic500>
  >;
  /**
   * Reports that the device got push notifications, by the delivery ids in their data. Repeating a report is safe, and it can come late and in any order: each delivery counts once. Ids the app has no such delivery for are ignored, and so is the whole report while the person has not agreed to analytics.
   */
  readonly sdkReportPushDeliveries: (options: {
    readonly params: SdkReportPushDeliveriesParams;
    readonly payload: SdkReportPushDeliveriesBodyJsonEncoding;
  }) => Effect.Effect<
    void,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkReportPushDeliveries400", SdkReportPushDeliveries400>
    | VoidhashSdkClientError<"SdkReportPushDeliveries401", SdkReportPushDeliveries401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkReportPushDeliveries500", SdkReportPushDeliveries500>
  >;
  /**
   * Returns the invite link and code of the person `x-distinct-id` names in a referral program, made on the first request and the same ever after, with how many friends joined and the person's own rewards. Fails with `Api/SdkReferralProgramNotFoundError` when the app has no such program or it is off.
   */
  readonly sdkGetReferral: (options: {
    readonly params: SdkGetReferralParams;
    readonly payload: SdkReferralBodyJsonEncoding;
  }) => Effect.Effect<
    SdkReferralJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkGetReferral400", SdkGetReferral400>
    | VoidhashSdkClientError<"SdkGetReferral401", SdkGetReferral401>
    | VoidhashSdkClientError<
        "ApiSdkReferralProgramNotFoundErrorJsonEncoding",
        ApiSdkReferralProgramNotFoundErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkGetReferral422", SdkGetReferral422>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkGetReferral500", SdkGetReferral500>
  >;
  /**
   * Has the person `x-distinct-id` names join with the referral code a friend gave them. A code that does not count is an answer, not an error. Sending it again answers the same. Attempts are limited by person, address and app, and refused with `Api/SdkRateLimitedError` and `Retry-After`.
   */
  readonly sdkApplyReferralCode: (options: {
    readonly params: SdkApplyReferralCodeParams;
    readonly payload: SdkApplyReferralCodeBodyJsonEncoding;
  }) => Effect.Effect<
    SdkReferralCodeResultJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkApplyReferralCode400", SdkApplyReferralCode400>
    | VoidhashSdkClientError<"SdkApplyReferralCode401", SdkApplyReferralCode401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkApplyReferralCode500", SdkApplyReferralCode500>
  >;
  /**
   * Lists the messages in the inbox of the person `x-distinct-id` names, with what each says in their device's language. Someone Voidhash doesn't know yet has none. Messages sent with a key of the other environment are left out.
   */
  readonly sdkListInboxMessages: (
    options: SdkListInboxMessagesParams,
  ) => Effect.Effect<
    SdkInboxResponseJsonEncoding,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkListInboxMessages400", SdkListInboxMessages400>
    | VoidhashSdkClientError<"SdkListInboxMessages401", SdkListInboxMessages401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkListInboxMessages500", SdkListInboxMessages500>
  >;
  /**
   * Marks messages of the person `x-distinct-id` names read and deletes others, on all their devices. Repeating a change is safe, and it can come late and in any order. Ids of messages that aren't in the person's inbox are ignored.
   */
  readonly sdkChangeInbox: (options: {
    readonly params: SdkChangeInboxParams;
    readonly payload: SdkChangeInboxBodyJsonEncoding;
  }) => Effect.Effect<
    void,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkChangeInbox400", SdkChangeInbox400>
    | VoidhashSdkClientError<"SdkChangeInbox401", SdkChangeInbox401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkChangeInbox500", SdkChangeInbox500>
  >;
  /**
   * Resolves a short link opened directly by the app.
   */
  readonly sdkLinksResolve: (options: {
    readonly params: SdkLinksResolveParams;
    readonly payload: SdkLinksResolveRequest;
  }) => Effect.Effect<
    SdkLinkResult,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkLinksResolve400", SdkLinksResolve400>
    | VoidhashSdkClientError<"SdkLinksResolve401", SdkLinksResolve401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkLinksResolve500", SdkLinksResolve500>
  >;
  /**
   * Claims a deferred link once with attribution consent. Only this installation can repeat the claim.
   */
  readonly sdkLinksClaim: (options: {
    readonly params: SdkLinksClaimParams;
    readonly payload: SdkLinksClaimRequest;
  }) => Effect.Effect<
    SdkLinkResult,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkLinksClaim400", SdkLinksClaim400>
    | VoidhashSdkClientError<"SdkLinksClaim401", SdkLinksClaim401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkLinksClaim500", SdkLinksClaim500>
  >;
  /**
   * Reports that an ad's own link, which is not one of the project's short links, opened the app. Credits the ad with bringing the person back when they already had it.
   */
  readonly sdkLinksOpen: (options: {
    readonly params: SdkLinksOpenParams;
    readonly payload: SdkLinksOpenRequest;
  }) => Effect.Effect<
    SdkLinkOpenResult,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkLinksOpen400", SdkLinksOpen400>
    | VoidhashSdkClientError<"SdkLinksOpen401", SdkLinksOpen401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkLinksOpen500", SdkLinksOpen500>
  >;
  /**
   * Creates a short link for the person using the app. The same person asking for the same link gets the one they have. Fields beyond these, such as an ad network or a destination, are refused.
   */
  readonly sdkLinksCreate: (options: {
    readonly params: SdkLinksCreateParams;
    readonly payload: SdkCreateLinkInput;
  }) => Effect.Effect<
    SdkCreatedLink,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkLinksCreate400", SdkLinksCreate400>
    | VoidhashSdkClientError<"SdkLinksCreate401", SdkLinksCreate401>
    | VoidhashSdkClientError<"SdkLinksCreate422", SdkLinksCreate422>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkLinksCreate500", SdkLinksCreate500>
  >;
  /**
   * Redeems a one-time link to a web purchase for the person using the app. The first person to redeem it gets the purchase; asking again as that person answers the same.
   */
  readonly sdkLinksRedeem: (options: {
    readonly params: SdkLinksRedeemParams;
    readonly payload: SdkLinksRedeemRequest;
  }) => Effect.Effect<
    SdkRedemptionResult,
    | HttpClientError.HttpClientError
    | VoidhashSdkClientError<"SdkLinksRedeem400", SdkLinksRedeem400>
    | VoidhashSdkClientError<"SdkLinksRedeem401", SdkLinksRedeem401>
    | VoidhashSdkClientError<
        "ApiSdkRateLimitedErrorJsonEncoding",
        ApiSdkRateLimitedErrorJsonEncoding
      >
    | VoidhashSdkClientError<"SdkLinksRedeem500", SdkLinksRedeem500>
  >;
}

export interface VoidhashSdkClientError<Tag extends string, E> extends Error {
  readonly _tag: Tag;
  readonly request: HttpClientRequest.HttpClientRequest;
  readonly response: HttpClientResponse.HttpClientResponse;
  readonly data: E;
  readonly message: string;
}

class VoidhashSdkClientErrorImpl extends Data.Error<{
  _tag: string;
  data: any;
  message: string;
  request: HttpClientRequest.HttpClientRequest;
  response: HttpClientResponse.HttpClientResponse;
}> {
  name = "VoidhashSdkClientError";
}

export const VoidhashSdkClientError = <Tag extends string, E>(
  tag: Tag,
  data: E,
  response: HttpClientResponse.HttpClientResponse,
): VoidhashSdkClientError<Tag, E> =>
  new VoidhashSdkClientErrorImpl({
    _tag: tag,
    data,
    message: JSON.stringify(data),
    response,
    request: response.request,
  }) as any;
