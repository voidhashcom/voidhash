import { Result } from "better-result";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";

import { InvalidArgumentError, type VoidhashError } from "../../errors";
import type { NativeClientAdapter } from "../native/native-client";

/** A button of an {@link InboxMessage}. */
export interface InboxAction {
  readonly id: string;
  readonly title: string;
  /** Absent when it leads where the message does. */
  readonly url?: string;
}

/** A message in the person's inbox. */
export interface InboxMessage {
  /** The id of the push notification it was saved with, if there was one. */
  readonly id: string;
  /** Empty when the message was written without one. */
  readonly title: string;
  /** Empty when the message was written without one. */
  readonly body: string;
  readonly imageUrl?: string;
  /**
   * What opening it leads to: a web address or one of your app's. It is what the sender wrote, so
   * open only what your app knows.
   */
  readonly url?: string;
  /** Your custom data, as you sent it. */
  readonly data: Readonly<Record<string, unknown>>;
  /** Its buttons, in the order they were written. */
  readonly actions: ReadonlyArray<InboxAction>;
  /** Whether the person read it, on any of their devices. */
  readonly isRead: boolean;
  /** When it came into the inbox, in epoch milliseconds. */
  readonly sentAt: number;
  /** When it leaves the inbox, in epoch milliseconds. */
  readonly expiresAt: number;
}

/**
 * The messages in the current person's inbox, as `client.inbox`: what you saved there with a push
 * notification or an automation, also for people who refused notifications. You draw the list.
 *
 * The SDK asks Voidhash for messages only when you call `getMessages()`, listen or use
 * `useInbox()`. They are kept on the device for the person they are for, and removed when that
 * person signs out. What the person reads or deletes counts at once and is delivered in the
 * background, also after an outage or a restart, so all of their devices agree.
 */
export interface VoidhashInbox {
  /**
   * The person's messages, the newest first, at most 100, asked for now. While Voidhash cannot be
   * reached these are the ones kept on the device, and it fails only when there are none.
   */
  readonly getMessages: () => Promise<Result<ReadonlyArray<InboxMessage>, VoidhashError>>;
  /**
   * Marks a message read on all of the person's devices, or every message in the inbox with
   * `"all"`. The id of a push notification is that of its message, so a tapped one can be marked
   * too.
   */
  readonly markRead: (messageId: string) => Promise<Result<void, VoidhashError>>;
  /** Deletes a message for good, on all of the person's devices. */
  readonly delete: (messageId: string) => Promise<Result<void, VoidhashError>>;
  /**
   * Hears of the messages: those kept on the device at once, then whenever a message arrives, is
   * read, is deleted or expires, and when another person signs in. Returns a function that stops
   * it. While someone listens the SDK asks Voidhash for new messages whenever the app is opened
   * and when a push that was saved to the inbox arrives.
   */
  readonly onMessages: (listener: (messages: ReadonlyArray<InboxMessage>) => void) => () => void;
  /** Hears how many messages the person has not read, like `onMessages()`, for a badge. */
  readonly onUnreadCount: (listener: (count: number) => void) => () => void;
}

/** What `client.inbox` uses of the client it belongs to. */
interface InboxHost {
  readonly enabled: boolean;
  /** The client that replaced this one, if one did. */
  readonly replacement: () => Option.Option<VoidhashInbox>;
  /** Runs once the client started. */
  readonly read: Run;
  /** Runs like `read`, after the identity calls made before, so it is the new person's. */
  readonly write: Run;
  readonly observe: (listener: (messages: ReadonlyArray<InboxMessage>) => void) => () => void;
}

type Run = <T>(
  run: (native: NativeClientAdapter) => Promise<Result<T, VoidhashError>>,
) => Promise<Result<T, VoidhashError>>;

export const countUnread = (messages: ReadonlyArray<InboxMessage>) =>
  messages.filter(({ isRead }) => !isRead).length;

export const makeInbox = (host: InboxHost): VoidhashInbox => {
  const isMessageId = (value: unknown) => P.isString(value) && value.trim() !== "";
  return {
    getMessages: async () => {
      if (!host.enabled) return Result.ok([]);
      const replacement = host.replacement();
      if (Option.isSome(replacement)) return replacement.value.getMessages();
      return host.read((native) => native.getInboxMessages());
    },
    markRead: async (messageId) => {
      if (!host.enabled) return Result.ok(undefined);
      if (!isMessageId(messageId)) {
        return Result.err(new InvalidArgumentError('Expected a message\'s id or "all"'));
      }
      const replacement = host.replacement();
      if (Option.isSome(replacement)) return replacement.value.markRead(messageId);
      return host.write((native) =>
        messageId === "all" ? native.markInboxRead() : native.markInboxMessageRead(messageId),
      );
    },
    delete: async (messageId) => {
      if (!host.enabled) return Result.ok(undefined);
      if (!isMessageId(messageId)) {
        return Result.err(new InvalidArgumentError("Expected a message's id"));
      }
      const replacement = host.replacement();
      if (Option.isSome(replacement)) return replacement.value.delete(messageId);
      return host.write((native) => native.deleteInboxMessage(messageId));
    },
    onMessages: (listener) => host.observe(listener),
    onUnreadCount: (listener) => {
      let last = -1;
      return host.observe((messages) => {
        const count = countUnread(messages);
        if (count === last) return;
        last = count;
        listener(count);
      });
    },
  };
};
