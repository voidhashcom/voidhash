import * as Layer from "effect/Layer";
import * as ManagedRuntime from "effect/ManagedRuntime";

import type { VoidhashNodeClientOptions } from "./types";
import { makeEntitlements, type VoidhashEntitlementsEffectNamespace } from "./entitlements";
import { makeEventCapture, type VoidhashEventCaptureEffectNamespace } from "./event-capture";
import { makePaymentSource, type VoidhashPaymentSourceEffectHandle } from "./payment-sources";
import { makeUpdatePerson, type VoidhashUpdatePersonEffect } from "./person-operations";
import { type FilterSdkGroup, filterSdkGroup } from "./internal/filter-sdk-group";
import {
  makeGeneratedClients,
  type GeneratedVoidhashNodeEffectClient,
} from "./internal/make-generated-client";

export type VoidhashNodeEffectClient = FilterSdkGroup<GeneratedVoidhashNodeEffectClient> & {
  readonly entitlements: VoidhashEntitlementsEffectNamespace;
  readonly eventCapture: VoidhashEventCaptureEffectNamespace;
  readonly updatePerson: VoidhashUpdatePersonEffect;
  /**
   * Records payments and subscription state for a payment source Voidhash
   * does not integrate natively, identified by its payment provider id.
   */
  readonly paymentSource: (paymentProviderId: string) => VoidhashPaymentSourceEffectHandle;
};

const runtime = ManagedRuntime.make(Layer.empty);

/**
 * Builds the Effect-flavoured SDK. Throws `VoidhashNodeConfigurationError` when
 * the options are invalid.
 */
export const createVoidhashSdk = (options: VoidhashNodeClientOptions): VoidhashNodeEffectClient => {
  const generated = runtime.runSync(makeGeneratedClients(options));
  const client = filterSdkGroup(generated.core);

  return {
    ...client,
    entitlements: makeEntitlements(client),
    eventCapture: makeEventCapture(generated.eventCapture, options.publishableKey),
    paymentSource: makePaymentSource(client.paymentSources),
    updatePerson: makeUpdatePerson(client),
  };
};
