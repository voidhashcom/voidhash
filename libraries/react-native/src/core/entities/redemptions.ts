import type { Person } from "./person";

/** What redeeming a link to a web purchase came to. */
export type RedemptionResult =
  | {
      /** The purchase is the current person's: redeemed now, or by them before. */
      readonly status: "redeemed";
      /** The person with the access they have now. */
      readonly person: Person;
      /** What your server attached to the link, such as the answers of a web quiz. */
      readonly answers: Readonly<Record<string, unknown>>;
    }
  | {
      /** The link is older than an hour. The purchase is safe: your server can make a new link. */
      readonly status: "expired";
      /**
       * The buyer's address as they can recognize it, such as `a•••@e•••.com`; absent when your
       * server gave none with the link.
       */
      readonly maskedEmail?: string;
    }
  | {
      /**
       * - `alreadyRedeemed`: someone else redeemed the link.
       * - `belongsToAnotherPerson`: the buyer signed in to an account, which keeps the purchase.
       *   Sign in to it instead.
       * - `invalid`: not a link of this app, or nothing is left of the purchase, such as after a
       *   refund.
       */
      readonly status: "alreadyRedeemed" | "belongsToAnotherPerson" | "invalid";
    };
