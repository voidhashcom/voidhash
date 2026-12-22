import * as Arr from "effect/Array";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as Result from "effect/Result";

/**
 * Returns the token your backend signed for the person with `distinctId`, or `null` when there is
 * none, such as after they signed out.
 */
export type VoidhashIdentityTokenProvider = (
  distinctId: string,
  // oxlint-disable-next-line effect/prefer-option-over-null -- app code answers with a plain value and needs no Effect.
) => Promise<string | null | undefined> | string | null | undefined;

const IDENTITY_TOKEN_FAILURE_REASONS = [
  "expired",
  "invalidSignature",
  "invalidToken",
  "providerFailed",
  "wrongPerson",
] as const;

/**
 * Why requests of the signed-in person go without a valid identity token.
 *
 * - `expired`: Voidhash refused the token as expired, also after a new one was asked for.
 * - `invalidSignature`: it was not signed with a key the app has in Studio.
 * - `wrongPerson`: it was signed for someone else.
 * - `invalidToken`: it is not a token Voidhash takes, such as one for another app, one that lives
 *   longer than an hour, or one not signed with ES256.
 * - `providerFailed`: the `identityToken` callback threw, took too long, or gave no token although
 *   the app requires one.
 */
export type IdentityTokenFailureReason = (typeof IDENTITY_TOKEN_FAILURE_REASONS)[number];

export interface IdentityTokenFailure {
  /** The person the token was for. */
  readonly distinctId: string;
  /** Human-readable description, safe to log. */
  readonly message: string;
  readonly reason: IdentityTokenFailureReason;
}

/**
 * The app's callbacks as the native client calls them (`setIdentityTokenCallbacks`), which keeps
 * the tokens, times the callback and sends them.
 */
export interface IdentityTokenCallbacks {
  readonly getToken: (distinctId: string) => Promise<string>;
  readonly onFailure: (distinctId: string, reason: string, message: string) => void;
}

/** The app's `identityToken` and `onIdentityTokenFailure`; `reportThrown` hears what the second throws. */
export const makeIdentityTokenCallbacks = (
  provider: VoidhashIdentityTokenProvider,
  onFailure: Option.Option<(failure: IdentityTokenFailure) => void>,
  reportThrown: (error: unknown) => void,
): IdentityTokenCallbacks => ({
  getToken: async (distinctId) => {
    const token: unknown = await provider(distinctId);
    // The native client tells no token from a wrong one by the empty string.
    return P.isString(token) ? token : "";
  },
  onFailure: (distinctId, reason, message) => {
    const known = Arr.findFirst(
      IDENTITY_TOKEN_FAILURE_REASONS,
      (candidate) => candidate === reason,
    );
    const outcome = Result.try({
      catch: (error) => error,
      try: () =>
        Option.map(onFailure, (tell) =>
          tell({
            distinctId,
            message,
            reason: Option.getOrElse(known, () => "providerFailed" as const),
          }),
        ),
    });
    if (Result.isFailure(outcome)) reportThrown(outcome.failure);
  },
});
