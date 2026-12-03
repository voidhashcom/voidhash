import { Text, View } from "nitro-ui-renderer";

import { useTheme } from "../lib/theme";

export type BadgeTone = "neutral" | "positive" | "warning" | "danger";

export interface BadgeProps {
  label: string;
  tone?: BadgeTone;
}

/** Small status pill — entitlement state, flag state, purchase outcome. */
export function Badge(props: BadgeProps) {
  const theme = useTheme();
  const tone = props.tone ?? "neutral";
  const color =
    tone === "positive"
      ? theme.positive
      : tone === "warning"
        ? theme.warning
        : tone === "danger"
          ? theme.danger
          : theme.mutedText;

  return (
    <View
      layout={{
        alignSelf: "flex-start",
        borderWidth: 1,
        paddingHorizontal: 10,
        paddingVertical: 4,
      }}
      style={{ background: theme.subtleBackground, borderColor: color, cornerRadius: 999 }}
    >
      <Text color={color} fontSize={12} fontWeight="semibold">
        {props.label}
      </Text>
    </View>
  );
}
