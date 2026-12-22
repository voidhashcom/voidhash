import * as Arr from "effect/Array";
import * as Clock from "effect/Clock";
import * as Context from "effect/Context";
import * as Effect from "effect/Effect";
import * as Fiber from "effect/Fiber";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import * as Result from "effect/Result";
import * as Semaphore from "effect/Semaphore";

import type { Topic } from "../../types";
import { CacheManager } from "../caching/cache-manager";
import { Diagnostics } from "../diagnostics";
import { EventBusProvider } from "../event-bus";
import { IdentityManager } from "../identity/identity-manager";
import { IdentityTokens } from "../identity/identity-tokens";
import { isJsonObject } from "../json";
import {
  ApiClient,
  SdkRequestError,
  decodeTopics,
  errorBodyOf,
  statusOf,
} from "../networking/api-client";
import { backoffMs, isRefusal } from "../networking/network-policy";

/** The topics last read, with the person they were read for. */
const TOPICS_KEY = "push-topics";

/** The choices Voidhash has not confirmed yet, oldest first. */
const CHOICES_KEY = "push-topic-choices";

/** One choice, for the person who made it: they may sign out before it is delivered. */
interface TopicChoice {
  readonly chosenAt: number;
  readonly distinctId: string;
  readonly isSubscribed: boolean;
  readonly topicId: string;
}

const isTopicChoice = (value: unknown): value is TopicChoice =>
  isJsonObject(value) &&
  P.isNumber(value.chosenAt) &&
  P.isString(value.distinctId) &&
  P.isBoolean(value.isSubscribed) &&
  P.isString(value.topicId);

/**
 * What the current person's push notifications can be about. A choice is
 * stored on the device first and delivered in the background, with the time
 * it was made, so it survives an outage and a reload.
 */
export const makePushTopicService = Effect.fnUntraced(function* makePushTopicService() {
  const apiClient = yield* ApiClient;
  const cacheManager = yield* CacheManager;
  const diagnostics = yield* Diagnostics;
  const eventBus = yield* EventBusProvider;
  const identityManager = yield* IdentityManager;
  const identityTokens = yield* IdentityTokens;
  const serviceScope = yield* Effect.scope;

  // One request at a time, so a list read while a choice is on its way cannot
  // answer with what the person had before it.
  const requests = Semaphore.makeUnsafe(1);
  let retryFiber = Option.none<Fiber.Fiber<void>>();
  let failedAttempts = 0;

  const readChoices = () =>
    Effect.map(cacheManager.readStoredList(CHOICES_KEY), Arr.filter(isTopicChoice));

  /** The topics last read for `distinctId`, with the choices still to deliver applied. */
  const readTopics = (distinctId: string) =>
    Effect.gen(function* readTopics() {
      const hit = yield* cacheManager.get<unknown>(TOPICS_KEY);
      const topics = Option.flatMap(hit, ({ value }) =>
        isJsonObject(value) && value.distinctId === distinctId
          ? decodeTopics(value)
          : Option.none(),
      );
      const choices = Arr.filter(
        yield* readChoices(),
        (choice) => choice.distinctId === distinctId,
      );
      return Option.map(topics, (list) =>
        list.map((topic) => {
          const choice = choices.find(({ topicId }) => topicId === topic.id);
          return choice ? { ...topic, isSubscribed: choice.isSubscribed } : topic;
        }),
      );
    });

  const writeTopics = (distinctId: string, topics: ReadonlyArray<Topic>) =>
    cacheManager.set(TOPICS_KEY, { distinctId, topics });

  const isCurrent = (distinctId: string) =>
    Option.contains(identityManager.getDistinctId(), distinctId);

  /** Tells the page's listeners what the current person now has. */
  const announce = (distinctId: string) =>
    Effect.map(readTopics(distinctId), (topics) => {
      if (Option.isSome(topics) && isCurrent(distinctId)) {
        eventBus.emit("push-topics-updated", { distinctId, topics: topics.value });
      }
    });

  const removeChoice = (done: TopicChoice) =>
    Effect.flatMap(readChoices(), (choices) =>
      cacheManager.set(
        CHOICES_KEY,
        // A newer choice about the same topic stays.
        Arr.filter(
          choices,
          (choice) =>
            choice.distinctId !== done.distinctId ||
            choice.topicId !== done.topicId ||
            choice.chosenAt !== done.chosenAt,
        ),
      ),
    );

  const scheduleRetry = () =>
    Effect.gen(function* scheduleRetry() {
      if (Option.isSome(retryFiber)) return;
      failedAttempts += 1;
      const delay = yield* backoffMs(failedAttempts);
      retryFiber = Option.some(
        yield* Effect.forkIn(
          Effect.andThen(Effect.sleep(delay), () => {
            retryFiber = Option.none();
            return requests.withPermit(deliverChoices());
          }),
          serviceScope,
        ),
      );
    });

  /**
   * Sends the stored choices, oldest first, and stops at one Voidhash could
   * not take now. Only Voidhash's own refusal drops a choice, as one about a
   * topic that no longer exists; the person then has what they had before.
   *
   * The choices of `waiting`, the people whose identity token the app has not
   * given yet, hold up nobody else's. The app can rarely give the token of
   * someone who signed out, so theirs are left to the next delivery.
   */
  const deliverChoices = (waiting: ReadonlyArray<string> = []): Effect.Effect<void> =>
    Effect.gen(function* deliverNextChoice() {
      const choices = yield* readChoices();
      const choice = choices.find(({ distinctId }) => !waiting.includes(distinctId));
      if (!choice) {
        if (waiting.some(isCurrent)) return yield* scheduleRetry();
        failedAttempts = 0;
        return;
      }
      const outcome = yield* Effect.result(
        identityManager.sendAwaited(
          "pushTopics.set",
          apiClient.sdk.setPushTopic({
            headers: identityManager.buildHeaders(choice.distinctId),
            payload: {
              // oxlint-disable-next-line effect/use-clock-service -- formats the time read from the Clock service.
              chosenAt: new Date(choice.chosenAt).toISOString(),
              isSubscribed: choice.isSubscribed,
            },
            topicId: choice.topicId,
          }),
        ),
      );
      if (Result.isFailure(outcome)) {
        if (identityTokens.isAwaited(errorBodyOf(outcome.failure))) {
          return yield* deliverChoices([...waiting, choice.distinctId]);
        }
        const status = statusOf(outcome.failure);
        if (!Option.exists(status, (code) => isRefusal(code, errorBodyOf(outcome.failure), "api")))
          return yield* scheduleRetry();
        yield* diagnostics.report({
          code: "PUSH_TOPIC_CHOICE_REFUSED",
          ...Option.match(status, { onNone: () => ({}), onSome: (httpStatus) => ({ httpStatus }) }),
          kind: "transport",
          message: `Voidhash refused the choice about the push topic "${choice.topicId}", so it was dropped.`,
          operation: "pushTopics.set",
          retryable: false,
        });
      }
      // Delivered, so the topics last read keep it once it leaves the queue.
      const topics = yield* readTopics(choice.distinctId);
      if (Result.isSuccess(outcome) && Option.isSome(topics)) {
        yield* writeTopics(choice.distinctId, topics.value);
      }
      yield* removeChoice(choice);
      if (Result.isFailure(outcome)) yield* announce(choice.distinctId);
      return yield* deliverChoices(waiting);
    });

  /** Delivers the stored choices in the background, without waiting for a scheduled retry. */
  const retryNow = () =>
    Effect.gen(function* retryNow() {
      yield* Option.match(retryFiber, {
        onNone: () => Effect.void,
        onSome: (fiber) => Fiber.interrupt(fiber),
      });
      retryFiber = Option.none();
      if (Arr.isReadonlyArrayEmpty(yield* readChoices())) return;
      yield* Effect.forkIn(requests.withPermit(deliverChoices()), serviceScope);
    });

  /**
   * The app's topics as the current person has them. When Voidhash cannot be
   * reached they are the ones last read on this device, and it fails only
   * without any. Choices still to deliver are applied either way.
   */
  const getTopics = () =>
    Effect.gen(function* getTopics() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) {
        return yield* new SdkRequestError({
          cause: "The client has no distinct id yet.",
          operation: "pushTopics.list",
          status: Option.none(),
        });
      }
      const outcome = yield* requests.withPermit(
        Effect.gen(function* fetchTopics() {
          yield* deliverChoices();
          const fetched = yield* Effect.result(
            identityManager.sendAwaited(
              "pushTopics.list",
              apiClient.sdk.listPushTopics({
                headers: identityManager.buildHeaders(distinctId.value),
              }),
            ),
          );
          if (Result.isSuccess(fetched) && isCurrent(distinctId.value)) {
            yield* writeTopics(distinctId.value, fetched.success);
            yield* announce(distinctId.value);
          }
          return fetched;
        }),
      );
      const topics = yield* readTopics(distinctId.value);
      if (Option.isSome(topics)) return topics.value;
      // The person changed while the request was out: the answer is still theirs.
      return yield* Effect.fromResult(outcome);
    });

  /** Stores the current person's choice, announces it and starts its delivery. */
  const setTopic = (topicId: string, isSubscribed: boolean) =>
    Effect.gen(function* setTopic() {
      const distinctId = identityManager.getDistinctId();
      if (Option.isNone(distinctId)) return;
      const chosenAt = yield* Clock.currentTimeMillis;
      const choices = yield* readChoices();
      yield* cacheManager.set(CHOICES_KEY, [
        ...choices.filter(
          (choice) => choice.distinctId !== distinctId.value || choice.topicId !== topicId,
        ),
        { chosenAt, distinctId: distinctId.value, isSubscribed, topicId },
      ]);
      yield* announce(distinctId.value);
      yield* retryNow();
    });

  return { getTopics, retryNow, setTopic };
});

export class PushTopicService extends Context.Service<
  PushTopicService,
  Effect.Success<ReturnType<typeof makePushTopicService>>
>()("web-voidhash/PushTopicService") {}
