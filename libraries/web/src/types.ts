import type { VoidhashErrorsOptions } from "./core/errors/error-reporter";

export type {
  VoidhashCaptureErrorOptions,
  VoidhashErrorLevel,
  VoidhashErrorsOptions,
} from "./core/errors/error-reporter";

/** A person trait value: a flat scalar, or `null` to clear the trait. */
// oxlint-disable-next-line effect/prefer-option-over-null -- `null` mirrors the JSON value that clears a trait.
export type VoidhashTraitValue = string | number | boolean | null;

export type VoidhashTraits = Record<string, VoidhashTraitValue>;

/** A group property's value: text, a number or a boolean. */
export type VoidhashGroupPropertyValue = string | number | boolean;

/** A group's properties, such as a company's `name`, `plan` or `seats`. */
export type VoidhashGroupProperties = Record<string, VoidhashGroupPropertyValue>;

/**
 * A group as `setGroups()` takes it: its `id`, with the group's properties beside it, such as
 * `{ id: "acme", name: "Acme", plan: "pro" }`. A group cannot have a property called `id`.
 */
export type VoidhashGroup = { readonly id: string | number } & Readonly<
  Record<string, VoidhashGroupPropertyValue>
>;

/**
 * Person attributes accepted by `setPersonAttributes` /
 * `setPersonAttributesSync`. `email` and `name` are reserved fields; every
 * other key is treated as a free-form person trait.
 */
export type VoidhashPersonAttributes = {
  readonly email?: string;
  readonly name?: string;
} & Readonly<Record<string, VoidhashTraitValue>>;

/**
 * Changes to a person's attributes by what they hold, for `updatePerson`. They apply together or
 * not at all, and each attribute can be named once in the whole call.
 */
export interface VoidhashPersonOperations {
  /** Attributes to set, whatever they hold. `email` and `name` set the person's own. */
  readonly set?: Readonly<Record<string, VoidhashTraitValue>>;
  /** Attributes to set only while the person has no value for them. */
  readonly setOnce?: Readonly<Record<string, VoidhashTraitValue>>;
  /** Numbers to add to; a negative amount subtracts. A missing number starts at 0. */
  readonly increment?: Readonly<Record<string, number>>;
  /** Lists to add text values to, unless the list holds them already. */
  readonly addToList?: Readonly<Record<string, ReadonlyArray<string>>>;
  /** Lists to remove text values from. */
  readonly removeFromList?: Readonly<Record<string, ReadonlyArray<string>>>;
  /** Names of attributes to remove. */
  readonly unset?: ReadonlyArray<string>;
}

/** The person behind the current distinct id, as Voidhash stores it. */
export interface VoidhashPerson {
  readonly distinctId: string;
  // oxlint-disable-next-line effect/prefer-option-over-null -- mirrors the JSON person; `null` means no value is stored.
  readonly email: string | null;
  // oxlint-disable-next-line effect/prefer-option-over-null -- mirrors the JSON person; `null` means no value is stored.
  readonly name: string | null;
  readonly personId: string;
}

/**
 * The project's feature flags, as the declaration file `voidhash-cli types
 * generate` writes teaches them to the SDK. That file augments this interface
 * with `schema: { flags: ... }` (the flag keys) and `flagValues: { ... }` (the
 * text values of each flag's variants), and `events: { ... }` (the events the
 * app sends and their properties). Without it, flag keys, variant values and
 * event names are typed as `string`.
 *
 * Add `strictEvents: true` to accept only the listed events and properties; see
 * {@link VoidhashEvents} for events that are not in the file.
 */
// intentional - the generated declaration file augments this
export interface VoidhashRegister {}

/** The literal union of the project's feature flag keys (archived ones left out), or `string` without a generated declaration file. */
export type FeatureFlagKey = VoidhashRegister extends {
  schema: { flags: infer Keys extends string };
}
  ? // A project without flags declares `never`; keep accepting any key.
    [Keys] extends [never]
    ? string
    : Keys
  : string;

/**
 * The text values flag `K`'s variants had when the declaration file was
 * generated, which editors suggest, or any other text: a variant added since
 * is not in the file until it is generated again, so code that matches on the
 * value keeps a branch for other values. Any text without the file
 * or the flag's variants had none.
 */
export type FeatureFlagValue<K extends string> =
  // oxlint-disable-next-line typescript/no-redundant-type-constituents -- `never` only in the SDK's own build; an app's generated file fills in the listed values.
  | ListedFlagValue<K>
  // Any other text, without hiding the listed values from autocomplete.
  | (string & Record<never, never>);

/** The text values the declaration file lists for flag `K`; none without them. */
type ListedFlagValue<K extends string> = VoidhashRegister extends { flagValues: infer Values }
  ? K extends keyof Values
    ? Values[K]
    : never
  : never;

/** What some of your app's push notifications are about, as the current person has it. */
export interface Topic {
  readonly id: string;
  readonly name: string;
  readonly description?: string;
  /** Whether the person gets the topic's push notifications: their choice, or else its default. */
  readonly isSubscribed: boolean;
}

/** A button of an {@link InboxMessage}. */
export interface InboxAction {
  readonly id: string;
  readonly title: string;
  /** Missing when it leads where the message does. */
  readonly url?: string;
}

/** A message in the person's inbox. */
export interface InboxMessage {
  /** The id of the push notification it was saved with, if there was one. */
  readonly id: string;
  /** Empty when the message was written without one. */
  readonly title: string;
  /** Empty when the message was written without one. */
  readonly body: string;
  readonly imageUrl?: string;
  /** What opening it leads to. It is what the sender wrote, so open only what your app knows. */
  readonly url?: string;
  /** Your custom data, as you sent it. */
  readonly data: Readonly<Record<string, unknown>>;
  /** Its buttons, in the order they were written. */
  readonly actions: ReadonlyArray<InboxAction>;
  /** Whether the person read it, on any of their devices. */
  readonly isRead: boolean;
  /** When it came into the inbox, in epoch milliseconds. */
  readonly sentAt: number;
  /** When it leaves the inbox, in epoch milliseconds. */
  readonly expiresAt: number;
}

/**
 * The messages in the current person's inbox: what you saved there with a push
 * notification or an automation. You draw the list.
 *
 * The SDK asks Voidhash for messages only when you call `getMessages()` or
 * listen. They are kept in the browser for the person they are for, and removed
 * when that person signs out.
 */
export interface VoidhashInbox {
  /**
   * The person's messages, the newest first, at most 100, asked for now. While
   * Voidhash cannot be reached these are the ones kept in this browser, and it
   * rejects only when there are none.
   */
  getMessages(): Promise<ReadonlyArray<InboxMessage>>;
  /**
   * Marks a message read, or every message in the inbox with `"all"`, on all of
   * the person's devices. Resolves once that is stored in the browser, which
   * delivers it in the background.
   */
  markRead(messageId: string): Promise<void>;
  /** Deletes a message for good, on all of the person's devices. Resolves like `markRead`. */
  delete(messageId: string): Promise<void>;
  /**
   * Calls `listener` with the messages kept in this browser at once, then with
   * every change: a new message, one read, deleted or expired, another person
   * signing in. While there is a listener the SDK asks for new messages when the
   * page is looked at again. Returns what stops it.
   */
  onMessages(listener: (messages: ReadonlyArray<InboxMessage>) => void): () => void;
  /** Like `onMessages`, with how many messages the person has not read, when that changes. */
  onUnreadCount(listener: (count: number) => void): () => void;
}

export interface FeatureFlagEntry {
  readonly enabled: boolean;
  readonly key: string;
  readonly payload: unknown;
  /** The assigned variant, or `null` for a flag without variants. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- the public API takes and returns plain values, so callers do not need Effect.
  readonly variantKey: string | null;
  /**
   * Set while an A/B test decides the flag and counts people once the app
   * reads it: what the SDK reports for `getFeatureFlag()`, `useFeatureFlag()`
   * and `recordExposure()`. Your app has no use for it.
   */
  readonly exposure?: { readonly id: string; readonly token: string };
}

/**
 * What a flag reads as without being evaluated, as its default or while it is
 * overridden: on or off, or on with a variant and the variant's value.
 */
export type FeatureFlagDefault =
  | boolean
  | {
      /** The variant's key, as in Studio. */
      readonly variantKey: string;
      /** The variant's value: any JSON. */
      readonly payload?: unknown;
    };

/**
 * Attributes to evaluate flags with, by name, as `setFlagContext()` takes them.
 * `null` counts as not set.
 */
export type FeatureFlagContext = Readonly<Record<string, VoidhashTraitValue>>;

/** How reading one flag counts the person in the A/B test that decides it. */
export interface FeatureFlagReadOptions {
  /**
   * `false` reads the flag without counting the person in its A/B test, such
   * as to prepare a screen they may never open. Call `recordExposure()` once
   * they reach what the flag changes. Defaults to `true`.
   */
  readonly recordsExposure?: boolean;
}

export interface FeatureFlagsResult {
  readonly flags: ReadonlyArray<FeatureFlagEntry>;
  /** `true` when the value was served past its hard TTL. */
  readonly isExpired: boolean;
  /** `true` when the value was served from cache without a successful refresh. */
  readonly isStale: boolean;
}

/** Category of a diagnostic, so hosts can route to logging vs. alerting. */
export type VoidhashDiagnosticKind =
  | "auth"
  | "breaker"
  | "cache"
  | "consent"
  | "eviction"
  | "transport";

export interface VoidhashDiagnostic {
  /** Stable, machine-readable identifier, for example `TRANSPORT_FAILED`. */
  readonly code: string;
  /** Status of the response that produced the diagnostic, when there was one. */
  readonly httpStatus?: number;
  /** Category, so hosts can route to logging vs. alerting without matching codes. */
  readonly kind: VoidhashDiagnosticKind;
  /** Human-readable description, safe to log. */
  readonly message: string;
  /** SDK operation that produced it, for example `analytics.flush`. */
  readonly operation: string;
  /** `true` when the SDK will try the same work again on its own. */
  readonly retryable: boolean;
}

export interface VoidhashFeatureFlagsOptions {
  /**
   * What a flag reads as while it has no evaluated value: before the first
   * evaluation, and when Voidhash cannot be reached and nothing is cached.
   * `isFeatureEnabled()` and the React hooks' `isEnabled` read it. With a
   * variant, `getFeatureFlag()` and `getVariantValue()` answer with that
   * variant too, and the flag is on. Flags without a default read as `false`.
   * Use `true` for a flag whose feature must stay on when Voidhash is
   * unreachable.
   */
  readonly defaults?: Readonly<Record<string, FeatureFlagDefault>>;
  /**
   * How long a read with nothing cached waits for Voidhash before it answers
   * with no flags, in milliseconds. Defaults to 2000. The evaluation carries
   * on in the background, and its answer is cached and announced with
   * `feature-flags-updated`. A cached value never waits more than 500 ms.
   */
  readonly maxWaitMs?: number;
  readonly persist?: boolean;
  readonly prefetchOnInit?: boolean;
  readonly refreshOnOnline?: boolean;
  readonly refreshOnVisibility?: boolean;
  readonly ttlMs?: number;
}

/**
 * The end user's choice about usage analytics: whether the SDK may record what
 * they do. `denied` and `pending` behave the same: no events, page views,
 * sessions, or plain campaign tags are recorded or sent. Separately granted ad
 * attribution permits an ad touch alone. Agreeing to ad data
 * sharing does nothing. What your app says about the person is not analytics,
 * and is sent either way, marked as made without analytics consent: `identify()`
 * links with their email, name, and traits, the attributes of
 * `setPersonAttributes()`, and the groups of `group()` and `setGroups()` with
 * their properties, as feature flags and cohorts depend on them. Feature flags
 * are still evaluated, and the anonymous id, the consent choice, and cached
 * feature flags are still stored. A
 * campaign seen while `pending` waits in `sessionStorage` for the session, or,
 * with `storeBeforeConsent: false`, in memory for the page. With
 * `analyticsWhilePending: "buffer"`, events recorded while `pending` wait in
 * memory for the answer as well.
 */
export type AnalyticsConsent = "granted" | "denied" | "pending";

/** Whether personal campaign parameters and Meta identifiers may be recorded. */
export type AdAttributionConsent = AnalyticsConsent;

/**
 * Everything the end user can be asked for, as `setConsent()` takes it and `getConsent()` returns
 * it. `pending` means they gave no answer, and nothing is recorded or shared.
 */
export interface VoidhashConsent {
  /** Usage analytics. Kept on the device, whoever is signed in. */
  readonly analytics: AnalyticsConsent;
  /** Which ad brought the visitor. Kept on the device; follows `analytics` until it is answered. */
  readonly adAttribution: AdAttributionConsent;
  /**
   * Sharing the person's purchases with ad platforms. Belongs to the person, and granting it needs
   * `analytics`.
   */
  readonly adDataSharing: AnalyticsConsent;
  /** Personalized ads. Belongs to the person, and granting it needs `analytics`. */
  readonly adPersonalization: AnalyticsConsent;
  /**
   * Telling a store about a purchase when the person asks that store for a refund. Belongs to the
   * person, and does not depend on `analytics`. A refusal is final over the project's setting;
   * without an answer, that setting decides.
   */
  readonly refundData: AnalyticsConsent;
}

// oxlint-disable-next-line effect/prefer-option-over-null -- the public attribution contract returns JSON null for missing values.
type AttributionValue<T> = T | null;

/** A campaign recorded by this browser, limited to fields the visitor allowed. */
export interface WebAttributionTouch {
  readonly status: "attributed" | "organic";
  readonly source: "web";
  readonly adNetwork: AttributionValue<string>;
  readonly campaignId: AttributionValue<string>;
  readonly campaignName: AttributionValue<string>;
  readonly adsetId: AttributionValue<string>;
  readonly adId: AttributionValue<string>;
  readonly kind: "click";
  readonly touchedAt: string;
  readonly data: Readonly<Record<string, string>>;
}

/** The card messengers and social apps show for a link. */
export interface VoidhashLinkPreview {
  /** Up to 255 characters. */
  readonly title: string;
  /** Up to 1000 characters. */
  readonly description?: string;
  /** Address of a picture, beginning with `https://` or `http://`. */
  readonly imageUrl?: string;
}

/** What a link made with `createLink()` opens and says. */
export interface VoidhashCreateLinkOptions {
  /** The path to open in your app, beginning with a single slash, without a query or fragment. */
  readonly path: string;
  /**
   * Values your app gets back with the path when someone opens the link, up to 32 and 8 KB in all.
   * Anyone with the link can read them.
   */
  readonly data?: Readonly<Record<string, string>>;
  /** A name for this kind of sharing, such as `recipe_share`, by which reports group installs. */
  readonly campaign?: string;
  /** Where the person shares it, such as `messages`. */
  readonly channel?: string;
  /** Without it, messengers show the page the link leads to. */
  readonly preview?: VoidhashLinkPreview;
}

/** A short link of the person using the app. */
export interface VoidhashLink {
  readonly id: string;
  /** The address to share. */
  readonly url: string;
}

/** The first and most recent visible touches. A missing touch is null. */
export interface WebAttribution {
  readonly first: AttributionValue<WebAttributionTouch>;
  readonly current: AttributionValue<WebAttributionTouch>;
}

/**
 * Who keeps the end user's analytics consent.
 *
 * - `sdk`: a choice set with `setAnalyticsConsent` is stored on the device
 *   and takes precedence over the `analyticsConsent` option on later visits.
 * - `app`: the app, usually relaying a consent tool, is the only source. The
 *   `analyticsConsent` option, `pending` by default, is in effect when the
 *   page starts, whatever an earlier visit stored, and `pending` only waits
 *   for the app's answer: it keeps what earlier pages queued and stored.
 */
export type AnalyticsConsentSource = "sdk" | "app";

/**
 * Who keeps the choice about ad attribution.
 *
 * - `sdk`: an answer given to `setConsent` is stored on the device and takes precedence over
 *   the `adAttributionConsent` option on later visits and in other tabs.
 * - `app`: every page starts from the `adAttributionConsent` option, `pending` by default, and
 *   sends no click or ad id until the app answers on that page, whatever an earlier visit or
 *   another tab allowed. A refusal in another tab still applies here. Ad identifiers an earlier
 *   page queued with permission wait on the device for the answer.
 */
export type AdAttributionConsentSource = "sdk" | "app";

/**
 * What happens to events recorded while analytics consent is `pending`.
 *
 * - `drop`: they are not recorded.
 * - `buffer`: up to 100 are held in memory, the oldest giving way, with the
 *   time and the page they happened on. Nothing is stored or sent. A grant
 *   records them in order, under the identity, groups and session of that
 *   moment; a denial, or leaving the page, discards them. Person attributes
 *   and group descriptions are never held: they are sent whatever the consent.
 */
export type AnalyticsWhilePending = "drop" | "buffer";

/**
 * Page context the SDK records with an event. Every field is optional: a
 * private page has no `url_*` or `page_title`, and a visit without a referrer
 * has no `referrer_*`.
 */
export interface VoidhashEventContext {
  [key: string]: unknown;
  page_title?: string;
  referrer_origin?: string;
  referrer_path?: string;
  screen_height?: number;
  screen_width?: number;
  url_origin?: string;
  url_path?: string;
  viewport_height?: number;
  viewport_width?: number;
}

/**
 * An analytics event as it will be queued and sent, given to
 * `analytics.beforeSend`. `properties` and `context` are the event's own
 * copies, so they can be changed in place.
 */
export interface VoidhashAnalyticsEvent {
  /** Page context: the page's origin, path and title, the referrer, and the screen size. */
  context: VoidhashEventContext;
  readonly distinctId: string;
  /** The event's name, such as `$pageview`, `$set`, `$sign_out`, or one you track. */
  readonly event: string;
  readonly eventId: string;
  /**
   * Your properties with the SDK's `$` properties. A `$set` event carries the
   * person traits it writes in `$set` and `$set_once`, campaign traits
   * included.
   */
  properties: Record<string, unknown>;
  readonly sessionId?: string;
  /** When the event happened, in ISO-8601. */
  readonly timestamp: string;
}

/**
 * Sees every analytics event before it is queued, and returns it, changed or
 * not, or `null` to drop it. Changes to `properties` and `context` are kept;
 * the other fields are read only.
 */
// oxlint-disable-next-line effect/prefer-option-over-null -- `null` drops the event, as in other analytics SDKs; callers need no Effect.
export type VoidhashBeforeSend = (event: VoidhashAnalyticsEvent) => VoidhashAnalyticsEvent | null;

/**
 * Rewrites or hides an address before the SDK records it. Returns the address
 * to record, a `URL` or a string read relative to `url`, or `null` to record
 * none.
 */
// oxlint-disable-next-line effect/prefer-option-over-null -- `null` hides the address; callers need no Effect.
export type VoidhashSanitizeUrl = (url: URL) => URL | string | null;

/**
 * Asks your app for the token that proves the end user is `distinctId`: a JWT your backend signs,
 * with `createIdentityToken()` of `@voidhash/node` or any JWT library. Resolve with `null` when
 * there is none for that person, such as after they signed out. Throw when it could not be fetched.
 */
export type VoidhashIdentityTokenProvider = (
  distinctId: string,
  // oxlint-disable-next-line effect/prefer-option-over-null -- app code answers with a plain value and needs no Effect.
) => Promise<string | null | undefined> | string | null | undefined;

/**
 * Why requests of the signed-in person go without a valid identity token.
 *
 * - `expired`: Voidhash refused the token as expired, also after a new one was asked for.
 * - `invalidSignature`: it was not signed with a key the app has in Studio.
 * - `wrongPerson`: it was signed for someone else.
 * - `invalidToken`: it is not a token Voidhash takes, such as one for another app, one that lives
 *   longer than an hour, or one not signed with ES256.
 * - `providerFailed`: the `identityToken` callback threw, took too long, or gave no token although
 *   the app requires one.
 */
export type IdentityTokenFailureReason =
  | "expired"
  | "invalidSignature"
  | "invalidToken"
  | "providerFailed"
  | "wrongPerson";

export interface IdentityTokenFailure {
  /** The person the token was for. */
  readonly distinctId: string;
  /** Human-readable description, safe to log. */
  readonly message: string;
  readonly reason: IdentityTokenFailureReason;
}

export interface VoidhashAnalyticsOptions {
  /**
   * Origin that receives analytics events. Defaults to `baseUrl`; set it only
   * for a dedicated ingest origin.
   */
  readonly baseUrl?: string;
  /**
   * Runs on every analytics event before it is queued or stored: page views,
   * `$set` and `$sign_out` events, and the events you track. A list runs in
   * order, and the first `null` drops the event. A function that throws, or
   * returns something else than an event or `null`, drops it too, and is
   * reported as a `BEFORE_SEND_FAILED` diagnostic.
   */
  readonly beforeSend?: VoidhashBeforeSend | ReadonlyArray<VoidhashBeforeSend>;
  /**
   * Records a `$pageview` on load and after every client-side navigation that
   * changes the path (History API). Defaults to `true`. Campaign attribution
   * is captured either way.
   */
  readonly capturePageViews?: boolean;
  /**
   * Records a `$pageleave` when a page view ends, with the page's visible time,
   * how far it was scrolled, and its Web Vitals. Defaults to `capturePageViews`.
   */
  readonly capturePageLeaves?: boolean;
  /**
   * Records an `$outbound_click` when a link to another origin is clicked, with
   * the origin it leads to and not its path or query. Defaults to `true`.
   */
  readonly captureOutboundClicks?: boolean;
  /**
   * Called with every address of a page the SDK is about to record: the page's,
   * with its query, and the referrer's, which can be another site's. Return the
   * address to record instead, or `null` to keep it out.
   *
   * A page whose address is kept out is private: it gets no automatic page
   * view, page leave or outbound click and no campaign touch, and events
   * recorded on it carry no URL or title. A referrer kept out is not recorded.
   * A function that throws keeps the address out and is reported as a
   * `SANITIZE_URL_FAILED` diagnostic.
   */
  readonly sanitizeUrl?: VoidhashSanitizeUrl;
  /**
   * Turns analytics off for this client. When `false` the client behaves as if
   * analytics consent were `denied`, without storing a consent value.
   */
  readonly enabled?: boolean;
  readonly flushIntervalMs?: number;
  readonly maxBatchBytes?: number;
  readonly maxBatchSize?: number;
  readonly maxQueueSize?: number;
}

export interface VoidhashClientOptions {
  readonly analytics?: VoidhashAnalyticsOptions;
  /**
   * Analytics consent to start with. Defaults to `granted`, or to `pending`
   * when `analyticsConsentSource` is `app`. A value stored by
   * `setAnalyticsConsent` on an earlier visit takes precedence, unless
   * `analyticsConsentSource` is `app`.
   */
  readonly analyticsConsent?: AnalyticsConsent;
  /**
   * Consent for click ids, ad ids, Meta cookies, link tokens, utm_term and
   * utm_content. A stored choice wins, unless `adAttributionConsentSource` is `app`. With
   * neither, follows analytics consent.
   */
  readonly adAttributionConsent?: AdAttributionConsent;
  /**
   * Who keeps the ad attribution choice: the SDK, the default, or the app. Set it to `app`
   * when a consent tool asks about ads. Independent of `analyticsConsentSource`. See
   * {@link AdAttributionConsentSource}.
   */
  readonly adAttributionConsentSource?: AdAttributionConsentSource;
  /**
   * Follow IAB TCF v2 purpose consent for attribution and ad data sharing (1 and 7)
   * and personalization (1, 3 and 4). Off by default. Your app still sets analytics
   * consent. Voidhash is not a registered TCF vendor, so your CMP must cover it.
   */
  readonly tcfConsent?: boolean;
  /**
   * Who keeps the end user's analytics consent: the SDK, the default, or the
   * app, for a consent tool such as Cookiebot or OneTrust. See
   * {@link AnalyticsConsentSource}.
   */
  readonly analyticsConsentSource?: AnalyticsConsentSource;
  /**
   * What happens to events recorded while analytics consent is `pending`:
   * dropped, the default, or held in memory until the answer. See
   * {@link AnalyticsWhilePending}.
   */
  readonly analyticsWhilePending?: AnalyticsWhilePending;
  /**
   * Whether `identify()` grants analytics consent that is still `pending`, for
   * an app whose terms cover analytics for signed-in users. Defaults to
   * `false`. A `denied` consent is never changed. The grant is remembered as
   * implied: `signOut()` and `reset()` return it to `pending`, unless
   * `setAnalyticsConsent()` was called since, which makes the choice the end
   * user's own.
   */
  readonly grantConsentOnIdentify?: boolean;
  /**
   * Called for every SDK diagnostic (transport failures, evictions, circuit
   * breaker transitions, auth pauses, cache faults). Exceptions thrown by the
   * handler are swallowed.
   */
  readonly onDiagnostic?: (diagnostic: VoidhashDiagnostic) => void;
  /**
   * Gives the SDK a token your backend signed for the person who is signed in, which proves to
   * Voidhash that they are who `identify()` says. Needed for identified people once the app
   * enforces identity verification in Studio.
   *
   * It is called when a token is needed, once at a time, and again about a minute before the
   * token expires. Tokens are kept in memory. A callback that is slow or fails never holds up
   * `initialize()`; what needs a token waits on the device and is sent once there is one. See
   * https://voidhash.com/docs/guides/signed-identity.
   */
  readonly identityToken?: VoidhashIdentityTokenProvider;
  /**
   * Called when requests of the signed-in person go without a valid identity token. Exceptions
   * thrown by the handler are swallowed.
   */
  readonly onIdentityTokenFailure?: (failure: IdentityTokenFailure) => void;
  /**
   * Which errors the SDK reports by itself: none unless `captureUnhandled` turns it on. They need
   * analytics consent, as every event does. `captureError()` works without this option.
   */
  readonly errors?: VoidhashErrorsOptions;
  readonly baseUrl?: string;
  readonly distinctId?: string;
  readonly featureFlags?: VoidhashFeatureFlagsOptions;
  /**
   * The project's `vh_pk_` publishable key. Without one, `null`, `undefined`
   * or blank, the client is inert, for an environment that has no project: it
   * sends, stores and listens to nothing, records no analytics, reads every
   * flag as its `featureFlags.defaults` entry, and its methods resolve with
   * empty values instead of failing.
   */
  // oxlint-disable-next-line effect/prefer-option-over-null -- an unset environment variable or a missing setting is passed as is; callers need no Effect.
  readonly publishableKey?: string | null;
  /**
   * Whether the SDK may keep its state in the browser's storage while
   * analytics consent is not granted: the anonymous id, cached feature flags,
   * queued `identify()` links, and campaign touches. Defaults to `true`.
   *
   * Set it to `false` where storing an identifier on the device needs the end
   * user's consent, as in the EU. Until consent is granted, that state is
   * kept in memory for the page only, so each page load starts a new anonymous
   * visitor, and a campaign touch is held in memory until consent is answered,
   * across client-side navigations but not a page load. Granting consent
   * stores the state of the current page, and other
   * open tabs take on its identity; revoking it removes the state from the
   * device again. What is stored follows the end user's choice also in a
   * client with `analytics.enabled: false`. The consent choice itself is
   * always stored, as is a `setAdDataSharing(false)` until Voidhash has written
   * it, or for 48 hours while Voidhash has no such person.
   */
  readonly storeBeforeConsent?: boolean;
  /**
   * Shares the anonymous id across the subdomains of your site, so a visitor
   * who moves from `www.example.com` to `app.example.com` stays one visitor
   * before they sign in. Defaults to `false`.
   *
   * Turn it on only when every subdomain of your registrable domain is trusted:
   * each can read and set the first-party cookie this adds, and the id in it
   * gives access to that person's subscriptions and perks.
   *
   * The cookie only ever holds an anonymous id, and is read and written only
   * while analytics consent is granted; withdrawing consent deletes it. A device
   * with a recorded campaign keeps its id and leaves another in the cookie alone,
   * as does one whose id the app read with `getDistinctId()`, which may be on a payment.
   * A device writes its own id only if it never used the cookie, as another
   * subdomain may have linked it to a user since, and only renews the cookie
   * while it holds that id. Identifying a visitor rewrites the cookie with a
   * fresh id and a digest of the id they had, and a device holding that id gives
   * it up, campaign included; an identified device never takes an id from it.
   */
  readonly crossSubdomainIdentity?: boolean;
}

export interface VoidhashTrackOptions {
  readonly eventId?: string;
  readonly sessionId?: string;
  /**
   * When the event happened, for one you record later: a `Date` or an ISO-8601 string, by the
   * device's clock, which Voidhash corrects when it is wrong. Defaults to now, which also replaces
   * a time in the future or one that cannot be read. Voidhash stores an event at most 24 hours
   * before it arrives. An event more than 30 minutes old joins no session, unless you give its
   * `sessionId`.
   */
  readonly timestamp?: Date | string;
}

/** What `setEventProperties()` takes besides the properties. */
export interface VoidhashEventPropertiesOptions {
  /**
   * Keeps the value of a property that is already set and only adds the others. It holds until
   * the property is unset or cleared, also after a reload; `reset()` and `signOut()` clear it.
   */
  readonly once?: boolean;
}

export interface AnalyticsFlushResult {
  readonly accepted: number;
  readonly rejected: number;
  readonly requestId?: string;
}

/**
 * Outcome of a flush attempt. `flushed` counts events accepted by the server
 * during this call, `pending` is how many events remain queued afterwards, and
 * `lastError` describes the most recent transport or server failure, if any.
 */
export interface AnalyticsFlushStatus {
  readonly flushed: number;
  readonly lastError?: string;
  readonly pending: number;
}

export interface InitializedEvent {
  readonly distinctId: string;
}

export interface IdentityChangedEvent {
  readonly distinctId: string;
  // oxlint-disable-next-line effect/prefer-option-over-null -- the public API takes and returns plain values, so callers do not need Effect.
  readonly previousDistinctId: string | undefined;
}

export interface FeatureFlagsUpdatedEvent {
  /** The person the flags were evaluated for. */
  readonly distinctId: string;
  readonly keys?: ReadonlyArray<string>;
  readonly result: FeatureFlagsResult;
}

export interface PushTopicsUpdatedEvent {
  /** The person the topics are of. */
  readonly distinctId: string;
  readonly topics: ReadonlyArray<Topic>;
}

export interface AnalyticsFlushedEvent extends AnalyticsFlushResult {}

export interface AnalyticsPartialRejectionEvent extends AnalyticsFlushResult {}

export interface AnalyticsConsentChangedEvent {
  /** Consent now in effect. */
  readonly consent: AnalyticsConsent;
}

export interface VoidhashErrorEvent {
  readonly error?: unknown;
  readonly message: string;
  readonly source: "analytics" | "client" | "feature-flags" | "identity" | "storage";
}

export interface VoidhashEventMap {
  readonly "analytics-consent-changed": AnalyticsConsentChangedEvent;
  readonly diagnostic: VoidhashDiagnostic;
  readonly "analytics-flushed": AnalyticsFlushedEvent;
  readonly "analytics-partial-rejection": AnalyticsPartialRejectionEvent;
  readonly error: VoidhashErrorEvent;
  readonly "feature-flags-updated": FeatureFlagsUpdatedEvent;
  readonly "identity-changed": IdentityChangedEvent;
  readonly initialized: InitializedEvent;
  readonly "push-topics-updated": PushTopicsUpdatedEvent;
}

export type VoidhashEventName = keyof VoidhashEventMap;

export interface ResolvedVoidhashConfig {
  readonly identityToken?: VoidhashIdentityTokenProvider;
  readonly onDiagnostic?: (diagnostic: VoidhashDiagnostic) => void;
  readonly onIdentityTokenFailure?: (failure: IdentityTokenFailure) => void;
  readonly analytics: {
    readonly baseUrl: string;
    readonly beforeSend: ReadonlyArray<VoidhashBeforeSend>;
    readonly captureOutboundClicks: boolean;
    readonly capturePageLeaves: boolean;
    readonly capturePageViews: boolean;
    readonly enabled: boolean;
    readonly flushIntervalMs: number;
    readonly maxBatchBytes: number;
    readonly maxBatchSize: number;
    readonly maxQueueSize: number;
    readonly sanitizeUrl?: VoidhashSanitizeUrl;
  };
  readonly analyticsConsent: AnalyticsConsent;
  readonly adAttributionConsent?: AdAttributionConsent;
  readonly adAttributionConsentSource: AdAttributionConsentSource;
  readonly analyticsConsentSource: AnalyticsConsentSource;
  readonly analyticsWhilePending: AnalyticsWhilePending;
  readonly baseUrl: string;
  readonly errors: VoidhashErrorsOptions;
  readonly tcfConsent: boolean;
  readonly grantConsentOnIdentify: boolean;
  readonly featureFlags: {
    readonly defaults: ReadonlyMap<string, FeatureFlagEntry>;
    readonly maxWaitMs: number;
    /** What `overrideFeatureFlag()` set, by flag key; it may be called before the client starts. */
    readonly overrides: Map<string, FeatureFlagEntry>;
    readonly persist: boolean;
    readonly prefetchOnInit: boolean;
    readonly refreshOnOnline: boolean;
    readonly refreshOnVisibility: boolean;
    readonly ttlMs: number;
  };
  readonly crossSubdomainIdentity: boolean;
  readonly distinctId?: string;
  /** Empty for an inert client, which was given no key. */
  readonly publishableKey: string;
  readonly storeBeforeConsent: boolean;
}
