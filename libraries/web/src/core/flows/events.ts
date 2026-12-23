/* oxlint-disable effect/imperative-loops, effect/avoid-try-catch, effect/prefer-effect-is -- DOM input callbacks deliver to Wasm synchronously, including pointer cancellation. */
import { arrangeTouch, type ContactPlan, hearingAround, planContact } from "./contacts";
import { isField, type ViewTree } from "./dom";
import type { Pager } from "./paging";
import { list, object, string } from "./wire";

/** Use the live field, including backward selections. JS and the DOM both
 * count UTF-16 code units. The core applies grapheme limits after composition. */
export function listen(
  tree: ViewTree,
  signal: AbortSignal,
  fail: () => void,
  press?: (event: MouseEvent, el: HTMLElement) => boolean,
) {
  const { root, surface, schedule } = tree;
  const before = tree.pendingEdits;
  // The innermost layer that hears pointers gets the contact, and the core moves
  // the dragged layers around it. Those around it that hear every move get it too.
  // Browser capture stays on the innermost one so its click is preserved.
  interface Contact {
    id: number;
    el: HTMLElement;
    captor: HTMLElement;
    handler: number;
    x: number;
    y: number;
    time: number;
    startX: number;
    startY: number;
    /** The layer it landed on is dragged or hears every move. */
    gesture: boolean;
    /** Who may have it, until that is settled. */
    plan?: ContactPlan;
    /** A layer has it until it lifts, whichever it landed on. */
    taken: boolean;
    /** The core hears nothing of it yet. */
    waits: boolean;
    /** `el` is around the layer it landed on. */
    around: boolean;
  }
  const pointers = new Set<Contact>();
  let suppressClick = false;
  const on = <K extends keyof HTMLElementEventMap>(
    type: K,
    handler: (event: HTMLElementEventMap[K]) => void,
  ) => {
    root.addEventListener(
      type,
      (event) => {
        try {
          handler(event);
        } catch {
          fail();
        }
      },
      { signal, capture: true },
    );
  };
  function edit(target: Event["target"], user: boolean) {
    if (!isField(target) || !target.isConnected || target.type === "range") return;
    const start = target.selectionStart ?? 0,
      end = target.selectionEnd ?? start;
    const selection = target.selectionDirection === "backward" ? [end, start] : [start, end];
    const old = before.get(target);
    if (user && old) {
      before.delete(target);
      const { from, to, length } = old;
      if (old.guarded && !surface.accept_edit?.(Number(target.dataset.node))) {
        target.value = old.value;
        return;
      }
      const inserted = target.value.length - length + to - from;
      if (inserted >= 0) selection.push(from, to, inserted);
    }
    const rev = surface.edit(
      Number(target.dataset.node),
      target.value,
      new Uint32Array(selection),
      tree.composing.has(target),
      user,
    );
    if (rev !== tree.revisions.get(target)) {
      tree.revisions.set(target, rev);
      schedule();
    }
  }
  on("beforeinput", ({ target }) => {
    if (isField(target) && target.type !== "range")
      before.set(target, {
        from: target.selectionStart ?? 0,
        to: target.selectionEnd ?? 0,
        length: target.value.length,
        guarded: tree.interactive && !!surface.begin_edit?.(Number(target.dataset.node)),
        value: tree.interactive ? target.value : "",
      });
  });
  on("compositionstart", ({ target }) => {
    if (isField(target)) {
      tree.composing.add(target);
      edit(target, false);
    }
  });
  on("compositionend", ({ target }) => {
    if (isField(target)) {
      tree.composing.delete(target);
      edit(target, true);
    }
  });
  function action(el: HTMLElement, name: string) {
    const id = Number(el.dataset.node);
    const props = tree.views.get(id)?.props;
    if (
      tree.elements.get(id) !== el ||
      !el.isConnected ||
      el.closest("[inert],[hidden],[disabled],[aria-disabled=true]") ||
      typeof props?.onAccessibilityAction !== "number"
    )
      return;
    if (
      (name === "increment" || name === "decrement") &&
      !list(props.accessibilityActions).some((item) => object(item).name === name)
    )
      return;
    surface.action(props.onAccessibilityAction, name);
    schedule();
  }
  on("input", ({ target }) => {
    if (target instanceof HTMLInputElement && target.type === "range") {
      const delta = target.valueAsNumber - Number(target.defaultValue);
      target.value = target.defaultValue;
      if (target.parentElement && delta)
        action(target.parentElement, delta > 0 ? "increment" : "decrement");
    } else edit(target, true);
  });
  on("select", ({ target }) => edit(target, false));
  on("selectionchange", ({ target }) => edit(target, false));
  function focus(target: Event["target"], focused: boolean) {
    if (!(target instanceof HTMLElement)) return;
    const el = target.closest<HTMLElement>("[data-node]");
    if (el && tree.interactive) action(el, focused ? "focus" : "blur");
    if (isField(target) && tree.elements.get(Number(target.dataset.node)) === target) {
      surface.focus(Number(target.dataset.node), focused);
      schedule();
    }
  }
  for (const name of ["focusin", "focusout"] as const)
    on(name, ({ target }) => focus(target, name === "focusin"));
  const dragging = new Map<number, Pager>();
  const pagerFor = (target: Element) => {
    const scroll = target.closest<HTMLElement>("[data-pager]");
    return scroll && tree.pagers.get(scroll);
  };
  on("scroll", (event) => {
    const el = event.target;
    if (!(el instanceof HTMLElement)) return;
    for (const pointer of pointers) if (el.contains(pointer.el)) send(pointer, 3);
    tree.pagers.get(el)?.sample(event.timeStamp);
    tree.scroll(el);
  });
  on("scrollend", (event) => {
    if (event.target instanceof HTMLElement) tree.pagers.get(event.target)?.end();
  });
  on("click", (event) => {
    if (!(event.target instanceof Element) || isField(event.target)) return;
    if (event.detail && (suppressClick || pagerFor(event.target)?.suppressClick)) return;
    const el = event.target.closest<HTMLElement>("[data-press]");
    if (!el || el.closest("[inert],[disabled]") || (press && !press(event, el))) return;
    surface.press(Number(el.dataset.press));
    schedule();
  });
  on("keydown", (event) => {
    const { target, key } = event;
    if (!(target instanceof HTMLElement) || event.isComposing) return;
    const range = target instanceof HTMLInputElement && target.type === "range";
    const el = range ? target.parentElement : target;
    const id = Number(el?.dataset.node);
    const props = tree.views.get(id)?.props;
    if (
      tree.interactive &&
      key.startsWith("Arrow") &&
      (props?.accessibilityRole === "radio" || props?.accessibilityRole === "adjustable") &&
      el &&
      tree.elements.get(id) === el
    ) {
      event.preventDefault();
      if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
      const next = surface.arrow?.(id, key);
      if (next !== undefined && next !== id) tree.elements.get(next)?.focus();
      schedule();
      return;
    }
    if (range) return;
    if (isField(target)) {
      if (key === "Enter" && !tree.composing.has(target)) {
        const action = string(props?.returnKey, "default");
        if (surface.submit(id, action === "default" ? "newline" : action)) event.preventDefault();
        schedule();
      }
      return;
    }
    const pager = tree.pagers.get(target);
    if (
      pager &&
      (key === "PageUp" ||
        key === "PageDown" ||
        (pager.horizontal ? ["ArrowLeft", "ArrowRight"] : ["ArrowDown", "ArrowUp"]).includes(key))
    ) {
      event.preventDefault();
      let step = key === "PageUp" || key === "ArrowLeft" || key === "ArrowUp" ? -1 : 1;
      if (pager.stops.reversed && key.startsWith("Arrow")) step *= -1;
      pager.step(step);
      return;
    }
    if (
      !(target instanceof HTMLButtonElement) &&
      target.dataset.press &&
      (key === "Enter" || key === " ")
    ) {
      event.preventDefault();
      target.click();
    }
  });
  /** A point of the page in the own pixels of `el`. */
  function local(el: HTMLElement, x: number, y: number) {
    const box = el.getBoundingClientRect();
    const transform = new DOMMatrix();
    for (let node: Node["parentElement"] = el; node && node !== root; node = node.parentElement) {
      const matrix = getComputedStyle(node).transform;
      if (matrix !== "none") transform.preMultiplySelf(new DOMMatrix(matrix));
    }
    // Locate the transformed top-left corner inside the axis-aligned DOM rect.
    transform.e =
      box.left -
      Math.min(0, transform.a * el.offsetWidth) -
      Math.min(0, transform.c * el.offsetHeight);
    transform.f =
      box.top -
      Math.min(0, transform.b * el.offsetWidth) -
      Math.min(0, transform.d * el.offsetHeight);
    return transform.inverse().transformPoint({ x, y });
  }
  /** Whether a layer still moves, or may still move, with a contact. */
  function held({ id, handler, taken, around }: Contact) {
    if (around) return !!surface.captured?.(handler);
    const claim = surface.closedContact?.(id) ?? 0;
    return claim === 2 || (!taken && (claim === 1 || !!surface.captured?.(handler)));
  }
  function send(pointer: Contact, phase: number) {
    const { id, el, captor, handler, x, y, gesture } = pointer;
    if (pointer.waits) {
      if (phase >= 2) pointers.delete(pointer);
      return;
    }
    if (
      gesture &&
      (phase === 3 || Math.max(Math.abs(x - pointer.startX), Math.abs(y - pointer.startY)) >= 10)
    )
      suppressClick = true;
    // Past that, it is the layer's around: what it landed on isn't pressed any more.
    if (pointer.around && suppressClick)
      for (const other of pointers)
        if (other.id === id && !other.gesture && !other.plan && !other.taken) send(other, 3);
    const point = local(el, x, y);
    if (!Number.isFinite(point.x + point.y)) phase = 3;
    if (gesture || pointer.plan || pointer.taken) surface.sample_time?.(pointer.time / 1000);
    const accepted = surface.pointer(
      handler,
      id,
      phase,
      phase === 3 ? 0 : point.x,
      phase === 3 ? 0 : point.y,
    );
    const layers = gesture || pointer.taken;
    if (phase >= 2 || (!accepted && !pointer.taken) || (layers && !held(pointer))) {
      pointers.delete(pointer);
      if (phase < 2 && layers) {
        suppressClick = true;
        surface.pointer(handler, id, 3, 0, 0);
      }
      if (captor.hasPointerCapture(id) && !Array.from(pointers).some((other) => other.id === id))
        captor.releasePointerCapture(id);
    }
    schedule();
  }
  function track(pointer: Contact) {
    pointers.add(pointer);
    return pointer;
  }
  /** A layer has the contact until it lifts: nothing scrolls, and nothing is pressed. */
  function take(pointer: Contact) {
    pointer.taken = suppressClick = true;
    pointer.plan = undefined;
    dragging.get(pointer.id)?.reset();
    dragging.delete(pointer.id);
  }
  function moved(pointer: Contact) {
    const { plan, id, startX, startY, x, y } = pointer;
    if (!plan) return send(pointer, 1);
    const dx = x - startX;
    const dy = y - startY;
    let verdict = plan.verdict(dx, dy);
    // The layer it landed on sees it move, unless a scroll view in it may have it.
    if (verdict === "layers" || (verdict === "undecided" && !plan.inside)) {
      if (pointer.waits) {
        pointer.waits = false;
        send({ ...pointer, x: startX, y: startY }, 0);
      }
      send(pointer, 1);
      if (!pointers.has(pointer)) return;
      const claim = surface.closedContact?.(id);
      if (claim === 2) return take(pointer);
      if (verdict === "layers" && claim !== 1) verdict = plan.scrolling(dx, dy);
    }
    if (verdict === "undecided" || verdict === "layers") return;
    pointer.plan = undefined;
    if (typeof verdict === "number") {
      let el: Node["parentElement"] = pointer.el;
      while (el && Number(el.dataset.pointer ?? NaN) !== verdict) el = el.parentElement;
      if (el) {
        const from = local(el, startX, startY);
        const at = local(el, x, y);
        surface.sample_time?.(pointer.time / 1000);
        if (surface.handOver?.(verdict, id, new Float64Array([from.x, from.y, at.x, at.y]))) {
          pointer.el = el;
          pointer.handler = verdict;
          pointer.waits = false;
          take(pointer);
          schedule();
          return;
        }
      }
    }
    if (plan.inside) send(pointer, 3);
  }
  on("pointerdown", (event) => {
    const { target, pointerId: id, clientX: x, clientY: y } = event;
    if (!(target instanceof Element) || event.button !== 0) return;
    // A field is like a button until it has the focus, which a mouse gives it as it lands.
    const field = isField(target);
    if (field && (event.pointerType === "mouse" || target.matches(":focus,[type=range]"))) return;
    // Another finger's tap says nothing about the contact in progress.
    if (event.isPrimary) suppressClick = false;
    const pager = pagerFor(target);
    const el = target.closest<HTMLElement>("[data-pointer]");
    if (pager && event.isPrimary && !(el && pager.element.contains(el))) {
      pager.pointer(event);
      dragging.set(id, pager);
    }
    if (!el || el.closest("[disabled],[inert]")) return;
    const handler = Number(el.dataset.pointer);
    const captured = surface.captured?.(handler);
    if (captured) return;
    // A field and a link have a press of their own.
    const link = target.closest<HTMLElement>("[data-press]");
    const own = field ? target : link?.localName === "span" ? link : undefined;
    const plan = planContact(tree, target, el, !!own);
    const around = tree.interactive ? hearingAround(tree, el) : [];
    const alone = own && !plan && captured === undefined;
    if (alone && !around.length) return;
    const captor = own ?? el;
    const contact = { id, captor, taken: false, time: event.timeStamp, startX: x, startY: y };
    const pointer: Contact = {
      ...contact,
      el,
      handler,
      gesture: captured !== undefined,
      plan,
      waits: plan?.waits === true,
      around: false,
      x,
      y,
    };
    // A pager captures the contact itself once it moves with it.
    if (
      event.isTrusted &&
      !dragging.has(id) &&
      (pointer.gesture || pointer.plan || event.pointerType !== "mouse")
    )
      captor.setPointerCapture(id);
    // The core keeps the last one it hears of as where the contact landed.
    for (const outer of around) {
      const other = { ...pointer, el: outer, handler: Number(outer.dataset.pointer) };
      send(track({ ...other, gesture: true, plan: undefined, waits: false, around: true }), 0);
    }
    if (alone) return;
    send(track(pointer), 0);
    if (plan && !plan.waits && surface.closedContact?.(id) === 2) take(pointer);
  });
  for (const type of ["pointermove", "pointerup", "pointercancel", "lostpointercapture"] as const)
    on(type, (event) => {
      for (const pointer of pointers) {
        if (
          pointer.id !== event.pointerId ||
          (type === "lostpointercapture" && event.target !== pointer.captor)
        )
          continue;
        pointer.time = Math.max(pointer.time, event.timeStamp);
        pointer.x = event.clientX;
        pointer.y = event.clientY;
        if (type === "pointermove") moved(pointer);
        else send(pointer, type === "pointerup" ? 2 : 3);
      }
      const pager = dragging.get(event.pointerId);
      if (!pager || (type === "lostpointercapture" && event.target !== pager.element)) return;
      pager.pointer(event);
      if (type !== "pointermove") dragging.delete(event.pointerId);
      else if (pager.suppressClick)
        for (const pointer of pointers) if (pointer.id === event.pointerId) send(pointer, 3);
    });
  on("pointerleave", (event) => {
    if (event.target === root) {
      for (const pointer of pointers) if (pointer.id === event.pointerId) send(pointer, 3);
      dragging.get(event.pointerId)?.reset();
      dragging.delete(event.pointerId);
    }
  });
  // Once the browser scrolls, it cancels the contact for good. So where a layer takes over at an
  // end of the content, the first movement past that end must not start a scroll.
  const guards = new Map<HTMLElement, AbortController>();
  function guard(event: TouchEvent) {
    const [touch, second] = event.touches;
    if (!touch || second || !event.cancelable) return;
    for (const { taken, plan, startX, startY } of pointers)
      if (
        taken ||
        typeof plan?.scrolling(touch.clientX - startX, touch.clientY - startY) === "number"
      )
        event.preventDefault();
  }
  function arrange() {
    const around = arrangeTouch(tree);
    for (const [el, off] of guards)
      if (!around.has(el)) {
        off.abort();
        guards.delete(el);
      }
    for (const el of around)
      if (!guards.has(el)) {
        const off = new AbortController();
        guards.set(el, off);
        el.addEventListener("touchmove", guard, { passive: false, signal: off.signal });
      }
  }
  function cancel() {
    for (const pointer of pointers) send(pointer, 3);
    for (const pager of dragging.values()) pager.reset();
    dragging.clear();
  }
  signal.addEventListener(
    "abort",
    () => {
      // The flow is leaving, which the core hears for itself. A cancelled drag would change its answers.
      pointers.clear();
      cancel();
    },
    { once: true },
  );
  return {
    cancel,
    /** Settles beforehand which movements the browser scrolls with, after a frame. */
    arrange,
    focus() {
      const shadow = root.getRootNode();
      if (
        shadow instanceof ShadowRoot &&
        shadow.activeElement &&
        root.contains(shadow.activeElement)
      )
        focus(shadow.activeElement, true);
    },
    reconcile() {
      for (const pointer of pointers) {
        const { el, handler, gesture, taken } = pointer;
        if (
          !el.isConnected ||
          el.closest("[inert],[disabled],[hidden]") ||
          Number(el.dataset.pointer) !== handler ||
          ((gesture || taken) && !held(pointer))
        )
          send(pointer, 3);
      }
    },
  };
}
