import * as MutableRef from "effect/MutableRef";
import * as Option from "effect/Option";
import { Atom, type AtomRegistry } from "effect/reactivity";
import { Result } from "better-result";

import type { VoidhashError } from "../errors";
import type { NativeTopic } from "../specs/VoidhashNativeClient.nitro";

/** What some of your app's push notifications are about, as the current person has it. */
export interface Topic {
  readonly id: string;
  readonly name: string;
  readonly description?: string;
  /** Whether the person gets the topic's push notifications: their choice, or else its default. */
  readonly isSubscribed: boolean;
}

/** The current person's topics as last read, with their later choices; `None` until a read answered. */
export const topicsAtom: Atom.Writable<Option.Option<ReadonlyArray<Topic>>> = Atom.keepAlive(
  Atom.make<Option.Option<ReadonlyArray<Topic>>>(Option.none()),
);

/** The diagnostic of a choice Voidhash refused, after which the native client dropped it. */
export const TOPIC_CHOICE_REFUSED = "PUSH_TOPIC_CHOICE_REFUSED";

const toTopic = ({ description, id, isSubscribed, name }: NativeTopic): Topic => ({
  id,
  name,
  ...(description === undefined ? {} : { description }),
  isSubscribed,
});

/**
 * The push topics of the native client, published in {@link topicsAtom}. The
 * native client stores choices and delivers them; a choice shows here as soon
 * as it is made.
 */
export const makeTopics = (options: {
  readonly atomRegistry: AtomRegistry.AtomRegistry;
  /** Identifies the person in effect, so topics read for the one before are not published. */
  readonly identity: () => unknown;
  readonly read: () => Promise<Result<ReadonlyArray<NativeTopic>, VoidhashError>>;
  readonly write: (topicId: string, subscribed: boolean) => Promise<Result<void, VoidhashError>>;
}) => {
  const { atomRegistry, identity } = options;
  /** Counts choices: a read that began before the latest one may answer without it. */
  const choices = MutableRef.make(0);

  const getTopics = async (): Promise<Result<ReadonlyArray<Topic>, VoidhashError>> => {
    const person = identity();
    const choicesBefore = MutableRef.get(choices);
    const read = (await options.read()).map((topics) => topics.map(toTopic));
    if (read.isErr() || identity() !== person) return read;
    if (MutableRef.get(choices) !== choicesBefore) return getTopics();
    atomRegistry.set(topicsAtom, Option.some(read.value));
    return read;
  };

  const setTopic = async (
    topicId: string,
    subscribed: boolean,
  ): Promise<Result<void, VoidhashError>> => {
    MutableRef.update(choices, (count) => count + 1);
    atomRegistry.update(topicsAtom, (current) =>
      Option.map(current, (topics) =>
        topics.map((topic) =>
          topic.id === topicId ? { ...topic, isSubscribed: subscribed } : topic,
        ),
      ),
    );
    const stored = await options.write(topicId, subscribed);
    // Not stored, so it is not the person's choice: show what they have.
    if (stored.isErr()) await getTopics();
    return stored;
  };

  /** Reads the topics again if they were read before, as after a refused choice. */
  const refresh = () => {
    if (Option.isSome(atomRegistry.get(topicsAtom))) void getTopics();
  };

  return { getTopics, refresh, setTopic };
};
