/* oxlint-disable effect/imperative-loops, effect/prefer-option-over-null, effect/prefer-match-over-switch, effect/avoid-try-catch -- Browser image decodes are optional and share a bounded pool of object URLs. */
import { check, list, object, Reader, string } from "./wire";

const transferLimit = 10 * 1024 * 1024;
const decodedLimit = 24 * 1024 * 1024;

/** The linked decoder has already admitted the sections and the string table. */
function packaged(bytes: Uint8Array) {
  const reader = new Reader(bytes);
  reader.take(4);
  const abi = reader.u16();
  reader.u16();
  const sections = new Map(reader.array(() => [reader.text(4), reader.take()] as const));
  const strs = sections.get("STRS"),
    metadata = sections.get("META");
  check(strs && metadata);
  const strings = new Reader(strs);
  const pool = strings.array(() => strings.text());
  return { abi, meta: object(new Reader(metadata).value(pool)) };
}

/** The addresses written into a flow. Its links may open these: they are part
 * of the bytes the server signed. */
export function links(bytes: Uint8Array): ReadonlySet<string> {
  return new Set(Object.values(object(packaged(bytes).meta.links)).map((url) => string(url)));
}

/** Whether Back, Escape or a gesture may end the flow from its first screen.
 * When not, only the flow's own steps, the page and a failure end it. */
export function closable(bytes: Uint8Array) {
  return packaged(bytes).meta.closable !== false;
}

/** Keep image pins with this package, including on fallback. */
export function manifest(bytes: Uint8Array) {
  const { abi, meta } = packaged(bytes);
  const pins = object(meta.imageSha256);
  const allowed = new Map<string, string>();
  for (const entry of list(meta.images)) {
    const url = string(entry);
    const pin = string(pins[url]).toLowerCase();
    if (pin && !/^[a-f0-9]{64}$/.test(pin)) continue;
    if (url.startsWith("data:") || (url.startsWith("https://") && (pin || abi < 19)))
      allowed.set(url, pin);
  }
  return allowed;
}

// Read dimensions before asking the platform decoder to allocate any pixels.
function dimensions(bytes: Uint8Array): [string, number, number] {
  const v = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);
  const tag = (at: number, n: number) => String.fromCharCode(...bytes.subarray(at, at + n));
  if (v.getUint32(0) === 0x89504e47 && v.getUint32(4) === 0x0d0a1a0a && tag(12, 4) === "IHDR") {
    return ["image/png", v.getUint32(16), v.getUint32(20)];
  }
  if (["GIF87a", "GIF89a"].includes(tag(0, 6)))
    return ["image/gif", v.getUint16(6, true), v.getUint16(8, true)];
  if (tag(0, 4) === "RIFF" && tag(8, 4) === "WEBP") {
    switch (tag(12, 4)) {
      case "VP8X":
        return [
          "image/webp",
          1 + (v.getUint32(24, true) & 0xffffff),
          1 + (v.getUint32(26, true) >>> 8),
        ];
      case "VP8L":
        return [
          "image/webp",
          1 + (v.getUint16(21, true) & 0x3fff),
          1 + ((v.getUint32(21, true) >>> 14) & 0x3fff),
        ];
      case "VP8 ":
        return ["image/webp", v.getUint16(26, true) & 0x3fff, v.getUint16(28, true) & 0x3fff];
    }
  }
  if (v.getUint16(0) === 0xffd8) {
    for (let i = 2; i + 8 < bytes.length && bytes[i] === 255;) {
      const marker = v.getUint8(i + 1);
      if (marker >= 192 && marker <= 207 && ![196, 200, 204].includes(marker))
        return ["image/jpeg", v.getUint16(i + 7), v.getUint16(i + 5)];
      const size = v.getUint16(i + 2);
      check(size >= 2);
      i += 2 + size;
    }
  }
  throw new DOMException("Unsupported image");
}

interface Media {
  image: HTMLImageElement;
  bytes: number;
}

/** Visible layers share one verified resource. The host supplies remote
 * bytes, so package strings can never initiate network requests. */
export class Images {
  private readonly visible = new Set<HTMLElement>();
  private readonly sources = new Map<HTMLElement, string[]>();
  private readonly observer: IntersectionObserver;
  private readonly failed = new Set<string>();
  private readonly pending = new Set<string>();
  private readonly resident = new Map<string, Media>();
  private used = 0;

  constructor(
    private readonly allowed: Map<string, string>,
    private readonly supplied: ReadonlyMap<string, Uint8Array> | undefined,
    private readonly signal: AbortSignal,
    private readonly changed: (url: string, loaded: boolean) => void,
    private readonly download?: (url: string) => Promise<Uint8Array>,
  ) {
    this.observer = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (entry.target instanceof HTMLElement && this.sources.has(entry.target)) {
          if (entry.isIntersecting) this.visible.add(entry.target);
          else this.visible.delete(entry.target);
        }
      }
      this.update();
    });
    signal.addEventListener(
      "abort",
      () => {
        this.observer.disconnect();
        this.visible.clear();
        this.sources.clear();
        for (const entry of this.resident.values()) URL.revokeObjectURL(entry.image.src);
        this.resident.clear();
      },
      { once: true },
    );
  }
  watch(el: HTMLElement, urls: string[]) {
    if (!urls.length) {
      this.observer.unobserve(el);
      this.visible.delete(el);
      this.sources.delete(el);
    } else {
      this.sources.set(el, urls);
      this.observer.observe(el);
    }
  }
  get = (url: string) => this.resident.get(url)?.image;

  update() {
    if (this.signal.aborted) return;
    const needed = new Set<string>();
    for (const el of this.visible) for (const url of this.sources.get(el) ?? []) needed.add(url);
    for (const [url, entry] of this.resident) {
      if (needed.has(url)) continue;
      this.resident.delete(url);
      this.used -= entry.bytes;
      URL.revokeObjectURL(entry.image.src);
      this.changed(url, false);
    }
    for (const url of needed) {
      if (this.pending.size >= 2) break;
      const pin = this.allowed.get(url);
      if (
        pin === undefined ||
        this.resident.has(url) ||
        this.failed.has(url) ||
        this.pending.has(url)
      )
        continue;
      this.pending.add(url);
      void this.decode(url, pin).then((entry) => {
        this.pending.delete(url);
        if (!entry) this.failed.add(url);
        else if (this.signal.aborted) URL.revokeObjectURL(entry.image.src);
        else {
          this.resident.set(url, entry);
          this.changed(url, true);
        }
        this.update();
      });
    }
  }

  private async decode(url: string, pin: string): Promise<Media | undefined> {
    let reserved = 0;
    let src: string | undefined;
    try {
      const data = url.startsWith("data:");
      const comma = url.indexOf(",");
      const header = data ? url.slice(5, comma).toLowerCase() : "";
      let bytes: Uint8Array<ArrayBuffer>;
      if (data) {
        check(
          comma > 0 &&
            header.endsWith(";base64") &&
            url.length - comma - 1 <= 4 * Math.ceil(transferLimit / 3),
        );
        bytes = Uint8Array.from(atob(url.slice(comma + 1)), (c) => c.charCodeAt(0));
      } else {
        const input = this.supplied?.get(url) ?? (pin && (await this.download?.(url)));
        check(input && input.length <= transferLimit);
        bytes = new Uint8Array(input);
      }
      check(bytes.length <= transferLimit);
      const [type, width, height] = dimensions(bytes);
      check(!data || header === type + ";base64");
      const size = Math.ceil(width / 32) * 256 * height;
      check(size > 0 && this.used + size <= decodedLimit);
      reserved = size;
      this.used += reserved;
      if (pin) {
        const digest = await crypto.subtle.digest("SHA-256", bytes);
        check(
          Array.from(new Uint8Array(digest), (n) => n.toString(16).padStart(2, "0")).join("") ===
            pin,
        );
      }
      this.signal.throwIfAborted();
      src = URL.createObjectURL(new Blob([bytes], { type }));
      const image = new Image();
      image.src = src;
      await image.decode();
      check(image.naturalWidth * image.naturalHeight === width * height);
      return { image, bytes: reserved };
    } catch {
      // A refused or undecodable image keeps the layer's fallback colour.
      this.used -= reserved;
      if (src) URL.revokeObjectURL(src);
      return undefined;
    }
  }
}
