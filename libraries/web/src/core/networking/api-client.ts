/**
 * The SDK endpoints the browser calls. They are written out here rather
 * than taken from the generated API client: that client covers the whole API
 * and is one object, so a bundler cannot drop the endpoints a web page never
 * uses, and it would add more code than the rest of the SDK. Request bodies
 * are checked against the generated contract types, which are erased from the
 * build, and responses are checked with the guards below.
 */
import type {
  EvaluateFeatureFlagsBody,
  SdkChangeInboxBody,
  SdkCreateLinkInput,
  SdkIdentifyBody,
  SdkSetPushTopicBody,
  SdkSyncPersonAttributesBody,
} from "@voidhash/generated-clients";
import * as Arr from "effect/Array";
import * as Context from "effect/Context";
import * as Data from "effect/Data";
import * as Effect from "effect/Effect";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";

import type { InboxAction, InboxMessage, Topic, VoidhashPerson } from "../../types";
import { ANALYTICS_CONSENT_HEADER, AnalyticsConsentState } from "../analytics/analytics-consent";
import { SdkConfiguration } from "../sdk-configuration";
import { IdentityTokens } from "../identity/identity-tokens";
import { isJsonObject } from "../json";
import { HttpTransport } from "./http";

export type WebSdkHeaders = {
  readonly "x-client-bundle-id": string;
  readonly "x-client-locale"?: string;
  readonly "x-client-version"?: string;
  readonly "x-distinct-id": string;
  readonly "x-is-backgrounded": "false" | "true";
  readonly "x-is-debug-build": "false" | "true";
  readonly "x-nonce": string;
  readonly "x-observer-mode": "false" | "true";
  readonly "x-platform": string;
  readonly "x-platform-brand"?: string;
  readonly "x-platform-device"?: string;
  readonly "x-platform-flavor": "browser" | "native";
  readonly "x-platform-flavor-version"?: string;
  readonly "x-platform-version"?: string;
  readonly "x-preferred-locales"?: string;
  readonly "x-publishable-key": string;
  readonly "x-sdk": "web" | "react-native";
  readonly "x-sdk-version": string;
  readonly "x-storefront"?: string;
};

/** SDK headers as produced by the platform provider, before identity is known. */
export type WebSdkHeadersWithoutDistinctId = Omit<WebSdkHeaders, "x-distinct-id">;

/**
 * A request to an SDK endpoint that did not succeed. `status` is the HTTP
 * status Voidhash answered with; it is none when no answer arrived, or when
 * a successful answer could not be read. `body` is the JSON an error status
 * came with, such as `{ _tag, message }`.
 */
// oxlint-disable-next-line effect/prefer-schema-class -- a Schema-based error would bring Effect's Schema module into every page that loads the SDK.
export class SdkRequestError extends Data.TaggedError("SdkRequestError")<{
  readonly body?: unknown;
  readonly cause?: unknown;
  readonly operation: string;
  readonly status: Option.Option<number>;
}> {}

/**
 * The HTTP status a failed request was answered with. None for a request
 * that got no answer, timed out, or failed for another reason.
 */
export const statusOf = (cause: unknown): Option.Option<number> =>
  cause instanceof SdkRequestError ? cause.status : Option.none();

/** The JSON body an error status came with, which tells Voidhash's own errors apart. */
export const errorBodyOf = (cause: unknown): unknown =>
  cause instanceof SdkRequestError ? cause.body : undefined;

/** Header values must be printable ASCII; `fetch` refuses anything else. */
const PRINTABLE_ASCII = /^[\x20-\x7e]*$/;

/**
 * Sends a distinct id outside printable ASCII, such as `Dvořák` or `用户42`,
 * percent-encoded and marked with `x-distinct-id-encoding: percent`, which the
 * API decodes. Any other id is sent as is, so one containing `%` keeps it.
 */
const encodeDistinctIdHeader = (headers: WebSdkHeaders) =>
  PRINTABLE_ASCII.test(headers["x-distinct-id"])
    ? headers
    : {
        ...headers,
        "x-distinct-id": encodeURIComponent(headers["x-distinct-id"]),
        "x-distinct-id-encoding": "percent",
      };

// oxlint-disable-next-line effect/prefer-option-over-null -- the JSON value as it arrives; decoders turn it into the SDK's types.
const isNullableString = (value: unknown): value is string | null =>
  value === null || P.isString(value);

/** The person the person endpoints answer with; other fields are dropped. */
const decodePerson = (value: unknown): Option.Option<VoidhashPerson> => {
  if (!isJsonObject(value)) return Option.none();
  const { distinctId, email, name, personId } = value;
  return P.isString(distinctId) &&
    isNullableString(email) &&
    isNullableString(name) &&
    P.isString(personId)
    ? Option.some({ distinctId, email, name, personId })
    : Option.none();
};

const decodeFlag = (value: unknown) => {
  if (!isJsonObject(value)) return Option.none();
  const { enabled, exposure, key, payload, variantKey } = value;
  return P.isBoolean(enabled) &&
    P.isString(key) &&
    (variantKey === undefined || isNullableString(variantKey))
    ? Option.some({
        enabled,
        key,
        payload: payload ?? null,
        variantKey: variantKey ?? null,
        ...(isJsonObject(exposure) &&
          P.isString(exposure.id) &&
          P.isString(exposure.token) && {
            exposure: { id: exposure.id, token: exposure.token },
          }),
      })
    : Option.none();
};

/**
 * The flags evaluate-flags answers with. One malformed flag makes the whole
 * answer unreadable, rather than some flags silently reading as off.
 */
const decodeFeatureFlags = (value: unknown) => {
  if (!isJsonObject(value) || !Array.isArray(value.flags)) return Option.none();
  const flags = Arr.getSomes(value.flags.map(decodeFlag));
  return flags.length === value.flags.length ? Option.some(flags) : Option.none();
};

const decodeTopic = (value: unknown): Option.Option<Topic> => {
  if (!isJsonObject(value)) return Option.none();
  const { description, id, isSubscribed, name } = value;
  return P.isString(id) && P.isString(name) && P.isBoolean(isSubscribed)
    ? Option.some({ ...(P.isString(description) && { description }), id, isSubscribed, name })
    : Option.none();
};

/** The push topics listed under `topics`; one unreadable topic makes the whole list unreadable. */
export const decodeTopics = (value: unknown): Option.Option<ReadonlyArray<Topic>> =>
  isJsonObject(value) && Array.isArray(value.topics)
    ? Option.all(value.topics.map(decodeTopic))
    : Option.none();

const decodeInboxAction = (value: unknown): Option.Option<InboxAction> => {
  if (!isJsonObject(value)) return Option.none();
  const { id, title, url } = value;
  return P.isString(id) && P.isString(title)
    ? Option.some({ id, title, ...(P.isString(url) && { url }) })
    : Option.none();
};

/** Epoch milliseconds, of an ISO time or as kept in the browser; `NaN` for anything else. */
const toMillis = (value: unknown) => {
  if (P.isNumber(value)) return value;
  // oxlint-disable-next-line effect/use-clock-service -- parses a time Voidhash sent.
  return P.isString(value) ? Date.parse(value) : Number.NaN;
};

const decodeInboxMessage = (value: unknown): Option.Option<InboxMessage> => {
  if (!isJsonObject(value) || !Array.isArray(value.actions)) return Option.none();
  const { body, data, id, imageUrl, isRead, title, url } = value;
  const actions = Option.all(value.actions.map(decodeInboxAction));
  const expiresAt = toMillis(value.expiresAt);
  const sentAt = toMillis(value.sentAt);
  return Option.isSome(actions) &&
    P.isString(body) &&
    isJsonObject(data) &&
    P.isString(id) &&
    P.isBoolean(isRead) &&
    P.isString(title) &&
    !Number.isNaN(expiresAt + sentAt)
    ? Option.some({
        actions: actions.value,
        body,
        data,
        expiresAt,
        id,
        ...(P.isString(imageUrl) && { imageUrl }),
        isRead,
        sentAt,
        title,
        ...(P.isString(url) && { url }),
      })
    : Option.none();
};

/** The inbox messages listed under `messages`; one unreadable message makes the list unreadable. */
export const decodeInbox = (value: unknown): Option.Option<ReadonlyArray<InboxMessage>> =>
  isJsonObject(value) && Array.isArray(value.messages)
    ? Option.all(value.messages.map(decodeInboxMessage))
    : Option.none();

const decodeCreatedLink = (value: unknown) =>
  isJsonObject(value) && P.isString(value.id) && P.isString(value.url)
    ? Option.some({ id: value.id, url: value.url })
    : Option.none();

export const makeApiClient = Effect.fnUntraced(function* makeApiClient() {
  const config = yield* SdkConfiguration;
  const consent = yield* AnalyticsConsentState;
  const identityTokens = yield* IdentityTokens;
  const transport = yield* HttpTransport;

  /**
   * Sends one request and reads a successful answer with `decode`. Every
   * other outcome fails with {@link SdkRequestError}, carrying the status so
   * callers can tell an outage from a refusal.
   */
  const send = <A>(input: {
    readonly body: Option.Option<unknown>;
    readonly decode: (json: unknown) => Option.Option<A>;
    readonly headers: WebSdkHeaders;
    readonly method: "GET" | "POST" | "PUT";
    readonly operation: string;
    readonly path: string;
    /** Whom the request acts for, when not the person `x-distinct-id` names. */
    readonly person?: string;
  }): Effect.Effect<A, SdkRequestError> =>
    Effect.gen(function* send() {
      // Read per request, so a consent change applies to the next call.
      const currentConsent = consent.current();
      const response = yield* identityTokens
        .send(input.person ?? input.headers["x-distinct-id"], (token) =>
          transport.send({
            baseUrl: config.baseUrl,
            body: Option.getOrUndefined(input.body),
            headers: {
              ...encodeDistinctIdHeader(input.headers),
              ...(currentConsent === "granted"
                ? {}
                : { [ANALYTICS_CONSENT_HEADER]: currentConsent }),
              "x-identity-token": Option.getOrUndefined(token),
            },
            method: input.method,
            path: input.path,
          }),
        )
        .pipe(
          Effect.catch((cause) =>
            Effect.fail(
              new SdkRequestError({ cause, operation: input.operation, status: Option.none() }),
            ),
          ),
        );
      if (response.status < 200 || response.status >= 300) {
        return yield* new SdkRequestError({
          body: Option.getOrUndefined(response.json),
          operation: input.operation,
          status: Option.some(response.status),
        });
      }
      const decoded = Option.flatMap(response.json, input.decode);
      if (Option.isNone(decoded)) {
        return yield* new SdkRequestError({
          cause: "The response body could not be read.",
          operation: input.operation,
          status: Option.none(),
        });
      }
      return decoded.value;
    });

  const sdk = {
    createLink: (request: {
      readonly headers: WebSdkHeaders;
      readonly payload: SdkCreateLinkInput;
    }) =>
      send({
        body: Option.some(request.payload),
        headers: request.headers,
        method: "POST",
        operation: "links.create",
        path: "/api/v1/sdk/links/",
        decode: decodeCreatedLink,
      }),
    evaluateFeatureFlags: (request: {
      readonly headers: WebSdkHeaders;
      readonly payload: EvaluateFeatureFlagsBody;
    }) =>
      Effect.map(
        send({
          body: Option.some(request.payload),
          headers: request.headers,
          method: "POST",
          operation: "featureFlags.evaluate",
          path: "/api/v1/sdk/evaluate-flags",
          decode: decodeFeatureFlags,
        }),
        (flags) => ({ flags }),
      ),
    getPerson: (request: {
      readonly headers: WebSdkHeaders;
    }): Effect.Effect<VoidhashPerson, SdkRequestError> =>
      send({
        body: Option.none(),
        headers: request.headers,
        method: "GET",
        operation: "person.get",
        path: "/api/v1/sdk/person",
        decode: decodePerson,
      }),
    identify: (request: { readonly headers: WebSdkHeaders; readonly payload: SdkIdentifyBody }) =>
      Effect.asVoid(
        send({
          body: Option.some(request.payload),
          headers: request.headers,
          method: "POST",
          operation: "identity.identify",
          path: "/api/v1/sdk/identify",
          person: request.payload.distinctId,
          decode: Option.some,
        }),
      ),
    listPushTopics: (request: { readonly headers: WebSdkHeaders }) =>
      send({
        body: Option.none(),
        headers: request.headers,
        method: "GET",
        operation: "pushTopics.list",
        path: "/api/v1/sdk/push-topics",
        decode: decodeTopics,
      }),
    setPushTopic: (request: {
      readonly headers: WebSdkHeaders;
      readonly payload: SdkSetPushTopicBody;
      readonly topicId: string;
    }) =>
      Effect.asVoid(
        send({
          body: Option.some(request.payload),
          headers: request.headers,
          method: "PUT",
          operation: "pushTopics.set",
          path: `/api/v1/sdk/push-topics/${encodeURIComponent(request.topicId)}`,
          decode: Option.some,
        }),
      ),
    listInbox: (request: { readonly headers: WebSdkHeaders }) =>
      send({
        body: Option.none(),
        headers: request.headers,
        method: "GET",
        operation: "inbox.list",
        path: "/api/v1/sdk/inbox/messages",
        decode: decodeInbox,
      }),
    changeInbox: (request: {
      readonly headers: WebSdkHeaders;
      readonly payload: SdkChangeInboxBody;
    }) =>
      Effect.asVoid(
        send({
          body: Option.some(request.payload),
          headers: request.headers,
          method: "POST",
          operation: "inbox.change",
          path: "/api/v1/sdk/inbox/changes",
          decode: () => Option.some(undefined),
        }),
      ),
    syncPersonAttributes: (request: {
      readonly headers: WebSdkHeaders;
      readonly payload: SdkSyncPersonAttributesBody;
    }): Effect.Effect<VoidhashPerson, SdkRequestError> =>
      send({
        body: Option.some(request.payload),
        headers: request.headers,
        method: "POST",
        operation: "person.setAttributes",
        path: "/api/v1/sdk/person/traits",
        decode: decodePerson,
      }),
  };

  return { sdk };
});

export class ApiClient extends Context.Service<
  ApiClient,
  Effect.Success<ReturnType<typeof makeApiClient>>
>()("web-voidhash/ApiClient") {}
