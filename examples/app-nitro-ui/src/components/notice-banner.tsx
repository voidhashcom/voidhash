import { Text, useSafeAreaInsets, View } from "nitro-ui-renderer";
import { useEffect } from "react";

import { dismissNotice, useNotice } from "../lib/notice";
import { useTheme } from "../lib/theme";
import { Pressable } from "./pressable";

const VISIBLE_MS = 6000;

/**
 * The notice from `lib/notice.ts`, floating over the top of the screen. Tap it to dismiss it;
 * otherwise it goes after a few seconds.
 */
export function NoticeBanner() {
  const notice = useNotice();
  const insets = useSafeAreaInsets();
  const theme = useTheme();

  useEffect(() => {
    if (notice === undefined) return;
    const timer = setTimeout(() => dismissNotice(notice.id), VISIBLE_MS);
    return () => clearTimeout(timer);
  }, [notice]);

  if (notice === undefined) return null;
  const tint =
    notice.tone === "positive"
      ? theme.positive
      : notice.tone === "danger"
        ? theme.danger
        : theme.accent;

  return (
    <View
      layout={{
        left: insets.left + 12,
        position: "absolute",
        right: insets.right + 12,
        top: insets.top + 8,
      }}
    >
      <Pressable
        layout={{ borderWidth: 1, gap: 2, paddingHorizontal: 16, paddingVertical: 12 }}
        onPress={() => dismissNotice(notice.id)}
        style={{ background: theme.card, borderColor: tint, cornerRadius: 14 }}
      >
        <Text color={tint} fontSize={15} fontWeight="semibold">
          {notice.title}
        </Text>
        <Text color={theme.text} fontSize={14} lineHeight={20}>
          {notice.message}
        </Text>
      </Pressable>
    </View>
  );
}
