/* oxlint-disable effect/prefer-effect-is, effect/imperative-loops, effect/prefer-option-over-null, no-control-regex -- plain checks keep this small in every page that loads the SDK; the null character is what one of them looks for. */
import type { VoidhashPersonOperations } from "../../types";
import { isJsonObject } from "../json";
import { isPersonTraits, type PersonTraits } from "./person-traits";

/** The largest number an attribute can be changed by. */
const LARGEST = Number.MAX_SAFE_INTEGER;

/** Text with a null character, or half of a character outside the basic plane. */
const isUnstorable = (text: string) => /[\u0000\uD800-\uDFFF]/u.test(text);

const isList = (values: unknown): values is ReadonlyArray<string> =>
  Array.isArray(values) && values.every((value) => typeof value === "string");

/**
 * Why Voidhash would refuse `operations` whatever the person holds, in words for the developer,
 * or `undefined` when it would not. The rules and their wording are shared by every SDK: see
 * `test-fixtures/person-operations.json`.
 */
export const personOperationsMistake = (
  operations: VoidhashPersonOperations,
): string | undefined => {
  const given: unknown = operations;
  if (!isJsonObject(given)) return "Pass an object of operations.";
  const { addToList, increment, removeFromList, set, setOnce, unset } = operations;
  const sets = Object.entries({ ...set });
  const setsOnce = Object.entries({ ...setOnce });
  const increments = Object.entries({ ...increment });
  const lists = [...Object.entries({ ...addToList }), ...Object.entries({ ...removeFromList })];
  if (unset !== undefined && !isList(unset)) return "unset takes a list of attribute names.";
  const changedByValue = [...[...increments, ...lists].map(([name]) => name), ...(unset ?? [])];
  const names = [...[...sets, ...setsOnce].map(([name]) => name), ...changedByValue];
  if (!names.length) return "The call changes nothing: name at least one attribute.";
  if (names.length > 100) {
    return `The call names ${names.length} attributes; one call can change 100.`;
  }
  const seen = new Set<string>();
  for (const name of names) {
    if (!name.trim() || name.length > 128) return "Attribute names have 1 to 128 characters.";
    if (name[0] === "$") {
      return `"${name}" cannot be changed here: names starting with $ are reserved.`;
    }
    if (isUnstorable(name)) return "An attribute name holds a character that cannot be stored.";
    if (seen.has(name)) {
      return `"${name}" is named more than once in the call. Name each attribute once, or make two calls.`;
    }
    seen.add(name);
  }
  for (const [name, value] of [...sets, ...setsOnce]) {
    const isText = typeof value === "string";
    if (isText && isUnstorable(value)) {
      return `The value of "${name}" holds a character that cannot be stored.`;
    }
    if (name === "email" || name === "name") {
      if (!isText || value.length > 255) return `"${name}" takes text of up to 255 characters.`;
    } else if (isText) {
      if (value.length > 1024) return `The value of "${name}" is longer than 1024 characters.`;
    } else if (value !== null && typeof value !== "boolean" && !Number.isFinite(value)) {
      return `The value of "${name}" must be text, a finite number, a boolean or null.`;
    }
  }
  for (const [name, amount] of increments) {
    if (!Number.isFinite(amount) || Math.abs(amount) > LARGEST) {
      return `"${name}" cannot be incremented by that amount: use a number within ${LARGEST} of zero.`;
    }
  }
  for (const [name, values] of lists) {
    if (!isList(values) || !values.length || values.length > 200) {
      return `Name 1 to 200 values for the list "${name}".`;
    }
    if (values.some((value) => !value || value.length > 256)) {
      return `Values of the list "${name}" have 1 to 256 characters.`;
    }
    if (values.some(isUnstorable)) {
      return `A value of the list "${name}" holds a character that cannot be stored.`;
    }
  }
  const own = changedByValue.find((name) => name === "email" || name === "name");
  return own && `"${own}" is the person's own ${own}: it can only be set.`;
};

/** Prefix of the storage keys of the writes about a person that are sent in the order made. */
export const PERSON_WRITE_PREFIX = "identity:person-write:";

/** How long after it was made Voidhash still takes an `updatePerson()` call. */
export const PERSON_WRITE_LIFETIME_MS = 60 * 24 * 60 * 60 * 1000;

/** Calls kept while Voidhash cannot be reached. Past it a new one is refused, never an old one. */
export const MAX_PERSON_WRITES = 500;

/**
 * One `updatePerson()` call, or attributes set after one for the same person, waiting to be sent.
 * Each has a storage key of its own, so two tabs never overwrite one another's: a lost increment
 * could not be told from one never made. `id` is made with the call, so Voidhash applies it once
 * however often it is sent.
 */
export interface PersonWrite {
  readonly distinctId: string;
  readonly id: string;
  readonly operations?: VoidhashPersonOperations;
  readonly profile?: {
    readonly email?: string;
    readonly name?: string;
    readonly traits?: PersonTraits;
  };
  readonly queuedAt: number;
}

export const isPersonWrite = (value: unknown): value is PersonWrite =>
  isJsonObject(value) &&
  typeof value.distinctId === "string" &&
  typeof value.id === "string" &&
  typeof value.queuedAt === "number" &&
  (isJsonObject(value.operations) ||
    (isJsonObject(value.profile) &&
      (value.profile.traits === undefined || isPersonTraits(value.profile.traits))));

/**
 * The storage key of a write made after those under `keys`, which sort in the order the writes
 * were made: by the clock, or after the last one when the clock went back.
 */
export const nextPersonWriteKey = (keys: ReadonlyArray<string>, now: number, id: string) => {
  const last = keys.at(-1)?.slice(PERSON_WRITE_PREFIX.length).split(":")[0] ?? "0";
  return `${PERSON_WRITE_PREFIX}${String(Math.max(now, Number(last) + 1)).padStart(15, "0")}:${id}`;
};
