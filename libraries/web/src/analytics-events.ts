/**
 * What `capture()` and `startTimer()` accept: the app's events as types, the time an event
 * happened, and timers.
 */
import * as P from "effect/Predicate";
import * as Result from "effect/Result";

import { SESSION_INACTIVITY_TIMEOUT_MS } from "./core/analytics/analytics-service";
import type { VoidhashDiagnostic, VoidhashRegister } from "./types";

/**
 * Events you type by hand, such as one your app has not sent yet: augment this interface with
 * each event's name and properties. They add to the events `voidhash types generate` writes, and
 * win over the generated type of the same event.
 *
 * ```ts
 * declare module "@voidhash/web" {
 *   interface VoidhashEvents {
 *     "Order Completed": { plan: string; total?: number };
 *   }
 * }
 * ```
 */
// intentional - apps augment this
export interface VoidhashEvents {}

type GeneratedEvents = VoidhashRegister extends { events: infer Events } ? Events : unknown;
type TypedEvents = Omit<GeneratedEvents, keyof VoidhashEvents> & VoidhashEvents;
type IsStrict = VoidhashRegister extends { strictEvents: true } ? true : false;

/**
 * An event's name. Editors suggest the events the generated declaration file and
 * {@link VoidhashEvents} list, and any other name is accepted, since the file cannot list an event
 * Voidhash has not received yet. With strict events only the listed names are, and the `$` names
 * Voidhash defines.
 */
export type AnalyticsEventName =
  | (keyof TypedEvents & string)
  | (IsStrict extends true ? `$${string}` : string & Record<never, never>);

/**
 * The properties of event `Name`. Those of a listed event have its types; it takes other
 * properties too, unless events are strict. An event that is not listed takes any.
 */
export type AnalyticsEventProperties<Name extends string> = Name extends keyof TypedEvents
  ? IsStrict extends true
    ? TypedEvents[Name]
    : TypedEvents[Name] & Record<string, unknown>
  : Record<string, unknown>;

/** Measures how long something takes; see `startTimer()`. */
export interface AnalyticsEventTimer<Name extends string = string> {
  /**
   * Records the event with the time since the timer started, in whole milliseconds, as
   * `$duration`. Only the first call records: the timer is finished after it.
   */
  capture(properties?: AnalyticsEventProperties<Name>): void;
  /** Finishes the timer without recording anything. */
  cancel(): void;
}

/** A timer that hands its event to `record`, on the browser's monotonic clock. */
export const createEventTimer = (
  record: (properties: Record<string, unknown>) => void,
): AnalyticsEventTimer => {
  const startedAt = performance.now();
  let isFinished = false;
  return {
    cancel: () => {
      isFinished = true;
    },
    capture: (properties) => {
      if (isFinished) return;
      isFinished = true;
      record({
        ...properties,
        $duration: Math.max(0, Math.round(performance.now() - startedAt)),
      });
    },
  };
};

/** How long ago Voidhash still stores an event at its own time. */
const MAX_EVENT_AGE_MS = 24 * 60 * 60 * 1000;

/**
 * When an event happened, from the `timestamp` the app gave. A time that cannot be read, and one
 * in the future, become now. `isLate` tells an event too old to belong to the session of now.
 */
export const resolveEventTime = (
  // oxlint-disable-next-line effect/prefer-option-over-null -- the app's optional argument, as it passed it.
  given: Date | string | undefined,
  now: number,
): { readonly at: string; readonly isLate: boolean; readonly problem?: VoidhashDiagnostic } => {
  const problem = (message: string): VoidhashDiagnostic => ({
    code: "EVENT_TIMESTAMP_ADJUSTED",
    kind: "eviction",
    message,
    operation: "analytics.capture",
    retryable: false,
  });
  // oxlint-disable-next-line effect/use-clock-service -- formats the time the caller read.
  const iso = (time: number) => new Date(time).toISOString();
  if (P.isUndefined(given)) return { at: iso(now), isLate: false };
  // oxlint-disable-next-line effect/use-clock-service -- parses the time the app gave.
  const time = new Date(given).getTime();
  // A date outside the years ISO 8601 writes in four digits is unreadable to the server too.
  if (Number.isNaN(time) || Result.isFailure(Result.try(() => iso(time))))
    return {
      at: iso(now),
      isLate: false,
      problem: problem("An event's timestamp is not a time, so now was used."),
    };
  if (time > now)
    return {
      at: iso(now),
      isLate: false,
      // A clock read a moment apart is no mistake worth a report.
      ...(time - now > 1000 && {
        problem: problem("An event's timestamp is in the future, so now was used."),
      }),
    };
  return {
    at: iso(Math.max(0, time)),
    isLate: now - time > SESSION_INACTIVITY_TIMEOUT_MS,
    ...(now - time > MAX_EVENT_AGE_MS && {
      problem: problem(
        "An event is more than 24 hours old; Voidhash stores it 24 hours before it arrives.",
      ),
    }),
  };
};
