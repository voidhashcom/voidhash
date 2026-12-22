import * as P from "effect/Predicate";
import React from "react";

import { VoidhashError } from "../../errors";
import type { Topic } from "../../types";
import { useVoidhash } from "./use-voidhash";

const toError = (cause: unknown, fallbackMessage: string) =>
  P.isError(cause) ? cause : new VoidhashError(fallbackMessage, { cause });

/**
 * What your app's push notifications can be about, as the current person has
 * it, for a settings page. `setTopic` changes `data` at once and stores the
 * choice in the browser, which delivers it in the background.
 */
export const useTopics = () => {
  const { client, initError, isInitialized, status } = useVoidhash();
  const distinctId = client.peekDistinctId();
  // oxlint-disable-next-line effect/prefer-option-over-null -- the hook returns plain values, as the React Native SDK's hooks do.
  const [data, setData] = React.useState<ReadonlyArray<Topic> | undefined>();
  // oxlint-disable-next-line effect/prefer-option-over-null -- the hook returns plain values, as the React Native SDK's hooks do.
  const [error, setError] = React.useState<Error | null>(null);
  const [isLoading, setIsLoading] = React.useState(true);
  // The latest read; the answer to an earlier one is dropped.
  const latestRead = React.useRef(0);

  const refetch = React.useCallback(async () => {
    latestRead.current += 1;
    const read = latestRead.current;
    setIsLoading(true);
    setError(null);
    await client.getTopics().then(
      (topics) => {
        if (read === latestRead.current) setData(topics);
      },
      (cause: unknown) => {
        if (read === latestRead.current) setError(toError(cause, "Failed to load topics."));
      },
    );
    if (read === latestRead.current) setIsLoading(false);
  }, [client]);

  React.useEffect(() => {
    if (status === "failed") {
      setIsLoading(false);
      setError(initError ?? null);
      return;
    }
    if (!isInitialized) return;
    // Another person's topics are not this one's.
    setData(undefined);
    void refetch();
    return () => {
      latestRead.current += 1;
    };
  }, [distinctId, initError, isInitialized, refetch, status]);

  React.useEffect(
    () =>
      client.on("push-topics-updated", (event) => {
        if (event.distinctId === distinctId) setData(event.topics);
      }),
    [client, distinctId],
  );

  const setTopic = React.useCallback(
    (topicId: string, subscribed: boolean) => {
      client.setTopic(topicId, subscribed).catch((cause: unknown) => {
        setError(toError(cause, "Failed to change the topic."));
      });
    },
    [client],
  );

  return { data, error, isLoading, refetch, setTopic };
};
