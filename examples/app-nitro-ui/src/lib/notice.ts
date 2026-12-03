import { useSyncExternalStore } from "react";

export type NoticeTone = "info" | "positive" | "danger";

export interface Notice {
  id: number;
  message: string;
  title: string;
  tone: NoticeTone;
}

// NitroUI has no system alert, so the outcomes the other Nimbus apps announce in an alert, a
// snackbar or a notice bar appear in one banner above the tabs (`components/notice-banner.tsx`).
let current: Notice | undefined;
let nextId = 0;
const listeners = new Set<() => void>();

const publish = (notice: Notice | undefined) => {
  current = notice;
  for (const listener of listeners) {
    listener();
  }
};

/** Shows a notice, replacing the one on screen. */
export function showNotice(title: string, message: string, tone: NoticeTone = "info") {
  nextId += 1;
  publish({ id: nextId, message, title, tone });
}

/** Hides `id`, unless a newer notice replaced it already. */
export function dismissNotice(id: number) {
  if (current?.id === id) publish(undefined);
}

const subscribe = (listener: () => void) => {
  listeners.add(listener);
  return () => {
    listeners.delete(listener);
  };
};

const getSnapshot = () => current;

/** The notice on screen, if any. */
export function useNotice(): Notice | undefined {
  return useSyncExternalStore(subscribe, getSnapshot, getSnapshot);
}
