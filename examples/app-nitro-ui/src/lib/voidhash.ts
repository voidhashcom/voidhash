import { createVoidhashClient } from "@voidhash/nitro-ui";

import { env } from "../env.gen";
import { flowRevisions } from "../../voidhash.flows.gen";

// Debug builds run in development mode, which needs the test key; release builds use the
// production key. NitroUI's bundler sets `__DEV__` and drops the branch a build does not take.
const publishableKey = __DEV__ ? env.testPublishableKey : env.publishableKey;

/**
 * Whether `.env` named a publishable key for this kind of build. The app shows a
 * setup screen instead of the tabs when it didn't.
 */
export const hasPublishableKey = publishableKey.length > 0;

/**
 * The Voidhash client for Nimbus. One per app, created at module scope so the
 * provider, the hooks and any imperative call site share the same instance.
 */
export const voidhash = createVoidhashClient(publishableKey, {
  ...(env.baseUrl.length > 0 ? { baseUrl: env.baseUrl } : {}),
  debug: env.debug,
  // Development mode swaps the real store for a fake one, so a purchase
  // completes on a simulator with no App Store Connect or Play Console setup.
  // The SDK ignores it unless `__DEV__` is true, so release builds are unaffected.
  dev: true,
  // The interface revision of each location this build was made against, so
  // the server only sends flows that fit the inputs and handlers below.
  flowRevisions,
  // Flows may open links (the default) and store answers on the person.
  flowCapabilities: ["links", "attributes"],
  // Without a key there is nothing to talk to. A disabled client mounts every
  // hook and no-ops every call, which keeps hook order identical to a
  // configured build instead of crashing on the first request.
  enabled: hasPublishableKey,
});
