/* oxlint-disable effect/prefer-effect-is, effect/imperative-loops, effect/avoid-native-fetch, effect/avoid-try-catch -- The lazy browser transport bounds streamed responses and distinguishes refusals from outages. */
import type { SdkResolvePaywallBody } from "@voidhash/generated-clients";
import * as P from "effect/Predicate";
import type { VoidhashWebClient } from "../../client";
import { VoidhashConfigurationError } from "../../errors";
import { DEFAULT_BASE_URL, SDK_VERSION } from "../constants";
import { flowSubjectPrefix } from "../flow-subject";
import type { FlowPresenterOptions } from "./index";
import { local } from "./local";
import { check } from "./wire";

/** The linked browser renderer. Package format, flags, guest interface and
 * features change together; the server signs exactly these values. */
export const engine = {
  "x-ui-family": "flow:1",
  "x-ui-features":
    "as-buffer-1,as-draw-1,as-draw-2,as-ports-1,closed-accessibility-1,closed-accessibility-2,closed-logic,feedback-1,keyed-paging-1,store-results",
  "x-ui-package-abi": "19",
  "x-ui-package-flags": "1",
  "x-ui-guest-abi": "5",
  "x-ui-draw-list": "3",
};

export async function digest(data: string | Uint8Array<ArrayBuffer>) {
  const bytes = typeof data === "string" ? new TextEncoder().encode(data) : data;
  const hash = await crypto.subtle.digest("SHA-256", bytes);
  return Array.from(new Uint8Array(hash), (byte) => byte.toString(16).padStart(2, "0")).join("");
}

/** Match a registered HTTPS origin exactly, including its non-default port.
 * Refuse input the URL parser would silently rewrite into a different host. */
export function origin(raw: string, registration = false) {
  const match = /^https:\/\/([a-z0-9.-]+)(?::([1-9]\d{0,4}))?([/?#].*)?$/i.exec(raw);
  if (!match || /[\s\\\p{Cc}]/u.test(raw) || (registration && match[3] && match[3] !== "/"))
    return undefined;
  try {
    const url = new URL(raw);
    if (url.hostname === match[1]?.toLowerCase()) return url.origin;
  } catch {
    return undefined;
  }
  return undefined;
}

/** Nothing that can be relied on came back, which takes nothing away. */
export class Offline extends Error {}
/** Voidhash itself refused the request, and will again. */
export class Refused extends Error {}

/** A response without Content-Length is subject to the same cap as one with it. */
export async function read(response: Response, limit: number) {
  const reader = response.body?.getReader();
  check(reader);
  const chunks = [];
  let size = 0;
  try {
    check(Number(response.headers.get("content-length")) <= limit);
    for (;;) {
      const part = await reader.read();
      if (part.done) break;
      size += part.value.length;
      check(size <= limit);
      chunks.push(part.value);
    }
    const result = new Uint8Array(size);
    let at = 0;
    for (const chunk of chunks) {
      result.set(chunk, at);
      at += chunk.length;
    }
    return result;
  } finally {
    await reader.cancel();
  }
}

export const privateFetch = {
  cache: "no-store",
  credentials: "omit",
  referrerPolicy: "no-referrer",
  redirect: "error",
} as const;

/** Snapshot the verified destination before reading identity or consent. */
export function projectOptions(client: VoidhashWebClient, options: FlowPresenterOptions) {
  const snapshot = { ...options };
  const baseUrl = origin(snapshot.baseUrl ?? DEFAULT_BASE_URL, true);
  if (typeof client.matchesProject !== "function")
    throw new VoidhashConfigurationError(
      "Update the Voidhash client before creating a flow presenter.",
    );
  if (!baseUrl || client.matchesProject(snapshot.publishableKey, baseUrl) !== true)
    throw new VoidhashConfigurationError(
      "The flow presenter must use the same publishableKey and API origin as the client. Include baseUrl for a custom origin.",
    );
  return { ...snapshot, baseUrl };
}

/** The subject generation in force for one identity: a random value minted
 * on first use, kept across reloads, and replaced when the host's own
 * generation changes. The client retires it on every identity change. Where
 * storage cannot hold it, it lasts as long as the page; there is no fixed
 * fallback. */
function subjectGeneration(key: string, host: string) {
  const raw = local.get(key);
  let saved: unknown;
  try {
    saved = raw === null ? undefined : JSON.parse(raw);
  } catch {
    saved = undefined;
  }
  const kept =
    P.hasProperty(saved, "host") &&
    saved.host === host &&
    P.hasProperty(saved, "value") &&
    P.isString(saved.value) &&
    saved.value
      ? saved.value
      : crypto.randomUUID();
  const record = JSON.stringify({ host, value: kept });
  local.set(key, record);
  return { value: kept, record };
}

/** Capture exactly one identity. Only handing it to checkout marks the id as
 * handed out. Reads use the client's side-effect-free identity accessor.
 * Without `subject` no generation is minted or stored, and the session can
 * request no flow (checkout recovery). */
export async function session(
  client: VoidhashWebClient,
  options: ReturnType<typeof projectOptions>,
  subject = true,
) {
  const distinctId = client.peekDistinctId() ?? "";
  const base = options.baseUrl;
  const key = options.publishableKey;
  check(base && distinctId && key.startsWith("vh_pk_") && options.generation.trim());
  const project = await digest(JSON.stringify([base, key]));
  const owner = await digest(JSON.stringify([project, distinctId]));
  const identity = () => client.peekDistinctId() === distinctId;
  const slot = flowSubjectPrefix + owner;
  const host = await digest(JSON.stringify([owner, options.generation]));
  // Read after the last suspension, so a change made meanwhile is seen here.
  check(identity());
  const minted = subject ? subjectGeneration(slot, host) : undefined;
  const generation = minted?.value ?? "";
  // The identity and the generation it was requested under must both still be
  // in force: after the request, inside the decision lock and at display.
  const current = () => {
    return identity() && (!minted || local.get(slot) === minted.record);
  };
  // The exact installation the server signs, in its order. Web has no storefront.
  const installation = [
    "web",
    "browser",
    "web",
    SDK_VERSION,
    globalThis.location?.origin ?? "",
    "",
    engine["x-ui-family"],
    engine["x-ui-features"],
    engine["x-ui-package-abi"],
    engine["x-ui-package-flags"],
    engine["x-ui-guest-abi"],
    engine["x-ui-draw-list"],
    "",
    "",
  ];
  /** `wanted` says whether the answer is still of use: by default only while
   * the same person is signed in, before the request and after the reply. A
   * checkout is settled for the person who started it, whoever is signed in. */
  async function request(
    signal: AbortSignal,
    body?: SdkResolvePaywallBody,
    nonce = crypto.randomUUID(),
    wanted = current,
  ) {
    check(wanted() && (!body || (installation[4] && generation)));
    const consent = client.getAnalyticsConsent();
    const ascii = /^[\x20-\x7e]*$/.test(distinctId) && distinctId.trim() === distinctId;
    // oxlint-disable-next-line effect/prefer-option-over-null -- flows run on plain promises and need no Effect.
    const send = (identityToken: string | undefined) => {
      // The app may have taken a moment to sign, and someone else may have signed in meanwhile.
      check(wanted());
      return fetch(base + "/api/v1/sdk/" + (body ? "resolve-paywall" : "person"), {
        ...privateFetch,
        redirect: "manual",
        method: body ? "POST" : "GET",
        signal,
        body: body && JSON.stringify(body),
        headers: {
          ...(identityToken && { "x-identity-token": identityToken }),
          "x-publishable-key": key,
          "x-distinct-id": ascii ? distinctId : encodeURIComponent(distinctId),
          ...(!ascii && { "x-distinct-id-encoding": "percent" }),
          "x-platform": "web",
          "x-platform-flavor": "browser",
          "x-sdk": "web",
          "x-sdk-version": SDK_VERSION,
          "x-is-debug-build": "false",
          "x-is-backgrounded": document.hidden ? "true" : "false",
          "x-observer-mode": "false",
          "x-client-bundle-id": "",
          "x-client-locale": navigator.language,
          "x-nonce": nonce,
          ...(consent !== "granted" && { "x-analytics-consent": consent }),
          ...(body && {
            ...engine,
            "x-client-bundle-id": installation[4],
            "x-ui-subject-generation": generation,
            "content-type": "application/json",
          }),
        },
      });
    };
    // Without a token Voidhash still answers what anyone would be shown, but not whose access it is.
    const { answer: response, isAwaited } = await client
      .sendForPerson(distinctId, send, body !== undefined)
      .catch(() => {
        throw new Offline();
      });
    // The app can still give the token, so this says nothing about the person or the flow.
    if (!response || isAwaited) throw new Offline();
    const { status } = response;
    if (!response.ok) {
      // Voidhash tags its refusals. Any other page came from something in front of it.
      const refusal: unknown =
        status >= 400 && status < 500 && ![408, 425, 429].includes(status)
          ? await response.json().catch(() => undefined)
          : undefined;
      throw P.hasProperty(refusal, "_tag") && P.isString(refusal._tag)
        ? new Refused()
        : new Offline();
    }
    const bytes = await read(response, body ? 128 * 1024 : 4 * 1024 * 1024);
    check(wanted());
    return new TextDecoder("utf-8", { fatal: true }).decode(bytes);
  }
  return {
    client,
    options,
    project,
    owner,
    distinctId,
    generation,
    installation,
    current,
    request,
  };
}
export type Session = Awaited<ReturnType<typeof session>>;
