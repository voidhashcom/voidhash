export type { FlowQuote, FlowStoreReply, FlowAppReply } from "./flows/flows";
import type { SdkResolvedPaywallJsonEncoding as SdkResolvedAnswer } from "./networking/generated/sdk-client";

/** One evaluated flag. Plain JSON values, as the Voidhash API answers them. */
export interface SdkFeatureFlag {
  readonly enabled: boolean;
  readonly key: string;
  /** The selected variant's payload; untyped JSON, `null` when there is none. */
  readonly payload: unknown;
  /** The selected variant's key, `null` for a flag without variants. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public answer consumed by non-Effect app code.
  readonly variantKey: string | null;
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
// oxlint-disable-next-line effect/prefer-option-over-null -- a JSON trait value.
export type FeatureFlagContext = Readonly<Record<string, string | number | boolean | null>>;

/** How reading one flag counts the person in the A/B test that decides it. */
export interface FeatureFlagReadOptions {
  /**
   * `false` reads the flag without counting the person in its A/B test, such
   * as to prepare a screen they may never open. Call
   * `client.recordExposure()` once they reach what the flag changes. Defaults
   * to `true`.
   */
  readonly recordsExposure?: boolean;
}

export interface FeatureFlagsResult {
  /** Each flag's enabled state, variant key (`null` without a variant) and payload. */
  readonly flags: ReadonlyArray<SdkFeatureFlag>;
  /**
   * The evaluation was served from cache past its refresh window, or no
   * evaluation has ever succeeded. Flags are still safe to act on — they are
   * simply not guaranteed to reflect the latest dashboard state.
   */
  readonly isStale?: boolean;
}

/**
 * Developer-facing person attributes. `email` and `name` are reserved keys
 * mapped to the dedicated server fields; any other key is a custom trait,
 * whose value must be a string, a number, a boolean or `null`.
 */
export interface PersonAttributes {
  email?: string;
  name?: string;
  [k: string]: unknown;
}

/**
 * Changes to a person's attributes by what they hold, for `updatePerson()`. They apply together or
 * not at all, and each attribute can be named once in the whole call.
 */
export interface PersonOperations {
  /** Attributes to set, whatever they hold. `email` and `name` set the person's own. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- a JSON trait value.
  readonly set?: Readonly<Record<string, string | number | boolean | null>>;
  /** Attributes to set only while the person has no value for them. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- a JSON trait value.
  readonly setOnce?: Readonly<Record<string, string | number | boolean | null>>;
  /** Numbers to add to; a negative amount subtracts. A missing number starts at 0. */
  readonly increment?: Readonly<Record<string, number>>;
  /** Lists to add text values to, unless the list holds them already. */
  readonly addToList?: Readonly<Record<string, ReadonlyArray<string>>>;
  /** Lists to remove text values from. */
  readonly removeFromList?: Readonly<Record<string, ReadonlyArray<string>>>;
  /** Names of attributes to remove. */
  readonly unset?: ReadonlyArray<string>;
}

/** A group property's value: text, a number or a boolean. */
export type GroupPropertyValue = string | number | boolean;

/** A group's properties, such as a company's `name`, `plan` or `seats`. */
export type GroupProperties = Readonly<Record<string, GroupPropertyValue>>;

/** A group for `setGroups()`: its id, and any properties of the group beside it. */
export type Group = { readonly id: string | number } & GroupProperties;

/**
 * The groups `setGroups()` puts the end user in, by group type: each an id or
 * a {@link Group}. A type that is `null` or `undefined` is not in the set.
 */
// oxlint-disable-next-line effect/prefer-option-over-null -- public SDK input from non-Effect app code, where `organization && {...}` naturally yields null or undefined.
export type Groups = Readonly<Record<string, Group | string | number | null | undefined>>;

type SdkShowing = SdkResolvedAnswer["showing"];

/** What a location shows: the flow and the release that serves it. */
interface ResolvedFlowShowing extends Omit<
  SdkShowing,
  "paywall" | "paywallId" | "paywallRelease" | "paywallReleaseId"
> {
  /** The flow shown. */
  readonly flow: SdkShowing["paywall"];
  /** The id of the flow shown. */
  readonly flowId: SdkShowing["paywallId"];
  /** The flow release shown, with its flow package. */
  readonly flowRelease: SdkShowing["paywallRelease"];
  /** The id of the flow release shown. */
  readonly flowReleaseId: SdkShowing["paywallReleaseId"];
}

type ResolvedFlowAnswer = Omit<SdkResolvedAnswer, "showing"> & {
  readonly showing: ResolvedFlowShowing;
};

/**
 * What the server assigns to a location: the showing and its release with
 * the flow package, or `null` when nothing is assigned.
 */
// oxlint-disable-next-line effect/prefer-option-over-null -- mirrors the server's "no flow assigned" answer, which the SDK passes through as `null`.
export type ResolvedFlow = ResolvedFlowAnswer | null;
