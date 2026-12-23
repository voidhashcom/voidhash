/* oxlint-disable effect/imperative-loops, effect/prefer-effect-is -- Measure the browser’s native text boxes synchronously during layout. */
import { color, list, number, object, string, type Props } from "./wire";

// Package families can include several files. The browser does not infer a
// FontFace's descriptors when its source is bytes.
function descriptors(bytes: Uint8Array): FontFaceDescriptors {
  const view = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);
  if (view.byteLength < 12) return {};
  const count = view.getUint16(4);
  for (let i = 0; i < count; i++) {
    const at = 12 + 16 * i;
    if (at + 16 > bytes.length) break;
    if (view.getUint32(at) !== 0x4f532f32) continue; // OS/2
    const offset = view.getUint32(at + 8);
    if (offset + 64 > bytes.length) break;
    return {
      weight: String(view.getUint16(offset + 4)),
      style: view.getUint16(offset + 62) & 1 ? "italic" : "normal",
    };
  }
  return {};
}

export class Typography {
  private readonly names = new Map<string, string>();
  private readonly faces: FontFace[] = [];
  private readonly pending: Promise<FontFace>[] = [];
  private readonly prefix = "vh" + crypto.getRandomValues(new Uint32Array(2)).join("-");
  private readonly probe = document.createElement("div");

  constructor(parent: HTMLElement, signal: AbortSignal) {
    this.probe.setAttribute("aria-hidden", "true");
    this.probe.style.cssText =
      "position:absolute;visibility:hidden;pointer-events:none;top:0;left:0;width:max-content;white-space:pre-wrap;overflow-wrap:anywhere";
    parent.append(this.probe);
    signal.addEventListener(
      "abort",
      () => {
        this.probe.remove();
        for (const face of this.faces) document.fonts.delete(face);
      },
      { once: true },
    );
  }

  register = (family: string, data: Uint8Array, weight?: number) => {
    let name = this.names.get(family);
    if (!name) {
      name = this.prefix + "-" + this.names.size;
      this.names.set(family, name);
    }
    const face = new FontFace(
      name,
      data.slice().buffer,
      weight ? { weight: String(weight) } : descriptors(data),
    );
    this.faces.push(face);
    document.fonts.add(face);
    this.pending.push(face.load());
  };

  async ready() {
    await Promise.all(this.pending);
  }

  direction: CanvasDirection = "inherit";

  family(name = "Inter") {
    return (this.names.get(name) ?? this.names.get("Inter") ?? "system-ui") + ", sans-serif";
  }

  style(style: CSSStyleDeclaration, p: Props) {
    style.fontFamily = this.family(string(p.fontFamily));
    style.fontSize = number(p.fontSize, 14) + "px";
    style.fontWeight = String(number(p.fontWeight, 400));
    style.fontStyle = p.italic ? "italic" : "normal";
    style.lineHeight = number(p.lineHeight, number(p.fontSize, 14) * 1.2) + "px";
    style.letterSpacing = number(p.letterSpacing) + "px";
    style.textAlign = string(p.textAlign, "left");
    style.color = color(p.color) || "black";
    const shadow = object(p.textShadow);
    if (shadow.color !== undefined)
      style.textShadow = [
        number(shadow.x) + "px",
        number(shadow.y) + "px",
        number(shadow.blur) + "px",
        color(shadow.color),
      ].join(" ");
    const stroke = object(p.textStroke);
    if (stroke.width) {
      style.webkitTextStroke = number(stroke.width) * 2 + "px " + color(stroke.color);
      style.paintOrder = "stroke fill";
    }
    const dec = object(p.decoration);
    style.textDecorationLine = lines(dec);
    style.textDecorationColor = color(dec.color);
    style.textDecorationStyle = string(dec.style);
    const max = number(p.numberOfLines);
    if (max > 0) {
      style.display = "-webkit-box";
      style.webkitBoxOrient = "vertical";
      style.webkitLineClamp = String(max);
      style.overflow = "hidden";
    }
  }

  /** The sizes measured for the current frame. A layout asks for the same few texts thousands of
   * times, and each answer lays out the page; fonts cannot change before the frame ends. */
  readonly measured = new Map<string, [number, number]>();

  measure = (json: string): [number, number] => {
    let size = this.measured.get(json);
    if (!size) this.measured.set(json, (size = this.size(json)));
    return size;
  };

  // Measure the longest rendered line with the same fonts and UTF-16 runs as the label.
  private size(json: string): [number, number] {
    const p: Props = JSON.parse(json);
    const el = this.probe;
    this.style(el.style, p);
    el.style.maxWidth = typeof p.maxWidth === "number" ? p.maxWidth + "px" : "none";
    runs(
      el,
      string(p.text),
      list(p.runs).map((value) => {
        const run = object(value);
        return { ...run, italic: run.italic ? run.italic === 2 : undefined };
      }),
    );
    const range = document.createRange();
    range.selectNodeContents(el);
    const line = number(p.lineHeight);
    const max = number(p.maxLines) || Infinity;
    const rect = el.getBoundingClientRect();
    let width = 0,
      left = Infinity,
      right = -Infinity,
      top = -Infinity;
    for (const box of range.getClientRects()) {
      if (box.top >= rect.top + line * max) break;
      if (box.top - top > line / 2) {
        left = Infinity;
        right = -Infinity;
        top = box.top;
      }
      left = Math.min(left, box.left);
      right = Math.max(right, box.right);
      width = Math.max(width, right - left);
    }
    // The page holds each text once, where the flow shows it.
    el.textContent = "";
    return [width, Math.min(max * line, Math.max(line, rect.height))];
  }
}

function lines(p: Props) {
  return [p.underline ? "underline" : "", p.lineThrough ? "line-through" : ""].join(" ").trim();
}

/** Split on the runtime's UTF-16 run boundaries, including pressable runs. */
export function runs(el: HTMLElement, text: string, spans: Props[]) {
  el.replaceChildren();
  let at = 0;
  for (const span of spans) {
    const start = number(span.start),
      end = number(span.end);
    if (start > at) el.append(text.slice(at, start));
    const part = document.createElement("span");
    if (typeof span.onPress === "number") {
      part.setAttribute("role", "link");
      part.tabIndex = 0;
      part.dataset.press = String(span.onPress);
    }
    if (span.fontWeight) part.style.fontWeight = String(number(span.fontWeight));
    if (typeof span.italic === "boolean") part.style.fontStyle = span.italic ? "italic" : "normal";
    part.style.color = color(span.color);
    part.style.textDecorationLine = lines(span);
    part.textContent = text.slice(start, end);
    el.append(part);
    at = end;
  }
  if (at < text.length) el.append(text.slice(at));
}
