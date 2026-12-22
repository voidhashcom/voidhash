import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as R from "effect/Record";

import { InvalidArgumentError } from "../errors";
import {
  type AdAttributionConsent,
  type AnalyticsConsent,
  isAnalyticsConsent,
} from "./sdk-configuration";

/**
 * The end user's answers, as `setConsent()` takes them; one left out stays as
 * it is. `"pending"` means they gave no answer: nothing is recorded or shared.
 */
export interface ConsentChoices {
  /** Usage analytics. Kept on the device, whoever is signed in. */
  readonly analytics?: AnalyticsConsent;
  /**
   * Which ad brought this install. Kept on the device; follows `analytics`
   * until it is answered.
   */
  readonly adAttribution?: AdAttributionConsent;
  /**
   * Sharing the person's purchases with ad platforms. Belongs to the person,
   * and granting it needs `analytics`.
   */
  readonly adDataSharing?: AnalyticsConsent;
  /** Personalized ads. Belongs to the person, and granting it needs `analytics`. */
  readonly adPersonalization?: AnalyticsConsent;
  /**
   * Telling a store about a purchase when the person asks that store for a
   * refund. Belongs to the person, and does not depend on `analytics`. A
   * refusal is final over the project's setting; without an answer, that
   * setting decides.
   */
  readonly refundData?: AnalyticsConsent;
}

/** The choices kept on the device, which apply at once. */
const DEVICE_CHOICES = ["analytics", "adAttribution"] as const;
/** The choices kept with the person, which apply in order with identity changes. */
const PERSON_CHOICES = ["adDataSharing", "adPersonalization", "refundData"] as const;

/** `choices` as the native client takes them, split by what they belong to. */
export const splitConsent = (choices: ConsentChoices) => {
  const pick = (names: ReadonlyArray<keyof ConsentChoices>): Record<string, string> =>
    R.filter(
      R.fromIterableWith(names, (name) => [name, choices[name]]),
      P.isNotUndefined,
    );
  return { device: pick(DEVICE_CHOICES), person: pick(PERSON_CHOICES) };
};

/**
 * Why `setConsent()` cannot take `choices`, if it cannot. A name it does not
 * know is refused too: a misspelled refusal must not pass for one that was
 * recorded.
 */
export const invalidConsent = (choices: unknown): Option.Option<InvalidArgumentError> => {
  if (!P.isObject(choices) || Array.isArray(choices)) {
    return Option.some(new InvalidArgumentError("setConsent() needs an object of consent choices"));
  }
  const names: ReadonlyArray<string> = [...DEVICE_CHOICES, ...PERSON_CHOICES];
  const invalid = R.toEntries(choices).find(
    ([name, consent]) =>
      !names.includes(name) || !(consent === undefined || isAnalyticsConsent(consent)),
  );
  return Option.map(
    Option.fromUndefinedOr(invalid),
    ([name, consent]) =>
      new InvalidArgumentError(
        `setConsent() takes "granted", "denied" or "pending" for ${names.join(", ")}, got ${name}: ${String(consent)}`,
      ),
  );
};
