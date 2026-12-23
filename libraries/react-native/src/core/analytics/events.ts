/**
 * What `capture()` and `startTimer()` accept and what `beforeSend` sees: the app's events as
 * types, the time an event happened, timers, and the options that filter events.
 */
import * as Option from "effect/Option";
import * as P from "effect/Predicate";

import type { VoidhashRegister } from "../schema/registry";

/**
 * Events you type by hand, such as one your app has not sent yet: augment this interface with
 * each event's name and properties. They add to the events `voidhash types generate` writes, and
 * win over the generated type of the same event.
 *
 * ```ts
 * declare module "@voidhash/react-native" {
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

export interface CaptureOptions {
  /**
   * When the event happened, for one your app recorded earlier: a `Date` or an ISO 8601 string.
   * Without it, now. The time is by the device's clock, which Voidhash corrects when it is wrong.
   * A time in the future becomes now, and Voidhash stores an event at most 24 hours before it
   * arrives; both are reported as `EVENT_TIMESTAMP_ADJUSTED`. An event more than 30 minutes old
   * belongs to no session.
   *
   * The event is recorded for the end user of now, with the groups and event properties of now.
   */
  readonly timestamp?: Date | string;
}

export interface EventPropertiesOptions {
  /**
   * Keeps the value of a property that is already set and only adds the others. A value holds
   * until it is unset or cleared, also after a restart; `reset()`, `signOut()` and a withdrawal of
   * analytics consent clear it.
   */
  readonly once?: boolean;
}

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

/** An analytics event your app records, given to `beforeSend`. */
export interface VoidhashAnalyticsEvent {
  /** The event's name, such as `$screen`, `$push_opened`, or one you capture. */
  readonly event: string;
  /** The event's own copy of its properties, so it can be changed in place. */
  properties: Record<string, unknown>;
  /** When the event happened, in ISO-8601. */
  readonly timestamp: string;
}

/**
 * Sees every analytics event your app records before the SDK stores it, and returns it, with its
 * `properties` changed or not, or `null` to drop it. The other fields are read only.
 */
// oxlint-disable-next-line effect/prefer-option-over-null -- `null` drops the event, as in the web SDK; callers need no Effect.
export type VoidhashBeforeSend = (event: VoidhashAnalyticsEvent) => VoidhashAnalyticsEvent | null;

/** Which of the events the native SDK records itself are kept, and with which properties. */
export interface NativeEventsOptions {
  /** The event names to keep. Without it, all. */
  readonly allow?: ReadonlyArray<string>;
  /** The event names to leave out, also when `allow` has them. */
  readonly block?: ReadonlyArray<string>;
  /**
   * The property names to keep. Without it, all. The `$` properties every event carries, such as
   * `$app_version`, always stay.
   */
  readonly allowProperties?: ReadonlyArray<string>;
  /** The property names to leave out, whichever they are. */
  readonly blockProperties?: ReadonlyArray<string>;
}

/** Milliseconds on a clock that a changed device time does not move, where the runtime has one. */
const monotonicNow = (): number =>
  // oxlint-disable-next-line effect/use-clock-service -- measures between two synchronous calls of the app, outside any Effect.
  P.isFunction(globalThis.performance?.now) ? globalThis.performance.now() : Date.now();

/** A timer that hands its event to `record`. */
export const createEventTimer = (
  record: (properties: Record<string, unknown>) => void,
): AnalyticsEventTimer => {
  const startedAt = monotonicNow();
  let isFinished = false;
  return {
    cancel: () => {
      isFinished = true;
    },
    capture: (properties) => {
      if (isFinished) return;
      isFinished = true;
      record({ ...properties, $duration: Math.max(0, Math.round(monotonicNow() - startedAt)) });
    },
  };
};

/** How long ago Voidhash still stores an event at its own time. */
const MAX_EVENT_AGE_MS = 24 * 60 * 60 * 1000;

/**
 * When an event happened, in milliseconds, from the `timestamp` the app gave, with what is wrong
 * with it. A time that cannot be read, and one in the future, become now.
 */
export const resolveEventTime = (
  given: Date | string,
  now: number,
): { readonly at: number; readonly problem: Option.Option<string> } => {
  // oxlint-disable-next-line effect/use-clock-service -- parses the time the app gave.
  const time = new Date(given).getTime();
  if (Number.isNaN(time))
    return { at: now, problem: Option.some("is not a time, so now was used") };
  return {
    at: Math.min(Math.max(0, time), now),
    problem:
      // A clock read a moment apart is no mistake worth a report.
      time - now > 1000
        ? Option.some("is in the future, so now was used")
        : now - time > MAX_EVENT_AGE_MS
          ? Option.some(
              "is more than 24 hours old; Voidhash stores the event 24 hours before it arrives",
            )
          : Option.none(),
  };
};
