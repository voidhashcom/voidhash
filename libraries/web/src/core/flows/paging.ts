/* oxlint-disable effect/imperative-loops, effect/prefer-effect-is -- Validate the flat, alternating key and offset pairs in a version 3 batch. */
import { check, list, type Value } from "./wire";

/** Thresholds and physical geometry come from the layout that produced the batch. */
export function pageStops(value: Value) {
  const values = list(value).map((v) => {
    check(typeof v === "number" && Number.isFinite(v));
    return v;
  });
  const [distance, speed, slop, maximum, reversed] = values;
  check(values.length >= 7 && values.length <= 205 && values.length % 2 === 1);
  check(
    distance &&
      distance > 0 &&
      speed &&
      speed > 0 &&
      slop &&
      slop > 0 &&
      maximum !== undefined &&
      maximum >= 0 &&
      (reversed === 0 || reversed === 1),
  );
  const pages: { key: number; offset: number }[] = [];
  for (let i = 5; i < values.length; i += 2) {
    const key = values[i],
      offset = values[i + 1];
    check(
      key &&
        (key | 0) === key &&
        !pages.some((p) => p.key === key) &&
        offset !== undefined &&
        offset >= 0 &&
        offset <= maximum &&
        offset > (pages.at(-1)?.offset ?? -1),
    );
    pages.push({ key, offset });
  }
  return { distance, speed, slop, maximum, reversed, pages };
}

type Stops = ReturnType<typeof pageStops>;

/** The browser scrolls the content. Snap to at most one neighbour, preserving
 * the last settled key across reordering and interruptions. */
export class Pager {
  private index: number;
  private target?: number;
  private previous?: { offset: number; time: number };
  private velocity = 0;
  private drag?: { id: number; start: number; across: number; offset: number; locked: boolean };
  suppressClick = false;

  constructor(
    readonly element: HTMLElement,
    readonly stops: Stops,
    readonly horizontal: boolean,
    key?: number,
    private readonly onSettled?: () => void,
  ) {
    this.index = Math.max(
      0,
      stops.pages.findIndex((p) => p.key === key),
    );
  }

  get key() {
    return this.stops.pages[this.index]?.key;
  }

  private physical(offset: number) {
    return this.stops.reversed ? this.stops.maximum - offset : offset;
  }

  get offset() {
    return this.physical(this.horizontal ? this.element.scrollLeft : this.element.scrollTop);
  }

  private scroll(offset: number, smooth: boolean) {
    const value = this.physical(offset);
    this.element.scrollTo({
      left: this.horizontal ? value : 0,
      top: this.horizontal ? 0 : value,
      behavior:
        smooth && !matchMedia("(prefers-reduced-motion: reduce)").matches ? "smooth" : "instant",
    });
  }

  private settle(index: number, smooth = true) {
    const page = this.stops.pages[index];
    check(page);
    this.target = index;
    this.previous = undefined;
    this.velocity = 0;
    this.scroll(page.offset, smooth);
    this.finish();
  }
  private finish() {
    if (this.target === undefined) return;
    const page = this.stops.pages[this.target];
    check(page);
    if (Math.abs(this.offset - page.offset) > 0.5) return;
    const changed = this.index !== this.target;
    this.index = this.target;
    this.target = undefined;
    if (changed) this.onSettled?.();
    if (changed) this.element.dispatchEvent(new CustomEvent("vhpagesettled", { detail: page.key }));
  }
  reset() {
    if (this.drag && this.element.hasPointerCapture(this.drag.id))
      this.element.releasePointerCapture(this.drag.id);
    this.drag = undefined;
    this.settle(this.index, false);
  }
  step(direction: number) {
    this.settle(Math.max(0, Math.min(this.stops.pages.length - 1, this.index + direction)));
  }
  sample(time: number) {
    if (this.target !== undefined || this.drag) return;
    const offset = this.offset;
    if (this.previous && time > this.previous.time)
      this.velocity = (1000 * (offset - this.previous.offset)) / (time - this.previous.time);
    this.previous = { offset, time };
  }
  end() {
    if (this.drag) return;
    if (this.target !== undefined) {
      this.finish();
      if (this.target === undefined) return;
    }
    const page = this.stops.pages[this.index];
    check(page);
    const delta = this.offset - page.offset;
    const direction =
      Math.abs(delta) >= this.stops.distance
        ? delta
        : Math.abs(this.velocity) >= this.stops.speed && delta * this.velocity >= 0
          ? this.velocity
          : 0;
    this.step(Math.sign(direction));
  }
  pointer(e: PointerEvent) {
    const along = this.horizontal ? e.clientX : e.clientY;
    const across = this.horizontal ? e.clientY : e.clientX;
    if (e.type === "pointerdown") {
      this.suppressClick = false;
      this.target = undefined;
      this.previous = undefined;
      this.velocity = 0;
      this.drag = { id: e.pointerId, start: along, across, offset: this.offset, locked: false };
      return;
    }
    const drag = this.drag;
    if (!drag || drag.id !== e.pointerId) return;
    if (e.type !== "pointermove") {
      this.drag = undefined;
      if (drag.locked && e.type !== "pointerup") this.reset();
      else if (
        drag.locked ||
        Math.abs(this.offset - (this.stops.pages[this.index]?.offset ?? 0)) > 0.5
      ) {
        if (this.previous && e.timeStamp - this.previous.time > 100) this.velocity = 0;
        this.end();
      }
      return;
    }
    const delta = (drag.start - along) * (this.stops.reversed ? -1 : 1);
    if (!drag.locked) {
      if (Math.max(Math.abs(delta), Math.abs(across - drag.across)) < this.stops.slop) return;
      if (Math.abs(delta) <= Math.abs(across - drag.across)) {
        this.drag = undefined;
        return;
      }
      this.element.setPointerCapture(e.pointerId);
      this.suppressClick = drag.locked = true;
    }
    const offset = Math.min(this.stops.maximum, Math.max(0, drag.offset + delta));
    if (this.previous && e.timeStamp > this.previous.time)
      this.velocity = (1000 * (offset - this.previous.offset)) / (e.timeStamp - this.previous.time);
    this.previous = { offset, time: e.timeStamp };
    this.scroll(offset, false);
  }
}
