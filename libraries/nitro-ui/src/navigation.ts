// Screen tracking for `nitro-ui-navigation`, whose `NavigationContainer` is
// React Navigation core's: the React Native SDK's React Navigation tracking,
// shared from its source, with the container ref React Navigation's core
// creates. The native back action and tab bar change the state through the
// router as well, so they reach `onStateChange` like any other navigation.
import {
  type NavigationContainerRefWithCurrent,
  type ParamListBase,
  createNavigationContainerRef,
} from "@react-navigation/core";

import {
  type ScreenTrackingContainerRef,
  type ScreenTrackingHandlers,
  type UseScreenTrackingOptions,
  useNavigationContainerScreenTracking,
} from "../../react-native/src/react/navigation-container-screen-tracking";

export type {
  ScreenTrackingContainerRef,
  ScreenTrackingHandlers,
  ScreenTrackingNavigationState,
  ScreenTrackingRoute,
  UseScreenTrackingOptions,
} from "../../react-native/src/react/navigation-container-screen-tracking";

/**
 * The ref `nitro-ui-navigation`'s `NavigationContainer` takes. Unlike React
 * Native's, that container is not generic over the app's route types, so its
 * ref is typed for any routes.
 */
type DefaultContainerRef = NavigationContainerRefWithCurrent<ParamListBase>;

/**
 * Screen tracking for `nitro-ui-navigation`. Returns a container ref plus the
 * `onReady` and `onStateChange` callbacks to pass to its `NavigationContainer`:
 *
 * ```tsx
 * const screenTracking = useScreenTracking();
 * <NavigationContainer
 *   ref={screenTracking.ref}
 *   onReady={screenTracking.onReady}
 *   onStateChange={screenTracking.onStateChange}
 * />
 * ```
 *
 * Each screen the user lands on is recorded as a `$screen` event with the
 * focused route's name and the chain of navigators as its path, such as
 * `/Tabs/Home/Feed`. Apps that already own a ref pass it in with `{ ref }`;
 * the callbacks are plain functions that compose into existing handlers.
 * Must be called below `voidhash.Provider`.
 */
export function useScreenTracking<Ref extends ScreenTrackingContainerRef = DefaultContainerRef>(
  options: UseScreenTrackingOptions<Ref> = {},
): ScreenTrackingHandlers<Ref> {
  return useNavigationContainerScreenTracking<Ref, DefaultContainerRef>(
    options,
    createNavigationContainerRef<ParamListBase>,
    "nitro-ui-navigation",
  );
}
