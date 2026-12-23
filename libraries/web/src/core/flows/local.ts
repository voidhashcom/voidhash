/* oxlint-disable effect/avoid-try-catch, effect/prefer-option-over-null, effect/imperative-loops -- The browser's synchronous storage throws where it is missing, blocked or full, and decisions must be readable synchronously at activation. */

/** What storage refused to keep, held for this page: the wanted value and
 * what storage answered then. A change made in storage since then wins. */
const held = new Map<string, { stored: string | null; value: string | null }>();

function stored(key: string) {
  try {
    return localStorage.getItem(key);
  } catch {
    return null;
  }
}

function hold(key: string, value: string | null) {
  const now = stored(key);
  if (now === value) held.delete(key);
  else held.set(key, { stored: now, value });
}

/** Whether this page can read the storage its tabs share. */
export function readable() {
  try {
    return Number.isInteger(localStorage.length);
  } catch {
    return false;
  }
}

/** A flow's own state, shared by the origin's tabs. Where storage is missing,
 * blocked or full it lasts as long as the page. Never use it for the attempt
 * journal or a checkout: those need real storage. */
export const local = {
  get(key: string) {
    const now = stored(key);
    const own = held.get(key);
    if (own?.stored === now) return own.value;
    held.delete(key);
    return now;
  },
  set(key: string, value: string) {
    try {
      localStorage.setItem(key, value);
    } catch {
      // Held below.
    }
    hold(key, value);
  },
  remove(key: string) {
    try {
      localStorage.removeItem(key);
    } catch {
      // Held below.
    }
    hold(key, null);
  },
  /** Drop what this page holds under a prefix. Storage is left alone. */
  forget(prefix: string) {
    for (const key of held.keys()) if (key.startsWith(prefix)) held.delete(key);
  },
};

/** Run a synchronous change of shared state under its cross-tab lock. With no
 * readable storage no tab shares anything, and the browser may refuse the lock. */
export async function exclusive<T>(name: string, signal: AbortSignal, change: () => T) {
  return readable() ? navigator.locks.request(name, { signal }, change) : change();
}
