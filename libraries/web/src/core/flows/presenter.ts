/* oxlint-disable effect/imperative-loops, effect/avoid-try-catch, effect/prefer-effect-is, effect/prefer-option-over-null -- DOM callbacks and the sealed Wasm outbox run synchronously. A trap terminates this presentation. */
import { createBindings } from "#flow-runtime";
import { activation } from "./activation";
import { commerce, type Post } from "./commerce";
import type { Delivery } from "./delivery";
import { origin, privateFetch, read, type Session } from "./network";
import { stylesheet, ViewTree } from "./dom";
import { renderer, type Renderer } from "./renderer";
import { journalScope, type openAnswers } from "./storage";
import { listen } from "./events";
import { closable, Images, links, manifest } from "./images";
import type { FlowConfiguration, FlowOptions, FlowResult, FlowValue } from "./index";
import { Typography } from "./text";
import { check } from "./wire";

/**
 * How many frames complete the views a frame created: one draws and places by their sizes, and one
 * draws what that placed.
 */
const followingFrames = 2;

let showing = false;

export interface LocationHost {
  context: Session;
  delivery: Delivery;
  /** The person's saved answers to this flow. */
  answers?: ReturnType<typeof openAnswers>;
  /** Whether a purchase or restore is running, which a withdrawal waits for. */
  settling?: () => boolean;
  /** Set when this page could not prepare the surface (for example another
   * tab holds the journal), which says nothing about the package itself. */
  unprepared?: boolean;
}

interface Message {
  type: string;
  requestId?: string;
  payload: Record<string, unknown>;
}

/**
 * Hands a flow's link, event or attribute message to the page; the runtime
 * has already answered the flow. A link opens only on a fresh press, at an
 * address the flow was signed with or on an origin the presenter lists; the runtime's own `$` events are reported
 * by the location host. Returns whether the press was used.
 */
export function send(
  { type, payload }: Message,
  { client, options }: Pick<Session, "client" | "options">,
  pressed: boolean,
  written: ReadonlySet<string>,
) {
  const { name, value, properties, url } = payload;
  if (type === "openExternal") {
    const target = typeof url === "string" && origin(url);
    if (
      pressed &&
      target &&
      (written.has(String(url)) || options.linkOrigins?.some((raw) => origin(raw, true) === target))
    )
      window.open(String(url), "_blank", "noopener,noreferrer");
    return pressed;
  }
  if (typeof name !== "string" || !name || name[0] === "$") return false;
  if (
    type === "track" &&
    properties &&
    typeof properties === "object" &&
    !Array.isArray(properties)
  )
    client.capture(name, { ...properties });
  if (
    type === "setAttribute" &&
    (value === null ||
      typeof value === "string" ||
      typeof value === "number" ||
      typeof value === "boolean")
  )
    client.setPersonAttributes({ [name]: value }).catch(() => {});
  return false;
}

/** The outputs of a runtime message, without what a page cannot read. */
function outputs(raw: unknown): FlowResult["output"] {
  const output: Record<string, FlowValue> = {};
  for (const [name, value] of Object.entries(raw && typeof raw === "object" ? raw : {}))
    if (
      typeof value === "string" ||
      typeof value === "number" ||
      typeof value === "boolean" ||
      (Array.isArray(value) && value.every((item) => typeof item === "string"))
    )
      output[name] = value;
  return output;
}

function envelope(type: string, payload: object = {}, requestId?: string) {
  return JSON.stringify({ version: 1, type, payload, requestId });
}

function focusable(dialog: HTMLDialogElement) {
  return Array.from(
    dialog.querySelectorAll<HTMLElement>("button,input,textarea,[tabindex]"),
  ).filter(
    (el) =>
      el.tabIndex >= 0 && !el.closest("[hidden],[inert],[disabled]") && el.getClientRects().length,
  );
}

/** One dialog and history entry, but a fresh surface, fonts, media and
 * host configuration for each attempt. */
export async function present(
  bytes: Uint8Array,
  options: FlowOptions,
  locationHost?: LocationHost,
): Promise<FlowResult> {
  const ended: Ended = { outcome: "dismissed", output: {}, wasShown: false };
  if (showing) return { ...ended, outcome: "unavailable" };
  if (options.signal?.aborted) return ended;
  const host = document.createElement("div");
  const shadow = host.attachShadow({ mode: "open" });
  const css = document.createElement("style");
  css.textContent = stylesheet;
  const dialog = document.createElement("dialog");
  const close = document.createElement("button");
  close.type = "button";
  close.setAttribute("aria-label", "Close flow");
  close.textContent = "×";
  close.style.cssText =
    "position:absolute;inset-block-start:env(safe-area-inset-top,0px);inset-inline-end:env(safe-area-inset-right,0px);width:32px;height:32px;border:0;border-radius:50%;font:24px/1 system-ui;background:#fff;color:#222;cursor:pointer;z-index:1";
  dialog.append(close);
  shadow.append(css, dialog);
  const former = document.activeElement;
  const lifetime = new AbortController();
  const { signal } = lifetime;
  const marker = "vh-" + crypto.getRandomValues(new Uint32Array(2)).join("-");
  const page = location.href;

  let navigating = false;
  let restore = 0;
  /** Whether the page's history has this presentation's entry in front. */
  let entered = true;
  let focused: HTMLElement | undefined;
  const dismiss = () => lifetime.abort();
  const push = () => history.pushState({ voidhashFlow: marker }, "", page);
  /** Back in a flow that can't be closed: the flow hears it, and until the next
   * press inside the flow the browser keeps the Backs that follow, so nobody
   * is held on the page. Only a browser that can stop asking a dialog to
   * close (`closedby`) can show it again after closing it. */
  function yieldBack() {
    shell.back?.();
    dialog.setAttribute("closedby", "none");
  }
  const shell: Shell = { dialog, close, shadow, signal, dismiss, options, locationHost, ended };
  showing = true;
  try {
    document.body.append(host);
    dialog.showModal();
    const observer = new MutationObserver(() => {
      if (!host.isConnected || !dialog.isConnected) dismiss();
    });
    observer.observe(document.documentElement, { childList: true, subtree: true });
    signal.addEventListener("abort", () => observer.disconnect(), { once: true });
    push();
    options.signal?.addEventListener("abort", dismiss, { signal });
    window.addEventListener(
      "pagehide",
      () => {
        navigating = true;
        dismiss();
      },
      { signal },
    );
    window.addEventListener("hashchange", dismiss, { signal });
    window.addEventListener(
      "popstate",
      () => {
        if (location.href !== page || !shell.back) {
          dismiss();
          return;
        }
        if (shell.held) {
          // Forward returns to the entry; only leaving it is a Back.
          entered = history.state?.voidhashFlow === marker;
          if (!entered) yieldBack();
          return;
        }
        // Back first belongs to the flow. Restore its history entry if the
        // runtime consumes the action without closing.
        shell.back();
        restore = requestAnimationFrame(() => {
          if (!signal.aborted && location.href === page) push();
        });
      },
      { signal },
    );
    dialog.addEventListener(
      "cancel",
      (e) => {
        e.preventDefault();
        if (shell.held) yieldBack();
        else if (shell.back) shell.back();
        else dismiss();
      },
      { signal },
    );
    // The browser may close a dialog without asking first, for example on a
    // second Back without a press between.
    dialog.addEventListener(
      "close",
      () => {
        if (!shell.held || !("closedBy" in dialog)) {
          dismiss();
          return;
        }
        yieldBack();
        // The dialog focuses this instead of its first control.
        const target = focused?.isConnected ? focused : dialog;
        target.autofocus = true;
        dialog.showModal();
        target.autofocus = false;
      },
      { signal },
    );
    dialog.addEventListener(
      "focusin",
      ({ target }) => {
        focused = target instanceof HTMLElement ? target : undefined;
      },
      { signal },
    );
    dialog.addEventListener(
      "focusout",
      () => {
        // Closing the dialog takes the focus too, and must give it back.
        if (dialog.open) focused = undefined;
      },
      { signal },
    );
    const pressed = (event: Event) => {
      if (!shell.held || (event instanceof KeyboardEvent && event.key === "Escape")) return;
      dialog.removeAttribute("closedby");
      if (!entered && location.href === page) {
        push();
        entered = true;
      }
    };
    dialog.addEventListener("pointerup", pressed, { signal, capture: true });
    dialog.addEventListener("keydown", pressed, { signal, capture: true });
    close.addEventListener("click", dismiss, { signal });
    window.addEventListener(
      "keydown",
      (event) => {
        // Repeated Escape can produce a non-cancelable dialog close. Give
        // each Back to the flow while it can still consume the keystroke.
        if (event.key === "Escape" && !event.isComposing && shell.back) {
          event.preventDefault();
          shell.back();
        }
      },
      { signal, capture: true },
    );
    dialog.addEventListener(
      "keydown",
      (event) => {
        if (event.key !== "Tab") return;
        const controls = focusable(dialog);
        const first = controls.at(0),
          last = controls.at(-1);
        if (event.shiftKey && shadow.activeElement === first) {
          event.preventDefault();
          last?.focus();
        } else if (!event.shiftKey && shadow.activeElement === last) {
          event.preventDefault();
          first?.focus();
        }
      },
      { signal },
    );
    let shown = await attempt(shell, bytes, options, "primary");
    if (!shown && !signal.aborted && options.fallback)
      shown = await attempt(shell, options.fallback.bytes, options.fallback, "fallback");
    return shown ? ended : { ...ended, outcome: "unavailable" };
  } finally {
    dismiss();
    cancelAnimationFrame(restore);
    dialog.close();
    host.remove();
    if (former instanceof HTMLElement && former.isConnected) former.focus({ preventScroll: true });
    try {
      if (!navigating && location.href === page && history.state?.voidhashFlow === marker) {
        // Wait until Back has removed our entry before another presentation can start.
        await new Promise<void>((resolve) => {
          function done() {
            clearTimeout(timeout);
            window.removeEventListener("popstate", done);
            window.removeEventListener("pagehide", done);
            resolve();
          }
          const timeout = window.setTimeout(done, 500);
          window.addEventListener("popstate", done);
          window.addEventListener("pagehide", done);
          history.back();
        });
      }
    } finally {
      showing = false;
    }
  }
}

/** The result as the flow last reported it. */
type Ended = { -readonly [Field in keyof FlowResult]: FlowResult[Field] };

interface Shell {
  dialog: HTMLDialogElement;
  close: HTMLButtonElement;
  shadow: ShadowRoot;
  signal: AbortSignal;
  dismiss: () => void;
  back?: () => void;
  /** Set while a flow that can't be closed is on screen. */
  held?: boolean;
  options: FlowOptions;
  locationHost?: LocationHost;
  ended: Ended;
}

/** Shows one package. Resolves when it closes, with whether it could be shown. */
function attempt(
  shell: Shell,
  data: Uint8Array,
  config: FlowConfiguration,
  source: "primary" | "fallback",
) {
  const { dialog, close, shadow, signal, dismiss, options, locationHost, ended } = shell;
  return new Promise<boolean>((resolve) => {
    const controller = new AbortController();
    const active = controller.signal;
    let runtime: Renderer | undefined;
    let frame = 0,
      timer = 0,
      display = 0;
    const deadline = performance.now() + 15000;
    const timeout = window.setTimeout(() => finish(false), 15000);
    const root = document.createElement("main");
    const stop = () => finish(true);
    /** Takes the answers a message carries: `variables` to save, `output` for the page. */
    function report({ type, payload }: Message) {
      if (payload.output !== undefined) ended.output = outputs(payload.output);
      const { variables } = payload;
      if (type === "state" && variables && typeof variables === "object")
        locationHost?.answers?.save(variables);
    }
    function finish(shown: boolean) {
      if (active.aborted) return;
      shell.back = undefined;
      shell.held = false;
      signal.removeEventListener("abort", stop);
      controller.abort();
      clearTimeout(timeout);
      clearTimeout(timer);
      cancelAnimationFrame(frame);
      cancelAnimationFrame(display);
      root.remove();
      try {
        if (started && runtime) {
          runtime.flush?.();
          // Going to the background makes the runtime report what it still holds. The frame runs
          // at the time of the last one, so no wait or call falls due in it. A drag in progress
          // ends unheard: what code makes of a cancelled one is no answer of the person's.
          const { surface } = runtime;
          surface.post(envelope("context", { foreground: false, leaving: true }));
          surface.frame(ticked / 1000);
          // The surface hands out messages only once the frame's drawing is taken.
          surface.operations();
          for (let raw = surface.message(); raw; raw = surface.message()) {
            const message: Message = JSON.parse(raw);
            // Whatever else the flow asks for now starts nothing.
            if (message.type === "state") report(message);
          }
        }
      } catch {
        // The answers reported before stay, and the surface is released.
      } finally {
        runtime?.surface.free();
        runtime = undefined;
        resolve(shown);
      }
    }
    let started = false;
    /** When the last frame ran. */
    let ticked = 0;
    const fail = () => {
      if (started) dismiss();
      else finish(false);
    };
    signal.addEventListener("abort", stop, { once: true });
    async function start() {
      check(data.byteLength && data.length <= 16 * 1024 * 1024 && config.label.trim());
      // Keep the bytes immutable through asynchronous initialization.
      const packageBytes = new Uint8Array(data);
      const bindings = await createBindings(active, options.wasmUrl);
      active.throwIfAborted();
      dialog.setAttribute("aria-label", config.label);
      dialog.lang = config.locale ?? navigator.language;
      dialog.insertBefore(root, close);
      const fonts = new Typography(dialog, active);
      const plan = renderer({
        bindings,
        config,
        fonts,
        bytes: packageBytes,
        signal: active,
        journal: locationHost && journalScope(locationHost.context, locationHost.delivery),
      });
      runtime = plan;
      const { surface, interactive } = plan;
      try {
        if (plan.prepare) await plan.prepare();
      } catch (error) {
        if (locationHost) locationHost.unprepared = true;
        throw error;
      }
      active.throwIfAborted();
      // The journal and endpoints belong to this identity and decision.
      check(!locationHost || locationHost.delivery.allowed());
      const open = () =>
        !locationHost || locationHost.delivery.allowed() || !!locationHost.settling?.();
      const post: Post = (type, payload, requestId) => {
        if (active.aborted) return;
        try {
          if (!open()) return fail();
          surface.post(envelope(type, payload, requestId));
          schedule();
        } catch {
          fail();
        }
      };
      const store =
        locationHost && commerce(locationHost.context, locationHost.delivery, active, post, root);
      if (locationHost) locationHost.settling = store?.settling;
      const simulation = config.simulation;
      if (simulation) {
        const label = document.createElement("strong");
        label.textContent = "Simulated · no charge";
        label.style.cssText =
          "position:absolute;inset-block-start:0;background:white;color:black;padding:4px;pointer-events:none";
        dialog.append(label);
        active.addEventListener("abort", () => label.remove(), { once: true });
      }
      const motion = matchMedia("(prefers-reduced-motion: reduce)");
      const dark = matchMedia("(prefers-color-scheme: dark)");
      const rtl = getComputedStyle(dialog).direction === "rtl";
      const context = () => ({
        // oxlint-disable-next-line effect/use-clock-service -- The bridge accepts browser UTC milliseconds, independent of RAF time.
        now: Date.now(),
        rtl,
        locale: dialog.lang,
        platform: "web",
        reducedMotion: motion.matches,
        colorScheme: dark.matches ? "dark" : "light",
        fontScale: config.fontScale ?? 1,
        foreground: !document.hidden,
      });
      surface.post(
        envelope("configure", {
          ...context(),
          input: config.input,
          state: locationHost?.answers?.saved && { variables: locationHost.answers.saved },
          capabilities: plan.features,
          quotes: config.quotes,
          commerceRevision: store?.revision() ?? config.commerceRevision,
          storeStatus: store ? "loading" : config.quotes ? "ready" : "unavailable",
        }),
      );
      surface.post(envelope("context", context()));
      const hasImages = plan.load(rtl ? "rtl" : "ltr");
      const allowed = hasImages ? manifest(packageBytes) : new Map<string, string>();
      const written = links(packageBytes);
      const holds = !closable(packageBytes);
      // The build works out which screens have no way out, for every platform, and signs them into
      // the release. Without that list nothing says that the flow can be left, so the button stays.
      const trapped = locationHost?.delivery.pkg.screensWithoutExit;
      let screen = 0;
      /** The page's own close button is there until the flow shows, then only on a screen
       * without a way out. */
      function offerClose() {
        // It stays while there is nothing to see. The first screen comes without it, or with it.
        const drawn = root.firstElementChild !== null;
        close.hidden = drawn && (holds || trapped?.includes(screen) === false);
        if (close.hidden && shadow.activeElement === close)
          focusable(dialog)[0]?.focus({ preventScroll: true });
      }
      await fonts.ready();
      active.throwIfAborted();
      plan.fontsReady?.();
      let mounted = false,
        viewed = false;
      function schedule() {
        if (!frame && !active.aborted && !document.hidden) frame = requestAnimationFrame(tick);
      }
      const images = new Images(
        allowed,
        config.images,
        active,
        (url, loaded) => {
          try {
            if (loaded && plan.fontsReady) {
              surface.loaded(url);
              schedule();
            }
            tree.imageChanged(url);
          } catch {
            fail();
          }
        },
        locationHost
          ? async (url) => {
              check(locationHost.delivery.allowed() && origin(url));
              const response = await fetch(url, { ...privateFetch, signal: active });
              check(response.ok);
              return read(response, 10 * 1024 * 1024);
            }
          : undefined,
      );
      const tree = new ViewTree(
        root,
        fonts,
        images,
        bindings,
        surface,
        schedule,
        active,
        interactive,
      );
      const presses =
        store &&
        activation(
          tree,
          active,
          store.revision,
          () => started && root.isConnected && dialog.open && !!locationHost?.delivery.allowed(),
        );
      const input = listen(tree, active, fail, presses?.press);
      if (plan.fontsReady)
        document.fonts.addEventListener(
          "loadingdone",
          () => {
            plan.fontsReady?.();
            surface.fonts_changed();
            schedule();
          },
          { signal: active },
        );
      function cancelPointers() {
        presses?.cancel();
        input.cancel();
        surface.cancelContacts();
      }
      if (store) void store.start(fail);
      const safe = document.createElement("div");
      safe.style.cssText =
        "position:absolute;visibility:hidden;padding:env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left)";
      dialog.append(safe);
      active.addEventListener("abort", () => safe.remove(), { once: true });
      function resize() {
        try {
          cancelPointers();
          const style = getComputedStyle(safe);
          const insets = new Float32Array(
            [style.paddingTop, style.paddingRight, style.paddingBottom, style.paddingLeft].map(
              parseFloat,
            ),
          );
          const vv = window.visualViewport;
          const keyboard =
            vv && vv.scale === 1 ? Math.max(0, innerHeight - vv.height - vv.offsetTop) : 0;
          const scale = devicePixelRatio || 1;
          surface.viewport(root.clientWidth, root.clientHeight, scale, insets, keyboard);
          tree.resize(scale);
          schedule();
        } catch {
          fail();
        }
      }
      let hidden = document.hidden;
      function settings() {
        try {
          cancelPointers();
          // A suspended tick on each boundary resets frame deltas and advances
          // the runtime's clock without charging background time to gestures.
          if (interactive && hidden && !document.hidden) tick(performance.now(), true);
          if (active.aborted) return;
          hidden = document.hidden;
          surface.post(envelope("context", context()));
          if (hidden) {
            cancelAnimationFrame(frame);
            frame = 0;
            clearTimeout(timer);
            if (interactive) tick(performance.now(), true);
          } else {
            if (interactive) input.focus();
            schedule();
          }
        } catch {
          fail();
        }
      }
      /**
       * Runs what the display shows next. The core draws a canvas, and places what code moves, by
       * the sizes the frame before laid out, so views a frame created are complete some frames
       * later. Those run now (`follow` counts them): nothing is shown before its first drawing
       * and its place are there. Each runs a moment later, so each has the time a frame's drawing
       * may take.
       */
      function tick(time: number, suspended = false, follow = 0) {
        frame = 0;
        clearTimeout(timer);
        if (active.aborted || (document.hidden && !suspended)) return;
        try {
          if (!open()) return fail();
          let activated = presses?.consume() ?? false;
          ticked = time;
          fonts.measured.clear();
          const flags = surface.frame(time / 1000);
          const count = flags >>> 3;
          check(Boolean(flags & 2) === count > 0);
          const batch = flags & 4 ? surface.operations() : undefined;
          const messages: Message[] = [];
          for (let i = 0; i < count; i++) {
            const raw = surface.message();
            check(raw);
            const message: Message = JSON.parse(raw);
            check(
              typeof message.type === "string" &&
                message.payload &&
                typeof message.payload === "object",
            );
            messages.push(message);
          }
          const created = batch !== undefined && tree.commit(batch);
          const moving =
            !suspended && tree.navigation.tick(tree.views, tree.elements, time, motion.matches);
          input.reconcile();
          // What goes first can change with the last step of a movement, which moves nothing.
          if (batch || !(flags & 1)) input.arrange();
          for (const message of messages) {
            if (message.type === "ready") mounted = true;
            if (message.type === "track" && message.payload.name === "$paywall_viewed")
              viewed = true;
            if (message.type === "loadImage") {
              // The core withholds the source until acknowledged. Only verified
              // bytes from the visible layer's image pool reach the DOM.
              const url = message.payload.url;
              check(typeof url === "string");
              if (allowed.has(url)) {
                surface.loaded(url);
                schedule();
              }
            }
            if (locationHost && send(message, locationHost.context, activated, written))
              activated = false;
            report(message);
            if (message.type === "screen") {
              screen = Number(message.payload.index);
              offerClose();
            }
            if (message.type === "close" || message.type === "finish") {
              if (message.type === "finish") {
                locationHost?.answers?.clear();
                if (typeof message.payload.result === "string")
                  ended.outcome = message.payload.result;
              }
              dismiss();
              return;
            }
            const { type, payload, requestId } = message;
            if (type === "purchase" || type === "restore" || type === "refresh") {
              check(typeof requestId === "string" && requestId.length);
              if (store && locationHost) {
                void store
                  .handle({ type, payload, requestId }, activated, (status) => {
                    if (active.aborted) return;
                    if (status === "purchased" || status === "restored") {
                      if (payload.endsFlow ?? locationHost.delivery.pkg.shouldEndFlowOnPurchase) {
                        locationHost.answers?.clear();
                        ended.outcome = status;
                        if (status === "purchased" && typeof payload.productId === "string")
                          ended.productId = payload.productId;
                        dismiss();
                      }
                    }
                  })
                  .catch(fail);
                activated = false;
              } else {
                const status = !simulation
                  ? "unavailable"
                  : type === "purchase"
                    ? simulation.buy
                    : type === "restore"
                      ? simulation.restore
                      : "ready";
                post("status", { status }, requestId);
              }
            }
          }
          if (!started) offerClose();
          if (suspended) return;
          if (mounted && viewed && !started && !display && root.firstElementChild) {
            display = requestAnimationFrame(() => {
              display = 0;
              if (active.aborted || document.hidden) return;
              if (
                performance.now() > deadline ||
                !dialog.open ||
                !root.clientWidth ||
                !root.clientHeight ||
                !root.isConnected
              ) {
                fail();
                return;
              }
              clearTimeout(timeout);
              started = true;
              ended.wasShown = true;
              if (shadow.activeElement === close)
                focusable(dialog)
                  .find((el) => el !== close)
                  ?.focus({ preventScroll: true });
              offerClose();
              if (holds) {
                shell.held = true;
                // Closing the dialog must not take what it shows off the screen.
                dialog.style.display = "block";
              }
              try {
                locationHost?.delivery.confirm();
                options.onPresented?.(source);
              } catch {
                fail();
              }
            });
          }
          if (flags & 1 && (follow > 0 || created) && follow < followingFrames)
            return tick(time + 1, false, follow + 1);
          if (moving || flags & 1) schedule();
          else {
            const wake = surface.wake();
            if (wake !== undefined && Number.isFinite(wake))
              timer = window.setTimeout(schedule, Math.max(0, wake * 1000 - performance.now()));
          }
        } catch {
          fail();
        }
      }
      shell.back = () => {
        // Until it is on screen, a flow that can't be closed can be cancelled.
        if (holds && !started) return dismiss();
        try {
          cancelPointers();
          surface.post(envelope("back"));
          schedule();
        } catch {
          fail();
        }
      };
      motion.addEventListener("change", settings, { signal: active });
      dark.addEventListener("change", settings, { signal: active });
      window.addEventListener("resize", resize, { signal: active });
      window.visualViewport?.addEventListener("resize", resize, { signal: active });
      window.addEventListener(
        "blur",
        () => {
          try {
            cancelPointers();
            if (interactive) {
              surface.post(envelope("context", { focused: false }));
              schedule();
            }
          } catch {
            fail();
          }
        },
        { signal: active },
      );
      if (interactive) window.addEventListener("focus", () => input.focus(), { signal: active });
      document.addEventListener("visibilitychange", settings, { signal: active });
      resize();
    }
    void start().catch(fail);
  });
}
