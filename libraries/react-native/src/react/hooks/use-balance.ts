import type { UseCurrentPersonResult } from "./use-person";

export interface UseBalanceResult extends Omit<UseCurrentPersonResult, "data"> {
  /** What the person has left of the currency; 0 until the person loads, and for an unknown code. */
  readonly balance: number;
}

export function balanceHookFactory(useCurrentPerson: () => UseCurrentPersonResult) {
  /**
   * How many credits of `currency`, the code configured in Studio, the current person has left.
   * Re-renders with the person, such as after a purchase that adds credits. Apps only read
   * balances; your server spends them, and `refetch()` shows what it spent.
   */
  function useBalance(currency: string): UseBalanceResult {
    const { data: person, ...state } = useCurrentPerson();
    return { ...state, balance: person?.balances[currency] ?? 0 };
  }
  return useBalance;
}
