import * as Effect from "effect/Effect";
import * as Option from "effect/Option";

import type { CacheAdapter } from "../cache-adapter";

/**
 * Memory plus localStorage. All browser storage calls are synchronous and can
 * throw, even after the initial probe. Keep them behind one guard and return
 * the in-memory result when storage becomes unavailable.
 */
export const makeBrowserCacheAdapter = (options?: {
  readonly mayPersist?: (key: string) => boolean;
}): CacheAdapter["Service"] => {
  const mayPersist = options?.mayPersist ?? (() => true);
  const memory = new Map<string, string>();
  // A refresh must not drop a value the device refused or may not hold yet.
  const unpersisted = new Set<string>();
  const storage = Option.liftThrowable(() => {
    const store = window.localStorage;
    const probe = "__voidhash_probe__";
    store.setItem(probe, "1");
    store.removeItem(probe);
    return store;
  })();
  const access = <T>(use: (store: Storage) => T) =>
    Option.flatMap(storage, Option.liftThrowable(use));
  const read = (key: string) =>
    Option.flatMap(
      access((store) => store.getItem(key)),
      Option.fromNullishOr,
    );
  const remove = (key: string) => access((store) => store.removeItem(key));
  const write = (key: string, value: string) => {
    const saved = Option.isSome(access((store) => store.setItem(key, value)));
    if (saved) unpersisted.delete(key);
    else unpersisted.add(key);
    return saved;
  };

  return {
    get: (key, options) =>
      Effect.sync(() => {
        const saved = Option.fromUndefinedOr(memory.get(key));
        if (
          (Option.isSome(saved) && !options?.refresh) ||
          Option.isNone(storage) ||
          unpersisted.has(key) ||
          !mayPersist(key)
        )
          return saved;
        const value = read(key);
        if (Option.isSome(value)) memory.set(key, value.value);
        else if (options?.refresh) memory.delete(key);
        else return saved;
        return value;
      }),
    set: (key, value) =>
      Effect.sync(() => {
        memory.set(key, value);
        if (Option.isNone(storage)) return false;
        if (mayPersist(key)) return write(key, value);
        unpersisted.add(key);
        remove(key);
        return true;
      }),
    delete: (key) =>
      Effect.sync(() => {
        memory.delete(key);
        unpersisted.delete(key);
        remove(key);
      }),
    keys: () =>
      Effect.sync(() => {
        const keys = new Set(memory.keys());
        access((store) => {
          Array.from({ length: store.length }, (_, index) => store.key(index)).forEach((key) => {
            if (key !== null) keys.add(key);
          });
        });
        return Array.from(keys);
      }),
    storedLength: (key) =>
      Effect.sync(() => {
        const value = read(key);
        return Option.isSome(value) ? key.length + value.value.length : 0;
      }),
    holdInMemory: (key) =>
      Effect.sync(() => {
        if (Option.isNone(storage)) return;
        if (!memory.has(key)) Option.map(read(key), (value) => memory.set(key, value));
        if (memory.has(key)) unpersisted.add(key);
        remove(key);
      }),
    persistHeld: ({ preferStored }) =>
      Effect.sync(() => {
        if (Option.isNone(storage)) return;
        unpersisted.forEach((key) => {
          const value = memory.get(key);
          if (value === undefined || !mayPersist(key)) return;
          const stored = preferStored ? read(key) : Option.none();
          if (Option.isSome(stored)) {
            memory.set(key, stored.value);
            unpersisted.delete(key);
          } else write(key, value);
        });
      }),
  };
};
