import * as P from "effect/Predicate";
import React from "react";

import { VoidhashError } from "../../errors";
import type { InboxMessage } from "../../types";
import { useVoidhash } from "./use-voidhash";

const toError = (cause: unknown, fallbackMessage: string) =>
  P.isError(cause) ? cause : new VoidhashError(fallbackMessage, { cause });

/**
 * The messages in the current person's inbox, for a list you draw: those kept
 * in the browser at once, then with every change. `markRead` and `remove`
 * change `data` at once and are delivered in the background.
 */
export const useInbox = () => {
  const { client, initError, isInitialized, status } = useVoidhash();
  // oxlint-disable-next-line effect/prefer-option-over-null -- the hook returns plain values, as the React Native SDK's hooks do.
  const [data, setData] = React.useState<ReadonlyArray<InboxMessage> | undefined>();
  // oxlint-disable-next-line effect/prefer-option-over-null -- the hook returns plain values, as the React Native SDK's hooks do.
  const [error, setError] = React.useState<Error | null>(null);
  const [isLoading, setIsLoading] = React.useState(true);

  const refetch = React.useCallback(async () => {
    setIsLoading(true);
    setError(null);
    // The listener below gets the messages.
    await client.inbox.getMessages().catch((cause: unknown) => {
      setError(toError(cause, "Failed to load the inbox."));
    });
    setIsLoading(false);
  }, [client]);

  React.useEffect(() => {
    if (status === "failed") {
      setIsLoading(false);
      setError(initError ?? null);
      return;
    }
    if (!isInitialized) return;
    void refetch();
    return client.inbox.onMessages(setData);
  }, [client, initError, isInitialized, refetch, status]);

  const markRead = React.useCallback(
    (messageId: string) => {
      client.inbox.markRead(messageId).catch((cause: unknown) => {
        setError(toError(cause, "Failed to mark the message read."));
      });
    },
    [client],
  );

  const remove = React.useCallback(
    (messageId: string) => {
      client.inbox.delete(messageId).catch((cause: unknown) => {
        setError(toError(cause, "Failed to delete the message."));
      });
    },
    [client],
  );

  const unreadCount = data?.filter(({ isRead }) => !isRead).length ?? 0;
  return { data, error, isLoading, markRead, refetch, remove, unreadCount };
};
