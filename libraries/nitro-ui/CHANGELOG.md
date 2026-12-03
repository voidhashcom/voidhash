# @voidhash/nitro-ui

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
