import type { ReactNode } from "react";
import { Text, View } from "nitro-ui-renderer";

import { hasPublishableKey, voidhash } from "../lib/voidhash";
import { useTheme } from "../lib/theme";
import { Button } from "./button";
import { Card } from "./card";

interface VoidhashGateProps {
  children: ReactNode;
}

/**
 * Renders the app only once the SDK is ready, and gives the two states most
 * apps forget a real screen: still initializing, and failed to initialize.
 *
 * A failed `init()` is recoverable — no network on app launch is the common
 * cause — so the failure state offers `retryInit()` rather than leaving the
 * user with a blank screen.
 */
export function VoidhashGate(props: VoidhashGateProps) {
  const { initError, retryInit, status } = voidhash.useVoidhash();
  const theme = useTheme();
  const initErrorMessage = initError?.message ?? "Voidhash could not start.";

  if (status === "ready") {
    return <>{props.children}</>;
  }

  return (
    <View
      layout={{ flex: 1, gap: 16, justifyContent: "center", padding: 24 }}
      style={{ background: theme.background }}
    >
      {status === "initializing" ? (
        <Text color={theme.mutedText} fontSize={14} textAlign="center">
          Connecting to Voidhash…
        </Text>
      ) : status === "disabled" && !hasPublishableKey ? (
        <Card
          subtitle={
            "Copy .env.example to .env and paste the keys from Studio → Project settings → " +
            "API keys: VOIDHASH_TEST_PUBLISHABLE_KEY for debug builds, VOIDHASH_PUBLISHABLE_KEY " +
            "for release builds. Then restart `bun run start`, which writes them into the app."
          }
          title="Add your publishable key"
        />
      ) : status === "disabled" ? (
        <Card
          subtitle="This build was created with enabled: false, so the SDK is inert."
          title="Voidhash is disabled"
        />
      ) : (
        <Card subtitle={initErrorMessage} title="Could not reach Voidhash">
          <Button onPress={retryInit} title="Try again" />
        </Card>
      )}
    </View>
  );
}
