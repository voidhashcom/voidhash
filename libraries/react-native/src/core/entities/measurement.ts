/** The network and ad credited for an install or carried by a link. */
export interface DeepLinkCampaign {
  readonly adNetwork?: string;
  readonly campaignId?: string;
  readonly adsetId?: string;
  readonly adId?: string;
}

/** The install answer. Times are ISO 8601 strings. A later update can add names. */
export type InstallAttribution = DeepLinkCampaign & {
  readonly source?:
    | "play_install_referrer"
    | "meta_install_referrer"
    | "apple_ads"
    | "custom_product_page"
    | "deferred_link";
  readonly campaignName?: string;
  readonly adsetName?: string;
  readonly adName?: string;
  readonly kind?: "click" | "view";
  readonly touchedAt?: string;
  readonly isReinstall?: boolean;
  readonly deepLinkPath?: string;
  readonly data: Readonly<Record<string, unknown>>;
} & (
    | { readonly status: "pending" }
    | { readonly status: "attributed" }
    | { readonly status: "organic" }
    | { readonly status: "unavailable"; readonly reason?: "consent" }
  );

/** A route opened directly or supplied after installation. Route on path, as replay can omit the URL. */
export interface DeepLink {
  readonly url: string;
  readonly path: string;
  readonly params: Readonly<Record<string, string>>;
  readonly isDeferred: boolean;
  readonly linkId?: string;
  readonly data: Readonly<Record<string, unknown>>;
  readonly campaign?: DeepLinkCampaign;
}

/** Earnings for one impression in millionths of an ISO 4217 currency unit. */
export interface AdRevenue {
  readonly adNetwork: string;
  readonly revenueMicros: number;
  readonly currency: string;
  readonly mediation?: string;
  readonly adUnitId?: string;
  readonly placement?: string;
  readonly format?: string;
  readonly impressionId?: string;
  readonly precision?: "exact" | "estimated" | "publisher_defined" | "unknown";
}

/** Apple's tracking decision, independent of the app's consent settings. */
export type TrackingAuthorizationStatus =
  | "authorized"
  | "denied"
  | "restricted"
  | "not_determined"
  | "not_applicable";
/** APNs accepts a hexadecimal device token on iOS. Both platforms support FCM and Expo. */
export type PushProvider = "apns" | "fcm" | "expo";
/** Coarse conversion level reported to Apple. */
export type ConversionValue = "low" | "medium" | "high";
