import * as Option from "effect/Option";
import * as P from "effect/Predicate";

import { VoidhashInvalidArgumentError } from "../errors";
import type { AnalyticsConsent, VoidhashConsent } from "../types";
import { isAnalyticsConsent } from "./analytics/analytics-consent";
import type { ConsentTrait } from "./identity/identity-manager";

/** The choices that belong to the person, each kept as a person trait. The others are the device's. */
export const PERSON_CHOICES = {
  adDataSharing: "$ad_data_sharing",
  adPersonalization: "$ad_personalization",
  refundData: "$refund_data",
} as const satisfies Partial<Record<keyof VoidhashConsent, ConsentTrait>>;

export type PersonChoice = keyof typeof PERSON_CHOICES;

export const isPersonChoice = (choice: string): choice is PersonChoice =>
  Object.keys(PERSON_CHOICES).includes(choice);

/**
 * Why `setConsent()` cannot take `choices`, if it cannot. A name it does not know is refused too:
 * a misspelled refusal must not pass for one that was recorded.
 */
export const invalidConsent = (choices: unknown): Option.Option<VoidhashInvalidArgumentError> => {
  if (!P.isObject(choices) || Array.isArray(choices)) {
    return Option.some(
      new VoidhashInvalidArgumentError("setConsent() needs an object of consent choices."),
    );
  }
  const invalid = Object.entries(choices).find(
    ([choice, consent]) =>
      !(choice === "analytics" || choice === "adAttribution" || isPersonChoice(choice)) ||
      !(consent === undefined || isAnalyticsConsent(consent)),
  );
  return Option.map(
    Option.fromUndefinedOr(invalid),
    ([choice]) =>
      new VoidhashInvalidArgumentError(
        `setConsent() cannot take this value for "${choice}". Each of analytics, adAttribution, ${Object.keys(PERSON_CHOICES).join(" and ")} is "granted", "denied", or "pending".`,
      ),
  );
};

/** One of the device's two choices, and whether it is the one about ad attribution. */
export interface DeviceConsent {
  readonly choice: "analytics" | "adAttribution";
  readonly consent: AnalyticsConsent;
}

/**
 * The device's choices in the order they take effect. Ad attribution follows analytics until it
 * is answered, so it goes first: analytics granted before a refusal of ad attribution would
 * record this visit's ad ids. Only when both are granted does analytics go first, which records
 * the visit's campaign once and whole.
 */
export const inOrderOfEffect = ({
  adAttribution,
  analytics,
}: Partial<VoidhashConsent>): ReadonlyArray<DeviceConsent> => {
  const ads = adAttribution ? [{ choice: "adAttribution", consent: adAttribution } as const] : [];
  const usage = analytics ? [{ choice: "analytics", consent: analytics } as const] : [];
  return adAttribution === "granted" && analytics === "granted"
    ? [...usage, ...ads]
    : [...ads, ...usage];
};
