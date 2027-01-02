# Voidhash NitroUI SDK

The Voidhash SDK for [NitroUI](https://nitro-ui.com) apps: in-app purchases, paywalls,
entitlements, feature flags and product analytics on iOS and Android.

It has the same API as the Voidhash React Native SDK: the same client, provider, hooks and types,
so the [React Native documentation](https://voidhash.com/docs/sdks/react-native) applies to it
apart from installation. Full documentation: <https://voidhash.com/docs>.

## NitroUI support is in alpha

NitroUI itself is in alpha, and so is this package. This release supports **NitroUI 0.2.1 to
0.8.x** and their Nitro (`nitro-core` `1.0.0-alpha.nightly.137.gd4793c40b8b8`). A NitroUI app
builds every native module against the Nitro it uses, so the app and this package must resolve the
same `nitro-core` version; NitroUI refuses to prepare the app otherwise. Update this package when you
update NitroUI.

## Install

```sh
bun add @voidhash/nitro-ui effect@4
bun run nitro-ui prepare
```

The package peers on Effect 4 (4.0.7 or later), React, `nitro-ui-core` and the `nitro-core`
version above, which a NitroUI app already has. It ships native code: `nitro-ui prepare` (which a
new NitroUI app also runs after every install) finds it, generates its bindings and links it into
the iOS and Android projects. Rebuild the app afterwards.

A JavaScript bundle that reaches a binary built before the package was added still loads and
runs; `init()` then fails with `FAILED_TO_INITIALIZE_VOIDHASH_CLIENT` until the app is rebuilt.

## Paywall renderer

The native renderer that presents paywalls comes with the package: `presentFlow()` works without
a setup step. It draws paywalls with the platform's own views, from the Voidhash iOS SDK's
`VoidhashUI` library and the Android SDK's `com.voidhash:voidhash-ui` artifact, which the native
build installs with the rest of the SDK. It adds about 3 MB to an app's download on iOS and about
2.5 MB per CPU architecture on Android, and runs on every architecture NitroUI builds for,
simulators and emulators included.

In Studio, choose **Preview on Device**. In a debug build with the project's test key, hold two
fingers down for two seconds and enter the code in Studio. To open the panel from an internal
testing menu, use `await voidhash.presentPreview()`. You can [try different builds](https://voidhash.com/docs/help/paywalls/build-and-deploy#try-a-build-on-a-device)
without deploying them. Purchases, restores, permissions and app actions are simulated.

## Create the client

Create the client once, at module scope, with your app's publishable key. There is no schema
argument: the schema lives on the server and is fetched when the provider mounts.

```ts
import { createVoidhashClient } from "@voidhash/nitro-ui";

export const voidhash = createVoidhashClient("vh_pk_...", {
  debug: __DEV__,
});
```

Release builds use the production `vh_pk_...` key; debug builds in development mode
(`dev: true`) use the test `vh_pk_test_...` key. See
[API keys](https://voidhash.com/docs/concepts/api-keys). The options are those of the React
Native SDK.

## Wrap the app in the provider

Mount the provider at the app root. It initializes identity, the schema, the person's state and
the store, and the hooks read from it.

```tsx
export function App() {
  return (
    <voidhash.Provider>
      <Home />
    </voidhash.Provider>
  );
}
```

```tsx
function Home() {
  const { status, initError, retryInit } = voidhash.useVoidhash();
  const { hasAccess, isLoading } = voidhash.useHasPerk("pro");
  // ...
}
```

## Track screens

In an app that navigates with `nitro-ui-navigation`, pass the
handlers from `useScreenTracking` to its `NavigationContainer`, in a component rendered inside the
provider. Each screen the user lands on, also through the native back button, back gesture or tab
bar, is recorded as a `$screen` event, as the React Native SDK's React Navigation tracking does.

```tsx
import { NavigationContainer } from "nitro-ui-navigation";
import { useScreenTracking } from "@voidhash/nitro-ui/navigation";

function AppNavigation() {
  const screenTracking = useScreenTracking();
  return (
    <NavigationContainer
      ref={screenTracking.ref}
      onReady={screenTracking.onReady}
      onStateChange={screenTracking.onStateChange}
    >
      <RootNavigator />
    </NavigationContainer>
  );
}
```

`@voidhash/nitro-ui/navigation` uses the `@react-navigation/core` that `nitro-ui-navigation`
installs; the main entry point never loads it. Record other screens with `voidhash.client.screen()`.
See [Track screens](https://voidhash.com/docs/sdks/nitro-ui#track-screens).

## Share the person with widgets

Set `appGroup: "group.com.example.app"`, and add that group to the App Groups capability of the app
and of the extension in Xcode. A widget or extension that uses the Voidhash Swift SDK with the same
`appGroup` is then the same person as the app, with the same perks. See
<https://voidhash.com/docs/guides/app-extensions>.

## Measure installs and events

### Consent

Set `analyticsConsent: "pending"` and `adAttributionConsent: "pending"` while you ask.
Record every answer of your consent dialog with one call. It changes only the choices it names.

```ts
// Accept all
await voidhash.client.setConsent({
  analytics: "granted",
  adAttribution: "granted",
  adDataSharing: "granted",
  adPersonalization: "granted",
});

// Reject all
await voidhash.client.setConsent({
  analytics: "denied",
  adAttribution: "denied",
  adDataSharing: "denied",
  adPersonalization: "denied",
});

voidhash.client.getConsent(); // every choice: "granted", "denied" or "pending"
```

A fifth choice, `refundData`, lets the App Store be told about a purchase when the person asks it for
a refund. It does not need analytics consent. See
<https://voidhash.com/docs/guides/refund-requests>.

Without a choice of its own, attribution follows analytics consent. Withdrawing attribution removes
unsent data and revokes an already reported install. See
[Ask for consent](https://voidhash.com/docs/sdks/react-native/analytics#ask-for-consent).

### IAB TCF v2 consent

Set `tcfConsent: true` to follow your consent management platform (CMP) in
`UserDefaults.standard` on iOS and the app's default `SharedPreferences` on Android.
This option is off by default. Voidhash is not a registered TCF vendor, so your CMP
must cover Voidhash.

When GDPR applies and the CMP has an answer, attribution and ad data sharing require consent
to purposes 1 and 7. Personalization requires consent to purposes 1, 3 and 4. Legitimate
interest never counts. Your app still sets analytics consent. The SDK remembers each CMP
grant across restarts and sends it once for the current person when analytics consent is
granted. Withdrawals go through immediately, even without analytics consent.

If GDPR does not apply or the CMP has no answer, your settings stay in effect. Start with
`adAttributionConsent` pending if you need to wait for an answer. A later manual choice
stands until the corresponding CMP decision changes, even after a restart. A new anonymous
visitor gets the CMP's sharing and personalization choices again.

### Read the install source

After initialization, read the current answer or listen for changes. A server update can
add names to the campaign and ad IDs.

```ts
const { client } = voidhash;
const result = await client.getAttribution({ timeoutMs: 3000 });
if (result.isOk() && result.value.status === "attributed") {
  console.log(result.value.campaignName);
}
const stop = client.onAttribution((answer) => console.log(answer.status));
// Call stop() when you leave the screen.
```

A timeout returns `pending`. Without attribution consent the answer is `unavailable`
with reason `consent`. An `organic` answer means the SDK found no paid source.

### Open links

Android observes incoming activity intents by default. Set `automaticDeepLinks: false`
when your own handler calls `await client.handleDeepLink(url)`.

On iOS, pass each link to the client once it is ready, including the one that launched the app.
NitroUI 0.7 and later give JavaScript the links of a window:

```tsx
import { Platform } from "nitro-ui-core";
import { useWindowScene } from "nitro-ui-renderer";

// Directly inside <voidhash.Provider>, for the life of the app.
function IncomingLinks() {
  const scene = useWindowScene();
  const { status } = voidhash.useVoidhash();
  const [waiting, setWaiting] = useState(() => scene.initialURLs);

  useEffect(() => {
    const subscription = scene.addOnOpenURLListener((url) => setWaiting((urls) => [...urls, url]));
    return () => subscription.remove();
  }, [scene]);

  useEffect(() => {
    if (status !== "ready" || waiting.length === 0) return;
    // On Android, the SDK has read them already.
    if (Platform.OS === "ios") waiting.forEach((url) => voidhash.client.handleDeepLink(url));
    setWaiting((urls) => urls.slice(waiting.length));
  }, [status, waiting]);

  return null;
}
```

Before NitroUI 0.7, collect the links in your app's scene delegate and send them to JavaScript
through a native module of your own.

`client.onDeepLink(link => openRoute(link.path, link.data))` returns an unsubscribe
function. The first listener also receives earlier routes, including a link tapped
before installation. Use a route your app recognizes. Opening a route needs no
analytics consent. Recording the open requires analytics consent, and reading campaign
values or claiming a deferred link requires attribution consent.

`link.reengagement` is set when the link brought back someone who already had the app. It holds the
`campaign` and `creditedUntil` in milliseconds. What the person buys until then is credited to the
link, apart from their install. It needs attribution consent.

### Share content

`client.createLink()` makes a short link of the current person to a place in your app. It opens your
app when installed. Anyone else goes to the store, and their first launch gets the same path and data
through `onDeepLink()`.

```ts
const link = await client.createLink({
  path: "/recipes/42",
  data: { recipeId: "42" },
  campaign: "recipe_share",
  preview: { title: "Fluffy pancakes", imageUrl: "https://example.com/pancakes.jpg" },
});
if (link.isOk()) await share(link.value.url);
else if (link.error.reason === "offline") showOfflineMessage();
```

The same content always gives the same person the same link, also after they sign in. Creating a link
needs the network. Everything in `data` can be read by whoever has the link.

### Reward referrals

A [referral program](https://voidhash.com/docs/guides/referrals) rewards people for inviting friends.
`useReferral()` reads what the current person shares, the same every time, and their own rewards:

```tsx
const { data: referral } = useReferral("friends");
if (referral) await share(`${referral.url} (code ${referral.code})`);
```

Ask new people for a friend's code before the paywall: only what they do after joining earns the
rewards. Links often do not survive an install from the App Store, so share the code too.

```ts
const answer = await client.applyReferralCode("K7M-2RT-9XF");
if (answer.isErr()) showTryAgain(answer.error.reason === "offline");
else if (answer.value !== "applied") showWhy(answer.value);
```

A code that does not count is an answer: `unknown`, `ownCode`, `alreadyReferred` or `notNew`.
`client.getReferral()` reads the same without a component, and fails with the reason
`programNotFound` while the program is off.

### Redeem a web purchase

Someone who paid through your own Stripe checkout on the web gets the purchase in your app without an
account. Your server makes a one-time link; the SDK redeems it when it opens your app,
also on the first launch after Google Play when install attribution is on and consented to:

```ts
client.onRedemption((result) => {
  if (result.status === "redeemed") showWelcome(result.answers);
  else if (result.status === "belongsToAnotherPerson") showSignIn();
  else showLinkProblem(result.status);
});

// An address from a scanned code. Links that open the app need no call.
const result = await client.redeem(scannedUrl);
```

See [Redeem web purchases](https://voidhash.com/docs/guides/redeem-web-purchases) for the setup.

### Report errors

```ts
client.captureError(new Error("Sync failed"), { properties: { source: "sync" } });
```

Voidhash groups errors into issues. The client's `errors` option turns on what the SDK reports by
itself: `captureUnhandled: "rejections"` for promise rejections, and `crashReports` for the stacks iOS
and Android record of a crash, which needs a new native build. NitroUI has no hook for uncaught
errors; `VoidhashErrorBoundary` reports those thrown while rendering. See
[Track errors and crashes](https://voidhash.com/docs/guides/error-tracking).

### Report ad earnings and set event properties

With analytics consent, report each impression in millionths of the currency unit.
Invalid revenue is ignored and reported to `onDiagnostic` as `ANALYTICS_EVENT_INVALID`.

```ts
await client.setEventProperties({ plan: "free" });
await client.trackAdRevenue({
  adNetwork: "example",
  revenueMicros: 12500,
  currency: "USD",
  precision: "estimated",
});
await client.unsetEventProperty("plan");
```

Defaults persist across launches. A value on the event wins and names starting with
`$` are ignored. Use `clearEventProperties()` or `reset()` to remove all defaults.

### Push notifications

`client.push` holds the notification permission, the taps, what shows while the app is open, the
app's own switch and the badge:

```ts
await client.push.requestPermission({ openSettingsIfDenied: true });
const stop = client.push.onOpened(({ url, launchedApp }) => console.log(url, launchedApp));
client.push.setForegroundHandler((message) => (message.url ? "hide" : "show"));
await client.push.setEnabled(false); // The app's own switch, kept until you turn it on.
await client.push.setBadgeCount(0); // iOS
```

Taps and the foreground handler need the native part: call `VoidhashPush.installDelegate()` from
`import Voidhash` at the end of your app delegate's `application(_:didFinishLaunchingWithOptions:)`,
and declare the receiver in `AndroidManifest.xml`:

```xml
<uses-permission android:name="android.permission.POST_NOTIFICATIONS" />

<receiver
    android:name="com.voidhash.sdk.push.VoidhashPushReceiver"
    android:exported="true"
    android:permission="com.google.android.c2dm.permission.SEND">
    <intent-filter android:priority="999">
        <action android:name="com.google.android.c2dm.intent.RECEIVE" />
    </intent-filter>
</receiver>
```

Images, buttons and reporting deliveries on iOS also need a
[Notification Service Extension](https://voidhash.com/docs/guides/register-push-devices#show-images-and-buttons)
in your Xcode project. `actionId` of a tap is the id of the button pressed.

Each tap reaches the app once, the one that started it however late you listen, and is recorded for
you. Notifications Voidhash did not send stay with your other notification libraries.

### Edit events, earlier events and timers

```ts
const { client } = createVoidhashClient("vh_pk_...", {
  // Events your app records from JavaScript: custom events, `$screen` and `trackPushOpened()`.
  beforeSend: (event) => (event.event === "debug_menu_opened" ? null : event),
  // Events the native SDK records itself, such as app lifecycle, by name.
  nativeEvents: { block: ["$app_backgrounded"] },
});

client.capture("workout_finished", { minutes: 45 }, { timestamp: finishedAt });

const timer = client.startTimer("onboarding_finished");
timer.capture({ steps: 4 }); // adds `$duration` in milliseconds; or timer.cancel()

await client.setEventProperties({ first_plan_seen: "yearly" }, { once: true });
```

- `beforeSend` returns the event, with its `properties` changed or not, or `null` to drop it. One
  that throws drops the event and reports `BEFORE_SEND_FAILED`.
- `nativeEvents` takes `allow`, `block`, `allowProperties` and `blockProperties`. It needs a native
  build of your app with this version of the SDK, as does `once`.
- Neither sees or stops purchases, entitlements, `identify()`, person attributes, groups or consent.
- A `timestamp` in the future becomes now, and Voidhash stores an event at most 24 hours before it
  arrives.
- A timer doesn't survive a reload or a restart.

### Register a push token

After the person opts in to notifications, call `await client.registerPushToken(token, "expo")`
or use `"fcm"` or `"apns"` (a hex token on iOS). Register again when the token changes.
The SDK keeps it with the current user across identity changes. Call
`await client.unregisterPushToken()` when the person opts out. These calls are independent
of analytics and attribution consent.

### Let people choose push topics

Topics are what your app's push notifications can be about, such as offers or reminders. The
`useTopics()` hook reads them for a notification settings screen and changes a choice:

```tsx
const { data: topics, setTopic } = voidhash.useTopics();

return topics?.map((topic) => (
  <Switch
    key={topic.id}
    accessibilityLabel={topic.name}
    value={topic.isSubscribed}
    onValueChange={(subscribed) => setTopic(topic.id, subscribed)}
  />
));
```

The choice belongs to the current user and is stored on the device first: one made offline shows at
once and is sent when Voidhash can be reached, also after a restart. Outside React, use
`client.getTopics()` and `client.setTopic(topicId, subscribed)`.

### Show an inbox

An inbox keeps messages inside your app, so people find them later, also when they turned push
notifications off. Send one with `saveToInbox`. The SDK gives you the messages and you draw the list:

```tsx
const { data: messages, unreadCount, markRead, remove } = voidhash.useInbox();

return messages?.map((message) => (
  <Pressable key={message.id} onPress={() => markRead(message.id)}>
    <Text style={{ fontWeight: message.isRead ? "400" : "600" }}>{message.title}</Text>
    <Text>{message.body}</Text>
  </Pressable>
));
```

`markRead("all")` marks every message read. Outside React, use `client.inbox`: `getMessages()`,
`onMessages(listener)`, `onUnreadCount(listener)`, `markRead(messageId)` and `delete(messageId)`.

Messages are kept on the device for the current user and removed when they sign out. A change made
offline shows at once and is sent when Voidhash can be reached, also after a restart. An app that
doesn't use the inbox makes no request for it.

Without [signed identity](https://voidhash.com/docs/guides/signed-identity), anyone who knows a user's
ID can read their messages, so don't send secrets. See
[Add an inbox to your app](https://voidhash.com/docs/guides/inbox).

### Ask for tracking permission

On iOS, set `NSUserTrackingUsageDescription` in Info.plist. Read the status without
prompting. Ask when the person understands why you need permission.

```ts
const status = await client.getTrackingAuthorizationStatus();
if (status.isOk() && status.value === "not_determined") {
  const request = await client.requestTrackingAuthorization();
  if (request.isErr()) console.warn(request.error.code);
}
```

A missing description returns a `VoidhashError` with code
`TRACKING_USAGE_DESCRIPTION_MISSING`.

Advertising ID collection is off by default. Set `collectAdvertisingId: true` on the
client only if you need it. It requires attribution consent plus ATT authorization on
iOS or the Google advertising ID permission on Android. Use
`setConsent({ adPersonalization: "granted" })` only with agreement and analytics consent. You can
always revoke it with `"denied"`.

With attribution consent and project conversion rules enabled, iOS updates conversion
values automatically. To request a manual update, use
`await client.updateConversionValue(10, "low")`. The third argument takes `lockWindow`, and
`target: "reengagement"` for the value of an ad that brought the person back (iOS 18 and later).
Set `conversionValues: false` to disable both. Android returns `not_applicable` for conversions and tracking requests.

## Typed slugs

`npx voidhash-cli types generate` writes `voidhash.gen.d.ts`, which types your products,
locations, perks, flags and the analytics events your app has sent. Its declarations augment `VoidhashRegister` in the package the app
imports, so it must name `@voidhash/nitro-ui`:

```ts
declare module "@voidhash/nitro-ui" {
  interface VoidhashRegister {
    // written by the CLI
  }
}
```

## License

MIT
