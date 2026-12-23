/* oxlint-disable effect/use-clock-service, effect/avoid-try-catch, effect/imperative-loops, effect/prefer-option-over-null -- The browser journal must be written synchronously inside a cross-tab Web Lock before the merchant callback runs. */
import type { SdkPerson } from "@voidhash/generated-clients";
import type {
  CheckoutAttempt,
  CheckoutReturn,
  FlowQuote,
  MerchantQuote,
  RecoveryResult,
  AttemptResult,
} from "./index";
import { reviewOrder } from "./activation";
import type { Delivery } from "./delivery";
import { readable } from "./local";
import { digest, session, type Session } from "./network";
import { check } from "./wire";

type Status =
  | "ready"
  | "changed"
  | "unavailable"
  | "buying"
  | "restoring"
  | "cancelled"
  | "failure"
  | "pending"
  | "confirming"
  | "uncertain"
  | "empty"
  | "unreadable"
  | "purchased"
  | "restored"
  | "refused";
interface Intent extends CheckoutAttempt {
  group: string;
  returnHash?: string;
}
export interface StoreRequest {
  type: "purchase" | "restore" | "refresh";
  requestId: string;
  payload: Record<string, unknown>;
}
export type Post = (type: "products" | "status", payload: object, requestId?: string) => void;

function attempt(intent: Intent): CheckoutAttempt {
  const { attemptId, productId, offerId } = intent;
  return { attemptId, productId, offerId };
}

function journal(context: Session) {
  const name = "vh:checkout:" + context.owner;
  const read = (): Intent[] => {
    const saved: Intent[] = JSON.parse(localStorage.getItem(name) ?? "[]");
    check(
      Array.isArray(saved) && saved.every((row) => row.attemptId && row.group && row.productId),
    );
    return saved;
  };
  return {
    read,
    save(rows: Intent[]) {
      if (rows.length) localStorage.setItem(name, JSON.stringify(rows));
      else localStorage.removeItem(name);
    },
    exclusive<T>(busy: T, run: () => Promise<T>) {
      return navigator.locks.request(name, { ifAvailable: true }, (lock) => (lock ? run() : busy));
    },
  };
}

/** No cached person and no inferred absence on malformed or failed reads. */
async function access(context: Session, wanted = context.current) {
  const person: SdkPerson = JSON.parse(
    await context.request(AbortSignal.timeout(10000), undefined, undefined, wanted),
  );
  check(
    person.distinctId === context.distinctId &&
      person.personId &&
      Array.isArray(person.subscriptions.all) &&
      Array.isArray(person.purchases.history) &&
      Array.isArray(person.entitlements.grants),
  );
  return person.entitlements.grants
    .filter((grant) => {
      check(
        grant.perkId &&
          (grant.status === "expired" || grant.status === "active") &&
          (grant.expiresAt === null || Number.isFinite(Date.parse(grant.expiresAt))) &&
          (grant.source === "manual" ||
            ((grant.source === "purchase" || grant.source === "subscription") && grant.sourceId)),
      );
      return (
        grant.status === "active" &&
        (grant.expiresAt === null || Date.parse(grant.expiresAt) > Date.now())
      );
    })
    .map((grant) => {
      const source =
        grant.source === "purchase"
          ? person.purchases.history.find((entry) => entry.purchaseId === grant.sourceId)
          : grant.source === "subscription"
            ? person.subscriptions.all.find((entry) => entry.subscriptionId === grant.sourceId)
            : undefined;
      return { grant, source };
    });
}

function grants(
  snapshot: Awaited<ReturnType<typeof access>>,
  intent: Intent,
  result: Extract<AttemptResult, { status: "submitted" }>,
) {
  return snapshot.some(
    ({ grant, source }) =>
      source &&
      grant.source === result.source &&
      grant.sourceId === result.sourceId &&
      source.refundedAt === null &&
      source.revokedAt === null &&
      (source.productId === intent.productId || source.productSlug === intent.productId) &&
      (intent.offerId === undefined || ("offerId" in source && source.offerId === intent.offerId)),
  );
}

/** Called only with the owner lock held. Recovery can look up an intent but
 * has no way to repeat a handoff. Consume it before notifying the app.
 * `wanted` says whether the result may still be told; a checkout that is
 * under way is settled for its own person whoever has signed in since. */
async function reconcile(
  context: Session,
  intent: Intent,
  wanted = context.current,
): Promise<RecoveryResult> {
  const merchant = context.options.merchant;
  check(merchant && wanted());
  const result = await merchant.lookupAttempt({
    ...attempt(intent),
    distinctId: context.distinctId,
  });
  check(wanted());
  let status: RecoveryResult;
  if (result.status === "submitted") {
    if (!grants(await access(context, wanted), intent, result)) return "pending";
    status = "purchased";
  } else if (result.status === "cancelled") status = "cancelled";
  else if (result.status === "failedBeforeCharge") status = "failure";
  else return "pending";
  check(wanted());
  const store = journal(context);
  const rows = store.read();
  check(rows.some((row) => row.attemptId === intent.attemptId));
  store.save(rows.filter((row) => row.attemptId !== intent.attemptId));
  if (status === "purchased")
    context.options.onPurchase?.({ ...attempt(intent), distinctId: context.distinctId });
  return status;
}

/** A redirect is a single-use hint to look up this owner's existing intent.
 * No landing-page parameters or callback results are fulfillment evidence. */
export async function recover(
  context: Session,
  returned?: CheckoutReturn,
): Promise<RecoveryResult> {
  const store = journal(context);
  return store.exclusive<RecoveryResult>("pending", async () => {
    const rows = store.read();
    let status: RecoveryResult = "none";
    for (const intent of rows) {
      if (returned) {
        if (intent.attemptId !== returned.attemptId) continue;
        if (!intent.returnHash || intent.returnHash !== (await digest(returned.returnToken)))
          return "none";
        delete intent.returnHash;
        store.save(rows);
      }
      const result = await reconcile(context, intent);
      if (status !== "purchased") status = result;
    }
    return status;
  });
}

const displayed = [
  "productId",
  "offerId",
  "title",
  "price",
  "period",
  "pricePerMonth",
  "pricePerWeek",
  "trialPeriod",
  "introPrice",
  "introPeriod",
  "terms",
  "button",
  "availability",
  "badge",
  "reason",
  "amount",
  "amountPerMonth",
  "currency",
] as const satisfies readonly (keyof FlowQuote)[];

/** Whitelist display fields. A merchant may hold private payment data on
 * its own quote object. Never serialize that object into a flow. */
function display(q: MerchantQuote) {
  return Object.fromEntries(displayed.map((field) => [field, q[field]]));
}
function exact(q: MerchantQuote) {
  return JSON.stringify([display(q), q.revision, q.expiresAt, q.group]);
}

/** Who the flow sells to: the one signed in now. `left` aborts when someone
 * else signs in, or this person signs out. */
interface Person {
  context: Promise<Session>;
  left: AbortController;
}

/** A flow's checkout. The flow may outlive a sign-in or sign-out, so every
 * press is for the person signed in at that moment, at a price quoted for them. */
export function commerce(
  opening: Session,
  delivery: Delivery,
  signal: AbortSignal,
  post: Post,
  root: HTMLElement,
) {
  const { client, options } = opening;
  const { merchant } = options;
  const { pkg, answer, allowed } = delivery;
  const requests = new Set<string>();
  /** Revisions quoted for someone who has left. */
  const retired = new Set<unknown>();
  let person: Person = { context: Promise.resolve(opening), left: new AbortController() };
  let revision = crypto.randomUUID();
  let quotes: MerchantQuote[] = [];
  let busy = false;
  /** The merchant is charging or restoring. A withdrawal of the flow waits for
   * the outcome, so that nobody who just paid is told that it failed. */
  let settling = false;
  let warned = false;
  const active = () => !signal.aborted && allowed();
  const authorized = () => active() && !document.hidden && document.hasFocus();

  async function prices(context: Session, left: AbortSignal) {
    check(merchant && pkg.productIds.length && active());
    const deadline = AbortSignal.any([signal, left, AbortSignal.timeout(10000)]);
    deadline.throwIfAborted();
    const rows = await Promise.race([
      merchant.quote({
        distinctId: context.distinctId,
        productIds: [...pkg.productIds],
        signal: deadline,
      }),
      new Promise<never>((_, reject) => {
        deadline.addEventListener("abort", () => reject(deadline.reason), { once: true });
      }),
    ]);
    const options = new Set<string>();
    return rows.map((row) => {
      const key = JSON.stringify([row.productId, row.offerId]);
      check(
        pkg.productIds.includes(row.productId) &&
          !options.has(key) &&
          (row.offerId === undefined || row.offerId.trim()) &&
          row.revision.trim() &&
          row.group.trim() &&
          Number.isSafeInteger(row.expiresAt),
      );
      options.add(key);
      const quote: MerchantQuote =
        row.expiresAt <= Date.now() ? { ...row, reason: "expired" } : { ...row };
      return quote;
    });
  }

  /** A failed read changes nothing: the prices shown stay for sale until they expire. */
  async function refresh(next?: MerchantQuote[]) {
    const { context: current, left } = person;
    const context = await current;
    const read = next ?? (await prices(context, left.signal).catch(() => undefined));
    if (!active() || left.signal.aborted) return false;
    const rows = read ?? quotes.filter((q) => q.expiresAt > Date.now());
    quotes = rows;
    if (read) revision = crypto.randomUUID();
    const locked = journal(context)
      .read()
      .some((intent) => rows.some((q) => q.group === intent.group));
    post("products", {
      quotes: rows.map(display),
      commerceRevision: revision,
      locked,
      storeStatus: rows.length ? "ready" : "unavailable",
    });
    return Boolean(rows.length);
  }

  /** Someone signed in or out while the flow is open: withdraw the quotes at
   * once, then ask for the new person's. */
  function changePerson() {
    retired.add(revision);
    person.left.abort();
    const context = session(client, options, false);
    // A load superseded by another change has no one left to report to.
    context.catch(() => {});
    person = { context, left: new AbortController() };
    revision = crypto.randomUUID();
    quotes = [];
    post("products", {
      quotes: [],
      commerceRevision: revision,
      locked: false,
      storeStatus: "loading",
    });
    return refresh();
  }

  /** Quote for the person signed in, now and whenever that changes. */
  function start(fail: () => void) {
    const quoted = (load: Promise<unknown>, { left } = person) =>
      load.catch(() => {
        if (left.signal.aborted) return;
        if (readable()) return fail();
        // A checkout keeps its attempts in storage, so nothing sells
        // without it. The rest of the flow still runs.
        post("products", {
          quotes: [],
          commerceRevision: revision,
          locked: false,
          storeStatus: "unavailable",
        });
      });
    const unsubscribe = client.on("identity-changed", () => {
      const load = changePerson();
      void quoted(load);
    });
    signal.addEventListener("abort", unsubscribe, { once: true });
    return quoted(refresh());
  }

  async function buy(request: StoreRequest, context: Session, left: AbortSignal): Promise<Status> {
    const store = journal(context);
    const { productId, offerId } = request.payload;
    const shown = quotes.find((q) => q.productId === productId && q.offerId === offerId);
    if (!shown || shown.reason !== "ready" || !merchant?.beginCheckout) return "unavailable";
    if (store.read().some((row) => row.group === shown.group)) return "pending";
    const accepted = await reviewOrder(root, AbortSignal.any([signal, left]), shown);
    if (left.aborted) return "changed";
    if (!accepted) return "cancelled";
    if (!authorized()) return "refused";
    const fresh = await prices(context, left).catch(() => undefined);
    if (left.aborted) return "changed";
    if (!fresh) return "unavailable";
    if (!fresh.some((q) => exact(q) === exact(shown)) || shown.expiresAt <= Date.now()) {
      await refresh(fresh);
      return "changed";
    }
    const returnToken = crypto.randomUUID();
    const intent: Intent = {
      attemptId: crypto.randomUUID(),
      productId: shown.productId,
      offerId: shown.offerId,
      group: shown.group,
      returnHash: await digest(returnToken),
    };
    if (left.aborted) return "changed";
    if (
      !authorized() ||
      request.payload.commerceRevision !== revision ||
      client.getDistinctId() !== context.distinctId
    )
      return "refused";
    if (shown.expiresAt <= Date.now()) return "changed";
    const { showing } = answer;
    store.save([...store.read(), intent]);
    settling = true;
    try {
      const result = await merchant.beginCheckout({
        ...attempt(intent),
        distinctId: context.distinctId,
        revision: shown.revision,
        showingId: showing.id,
        flowId: showing.paywallId,
        flowReleaseId: showing.paywallReleaseId,
        returnToken,
        returnOrigin: location.origin,
      });
      if (result.status === "cancelled" || result.status === "failedBeforeCharge") {
        store.save(store.read().filter((row) => row.attemptId !== intent.attemptId));
        return result.status === "cancelled" ? "cancelled" : "failure";
      }
      if (result.status === "pending") return "pending";
      if (result.status !== "submitted") return "uncertain";
      const outcome = await reconcile(context, intent, () => true);
      if (outcome === "purchased" || outcome === "failure" || outcome === "cancelled")
        return outcome;
      return "confirming";
    } catch {
      return "uncertain";
    }
  }

  async function restore(context: Session, left: AbortSignal): Promise<Status> {
    if (!merchant) return "unavailable";
    settling = true;
    if ((await merchant.restoreAccess({ distinctId: context.distinctId })) !== "complete")
      return "unreadable";
    const snapshot = await access(context, () => !left.aborted);
    // What one person got back says nothing about the next.
    if (left.aborted) return "unreadable";
    if (!snapshot.length) return "empty";
    for (const row of journal(context).read()) await reconcile(context, row, () => !left.aborted);
    return left.aborted ? "unreadable" : "restored";
  }

  async function handle(
    request: StoreRequest,
    activated: boolean,
    completed: (status: Status) => void,
  ) {
    const { type, requestId, payload } = request;
    if (!requestId || requests.has(requestId)) return;
    requests.add(requestId);
    const reply = (status: Status) => post("status", { status }, requestId);
    const needed =
      type === "purchase"
        ? (["beginCheckout", "lookupAttempt"] as const)
        : type === "restore"
          ? (["restoreAccess"] as const)
          : [];
    const missing = needed.filter((name) => !merchant?.[name]);
    if (!merchant || missing.length) {
      // The person reads that it is unavailable, only the developer can change that.
      if (missing.length && !warned) {
        warned = true;
        // oxlint-disable-next-line effect/use-console-service -- This module runs outside Effect.
        console.warn(
          `[Voidhash] A flow can't ${type === "restore" ? "restore purchases" : "sell"} on this page. Pass ${missing.map((name) => `merchant.${name}`).join(" and ")} to createFlowPresenter.`,
        );
      }
      return reply("unavailable");
    }
    if (type === "purchase" && retired.has(payload.commerceRevision)) return reply("changed");
    if (busy) return reply(type === "refresh" ? "unavailable" : "refused");
    busy = true;
    try {
      if (type === "refresh") return reply((await refresh()) ? "ready" : "unavailable");
      if (!activated || !authorized() || payload.commerceRevision !== revision)
        return reply("refused");
      reply(type === "purchase" ? "buying" : "restoring");
      const { context: current, left } = person;
      const context = await current;
      const outcome = await journal(context).exclusive<Status>("refused", async () => {
        if (left.signal.aborted) return type === "purchase" ? "changed" : "unreadable";
        if (!authorized() || payload.commerceRevision !== revision) return "refused";
        return type === "purchase"
          ? buy(request, context, left.signal)
          : restore(context, left.signal);
      });
      const wanted = () => !signal.aborted && (settling || allowed());
      if (!wanted()) return;
      if (
        (outcome === "purchased" || outcome === "restored") &&
        !(payload.endsFlow ?? pkg.shouldEndFlowOnPurchase)
      )
        await refresh();
      if (wanted()) {
        reply(outcome);
        completed(outcome);
      }
    } catch {
      reply(type === "restore" ? "unreadable" : type === "refresh" ? "unavailable" : "failure");
    } finally {
      busy = false;
      if (settling) {
        settling = false;
        // The flow goes on: a withdrawal that waited ends it now.
        if (!signal.aborted) window.dispatchEvent(new Event("vhflowchange"));
      }
    }
  }

  return { revision: () => revision, settling: () => settling, handle, refresh, start };
}
