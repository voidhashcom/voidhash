import type { ErrorReporter } from "./error-reporter";

/**
 * Each client's reporter, for the React bindings, which say how they caught an error. The client
 * itself offers apps only `captureError()`.
 */
export const errorReporters = new WeakMap<object, ErrorReporter>();
