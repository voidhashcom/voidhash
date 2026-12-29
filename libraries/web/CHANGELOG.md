# @voidhash/web

## 0.4.0

### Minor Changes

- Add `adAttributionConsentSource: "app"` (`data-ad-attribution-consent-source` on the script tag) for sites whose consent tool asks about ads. Every page then waits for the tool's answer before it sends a click or ad ID, whatever an earlier visit or another tab allowed. The default, `"sdk"`, keeps using the saved answer.

### Patch Changes

- Fix `VoidhashProvider` recording a page view when it unmounts just as its client finishes starting, for example on the way to a page you keep out of analytics.

## 0.3.0

### Minor Changes

- `setConsent` takes a fifth choice, `refundData`: whether Apple may be told about a purchase when the person asks for a refund. It belongs to the person, never needs analytics consent, and is read back with the other choices. React Native and NitroUI apps need a new native build.
- A/B tests on feature flags count a person when your app reads the flag, not when the SDK fetches it. `getFeatureFlag(key)`, and `useFeatureFlag(key)` in React, read one flag and count the person in the test that sets it, once, from the time of the read. Pass `recordsExposure: false` to read a flag without counting anyone, and call `recordExposure(key)` where it takes effect. Reads of one flag that existed before (`isFeatureEnabled` on Android and web, `getVariantValue` on React Native and web, `getFeatureVariant` on web) count too.

  Reading several flags at once, with `getFeatureFlags()` or `useFeatureFlags()`, counts nobody. If your app reads a tested flag only that way, read it by its key or call `recordExposure(key)`. Tests created before this change keep counting everyone who fetches the flags.

- In a flow, a layer that the end user drags now works together with the scroll views inside and around it. A sheet with a list follows the finger once the list is at its start or end, and a sheet that is partly open moves before its list scrolls. On Android the sheet can also take over in the middle of a scroll. On iOS and the web the list must be at that end when the finger lands. A touch that moved a layer never presses a button it started on, so it can't start a purchase. A layer that takes a touch as it lands moves with its first points, and a scroll view inside it still scrolls first. Flings, mouse wheels and trackpads only scroll. A layer that follows every touch, such as a chart, now also hears the ones that land on a button, a link, a text field or a switch inside it: a tap still belongs to the control, and once the finger moves the layer has the touch and nothing is pressed. A drag that ends because the app leaves the foreground is cancelled, wherever the finger was. When a flow is closed in the middle of a drag, its last saved answers are the ones from before the drag was cut short.

  A flow is now drawn with the device's text size and reduced motion setting from its first frame. On the web, a scroll view whose content fits no longer stops the one around it from scrolling.

- More control over events:

  - `capture()` takes a `Date` as well as a string for `timestamp`. A time in the future or one that can't be read becomes now and is reported as `EVENT_TIMESTAMP_ADJUSTED`, and an event more than 30 minutes old no longer extends the current session.
  - `startTimer(name)` measures how long something takes and records it as `$duration`, in milliseconds.
  - `setEventProperties(values, { once: true })` keeps the value of a property that already has one.
  - With the events `voidhash types generate` now writes, `capture()` completes event names and checks their properties. A call whose types never matched may no longer compile; set `"events": "off"` in `voidhash.json` to leave events out.

- `setFlagContext({ plan: "team", seats: 12 })` evaluates feature flags with attributes Voidhash has not stored, such as the plan someone just picked, for the targeting rules and A/B test audiences that name them. An attribute given there answers before the person's stored one. The context is kept in memory only, until sign-out, a switch to another user or the app's next start; it is never saved to the person, recorded with events or used for access and flows.

  A flag's default can name a variant and its payload: `{ variantKey: "short", payload: "one-page" }` in `featureFlags.defaults` for web, React Native and NitroUI, and `variantDefaults` for Swift and Kotlin.

  `overrideFeatureFlag(key, value)` makes a flag read as on, off or a variant you choose while you develop. It works in debug builds of iOS and Android apps and with a test publishable key, and counts nobody in an A/B test; a released app with a production key ignores it and reports the `FLAG_OVERRIDE_IGNORED` diagnostic.

  On React Native and NitroUI, both methods need a new build of the app.

- A flow's result now holds only the answers the person gave. `output` leaves out a question nobody answered; before, it held the question's starting value, such as `0`, `false` or an empty text, which looked like an answer. A person answers a question by changing it, or by going on from its screen: to the next one, to the end, or to a purchase or restore. Skipping, closing and going back don't count, and neither do empty text, an empty list or a rating nobody gave. This holds for every way a flow ends. Check for a missing value when you read `output`, and build and deploy the flow again to turn this on. A purchase or restore that ends a flow with a result of its own now hands over the answers too.
- Flows are shown only when Voidhash signed them for your project, your app and the person using it. The SDK now has the public keys it checks this with, so deployed flows are shown in every project without any setup. Debug builds, and web pages opened on `localhost`, also accept flows from a development server.
- A flow no longer shows a layer before it is drawn or in its place: the cover of a scratch card is there from the start, and a carousel opens on the plan it selects. On Android and iOS a flow also opens with its prices, or says that they are loading, instead of leaving their places empty for a moment. On iOS it also opens in the right language, with your app's inputs and the person's saved answers, instead of getting them just after it appears. A quick swipe ends on the card it was made towards, also in a browser on Android. On Android, a flow opened while the notification shade or a system dialog covers the app is there when that goes, instead of failing after 15 seconds.
- A flow marked in Studio as one that can't be closed now stays on screen. Back still goes to the screen before. On the first screen, Android's Back sends the app to the background with the flow still there on return, and the VoiceOver escape gesture and Escape on the web do nothing. The browser's Back keeps the flow open once, and the next Back without a touch in the flow leaves the page. The flow's own steps, your app, a withdrawn build or a failure still end it. Build and deploy the flow again to turn this on.
- Add an inbox to your app: messages people find later, also when they turned push notifications off. `inbox` gives you the messages and the unread count, now and with every change, and `markRead` and `delete` change them, also offline. React Native, NitroUI and React on the web get the `useInbox()` hook. You draw the list. Messages are kept on the device for the current user and removed on sign-out, and an app that doesn't use the inbox makes no request for it. React Native and NitroUI apps need a new native build. See https://voidhash.com/docs/guides/inbox.
- Report errors with `captureError`, which Voidhash groups into issues you can resolve. When you turn it on, the web, React Native and NitroUI SDKs also report unhandled errors and promise rejections (`errors.captureUnhandled`) and errors while rendering (`VoidhashErrorBoundary`), and the mobile SDKs add the stack iOS and Android recorded to `$app_crashed` (`crashReports`). They install no crash handler, so they run beside other crash reporters. React Native and NitroUI apps need a new native build for crash reports.
- Record every consent choice with one `setConsent` call: analytics, ad attribution, ad data sharing and ad personalization, each granted, denied or pending. It changes only the choices you name, applies them in the right order, and names any it couldn't record. Read every choice in effect with `getConsent()` on the web and in React Native, or `consent` in Swift and Kotlin. The separate consent calls keep working. React Native and NitroUI apps need a new native build.
- Reported errors carry the debug ids `voidhash symbols upload --debug-ids` writes into scripts, so their stacks can be shown as your source. An app that runs the bundle it was built with, rather than an over-the-air update, is matched by its version.
- Let people choose which push notifications they get: `getTopics()` reads your app's topics with the person's subscriptions, and `setTopic(topicId, subscribed)` changes one. A choice made offline is stored on the device and sent later. React Native, NitroUI and React on the web also get the `useTopics()` hook.
- Add `createLink()`. It makes a short link the person using your app can share, with a path, data and a preview for messengers. The link opens the same content in your app, also after someone new installs it. The same content returns the same link.
- Prove who is signed in with signed identity. Pass `identityToken`, a callback that returns a short-lived token your backend signed for the person, and Voidhash can refuse requests that only know their ID. The SDK asks for a token when it needs one, keeps it in memory and replaces it before it expires. A purchase, sign-in or event that needs a token waits on the device and is sent once there is one, and `onIdentityTokenFailure` says why there is none. Turn it on per app in Studio under Settings → Identity Verification; apps that don't are unaffected. See https://voidhash.com/docs/guides/signed-identity.
- A flow's screen that is taller than the device now scrolls, on a small phone, one held sideways or with large text. What stands below the part that fills the screen, such as a buy button, keeps its place. So does a sheet that is as tall as its content, which now ends below the status bar. A screen that fits doesn't move.
- Change what a person's attributes hold without reading them first. `updatePerson()` adds to numbers (`increment`), adds to and removes from lists of text (`addToList`, `removeFromList`), sets attributes, also only once (`set`, `setOnce`), and removes them (`unset`). A call applies whole or not at all. In apps and on the web it is kept on the device until Voidhash has it, and counts once however often it is sent. In the server SDKs, pass an operation id to send a change again safely. `voidhash person edit` takes the same operations, and feature flags can target people whose list or text contains a value.
- Breaking change: the checkout request a flow hands to your merchant's `beginCheckout` names the flow it was started from as `flowId` and `flowReleaseId`, in place of `paywallId` and `paywallReleaseId`. The values are the same; update the server code that reads them.

  | Before                             | After                           |
  | ---------------------------------- | ------------------------------- |
  | `CheckoutRequest.paywallId`        | `CheckoutRequest.flowId`        |
  | `CheckoutRequest.paywallReleaseId` | `CheckoutRequest.flowReleaseId` |

- A buy button in a flow may say anything its author wrote, such as "Start Free Trial", and the price beside it may stand inside the author's own sentence, such as "7 days free, then $59.99 / year".

  Quotes state their price in parts. `summary` is now `price` and `trial` is now `trialPeriod`. A plan that renews also gives `period`, `pricePerMonth` and `pricePerWeek`, and one with a paid introduction gives `introPrice` and `introPeriod`. A quote may also give `amount`, `amountPerMonth` and `currency` as numbers. Write every text in the language the flow shows.

- Links, events and attributes in a flow now work on the web. A link opens in a new tab when the end user presses it, while the flow is in front: an HTTPS address written in the flow needs no setup, and one the flow works out while it runs opens only on one of the presenter's `linkOrigins`. A flow's event is recorded as an analytics event with its properties, as `capture()` records it, and a flow's attribute is set on the person, as `setPersonAttributes()` sets it.
- Add a lazy location presenter with verified package caching, merchant checkout callbacks, recovery and restore. Location delivery stays unavailable without a trusted assignment. Preview checkout without charging. An open flow stays open when the person signs in or out: its prices, purchases and restores are then for the person who is signed in, and `onPurchase` names who a purchase is for in `distinctId`. `present` resolves with the flow's `outcome`, its `output`, the `productId` of a purchase that ended it and whether it `wasShown`.
- Show a compiled flow with the optional `@voidhash/web/flows` entry. It uses browser controls and Canvas 2D without WebGPU. Checkout and restore are unavailable in this preview.
- The flow presenter now measures flow text with the page's fonts at each weight, exposes adjustable controls to assistive technology and hides controls and images that take up no space from it, and shows a flow in every tab, also where the browser blocks storage or has none left. A flow that records an attempt, such as a wheel that draws a prize, still needs working storage and one tab at a time: otherwise `present` resolves `"unavailable"` and shows nothing, and presenting again once the other tab closes works. Without storage a flow keeps nothing for offline use and starts no checkout. An app call or campaign that a flow sends is refused while the flow keeps running.
- Flows on the web now run only the current package format from a signed delivery that is bound to this browser installation and the signed-in subject. Older formats, unsigned or mismatched replies, replies for an earlier sign-in and flows that offer a purchase are refused rather than shown in a reduced form. `presentFlow` declines packages supplied by the application. Every sign-in, sign-out and change of the presenter's `generation` option starts a new subject generation, and a reply requested before such a change is never shown.

### Patch Changes

- A blur of a layer or of what is behind it can now fade in from none and back out; it used to jump. On iOS, every background blur is drawn and stays after a memory warning: with several on a screen, or one that filled it, some were left out. It is also drawn at the radius the design gives; every one used to look like a radius of 30, with a strong white tint. Safari before version 18 now draws background blurs too.
- A flow whose rule for closing has a condition now closes on the first Back, Escape or Close while that condition is false. Before, the first press did nothing. When the condition is true the rule still runs once, and the next press closes the flow.
- The built-in message after a failed purchase or restore no longer covers a flow's Close button: it shows right under it. It appears only in flows that don't show a message of their own.
- Flows keep showing in cases where they used to disappear. A wrong clock on the device no longer hides a flow, online or offline. A flow that was loaded or preloaded shows offline for up to seven days after Voidhash last answered for it, also when it was never shown before. Damaged records on the device are replaced by the next answer from Voidhash. An answer that can't be read or verified, such as a sign-in page of a public Wi-Fi network, no longer takes away the flow the device has. When a newly deployed build can't be downloaded, the build shown before it is shown until the new one is there. Deploying a flow again keeps what it already awarded, such as the result of a wheel. A withdrawn build still never shows again.
- The SDK's close button is no longer drawn over a flow that is opening once its first screen is there and has a way out of its own. Until there is something to see, and on a screen without a way out, the button stays.
- Support signed flow delivery. With trusted signing keys installed, the flow presenter verifies the package and assignment before display and rejects expired, withdrawn or replayed assignments.
- Make the SDK about 0.7 KB smaller to download, with no change in what it does.
- Keep arrow key selection within the focused group of options and prevent arrows from activating checkout or navigation.
- Keep the answers someone gave a flow for 90 days, on their device: presenting it again starts with them, until the flow finishes or a purchase ends it. Improve keyboard navigation, adjustable controls and text weight in custom drawings.
- Show the SDK's own close button in a flow only on a screen with no way out, instead of over a flow's own Close button. It is always there while a flow loads.
- Start nothing new when a flow is closed: a wait that is over at that moment no longer sends an event or opens another screen.
- Animate screen changes, respect reduced motion, and improve keyboard and screen reader support for interactive flows.
- Screen readers now announce a flow's message, such as a failed purchase, when it appears: its text arrives in a live region that is already on the page.
- Flows on the web open and react faster. A flow with many nested layers could freeze the page for seconds in Firefox and Safari, also right after a purchase was started.
- A flow whose drawings the browser can't show, for example when it is out of memory for canvases, now ends as `unavailable` before it appears. It used to be reported as shown and then dismissed. In Firefox, a full storage no longer leaves an uncaught `QuotaExceededError` on the page when a flow that records an attempt can't open.
- Reject flow presenters whose publishable key or API origin differs from the client. Keep preview-only options out of the published SDK and check for the browser renderer before packaging. The compressed size budgets for project validation increase by 30 bytes for the core bundle and 29 bytes for the script tag.

  Keep gestures working when users press a nested button or drag across an image. Apply the layout direction once when users adjust a slider with arrow keys.

## 0.2.0

### Minor Changes

- Ask for ad attribution on its own, apart from analytics. Set `adAttributionConsent` to `pending` (or `data-ad-attribution-consent` on the script tag) and pass the answer to `setAdAttributionConsent()`. Click ids, ad ids, `utm_term`, `utm_content` and Meta's cookies are used only with that consent. The plain campaign tags stay with analytics consent. Sites that don't use the option keep following analytics consent.

  Also new: `getAttribution()` returns the visitor's first and latest campaign, `appLinkUrl()` carries the campaign through a Voidhash short link into your app, `setAdPersonalization()` records agreement to personalized ads, and `setEventProperties()`, `unsetEventProperty()` and `clearEventProperties()` manage properties sent with every later event.

- Enable `tcfConsent` to follow your IAB TCF v2 consent management platform for ad attribution, ad data sharing and ad personalization. It is off by default. Your app still sets analytics consent. Voidhash is not a registered TCF vendor, so your consent management platform must cover Voidhash.

## 0.1.1

### Patch Changes

- The README now calls a Voidhash project an app, as the dashboard and the documentation do, and points to API keys under **Settings → API keys**. Option names such as `projectId`, environment variables and the API are unchanged: a project in the API is the app you see in the dashboard.

## 0.1.0

### Minor Changes

- First release on npm.
