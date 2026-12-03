import * as Result from "effect/Result";
import { Platform } from "nitro-ui-core";

import type { VoidhashClientOptions } from "../../react-native/src/client";
import { createVoidhashClientOnHost } from "../../react-native/src/client-host";
import * as NativeClientSpec from "./specs/VoidhashNativeClient.nitro";

/**
 * A new native client, one per `VoidhashClient`: it holds a client's state,
 * so it is never shared. NitroUI links this package's native module into
 * every build of an app that depends on it, so the class is looked up and
 * constructed only here, when a client starts: a binary built before the app
 * added the package (a JavaScript update onto an older build) has no such
 * class, and its lookup or construction throws. That yields `None`, so the
 * client fails `init()` with a coded error instead of the app failing to load.
 */
const createVoidhashNativeClient = () =>
  Result.getSuccess(Result.try(() => new NativeClientSpec.VoidhashNativeClient()));

/**
 * Bootstrap the Voidhash SDK for a NitroUI app.
 *
 * - There is no schema argument. The schema lives on the server and is
 *   fetched on `Provider` mount.
 * - Type safety for product / location / perk slugs comes from the generated
 *   `voidhash.gen.d.ts` (run `voidhash-cli types generate`).
 * - No `publishableKey` (`null`, `undefined` or blank), or
 *   `options.enabled: false` returns a fully inert client: the provider and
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
 * - A build without this package's native module (a JavaScript update onto
 *   an app binary built before the package was added) loads normally;
 *   `init()` then fails with `FAILED_TO_INITIALIZE_VOIDHASH_CLIENT`.
 */
export function createVoidhashClient(
  // oxlint-disable-next-line effect/prefer-option-over-null -- public SDK input from non-Effect app code; an environment without a key naturally holds null or undefined.
  publishableKey: string | null | undefined,
  options: VoidhashClientOptions = {},
) {
  return createVoidhashClientOnHost(
    {
      createNativeClient: createVoidhashNativeClient,
      packageName: "@voidhash/nitro-ui",
      platform: Platform.OS,
    },
    publishableKey,
    options,
  );
}
