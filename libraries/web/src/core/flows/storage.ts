/* oxlint-disable effect/prefer-effect-is, effect/avoid-direct-json, effect/imperative-loops, effect/prefer-option-over-null, effect/use-clock-service, effect/avoid-try-catch -- The renderer's journal and saved answers use the browser's synchronous storage under a cross-tab Web Lock. */
import { flowSubjectPrefix } from "../flow-subject";
import { digest, type Session } from "./network";
import { check } from "./wire";

/** The runtime's rule for a scope field: not blank by Unicode White_Space
 * (as Rust's `char::is_whitespace`, so U+FEFF counts as content), at most
 * 1024 UTF-8 bytes, and valid Unicode (no lone surrogate). */
function scopeField(field: unknown) {
  return (
    typeof field === "string" &&
    !/^\p{White_Space}*$/u.test(field) &&
    !/\p{Cs}/u.test(field) &&
    new TextEncoder().encode(field).length <= 1024
  );
}

/** The attempt journal's scope: organization, project, environment, subject
 * generation and flow. A new build of the flow keeps the journal, so nobody
 * gets a second try from a deploy. A new sign-in opens a new one, and nothing
 * recorded under another scope is ever read. */
export function journalScope(
  context: Pick<Session, "generation">,
  delivery: {
    proof: { organizationId: string; projectId: string; environment: string };
    answer: { showing: { paywallId: string | null } };
  },
) {
  const { proof, answer } = delivery;
  const fields = [
    proof.organizationId,
    proof.projectId,
    proof.environment,
    context.generation,
    answer.showing.paywallId,
  ];
  check(fields.every(scopeField));
  return JSON.stringify(fields);
}

/** The renderer's journal names its lock after the scope digest. A record of
 * the same name revokes the scope. */
export async function journalName(scope: string) {
  return "vh.preview." + (await digest(scope));
}

/** Only for a flow that records an attempt. Confirm, before mounting, that this tab can own the scope's journal and
 * that storage accepts writes. Another tab presenting the same scope, a
 * revoked scope, and missing, blocked or read-only storage all refuse. */
export async function prepareStorage(scope: string) {
  const name = await journalName(scope);
  const ready = await navigator.locks
    .request(name, { ifAvailable: true }, (lock) => {
      if (!lock || localStorage.getItem(name) !== null) return false;
      const probe = name + ".probe";
      // Caught in here: Firefox reports what a lock's callback throws as
      // uncaught, also when the request's rejection is handled.
      try {
        localStorage.setItem(probe, "1");
        return localStorage.getItem(probe) === "1";
      } catch {
        return false;
      } finally {
        localStorage.removeItem(probe);
      }
    })
    .catch(() => false);
  check(ready);
}

/** Answers are kept for 90 days after the last change. */
const answersLifetime = 90 * 24 * 60 * 60 * 1000;
const answersLimit = 64 * 1024;
const anonymous = (distinctId: string) => distinctId.startsWith("vh_anon_");

interface SavedAnswers {
  expiresAt: number;
  variables: object;
}

/** A record this page can use, or nothing: anything on the origin can write
 * storage, and a date past the lifetime comes from a clock that was wrong. */
function savedAnswers(raw: string | null): SavedAnswers | undefined {
  if (raw === null || raw.length > answersLimit) return undefined;
  try {
    const saved: unknown = JSON.parse(raw);
    const now = Date.now();
    if (
      saved &&
      typeof saved === "object" &&
      "expiresAt" in saved &&
      typeof saved.expiresAt === "number" &&
      saved.expiresAt > now &&
      saved.expiresAt <= now + answersLifetime &&
      "variables" in saved &&
      saved.variables &&
      typeof saved.variables === "object"
    )
      return { expiresAt: saved.expiresAt, variables: saved.variables };
  } catch {
    return undefined;
  }
  return undefined;
}

/** The answers one person gave one flow, for as long as it is open. They are
 * the runtime's own record: this page keeps and returns them unread.
 *
 * Every tab starts from the saved answers. One tab at a time saves, and
 * another takes over when that flow closes. A tab replaces only what it
 * started from or saved itself, so it never writes over newer answers or
 * brings back ones that were cleared. Someone who signs in while the flow is
 * open keeps their answers; for anyone else they are saved no more. Where
 * storage is missing, blocked or full nothing is saved and the flow runs on. */
export function openAnswers(
  { client, project, distinctId }: Pick<Session, "client" | "project" | "distinctId">,
  flow: string,
  signal: AbortSignal,
) {
  const kept = flowSubjectPrefix + "answers:";
  const name = kept + project + ":" + flow + ":";
  /** Whose answers these are, until someone else takes over. */
  let person: string | undefined = distinctId;
  /** What storage held when this tab last read or wrote it. */
  let known: string | null = null;
  let answers: object | undefined;
  /** Whether `answers` is newer than what this tab last stored. */
  let changed = false;
  let writes = false;

  function store() {
    if (!writes || !changed || person === undefined || client.peekDistinctId() !== person) return;
    const next =
      answers && JSON.stringify({ expiresAt: Date.now() + answersLifetime, variables: answers });
    if (next && next.length > answersLimit) return;
    try {
      if (localStorage.getItem(name + person) !== known) return;
      if (next) localStorage.setItem(name + person, next);
      else localStorage.removeItem(name + person);
      known = next ?? null;
      changed = false;
    } catch {
      // Blocked or full: what is saved stays as it is.
    }
  }

  try {
    for (const key of Object.keys(localStorage))
      if (key.startsWith(kept) && !savedAnswers(localStorage.getItem(key)))
        localStorage.removeItem(key);
    known = localStorage.getItem(name + distinctId);
    answers = savedAnswers(known)?.variables;
  } catch {
    // Without readable storage the flow starts afresh.
  }
  const unsubscribe = client.on("identity-changed", (change) => {
    if (person === undefined || change.previousDistinctId !== person) return;
    person = anonymous(person) && !anonymous(change.distinctId) ? change.distinctId : undefined;
    if (person === undefined) return;
    try {
      known = localStorage.getItem(name + person);
    } catch {
      return;
    }
    changed = answers !== undefined;
    store();
  });
  signal.addEventListener("abort", unsubscribe, { once: true });
  navigator.locks
    .request(name, { signal }, () => {
      writes = true;
      store();
      return new Promise<void>((release) => {
        const leave = () => {
          writes = false;
          release();
        };
        if (signal.aborted) leave();
        else signal.addEventListener("abort", leave, { once: true });
      });
    })
    // Closed while it waited, or refused with blocked storage: never saves.
    .catch(() => {});

  return {
    /** What the flow starts with. */
    saved: answers,
    save(variables: object) {
      answers = variables;
      changed = true;
      store();
    },
    /** The flow is done: the next one starts afresh. */
    clear() {
      answers = undefined;
      changed = known !== null;
      store();
      person = undefined;
    },
  };
}
