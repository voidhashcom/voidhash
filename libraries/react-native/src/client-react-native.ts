import { Linking, Platform } from "react-native";

import type { VoidhashClientOptions } from "./client";
import { createVoidhashClientOnHost } from "./client-host";
import { createVoidhashNativeClient } from "./nitro";

/**
 * Bootstrap the Voidhash React Native SDK for a project.
 *
 * After the server-first redesign:
 * - There is no schema argument. The schema lives on the server and is
 *   fetched on `Provider` mount.
 * - Type safety for product / location / perk slugs comes from the generated
 *   `voidhash.gen.d.ts` (run `voidhash-cli types generate`).
 * - No `publishableKey` (`null`, `undefined` or blank), a platform other
 *   than iOS and Android, or `options.enabled: false` returns a fully inert
 *   client: the provider and
 *   every hook still mount (so hook order never changes), but nothing
 *   initializes.
 * - An `analyticsConsent` other than `"granted"`, `"denied"` or `"pending"`
 *   throws an `INVALID_ARGUMENT` error in development builds; release builds
 *   use `"granted"` and report `INVALID_CONFIGURATION`.
 * - A `featureFlags.maxWaitMs` that is not zero or a positive integer, or a
 *   `featureFlags.defaults` entry that is not a boolean, throws an
 *   `INVALID_ARGUMENT` error in development builds; release builds ignore it
 *   and report `INVALID_CONFIGURATION`.
 * - A blank `distinctId`, `baseUrl` or `ingestUrl` counts as absent, and
 *   whitespace around a `baseUrl` or `ingestUrl` is removed. A
 *   `baseUrl` or `ingestUrl` that is not an absolute `http(s)` URL throws an
 *   `INVALID_ARGUMENT` error in development builds; release builds use the
 *   default origin and report `INVALID_CONFIGURATION` through `onDiagnostic`.
 */
export function createVoidhashClient(
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK input from non-Effect app code; an environment without a key naturally holds null or undefined.
  publishableKey: string | null | undefined,
  options: VoidhashClientOptions = {},
) {
  return createVoidhashClientOnHost(
    {
      createNativeClient: createVoidhashNativeClient,
      listenForLinks: (open, failed) => {
        const subscription = Linking.addEventListener("url", ({ url }) => open(false, url));
        // The current intent can change after a warm link. Claim even an empty launch on reload.
        void Promise.resolve()
          .then(() => Linking.getInitialURL())
          .then((url) => open(true, url ?? undefined), failed);
        return () => subscription.remove();
      },
      packageName: "@voidhash/react-native",
      platform: Platform.OS,
    },
    publishableKey,
    options,
  );
}
