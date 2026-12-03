import type * as Option from "effect/Option";
import {
  type NavigationContainerRefWithCurrent,
  createNavigationContainerRef,
} from "@react-navigation/native";

import type { ScreenView } from "./core/screens/screen-tracker";
import {
  type ScreenTrackingContainerRef,
  type ScreenTrackingHandlers,
  type UseScreenTrackingOptions,
  screenViewFromNavigationContainer,
  useNavigationContainerScreenTracking,
} from "./react/navigation-container-screen-tracking";

export {
  focusedRouteChain,
  type ScreenTrackingContainerRef,
  type ScreenTrackingHandlers,
  type ScreenTrackingNavigationState,
  type ScreenTrackingRoute,
  type UseScreenTrackingOptions,
} from "./react/navigation-container-screen-tracking";

type DefaultContainerRef = NavigationContainerRefWithCurrent<ReactNavigation.RootParamList>;

/**
 * Builds the {@link ScreenView} for the container's focused leaf route, or
 * `None` when the container has no route yet.
 */
export const screenViewFromContainer = (
  container: ScreenTrackingContainerRef,
): Option.Option<ScreenView> => screenViewFromNavigationContainer(container, "react-navigation");

/**
 * Screen tracking for React Navigation. Returns a container ref plus the
 * `onReady` and `onStateChange` callbacks to pass to `NavigationContainer`:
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
 * Apps that already own a ref pass it in with `{ ref }`; the callbacks are
 * plain functions that compose into existing handlers. Must be called below
 * `voidhash.Provider`.
 */
export function useScreenTracking<Ref extends ScreenTrackingContainerRef = DefaultContainerRef>(
  options: UseScreenTrackingOptions<Ref> = {},
): ScreenTrackingHandlers<Ref> {
  return useNavigationContainerScreenTracking<Ref, DefaultContainerRef>(
    options,
    createNavigationContainerRef,
    "react-navigation",
  );
}
