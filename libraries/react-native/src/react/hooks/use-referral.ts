import React from "react";
import type * as Option from "effect/Option";

import type { VoidhashClient } from "../../client";
import type { Referral } from "../../core/entities/referrals";
import { identityEpochAtom } from "../../core/reactivity/client-state";
import type { VoidhashError } from "../../errors";
import { type VoidhashContext, useProviderStatus } from "../components/provider";
import useAsyncFunction from "./use-async-function";
import { useAtomValue } from "./use-atom-value";

export interface UseReferralResult {
  /** What the person shares, or `undefined` until the first read answers and while the client is disabled. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  readonly data: Referral | undefined;
  /** The error that stopped the last read, or `null`. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  readonly error: VoidhashError | null;
  /** `true` while the provider initializes and until this hook's first read has answered. */
  readonly isLoading: boolean;
  /** Reads again, for example to show friends who joined since; `data` stays until it answers. */
  readonly refetch: () => Promise<void>;
}

export function referralHookFactory(
  client: VoidhashClient,
  vhContext: React.Context<Option.Option<VoidhashContext>>,
) {
  /**
   * What the current person shares to invite friends with the referral program `program`, its key
   * in Studio, and their own rewards. Reads again after `identify()` or `reset()` switches the
   * person, and never shows one person's link to the next.
   */
  function useReferral(program: string): UseReferralResult {
    const status = useProviderStatus(vhContext, "useReferral");
    const identityEpoch = useAtomValue(client.internal.getAtomRegistry(), identityEpochAtom);
    const asked = `${identityEpoch}/${program}`;

    const readReferral = React.useCallback(
      async () => (await client.getReferral(program)).map((referral) => ({ asked, referral })),
      [asked, program],
    );
    const { data, ...state } = useAsyncFunction(readReferral, status);

    return { ...state, data: data?.asked === asked ? data.referral : undefined };
  }
  return useReferral;
}
