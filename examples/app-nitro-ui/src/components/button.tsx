import { Text } from "nitro-ui-renderer";

import { useTheme } from "../lib/theme";
import { Pressable } from "./pressable";

export type ButtonVariant = "primary" | "secondary" | "ghost";

export interface ButtonProps {
  disabled?: boolean;
  loading?: boolean;
  onPress: () => void;
  title: string;
  variant?: ButtonVariant;
}

/**
 * Themed button with primary, secondary and ghost looks. While `loading` it is disabled and its
 * label ends in an ellipsis: NitroUI has no activity indicator.
 */
export function Button(props: ButtonProps) {
  const theme = useTheme();
  const variant = props.variant ?? "primary";
  const isLoading = props.loading === true;

  const background =
    variant === "primary" ? theme.accent : variant === "secondary" ? theme.card : "transparent";
  const label = variant === "primary" ? theme.accentText : theme.accent;

  return (
    <Pressable
      disabled={props.disabled === true || isLoading}
      layout={{
        alignItems: "center",
        borderWidth: variant === "secondary" ? 1 : 0,
        justifyContent: "center",
        minHeight: 48,
        paddingHorizontal: 16,
      }}
      onPress={props.onPress}
      style={{ background, borderColor: theme.border, cornerRadius: 12 }}
    >
      <Text color={label} fontSize={16} fontWeight="semibold">
        {isLoading ? `${props.title}…` : props.title}
      </Text>
    </Pressable>
  );
}
