/* oxlint-disable effect/prefer-effect-is, effect/use-clock-service, effect/avoid-try-catch, effect/imperative-loops, effect/prefer-option-over-null, effect/avoid-native-fetch -- IndexedDB holds only verified package bytes. Decisions and withdrawals must be readable synchronously at activation. */
import type { SdkResolvedPaywall } from "@voidhash/generated-clients";
import { exclusive, local } from "./local";
import {
  digest,
  engine,
  Offline,
  origin,
  privateFetch,
  read,
  Refused,
  type Session,
} from "./network";
import { maxPackageAbi, supportedPackage } from "./renderer";
import { journalName, journalScope } from "./storage";
import { check } from "./wire";

const limit = 16 * 1024 * 1024;
const day = 86400000;
const hash = /^[a-f0-9]{64}$/;
const refused = new Set<string>();
const encoder = new TextEncoder();

/** One root serves every project. What it signs names the organization, project,
 * environment and the hash of the publishable key it is for, and is checked with this
 * page's own key, so an answer for another project or environment never verifies. */
interface Root {
  keyId: string;
  release: string;
  assignment: string;
  validFrom?: number;
  validUntil?: number;
}

export interface Authority {
  roots: readonly Root[];
}

// The key in use, and one kept offline to change to without a new SDK version.
export const production: Authority = {
  roots: [
    {
      keyId: "flow-2026-12",
      release:
        "MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEbl76Ng6ghU+dLKGEx7uO14zCRVAHt7NBy2pS5YNv+q9naeq/jhVC4Y24Xtd0KkiVJMz2nNg9aCh+N6o6yGFaoA==",
      assignment:
        "MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEtaBYGbEnVZps4iwq/+iYDdY83UGaaFsRVR3yEddOj0JiI2/ZGJbVCv8SHBcEoQy9SBdXsoJOi8E6XhC/Kg9kzw==",
    },
    {
      keyId: "flow-2026-12-backup",
      release:
        "MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEfsWeC+DWVhkfC6wAW0oKFb46q9pTB9CfPmkEQfHvyWGn8Kvt3G+bF5ihhlDQRh+OzSThi0nNxJsYbtIJCXLe1w==",
      assignment:
        "MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEwehI+RHkKBVPyCIl7vU7bLdtQWfVslHlbjo1QeZy00Jiqn6KYlcWS0y5GP+hoO6Th/Eme0+AINtKkj1biVSEaA==",
    },
  ],
};

/** Signs for servers under development. It is no secret, so only a local page trusts it. */
export const development: Root = {
  keyId: "development",
  release:
    "MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEldbNJW59COYxDDEsfKoTlJDDgFUOvk7xOxlR3WrenhyZPeuDK3fbaqgYfD/0OxefTkpgU8UDjCtfJ310e50VPg==",
  assignment:
    "MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEa4jLZ5liSQzy42WRLvfUjDR5cvKBqaeh88w94zUn+gZuy6ypPu99gICPsqTSJSXRm/tcZe1dcNerNe+APxAjow==",
};

/** What a page trusts. Web has no unsigned delivery mode. */
export function trusted(hostname: string): Authority {
  return /^(localhost|127\.0\.0\.1|\[::1\])$|\.local$/.test(hostname)
    ? { roots: [...production.roots, development] }
    : production;
}

function bytes(raw: string) {
  return Uint8Array.from(atob(raw), (char) => char.charCodeAt(0));
}

function message(fields: readonly string[]) {
  return encoder.encode(
    fields
      .map((value) => {
        check(typeof value === "string");
        return encoder.encode(value).length + ":" + value;
      })
      .join(""),
  );
}

async function verify(spki: string, signature: string, data: Uint8Array<ArrayBuffer>) {
  const key = await crypto.subtle.importKey(
    "spki",
    bytes(spki),
    { name: "ECDSA", namedCurve: "P-256" },
    false,
    ["verify"],
  );
  check(
    signature.length === 88 &&
      (await crypto.subtle.verify({ name: "ECDSA", hash: "SHA-256" }, key, bytes(signature), data)),
  );
}

/** What the client asked for. The reply must be signed over exactly this. */
export interface Expected {
  /** The signed installation fields, in the server's order. */
  installation: readonly string[];
  publishableKey: string;
  distinctId: string;
  /** The opaque subject generation sent with the request. */
  generation: string;
  location: string;
  revision: number;
  /** The request's nonce, which proves the answer is new. Omitted only for a kept answer, whose
   * age the caller judges. */
  nonce?: string;
}

const text = (value: unknown): value is string => typeof value === "string" && value !== "";

/** Verify one signed decision before any network, cache or offline use and
 * project it to the display contract. No credentials, merchant responses or
 * unrelated fields are kept. The signed times are never compared with this
 * device's clock, which may be wrong by years. */
export async function authenticate(
  raw: string,
  expected: Expected,
  keys: Authority = trusted(location.hostname),
) {
  const { location: at, showing, proof, withdrawnPackages }: SdkResolvedPaywall = JSON.parse(raw);
  const release = showing?.paywallRelease;
  const pkg = release?.flowPackage;
  const withdrawn = withdrawnPackages ?? [];
  const { installation } = expected;
  check(proof && installation.length === 14 && installation.every((v) => typeof v === "string"));
  const root = keys.roots.find((key) => key.keyId === proof.keyId);
  check(
    root &&
      proof.environment ===
        (expected.publishableKey.startsWith("vh_pk_test_") ? "test" : "production") &&
      at &&
      at.slug === expected.location &&
      text(at.id) &&
      Number.isSafeInteger(at.interfaceRevision) &&
      text(showing.id) &&
      text(showing.paywallId) &&
      text(showing.type) &&
      text(showing.startedAt) &&
      release &&
      text(release.releaseId) &&
      release.releaseId === showing.paywallReleaseId &&
      Number.isSafeInteger(release.version) &&
      (release.publishedAt === null || text(release.publishedAt)) &&
      pkg &&
      typeof pkg.url === "string" &&
      origin(pkg.url) &&
      !/[?#]/.test(pkg.url) &&
      hash.test(pkg.sha256) &&
      pkg.abiVersion === maxPackageAbi &&
      pkg.runtime === null &&
      typeof pkg.kind === "string" &&
      Array.isArray(pkg.productIds) &&
      pkg.productIds.every(text) &&
      new Set(pkg.productIds).size === pkg.productIds.length &&
      typeof pkg.shouldEndFlowOnPurchase === "boolean" &&
      (pkg.screensWithoutExit ?? []).every((index) => Number.isSafeInteger(index)) &&
      Array.isArray(withdrawn) &&
      withdrawn.every((sha) => hash.test(sha)) &&
      text(proof.requirements) &&
      typeof proof.experimentId === "string" &&
      typeof proof.arm === "string" &&
      Boolean(proof.experimentId) === Boolean(proof.arm) &&
      Number.isSafeInteger(proof.epoch) &&
      proof.epoch > 0 &&
      text(proof.nonce) &&
      (expected.nonce === undefined || expected.nonce === proof.nonce) &&
      text(expected.generation) &&
      Number.isSafeInteger(expected.revision) &&
      Number.isSafeInteger(proof.issuedAt) &&
      proof.issuedAt >= (root.validFrom ?? 0) &&
      Number.isSafeInteger(proof.expiresAt) &&
      proof.expiresAt <= (root.validUntil ?? Infinity) &&
      proof.expiresAt > proof.issuedAt &&
      proof.expiresAt - proof.issuedAt <= 7 * day,
  );
  const tenant = [
    proof.keyId,
    proof.organizationId,
    proof.projectId,
    proof.environment,
    await digest(expected.publishableKey),
  ];
  const manifest = message([
    "vh.flow.release.2",
    ...tenant,
    ...installation,
    showing.paywallId,
    release.releaseId,
    String(release.version),
    pkg.sha256,
    String(pkg.abiVersion),
    proof.requirements,
    pkg.url,
    pkg.kind,
    String(pkg.shouldEndFlowOnPurchase),
    String(pkg.productIds.length),
    ...pkg.productIds,
    (pkg.screensWithoutExit ?? []).join(","),
    release.publishedAt ?? "",
  ]);
  const lease = message([
    "vh.flow.assignment.2",
    ...tenant,
    proof.release,
    at.id,
    at.slug,
    String(at.interfaceRevision),
    showing.id,
    showing.type,
    showing.startedAt,
    showing.exposureToken ?? "",
    proof.experimentId,
    proof.arm,
    await digest(expected.distinctId),
    expected.generation,
    ...installation,
    String(expected.revision),
    proof.nonce,
    String(proof.issuedAt),
    String(proof.expiresAt),
    String(proof.epoch),
    ...withdrawn,
  ]);
  await verify(root.release, proof.release, manifest);
  await verify(root.assignment, proof.assignment, lease);
  // Read the exact signed string. It is never reserialized.
  const required = JSON.parse(proof.requirements);
  const [platform = "", , , , , , , reported = ""] = installation;
  const installed = new Set(reported.split(","));
  const natives = new Map(
    (installation[12] ? installation[12].split(",") : []).map((entry) => {
      const at = entry.lastIndexOf("@");
      return [entry.slice(0, at), entry.slice(at + 1)] as const;
    }),
  );
  const features = Array.isArray(required.features) ? required.features : [];
  // The server derives the drawing list from the features and serves no other value.
  const drawList = features.includes("as-draw-2") ? 3 : features.includes("as-draw-1") ? 2 : 0;
  check(
    required.family === "flow:1" &&
      required.packageFlags === Number(installation[9]) &&
      required.runtime === undefined &&
      (required.guestAbi === 0 || required.guestAbi === Number(installation[10])) &&
      required.drawList === drawList &&
      drawList <= Number(installation[11]) &&
      Array.isArray(required.features) &&
      new Set(features).size === features.length &&
      features.includes("closed-logic") &&
      features.every(
        (name: unknown) =>
          typeof name === "string" &&
          (installed.has(name) ||
            (name === "closed-accessibility-1" && installed.has("closed-accessibility-2"))),
      ) &&
      (required.platforms === undefined ||
        (Array.isArray(required.platforms) && required.platforms.includes(platform))) &&
      Array.isArray(required.natives) &&
      // As the server serves it: provided (at the exact contract version when it
      // names one, on a guest interface at least its minimum), or embedded as a
      // module, or declared with a fallback.
      required.natives.every(
        (
          native: {
            id?: unknown;
            fallback?: unknown;
            module?: unknown;
            minRuntime?: unknown;
            contract?: { version?: unknown };
          } | null,
        ) => {
          if (!native || typeof native.id !== "string") return false;
          if (native.fallback === true || native.module === true) return true;
          const provided = natives.get(native.id);
          return (
            provided !== undefined &&
            Number.isInteger(native.minRuntime) &&
            Number(native.minRuntime) <= Number(installation[10]) &&
            (native.contract === undefined || native.contract?.version === provided)
          );
        },
      ),
  );
  const answer = {
    location: {
      id: at.id,
      slug: at.slug,
      interfaceRevision: at.interfaceRevision,
    },
    showing: {
      id: showing.id,
      type: showing.type,
      startedAt: showing.startedAt,
      paywallId: showing.paywallId,
      paywallReleaseId: release.releaseId,
      exposureToken: showing.exposureToken,
      paywallRelease: {
        releaseId: release.releaseId,
        version: release.version,
        publishedAt: release.publishedAt,
        flowPackage: {
          abiVersion: pkg.abiVersion,
          sha256: pkg.sha256,
          url: pkg.url,
          kind: pkg.kind,
          productIds: pkg.productIds,
          shouldEndFlowOnPurchase: pkg.shouldEndFlowOnPurchase,
          screensWithoutExit: pkg.screensWithoutExit,
          runtime: null,
        },
      },
    },
    withdrawnPackages: withdrawn,
  };
  const id = await digest(lease);
  const {
    keyId,
    organizationId,
    projectId,
    environment,
    requirements,
    experimentId,
    arm,
    issuedAt,
    expiresAt,
    epoch,
  } = proof;
  const record = JSON.stringify({
    ...answer,
    proof: {
      keyId,
      organizationId,
      projectId,
      environment,
      requirements,
      experimentId,
      arm,
      issuedAt,
      expiresAt,
      epoch,
      nonce: proof.nonce,
      release: proof.release,
      assignment: proof.assignment,
    },
  });
  return { id, record, proof, answer, pkg: answer.showing.paywallRelease.flowPackage };
}

/** The newest answer seen for one person and location. */
interface Decision {
  epoch: number;
  /** Absent once the server said that there is no flow. */
  id?: string;
}

/** An answer kept for later, and how long this device has had it. */
interface Kept {
  record: string;
  /** The wall clock when `age` was right. */
  at: number;
  age: number;
}

function parsed(key: string): Record<string, unknown> {
  try {
    return Object(JSON.parse(local.get(key) ?? "{}"));
  } catch {
    // A damaged record is no record: the next signed answer replaces it.
    return {};
  }
}

/** Time since an answer was received. A clock set back tells nothing, so the
 * time counted so far stands and the answer is no longer called fresh. */
function kept(key: string): (Kept & { fresh: boolean }) | undefined {
  const { record, at, age } = parsed(key);
  if (typeof record !== "string" || !Number.isFinite(at) || !Number.isFinite(age)) return undefined;
  const now = Date.now();
  const since = now - Number(at);
  const total = Number(age) + Math.max(0, since);
  // Written down now and then, so setting the clock back later can't undo it.
  if (since < 0 || since >= 3600000)
    local.set(key, JSON.stringify({ record, at: now, age: total }));
  return { record, at: now, age: total, fresh: since >= 0 && total < 300000 };
}

export type Delivery = NonNullable<Awaited<ReturnType<typeof resolve>>>;

/** Ask for the location's current answer. While the server can't be reached,
 * or is slow, the answer kept from before serves until its signed lifetime
 * has passed: the same person, project and location, and not withdrawn. */
export async function resolve(
  context: Session,
  location: string,
  signal: AbortSignal,
  refresh: boolean,
  keys?: Authority,
) {
  const scope =
    "vh:flow:" +
    (await digest(JSON.stringify([context.owner, context.generation, location, engine])));
  // Session changes discard showings but never lower a subject's high-water mark.
  const watermark =
    "vh:epoch:" +
    (await digest(
      JSON.stringify([await digest(context.options.publishableKey), context.distinctId, location]),
    ));
  const expected = (nonce?: string): Expected => ({
    installation: context.installation,
    publishableKey: context.options.publishableKey,
    distinctId: context.distinctId,
    generation: context.generation,
    location,
    revision: 0,
    nonce,
  });
  const withdrawn = (sha: string) => "vh:withdrawn:" + context.project + ":" + sha;
  const newest = scope + ":newest";
  const shown = scope + ":shown";
  const decision = (): Decision => {
    const { epoch, id } = parsed(watermark);
    return Number.isSafeInteger(epoch) && Number(epoch) > 0
      ? { epoch: Number(epoch), id: text(id) ? id : undefined }
      : { epoch: 0 };
  };
  const before = local.get(watermark);
  const invalidate = async () =>
    exclusive(watermark, signal, () => {
      if (local.get(watermark) !== before) return;
      local.remove(newest);
      local.remove(shown);
      local.set(watermark, JSON.stringify({ epoch: decision().epoch }));
    });
  async function usable(key: string) {
    const saved = kept(key);
    if (!saved) return undefined;
    const answer = await authenticate(saved.record, expected(), keys).catch(() => undefined);
    return answer &&
      saved.age < answer.proof.expiresAt - answer.proof.issuedAt &&
      local.get(withdrawn(answer.pkg.sha256)) === null
      ? { ...answer, received: saved }
      : undefined;
  }
  async function current() {
    const answer = await usable(newest);
    return answer && answer.id === decision().id ? answer : undefined;
  }
  type Answer = NonNullable<Awaited<ReturnType<typeof usable>>>;

  async function ask(): Promise<Answer | undefined> {
    const nonce = crypto.randomUUID();
    const timeout = AbortSignal.timeout(10000);
    let raw: string;
    try {
      raw = await context.request(
        AbortSignal.any([signal, timeout]),
        { locationSlug: location, reportsExposure: true, interfaceRevision: 0 },
        nonce,
      );
    } catch (error) {
      signal.throwIfAborted();
      if (!(error instanceof Refused)) throw new Offline();
      await invalidate();
      throw error;
    }
    signal.throwIfAborted();
    check(context.current());
    let answer: Awaited<ReturnType<typeof authenticate>>;
    try {
      const value: SdkResolvedPaywall | null = JSON.parse(raw);
      if (value === null) {
        await invalidate();
        return undefined;
      }
      answer = await authenticate(raw, expected(nonce), keys);
    } catch {
      signal.throwIfAborted();
      // Unreadable, unproven or for another engine: as if the server wasn't reached.
      throw new Offline();
    }
    const { id, proof, record } = answer;
    const received = { record, at: Date.now(), age: 0, fresh: true };
    const admitted = await exclusive(watermark, signal, () => {
      check(context.current());
      // The nonce proves that the server said this now, so a withdrawal counts
      // even when a newer answer arrived first or it names the answer's own flow.
      for (const sha of answer.answer.withdrawnPackages) local.set(withdrawn(sha), "1");
      const latest = decision();
      const admits =
        latest.id === id ||
        (proof.epoch > latest.epoch && (latest.id || local.get(watermark) === before));
      if (admits && latest.id !== id) {
        local.set(newest, JSON.stringify(received));
        local.set(watermark, JSON.stringify({ id, epoch: proof.epoch }));
      }
      return admits;
    });
    window.dispatchEvent(new Event("vhflowchange"));
    // An answer that arrived out of order gives way to the newer one.
    if (!admitted) throw new Offline();
    return { ...answer, received };
  }

  async function deliver(answer: Answer) {
    const { id, pkg, received } = answer;
    // Every flow of a revoked scope is refused, also one that opens no journal.
    // Another tab's revocation reaches an open flow through the storage event.
    const journal = await journalName(journalScope(context, answer));
    // A newer answer, a sign-in or the end of the signed lifetime changes what
    // is presented next. A flow that was let in stays until it is closed,
    // unless its package is withdrawn.
    const allowed = () =>
      !signal.aborted &&
      !refused.has(pkg.sha256) &&
      local.get(withdrawn(pkg.sha256)) === null &&
      local.get(journal) === null;
    check(allowed());
    return {
      ...answer,
      allowed,
      confirm() {
        check(allowed());
        const { record, at, age } = received;
        if (context.current()) local.set(shown, JSON.stringify({ record, at, age }));
      },
      quarantine() {
        refused.add(pkg.sha256);
      },
      /** The answer this device showed last, for when this one's package can't be downloaded. */
      async previous() {
        const last = await usable(shown);
        check(last && last.id !== id && context.current());
        return deliver(last);
      },
    };
  }

  const held = await current();
  // A new preload asks for the latest policy even while the previous
  // showing is fresh.
  let answer = held?.received.fresh && !refresh ? held : undefined;
  if (!answer) {
    const instead = async (error: unknown) => {
      const newer = error instanceof Offline ? await current() : undefined;
      if (!newer) throw error;
      return newer;
    };
    const asked = ask().catch(instead);
    // A slow answer still lands behind the flow and decides the next showing.
    answer =
      held && !refresh
        ? await Promise.race([
            asked,
            new Promise<Answer>((done) => {
              setTimeout(done, 500, held);
            }),
          ])
        : await asked;
  }
  signal.throwIfAborted();
  check(context.current());
  return answer && deliver(answer);
}

/** One transaction replaces or touches a digest and trims the least
 * recently used bytes. A cache entry by itself never authorizes display. */
function cache(sha: string, signal: AbortSignal, bytes?: Uint8Array<ArrayBuffer>) {
  return new Promise<Uint8Array<ArrayBuffer> | undefined>((resolve, reject) => {
    signal.throwIfAborted();
    const open = indexedDB.open("voidhash-packages", 1);
    const cancel = () => reject(signal.reason);
    signal.addEventListener("abort", cancel, { once: true });
    open.onupgradeneeded = () => {
      open.result.createObjectStore("packages", { keyPath: "sha" }).createIndex("at", "at");
    };
    open.onerror = () => reject(open.error);
    open.onsuccess = () => {
      const db = open.result;
      if (signal.aborted) {
        db.close();
        return;
      }
      const tx = db.transaction("packages", "readwrite");
      const store = tx.objectStore("packages");
      tx.oncomplete = () => {
        signal.removeEventListener("abort", cancel);
        resolve(bytes);
      };
      tx.onabort = () => reject(tx.error);
      if (bytes) {
        store.put({ sha, bytes, at: Date.now() });
        let count = 0;
        const cursor = store.index("at").openKeyCursor(null, "prev");
        cursor.onsuccess = () => {
          const key = cursor.result;
          if (!key) return;
          if (++count > 8) store.delete(key.primaryKey);
          key.continue();
        };
      } else {
        const get = store.get(sha);
        get.onsuccess = () => {
          const value = get.result?.bytes;
          if (value instanceof Uint8Array && value.length <= limit) {
            bytes = new Uint8Array(value);
            store.put({ sha, bytes, at: Date.now() });
          } else if (get.result) store.delete(sha);
        };
      }
      db.close();
    };
  });
}

/** Verify on every read. A browser without a cache downloads the package again.
 * Throws `Offline` when it can't be downloaded, which says nothing about it. */
export async function load(delivery: Delivery, signal: AbortSignal) {
  const { pkg, allowed } = delivery;
  const cached = (bytes?: Uint8Array<ArrayBuffer>) =>
    cache(pkg.sha256, signal, bytes).catch(() => {
      signal.throwIfAborted();
      return undefined;
    });
  const saved = await cached();
  if (saved && supportedPackage(saved) && (await digest(saved)) === pkg.sha256) {
    check(allowed());
    return { bytes: saved, source: "cache" as const };
  }
  check(allowed());
  const timeout = AbortSignal.timeout(10000);
  const bytes = await fetch(pkg.url, {
    ...privateFetch,
    signal: AbortSignal.any([signal, timeout]),
  })
    .then((response) => {
      if (!response.ok) throw new Offline();
      return read(response, limit);
    })
    .catch((error: unknown) => {
      signal.throwIfAborted();
      // Too many bytes are wrong bytes.
      throw error instanceof DOMException && error.message === "Invalid flow data"
        ? error
        : new Offline();
    });
  check(supportedPackage(bytes) && (await digest(bytes)) === pkg.sha256 && allowed());
  await cached(bytes);
  check(allowed());
  return { bytes, source: "network" as const };
}
