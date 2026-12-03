import { AnimationCurve, TapGestureRecognizer, View, type ViewProps } from "nitro-ui-renderer";
import { useLayoutEffect, useMemo, useRef } from "react";

export interface PressableProps extends Omit<ViewProps, "gestureRecognizers"> {
  disabled?: boolean;
  onPress: () => void;
}

const PRESSED_OPACITY = 0.6;
const DISABLED_OPACITY = 0.5;

/**
 * A view that runs `onPress` when it is tapped, and dims for a moment to show it was.
 *
 * NitroUI has no pressable component: touch is a gesture recognizer on a native view. A tap
 * fails as soon as the finger moves, so a scroll that starts on a row scrolls instead of
 * pressing it. A long press with no minimum duration would show the touch going down, but it
 * has already begun by the time the finger moves, so it presses whatever a scroll starts on.
 * The dim applies at once and only the return animates.
 */
export function Pressable({ disabled = false, onPress, style, ...props }: PressableProps) {
  const latest = useRef({ disabled, onPress });
  useLayoutEffect(() => {
    latest.current = { disabled, onPress };
  });

  const tap = useMemo(() => {
    const gesture = new TapGestureRecognizer();
    gesture.onTap = (_, view) => {
      if (latest.current.disabled) return;
      view.opacity = PRESSED_OPACITY;
      view
        .animate(0.2, AnimationCurve.EaseOut, () => {
          view.opacity = 1;
        })
        .startAnimation();
      latest.current.onPress();
    };
    return gesture;
  }, []);

  return (
    <View
      {...props}
      gestureRecognizers={[tap]}
      isUserInteractionEnabled={!disabled}
      style={{ ...style, opacity: disabled ? DISABLED_OPACITY : 1 }}
    />
  );
}
