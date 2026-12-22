import React from "react";
import * as Option from "effect/Option";

import type { VoidhashClient } from "../../client";
import { type Topic, topicsAtom } from "../../core/push-topics";
import { identityEpochAtom } from "../../core/reactivity/client-state";
import { UnknownVoidhashError, type VoidhashError } from "../../errors";
import { type VoidhashContext, useProviderStatus } from "../components/provider";
import useAsyncFunction from "./use-async-function";
import { useAtomValue } from "./use-atom-value";

export interface UseTopicsResult {
  /** The topics, or `undefined` until the first read answers and while the client is disabled. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  readonly data: ReadonlyArray<Topic> | undefined;
  /** The error that stopped the last read or change, or `null`. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  readonly error: VoidhashError | null;
  /** `true` while the provider initializes and until this hook's first read has answered. */
  readonly isLoading: boolean;
  readonly refetch: () => Promise<void>;
  /**
   * Subscribes the person to a topic, or unsubscribes them. `data` changes at
   * once; the choice is stored on the device and delivered in the background.
   */
  readonly setTopic: (topicId: string, subscribed: boolean) => void;
}

export function topicsHookFactory(
  client: VoidhashClient,
  vhContext: React.Context<Option.Option<VoidhashContext>>,
) {
  /**
   * What the app's push notifications can be about, for a notification
   * settings screen. Reads again after `identify()` or `reset()` switches the
   * person.
   */
  function useTopics(): UseTopicsResult {
    const status = useProviderStatus(vhContext, "useTopics");
    const registry = client.internal.getAtomRegistry();
    const identityEpoch = useAtomValue(registry, identityEpochAtom);
    // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
    const [changeError, setChangeError] = React.useState<VoidhashError | null>(null);

    const readTopics = React.useCallback(
      () => client.getTopics(),
      // oxlint-disable-next-line react-hooks/exhaustive-deps -- identityEpoch is the refetch trigger, not an input of the call.
      [identityEpoch],
    );
    const { error, isLoading, refetch } = useAsyncFunction(readTopics, status);
    const topics = useAtomValue(registry, topicsAtom);

    const setTopic = React.useCallback((topicId: string, subscribed: boolean) => {
      client.setTopic(topicId, subscribed).then(
        (result) => setChangeError(result.isErr() ? result.error : null),
        (cause: unknown) => setChangeError(new UnknownVoidhashError(cause)),
      );
    }, []);

    return {
      data: Option.getOrUndefined(topics),
      error: error ?? changeError,
      isLoading,
      refetch,
      setTopic,
    };
  }
  return useTopics;
}
