/* oxlint-disable effect/prefer-option-over-null, effect/use-clock-service, effect/avoid-try-catch -- A failed presentation never leaves a listener or a modal behind. */
import type { VoidhashWebClient } from "../../client";
import { flowSubjectPrefix } from "../flow-subject";
import { recover } from "./commerce";
import { load, resolve, type Authority, type Delivery } from "./delivery";
import type {
  CheckoutReturn,
  FlowPresenterOptions,
  FlowResult,
  LocationOptions,
  RecoveryResult,
} from "./index";
import { local } from "./local";
import { Offline, projectOptions, session, type Session } from "./network";
import type { LocationHost } from "./presenter";
import { openAnswers } from "./storage";
import { check } from "./wire";

let presenting = false;

/** Create a lazy location presenter. No identity read, storage or network
 * work happens until you call present, preload or recover. */
export function createFlowPresenter(client: VoidhashWebClient, options: FlowPresenterOptions) {
  return bind(client, options);
}

/** @internal Bind the presenter to provisioned trust roots. */
export function bind(
  client: VoidhashWebClient,
  configuration: FlowPresenterOptions,
  authority?: Authority,
) {
  const options = projectOptions(client, configuration);
  // The client retires stored generations; this page may hold one of its own.
  client.on("identity-changed", () => local.forget(flowSubjectPrefix));
  async function run(
    location: string,
    presentation: LocationOptions,
    preload: boolean,
  ): Promise<FlowResult | "preloaded"> {
    const notShown = (outcome: FlowResult["outcome"]): FlowResult => ({
      outcome,
      output: {},
      wasShown: false,
    });
    if (
      !globalThis.document?.body ||
      !globalThis.crypto?.subtle ||
      !navigator.locks ||
      !globalThis.WebAssembly ||
      !globalThis.HTMLDialogElement?.prototype.showModal ||
      !globalThis.FontFace ||
      !globalThis.IntersectionObserver ||
      !globalThis.CanvasRenderingContext2D?.prototype.reset ||
      !location.trim() ||
      (!preload && presenting)
    )
      return notShown("unavailable");
    if (presentation.signal?.aborted) return notShown("dismissed");
    if (!preload) presenting = true;
    const lifetime = new AbortController();
    const { signal } = lifetime;
    /** Outlasts the flow, whose last answers are saved as it closes. */
    const closed = new AbortController();
    const start = performance.now();
    const page = window.location.href;
    let delivery: Delivery | undefined;
    let host: LocationHost | undefined;
    let context: Session | undefined;
    let shown = false;
    let failed = false;
    let dismissed = false;
    let loader: HTMLDialogElement | undefined;
    let source: "network" | "cache" | undefined;
    const dismiss = () => lifetime.abort();
    const fail = () => {
      failed = true;
      dismiss();
    };
    const recheck = () => {
      if (window.location.href !== page) dismiss();
      else if (delivery && !delivery.allowed() && !host?.settling?.()) fail();
    };
    const timeout = window.setTimeout(fail, 15000);
    const loading = window.setTimeout(() => {
      if (preload || signal.aborted || shown) return;
      loader = document.createElement("dialog");
      loader.setAttribute("aria-label", "Loading");
      const close = document.createElement("button");
      close.textContent = "Close";
      close.addEventListener("click", dismiss, { signal });
      loader.addEventListener("cancel", dismiss, { signal });
      loader.append(close);
      document.body.append(loader);
      loader.showModal();
    }, 400);
    function stopLoading() {
      clearTimeout(loading);
      loader?.close();
      loader?.remove();
    }
    function report(event: string) {
      if (preload || !delivery || !context?.current()) return;
      const { showing, location: at } = delivery.answer;
      client.capture(event, {
        paywall_location: location,
        paywallLocationId: at.id,
        paywallShowingId: showing.id,
        paywallId: showing.paywallId,
        paywallReleaseId: showing.paywallReleaseId,
        exposureToken: showing.exposureToken,
        packageSource: source,
        loadDurationMs: Math.round(performance.now() - start),
      });
    }
    // Until it shows, a flow is the one chosen for the person who left. Once
    // open it stays: its own steps may be what signs the person in.
    const unsubscribe = client.on("identity-changed", () => {
      if (!shown) dismiss();
    });
    try {
      presentation.signal?.addEventListener("abort", dismiss, { signal });
      window.addEventListener("pagehide", dismiss, { signal });
      if ("navigation" in window && window.navigation instanceof EventTarget)
        window.navigation.addEventListener("currententrychange", recheck, { signal });
      window.addEventListener("hashchange", dismiss, { signal });
      window.addEventListener("popstate", recheck, { signal });
      window.addEventListener("storage", recheck, { signal });
      window.addEventListener("vhflowchange", recheck, { signal });
      document.addEventListener("visibilitychange", recheck, { signal });
      context = await session(client, options);
      signal.throwIfAborted();
      delivery = await resolve(context, location, signal, preload, authority);
      if (!delivery) return notShown("notAssigned");
      let loaded: Awaited<ReturnType<typeof load>>;
      try {
        loaded = await load(delivery, signal);
      } catch (error) {
        if (preload || !(error instanceof Offline)) throw error;
        // The newer build can't be downloaded now. The flow shown here before
        // stands in under its own assignment, and is the one reported.
        delivery = await delivery.previous();
        loaded = await load(delivery, signal);
      }
      source = loaded.source;
      if (preload) return "preloaded";
      const { present } = await import("./presenter");
      check(delivery.allowed() && window.location.href === page);
      stopLoading();
      const { showing, location: at } = delivery.answer;
      const answers = openAnswers(context, showing.paywallId ?? at.id, closed.signal);
      host = { context, delivery, answers };
      const result = await present(
        loaded.bytes,
        {
          signal,
          label: presentation.label ?? location,
          locale: presentation.locale,
          input: presentation.input,
          wasmUrl: presentation.wasmUrl,
          onPresented() {
            clearTimeout(timeout);
            shown = true;
            report("$paywall_viewed");
            presentation.onPresented?.(loaded.source);
          },
        },
        host,
      );
      if (!result.wasShown) {
        if (result.outcome === "unavailable" && !signal.aborted && !host.unprepared)
          delivery.quarantine();
        dismissed = result.outcome === "dismissed";
      }
      // A purchase, a restore or a Finish came before whatever stopped the page since.
      return failed && result.outcome === "dismissed"
        ? { ...result, outcome: "unavailable" }
        : result;
    } catch {
      return notShown(signal.aborted && !failed ? "dismissed" : "unavailable");
    } finally {
      closed.abort();
      clearTimeout(timeout);
      stopLoading();
      unsubscribe();
      const cancelled = (dismissed || signal.aborted) && !failed;
      dismiss();
      if (!preload) presenting = false;
      if (!shown) report(cancelled ? "$paywall_load_cancelled" : "$paywall_load_failed");
    }
  }

  return {
    /** Resolve and display one location, waiting through dismissal. */
    async present(location: string, presentation: LocationOptions = {}): Promise<FlowResult> {
      const result = await run(location, presentation, false);
      check(result !== "preloaded");
      return result;
    },
    /** Stage a verified package without exposure or offline promotion. */
    async preload(location: string, signal?: AbortSignal) {
      return (await run(location, { signal }, true)) === "preloaded";
    },
    /** Ask the merchant and SDK about outstanding attempts. This never begins checkout. */
    async recover(returned?: CheckoutReturn): Promise<RecoveryResult> {
      try {
        if (!globalThis.document || !options.merchant) return "unavailable";
        return await recover(await session(client, options, false), returned);
      } catch {
        return "unavailable";
      }
    },
  };
}
