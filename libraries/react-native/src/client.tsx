import { Result } from "better-result";
import * as Arr from "effect/Array";
import * as MutableHashMap from "effect/MutableHashMap";
import * as MutableHashSet from "effect/MutableHashSet";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as R from "effect/Record";
import * as EffectResult from "effect/Result";
import * as Schema from "effect/Schema";
import type { AtomRegistry } from "effect/reactivity";

import {
  AUTOMATIC_EVENTS,
  PUSH_SEND_ID_DATA_KEY,
  PUSH_SEND_ID_PROPERTY,
  SCREEN_PROPERTIES,
} from "./core/analytics/constants";
import {
  type AnalyticsEventName,
  type AnalyticsEventProperties,
  type AnalyticsEventTimer,
  type CaptureOptions,
  createEventTimer,
  type EventPropertiesOptions,
  type NativeEventsOptions,
  resolveEventTime,
  type VoidhashAnalyticsEvent,
  type VoidhashBeforeSend,
} from "./core/analytics/events";
import { toJsonSafeProperties } from "./core/analytics/json-safe";
import { buildCacheNamespace } from "./core/caching/namespace";
import { SDK_VERSION } from "./core/constants";
import {
  makeDiagnosticEmitter,
  type VoidhashDiagnostic,
  type VoidhashDiagnosticHandler,
} from "./core/diagnostics/diagnostics";
import type {
  AppStorePurchaseIntent,
  AppStoreSubscriptionStatus,
  AppTransaction,
  RefundRequestStatus,
} from "./core/entities/app-store";
import type {
  GooglePlayBillingFeature,
  GooglePlayInAppMessageResult,
} from "./core/entities/google-play";
import type {
  InstallAttribution,
  DeepLink,
  AdRevenue,
  PushProvider,
  ConversionValue,
  ConversionValueOptions,
  TrackingAuthorizationStatus,
} from "./core/entities/measurement";
import type { CreateLinkOptions, VoidhashLink } from "./core/entities/links";
import type { Referral, ReferralCodeAnswer } from "./core/entities/referrals";
import type { RedemptionResult } from "./core/entities/redemptions";
import { errorReporters } from "./core/errors/client-reporters";
import {
  ERROR_EVENT,
  type ErrorReporter,
  makeErrorReporter,
  type VoidhashCaptureErrorOptions,
  type VoidhashErrorsOptions as UnhandledErrorsOptions,
} from "./core/errors/error-reporter";
import { observeUnhandledErrors } from "./core/errors/unhandled-errors";
import type { VoidhashHost } from "./client-host";
import type {
  IdentityTokenCallbacks,
  IdentityTokenFailure,
  VoidhashIdentityTokenProvider,
} from "./core/identity/identity-tokens";
import type { EntitlementGrant, Person } from "./core/entities/person";
import type {
  Offer,
  OfferKind,
  Product,
  ProductsForSlugs,
  SubscriptionReplacement,
  SubscriptionReplacementMode,
} from "./core/entities/product";
import {
  fromReportedTransaction,
  type StoreReport,
  type StoreTransaction,
} from "./core/entities/reported-transaction";
import type { Transaction, TransactionUpdate } from "./core/entities/transaction";
import type {
  FeatureFlagContext,
  FeatureFlagDefault,
  FeatureFlagReadOptions,
  FeatureFlagsResult,
  Group,
  GroupProperties,
  GroupPropertyValue,
  Groups,
  PersonAttributes,
  PersonOperations,
  ResolvedFlow,
  SdkFeatureFlag,
} from "./core/facade-types";
import { type InboxMessage, type VoidhashInbox, makeInbox } from "./core/inbox/inbox";
import type { Topic } from "./core/push-topics";
import {
  type FlowCapability,
  flowError,
  type FlowResult,
  type FlowLoading,
  type FlowRuntime,
  type PresentFlowArguments,
  type PresentFlowOptions,
} from "./core/flows/flows";
import {
  makeNativeClientAdapter,
  type NativeClientAdapter,
  type NativeClientPort,
} from "./core/native/native-client";
import { makePush, type PushOpened, type VoidhashPush } from "./core/push/push";
import { isFeatureFlagDefault } from "./core/feature-flag-default";
import { invalidPersonAttributes, invalidPersonOperations } from "./core/person-attributes";
import { clientRunAtom, schemaAtom } from "./core/reactivity/client-state";
import type {
  FeatureFlagKey,
  FeatureFlagValue,
  FlowInput,
  FlowValues,
  LocationSlug,
  PerkSlug,
  ProductSlug,
} from "./core/schema/registry";
import { RuntimeSchemaValue, type RuntimeSchema } from "./core/schema/runtime";
import {
  createScreenTracker,
  type ScreenTracker,
  type ScreenView,
} from "./core/screens/screen-tracker";
import { type ConsentChoices, invalidConsent, splitConsent } from "./core/consent";
import {
  type AdAttributionConsent,
  type AnalyticsConsent,
  type AnalyticsWhilePending,
  isAdAttributionConsent,
  isAnalyticsConsent,
} from "./core/sdk-configuration";
import {
  ConsentNotStoredError,
  InvalidArgumentError,
  NotInitializedError,
  PurchaseInProgressError,
  ReadOnlyModePurchaseNotAllowedError,
  UnsupportedPlatformError,
  VoidhashError,
} from "./errors";
import type {
  NativeClientConfiguration,
  NativePurchaseOptions,
  NativeReportedTransaction,
  NativeSubscriptionReplacement,
} from "./specs/VoidhashNativeClient.nitro";

export type {
  FeatureFlagContext,
  FeatureFlagDefault,
  FeatureFlagReadOptions,
  FeatureFlagsResult,
  Group,
  GroupProperties,
  GroupPropertyValue,
  Groups,
  PersonAttributes,
  PersonOperations,
  ResolvedFlow,
  SdkFeatureFlag,
};

/**
 * The native flow module as earlier releases drove it from JavaScript.
 * @deprecated No longer used: the native client presents flows itself. Kept
 * so code that imports the type still compiles; removed in a future release.
 */
export interface VoidhashFlowsPort {
  readonly isRendererAvailable: boolean;
  engineCapabilities?(): string;
  present(
    requestJson: string,
    purchase: (productId: string, offerId: string) => Promise<void>,
    restore: () => Promise<void>,
    setAttribute: (name: string, valueJson: string) => Promise<void>,
    loadState: (key: string) => Promise<string>,
    saveState: (key: string, variablesJson: string) => Promise<void>,
    clearState: (key: string) => Promise<void>,
    track: (name: string, propertiesJson: string) => void,
    screen: (name: string, propertiesJson: string) => void,
  ): Promise<string>;
  preload(requestJson: string): Promise<void>;
  dismiss(): Promise<void>;
}

/**
 * A reachability source as the `connectivity` option took it: a subscribe
 * function returning an unsubscribe callback.
 */
export interface ConnectivityPort {
  readonly subscribe: (listener: (online: boolean) => void) => () => void;
}

/** Controls the built-in `$screen` event. */
export interface ScreenTrackingOptions {
  /** Default `true`. `false` makes every integration and `screen()` a no-op. */
  enabled?: boolean;
  /** Default `false`. Adds `$screen_params` (route params, string-coerced, max 20 keys). */
  includeParams?: boolean;
  /**
   * Rewrites or drops a screen before capture. Return `null` to skip it. A
   * throw, or a result whose `identity`, `name` or `path` is not a string,
   * tracks the screen unmapped and is reported as `HOST_CALLBACK_FAILED`.
   */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK option consumed by non-Effect app code; `null` is the documented "drop this screen" answer and mirrors the iOS and Android SDKs.
  mapScreen?: (view: ScreenView) => ScreenView | null;
}

/** How feature flag reads behave before Voidhash has answered them. */
export interface FeatureFlagsOptions {
  /**
   * What a flag reads as while it has no evaluated value: before its first
   * evaluation arrives, and when Voidhash cannot be reached and nothing is
   * cached. The hooks answer it, on a disabled client too, and
   * `getFeatureFlags()` answers it for each requested key that has one: a flag
   * without a variant, or on with the variant the default names. Flags without
   * a default read as `false`. Use `true` for a flag whose feature must stay on
   * when Voidhash is unreachable.
   */
  readonly defaults?: Readonly<Record<string, FeatureFlagDefault>>;
  /**
   * How long a flag read with nothing cached waits for Voidhash before it
   * answers with no flags, in milliseconds (default 2000). The evaluation
   * carries on in the background, and the hooks update when it lands. A
   * cached value never waits more than 500 ms. A request gives up after 10
   * seconds, so a longer wait ends there.
   */
  readonly maxWaitMs?: number;
}

/** Which errors the SDK reports by itself. `client.captureError()` works without any of it. */
export interface VoidhashErrorsOptions extends UnhandledErrorsOptions {
  /**
   * Adds the stack the system recorded to `$app_crashed`, which groups crashes into issues
   * (default `false`). Read at a later launch from MetricKit on iOS and from the exit reasons
   * Android 11 and later keep: the SDK installs no crash handler, so it runs beside other crash
   * reporters.
   */
  readonly crashReports?: boolean;
}

export interface VoidhashClientOptions {
  /**
   * The end user's consent to usage analytics (default `"granted"`). While it
   * is `"denied"` or `"pending"`, the SDK sends no custom events, screens,
   * lifecycle events or paywall impressions. Install measurement follows
   * `adAttributionConsent` when set. Identity, groups and person attributes
   * work independently, except for agreements to ad sharing and personalization.
   * Purchases, restores, entitlements, feature flags and paywalls work as usual.
   * A consent set later with `client.setAnalyticsConsent()` is stored on the
   * device and takes precedence over this option on the next launch.
   */
  analyticsConsent?: AnalyticsConsent;
  /**
   * What happens to analytics captured while consent is `"pending"` (default
   * `"drop"`). `"buffer"` holds up to 100 events in memory, with the time
   * each happened, and records them once consent is granted; a denial
   * discards them. Nothing is sent or stored while they are held. Person
   * attributes and groups are never held: they are sent whatever the consent.
   */
  analyticsWhilePending?: AnalyticsWhilePending;
  /**
   * `true` makes `identify()` grant a `"pending"` consent, for apps whose
   * sign-in accepts their terms (default `false`). A `"denied"` consent is
   * never overridden. `signOut()` and `reset()` send what was recorded and
   * return that consent to `"pending"`; a consent set with
   * `setAnalyticsConsent()` is the app's own decision and stays.
   */
  grantConsentOnIdentify?: boolean;
  /**
   * Captures `$app_installed`, `$app_updated`, `$app_opened`,
   * `$app_backgrounded`, `$app_became_active`, `$app_crashed` and `$sign_out`
   * automatically (default `true`). Turn it off when the app reports these
   * events itself.
   */
  automaticLifecycleEvents?: boolean;
  /**
   * Runs on every event your app records from JavaScript, before the SDK stores it: the ones you
   * capture, `$screen`, and the `$push_opened` of `trackPushOpened()`. It returns the event, with
   * its `properties` changed if it likes, or `null` to drop it. A list runs in order, and the first
   * `null` drops the event. A function that throws, or returns something else, drops it too, and is
   * reported as `BEFORE_SEND_FAILED`.
   *
   * It runs inside `capture()`, so keep it quick. The properties set with `setEventProperties()`
   * and the device properties are added after it. It never sees the events the native SDK records
   * itself, which it does before JavaScript runs: app lifecycle, crashes, opened links, taps on
   * notifications, ad revenue, and what flows report. {@link nativeEvents} filters those.
   * Purchases, receipts, entitlements, `identify()`, person attributes, groups, consent and install
   * measurement are not events it could stop.
   */
  beforeSend?: VoidhashBeforeSend | ReadonlyArray<VoidhashBeforeSend>;
  /**
   * Which of the events the native SDK records itself are kept, and with which properties, by
   * name: app lifecycle, crashes, `$sign_out`, opened links, taps on notifications, ad revenue,
   * and what flows report. In effect before the first of them. It needs a native build of the app
   * with this version of the SDK; an over-the-air update onto an older one leaves these events as
   * they are. Events your app records go through {@link beforeSend} instead.
   */
  nativeEvents?: NativeEventsOptions;
  /**
   * Reports errors nothing in the app handled, and what the system recorded of crashes; each off
   * by default. They need analytics consent like any event. Error handlers the app or another tool
   * has keep running; of promise rejections Hermes tells only one tool, so this replaces another's.
   * See https://voidhash.com/docs/guides/error-tracking.
   */
  errors?: VoidhashErrorsOptions;
  baseUrl?: string;
  debug?: boolean;
  /** Enables isolated test purchases in debug builds. Release builds always ignore this option. */
  dev?: boolean;
  distinctId?: string;
  /**
   * Reads which ad brought this install and records it on the person as a
   * touch (default `true`): Apple Ads on iOS, the Google Play install referrer
   * and, with `metaAppId`, Meta's apps on Android. Runs once per install, in
   * the background, only with consent. An app that was already installed
   * before it contained Voidhash is not read. `false` never reads, whatever
   * the consent; to ask the end user first, leave it on and set
   * `adAttributionConsent`.
   */
  installAttribution?: boolean;
  /**
   * The end user's consent to `installAttribution`, apart from
   * `analyticsConsent`. While it is `"denied"` or `"pending"`, nothing is
   * asked of Apple Ads, Google Play or Meta's apps. A consent set later with
   * `client.setAdAttributionConsent()` is stored on the device and takes
   * precedence over this option on the next launch.
   *
   * Without this option, installs are attributed under the analytics consent
   * until `client.setAdAttributionConsent()` is called.
   */
  adAttributionConsent?: AdAttributionConsent;
  /** Opt in to the advertising ID with attribution consent and, on iOS, ATT authorization. */
  collectAdvertisingId?: boolean;
  /** Follow IAB TCF v2 consent for attribution, ad data sharing and personalization. Defaults to false. */
  tcfConsent?: boolean;
  /**
   * iOS App Group the app shares with its widgets and extensions, such as
   * `group.com.example.app`. An extension that uses the Voidhash Swift SDK with the same
   * `appGroup` is then the same person as the app, with the same perks.
   *
   * It needs the App Groups capability, which the Expo config plugin's `appGroup` option adds.
   * Without it the app works as without this option and reports the diagnostic
   * `APP_GROUP_UNAVAILABLE`. Android ignores it: everything an Android app runs shares its storage.
   */
  appGroup?: string;
  /**
   * Gives the SDK a token your backend signed for the person who is signed in, which proves to
   * Voidhash that they are who `identify()` says. Needed for identified people once the app
   * enforces identity verification in Studio.
   *
   * It receives the distinct ID a token is needed for and returns the token, or `null` when there
   * is none, such as after they signed out. It is called once at a time for each person and again
   * about a minute before the token expires. Tokens are kept in memory. A callback that is slow or
   * fails never holds up `init()` or a purchase; what needs a token waits on the device and is
   * sent once there is one. See https://voidhash.com/docs/guides/signed-identity.
   */
  identityToken?: VoidhashIdentityTokenProvider;
  /** Called when requests of the signed-in person go without a valid identity token. */
  onIdentityTokenFailure?: (failure: IdentityTokenFailure) => void;
  /** Observe incoming links where supported. Defaults to true. */
  automaticDeepLinks?: boolean;
  /** Allow project conversion rules and manual updates on iOS. Defaults to true. */
  conversionValues?: boolean;
  /**
   * The app's Meta (Facebook) app id. On Android, `installAttribution` then also
   * asks the Facebook, Instagram and Facebook Lite apps on the device for the ad
   * behind the install. iOS ignores it.
   */
  metaAppId?: string;
  /**
   * When StoreKit shows its own messages, such as a price increase to agree
   * to or a billing issue (default `"deferWhileFlowPresented"`): at once
   * (`"automatic"`), or held while a Voidhash flow is on screen and shown once
   * it closes. Google Play ignores it.
   */
  appStoreMessages?: "automatic" | "deferWhileFlowPresented";
  /**
   * What happens to a purchase the end user starts on the App Store, such as
   * a promoted in-app purchase or a win-back offer (default
   * `"purchaseWhenReady"`). `"purchaseWhenReady"` buys it once `init()` has
   * finished, never before. `"manual"` hands it to the listeners of
   * `client.appStore.addPurchaseIntentListener()`, to complete with
   * `purchase()` when the app is ready; one that arrives before a listener
   * is added waits for the first. Google Play ignores it.
   */
  purchaseIntents?: "purchaseWhenReady" | "manual";
  /**
   * Ships the SDK fully disabled (default `true`). A disabled client never
   * connects to the native store, never talks to the network and never
   * registers listeners: `init()` and every side-effect method resolve as
   * no-ops, and reads answer with their empty shape. Intended for
   * feature-flagged rollouts, where mounting the provider unconditionally
   * avoids hook-order violations.
   *
   * Fixed at construction. Enabling the SDK later means creating a new client
   * — cheap, because a disabled client never builds its Effect runtime and so
   * holds no store connection, timers or listeners.
   */
  enabled?: boolean;
  /**
   * What flows may do: open links, set attributes and ask for permissions, all
   * allowed by default. A list allows only what it names, and an empty one
   * none of them. This does not change analytics consent.
   */
  flowCapabilities?: ReadonlyArray<FlowCapability>;
  /**
   * Which flow runtime draws flows (default `linked`, the one built into the
   * SDK). `module` draws them with the flow runtime module each flow names,
   * downloaded once, verified and cached. It applies to the whole app process
   * from the first `init()`, on iOS and Android, and needs the native flow
   * renderer; `linked` leaves the renderer as native code set it.
   */
  flowRuntime?: FlowRuntime;
  /**
   * What a flow shows while it waits for the network (default `standard`):
   * the native SDK's loading screen, shown 0.4 seconds after `presentFlow` until
   * the flow takes its place, which the end user can close (`presentFlow`
   * then resolves with the outcome `dismissed` and `wasShown: false`). `none`
   * keeps the app's screen as it is until the flow is shown. A flow
   * already on the device appears before then either way.
   */
  flowLoading?: FlowLoading;
  /** How feature flag reads behave before Voidhash has answered them; see {@link FeatureFlagsOptions}. */
  featureFlags?: FeatureFlagsOptions;
  ingestUrl?: string;
  /**
   * @deprecated No longer needed: the SDK observes reachability and the app
   * lifecycle natively and recovers on its own when the device comes back
   * online or to the foreground. Still accepted, and ignored.
   */
  connectivity?: ConnectivityPort;
  /**
   * Called for every non-fatal event the SDK handled itself — a request that
   * failed and will be retried, an event evicted from a full queue, a rejected
   * publishable key. Purely informational; exceptions thrown here are
   * swallowed. Prefer this over `unstable_swallowErrors`.
   */
  onDiagnostic?: VoidhashDiagnosticHandler;
  /**
   * Locations whose flows are downloaded at boot, so their first
   * `presentFlow()` shows without a round trip. Locations the device has
   * presented before are preloaded automatically.
   */
  preloadLocations?: string[];
  /**
   * The interface revision the app was built against, by location slug. Pass
   * the `flowRevisions` constant of the generated declarations: a location's
   * revision is then used to preload its flow and by every `presentFlow()`
   * that names none. A location that is not listed counts as revision 0.
   */
  flowRevisions?: Readonly<Record<string, number>>;
  /**
   * Starts the SDK in observer mode: transactions are reported to Voidhash but
   * never finished/acknowledged with the store, and purchases are blocked, so
   * another billing integration can own them. Off by default. Can be flipped
   * later with `client.setReadOnly()`.
   */
  readOnly?: boolean;
  scheme?: string;
  /**
   * Automatic screen tracking (`$screen`). On by default; the Expo Router and
   * React Navigation integrations under `@voidhash/react-native/expo-router`
   * and `@voidhash/react-native/react-navigation` feed it, as does
   * `client.screen()`.
   */
  screenTracking?: ScreenTrackingOptions;
  /**
   * @deprecated Transport failures no longer surface as errors, so there is
   * nothing left for this to swallow. Use `onDiagnostic` to observe recovered
   * failures instead. Removed in a future release.
   */
  unstable_swallowErrors?: boolean;
  /**
   * Test/internal escape hatch — inject a known runtime schema instead of
   * letting the SDK fetch from the server on init. Not part of the public
   * API; production code should rely on the server-side schema endpoint.
   */
  unstable_internalSchema?: RuntimeSchema;
  /**
   * @deprecated No longer has an effect: the SDK always runs on its native client.
   * Still accepted; development builds log a one-time notice when it is set.
   */
  unstable_nativeEngine?: boolean;
}

/**
 * How a {@link VoidhashClient.purchase} call ended. Every failure is the
 * `Err` of the returned `Result`.
 *
 * - `purchased`: the store charged. `synced` is `true` once Voidhash
 *   accepted the receipt; `false` while it waits on the device, sent again
 *   at launch, in the foreground and when the device is back online, and
 *   access arrives once it lands. Either way the purchase is done: do not
 *   offer it again.
 * - `pending`: the store needs outside action first, such as Ask to Buy
 *   approval or a pending payment. It completes later, as a transaction
 *   update (`addTransactionListener()`), and access arrives with it.
 * - `cancelled`: the end user dismissed the store sheet.
 * - `disabled`: the client was created with `enabled: false`; nothing was bought.
 */
export type PurchaseResult =
  | { readonly status: "purchased"; readonly transaction: Transaction; readonly synced: boolean }
  | { readonly status: "pending" }
  | { readonly status: "cancelled" }
  | { readonly status: "disabled" };

/**
 * Which offer a purchase buys:
 *
 * - `"automatic"` (default): a subscription's `introOffer` when the end user
 *   is eligible for one, otherwise the regular price.
 * - `"none"`: the regular price. The App Store may still apply an
 *   introductory offer the end user is eligible for.
 * - an `Offer` from `product.offers` or `product.subscription.introOffer`.
 * - an offer's `id`, looked up in the same offers.
 *
 * An offer that cannot be bought fails the purchase with `OFFER_UNAVAILABLE`;
 * the product is never bought at its regular price instead.
 */
// `string & Record<never, never>` keeps the two words above suggested next to any offer id.
export type OfferSelection = "automatic" | "none" | Offer | (string & Record<never, never>);

/** What a {@link VoidhashClient.purchase} call may ask for beyond the product. */
export interface PurchaseOptions {
  /** The offer to buy; see {@link OfferSelection}. Default `"automatic"`. */
  readonly offer?: OfferSelection;
  /**
   * How many to buy, default 1. Only App Store consumables can be bought
   * several at once; on Google Play the end user picks the quantity in the
   * store's sheet. Anything but 1 elsewhere is an `INVALID_ARGUMENT` error.
   * The transaction reports the quantity the store charged.
   */
  readonly quantity?: number;
  /**
   * The subscription the user has now, which this purchase replaces: an
   * upgrade, a downgrade or a change of plan. Google Play only. Without it,
   * buying another subscription product there adds a second subscription
   * next to the first, and Google Play bills both.
   *
   * Nothing is bought when the replacement cannot be made. The purchase
   * fails with `REPLACED_SUBSCRIPTION_NOT_OWNED` when the signed-in Google
   * Play account does not own the named subscription, with
   * `INVALID_ARGUMENT` when either product is not a subscription, both are
   * the same product, or the option names no product or an unknown mode, and
   * with `SUBSCRIPTION_REPLACEMENT_REFUSED` when Google Play rejects the
   * replacement before its sheet opens.
   *
   * Ignored on iOS, where the App Store moves a subscriber between the
   * products of one subscription group by itself.
   */
  readonly replacing?: SubscriptionReplacement;
  /** App Store options; Google Play ignores them. */
  readonly appStore?: {
    /** Simulates Ask to Buy in the sandbox, so the purchase ends `pending`. */
    readonly simulatesAskToBuyInSandbox?: boolean;
  };
  /** Google Play options; the App Store ignores them. */
  readonly googlePlay?: {
    /** Tells Google Play the price was personalized for the end user (an EU disclosure). */
    readonly isOfferPersonalized?: boolean;
    /** Google Play's obfuscated profile id, for apps with several profiles per account. */
    readonly obfuscatedProfileId?: string;
    /**
     * Buys exactly this Google Play offer token, from
     * `product.googlePlay.subscriptionOffers` or `oneTimeOffers`, instead of
     * what `offer` selects.
     */
    readonly offerToken?: string;
  };
}

/** The storefront the end user buys from. */
export interface Storefront {
  /** ISO 3166-1 alpha-2 country code, such as `US`. */
  readonly countryCode: string;
  /** ISO 4217 currency code, when the store says. */
  readonly currencyCode?: string;
}

/** Outcome of an identity switch reported by {@link VoidhashClient.identifySync}. */
export type IdentifyResult =
  | {
      /** The server confirmed the identity and returned the person. */
      status: "confirmed";
      person: Person;
    }
  | {
      /**
       * The server has not confirmed the switch yet (it was unreachable, or
       * the key was rejected). The device already runs under the new distinct
       * id, and the link from the previous identity is queued on the device
       * and delivered once the server can be reached.
       */
      status: "deferred";
      // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK answer consumed by non-Effect app code.
      person: Person | null;
    }
  | {
      /** The client was created with `enabled: false`, so nothing was recorded. */
      status: "disabled";
      person: null;
    };

/** Answer to an entitlement check for one perk. */
export interface HasPerkResult {
  /** The active grant behind `hasAccess`, when one exists. */
  grant?: EntitlementGrant;
  hasAccess: boolean;
  /**
   * The answer came from a cached snapshot that is past its refresh window,
   * either because a refresh is still running or because the server could not
   * be reached.
   */
  isStale: boolean;
  /**
   * The cached snapshot is past its two-day TTL. Access is still reported as
   * the snapshot recorded it; apps gating high-value content can decide to
   * treat this as untrusted.
   */
  isExpired: boolean;
  /**
   * Why the answer has the freshness it has.
   *
   * - `fresh`: confirmed by the server just now.
   * - `refresh-in-flight`: served from cache while a refresh is still running;
   *   its result lands for the next read.
   * - `refresh-failed`: served from cache because the refresh could not
   *   complete.
   * - `no-cache`: the SDK has never seen a snapshot for this identity, so
   *   `hasAccess` is `false` for lack of evidence rather than because access
   *   was denied.
   */
  reason: "fresh" | "refresh-in-flight" | "refresh-failed" | "no-cache";
}

/** Person snapshot together with how much to trust it. */
export interface CurrentPersonResult {
  /** The snapshot, or `null` before the SDK has ever seen one. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK answer consumed by non-Effect app code.
  person: Person | null;
  /** Served from cache past its refresh window. */
  isStale: boolean;
  /** Served from cache past its TTL. */
  isExpired: boolean;
  /** Why the snapshot has the freshness it has; see {@link HasPerkResult.reason}. */
  reason: "fresh" | "refresh-in-flight" | "refresh-failed" | "no-cache";
}

/** Outcome of a synchronous person-attribute update. */
export type SetPersonAttributesResult =
  | {
      /** The server accepted and returned the updated snapshot. */
      status: "confirmed";
      person: Person;
    }
  | {
      /** The server was unreachable; the update is queued and will be retried. */
      status: "deferred";
      // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK answer consumed by non-Effect app code.
      person: Person | null;
    }
  | {
      /** The client was created with `enabled: false`, so nothing was recorded. */
      status: "disabled";
      person: null;
    }
  | {
      /**
       * Only agreements to ad sharing or personalization were supplied
       * and analytics consent was missing.
       */
      status: "skipped";
      person: null;
    };

/** Outcome of an analytics flush. */
export interface FlushResult {
  /** Events the server accepted during this flush. */
  flushed: number;
  /** Events still queued, waiting for their next attempt. */
  pending: number;
  /** The failure that stopped the flush, when one did. */
  lastError?: VoidhashError;
}

/** Feature flag answer of a disabled client: no flags were ever evaluated. */
const DISABLED_FEATURE_FLAGS: FeatureFlagsResult = { flags: [], isStale: false };

/** Where the JavaScript runtime holds {@link liveClients}. */
const LIVE_CLIENTS = Symbol.for("@voidhash/react-native/live-clients");

/**
 * The client that owns each storage namespace (publishable key and base URL)
 * right now. A client that initializes ends the one it replaces first, so two
 * native clients never write the same queues. Where the platform runs one
 * native client per process, every client shares {@link PROCESS_SLOT} instead,
 * so a client of another project is ended as well: its native client stops
 * when the next one starts.
 *
 * Kept on the JavaScript runtime rather than in this module: a module
 * evaluated again in the same runtime (Fast Refresh of linked package sources,
 * or a second copy of the SDK in one bundle) must still find, and end, the
 * client the earlier evaluation started. A new runtime (a full reload) starts
 * empty; the native SDK then retires the client the old runtime left over the
 * same storage.
 */
const runtimeState: typeof globalThis & {
  [LIVE_CLIENTS]?: MutableHashMap.MutableHashMap<string, VoidhashClient>;
} = globalThis;
const liveClients = (runtimeState[LIVE_CLIENTS] ??= MutableHashMap.empty());

/** The key in {@link liveClients} of the one client a process can run. */
const PROCESS_SLOT = "process";

/** How many purchase intents a client holds while no listener is registered; older ones are dropped. */
const MAX_HELD_PURCHASE_INTENTS = 10;

/**
 * How many events and screens a client holds while an identity change called
 * before them has not switched the identity yet; older ones are dropped. The
 * same number the native client holds before it starts.
 */
const MAX_EVENTS_HELD_FOR_IDENTITY = 100;

/**
 * Whether a value is a string with something besides whitespace. A blank
 * distinct id cannot identify anyone (HTTP trims header values, so it would
 * reach the server as a missing one).
 */
const isNonBlankString = (value: unknown): value is string =>
  P.isString(value) && value.trim() !== "";

const encodeProjectSchemaJson = Schema.encodeSync(Schema.fromJsonString(RuntimeSchemaValue));
const encodeJson = Schema.encodeUnknownOption(Schema.fromJsonString(Schema.Unknown));

/**
 * Whether a screen, as an integration, `screen()` or `mapScreen` handed it
 * over, has the strings it is tracked by. Types do not guarantee it: a
 * `mapScreen` that looks a title up yields `undefined` for a missing key.
 */
const isTrackableScreen = (view: unknown): view is ScreenView =>
  P.hasProperty(view, "identity") &&
  P.isString(view.identity) &&
  P.hasProperty(view, "name") &&
  P.isString(view.name) &&
  P.hasProperty(view, "path") &&
  P.isString(view.path);

const REPLACEMENT_MODES: ReadonlyArray<SubscriptionReplacementMode> = [
  "withTimeProration",
  "chargeProratedPrice",
  "chargeFullPrice",
  "withoutProration",
  "deferred",
];

const isReplacementMode = (value: unknown): value is SubscriptionReplacementMode =>
  REPLACEMENT_MODES.some((mode) => mode === value);

/**
 * The subscription `purchase()` was asked to replace, as the native client
 * takes it, or an argument error when it names no product or a mode the SDK
 * does not have. Types do not guarantee either.
 */
const toNativeReplacement = (
  replacing: SubscriptionReplacement,
): EffectResult.Result<NativeSubscriptionReplacement, InvalidArgumentError> => {
  const product: unknown = P.hasProperty(replacing, "product") ? replacing.product : undefined;
  const productSlug: unknown = P.hasProperty(product, "slug") ? product.slug : undefined;
  if (!isNonBlankString(productSlug)) {
    return EffectResult.fail(
      new InvalidArgumentError(
        "purchase() needs `replacing.product` to be the product being replaced, from getProducts()",
      ),
    );
  }
  const mode: unknown =
    (P.hasProperty(replacing, "mode") ? replacing.mode : undefined) ?? "withTimeProration";
  return isReplacementMode(mode)
    ? EffectResult.succeed({ mode, productSlug })
    : EffectResult.fail(
        new InvalidArgumentError(
          `purchase() needs \`replacing.mode\` to be one of ${REPLACEMENT_MODES.join(", ")}${P.isString(mode) ? `, got "${mode}"` : ""}`,
        ),
      );
};

/** The offer `purchase()` was asked for, as the native client takes it. */
const toNativeOfferSelection = (
  offer: unknown,
): EffectResult.Result<
  Pick<NativePurchaseOptions, "offerSelection" | "offerId" | "offerKind">,
  InvalidArgumentError
> => {
  if (offer === undefined || offer === "automatic") {
    return EffectResult.succeed({ offerSelection: "automatic" });
  }
  if (offer === "none") return EffectResult.succeed({ offerSelection: "regularPrice" });
  if (isNonBlankString(offer))
    return EffectResult.succeed({ offerId: offer, offerSelection: "offer" });
  // An offer from the product names itself by its kind as well: the App Store's introductory
  // offer has no id of its own, so its `id` may be empty.
  const kind: unknown = P.hasProperty(offer, "kind") ? offer.kind : undefined;
  const offerKind = Option.filter(
    Option.some(kind),
    (value): value is Exclude<OfferKind, "unknown"> =>
      value === "introductory" ||
      value === "promotional" ||
      value === "winBack" ||
      value === "oneTime",
  );
  const id: unknown = P.hasProperty(offer, "id") ? offer.id : undefined;
  if (P.isString(id) && (Option.isSome(offerKind) || isNonBlankString(id))) {
    return EffectResult.succeed({
      offerId: id,
      offerSelection: "offer",
      ...Option.match(offerKind, { onNone: () => ({}), onSome: (value) => ({ offerKind: value }) }),
    });
  }
  return EffectResult.fail(
    new InvalidArgumentError(
      'purchase() needs `offer` to be "automatic", "none", an offer of the product or its id',
    ),
  );
};

/**
 * A purchase's options as the native client takes them, or an argument error
 * for options no store could honour: a quantity that is not a whole number of
 * at least 1, several of anything but an App Store consumable, an offer or a
 * replacement that names nothing. They come from app code, so types guarantee
 * none of it.
 */
const toNativePurchaseOptions = (
  product: Product,
  options: PurchaseOptions,
): EffectResult.Result<NativePurchaseOptions, InvalidArgumentError> => {
  const quantity: unknown = options.quantity ?? 1;
  if (!P.isNumber(quantity) || !Number.isInteger(quantity) || quantity < 1) {
    return EffectResult.fail(
      new InvalidArgumentError("purchase() needs `quantity` to be a whole number of at least 1"),
    );
  }
  if (quantity !== 1 && !(product.store === "appStore" && product.type === "consumable")) {
    return EffectResult.fail(
      new InvalidArgumentError(
        `purchase() can buy several only of an App Store consumable; "${product.slug}" is bought one at a time`,
      ),
    );
  }
  const offer = toNativeOfferSelection(options.offer);
  if (EffectResult.isFailure(offer)) return EffectResult.fail(offer.failure);
  const replacing = Option.map(Option.fromNullishOr(options.replacing), toNativeReplacement);
  if (Option.isSome(replacing) && EffectResult.isFailure(replacing.value)) {
    return EffectResult.fail(replacing.value.failure);
  }
  const { appStore, googlePlay } = options;
  return EffectResult.succeed({
    ...offer.success,
    quantity,
    ...(Option.isSome(replacing) && EffectResult.isSuccess(replacing.value)
      ? { replacing: replacing.value.success }
      : {}),
    ...(appStore?.simulatesAskToBuyInSandbox === undefined
      ? {}
      : { appStore: { simulatesAskToBuyInSandbox: appStore.simulatesAskToBuyInSandbox } }),
    ...(googlePlay === undefined
      ? {}
      : {
          googlePlay: {
            ...(googlePlay.isOfferPersonalized === undefined
              ? {}
              : { isOfferPersonalized: googlePlay.isOfferPersonalized }),
            ...(googlePlay.obfuscatedProfileId === undefined
              ? {}
              : { obfuscatedProfileId: googlePlay.obfuscatedProfileId }),
            ...(googlePlay.offerToken === undefined ? {} : { offerToken: googlePlay.offerToken }),
          },
        }),
  });
};

/**
 * Why `groups` cannot be set, or `None` when they can: a group's id is a
 * string or a finite number, as the web SDK takes it. Types do not guarantee
 * it, and an id read as text would put the end user in a group named
 * `"undefined"`. A type given as `null` or `undefined` is not in the set.
 */
const invalidGroups = (groups: Groups): Option.Option<InvalidArgumentError> => {
  const invalidTypes = R.keys(
    R.filter(groups, (group: unknown) => {
      if (P.isNullish(group)) return false;
      const id: unknown = P.hasProperty(group, "id") ? group.id : group;
      return !(P.isString(id) || (P.isNumber(id) && Number.isFinite(id)));
    }),
  );
  return Arr.match(invalidTypes, {
    onEmpty: () => Option.none(),
    onNonEmpty: (types) =>
      Option.some(
        new InvalidArgumentError(
          `setGroups() needs each group's id to be a string or a finite number (${types.join(", ")})`,
        ),
      ),
  });
};

/** A host report as the native client takes it: the store identifier and, on iOS, its JWS. */
const toNativeReport = (report: StoreReport): NativeReportedTransaction =>
  report.platform === "ios"
    ? {
        platform: "appStore",
        transactionId: report.transactionId,
        ...(report.signedTransaction === undefined
          ? {}
          : { signedTransaction: report.signedTransaction }),
      }
    : {
        platform: "googlePlay",
        purchaseToken: report.purchaseToken,
        ...(report.purchaseState === undefined ? {} : { purchaseState: report.purchaseState }),
      };

/**
 * The over-the-air update that runs, which tells the scripts of one app version apart. Without
 * one the app's own bundle runs, whose id nobody who builds the app knows; its version does.
 */
const runningUpdateProperties = (): Record<string, unknown> => {
  const updates = ["expo", "modules", "ExpoUpdates"].reduce<unknown>(
    (value, name) => (P.isObjectKeyword(value) ? Reflect.get(value, name) : undefined),
    globalThis,
  );
  if (!P.isObjectKeyword(updates) || Reflect.get(updates, "isEmbeddedLaunch") === true) return {};
  const updateId: unknown = Reflect.get(updates, "updateId");
  return P.isString(updateId) ? { $error_update_id: updateId } : {};
};

/**
 * What {@link VoidhashClient} is built from: the options `createVoidhashClient`
 * validated, and where the native client comes from.
 * @internal
 */
export interface VoidhashClientSetup {
  readonly publishableKey: string;
  readonly baseUrl: string;
  readonly ingestUrl: Option.Option<string>;
  readonly distinctId: Option.Option<string>;
  readonly scheme: string;
  readonly readOnly: boolean;
  readonly debug: boolean;
  /** `dev: true` in a debug build. */
  readonly developmentMode: boolean;
  readonly enabled: boolean;
  readonly analyticsConsent: AnalyticsConsent;
  readonly analyticsWhilePending: AnalyticsWhilePending;
  readonly grantConsentOnIdentify: boolean;
  /** The app's `identityToken` callback; `None` signs no requests. */
  readonly identityTokens: Option.Option<IdentityTokenCallbacks>;
  readonly automaticLifecycleEvents: boolean;
  readonly beforeSend: ReadonlyArray<VoidhashBeforeSend>;
  readonly nativeEvents: Option.Option<NativeEventsOptions>;
  /** The validated `errors` option. */
  readonly errors: VoidhashErrorsOptions;
  readonly installAttribution: boolean;
  readonly automaticDeepLinks: boolean;
  readonly collectAdvertisingId: boolean;
  readonly tcfConsent: boolean;
  /** `None` shares nothing with the app's extensions. */
  readonly appGroup: Option.Option<string>;
  readonly conversionValues: boolean;
  /** `None` attributes installs under the analytics consent. */
  readonly adAttributionConsent: Option.Option<AdAttributionConsent>;
  readonly metaAppId: Option.Option<string>;
  readonly flowCapabilities: ReadonlyArray<FlowCapability>;
  /** The validated `featureFlags.maxWaitMs`; `None` keeps the native client's default. */
  readonly featureFlagMaxWaitMs: Option.Option<number>;
  /** The validated `featureFlags.defaults`. */
  readonly featureFlagDefaults: Readonly<Record<string, FeatureFlagDefault>>;
  readonly flowRuntime: FlowRuntime;
  readonly flowLoading: FlowLoading;
  readonly preloadLocations: ReadonlyArray<string>;
  readonly flowRevisions: Readonly<Record<string, number>>;
  readonly screenTracking: ScreenTrackingOptions;
  readonly internalSchema: Option.Option<RuntimeSchema>;
  readonly unstableSwallowErrors: boolean;
  readonly onDiagnostic: Option.Option<VoidhashDiagnosticHandler>;
  readonly atomRegistry: AtomRegistry.AtomRegistry;
  /** A new native client for this facade, or `None` where the binary has none. */
  readonly createNativeClient: () => Option.Option<NativeClientPort>;
  readonly listenForLinks?: VoidhashHost["listenForLinks"];
  /**
   * Whether the platform runs one native client per process (Android): starting
   * a client there stops the one running, whatever project it belongs to.
   */
  readonly oneNativeClientPerProcess: boolean;
  /** `Platform.OS`: the `appStore` actions run on `ios` only, the `googlePlay` ones on `android`. */
  readonly platform: string;
  /** The npm package the app installs, which a failure that needs a new native build names. */
  readonly packageName: string;
  readonly appStoreMessages: "automatic" | "deferWhileFlowPresented";
  readonly purchaseIntents: "purchaseWhenReady" | "manual";
}

/**
 * App Store actions, on `client.appStore`. On any other platform each one
 * answers `UNSUPPORTED_PLATFORM`. While the client is disabled the reads
 * answer empty and `beginRefundRequest()` and `appTransaction()`, which have
 * no empty answer, `VOIDHASH_CLIENT_NOT_INITIALIZED`.
 */
export interface AppStoreActions {
  /**
   * Shows Apple's refund request sheet for a transaction, by its App Store
   * transaction id (`transaction.id`). `success` means Apple received the
   * request, not that it refunded anything: a refund arrives later and
   * reaches the person's subscriptions and entitlements.
   */
  readonly beginRefundRequest: (
    transactionId: string,
  ) => Promise<Result<RefundRequestStatus, VoidhashError>>;
  /**
   * Every status the Apple account has in an App Store subscription group
   * (`subscription.groupId`), as StoreKit reports them on this device: state,
   * latest transaction and renewal info. The current person's comes first (the
   * one bought for them), then the account's others, ones shared through
   * Family Sharing included. For what the person can use, read their
   * entitlements; the server knows subscriptions across devices and stores,
   * see `useSubscriptions()`.
   */
  readonly subscriptionStatus: (
    groupId: string,
  ) => Promise<Result<ReadonlyArray<AppStoreSubscriptionStatus>, VoidhashError>>;
  /** StoreKit's verified current entitlements on this device. */
  readonly currentEntitlements: () => Promise<Result<ReadonlyArray<Transaction>, VoidhashError>>;
  /** How the end user got the app: StoreKit's verified `AppTransaction`. */
  readonly appTransaction: () => Promise<Result<AppTransaction, VoidhashError>>;
  /**
   * Calls `listener` with each purchase the end user starts on the App Store
   * (a promoted in-app purchase, a win-back offer) while the
   * `purchaseIntents` option is `"manual"`; complete it with `purchase()`.
   * Intents that arrived while no listener was registered (they can arrive
   * as soon as `init()` starts) are held, the 10 latest, and handed to the
   * first listener added, at once. Returns the function that removes the
   * listener. Never called on another platform.
   */
  readonly addPurchaseIntentListener: (
    listener: (intent: AppStorePurchaseIntent) => void,
  ) => () => void;
}

/**
 * Google Play actions, on `client.googlePlay`. On any other platform each one
 * answers `UNSUPPORTED_PLATFORM`. While the client is disabled each answers
 * empty: `noActionNeeded`, no purchases, `false`.
 */
export interface GooglePlayActions {
  /**
   * Shows Google Play's in-app messages for the end user's subscriptions,
   * such as a prompt to fix a declined payment. When they fixed it, the
   * answer names the purchase token, and the SDK has synced purchases and
   * refreshed the person.
   */
  readonly showInAppMessages: () => Promise<Result<GooglePlayInAppMessageResult, VoidhashError>>;
  /**
   * The Google Play account's purchases on this device, suspended
   * subscriptions included unless `includeSuspended` is `false`
   * (`transaction.googlePlay.isSuspended`). For what the person can use, read
   * their entitlements.
   */
  readonly queryPurchases: (options?: {
    readonly includeSuspended?: boolean;
  }) => Promise<Result<ReadonlyArray<Transaction>, VoidhashError>>;
  /** Whether Google Play supports a billing feature on this device. */
  readonly isFeatureSupported: (
    feature: GooglePlayBillingFeature,
  ) => Promise<Result<boolean, VoidhashError>>;
}

type MeasurementListener =
  | { method: "onAttribution"; listener: (answer: InstallAttribution) => void }
  | { method: "onDeepLink"; listener: (link: DeepLink) => void }
  | { method: "onRedemption"; listener: (result: RedemptionResult) => void }
  | { method: "onPushOpened"; listener: (opened: PushOpened) => void }
  | { method: "onInboxMessages"; listener: (messages: ReadonlyArray<InboxMessage>) => void };

/**
 * The Voidhash client: the public facade over the native Voidhash client.
 * Every method answers with a `Result` carrying a coded `VoidhashError`
 * instead of throwing, and a client created with `enabled: false` never
 * touches the native client and answers every read with its empty shape.
 */
export class VoidhashClient {
  /** Push notifications in the app: the permission, taps, and what shows while it is open. */
  readonly push: VoidhashPush;
  private readonly pushHandling: ReturnType<typeof makePush>;
  /** The messages in the current person's inbox, which your app shows. */
  readonly inbox: VoidhashInbox;
  private readonly setup: VoidhashClientSetup;
  private readonly atomRegistry: AtomRegistry.AtomRegistry;
  private readonly namespace: string;
  /** What this client holds in `liveClients` while it runs: its namespace, or the process. */
  private readonly slot: string;
  private readonly emitDiagnostic: (diagnostic: VoidhashDiagnostic) => void;
  private readonly screenTracker: ScreenTracker;
  private manualScreenCounter = 0;
  /** Set while the app's `beforeSend` runs, whose own captures would never end. */
  private isInBeforeSend = false;
  /** The send id `trackPushOpened()` reported last. */
  private lastPushOpenedSendId = Option.none<string>();
  /** The native client and its adapter, made on first use. */
  private native = Option.none<NativeClientAdapter>();
  /** Seeds the first `init()` of the process; cleared once applied or by an identity change. */
  private initialDistinctId: Option.Option<string>;
  /** The consent in effect, mirrored from the native client once it runs. */
  private analyticsConsent: AnalyticsConsent;
  /** A consent `setAnalyticsConsent()` chose before `init()`; it wins over the stored one. */
  private chosenAnalyticsConsent = Option.none<AnalyticsConsent>();
  private analyticsConsentDeniedReported = false;
  /**
   * The ad attribution consent the app chose or configured, which answers
   * while no native client runs; `None` follows the analytics consent.
   */
  private adAttributionConsent: Option.Option<AdAttributionConsent>;
  /** A consent `setAdAttributionConsent()` chose before `init()`; it wins over the stored one. */
  private chosenAdAttributionConsent = Option.none<AdAttributionConsent>();
  private readOnly: boolean;
  private _isInitialized = false;
  /** Set by `end()` until the next `init()`. */
  private ended = false;
  /**
   * The `init()` or `end()` called last, until it settles. A call for the
   * same transition joins it and a call for the other one runs after it, so
   * the client ends up in the state asked for last.
   */
  private transition = Option.none<{
    readonly to: "initialized" | "ended";
    readonly settled: Promise<Result<void, VoidhashError>>;
  }>();
  private flushInFlight = Option.none<Promise<Result<FlushResult, VoidhashError>>>();
  /** The purchase this client runs, until it settles; a second one fails `PURCHASE_IN_PROGRESS`. */
  private purchaseInFlight = Option.none<Promise<Result<PurchaseResult, VoidhashError>>>();
  private identityChangeTail: Promise<void> = Promise.resolve();
  /**
   * The `identify()`, `reset()` and `signOut()` calls made, and how many of
   * them, in call order, have switched the identity or settled without doing
   * so. An event, a screen or a purchase report waits for the ones called
   * before it, so it is recorded for the person the app switched to; see
   * {@link identityChangeSwitched}.
   */
  private identityChangesCalled = 0;
  private identityChangesSwitched = 0;
  /** The identity change the native client is running now, by its number among those called. */
  private identityChangeRunning = Option.none<number>();
  private readonly eventsHeldForIdentity: Array<{
    readonly after: number;
    readonly name: string;
    readonly operation: "capture" | "screen";
    readonly send: () => void;
  }> = [];
  private readonly reportsHeldForIdentity: Array<{
    readonly after: number;
    readonly proceed: () => void;
  }> = [];
  /**
   * One entry per `addTransactionListener()` call, each its own function, so
   * adding a listener twice calls it twice.
   */
  private readonly transactionListeners =
    MutableHashSet.empty<(update: TransactionUpdate) => void>();
  private readonly purchaseIntentListeners =
    MutableHashSet.empty<(intent: AppStorePurchaseIntent) => void>();
  /**
   * Purchase intents that arrived while no listener was registered (they
   * arrive from `init()` on, before the app may have added one), oldest
   * first, for the first listener the app adds.
   */
  private heldPurchaseIntents: Array<AppStorePurchaseIntent> = [];
  private stopLinks?: () => void;
  private readonly errorReporter: ErrorReporter;
  /** Takes the handlers of unhandled errors out again; set while they are in place. */
  private stopErrors?: () => void;
  private nextSubscription = 0;
  private measurementListeners?: Array<MeasurementListener & { id: number }>;

  /**
   * @internal Not part of the public API: create clients with
   * `createVoidhashClient()`, which validates the options and builds the
   * provider and hooks. The parameters change between releases.
   */
  constructor(setup: VoidhashClientSetup) {
    this.setup = setup;
    this.atomRegistry = setup.atomRegistry;
    this.namespace = buildCacheNamespace(setup.publishableKey, setup.baseUrl);
    this.slot = setup.oneNativeClientPerProcess ? PROCESS_SLOT : this.namespace;
    this.emitDiagnostic = makeDiagnosticEmitter(setup.onDiagnostic);
    this.initialDistinctId = setup.distinctId;
    this.analyticsConsent = setup.analyticsConsent;
    this.adAttributionConsent = setup.adAttributionConsent;
    this.readOnly = setup.readOnly;
    this.errorReporter = makeErrorReporter({
      ignore: setup.errors.ignore,
      // oxlint-disable-next-line effect/use-clock-service -- an error is reported synchronously, outside Effect.
      now: () => Date.now(),
      platformProperties: runningUpdateProperties,
      send: (properties, level) => {
        if (level !== "fatal") return this.capture(ERROR_EVENT, properties);
        // The app may be ending: nothing is held back until a sign-in under way has finished.
        if (this.setup.enabled)
          Option.map(this.analyticsIntake("capture", ERROR_EVENT), (native) =>
            Option.map(this.beforeSend(ERROR_EVENT, properties, Option.none()), (kept) =>
              native.captureFatal(ERROR_EVENT, kept),
            ),
          );
      },
    });
    errorReporters.set(this, this.errorReporter);
    this.pushHandling = makePush({
      enabled: setup.enabled,
      native: () => (this._isInitialized ? this.native : Option.none()),
      observeOpened: (listener) => this.observeMeasurement({ method: "onPushOpened", listener }),
      onHandlerFailure: (error) =>
        this.reportHostCallbackFailure("push.setForegroundHandler", error),
      whenStarted: async (replaced, run) => {
        const replacement = this.replacement();
        if (Option.isSome(replacement)) return replaced(replacement.value.push);
        const started = await this.whenInitialized();
        return started.isErr() ? Result.err(started.error) : run(started.value);
      },
    });
    this.push = this.pushHandling.push;
    this.inbox = makeInbox({
      enabled: setup.enabled,
      replacement: () => Option.map(this.replacement(), ({ inbox }) => inbox),
      read: async (run) => {
        const started = await this.whenInitialized();
        return started.isErr() ? Result.err(started.error) : run(started.value);
      },
      write: (run) =>
        this.enqueueInIdentityOrder(async () => {
          const started = this.started();
          return started.isErr() ? Result.err(started.error) : run(started.value);
        }),
      observe: (listener) => this.observeMeasurement({ method: "onInboxMessages", listener }),
    });
    const mapScreen = setup.screenTracking.mapScreen;
    this.screenTracker = createScreenTracker({
      enabled: setup.enabled && (setup.screenTracking.enabled ?? true),
      includeParams: setup.screenTracking.includeParams ?? false,
      mapScreen: mapScreen
        ? (view) => {
            // oxlint-disable-next-line effect/avoid-try-catch -- boundary with host application code: `mapScreen` is a plain function the app supplies and may throw anything; the throw must not escape into the navigation listener that reported the screen.
            try {
              const mapped: unknown = mapScreen(view);
              if (P.isNullish(mapped)) return Option.none();
              if (isTrackableScreen(mapped)) return Option.some(mapped);
              this.emitDiagnostic({
                code: "HOST_CALLBACK_FAILED",
                kind: "configuration",
                message:
                  "screenTracking.mapScreen returned a screen whose identity, name or path is not a string; the screen was tracked unmapped",
                operation: "screenTracking.mapScreen",
                retryable: false,
              });
              return Option.some(view);
            } catch (error) {
              this.reportHostCallbackFailure("screenTracking.mapScreen", error);
              return Option.some(view);
            }
          }
        : undefined,
    });
  }

  /** The adapter over this client's native client, created on first use. */
  private nativeClient(): Option.Option<NativeClientAdapter> {
    if (Option.isSome(this.native)) return this.native;
    this.native = Option.map(this.setup.createNativeClient(), (native) =>
      makeNativeClientAdapter({
        atomRegistry: this.atomRegistry,
        native,
        packageName: this.setup.packageName,
        identityTokens: this.setup.identityTokens,
        onAnalyticsConsentChanged: (consent) => {
          this.analyticsConsent = consent;
          if (consent === "granted") this.analyticsConsentDeniedReported = false;
        },
        // The switch a running identity change made: what waited for it goes on
        // now, not once Voidhash answered the call.
        onIdentitySwitched: () => {
          Option.map(this.identityChangeRunning, (change) => this.identityChangeSwitched(change));
        },
        onDiagnostic: this.emitDiagnostic,
        onAttribution: (id, value) => {
          if (!this._isInitialized) return;
          const entry = this.measurementListeners?.find((entry) => entry.id === id);
          if (entry?.method === "onAttribution") this.notify(entry.method, [entry.listener], value);
        },
        onDeepLink: (id, link) => {
          if (!this._isInitialized) return;
          const entry = this.measurementListeners?.find((entry) => entry.id === id);
          if (entry?.method === "onDeepLink") this.notify(entry.method, [entry.listener], link);
        },
        onRedemption: (id, result) => {
          if (!this._isInitialized) return;
          const entry = this.measurementListeners?.find((entry) => entry.id === id);
          if (entry?.method === "onRedemption") this.notify(entry.method, [entry.listener], result);
        },
        onPushOpened: (id, opened) => {
          if (!this._isInitialized) return;
          const entry = this.measurementListeners?.find((entry) => entry.id === id);
          if (entry?.method === "onPushOpened")
            this.notify("push.onOpened", [entry.listener], opened);
        },
        onInboxMessages: (id, messages) => {
          if (!this._isInitialized) return;
          const entry = this.measurementListeners?.find((entry) => entry.id === id);
          if (entry?.method === "onInboxMessages")
            this.notify("inbox.onMessages", [entry.listener], messages);
        },
        onPushForeground: (requestId, message) => {
          void this.pushHandling.onForeground(requestId, message);
        },
        onPurchaseIntent: (intent) => this.receivePurchaseIntent(intent),
        onTransaction: (update) =>
          this.notify("addTransactionListener", this.transactionListeners, update),
      }),
    );
    return this.native;
  }

  /** The configuration the next `start()` runs with. */
  private configuration(): NativeClientConfiguration {
    const setup = this.setup;
    const variantDefaults = R.filter(setup.featureFlagDefaults, (value) => !P.isBoolean(value));
    return {
      analyticsConsent: setup.analyticsConsent,
      analyticsWhilePending: setup.analyticsWhilePending,
      appStoreMessages: setup.appStoreMessages,
      automaticLifecycleEvents: setup.automaticLifecycleEvents,
      baseUrl: setup.baseUrl,
      crashReports: setup.errors.crashReports ?? false,
      grantConsentOnIdentify: setup.grantConsentOnIdentify,
      debug: setup.debug,
      developmentMode: setup.developmentMode,
      featureFlagDefaults: R.map(setup.featureFlagDefaults, (value) => value !== false),
      flowCapabilities: [...setup.flowCapabilities],
      flowRuntime: setup.flowRuntime,
      flowLoading: setup.flowLoading,
      installAttribution: setup.installAttribution,
      automaticDeepLinks: setup.automaticDeepLinks && !setup.listenForLinks,
      collectAdvertisingId: setup.collectAdvertisingId,
      tcfConsent: setup.tcfConsent,
      conversionValues: setup.conversionValues,
      flowRevisions: R.collect(setup.flowRevisions, (location, revision) => ({
        location,
        revision,
      })),
      preloadLocations: [...setup.preloadLocations],
      publishableKey: setup.publishableKey,
      purchaseIntents: setup.purchaseIntents,
      readOnly: this.readOnly,
      screenTrackingEnabled: setup.screenTracking.enabled ?? true,
      sdkVersion: SDK_VERSION,
      ...Option.match(this.initialDistinctId, {
        onNone: () => ({}),
        onSome: (distinctId) => ({ distinctId }),
      }),
      ...Option.match(setup.metaAppId, {
        onNone: () => ({}),
        onSome: (metaAppId) => ({ metaAppId }),
      }),
      ...Option.match(setup.nativeEvents, {
        onNone: () => ({}),
        // oxlint-disable-next-line effect/avoid-direct-json -- lists of names, checked when the client was created.
        onSome: (nativeEvents) => ({ nativeEventsJson: JSON.stringify(nativeEvents) }),
      }),
      ...Option.match(this.chosenAnalyticsConsent, {
        onNone: () => ({}),
        onSome: (chosenAnalyticsConsent) => ({ chosenAnalyticsConsent }),
      }),
      ...Option.match(setup.adAttributionConsent, {
        onNone: () => ({}),
        onSome: (adAttributionConsent) => ({ adAttributionConsent }),
      }),
      ...Option.match(setup.appGroup, {
        onNone: () => ({}),
        onSome: (appGroup) => ({ appGroup }),
      }),
      ...Option.match(this.chosenAdAttributionConsent, {
        onNone: () => ({}),
        onSome: (chosenAdAttributionConsent) => ({ chosenAdAttributionConsent }),
      }),
      ...Option.match(setup.ingestUrl, {
        onNone: () => ({}),
        onSome: (ingestUrl) => ({ ingestUrl }),
      }),
      ...Option.match(setup.featureFlagMaxWaitMs, {
        onNone: () => ({}),
        onSome: (featureFlagMaxWaitMs) => ({ featureFlagMaxWaitMs }),
      }),
      ...(R.isEmptyRecord(variantDefaults)
        ? {}
        : Option.match(encodeJson(variantDefaults), {
            onNone: () => ({}),
            onSome: (featureFlagVariantDefaultsJson) => ({ featureFlagVariantDefaultsJson }),
          })),
      ...Option.match(setup.internalSchema, {
        onNone: () => ({}),
        onSome: (schema) => ({ internalSchemaJson: encodeProjectSchemaJson(schema) }),
      }),
    };
  }

  /**
   * The answer of a side-effect call, unless `unstable_swallowErrors` asks for
   * failures to be logged and answered as success.
   */
  private swallowed(
    operation: string,
    result: Result<void, VoidhashError>,
  ): Result<void, VoidhashError> {
    if (result.isErr() && this.setup.unstableSwallowErrors) {
      // oxlint-disable-next-line effect/use-console-service -- the deprecated escape hatch logs what it swallows, outside any runtime.
      console.warn(`[voidhash] swallowed error in ${operation}`, result.error);
      return Result.ok(undefined);
    }
    return result;
  }

  /** The started adapter, or `NOT_INITIALIZED`. */
  private started(): Result<NativeClientAdapter, VoidhashError> {
    return this._isInitialized && Option.isSome(this.native)
      ? Result.ok(this.native.value)
      : Result.err(new NotInitializedError());
  }

  /**
   * Joins an `init()` in progress or starts one — after `end()` and behind an
   * `end()` still running too — the way identity calls do, so a purchase
   * reported during launch or teardown is not refused.
   */
  private async whenInitialized(): Promise<Result<NativeClientAdapter, VoidhashError>> {
    await this.init();
    return this.started();
  }

  /** Runs an `init()` or `end()` as the transition called last. */
  private runTransition(
    to: "initialized" | "ended",
    run: () => Promise<Result<void, VoidhashError>>,
  ): Promise<Result<void, VoidhashError>> {
    const settled = run().finally(() => {
      if (Option.exists(this.transition, (current) => current.settled === settled)) {
        this.transition = Option.none();
      }
    });
    this.transition = Option.some({ settled, to });
    return settled;
  }

  /**
   * The client that took over this client's storage namespace while this one
   * is not running. Identity and purchase calls on a replaced instance go to
   * it: starting this instance again would end the live one. A live client of
   * another project is never a replacement: nothing made for one project is
   * handed to another.
   */
  private replacement(): Option.Option<VoidhashClient> {
    const starting = Option.exists(this.transition, (current) => current.to === "initialized");
    if (this._isInitialized || starting) return Option.none();
    return Option.filter(
      MutableHashMap.get(liveClients, this.slot),
      (owner) => owner !== this && owner.namespace === this.namespace,
    );
  }

  /**
   * Runs an identity change in call order. Events, screens and purchase
   * reports made after it wait until it switched the identity, which the
   * native client announces at once, before it waits for Voidhash. A change
   * that switches nothing lets them go on when it starts (an `identify()` of
   * `target`, already the identity) or when it settles.
   */
  private enqueueIdentityChange<T>(
    operation: () => Promise<Result<T, VoidhashError>>,
    target: Option.Option<string> = Option.none(),
  ): Promise<Result<T, VoidhashError>> {
    this.initialDistinctId = Option.none();
    this.identityChangesCalled += 1;
    const change = this.identityChangesCalled;
    const settled = this.enqueueInIdentityOrder(() => {
      this.identityChangeRunning = Option.some(change);
      const current = Option.flatMap(this.native, (native) => native.currentDistinctId());
      // With a consent the identify() may still grant, events wait for it to settle.
      if (
        Option.isSome(target) &&
        Option.contains(current, target.value) &&
        this.analyticsConsent === "granted"
      ) {
        this.identityChangeSwitched(change);
      }
      return operation();
    });
    const switched = () => {
      // An identity announced from here on is not this change's switch.
      if (Option.contains(this.identityChangeRunning, change)) {
        this.identityChangeRunning = Option.none();
      }
      this.identityChangeSwitched(change);
    };
    void settled.then(switched, switched);
    return settled;
  }

  /**
   * Identity change number `change` switched the identity, or will not: sends
   * the events and screens held for it and lets the purchase reports go on.
   * Changes run one at a time, so the ones before it have switched too.
   */
  private identityChangeSwitched(change: number) {
    if (change <= this.identityChangesSwitched) return;
    this.identityChangesSwitched = change;
    const isDue = (held: { readonly after: number }) => held.after <= change;
    const events = this.eventsHeldForIdentity.splice(
      0,
      this.eventsHeldForIdentity.filter(isDue).length,
    );
    events.forEach((event) => event.send());
    const reports = this.reportsHeldForIdentity.splice(
      0,
      this.reportsHeldForIdentity.filter(isDue).length,
    );
    reports.forEach((report) => report.proceed());
  }

  /** Whether an identity change called before now has not switched the identity yet. */
  private awaitsIdentityChange() {
    return this.identityChangesSwitched < this.identityChangesCalled;
  }

  /**
   * Keeps an event or a screen until the identity changes called before it
   * switched the identity, then calls `send` with the time it was captured
   * at. In memory, as the native client holds events before it starts: past
   * {@link MAX_EVENTS_HELD_FOR_IDENTITY} the oldest is dropped and reported.
   */
  private holdEventForIdentity(
    operation: "capture" | "screen",
    name: string,
    send: (capturedAt: number) => void,
    // oxlint-disable-next-line effect/use-clock-service -- the time of the app's call, outside any Effect, as the native client stamps an event it is handed.
    capturedAt = Date.now(),
  ) {
    this.eventsHeldForIdentity.push({
      after: this.identityChangesCalled,
      name,
      operation,
      // Whether it may be recorded is settled as it is sent: the consent may
      // have changed since, and an `identify()` can grant a pending one.
      send: () => {
        if (Option.isSome(this.analyticsIntake(operation, name))) send(capturedAt);
      },
    });
    if (this.eventsHeldForIdentity.length <= MAX_EVENTS_HELD_FOR_IDENTITY) return;
    Option.map(Option.fromUndefinedOr(this.eventsHeldForIdentity.shift()), (dropped) =>
      this.emitDiagnostic({
        code: "ANALYTICS_EVENT_DROPPED",
        kind: "eviction",
        message: `Dropped "${dropped.name}": more than ${MAX_EVENTS_HELD_FOR_IDENTITY} events were captured while identify(), reset() or signOut() was switching the identity`,
        operation: dropped.operation,
        retryable: false,
      }),
    );
  }

  /** Resolves once the identity changes called before now switched the identity. */
  private afterIdentityChanges(): Promise<void> {
    if (!this.awaitsIdentityChange()) return Promise.resolve();
    return new Promise((proceed) => {
      this.reportsHeldForIdentity.push({ after: this.identityChangesCalled, proceed });
    });
  }

  /**
   * Runs `operation` once `init()` has settled, after every identity change
   * and group call made before it.
   */
  private enqueueInIdentityOrder<T>(
    operation: () => Promise<Result<T, VoidhashError>>,
  ): Promise<Result<T, VoidhashError>> {
    const next = this.identityChangeTail.then(async () => {
      const initialized = await this.init();
      if (initialized.isErr()) return Result.err(initialized.error);
      return operation();
    });
    this.identityChangeTail = next.then(
      () => undefined,
      () => undefined,
    );
    return next;
  }

  /**
   * Starts the native client from local state: identity, caches and queues
   * are loaded without waiting for the network, and the refreshes, store
   * observation and delivery continue in the background. Resolves
   * immediately without touching the native client when the client was
   * created with `enabled: false`.
   *
   * An app launched in the background before the device has been unlocked
   * since it started (on Android, only an app with a `directBootAware`
   * component) cannot read anything the SDK stored, so this waits for that
   * first unlock; events captured meanwhile are kept.
   *
   * Idempotent: a call that overlaps a running `init()` joins it, and a call
   * on an initialized client resolves at once. A call made while `end()` is
   * still running waits for it and then starts the client again, unless
   * another client took over its storage meanwhile: then this one stays ended
   * and the call answers `VOIDHASH_CLIENT_NOT_INITIALIZED`.
   */
  async init(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const pending = this.transition;
    if (Option.isSome(pending) && pending.value.to === "initialized") {
      return pending.value.settled;
    }
    if (Option.isNone(pending) && this._isInitialized) return Result.ok(undefined);
    return this.runTransition("initialized", async () => {
      if (Option.isSome(pending)) {
        await pending.value.settled;
        // A client that took the namespace over meanwhile has asked this one
        // to end, and waits for that. Starting here would in turn wait for
        // that client to end, so neither would ever finish.
        const takenOver = Option.exists(
          MutableHashMap.get(liveClients, this.slot),
          (owner) => owner !== this,
        );
        if (takenOver && Option.exists(this.transition, (current) => current.to === "ended")) {
          return Result.err(new NotInitializedError());
        }
      }
      return this.runInit();
    });
  }

  private async runInit(): Promise<Result<void, VoidhashError>> {
    await this.claimNamespace();
    const native = this.nativeClient();
    if (Option.isNone(native)) {
      this.releaseNamespace();
      return this.swallowed(
        "init",
        Result.err(
          new VoidhashError(
            "FAILED_TO_INITIALIZE_VOIDHASH_CLIENT",
            `FAILED_TO_INITIALIZE_VOIDHASH_CLIENT: the Voidhash native module is missing. Rebuild the app after installing ${this.setup.packageName}.`,
          ),
        ),
      );
    }
    // Before the start, so what the app throws while it runs is reported too.
    if (this.setup.errors.captureUnhandled)
      this.stopErrors ??= observeUnhandledErrors(
        this.setup.errors.captureUnhandled,
        this.errorReporter.report,
      );
    const starting = native.value.start(this.configuration());
    if (this.setup.automaticDeepLinks && this.setup.listenForLinks) {
      // Listen during startup, but never wait for the OS or a short link to finish resolving.
      let active = true;
      const failed = () => {
        if (active)
          this.emitDiagnostic({
            code: "BACKGROUND_TASK_FAILED",
            kind: "configuration",
            operation: "automaticDeepLinks",
            message: "Could not read an incoming link",
            retryable: false,
          });
      };
      const listen = this.setup.listenForLinks;
      const attached = EffectResult.try(() =>
        listen((initial, url) => {
          void starting.then(async (result) => {
            if (!active || result.isErr() || (initial && !native.value.claimInitialURL()) || !url)
              return;
            const link = await native.value.handleDeepLink(url);
            if (link.isErr()) failed();
          });
        }, failed),
      );
      if (EffectResult.isFailure(attached)) failed();
      this.stopLinks = () => {
        active = false;
        if (EffectResult.isSuccess(attached)) attached.success();
      };
    }
    const started = await starting;
    if (started.isErr()) {
      this.stopLinks?.();
      this.stopLinks = undefined;
      this.stopErrors?.();
      this.stopErrors = undefined;
      this.releaseNamespace();
      return this.swallowed("init", started);
    }
    this.initialDistinctId = Option.none();
    this.chosenAnalyticsConsent = Option.none();
    this.chosenAdAttributionConsent = Option.none();
    // A native client that cannot say leaves the consent this facade configured.
    this.analyticsConsent = Option.getOrElse(
      native.value.getAnalyticsConsent(),
      () => this.analyticsConsent,
    );
    this.ended = false;
    this._isInitialized = true;
    this.measurementListeners?.forEach(({ method, id }) => native.value.subscribe(method, id));
    this.pushHandling.onStarted(native.value);
    // Hooks that loaded for the previous run (an `end()` dropped what it loaded) load again.
    this.atomRegistry.update(clientRunAtom, (runs) => runs + 1);
    return Result.ok(undefined);
  }

  /**
   * Makes this client the owner of its storage namespace (of the process,
   * where it runs one native client), ending the client that owned it until
   * now. It is the owner before that client has ended, so identity and
   * purchase calls made on a replaced client of the same namespace meanwhile
   * already go to this one instead of starting the replaced one again.
   */
  private async claimNamespace(): Promise<void> {
    const owner = MutableHashMap.get(liveClients, this.slot);
    MutableHashMap.set(liveClients, this.slot, this);
    if (Option.isNone(owner) || owner.value === this) return;
    if (__DEV__) {
      // oxlint-disable-next-line effect/use-console-service -- development-only guidance for a misconfigured integration, outside any SDK runtime.
      console.warn(
        owner.value.namespace === this.namespace
          ? "[voidhash] A second client for the same publishable key and base URL replaced the first one. Create the client once, at module scope."
          : "[voidhash] A client for another publishable key or base URL ended the one that was running: Android runs one Voidhash client at a time.",
      );
    }
    await owner.value.end();
  }

  /** Gives up this client's storage namespace, if it still owns it. */
  private releaseNamespace() {
    if (Option.exists(MutableHashMap.get(liveClients, this.slot), (owner) => owner === this)) {
      MutableHashMap.remove(liveClients, this.slot);
    }
  }

  /**
   * Ends the client: flushes for at most about two seconds, persists what is
   * still queued and stops native subscriptions and timers. Registered listeners
   * resume on the next `init()`. Whatever was
   * not delivered goes out after the next `init()`. An `init()` still running
   * is waited for first. The client stops being initialized as soon as the
   * teardown begins: reads answer `VOIDHASH_CLIENT_NOT_INITIALIZED` from then
   * on. Afterwards `capture()` drops events with a diagnostic and `init()`
   * starts the client again. Overlapping calls share one teardown. No-ops on
   * a disabled client.
   */
  async end(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const pending = this.transition;
    if (Option.isSome(pending) && pending.value.to === "ended") return pending.value.settled;
    return this.runTransition("ended", async () => {
      if (Option.isSome(pending)) await pending.value.settled;
      this.stopLinks?.();
      this.stopLinks = undefined;
      this.stopErrors?.();
      this.stopErrors = undefined;
      const started = this.started();
      if (started.isErr()) {
        this.releaseNamespace();
        return Result.err(started.error);
      }
      // Events still waiting for an identity change were captured before this
      // call: the native client takes them now, under the identity in effect,
      // and its shutdown stores them with the rest.
      this.eventsHeldForIdentity.splice(0).forEach((event) => event.send());
      // Not initialized while the native client shuts down: it refuses calls
      // from here on, and an `init()` made meanwhile has to start it again.
      this._isInitialized = false;
      const shutdown = await started.value.shutdown().finally(() => {
        // Torn down whatever the native client answered: a client left
        // half-running would keep owning its storage namespace.
        this.ended = true;
        this.releaseNamespace();
      });
      return shutdown.map(() => undefined);
    });
  }

  /** Whether the client is initialized. Always false while the client is disabled. */
  get isInitialized() {
    return this._isInitialized;
  }

  /** Whether this client does anything at all, fixed at construction by the `enabled` option. */
  get isEnabled() {
    return this.setup.enabled;
  }

  /** Whether the SDK currently runs in observer ("read-only") mode. */
  get isReadOnly() {
    return this.readOnly;
  }

  /**
   * Switches observer mode at runtime, so an app migrating onto Voidhash can
   * flip from watching another SDK's purchases to owning them without
   * recreating the client. A purchase that already started keeps the mode it
   * started with. No-ops in effect on a disabled client.
   */
  setReadOnly(readOnly: boolean) {
    this.readOnly = readOnly;
    Option.map(this.native, (native) => native.setReadOnly(readOnly));
  }

  /**
   * Records the end user's answers, all at once or one by one: only the
   * choices it names change.
   *
   * `analytics` and `adAttribution` belong to the device. They take effect at
   * once, also before `init()`, and stay when someone signs in or out.
   * `adDataSharing`, `adPersonalization` and `refundData` belong to the person:
   * they wait for initialization, run in call order with identity changes, and
   * go with a visitor into the user they sign in as.
   *
   * The order inside one call does not matter. Granting `adDataSharing` or
   * `adPersonalization` needs analytics consent, given before or in the same
   * call; `refundData` never does. A refusal is always recorded, and sent and
   * retried until Voidhash has it. `"pending"` means no answer: an agreement
   * given on this device earlier is taken back, as is a refusal of
   * `refundData`, and otherwise Voidhash is told nothing.
   *
   * With `tcfConsent`, the last answer wins, from the consent platform or from
   * here.
   *
   * An `Err` with `CONSENT_NOT_STORED` names the choices that could not be
   * recorded; the others were. A value or a name it does not know is an
   * `INVALID_ARGUMENT` error and changes nothing.
   */
  async setConsent(choices: ConsentChoices): Promise<Result<void, VoidhashError>> {
    const invalid = invalidConsent(choices);
    if (Option.isSome(invalid)) return Result.err(invalid.value);
    const replacement = this.setup.enabled ? this.replacement() : Option.none();
    if (Option.isSome(replacement)) return replacement.value.setConsent(choices);
    const { device, person } = splitConsent(choices);
    if (choices.analytics !== undefined) {
      this.analyticsConsent = choices.analytics;
      if (choices.analytics === "granted") this.analyticsConsentDeniedReported = false;
    }
    if (choices.adAttribution !== undefined) {
      this.adAttributionConsent = Option.some(choices.adAttribution);
    }
    if (!this.setup.enabled) return Result.ok(undefined);
    const wasAllowed = this.analyticsConsent === "granted";

    const onDevice = this.setDeviceConsent(choices, device);
    if (R.isEmptyRecord(person)) return onDevice;
    const ofPerson = await this.enqueueInIdentityOrder(async () => {
      await onDevice;
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return started.value.setConsent(person);
    });
    const stored = await onDevice;
    if (stored.isErr()) return stored;
    if (ofPerson.isErr()) return Result.err(ofPerson.error);
    // An agreement that a later withdrawal of analytics stopped is no failure of this call.
    const isWithdrawnSince = wasAllowed && this.getAnalyticsConsent() !== "granted";
    return Arr.isReadonlyArrayEmpty(ofPerson.value) || isWithdrawnSince
      ? Result.ok(undefined)
      : Result.err(new ConsentNotStoredError(ofPerson.value));
  }

  /** Applies the choices that belong to the device, as {@link setAnalyticsConsent} does before and after the start. */
  private async setDeviceConsent(
    { adAttribution, analytics }: ConsentChoices,
    device: Record<string, string>,
  ): Promise<Result<void, VoidhashError>> {
    if (R.isEmptyRecord(device)) return Result.ok(undefined);
    if (Option.isSome(this.transition)) await this.transition.value.settled;
    const started = this.started();
    if (started.isOk()) return (await started.value.setConsent(device)).map(() => undefined);
    if (adAttribution !== undefined) this.chosenAdAttributionConsent = Option.some(adAttribution);
    if (analytics !== undefined) {
      this.chosenAnalyticsConsent = Option.some(analytics);
      await Option.match(this.native, {
        onNone: () => Promise.resolve(),
        onSome: (native) => native.setAnalyticsConsent(analytics),
      });
    }
    return Result.ok(undefined);
  }

  /**
   * Every choice in effect on this device now. `analytics` and `adAttribution`
   * are the device's: they stay when someone signs in or out. The others are
   * what the current person answered on this device, and `"pending"` when it does not know: before `init()` resolves,
   * for another user who signed in, after `signOut()` or `reset()`, after a
   * reinstall, and for an answer given on another device.
   */
  getConsent(): Required<ConsentChoices> {
    const inEffect: Record<string, string> = this._isInitialized
      ? Option.match(this.native, { onNone: () => ({}), onSome: (native) => native.getConsent() })
      : {};
    const ofPerson = (consent: unknown) => (isAnalyticsConsent(consent) ? consent : "pending");
    return {
      adAttribution: this.getAdAttributionConsent(),
      adDataSharing: ofPerson(inEffect["adDataSharing"]),
      adPersonalization: ofPerson(inEffect["adPersonalization"]),
      analytics: this.getAnalyticsConsent(),
      refundData: ofPerson(inEffect["refundData"]),
    };
  }

  /**
   * The end user's analytics consent in effect: the last
   * {@link setAnalyticsConsent} value, else (once `init()` has read it) the
   * stored one, else the `analyticsConsent` option.
   */
  getAnalyticsConsent(): AnalyticsConsent {
    return this.analyticsConsent;
  }

  /**
   * Records whether the end user consents to usage analytics. Takes effect
   * immediately and is stored on the device, where it takes precedence over
   * the `analyticsConsent` option on later launches; `reset()` and
   * `signOut()` keep it.
   *
   * `"denied"` and `"pending"` stop all analytics: events, screens, lifecycle
   * events and paywall impressions are dropped. Install attribution follows
   * the separate attribution decision when set. Every analytics event
   * still queued on the device is discarded together with the analytics
   * session. Purchases, restores, entitlements, `identify()`, person
   * attributes, groups, feature flags and paywalls are unaffected. `"granted"`
   * resumes analytics for what is captured from then on.
   *
   * Called before `init()` the consent applies at once and is stored when
   * `init()` runs. An `Err` with `FAILED_TO_SET_ANALYTICS_CONSENT` means the
   * consent applies to this process but could not be stored; an invalid value
   * is an `INVALID_ARGUMENT` error and changes nothing.
   *
   * {@link setConsent} records this choice too, together with the others.
   */
  async setAnalyticsConsent(consent: AnalyticsConsent): Promise<Result<void, VoidhashError>> {
    if (!isAnalyticsConsent(consent)) {
      return Result.err(
        new InvalidArgumentError(
          `setAnalyticsConsent() needs "granted", "denied" or "pending", got ${String(consent)}`,
        ),
      );
    }
    this.analyticsConsent = consent;
    if (consent === "granted") this.analyticsConsentDeniedReported = false;
    if (!this.setup.enabled) return Result.ok(undefined);
    if (Option.isSome(this.transition)) await this.transition.value.settled;
    const started = this.started();
    if (started.isErr()) {
      // Stored by the next start, and told to a native client that already
      // holds events captured before it, so a consent other than granted
      // discards them.
      this.chosenAnalyticsConsent = Option.some(consent);
      await Option.match(this.native, {
        onNone: () => Promise.resolve(),
        onSome: (native) => native.setAnalyticsConsent(consent),
      });
      return Result.ok(undefined);
    }
    const stored = await started.value.setAnalyticsConsent(consent);
    if (stored.isErr()) return Result.err(stored.error);
    return stored.value
      ? Result.ok(undefined)
      : Result.err(
          new VoidhashError(
            "FAILED_TO_SET_ANALYTICS_CONSENT",
            "FAILED_TO_SET_ANALYTICS_CONSENT: the consent applies now but could not be stored on the device",
          ),
        );
  }

  /**
   * The end user's ad attribution consent in effect: the last
   * {@link setAdAttributionConsent} value, else (once `init()` has read it)
   * the stored one, else the `adAttributionConsent` option. While the app has
   * set none of them, it follows {@link getAnalyticsConsent}.
   */
  getAdAttributionConsent(): AdAttributionConsent {
    const inEffect = this._isInitialized
      ? Option.flatMap(this.native, (native) => native.getAdAttributionConsent())
      : Option.none<AdAttributionConsent>();
    return Option.getOrElse(
      Option.orElse(inEffect, () => this.adAttributionConsent),
      () => this.analyticsConsent,
    );
  }

  /**
   * Records whether the end user agrees to Voidhash reading which ad brought
   * this install. Takes effect immediately and is stored on the device, where
   * it takes precedence over the `adAttributionConsent` option on later
   * launches; `reset()` and `signOut()` keep it.
   *
   * `"granted"` attributes the install on this launch, however late: after an
   * `identify()`, and after launches on which the consent was pending or
   * denied. An install is read once. `"denied"` and `"pending"` ask nothing of
   * Apple Ads, Google Play or Meta's apps, cancel a read or a send in progress
   * and discard unsent attribution. If an install was already reported,
   * Voidhash receives a withdrawal and removes its ad identifiers.
   *
   * It is independent of {@link setAnalyticsConsent} from the first call on:
   * with analytics denied, a granted install is still read and reported
   * with its touch. While `installAttribution` is `false` nothing is read, whatever
   * the consent.
   *
   * Called before `init()` the consent is stored and applied when `init()`
   * runs. An `Err` with `FAILED_TO_SET_AD_ATTRIBUTION_CONSENT` means the
   * consent could not be stored; an invalid value is an `INVALID_ARGUMENT`
   * error and changes nothing.
   *
   * {@link setConsent} records this choice too, together with the others.
   */
  async setAdAttributionConsent(
    consent: AdAttributionConsent,
  ): Promise<Result<void, VoidhashError>> {
    if (!isAdAttributionConsent(consent)) {
      return Result.err(
        new InvalidArgumentError(
          `setAdAttributionConsent() needs "granted", "denied" or "pending", got ${String(consent)}`,
        ),
      );
    }
    this.adAttributionConsent = Option.some(consent);
    if (!this.setup.enabled) return Result.ok(undefined);
    if (Option.isSome(this.transition)) await this.transition.value.settled;
    const started = this.started();
    if (started.isErr()) {
      this.chosenAdAttributionConsent = Option.some(consent);
      return Result.ok(undefined);
    }
    const stored = await started.value.setAdAttributionConsent(consent);
    if (stored.isErr()) return Result.err(stored.error);
    return stored.value
      ? Result.ok(undefined)
      : Result.err(
          new VoidhashError(
            "FAILED_TO_SET_AD_ATTRIBUTION_CONSENT",
            "FAILED_TO_SET_AD_ATTRIBUTION_CONSENT: the consent applies now but could not be stored on the device",
          ),
        );
  }

  /**
   * Returns the current person snapshot together with how much to trust it.
   * The answer comes from cache whenever one exists — a stale entry is served
   * while a refresh runs behind the read — so this never waits long on the
   * network and never fails because the server is unreachable. Pass
   * `{ forceFetch: true }` to prefer the server. Answers an empty snapshot
   * while disabled.
   */
  async getCurrentPerson(
    options: { forceFetch?: boolean } = {},
  ): Promise<Result<CurrentPersonResult, VoidhashError>> {
    if (!this.setup.enabled) {
      return Result.ok({ isExpired: false, isStale: false, person: null, reason: "no-cache" });
    }
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getCurrentPerson(options);
  }

  /**
   * Checks whether the current person holds an active grant for a perk.
   *
   * Cache-first: a fresh snapshot answers immediately, a stale one is served
   * while a refresh runs behind the read, and an entitlement granted before
   * the device went offline keeps answering `true`. The result always says how
   * fresh it is (`isStale`, `isExpired`, `reason`) — it never fails because
   * the server is unreachable. Pass `{ forceFetch: true }` to prefer the
   * server.
   */
  async hasPerk(
    perkSlug: PerkSlug,
    options: {
      /**
       * @deprecated No longer read. A stale answer beats no answer, so the
       * cached grant is always served. Branch on `isStale`/`isExpired` in the
       * result instead. Removed in a future release.
       */
      allowStale?: boolean;
      /** Prefer the server, waiting for it before answering. */
      forceFetch?: boolean;
    } = {},
  ): Promise<Result<HasPerkResult, VoidhashError>> {
    if (!this.setup.enabled) {
      return Result.ok({
        hasAccess: false,
        isExpired: false,
        isStale: false,
        reason: "no-cache",
      });
    }
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.hasPerk(perkSlug, { forceFetch: options.forceFetch });
  }

  /** Wait up to 3 seconds by default. A pending result can change after the timeout. */
  async getAttribution({ timeoutMs = 3000 }: { timeoutMs?: number } = {}): Promise<
    Result<InstallAttribution, VoidhashError>
  > {
    if (!this.setup.enabled) return Result.ok({ status: "unavailable", data: {} });
    if (!Number.isSafeInteger(timeoutMs) || timeoutMs < 0 || timeoutMs > 2147483647)
      return Result.err(
        new InvalidArgumentError("timeoutMs must be a non-negative 32-bit integer"),
      );
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getAttribution(timeoutMs);
  }

  /** Listen for the current install answer and later changes. Returns an unsubscribe function. */
  onAttribution(listener: (answer: InstallAttribution) => void): () => void {
    return this.observeMeasurement({ method: "onAttribution", listener });
  }

  /** Listen for routes, including a deferred route replayed once to the first listener. */
  onDeepLink(listener: (link: DeepLink) => void): () => void {
    return this.observeMeasurement({ method: "onDeepLink", listener });
  }

  /**
   * Listen for what came of links to web purchases your app was opened with, which the SDK redeems
   * itself, or on Android also of the one that led to the store before the first launch. The first
   * listener also gets results from before it was added. Returns an unsubscribe function.
   */
  onRedemption(listener: (result: RedemptionResult) => void): () => void {
    return this.observeMeasurement({ method: "onRedemption", listener });
  }

  private observeMeasurement(entry: MeasurementListener) {
    if (!this.setup.enabled) return () => {};
    const id = ++this.nextSubscription;
    this.measurementListeners ??= [];
    this.measurementListeners.push({ id, ...entry });
    const started = this.started();
    if (started.isOk()) started.value.subscribe(entry.method, id);
    return () => {
      if (!this.measurementListeners) return;
      const index = this.measurementListeners.findIndex((item) => item.id === id);
      if (index < 0) return;
      this.measurementListeners.splice(index, 1);
      const current = this.started();
      if (current.isOk()) current.value.unsubscribe(id);
    };
  }

  /**
   * Pass a URL to the SDK when the app handles links itself. This never navigates. A link to a web
   * purchase is redeemed: its path is empty, and `onRedemption()` says what came of it.
   */
  async handleDeepLink(url: string): Promise<Result<DeepLink, VoidhashError>> {
    if (!this.setup.enabled)
      return Result.ok({ url, path: "", params: {}, data: {}, isDeferred: false });
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.handleDeepLink(url);
  }

  /**
   * Redeems a link to a web purchase your app got another way, such as from a scanned code: the
   * purchase becomes the current person's, who needs no account. Links your app is opened with need
   * no call; see `onRedemption()`. An address that is no such link answers `invalid`. Redeeming a
   * link again as the same person answers the same, so it can be retried: offline the error is
   * `FAILED_TO_REDEEM_LINK` with the reason `offline`.
   */
  async redeem(url: string): Promise<Result<RedemptionResult, VoidhashError>> {
    if (!this.setup.enabled)
      return Result.err(
        new VoidhashError(
          "FAILED_TO_REDEEM_LINK",
          "FAILED_TO_REDEEM_LINK: the client was created with `enabled: false`",
        ),
      );
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.redeem(url);
  }

  /**
   * Makes a short link the current person can share. It opens your app at `path` with `data`, and
   * for someone without the app the right store, after which their first launch gets both through
   * `onDeepLink()`. Asking again for the same content returns the same link, also after the person
   * signs in, so call it whenever they tap share. It needs the network: offline the error is
   * `FAILED_TO_CREATE_LINK` with the reason `offline`.
   */
  async createLink(options: CreateLinkOptions): Promise<Result<VoidhashLink, VoidhashError>> {
    if (!this.setup.enabled)
      return Result.err(
        new VoidhashError(
          "FAILED_TO_CREATE_LINK",
          "FAILED_TO_CREATE_LINK: the client was created with `enabled: false`",
        ),
      );
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.createLink(options);
  }

  /**
   * Returns what the current person shares to invite friends with the referral program `program`,
   * its key in Studio: their link and code, which stay the same, how many friends joined, and
   * their own rewards. While the program is off the error is `FAILED_TO_GET_REFERRAL` with the
   * reason `programNotFound`.
   */
  async getReferral(program: string): Promise<Result<Referral, VoidhashError>> {
    const running = this.aboutReferrals("FAILED_TO_GET_REFERRAL");
    return running.isErr() ? Result.err(running.error) : running.value.getReferral(program);
  }

  /**
   * Has the current person join with the referral code a friend gave them, and answers what came of
   * it: a code that does not count is an answer, not an error. Upper and lower case, spaces and
   * dashes don't matter, and entering a code again is safe. Ask for it before the paywall: only
   * what the person does after joining earns the rewards. After an error, such as
   * `FAILED_TO_APPLY_REFERRAL_CODE` with the reason `offline`, the code was not entered.
   */
  async applyReferralCode(code: string): Promise<Result<ReferralCodeAnswer, VoidhashError>> {
    const running = this.aboutReferrals("FAILED_TO_APPLY_REFERRAL_CODE");
    return running.isErr() ? Result.err(running.error) : running.value.applyReferralCode(code);
  }

  private aboutReferrals(code: "FAILED_TO_GET_REFERRAL" | "FAILED_TO_APPLY_REFERRAL_CODE") {
    return this.setup.enabled
      ? this.started()
      : Result.err(
          new VoidhashError(code, `${code}: the client was created with \`enabled: false\``),
        );
  }

  /** Read the ATT decision without prompting. Android returns not_applicable. */
  async getTrackingAuthorizationStatus(): Promise<
    Result<TrackingAuthorizationStatus, VoidhashError>
  > {
    if (!this.setup.enabled || this.setup.platform !== "ios") return Result.ok("not_applicable");
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getTrackingAuthorizationStatus();
  }

  /** Ask Apple for tracking authorization. Requires NSUserTrackingUsageDescription on iOS. */
  async requestTrackingAuthorization(): Promise<
    Result<TrackingAuthorizationStatus, VoidhashError>
  > {
    if (!this.setup.enabled || this.setup.platform !== "ios") return Result.ok("not_applicable");
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.requestTrackingAuthorization();
  }

  /**
   * Record the person's choice about personalized ads. Revocation needs no analytics consent.
   *
   * {@link setConsent} records this choice too, together with the others.
   */
  async setAdPersonalization(granted: boolean): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.setAdPersonalization(granted);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return started.value.setAdPersonalization(granted === true);
    });
  }

  /** Register a push token for the current identity. Defaults to APNs on iOS and FCM on Android. */
  async registerPushToken(
    token: string,
    provider: PushProvider = this.setup.platform === "ios" ? "apns" : "fcm",
  ): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.registerPushToken(token, provider);
    if (
      !P.isString(token) ||
      !token.trim() ||
      !(
        provider === "fcm" ||
        provider === "expo" ||
        (provider === "apns" && this.setup.platform === "ios")
      )
    )
      return Result.err(
        new InvalidArgumentError("Expected a non-empty token and a supported push provider"),
      );
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return started.value.registerPushToken(token, provider);
    });
  }

  /** Stop delivery to the registered device, including when the app is offline. */
  async unregisterPushToken(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.unregisterPushToken();
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return started.value.unregisterPushToken();
    });
  }

  /**
   * What your app's push notifications can be about, and which of it the
   * current person gets. While Voidhash cannot be reached it answers with the
   * topics last read on this device, and fails only when there are none.
   * Answers no topics while disabled.
   */
  async getTopics(): Promise<Result<ReadonlyArray<Topic>, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok([]);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.getTopics();
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getTopics();
  }

  /**
   * Subscribes the current person to a push topic, or unsubscribes them. The
   * choice is stored on the device and delivered in the background, also after
   * an outage or a restart. One Voidhash refuses, as for a topic that no longer
   * exists, is dropped and reported as the `PUSH_TOPIC_CHOICE_REFUSED`
   * diagnostic.
   */
  async setTopic(topicId: string, subscribed: boolean): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.setTopic(topicId, subscribed);
    if (!P.isString(topicId) || !topicId.trim() || !P.isBoolean(subscribed))
      return Result.err(
        new InvalidArgumentError("Expected a push topic's id and whether the person is subscribed"),
      );
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return started.value.setTopic(topicId, subscribed);
    });
  }

  /** Report one impression with analytics consent. Invalid revenue is dropped with a diagnostic. */
  async trackAdRevenue(revenue: AdRevenue): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    // Validate before Nitro converts JS numbers to integers or reads optional strings.
    const valid = EffectResult.try(
      () =>
        P.isString(revenue.adNetwork) &&
        revenue.adNetwork.trim() !== "" &&
        Number.isSafeInteger(revenue.revenueMicros) &&
        revenue.revenueMicros >= 0 &&
        P.isString(revenue.currency) &&
        /^[a-z]{3}$/i.test(revenue.currency) &&
        (revenue.precision === undefined ||
          ["exact", "estimated", "publisher_defined", "unknown"].includes(revenue.precision)) &&
        [
          revenue.mediation,
          revenue.adUnitId,
          revenue.placement,
          revenue.format,
          revenue.impressionId,
        ].every((v) => v === undefined || P.isString(v)),
    );
    if (EffectResult.isFailure(valid) || !valid.success) {
      this.emitDiagnostic({
        code: "ANALYTICS_EVENT_INVALID",
        kind: "eviction",
        operation: "trackAdRevenue",
        message: "Ignored invalid ad revenue",
        retryable: false,
      });
      return Result.ok(undefined);
    }
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.trackAdRevenue(revenue);
  }

  /**
   * Merge defaults for later analytics events. Event values win and names starting with $ are
   * ignored. `{ once: true }` keeps the value of a property that is already set.
   */
  async setEventProperties(
    properties: Record<string, unknown>,
    options?: EventPropertiesOptions,
  ): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.setEventProperties(properties, options?.once === true);
  }

  /** Remove one default event property. */
  async unsetEventProperty(name: string): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled || name.startsWith("$")) return Result.ok(undefined);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.unsetEventProperty(name);
  }

  /** Remove all event defaults. Reset also clears them. */
  async clearEventProperties(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.clearEventProperties();
  }

  /**
   * Ask the iOS SDK to update Apple's conversion value when allowed. Android does nothing.
   *
   * With `target: "reengagement"` the value is for the ad that last brought the person back, and
   * the install's value stays as it is. `true` in place of the options still locks the window.
   */
  async updateConversionValue(
    fine: number,
    coarse: ConversionValue,
    options: ConversionValueOptions | boolean = {},
  ): Promise<Result<"submitted" | "not_applicable", VoidhashError>> {
    if (!this.setup.enabled || this.setup.platform !== "ios") return Result.ok("not_applicable");
    if (
      !Number.isInteger(fine) ||
      fine < 0 ||
      fine > 63 ||
      !["low", "medium", "high"].includes(coarse)
    )
      return Result.err(
        new InvalidArgumentError("Expected a fine value from 0 to 63 and low, medium or high"),
      );
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.updateConversionValue(
      fine,
      coarse,
      P.isBoolean(options) ? { lockWindow: options } : options,
    );
  }

  /**
   * Sets person attributes without waiting on the network. Reserved
   * `email`/`name` keys map to the dedicated server fields (strings); any
   * other key is a custom trait whose value must be a string, a number, a
   * boolean or `null`. Anything else is an `INVALID_ARGUMENT` error and
   * nothing is written. The update is stored on the device and sent right
   * away, then retried until the server applies it; `flush()` waits for it.
   * Without analytics consent the SDK skips `$ad_data_sharing` and
   * `$ad_personalization` unless the value is `false`. Other attributes
   * are written regardless of consent.
   *
   * Like identity calls, it waits for initialization and runs in call order
   * with `identify()`, `reset()` and `signOut()`, so the attributes belong to
   * the person identified when this was called. Called right after an
   * `identify()` that wasn't awaited, it resolves once that identify settles.
   */
  async setPersonAttributes(attributes: PersonAttributes): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const invalid = invalidPersonAttributes(attributes);
    if (Option.isSome(invalid)) return Result.err(invalid.value);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.setPersonAttributes(attributes);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return this.swallowed("setPersonAttributes", Result.err(started.error));
      return this.swallowed(
        "setPersonAttributes",
        await started.value.setPersonAttributes(attributes),
      );
    });
  }

  /**
   * Changes the current person's attributes by what they hold: adds to numbers,
   * changes lists, and sets or removes attributes. The whole call applies or
   * none of it, and once, however often it has to be sent.
   *
   * It resolves once the call is stored on the device, and is then sent in the
   * background, for the person who was current when it was made, also after a
   * sign-out or an app restart, and whatever the analytics consent. A call no
   * person could take, such as one naming an attribute twice, is an
   * `INVALID_ARGUMENT` error; with 500 calls waiting to be sent, it is
   * `PERSON_QUEUE_FULL`. One that does not fit what the person holds, such as
   * adding to a number where they have text, is dropped when it is sent, with
   * the `PERSON_WRITE_REJECTED` diagnostic.
   *
   * Waits for initialization and runs in call order with identity changes, as
   * {@link setPersonAttributes} does.
   */
  async updatePerson(operations: PersonOperations): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const invalid = invalidPersonOperations(operations);
    if (Option.isSome(invalid)) return Result.err(invalid.value);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.updatePerson(operations);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return this.swallowed("updatePerson", Result.err(started.error));
      return this.swallowed("updatePerson", await started.value.updatePerson(operations));
    });
  }

  /**
   * Records whether the end user agreed to you sharing their purchases with ad
   * platforms, as the person trait `$ad_data_sharing`. Voidhash sends a
   * person's purchases to a Conversions API you turned on only when it is
   * `true`.
   *
   * `true` needs analytics consent: it does nothing while that is not
   * granted. Once written, it also drops a revocation
   * still queued for the person. `false` is a revocation, which analytics
   * consent neither blocks nor discards: the native SDK stores it on the device
   * and retries it until Voidhash has written it, or for 48 hours while Voidhash
   * has no such person, and it records no analytics. When someone rejects
   * everything, call it next to `setAnalyticsConsent("denied")`. Withdrawing
   * analytics consent does not take this back by itself.
   *
   * Waits for initialization and runs in call order with identity changes, as
   * {@link setPersonAttributes} does.
   *
   * {@link setConsent} records this choice too, together with the others.
   */
  async setAdDataSharing(granted: boolean): Promise<Result<void, VoidhashError>> {
    return this.setPersonAttributes({ $ad_data_sharing: granted === true });
  }

  /**
   * Sets person attributes and reports whether the server confirmed them.
   * When the server cannot confirm the update now (it is unreachable, the key
   * was rejected, or an earlier write for this person is still queued) the
   * update is queued and the result is `deferred` with the last known
   * snapshot, rather than an error. Values, ordering and observer mode follow
   * {@link setPersonAttributes}: attributes are written whatever the analytics
   * consent and whether or not the client is read-only. The result is
   * `skipped` when only agreements to ad sharing or personalization were
   * supplied without analytics consent.
   */
  async setPersonAttributesSync(
    attributes: PersonAttributes,
  ): Promise<Result<SetPersonAttributesResult, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok({ person: null, status: "disabled" });
    const invalid = invalidPersonAttributes(attributes);
    if (Option.isSome(invalid)) return Result.err(invalid.value);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.setPersonAttributesSync(attributes);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return started.value.setPersonAttributesSync(attributes);
    });
  }

  /**
   * Returns the active analytics session id, or `undefined` before `init()`,
   * while disabled, or once the session has been idle past the inactivity
   * timeout. Reading does not extend the session.
   */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK method consumed by non-Effect app code; `undefined` is the documented "no active session" answer and mirrors the iOS and Android SDKs.
  getSessionId(): string | undefined {
    const started = this.started();
    return this.setup.enabled && started.isOk() ? started.value.getSessionId() : undefined;
  }

  /** Returns the current distinct id, or `Ok(null)` while disabled. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK method consumed by non-Effect app code; `null` is the documented answer of a disabled client.
  async getDistinctId(): Promise<Result<string | null, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(null);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getDistinctId();
  }

  /**
   * Identifies the user by switching the current distinct id. The switch
   * happens locally first, and the link from the previous (anonymous)
   * identity is stored on the device before it is sent; when the server
   * cannot confirm it now, the link is retried until it lands rather than
   * failing, and an anonymous purchaser keeps their cached access meanwhile.
   * Use {@link identifySync} to learn which of the two happened. Identity
   * calls wait for initialization and run in invocation order. Repeating the
   * same ID without profile changes preserves the session and cached state.
   * A blank ID is an `INVALID_ARGUMENT` error and leaves the identity alone.
   */
  async identify(
    externalUserId: string,
    options: { email?: string; name?: string } = {},
  ): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    if (!isNonBlankString(externalUserId)) {
      return Result.err(new InvalidArgumentError("identify() needs a non-blank distinct id"));
    }
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.identify(externalUserId, options);
    return this.enqueueIdentityChange(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return this.swallowed("identify", await started.value.identify(externalUserId, options));
    }, Option.some(externalUserId));
  }

  /**
   * Identifies the user and reports whether the server confirmed the switch
   * (`confirmed`, with the person) or the device switched locally and queued
   * the link for later delivery (`deferred`, with the last known snapshot
   * for that identity, if any). Only a verdict the Voidhash API will not
   * change — which also restores the previous identity — or a blank ID
   * (`INVALID_ARGUMENT`) is an `Err`.
   */
  async identifySync(
    externalUserId: string,
    options: { email?: string; name?: string } = {},
  ): Promise<Result<IdentifyResult, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok({ person: null, status: "disabled" });
    if (!isNonBlankString(externalUserId)) {
      return Result.err(new InvalidArgumentError("identifySync() needs a non-blank distinct id"));
    }
    const replacement = this.replacement();
    if (Option.isSome(replacement)) {
      return replacement.value.identifySync(externalUserId, options);
    }
    return this.enqueueIdentityChange(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return started.value.identifySync(externalUserId, options);
    }, Option.some(externalUserId));
  }

  /**
   * Starts a fresh visitor: a new anonymous distinct id and analytics session,
   * with no groups. When someone is signed in this is exactly `signOut()`;
   * when nobody is, `signOut()` does nothing and this still starts over, with
   * no event recorded. Use it for a shared device, or a guest starting over.
   */
  async reset(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.reset();
    return this.enqueueIdentityChange(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return this.swallowed("reset", await started.value.reset());
    });
  }

  /**
   * Signs the current user out: captures the built-in `$sign_out` event
   * (unless automatic lifecycle events are off or analytics consent is not
   * granted), flushes it under the signing-out identity, then resets to a
   * fresh anonymous distinct id and starts a new analytics session. Does
   * nothing when nobody is signed in, so it is safe to call whenever the app
   * finds no session; `reset()` is the call for a fresh anonymous visitor.
   */
  async signOut(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.signOut();
    return this.enqueueIdentityChange(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return this.swallowed("signOut", await started.value.signOut());
    });
  }

  /**
   * Puts the end user in a group, such as the company or workspace they use
   * your app as part of. Every event captured after the returned promise
   * resolves carries it in `$groups`, until `resetGroups()`, `reset()` or
   * `signOut()`; the native SDK stores it on the device with the distinct id,
   * one group per type.
   *
   * `properties` set the group's own properties, such as its `name` and
   * `plan`: strings, numbers or booleans. They are sent as a `$groupidentify`
   * event when given, or when the end user's group of that type changed.
   * Groups and their properties are sent whatever the analytics consent;
   * without it the `$groupidentify` goes out at once, on its own, and is not
   * retried if it fails.
   *
   * A group type is a lower-case letter followed by up to 63 lower-case
   * letters, digits or underscores, such as `company`, and a key has 1 to 256
   * characters; a number is kept as text. Any other is an `INVALID_ARGUMENT`
   * error. `null` properties count as none. Like identity calls, it waits for initialization and runs in call
   * order with `identify()`, `reset()` and `signOut()`.
   */
  async group(
    groupType: string,
    groupKey: string | number,
    // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK input from non-Effect app code, where a group without properties is naturally passed as null.
    properties?: GroupProperties | null,
  ): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const key = String(groupKey);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.group(groupType, key, properties);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return this.swallowed(
        "group",
        await started.value.group(groupType, key, Option.fromNullishOr(properties)),
      );
    });
  }

  /**
   * Replaces every group the end user is in, in one call: the groups to be in
   * by type, each an id or `{ id, ...properties }`. A type left out, or given
   * as `null` or `undefined`, is dropped. Safe to call whenever the groups
   * might have changed: a `$groupidentify` is sent only for a group whose id
   * or properties differ from what was last sent, so repeating a call sends
   * nothing. An empty object behaves like `resetGroups()`.
   *
   * An id is a string or a finite number. A group given with any other id, or
   * with none, is an `INVALID_ARGUMENT` error for the whole call, and nothing
   * changes. Types and ids otherwise follow the rules of `group()`: a group
   * whose type or id those refuse is left out. Runs in call order with `identify()`, `reset()` and `signOut()`.
   */
  async setGroups(groups: Groups): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.setGroups(groups);
    const invalid = invalidGroups(groups);
    if (Option.isSome(invalid)) return Result.err(invalid.value);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return this.swallowed("setGroups", await started.value.setGroups(groups));
    });
  }

  /** Takes the end user out of every group; later events carry no `$groups`. */
  async resetGroups(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.resetGroups();
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return Result.err(started.error);
      return this.swallowed("resetGroups", await started.value.resetGroups());
    });
  }

  /**
   * The groups the end user belongs to, by group type, as `group()` set them:
   * `{}` before `init()` resolves, while disabled, and when they belong to none.
   */
  getGroups(): Readonly<Record<string, string>> {
    const started = this.started();
    return this.setup.enabled && started.isOk() ? started.value.getGroups() : {};
  }

  /**
   * Evaluates feature flags for the current person, cache-first: `flagKeys`
   * (every flag when omitted), each with its enabled state, variant key
   * (`null` without a variant) and payload. Returns no flags while disabled.
   *
   * It counts nobody in an A/B test, so it can load flags ahead of time:
   * `getFeatureFlag()` reads one flag and counts.
   */
  async getFeatureFlags(
    flagKeys?: ReadonlyArray<FeatureFlagKey>,
  ): Promise<Result<FeatureFlagsResult, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(DISABLED_FEATURE_FLAGS);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getFeatureFlags(flagKeys);
  }

  /**
   * Reads one flag for the current person, cache-first, as
   * `getFeatureFlags([key])` does; `Ok(null)` when it is unknown, or not
   * evaluated within `featureFlags.maxWaitMs` and without a default.
   *
   * When an A/B test decides the flag, reading it counts the person in the
   * test, once, from this moment. Read it where the flag changes something, or
   * pass `recordsExposure: false` and call `recordExposure()` there.
   */
  async getFeatureFlag(
    key: FeatureFlagKey,
    options: FeatureFlagReadOptions = {},
    // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK method consumed by non-Effect app code; `null` is the documented "unknown flag" answer.
  ): Promise<Result<SdkFeatureFlag | null, VoidhashError>> {
    const evaluation = await this.getFeatureFlags([key]);
    if (evaluation.isOk() && options.recordsExposure !== false) this.recordExposure(key);
    return evaluation.map(({ flags }) => flags.find((flag) => flag.key === key) ?? null);
  }

  /**
   * Counts the current person in the A/B test that decides a flag, from this
   * moment. Call it where the flag changes something for them, after reading
   * the flag with `recordsExposure: false` or among many. The test counts a
   * person once, so calling it again is harmless.
   *
   * Returns at once and never throws. Nothing is recorded for a flag that is
   * not evaluated yet or no A/B test decides, nor without analytics consent:
   * someone who refused it is in no test's results. An exposure recorded
   * offline is sent later, with the time it was recorded at.
   */
  recordExposure(key: FeatureFlagKey): void {
    if (!this.setup.enabled) return;
    const started = this.started();
    if (started.isOk()) started.value.recordExposure(key);
  }

  /**
   * Evaluates flags with attributes Voidhash has not stored, such as the plan
   * the end user just picked, for the targeting rules and A/B test audiences
   * that name them. An attribute given here answers before the stored one of
   * the same name; `null` counts as not set.
   *
   * ```ts
   * await client.setFlagContext({ plan: "pro", seats: 12 });
   * ```
   *
   * Each call replaces the context, and `{}` removes it. It is kept in memory
   * only: until `reset()`, `signOut()`, a switch to another user or the app's
   * next start. It is never saved to the person, recorded with events or used
   * for access and flows; `setPersonAttributes()` does the first.
   *
   * Resolves once the flags were evaluated with it, after at most
   * `featureFlags.maxWaitMs`: when Voidhash cannot be reached, flags read as
   * they last did and the next refresh uses the context. An `INVALID_ARGUMENT`
   * error for a context Voidhash would refuse: up to 100 attributes, each text
   * of up to 1024 characters, a number, a boolean or `null`, with names that do
   * not start with `$`.
   *
   * Waits for initialization and runs in call order with identity changes, as
   * {@link setPersonAttributes} does.
   */
  async setFlagContext(context: FeatureFlagContext): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const invalid = invalidPersonOperations({ set: context });
    if (Option.isSome(invalid)) return Result.err(invalid.value);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.setFlagContext(context);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return this.swallowed("setFlagContext", Result.err(started.error));
      return this.swallowed("setFlagContext", await started.value.setFlagContext(context));
    });
  }

  /**
   * Makes a flag read as `value` in this app, to try what it changes: on or
   * off, or on with a variant. `null` removes the override. Every way to read
   * the flag answers with it, and reading it counts nobody in an A/B test.
   *
   * ```ts
   * await client.overrideFeatureFlag("new_checkout", { variantKey: "short" });
   * ```
   *
   * It works only in a debug build or with a test publishable key
   * (`vh_pk_test_`), so a released app cannot be made to ignore its flags;
   * elsewhere the call is ignored and reported as the `FLAG_OVERRIDE_IGNORED`
   * diagnostic. To change a flag for one person in production, add an override
   * for them in Studio. Kept in memory until the app's next start, for whoever
   * is signed in. Waits for initialization.
   */
  async overrideFeatureFlag(
    key: FeatureFlagKey,
    // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK method consumed by non-Effect app code; `null` is the documented "remove the override".
    value: FeatureFlagDefault | null,
  ): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    if (value !== null && !isFeatureFlagDefault(value)) {
      return Result.err(
        new InvalidArgumentError(
          `Override "${key}" with true, false, a variant such as { variantKey: "short" }, or null.`,
        ),
      );
    }
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.overrideFeatureFlag(key, value);
    return this.enqueueInIdentityOrder(async () => {
      const started = this.started();
      if (started.isErr()) return this.swallowed("overrideFeatureFlag", Result.err(started.error));
      return this.swallowed(
        "overrideFeatureFlag",
        await started.value.overrideFeatureFlag(key, value),
      );
    });
  }

  /**
   * The value of the variant flag `key` selected for the current person: the
   * variant's value when the flag is enabled and evaluated, `null` when it is
   * off, has no variant (or one whose value is not text), is unknown, or was
   * not evaluated within `featureFlags.maxWaitMs`. Evaluates `key`
   * cache-first, as `getFeatureFlags([key])` does. Answers `Ok(null)` while
   * disabled. Typed by the variant values `voidhash.gen.d.ts` lists for the
   * flag; a variant added since generation is not in that union. Counts the
   * person in the flag's A/B test, as `getFeatureFlag()` does.
   */
  async getVariantValue<K extends FeatureFlagKey>(
    key: K,
    options: FeatureFlagReadOptions = {},
    // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK method consumed by non-Effect app code; `null` is the documented "no variant" answer.
  ): Promise<Result<FeatureFlagValue<K> | null, VoidhashError>> {
    const evaluation = await this.getFeatureFlag(key, options);
    return evaluation.map((flag) =>
      flag?.enabled === true && P.isString(flag.payload) ? flag.payload : null,
    );
  }

  /**
   * Resolves the currently assigned flow showing for a location slug.
   * Answers `Ok(null)` while disabled, and `FLOW_UNAVAILABLE` when nothing
   * is cached and Voidhash cannot be reached, or when the assignment cannot be
   * verified on this device.
   */
  async getFlowForLocation(
    locationSlug: LocationSlug,
  ): Promise<Result<ResolvedFlow, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(null);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getFlowForLocation(String(locationSlug));
  }

  /**
   * The products the store sells this end user, sorted by slug, with the
   * offers they can buy them with. With `slugs`, the products those slugs
   * name, in that order: `undefined` where the store has none, which the
   * `onDiagnostic` handler hears about as `PRODUCT_NOT_FOUND`. With the types
   * `voidhash-cli types generate` writes, each is typed by its slug, so a
   * subscription's slug is a `SubscriptionProduct`.
   *
   * One load serves every caller and every `useProducts()`; it runs again
   * after an identity change, a completed purchase or new product
   * definitions. Answers no products while disabled.
   */
  getProducts(): Promise<Result<ReadonlyArray<Product>, VoidhashError>>;
  getProducts<const Slugs extends ReadonlyArray<ProductSlug>>(
    slugs: Slugs,
  ): Promise<Result<ProductsForSlugs<Slugs>, VoidhashError>>;
  async getProducts(
    slugs?: ReadonlyArray<ProductSlug>,
    // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK answer consumed by non-Effect app code.
  ): Promise<Result<ReadonlyArray<Product | undefined>, VoidhashError>> {
    if (!this.setup.enabled) {
      return Result.ok(slugs === undefined ? [] : slugs.map(() => undefined));
    }
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return (await started.value.loadProducts()).map((products) =>
      slugs === undefined
        ? products
        : slugs.map((slug) => products.find((product) => product.slug === slug)),
    );
  }

  /**
   * Buys a product from `getProducts()` or `useProducts()`. By default a
   * subscription comes with the free trial or introductory price the end
   * user is eligible for; `options.offer` picks another offer or the regular
   * price. Resolves to a `Result`: `purchased`, `pending` and `cancelled` are
   * outcomes, every failure is an `Err` carrying a coded
   * {@link VoidhashError}. Answers `Ok({ status: "disabled" })` while
   * disabled.
   *
   * Waits for `init()`. One purchase runs at a time: another started while
   * it runs fails with `PURCHASE_IN_PROGRESS` and buys nothing. Blocked in
   * observer mode; the mode in effect when the purchase starts decides, so a
   * `setReadOnly()` landing later doesn't abandon it. Options no store could
   * honour are an `INVALID_ARGUMENT` error, and nothing is bought.
   */
  async purchase(
    product: Product,
    options: PurchaseOptions = {},
  ): Promise<Result<PurchaseResult, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok({ status: "disabled" });
    const slug: unknown = P.hasProperty(product, "slug") ? product.slug : undefined;
    if (!isNonBlankString(slug)) {
      return Result.err(
        new InvalidArgumentError("purchase() needs a product from getProducts() or useProducts()"),
      );
    }
    const nativeOptions = toNativePurchaseOptions(product, options);
    if (EffectResult.isFailure(nativeOptions)) return Result.err(nativeOptions.failure);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.purchase(product, options);
    if (Option.isSome(this.purchaseInFlight)) return Result.err(new PurchaseInProgressError());
    const purchased = (async (): Promise<Result<PurchaseResult, VoidhashError>> => {
      const initialized = await this.whenInitialized();
      if (initialized.isErr()) return Result.err(initialized.error);
      if (this.readOnly) return Result.err(new ReadOnlyModePurchaseNotAllowedError());
      return initialized.value.purchase(slug, nativeOptions.success);
    })().finally(() => {
      this.purchaseInFlight = Option.none();
    });
    this.purchaseInFlight = Option.some(purchased);
    return purchased;
  }

  /**
   * Revalidates restorable purchases for the user who requested the restore,
   * and answers the refreshed person, `null` when there is none, so a
   * "nothing to restore" needs no second read: check the person's
   * entitlements. Call from a user action: iOS may prompt for App Store
   * authentication. Known consumables are excluded. Waits for `init()`;
   * answers `Ok(null)` while disabled.
   */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK answer consumed by non-Effect app code.
  async restorePurchases(): Promise<Result<Person | null, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(null);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.restorePurchases();
    const initialized = await this.whenInitialized();
    if (initialized.isErr()) return Result.err(initialized.error);
    const restored = await initialized.value.restorePurchases();
    return restored.isOk()
      ? restored
      : this.swallowed("restorePurchases", Result.err(restored.error)).map(() => null);
  }

  /**
   * Calls `listener` with each purchase that completes outside `purchase()`:
   * an approved Ask to Buy, a pending payment that went through, a redeemed
   * offer code, a promoted purchase, and on iOS a renewal seen on the device
   * (`transaction.isRenewal`; Google Play does not report renewals to the
   * device). A purchase or restore made in a flow is not one: `presentFlow()`
   * answers it. It is called once the SDK handled the purchase; `synced`
   * says whether Voidhash already accepted it. A signal for the UI, not a
   * delivery guarantee: access always comes from the person's entitlements,
   * which hooks re-render with. Returns the function that removes the
   * listener. Never called while disabled.
   */
  addTransactionListener(listener: (update: TransactionUpdate) => void): () => void {
    const entry = (update: TransactionUpdate) => listener(update);
    MutableHashSet.add(this.transactionListeners, entry);
    return () => {
      MutableHashSet.remove(this.transactionListeners, entry);
    };
  }

  /**
   * Opens the store's subscription management: the App Store's sheet (for
   * `product`'s subscription group, on iOS 17 and later) or Google Play's
   * subscriptions page (for `product`, when given). No-op while disabled.
   */
  async showManageSubscriptions(product?: Product): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return this.swallowed(
      "showManageSubscriptions",
      await started.value.showManageSubscriptions(product?.slug),
    );
  }

  /**
   * Lets the end user redeem an offer code: Apple's redemption sheet (where
   * they type the code; `code` is ignored), or Google Play's redeem page
   * filled in with `code`. A redeemed code arrives as a transaction update.
   * No-op while disabled.
   */
  async presentCodeRedemption(code?: string): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return this.swallowed("presentCodeRedemption", await started.value.presentCodeRedemption(code));
  }

  /**
   * The storefront the end user buys from: its ISO 3166-1 alpha-2 country,
   * and currency where the store says. `undefined` when the store has none to
   * give, and while disabled.
   */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK answer consumed by non-Effect app code.
  async getStorefront(): Promise<Result<Storefront | undefined, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.getStorefront();
  }

  /**
   * Whether this device can make purchases: payments are not restricted (App
   * Store) and billing is available (Google Play). `false` while disabled.
   */
  async canMakePayments(): Promise<Result<boolean, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(false);
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return started.value.canMakePayments();
  }

  /**
   * Hands a purchase intent to the listeners, or holds it for the first one
   * while there is none: the native client sends intents from `init()` on,
   * possibly before the app added its listener.
   */
  private receivePurchaseIntent(intent: AppStorePurchaseIntent) {
    if (MutableHashSet.size(this.purchaseIntentListeners) > 0) {
      this.notify("appStore.addPurchaseIntentListener", this.purchaseIntentListeners, intent);
      return;
    }
    this.heldPurchaseIntents.push(intent);
    if (this.heldPurchaseIntents.length <= MAX_HELD_PURCHASE_INTENTS) return;
    const dropped = this.heldPurchaseIntents.shift();
    this.emitDiagnostic({
      code: "PURCHASE_INTENT_DROPPED",
      kind: "eviction",
      message: `Dropped the purchase intent for "${dropped?.productSlug}": ${MAX_HELD_PURCHASE_INTENTS} are held until a listener is added`,
      operation: "appStore.addPurchaseIntentListener",
      retryable: false,
    });
  }

  /** App Store actions; see {@link AppStoreActions}. */
  readonly appStore: AppStoreActions = {
    addPurchaseIntentListener: (listener) => {
      const entry = (intent: AppStorePurchaseIntent) => listener(intent);
      MutableHashSet.add(this.purchaseIntentListeners, entry);
      const held = this.heldPurchaseIntents.splice(0);
      held.forEach((intent) => this.notify("appStore.addPurchaseIntentListener", [entry], intent));
      return () => {
        MutableHashSet.remove(this.purchaseIntentListeners, entry);
      };
    },
    appTransaction: () =>
      this.storeAction(
        "appStore",
        "appTransaction",
        () => Result.err(new NotInitializedError()),
        (native) => native.appStoreAppTransaction(),
      ),
    beginRefundRequest: (transactionId) =>
      this.storeAction(
        "appStore",
        "beginRefundRequest",
        () => Result.err(new NotInitializedError()),
        (native) => native.appStoreBeginRefundRequest(transactionId),
      ),
    currentEntitlements: () =>
      this.storeAction(
        "appStore",
        "currentEntitlements",
        () => Result.ok([]),
        (native) => native.appStoreCurrentEntitlements(),
      ),
    subscriptionStatus: (groupId) =>
      this.storeAction(
        "appStore",
        "subscriptionStatus",
        () => Result.ok([]),
        (native) => native.appStoreSubscriptionStatus(groupId),
      ),
  };

  /** Google Play actions; see {@link GooglePlayActions}. */
  readonly googlePlay: GooglePlayActions = {
    isFeatureSupported: (feature) =>
      this.storeAction(
        "googlePlay",
        "isFeatureSupported",
        () => Result.ok(false),
        (native) => native.googlePlayIsFeatureSupported(feature),
      ),
    queryPurchases: (options = {}) =>
      this.storeAction(
        "googlePlay",
        "queryPurchases",
        () => Result.ok([]),
        (native) => native.googlePlayQueryPurchases(options.includeSuspended ?? true),
      ),
    showInAppMessages: () =>
      this.storeAction(
        "googlePlay",
        "showInAppMessages",
        () => Result.ok({ status: "noActionNeeded" }),
        (native) => native.googlePlayShowInAppMessages(),
      ),
  };

  /**
   * Runs an action of one store: `UNSUPPORTED_PLATFORM` on the other
   * platform, `whileDisabled` on a disabled client, and
   * `VOIDHASH_CLIENT_NOT_INITIALIZED` before `init()`.
   */
  private async storeAction<A>(
    store: "appStore" | "googlePlay",
    operation: string,
    whileDisabled: () => Result<A, VoidhashError>,
    run: (native: NativeClientAdapter) => Promise<Result<A, VoidhashError>>,
  ): Promise<Result<A, VoidhashError>> {
    const platform = store === "appStore" ? "ios" : "android";
    if (this.setup.platform !== platform) {
      return Result.err(
        new UnsupportedPlatformError(
          this.setup.platform,
          `${store}.${operation}() is available on ${store === "appStore" ? "iOS" : "Android"} only`,
        ),
      );
    }
    if (!this.setup.enabled) return whileDisabled();
    const started = this.started();
    if (started.isErr()) return Result.err(started.error);
    return run(started.value);
  }

  /** Calls every listener with `value`; one that throws is reported and the others still run. */
  private notify<A>(operation: string, listeners: Iterable<(value: A) => void>, value: A) {
    Array.from(listeners).forEach((listener) => {
      // oxlint-disable-next-line effect/avoid-try-catch -- boundary with host application code: the listener is a plain function the app supplies and may throw anything.
      try {
        listener(value);
      } catch (error) {
        this.reportHostCallbackFailure(operation, error);
      }
    });
  }

  /**
   * Presents the flow assigned to a location and resolves once it ends, with
   * its `outcome` (`purchased`, `restored`, `dismissed`, or the outcome the
   * flow finished with), its `output` and the `productId` of a purchase.
   *
   * `options.input` are the flow's inputs and `options.actions` a handler per
   * app action the flow can call; a handler that throws or rejects makes the
   * flow run that action's failure path. `options.revision` is the interface
   * revision the app was built against, by default the one the
   * `flowRevisions` option sets for the location.
   *
   * Rejects with a {@link VoidhashError} when the flow cannot be shown; its
   * `code` says why (`FLOW_NOT_ASSIGNED`, `FLOW_UNAVAILABLE`,
   * `FLOW_RENDERER_MISSING`, …).
   *
   * The location's assignment is served from cache when the server cannot be
   * reached. Purchases started from the flow go through the SDK's purchase
   * path, so observer mode blocks them and the flow shows the failure. A flow
   * already on screen is closed first and resolves as `dismissed`.
   */
  presentFlow<const L extends LocationSlug>(
    location: L,
    ...args: PresentFlowArguments<L>
  ): Promise<FlowResult<L>>;
  async presentFlow(location: string, options?: PresentFlowOptions): Promise<FlowResult> {
    if (!this.setup.enabled) throw flowError("FLOW_DISABLED", "Voidhash is disabled");
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.presentFlow(location, options);
    const initialized = await this.whenInitialized();
    if (initialized.isErr()) throw flowError("FLOW_UNAVAILABLE", initialized.error.message);
    return initialized.value.presentFlow(location, options);
  }

  /**
   * Opens the device pairing panel for previewing a build from Studio.
   * In debug builds with a test key, holding two fingers down for two seconds
   * opens the same panel. Only expose this method from an internal testing menu.
   * Preview purchases and app actions are simulated. Resolves when the panel opens.
   * Rejects with `FLOW_DISABLED`, `FLOW_RENDERER_MISSING` or `FLOW_UNAVAILABLE`
   * when the preview cannot open, and `FLOW_PRESENTATION_FAILED` otherwise.
   */
  async presentPreview(): Promise<void> {
    if (!this.setup.enabled) throw flowError("FLOW_DISABLED", "Voidhash is disabled");
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.presentPreview();
    const initialized = await this.whenInitialized();
    if (initialized.isErr()) throw flowError("FLOW_UNAVAILABLE", initialized.error.message);
    const opened = await initialized.value.presentPreview();
    if (opened.isErr()) throw opened.error;
  }

  /**
   * Changes inputs of the flow on screen; inputs that are not named keep
   * their values. No-op when no flow is shown and while disabled.
   */
  updateFlowInput<L extends string = string>(values: Partial<FlowInput<L>>): Promise<void>;
  async updateFlowInput(values: FlowValues): Promise<void> {
    const started = this.started();
    if (!this.setup.enabled || started.isErr()) return;
    await started.value.updateFlowInput(values);
  }

  /**
   * Closes the flow on screen, if any; its `presentFlow()` resolves as
   * `dismissed`. No-op while disabled.
   */
  async dismissFlow(): Promise<void> {
    const started = this.started();
    if (!this.setup.enabled || started.isErr()) return;
    await started.value.dismissFlow();
  }

  /**
   * Reports a purchase your own billing integration completed: its Apple
   * transaction (ID or JWS) or its Google Play token. Other purchase metadata
   * is optional and discarded. On iOS, a JWS is sent as the device's proof of
   * the purchase; with an ID only, the native SDK reads the JWS from the
   * device's purchase history.
   *
   * The report is a purchase the user just made: it goes to the current
   * user, even when an earlier purchase of the Apple Account or Google account
   * belongs to another user. Voidhash moves a purchase only when the store
   * shows it was made in the last 24 hours, and on iOS only with the JWS;
   * otherwise it is recorded for its current owner. A purchase is claimed
   * once from a device: reporting it again, also after another user signed
   * in, cannot move it.
   *
   * A report made after an `identify()`, `reset()` or `signOut()` that was
   * not awaited goes to the user that call switches to: it waits until the
   * device has switched, not for Voidhash to answer.
   *
   * Does not query, finish, acknowledge or consume the purchase. Pending
   * Android purchases are ignored; report them again when purchased.
   * Delivery failures remain queued for retry, so success does not imply
   * server acceptance.
   */
  async reportTransaction(
    transaction: StoreTransaction,
    options?: {
      /**
       * Reports a transaction your own restore flow returned after the user
       * asked to restore purchases. It is sent as an explicit restore, like
       * `restorePurchases()`, even when Voidhash accepted it before, and
       * keeps that intent across retries and relaunches: the project's paid
       * access sharing setting then decides whether a purchase another user
       * has is shared, moved or kept.
       */
      readonly isRestore?: boolean;
    },
  ): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) {
      return replacement.value.reportTransaction(transaction, options);
    }
    const report = EffectResult.try({
      catch: (error) =>
        new VoidhashError(
          "FAILED_TO_REPORT_TRANSACTION",
          `FAILED_TO_REPORT_TRANSACTION: ${P.isError(error) ? error.message : String(error)}`,
          { cause: error },
        ),
      try: () => toNativeReport(fromReportedTransaction(transaction)),
    });
    if (EffectResult.isFailure(report)) {
      return this.swallowed("reportTransaction", Result.err(report.failure));
    }
    await this.afterIdentityChanges();
    const initialized = await this.whenInitialized();
    if (initialized.isErr()) return Result.err(initialized.error);
    return this.swallowed(
      "reportTransaction",
      await initialized.value.reportTransaction(report.success, options?.isRestore === true),
    );
  }

  /**
   * Reports pending purchases and current store entitlements to Voidhash.
   * Recovery fallback when a host callback exposes no transaction values. Prefer
   * reportTransaction for purchase results, especially consumables already finalized.
   * In observer mode transactions are never finished. Delivery failures stay
   * queued and emit diagnostics; success does not imply server acceptance.
   */
  async syncPurchases(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const replacement = this.replacement();
    if (Option.isSome(replacement)) return replacement.value.syncPurchases();
    await this.afterIdentityChanges();
    const initialized = await this.whenInitialized();
    if (initialized.isErr()) return Result.err(initialized.error);
    return this.swallowed("syncPurchases", await initialized.value.syncPurchases());
  }

  /**
   * Captures a product analytics event.
   * Events are batched and delivered on size/time thresholds. Dropped — not
   * buffered — while disabled or while analytics consent is not granted
   * (unless `analyticsWhilePending` holds them for a pending one).
   * Events captured before `init()` resolves are kept and sent once it has,
   * provided the analytics consent `init()` settles on (the one chosen with
   * `setAnalyticsConsent()`, else the stored one, else the option) is
   * `"granted"`; a consent other than `"granted"` chosen meanwhile discards them.
   *
   * An event captured after an `identify()`, `reset()` or `signOut()` that
   * was not awaited is recorded for the person that call switches to: it
   * waits, in memory, until the device has switched, not for Voidhash to
   * answer, and keeps the time it was captured at. That is a moment after
   * `identify()`, and up to about two seconds after a `signOut()` or
   * `reset()` of a signed-in user, whose last events are sent first. An
   * identity call runs after the identity, group and person calls made
   * before it have settled, so behind several of those the wait is as long
   * as they take, which on a slow network is seconds each. Past 100 events
   * waiting, the oldest is dropped and reported as `ANALYTICS_EVENT_DROPPED`;
   * `end()` hands the waiting ones over as they are.
   *
   * Property values are copied as the event is captured, into what JSON can
   * hold: a `bigint` is sent as its decimal string, a `Date` as its ISO
   * string, a non-finite number as `null`, and functions, symbols,
   * `undefined` and circular references are left out. An event whose
   * properties cannot be copied at all (more than 10,000 values, or a getter
   * that throws) is dropped and reported as `ANALYTICS_EVENT_DROPPED`. Never
   * throws.
   */
  capture<Name extends AnalyticsEventName>(
    eventName: Name,
    properties?: AnalyticsEventProperties<Name>,
    options?: CaptureOptions,
  ) {
    this.captureEvent(eventName, properties, options);
  }

  /**
   * Starts measuring how long something takes. Its `capture()` records `eventName` with the time
   * since this call as `$duration`, in milliseconds, and `cancel()` drops it.
   *
   * A changed device clock does not matter, and the time in the background counts, but the time
   * the device sleeps may not. A timer lives in JavaScript only: it does not survive a reload or a
   * restart. Nothing is recorded before its `capture()`, which counts as any other event then,
   * under the identity and the analytics consent of that moment.
   */
  startTimer<Name extends AnalyticsEventName>(eventName: Name): AnalyticsEventTimer<Name> {
    return createEventTimer((properties) => this.captureEvent(eventName, properties));
  }

  private captureEvent(
    eventName: string,
    given: Record<string, unknown> = {},
    options?: CaptureOptions,
  ) {
    if (!this.setup.enabled) return;
    const normalized = P.isString(eventName) ? eventName.trim() : "";
    if (!normalized) return;
    const capturedAt = Option.map(Option.fromNullishOr(options?.timestamp), (timestamp) =>
      this.eventTime(normalized, timestamp),
    );
    if (!this.awaitsIdentityChange()) {
      Option.map(this.analyticsIntake("capture", normalized), (native) =>
        Option.map(this.beforeSend(normalized, given, capturedAt), (properties) =>
          native.capture(normalized, properties, capturedAt),
        ),
      );
      return;
    }
    // Copied now and queued once the identity switched.
    const native = this.ended ? Option.none<NativeClientAdapter>() : this.nativeClient();
    if (Option.isNone(native)) {
      this.analyticsIntake("capture", normalized);
      return;
    }
    Option.map(this.beforeSend(normalized, given, capturedAt), (properties) =>
      Option.map(native.value.holdEvent("capture", normalized, properties), (send) =>
        this.holdEventForIdentity("capture", normalized, send, Option.getOrUndefined(capturedAt)),
      ),
    );
  }

  /** The time to record an event under that the app says happened at `timestamp`. */
  private eventTime(name: string, timestamp: Date | string): number {
    // oxlint-disable-next-line effect/use-clock-service -- the time of the app's call, outside any Effect, as the native client stamps an event it is handed.
    const { at, problem } = resolveEventTime(timestamp, Date.now());
    Option.map(problem, (message) =>
      this.emitDiagnostic({
        code: "EVENT_TIMESTAMP_ADJUSTED",
        kind: "eviction",
        message: `The timestamp of "${name}" ${message}`,
        operation: "capture",
        retryable: false,
      }),
    );
    return at;
  }

  /**
   * The properties `beforeSend` leaves an event, or `None` when it drops the event or fails. It
   * gets a copy, so what it changes does not reach the app's own objects.
   */
  private beforeSend(
    name: string,
    properties: Record<string, unknown>,
    capturedAt: Option.Option<number>,
  ): Option.Option<Record<string, unknown>> {
    if (Arr.isReadonlyArrayEmpty(this.setup.beforeSend)) return Option.some(properties);
    const fail = (message: string) => {
      this.emitDiagnostic({
        code: "BEFORE_SEND_FAILED",
        kind: "eviction",
        message,
        operation: "beforeSend",
        retryable: false,
      });
      return Option.none();
    };
    if (this.isInBeforeSend) return fail(`Ignored "${name}", which beforeSend captured itself`);
    const copied = toJsonSafeProperties(properties);
    // The native client's adapter drops an event that cannot be copied, and reports it.
    if (EffectResult.isFailure(copied)) return Option.some(properties);
    const event: VoidhashAnalyticsEvent = {
      event: name,
      properties: copied.success,
      // oxlint-disable-next-line effect/use-clock-service -- the time of the app's call, outside any Effect.
      timestamp: new Date(Option.getOrElse(capturedAt, () => Date.now())).toISOString(),
    };
    this.isInBeforeSend = true;
    const outcome = EffectResult.try(() =>
      Arr.reduce(this.setup.beforeSend, Option.some(event), (kept, hook) =>
        // After something else than an event, the remaining ones do not run.
        Option.flatMap(kept, (value) =>
          P.isObject(value) ? Option.fromNullishOr(hook(value)) : kept,
        ),
      ),
    );
    this.isInBeforeSend = false;
    if (EffectResult.isFailure(outcome)) {
      return fail(`beforeSend threw, so "${name}" was dropped: ${String(outcome.failure)}`);
    }
    // `null`, or nothing after a forgotten `return`, drops the event.
    return Option.flatMap(outcome.success, (kept) => {
      if (!P.isObject(kept) || !P.isObject(kept.properties)) {
        return fail(`beforeSend must return an event or null, so "${name}" was dropped`);
      }
      // Voidhash issued the send's id and needs it back to count the opening.
      const sendId = properties[PUSH_SEND_ID_PROPERTY];
      return Option.some(
        name === AUTOMATIC_EVENTS.PUSH_OPENED
          ? { ...kept.properties, [PUSH_SEND_ID_PROPERTY]: sendId }
          : kept.properties,
      );
    });
  }

  /**
   * Reports an error the app handled itself, as a `$error` event that Voidhash
   * groups into issues: what was thrown, its stack and up to three causes.
   * Credentials, email addresses and similar are removed from its texts on the
   * device. An error that repeats is sent five times and then once a minute,
   * with a count of those left out. Dropped like any event while disabled or
   * while analytics consent is not granted. Never throws.
   */
  captureError(error: unknown, options?: VoidhashCaptureErrorOptions) {
    this.errorReporter.report(error, options);
  }

  /**
   * Reports that the end user opened a notification, as `$push_opened` naming
   * its send. Call it from another notification library's opened-notification
   * handler, with the notification's data; what `push.onOpened()` hears of is
   * recorded without it. A notification not sent through Voidhash is ignored,
   * and so is one already recorded. Dropped while disabled or while analytics
   * consent is not granted. Never throws.
   */
  trackPushOpened(data?: Readonly<Record<string, unknown>>) {
    const sendId = data?.[PUSH_SEND_ID_DATA_KEY];
    if (!P.isString(sendId) || sendId.trim() === "") return;
    if (Option.contains(this.lastPushOpenedSendId, sendId)) return;
    this.lastPushOpenedSendId = Option.some(sendId);
    this.captureEvent(AUTOMATIC_EVENTS.PUSH_OPENED, { [PUSH_SEND_ID_PROPERTY]: sendId });
  }

  /**
   * The native client an event for `name` can be handed to, or `None` when it
   * is dropped: without consent (reported once) unless the native client
   * holds it for a pending one, after `end()`, or without
   * the native module (each reported).
   *
   * Before the client has started only the native client can know the consent
   * stored on the device, so the event is handed over for it to keep or
   * discard at start, whatever the `analyticsConsent` option says. A consent
   * `setAnalyticsConsent()` chose in this process is the exception: it wins
   * over the stored one, so it decides here already.
   */
  private analyticsIntake(
    operation: "capture" | "screen",
    name: string,
  ): Option.Option<NativeClientAdapter> {
    const known = this._isInitialized
      ? Option.some(this.analyticsConsent)
      : this.chosenAnalyticsConsent;
    const isRefused = Option.exists(
      known,
      (consent) =>
        consent !== "granted" &&
        !(consent === "pending" && this.setup.analyticsWhilePending === "buffer"),
    );
    if (isRefused) {
      this.reportAnalyticsConsentDenied(operation);
      return Option.none();
    }
    const native = this.ended ? Option.none<NativeClientAdapter>() : this.nativeClient();
    if (Option.isNone(native)) {
      this.emitDiagnostic({
        code: "ANALYTICS_EVENT_DROPPED",
        kind: "eviction",
        message: this.ended
          ? `Dropped "${name}" — captured after end()`
          : `Dropped "${name}" — the Voidhash native module is missing`,
        operation,
        retryable: false,
      });
    }
    return native;
  }

  /**
   * Captures a `$screen` event for a screen the SDK cannot observe itself
   * (custom navigation, onboarding steps, pager pages). Every call is a new
   * screen instance, so calling it twice with the same name emits twice.
   * No-op while disabled or when `screenTracking.enabled` is `false`. Never
   * throws: a screen whose name is not a string, or that cannot be read, is
   * dropped and reported as `ANALYTICS_EVENT_DROPPED`.
   */
  screen(name: string, properties: Record<string, unknown> = {}) {
    this.manualScreenCounter += 1;
    // A name that is not a string is dropped below; it is kept out of the
    // identity because not every value has a text form.
    const identity = `${P.isString(name) ? name : ""}#${this.manualScreenCounter}`;
    this.trackScreenView({ identity, name, path: name, source: "manual" }, properties);
  }

  /**
   * Feeds a screen arrival observed by an integration through the screen
   * tracker and captures `$screen` when it is a new screen instance. Whether
   * the event may be recorded is settled first: a screen seen without consent
   * neither runs `mapScreen` nor becomes the previous screen of a later one.
   * Never throws: it runs inside the host's navigation listeners and effects, so a
   * screen that cannot be tracked is dropped and reported instead.
   * @internal
   */
  trackScreenView(view: ScreenView, properties: Record<string, unknown> = {}) {
    if (!this.setup.enabled || this.setup.screenTracking.enabled === false) return;
    const failure = isTrackableScreen(view)
      ? Option.map(
          EffectResult.getFailure(
            EffectResult.try(() => {
              const native = this.analyticsIntake("screen", view.name);
              if (Option.isNone(native)) return;
              const screenProperties = this.screenTracker.transition(view);
              if (Option.isNone(screenProperties)) return;
              // The tracker applied `mapScreen` and the include-params rule; the native
              // client records `$screen` with these properties as they are.
              const mappedName = screenProperties.value[SCREEN_PROPERTIES.NAME];
              const screenName = P.isString(mappedName) ? mappedName : view.name;
              const recorded = this.beforeSend(
                AUTOMATIC_EVENTS.SCREEN,
                { ...properties, ...screenProperties.value },
                Option.none(),
              );
              if (Option.isNone(recorded)) return;
              if (!this.awaitsIdentityChange()) {
                native.value.screen(screenName, recorded.value);
                return;
              }
              Option.map(native.value.holdEvent("screen", screenName, recorded.value), (send) =>
                this.holdEventForIdentity("screen", screenName, send),
              );
            }),
          ),
          (error) => (P.isError(error) ? error.message : "it could not be read"),
        )
      : Option.some("its identity, name or path is not a string");
    if (Option.isSome(failure)) {
      this.emitDiagnostic({
        code: "ANALYTICS_EVENT_DROPPED",
        kind: "eviction",
        message: `Dropped a screen: ${failure.value}`,
        operation: "screen",
        retryable: false,
      });
    }
  }

  /**
   * Sends everything queued now: person writes (`identify()` links and
   * attributes) first, then store receipts and analytics events, and reports
   * the analytics outcome. Waits at most about two seconds; delivery goes on
   * past that. Events still waiting for an identity change to switch the
   * person are sent too: the flush starts once it has. Nothing is ever queued
   * while disabled, so this no-ops.
   */
  async flush(): Promise<Result<FlushResult, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok({ flushed: 0, pending: 0 });
    if (this.awaitsIdentityChange()) await this.afterIdentityChanges();
    if (Option.isSome(this.flushInFlight)) return this.flushInFlight.value;
    const started = this.started();
    if (started.isErr()) return Result.ok({ flushed: 0, pending: 0 });
    const inFlight = started.value.flush().finally(() => {
      this.flushInFlight = Option.none();
    });
    this.flushInFlight = Option.some(inFlight);
    return inFlight;
  }

  /**
   * Sends everything queued and answers how much is left, for code the system stops as soon as it
   * returns, such as a background task or a headless push handler. Unlike `flush()`, which waits
   * about two seconds and sends a part, it waits until nothing is queued, nothing more gets
   * through, or `timeoutMs` (5000 by default) passed. What is left is stored on the device and
   * goes out the next time the app runs.
   */
  async flushBeforeExit(options?: {
    timeoutMs?: number;
  }): Promise<Result<{ pending: number }, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok({ pending: 0 });
    if (this.awaitsIdentityChange()) await this.afterIdentityChanges();
    const started = this.started();
    if (started.isErr()) return Result.ok({ pending: 0 });
    return started.value.flushBeforeExit(Math.max(0, options?.timeoutMs ?? 5000));
  }

  /** Clears the cached person snapshot. The next read refetches from the server. */
  async resetCache(): Promise<Result<void, VoidhashError>> {
    if (!this.setup.enabled) return Result.ok(undefined);
    const started = this.started();
    if (started.isErr()) return this.swallowed("resetCache", Result.err(started.error));
    return this.swallowed("resetCache", await started.value.resetCache());
  }

  /**
   * Internal surface used by the SDK's React bindings.
   * Not part of the public API — may change or disappear at any time.
   */
  readonly internal = {
    getAtomRegistry: () => this.atomRegistry,
    /** What flag `key` reads as while it has no evaluated value: its `featureFlags.defaults` entry. */
    defaultFlag: (key: string): Option.Option<SdkFeatureFlag> =>
      Option.map(R.get(this.setup.featureFlagDefaults, key), (value) =>
        P.isBoolean(value)
          ? { enabled: value, key, payload: null, variantKey: null }
          : { enabled: true, key, payload: value.payload ?? null, variantKey: value.variantKey },
      ),
    /**
     * What a purchase of `product` with `options` buys, as text: two
     * purchases with the same key buy the same product the same way. `None`
     * for options `purchase()` refuses.
     */
    purchaseKey: (product: Product, options: PurchaseOptions): Option.Option<string> =>
      Option.flatMap(EffectResult.getSuccess(toNativePurchaseOptions(product, options)), (native) =>
        encodeJson({ ...native, productSlug: product.slug }),
      ),
    getSchema: (): Option.Option<RuntimeSchema> =>
      this._isInitialized ? this.atomRegistry.get(schemaAtom) : Option.none(),
    getSuccessCallbackBaseUrl: () => `${this.setup.scheme}://voidhash/callback/success`,
    getErrorCallbackBaseUrl: () => `${this.setup.scheme}://voidhash/callback/error`,
    reportHostCallbackFailure: (operation: string, error: unknown) =>
      this.reportHostCallbackFailure(operation, error),
  };

  /** Reports an exception a callback the app supplied threw; the SDK carried on without it. */
  private reportHostCallbackFailure(operation: string, error: unknown) {
    this.emitDiagnostic({
      code: "HOST_CALLBACK_FAILED",
      kind: "configuration",
      message: `${operation} threw: ${P.isError(error) ? error.message : String(error)}`,
      operation,
      retryable: false,
    });
  }

  /**
   * Reports, once until consent is granted again, that analytics work was
   * skipped for lack of consent.
   */
  private reportAnalyticsConsentDenied(operation: string) {
    if (this.analyticsConsentDeniedReported) return;
    this.analyticsConsentDeniedReported = true;
    this.emitDiagnostic({
      code: "ANALYTICS_CONSENT_DENIED",
      kind: "consent",
      message: `Skipped ${operation}: analytics consent is "${this.analyticsConsent}", so no analytics are captured or sent until it is granted`,
      operation,
      retryable: false,
    });
  }
}

/** Convenience re-export to keep `ProductSlug` reachable from this module. */
export type { ProductSlug };
export type { AdAttributionConsent, AnalyticsConsent };
