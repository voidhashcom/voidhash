import type { ReactNode } from "react";
import { ScrollView, ScrollViewContent, useKeyboardInset } from "nitro-ui-renderer";

import { useTheme } from "../lib/theme";

export interface ScreenProps {
  children: ReactNode;
}

/**
 * Scrollable, themed page body shared by every screen. On iOS the scroll view keeps its content
 * clear of the navigation and tab bars itself; the keyboard inset keeps a focused field on the
 * Account screen reachable above the software keyboard.
 */
export function Screen(props: ScreenProps) {
  const theme = useTheme();
  const keyboardInset = useKeyboardInset();

  return (
    <ScrollView layout={{ flex: 1 }} style={{ background: theme.background }}>
      <ScrollViewContent layout={{ gap: 16, padding: 16, paddingBottom: 40 + keyboardInset }}>
        {props.children}
      </ScrollViewContent>
    </ScrollView>
  );
}
