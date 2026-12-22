import type { VoidhashConsent } from "./types";

export class VoidhashError extends Error {
  constructor(message: string, options?: { cause?: unknown }) {
    super(message);
    this.name = new.target.name;
    if (options?.cause) {
      this.cause = options.cause;
    }
  }
}

export class VoidhashConfigurationError extends VoidhashError {}

/** A method was called with an argument it cannot use; nothing was changed or sent. */
export class VoidhashInvalidArgumentError extends VoidhashError {}

/**
 * `setConsent()` could not record some of the choices, named in `choices`: sharing with ad
 * platforms was granted without analytics consent, or the browser refused to store the answer,
 * which then holds for this page only. Every other choice was recorded.
 */
export class VoidhashConsentError extends VoidhashError {
  readonly choices: ReadonlyArray<keyof VoidhashConsent>;

  constructor(choices: ReadonlyArray<keyof VoidhashConsent>, options?: { cause?: unknown }) {
    super(`Consent was not recorded for: ${choices.join(", ")}.`, options);
    this.choices = choices;
  }
}

export class VoidhashNotInitializedError extends VoidhashError {
  constructor(message = "Voidhash client has not been initialized.") {
    super(message);
  }
}

export class VoidhashDestroyedError extends VoidhashError {
  constructor() {
    super("Voidhash client has already been destroyed.");
  }
}

/**
 * Why `createLink()` made no link:
 *
 * - `noDestination`: the app has no store connected and no web address for links created in the
 *   app, so the link would lead nowhere.
 * - `archived`: your team archived the link this person has for the same content.
 * - `rateLimited`: too many new links at once. Try again later.
 * - `offline`: Voidhash could not be reached. Try again when the browser is back online.
 */
export type VoidhashLinkErrorReason = "noDestination" | "archived" | "rateLimited" | "offline";

/** `createLink()` made no link. Without a `reason`, Voidhash could not answer; try again later. */
export class VoidhashLinkError extends VoidhashError {
  // oxlint-disable-next-line effect/prefer-option-over-null -- the public API takes and returns plain values, so callers do not need Effect.
  readonly reason: VoidhashLinkErrorReason | undefined;

  constructor(message: string, options?: { cause?: unknown; reason?: VoidhashLinkErrorReason }) {
    super(message, options);
    this.reason = options?.reason;
  }
}

export class VoidhashFeatureFlagsError extends VoidhashError {}
