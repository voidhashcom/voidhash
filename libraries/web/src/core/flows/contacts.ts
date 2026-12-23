/* oxlint-disable effect/imperative-loops -- Pointer input is settled synchronously, between two browser events. */
import type { WebSurface } from "#flow-runtime";
import type { ViewTree } from "./dom";

/** The dragged layer a contact on a scroll view may go to, as the core answers it. */
export interface DragAround {
  /** The `onPointer` handler of the layer's view. */
  readonly handler: number;
  /** It takes the contact before the scroll view does. */
  readonly first: boolean;
  /** The ends of the content at which it takes over. */
  readonly start: boolean;
  readonly end: boolean;
}

export interface Scroll {
  readonly horizontal: boolean;
  /** It lies between the point and the layer that hears the contact. */
  readonly inside: boolean;
  /** Its content was at that end as the contact landed. Content that fits is at both. */
  readonly atStart: boolean;
  readonly atEnd: boolean;
  readonly around?: DragAround;
}

/** `layers`: the core decides which layer moves. A number is the layer that takes it from a scroll view. */
export type Verdict = "undecided" | "layers" | "scroll" | number;

/** How far a contact moves before anything is decided, as in the core. */
const SLOP = 10;
const along = (s: Scroll, dx: number, dy: number) =>
  s.horizontal ? Math.abs(dx) > Math.abs(dy) : Math.abs(dy) > Math.abs(dx);

/**
 * Who gets a contact that scroll views and dragged layers may both move with (the component
 * model's "Who owns a contact"): what a host settles itself, from what it saw as the contact
 * landed. The core decides between the layers.
 */
export class ContactPlan {
  /** Whether the core waits for what is under the contact to say if it wants it. */
  readonly inside: boolean;

  /** What is under it comes first: the core hears nothing yet. */
  readonly waits: boolean;

  /**
   * `scrolls` are those the contact landed in, innermost first. A layer takes it as it is `landing`.
   * What it landed on has a press of its `own`, which the layer around it doesn't show.
   */
  constructor(
    private readonly scrolls: readonly Scroll[],
    landing = false,
    own = false,
  ) {
    this.inside = own || scrolls.some((s) => s.inside);
    this.waits = own || (landing && this.inside);
  }

  verdict(dx: number, dy: number): Verdict {
    if (Math.max(Math.abs(dx), Math.abs(dy)) < SLOP) return "undecided";
    // A scroll view between the point and the layer that hears the contact has what moves along
    // it before that layer does.
    return this.scrolls.some((s) => s.inside && along(s, dx, dy))
      ? this.scrolling(dx, dy)
      : "layers";
  }

  /**
   * Who has it when no layer the core knows takes it: from the inside out, the first scroll view
   * along the movement that can still scroll that way, or the layer around one that can't.
   */
  scrolling(dx: number, dy: number): Verdict {
    for (const s of this.scrolls) {
      if (!along(s, dx, dy)) continue;
      if (s.around?.first) return s.around.handler;
      // Moving the content's start further in shows what is before it: past the start.
      const pastStart = (s.horizontal ? dx : dy) > 0;
      if (!(pastStart ? s.atStart : s.atEnd)) return "scroll";
      // Without a layer around it, the scroll view around it comes next.
      if (s.around)
        return (pastStart ? s.around.start : s.around.end) ? s.around.handler : "scroll";
    }
    return "scroll";
  }
}

const HORIZONTAL = 1;
const VERTICAL = 2;
const EVERY = 4;
/** A dragged layer takes the contact as it lands. */
const LANDING = 8;

function dragAround(surface: WebSurface, id: number) {
  const [handler, first, start, end] = surface.dragAround?.(id) ?? [];
  return handler === undefined
    ? undefined
    : { handler, first: first === 1, start: start === 1, end: end === 1 };
}

/** The layers around `landed` that hear every move, whichever layer moves with it. */
export function hearingAround({ root, surface }: ViewTree, landed: HTMLElement) {
  const around: HTMLElement[] = [];
  for (let el = landed.parentElement; el && el !== root; el = el.parentElement) {
    const { pointer, node } = el.dataset;
    if (!pointer || surface.captured?.(Number(pointer)) !== false) continue;
    if (!surface.contactAxes || surface.contactAxes(Number(node)) & EVERY) around.push(el);
  }
  return around;
}

/** What a contact landing on `target` may move, with `landed` hearing it; nothing when no layer moves with it. */
export function planContact(
  { root, surface }: ViewTree,
  target: Element,
  landed: HTMLElement,
  own = false,
) {
  const axes = surface.contactAxes?.(Number(landed.dataset.node)) ?? 0;
  if (axes & EVERY) return undefined;
  const scrolls: Scroll[] = [];
  let inside = true;
  for (let el: Node["parentElement"] | Element = target; el && el !== root; el = el.parentElement) {
    if (el === landed) inside = false;
    if (!(el instanceof HTMLElement) || !el.dataset.scroll) continue;
    const horizontal = el.dataset.scroll === "x";
    const range = horizontal ? el.scrollWidth - el.clientWidth : el.scrollHeight - el.clientHeight;
    // Right to left, the browser counts from the right end, in negative numbers.
    const at = horizontal
      ? el.scrollLeft + (getComputedStyle(el).direction === "rtl" ? range : 0)
      : el.scrollTop;
    scrolls.push({
      horizontal,
      inside,
      atStart: at < 1,
      atEnd: at > range - 1,
      around: dragAround(surface, Number(el.dataset.node)),
    });
  }
  return axes || scrolls.some((s) => s.around)
    ? new ContactPlan(scrolls, (axes & LANDING) > 0, own)
    : undefined;
}

/**
 * Tells the browser which movements it may scroll with, which it reads as a contact lands. A
 * layer that goes first takes its axis from the scroll views in it for as long as it does.
 * Returns the scroll views a layer may take over from at an end of their content.
 */
export function arrangeTouch(tree: ViewTree): Set<HTMLElement> {
  const { surface } = tree;
  const guarded = new Set<HTMLElement>();
  if (!surface.captured || !surface.contactAxes) return guarded;
  const hearing: [HTMLElement, number, boolean][] = [];
  let dragged = false;
  for (const [id, el] of tree.elements) {
    const { pointer, scroll } = el.dataset;
    if (!pointer && !scroll) continue;
    const gesture = !!pointer && surface.captured(Number(pointer)) !== undefined;
    dragged ||= gesture;
    hearing.push([el, id, gesture]);
  }
  for (const [el, id, gesture] of hearing) {
    const axes = dragged ? surface.contactAxes(id) : 0;
    if (dragged && el.dataset.scroll && surface.dragAround?.(id)) guarded.add(el);
    if (gesture) el.style.userSelect = "none";
    const pager = el.dataset.pager && (el.dataset.scroll === "x" ? HORIZONTAL : VERTICAL);
    const taken = (axes & ~LANDING) | (pager || 0);
    if (taken || gesture) {
      const pans =
        axes & EVERY ? [] : [!(taken & HORIZONTAL) && "pan-x", !(taken & VERTICAL) && "pan-y"];
      el.style.touchAction = [...pans, "pinch-zoom"].filter(Boolean).join(" ");
      tree.arranged.add(el);
    } else if (tree.arranged.delete(el)) el.style.touchAction = "";
  }
  return guarded;
}
