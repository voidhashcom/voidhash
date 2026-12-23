import React from "react";
import * as Option from "effect/Option";

import type { VoidhashClient } from "../../client";
import type { FeatureFlagReadOptions, SdkFeatureFlag } from "../../core/facade-types";
import type { FeatureFlagKey, FeatureFlagValue } from "../../core/schema/registry";
import { analyticsConsentAtom } from "../../core/reactivity/client-state";
import type { VoidhashError } from "../../errors";
import type { VoidhashContext } from "../components/provider";
import { useAtomValue } from "./use-atom-value";
import { featureFlagsHookFactory } from "./use-feature-flags";

export interface UseFeatureFlagResult<K extends FeatureFlagKey> {
  /** The error that stopped the last evaluation, or `null`. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  error: VoidhashError | null;
  /** The evaluated flag, or its `featureFlags.defaults` entry; `null` without either. */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  flag: SdkFeatureFlag | null;
  /** Whether the flag is on, or its `featureFlags.defaults` entry before it is evaluated. */
  isEnabled: boolean;
  /** `true` while the provider initializes and until the flags have answered. */
  isLoading: boolean;
  refetch: () => Promise<void>;
  /**
   * The value of the variant the flag selected, as `getVariantValue` of
   * `useFeatureFlags` answers it.
   */
  // oxlint-disable-next-line effect/prefer-option-over-null -- public hook answer consumed by non-Effect app code.
  value: FeatureFlagValue<K> | null;
}

export function featureFlagHookFactory(
  client: VoidhashClient,
  vhContext: React.Context<Option.Option<VoidhashContext>>,
) {
  const useFeatureFlags = featureFlagsHookFactory(client, vhContext);

  /**
   * One flag for the current person, re-rendering when a newer evaluation
   * lands.
   *
   * When an A/B test decides the flag, the first component to show its value
   * counts the person in the test; rendering or mounting again sends nothing.
   * So use it in the component the flag changes, or pass
   * `recordsExposure: false` and call `client.recordExposure(key)` there.
   */
  function useFeatureFlag<K extends FeatureFlagKey>(
    key: K,
    { recordsExposure = true }: FeatureFlagReadOptions = {},
  ): UseFeatureFlagResult<K> {
    // Every flag, as the client loads at startup, so a component per flag costs no request each.
    const { data, error, getVariantValue, isEnabled, isLoading, refetch } = useFeatureFlags();
    const evaluated = data.flags.find((candidate) => candidate.key === key);
    const consent = useAtomValue(client.internal.getAtomRegistry(), analyticsConsentAtom);

    // Every evaluation brings a new `evaluated`, so a test that starts while it is on screen counts
    // too, as does consent given meanwhile. The native client reports each exposure once.
    React.useEffect(() => {
      if (recordsExposure && evaluated !== undefined) client.recordExposure(key);
    }, [consent, evaluated, key, recordsExposure]);

    return {
      error,
      flag: evaluated ?? Option.getOrNull(client.internal.defaultFlag(key)),
      isEnabled: isEnabled(key),
      isLoading,
      refetch,
      value: getVariantValue(key),
    };
  }
  return useFeatureFlag;
}
