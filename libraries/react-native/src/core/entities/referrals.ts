/** What a person gets for a referral. */
export interface ReferralReward {
  readonly id: string;
  /** Whether they get it for inviting a friend, or for being the friend who joined. */
  readonly side: "inviter" | "friend";
  /** A `waiting` reward is given at `availableAt`, unless the purchase is refunded before. */
  readonly status: "waiting" | "granted" | "cancelled";
  /** The slug of the perk it gives; missing for credits. */
  readonly perk?: string;
  /** How many credits it gives, by currency code; missing for a perk. */
  readonly credits?: Readonly<Record<string, number>>;
  /** When a waiting reward is given, in milliseconds since the epoch. */
  readonly availableAt?: number;
}

/** What the current person shares to invite friends, and what came of it. */
export interface Referral {
  /** The invite link to share. */
  readonly url: string;
  /** The code a friend can type instead, such as `K7M-2RT-9XF`. */
  readonly code: string;
  /** How many friends joined and count. Voidhash never says who they are. */
  readonly invitedCount: number;
  /** Their own rewards in the program, newest first. */
  readonly rewards: ReadonlyArray<ReferralReward>;
}

/**
 * What came of a referral code someone entered:
 *
 * - `applied`: they joined with it, now or before.
 * - `unknown`: nobody has this code, or its program is off.
 * - `ownCode`: it is their own code, or was made on this device.
 * - `alreadyReferred`: they, or someone on this device, joined with another
 *   invitation before.
 * - `notNew`: they used or bought the app before.
 */
export type ReferralCodeAnswer = "applied" | "unknown" | "ownCode" | "alreadyReferred" | "notNew";
