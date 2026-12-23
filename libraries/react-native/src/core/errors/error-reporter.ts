/**
 * Turns a thrown value into the properties of an `$error` event, and bounds how many are sent.
 *
 * The web, React Native and Node SDKs each have this file, which is the same in all three: they
 * publish no code in common. `error-redaction.json` in `libraries/test-fixtures` holds the cases
 * its redaction passes, as the native SDKs' and the server's do.
 *
 * Nothing in it throws, whatever was thrown at it.
 */

/** How bad an error is: `fatal` ended the app, a `warning` did not stop what it was doing. */
export type VoidhashErrorLevel = "warning" | "error" | "fatal";

export interface VoidhashCaptureErrorOptions {
  /** Sent with the error, as with any event: `{ cartId: "cart_1" }`. Leave personal data out. */
  readonly properties?: Record<string, unknown>;
  /** Defaults to `error`. */
  readonly level?: VoidhashErrorLevel;
  /**
   * Groups the error with every other of the same fingerprint, whatever their stacks: for errors
   * Voidhash groups too finely or too coarsely, such as `checkout-timeout`.
   */
  readonly fingerprint?: string;
}

/** Which unhandled errors the SDK reports by itself; see the client's `errors` option. */
export interface VoidhashErrorsOptions {
  /**
   * Reports errors nothing in the app handled. `true` for both kinds, or only `"errors"` or only
   * promise `"rejections"`. Off by default. Handlers the app or another tool has keep running.
   */
  readonly captureUnhandled?: boolean | "errors" | "rejections";
  /**
   * Errors the SDK does not report by itself: a text their `Type: message` contains, or an
   * expression it matches. What the app passes to `captureError()` is always reported.
   */
  readonly ignore?: ReadonlyArray<string | RegExp>;
}

export type ErrorMechanism =
  | "reported"
  | "unhandled_error"
  | "unhandled_rejection"
  | "error_boundary";

export const ERROR_EVENT = "$error";

const REDACTIONS: ReadonlyArray<readonly [pattern: RegExp, replacement: string]> = [
  [/([a-z][a-z0-9+.-]*:\/\/)[^\s/?#@"'<>]+@/gi, "$1[secret]@"],
  [/([a-z][a-z0-9+.-]*:\/\/[^\s?#"'<>()]+)[?#][^\s"'<>()]*/gi, "$1"],
  [/\beyJ[\w-]+\.[\w-]+(?:\.[\w-]*)?/g, "[secret]"],
  [/\b(bearer|basic)\s+[\w.~+/=-]{6,}/gi, "$1 [secret]"],
  [
    /\b(password|passwd|pwd|secret|token|api[_-]?key|access[_-]?key|cookie|session[_-]?id)["']?\s*[:=]\s*(?:"[^"]*"|'[^']*'|[^\s"',;&)]+)/gi,
    "$1=[secret]",
  ],
  [/\b(?:sk|pk|rk|ghp|gho|whsec|xox[abpr]|vh_sk|vh_pk)[_-][\w-]{8,}/g, "[secret]"],
  [/[\w.%+-]+@[a-z0-9-]+(?:\.[a-z0-9-]+)+/gi, "[email]"],
  [/((?:\/|\\)(?:Users|home)(?:\/|\\))[^/\\\s:]+/g, "$1[user]"],
  [/\+\d[\d ()-]{7,}\d/g, "[phone]"],
  [/\b(?:\d{1,3}\.){3}\d{1,3}\b/g, "[ip]"],
  [/\b\d(?:[ -]?\d){12,18}\b/g, "[number]"],
  [/\b(?=[\w-]*\d)[\w-]{28,}/g, "[id]"],
];

/** `text` without the credentials, addresses and identifiers that can be told by their shape. */
export const redactErrorText = (text: string): string =>
  REDACTIONS.reduce(
    (current, [pattern, replacement]) => current.replace(pattern, replacement),
    text,
  );

const MAX_MESSAGE = 1000;
const MAX_STACK = 16_000;
const MAX_CAUSES = 3;

interface DescribedError {
  readonly type: string;
  readonly message: string;
  /** Only the lines of calls: engines put the message above them, which is redacted by itself. */
  readonly stack: string;
}

/** Reads one property of a thrown value, whose getters and proxies may throw. */
const read = (value: unknown, name: string): unknown => {
  try {
    return (typeof value === "object" && value !== null) || typeof value === "function"
      ? Reflect.get(value, name)
      : undefined;
  } catch {
    return undefined;
  }
};

const textOf = (value: unknown): string => (typeof value === "string" ? value : "");

const asText = (value: unknown): string => {
  try {
    if (typeof value === "string") return value;
    if (typeof value !== "object" || value === null) return String(value);
    const name = textOf(read(read(value, "constructor"), "name"));
    // Only the names of its fields: their values are the app's data.
    return `${name === "" ? "Object" : name} with ${Object.keys(value).slice(0, 10).join(", ") || "no fields"}`;
  } catch {
    return "";
  }
};

/** The lines of `stack` that are calls, without the query a script's address may carry. */
const callsOf = (stack: string, message: string): string => {
  // V8 and Hermes begin the stack with `Type: message`; the others with the first call.
  const start = stack.indexOf(message);
  const isHeader = start !== -1 && /^(?:[^\n@]*: )?$/.test(stack.slice(0, start));
  return (isHeader ? stack.slice(start + message.length) : stack)
    .slice(0, MAX_STACK)
    .split("\n")
    .filter((line) => /^\s*at |@.*:\d+$|@\[native code\]$/.test(line))
    .map((line) =>
      line
        .replace(/[?#][^\s:)]*/g, "")
        .replace(/((?:\/|\\)(?:Users|home)(?:\/|\\))[^/\\]+/g, "$1[user]"),
    )
    .join("\n");
};

const describe = (error: unknown): DescribedError => {
  const stack = textOf(read(error, "stack"));
  const message = textOf(read(error, "message"));
  const name = textOf(read(error, "name"));
  if (stack === "" && message === "" && name === "") {
    return {
      message: redactErrorText(asText(error).slice(0, MAX_MESSAGE * 2)).slice(0, MAX_MESSAGE),
      stack: "",
      type: "Error",
    };
  }
  return {
    message: redactErrorText(message.slice(0, MAX_MESSAGE * 2)).slice(0, MAX_MESSAGE),
    stack: callsOf(stack, message),
    type: name === "" ? "Error" : name.slice(0, 200),
  };
};

const causesOf = (error: unknown): ReadonlyArray<DescribedError> => {
  const causes: Array<DescribedError> = [];
  const seen = new Set<unknown>([error]);
  let cause = read(error, "cause");
  while (causes.length < MAX_CAUSES && cause !== undefined && cause !== null && !seen.has(cause)) {
    seen.add(cause);
    causes.push(describe(cause));
    cause = read(cause, "cause");
  }
  return causes;
};

/**
 * The debug id of each script in `stacks` that has one, by its address. `voidhash symbols upload
 * --debug-ids` puts a line into the scripts that notes a stack of its own beside the id, so the
 * first call of that stack is the script.
 */
const debugIdsOf = (stacks: string) => {
  const noted: Readonly<Record<string, unknown>> = Object(read(globalThis, "__voidhashDebugIds"));
  const ids = Object.keys(noted).flatMap((stack) => {
    const file = /^(?:\s*at (?:[^/]* \()?|[^@]*@)(.+):\d+:\d+\)?$/m.exec(callsOf(stack, ""))?.[1];
    return file !== undefined && stacks.includes(`${file}:`) ? [[file, noted[stack]]] : [];
  });
  return ids.length > 0 && { $error_debug_ids: Object.fromEntries(ids) };
};

const MINUTE_MS = 60_000;
/** One error is sent this often at once, then once a minute. */
const PER_ERROR = 5;
/** All errors together are sent this often at once, then once a minute. */
const OVERALL = 30;
/** How many different errors are counted at once; the longest unseen is forgotten first. */
const MAX_COUNTED = 50;

/** Sends that are left at `now`, of which one comes back every minute up to `most`. */
const refill = (bucket: { left: number; at: number }, most: number, now: number) => {
  const minutes = Math.floor((now - bucket.at) / MINUTE_MS);
  // A clock set back starts the minute again rather than stopping the refill until it catches up.
  if (minutes < 0) bucket.at = now;
  if (minutes <= 0) return;
  bucket.left = Math.min(most, bucket.left + minutes);
  bucket.at += minutes * MINUTE_MS;
};

/**
 * Decides which errors are sent. `admit` answers how many like this one were left out since the
 * last that was sent, or `undefined` to leave this one out too.
 */
export const makeErrorLimiter = () => {
  const overall = { at: 0, left: OVERALL };
  const counted = new Map<string, { at: number; left: number; omitted: number }>();
  return {
    admit: (key: string, now: number): number | undefined => {
      if (overall.at === 0) overall.at = now;
      const bucket = counted.get(key) ?? { at: now, left: PER_ERROR, omitted: 0 };
      // Set again, which makes it the latest seen.
      counted.delete(key);
      counted.set(key, bucket);
      if (counted.size > MAX_COUNTED) {
        for (const oldest of counted.keys()) {
          counted.delete(oldest);
          break;
        }
      }
      refill(overall, OVERALL, now);
      refill(bucket, PER_ERROR, now);
      if (overall.left === 0 || bucket.left === 0) {
        bucket.omitted += 1;
        return undefined;
      }
      overall.left -= 1;
      bucket.left -= 1;
      const { omitted } = bucket;
      bucket.omitted = 0;
      return omitted;
    },
  };
};

/** What makes two errors the same to the limits: the type and where it was thrown, or the message. */
const limitKey = ({ message, stack, type }: DescribedError, fingerprint: string | undefined) =>
  fingerprint ??
  `${type}\n${stack === "" ? message.replace(/\d+/g, "0") : stack.split("\n", 2).join("\n")}`;

/** Marks an error the SDK has reported, so catching it again on its way up reports nothing. */
const rememberer = () => {
  const reported = new WeakSet<object>();
  const isObject = (value: unknown): value is object =>
    (typeof value === "object" && value !== null) || typeof value === "function";
  return {
    has: (error: unknown) => isObject(error) && reported.has(error),
    add: (error: unknown) => {
      if (isObject(error)) reported.add(error);
    },
  };
};

/**
 * Reports errors through `send`, which records an event. An error the SDK catches by itself is
 * left out when it matches `ignore` or was reported already, as when an error boundary caught it
 * first; one the app reports is not.
 */
export const makeErrorReporter = (options: {
  readonly ignore?: ReadonlyArray<string | RegExp>;
  readonly now: () => number;
  /** What the platform adds to every error, such as the over-the-air update that runs. */
  readonly platformProperties?: () => Record<string, unknown>;
  readonly send: (properties: Record<string, unknown>, level: VoidhashErrorLevel) => void;
}) => {
  const limiter = makeErrorLimiter();
  const reported = rememberer();
  let isReporting = false;
  const isIgnored = (text: string) =>
    (options.ignore ?? []).some((rule) =>
      // `search` leaves a global expression's `lastIndex` alone.
      typeof rule === "string" ? text.includes(rule) : text.search(rule) !== -1,
    );
  return {
    report: (
      error: unknown,
      { fingerprint, level = "error", properties }: VoidhashCaptureErrorOptions = {},
      mechanism: ErrorMechanism = "reported",
    ): void => {
      // An error thrown while one is reported, as by a hook of the app, would report itself forever.
      if (isReporting) return;
      isReporting = true;
      try {
        const isAutomatic = mechanism !== "reported";
        if (isAutomatic && reported.has(error)) return;
        const described = describe(error);
        if (isAutomatic && isIgnored(`${described.type}: ${described.message}`)) return;
        reported.add(error);
        const group =
          typeof fingerprint === "string" && fingerprint !== "" ? fingerprint : undefined;
        const omitted = limiter.admit(limitKey(described, group), options.now());
        if (omitted === undefined) return;
        const causes = causesOf(error);
        options.send(
          {
            ...properties,
            ...options.platformProperties?.(),
            $error_type: described.type,
            $error_message: described.message,
            $error_level: level,
            $error_mechanism: mechanism,
            ...(described.stack !== "" && { $error_stack: described.stack }),
            ...(causes.length > 0 && { $error_causes: causes }),
            ...debugIdsOf([described, ...causes].map(({ stack }) => stack).join("\n")),
            ...(group !== undefined && { $error_fingerprint: group }),
            ...(omitted > 0 && { $error_omitted: omitted }),
          },
          level,
        );
      } catch {
        // Reporting an error must never be another one.
      } finally {
        isReporting = false;
      }
    },
  };
};
export type ErrorReporter = ReturnType<typeof makeErrorReporter>;
