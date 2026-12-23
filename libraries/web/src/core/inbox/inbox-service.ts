import * as Arr from "effect/Array";
import * as Clock from "effect/Clock";
import * as Context from "effect/Context";
import * as Effect from "effect/Effect";
import * as Fiber from "effect/Fiber";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as Result from "effect/Result";
import * as Semaphore from "effect/Semaphore";

import type { InboxMessage } from "../../types";
import { CacheManager } from "../caching/cache-manager";
import { Diagnostics } from "../diagnostics";
import { EventBusProvider } from "../event-bus";
import { IdentityManager } from "../identity/identity-manager";
import { IdentityTokens } from "../identity/identity-tokens";
import { isJsonObject } from "../json";
import {
  ApiClient,
  SdkRequestError,
  decodeInbox,
  errorBodyOf,
  statusOf,
} from "../networking/api-client";
import { backoffMs, isRefusal } from "../networking/network-policy";

/** The messages last read, with the person they are for. */
const INBOX_KEY = "inbox";

/** What people did to messages that Voidhash has not confirmed yet, oldest first. No content. */
const CHANGES_KEY = "inbox-changes";

/** Voidhash takes no more of each in one request. */
const CHANGES_PER_REQUEST = 200;

/** A page looked at again and again asks no more often than this. */
const REFRESH_INTERVAL_MS = 60_000;

/** The longest one timer waits for a message to expire; browsers fire one of a month at once. */
const EXPIRY_WAIT_MS = 3_600_000;

/** One change, for the person who made it: they may sign out before it is delivered. */
interface InboxChange {
  readonly distinctId: string;
  readonly id: string;
  readonly kind: "deleted" | "read";
}

const isInboxChange = (value: unknown): value is InboxChange =>
  isJsonObject(value) &&
  P.isString(value.distinctId) &&
  P.isString(value.id) &&
  (value.kind === "deleted" || value.kind === "read");

const isSame = (one: InboxChange) => (other: InboxChange) =>
  one.distinctId === other.distinctId && one.id === other.id && one.kind === other.kind;

/**
 * The current person's inbox. Its messages are kept in the browser for the
 * person they are for. What the person does to one is stored first and
 * delivered in the background, so it survives an outage and a reload.
 */
export const makeInboxService = Effect.fnUntraced(function* makeInboxService() {
  const apiClient = yield* ApiClient;
  const cacheManager = yield* CacheManager;
  const diagnostics = yield* Diagnostics;
  const eventBus = yield* EventBusProvider;
  const identityManager = yield* IdentityManager;
  const identityTokens = yield* IdentityTokens;
  const serviceScope = yield* Effect.scope;

  // One request at a time, so a list never lacks a change that was on its way
  // when it was read.
  const requests = Semaphore.makeUnsafe(1);
  let retryFiber = Option.none<Fiber.Fiber<void>>();
  let expiryFiber = Option.none<Fiber.Fiber<void>>();
  let failedAttempts = 0;

  // Whether there may be messages this page was not told about, whenever it last asked.
  let isStale = true;
  let askedAt = 0;
  let isRefreshing = false;
  let announced = "";

  const isShown = () => eventBus.hasListeners("inbox-updated");

  const isCurrent = (distinctId: string) =>
    Option.contains(identityManager.getDistinctId(), distinctId);

  const readChanges = () =>
    Effect.map(cacheManager.readStoredList(CHANGES_KEY), Arr.filter(isInboxChange));

  /** The messages kept for `distinctId` that have not expired, with what is still to deliver applied. */
  const readMessages = (distinctId: string) =>
    Effect.gen(function* readMessages() {
      const hit = yield* cacheManager.get<unknown>(INBOX_KEY);
      const kept = Option.flatMap(hit, ({ value }) =>
        isJsonObject(value) && value.distinctId === distinctId ? decodeInbox(value) : Option.none(),
      );
      const changes = (yield* readChanges()).filter((change) => change.distinctId === distinctId);
      const now = yield* Clock.currentTimeMillis;
      const has = (id: string, kind: InboxChange["kind"]) =>
        changes.some((change) => change.id === id && change.kind === kind);
      return Option.map(kept, (messages) =>
        messages
          .filter(({ expiresAt, id }) => expiresAt > now && !has(id, "deleted"))
          .map((message) => (has(message.id, "read") ? { ...message, isRead: true } : message)),
      );
    });

  const writeMessages = (distinctId: string, messages: ReadonlyArray<InboxMessage>) =>
    cacheManager.set(INBOX_KEY, { distinctId, messages });

  const tell = (messages: ReadonlyArray<InboxMessage>) => {
    const text = JSON.stringify(messages);
    if (text === announced) return;
    announced = text;
    eventBus.emit("inbox-updated", messages);
  };

  /** Tells the page what is in the current person's inbox, and again when a message expires. */
  const announce = (distinctId: string): Effect.Effect<void> =>
    Effect.gen(function* tellMessages() {
      const messages = yield* readMessages(distinctId);
      if (Option.isNone(messages) || !isCurrent(distinctId) || !isShown()) return;
      tell(messages.value);
      if (Option.isSome(expiryFiber)) yield* Fiber.interrupt(expiryFiber.value);
      if (Arr.isReadonlyArrayEmpty(messages.value)) return;
      const next = Math.min(...messages.value.map(({ expiresAt }) => expiresAt));
      const wait = Math.min(next - (yield* Clock.currentTimeMillis), EXPIRY_WAIT_MS);
      expiryFiber = Option.some(
        yield* Effect.forkIn(
          Effect.gen(function* announceExpiry() {
            yield* Effect.sleep(wait);
            expiryFiber = Option.none();
            yield* announce(distinctId);
          }),
          serviceScope,
        ),
      );
    });

  const scheduleRetry = () =>
    Effect.gen(function* scheduleRetry() {
      if (Option.isSome(retryFiber)) return;
      failedAttempts += 1;
      const delay = yield* backoffMs(failedAttempts);
      retryFiber = Option.some(
        yield* Effect.forkIn(
          Effect.gen(function* retryChanges() {
            yield* Effect.sleep(delay);
            retryFiber = Option.none();
            yield* requests.withPermit(deliverChanges());
          }),
          serviceScope,
        ),
      );
    });

  /**
   * Sends what waits, oldest first, and stops at what Voidhash could not take
   * now. Only its own refusal drops a change. What the people of `waiting` did,
   * whose identity token the app has not given yet, holds up nobody else's.
   */
  const deliverChanges = (waiting: ReadonlyArray<string> = []): Effect.Effect<void> =>
    Effect.gen(function* deliverNextChanges() {
      const changes = yield* readChanges();
      const distinctId = changes.find((change) => !waiting.includes(change.distinctId))?.distinctId;
      if (distinctId === undefined) {
        if (waiting.some(isCurrent)) return yield* scheduleRetry();
        failedAttempts = 0;
        return;
      }
      const batch = changes
        .filter((change) => change.distinctId === distinctId)
        .slice(0, CHANGES_PER_REQUEST);
      const idsOf = (kind: InboxChange["kind"]) =>
        batch.filter((change) => change.kind === kind).map(({ id }) => id);
      const outcome = yield* Effect.result(
        identityManager.sendAwaited(
          "inbox.change",
          apiClient.sdk.changeInbox({
            headers: identityManager.buildHeaders(distinctId),
            payload: { deletedIds: idsOf("deleted"), readIds: idsOf("read") },
          }),
        ),
      );
      if (Result.isFailure(outcome)) {
        const body = errorBodyOf(outcome.failure);
        if (identityTokens.isAwaited(body)) return yield* deliverChanges([...waiting, distinctId]);
        const status = statusOf(outcome.failure);
        if (!Option.exists(status, (code) => isRefusal(code, body, "api"))) {
          return yield* scheduleRetry();
        }
        yield* diagnostics.report({
          code: "INBOX_CHANGE_REFUSED",
          ...Option.match(status, { onNone: () => ({}), onSome: (httpStatus) => ({ httpStatus }) }),
          kind: "transport",
          message: "Voidhash refused what was read or deleted in the inbox, so it was dropped.",
          operation: "inbox.change",
          retryable: false,
        });
      } else {
        // The messages kept stay as they are shown once the changes leave the queue.
        const messages = yield* readMessages(distinctId);
        if (Option.isSome(messages)) yield* writeMessages(distinctId, messages.value);
      }
      const left = yield* readChanges();
      yield* cacheManager.set(
        CHANGES_KEY,
        left.filter((change) => !batch.some(isSame(change))),
      );
      yield* announce(distinctId);
      return yield* deliverChanges(waiting);
    });

  /** Delivers what waits in the background, without waiting for a scheduled retry. */
  const retryNow = () =>
    Effect.gen(function* retryNow() {
      if (Option.isSome(retryFiber)) yield* Fiber.interrupt(retryFiber.value);
      retryFiber = Option.none();
      if (Arr.isReadonlyArrayEmpty(yield* readChanges())) return;
      yield* Effect.forkIn(requests.withPermit(deliverChanges()), serviceScope);
    });

  /** Asks for the messages of `distinctId`, after delivering what was done to them. */
  const ask = (distinctId: string) =>
    Effect.gen(function* ask() {
      isStale = false;
      askedAt = yield* Clock.currentTimeMillis;
      const outcome = yield* requests.withPermit(
        Effect.gen(function* fetchMessages() {
          yield* deliverChanges();
          const fetched = yield* Effect.result(
            identityManager.sendAwaited(
              "inbox.list",
              apiClient.sdk.listInbox({ headers: identityManager.buildHeaders(distinctId) }),
            ),
          );
          if (Result.isSuccess(fetched) && isCurrent(distinctId)) {
            yield* writeMessages(distinctId, fetched.success);
            yield* announce(distinctId);
          }
          return fetched;
        }),
      );
      if (Result.isFailure(outcome)) isStale = true;
      return outcome;
    });

  /** Asks until nothing changed meanwhile, or until Voidhash cannot be reached. */
  const askWhileStale = (): Effect.Effect<void> =>
    Effect.gen(function* askAgain() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) return;
      // Asked for again when the page is looked at or the network is back.
      if (Result.isFailure(yield* ask(distinctId.value))) return;
      if (isStale) yield* askWhileStale();
    });

  /** Asks for the messages in the background, unless it just did and nothing changed since. */
  const refresh = () =>
    Effect.gen(function* refresh() {
      const now = yield* Clock.currentTimeMillis;
      if (!isStale && now - askedAt < REFRESH_INTERVAL_MS) return;
      isStale = true;
      // The one under way asks once more: it may be another person's by now.
      if (isRefreshing) return;
      isRefreshing = true;
      yield* Effect.forkIn(
        Effect.ensuring(
          askWhileStale(),
          Effect.sync(() => {
            isRefreshing = false;
          }),
        ),
        serviceScope,
      );
    });

  /**
   * The current person's messages, the newest first. When Voidhash cannot be
   * reached they are the ones kept in this browser, and it fails only without
   * any. What is still to deliver is applied either way.
   */
  const getMessages = (): Effect.Effect<ReadonlyArray<InboxMessage>, SdkRequestError> =>
    Effect.gen(function* getCurrentMessages() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) {
        return yield* new SdkRequestError({
          cause: "The client has no distinct id yet.",
          operation: "inbox.list",
          status: Option.none(),
        });
      }
      const outcome = yield* ask(distinctId.value);
      // Someone else signed in meanwhile, who must not get this person's.
      if (!isCurrent(distinctId.value)) return yield* getMessages();
      const messages = yield* readMessages(distinctId.value);
      return Option.isSome(messages) ? messages.value : yield* Effect.fromResult(outcome);
    });

  /** The ids of the current person's unread messages, asked for only when the browser keeps none. */
  const unreadIds = (distinctId: string) =>
    Effect.gen(function* unreadIds() {
      const kept = yield* readMessages(distinctId);
      const messages = Option.isSome(kept) ? kept.value : yield* getMessages();
      return messages.filter(({ isRead }) => !isRead).map(({ id }) => id);
    });

  /**
   * Stores what the current person did to a message, or to all unread ones
   * with the id `all`, announces it and starts its delivery.
   */
  const change = (messageId: string, kind: InboxChange["kind"]) =>
    Effect.gen(function* change() {
      const owner = identityManager.getDistinctId();
      if (Option.isNone(owner)) return;
      const distinctId = owner.value;
      const ids = messageId === "all" ? yield* unreadIds(distinctId) : [messageId];
      const changes = yield* readChanges();
      // A message that is deleted needs no more telling that it was read.
      const added = ids
        .map((id) => ({ distinctId, id, kind }))
        .filter(
          (next) =>
            !changes.some(isSame(next)) && !changes.some(isSame({ ...next, kind: "deleted" })),
        );
      if (Arr.isReadonlyArrayEmpty(added)) return;
      yield* cacheManager.set(CHANGES_KEY, [
        ...changes.filter(
          (known) => !added.some((next) => isSame({ ...next, kind: known.kind })(known)),
        ),
        ...added,
      ]);
      yield* announce(distinctId);
      yield* retryNow();
    });

  /** Delivers what waits, and asks for the messages if the page shows them. */
  const resume = () => Effect.andThen(retryNow(), () => (isShown() ? refresh() : Effect.void));

  /**
   * Follows the person now in effect: forgets the messages of anyone else, and
   * shows and asks for the person's own if the page shows them.
   */
  const follow = () =>
    Effect.gen(function* follow() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) return;
      const kept = yield* cacheManager.get<unknown>(INBOX_KEY);
      if (
        Option.exists(
          kept,
          ({ value }) => !isJsonObject(value) || value.distinctId !== distinctId.value,
        )
      ) {
        yield* cacheManager.delete(INBOX_KEY);
        // Whoever sees the list must not see the previous person's until theirs is there.
        if (announced !== "") tell([]);
      }
      yield* announce(distinctId.value);
      isStale = true;
      yield* resume();
    });

  /** The page began to show the messages: gives `listener` those kept, and asks for new ones. */
  const show = (listener: (messages: ReadonlyArray<InboxMessage>) => void) =>
    Effect.gen(function* show() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) return;
      const before = announced;
      yield* announce(distinctId.value);
      const messages = yield* readMessages(distinctId.value);
      // Those told before are not told again to everyone.
      if (announced === before && Option.isSome(messages)) listener(messages.value);
      yield* refresh();
    });

  return { change, follow, getMessages, resume, show };
});

export class InboxService extends Context.Service<
  InboxService,
  Effect.Success<ReturnType<typeof makeInboxService>>
>()("web-voidhash/InboxService") {}
