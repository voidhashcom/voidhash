# Voidhash Web SDK

Browser SDK for feature flags, identity, and product analytics.

Full documentation: <https://voidhash.com/docs/sdks/web>. This file covers the offline and outage
behavior most often asked about while integrating.

## Install

```sh
npm install @voidhash/web effect@^4.0.3
```

`effect` is a peer dependency: the SDK needs 4.0.3 or a later 4.x release. If your app already uses
`effect` 4, keep the version you have.

The package is ES modules only. A site without a bundler loads the script-tag build, which
includes `effect`, from `https://cdn.voidhash.com/web/latest/voidhash.global.js` instead; see
<https://voidhash.com/docs/sdks/web/script-tag>.

## Show a compiled flow

Present a flow at a location so the SDK can verify its signed delivery. For app-supplied
bytes, `presentFlow(bytes, options)` from `@voidhash/web/flows` returns the outcome `"unavailable"`.
Importing the analytics client loads no renderer code or WebAssembly.

Serve the bundled Wasm asset as `application/wasm`. If your bundler does not copy
it, serve `dist/customer-web/surface_bg.wasm` from the installed package and pass
its URL as `wasmUrl`. The page must allow WebAssembly and blob images. WebGPU is
optional.

## Present a flow at a location

The presenter shows only flows that Voidhash signed for your project, the page and the
person, and declines every other response. Web flows can show screens, open links and record events
and attributes. Without a merchant or a valid price, purchase controls are unavailable and
the rest of the flow works. To sell, pass a `merchant` with `quote`, `beginCheckout`,
`lookupAttempt` and `restoreAccess` to `createFlowPresenter`. See
[Connect checkout](https://voidhash.com/docs/sdks/web/flows#cancellation-and-checkout).

Use the same publishable key and API origin as your initialized client. If the
client uses a custom origin, pass that origin as `baseUrl` here too. A mismatch
throws before any requests are sent. Keep `generation` stable across reloads. It
isn’t a secret. Signing in, signing out or changing `generation` forces a new request
the next time you present, so the next flow is the one chosen for the new person.

A flow that is open stays open, with its answers, when the person signs in or out.
From then on its prices, purchases and restores are for the person who is signed in.
A checkout that is already under way stays with the person who started it, and
`onPurchase` names them in `distinctId`. A flow that is still loading closes. To
close an open flow on sign-out, abort the `signal` you passed to `present`.

The SDK draws a close button of its own while a flow loads, and then only on a screen with no way out.
Escape and the browser's Back go back one screen in the flow and close it from its first. A flow
marked in Studio as one that can't be closed shows no close button and stays open on Escape. The
browser's Back keeps it open once, and the next Back without a touch in the flow leaves the page
(Chrome on Android may need a third); a browser that closes dialogs without asking and doesn't
support `closedby` ends the flow instead.

The flow waits for your `beginCheckout`, `lookupAttempt` and `restoreAccess`, without a time
limit, so each of them must answer in the end, also when it fails.

```ts
import { createFlowPresenter } from "@voidhash/web/flows";

const flows = createFlowPresenter(voidhash, {
  publishableKey,
  generation: session.generation,
  linkOrigins: ["https://example.com"],
});

const { outcome, output, productId, wasShown } = await flows.present("onboarding");
```

`outcome` is `"purchased"` or `"restored"` when that ended the flow, `"dismissed"` when it was
closed, and otherwise the result the flow finished with. `output` holds the flow’s outputs by name,
also after a purchase or a close. An answer nobody gave is left out. Check `wasShown` before
showing a fallback for `"unavailable"`. An unassigned location returns `"notAssigned"`.

The SDK saves a flow’s answers in the browser for each person and flow, for 90 days after the last
change. Presenting the flow again starts on the first screen with those answers and the inputs you
pass now. Finishing the flow clears its answers, and so does a purchase or restore that ends it.
Someone who signs in while a flow is open keeps their answers. After a sign-out, or when another
person signs in, the flow starts without them. When a flow is open in two tabs, only one of them
saves. When storage is blocked or full, nothing is saved and the flow still works.

A press opens a link in a new tab, only while the flow is in front. HTTPS addresses written in the
flow need no setup. An address a flow works out while it runs opens only on an HTTPS origin you
list in `linkOrigins`. Web flows can’t open `mailto:` or `tel:` links.

The SDK sends tracked events to `capture()` and updates person attributes through
`setPersonAttributes()`. It ignores names starting with `$`.

Call `flows.preload("onboarding")` to stage a package without showing it. A staged
flow can show offline to the same person and session for up to seven days after
Voidhash last assigned it, whatever the device’s clock says. If a newly deployed
build can’t be downloaded, the build shown before it stays available while its own
assignment is valid.
The presenter uses Web Locks, IndexedDB and local storage on the initiating
origin. A flow shows in every tab, also when that storage is blocked or full,
but then it can't show offline later. A flow that records an attempt, such as
a wheel that draws a prize, needs working storage and shows in one tab at a
time; otherwise the outcome is `"unavailable"`.

## Create the client

Create one client for the app, in a module of its own, and import it wherever you record events or
read flags:

```ts
// voidhash.ts
import { createVoidhashClient } from "@voidhash/web";

export const voidhash = createVoidhashClient({
  publishableKey: "vh_pk_…",
  onDiagnostic: (diagnostic) => console.debug("[voidhash]", diagnostic),
});
```

Start it once in the browser, with `voidhash.initialize()` or by rendering `VoidhashProvider` (see
[React](#react)). Creating the client touches nothing in the browser, so the module can also be
imported in code rendered on a server.

You don't need to wait for the client to start before using it. In a browser, `capture()`,
`page()`, `identify()`, `signOut()`, `reset()`, `setPersonAttributes()`, `updatePerson()`, `setAdDataSharing()`,
`setAdPersonalization()`, `setConsent()`, `setEventProperties()`, `unsetEventProperty()`, `clearEventProperties()`,
`group()`, `setGroups()` and `resetGroups()` called before `initialize()` wait for it, then run in
the order they were called; the `analytics` and `adAttribution` choices of `setConsent()` apply at
once. Events keep the time they were captured at. Up to 1000 calls wait;
past that they are refused with `VoidhashNotInitializedError` until the client starts. If
`initialize()` fails, the calls waiting for it fail with its error, and `destroy()` before it makes
them fail with `VoidhashDestroyedError`. On a server, where the client cannot start, these calls
fail at once with `VoidhashNotInitializedError` instead of waiting. Reads such as
`getFeatureFlags()` and `flushAnalytics()` still need a started client.

Use the test `vh_pk_test_…` key on staging websites and the production `vh_pk_…` key in
production; see [API keys](https://voidhash.com/docs/concepts/api-keys). The key decides
the environment every event is recorded in: a test key records test events, which stay out of
production analytics. See
[Analytics events](https://voidhash.com/docs/concepts/apps-and-environments).

An environment without a Voidhash app can leave the key out: `publishableKey` may be `undefined`, `null`
or blank, as an unset environment variable is. The client is then inert. It sends nothing, stores
nothing and listens to nothing; `initialize()` resolves, also on a server; every other method
resolves with an empty value instead of failing; flags read as their `featureFlags.defaults`;
`getDistinctId()` is `undefined`, and analytics consent reads `denied`. `VoidhashProvider` reports it
ready, so the app needs no code around the SDK. A secret `vh_sk_` key is still refused.

## Events

```ts
voidhash.capture("checkout_started", { plan: "pro-monthly" });
```

`capture(name, properties?)` records an event and returns at once. It never throws and never
waits for the network: the event is queued, then sent, retried and kept offline in the background.
A blank name is ignored and reported as the `ANALYTICS_EVENT_INVALID` diagnostic. An event that
cannot be recorded, as on a server or after `destroy()`, is reported as an `error` event
(`voidhash.on("error", …)`). `await voidhash.flushAnalytics()` sends the events captured so far.

An event always comes after the `identify()`, `signOut()`, `reset()`, group and consent calls made
before it, whether or not you awaited them, so it is recorded for the person your app switched to:

```ts
voidhash.identify(user.id); // not awaited
voidhash.capture("signed_in"); // recorded for user.id
```

An event never delays an `identify()` made after it. `signOut()` and `reset()` hold the events
after them for at most 2 seconds, and only with `grantConsentOnIdentify`. Without analytics
consent, `group()` and `setGroups()` hold them until their request is answered, at most 10 seconds.

`track()` is the previous name of `capture()` and is deprecated. It returns a promise that rejects
for a blank name, on a server and after `destroy()`.

### Earlier events and timers

```ts
voidhash.capture("export_finished", { rows: 1200 }, { timestamp: finishedAt }); // Date or ISO 8601

const timer = voidhash.startTimer("checkout_completed");
timer.capture({ plan: "yearly" }); // adds `$duration` in milliseconds; or timer.cancel()
```

A `timestamp` in the future becomes now, and Voidhash stores an event at most 24 hours before it
arrives. An event more than 30 minutes old joins no session unless you give its `sessionId`. A timer
doesn't survive a reload.

`voidhash types generate` writes the events your app has sent into `voidhash.gen.d.ts`, so that
`capture()` completes their names and checks their properties. Other events are still accepted,
unless you choose strict events.

### Errors

```ts
try {
  await syncHabits();
} catch (error) {
  voidhash.captureError(error, { properties: { source: "sync" }, fingerprint: "habit-sync" });
}
```

`captureError()` sends a `$error` event with the error's type, message, stack and up to three causes,
which Voidhash groups into issues. It never throws. Credentials, email addresses and similar text are
removed from the message in the browser. An error that repeats is sent five times and then once a
minute, and all errors together 30 times and then once a minute, with a count of those left out.

`errors: { captureUnhandled: true }` also reports errors and promise rejections nothing handled;
`"errors"` or `"rejections"` reports one kind, and `ignore` leaves some out. Listeners of the page and
of other tools keep running. In React, `VoidhashErrorBoundary` reports what a component throws while
rendering and shows its `fallback`. See [Track errors and crashes](https://voidhash.com/docs/guides/error-tracking).

### Default event properties

```ts
await voidhash.setEventProperties({ locale: "en", plan: "free" });
voidhash.capture("checkout_started", { plan: "pro" }); // locale "en", plan "pro"
await voidhash.unsetEventProperty("plan");
await voidhash.clearEventProperties();
```

With analytics consent, `setEventProperties()` adds to the defaults for later analytics events.
An event's own properties win. Names starting with `$` are reserved and ignored. With
`{ once: true }` a property that already has a value keeps it. Defaults survive reloads. Resetting the client, signing a user out or withdrawing analytics consent clears them.

## Page views, sessions and campaign attribution

- A `$pageview` is recorded on load and after every History API navigation that changes the path.
  Turn it off with `analytics: { capturePageViews: false }` and call `page()` yourself.
- `page()` sends the same `$pageview`. If your app calls `page()` on every route change, set
  `capturePageViews: false` so navigations are not counted twice.
- A `$pageleave` is recorded once per page view: on a client-side navigation, before the next
  `$pageview`, and as the page closes. It carries `url_path`, `url_origin`, `duration_ms` (visible
  time only), `max_scroll_percent`, and `lcp_ms`, `inp_ms`, and `cls` where the browser measures
  them. A hide the visitor returns from does not end it. Turn it off with
  `analytics: { capturePageLeaves: false }`; it defaults to `capturePageViews`.
- An `$outbound_click` is recorded when a link to another origin is clicked, with `target_origin`,
  never its path or query. Turn it off with `analytics: { captureOutboundClicks: false }`.
- Self-hosted apps store `$pageview`, `$pageleave`, `$outbound_click`, and `$sign_out` only after
  they are turned on in the app's event settings.
- Analytics events carry a session id. A session ends after 30 minutes without events.
- A visit whose URL carries `utm_*`, an ad platform's click id (`fbclid`, `gclid`, `gbraid`, `wbraid`,
  `gad_source`, `gad_campaignid`, `dclid`, `ttclid`, `msclkid`, `twclid`, `li_fat_id`, `ScCid`,
  `rdt_cid`, `epik`), `campaign_id`, `adset_id` or `ad_id` is a campaign touch. It is written to the
  person as `$initial_*` (first touch, `$set_once`) and `$latest_*` (every new touch, `$set`) traits,
  and sent with that page view as `$`-prefixed properties. Each value follows the visitor's
  [consent choices](#ad-attribution-consent).
- A touch has an `ad_network` from a click id, a paid `utm_medium`, an ad id, or a `utm_source` naming
  an ad platform without a medium; otherwise it is organic.
- `getAttribution()` returns `{ first, current }` synchronously. Each is a permitted browser touch
  or `null`. Read `current?.adNetwork`, `current?.campaignId`, `current?.touchedAt` or
  `current?.data.utm_source`. The link token stays out of the result.
- `playStoreUrl("com.example.app")` puts the latest permitted campaign parameters, click time
  (`touch_at`) and any Voidhash link token (`vh_click`) in the Google Play `referrer`. Without a
  permitted touch it returns the plain store link.
- `appLinkUrl("https://go.example.com/l/spring")` adds the same values directly to your Voidhash
  short link. Build links when the visitor follows them so they reflect the latest consent.
  Both helpers leave out the visitor's identity. Neither uses device matching.
- `crossSubdomainIdentity: true` shares the anonymous id across your subdomains with a first-party
  cookie on your registrable domain, read and written only while consent is granted. Turn it on only
  when every subdomain is trusted: each can read and set the cookie, and the id gives access to that
  person's subscriptions and perks. A device with a recorded campaign keeps its id and leaves another
  id in the cookie alone, as does one whose id the app read with `getDistinctId()`, which may be on a
  payment, and a device writes its own id only if it never used the cookie. Identifying
  a visitor rewrites the cookie with a fresh id and a digest of the id they had, and a device holding
  that id then gives it up, campaign included.

See <https://voidhash.com/docs/sdks/web/page-views-and-attribution>.

### Share content

`createLink()` makes a short link of the current visitor to a place in your mobile app. It opens the
app when installed. Anyone else goes to the store, and their first launch gets the same path and data.

```ts
import { VoidhashLinkError } from "@voidhash/web";

try {
  const link = await voidhash.createLink({
    path: "/recipes/42",
    data: { recipeId: "42" },
    campaign: "recipe_share",
    preview: { title: "Fluffy pancakes", imageUrl: "https://example.com/pancakes.jpg" },
  });
  await navigator.clipboard.writeText(link.url);
} catch (error) {
  if (error instanceof VoidhashLinkError && error.reason === "offline") showOfflineMessage();
  else throw error;
}
```

The same content always gives the same person the same link, also after they sign in. Creating a link
needs the network but no analytics consent. Everything in `data` can be read by whoever has the link.

## Identity and sessions

- `identify(userId, traits?)` switches to your user id at once and links the anonymous visitor in
  the background. The link is stored in `localStorage` and retried until Voidhash confirms it, so
  `identify()` never waits for or fails on the network. Call the same id in your iOS, Android or
  React Native app and both become one person.
- From one user to another, nothing is merged: the new user is linked from a fresh anonymous alias,
  as in the native SDKs, and gets the email, name, and traits. While offline, a user's queued link
  takes the newest values; the outbox keeps at most 20 links.
- Call `identify()` wherever your app learns who the user is, as often as it does. The same id with
  the same traits as the last call sends nothing and refreshes no flags, on this page and on later
  ones: the device keeps a digest of the last profile, never the profile. Changed traits are sent.
- Other open tabs follow an identify, sign-out, or reset through the `storage` event.
- `signOut()` records `$sign_out` for the user, then starts a new anonymous identity and session.
  It does nothing when nobody is signed in: the visitor keeps their anonymous id and groups.
  Events keep the id they were recorded with.
- `reset()` differs from `signOut()` only when nobody is signed in: it then starts a fresh visitor,
  with a new anonymous id, no groups and a new session, and records no event. For a signed-in user
  it is `signOut()`, `$sign_out` included. Use it for a shared device or a guest who starts over.
- `identify`, `reset`, `signOut`, `group`, `setGroups`, `resetGroups` and both consent setters take
  effect in the order you call them, whether or not you await each one. Events captured after them
  come after them too.
- `getDistinctId()` and `getSessionId()` return the current ids, or `undefined`. An anonymous
  visitor's id has the form `vh_anon_<uuid>`, made only of letters, digits, `_` and `-`, so it fits
  in any payment provider's fields.

## Groups

`group(groupType, groupKey, properties?)` puts the user in a group, such as their company:
`await voidhash.group("company", "acme", { name: "Acme", plan: "pro" })`. Every later event
carries it in `$groups`, where a group the event names itself wins for its type. The user belongs
to one group per type; the groups are stored with the distinct id, other tabs follow a change, and
`resetGroups()`, `reset()` and `signOut()` clear them. `group()` sends a `$groupidentify` with the
properties when you pass some or when the user's group of that type changed. `getGroups()` returns
the current groups by type.

`setGroups(groups)` replaces all of them in one call, for an app that knows the user's groups as a
whole:

```ts
await voidhash.setGroups({
  company: { id: "acme", name: "Acme", plan: "pro" }, // the id, with the group's properties
  team: 42, // an id alone
});
```

A type you leave out, or set to `null` or `undefined`, is dropped without an event, and `{}` is
`resetGroups()`. Call it as often as you like: a `$groupidentify` is sent only for a group whose id
changed or whose properties differ from the ones last sent, so the same call again sends nothing.
A group cannot have a property called `id`.

Groups are what your app says about the user, so `group()` and `setGroups()` send them whatever the
analytics consent. Without consent the `$groupidentify` is sent at once, in a request of its own that
says consent is missing, with the group's type, key and properties and nothing about the page, the
session or the device. It is not stored or retried then: one that did not reach Voidhash is sent by
the next `setGroups()` call.

## Feature flags

```ts
if (voidhash.isFeatureEnabled("new-checkout")) {
  // …
}

const paywall = voidhash.getVariantValue("paywall-layout"); // "annual-first", or null
```

- `isFeatureEnabled(key)` reads a flag's last evaluation, or its `featureFlags.defaults` entry
  until it has one.
- `getVariantValue(key)` returns the value of the variant a flag assigned, as you set it in
  Voidhash, when the flag is enabled and the value is text. It is `null` when the flag is off,
  unknown or not evaluated yet, when the value is not text, before `initialize()`, and
  after `destroy()`. It never throws.
- `getFeatureFlag(key)` returns the whole evaluation: `enabled`, `variantKey` and `payload`, the
  variant's value as JSON. `getFeatureVariant(key)` is the same.
- An entry of `featureFlags.defaults` can name a variant, `{ variantKey: "short", payload: "a" }`:
  until a flag is evaluated, these reads answer it.
- `getFeatureFlags(keys?)` evaluates flags and resolves with them; see
  [Offline and outage behavior](#offline-and-outage-behavior) for how long it waits.
- `setFlagContext({ plan: "team" })` evaluates flags with attributes Voidhash has not stored, for
  the rules and A/B test audiences that name them, and resolves once flags were evaluated. They
  answer before the visitor's stored attributes, are kept in memory only, and are never saved,
  recorded with events or used for perks and flows. Each call replaces the context, `{}` removes
  it, and so does a sign-out or a switch to another user.
- `overrideFeatureFlag(key, value)` makes a flag read as `true`, `false` or `{ variantKey, payload }`
  on this page, with a test publishable key only; `null` removes it. It counts nobody in a test.

When an A/B test sets a flag, any of the three single reads counts the visitor in the test, once
per visitor, from the time of the read. `getFeatureFlags()`, `useFeatureFlags()` and the
`feature-flags-updated` event count nobody, so flags can be loaded ahead of time. Read the flag where
it changes something, or read it silently and count the visitor there:

```ts
const layout = voidhash.getVariantValue("checkout-test", { recordsExposure: false });
voidhash.recordExposure("checkout-test"); // where the visitor sees the checkout
```

A read made offline is sent later with its own time, and nobody is counted without analytics
consent. An older version of this SDK counts everyone it fetches flags for.

### Typed flag keys and values

`npx voidhash-cli types generate`, run next to the `package.json` that lists `@voidhash/web` and a
`voidhash.config.ts` naming your app, writes `voidhash.gen.d.ts`, which teaches the SDK your
app's flags. Include it in your TypeScript project. `isFeatureEnabled`, `getFeatureFlag`,
`getVariantValue`, `getFeatureFlags`, `refreshFeatureFlags` and the React hooks' `useFeatureFlag`, `useFeatureFlags`,
`isEnabled`, `getVariant` and `getVariantValue` then take only the app's flag keys (archived
ones left out), and `getVariantValue` returns the text values of the flag's variants:

```ts
const layout = voidhash.getVariantValue("onboarding-first-day");
// "control" | "first_day" | "first_day_paywall" | null
```

The exported `FeatureFlagKey` and `FeatureFlagValue<K>` types name them. A flag or variant added
after you generated the file is not in those types until you generate it again (with `--watch`, it
regenerates while you work), and a value outside them can still arrive from Voidhash, so keep a
fallback branch rather than treating the union as exhaustive. Without the file, keys and values
are plain strings.

## Push topics

The web SDK doesn't receive push notifications, but people can choose here what your app sends to
their phone. Topics are what a notification can be about, such as offers or reminders:

```ts
const topics = await voidhash.getTopics(); // id, name, description and isSubscribed
await voidhash.setTopic(topics[0].id, false);
```

A choice made offline is stored in the browser and sent when Voidhash can be reached. In React,
`useTopics()` returns the topics as `data` with a `setTopic` that changes them at once.

## Inbox

An inbox keeps messages inside your app, so people find them later, also when they turned push
notifications off. Send one with `saveToInbox`. The SDK gives you the messages and you draw the list:

```ts
const stop = voidhash.inbox.onMessages((messages) => render(messages)); // now and with every change
voidhash.inbox.onUnreadCount((count) => showBadge(count));

await voidhash.inbox.markRead(messageId); // or "all"
await voidhash.inbox.delete(messageId);
```

In React, `useInbox()` returns the messages as `data` with `unreadCount`, `markRead` and `remove`.

Messages are kept in the browser for the current user and removed when they sign out. A change made
offline shows at once and is sent when Voidhash can be reached, also after a reload. An app that
doesn't use the inbox makes no request for it.

Without [signed identity](https://voidhash.com/docs/guides/signed-identity), anyone who knows a user's
ID can read their messages, so don't send secrets. See
[Add an inbox to your app](https://voidhash.com/docs/guides/inbox).

## Web purchases

Your app and your payment provider run the checkout: your server chooses the price, creates the
checkout and sends the buyer to it. Voidhash learns what was sold afterwards, from Stripe's events
or your payment source's reports. Put the buyer's distinct id on the payment so it is credited to
them and the campaign that brought them:

```ts
const response = await fetch("/api/checkout", {
  method: "POST",
  headers: { "content-type": "application/json" },
  body: JSON.stringify({ distinctId: voidhash.getDistinctId(), plan: "pro-monthly" }),
});
window.location.assign((await response.json()).url);
```

- **Stripe:** set `metadata.voidhash_distinct_id` on the Checkout Session, and
  `subscription_data.metadata.voidhash_distinct_id` for a subscription, or set it on the Stripe
  Customer's metadata. See <https://voidhash.com/docs/sdks/web/stripe-revenue>.
- **Payment sources:** store the distinct id with your order and report it as the payment's
  `distinctId`. See <https://voidhash.com/docs/stores/payment-sources#sell-on-your-website>.

## First-party collection

`baseUrl` can point at a reverse proxy on your own domain, including one mounted under a path such
as `https://www.example.com/vh`. API and analytics requests keep the path. Event batches are sent
as JSON with `Content-Type: text/plain` and no custom headers, so a cross-origin batch needs no CORS
preflight; the proxy must forward the body and its content type unchanged. See
<https://voidhash.com/docs/sdks/web/first-party-proxy>.

## React

```tsx
import { VoidhashProvider, useAnalytics, useFeatureFlags } from "@voidhash/web/react";
import { voidhash } from "./voidhash";

export const App = ({ children }: { children: React.ReactNode }) => (
  <VoidhashProvider client={voidhash}>{children}</VoidhashProvider>
);

const Paywall = () => {
  const { capture } = useAnalytics();
  const { getVariantValue, isLoading } = useFeatureFlags(["paywall-layout"]);
  const layout = getVariantValue("paywall-layout");
  if (isLoading) return null;
  return <PaywallView layout={layout ?? "default"} onOpen={() => capture("paywall_opened")} />;
};
```

`VoidhashProvider` initializes the client when it mounts, which also runs the calls made before it,
such as a `capture()` from code outside React; `useVoidhash()` reports `status`
(`initializing`, `ready`, or `failed`), `initError`, and `retryInit()`. Given `config`, it creates the client and
destroys it on unmount; a remount in the same commit, as React Strict Mode does, keeps it. Given
`client`, the caller owns it and unmounting leaves it running. In the Next.js App Router, render the
provider from a `"use client"` module of your own when you pass function options; the
`@voidhash/web/react` entry point is marked `"use client"` itself. `initialize()` rejects on a
server with an error that says it needs a browser.

- `useAnalytics()` returns `capture`, `page`, `flushAnalytics`, and the consent helpers; `track` is
  deprecated, as on the client.
- `useFeatureFlag(key)` returns one flag as `flag`, `isEnabled` and `value`, with `isLoading`,
  `error` and `refetch`. It counts the visitor in the A/B test that sets the flag when the component
  mounts; pass `{ recordsExposure: false }` to leave that to `client.recordExposure(key)`.
- `useFeatureFlags(keys?)` returns `isEnabled`, `getVariant`, `getVariantValue`, `isLoading`,
  `error` and `refetch`. `getVariantValue(key)` is `null` while `isLoading`: `null` with `isLoading`
  means the flags are still loading, and `null` without it that the flag is off, unknown, or its
  variant's value is not text.

## Offline and outage behavior

If Voidhash is unreachable, slow, or returning errors, your app keeps working. No SDK call throws
or blocks startup because of the network, and every call your app waits for has a short bound.
What an outage can cost is delayed analytics, flags answered from the cache or from their
defaults, and, after an outage long enough to fill the queue, its oldest events. Only calls that
write to Voidhash directly and need its answer reject when it cannot be reached:
`setPersonAttributesSync()` and `createLink()`.

- `initialize()` resolves once local state is loaded. Refreshes happen in the background.
- Reads are cache-first. `getFeatureFlags()` returns the cached value immediately when it is fresh,
  and when it is stale it waits at most 500 ms for the in-flight refresh before returning the cached
  value with `isStale: true`. Flags never expire on their own, so an offline read is always answered
  from the last evaluation. Only with nothing cached does a read wait for the network, at most
  `featureFlags.maxWaitMs` (2 s); without an answer by then it resolves with no flags and
  `isExpired: true` rather than rejecting, and the evaluation carries on in the background: its
  answer is cached and announced with `feature-flags-updated`.
- `isFeatureEnabled()` reads a flag without an evaluated value as its `featureFlags.defaults` entry,
  or `false`. When an anonymous visitor signs in, the visitor's flags answer for the user until the
  user's own evaluation arrives; a sign-out or a switch to another user drops them.
- `capture()` never waits for the network, and `track()` never rejects because of it; a full batch
  is sent in the background. Events are queued in `localStorage` (1000 events, oldest evicted first)
  and retried with jittered exponential backoff, at most 37.5 s apart, for as long as it takes.
  Only the queue cap, withdrawn analytics consent, a refusal of the request itself, or the storage
  budget below drops an event. A refusal is a 4xx carrying Voidhash's own error (`_tag` from the
  API, `code` from event capture), apart from 401, 403, 408, 425 and 429, or a single event over
  the size limit. A 4xx without one, as a misconfigured proxy answers, is retried like an outage.
- The queue takes at most about a million characters of the site's `localStorage`. A tab may use
  what the other tabs running the SDK leave of it, and at least an equal share next to those that
  hold a backlog (counted through Web Locks, or the markers tabs leave while they run); a tab over
  that gives back the rest when another stores its queue. That leaves most of the browser's five
  million for your app's own data during a long outage (Safari charges text the engine holds in
  two-byte form double, so there it may take up to two). The newest events that fit are stored;
  the oldest past that stay in memory for the page, and leave with it if it closes or the client
  is destroyed before they are sent, which is reported as `ANALYTICS_EVENT_DROPPED`; a page the
  browser keeps in its back/forward cache and discards later cannot report it. A page takes
  over all that a closed one left and stores it as it stores its own. A queue of one batch or less,
  as while delivery works, is stored whole. While the queue is backed up
  new events are stored at most once a second, and when the page is hidden. A write that
  `localStorage` refuses is reported once as `CACHE_WRITE_FAILED`. What the queue stored before
  stays for the next page, the rest waits in memory, and a backed-up queue tries storing again with
  its first write after a minute, and once more as the page goes away; a small one tries again with
  the next event.
- `flushAnalytics()` and `destroy()` wait at most 2 s for delivery; what is not delivered by then
  stays queued, apart from events kept in memory past the storage budget, which `destroy()`
  reports as dropped.
- Every request is bounded by a 10 s timeout. 408, 425, 429 and every 5xx answer are retried,
  including the 520–530 a CDN answers for an unreachable origin; their `Retry-After` is honored,
  header first and body `retry_after_ms` second, up to 30 s.
- A circuit breaker per origin and traffic plane (api and ingest fail independently) opens after
  five consecutive failures (no answer, a timeout, or a 408, 425 or 5xx answer, or a 4xx without
  Voidhash's error, as a proxy in front of an unreachable Voidhash answers) and probes again after
  30 s plus up to a quarter of that at random, doubling up to 5 minutes. Requests that fail while
  the browser reports being offline do not count. An open circuit is stored, so pages loaded later
  do not spend five requests each to find Voidhash down: one opened by Voidhash's failing answers
  stays open for them until its cooldown ends, then they send one probe; one opened by requests
  that got no answer lets them send one probe at once, as the visitor's connection may be back.
  It half-opens as soon as the browser reports `online` or the page becomes visible.
  Authentication failures, rate limiting, and 4xx answers carrying Voidhash's error never open it.
  While it is open, `setPersonAttributesSync()` rejects at once.
- A flush, `flushAnalytics()` included, sends at most 10 batches, so after an outage a backlog
  drains over a few flush intervals rather than all clients sending all of it the moment Voidhash
  is back.
- On 401/403 the SDK pauses all outbound traffic — analytics and flags alike — keeps the queue on
  disk, and reports one `auth` diagnostic. The pause is lifted by `initialize()`, `identify()`,
  `signOut()`, or `reset()`; otherwise a single request tries the key again once a minute.
- Coming back online, or the page becoming visible, clears the retry backoff, flushes the queue and
  queued identity links, and
  refreshes tracked flags (at most once per minute).
- Each tab owns its own queue segment, so two tabs appending at the same time never overwrite each
  other and a batch is sent exactly once. A segment left behind by a closed tab is adopted by a
  surviving tab with its next flush, every 5 s by default, under a cross-tab lock (Web Locks where
  available).
- The `pagehide` flush is capped at the 64 KB `keepalive` body limit, measured on the whole
  serialized request. Whatever does not fit — including a single event above the limit — is sent on
  the next page load.
- Events the `pagehide` flush sends are marked in the queue before the request starts. The page that
  adopts the queue does not send them again, because the page that sent them is gone and can never
  see the answer: they are delivered at most once, and lost if that request fails. They are sent
  again after a failure the sending page saw. They are not marked when the request may well not
  arrive: offline, in a browser without `keepalive` support, while the ingest circuit has failures,
  or for events already backing off. Events a regular flush is sending at that moment are left out.
  A page restored from the back-forward cache holds marked events until the answer arrives.

## Consent

Record every answer of your consent banner with one call. It changes only the choices it names.

```ts
// Accept all
await voidhash.setConsent({
  analytics: "granted",
  adAttribution: "granted",
  adDataSharing: "granted",
  adPersonalization: "granted",
});

// Reject all
await voidhash.setConsent({
  analytics: "denied",
  adAttribution: "denied",
  adDataSharing: "denied",
  adPersonalization: "denied",
});

voidhash.getConsent(); // every choice: "granted", "denied" or "pending"
```

`analytics` and `adAttribution` belong to the browser and stay through sign-in and sign-out. The
others belong to the person: they go with a visitor into the user they sign in as, and read
`pending` for another user, after `signOut()` or `reset()`, once the browser's storage is cleared,
and for an answer given on another device. Voidhash keeps the person's stored answers in each case.
In React, `useAnalytics()` returns `setConsent` with the analytics `consent` and `enabled`.

A fifth choice, `refundData`, also belongs to the person: whether the App Store may be told about a
purchase when they ask it for a refund. It does not need analytics consent. A refusal is final;
without an answer, the project's setting decides. See
<https://voidhash.com/docs/guides/refund-requests>.

`setAnalyticsConsent()`, `setAdAttributionConsent()`, `setAdDataSharing()` and
`setAdPersonalization()` are older alternatives that record one choice each and keep working.

## Analytics consent

Usage analytics can be turned off for an end user, for example when they decline consent. Identity
and feature flags keep working.

```ts
const voidhash = createVoidhashClient({
  analyticsConsent: "pending", // "granted" (default), "denied", or "pending"
  publishableKey: "vh_pk_...",
  storeBeforeConsent: false, // keep state off the device until consent is granted
});

await voidhash.setConsent({ analytics: "granted" });
voidhash.on("analytics-consent-changed", ({ consent }) => {});
```

- Consent is about what the SDK records of what a person does. While it is `denied` or `pending`,
  page views, page leaves, outbound clicks, `capture`, `track` and `page` record, store, and send
  nothing, and
  a single `ANALYTICS_CONSENT_DENIED` diagnostic is reported.
- What your app says about the person is sent whatever the consent, as flags and cohorts depend on
  it: `identify` links the user, with the traits passed to it; `setPersonAttributes` and
  `setPersonAttributesSync` write their attributes; `group` and `setGroups` send groups and their
  properties. Flags are still evaluated. Those requests tell Voidhash that consent is missing, and it
  leaves what the SDK knows about the device out of the person. Without consent,
  `setPersonAttributes` sends a request of its own instead of a `$set` event, stored and retried
  like an `identify` link.
- By default, a campaign touch seen while consent is `pending` waits in `sessionStorage` and is
  sent if consent is granted in the same browser session; `denied` discards it.
- With `storeBeforeConsent: false`, while analytics consent is missing, the anonymous id, cached
  flags, `identify` links and any campaign values waiting for consent live in
  memory for the page. The touch survives client-side navigations and is recorded with the time of the
  click on a grant, a denial drops it, and a full page load loses it. Granting consent stores the page's
  state; revoking it removes it from the device again.
- Revoking analytics consent discards queued analytics events and aborts a batch that is being sent, in every open tab.
  Granting it again does not replay anything. Attributes of `setPersonAttributes` still in the queue
  are not discarded: they are sent as person writes.
- The choice is stored on the device, takes precedence over the `analyticsConsent` option on later
  visits, and is kept by `reset()`.
- `analyticsWhilePending: "buffer"` holds what happens while consent is `pending` instead of dropping
  it: up to 100 events, the oldest giving way, in memory only, each with its time and its page.
  `granted` records them in order, before anything else, under the identity, groups and session of
  that moment; `denied`, or leaving the page, discards them. Person attributes and groups are never
  held, as they are sent anyway, and a held event reports no `ANALYTICS_CONSENT_DENIED`. The default is `"drop"`.
- `grantConsentOnIdentify: true` is for an app whose terms cover analytics for signed-in users:
  `identify()` grants a consent that is still `pending`, so what was held is recorded for the
  visitor the user is then linked to. It never changes `denied`. The grant is remembered as implied,
  also on later pages: `signOut()` sends what was recorded, waiting at most 2 seconds, and returns
  consent to `pending`, and so does `reset()`. Any `analytics` answer makes the
  choice the end user's own, which signing out then leaves alone.
- With a consent tool such as Cookiebot or OneTrust, set `analyticsConsentSource: "app"`: every page
  starts from the `analyticsConsent` option (`pending` by default) whatever an earlier visit stored,
  and `pending` waits for the tool's answer without discarding what earlier pages queued. Pass each
  answer the tool reports to `setConsent()`. This covers analytics only: when the tool asks about ads
  too, also set `adAttributionConsentSource: "app"` (see below).
- `analytics: { enabled: false }` behaves like `denied` without storing a choice.

## Ad attribution consent

By default ad attribution follows analytics consent. To ask separately, start with
`adAttributionConsent: "pending"` (or `data-ad-attribution-consent="pending"` on the script tag).
Pass the visitor's answer as `adAttribution` to `setConsent()`. A saved answer takes precedence
over the option on later visits and survives `reset()`.

When a consent tool asks about ads, set `adAttributionConsentSource: "app"` (or
`data-ad-attribution-consent-source="app"`). Every page then starts from `adAttributionConsent`,
`pending` by default, and sends no click or ad id until `setConsent()` answers on that page. A grant
from an earlier visit or another tab doesn't count; a refusal in another tab still applies. Ids an
earlier page queued with permission wait on the device: a grant sends them, a refusal erases them.

- Analytics consent covers `utm_source`, `utm_medium`, `utm_campaign` and `utm_id`.
- Ad attribution consent covers all click ids, ad campaign, ad set and ad ids, `utm_term`,
  `utm_content` and the Voidhash link token. The SDK reads Meta's `_fbc` and `_fbp` cookies for
  `$fbc` and `$fbp` only with both grants.
- A pending choice holds its part of the touch in `sessionStorage`, or in memory with
  `storeBeforeConsent: false`. Granting releases it even after a route change. Denying drops it
  and removes the corresponding values from saved attribution and queued events.
- With ad attribution alone, the SDK sends just the campaign traits in a separate request.
  It leaves out page context, session, groups and event defaults.

### IAB TCF v2 consent

Set `tcfConsent: true` (or `data-tcf-consent="true"` on the script tag) to follow your consent
management platform (CMP). The SDK listens to `window.__tcfapi` and waits up to two seconds
for it to appear. Load the CMP or its stub before the SDK when possible. This option is off by default. Voidhash is not a registered
TCF vendor, so your CMP must cover Voidhash.

When GDPR applies and the CMP has an answer, attribution and ad data sharing require consent
to purposes 1 and 7. Personalization requires consent to purposes 1, 3 and 4. Legitimate
interest never counts. Your app still sets analytics consent. The SDK remembers each CMP
grant across restarts and sends it once for the current person when analytics consent is
granted. Withdrawals go through immediately, even without analytics consent.

If GDPR does not apply or the CMP has no answer, your settings stay in effect. Start with
`adAttributionConsent` pending if you need to wait for an answer. A later manual choice
stands until the corresponding CMP decision changes, even after a restart. A new anonymous
visitor gets the CMP's sharing and personalization choices again.

### Sharing and personalization

`adDataSharing` records agreement to sharing purchases with ad platforms (`$ad_data_sharing`), and
`adPersonalization` agreement to personalized ads (`$ad_personalization`). Each is independent.
Granting one needs analytics consent, given before or in the same call; without it, `setConsent()`
records the rest and rejects with a `VoidhashConsentError` that lists it in `choices`. The SDK
stores and retries a refusal even without analytics consent, including for anonymous ids this
browser gave up for a shared one. It retries for up to 48 hours if Voidhash has no such person.

What the SDK stores in the browser, and how to wire a consent tool: see
<https://voidhash.com/docs/sdks/web/privacy>.

## Private pages and event hooks

```ts
const voidhash = createVoidhashClient({
  publishableKey: "vh_pk_…",
  analytics: {
    // Return the address to record, or `null` to keep the page out.
    sanitizeUrl: (url) => (url.pathname.startsWith("/app/") ? null : url),
    // Return the event, changed or not, or `null` to drop it.
    beforeSend: (event) => (event.event === "internal_debug" ? null : event),
  },
});

voidhash.pauseAnalytics(); // records nothing until resumeAnalytics()
```

- `sanitizeUrl` runs on the page's address and the referrer's before anything is recorded. A page it
  returns `null` for gets no page view, page leave, outbound click, or campaign touch, and events
  recorded there carry no URL or title. A rewritten address is used everywhere the real one would be, campaign landing paths
  included.
- `beforeSend` (a function or a list) sees every event, `$pageview`, `$pageleave`, `$set` and
  `$sign_out` included, with its final `properties` and page `context`, before it is queued or stored. A
  function that throws, or returns something else than an event or `null`, drops the event and
  reports `BEFORE_SEND_FAILED`.
- `pauseAnalytics()` and `resumeAnalytics()` take effect at once and are not stored: consent does
  not change, and queued events stay queued and are still sent. A page view is recorded just after
  a navigation, so keep the pause on while the visitor is on a page it must keep out.
- `destroy()` while `initialize()` runs makes it resolve without recording the page.
- The SDK's requests send at most the page's origin as `Referer`.

See <https://voidhash.com/docs/sdks/web/privacy#keep-private-pages-out-of-analytics>.

## Diagnostics

```ts
const voidhash = createVoidhashClient({
  publishableKey: "vh_pk_…",
  onDiagnostic: ({ kind, code, operation, retryable, httpStatus, message }) => {
    if (kind === "auth") {
      reportToMonitoring(code, message);
    }
  },
});
```

`kind` is one of `transport`, `eviction`, `breaker`, `auth`, `cache`, `consent`. The same payload is emitted on
the event bus as `diagnostic`, and exceptions thrown by the handler are swallowed.

## Bundle size

The minified download, including the parts of `effect` the SDK uses, is about 49 kB gzipped
for `@voidhash/web`, 51 kB with the React provider and hooks, or 50 kB for the script tag.
An app that already uses `effect` can share that code.
