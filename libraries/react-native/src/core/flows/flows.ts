import * as Result from "effect/Result";
import * as Schema from "effect/Schema";

import { VoidhashError, type VoidhashErrorCode } from "../../errors";
import type { FlowActions, FlowInput, FlowOutcome, FlowOutput } from "../schema/registry";

/**
 * An explicit `flowCapabilities` list grants only the actions it names.
 *
 * - `notifications`: ask the user to allow notifications.
 * - `tracking`: ask the user to allow tracking (App Tracking Transparency on iOS).
 * - `attributes`: set attributes on the current person.
 * - `links`: open links the user presses while the flow is in front. The HTTPS,
 *   `mailto:` and `tel:` addresses written in the flow need no setup. An HTTPS
 *   address the flow works out while it runs opens only on an exact origin, such as
 *   `https://example.com`, listed under `VoidhashFlowLinkOrigins` in Info.plist
 *   (string array) and Android application metadata (comma-separated).
 */
export type FlowCapability = "notifications" | "tracking" | "attributes" | "links";

/**
 * Which flow runtime draws flows, for the whole app process.
 *
 * - `linked`: the runtime built into the SDK (the default).
 * - `module`: the flow runtime module each flow names, which the SDK
 *   downloads once, verifies and caches, so flows can use flow editor
 *   features newer than the SDK. Not yet recommended for production.
 */
export type FlowRuntime = "linked" | "module";

/**
 * What a flow shows while it waits for the network: `standard` (the default),
 * the native SDK's loading screen 0.4 seconds after `presentFlow`, which the end
 * user can close; `none`, the app's screen as it is until the flow is shown.
 */
export type FlowLoading = "standard" | "none";

/* oxlint-disable effect/prefer-option-over-null -- native JSON uses null for what a quote does not have. */
type FlowOptionalText = string | null;
type FlowOptionalAmount = number | null;

/** The parts of a price that only some purchases have. */
type FlowPriceParts<Text, Amount> = {
  /** How often `price` is paid, such as `year` or `3 months`; none for a one-time purchase. */
  period: Text;
  pricePerMonth: Text;
  pricePerWeek: Text;
  /** How long the free trial lasts, such as `7 days`. */
  trialPeriod: Text;
  /** What a paid introduction costs, and how long it lasts. */
  introPrice: Text;
  introPeriod: Text;
  /** `price` as a number in `currency`, and what that is a month, unrounded. */
  amount: Amount;
  amountPerMonth: Amount;
  currency: Text;
};

/** Display snapshot only. Native checkout keeps the corresponding store option and token. */
export type FlowQuote = Readonly<
  {
    product: string;
    offer: FlowOptionalText;
    revision: string;
    title: string;
    /** The amount the purchase settles at, never an introductory or free one. */
    price: string;
    /** Everything it costs in one line, such as `$0.00 / 7 days → $59.99 / year`. */
    terms: string;
    button: string;
    badge: string;
    availability: string;
  } & (
    | ({ ready: true; reason: "ready" } & FlowPriceParts<FlowOptionalText, FlowOptionalAmount>)
    | ({
        ready: false;
        reason: "loading" | "expired" | "missingMapping" | "changed" | "ineligible" | "unavailable";
      } & FlowPriceParts<null, null>)
  )
>;
/* oxlint-enable effect/prefer-option-over-null */

/** Store feedback within a presentation. What the store returns as purchased or restored finishes the flow. */
export type FlowStoreReply =
  | { readonly status: "failure"; readonly reason: string }
  | {
      readonly status:
        | "idle"
        | "loading"
        | "ready"
        | "changed"
        | "unavailable"
        | "buying"
        | "restoring"
        | "cancelled"
        | "pending"
        | "confirming"
        | "uncertain"
        | "empty"
        | "unreadable"
        | "purchased"
        | "restored"
        | "refused";
      readonly reason?: string;
    };

/** A single answer to a flow action, after native validation and deadline enforcement. */
export type FlowAppReply<T> =
  | { readonly status: "ok"; readonly value: T }
  | {
      readonly status: "missing" | "refused" | "failed" | "malformed" | "timedOut" | "cancelled";
      readonly value: null;
    };

/** Capabilities granted when `flowCapabilities` is not set. */
export const DEFAULT_FLOW_CAPABILITIES: ReadonlyArray<FlowCapability> = [
  "links",
  "notifications",
  "tracking",
  "attributes",
];

/** Codes of the errors a failed flow presentation carries. */
export type FlowErrorCode = Extract<VoidhashErrorCode, `FLOW_${string}`>;

/**
 * How a presented flow ended.
 *
 * - `outcome`: `purchased` when a purchase ended the flow, `restored` when a
 *   restore did, `dismissed` when the user or the app closed it or another
 *   flow replaced it; otherwise the outcome the flow finished with.
 * - `output`: the flow's outputs by name; empty when it declares none.
 * - `productId`: the store product bought, when the outcome is `purchased`.
 *
 * A flow that could not be presented is not a result: `presentFlow()` rejects.
 */
export interface FlowResult<L extends string = string> {
  readonly outcome: FlowOutcome<L>;
  readonly output: FlowOutput<L>;
  readonly productId?: string;
  /**
   * `false` when the presentation ended before the flow reached the screen,
   * with the outcome `dismissed`: the end user closed the loading screen, or the
   * app dismissed it or presented another flow while it loaded. Absent from
   * native SDKs that do not report it; read absent as `true`.
   */
  readonly wasShown?: boolean;
}

type RequiredWhenNotEmpty<Key extends string, Value> =
  Record<never, never> extends Value
    ? { readonly [K in Key]?: Value }
    : { readonly [K in Key]: Value };

/**
 * What an app passes to one presentation of the flow at location `L`.
 *
 * - `input`: the flow's inputs by name.
 * - `actions`: a handler per app action the flow can call.
 * - `revision`: the interface revision the app was built against. Leave it
 *   out to use the one set for the location in the `flowRevisions` option.
 */
export type PresentFlowOptions<L extends string = string> = {
  readonly revision?: number;
} & RequiredWhenNotEmpty<"input", FlowInput<L>> &
  RequiredWhenNotEmpty<"actions", FlowActions<L>>;

/**
 * The arguments of a presentation after its location: the options are
 * required when the location's flow has required inputs or app actions.
 */
export type PresentFlowArguments<L extends string = string> =
  Record<never, never> extends PresentFlowOptions<L>
    ? [options?: PresentFlowOptions<L>]
    : [options: PresentFlowOptions<L>];

/** The error a presentation that could not be shown rejects with. */
export const flowError = (code: FlowErrorCode, message: string): VoidhashError =>
  new VoidhashError(code, `${code}: ${message}`);

const NativeFlowValue = Schema.Union([
  Schema.String,
  Schema.Number,
  Schema.Boolean,
  Schema.Array(Schema.String),
]);

const NativeFlowResult = Schema.Union([
  Schema.Struct({
    failure: Schema.optional(Schema.Never),
    outcome: Schema.String,
    output: Schema.Record(Schema.String, NativeFlowValue),
    productId: Schema.optional(Schema.String),
    wasShown: Schema.optional(Schema.Boolean),
  }),
  Schema.Struct({
    failure: Schema.Struct({
      code: Schema.Literals([
        "FLOW_DISABLED",
        "FLOW_NOT_ASSIGNED",
        "FLOW_UNAVAILABLE",
        "FLOW_RENDERER_MISSING",
        "FLOW_UNSUPPORTED_PACKAGE",
        "FLOW_PRODUCTS_UNAVAILABLE",
        "FLOW_PRESENTATION_FAILED",
      ]),
      message: Schema.String,
    }),
  }),
]);

const decodeNativeFlowResult = Schema.decodeUnknownResult(Schema.fromJsonString(NativeFlowResult));

/**
 * Reads the answer of the native coordinator: how the flow ended, or the
 * error of a flow that could not be presented. An answer this SDK does not
 * understand (a native module from another SDK version) is such an error too.
 */
export const parseFlowResult = (json: string): Result.Result<FlowResult, VoidhashError> => {
  const decoded = decodeNativeFlowResult(json);
  if (Result.isFailure(decoded)) {
    return Result.fail(flowError("FLOW_PRESENTATION_FAILED", "unreadable flow result"));
  }
  const native = decoded.success;
  // The native message already starts with its code.
  if (native.failure !== undefined) {
    return Result.fail(new VoidhashError(native.failure.code, native.failure.message));
  }
  return Result.succeed({
    outcome: native.outcome,
    output: native.output,
    ...(native.productId === undefined ? {} : { productId: native.productId }),
    ...(native.wasShown === undefined ? {} : { wasShown: native.wasShown }),
  });
};
