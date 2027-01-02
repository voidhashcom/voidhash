// Writes src/env.gen.ts, the module the app reads its Voidhash configuration from.
//
// NitroUI's bundler inlines only variables named `NITRO_PUBLIC_…`. This example keeps the names
// every Voidhash example uses, so the package scripts run this before they prepare, start or
// build the app. Bun reads `.env` into the environment of every script it
// runs; only the variables named here are written, so nothing else in the environment can end up
// in the bundle. Run it again (any of the package scripts does) after editing `.env`.
import { readFileSync, writeFileSync } from "node:fs";

const output = new URL("../src/env.gen.ts", import.meta.url);

const value = (name) => process.env[name]?.trim() ?? "";

const env = {
  testPublishableKey: value("VOIDHASH_TEST_PUBLISHABLE_KEY"),
  publishableKey: value("VOIDHASH_PUBLISHABLE_KEY"),
  baseUrl: value("VOIDHASH_BASE_URL"),
  debug: value("VOIDHASH_DEBUG") === "true",
};

const source = `// Written by scripts/env.mjs from the environment and \`.env\`; edit those, not this file.

/** Voidhash configuration for this build. Empty strings are unset values. */
export const env = ${JSON.stringify(env, undefined, 2)} as const;
`;

// An unchanged file stays untouched, so a running dev server does not reload for nothing.
const current = (() => {
  try {
    return readFileSync(output, "utf8");
  } catch {
    return undefined;
  }
})();
if (current !== source) writeFileSync(output, source);
