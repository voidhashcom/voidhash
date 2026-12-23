import type { ConfigPlugin } from "expo/config-plugins";
interface NotificationExtension {
  readonly appGroup?: string;
}
/**
 * Adds the target of the Notification Service Extension with its files, entitlements and signing.
 * Its sources are compiled into it, so it links nothing: iOS gives it 24 MB of memory.
 */
export declare const withNotificationExtension: ConfigPlugin<NotificationExtension>;
export {};
