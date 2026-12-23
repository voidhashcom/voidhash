# Voidhash iOS SDK

The Voidhash iOS SDK: in-app purchases, entitlements, flows, feature flags and
analytics for bare Swift apps.

By default the SDK owns purchases: it starts them, syncs them with Voidhash and finishes them with
StoreKit. An app whose existing billing SDK owns purchases can run it in observer mode instead
(see [Observer mode](#observer-mode)). Flows are drawn by the native `VoidhashUI`
renderer (see [Flows](#flows)).

The Swift package ships three library products:

- **`Voidhash`** — the SDK you integrate against (`Voidhash.configure(…)` → `VoidhashClient`).
  This includes the native renderer. It's the only product you need for flows.
- **`VoidhashCore`** — the shared native core (StoreKit engine, API client, identity, caching,
  schema). Also consumed by `@voidhash/react-native`'s native
  layer. It defines the model and error types the SDK returns, such as `SdkPerson` and
  `VoidhashStoreError`: depend on it directly when your code names one of them.
- **`VoidhashUI`** — the renderer that draws flows, with a prebuilt core. Its sources
  live in `libraries/ios-ui`.

Requirements: iOS 15+, Swift 6 toolchain (the sources build with Swift 5.9 language mode too). The
sources also build for visionOS and for app extensions (see [App extensions](#app-extensions)).

## Offline behaviour

Initialization and cached reads tolerate an unreachable backend. Entitlements and flags
use the last known state while analytics and supported writes wait for delivery. Without cached
data, reads return their documented empty or unavailable results; purchases still require a usable
store connection. Invalid inputs, rejected operations and operations without a safe fallback can
still report errors. Offline state is not guaranteed to reflect the latest server state.

Concretely:

- `waitForInitialization()` resolves from local state. With no cached schema and no connectivity
  it returns an empty schema and refreshes in the background; analytics capture and lifecycle
  tracking are already running by the time it returns. A schema that could not be fetched, or was
  fetched for an earlier app version, is fetched again when the app returns to the foreground or
  connectivity comes back. `getProducts()` on an empty schema asks for it, but not while the
  backend is known to be down or refuses the key: it returns an empty list at once then.
- Initialization does not wait for backend or store connections, even on a cold online launch.
  The initial schema may be empty; background refresh updates subsequent operations.
- A request for selected flags can reuse the same identity's cached full evaluation. Stale
  evaluations remain available offline; a subset never stands in for the full evaluation.
- Reads are cache-first. `getCurrentPerson`, `getFeatureFlags` and `getFlow` answer from the
  cache and refresh behind the read. A stale value waits at most 500 ms for the refresh before
  being returned as is; the refresh continues and lands for the next read.
- A [flow](#flows) also requires a valid signed assignment. Handle an unavailable result.

- A flag read with nothing cached waits at most `featureFlags.maxWaitMilliseconds` (2 s). Without
  an answer by then it returns no flags, marked stale and expired, apart from the requested keys
  that have a `featureFlags.defaults` entry; the evaluation carries on in the background, is
  cached, and is announced through `featureFlags.onUpdate`. A launch with nothing cached against
  a slow backend therefore reads the defaults after 2 s instead of waiting for the evaluation;
  read the flags again when `onUpdate` reports it. A person or location read with nothing cached
  waits for the backend up to the request timeout.
- A read an open circuit breaker turned away is refreshed once the breaker lets a request through
  again, so `featureFlags.onUpdate` reports the flags as soon as Voidhash is back.
- Cached values are served past their TTL. Use `getCurrentPersonState()`,
  `getFeatureFlagsState()` and `getFlowState(location:)` to see `isStale` and `isExpired` when
  you gate high-value content.
- A read whose refresh failed serves its cached value without asking again until a backoff has
  passed: the server's `Retry-After` when it sent one, otherwise up to a minute.
- `getCurrentPerson()` returns `nil` only when the backend answers that the identity has no person.
  That answer is cached like a snapshot, so later reads within 5 minutes make no request. An
  error page from anything in front of the backend keeps the cached person.
- Failures are sorted into three kinds. Transport errors, `408`, `425`, `429`, every `5xx`, and a
  `4xx` that is not a tagged Voidhash error (a proxy, firewall or edge page, `401` and `403`
  included) are temporary: data is kept and retried. A `401`/`403` that Voidhash itself answered
  means the publishable key was rejected and pauses traffic (see below). Any other tagged Voidhash
  error is final.
- Captured events go to a persistent queue (cap 1000, oldest evicted first) and are removed only
  once the backend acknowledges them. Evictions are reported as the `ANALYTICS_EVENT_DROPPED`
  diagnostic and a warning with their count, at most once a minute, and once more when the client is
  retired. Retries are unbounded with jittered exponential backoff (at most 37.5 s apart), or wait
  for the server's `Retry-After`, read from the header first and the body's `retry_after_ms` second,
  between 1 s and 30 s. A flush sends at most 10 batches, so after an outage a backlog drains over a
  few flush intervals rather than every device sending all of it the moment Voidhash is back. The
  backend refuses a whole batch when one of its events is invalid; the SDK then splits the batch
  until that event is alone, drops only it and delivers the rest. Non-finite numbers in properties
  are sent as `null`.
- Store receipts go to a durable outbox before any network call and are retried until the backend
  accepts them, across relaunches. While the app is in the foreground a failed delivery is retried
  on its own timer once its backoff, or the circuit breaker's cooldown, is over. Receipts have their
  own circuit breaker, so failing receipt deliveries never hold up entitlement and flag reads, and
  failing reads never hold up receipts. When Voidhash answers a receipt with `Retry-After`, every
  queued receipt waits until the time it gave, one from a purchase made meanwhile included; only a
  restore the user asks for is sent before it. A receipt Voidhash refuses for good (the store is not
  configured for the app, or the App Store does not know the transaction) is kept but parked: it
  is sent again on the next launch, after 6 hours or when the user restores purchases, and reported
  once as the `TRANSACTION_REJECTED` diagnostic.
- `identify` and `setPersonAttributes` apply locally first, so the identity switch takes effect
  either way. Their server calls are written to a durable queue before the request goes out and are
  retried until the backend applies them, across relaunches: an outage, a rejected key, a cancelled
  caller or a killed process never loses the link between an anonymous id and the account. Queued
  identify calls and traits are sent before queued receipts, so a purchase made anonymously lands
  after the merge. Both calls wait on Voidhash for at most 2 s and then return `deferred` while the
  request carries on. They are never evicted to make room; one is dropped only when the backend
  rejects it with a tagged error, reported as the `PERSON_WRITE_REJECTED` diagnostic.
- Requests time out after 10 s in total; flow package and flow image downloads after 60 s. A
  flow that is not ready to show within 15 s of `presentFlow` is not shown, and its download
  carries on for the next presentation (see [Flows](#flows)). Each
  plane (reads and writes, analytics, receipts) has its own circuit breaker: five temporary failures
  in a row give the host a rest, and the breaker probes again after 30 s plus up to a quarter of
  that at random, doubling up to 5 minutes. Tagged Voidhash errors, rejected keys and requests that
  fail because the device has no network never count towards it. Coming back online, foregrounding
  the app and calling `flush()` all resume traffic immediately: the breaker gets its probe at once,
  and queued identify calls, traits, receipts and events are sent without waiting out the retry
  backoff. A server's `Retry-After` still holds.
- The SDK's requests share nothing with your app's own networking. They store and send no
  cookies and use no stored credentials, and API responses are never written to
  `URLCache.shared`. Flow images and flow packages are cached under the usual HTTP rules in a
  cache of the SDK's own (up to 50 MB on disk, in the app's Caches directory), so showing a
  flow does not depend on how your app configures `URLCache.shared`. The SDK also keeps the
  images a flow shows on the device itself, whatever their host's caching headers say, so a
  flow you have shown or preloaded has its images while that host is unreachable (see
  [Flows](#flows)).
- Retry deadlines survive a change of the device date: a date set back never parks queued data
  for longer than an hour, and cooldowns run on a clock the date does not affect.
- A rejected publishable key pauses outbound traffic instead of burning the session on requests
  that can only fail, and is reported once per pause as the `AUTHENTICATION_FAILED` diagnostic.
  The queues are kept. While the app is in the foreground the SDK sends one probe request a
  minute; a foreground, reconnect or `flush()` probes too once a minute has passed since the last
  one. The probe that finds the key accepted again resumes everything and sends what was held, so
  a rotated key needs no relaunch. Only an answer of Voidhash's own counts: a page from a proxy or
  a maintenance screen, even one sent with `200`, leaves the pause to the next probe. Configuring the SDK again, `identify`, `reset` and `signOut`
  lift the pause at once. A `401` or `403` from anything in front of Voidhash never pauses
  traffic: that request is retried like any other temporary failure and counts towards its
  plane's circuit breaker.
- Periodic work stops in the background: the 5-second analytics flush and the recovery timers
  stop when the app is backgrounded and resume when it returns. Backgrounding writes the queue
  through and, under a background task, sends queued identify calls and traits, receipts and
  events once.
- `flush()` and `syncPendingWork()` wait on Voidhash for at most 2 s; what is not delivered by then
  stays queued and keeps going in the background. `purchase(_:options:)` waits for its receipt for
  at most one request timeout after the store has charged the customer: the receipt then stays
  queued and the transaction unfinished until Voidhash accepts it.

Diagnostics keep their codes across releases so routing on them stays stable. The Android SDK
uses the same codes; where the web SDK reports the same situation under another code, the iOS code
maps as follows:

| iOS code                                                                     | Web code                 |
| ---------------------------------------------------------------------------- | ------------------------ |
| `CIRCUIT_OPEN` (when a breaker opens)                                        | `CIRCUIT_OPENED`         |
| `NETWORK_ERROR`, `API_ERROR`, `RATE_LIMIT_EXCEEDED`, `ANALYTICS_SEND_FAILED` | `TRANSPORT_FAILED`       |
| `PERSON_WRITE_REJECTED`                                                      | `IDENTITY_WRITE_REFUSED` |
| `QUEUE_WRITE_FAILED`                                                         | `CACHE_WRITE_FAILED`     |

`ANALYTICS_EVENT_DROPPED`, `AUTHENTICATION_FAILED` and `ANALYTICS_CONSENT_DENIED` are the same in
every SDK, and every diagnostic's `kind` (`transport`, `eviction`, `breaker`, `auth`, `cache`,
`consent`, `store`) routes the same way.

## Install

The SDK installs with Swift Package Manager from `https://github.com/voidhashcom/voidhash`, whose
releases are tagged with their version, such as `0.7.0`. In Xcode: _File → Add Package
Dependencies…_, enter the repository URL, set the dependency rule to _Exact Version_ with the
latest release, and add the **Voidhash** library to your app target. Add **VoidhashCore** as well
when your code names its types, such as `SdkPerson` or `VoidhashStoreError`, and
`import VoidhashCore` where it does. The main library includes [native flows](#flows).

In a `Package.swift`:

```swift
dependencies: [
    .package(url: "https://github.com/voidhashcom/voidhash", exact: "0.7.0")
],
targets: [
    .target(
        name: "App",
        dependencies: [
            .product(name: "Voidhash", package: "voidhash"),
            .product(name: "VoidhashCore", package: "voidhash"),
        ]
    )
]
```

The SDK is an alpha: a new version can change its API, so pin an exact version and read the
changelog before updating.

The SDK is not published for CocoaPods. The `@voidhash/ios` npm package, which earlier releases
offered for CocoaPods, is deprecated: install with Swift Package Manager instead.

## Configure

Configure the SDK once, while the app launches. In a SwiftUI app, do it in the `App` initializer:

```swift
import SwiftUI
import Voidhash

@main
struct MyApp: App {
    init() {
        Voidhash.configure(publishableKey: "vh_pk_…")
    }

    var body: some Scene {
        WindowGroup { ContentView() }
    }
}
```

Release builds use the production `vh_pk_…` key, including the build you test through TestFlight
and submit to App Review: their purchases are store sandbox purchases, which unlock access by
default. Debug builds in development mode, and internal builds that run against staging, use the test
`vh_pk_test_…` key. See
[API keys](https://voidhash.com/docs/concepts/api-keys).

In a UIKit app, call it from `application(_:didFinishLaunchingWithOptions:)`. Everywhere else,
use the configured client:

```swift
guard let voidhash = Voidhash.shared else { return }
```

Do not configure it in a `let` at file scope. Swift creates such a global the first time code
reads it, not at launch, so transaction observation, lifecycle events and screen tracking would
not start until then.

Options:

```swift
var options = VoidhashOptions()
options.baseUrl = URL(string: "https://api.voidhash.com")!  // API origin
options.ingestUrl = nil            // analytics ingest origin; defaults to baseUrl
options.debug = false              // SDK logging; also marks requests as a debug build
options.distinctId = nil           // start with your own id (see People); blank is ignored
options.enabled = true             // false makes the SDK fully inert (see below)
options.readOnly = false           // observer mode: sync transactions, never finish them
options.dev = false                // development mode (debug builds only, see below)
options.onWarning = { message in   // diagnostics that are never raised to the caller
    print(message)                 // defaults to the unified log
}
options.onDiagnostic = { event in  // structured version of the same, with a routing `kind`
    print("\(event.kind) \(event.code) \(event.operation): \(event.message)")
}
options.automaticLifecycleEvents = true  // $app_* and $sign_out events; see Analytics
options.analyticsConsent = .granted      // .denied or .pending collects no analytics; see Consent
options.analyticsWhilePending = .drop    // .buffer holds events until the decision; see Consent
options.grantConsentOnIdentify = false   // true: signing in grants a pending consent; see Consent
options.installAttribution = true        // see Install attribution
options.collectAdvertisingId = false    // IDFA also requires ATT authorization
options.automaticDeepLinks = true       // forward URLs through the SwiftUI modifier
options.conversionValues = true         // requires project enablement
options.appGroup = nil                 // share the person with widgets and extensions
options.tcfConsent = false              // follow an IAB TCF v2 CMP
options.adAttributionConsent = nil       // consent of its own for that; nil follows analyticsConsent
options.featureFlags.maxWaitMilliseconds = 2000  // longest an uncached flag read waits
options.featureFlags.defaults = ["new-onboarding": false]  // flags without an evaluated value
options.featureFlags.onUpdate = { keys, flags in }  // an evaluation was cached; read flags again

Voidhash.configure(publishableKey: "vh_pk_…", options: options)
```

The SDK keeps its on-device state separately for each publishable key and API origin: the
identity, the analytics queue, queued receipts, identify calls and traits, and cached responses.
A different key or `baseUrl` (compared as written, so adding a trailing slash counts) starts with
fresh state: a new anonymous identity and empty queues. Nothing still queued under the previous
configuration is carried over or sent. Keep both stable across app updates. After changing one,
identify signed-in users again; anonymous purchasers get their access back by restoring
purchases, subject to your app's paid access sharing setting.

`Voidhash.shared` returns the most recently configured client. Initialization (store
connection, schema fetch, reconciliation of transactions observed while the app was away) runs
in the background and is awaited implicitly by the first call that needs it; `await
voidhash.waitForInitialization()` waits for it explicitly.

With `enabled: false` the SDK is fully inert: it makes no requests, opens no StoreKit
connection, starts no timers or lifecycle observers, installs no screen-tracking swizzle and
writes nothing to storage. Every method returns its inert value: `getProducts()` returns an empty
list, `getCurrentPerson()` returns `nil`, and `getDistinctId()` returns an anonymous id that is
never persisted or sent.

The publishable key is optional. Without one, `nil` or blank, the client is inert in the same way,
so a build that has no key, such as a local or preview build, configures the SDK and calls it like
any other:

```swift
Voidhash.configure(publishableKey: ProcessInfo.processInfo.environment["VOIDHASH_KEY"])
```

Calling `configure` again replaces the shared client. The previous client is retired: its StoreKit
observer and background work stop, and its queued events and transactions are handed over to the
new client. A reference you kept to the old client stays safe to call. Writes such as `capture`,
`identify` and `reportTransaction` go to the new client when it uses the same publishable key and
API origin, and reads return the inert values of a disabled client.

`VoidhashClient(publishableKey:options:)` creates a client without starting it. Call `start()` or
`waitForInitialization()` on it yourself, or prefer `Voidhash.configure`, which does both. One
client at a time works over the stored state of a publishable key and API origin: creating another
one for the same pair, directly or through `configure`, retires the previous client the same way
reconfiguring does. Create one client and keep it, rather than one per view or view model.

If iOS launches your app in the background after a reboot, before the device was first unlocked,
the SDK cannot read its stored state yet. It waits for the unlock instead of starting a new
identity: until then reads return empty, stale values without waiting, and captures, identify
calls and reported transactions are kept in memory and applied once the device is unlocked. At
most the 100 most recent captures are kept; identify calls and transactions always are.
The same applies to every background launch on a locked device when your app's data protection
entitlement is `NSFileProtectionComplete`, which makes `UserDefaults` unreadable while locked.
The first such launch after updating the SDK or clearing your app's `UserDefaults` also waits for
the unlock when nothing the SDK stored can be read. The SDK decides this from its own files and
never needs the main thread for it, so a call your app makes at launch returns at once in that
state too, also when the app blocks its main thread on the call.

### App extensions

Both products compile in app extension targets, such as widgets and notification service
extensions. An extension is a separate process with its own storage. Set `options.appGroup`, in the
app and in the extension, to make it the same person as the app, with the same perks, flags and
consent:

```swift
var options = VoidhashOptions()
options.appGroup = "group.com.example.app"  // in the App Groups capability of both targets
let voidhash = Voidhash.configure(publishableKey: "vh_pk_...", options: options)
```

- The app keeps its own storage and shares a copy, so adding or removing the option moves nothing
  and an anonymous person stays who they are. Without the capability the app works as without the
  option and reports `APP_GROUP_UNAVAILABLE`.
- Until the app was opened once with the option, an extension answers as if nothing was cached and
  makes no person of its own (`APP_GROUP_NOT_READY`).
- Signing in and out, groups and consent stay the app's: in an extension those calls do nothing and
  warn. A running extension follows the app's changes.
- Each process queues its own events. What an extension could not send before iOS stopped it goes
  out with the app's.
- Call `await voidhash.flushBeforeExit()` before an extension returns. It sends the whole queue,
  waits at most 5 seconds and returns how much is left.
- With signed identity, set `identityToken` in the extension too.

Without `appGroup`, an extension starts its own anonymous identity, event queue and caches; set
`automaticLifecycleEvents = false` there so it does not report its own `$app_installed` and
`$app_opened` events. Flows and store sheets need an app window, so they are unavailable in an
extension.

## Development mode

Set `options.dev = true` to test purchases on any simulator without an App Store Connect setup.
It is honored **only in debug builds**; release builds always use the real App Store.

In development mode purchases run against a mock store: products come from the schema's
development metadata, a confirmation sheet replaces the StoreKit sheet, and the recorded purchase
is a test purchase, so it never unlocks access in production. Configure the app's test
publishable key (`vh_pk_test_…`) in debug builds: Voidhash refuses simulated purchases made with
the production key. Swiping the confirmation sheet away cancels the purchase, like its Cancel
button. Purchases need owner mode: in observer mode `purchase(_:options:)` still throws
`READ_ONLY_PURCHASE_NOT_ALLOWED`.

## Products and purchases

```swift
let products = try await voidhash.getProducts()
let monthly = try await voidhash.getProducts(slugs: ["pro-monthly"]).first ?? nil

if let product = monthly, let subscription = product.subscription {
    // Prices come formatted for the customer's storefront; never re-format them.
    print(product.price.formatted, "every", subscription.period)  // "$9.99 every 1 month"
    print(subscription.pricePerWeek.formatted)                   // "$2.31"
    if let trial = subscription.introOffer?.freeTrial {
        print("\(trial) free")                                    // "1 week free"
    }
    switch try await voidhash.purchase(product) {
    case .purchased(let transaction, let synced): …  // synced: Voidhash accepted the receipt
    case .pending: …     // Ask to Buy; completes later through transactionUpdates()
    case .cancelled: …   // the customer closed the sheet
    case .disabled: …    // the client is disabled; nothing was bought
    }
}

// Revalidates the App Store purchase history and returns the refreshed person.
let person = try await voidhash.restorePurchases()
```

`getProducts()` returns every product configured in Studio that the App Store sells, sorted by
slug; `getProducts(slugs:)` returns the ones asked for, in that order, `nil` for a slug that is not
sold. A product the App Store does not return is left out and reported once per call as the
`PRODUCT_NOT_FOUND` diagnostic (kind `store`), with its slug and why. So is a product the App Store
sells as a type that contradicts Studio's, as `PRODUCT_TYPE_MISMATCH` with both types: a Studio
subscription needs an auto-renewable subscription, a Studio consumable a consumable, and a Studio
one-time product a non-consumable or a non-renewing subscription (its `type` is then
`nonRenewingSubscription`). Each call asks the App Store again, so offers reflect the customer's
eligibility right after a purchase or an identity switch.

A `VoidhashProduct` has the Voidhash `productId` (the id person snapshots name), its `slug`, the
`store` and `storeProductId`, its `type` (`subscription`, `consumable`, `nonConsumable`,
`nonRenewingSubscription`), the Studio `name`, the store's `displayName` and `description`, and its
regular `price`. A `VoidhashPrice` holds an exact `Decimal` `amount`, `amountMicros`, the
`currencyCode` and the store's `formatted` string. `subscription` (set exactly for subscriptions)
holds the renewal `period` (a `VoidhashPeriod`: `unit`, `count`, `iso8601`; 7 days read as 1 week),
the `groupId`, the `introOffer` the customer is eligible for right now, and the regular price per
day, week, month and year, rounded to the currency's minor units (49.99 a year is 4.17 a month).

`offers` lists the promotional and win-back offers the customer can have: promotional offers only
to current and former subscribers of the group, as the App Store sells them (customers no longer
eligible for the introductory offer, or with a subscription status in the group), and only the ones
the product's App Store mapping in Studio exposes, which Voidhash signs; win-back offers (iOS 18)
only when the App Store lists them as eligible. Each `VoidhashOffer` has an `id` (a promotional
offer's Studio offer id, a win-back offer's App Store offer identifier), a `kind` and its pricing
`phases` (payment mode, price per cycle, period of a cycle, cycles). `appStore` holds everything StoreKit says about the product,
the `StoreKit.Product` itself included, for StoreKit's own views: all offers whatever the
eligibility, the subscription group's level and name, family sharing.

`purchase(_:options:)` buys through StoreKit 2, syncs the transaction with Voidhash and only then
finishes it with the store; the person is refreshed once Voidhash accepted it. Once the store has
charged the customer, the call waits for Voidhash for at most one request timeout (10 s): during an
outage it returns `.purchased(transaction:synced: false)` with the receipt queued and the
transaction unfinished, and both complete once Voidhash accepts the receipt: the retry that
delivers it finishes the transaction, a consumable's included, without waiting for the next launch.
Only one purchase runs at a time; another one throws `PURCHASE_IN_PROGRESS`. A purchase started on
the App Store while another runs is bought once that one ends.

`VoidhashPurchaseOptions` choose the price and how to buy:

- `offer`: `.automatic` (default) applies the subscription's introductory offer when the customer
  can have it; `.none` the regular price (StoreKit still applies an introductory offer the customer
  is eligible for: it has no way to decline one); `.offer(offer)` or `.id("offer-id")` one of the
  product's `offers` or its `introOffer`. `.id` takes a promotional offer's Studio offer id, which
  paywalls name it by, or its App Store offer identifier. A promotional offer is signed by Voidhash
  for the person
  (from iOS 26 as Apple's JWS, which StoreKit checks there; below iOS 26, where StoreKit cannot
  check a JWS, with the legacy signature; and with the legacy signature on any version when the
  Voidhash app has no In-App Purchase issuer id) and a
  win-back offer is applied by StoreKit. An offer the customer cannot have, or that cannot be signed
  or applied, throws `OFFER_UNAVAILABLE` and never buys the product at its regular price instead;
  when the App Store refused it as the customer is not eligible, the error's `reason` is
  `.ineligibleForOffer`, as Google Play's refusal is on Android.
- `quantity`: more than 1 only for a consumable; otherwise `INVALID_ARGUMENT`.
- `appStore.simulatesAskToBuyInSandbox`, and `appStore.confirmIn`: the scene or view controller
  StoreKit shows its confirmation on (a view controller from iOS 18.2).

A `VoidhashTransaction` has the App Store transaction `id`, the `originalId` of its series, the
`productSlug` it resolves to, the `storeProductId`, `store`, `purchasedAt`, `expiresAt`,
`quantity`, `isRenewal` (iOS 17), the `offer` it was bought with and its `environment`. Its
`appStore` part holds the ownership type, the storefront country as ISO 3166-1 alpha-2, upgrade and
revocation details, the app transaction id and the signed `jwsRepresentation`.

Failures surface as `VoidhashStoreError`, whose string form is `"CODE: message"`:
`READ_ONLY_PURCHASE_NOT_ALLOWED`, `PURCHASE_IN_PROGRESS`, `OFFER_UNAVAILABLE`, `INVALID_ARGUMENT`,
`INVALID_PRODUCT_ID`, `PURCHASE_FAILED`, …. Its `reason` (`VoidhashPurchaseFailureReason`) says why
the store refused a purchase when it did; StoreKit only ever gives `ineligibleForOffer`, the
`paymentDeclined` reason being Google Play's. A dismissed sheet is the `.cancelled` result; a
dismissed App Store sign-in during a restore throws `USER_CANCELLED`.

Initialization installs the StoreKit observer and reconciles existing transactions. Renewals,
approved Ask to Buy requests and other transactions StoreKit delivers later are synced and, outside
observer mode, finished by the SDK. A transaction is finished only once Voidhash accepted it.
A transaction StoreKit cannot verify is neither synced nor finished; the SDK reports it once as the
`STOREKIT_TRANSACTION_UNVERIFIED` diagnostic, with its product and the reason.

### Updates

```swift
Task {
    for await person in voidhash.personUpdates() { … }      // starts with the cached snapshot
}
Task {
    for await update in voidhash.transactionUpdates() {
        update.transaction  // the VoidhashTransaction
        update.synced       // false while the receipt waits on the device for Voidhash
    }
}
```

`personUpdates()` yields the person snapshot each time it changes: a read, a purchase, a restore,
an identity switch. Once the client has started it starts with the snapshot cached on the device,
offline too (`nil` when nothing is cached, and after `resetPersonCache()` until the next read
answers). A read for an identity the app switched away from is never published after the switch;
neither is a flag evaluation through `featureFlags.onUpdate`.

`transactionUpdates()` yields the purchases that complete outside `purchase`: approved Ask to Buy
requests, renewals the device sees, redeemed offer codes, purchases started on the App Store.
Refunds, revocations and subscriptions the customer upgraded from are not purchases and are not
yielded; they reach the person. An update is yielded once the SDK has handled its transaction:
`synced` is `true` when Voidhash accepted the receipt, `false` while it is queued and delivered in
the background. Each transaction is yielded once a session, even when StoreKit hands it over twice;
one whose receipt Voidhash has not accepted yet stays unfinished, and the next launch yields it
again. Up to 10 that arrive while no stream is open are kept for the next stream made. It is a
signal for the interface, not a delivery guarantee. Access always comes from the person's
entitlements. Each call makes a stream of its own, which ends when the task iterating it is
cancelled.

### Store actions

```swift
try await voidhash.showManageSubscriptions(product: product)  // the product's group, iOS 17
let redeemed = try await voidhash.presentCodeRedemption()      // iOS 16
let storefront = await voidhash.getStorefront()                // countryCode "US", currencyCode
let canPay = await voidhash.canMakePayments()
```

`presentCodeRedemption()` shows the App Store's offer code sheet. From iOS 27 the sheet hands the
redeemed transaction back: it is synced, finished and returned. Before that it arrives through
`transactionUpdates()`. After the subscription management sheet closes, the person is refreshed.

### App Store features

`voidhash.appStore` reaches what only the App Store offers:

```swift
let status = try await voidhash.appStore.beginRefundRequest(transactionId: transaction.id)
let statuses = try await voidhash.appStore.subscriptionStatus(groupId: "21482951")
let entitlements = try await voidhash.appStore.currentEntitlements()
let appTransaction = try await voidhash.appStore.appTransaction()  // iOS 16
```

`subscriptionStatus(groupId:)` lists each subscription the Apple account has in the group with its
state, latest transaction and renewal information (auto-renewal, the product it renews to, grace
period, billing retry, price increase, renewal price, eligible win-back offers), the current
person's first. It is what StoreKit says on this device; the person's `subscriptions` say what
Voidhash knows across devices and stores.

Two options decide what happens to the App Store's own prompts:

- `appStoreMessages` (default `.deferWhileFlowPresented`): App Store messages, such as a price
  increase to agree to, wait while a flow is on screen, and while no window scene is in the
  foreground to show them on, until the app is active again. StoreKit hands a message over once,
  so one held when the app is killed is not shown. `.automatic` lets the App Store show them at
  once; `.manual` hands them to `appStore.messages()` for the app to show with
  `appStore.display(_:)`.
- `purchaseIntents` (default `.purchaseWhenReady`): a purchase the customer starts on the App
  Store (a promoted in-app purchase, a win-back offer) is bought through `purchase` once the client
  has initialized, so it belongs to the restored person (after a purchase still running ends), and
  arrives through `transactionUpdates()`. With `.manual` it is handed to `appStore.purchaseIntents()`, to buy with
  `purchase(intent.product, options: intent.purchaseOptions)` when the app is ready, such as after
  sign-in. An intent for a product Studio does not sell, or with an offer the customer cannot have,
  is reported and dropped. Observer mode never takes purchase intents.

Not supported: external purchase links and alternative billing, subscriptions with add-ons and
purchases of several products at once, App Store pricing terms and billing plans (iOS 26.4),
introductory offer eligibility overrides signed as JWS, and storefront change updates.

With several windows open (iPad multitasking, an external display), the purchase sheet and the
subscription management sheet appear on the app window in the foreground, unless `confirmIn` names
another. A purchase does not need a window to name: without one, StoreKit chooses where to show its
sheet.

### Observer mode

With `options.readOnly = true` the SDK observes and syncs StoreKit transactions but never finishes
one, so another billing integration can own them. `purchase(_:options:)` then throws
`READ_ONLY_PURCHASE_NOT_ALLOWED` before StoreKit is touched, and so does a purchase started from a
flow. Toggle the mode at runtime; a purchase already in flight keeps the mode it started with:

```swift
voidhash.setReadOnly(true)
let observing = voidhash.isReadOnly
```

### Report purchases from another billing SDK

In observer mode, call `reportTransaction(...)` after each successful host purchase, and with
`isRestore: true` for each restored transaction.
Only an Apple transaction ID or Google Play purchase token is required. Voidhash supplies the current
SDK identity and configured bundle/package; the backend fetches and verifies the store purchase.

```swift
try await voidhash.reportTransaction(transactionId: transactionId)
```

When your billing SDK returns the transaction's JWS, pass it as `signedTransaction:`; it is sent
as the proof instead of the one the SDK reads from the device's purchase history. A value that is
not a JWS for that transaction ID is ignored, and the SDK reads the device's history instead.

```swift
try await voidhash.reportTransaction(transactionId: transactionId, signedTransaction: jws)
```

The transaction ID is a string; preserve every digit. You can also pass a `StoreKit.Transaction`
or `VerificationResult<StoreKit.Transaction>` directly to `reportTransaction(...)`. The SDK sends
the ID and the transaction as StoreKit signed it on the device, which it takes from a verified
result or reads from the device's purchase history; the signature proves the user's Apple Account
holds the purchase. It keeps the product ID, original transaction ID, purchase date and revocation
date on the device to recognise receipts Voidhash already accepted, and discards raw JSON. An
older renewal of a subscription whose latest one Voidhash accepted is not sent again;
an upgrade or crossgrade, which is another product, always is. The
verified-result overload rejects unverified results. The direct transaction overload leaves local
verification with the host. Transactions from a local StoreKit configuration in Xcode are not
reported, because the App Store cannot verify them; the SDK reports this once per session as the
`STOREKIT_TESTING_TRANSACTION_SKIPPED` diagnostic. Test purchases in the sandbox instead.

Existing `VoidhashTransaction` inputs remain supported; only `transactionId` is required. Other
metadata is optional; `productId`, `originalTransactionId`, `purchaseDate` and `revocationDate`
stay on the device as above. Pass `productId` when you have it: a transaction reported without
it is recognised by its ID alone, so it is sent once even when it is an old renewal of a
subscription Voidhash already knows. Pending results are ignored. Invalid IDs throw `INVALID_TRANSACTION`. Reporting
does not require a StoreKit connection; delivery failures stay queued without throwing into the
host purchase callback.

Initialize Voidhash and identify the buyer before starting the purchase flow. Reporting never
finishes, acknowledges or consumes a transaction, and a transaction you reported stays yours to
finish from then on: the SDK does not finish it later either, in or out of observer mode, after
any outage and across relaunches, so your own code still finds it among StoreKit's unfinished
transactions. The SDK remembers the 500 transactions you reported most recently. A report
durably captures the identifier before returning and delivers it in the background. Duplicate reports preserve the original captured identity across
retries and relaunches. A receipt Voidhash already accepted is not sent again, while a refund or
Family Sharing revocation of it is. SDK diagnostics describe deferred delivery. If the identifier
cannot be written to disk (the device is out of storage, or it has not been unlocked since a
reboot), the call still returns normally, keeps the receipt in memory, retries the write and
reports a `TRANSACTION_CAPTURE_NOT_DURABLE` diagnostic.

Use `syncPurchases()` for a silent recovery scan when a host callback exposes no usable store
transaction values. It scans currently exposed purchases, skips receipts already accepted by
Voidhash (renewals and revocations are new and are sent), and refreshes person state. Store-read
failures reach the caller; delivery failures stay queued for retry. It does not prompt for store
authentication. Every receipt the scan finds is written to disk before the first is sent, and the
call waits for their delivery for at most one request timeout; after that they keep going in the
background. When delivery finishes in time, the person is refreshed before the call returns.

Connect your Restore Purchases button to `restorePurchases()`. It revalidates restorable purchases
for the identity that requested the restore, including receipts already accepted for another user.
Previously queued purchases retain their original identity and are delivered before the restore.

A purchase made with `purchase(_:options:)`, or one you report, goes to the current user, even when
the Apple Account's earlier purchase or subscription belongs to another user, who keeps access only
when the app's paid access sharing setting shares it. Voidhash moves only a purchase the App
Store made in the last 24 hours, and the SDK claims each transaction this way once: reported again
after another user signed in, it stays where it went. When the device has no signed transaction for
a report, it is recorded for the user who has the purchase, and the SDK emits a
`TRANSACTION_SIGNATURE_UNAVAILABLE` diagnostic.

`restorePurchases()`, or a report marked as a restore, can share or move a purchase that already
gives another user access: the app's paid access sharing setting decides whether both keep
access, access moves to the restoring user, or it stays with the original user. Recovery scans,
observed renewals and `syncPurchases()` record such a purchase for the user who has it, so signing
out or switching accounts on a shared Apple ID never takes a subscription away from its owner.
Because the user asked for it, a restore sends its receipts at once: a receipt waiting out a retry
or parked after a refusal goes immediately, and a circuit breaker opened by an outage lets a probe
through.

Restore calls `AppStore.sync()` and reads verified non-consumable transaction history; this may
prompt for App Store authentication. In observer mode it does not call `AppStore.sync()`, so it
never asks for sign-in: your billing SDK's restore flow owns that refresh, and Voidhash sends the
history already on the device. If your restore flow does not refresh it, call `AppStore.sync()`
before `restorePurchases()`. The Restore button of a Voidhash paywall always calls it. It sends
the latest transaction of each subscription or purchase, not every renewal in its history.
Known consumables are excluded from explicit restoration. A store error or a receipt that cannot
be accepted fails the restore with `ReconcileTransactionsError`; deferred receipts remain queued.
Once the store has returned its history, the restore waits for Voidhash for at most two request
timeouts, and the first receipt that cannot reach Voidhash fails it and the receipts after it,
rather than each being sent into the same outage. Every receipt the restore found stays queued as
a restore, across relaunches, and is sent once Voidhash can be reached. An empty store can restore
successfully. A successful restore refreshes the person and returns it (`nil` when Voidhash has
none for the identity): check its entitlements to decide whether to unlock access, which also tells
the customer whether anything was restored.
Use silent sync after a host restore for discovery; call explicit restore when Voidhash must
revalidate cached receipts for the current user or give them a purchase another user has. When the
user asked your own billing integration to restore purchases, report each transaction it returns
with `isRestore: true`, not as a purchase: it is sent as an explicit restore for the current user,
like `restorePurchases()`, even when Voidhash already accepted it, and stays one across retries and
relaunches.

```swift
try await voidhash.reportTransaction(transaction, isRestore: true)
```

Initialization, foreground and reconnect also perform recovery scans. Foreground/reconnect scans
are throttled to once a minute per trigger, and send only what Voidhash has not accepted yet. Scans
cannot recover a consumable already finished or consumed by the host, or arbitrary expired
subscription history. Use explicit reporting whenever transaction values are available.

## People and entitlements

```swift
let person = try await voidhash.getCurrentPerson()
let isPro = person?.hasActivePerk("pro") ?? false

try await voidhash.identify(externalUserId: "user_123", email: "ada@example.com", name: "Ada")
try await voidhash.setPersonAttributes(["plan": .string("pro"), "seats": .number(3)])
try await voidhash.updatePerson(
    PersonOperations(increment: ["workouts": 1], addToList: ["topics": ["yoga"]]))

let distinctId = await voidhash.getDistinctId()
await voidhash.signOut()  // when someone is signed in: starts a fresh anonymous identity
```

`identify` and `signOut` are made to be called wherever your app's own session changes, as often as
that happens. Calling `identify` again with the same id, email and name as the last time, or again
without either, sends no request and changes nothing, also after a relaunch; a different email or
name is sent. `signOut()`
does nothing while the identity is anonymous: no `$sign_out` event, no new anonymous id, and the
groups stay. `reset()` does exactly what `signOut()` does for someone signed in, and for an anonymous
visitor starts a fresh one, with a new anonymous id and session and no `$sign_out`, for an app that wants a new
visitor.

`updatePerson(_:)` changes attributes by what the person has: it adds to numbers, adds to and removes
from lists of text, sets attributes, also only once, and removes them. The call applies whole or not at
all. It is on disk when `updatePerson` returns, and is sent in the order made, with the traits written
before and after it, for the person who was current then. It carries an id made with it, so sending it
again after a lost answer or a relaunch never counts it twice. A call the API would refuse whoever it
is for throws `INVALID_ARGUMENT`; one that does not fit what the person has is dropped with
`PERSON_WRITE_REJECTED`, as is one that could not be sent for 60 days. Up to 500 calls wait; the next
throws `PERSON_QUEUE_FULL`.

`hasActivePerk(_:)` takes the perk slug you set in Studio. It matches each grant's `perkSlug`
(`perkId` is the perk's internal id, not its slug) and counts the grants Voidhash reports as
`active`; `activePerkSlugs` lists the perks it would match. A grant's `expiresAt` is not checked on
the device: Voidhash keeps a subscription's grant active through the App Store's billing retry and
grace period and ends it in the next snapshot, so a device clock or a renewal still waiting to be
delivered never locks out a paying customer.

`person.subscriptions.all` lists every subscription that has not ended, including ones in a grace
period, billing retry, on hold or paused, as Voidhash knows it across devices and stores: its
`status`, `periodType` (trial, intro, regular), `willRenew`, `canceledAt`, the product a pending
downgrade `renewsToProductSlug`, grace period and billing issue dates, a `pendingPrice`, the
`offerId`, family sharing and refunds. `subscriptions.current` is the one that matters most (active,
then trialing, in a grace period, in billing retry, on hold, paused). It is what a subscription
management screen shows; check access with `hasActivePerk(_:)`, never with this list. Values a
newer Voidhash sends that this version does not know decode as `.unknown(value)`.

`person.balance(of: "gems")` is what the person has left of the credit currency with that code, set
up in Studio, and `person.balances` holds every currency. Apps only read balances: your server
spends credits. A purchase that adds some refreshes the person, and `getCurrentPerson(forceFetch:
true)` reads what is left after your server spent some.

`getCurrentPerson(forceFetch: true)` bypasses the cached snapshot when the network is usable and
waits for the backend's answer, up to the request timeout. When it cannot get one, it returns the
cached snapshot, which `getCurrentPersonState(forceFetch: true)` reports as stale.
`getCurrentPersonState()` returns the same value alongside `isStale` and `isExpired`, and a
`reason`: `fresh`, `refreshInFlight` (served from the cache while a refresh still runs),
`refreshFailed` or `noCache`. `resetPersonCache()` drops the cached snapshot so the next read asks
Voidhash.

A distinct id can contain non-Latin scripts and emoji. It must contain a non-whitespace character,
be at most 255 characters (Unicode code points) long, contain no NUL character and not start with
`vh_anon_` or `vh:anon:`, which mark the SDK's anonymous ids. Any other id is a programmer error: `identify`
throws `VoidhashStoreError` with the code `INVALID_ARGUMENT` and keeps the current identity, and a
`distinctId` option breaking these rules is ignored with a warning. To tell an anonymous id from
your own, call `Voidhash.isAnonymousDistinctId(_:)` rather than comparing a prefix.

Person traits are flat: strings, numbers, booleans or `nil`. A value that is an object or an array
is a programmer error: `setPersonAttributes` throws `VoidhashStoreError` with the code
`INVALID_ARGUMENT` before anything is sent or queued, whether or not the device is online.
Non-finite numbers are sent as `null`. A string named `email` or `name` sets the person's email or
name, as `identify` does, not a trait of that name.

`identify` switches the identity locally and queues the link from the previous anonymous id to the
account before it asks the backend, which moves the anonymous person's purchases and entitlements
to the account. `identifyState(externalUserId:email:name:)` reports whether the backend confirmed
the merge (`confirmed`) or it is still queued (`deferred`). A deferred identify returns normally:
the queue delivers it as soon as the backend is reachable, including after a relaunch, and until
then the person the anonymous id had is served for the account, marked stale, so a customer who
bought before signing in keeps their access. A cancelled `identify` still delivers the link unless
the cancel arrived before the identity switched. `identify` waits on the backend for at most 2 s.
A tagged backend error within that time, such as an id the API refuses, is thrown and the previous
identity is restored. One that arrives later keeps the identity, drops the queued link and is
reported as the `PERSON_WRITE_REJECTED` diagnostic, as is an anonymous id already linked to a
different account, which never throws. `setPersonAttributes` behaves the same way: traits are
queued before they are sent, and those the backend cannot confirm within 2 s, or that follow a
queued identify for the same person, are returned as `deferred`; a refusal arriving after that
drops them with `PERSON_WRITE_REJECTED`. Traits are sent whatever the analytics consent, except an
agreement to ad data sharing (see Ad data sharing).

A `distinctId` option pins the identity at configure time without a request. When the device used
an anonymous id before, that id is linked to the pinned one through the same queue, so purchases
made before sign-in follow the account.

`identify` and `reset` invalidate the person and flag entries of the identity you are leaving. The
anonymous user's person and flags answer for the account only until its own arrive, marked stale.
Call `identify` as early as you know who the user is; the SDK refetches per-person state for you.

## Feature flags

```swift
let flags = try await voidhash.getFeatureFlags(["new-onboarding"])
let enabled = flags.first { $0.key == "new-onboarding" }?.enabled == true
```

Each result carries the flag's `key`, whether it is `enabled`, the selected `variantKey`, and the
variant's `payload` as a `JSONValue`, or `nil` when the variant has none. Payloads are untyped
JSON, so validate one before you use it:

```swift
let pricing = try await voidhash.getFeatureFlags(["pricing-test"]).first
if case .object(let config)? = pricing?.payload, case .number(let trialDays)? = config["trialDays"] {
    showTrial(days: Int(trialDays))
}
```

`getFeatureFlag(_:)` reads one flag, or `nil` when it is unknown. When an A/B test sets the flag,
reading it that way counts the person in the test, once, from the time of the read; reading several
with `getFeatureFlags(_:)` and `onUpdate` count nobody, so flags can be loaded ahead of time. Read
the flag where it changes something, or read it silently and count the person there:

```swift
let checkout = try await voidhash.getFeatureFlag("checkout-test", recordsExposure: false)
await voidhash.recordExposure("checkout-test")  // where the person sees the checkout
```

A read made offline is sent later with its own time, and nobody is counted without analytics
consent. An older version of this SDK counts everyone it fetches flags for.
`evaluateFeatureFlags(distinctId:keys:)`, which evaluates for any person, still does.

Results are cached per identity for 5 minutes and served indefinitely while the backend is
unreachable, so a flag never falls back to its default during an outage. `getFeatureFlagsState()`
adds an `isStale` marker.

With nothing cached, a read waits at most `featureFlags.maxWaitMilliseconds` (2 s by default) and
then answers with the defaults; the evaluation carries on in the background. Give each flag your
app reads a safe default, and read the flags again when `featureFlags.onUpdate` reports a new
evaluation:

```swift
var options = VoidhashOptions()
options.featureFlags.defaults = ["new-onboarding": false]
options.featureFlags.onUpdate = { _, _ in
    Task { @MainActor in model.reloadFlags() }
}
```

`onUpdate` receives the key set that was evaluated (`nil` for every flag) and its results, from a
task inside the SDK: return quickly and do UI work on the main actor, as above. It is
called only for the identity signed in when the answer arrives; an evaluation for a user who
signed out meanwhile is dropped. A configured default also answers a read made while a rejected
publishable key pauses requests, instead of the `AUTHENTICATION_FAILED` error such a read throws
without a cache.

A requested key without an evaluated value, because none has arrived yet or Voidhash does not
know the flag, is answered with its `defaults` entry. When an anonymous user signs in, the flags
evaluated for the anonymous id answer for the account, marked stale, until the account's own
evaluation replaces them, also after Voidhash confirmed the sign-in; `reset()`, `signOut()`, a
switch to another user and a sign-in Voidhash refuses drop them.

A default can name a variant and its payload, which wins over an entry in `defaults`:

```swift
options.featureFlags.variantDefaults = [
    "onboarding": FeatureFlagVariant(key: "short", payload: .string("one-page"))
]
```

`setFlagContext(_:)` evaluates flags with attributes Voidhash has not stored, for the targeting
rules and A/B test audiences that name them. It returns once flags were evaluated with them, after
the maximum wait at the latest:

```swift
try await voidhash.setFlagContext(["plan": .string("team"), "seats": .number(12)])
```

An attribute given there answers before the person's stored one, and `.null` reads as not set. Each
call replaces the context and `[:]` removes it. It is kept in memory only: it follows a visitor who
signs in, and ends with a sign-out, a switch to another user, `reset()` or the app's next start. It
is never saved to the person, recorded with events or used for perks and flows.

`overrideFeatureFlag(_:to:)` makes a flag read as `true`, `false` or a `FeatureFlagVariant` until
the app closes, or as evaluated again with `nil`. It works in debug builds and with a test
publishable key, and counts nobody in an A/B test. Other builds ignore it and report
`FLAG_OVERRIDE_IGNORED`.

## Analytics

```swift
await voidhash.capture("checkout_started", properties: ["plan": .string("pro")])
await voidhash.flush()
```

An event name is trimmed. A blank one, like a blank screen name, is ignored and reported through
`onDiagnostic` as `ANALYTICS_EVENT_INVALID`.

Events are batched (20 per request, flushed every 5 seconds while the app is in the foreground),
persisted as they are captured and retried with jittered exponential backoff until the backend
acknowledges them. `flush()` sends queued identify calls and traits, then queued store receipts,
then queued events right now, without waiting out the retry backoff, and returns a
`FlushStatus` for the events:

```swift
let status = await voidhash.flush()
print(status.flushed, status.pending, status.lastError ?? "")
```

`flush()` never throws and waits on Voidhash for at most 2 s. An unreachable or slow backend
leaves the events on disk and reports them as `pending`; delivery carries on in the background,
and `pendingTransactionCount()` reports the receipts still waiting. One flush sends at most 10
batches of events; the 5-second flush sends the rest. A server's `Retry-After` is honoured even by
`flush()`.

Code the system stops as soon as it returns, such as a background task or an App Intent, calls
`flushBeforeExit()` instead. It sends the whole queue, for up to 5 seconds by default, and
returns how many events, person changes and receipts are left for the next launch.

Every event records the app version and build, OS version, locale and time zone of the moment it
was captured, so an event sent after an app update still counts towards the release it happened
in.

Lifecycle events (`$app_installed`, `$app_updated`, `$app_opened`, `$app_backgrounded`,
`$app_became_active`, `$app_crashed`, `$sign_out`) are captured automatically. `$app_opened` marks the process's
first foreground: an app that iOS launches in the background, for a silent push or a background
fetch, reports it when the user first brings the app up, not at launch. `automaticLifecycleEvents = false`
turns off only these events: the SDK still observes the app entering and leaving the foreground to
recover, write its queues through and flush them.

`$app_crashed` comes from the crash reports iOS delivers through MetricKit at a later launch, with
`crash_kind` and the `$app_version` the report names. The SDK installs no signal or exception
handler. It subscribes once the client has started and the app is in the foreground, and only on iOS.
With `options.crashReports = true` the event also carries the crashed thread's stack, as binary image
UUIDs and offsets, and goes to the person who used that version when it crashed, or to nobody when
that isn't known. Voidhash groups such crashes into issues; without the option it reads nothing else
from a report.

Report an error your app handled with `captureError`, which never throws or blocks:

```swift
do {
    try await syncHabits()
} catch {
    voidhash.captureError(error, properties: ["source": "sync"])
}
```

It sends the error's type and description, the place of the call and up to three underlying errors,
without credentials, email addresses and similar text. An error that repeats is sent five times and
then once a minute, with a count of those left out. See
[Track errors and crashes](https://voidhash.com/docs/guides/error-tracking).

Pass the token from your app delegate after APNs registration. Voidhash uses the app's signing
profile to select sandbox or production. Registration follows the current identity across identify,
reset and sign-out. Failed requests retry in the background and across launches.

```swift
let token = deviceToken.map { String(format: "%02x", $0) }.joined()
await voidhash.registerPushToken(token, provider: .apns)
```

For Firebase or Expo, pass the token string with `.fcm` or `.expo`. Call
`await voidhash.unregisterPushToken()` to stop deliveries to this device.

Topics are what your app's push notifications can be about, such as offers or reminders. Read them
for a notification settings screen, and change a choice:

```swift
let topics = try await voidhash.getTopics() // id, name, description and isSubscribed
await voidhash.setTopic(topics[0].id, subscribed: false)
```

The choice belongs to the current user and is stored on the device first: one made offline shows at
once and is sent when Voidhash can be reached, also after a relaunch. While offline, `getTopics()`
answers with the topics last read and throws only when there are none.

An inbox keeps messages inside your app, so people find them later, also when they turned push
notifications off. Send one with `saveToInbox`. The SDK gives you the messages and you draw the list:

```swift
for await messages in voidhash.inbox.messages() { self.messages = messages }
for await count in voidhash.inbox.unreadCount() { unread = count }

await voidhash.inbox.markRead(message.id)
await voidhash.inbox.delete(message.id)
```

Messages are kept on the device for the current user and removed when they sign out. A change made
offline shows at once and is sent when Voidhash can be reached, also after a restart. An app that
doesn't use the inbox makes no request for it.

Without [signed identity](https://voidhash.com/docs/guides/signed-identity), anyone who knows a user's
ID can read their messages, so don't send secrets. See
[Add an inbox to your app](https://voidhash.com/docs/guides/inbox).

Pass what your `UNUserNotificationCenterDelegate` hears to the SDK, which ignores notifications
Voidhash did not send:

```swift
nonisolated func userNotificationCenter(
    _ center: UNUserNotificationCenter, didReceive response: UNNotificationResponse,
    withCompletionHandler completionHandler: @escaping () -> Void
) {
    VoidhashPush.didReceive(response)
    completionHandler()
}

nonisolated func userNotificationCenter(
    _ center: UNUserNotificationCenter, willPresent notification: UNNotification,
    withCompletionHandler completionHandler: @escaping (UNNotificationPresentationOptions) -> Void
) {
    if VoidhashPush.willPresent(notification, withCompletionHandler: completionHandler) { return }
    completionHandler([.banner, .sound])  // Your other notifications.
}
```

The SDK never takes over your delegate unless you ask it to. An app without one can call
`VoidhashPush.installDelegate()` before it finishes launching; a delegate set before keeps hearing
about every tap. Then use `voidhash.push`:

```swift
let permission = await voidhash.push.requestPermission(openSettingsIfDenied: true)
voidhash.push.setForegroundHandler { message in message.url == nil ? .show : .hide }
await voidhash.push.setEnabled(false)  // The app's own switch, kept until you turn it on.
await voidhash.push.setBadgeCount(0)

for await opened in voidhash.push.opened() {
    print(opened.id, opened.url ?? "", opened.launchedApp)
}
```

Each tap reaches the app once, the one that started it however late you listen, and records
`$push_opened` with its `push_notification_send_id`. An app that also calls
`trackPushOpened(userInfo:)` does not count twice. When a button was pressed, `opened.actionId` is its
id and `opened.url` its address.

Images, buttons and reporting deliveries need a Notification Service Extension. Add the target in
Xcode, link the `VoidhashNotificationService` product to it, which holds none of the SDK's other code,
and make its class:

```swift
import VoidhashNotificationService

final class NotificationService: VoidhashNotificationService {}
```

To report deliveries and raise the badge, give the app and the extension the same App Group: pass it
as `options.appGroup` and put it in the extension's Info.plist as `VoidhashAppGroup`. The text always
shows, also when the image is slow, larger than 10 MB or no image. Without analytics consent no
delivery is reported.

Automatic screen tracking records a `$screen` event when a view controller of your app appears. By
default a controller belongs to your app when its class is defined in the app's main bundle. That
rule misses controllers defined in an embedded dynamic framework, such as a feature module, and
counts controllers of a statically linked library as your own. Set
`options.screenTracking.isAppScreenClass` to decide yourself; `mapScreen` renames or drops a screen
afterwards. A SwiftUI view marked with `.voidhashScreen(_:)` replaces its hosting controller,
including an app-defined `UIHostingController` subclass, as the screen.

### Groups

Put the end user in a group, such as the company or workspace they use your app as part of, and
every later event carries it in `$groups`:

```swift
await voidhash.setGroups([
    "company": VoidhashGroup(id: "acme", properties: ["name": .string("Acme")]),
    "team": "design",
])
print(await voidhash.groups) // ["company": "acme", "team": "design"]
await voidhash.resetGroups()
```

`setGroups` replaces every group the end user belongs to, so call it with all of them wherever your
app learns them, as often as that happens. A type you leave out is left, without an event, and an
empty dictionary behaves like `resetGroups()`. It sends a `$groupidentify` for a type only when its
id changed or its properties differ from the ones it last sent, so a repeated call sends and stores
nothing. A `$groupidentify` that could not be recorded for lack of analytics consent is sent by the
next call that can.

`group(type:key:properties:)` sets the group of one type and leaves the others:

```swift
await voidhash.group(type: "company", key: "acme", properties: ["name": .string("Acme")])
```

A group type is a lower-case letter followed by up to 63 lower-case letters, digits or
underscores; a key, or a `VoidhashGroup`'s `id`, has 1 to 256 characters. Anything else is
ignored with a warning. The end user
belongs to one group of each type. `group` sends a `$groupidentify` with the group's properties
(strings, numbers or booleans) when you pass some or when the group of that type changed. Groups are
stored with the distinct id, kept by `identify` and cleared by `signOut()` and `reset()`, and are
described to Voidhash whatever the analytics consent (see Consent); an event
keeps the groups it was captured under while it waits in the queue, and a group the event names in
its own `$groups` wins for its type.

### Consent

Record every answer of your consent dialog with one call. It changes only the choices it names.

```swift
// Accept all
try await voidhash.setConsent(ConsentChoices(
    analytics: .granted, adAttribution: .granted,
    adDataSharing: .granted, adPersonalization: .granted
))

// Reject all
try await voidhash.setConsent(ConsentChoices(
    analytics: .denied, adAttribution: .denied,
    adDataSharing: .denied, adPersonalization: .denied
))

print(voidhash.consent)   // every choice: .granted, .denied or .pending
```

`analytics` and `adAttribution` belong to the device and stay through sign-in and sign-out. The
others belong to the person: they go with a visitor into the user they sign in as, and read `.pending`
for another user, after `signOut()` or `reset()`, after a reinstall, and for an answer given on
another device. Voidhash keeps the person's stored answers in each case.

A fifth choice, `refundData`, also belongs to the person: whether the App Store may be told about a
purchase when they ask it for a refund. It does not need analytics consent. A refusal is final;
without an answer, the project's setting decides. See
<https://voidhash.com/docs/guides/refund-requests>.

`setAnalyticsConsent`, `setAdAttributionConsent`, `setAdDataSharing` and `setAdPersonalization` are
older alternatives that record one choice each and keep working.

Analytics consent covers what the SDK observes about the person, not what your app says about them. While
consent is `denied` or `pending`, the SDK collects no analytics: custom events, screens, lifecycle
events and flow events are dropped without being queued, written to disk or sent, no
analytics session is kept, and installs are not attributed unless the app asked about that
[separately](#install-attribution). Withdrawing consent also discards what
was collected and not sent yet, including a batch already on its way. Granting it collects from
then on; nothing dropped meanwhile is sent later. A launch without consent leaves
`$app_installed` and `$app_updated` to the first launch, or the moment, consent is granted; at
that moment they are recorded before any held event, at the time of the earliest one.

Purchases, restores, entitlements, `identify` (which still sends the email and name you pass),
person attributes, groups, feature flags and flows work the same whatever the consent, so flags
and cohorts that target on attributes or groups behave the same for someone who declined. Person
attributes are queued and sent as with consent, and withdrawing it keeps the ones still queued.
Without consent a group's `$groupidentify` is not queued: it goes out at once in a request of its
own, carrying only the group, its properties and the distinct id, with no session and no device
properties. It is not stored or retried, and `setGroups` sends it again on its next call if the
request failed. Requests to Voidhash carry the
consent, so the backend records no flow exposure for them either, and reading a flag counts them
in no A/B test; revenue reporting is unaffected, while impression-based metrics, such as paywall conversion, count only users who
granted consent.

`options.analyticsConsent` sets the consent at launch and defaults to `.granted`. A decision passed
to `setConsent` is stored on the device and takes precedence over the option on later
launches; `reset()` and `signOut()` keep it. Skipped analytics are reported once per period without
consent through `onDiagnostic`, as `ANALYTICS_CONSENT_DENIED` with the `consent` kind.

With `options.analyticsWhilePending = .buffer`, events that happen while consent is `pending` are
not dropped but held in memory with the time they happened: custom events, screens, lifecycle
events and flow events. Nothing is written to disk or sent. When
consent becomes `granted` they are recorded in order, each at its own time, under the identity,
groups and session in effect at that moment; when it becomes `denied` they are discarded. At most
100 events are held, the oldest dropped first and reported as `ANALYTICS_EVENT_DROPPED`, and they
do not survive the process; a client configured again takes them over. `$sign_out` is not held,
person traits and group descriptions are sent without waiting for the decision, and `denied` holds
nothing.

With `options.grantConsentOnIdentify = true`, signing in counts as the consent, for apps whose
terms of sign-in cover analytics. `identify` while consent is `pending` grants it first, so held
events are recorded under the anonymous id the identify then links to the person. `denied` is
never overridden. Such a grant lasts as long as the sign-in: `signOut()` and `reset()` record
`$sign_out`, send the queued events (waiting at most 2 s, as `flush()` does) and return consent to
`pending`, which drops whatever was not sent. The grant is stored as
implied, so this also holds after a relaunch. Any `analytics` answer replaces it with the
end user's own decision, which sign-out keeps.

### Ad data sharing

Granting `adDataSharing` records that the end user agreed to you sharing their purchases with ad platforms, as the
person trait `$ad_data_sharing`. Unlike other person attributes it needs analytics consent, given before or in the same
call: without it `setConsent` records the rest and throws a `VoidhashConsentError` that lists it in `choices`. Withdrawing
analytics consent also takes an agreement that is still queued out of the queue, and granting it again does not bring it back.
Denying it takes it back: analytics consent neither blocks nor discards that. It is stored on the
device and retried until Voidhash has written it, or for 48 hours while Voidhash has no such person, and
it records no analytics. Setting the trait to `false` as a person attribute does the same. Agreeing
again drops a revocation still queued; when that revocation is on its way to Voidhash at that moment,
the agreement is sent right after it. Declining analytics does not take it back by itself, so when
someone rejects everything, deny every choice. `adPersonalization` (`$ad_personalization`) follows
the same rules.

### IAB TCF v2 consent

Set `options.tcfConsent = true` to follow your consent management platform (CMP) in
`UserDefaults.standard`. This option is off by default. Voidhash is not a registered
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

### Install attribution

On a new install the SDK asks Apple Ads which campaign brought the end user. It also checks
campaign links you forward. The read runs in the background. The SDK caches project measurement
settings, skips disabled sources and gives the first settings request up to two seconds before
using defaults. A temporary Apple failure leaves the read for a later launch, up to ten attempts.
To disable install measurement, set `options.installAttribution = false`.

Attribution follows analytics consent until you set it separately. A runtime choice persists across
launches, reset and sign-out, and takes precedence over the launch option.

```swift
// Before configuring the client
options.adAttributionConsent = .pending

// When the user agrees
try await voidhash.setConsent(ConsentChoices(adAttribution: .granted))
let answer = await voidhash.getAttribution(timeoutMs: 3000)
for await update in voidhash.attributionUpdates() {
    // The server can supply a campaign name or change the credited source.
}
```

A timeout returns `.pending`. Without permission, the result is `.unavailable` with reason
`"consent"`. With permission, clicks in the previous 30 days take priority over views in the
previous day. The latest eligible touch wins. No eligible answer on iOS means `.unavailable`.
The SDK records the winning campaign as initial and latest person traits and sends
`$app_install` with a device-local installation ID excluded from backup. An existing install
sends only `$app_install_update`. Updates also report changes in app version, evidence, identifiers
or tracking permission, including changes in Settings on return to the foreground.

With analytics denied, only the install reports and campaign traits go out as measurement events.
Each travels separately without session, group or custom event properties. Withdrawing
attribution consent cancels reads, discards pending measurement and clears the local result and
ad identifiers. If Voidhash already received the install, the SDK sends one withdrawal containing
only the install ID and a revocation flag. It retries across launches. A new grant cancels a
pending withdrawal and sends a full update for that install.

### Tracking permission and conversion values

Apple Ads attribution needs no ATT prompt. With attribution consent the SDK reads IDFV and,
when the Meta SDK is present, its anonymous app ID. IDFA additionally requires
`options.collectAdvertisingId = true` and an authorized ATT status. The SDK does not link AdSupport
by default. Add a nonempty `NSUserTrackingUsageDescription` in your app's Info.plist before asking.

```swift
if voidhash.trackingAuthorizationStatus == .notDetermined {
    let status = try await voidhash.requestTrackingAuthorization()
}
```

A missing purpose string throws `TRACKING_USAGE_DESCRIPTION_MISSING` without opening a prompt.
Apple conversion updates require both attribution consent and project enablement. To disable them
in your app, set `options.conversionValues = false`. Project rules match captured events and
purchase outcomes, optionally with a minimum amount in currency minor units. The default steps
are install, onboarding completion, trial and purchase. To request an update yourself, call
`await voidhash.updateConversionValue(fine: 10, coarse: .low, lockWindow: false)`. Values only
rise within each window. Fine values range from 0 to 63 and apply only in the first two days.
The next windows run through day seven and day 35. A lock ends that window early.

On iOS 18 and later, an AdAttributionKit ad that brings someone back has a value of its own. The SDK
reads the ad's tag from the link that opens the app and applies the same project rules to it, in
windows that begin with that open. The install's value stays as it is. To set it yourself, call
`await voidhash.updateConversionValue(fine: 20, coarse: .medium, target: .reengagement)`. It goes to
the last such ad unless you pass a `tag`. Before iOS 18.4, Apple always updates the last one.

### Deep links

Forward links from a scene delegate with `await voidhash.handleDeepLink(url)` or
`await voidhash.handleDeepLink(userActivity)`. In SwiftUI, attach
`.voidhashDeepLinks(voidhash)` to your root view. The modifier uses `onOpenURL` and leaves
your router in place. Set `options.automaticDeepLinks = false` for manual forwarding only.
The SDK ignores repeat opens of the same URL within two seconds.

```swift
for await link in voidhash.deepLinks() {
    // Route using link.path, link.params and link.data.
}
```

The first listener receives earlier opens once. With attribution consent, the first link of a
new install's first session can provide custom product page evidence. Configure Associated Domains
for your project's link hosts to resolve `/l/{code}` and claim `/o/{token}` universal links.
After installing from the App Store, the user can tap **Open the app** on the original page to
claim a deferred destination. The SDK sends only the short link's canonical route or the claim
token. Analytics records the host and path without the query string, and includes campaign fields
only with attribution consent.

`link.reengagement` is set when the link brought back someone who already had the app. It holds the
`campaign` and `creditedUntil`. What the person buys until then is credited to the link, apart from
their install. It needs attribution consent. A short link opened offline is credited once the device
is online again and has no `reengagement`.

### Share content

`createLink` makes a short link of the current person to a place in your app. It opens your app when
installed. Anyone else goes to the store, and their first launch gets the same path and data through
`deepLinks()`.

```swift
do {
    let link = try await voidhash.createLink(
        path: "/recipes/42",
        data: ["recipeId": "42"],
        campaign: "recipe_share",
        preview: LinkPreview(
            title: "Fluffy pancakes", imageUrl: "https://example.com/pancakes.jpg"))
    share(link.url)
} catch let error as VoidhashLinkError where error.reason == .offline {
    showOfflineMessage()
}
```

The same content always gives the same person the same link, also after they sign in. Creating a link
needs the network. Everything in `data` can be read by whoever has the link.

### Reward referrals

A [referral program](https://voidhash.com/docs/guides/referrals) rewards people for inviting friends.
`getReferral` reads what the current person shares, the same every time, and their own rewards:

```swift
let referral = try await voidhash.getReferral(program: "friends")
share("\(referral.url) (code \(referral.code))")
```

Ask new people for a friend's code before the paywall: only what they do after joining earns the
rewards. Links often do not survive an install from the App Store, so share the code too.

```swift
do {
    let answer = try await voidhash.applyReferralCode("K7M-2RT-9XF")
    if answer != .applied { showWhy(answer) }
} catch let error as VoidhashReferralError {
    showTryAgain(isOffline: error.reason == .offline)
}
```

A code that does not count is an answer: `unknown`, `ownCode`, `alreadyReferred` or `notNew`. Both
calls need the network, and `getReferral` throws with the reason `programNotFound` while the program
is off.

### Redeem a web purchase

Someone who paid through your own Stripe checkout on the web gets the purchase in your app without an
account. Your server makes a one-time link; the SDK redeems it when it opens your app:

```swift
for await result in voidhash.redemptions() {
    switch result {
    case .redeemed(_, let answers): showWelcome(answers)
    case .expired(let maskedEmail): showExpired(maskedEmail)
    case .belongsToAnotherPerson: showSignIn()
    case .alreadyRedeemed, .invalid: showLinkProblem()
    }
}

// An address from a scanned code. Links that open the app need no call.
let result = try await voidhash.redeem(scannedUrl)
```

See [Redeem web purchases](https://voidhash.com/docs/guides/redeem-web-purchases) for the setup.

### Ad revenue and event defaults

```swift
await voidhash.setEventProperties(["plan": .string("free")])
await voidhash.trackAdRevenue(AdRevenue(
    adNetwork: "example", revenueMicros: 12500, currency: "USD",
    adUnitId: "home", format: "banner", precision: .estimated))
await voidhash.unsetEventProperty("plan")
await voidhash.clearEventProperties()
```

These calls require analytics consent. Revenue is an integer in millionths of the ISO 4217
currency unit. Event defaults survive relaunch and clear on reset. An event's own values win.
Names beginning with `$` are reserved. `setEventProperties(_:once:)` with `once: true` keeps the value
of a property that already has one.

### Edit events, earlier events and timers

```swift
options.beforeSend = { event in
    guard event.name != "debug_menu_opened" else { return nil }
    var event = event
    event.properties["email"] = nil
    return event
}

await voidhash.capture("workout_finished", properties: ["minutes": .number(45)], timestamp: finishedAt)

let timer = voidhash.startTimer("onboarding_finished")
await timer.capture(["steps": .number(4)])  // adds `$duration` in milliseconds; or timer.cancel()
```

`beforeSend` runs on a background queue for every analytics event, in order, before it is stored:
yours, screens, app lifecycle, crashes, links, notifications, ad revenue and what flows report. It
never sees purchases, entitlements, `identify`, person attributes, groups, consent or install
measurement. A `timestamp` in the future becomes now, and Voidhash stores an event at most 24 hours
before it arrives. A timer counts time in the background and doesn't survive the process.

`voidhash types generate` can write a function for each event your app has sent, so that
`await voidhash.capture(.checkoutStarted(plan: "yearly"))` fails to compile when it is mistyped.

## Flows

The SDK renders flows with UIKit’s own views.

In Studio, choose **Preview on Device**. In a debug build with the project's test key, hold two
fingers down for two seconds and enter the code in Studio. To open the panel from an internal
testing menu, use `try await voidhash.presentPreview()`. You can [try different builds](https://voidhash.com/docs/help/flows/build-and-deploy#try-a-build-on-a-device)
without deploying them. Purchases, restores, permissions and app actions are simulated.

```swift
import Voidhash

let voidhash = Voidhash.configure(publishableKey: "vh_pk_…")

do {
    let result = try await voidhash.presentFlow(
        location: "onboarding",
        input: ["firstName": "Ada", "credits": 3],
        actions: [
            "pickGoal": { arguments in
                let goal = await pickGoal(startingFrom: arguments["current"]?.stringValue)
                return ["goal": .string(goal)]
            }
        ])
    switch result.outcome {
    case FlowResult.purchased: …   // a purchase ended the flow; result.productId is its slug
    case FlowResult.restored: …    // a restore gave the person access and ended the flow
    case FlowResult.dismissed: …   // closed by the user or dismissFlow()
    default: …                     // the outcome the flow finished with, such as "completed"
    }
    let goal = result.output["goal"]?.stringValue
} catch let error as FlowError {
    …                              // nothing was shown, see below
}
```

A **location** is a spot in your app where a flow is shown. Your code names the location by its
slug; which flow shows there is decided in Voidhash and changes without an app release.

**Inputs, outputs and outcomes.** `input` passes values to the flow by name; an input you do not
pass keeps its default. Values are strings, numbers or booleans (`FlowValue`), which literals
convert to. However the flow ends, `presentFlow` returns a `FlowResult`:

- `outcome` is `FlowResult.purchased`, `FlowResult.restored`, `FlowResult.dismissed`, or the
  outcome the flow finished with, such as `"completed"`.
- `output` holds the flow's outputs by name, whichever way it ended. An answer nobody gave is left
  out: one that was skipped or left empty, or on a screen the user closed or went back from.
- `productId` is the product bought when the outcome is `purchased`.

`updateFlowInput(["credits": 5])` changes inputs of the flow on screen; it does nothing when no
flow is shown.

**Text inputs.** A flow can ask for a name, email address or code. Its
text inputs use the system keyboard, with the keyboard type, return key, autocorrection and
autofill suggestions their designer chose, and the flow's content moves above the keyboard.
What was typed reaches your app only as outputs of the flow, and Voidhash only through an action
the flow's designer added.

**App actions.** A flow can call functions of your app. Pass a handler per action in `actions`:
it receives the call's arguments by name and returns the reply by name. When a handler throws,
or the flow calls an action you passed no handler for, the call fails in the flow, which carries
on with what its designer chose for that case; a debug build also reports the missing handler
through `onWarning`. A handler still running when the flow ends is cancelled.

**Revisions.** The inputs, outputs, outcomes and actions of a location are its interface, and
every change to it makes a new revision. Tell the SDK which revision your app was built against
and it is only shown flows that app can run: pass `revision:` to `presentFlow`, or set
`options.flowRevisions = ["onboarding": 3]`, which preloading uses as well. An app that names
none counts as revision 0 and is shown flows that call no app action and finish only as
`completed`.

**Typed locations.** The Voidhash CLI can generate Swift types for a location: its input, output,
outcome and actions, and a `FlowLocation` carrying the slug and the revision. Present it with
`presentFlow(_:input:actions:)`, which returns a `TypedFlowResult` in those types:

```swift
let result = try await voidhash.presentFlow(
    OnboardingFlow.location,
    input: OnboardingFlow.Input(firstName: "Ada", credits: 3),
    actions: OnboardingFlow.Actions(pickGoal: { current in await pickGoal(startingFrom: current) }))
if let goal = result.output.goal { save(goal) }
```

`presentFlow` returns once the flow has ended and left the screen, so you can present your next
screen as soon as it returns.

Link a renderer that supports package version 19, flags 1 and the features your flow uses.
Custom logic requires guest version 5. The SDK verifies the build and its signed assignment
for this installation, person and location. Only flows with products or offers need a store
connection. To sell, connect the store and check your product and offer mappings.

The images a flow shows are kept on the device too, up to 64 MB of them, the ones shown longest
ago making room for new ones. Loading a flow's package, for a presentation or a preload, fetches
the images the package lists in the background, and an image downloaded while a flow is on screen
is kept as well. A flow shown again, or preloaded, therefore has its backgrounds, product art and
icons when the host serving them is down or the device is offline. An image that cannot be
fetched never keeps a flow from showing; it is fetched again the next time it is needed. The
images belong to the Voidhash app, not to a person: `reset()` and `signOut()` leave them in place.
A kept image is not downloaded again, so upload changed artwork as a new asset rather than
replacing the content behind a URL.

Only PNG, JPEG, WebP and GIF images are kept. A page served where an image was asked for, by a
proxy or a failing host, is not, and an image that turns out not to decode is dropped again, so
neither keeps a flow from getting the real image later. Fetching ahead is sparing: once per
package while the app runs, at most half of the 64 MB at a time, never at the expense of an
image another flow of the same run needs, and not at all on cellular, on a personal hotspot or
in Low Data Mode. A flow on screen always downloads the images it is missing, on any connection.

A flow has 15 seconds from the `presentFlow` call to be ready to show: resolving the location,
downloading the package and waiting for a flow already on screen to leave. When that takes
longer, nothing is shown, then or later, and `presentFlow` throws `FlowError.unavailable`, so a
flow never appears over whatever the user has moved on to. The download carries on, and the
next presentation of the location finds the package on the device. Preload the locations you
show early with `options.preloadLocations`. Once the flow is on its way to the screen, no time
limit applies.

The flow is presented full screen from the top view controller of the key window, also while the
app is not active yet: at launch, or under a system alert. Pass a view controller to
`presentFlow(location:from:)` to present from that one instead; it has to be on screen and not
presenting anything itself. Presenting a flow while another is on screen closes that one first.

`dismissFlow()` closes the flow and returns once it is off the screen. Called while the flow is
still loading, it keeps the flow from being shown. Cancelling the task that awaits `presentFlow`
does the same. In both cases `presentFlow` returns the outcome `dismissed`, as it does when your app dismisses
the flow's view controller itself, for example by dismissing everything its root view controller
presents.

A flow that has to wait for the network shows a loading screen 0.4 s after `presentFlow`, at least
long enough to be read, until the flow takes its place: a spinner VoiceOver announces and a close
button, on the system background. A flow already on the device appears before then, without it.
Closing it, or the VoiceOver escape gesture, ends the presentation as `dismissed` with
`FlowResult.wasShown` `false`, which a flow the end user closed has `true`; it is reported as
`$paywall_load_cancelled` (`cancelledBy: "end_user"`) once an answer named the flow. Set `loading`
on a `FlowViewRenderer` you pass as `options.flowRenderer` to `.custom { cancel in … }` for a
`UIView` of your own, or to `.none` to keep your screen until the flow is ready.

A flow screen that gives the end user no way to leave without buying (no close or finish action on
it or on a screen it leads to) gets the SDK's own close button, the loading screen's, in the top
trailing corner of the safe area above the flow, light or dark by what the flow draws behind it.
VoiceOver reads it as "Close", first. Pressing it asks the flow to close as a platform dismissal
does (`requestClose`): a close attempt the design sets still shows first, otherwise the flow ends
as `dismissed` and is reported as `$paywall_dismissed` with `reason: close`; while a purchase or
restore runs it does nothing. A second press within a second of the first asks nothing, so a
quick double tap never skips the close attempt. The answer's `flowPackage.screensWithoutExit` lists those screens,
decided when the flow is built, so a cached flow carries them; it is empty
for a flow marked in Studio as one that can't be closed. In such a flow the escape gesture goes back
a screen and does nothing on the first; its own steps, `dismissFlow()`, a withdrawal or a failure end
it. Absent values also count as empty. A custom `FlowPresenting` is told through
`showFallbackClose(_:locationSlug:)`, once before `show(locationSlug:package:flowPackage:onBridgeEvent:onDismiss:onFailure:)`
for the first screen and again whenever the flow moves to a screen that changes it; the default
does nothing. A control of its own sends `requestClose` once per press the flow answered. VoiceOver announces the flow's own messages, such as a failed purchase or a restore
that found nothing, as they appear.

Show your own screen if a flow, price or verification key is missing, or verification fails.
A flow the SDK has loaded or preloaded shows offline for up to seven days after Voidhash last
assigned it. The device’s clock doesn’t matter. If a newly deployed build can’t be downloaded, the
build shown before it stays available for as long as its own assignment is valid. Once the
device learns of a withdrawal, it permanently blocks that build and identical rebuilds. A flow on
screen from that build ends:
`presentFlow` throws `FlowError.unavailable`, after a purchase or restore under way was answered.

Each assignment is signed for one installation. `voidhash location bundle` can’t create an
offline bundle, and the SDK rejects bundled copies. Signing in or out discards earlier results.
Ignore old callbacks and request the flow again for the current person.

Choosing a plan doesn’t confirm payment. Require a separate confirmation. If payment is
pending, wait for the updated entitlement.

Shutting the client down, which configuring the SDK again does to the client it replaces, ends
its flows too: a flow on screen is closed and its `presentFlow` returns the outcome `dismissed`,
and one that is still loading is not shown and throws `.disabled`. `dismissFlow()` on that client still
waits for the flow to leave the screen.

A flow that could not be shown is not an outcome: `presentFlow` throws a `FlowError`, which says
why nothing was shown: `.notAssigned` when nothing is published for the
location, `.unavailable` when it was never downloaded and the backend cannot be reached, or it
was not ready within 15 seconds,
`.rendererMissing` when the renderer is missing from the installed package, `.unsupportedPackage` when the flow needs
a newer SDK, `.productsUnavailable(missing:lookupError:)` (code `FLOW_PRODUCTS_UNAVAILABLE`) when
the App Store has none of the products the flow sells,
`.presentationFailed` when there is nothing to present from or the flow can no longer
be drawn, and `.disabled` for a disabled or shut-down client.

The SDK looks up the products a flow sells while the flow loads. When the App Store has none of them
(in development mode, when the simulated store sells none), `missing` and `onWarning` name them: show
your fallback screen, and give each product the flow sells its App Store product. A flow that is
ready waits at most a second for the App Store. While the App Store is slow or can't be reached, or
has only some of the products, the flow is shown with those prices missing, and they appear once the
App Store answers. A flow that sells nothing is not looked up.

**Actions and permissions.** Flows can open links, set person attributes, and request notification
or tracking permission by default. The SDK asks only when the flow reaches a permission action.
For tracking, provide a non-empty `NSUserTrackingUsageDescription` in `Info.plist`. Without one
the flow takes the unavailable path. Custom `flowPermissionHandlers` override the system defaults.
Use `flowCapabilities` to restrict these actions.

Links open only when someone presses them while the flow is in front. The HTTPS, `mailto:` and
`tel:` addresses written in the flow open without any setup in your app. An HTTPS address a flow
works out while it runs opens only on an origin you list in the `VoidhashFlowLinkOrigins` string
array in `Info.plist`. Each origin must match exactly. To keep flows from opening links at all,
leave `links` out of `flowCapabilities`.

**Analytics.** Each presentation that resolved to a flow package reports exactly one first event,
with `loadDurationMs` (from the `presentFlow` call; every event about the flow also carries
`packageSource`, `network` or `cache`, once its build is loaded): `$paywall_viewed` when
the flow runtime reports its first configured frame, with the screen it opened on
(`flow_screen_index`, `flow_screen_name`), or, before that, `$paywall_load_failed` (`reason`:
`package_download_failed`, `package_integrity_failed`, `package_unsupported`, `render_failed`,
`products_unavailable` (the store has no price for a product the flow sells), `timeout` or `other`; a runtime
that cannot be downloaded or started is reported as `render_failed`) or `$paywall_load_cancelled` (`cancelledBy`: `app`, or
`end_user` with a presenter whose `endUserCanDismiss` is true). A viewed flow then reports one
ending, unless the process ends first: `$paywall_completed` (`completion`: `end_step`, or
`purchase` or `restore` when it ends the flow) or `$paywall_dismissed` (`reason`: `close`, `app`,
`error`, or `system` with such a presenter). A flow that ends before its runtime reported the view
is never reported as viewed.

With the linked renderer the flow is presented full screen, and the end user leaves it only
through the flow itself or the SDK's close button, both reported as `close`, so a flow the SDK did not close, taken off the screen by the app or the
system, is reported as `app`: `cancelledBy: app` before its view, `reason: app` after it. `system`
and `end_user` are reported only by a custom presenter whose `endUserCanDismiss` is true. A
presentation that never got a flow to show (`.notAssigned`, `.rendererMissing`, `.disabled`, or
`.unavailable` with nothing cached and the backend unreachable) reports nothing. A retry is a
presentation of its own.

When an A/B test chose the flow, the person is counted in the test when the SDK presents it or
hands it to the app: the first event of every presentation of that answer carries the answer's
exposure token, and so does `$paywall_handed_off`, which `getFlow` and `getFlowState` record
on every call that returns such an answer, also a call made only to see what is assigned.
Preloading and the SDK's own refreshes count nobody and report nothing. `resolveFlowConfig`
caches nothing and reports nothing; the backend counts the person when it answers.

These events, the hand-off, the events a flow tracks and the `$screen` recorded for each screen it
shows carry `paywallLocationId`, `paywallShowingId`, `paywallId`, `paywallReleaseId` and
`paywall_location` (the location's slug). They are queued like every event, so one reported offline
is sent later, once, and they follow analytics consent. A flow presented by your own presenter
reports only the hand-off. The exposure token itself never reaches the app: it is not part of the
answer's JSON, description or logs.

A purchase started from a flow is reported with the paywall it was made on, so its revenue, and
the revenue of its renewals, is credited to the location, paywall, release and experiment variant
in Voidhash analytics. Purchases made outside a flow and restores are not credited to a paywall,
and neither is an Ask to Buy purchase approved after the flow closed.

**Saved answers.** The SDK saves a flow's answers on the device for each person and flow, for 90
days after the last change. Presenting the flow again starts on the first screen with those answers
and the inputs your app passes now. Finishing the flow clears its answers, and so does a purchase or
restore that ends it. Someone who signs in while a flow is open keeps their answers. After a
sign-out, or when another person signs in, the flow starts without them.

A purchase started from a flow runs through `purchase(_:options:)`, with the offer the flow names or
the automatic price, so it is synced and finished the
same way. Once the App Store returns it as purchased, the flow ends or goes on as designed, also while
its receipt still waits to be sent. It is made for whoever is signed in when they press Buy, also when they
signed in while the flow was open. A purchase that waits for approval leaves the flow on screen, and
the product can be bought again. Flows name products by slug. In observer mode a purchase is refused and the flow shows it as failed
(`READ_ONLY_PURCHASE_NOT_ALLOWED` is reported through `onWarning`). A cancelled or failed purchase
leaves the flow on screen.

A restore started from a flow ends it as `restored` when the person has access afterwards, also
when that access arrives a few seconds after the App Store answered. A restore that finds nothing,
because the App Store had nothing to restore or Voidhash accepted what was restored and the person
still has no active access, keeps the flow on screen, which tells the person no purchases were
found; the flow's logic sees a failed restore with the reason `nothing-to-restore`, and
`presentFlow` keeps waiting. A restore that could not be completed is an ordinary failed restore.
`restorePurchases()` called by your app is unaffected.

## App Store privacy details

`VoidhashCore` ships a privacy manifest (`PrivacyInfo.xcprivacy`), which Xcode includes in your
app's privacy report. The SDK uses `UserDefaults` (CA92.1) for local state, system boot time
(35F9.1) for elapsed time, and file timestamps (C617.1) to distinguish new installs from updates.
It declares no tracking, because the SDK does none by default. If your app turns on
`collectAdvertisingId`, or sends its users' data to ad networks through Voidhash, decide whether
that is tracking as Apple defines it, and declare it in your app's own manifest. Apple then needs at
least one tracking domain, and iOS blocks requests to it without ATT authorization, so never name the
host that serves purchases and entitlements.

The SDK can collect the following data linked to the user.

- User and device identifiers include the distinct ID, install ID, push token, IDFV and optional
  advertising identifiers described in [Install attribution](#install-attribution).
- Email address and name are used for app functionality when passed to `identify`.
- Purchase history and product interactions support purchases, analytics, campaign measurement
  and personalization according to your configuration.
- Advertising data includes campaign and click identifiers, Apple Ads evidence, ATT status and
  ad impression revenue. Device details include model, OS version, locale, time zone and screen size.
- Crash data: that the app crashed and in which version, for analytics. No crash logs are sent.
- Coarse location: Voidhash derives an approximate, city-level location from the address of
  analytics requests, for analytics. No device location API is used.

Declare anything else you send through the SDK, such as person attributes or event properties
that hold personal data, in your app's own privacy details.

## Migrating to the billing API

The billing API is a clean break; each change is a compile error to fix:

- `VoidhashProduct`: `id` is now the slug (`Identifiable`); use `storeProductId` for the App Store
  product id and `productId` for the Voidhash one. `displayPrice`, `price` and `currency` are
  `price.formatted`, `price.amount` (a `Decimal`) and `price.currencyCode`; `interval` is
  `subscription?.period`; the StoreKit type string is `appStore?.productType`; `productType` is
  `type`; `providerProductId` is gone.
- `purchase(product:offerId:)` is `purchase(_:options:)`, with `options.offer = .id("offer-id")`
  for an offer, where a promotional offer's id is its Studio offer id (its App Store offer
  identifier also resolves), and returns a `VoidhashPurchaseResult`: a cancelled sheet and a pending purchase
  are results, no longer `USER_CANCELLED` and `PURCHASE_PENDING` errors; `.completed` and
  `.deferred` are `.purchased(transaction:synced:)`. `purchase(productSlug:)` is gone: load the
  product with `getProducts(slugs:)`.
- `restorePurchases()` returns the person.
- `presentCodeRedemptionSheet()` is `presentCodeRedemption()`; `showManageSubscriptions()` takes
  an optional product.
- `VoidhashTransaction` is the transaction as the App Store reports it (`id`, `originalId`,
  `productSlug`, `storeProductId`, dates as `Date`, `appStore` part); `PurchaseOutcome` and
  `VoidhashPurchaseState` are gone.
- `FlowResult.purchased` names the product's slug, and a flow's product `id` is its slug.
- `subscriptions.current` is an `SdkSubscription`, whose `status` is an enum.
- A cached schema whose products have no `id` is fetched again.
- `VoidhashDiagnosticKind` has a new case, `store` (`PRODUCT_NOT_FOUND`, `PRODUCT_TYPE_MISMATCH`,
  `OFFER_UNAVAILABLE`): an exhaustive `switch` over it needs the case.
- A product whose App Store type contradicts its Studio type is left out of `getProducts`, where it
  was sold as the App Store's type; `VoidhashProduct(definition:storeProduct:)` is failable.
- `product.offers` lists only the promotional offers Studio exposes, under their Studio offer ids.

## Migrating from 0.0.1-alpha.1

The offline-first release changes observable behaviour in five places. None of them need a code
change unless you were relying on the old failure modes.

1. `waitForInitialization()` and `start()` no longer fail because the schema fetch failed. If you
   wrapped them in a `do/catch` to show an error screen on a cold, offline launch, remove it: the
   SDK now boots on cached or empty state and refreshes in the background. The call still
   `throws`, so existing `try` sites compile unchanged.
2. A failed store connection no longer fails initialization either. It is reported through
   `onWarning`/`onDiagnostic` and costs transaction observation for that launch, not the SDK.
3. `flush()` now returns a `FlushStatus` instead of `Void`. Existing `await voidhash.flush()`
   call sites compile unchanged because the result is discardable.
4. `presentPaywall(location:delegate:)` is replaced by `presentFlow(location:)`, which returns a
   `FlowResult` when the flow ends; see [Flows](#flows).
5. Cached entries are served past their TTL rather than discarded. If you treated a `nil` person
   as "signed out", read `getCurrentPersonState().isExpired` instead.
6. Images a flow shows are now kept on the device (up to 64 MB) and read from there before the
   network. Nothing is required of you; a URL whose content you replace keeps showing the kept
   image, so publish changed artwork under a new URL.
7. `presentFlow` gives a flow 15 seconds to be ready to show and then throws
   `FlowError.unavailable` without showing it, where it used to wait for as long as the location
   took to resolve and the package to download (over a minute on a bad connection). Treat that
   error like any other failure to present, and preload locations you show at launch.
8. `presentFlow(placement:)` is now `presentFlow(location:revision:input:actions:)`, and it
   `throws`. `FlowResult` is a struct with `outcome`, `output` and `productId` for every ending:
   `.closed` is the outcome `FlowResult.dismissed`, `.finished(result:variables:)` is the outcome
   the flow finished with, and `.failed(error)` is a thrown `FlowError`. A flow's internal
   variables are no longer returned; read its `output`. `options.preloadPlacements` is now
   `options.preloadLocations`.

The persisted cache moved to a namespace derived from your publishable key and API origin, and
the schema entry moved from a per-app-version key to a single one. Both are migrated once, on the
first launch of the new version: the distinct id, the analytics session, the last seen app
release, the processed-transaction records and the cached schema are carried across, so an
upgrading device keeps its identity and does not re-report `$app_installed`. Nothing is required
of you. Changing the key or the API origin later starts fresh state, as described under
[Configure](#configure).

## Test

```sh
swift test --package-path Tests
```

The whole package — including the StoreKit engine, the flow coordinator and the SDK client — is
testable on macOS; UIKit-only code paths are compiled out there.
