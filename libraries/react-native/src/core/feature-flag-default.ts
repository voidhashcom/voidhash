import * as P from "effect/Predicate";

import type { FeatureFlagDefault } from "./facade-types";

/** Whether an app that is not type-checked passed something a flag can read as. */
export const isFeatureFlagDefault = (value: unknown): value is FeatureFlagDefault =>
  P.isBoolean(value) || (P.hasProperty(value, "variantKey") && P.isString(value.variantKey));
