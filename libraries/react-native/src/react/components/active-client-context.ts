import * as Option from "effect/Option";
import { createContext } from "react";

import type { VoidhashClient } from "../../client";

/**
 * Shared across every client's provider so integrations shipped as separate
 * subpaths (`./expo-router`, `./react-navigation`) and the error boundary can
 * reach the client that is mounted above them without knowing which
 * `createVoidhashClient` result produced it.
 */
export const ActiveVoidhashClientContext = createContext<Option.Option<VoidhashClient>>(
  Option.none(),
);
