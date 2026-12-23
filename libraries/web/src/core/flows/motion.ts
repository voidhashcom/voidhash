/* oxlint-disable effect/imperative-loops -- Integrate the navigation spring in bounded steps, in front-to-back order. */
import type { View } from "./batch";
import { list, number, object, string, type Props } from "./wire";

interface Progress {
  value: number;
  velocity: number;
  time: number;
  start: number;
  closing: boolean;
  acknowledged: boolean;
}

function advance(p: Progress, destination: number, props: Props, time: number, instant: boolean) {
  if (p.value === destination && !p.velocity) {
    p.time = time;
    return false;
  }
  const spring = object(object(props.transitionSpec)[p.closing ? "close" : "open"]);
  const stiffness = number(spring.stiffness, p.closing ? 1100 : 1000);
  const damping = number(spring.damping, p.closing ? 98 : 500);
  const mass = number(spring.mass, 3);
  let dt = Math.min(0.064, (time - p.time) / 1000);
  p.time = time;
  // The surface expires a closing screen after 1.5 s, including a stalled frame.
  if (!instant && time - p.start < 1450 && mass > 0) {
    while (dt > 0) {
      const step = Math.min(dt, 1 / 240);
      p.velocity += ((stiffness * (destination - p.value) - damping * p.velocity) * step) / mass;
      p.value += p.velocity * step;
      dt -= step;
    }
    if (
      Number.isFinite(p.value) &&
      (Math.abs(p.value - destination) >= 0.001 || Math.abs(p.velocity) >= 0.001)
    )
      return true;
  }
  p.value = destination;
  p.velocity = 0;
  return false;
}

/** Screens move independently of the layer transforms already sampled by the core. */
export class Navigation {
  private readonly stacks = new Set<number>();
  private readonly screens = new Map<number, Progress>();
  private initial = true;

  constructor(private readonly closed: (id: number) => void) {}

  remove(id: number) {
    this.stacks.delete(id);
    const p = this.screens.get(id);
    if (p?.closing && !p.acknowledged) this.closed(id);
    this.screens.delete(id);
  }

  mount(id: number) {
    this.stacks.add(id);
  }

  tick(
    views: Map<number, View>,
    elements: Map<number, HTMLElement>,
    time: number,
    reduce: boolean,
  ) {
    let moving = false;
    for (const id of this.stacks) {
      const children = views.get(id)?.children ?? [];
      let cover = 0,
        front = true;
      for (let i = children.length - 1; i >= 0; i--) {
        const screen = children[i];
        if (screen === undefined) continue;
        const view = views.get(screen);
        if (view?.kind !== 11) continue;
        const el = elements.get(view.id);
        if (!el) continue;
        const props = view.props;
        const motion = string(props.motion, "slide");
        const sheet = motion === "sheet" || motion === "modal";
        const stack = view.children.find((child) => views.get(child)?.kind === 10);
        const child = stack !== undefined ? elements.get(stack) : undefined;
        const height = view.frame[3];
        const snaps = list(props.snapPoints);
        const detent = (index: number) =>
          snaps[index] === "auto" && height && stack !== undefined
            ? Math.min(1, (views.get(stack)?.frame[3] ?? height) / height)
            : number(snaps[index], 1);
        const rest = sheet ? detent(number(props.initialSnapIndex)) : 1;
        const closing = !!props.closing;
        let p = this.screens.get(view.id);
        if (!p) {
          const entered = this.initial || (i === 0 && props.presentation === "card") || closing;
          p = {
            value: entered ? rest : 0,
            velocity: 0,
            start: time,
            time,
            closing,
            acknowledged: false,
          };
          this.screens.set(view.id, p);
        } else if (p.closing !== closing) {
          p.start = p.time = time;
          p.closing = closing;
          p.acknowledged = false;
        }
        const running = advance(
          p,
          closing ? 0 : rest,
          props,
          time,
          reduce || motion === "none" || !!props.hidden,
        );
        moving ||= running;
        el.hidden = !!props.hidden || (closing && !running);
        el.inert = !front || closing || !!props.accessibilityElementsHidden;
        if (el.hidden) {
          if (closing && !p.acknowledged) {
            p.acknowledged = true;
            this.closed(view.id);
          }
          continue;
        }
        if (!closing) front = false;
        if (motion === "slide") {
          const offset =
            (props.layoutDirection === "rtl" ? -1 : 1) *
            view.frame[2] *
            (1 - p.value - (reduce ? 0 : 0.3 * cover));
          el.style.translate = offset ? offset + "px" : "";
        } else if (motion === "fade" || motion === "dialog") {
          const layer = (motion === "dialog" && child) || el;
          layer.style.opacity = String(p.value * number(props.opacity, 1));
        } else if (sheet && child) {
          child.style.translate = "0 " + height * (1 - p.value) + "px";
          const dim = motion === "sheet" ? 0.4 * Math.min(1, p.value / detent(0)) : 0.3 * p.value;
          el.style.backgroundColor = "rgb(0 0 0 / " + dim + ")";
        }
        cover = sheet || motion === "dialog" ? 0 : p.value;
      }
    }
    this.initial = false;
    return moving;
  }
}
