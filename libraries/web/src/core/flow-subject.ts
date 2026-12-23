/* oxlint-disable effect/imperative-loops, effect/avoid-try-catch -- Runs inside the identity-changed listener against the browser's synchronous storage. */

import type { IdentityChangedEvent } from "../types";

/** Prefix of what a flow presenter keeps for one identity: its subject
 * generation, and the answers it gave flows, whose keys end in the distinct id. */
export const flowSubjectPrefix = "vh:subject:";

/**
 * Retire every flow subject generation on this origin and forget the answers
 * of everyone but the person now in effect. The client calls it on each
 * identity change, whether or not a flow presenter was ever loaded, so a
 * later presenter mints a new generation and nothing requested under an
 * earlier one is usable again. The new person's answers stay: another tab,
 * where they signed in, may have saved them already. Removes keys only; with
 * none stored it writes nothing.
 */
export function retireFlowSubjects(change: IdentityChangedEvent) {
  try {
    for (const key in localStorage)
      if (key.startsWith(flowSubjectPrefix) && !key.endsWith(`:${change.distinctId}`))
        localStorage.removeItem(key);
  } catch {
    // Missing or unreadable storage holds no generation a presenter could
    // reuse: the presenter refuses to mint or read one there.
  }
}
