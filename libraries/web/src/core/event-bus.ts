import * as Arr from "effect/Array";
import * as Context from "effect/Context";
import * as P from "effect/Predicate";
import * as Result from "effect/Result";

import type { InboxMessage, VoidhashEventMap } from "../types";

/**
 * The public events and the SDK's own: `analytics-flush-needed` tells the
 * client that the flush interval elapsed, `identity-token-arrived` that
 * work which waited for an identity token can be sent, and `inbox-updated` tells
 * the inbox's listeners what is in it.
 */
type SdkEventMap = VoidhashEventMap & {
  readonly "analytics-flush-needed": undefined;
  readonly "identity-token-arrived": undefined;
  readonly "inbox-updated": ReadonlyArray<InboxMessage>;
};
type SdkEventName = keyof SdkEventMap;

/**
 * Reports an error a host listener threw, without throwing into the SDK: with
 * `reportError` where the platform has it, else from a separate task.
 */
const reportListenerError = (error: unknown) => {
  if (P.isFunction(globalThis.reportError)) {
    globalThis.reportError(error);
  } else {
    setTimeout(() => {
      throw error;
    });
  }
};

export class EventBus {
  private listeners: {
    [TEvent in SdkEventName]: Array<(payload: SdkEventMap[TEvent]) => void>;
  } = {
    "analytics-consent-changed": [],
    "analytics-flush-needed": [],
    "analytics-flushed": [],
    "analytics-partial-rejection": [],
    diagnostic: [],
    error: [],
    "feature-flags-updated": [],
    "identity-changed": [],
    "identity-token-arrived": [],
    "inbox-updated": [],
    initialized: [],
    "push-topics-updated": [],
  };

  /**
   * Calls every listener with `payload`. A listener that throws cannot stop
   * the others or the SDK work that emitted the event: its error is reported
   * the way the browser reports one from a DOM event listener. The listeners
   * are copied first, so one that unsubscribes itself does not skip the next.
   */
  emit<TEvent extends SdkEventName>(event: TEvent, payload: SdkEventMap[TEvent]) {
    this.listeners[event].slice().forEach((listener) => {
      const outcome = Result.try({ catch: (error) => error, try: () => listener(payload) });
      if (Result.isFailure(outcome)) reportListenerError(outcome.failure);
    });
  }

  hasListeners(event: SdkEventName) {
    return Arr.isReadonlyArrayNonEmpty<unknown>(this.listeners[event]);
  }

  off<TEvent extends SdkEventName>(
    event: TEvent,
    listener: (payload: SdkEventMap[TEvent]) => void,
  ) {
    const index = this.listeners[event].indexOf(listener);
    if (index >= 0) {
      this.listeners[event].splice(index, 1);
    }
  }

  on<TEvent extends SdkEventName>(event: TEvent, listener: (payload: SdkEventMap[TEvent]) => void) {
    this.listeners[event].push(listener);

    return () => this.off(event, listener);
  }
}

export class EventBusProvider extends Context.Service<EventBusProvider, EventBus>()(
  "web-voidhash/EventBusProvider",
) {}
