import * as Arr from "effect/Array";
import * as Effect from "effect/Effect";

/**
 * Evaluates browser storage and queue work in order. A generator keeps
 * cancellation between items without shipping Effect's own traversals to
 * every page. The result is allocated per run, including when a job is retried.
 */
export const mapSequential = <A, B, E, R>(
  items: Iterable<A>,
  visit: (item: A) => Effect.Effect<B, E, R>,
) =>
  Effect.gen(function* mapSequential() {
    const results: B[] = [];
    // oxlint-disable-next-line effect/imperative-loops, effect/yield-in-for-loop -- each step waits for the one before it.
    for (const item of Arr.fromIterable(items)) results.push(yield* visit(item));
    return results;
  });
