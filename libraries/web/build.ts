/* oxlint-disable effect/avoid-node-imports, effect/use-path-service, effect/avoid-sync-fs, effect/avoid-process-env, effect/use-command-executor-service, effect/use-filesystem-service, effect/imperative-loops -- Run the optional workspace asset task before packaging a local distribution. */
import { execFileSync } from "node:child_process";
import { existsSync } from "node:fs";
import { dirname, join } from "node:path";
import { copyFile, mkdir } from "node:fs/promises";
import * as Effect from "effect/Effect";
import * as Layer from "effect/Layer";
import * as ManagedRuntime from "effect/ManagedRuntime";
import * as P from "effect/Predicate";
import * as tsup from "tsup";

import { version } from "./package.json";

const assets = ["runtime.mjs", "surface_bg.wasm", "OFL.txt"];

// A filtered pnpm run does not run workspace task dependencies.
function prepareRenderer() {
  for (let dir = process.cwd(); dir !== dirname(dir); dir = dirname(dir)) {
    if (!existsSync(join(dir, "pnpm-workspace.yaml"))) continue;
    execFileSync("pnpm", ["--workspace-root", "--if-present", "run", "build:web-renderer"], {
      cwd: dir,
      stdio: "inherit",
      env: { ...process.env, pnpm_config_verify_deps_before_run: "false" },
    });
    break;
  }
  return assets.every((name) => existsSync("renderer/customer-web/" + name));
}

const describeCause = (cause: unknown) => {
  if (P.isError(cause)) {
    return cause.stack ?? cause.message;
  }

  return String(cause);
};

const sharedOptions = {
  format: ["esm"],
  outExtension: () => ({ dts: ".d.ts", js: ".mjs" }),
  splitting: true,
  external: ["react"],
  esbuildPlugins: [
    {
      name: "flow-runtime",
      setup(builder) {
        builder.onResolve({ filter: /^#flow-runtime$/ }, () => ({
          external: true,
          path: "./customer-web/runtime.mjs",
        }));
      },
    },
  ],
  outDir: "./dist",
  sourcemap: true,
  target: "es2022",
} satisfies tsup.Options;

/**
 * The ES module build splits the client into a chunk both entry points share,
 * so an app that uses the React bindings loads the client once, and keeps the
 * React entry's `"use client"` directive in its directive prologue. There is
 * no CommonJS build: `effect` is published as ES modules only.
 *
 * The script-tag build is one file for pages without a bundler. It carries
 * `effect`, which such a page cannot install, and exposes the SDK as the
 * `Voidhash` global.
 */
const build = Effect.tryPromise({
  try: async () => {
    if (!prepareRenderer()) {
      process.stderr.write("The browser renderer assets are missing from renderer/customer-web.\n");
      process.exitCode = 1;
      return;
    }
    // Keep the version constants in each independent bundle. Splitting
    // them into a shared flow chunk adds a request on analytics-only pages.
    const client = { index: "./src/index.ts", react: "./src/react/index.ts" };
    const presenter = { flows: "./src/core/flows/index.ts" };
    await tsup.build({
      ...sharedOptions,
      clean: true,
      entryPoints: client,
      dts: { entry: { ...client, ...presenter } },
    });
    await tsup.build({ ...sharedOptions, entryPoints: presenter });
    await tsup.build({
      // Names the build, so a page loading `latest` can tell which version it got.
      banner: { js: `/*! @voidhash/web ${version} | MIT */` },
      entry: { voidhash: "./src/global.ts" },
      format: ["iife"],
      globalName: "Voidhash",
      minify: true,
      noExternal: ["effect"],
      outDir: "./dist",
      outExtension: () => ({ js: ".global.js" }),
      platform: "browser",
      sourcemap: true,
      // The map names files and lines without embedding them; with `effect`
      // inside, the sources would make it 3 MB of the installed package.
      esbuildOptions: (options) => {
        options.sourcesContent = false;
      },
      target: "es2022",
    });
    await mkdir("dist/customer-web", { recursive: true });
    await Promise.all(
      assets.map((file) => copyFile("renderer/customer-web/" + file, "dist/customer-web/" + file)),
    );
  },
  catch: describeCause,
});

// Build script should print the failure and exit non-zero.
const runtime = ManagedRuntime.make(Layer.empty);
void runtime.runPromise(
  Effect.matchEffect(build, {
    onFailure: (message) =>
      Effect.logError(`Build failed: ${message}`).pipe(
        Effect.tap(() =>
          Effect.sync(() => {
            process.exitCode = 1;
          }),
        ),
      ),
    onSuccess: () => Effect.void,
  }),
);
