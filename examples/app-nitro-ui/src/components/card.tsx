import type { ReactNode } from "react";
import { Text, View } from "nitro-ui-renderer";

import { useTheme } from "../lib/theme";

export interface CardProps {
  children?: ReactNode;
  subtitle?: string;
  title?: string;
}

/** Rounded surface with an optional title and subtitle. */
export function Card(props: CardProps) {
  const theme = useTheme();

  return (
    <View
      layout={{ borderWidth: 1, gap: 12, padding: 16 }}
      style={{ background: theme.card, borderColor: theme.border, cornerRadius: 16 }}
    >
      {props.title === undefined ? null : (
        <Text color={theme.text} fontSize={17} fontWeight="semibold">
          {props.title}
        </Text>
      )}
      {props.subtitle === undefined ? null : (
        <Text color={theme.mutedText} fontSize={14} layout={{ marginTop: -4 }} lineHeight={20}>
          {props.subtitle}
        </Text>
      )}
      {props.children}
    </View>
  );
}

export interface FieldProps {
  label: string;
  value: string;
}

/** Label/value row for the read-only detail lists on the Account screen. */
export function Field(props: FieldProps) {
  const theme = useTheme();

  return (
    <View
      layout={{
        alignItems: "center",
        flexDirection: "row",
        gap: 16,
        justifyContent: "space-between",
      }}
    >
      <Text color={theme.mutedText} fontSize={14}>
        {props.label}
      </Text>
      <Text
        color={theme.text}
        fontSize={14}
        fontWeight="medium"
        layout={{ flexShrink: 1 }}
        numberOfLines={1}
      >
        {props.value}
      </Text>
    </View>
  );
}
