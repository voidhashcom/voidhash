/* oxlint-disable effect/prefer-option-over-null, effect/imperative-loops -- Hit testing walks just the target's ancestors, including transforms and clipping. */
import type { ViewTree } from "./dom";
import type { FlowQuote } from "./index";

/** A trusted click is the completed press. Capture the target and price at
 * down, then clear the privilege on the next frame even if no request came. */
export function activation(
  tree: ViewTree,
  signal: AbortSignal,
  revision: () => string,
  usable: () => boolean,
) {
  const { root } = tree;
  let down:
    | {
        el: HTMLElement;
        handler?: string;
        text: string;
        revision: string;
        pointer?: number;
        x: number;
        y: number;
      }
    | undefined;
  let completed: string | undefined;
  const cancel = () => {
    down = undefined;
    completed = undefined;
  };
  const button = (target: EventTarget | null) =>
    target instanceof Element ? target.closest<HTMLElement>("[data-press]") : undefined;
  function visible(el: HTMLElement, x: number, y: number) {
    if (
      !usable() ||
      document.hidden ||
      !document.hasFocus() ||
      el.closest("[inert],[hidden],[disabled],[aria-disabled=true],[aria-hidden=true]")
    )
      return false;
    const owner = el.getRootNode();
    if (!(owner instanceof ShadowRoot) || !el.contains(owner.elementFromPoint(x, y))) return false;
    for (let node: HTMLElement | null = el; node; node = node.parentElement) {
      const css = getComputedStyle(node);
      if (css.visibility !== "visible" || Number(css.opacity) === 0) return false;
    }
    return true;
  }
  root.addEventListener(
    "pointerdown",
    (event) => {
      // The first click is already queued in the runtime. A second pointer
      // must neither replace its activation nor erase it before the frame.
      down = undefined;
      if (completed) return;
      const el = button(event.target);
      if (
        !event.isTrusted ||
        !event.isPrimary ||
        event.button ||
        !el ||
        !visible(el, event.clientX, event.clientY)
      )
        return;
      down = {
        el,
        handler: el.dataset.press,
        text: el.textContent,
        revision: revision(),
        pointer: event.pointerId,
        x: event.clientX,
        y: event.clientY,
      };
    },
    { capture: true, signal },
  );
  root.addEventListener(
    "pointermove",
    (event) => {
      if (
        down &&
        down.pointer === event.pointerId &&
        Math.hypot(event.clientX - down.x, event.clientY - down.y) > 10
      )
        down = undefined;
    },
    { capture: true, signal },
  );
  root.addEventListener(
    "pointercancel",
    (event) => {
      if (down?.pointer === event.pointerId) down = undefined;
    },
    { capture: true, signal },
  );
  root.addEventListener(
    "keydown",
    (event) => {
      if (!event.isTrusted || (event.key !== "Enter" && event.key !== " ")) return;
      if (event.repeat) {
        event.preventDefault();
        return;
      }
      const el = button(event.target);
      if (el)
        down = {
          el,
          handler: el.dataset.press,
          text: el.textContent,
          revision: revision(),
          x: 0,
          y: 0,
        };
    },
    { capture: true, signal },
  );
  return {
    cancel,
    press(this: void, event: MouseEvent, el: HTMLElement) {
      const start = down;
      down = undefined;
      if (!(el instanceof HTMLButtonElement) || (el.role && el.role !== "button")) return true;
      if (
        completed ||
        !event.isTrusted ||
        event.button ||
        (event.detail > 0 && start?.pointer === undefined) ||
        (start &&
          (el !== start.el ||
            start.text !== el.textContent ||
            start.handler !== el.dataset.press ||
            start.revision !== revision()))
      )
        return false;
      const rect = el.getBoundingClientRect();
      if (
        !visible(
          el,
          event.detail ? event.clientX : rect.left + rect.width / 2,
          event.detail ? event.clientY : rect.top + rect.height / 2,
        )
      )
        return false;
      completed = revision();
      return true;
    },
    consume() {
      const valid = completed === revision() && usable() && !document.hidden && document.hasFocus();
      completed = undefined;
      return valid;
    },
  };
}

/** Letters of the scripts that write spaces between words, and digits. */
const inWord = /[\p{Script=Latin}\p{Script=Greek}\p{Script=Cyrillic}\p{N}]/u;

/** Whether `text` says `part`, on its own or within a sentence, and not as a piece of a longer
 * word or number: `$5` is not in `$5.99`, nor `year` in `yearly`. */
function says(text: string, part: string | undefined) {
  if (!part) return false;
  for (let at = text.indexOf(part); at >= 0; at = text.indexOf(part, at + 1)) {
    const end = at + part.length;
    const cut = (edge: number) =>
      (inWord.test(text.slice(edge - 1, edge)) && inWord.test(text.slice(edge, edge + 1))) ||
      /\p{N}[.,]\p{N}/u.test(text.slice(edge - 1, edge + 2)) ||
      /\p{N}[.,]\p{N}/u.test(text.slice(Math.max(edge - 2, 0), edge + 1));
    if (!cut(at) && !cut(end)) return true;
  }
  return false;
}

/** If the page cannot demonstrate what the purchase costs, require another trusted activation on
 * a host-owned summary before quoting again. The page has to say the terms, or the price and how
 * often it is paid; before a free trial also how long that is, and without the terms also what a
 * paid introduction costs and how long it lasts. A sentence of the author's may hold any of them.
 * The words of the flow's own button are its author's, so they are not looked for. */
export async function reviewOrder(root: HTMLElement, signal: AbortSignal, quote: FlowQuote) {
  const shadow = root.getRootNode();
  if (signal.aborted || !(shadow instanceof ShadowRoot)) return false;
  const texts = Array.from(root.querySelectorAll<HTMLElement>("[data-node]"))
    .filter((field) => {
      // A layer that holds others says nothing itself.
      if (field.querySelector("[data-node]") || field.closest("[hidden],[aria-hidden=true]"))
        return false;
      const rect = field.getBoundingClientRect();
      if (
        rect.width <= 0 ||
        rect.height <= 0 ||
        field.offsetWidth < field.scrollWidth ||
        field.offsetHeight < field.scrollHeight ||
        rect.top < 0 ||
        rect.left < 0 ||
        rect.bottom > innerHeight ||
        rect.right > innerWidth
      )
        return false;
      const hit = shadow.elementFromPoint(rect.left + rect.width / 2, rect.top + rect.height / 2);
      return field.contains(hit) || !!hit?.contains(field);
    })
    .map((field) => field.textContent);
  const shown = (part: string | undefined) => texts.some((text) => says(text, part));
  const whole =
    shown(quote.terms) ||
    (shown(quote.price) &&
      (!quote.period || shown(quote.period)) &&
      (!quote.introPrice || (shown(quote.introPrice) && shown(quote.introPeriod))));
  if (whole && (!quote.trialPeriod || shown(quote.trialPeriod))) return true;

  return new Promise<boolean>((resolve) => {
    const review = document.createElement("dialog");
    review.setAttribute("aria-label", quote.title);
    review.style.cssText =
      "width:min(90%,420px);height:auto;margin:auto;padding:20px;overflow:auto;max-height:90%";
    for (const text of [quote.title, quote.price, quote.trialPeriod, quote.terms]) {
      if (!text) continue;
      const line = document.createElement("p");
      line.textContent = text;
      review.append(line);
    }
    const confirm = document.createElement("button");
    const cancel = document.createElement("button");
    confirm.textContent = quote.button;
    cancel.textContent = "Cancel";
    review.append(cancel, confirm);
    function finish(accepted: boolean) {
      signal.removeEventListener("abort", stop);
      review.close();
      review.remove();
      resolve(accepted);
    }
    function stop() {
      finish(false);
    }
    cancel.onclick = stop;
    review.oncancel = stop;
    confirm.onclick = (event) => {
      if (
        event.isTrusted &&
        !document.hidden &&
        document.hasFocus() &&
        (event.detail === 0 || shadow.elementFromPoint(event.clientX, event.clientY) === confirm)
      )
        finish(true);
    };
    signal.addEventListener("abort", stop, { once: true });
    shadow.append(review);
    review.showModal();
  });
}
