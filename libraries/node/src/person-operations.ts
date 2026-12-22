import * as Effect from "effect/Effect";

import type { GeneratedVoidhashNodeEffectClient } from "./internal/make-generated-client";

/** The generated group the convenience method is layered on top of. */
type PersonsSource = Pick<GeneratedVoidhashNodeEffectClient, "persons">;

type Failure<TEffect> =
  TEffect extends Effect.Effect<infer _Success, infer Error, infer _Requirements> ? Error : never;

/** A value an attribute can be set to. */
// oxlint-disable-next-line effect/prefer-option-over-null -- `null` mirrors the JSON value that clears an attribute.
export type VoidhashPersonAttributeValue = string | number | boolean | null;

/**
 * Changes to a person's attributes by what they hold, applied together or not at all. Each
 * attribute can be named once in the whole call.
 */
export interface VoidhashPersonOperations {
  /** Attributes to set, whatever they hold. `email` and `name` set the person's own. */
  readonly set?: Readonly<Record<string, VoidhashPersonAttributeValue>>;
  /** Attributes to set only while the person has no value for them. */
  readonly setOnce?: Readonly<Record<string, VoidhashPersonAttributeValue>>;
  /** Numbers to add to; a negative amount subtracts. A missing number starts at 0. */
  readonly increment?: Readonly<Record<string, number>>;
  /** Lists to add text values to, unless the list holds them already. */
  readonly addToList?: Readonly<Record<string, ReadonlyArray<string>>>;
  /** Lists to remove text values from. */
  readonly removeFromList?: Readonly<Record<string, ReadonlyArray<string>>>;
  /** Names of attributes to remove. */
  readonly unset?: ReadonlyArray<string>;
}

export interface VoidhashUpdatePersonOptions {
  /**
   * Names this change, so sending it again within 90 days changes nothing more. Without one every
   * call counts, so pass one before you retry a call.
   */
  readonly operationId?: string;
}

/**
 * Changes the attributes of the person with a distinct id by what they hold, creating the person
 * when the distinct id is new. A change that does not fit, such as adding to a number where the
 * person has text, fails with the code `operations_refused`.
 */
export type VoidhashUpdatePersonEffect = (
  distinctId: string,
  operations: VoidhashPersonOperations,
  options?: VoidhashUpdatePersonOptions,
) => Effect.Effect<
  void,
  Failure<ReturnType<PersonsSource["persons"]["list" | "create" | "update"]>>
>;

export const makeUpdatePerson =
  (client: PersonsSource): VoidhashUpdatePersonEffect =>
  (distinctId, operations, options) =>
    Effect.gen(function* () {
      const found = yield* client.persons.list({ params: { distinctId } });
      const person = found.data[0] ?? (yield* client.persons.create({ payload: { distinctId } }));
      yield* client.persons.update({
        params: { personId: person.id },
        payload: { operations, operationId: options?.operationId },
      });
    });
