/* oxlint-disable effect/imperative-loops, effect/prefer-option-over-null -- Reject unsupported requirements before opening a surface; the shaper exists once the surface is prepared. */
import type { Bindings, WebSurface } from "#flow-runtime";
import type { FlowConfiguration } from "./index";
import { engine } from "./network";
import { prepareStorage } from "./storage";
import type { Typography } from "./text";
import { check } from "./wire";

/** The only package format and flags this renderer runs. Older formats are retired. */
export const maxPackageAbi = 19;
export const packageFlags = 1;
export const viewCapabilities = new Map([
  ["drawList", 3],
  ["keyedPaging", 1],
  ["haptics", 1],
]);

export interface RendererOptions {
  bindings: Bindings;
  config: FlowConfiguration;
  fonts: Typography;
  bytes: Uint8Array<ArrayBuffer>;
  signal: AbortSignal;
  /** The attempt journal's scope of the verified delivery. Host-supplied
   * bytes have none. */
  journal?: string;
}

export interface Renderer {
  surface: WebSurface;
  features: string[];
  interactive?: boolean;
  prepare?(): Promise<void>;
  load(direction: CanvasDirection): boolean;
  fontsReady?(): void;
  flush?(): void;
}

/** The package header names its format and flags. Anything else is refused before decoding. */
export function supportedPackage(bytes: Uint8Array) {
  if (bytes.length < 8 || String.fromCharCode(...bytes.subarray(0, 4)) !== "VHFP") return false;
  const view = new DataView(bytes.buffer, bytes.byteOffset, 8);
  return view.getUint16(4, true) === maxPackageAbi && view.getUint16(6, true) === packageFlags;
}

export function requireFeatures(
  { bindings, config }: RendererOptions,
  capabilities = viewCapabilities,
) {
  for (const [name, version] of Object.entries(config.requires ?? {})) {
    const supported = capabilities.get(name) ?? bindings.capability(name);
    check(Number.isInteger(version) && version > 0 && supported >= version);
  }
}

/** Measures flow text with the faces the page paints with, by weight.
 * Layout asks for the same runs repeatedly, so recent results are kept
 * until the fonts change. */
export function textShaper(fonts: Typography) {
  const measured = new Map<string, number[]>();
  const context = document.createElement("canvas").getContext("2d");
  check(context);
  const shape = (text: string, size: number, weight = 400) => {
    const font = weight + " " + size + "px " + fonts.family();
    const key = fonts.direction + "\n" + font + "\n" + text;
    const cached = measured.get(key);
    if (cached) return cached;
    context.direction = fonts.direction;
    context.font = font;
    const line = context.measureText(text);
    const metrics = [
      line.width,
      line.fontBoundingBoxAscent ?? line.actualBoundingBoxAscent,
      line.fontBoundingBoxDescent ?? line.actualBoundingBoxDescent,
    ];
    if (measured.size >= 64) measured.clear();
    measured.set(key, metrics);
    return metrics;
  };
  return { shape, reset: () => measured.clear() };
}

/** A closed flow runs only from a verified signed delivery. Host-supplied
 * bytes carry no authorization, so they are refused rather than downgraded.
 * Before the package loads, the surface gets the page's text shaper, this
 * delivery's attempt journal if the flow records an attempt, and the
 * endpoints the page provides, in that order. A journal that cannot be
 * opened declines the presentation; every other flow needs none. */
export function renderer(options: RendererOptions): Renderer {
  const { bindings, fonts, bytes, signal, journal } = options;
  check(journal !== undefined && supportedPackage(bytes));
  // The server signed this delivery for the guest interface the request
  // named; a renderer that reports another one never shows it.
  check(String(bindings.capability("guestAbi")) === engine["x-ui-guest-abi"]);
  requireFeatures(options);
  const surface = new bindings.WebSurface(fonts.measure, fonts.register);
  let text: ReturnType<typeof textShaper> | undefined;
  return {
    surface,
    interactive: true,
    features: ["closed-accessibility-2"],
    async prepare() {
      text = textShaper(fonts);
      surface.setTextShaper(text.shape);
      if (bindings.needsJournal(bytes)) {
        // Another tab presenting the same scope, a revoked scope and storage
        // that cannot be written all refuse here; the runtime takes the lock.
        await prepareStorage(journal);
        signal.throwIfAborted();
        await surface.prepareJournal(journal);
        signal.throwIfAborted();
      }
      // Every link, event and attribute the flow declares; the browser host
      // offers no app calls, and campaigns are never approved by kind.
      surface.setEndpoints(["$links", "$events", "$attributes"]);
    },
    load(direction) {
      fonts.direction = direction;
      text?.reset();
      return surface.load(bytes);
    },
    fontsReady() {
      text?.reset();
      text?.shape("Mg", 16);
      text?.shape("Mg", 16, 600);
    },
  };
}
