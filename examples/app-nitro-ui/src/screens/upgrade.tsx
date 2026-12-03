import type { Period, Product } from "@voidhash/nitro-ui";
import { useRoute } from "nitro-ui-navigation";
import { Text, View } from "nitro-ui-renderer";
import { useCallback, useEffect } from "react";

import { Badge } from "../components/badge";
import { Button } from "../components/button";
import { Card } from "../components/card";
import { Pressable } from "../components/pressable";
import { Screen } from "../components/screen";
import type { UpgradeRoute } from "../navigation";
import { EVENTS, ONBOARDING_LOCATION, PRO_PERK, PRO_PRODUCT_SLUGS } from "../lib/nimbus";
import { showNotice } from "../lib/notice";
import { useTheme } from "../lib/theme";
import { voidhash } from "../lib/voidhash";

const PRO_BENEFITS = ["Unlimited notes", "Markdown export", "Everything syncs across your devices"];

const describePeriod = (period: Period) =>
  period.count === 1 ? period.unit : `${period.count} ${period.unit}s`;

/**
 * What a plan costs, as the store sells it to this customer: the free trial
 * they can get (a purchase applies it by default), then the regular price.
 */
const describePrice = (product: Product) => {
  if (product.type !== "subscription") return product.price.formatted;
  const regular = `${product.price.formatted} / ${describePeriod(product.subscription.period)}`;
  const trial = product.subscription.introOffer?.phases[0];
  return trial?.paymentMode === "freeTrial"
    ? `${describePeriod({ ...trial.period, count: trial.period.count * trial.cycles })} free, then ${regular}`
    : regular;
};

export function UpgradeScreen() {
  const theme = useTheme();
  const reason = useRoute<UpgradeRoute>().params?.reason;

  // The three plans Nimbus knows, in its own order; one the store does not sell is `undefined`.
  const {
    products: plans,
    error: productsError,
    isLoading,
  } = voidhash.useProducts(PRO_PRODUCT_SLUGS);
  const { products: allProducts } = voidhash.useProducts();
  const { hasAccess: isPro } = voidhash.useHasPerk(PRO_PERK);
  const { purchase, pendingProduct } = voidhash.usePurchase();
  // The restore answers the refreshed person, so it can say what it found; `isPro` above updates
  // without a refetch.
  const { restore, isLoading: isRestoring } = voidhash.useRestorePurchases({
    onError: (error) => showNotice("Restore failed", error.message, "danger"),
    onSuccess: (person) =>
      person?.entitlements.grants.some(
        (grant) => grant.perkSlug === PRO_PERK && grant.status === "active",
      )
        ? showNotice("Restore complete", "Pro is active again on this device.", "positive")
        : showNotice("Nothing to restore", "This store account has no Nimbus Pro purchase."),
  });

  useEffect(() => {
    voidhash.client.capture(EVENTS.paywallViewed, {
      location: ONBOARDING_LOCATION,
      presentation: "app_owned",
    });
  }, []);

  // Anything the store returned that Nimbus doesn't know about still shows up, after the three it
  // does.
  const knownSlugs: ReadonlyArray<string> = PRO_PRODUCT_SLUGS;
  const offers = [
    ...plans.filter((plan) => plan !== undefined),
    ...allProducts.filter((product) => !knownSlugs.includes(product.slug)),
  ];

  const handleBuy = useCallback(
    async (product: Product) => {
      voidhash.client.capture(EVENTS.checkoutStarted, {
        currency: product.price.currencyCode,
        price: product.price.amount,
        product_slug: product.slug,
      });

      // A second press while the store sheet is up answers the same purchase.
      const result = await purchase(product);

      if (result.isErr()) {
        showNotice(
          "Purchase failed",
          result.error.code === "READ_ONLY_PURCHASE_NOT_ALLOWED"
            ? "This build runs Voidhash in observer mode, so it cannot start purchases."
            : result.error.message,
          "danger",
        );
        return;
      }

      // Cancellation and pending payments are outcomes, not errors: the store returned an answer,
      // it just wasn't "paid".
      switch (result.value.status) {
        case "purchased":
          // `synced` is false when the store charged but Voidhash has not confirmed the receipt
          // yet (offline, say): the purchase is done, and Pro unlocks once it lands.
          showNotice(
            result.value.synced ? "You're on Pro" : "Purchase received",
            result.value.synced
              ? "Unlimited notes and export are unlocked."
              : "Pro unlocks as soon as the purchase reaches Voidhash. There is nothing else to do.",
            "positive",
          );
          return;
        case "pending":
          showNotice(
            "Waiting on approval",
            "The store needs to confirm this purchase. Pro unlocks as soon as it does.",
          );
          return;
        case "disabled":
          showNotice("Voidhash is disabled", "This build cannot complete purchases.", "danger");
          return;
        case "cancelled":
          return;
      }
    },
    [purchase],
  );

  return (
    <Screen>
      <Card
        subtitle={
          isPro
            ? "You already have everything Nimbus offers."
            : "Keep every note you write and take them with you."
        }
        title="Nimbus Pro"
      >
        {isPro ? <Badge label="Active" tone="positive" /> : null}
        {isPro ? (
          <Button
            onPress={() => {
              void voidhash.client.showManageSubscriptions();
            }}
            title="Manage subscription"
            variant="secondary"
          />
        ) : null}
        <View layout={{ gap: 8 }}>
          {PRO_BENEFITS.map((benefit) => (
            <Text color={theme.text} fontSize={15} key={benefit}>
              {benefit}
            </Text>
          ))}
        </View>
      </Card>

      {/* Developer aid: why the hosted paywall didn't open. Debug builds only —
          the screen has to read as the plan picker it is, not as a failure. */}
      {__DEV__ && reason !== undefined ? (
        <Text
          color={theme.mutedText}
          fontSize={13}
          layout={{ paddingHorizontal: 4 }}
          lineHeight={18}
        >
          {reason}
        </Text>
      ) : null}

      <Card title="Choose a plan">
        {isLoading ? (
          <Text color={theme.mutedText} fontSize={13} lineHeight={18}>
            Loading plans…
          </Text>
        ) : null}

        {!isLoading && offers.length === 0 ? (
          <Text color={theme.mutedText} fontSize={13} lineHeight={18}>
            {productsError === null
              ? "No products are configured for this platform yet. Add them in Studio, " +
                "then reopen this screen."
              : `Plans could not be loaded (${productsError.code}). ` +
                "Check your connection and try again."}
          </Text>
        ) : null}

        {offers.map((product) => (
          <Pressable
            disabled={pendingProduct !== undefined || isRestoring}
            key={product.slug}
            layout={{
              alignItems: "center",
              borderWidth: 1,
              flexDirection: "row",
              gap: 12,
              justifyContent: "space-between",
              padding: 14,
            }}
            onPress={() => {
              void handleBuy(product);
            }}
            style={{
              background: theme.subtleBackground,
              borderColor: theme.border,
              cornerRadius: 12,
            }}
          >
            <View layout={{ flexShrink: 1, gap: 2 }}>
              <Text color={theme.text} fontSize={16} fontWeight="semibold">
                {product.displayName}
              </Text>
              <Text color={theme.mutedText} fontSize={13} lineHeight={18}>
                {product.slug}
              </Text>
            </View>
            <Text
              color={theme.text}
              fontSize={16}
              fontWeight="semibold"
              layout={{ flexShrink: 1 }}
              textAlign="end"
            >
              {pendingProduct?.slug === product.slug ? "…" : describePrice(product)}
            </Text>
          </Pressable>
        ))}
      </Card>

      <Button
        disabled={pendingProduct !== undefined}
        loading={isRestoring}
        onPress={() => {
          void restore();
        }}
        title="Restore purchases"
        variant="secondary"
      />
    </Screen>
  );
}
