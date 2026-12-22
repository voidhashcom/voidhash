import type { ConfigPlugin } from "expo/config-plugins";
/** Options of the Voidhash config plugin. */
export interface VoidhashPluginOptions {
  /** Explanation shown with Apple's tracking request. */
  trackingUsageDescription?: string;
  /** HTTPS hosts the app handles as universal links and verified Android App Links. */
  linkDomains?: string[];
  /** Declare Google's AD_ID permission. Collection also needs the client option and consent. */
  collectAdvertisingId?: boolean;
  /**
   * Hands notifications sent through Voidhash to `client.push`, for `push.onOpened()` and
   * `push.setForegroundHandler()`. On iOS it adds the push capability and puts the SDK's
   * notification delegate in front of the app's; on Android it declares the notification
   * permission and a receiver for notifications that arrive while the app is open, and passes the
   * main activity's new intents on, for a tap that comes before JavaScript runs. Every other
   * notification still goes to `expo-notifications` or whichever library handles yours.
   */
  push?: boolean;
  /** @deprecated Paywalls are included in every build. This option is ignored. */
  renderer?: boolean | "views";
  /**
   * Builds the native SDKs from a checkout of their sources instead of
   * installing the released ones (Swift Package Manager on iOS, Maven Central on
   * Android). For working on the SDKs themselves; apps leave it out.
   */
  nativeSdk?: {
    /**
     * The directory that holds the native SDKs' sources (`ios`, `ios-ui` and
     * `android`), absolute or relative to the app's project root.
     */
    path: string;
  };
}
declare const _default: ConfigPlugin<void | VoidhashPluginOptions>;
export default _default;
