/* oxlint-disable effect/imperative-loops, effect/prefer-match-over-switch, effect/prefer-option-over-null -- Canvas state is ordered. Replay in place and skip images that have not decoded. */
import type { Bindings } from "#flow-runtime";
import { check, color, Reader } from "./wire";

export interface Drawing {
  bytes: Uint8Array;
  images: string[];
  tiles: Uint32Array;
}

/** Patch a copy. Nothing reaches the retained canvas until the entire batch passes. */
export function readDrawing(
  reader: Reader,
  validate: Bindings["drawing"],
  previous?: Drawing,
): Drawing {
  const images = reader.array(() => reader.text());
  const bytes = reader.take();
  if (bytes[0] !== 0 || (bytes[1] !== 2 && bytes[1] !== 3) || bytes[2] !== 255) {
    return { bytes: bytes.slice(), images, tiles: validate(bytes, images.length) };
  }
  check(previous && !images.length && previous.bytes[1] === bytes[1]);
  const [start, end] = previous.tiles;
  check(start !== undefined && end !== undefined);
  const next = previous.bytes.slice();
  const header = new DataView(next.buffer);
  const patch = new Reader(bytes.subarray(3));
  check(patch.u64() === header.getBigUint64(start - 16, true));
  const revision = patch.u64();
  check(revision === header.getBigUint64(start - 8, true) && patch.u64() === revision + 1n);
  header.setBigUint64(start - 8, revision + 1n, true);
  const count = patch.u16();
  check(count > 0 && count <= 512);
  let last = start;
  for (let i = 0; i < count; i++) {
    const at = start + patch.u16();
    const values = patch.take(patch.u16());
    check(at >= last && values.length && at + values.length <= end && values.every((v) => v <= 1));
    next.set(values, at);
    last = at + values.length;
  }
  check(!patch.remaining);
  return { ...previous, bytes: next };
}

function path(c: CanvasRenderingContext2D, r: Reader) {
  c.beginPath();
  for (;;) {
    switch (r.u8()) {
      case 15:
        c.moveTo(r.f32(), r.f32());
        break;
      case 26: {
        const n = r.u32();
        for (let i = 0; i < n; i++) c.lineTo(r.f32(), r.f32());
        break;
      }
      case 20:
        c.closePath();
        break;
      case 21:
        c.fillStyle = color(r.u32());
        c.fill(r.u32() ? "evenodd" : "nonzero");
        return;
      case 22: {
        c.strokeStyle = color(r.u32());
        c.lineWidth = r.f32();
        c.miterLimit = 4;
        c.lineCap = (["butt", "round", "square"] as const)[r.u32()] ?? "butt";
        c.lineJoin = (["miter", "round", "bevel"] as const)[r.u32()] ?? "miter";
        c.stroke();
        return;
      }
      case 24:
        c.clip(r.u32() ? "evenodd" : "nonzero");
        return;
      default:
        throw new DOMException("Unknown path operation");
    }
  }
}

/** Monotone scratch masks clip the entire list. Clear just the newly exposed
 * cells. Restoring tiles or patching a nested clip needs a full replay. */
export function clearTiles(
  canvas: HTMLCanvasElement,
  before: Drawing,
  after: Drawing,
  scale: number,
) {
  const [start, end] = after.tiles;
  if (
    start === undefined ||
    end === undefined ||
    before.tiles !== after.tiles ||
    after.bytes[2] !== 25
  )
    return false;
  const r = new Reader(after.bytes.subarray(3));
  const cols = r.u32(),
    rows = r.u32();
  const x = r.f32() * scale,
    y = r.f32() * scale,
    w = (r.f32() * scale) / cols,
    h = (r.f32() * scale) / rows;
  if (![x, y, w, h].every(Number.isInteger)) return false;
  for (let i = start; i < end; i++) if (before.bytes[i] && !after.bytes[i]) return false;
  const c = canvas.getContext("2d");
  check(c);
  for (let i = start; i < end; i++) {
    if (before.bytes[i] === after.bytes[i]) continue;
    const tile = i - start;
    c.clearRect(x + (tile % cols) * w, y + Math.floor(tile / cols) * h, w, h);
  }
  return true;
}

/** Replay only a checked, flattened list. A layer transform leaves its pixels intact. */
export function paint(
  canvas: HTMLCanvasElement,
  drawing: Drawing,
  scale: number,
  font: string,
  image: (url: string) => CanvasImageSource | undefined,
  direction: CanvasDirection = "inherit",
) {
  const c = canvas.getContext("2d");
  check(c);
  const r = new Reader(drawing.bytes);
  if (r.bytes[0] === 0) r.take(2);
  c.reset();
  c.save();
  c.scale(scale, scale);
  c.textAlign = "left";
  c.direction = direction;
  while (r.remaining) {
    const code = r.u8();
    switch (code) {
      case 1:
      case 2: {
        const round = code === 2;
        const x = r.f32(),
          y = r.f32(),
          w = r.f32(),
          h = r.f32();
        const radius = round ? Math.max(0, r.f32()) : 0;
        c.fillStyle = color(r.u32());
        if (radius) {
          c.beginPath();
          c.roundRect(x, y, w, h, radius);
          c.fill();
        } else c.fillRect(x, y, w, h);
        break;
      }
      case 3: {
        c.beginPath();
        c.arc(r.f32(), r.f32(), Math.max(0, r.f32()), 0, Math.PI * 2);
        c.fillStyle = color(r.u32());
        c.fill();
        break;
      }
      case 4: {
        c.beginPath();
        c.moveTo(r.f32(), r.f32());
        c.lineTo(r.f32(), r.f32());
        c.lineWidth = r.f32();
        c.lineCap = "butt";
        c.strokeStyle = color(r.u32());
        c.stroke();
        break;
      }
      case 5: {
        const source = image(drawing.images[r.u16()] ?? "");
        const x = r.f32(),
          y = r.f32(),
          w = r.f32(),
          h = r.f32(),
          alpha = r.f32();
        if (source) {
          c.save();
          c.globalAlpha *= alpha;
          c.drawImage(source, x, y, w, h);
          c.restore();
        }
        break;
      }
      case 6:
      case 27: {
        const x = r.f32(),
          y = r.f32(),
          size = r.f32();
        c.fillStyle = color(r.u32());
        const weight = code === 27 ? r.u32() : 400;
        const text = r.text(r.u16());
        if (size > 0) {
          c.font = weight + " " + size + "px " + font;
          c.fillText(text, x, y);
        }
        break;
      }
      case 7:
        c.save();
        break;
      case 8:
        c.restore();
        break;
      case 9:
        c.translate(r.f32(), r.f32());
        break;
      case 10:
        c.rotate(r.f32());
        break;
      case 11:
        c.scale(r.f32(), r.f32());
        break;
      case 12:
        c.globalAlpha *= r.f32();
        break;
      case 13: {
        const source = image(drawing.images[r.u16()] ?? "");
        const count = r.u32();
        for (let i = 0; i < count; i++) {
          const x = r.f32(),
            y = r.f32(),
            side = r.f32(),
            angle = r.f32(),
            opacity = r.f32();
          if (source) {
            c.save();
            c.translate(x, y);
            c.rotate(angle);
            c.globalAlpha *= opacity;
            c.drawImage(source, -side / 2, -side / 2, side, side);
            c.restore();
          }
        }
        break;
      }
      case 14:
        path(c, r);
        break;
      case 23:
        c.beginPath();
        c.rect(r.f32(), r.f32(), r.f32(), r.f32());
        c.clip();
        break;
      case 25: {
        const cols = r.u32(),
          rows = r.u32();
        const x = r.f32(),
          y = r.f32(),
          w = r.f32() / cols,
          h = r.f32() / rows;
        r.take(16);
        c.beginPath();
        for (let row = 0; row < rows; row++) {
          for (let col = 0; col < cols; col++) {
            if (!r.u8()) c.rect(x + col * w, y + row * h, w, h);
          }
        }
        c.clip();
        break;
      }
      default:
        throw new DOMException("Unknown canvas operation");
    }
  }
  c.restore();
}
