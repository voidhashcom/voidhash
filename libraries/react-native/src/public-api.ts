/*
 * The SDK's public API apart from `createVoidhashClient`, which each app
 * framework's entry point adds with its own native client: React Native's in
 * `index.ts`, NitroUI's in the `@voidhash/nitro-ui` package.
 */
export * from "./client";
export { isAnonymousDistinctId } from "./constants";
export * from "./core/entities/perk";
export type * from "./core/entities/product";
export type * from "./core/entities/transaction";
export type * from "./core/entities/app-store";
export type * from "./core/entities/google-play";
export type * from "./core/entities/person";
export type * from "./core/entities/links";
export type * from "./core/entities/measurement";
export type { Topic } from "./core/push-topics";
export type {
  PushForegroundHandler,
  PushMessage,
  PushOpened,
  PushPermission,
  PushPresentation,
  VoidhashPush,
} from "./core/push/push";
export type {
  IdentityTokenFailure,
  IdentityTokenFailureReason,
  VoidhashIdentityTokenProvider,
} from "./core/identity/identity-tokens";
export type {
  ReportedTransaction,
  StoreTransaction,
  GooglePlayPurchaseData,
} from "./core/entities/reported-transaction";
export { DIAGNOSTIC_CODES } from "./core/diagnostics/diagnostics";
export type {
  VoidhashDiagnostic,
  VoidhashDiagnosticHandler,
  VoidhashDiagnosticKind,
} from "./core/diagnostics/diagnostics";
export type { ConsentChoices } from "./core/consent";
export * from "./core/schema";
export {
  VOIDHASH_ERROR_CODES,
  ConsentNotStoredError,
  VoidhashError,
  type VoidhashErrorCode,
  type VoidhashErrorReason,
} from "./errors";
export * from "./react/components/provider";
export { DEFAULT_FLOW_CAPABILITIES } from "./core/flows/flows";
export type {
  FlowAppReply,
  FlowQuote,
  FlowStoreReply,
  FlowCapability,
  FlowErrorCode,
  FlowLoading,
  FlowResult,
  FlowRuntime,
  PresentFlowArguments,
  PresentFlowOptions,
} from "./core/flows/flows";
export type { UseProductsBySlugsResult, UseProductsResult } from "./react/hooks/use-products";
export type {
  CompletedPurchase,
  UsePurchaseCallOptions,
  UsePurchaseOptions,
} from "./react/hooks/use-purchase";
export type { UseRestorePurchasesOptions } from "./react/hooks/use-restore-purchases";
export type { UseCurrentPersonResult } from "./react/hooks/use-person";
export type { UseSubscriptionsResult } from "./react/hooks/use-subscriptions";
export type { UseTopicsResult } from "./react/hooks/use-topics";
