/* oxlint-disable effect/imperative-loops, effect/prefer-match-over-switch -- Preflight the wire opcodes in order before applying any DOM changes. */
import type { Bindings } from "#flow-runtime";
import { readDrawing, type Drawing } from "./drawing";
import { pageStops } from "./paging";
import { check, isObject, Reader, type Props } from "./wire";

export type Frame = [number, number, number, number];
export interface View {
  id: number;
  kind: number;
  props: Props;
  frame: Frame;
  children: number[];
  drawing?: Drawing;
  stops?: ReturnType<typeof pageStops>;
}

type TextOp =
  | { code: 8 | 9; id: number }
  | {
      code: 10;
      id: number;
      base: bigint;
      revision: bigint;
      start: number;
      end: number;
      text: string;
    };

export interface Batch {
  views: Map<number, View>;
  dirty: Set<number>;
  parents: Set<number>;
  removed: Set<number>;
  text: TextOp[];
  reset: boolean;
}

function view(id: number, kind: number): View {
  return { id, kind, props: {}, frame: [0, 0, 0, 0], children: [] };
}

/** Preflight the complete tree and the text commands before touching live controls. */
export function prepare(
  bytes: Uint8Array,
  current: Map<number, View>,
  validate: Bindings["drawing"],
  snapshot = false,
): Batch {
  const r = new Reader(bytes);
  check(r.u32() === 0x4f564856);
  const version = r.u16();
  check((version === 1 || version === 2 || version === 3 || version === 4) && r.u16() === 0);
  const count = r.u32();
  check(count > 0 && count <= r.remaining / 5);
  const reset = r.bytes[r.at] === 1;
  check(!snapshot || reset);
  const views = reset ? new Map([[0, view(0, 1)]]) : new Map(current);
  const dirty = new Set<number>(),
    parents = new Set<number>(),
    removed = new Set<number>(),
    unplaced = new Set<number>();
  const text: TextOp[] = [];
  let extended = false,
    paging = false,
    haptic = false;
  for (let i = 0; i < count; i++) {
    const code = r.u8();
    const op = new Reader(r.take());
    if (code === 1) {
      check(i === 0);
      continue;
    }
    if (code === 11) {
      // Haptics are optional. Validate the final command and stay silent on web.
      const effect = op.u8();
      check(!op.remaining && effect >= 1 && effect <= 6 && i === count - 1);
      haptic = true;
      continue;
    }
    const id = op.u32() | 0;
    if (code === 2) {
      const kind = op.u8();
      check(!views.has(id) && kind >= 1 && kind <= 11);
      views.set(id, view(id, kind));
      unplaced.add(id);
      dirty.add(id);
      continue;
    }
    const previous = views.get(id);
    check(previous);
    if (code === 6) {
      check(id !== 0);
      views.delete(id);
      removed.add(id);
      unplaced.delete(id);
      dirty.delete(id);
      parents.delete(id);
      continue;
    }
    if (code === 8 || code === 9 || code === 10) {
      check(previous.kind === 9);
      if (code === 10) {
        const base = op.u64(),
          revision = op.u64(),
          start = op.u32(),
          end = op.u32(),
          value = op.text();
        check(start <= value.length && end <= value.length);
        text.push({ code, id, base, revision, start, end, text: value });
      } else text.push({ code, id });
      continue;
    }
    const next = { ...previous };
    switch (code) {
      case 3: {
        const patch = op.value();
        check(isObject(patch));
        if (Object.hasOwn(patch, "pageStops")) {
          check(next.kind === 5);
          paging = true;
          next.stops = patch.pageStops === null ? undefined : pageStops(patch.pageStops);
        }
        next.props = { ...previous.props, ...patch };
        for (const [key, value] of Object.entries(patch)) if (value == null) delete next.props[key];
        break;
      }
      case 4: {
        next.frame = [op.f32(), op.f32(), op.f32(), op.f32()];
        check(next.frame.every(Number.isFinite) && next.frame[2] >= 0 && next.frame[3] >= 0);
        unplaced.delete(id);
        break;
      }
      case 5:
        next.children = op.array(() => op.u32() | 0);
        parents.add(id);
        break;
      case 7:
        check(next.kind === 8);
        next.drawing = readDrawing(op, validate, previous.drawing);
        extended ||= next.drawing.bytes[0] === 0;
        break;
      default:
        throw new DOMException("Unsupported view operation");
    }
    dirty.add(id);
    views.set(id, next);
  }
  check(!r.remaining && !unplaced.size && version === (haptic ? 4 : paging ? 3 : extended ? 2 : 1));
  if (reset || parents.size || removed.size || current.size !== views.size) {
    const stack = [0],
      seen = new Set<number>();
    while (stack.length) {
      const id = stack.pop();
      check(id !== undefined);
      const node = views.get(id);
      check(node && !seen.has(id));
      seen.add(id);
      for (const child of node.children) stack.push(child);
    }
    check(seen.size === views.size);
  }
  for (const id of dirty) {
    const node = views.get(id);
    check(node);
    // A hidden external layer has no renderer until its first visible frame.
    if (node.kind === 8 && node.props.renderer !== "vh.canvas")
      check(
        node.props.renderer === undefined &&
          node.props.hidden === true &&
          !node.frame[2] &&
          !node.frame[3],
      );
  }
  return { views, dirty, parents, removed, text, reset };
}
