/*
 * Builds the package: the JavaScript and its declarations into `build/`, and
 * the native sources it shares with the React Native SDK into the folders
 * `shared-native-sources.json` names.
 *
 * The facade is the React Native SDK's source, imported by relative path and
 * bundled here, so the published package is self-contained and never loads
 * `react-native`. What an app provides stays external: React, Effect, Nitro,
 * NitroUI, its navigation library and React Navigation's core under it, and
 * the hybrid class nitrogen generates in the installed package.
 *
 * Each entry point is its own file, and what they share (the provider's
 * React context above all) is split into a chunk both import, so the
 * `navigation` entry finds the provider the app mounted from the main one.
 *
 * `--declarations-only` writes just the declarations, for the type tests.
 */
import { existsSync, mkdirSync, readdirSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { dirname, join, relative } from "node:path";
import { fileURLToPath } from "node:url";
import * as tsup from "tsup";

const PACKAGE_DIRECTORY = fileURLToPath(new URL("..", import.meta.url));

/** One platform's entry in `shared-native-sources.json`; paths are relative to the package. */
interface SharedNativeSources {
  readonly from: string;
  readonly to: string;
  readonly files: ReadonlyArray<string>;
}

/** What starts every copy, followed by the original's path; it also marks a copy as ours to remove. */
const COPY_MARKER = "// Copied from ";

/**
 * Copies each listed native source into its platform's folder, under a header
 * naming the original, and removes copies the manifest no longer lists. Only
 * files that carry the header are removed: a folder may also hold the
 * package's own sources. A listed file that does not exist fails the build.
 */
export const copySharedNativeSources = (packageDirectory: string): ReadonlyArray<string> => {
  const manifest: Readonly<Record<string, SharedNativeSources>> = JSON.parse(
    readFileSync(join(packageDirectory, "shared-native-sources.json"), "utf8"),
  );
  const missing = Object.values(manifest).flatMap(({ from, files }) =>
    files
      .map((file) => join(from, file))
      .filter((file) => !existsSync(join(packageDirectory, file))),
  );
  if (missing.length > 0) {
    throw new Error(
      `shared-native-sources.json lists native sources that do not exist:\n${missing.join("\n")}`,
    );
  }
  return Object.values(manifest).flatMap(({ from, to, files }) => {
    const destinationRoot = join(packageDirectory, to);
    mkdirSync(destinationRoot, { recursive: true });
    const listed = new Set(files.map((file) => join(destinationRoot, file)));
    const existingFiles = readdirSync(destinationRoot, { recursive: true, withFileTypes: true })
      .filter((entry) => entry.isFile())
      .map((entry) => join(entry.parentPath, entry.name));
    for (const existing of existingFiles) {
      if (!listed.has(existing) && readFileSync(existing, "utf8").startsWith(COPY_MARKER)) {
        rmSync(existing);
      }
    }
    return files.map((file) => {
      const source = join(packageDirectory, from, file);
      const destination = join(destinationRoot, file);
      const original = readFileSync(source, "utf8");
      const origin = relative(packageDirectory, source);
      mkdirSync(dirname(destination), { recursive: true });
      writeFileSync(
        destination,
        `${COPY_MARKER}${origin} by \`pnpm build\`. Edit the original, not this copy.\n${original}`,
      );
      return destination;
    });
  });
};

/**
 * Bundles the JavaScript and its declarations into `outDir`. The declarations
 * leave out what the facade marks `@internal`: besides the client's internal
 * constructor setup, that is what would reach the React Native hybrid object's
 * type and, through it, `react-native-nitro-modules`, which NitroUI apps lack.
 */
export const buildJavaScript = (options: {
  readonly outDir: string;
  readonly declarationsOnly: boolean;
}) =>
  tsup.build({
    clean: !options.declarationsOnly,
    dts: { compilerOptions: { stripInternal: true }, only: options.declarationsOnly },
    entry: {
      index: join(PACKAGE_DIRECTORY, "src/index.ts"),
      navigation: join(PACKAGE_DIRECTORY, "src/navigation.ts"),
    },
    external: [
      "@react-navigation/core",
      "better-result",
      "effect",
      "nitro-core",
      "nitro-ui-core",
      "nitro-ui-navigation",
      "react",
      /^#nitro\//,
    ],
    format: ["esm"],
    outDir: options.outDir,
    platform: "neutral",
    silent: true,
    sourcemap: !options.declarationsOnly,
    splitting: true,
    target: "es2022",
    tsconfig: join(PACKAGE_DIRECTORY, "tsconfig.json"),
  });

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const declarationsOnly = process.argv.includes("--declarations-only");
  await buildJavaScript({ declarationsOnly, outDir: join(PACKAGE_DIRECTORY, "build") });
  if (!declarationsOnly) copySharedNativeSources(PACKAGE_DIRECTORY);
}
