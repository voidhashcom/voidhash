import type { ConfigPlugin } from "expo/config-plugins";
/** Options of the Voidhash config plugin. */
export interface VoidhashPluginOptions {
  /** Explanation shown with Apple's tracking request. */
  trackingUsageDescription?: string;
  /** HTTPS hosts the app handles as universal links and verified Android App Links. */
  linkDomains?: string[];
  /** Declare Google's AD_ID permission. Collection also needs the client option and consent. */
  collectAdvertisingId?: boolean;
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
