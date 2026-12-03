import { View } from "nitro-ui-renderer";
import { useEffect } from "react";

import { NoticeBanner } from "./components/notice-banner";
import { VoidhashGate } from "./components/voidhash-gate";
import { showNotice } from "./lib/notice";
import { useTheme } from "./lib/theme";
import { voidhash } from "./lib/voidhash";
import { AppNavigation } from "./navigation";

export function App() {
  const theme = useTheme();

  // A purchase can complete outside `purchase()`: an approved Ask to Buy, a payment that was
  // pending, a redeemed offer code. Access follows by itself; this only says thank you.
  useEffect(
    () =>
      voidhash.client.addTransactionListener(({ synced, transaction }) => {
        if (transaction.isRenewal === true) return;
        showNotice(
          "Purchase complete",
          synced
            ? "Thank you. Pro is unlocked."
            : "Thank you. Pro unlocks as soon as the purchase reaches Voidhash.",
          "positive",
        );
      }),
    [],
  );

  return (
    <voidhash.Provider>
      <View layout={{ flex: 1 }} style={{ background: theme.background }}>
        <VoidhashGate>
          <AppNavigation />
        </VoidhashGate>
        <NoticeBanner />
      </View>
    </voidhash.Provider>
  );
}
