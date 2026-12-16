import * as Effect from "effect/Effect";

/**
 * Evaluates browser storage and queue work in order. Effect.reduce keeps
 * cancellation between items without shipping the parallel traversal engine
 * to every page. Allocate the result per run, including when a job is retried.
 */
export const mapSequential = <A, B, E, R>(
  items: Iterable<A>,
  visit: (item: A) => Effect.Effect<B, E, R>,
) =>
  Effect.reduce(
    items,
    (): B[] => [],
    (results, item) =>
      Effect.map(visit(item), (value) => {
        results.push(value);
        return results;
      }),
  );
