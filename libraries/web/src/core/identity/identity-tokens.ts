import * as Clock from "effect/Clock";
import * as Context from "effect/Context";
import * as Deferred from "effect/Deferred";
import * as Effect from "effect/Effect";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as Result from "effect/Result";

import type { IdentityTokenFailureReason } from "../../types";
import { EventBusProvider } from "../event-bus";
import { isJsonObject, parseJson } from "../json";
import type { HttpResponse } from "../networking/http";
import { SdkConfiguration } from "../sdk-configuration";
import { isAnonymousDistinctId } from "./anonymous-id";

/** Sent in place of a token by a client that can sign but has no token now. */
const PENDING = "pending";
/** How long one request waits for the app's callback before it goes out without a token. */
const WAIT_MS = 5_000;
/** The same for a request Voidhash also answers without a token, such as resolving a flow. */
const SHORT_WAIT_MS = 2_000;
/** A callback that has not answered by then is asked again. */
const CALLBACK_TIMEOUT_MS = 30_000;
/** How long before it expires a token is replaced. */
const REFRESH_AHEAD_MS = 60_000;
/** How long the callback is left alone after it gave no usable token. */
const PAUSE_MS = 10_000;
/** The same for a person who is not signed in now, whose token the app can rarely get. */
const PAUSE_FOR_OTHERS_MS = 5 * 60_000;
/** How long requests are held back once Voidhash said it takes none without a token. */
const REQUIRED_MS = 5 * 60_000;

interface HeldToken {
  readonly expiresAt: number;
  readonly refreshAt: number;
  readonly token: string;
}

/** The claims the SDK needs of a token. Only Voidhash checks the signature. */
const readClaims = (token: string) =>
  Option.flatMap(Option.fromUndefinedOr(token.split(".")[1]), (part) =>
    Option.filter(
      Option.flatMap(
        Option.liftThrowable(() =>
          new TextDecoder().decode(
            Uint8Array.from(atob(part.replaceAll("-", "+").replaceAll("_", "/")), (character) =>
              character.charCodeAt(0),
            ),
          ),
        )(),
        parseJson,
      ),
      (claims): claims is { exp: number; iat: number; sub: string } =>
        isJsonObject(claims) &&
        P.isString(claims.sub) &&
        P.isNumber(claims.iat) &&
        P.isNumber(claims.exp) &&
        claims.exp > claims.iat,
    ),
  );

/** Voidhash's words for a refused token, as the app hears them. */
const reasonOf = (body: unknown): IdentityTokenFailureReason => {
  const reason = isJsonObject(body) ? body.reason : undefined;
  if (reason === "expired") return "expired";
  if (reason === "wrong_person") return "wrongPerson";
  return reason === "invalid_signature" || reason === "unknown_key"
    ? "invalidSignature"
    : "invalidToken";
};

/** What Voidhash said about the identity token of a request it refused, if that is why. */
const verdictOf = (body: unknown) => {
  if (!isJsonObject(body)) return undefined;
  if (
    P.isTagged(body, "Api/SdkIdentityTokenInvalidError") ||
    body.code === "identity_token_invalid"
  ) {
    return "invalid";
  }
  return P.isTagged(body, "Api/SdkIdentityTokenRequiredError") ||
    body.code === "identity_token_required"
    ? "required"
    : undefined;
};

/**
 * The tokens that prove whose requests these are, from the app's `identityToken` callback. They
 * are kept in memory only, by person: work queued for someone who has signed out can still be
 * sent with theirs. The callback runs once at a time per person, and never holds up a request
 * for more than {@link WAIT_MS}.
 */
export const makeIdentityTokens = Effect.fnUntraced(function* makeIdentityTokens() {
  const config = yield* SdkConfiguration;
  const eventBus = yield* EventBusProvider;
  const callback = config.identityToken;

  const held = new Map<string, HeldToken>();
  const asked = new Map<
    string,
    { readonly answered: Deferred.Deferred<void>; isLate: boolean; readonly startedAt: number }
  >();
  const pausedUntil = new Map<string, number>();
  // People a request went out for without a token, whose work waits for one.
  const waiting = new Set<string>();
  let requiredUntil = 0;
  let currentPerson = () => Option.none<string>();

  const isCurrent = (person: string) => Option.contains(currentPerson(), person);

  /** Tells the app, for the person signed in; what someone else left behind is not its concern. */
  const report = (person: string, reason: IdentityTokenFailureReason, message: string) => {
    if (!isCurrent(person)) return;
    Result.try({
      catch: (error) => error,
      try: () => config.onIdentityTokenFailure?.({ distinctId: person, message, reason }),
    });
  };

  const pause = (person: string) =>
    Effect.map(Clock.currentTimeMillis, (now) => {
      pausedUntil.set(person, now + (isCurrent(person) ? PAUSE_MS : PAUSE_FOR_OTHERS_MS));
    });

  const fail = (person: string, reason: IdentityTokenFailureReason, message: string) =>
    Effect.map(pause(person), () => report(person, reason, message));

  const accept = (person: string, token: unknown) =>
    Effect.gen(function* accept() {
      // The app has no token for this person now, such as after they signed out.
      if (!P.isString(token) || token === "") return yield* pause(person);
      const claims = readClaims(token);
      if (Option.isNone(claims)) {
        return yield* fail(person, "invalidToken", "The identityToken callback returned no JWT.");
      }
      const { exp, iat, sub } = claims.value;
      if (sub !== person) {
        return yield* fail(
          person,
          "wrongPerson",
          "The identityToken callback returned a token signed for another person.",
        );
      }
      const now = yield* Clock.currentTimeMillis;
      const lifetime = (exp - iat) * 1000;
      const left = exp * 1000 - now;
      // By the token's own lifetime when this device's clock says it has expired.
      const lasts = left > 0 ? Math.min(left, lifetime) : lifetime;
      held.set(person, {
        expiresAt: now + lasts,
        refreshAt: now + Math.max(lasts - REFRESH_AHEAD_MS, lasts / 2),
        token,
      });
      pausedUntil.delete(person);
      if (waiting.delete(person)) eventBus.emit("identity-token-arrived", undefined);
    });

  /** Asks the app for a token, or joins the call already running for that person. */
  const ask = (person: string, getToken: NonNullable<typeof callback>) =>
    Effect.gen(function* ask() {
      const running = asked.get(person);
      if (running) return running;
      const request = {
        answered: Deferred.makeUnsafe<void>(),
        isLate: false,
        startedAt: yield* Clock.currentTimeMillis,
      };
      asked.set(person, request);
      yield* Effect.forkDetach(
        Effect.tryPromise({ catch: (error) => error, try: async () => getToken(person) }).pipe(
          Effect.timeoutOrElse({
            duration: CALLBACK_TIMEOUT_MS,
            orElse: () => Effect.fail(undefined),
          }),
          Effect.matchEffect({
            onFailure: () => fail(person, "providerFailed", "The identityToken callback failed."),
            onSuccess: (token) => accept(person, token),
          }),
          Effect.ensuring(
            Effect.suspend(() => {
              asked.delete(person);
              return Deferred.succeed(request.answered, undefined);
            }),
          ),
        ),
        { startImmediately: true },
      );
      return request;
    });

  /** The token to send for `person` without asking the app; none when they need no token. */
  const heldFor = (person: string) =>
    callback === undefined || isAnonymousDistinctId(person)
      ? Effect.succeed(Option.none<string>())
      : Effect.map(Clock.currentTimeMillis, (now) => {
          const token = held.get(person);
          return Option.some(token && now < token.expiresAt ? token.token : PENDING);
        });

  /** The token to send for `person`, from the app when none is held. */
  const tokenFor = (person: string, waitMs = WAIT_MS) =>
    Effect.gen(function* tokenFor() {
      const before = yield* heldFor(person);
      const now = yield* Clock.currentTimeMillis;
      const token = held.get(person);
      if (
        callback === undefined ||
        Option.isNone(before) ||
        (token && now < token.refreshAt) ||
        now < (pausedUntil.get(person) ?? 0)
      ) {
        return before;
      }
      const request = yield* ask(person, callback);
      // One about to expire is good for this request.
      if (before.value !== PENDING) return before;
      const answered = yield* Effect.timeoutOption(
        Deferred.await(request.answered),
        Math.max(request.startedAt + waitMs - now, 0),
      );
      if (Option.isNone(answered) && waitMs === WAIT_MS && !request.isLate) {
        request.isLate = true;
        report(
          person,
          "providerFailed",
          `The identityToken callback took more than ${WAIT_MS / 1000} seconds. Requests wait for it.`,
        );
      }
      return yield* heldFor(person);
    });

  /**
   * Sends a request made for `person` with their token. A refused token is replaced once. While
   * Voidhash takes no request without a token and there is none, the request is not sent, and is
   * answered here the way Voidhash would, unless `isOptional` says that Voidhash answers it anyway.
   */
  const send = <E>(
    person: string,
    request: (token: Option.Option<string>) => Effect.Effect<HttpResponse, E>,
    isOptional = false,
  ): Effect.Effect<HttpResponse, E> =>
    Effect.gen(function* sendWithToken() {
      const token = yield* tokenFor(person, isOptional ? SHORT_WAIT_MS : WAIT_MS);
      const isPending = Option.contains(token, PENDING);
      if (isPending) {
        waiting.add(person);
        if (!isOptional && (yield* Clock.currentTimeMillis) < requiredUntil) {
          return {
            headers: {},
            json: Option.some({ code: "identity_token_required" }),
            status: 400,
          };
        }
      }
      const response = yield* request(token);
      const verdict = verdictOf(Option.getOrUndefined(response.json));
      if (Option.isNone(token) || verdict === undefined) return response;
      if (verdict === "required") {
        requiredUntil = (yield* Clock.currentTimeMillis) + REQUIRED_MS;
        report(
          person,
          "providerFailed",
          "Voidhash needs an identity token for this person, and the identityToken callback gave none.",
        );
        return response;
      }

      if (held.get(person)?.token === token.value) held.delete(person);
      const next = yield* tokenFor(person);
      const isNew = Option.isSome(next) && next.value !== PENDING && next.value !== token.value;
      const retried = isNew ? yield* request(next) : response;
      const refusal = Option.getOrUndefined(retried.json);
      if (verdictOf(refusal) === "invalid") {
        held.delete(person);
        waiting.add(person);
        yield* fail(
          person,
          reasonOf(refusal),
          isJsonObject(refusal) && P.isString(refusal.message)
            ? refusal.message
            : "Voidhash refused the identity token.",
        );
      }
      return retried;
    });

  return {
    /** Reads whose failures the app hears about. */
    follow: (person: () => Option.Option<string>) => {
      currentPerson = person;
    },
    heldFor,
    /** Whether a request was refused for want of a token the app can still give, so it waits. */
    isAwaited: (body: unknown) => callback !== undefined && verdictOf(body) !== undefined,
    isPending: Option.contains(PENDING),
    /** Asks the app at the next request, as someone just signed in. */
    resume: (person: string) => {
      pausedUntil.delete(person);
    },
    send,
  };
});

export class IdentityTokens extends Context.Service<
  IdentityTokens,
  Effect.Success<ReturnType<typeof makeIdentityTokens>>
>()("web-voidhash/IdentityTokens") {}
