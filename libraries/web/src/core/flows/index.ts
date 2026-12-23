/** What a quote says whatever it sells. Write every text in the language the flow shows. */
interface QuoteFields {
  productId: string;
  offerId?: string;
  title: string;
  /** The amount the purchase settles at, such as `$59.99`: never an introductory or free one. */
  price: string;
  /** Everything it costs in one line, such as `$0.00 / 7 days → $59.99 / year`. */
  terms: string;
  button: string;
  availability?: string;
  badge?: string;
  reason: "ready" | "unavailable" | "ineligible" | "expired" | "changed" | "missingMapping";
  /** `price` as a number in `currency`, such as `59.99`, for flows that compare plans. */
  amount?: number;
  /** `amount` spread over a month, unrounded. */
  amountPerMonth?: number;
  /** ISO 4217 code of the amounts. Give it with them. */
  currency?: string;
}

/** A purchase that is made once. */
interface OneTimePrice {
  period?: undefined;
  pricePerMonth?: undefined;
  pricePerWeek?: undefined;
  trialPeriod?: undefined;
  introPrice?: undefined;
  introPeriod?: undefined;
}

/** A plan that renews at `price`. */
interface RenewingPrice {
  /** How often `price` is paid, as it follows the price: `year`, `3 months`. */
  period: string;
  pricePerMonth: string;
  pricePerWeek: string;
}

/** The plan as it renews from the start. */
interface PlainPrice {
  trialPeriod?: undefined;
  introPrice?: undefined;
  introPeriod?: undefined;
}

/** The plan behind a free trial. */
interface TrialPrice {
  /** How long the trial lasts, such as `7 days`. */
  trialPeriod: string;
  introPrice?: undefined;
  introPeriod?: undefined;
}

/** The plan behind a paid introduction. */
interface IntroPrice {
  trialPeriod?: undefined;
  /** What the introduction costs, such as `$19.99`, or `$1.99 / month` when paid more than once. */
  introPrice: string;
  /** How long the introduction lasts, such as `3 months`. */
  introPeriod: string;
}

/**
 * Public display fields of a host-provided price snapshot: a one-time purchase, a plan that
 * renews, or that plan behind a free trial or a paid introduction. A quote whose parts say
 * anything else shows as unavailable and cannot be bought.
 */
export type FlowQuote = QuoteFields &
  (OneTimePrice | (RenewingPrice & (PlainPrice | TrialPrice | IntroPrice)));

/** Everything needed to present one package. A fallback has its own data. */
export interface FlowConfiguration {
  label: string;
  locale?: string;
  fontScale?: number;
  input?: Readonly<Record<string, unknown>>;
  images?: ReadonlyMap<string, Uint8Array>;
  /** Test and preview only. Never calls a merchant or reports access. */
  simulation?: {
    buy: "purchased" | "pending" | "cancelled" | "failure";
    restore: "restored" | "empty" | "unreadable";
  };
  quotes?: readonly FlowQuote[];
  commerceRevision?: string;
  /** Required feature names and minimum versions. Unsupported features decline presentation. */
  requires?: Readonly<Record<string, number>>;
}
export interface FlowOptions extends FlowConfiguration {
  fallback?: FlowConfiguration & { bytes: Uint8Array };
  signal?: AbortSignal;
  /** Override the bundled asset URL when the application hosts it separately. */
  wasmUrl?: URL;
  onPresented?: (source: "primary" | "fallback") => void;
}

/** A value a flow takes or returns. */
export type FlowValue = string | number | boolean | readonly string[];

/** How a flow ended. */
export interface FlowResult {
  /** `purchased` or `restored` when that ended the flow, `dismissed` when the
   * person or the page closed it, otherwise the result its Finish names. When
   * nothing was shown, `unavailable`, or `notAssigned` for a location without
   * a flow. */
  readonly outcome:
    | "dismissed"
    | "purchased"
    | "restored"
    | "unavailable"
    | "notAssigned"
    | (string & Record<never, never>);
  /** The flow's outputs by name, however it ended; empty when it has none. */
  readonly output: Readonly<Record<string, FlowValue>>;
  /** The product bought, when the outcome is `purchased`. */
  readonly productId?: string;
  /** Whether the flow reached the screen. A Finish can use any other name, so
   * check this before you take `unavailable` for a flow that did not show. */
  readonly wasShown: boolean;
}

const notShown = (outcome: "dismissed" | "unavailable"): FlowResult => ({
  outcome,
  output: {},
  wasShown: false,
});

/** Present an already trusted package. Settles on dismissal or if no complete
 * presentation can be shown. No account or payment APIs are used. */
export async function presentFlow(bytes: Uint8Array, options: FlowOptions): Promise<FlowResult> {
  if (
    !globalThis.document?.body ||
    !globalThis.WebAssembly ||
    !globalThis.HTMLDialogElement?.prototype.showModal ||
    !globalThis.FontFace ||
    !globalThis.IntersectionObserver ||
    !globalThis.CanvasRenderingContext2D?.prototype.reset
  )
    return notShown("unavailable");
  if (options.signal?.aborted) return notShown("dismissed");
  return import("./presenter")
    .then(({ present }) => present(bytes, options))
    .catch(() => notShown("unavailable"));
}

/** A server-priced, currently eligible option. Change revision whenever the
 * mapping, storefront, eligibility or terms change. Expiry is in Unix ms. */
export type MerchantQuote = FlowQuote & {
  readonly revision: string;
  readonly group: string;
  readonly expiresAt: number;
};

export interface CheckoutAttempt {
  readonly attemptId: string;
  readonly productId: string;
  readonly offerId?: string;
}

export interface CheckoutRequest extends CheckoutAttempt {
  readonly distinctId: string;
  readonly revision: string;
  readonly showingId: string;
  readonly flowId: string;
  readonly flowReleaseId: string;
  /** Return this nonce through the merchant's authenticated session. Keep it out of URLs. */
  readonly returnToken: string;
  readonly returnOrigin: string;
}

export type CheckoutResult =
  | { status: "submitted" | "pending" | "uncertain" }
  | { status: "cancelled" | "failedBeforeCharge" };

/** Look up the original attempt on the merchant server. A source must also
 * match an active grant on the SDK's fresh person snapshot. */
export type AttemptResult =
  | { status: "pending" | "cancelled" | "failedBeforeCharge" }
  | { status: "submitted"; source: "purchase" | "subscription"; sourceId: string };

export interface FlowMerchant {
  quote(request: {
    distinctId: string;
    productIds: readonly string[];
    signal: AbortSignal;
  }): Promise<readonly MerchantQuote[]>;
  /** Use attemptId as the server idempotency key and validate the quoted revision. */
  beginCheckout?(request: CheckoutRequest): Promise<CheckoutResult>;
  lookupAttempt(request: CheckoutAttempt & { distinctId: string }): Promise<AttemptResult>;
  /** Complete any provider sync and delayed grant follow-up before reporting complete. */
  restoreAccess(request: { distinctId: string }): Promise<"complete" | "unreadable">;
}

export interface FlowPresenterOptions {
  /** Use the same public settings as the initialized client. */
  publishableKey: string;
  baseUrl?: string;
  /** A non-secret value the SDK checks on every flow request: changing it
   * retires the earlier subject generation, as a sign-in or sign-out does.
   * Keep it stable across reloads. */
  generation: string;
  merchant?: FlowMerchant;
  /** HTTPS origins a flow may open at an address it works out while it runs.
   * An address written in the flow's design opens without being listed. */
  linkOrigins?: readonly string[];
  /** `distinctId` is who the purchase is for: the person who started the
   * checkout, also when someone else has signed in since. */
  onPurchase?: (attempt: CheckoutAttempt & { readonly distinctId: string }) => void;
}
export interface LocationOptions {
  signal?: AbortSignal;
  label?: string;
  locale?: string;
  input?: FlowConfiguration["input"];
  wasmUrl?: URL;
  onPresented?: (source: "network" | "cache") => void;
}

export type RecoveryResult =
  | "none"
  | "pending"
  | "purchased"
  | "unavailable"
  | "cancelled"
  | "failure";
export interface CheckoutReturn {
  attemptId: string;
  returnToken: string;
}

export { createFlowPresenter } from "./location";
