# @voidhash/nitro-ui

## 0.8.1

### Patch Changes

- Supports NitroUI 0.4 to 0.8 as well as 0.2.1 and 0.3: the `nitro-ui-core` and `nitro-ui-navigation` peer dependencies now accept 0.2.1 through 0.8.x, so an app `create-nitro-ui` creates today installs the SDK without a peer dependency conflict. Your app's code and the SDK's setup stay the same.

  With NitroUI 0.7 or later, an iOS app can pass incoming links to `handleDeepLink()` from JavaScript, without a native module. The README shows how.

## 0.8.0

### Minor Changes

- Show images and buttons in push notifications, and report which ones arrived. On iOS, link the new `VoidhashNotificationService` product to a Notification Service Extension, or let the Expo config plugin add one with `notificationExtension`. On Android, the receiver you already declare does it. A tap tells your app which button was pressed. The notification's text never waits for its image, and nothing is reported without analytics consent. React Native and NitroUI apps need a new native build.
- Read a person's credits. `person.balances` holds what they have left of each credit currency, and `useBalance("gems")` (React Native and NitroUI), `person.balance(of: "gems")` (Swift) and `person.balance("gems")` (Kotlin) read one. A purchase that adds credits refreshes them. See [Sell and spend credits](https://voidhash.com/docs/guides/credits).
- `setConsent` takes a fifth choice, `refundData`: whether Apple may be told about a purchase when the person asks for a refund. It belongs to the person, never needs analytics consent, and is read back with the other choices. React Native and NitroUI apps need a new native build.
- A/B tests on feature flags count a person when your app reads the flag, not when the SDK fetches it. `getFeatureFlag(key)`, and `useFeatureFlag(key)` in React, read one flag and count the person in the test that sets it, once, from the time of the read. Pass `recordsExposure: false` to read a flag without counting anyone, and call `recordExposure(key)` where it takes effect. Reads of one flag that existed before (`isFeatureEnabled` on Android and web, `getVariantValue` on React Native and web, `getFeatureVariant` on web) count too.

  Reading several flags at once, with `getFeatureFlags()` or `useFeatureFlags()`, counts nobody. If your app reads a tested flag only that way, read it by its key or call `recordExposure(key)`. Tests created before this change keep counting everyone who fetches the flags.

- In a flow, a layer that the end user drags now works together with the scroll views inside and around it. A sheet with a list follows the finger once the list is at its start or end, and a sheet that is partly open moves before its list scrolls. On Android the sheet can also take over in the middle of a scroll. On iOS and the web the list must be at that end when the finger lands. A touch that moved a layer never presses a button it started on, so it can't start a purchase. A layer that takes a touch as it lands moves with its first points, and a scroll view inside it still scrolls first. Flings, mouse wheels and trackpads only scroll. A layer that follows every touch, such as a chart, now also hears the ones that land on a button, a link, a text field or a switch inside it: a tap still belongs to the control, and once the finger moves the layer has the touch and nothing is pressed. A drag that ends because the app leaves the foreground is cancelled, wherever the finger was. When a flow is closed in the middle of a drag, its last saved answers are the ones from before the drag was cut short.

  A flow is now drawn with the device's text size and reduced motion setting from its first frame. On the web, a scroll view whose content fits no longer stops the one around it from scrolling.

- More control over analytics events:

  - `beforeSend` changes an event's properties, or drops the event, before it is stored. In React Native and NitroUI it sees the events your app records from JavaScript; the new `nativeEvents` option filters the ones the native SDK records itself, by event and property name, and needs a new native build of your app.
  - `capture` takes a `timestamp` for an event that happened earlier.
  - `startTimer(name)` measures how long something takes and records it as `$duration`, in milliseconds.
  - `setEventProperties` takes `once`, which keeps the value of a property that already has one. In React Native and NitroUI it needs a new native build of your app.
  - Types: `voidhash types generate` now also writes the events your app has sent. In TypeScript, `capture` then checks their properties, so a call whose types never matched may no longer compile, such as one that passes a `Date` for a text property. Pass `date.toISOString()`, or set `"events": "off"` in `voidhash.json`.

- `setFlagContext({ plan: "team", seats: 12 })` evaluates feature flags with attributes Voidhash has not stored, such as the plan someone just picked, for the targeting rules and A/B test audiences that name them. An attribute given there answers before the person's stored one. The context is kept in memory only, until sign-out, a switch to another user or the app's next start; it is never saved to the person, recorded with events or used for access and flows.

  A flag's default can name a variant and its payload: `{ variantKey: "short", payload: "one-page" }` in `featureFlags.defaults` for web, React Native and NitroUI, and `variantDefaults` for Swift and Kotlin.

  `overrideFeatureFlag(key, value)` makes a flag read as on, off or a variant you choose while you develop. It works in debug builds of iOS and Android apps and with a test publishable key, and counts nobody in an A/B test; a released app with a production key ignores it and reports the `FLAG_OVERRIDE_IGNORED` diagnostic.

  On React Native and NitroUI, both methods need a new build of the app.

- Flows can write their own sentence around a store's price. Besides the terms, a flow now gets the price it settles at, how often it is paid, the price per month and per week, how long a free trial is, and what a paid introduction costs and how long it lasts. The words for how long something lasts follow the language the flow shows, such as "59,99 € / Jahr", and a price that is paid once a year says "/ year" on both platforms.
- A flow's result now holds only the answers the person gave. `output` leaves out a question nobody answered; before, it held the question's starting value, such as `0`, `false` or an empty text, which looked like an answer. A person answers a question by changing it, or by going on from its screen: to the next one, to the end, or to a purchase or restore. Skipping, closing and going back don't count, and neither do empty text, an empty list or a rating nobody gave. This holds for every way a flow ends. Check for a missing value when you read `output`, and build and deploy the flow again to turn this on. A purchase or restore that ends a flow with a result of its own now hands over the answers too.
- Flows are shown only when Voidhash signed them for your project, your app and the person using it. The SDK now has the public keys it checks this with, so deployed flows are shown in every project without any setup. Debug builds, and web pages opened on `localhost`, also accept flows from a development server.
- A flow no longer shows a layer before it is drawn or in its place: the cover of a scratch card is there from the start, and a carousel opens on the plan it selects. On Android and iOS a flow also opens with its prices, or says that they are loading, instead of leaving their places empty for a moment. On iOS it also opens in the right language, with your app's inputs and the person's saved answers, instead of getting them just after it appears. A quick swipe ends on the card it was made towards, also in a browser on Android. On Android, a flow opened while the notification shade or a system dialog covers the app is there when that goes, instead of failing after 15 seconds.
- A flow marked in Studio as one that can't be closed now stays on screen. Back still goes to the screen before. On the first screen, Android's Back sends the app to the background with the flow still there on return, and the VoiceOver escape gesture and Escape on the web do nothing. The browser's Back keeps the flow open once, and the next Back without a touch in the flow leaves the page. The flow's own steps, your app, a withdrawn build or a failure still end it. Build and deploy the flow again to turn this on.
- Add an inbox to your app: messages people find later, also when they turned push notifications off. `inbox` gives you the messages and the unread count, now and with every change, and `markRead` and `delete` change them, also offline. React Native, NitroUI and React on the web get the `useInbox()` hook. You draw the list. Messages are kept on the device for the current user and removed on sign-out, and an app that doesn't use the inbox makes no request for it. React Native and NitroUI apps need a new native build. See https://voidhash.com/docs/guides/inbox.
- Set Apple's conversion values for ads that bring people back, on iOS 18 and later. Your project's rules apply to them automatically, and `updateConversionValue` takes a `target` and a `tag`. Existing calls work as before. Values for the install no longer change the values of these ads.
- Report errors with `captureError`, which Voidhash groups into issues you can resolve. When you turn it on, the web, React Native and NitroUI SDKs also report unhandled errors and promise rejections (`errors.captureUnhandled`) and errors while rendering (`VoidhashErrorBoundary`), and the mobile SDKs add the stack iOS and Android recorded to `$app_crashed` (`crashReports`). They install no crash handler, so they run beside other crash reporters. React Native and NitroUI apps need a new native build for crash reports.
- Record every consent choice with one `setConsent` call: analytics, ad attribution, ad data sharing and ad personalization, each granted, denied or pending. It changes only the choices you name, applies them in the right order, and names any it couldn't record. Read every choice in effect with `getConsent()` on the web and in React Native, or `consent` in Swift and Kotlin. The separate consent calls keep working. React Native and NitroUI apps need a new native build.
- Redeem web purchases in the app. When someone pays through your own Stripe checkout, your server makes a one-time link, and the SDK moves the purchase to whoever opens your app with it, without an account. Listen to `redemptions` (`onRedemption` in React Native and NitroUI) for the outcome, and call `redeem(url)` for a link your app got another way, such as from a scanned code. React Native and NitroUI apps need a new native build.
- Reported errors carry the debug ids `voidhash symbols upload --debug-ids` writes into scripts, so their stacks can be shown as your source. An app that runs the bundle it was built with, rather than an over-the-air update, is matched by its version.
- Handle push notifications in the app with `push`: ask for permission, open the right screen from a tapped notification, decide what shows while the app is open, let people turn push off on their device, and set the badge. The Expo config plugin sets it up with `"push": true`. Opens are recorded for you.
- Let people choose which push notifications they get: `getTopics()` reads your app's topics with the person's subscriptions, and `setTopic(topicId, subscribed)` changes one. A choice made offline is stored on the device and sent later. React Native, NitroUI and React on the web also get the `useTopics()` hook.
- The React Native and NitroUI SDKs' public names say "flow" instead of "paywall". Rename these in your code; nothing else changes, and requests, analytics events and cached data stay the same.

  | Before                                               | After                                                                              |
  | ---------------------------------------------------- | ---------------------------------------------------------------------------------- |
  | `getPaywallForLocation(slug)`                        | `getFlowForLocation(slug)`                                                         |
  | `ResolvedPaywall`                                    | `ResolvedFlow`                                                                     |
  | `showing.paywall`, `showing.paywallId`               | `showing.flow`, `showing.flowId`                                                   |
  | `showing.paywallRelease`, `showing.paywallReleaseId` | `showing.flowRelease`, `showing.flowReleaseId`                                     |
  | Error code `PAYWALL_UNAVAILABLE`                     | `FLOW_UNAVAILABLE`, the code presenting a flow already uses when nothing is cached |
  | Error code `FAILED_TO_GET_PAYWALL_FOR_LOCATION`      | `FAILED_TO_GET_FLOW_FOR_LOCATION`                                                  |
  | iOS error code `PAYWALL_PRESENTER_NOT_AVAILABLE`     | `PRESENTER_NOT_AVAILABLE`                                                          |

  The React Native entry point no longer exports the deprecated `PaywallProduct` and `ConfigurationResponse` types, which the SDK did not use. `getFlowForLocation` now answers `FAILED_TO_GET_FLOW_FOR_LOCATION` for an answer without a showing.

- Add `createLink()`. It makes a short link the person using your app can share, with a path, data and a preview for messengers. The link opens the same content in your app, also after someone new installs it. The same content returns the same link.
- Share the person with iOS widgets and extensions. Set `appGroup` in your app and in an extension that uses the Swift SDK, and both are the same person with the same perks. Existing installs keep their person. The Expo config plugin adds the capability with `appGroup`.

  `flushBeforeExit()` sends everything queued before the system stops a widget or a background task, and returns how much is left.

- Prove who is signed in with signed identity. Pass `identityToken`, a callback that returns a short-lived token your backend signed for the person, and Voidhash can refuse requests that only know their ID. The SDK asks for a token when it needs one, keeps it in memory and replaces it before it expires. A purchase, sign-in or event that needs a token waits on the device and is sent once there is one, and `onIdentityTokenFailure` says why there is none. Turn it on per app in Studio under Settings → Identity Verification; apps that don't are unaffected. See https://voidhash.com/docs/guides/signed-identity.
- A flow's screen that is taller than the device now scrolls, on a small phone, one held sideways or with large text. What stands below the part that fills the screen, such as a buy button, keeps its place. So does a sheet that is as tall as its content, which now ends below the status bar. A screen that fits doesn't move.
- Reward people for inviting friends. `getReferral("friends")` returns the person's invite link, their code to read out, how many friends joined and their rewards. `applyReferralCode()` takes the code a new friend types. `useReferral("friends")` reads the invitation in React Native and NitroUI. A reward is days of a perk or credits, given by Voidhash. See [Reward referrals](https://voidhash.com/docs/guides/referrals).
- Change what a person's attributes hold without reading them first. `updatePerson()` adds to numbers (`increment`), adds to and removes from lists of text (`addToList`, `removeFromList`), sets attributes, also only once (`set`, `setOnce`), and removes them (`unset`). A call applies whole or not at all. In apps and on the web it is kept on the device until Voidhash has it, and counts once however often it is sent. In the server SDKs, pass an operation id to send a change again safely. `voidhash person edit` takes the same operations, and feature flags can target people whose list or text contains a value.
- Know when a link brings someone back. A link received by `onDeepLink`, `deepLinks` or `deepLinks()` has `reengagement`, with the campaign and until when the person's trials and purchases are credited to it. Install credit stays as it is. See [Bring people back](https://voidhash.com/docs/guides/attribution-links#bring-people-back).

### Patch Changes

- On Android, when a flow asks for the notification permission, the answer reaches Voidhash at once. It used to arrive the next time the app was opened.
- Flows can open while prices load. Checkout checks the displayed offer again and tells people when a purchase is waiting for approval, didn't go through, or a restore could not be verified. A price that can't be read again keeps its last value. A purchase or restore that fails, waits or finds nothing now always says so: where the flow shows no message of its own, a short one appears for four seconds and is read aloud.
- A flow whose rule for closing has a condition now closes on the first Back, Escape or Close while that condition is false. Before, the first press did nothing. When the condition is true the rule still runs once, and the next press closes the flow.
- Device previews check that a build was signed for this device, and renew that permission while the preview is open.
- A flow presented again starts with the answers the person gave it before, also in flows built with the current flow format. Answers are deleted 90 days after the last change; before, they stayed on the device without a limit. Someone who signs in while a flow is open keeps their answers in it, and answers saved for one person are no longer stored for the next. A purchase, a restore and a dismissal now report the flow's current outputs in `output`. On Android, a flow keeps running when the activity under it is recreated, so typed text, timers and calls to your app go on.
- A native package refusal takes precedence over a conflicting completion result, and an app action that arrives after its flow ended isn’t run. A flow that is open while someone signs in or out keeps its app actions, and `presentFlow()` returns its result.
- A flow now says that a purchase failed when it never reached the store, for example because the store can't be reached or refused to open its purchase sheet. Before, it said that the purchase wasn't confirmed yet.
- Flows can show the platform's own switch. A Toggle marked as the system switch is a `UISwitch` on iOS and Material 3's switch on Android, with the platform's label, disabled state, accessibility, layout direction and motion settings. It is drawn light or dark to suit the background it stands on, and follows the device over a picture or gradient. A flip goes to the flow, and the switch shows the flow's value: a change the flow does not take is undone. On Android the switch shows when the app includes Material Components 1.7 or later (`com.google.android.material:material`); the SDK does not add that library. Elsewhere, and in earlier SDK versions, the flow shows the Toggle as designed.
- Flows keep showing in cases where they used to disappear. A wrong clock on the device no longer hides a flow, online or offline. A flow that was loaded or preloaded shows offline for up to seven days after Voidhash last answered for it, also when it was never shown before. Damaged records on the device are replaced by the next answer from Voidhash. An answer that can't be read or verified, such as a sign-in page of a public Wi-Fi network, no longer takes away the flow the device has. When a newly deployed build can't be downloaded, the build shown before it is shown until the new one is there. Deploying a flow again keeps what it already awarded, such as the result of a wheel. A withdrawn build still never shows again.
- On iOS, creating a client in unit tests that run without a host app no longer ends the test process. Notifications are unavailable there.
- On iOS, a flow's background now reaches behind the keyboard. Before, black showed around its rounded corners and through it.
- On iOS, a flow screen whose background is a picture or has several fills no longer shows black behind the keyboard. The picture's colour along its bottom edge goes on there.
- On iOS, a warning now says why no flow can be shown when the Keychain refuses the SDK, such as in a simulator build that isn't signed.
- Keep what was typed or chosen just before the app closes a flow, both in the result and for the next time the flow opens.
- In a flow's sheet, a list inside content that scrolls now scrolls both ways under the finger. A drag down moves the list first, then the content around it, and the sheet only once all of it is at its top. On iOS the list must be at its top when the finger lands for the content around it to move.
- The SDK's close button is no longer drawn over a flow that is opening once its first screen is there and has a way out of its own. Until there is something to see, and on a screen without a way out, the button stays.
- Paywalls report a purchase as soon as the store returns it, even while its receipt is syncing. A pending or cancelled purchase doesn't block a later one. Whoever signs in while a paywall is open can buy and restore in it. A late paywall response can no longer invalidate a newer signed assignment or prevent it from opening offline.
- A paywall no longer fails to open on the first launch because the SDK doesn't know your products yet. `presentFlow` failed with `FLOW_PRODUCTS_UNAVAILABLE` on Android while your product list was still loading, and on Android and iOS when it couldn't be loaded. The paywall now opens as it does with a slow store: prices show as loading, or as unavailable without a connection, nothing can be bought, and the prices appear once they are known. On iOS, an open paywall without prices now asks for your products again by itself until they arrive, as on Android. `FLOW_PRODUCTS_UNAVAILABLE` still means the store has none of the products the paywall sells.
- On iOS, a device preview that cannot open now rejects with its flow code (`FLOW_DISABLED`, `FLOW_RENDERER_MISSING` or `FLOW_UNAVAILABLE`) instead of `FLOW_PRESENTATION_FAILED`, and `getPaywallForLocation` answers `PAYWALL_UNAVAILABLE` for an assignment that cannot be verified on the device, as on Android.
- Support signed flow delivery. With trusted signing keys installed, the flow presenter verifies the package and assignment before display and rejects expired, withdrawn or replayed assignments.
- The native flow renderer adds about 0.8 MB less per architecture to an app. The default font is stored compressed and unpacked once, when a flow first shows text in it. The renderer also no longer carries a second copy of the flow runtime, which release builds could not run. In a debug build with `runtimeMode` set to modules, a flow whose release names no runtime module now fails to load with a message that says none is bundled; the default mode is unchanged.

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
