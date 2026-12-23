import * as P from "effect/Predicate";

import type { ErrorReporter, VoidhashErrorsOptions } from "./error-reporter";

type GlobalErrorHandler = (error: unknown, isFatal?: boolean) => void;

/** The property `name` of what may be anything, as a host's globals may lack it. */
const memberOf = (value: unknown, name: string): unknown =>
  P.isObjectKeyword(value) ? Reflect.get(value, name) : undefined;

/** React Native's own hook for uncaught errors; NitroUI has none. */
const errorUtils = () => {
  const utils = memberOf(globalThis, "ErrorUtils");
  const get = memberOf(utils, "getGlobalHandler");
  const set = memberOf(utils, "setGlobalHandler");
  if (!P.isFunction(get) || !P.isFunction(set)) return undefined;
  return {
    get: (): unknown => Reflect.apply(get, utils, []),
    set: (handler: unknown) => Reflect.apply(set, utils, [handler]),
  };
};

const observeErrors = (report: ErrorReporter["report"]): (() => void) => {
  const utils = errorUtils();
  if (utils === undefined) return () => {};
  const previous = utils.get();
  let active = true;
  const handler: GlobalErrorHandler = (error, isFatal) => {
    // Before the previous handler, which ends the app after a fatal one.
    if (active) report(error, { level: isFatal === true ? "fatal" : "error" }, "unhandled_error");
    if (P.isFunction(previous)) Reflect.apply(previous, undefined, [error, isFatal]);
  };
  utils.set(handler);
  return () => {
    active = false;
    // A handler set after this one still calls it, so it stays then and only passes on.
    if (utils.get() === handler) utils.set(previous);
  };
};

/**
 * Hermes keeps one tracker for the whole app and tells nobody which. In a development build that
 * is React Native's own, which shows rejections on screen: it is left in place.
 */
const observeRejections = (report: ErrorReporter["report"]): (() => void) => {
  const hermes = memberOf(globalThis, "HermesInternal");
  const track = memberOf(hermes, "enablePromiseRejectionTracker");
  if (__DEV__ || !P.isFunction(track)) return () => {};
  let active = true;
  Reflect.apply(track, hermes, [
    {
      allRejections: true,
      onUnhandled: (_id: number, reason: unknown) => {
        if (active) report(reason, {}, "unhandled_rejection");
      },
    },
  ]);
  return () => {
    active = false;
  };
};

/**
 * Reports what no code of the app handled, and returns what stops it. The handlers that were
 * there before run as they did.
 */
export const observeUnhandledErrors = (
  captureUnhandled: VoidhashErrorsOptions["captureUnhandled"],
  report: ErrorReporter["report"],
): (() => void) => {
  const all = captureUnhandled === true;
  const stops = [
    ...(all || captureUnhandled === "errors" ? [observeErrors(report)] : []),
    ...(all || captureUnhandled === "rejections" ? [observeRejections(report)] : []),
  ];
  return () => stops.forEach((stop) => stop());
};
