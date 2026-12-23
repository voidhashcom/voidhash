import * as Effect from "effect/Effect";
import * as Result from "effect/Result";

/**
 * Runs a request and returns how it ended, so a failure can be read as a
 * value. Built from `Effect.catch`, which the SDK uses anyway: `Effect.result`
 * would add its matching code to every page.
 */
export const requestOutcome = <A, E, R>(request: Effect.Effect<A, E, R>) =>
  Effect.catch(
    Effect.map(request, (value): Result.Result<A, E> => Result.succeed(value)),
    (error) => Effect.succeed(Result.fail(error)),
  );
