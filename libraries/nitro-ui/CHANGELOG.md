# @voidhash/nitro-ui

## 0.7.0

### Minor Changes

- Ask for ad attribution on its own, apart from analytics. Set the new `adAttributionConsent` option to `pending` and pass the answer to `setAdAttributionConsent()`: until it is `granted`, the SDK asks nothing of Apple Ads, Google Play or Meta's apps. A yes credits the install whenever it comes, also after `identify()`, on a later launch or after an earlier no. A no stops a read in progress and deletes what was not sent yet. Apps that don't use the option keep crediting installs under analytics consent.

  An app that was installed before it contained Voidhash, and got it with an update, is no longer taken for a new install. An install whose first launches had `installAttribution: false` is now credited once you turn it on.

  React Native and NitroUI: make a new native build. A JavaScript update alone, delivered over the air to an older build, fails `init()` and asks for one.

- Find out which ad brought an install with `getAttribution()` and `onAttribution()`. Open links with `handleDeepLink()` and `onDeepLink()`, including a link tapped before installation.

  Feature flags and paywalls that target a campaign update as soon as the campaign is known, also on the first launch.

  You can also register push tokens, report ad revenue, set defaults for future events and record consent for personalized ads. On iOS you can request tracking authorization and update conversion values. Advertising ID collection is off by default.

  Set `tcfConsent: true` to follow your IAB TCF v2 consent management platform for ad attribution, sharing and personalization. Your app still sets analytics consent.

  Rebuild the native app before using this version.

## 0.6.1

No changes in this release.

## 0.6.0

### Minor Changes

- Paywalls now ship with the native renderer. Flows can open links, set person attributes and request permissions by default. Existing explicit capability lists and custom permission handlers still apply. The SDK handles App Tracking Transparency when your iOS app supplies its usage description.

  Preview a ready build from Studio in your own app. Hold two fingers down for two seconds in a debug build with a test key, or open the preview from an internal menu with `presentPreview()` (`presentPreview(activity)` on Android). Preview purchases, restores and permissions are simulated.

  On Android, React Native and NitroUI now reject pending starts with `NOT_INITIALIZED` if the app shuts the client down during initialization.

### Patch Changes

- The README now calls a Voidhash project an app, as the dashboard and the documentation do, and points to API keys under **Settings → API keys**. Option names such as `projectId`, environment variables and the API are unchanged: a project in the API is the app you see in the dashboard.

## 0.5.0

### Minor Changes

- A paywall screen that gives the person no way to leave without buying, with no Close or Finish flow action on it or on a screen it leads to, now gets a close button from the SDK on iOS and Android, and so in React Native and NitroUI apps. It looks like the round close button of the loading screen, in the top trailing corner of the safe area above the paywall, light or dark to stand out from what the paywall shows behind it. VoiceOver and TalkBack read it as "Close", before the rest of the screen. Pressing it does what the paywall's own close does: a close attempt the design shows first, such as a last offer, still shows; otherwise the paywall closes, `presentFlow` ends as `dismissed`, and `$paywall_dismissed` is recorded with `reason: close`. While a purchase or restore is in progress it does nothing. Before, the person stayed on such a screen on iPhone and iPad until they bought; on Android the back button closed the paywall from its first screen, and still does.

  Which screens get the button is decided when the paywall is built, so it applies to cached paywalls too. A paywall shipped with your app gets it once the files you bundle come from a build made since Voidhash started recording such screens; files bundled before carry no list, so bundle them again. A paywall last built before then gets none until it is built again. A paywall marked in Studio as one that can't be closed (a hard paywall: the designer's Interaction tab, Flow, **Can't be closed**, or `voidhash paywall edit --hard-paywall`) gets no button. The setting takes effect with the paywall's next build. App Review may reject an app whose paywall can't be left.

  A custom presenter is told when to show such a control: Swift `FlowPresenting` gains `showFallbackClose(_:locationSlug:)`, and Kotlin `FlowRendererSession` gains `showFallbackClose(shows)`. Both do nothing by default, so a presenter of your own draws no close control unless you add one.

  On iOS, VoiceOver now announces a paywall's own messages, such as a failed purchase or a restore that found nothing, each time they appear. Before, a message was announced only when its text changed.

- `presentFlow` no longer shows a paywall whose products the store has no price for. Before a paywall appears, the SDK looks up the products it sells; when the lookup fails, or the store returns no price for one of them, `presentFlow` fails with the new code `FLOW_PRODUCTS_UNAVAILABLE` and nothing is shown (Swift: `FlowError.productsUnavailable`; Kotlin: `FlowFailure.PRODUCTS_UNAVAILABLE`). Before, the paywall appeared with empty prices and its purchase failed. Show your fallback screen for it, and connect the store and give each product the paywall sells its store product; in development mode, a product the simulated store doesn't sell counts as missing. A flow that sells nothing, such as an onboarding flow, is shown as before.

  This also applies to paywalls shipped with your app (`voidhash location bundle`) and to paywalls cached on the device: a paywall that sells products is shown only when the store returns its prices, so on a first launch without a connection it is no longer shown and `presentFlow` fails with `FLOW_PRODUCTS_UNAVAILABLE`; present your fallback screen for it. A shipped paywall still helps when Voidhash can't be reached or is slow but the store answers, and a shipped flow that sells nothing is still shown offline.

  A restore from a paywall that finds nothing now keeps the paywall open and tells the person no purchases were found to restore: the store had nothing to restore, or Voidhash accepted what was restored and the person still has no active access a few seconds later. Before, the paywall closed and `presentFlow` returned `restored`. A restored purchase whose access arrives a moment later still ends the paywall as `restored`, and a restore that can't be completed is reported as a failed restore. A paywall's logic sees a restore that found nothing as a failed restore with the reason `nothing-to-restore`; `restorePurchases()` is unchanged.

  On Android, a subscription purchase from a paywall while the person's Google Play account has an active, renewing subscription to another product of the app is now refused before Google Play's sheet opens; the paywall tells the person they already have an active subscription and stays open. Before, Google Play added a second subscription and billed both. To switch plans, call `purchase` with `replacing` from your own screen. A subscription the person cancelled, which no longer renews, doesn't block a purchase. A paywall's logic sees it as a failed purchase with the reason `subscription-already-active`; `purchase()` is unchanged.

### Patch Changes

- Supports NitroUI 0.3.0 as well as 0.2.1: the `nitro-ui-core` and `nitro-ui-navigation` peer dependencies now accept 0.2.1 through 0.3.x, so an app `create-nitro-ui` creates today installs the SDK without a peer dependency conflict. The SDK's R8 rules cover the Android release build's code and resource shrinking that NitroUI 0.3.0 turns on, so there is nothing to add.

## 0.4.0

### Minor Changes

- The native paywall renderer comes with the package on iOS and Android, so `presentFlow()` works without a setup step.
- `@voidhash/nitro-ui/navigation` records a `$screen` event for every screen of an app that navigates with `nitro-ui-navigation`: pass the handlers from `useScreenTracking()` to its `NavigationContainer`. Screens reached with the native back button, back gesture, sheet dismissal or tab bar are recorded too, with `$screen_source` set to `nitro-ui-navigation`. Apps that don't use `nitro-ui-navigation` don't need it installed.
- New package: the Voidhash SDK for NitroUI apps on iOS and Android. It has the same client, provider, hooks and types as `@voidhash/react-native`, and targets NitroUI 0.2.1. NitroUI support is in alpha.

### Patch Changes

- On Android, the system bar icons over a paywall are now checked only when what is under the bars changes (a new screen, a transition ending, scrolling, an image loading), never on every frame of an animation, and from Android 8 they are read from what the screen shows, blurs included. A paywall's window now starts with the icons the app showed, and its first screen is read before the window first draws, so a paywall that needs the same icons as the app no longer makes them flicker as it opens.
- On iOS, the VoiceOver escape gesture on a paywall's first screen now asks the paywall to close, as the back button does on Android, so a VoiceOver user can always leave a paywall. On a later screen it still goes back. While a purchase or restore is in progress it does nothing.
- On iOS, the status bar over a paywall now follows what the paywall shows behind it, as on Android: light content over a dark background and dark content over a light one, from the first moment the paywall appears, for each screen, after scrolling, and over the loading state. Before, iOS 18 and earlier chose by light or dark mode, so a dark paywall shown in light mode had dark, unreadable status bar content. The status bar is checked only when the screen under it changes, never on every frame of an animation. Apps that turned off view controller-based status bar appearance keep setting the status bar themselves.
- When Voidhash answers that a location shows no paywall, the iOS and Android SDKs now ask again after 1 minute instead of 5. A paywall published at a location, or a build an app can draw deployed to it, reaches an app that had nothing there within a minute of its next presentation or return to the foreground. A location's paywall is still kept for 5 minutes.
