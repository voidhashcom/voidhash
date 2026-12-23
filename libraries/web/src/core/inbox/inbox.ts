import * as Effect from "effect/Effect";
import * as P from "effect/Predicate";
import * as Str from "effect/String";

import { VoidhashInvalidArgumentError } from "../../errors";
import type { InboxMessage, VoidhashInbox } from "../../types";
import type { EventBus } from "../event-bus";
import { InboxService } from "./inbox-service";

/** What the inbox needs of the client it belongs to. */
interface InboxHost {
  readonly eventBus: EventBus;
  /** Whether the client has no publishable key, and so does nothing. */
  readonly isInert: boolean;
  /** Runs once the client is ready. */
  readonly read: Run;
  /** Runs like `read`, after the identity calls made before, so it is the new person's. */
  readonly write: Run;
}

type Run = <A>(effect: Effect.Effect<A, unknown, InboxService>, errorCode: string) => Promise<A>;

const countUnread = (messages: ReadonlyArray<InboxMessage>) =>
  messages.filter(({ isRead }) => !isRead).length;

export const makeInbox = ({ eventBus, isInert, read, write }: InboxHost): VoidhashInbox => {
  const change = (messageId: string, kind: "deleted" | "read", method: string) => {
    if (isInert) return Promise.resolve();
    if (!P.isString(messageId) || !Str.isNonEmpty(messageId.trim())) {
      return Promise.reject(new VoidhashInvalidArgumentError(`${method} needs a message id.`));
    }
    return write(
      Effect.flatMap(InboxService, (service) => service.change(messageId, kind)),
      "FAILED_TO_CHANGE_INBOX",
    );
  };

  const onMessages = (listener: (messages: ReadonlyArray<InboxMessage>) => void) => {
    if (isInert) return () => {};
    let isListening = true;
    const tell = (messages: ReadonlyArray<InboxMessage>) => {
      if (isListening) listener(messages);
    };
    const stop = eventBus.on("inbox-updated", tell);
    // Before `initialize()` this fails, and the client gives the messages once it starts.
    read(
      Effect.flatMap(InboxService, (service) => service.show(tell)),
      "FAILED_TO_GET_INBOX",
    ).catch(() => {});
    return () => {
      isListening = false;
      stop();
    };
  };

  return {
    delete: (messageId) => change(messageId, "deleted", "inbox.delete"),
    getMessages: () =>
      isInert
        ? Promise.resolve([])
        : read(
            Effect.flatMap(InboxService, (service) => service.getMessages()),
            "FAILED_TO_GET_INBOX",
          ),
    markRead: (messageId) => change(messageId, "read", "inbox.markRead"),
    onMessages,
    onUnreadCount: (listener) => {
      let last = -1;
      return onMessages((messages) => {
        const count = countUnread(messages);
        if (count === last) return;
        last = count;
        listener(count);
      });
    },
  };
};
