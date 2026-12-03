// Parts are ripped from https://github.com/pingdotgg/uploadthing/blob/main/packages/shared/src/types.ts
//
// Nothing in the SDK uses these types any more: it makes no HTTP request from JavaScript. React
// Native's entry point still exports them for apps that import them; they name the fetch globals
// React Native declares, and NitroUI's entry point leaves them out.

/**
 * A subset of the standard RequestInit properties needed by voidhash internally.
 * @deprecated Unused by the SDK, which makes no HTTP request from JavaScript.
 * @see RequestInit from lib.dom.d.ts
 */
export interface RequestInitEsque {
  /**
   * Sets the request's body.
   */
  body?: RequestInit["body"];

  /**
   * Sets the request's associated headers.
   */
  headers?: [string, string][] | Record<string, string>;

  /**
   * The request's HTTP-style method.
   */
  method?: string;
}

/**
 * A subset of the standard Response properties needed by voidhash internally.
 * @deprecated Unused by the SDK, which makes no HTTP request from JavaScript.
 * @see Response from lib.dom.d.ts
 */
export interface ResponseEsque {
  status: number;
  statusText: string;
  ok: boolean;
  /**
   * @remarks
   * The built-in Response::json() method returns Promise<any>, but
   * that's not as type-safe as unknown. We use unknown because we're
   * more type-safe. You do want more type safety, right? 😉
   */
  json: <T = unknown>() => Promise<T>;
  text: () => Promise<string>;
  blob: () => Promise<Blob>;
  body: Response["body"];

  headers: Headers;

  clone: () => ResponseEsque;
}

/** @deprecated Unused by the SDK, which makes no HTTP request from JavaScript. */
export type MaybeUrl = string | URL;

/**
 * A subset of the standard fetch function type needed by voidhash internally.
 * @deprecated Unused by the SDK, which makes no HTTP request from JavaScript.
 * @see fetch from lib.dom.d.ts
 */
export type FetchEsque = (
  input: RequestInfo | MaybeUrl,
  init?: RequestInit | RequestInitEsque,
) => Promise<ResponseEsque>;

/** @deprecated Unused by the SDK, which makes no HTTP request from JavaScript. */
export interface PersonResponse {
  personId: string;
  name: Option.Option<string>;
  email: Option.Option<string>;
  distinctId: Option.Option<string>;
}

/** @deprecated Unused by the SDK, which makes no HTTP request from JavaScript. */
export interface PaywallProduct {
  paywallProductId: string;
  productId: string;
  displayName: string;
  price: Option.Option<number>;
  nativePurchaseAvailable: boolean;
  webCheckoutAvailable: boolean;
}

/** @deprecated Unused by the SDK, which makes no HTTP request from JavaScript. */
export interface ConfigurationResponse {
  paywalls: {
    paywallId: string;
    paywallProducts: {
      paywallProductId: string;
      productId: string;
      displayName: string;
      nativePaymentProviderConfigurationProductId: Option.Option<string>;
      defaultWebCheckoutPaymentProviderConfigurationProductId: Option.Option<string>;
      paymentProviderConfigurationProducts: {
        paymentProviderConfigurationProductId: string;
        paymentProviderConfigurationId: string;
        configuration: Record<string, any>;
      }[];
    }[];
  }[];
  paywallLocations: {
    paywallLocationId: string;
    slug: string;
  }[];
  placements: {
    paywallId: string;
    paywallLocationId: string;
  }[];
  paymentProviderConfigurations: {
    paymentProviderConfigurationId: string;
    providerId: string;
  }[];
}

/** @deprecated Unused by the SDK, which makes no HTTP request from JavaScript. */
export interface CheckoutSessionResponse {
  checkoutSessionId: string;
  checkoutUrl: string;
}
import type * as Option from "effect/Option";
