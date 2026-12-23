import type { ErrorReporter, VoidhashErrorsOptions } from "./error-reporter";

/**
 * Reports what no code of the page handled, and returns what stops it. Only listens: the page's
 * own handlers run as before, and the browser still logs the error.
 */
export const observeUnhandledErrors = (
  captureUnhandled: VoidhashErrorsOptions["captureUnhandled"],
  report: ErrorReporter["report"],
): (() => void) => {
  const onError = (event: ErrorEvent) => {
    // A script of another origin without CORS says only "Script error.", which tells nothing.
    if (event.error === undefined || event.error === null) return;
    report(event.error, {}, "unhandled_error");
  };
  const onRejection = (event: PromiseRejectionEvent) => {
    report(event.reason, {}, "unhandled_rejection");
  };
  const errors = captureUnhandled === true || captureUnhandled === "errors";
  const rejections = captureUnhandled === true || captureUnhandled === "rejections";
  if (errors) globalThis.window.addEventListener("error", onError);
  if (rejections) globalThis.window.addEventListener("unhandledrejection", onRejection);
  return () => {
    globalThis.window.removeEventListener("error", onError);
    globalThis.window.removeEventListener("unhandledrejection", onRejection);
  };
};
