import React from "react";

import type { AnalyticsEventName, AnalyticsEventProperties } from "../../analytics-events";
import type {
  AnalyticsConsent,
  VoidhashCaptureErrorOptions,
  VoidhashConsent,
  VoidhashTrackOptions,
} from "../../types";
import { useVoidhash } from "./use-voidhash";

/**
 * Analytics helpers bound to the client. `consent` and `enabled` follow
 * `setConsent`, including changes made in another tab.
 * `pauseAnalytics` and `resumeAnalytics` stop and restart recording without
 * changing consent.
 */
export const useAnalytics = () => {
  const { client } = useVoidhash();

  const subscribe = React.useCallback(
    (onChange: () => void) => client.on("analytics-consent-changed", onChange),
    [client],
  );
  // The server and hydration render the configured consent, which both sides
  // know, rather than a choice only the browser has stored; the stored choice
  // takes over right after hydration.
  const consent = React.useSyncExternalStore(
    subscribe,
    () => client.getAnalyticsConsent(),
    () => client.getConfiguredAnalyticsConsent(),
  );

  return React.useMemo(
    () => ({
      consent,
      enabled: consent === "granted",
      flushAnalytics: () => client.flushAnalytics(),
      pauseAnalytics: () => client.pauseAnalytics(),
      resumeAnalytics: () => client.resumeAnalytics(),
      page: (
        pageName?: string,
        properties?: Record<string, unknown>,
        options?: VoidhashTrackOptions,
      ) => client.page(pageName, properties, options),
      /** Records every answer it names; see `setConsent()` on the client. */
      setConsent: (choices: Partial<VoidhashConsent>) => client.setConsent(choices),
      setAdAttributionConsent: (next: AnalyticsConsent) => client.setAdAttributionConsent(next),
      setAdPersonalization: (granted: boolean) => client.setAdPersonalization(granted),
      setAdDataSharing: (granted: boolean) => client.setAdDataSharing(granted),
      setAnalyticsConsent: (next: AnalyticsConsent) => client.setAnalyticsConsent(next),
      /** Records a product event; returns at once and never throws. See `capture()` on the client. */
      capture: <Name extends AnalyticsEventName>(
        eventName: Name,
        properties?: AnalyticsEventProperties<Name>,
        options?: VoidhashTrackOptions,
      ) => client.capture(eventName, properties, options),
      /** Starts measuring how long something takes. See `startTimer()` on the client. */
      startTimer: <Name extends AnalyticsEventName>(eventName: Name) =>
        client.startTimer(eventName),
      /** Reports an error your code handled. See `captureError()` on the client. */
      captureError: (error: unknown, options?: VoidhashCaptureErrorOptions) =>
        client.captureError(error, options),
      /** @deprecated Use `capture()`, which returns at once and never throws. */
      track: <Name extends AnalyticsEventName>(
        eventName: Name,
        properties?: AnalyticsEventProperties<Name>,
        options?: VoidhashTrackOptions,
      ) => client.track(eventName, properties, options),
    }),
    [client, consent],
  );
};
