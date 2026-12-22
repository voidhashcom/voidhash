import * as Arr from "effect/Array";
import * as DateTime from "effect/DateTime";
import * as Option from "effect/Option";
import * as Schema from "effect/Schema";

import { VoidhashNodeConfigurationError } from "./errors";
import { currentUtc } from "./webhooks";

/** The longest a token may live. Voidhash refuses one that lives longer. */
const MAX_LIFETIME_SECONDS = 3600;

export interface CreateIdentityTokenOptions {
  /**
   * The signed-in person's distinct ID, taken from your own session. Never sign an ID the
   * request itself claims: whoever holds the token can act as that person.
   */
  readonly distinctId: string;
  /** The app's project ID, shown in Studio under Settings → Identity Verification. */
  readonly projectId: string;
  /** The key ID you gave the public key in Studio. */
  readonly keyId: string;
  /**
   * The P-256 private key as PKCS#8 PEM, which `openssl pkcs8 -topk8 -nocrypt` writes. Line breaks
   * written as `\n`, as some secret stores keep them, work too.
   */
  readonly privateKey: string;
  /** Seconds until the token expires, from 1 to 3600. Defaults to 3600. */
  readonly expiresInSeconds?: number;
  /** Current time; injectable for tests. Defaults to the current UTC instant. */
  readonly now?: DateTime.Utc;
}

const base64Url = (bytes: Uint8Array): string =>
  btoa(Array.from(bytes, (byte) => String.fromCharCode(byte)).join(""))
    .replaceAll("+", "-")
    .replaceAll("/", "_")
    .replaceAll("=", "");

const encodeJson = Schema.encodeSync(Schema.fromJsonString(Schema.Unknown));

const jsonPart = (value: object): string => base64Url(new TextEncoder().encode(encodeJson(value)));

const PEM = /-{5}BEGIN PRIVATE KEY-{5}([A-Za-z0-9+/=\s]+)-{5}END PRIVATE KEY-{5}/;

const importPrivateKey = async (pem: string): Promise<CryptoKey> => {
  const body = PEM.exec(pem.replaceAll("\\n", "\n"))?.[1];

  if (body === undefined) {
    throw new VoidhashNodeConfigurationError(
      "createIdentityToken needs privateKey as PKCS#8 PEM, starting with -----BEGIN PRIVATE KEY-----. Convert an EC PRIVATE KEY with: openssl pkcs8 -topk8 -nocrypt -in key.pem",
    );
  }

  const decode = async () =>
    globalThis.crypto.subtle.importKey(
      "pkcs8",
      Uint8Array.from(atob(body.replaceAll(/\s/g, "")), (character) => character.charCodeAt(0)),
      { name: "ECDSA", namedCurve: "P-256" },
      false,
      ["sign"],
    );
  return decode().catch((cause: unknown) => {
    throw new VoidhashNodeConfigurationError(
      "createIdentityToken could not read privateKey. It must be a P-256 (prime256v1) private key.",
      { cause },
    );
  });
};

const REQUIRED = ["distinctId", "projectId", "keyId"] satisfies ReadonlyArray<
  keyof CreateIdentityTokenOptions
>;

/**
 * Signs a short-lived token that proves to Voidhash who is signed in to your app. Your app's
 * `identityToken` callback fetches it from your backend, and the Voidhash SDK sends it with
 * requests for that person. Signing is local: nothing is sent to Voidhash.
 *
 * ```ts
 * app.get("/voidhash-token", requireSession, async (req, res) => {
 *   const token = await createIdentityToken({
 *     distinctId: req.session.userId,
 *     projectId: process.env.VOIDHASH_PROJECT_ID!,
 *     keyId: process.env.VOIDHASH_IDENTITY_KEY_ID!,
 *     privateKey: process.env.VOIDHASH_IDENTITY_PRIVATE_KEY!,
 *   });
 *   res.json({ token });
 * });
 * ```
 *
 * Rejects with {@link VoidhashNodeConfigurationError} when an option cannot give a valid token.
 * Needs the global `crypto` of Node 20 or later.
 */
export const createIdentityToken = async (options: CreateIdentityTokenOptions): Promise<string> => {
  const lifetime = options.expiresInSeconds ?? MAX_LIFETIME_SECONDS;

  const missing = Arr.findFirst(REQUIRED, (name) => !options[name]);
  if (Option.isSome(missing)) {
    throw new VoidhashNodeConfigurationError(`createIdentityToken needs a ${missing.value}.`);
  }
  if (!Number.isInteger(lifetime) || lifetime < 1 || lifetime > MAX_LIFETIME_SECONDS) {
    throw new VoidhashNodeConfigurationError(
      `createIdentityToken needs expiresInSeconds as a whole number from 1 to ${MAX_LIFETIME_SECONDS}.`,
    );
  }

  const key = await importPrivateKey(options.privateKey);
  const issuedAt = Math.floor(DateTime.toEpochMillis(options.now ?? currentUtc()) / 1000);
  const content = `${jsonPart({ alg: "ES256", kid: options.keyId, typ: "JWT" })}.${jsonPart({
    aud: options.projectId,
    exp: issuedAt + lifetime,
    iat: issuedAt,
    sub: options.distinctId,
  })}`;
  const signature = await globalThis.crypto.subtle.sign(
    { hash: "SHA-256", name: "ECDSA" },
    key,
    new TextEncoder().encode(content),
  );

  return `${content}.${base64Url(new Uint8Array(signature))}`;
};
