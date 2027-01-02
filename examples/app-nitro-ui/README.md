# Nimbus — NitroUI example

Nimbus is a notes app with a Pro tier. Free accounts keep three notes; Pro is unlimited and can
export. It is deliberately the smallest product that still needs everything an in-app purchase SDK
does: a paywall, products, purchases, restore, entitlement checks, identity, analytics and a feature
flag.

This is the [NitroUI](https://nitro-ui.com) version, on
[`@voidhash/nitro-ui`](../../libraries/nitro-ui). It is the same app as the
[React Native example](../app-react-native), built with NitroUI's renderer and navigation: three
tabs, plain `View`s and `Text`s, no UI kit. The same product exists for every Voidhash SDK — see
[`../README.md`](../README.md) — so every example uses the same perk slug, product slugs and event
names.

## What it demonstrates

| Surface                                                                | Where                                                                    |
| ---------------------------------------------------------------------- | ------------------------------------------------------------------------ |
| Provider, loading state, **failure state with retry**                  | [`src/components/voidhash-gate.tsx`](./src/components/voidhash-gate.tsx) |
| Entitlement check, including the stale-while-offline answer            | [`src/screens/notes.tsx`](./src/screens/notes.tsx)                       |
| Presenting a paywall and handling **every** way it can end or decline  | [`src/lib/paywall-outcome.ts`](./src/lib/paywall-outcome.ts)             |
| Products, purchase, restore, and purchase outcomes that are not errors | [`src/screens/upgrade.tsx`](./src/screens/upgrade.tsx)                   |
| Identify, person attributes, entitlement grants, feature flag, reset   | [`src/screens/account.tsx`](./src/screens/account.tsx)                   |
| Screen tracking through `nitro-ui-navigation`                          | [`src/navigation.tsx`](./src/navigation.tsx)                             |
| Analytics capture and flush                                            | across all three tabs                                                    |
| Client construction, keys by build type and development mode           | [`src/lib/voidhash.ts`](./src/lib/voidhash.ts)                           |

## Prerequisites

- [Bun](https://bun.sh) and the build tools of
  [NitroUI 0.8.0](https://nitro-ui.com/docs/installation): Xcode with an iOS Simulator for iOS;
  JDK 17, the Android SDK, NDK and CMake NitroUI names for Android, with `ANDROID_HOME` set and
  `platform-tools` on `PATH`.
- A Voidhash app. Create one in [Studio](https://voidhash.com), then copy its **publishable
  keys** from Settings → API keys. Publishable keys are meant to ship inside apps; the secret
  key (`vh_sk_…`) belongs on a server and never in this repository. Debug builds run in development
  mode, which needs the test key (`vh_pk_test_…`); release builds use the production key (`vh_pk_…`)
  ([API keys](https://voidhash.com/docs/setup/environments#api-keys)).

## Configure

```sh
cp .env.example .env
```

| Variable                        | Required    | Purpose                                                                                                           |
| ------------------------------- | ----------- | ----------------------------------------------------------------------------------------------------------------- |
| `VOIDHASH_TEST_PUBLISHABLE_KEY` | for debug   | Your `vh_pk_test_…` key.                                                                                          |
| `VOIDHASH_PUBLISHABLE_KEY`      | for release | Your production `vh_pk_…` key.                                                                                    |
| `VOIDHASH_BASE_URL`             | no          | Point the SDK at a local or staging API.                                                                          |
| `VOIDHASH_DEBUG`                | no          | `true` passes `debug: true`: SDK warnings in logcat under the tag `Voidhash` on Android. Requests are not logged. |

NitroUI's bundler inlines only variables named `NITRO_PUBLIC_…`. Nimbus keeps the names every
Voidhash example uses, so the package scripts run [`scripts/env.mjs`](./scripts/env.mjs) first: it
writes the variables above, and nothing else, into `src/env.gen.ts`, which is git-ignored and which [`src/lib/voidhash.ts`](./src/lib/voidhash.ts)
imports. Bun reads `.env` for every script it runs. After editing `.env`, restart `bun run start` (or
run any of the scripts) so the module is written again. Until the key for the build type is set, the
app builds and runs but shows a setup card instead of the tabs: the client is created with
`enabled: false`, which keeps every hook mounted and every call a no-op rather than failing on the
first request.

On the Android Emulator, `127.0.0.1` is the emulator itself. For an API running on your computer,
forward its port (`adb reverse tcp:8788 tcp:8788`) or use `http://10.0.2.2:8788`. Debug builds allow
cleartext HTTP; release builds do not. A release build also downloads paywalls only over HTTPS, so
against an API on your computer it opens the Upgrade tab where a debug build shows the paywall.

Slug arguments (`"pro"`, `"onboarding"`, `"pro-monthly"`) are typed as `string` until you generate
types for your own Voidhash app. Add a `voidhash.json` that names it, then generate:

```json
{ "team": "<your-team-slug>", "project": "<your-project-slug>" }
```

```sh
bunx voidhash-cli login
bunx voidhash-cli types generate
```

That rewrites `voidhash.gen.d.ts` for `@voidhash/nitro-ui`, and the same call sites start
autocompleting your real slugs. NitroUI has no Metro plugin to regenerate it while the dev server
runs, so generate again after you change slugs in Studio.

The file also carries a hand-written example of the declarations generated for a flow with an
interface: the `onboarding` location's inputs, outputs, outcomes and app action. Its interface
revision is in `voidhash.flows.gen.ts`, which `src/lib/voidhash.ts` passes as `flowRevisions`.

## Run

```sh
bun install                                # also prepares the native projects
xcrun simctl list devices booted           # a simulator's UDID
bun run ios --device <simulator-UDID>      # build and launch a debug build on it
bun run android --device <adb-serial>      # ...or on an emulator from `adb devices`
bun run start                              # the dev server debug builds load JavaScript from
```

`bun run typecheck` checks the TypeScript. `bun run ios --release` and `bun run android --release`
build release builds, which use the production key and the real stores; on Android, R8 shrinks the
release build's code and resources, as in every app `create-nitro-ui` 0.8.0 creates. You can also open
`ios/NitroUI.xcodeproj` in Xcode or `android/` in Android Studio; run `bun run nitro-ui prepare`
first when you build from there.

`ios/` and `android/` are this app's own native projects, as
[`create-nitro-ui`](https://nitro-ui.com/docs/installation) generated them, with Nimbus's bundle
identifier and application ID (`com.voidhash.nimbus.nitroui`). `.nitro/` holds what `nitro-ui
prepare` generates and is git-ignored. Nothing in them is Voidhash's: the SDK ships native code, and
`nitro-ui prepare` links it into both projects. The native iOS and Android SDKs install from Swift
Package Manager and Maven Central at the version of `@voidhash/nitro-ui`, and the paywall renderer
comes with them.

This example has no lockfile, so `bun install` takes the newest SDK release in the range
`package.json` names. Commit the lockfile of your own app.

To preview a build before deploying, run this app in debug with your project’s test key. In
Studio choose **Preview on Device**, hold two fingers on the phone for two seconds and enter the
code in Studio. In an internal testing menu you can also call `await voidhash.presentPreview()`. Purchases and
permissions in previews are simulated.

## Development mode

`src/lib/voidhash.ts` passes `dev: true`. In debug builds that replaces the real store adapter with
a fake one: `getProducts()` returns the products configured in Studio priced from your app's
development configuration, and buying one opens a plain confirmation sheet instead of a StoreKit or
Play Billing sheet. Confirm it and a test transaction is recorded against your Voidhash app, the `pro`
perk is granted, and the Notes tab unlocks. Simulated purchases need the test publishable key; with
the production key Voidhash refuses them.

That means the full purchase → entitlement → unlock loop works on a simulator or emulator with no
App Store Connect and no Play Console setup. The SDK ignores `dev` unless `__DEV__` is true, which
NitroUI's bundler sets for debug builds only, so a release build always talks to the real store.

## The screens

Each tab is a native stack (`nitro-ui-navigation`), so its screen has a native navigation bar, and
the Notes tab pushes a note over its list. NitroUI has no system alert: purchase, restore, sign-in
and export outcomes appear in a banner over the top of the screen
([`src/components/notice-banner.tsx`](./src/components/notice-banner.tsx)) where the React Native
example uses `Alert`.

### Notes — `src/screens/notes.tsx`

The list, the quota banner and the two actions that touch Voidhash.

- `voidhash.useHasPerk("pro")` answers whether the user is Pro, matching the perk slug set in
  Studio. It also reports `isStale`, which is `true` while the answer comes from a cached snapshot
  the server has not confirmed recently. Nimbus shows a badge instead of revoking access — a paying
  customer on a train should keep their features.
- Creating a note captures `note_created` and writes the `notes_created` person attribute.
- Export captures `export_requested`. Pro exports; everyone else gets the paywall.
- `voidhash.usePresentFlow("onboarding")` presents the paywall published for the location.
  `present()` takes the flow's inputs and a handler for its `pickGoal` app action, resolves once
  the paywall is gone and says how it ended: `purchased` and `restored` refetch access. It rejects
  when nothing could be shown, which opens the Upgrade tab. A location the device has shown before
  is downloaded again at launch, so the next `present()` is usually instant.
- Tapping a note pushes it onto the tab's stack (`src/screens/note.tsx`), where it can be deleted.
  The native back button, the back gesture and Android's Back return to the list.

### Upgrade — `src/screens/upgrade.tsx`

The app-owned fallback, and the screen a brand-new Voidhash app shows before a paywall is published.

- `voidhash.useProducts(PRO_PRODUCT_SLUGS)` answers the three plans Nimbus knows, in that order,
  `undefined` for one the store does not sell; `useProducts()` adds anything else the store
  returned. Every hook shares one load, which runs again after a purchase or a sign-in.
- A plan's label comes from the product: `price.formatted`, and for a subscription its `period`
  and the free trial in `subscription.introOffer`, which a purchase applies by default.
- `voidhash.usePurchase()` runs the purchase. Its result is a `Result`, and its success value is
  `purchased`, `pending`, `cancelled` or `disabled`. `purchased` carries the transaction and
  `synced`: `false` means the store took the payment and Pro unlocks once the purchase reaches
  Voidhash. None of them is an error — a customer who dismisses the sheet did not fail.
  `pendingProduct` is the plan being bought, and a second tap on it answers the same purchase.
- `voidhash.useRestorePurchases()` reconciles past transactions and resolves with the refreshed
  person, so the screen says whether Pro came back without a second read.
- A Pro customer gets **Manage subscription**, which opens the store's subscription settings.
- `checkout_started` is captured before the store sheet opens.
- A purchase can also complete outside `purchase()`: an approved Ask to Buy, a payment that was
  pending, a redeemed offer code. [`src/App.tsx`](./src/App.tsx) listens with
  `client.addTransactionListener()` and says thank you; access follows on its own.

### Account — `src/screens/account.tsx`

- `client.identify(externalUserId, { email, name })` attaches the anonymous person to your user.
  The id comes from `src/lib/fake-auth.ts`, standing in for your auth system: it must be stable and
  hard to guess, never an email and never a sequential number.
- `client.setPersonAttributes({ plan, notes_created })` writes your own data onto that person. The
  update is stored on the device and sent in the background, retrying until it lands; the screen
  calls `client.flush()` when it wants delivery attempted now.
- `useCurrentPerson()` renders the person snapshot, including `entitlements.grants` — the grants are
  the answer behind `useHasPerk`, shown raw so you can see what the check is reading. Each grant
  names its perk by `perkSlug`, the slug `useHasPerk` matches; `perkId` is the perk's internal ID.
- `useFeatureFlags(["nimbus-new-onboarding"])` evaluates the flag for the current person.
  `getVariant(key)` returns `{ enabled, variantKey, payload }`, or `null` while the flag is loading
  or unknown. The hook compares the keys by value, so an inline array does not refetch on every
  render.
- Sign out calls `client.reset()`, which drops to a fresh anonymous distinct id. `client.signOut()`
  does the same after capturing the built-in `$sign_out` event.
- After signing in or out, the person, access and flag hooks read again for the new identity on
  their own; the screen does not refetch them.

## Screen tracking

[`src/navigation.tsx`](./src/navigation.tsx) passes the handlers of `useScreenTracking()` from
`@voidhash/nitro-ui/navigation` to `NavigationContainer`. Every screen the user lands on — a tab,
the pushed note, the list again after Back — is recorded as a `$screen` event named after the
focused route, with the chain of navigators as its path, such as `/NotesTab/Note`. Voidhash keeps
`$screen` events once Screen views is turned on among the app's built-in events in Studio.

## Every way a paywall can end or decline

`present()` resolves to a `FlowResult` (`outcome`, `output` and the `productId` of a purchase) once
the paywall is gone. A paywall that could not appear rejects with an error code, and
`src/lib/paywall-outcome.ts` turns that error into a decision:

| Result                               | Nimbus does                                                                       |
| ------------------------------------ | --------------------------------------------------------------------------------- |
| `purchased`, `restored`              | Refetches access and captures `paywall_viewed`.                                   |
| `dismissed`, `completed`, `skipped`  | Captures `paywall_viewed` and stops. The user saw the paywall and left it.        |
| rejects with `FLOW_NOT_ASSIGNED`     | Opens the Upgrade tab. No paywall is published for the location yet.              |
| rejects with `FLOW_UNAVAILABLE`      | Opens the Upgrade tab. The paywall never loaded and the server cannot be reached. |
| rejects with `FLOW_RENDERER_MISSING` | Opens the Upgrade tab. The build does not include the renderer.                   |
| rejects with anything else           | Opens the Upgrade tab and carries the error message along.                        |

A purchase started inside the paywall that is cancelled or fails does not end it: the paywall shows
the problem and the user can try again or close it.

The point is that Nimbus sells Pro whether or not anyone has configured a paywall. Getting this
wrong is the difference between an integration that degrades and one that dead-ends on a button
that does nothing.

## NitroUI notes

- Touch is a gesture recognizer on a native view. [`src/components/pressable.tsx`](./src/components/pressable.tsx)
  uses a tap, which fails as soon as the finger moves, so a scroll that starts on a plan scrolls
  instead of buying it.
- NitroUI 0.8.0 has no accessibility props: text is read by screen readers, but Nimbus's buttons are
  not announced as buttons. Its `TextInput` has no keyboard type or capitalization props either.

## What to steal for your own app

- [`src/lib/voidhash.ts`](./src/lib/voidhash.ts) — one client at module scope, the key for the
  build type, `dev` and `enabled` wired sensibly. Copy this verbatim.
- [`src/components/voidhash-gate.tsx`](./src/components/voidhash-gate.tsx) — the loading and retry
  states around `useVoidhash()`. `init()` fails when the network does, and `retryInit()` is a
  one-line fix for the user who launched your app in an elevator.
- [`src/lib/paywall-outcome.ts`](./src/lib/paywall-outcome.ts) — the decision for a paywall that
  could not be shown. If you take one file from this example, take this one.
- [`src/navigation.tsx`](./src/navigation.tsx) — screen tracking in three props.
- [`src/lib/nimbus.ts`](./src/lib/nimbus.ts) — slugs and event names in one place, so the app and
  the dashboard cannot drift apart.

## Further reading

- [`@voidhash/nitro-ui` README](../../libraries/nitro-ui/README.md) — installation, compatibility
  and the paywall renderer.
- [NitroUI SDK docs](https://voidhash.com/docs/sdks/nitro-ui), and the
  [React Native pages](https://voidhash.com/docs/sdks/react-native) they build on.
