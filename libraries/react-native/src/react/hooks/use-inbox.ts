import * as Option from "effect/Option";
import React from "react";

import type { VoidhashClient } from "../../client";
import { type InboxMessage, countUnread } from "../../core/inbox/inbox";
import { UnknownVoidhashError, type VoidhashError } from "../../errors";
import { type VoidhashContext, useProviderStatus } from "../components/provider";
import useAsyncFunction from "./use-async-function";

export interface UseInboxResult {
  /** The messages, the newest first; `undefined` until there are any to tell and while disabled. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  readonly data: ReadonlyArray<InboxMessage> | undefined;
  /** How many of `data` the person has not read, for a badge. */
  readonly unreadCount: number;
  /** The error that stopped the last read or change, or `null`. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  readonly error: VoidhashError | null;
  /** `true` while the provider initializes and until this hook's first read has answered. */
  readonly isLoading: boolean;
  readonly refetch: () => Promise<void>;
  /** Marks a message read, or every message with `"all"`. `data` changes at once. */
  readonly markRead: (messageId: string) => void;
  /** Deletes a message for good. `data` changes at once. */
  readonly remove: (messageId: string) => void;
}

export function inboxHookFactory(
  client: VoidhashClient,
  vhContext: React.Context<Option.Option<VoidhashContext>>,
) {
  /**
   * The messages in the current person's inbox, for a list you draw or a
   * badge: those kept on the device at once, then with every change.
   */
  function useInbox(): UseInboxResult {
    const status = useProviderStatus(vhContext, "useInbox");
    // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
    const [data, setData] = React.useState<ReadonlyArray<InboxMessage> | undefined>();
    // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
    const [changeError, setChangeError] = React.useState<VoidhashError | null>(null);

    // Before it listens: the listener then has nothing more to ask for.
    const { error, isLoading, refetch } = useAsyncFunction(client.inbox.getMessages, status);
    const isReady = Option.contains(status, "ready");
    React.useEffect(() => (isReady ? client.inbox.onMessages(setData) : undefined), [isReady]);

    const settle = (change: ReturnType<VoidhashClient["inbox"]["markRead"]>) => {
      change.then(
        (result) => setChangeError(result.isErr() ? result.error : null),
        (cause: unknown) => setChangeError(new UnknownVoidhashError(cause)),
      );
    };
    const markRead = React.useCallback((id: string) => settle(client.inbox.markRead(id)), []);
    const remove = React.useCallback((id: string) => settle(client.inbox.delete(id)), []);

    return {
      data,
      unreadCount: countUnread(data ?? []),
      error: error ?? changeError,
      isLoading,
      refetch,
      markRead,
      remove,
    };
  }
  return useInbox;
}
