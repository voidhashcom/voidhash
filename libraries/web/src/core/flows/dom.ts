/* oxlint-disable effect/imperative-loops, effect/avoid-try-catch, effect/prefer-effect-is -- The browser host reconciles a synchronous operation batch and can request one recovery snapshot. */
import type { Bindings, WebSurface } from "#flow-runtime";
import { prepare, type View } from "./batch";
import { Pager } from "./paging";
import { Navigation } from "./motion";
import { clearTiles, paint } from "./drawing";
import type { Images } from "./images";
import { runs, type Typography } from "./text";
import { check, color, list, number, object, string, type Props, type Value } from "./wire";

export const stylesheet = `
:host{all:initial}
*,*::before{box-sizing:border-box}
dialog{position:fixed;inset:0;margin:0;border:0;padding:0;width:100%;height:100%;max-width:none;max-height:none;overflow:hidden;background:white;color:black;font:16px system-ui}
dialog::backdrop{background:white}
main{position:absolute;inset:0;isolation:isolate;overflow:hidden}
[data-node]{position:absolute;margin:0;display:block;padding:0;border:0;background:transparent;color:inherit;appearance:none;transform-origin:0 0;white-space:pre-wrap;overflow-wrap:anywhere;pointer-events:auto;font:inherit;resize:none}
[data-node][hidden]{display:none}
[data-node].border::before{content:"";position:absolute;inset:0;border-radius:inherit;border-style:var(--line);border-width:var(--widths);border-color:var(--colors);pointer-events:none}
[data-events="none"], [data-events="none"] *, [data-events="box-only"] *, [data-events="box-none"]{pointer-events:none!important}
[data-scroll]{overscroll-behavior:contain}
[data-scroll] [data-scroll]{overscroll-behavior:auto}
[data-press]{cursor:pointer}
[data-press]:active{filter:brightness(.91)}
[data-node]:has(> input[type=range]:focus-visible),:focus-visible{outline:2px solid Highlight!important;outline-offset:-2px!important}
::placeholder{color:var(--placeholder,#3c3c4399)}
::selection{background:var(--selection,#007aff4c)}
`;

function tag({ props: p, kind }: View) {
  if (p.accessibilityRole === "adjustable" && (kind === 1 || kind === 8)) return "div";
  if (kind === 9) return p.multiline && !p.secureTextEntry ? "textarea" : "input";
  if (
    typeof p.onPress === "number" ||
    ["button", "radio", "switch", "checkbox", "tab"].includes(string(p.accessibilityRole))
  )
    return "button";
  if (kind === 7) return "img";
  if (kind === 8) return "canvas";
  return kind === 2 ? "span" : "div";
}

function attr(el: HTMLElement, key: string, value: Value) {
  if (value === undefined || value === null || value === "") el.removeAttribute(key);
  else if (typeof value !== "object") el.setAttribute(key, String(value));
}

/** Update accessibility on a retained element, including any native range child. */
export function semantics(el: HTMLElement, p: Props) {
  const state = object(p.accessibilityState);
  const role =
    el instanceof HTMLButtonElement && p.accessibilityRole === "image"
      ? "button"
      : string(p.accessibilityRole);
  const label = string(p.accessibilityLabel);
  const disabled = state.disabled === true || p.disabled === true;
  let value = object(p.accessibilityValue);
  if (role === "adjustable") {
    const min = number(value.min, NaN),
      max = number(value.max, NaN),
      now = number(value.now, NaN);
    if (!(Number.isFinite(min) && Number.isFinite(max) && min < max && min <= now && now <= max))
      value = { text: value.text };
  }
  const checked = ["radio", "switch", "checkbox"].includes(role);
  attr(
    el,
    "role",
    role === "header"
      ? "heading"
      : role === "image"
        ? "img"
        : role === "adjustable"
          ? "slider"
          : role === "textfield"
            ? "textbox"
            : role,
  );
  attr(el, "aria-level", role === "header" ? 2 : undefined);
  attr(el, "aria-label", label || string(p.placeholder));
  attr(el, "aria-description", p.accessibilityHint);
  attr(el, "aria-hidden", p.accessibilityElementsHidden || undefined);
  attr(el, "aria-live", role === "timer" ? "off" : p.accessibilityLiveRegion);
  attr(el, "aria-busy", state.busy);
  attr(el, "aria-expanded", state.expanded);
  attr(el, "aria-checked", checked ? (state.checked ?? state.selected ?? false) : undefined);
  attr(el, "aria-selected", role === "tab" ? state.selected : undefined);
  attr(
    el,
    "aria-pressed",
    !checked && role !== "tab" && el instanceof HTMLButtonElement ? state.selected : undefined,
  );
  attr(el, "aria-disabled", disabled || undefined);
  for (const key of ["min", "max", "now", "text"]) attr(el, "aria-value" + key, value[key]);
  attr(el, "data-action", p.onAccessibilityAction);
  attr(el, "data-press", p.onPress);
  attr(el, "data-pointer", p.onPointer);
  attr(el, "data-events", p.pointerEvents);
  if (el instanceof HTMLButtonElement || isField(el)) el.disabled = disabled;
  if (el instanceof HTMLImageElement) el.alt = label;
  if (el instanceof HTMLCanvasElement) {
    if (!label) el.setAttribute("aria-hidden", "true");
    else if (!role) el.setAttribute("role", "img");
  }
  if (role === "adjustable" || typeof p.onAccessibilityAction === "number")
    el.tabIndex = disabled ? -1 : 0;
  if (role === "adjustable" && el.localName === "div") {
    // Assistive technologies can issue native range changes without a key
    // event. The authored handler owns the actual value and its limits.
    el.removeAttribute("role");
    el.removeAttribute("tabindex");
    el.removeAttribute("aria-label");
    let range = el.querySelector<HTMLInputElement>(":scope > input[type=range]");
    if (!range) {
      range = document.createElement("input");
      range.type = "range";
      range.style.cssText =
        "position:absolute;inset:0;width:100%;height:100%;margin:0;opacity:0;pointer-events:none";
      el.append(range);
    }
    range.disabled = disabled;
    for (const key of ["min", "max", "now"]) {
      attr(range, "aria-value" + key, value[key]);
      el.removeAttribute("aria-value" + key);
    }
    range.step = "any";
    range.min = String(number(value.min, -1));
    range.max = String(number(value.max, 1));
    range.defaultValue = range.value = String(number(value.now));
    attr(range, "aria-label", label || value.text);
    attr(range, "aria-description", p.accessibilityHint);
    attr(range, "aria-valuetext", value.text ?? (value.now === undefined ? label : undefined));
  }
  if (checked && el instanceof HTMLButtonElement)
    el.tabIndex = role === "radio" && !(state.checked ?? state.selected) ? -1 : 0;
}

function lengths(v: Value) {
  return list(v)
    .map((n) => number(n) + "px")
    .join(" ");
}

function decorate(el: HTMLElement, p: Props) {
  const s = el.style;
  s.backgroundColor = color(p.backgroundColor);
  const g = object(p.backgroundGradient);
  if (g.colors) {
    const stops = list(g.stops);
    const colors = list(g.colors)
      .map((c, i) => color(c) + " " + number(stops[i]) * 100 + "%")
      .join(",");
    const [x, y] = list(g.start),
      [u, v] = list(g.end);
    if (g.type === "radial") {
      const radius = number(g.radius, 0.5) * 100 + "%";
      s.backgroundImage =
        "radial-gradient(" +
        radius +
        " " +
        radius +
        " at " +
        number(x) * 100 +
        "% " +
        number(y) * 100 +
        "%," +
        colors +
        ")";
    } else {
      const angle = Math.atan2(number(u) - number(x), number(y) - number(v));
      s.backgroundImage = "linear-gradient(" + angle + "rad," + colors + ")";
    }
  }
  s.borderRadius = lengths(p.cornerRadii);
  el.classList.toggle("border", !!p.borderWidths);
  if (p.borderWidths) {
    s.setProperty("--widths", lengths(p.borderWidths));
    s.setProperty("--colors", list(p.borderColors).map(color).join(" ") || "black");
    s.setProperty(
      "--line",
      p.borderStyle === "dotted" ? "dotted" : p.borderStyle === "dashed" ? "dashed" : "solid",
    );
  }
  s.boxShadow = list(p.shadows)
    .map((value) => {
      const a = object(value);
      return (
        (a.inset ? "inset " : "") + lengths([a.x, a.y, a.blur, a.spread]) + " " + color(a.color)
      );
    })
    .reverse()
    .join(",");
  const outline = object(p.outline);
  if (outline.width) {
    s.outlineWidth = number(outline.width) + "px";
    s.outlineColor = color(outline.color);
    s.outlineStyle = string(outline.style, "solid");
    s.outlineOffset = number(outline.offset) + "px";
  }
  if (p.clips) s.overflow = "hidden";
  if (p.opacity !== undefined) s.opacity = String(number(p.opacity, 1));
  if (p.transform)
    s.transform =
      "matrix(" +
      list(p.transform)
        .map((v) => number(v))
        .join(",") +
      ")";
  if (p.blendMode) s.mixBlendMode = string(p.blendMode);
  if (p.layerBlur) s.filter = "blur(" + number(p.layerBlur) + "px)";
  if (p.backdropBlur) {
    const blur = "blur(" + number(p.backdropBlur) + "px)";
    // Safari before 18 knows only the prefixed name.
    s.setProperty("-webkit-backdrop-filter", blur);
    s.setProperty("backdrop-filter", blur);
  }
}

export function isField(el: Event["target"]): el is HTMLInputElement | HTMLTextAreaElement {
  return el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement;
}

function field(el: HTMLInputElement | HTMLTextAreaElement, p: Props) {
  if (el instanceof HTMLInputElement) {
    const type = p.secureTextEntry ? "password" : "text";
    if (el.type !== type) el.type = type;
  }
  el.placeholder = string(p.placeholder);
  el.style.caretColor = color(p.caretColor);
  el.style.setProperty("--placeholder", color(p.placeholderColor));
  el.style.setProperty("--selection", color(p.selectionColor));
  el.readOnly = !!p.readOnly;
  el.inputMode =
    p.keyboard === "number"
      ? "numeric"
      : p.keyboard === "phone"
        ? "tel"
        : string(p.keyboard, "text");
  el.enterKeyHint = p.returnKey === "default" ? "enter" : string(p.returnKey);
  el.autocapitalize = string(p.capitalization, "sentences");
  el.spellcheck = p.autocorrect !== false;
  el.setAttribute("autocorrect", p.autocorrect === false ? "off" : "on");
  const auto: Record<string, string> = {
    givenName: "given-name",
    familyName: "family-name",
    phone: "tel",
    password: "current-password",
    newPassword: "new-password",
    oneTimeCode: "one-time-code",
    postalCode: "postal-code",
    none: "off",
  };
  const key = string(p.autofill, "none");
  el.setAttribute("autocomplete", auto[key] ?? key);
}

function vector(el: HTMLElement, view: View) {
  const {
    props: p,
    frame: [, , w, h],
  } = view;
  const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
  const path = document.createElementNS(svg.namespaceURI, "path");
  const [width, height] = list(p.viewBox);
  svg.setAttribute("width", "100%");
  svg.setAttribute("height", "100%");
  svg.setAttribute("aria-hidden", "true");
  svg.setAttribute("viewBox", "0 0 " + (number(width) || w) + " " + (number(height) || h));
  svg.setAttribute("preserveAspectRatio", "none");
  path.setAttribute("d", string(p.path));
  const stroke = p.pathStyle === "stroke";
  path.setAttribute("fill", stroke ? "none" : color(p.pathColor));
  if (stroke) {
    path.setAttribute("vector-effect", "non-scaling-stroke");
    path.setAttribute("stroke", color(p.pathColor));
    path.setAttribute("stroke-width", String(number(p.pathStrokeWidth, 1)));
    path.setAttribute("stroke-linecap", string(p.pathStrokeCap, "butt"));
    path.setAttribute("stroke-linejoin", string(p.pathStrokeJoin, "miter"));
    const start = number(p.pathTrimStart),
      end = number(p.pathTrimEnd, 1);
    if (start > 0 || end < 1) {
      path.setAttribute("pathLength", "1");
      path.setAttribute("stroke-dasharray", "0 " + start + " " + Math.max(0, end - start) + " 1");
    }
  }
  svg.append(path);
  el.replaceChildren(svg);
}

export class ViewTree {
  views = new Map<number, View>();
  readonly elements = new Map<number, HTMLElement>();
  readonly pagers = new Map<HTMLElement, Pager>();
  readonly pendingEdits = new WeakMap<
    HTMLElement,
    { from: number; to: number; length: number; value: string; guarded: boolean }
  >();
  /** The elements whose `touch-action` leaves movements to the flow's layers. */
  readonly arranged = new WeakSet<HTMLElement>();
  readonly revisions = new WeakMap<HTMLElement, bigint>();
  readonly composing = new WeakSet<HTMLElement>();
  private scale = 1;
  readonly navigation = new Navigation((id) => {
    this.surface.closed(id);
    this.schedule();
  });
  constructor(
    readonly root: HTMLElement,
    private readonly typography: Typography,
    private readonly images: Images,
    private readonly bindings: Bindings,
    readonly surface: WebSurface,
    readonly schedule: () => void,
    signal?: AbortSignal,
    readonly interactive = false,
  ) {
    this.elements.set(0, root);
    signal?.addEventListener(
      "abort",
      () => {
        for (const pager of this.pagers.values()) pager.reset();
      },
      { once: true },
    );
  }

  resize(scale: number) {
    if (this.scale === scale) return;
    this.validateCanvases(this.views, scale);
    this.scale = scale;
    for (const view of this.views.values()) if (view.drawing) this.renderMedia(view);
  }

  scroll(el: HTMLElement) {
    if (!this.surface.scroll) return;
    const id = Number(el.dataset.node);
    const view = this.views.get(id);
    if (view?.kind !== 5 || this.elements.get(id) !== el) return;
    const pager = this.pagers.get(el);
    const horizontal = view.props.scrollDirection === "horizontal";
    const max =
      pager?.stops.maximum ??
      (horizontal ? el.scrollWidth - el.clientWidth : el.scrollHeight - el.clientHeight);
    const offset = Math.max(
      0,
      Math.min(max, pager?.offset ?? (horizontal ? Math.abs(el.scrollLeft) : el.scrollTop)),
    );
    if (
      this.surface.scroll(
        id,
        horizontal ? offset : 0,
        horizontal ? 0 : offset,
        max > 0 ? offset / max : 0,
        pager?.key ?? 0,
      )
    )
      this.schedule();
  }

  imageChanged(url: string) {
    for (const view of this.views.values())
      if (view.props.source === url || view.drawing?.images.includes(url)) this.renderMedia(view);
  }

  private renderMedia(view: View) {
    const node = this.elements.get(view.id);
    const el =
      node instanceof HTMLButtonElement || node instanceof HTMLDivElement
        ? node.firstElementChild
        : node;
    if (el instanceof HTMLImageElement) {
      const src = this.images.get(string(view.props.source))?.src;
      if (src) el.src = src;
      else el.removeAttribute("src");
      el.style.objectFit =
        view.props.resizeMode === "center"
          ? "none"
          : view.props.resizeMode === "stretch"
            ? "fill"
            : string(view.props.resizeMode);
    }
    if (el instanceof HTMLCanvasElement && view.drawing) {
      const [, , width, height] = view.frame;
      el.width = Math.ceil(width * this.scale);
      el.height = Math.ceil(height * this.scale);
      paint(
        el,
        view.drawing,
        this.scale,
        this.typography.family(),
        this.images.get,
        this.typography.direction,
      );
    }
  }

  private update(el: HTMLElement, view: View, previous?: View) {
    const {
      id,
      kind,
      props: p,
      frame: [x, y, w, h],
    } = view;
    el.style.cssText = "";
    // A screen reader announces only text that changes inside a live region it already knows,
    // so a hidden live text stays in the page, empty and out of sight, until it shows.
    const silent = !!p.hidden && kind === 2 && !!p.accessibilityLiveRegion;
    el.hidden = !!p.hidden && !silent;
    el.style.left = x + "px";
    el.style.top = y + "px";
    el.style.width = w + "px";
    el.style.height = h + "px";
    if (p.layoutDirection) el.dir = p.layoutDirection === "rtl" ? "rtl" : "ltr";
    decorate(el, p);
    if (previous?.props.accessibilityRole === "adjustable" && p.accessibilityRole !== "adjustable")
      el.querySelector(":scope > input[type=range]")?.remove();
    semantics(el, p);
    if (silent) el.style.clipPath = "inset(50%)";
    // A control or image with no area is not on screen, so assistive
    // technology skips it, as the engine's own accessibility tree does.
    if (
      (w <= 0 || h <= 0) &&
      (el instanceof HTMLButtonElement || isField(el) || kind === 7 || kind === 8)
    )
      el.setAttribute("aria-hidden", "true");
    if (kind === 2 || isField(el)) {
      this.typography.style(el.style, p);
      el.style.padding = lengths(p.textInsets);
      if (isField(el)) field(el, p);
      else if (
        !previous ||
        previous.props.text !== p.text ||
        previous.props.textRuns !== p.textRuns ||
        previous.props.hidden !== p.hidden
      )
        runs(el, silent ? "" : string(p.text), silent ? [] : list(p.textRuns).map(object));
    } else if (kind === 5 && p.scrolls === false) {
      // It scrolls only when needed, and what it holds fits.
      delete el.dataset.scroll;
      el.removeAttribute("tabindex");
      el.scrollTop = 0;
    } else if (kind === 5) {
      const horizontal = p.scrollDirection === "horizontal";
      el.dataset.scroll = horizontal ? "x" : "y";
      el.style.overflowX = horizontal ? "auto" : "hidden";
      el.style.overflowY = horizontal ? "hidden" : "auto";
      if (p.showsIndicator === false) el.style.scrollbarWidth = "none";
      el.tabIndex = 0;
      const old = this.pagers.get(el);
      if (view.stops) {
        // Use physical scroll offsets, restoring the writing direction on the content.
        el.style.direction = "ltr";
        el.style.touchAction = horizontal ? "pan-y pinch-zoom" : "pan-x pinch-zoom";
        el.dataset.pager = "true";
        if (view.stops !== old?.stops || horizontal !== old.horizontal)
          this.pagers.set(
            el,
            new Pager(el, view.stops, horizontal, old?.key, () => this.scroll(el)),
          );
      } else {
        delete el.dataset.pager;
        this.pagers.delete(el);
      }
    } else if (kind === 6) vector(el, view);
    else if (kind === 7 || kind === 8) {
      if (
        (el instanceof HTMLButtonElement || el instanceof HTMLDivElement) &&
        !el.querySelector(":scope > canvas, :scope > img")
      ) {
        const media = document.createElement(kind === 7 ? "img" : "canvas");
        media.style.cssText = "display:block;width:100%;height:100%;border-radius:inherit";
        media.setAttribute("aria-hidden", "true");
        if (media instanceof HTMLImageElement) media.alt = "";
        el.prepend(media);
      }
      if (
        kind === 7 ||
        !previous ||
        view.drawing !== previous.drawing ||
        previous.frame[2] !== w ||
        previous.frame[3] !== h
      ) {
        const canvas = el instanceof HTMLCanvasElement ? el : el.firstElementChild;
        // A drawing can come a frame after its canvas, when the flow counts as shown.
        if (!previous && canvas instanceof HTMLCanvasElement) check(canvas.getContext("2d"));
        if (
          canvas instanceof HTMLCanvasElement &&
          view.drawing &&
          previous?.drawing &&
          previous.frame[2] === w &&
          previous.frame[3] === h &&
          clearTiles(canvas, previous.drawing, view.drawing, this.scale)
        )
          return;
        this.images.watch(el, kind === 7 ? [string(p.source)] : (view.drawing?.images ?? []));
        this.renderMedia(view);
      }
    }
    if (kind === 10) this.navigation.mount(id);
    if (kind === 11) el.inert = !!p.closing || !!p.accessibilityElementsHidden;
  }

  /** Applies a batch of operations, and returns whether it created views. */
  commit(bytes: Uint8Array): boolean {
    let batch;
    try {
      batch = prepare(bytes, this.views, this.bindings.drawing);
    } catch (error) {
      if (!this.surface.resync()) throw error;
      batch = prepare(this.surface.operations(), this.views, this.bindings.drawing, true);
    }
    this.validateCanvases(batch.views, this.scale);
    const { views } = this;
    const created = batch.reset || Array.from(batch.views.keys()).some((id) => !views.has(id));
    this.apply(batch);
    return created;
  }

  private validateCanvases(views: Map<number, View>, scale: number) {
    let pixels = 0;
    for (const view of views.values()) {
      if (view.kind !== 8) continue;
      const w = Math.ceil(view.frame[2] * scale),
        h = Math.ceil(view.frame[3] * scale);
      pixels += w * h;
      check(w <= 8192 && h <= 8192 && pixels * 4 <= 12 * 1024 * 1024);
    }
  }
  private apply(batch: ReturnType<typeof prepare>) {
    const before = this.views;
    this.views = batch.views;
    for (const [id, el] of this.elements) {
      if (id === 0 || !(batch.reset || batch.removed.has(id))) continue;
      this.images.watch(el, []);
      this.pagers.delete(el);
      el.remove();
      this.elements.delete(id);
      this.navigation.remove(id);
    }
    for (const id of batch.dirty) {
      if (!id) continue;
      const view = this.views.get(id);
      check(view);
      const old = this.elements.get(id);
      const name = tag(view);
      let el = old;
      if (!el || el.localName !== name) {
        el = document.createElement(name);
        el.dataset.node = String(id);
        if (el instanceof HTMLButtonElement) el.type = "button";
        if (el instanceof HTMLImageElement) el.draggable = false;
        if (old) {
          if (view.kind !== 7 && view.kind !== 8) el.append(...old.childNodes);
          old.replaceWith(el);
          this.pagers.delete(old);
          this.images.watch(old, []);
        }
        this.elements.set(id, el);
      }
      this.update(el, view, el === old ? before.get(id) : undefined);
    }
    for (const id of batch.parents) {
      const el = this.elements.get(id);
      const children = this.views.get(id)?.children;
      check(el && children);
      let at = el.firstElementChild;
      for (const child of children) {
        const next = this.elements.get(child);
        check(next);
        if (next !== at) el.insertBefore(next, at);
        at = next.nextElementSibling;
      }
    }
    for (const [el, pager] of this.pagers) {
      const id = Number(el.dataset.node);
      const first = el.firstElementChild;
      if (first instanceof HTMLElement)
        first.dir = el.closest("[dir]")?.getAttribute("dir") ?? "auto";
      if (this.views.get(id)?.stops !== before.get(id)?.stops || batch.reset) {
        pager.reset();
        this.scroll(el);
      }
    }
    for (const op of batch.text) {
      const input = this.elements.get(op.id);
      if (!input || !isField(input)) continue;
      if (op.code === 8) input.focus();
      else if (op.code === 9) input.blur();
      else if (
        op.code === 10 &&
        (op.base === 0xffffffffffffffffn || op.base === this.revisions.get(input))
      ) {
        this.revisions.set(input, op.revision);
        const pending = this.pendingEdits.get(input);
        if (pending?.guarded) pending.value = op.text;
        if (input.value !== op.text) input.value = op.text;
        input.setSelectionRange(
          Math.min(op.start, op.end),
          Math.max(op.start, op.end),
          op.start > op.end ? "backward" : "forward",
        );
      }
    }
    this.images.update();
  }
}
