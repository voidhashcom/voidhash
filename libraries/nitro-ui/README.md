# Voidhash NitroUI SDK

The Voidhash SDK for [NitroUI](https://nitro-ui.com) apps: in-app purchases, paywalls,
entitlements, feature flags and product analytics on iOS and Android.

It has the same API as the Voidhash React Native SDK: the same client, provider, hooks and types,
so the [React Native documentation](https://voidhash.com/docs/sdks/react-native) applies to it
apart from installation. Full documentation: <https://voidhash.com/docs>.

## NitroUI support is in alpha

NitroUI itself is in alpha, and so is this package. This release supports **NitroUI 0.2.1 and
0.3.0** and their Nitro (`nitro-core` `1.0.0-alpha.nightly.137.gd4793c40b8b8`). A NitroUI app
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

In an app that navigates with `nitro-ui-navigation` (0.2.1 or later, up to 0.3.x), pass the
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

## Typed slugs

`npx voidhash-cli types generate` writes `voidhash.gen.d.ts`, which types your products,
locations, perks and flags. Its declarations augment `VoidhashRegister` in the package the app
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
