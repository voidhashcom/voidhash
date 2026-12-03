import { Text, TextInput, View } from "nitro-ui-renderer";
import { useCallback, useState } from "react";

import { Badge } from "../components/badge";
import { Button } from "../components/button";
import { Card, Field } from "../components/card";
import { Screen } from "../components/screen";
import { type NimbusUser, signIn } from "../lib/fake-auth";
import { NEW_ONBOARDING_FLAG, PRO_PERK } from "../lib/nimbus";
import { showNotice } from "../lib/notice";
import { useNotes } from "../lib/notes";
import { useTheme } from "../lib/theme";
import { voidhash } from "../lib/voidhash";

const FLAG_KEYS = [NEW_ONBOARDING_FLAG] as const;

const formatDate = (millis: number | undefined) =>
  millis === undefined ? "never" : new Date(millis).toLocaleDateString();

export function AccountScreen() {
  const theme = useTheme();
  const notes = useNotes();
  const [user, setUser] = useState<NimbusUser | null>(null);
  const [email, setEmail] = useState("");
  const [name, setName] = useState("");
  const [isSigningIn, setIsSigningIn] = useState(false);
  const [isSyncing, setIsSyncing] = useState(false);

  const { data: person, refetch: refetchPerson } = voidhash.useCurrentPerson();
  const { hasAccess: isPro } = voidhash.useHasPerk(PRO_PERK);
  const {
    getVariant,
    isEnabled,
    isLoading: areFlagsLoading,
    refetch: refetchFlags,
  } = voidhash.useFeatureFlags(FLAG_KEYS);

  const plan = isPro ? "pro" : "free";
  const grants = person?.entitlements.grants ?? [];
  const variant = getVariant(NEW_ONBOARDING_FLAG);
  const isFlagEnabled = isEnabled(NEW_ONBOARDING_FLAG);
  // The field owns its text; React keeps a copy for the sign-in. Its layout and fill are the
  // app's, the text color is the platform's own, which follows dark mode.
  const inputLayout = { borderWidth: 1, minHeight: 48, paddingHorizontal: 14 };
  const inputStyle = {
    background: theme.subtleBackground,
    borderColor: theme.border,
    cornerRadius: 12,
  };

  const handleSignIn = useCallback(async () => {
    if (email.trim().length === 0) {
      showNotice("Email required", "Enter an email to sign in with.", "danger");
      return;
    }

    setIsSigningIn(true);
    const displayName = name.length === 0 ? (email.split("@")[0] ?? "Nimbus user") : name;
    const signedIn = signIn(email, displayName);

    // `identify` moves the current anonymous person onto your user id. Anything
    // captured before this point is merged into the identified person.
    const identified = await voidhash.client.identify(signedIn.id, {
      email: signedIn.email,
      name: signedIn.name,
    });
    setIsSigningIn(false);

    if (identified.isErr()) {
      showNotice("Sign in failed", identified.error.message, "danger");
      return;
    }

    // The person, access and flag hooks read again for the new identity on
    // their own.
    setUser(signedIn);
  }, [email, name]);

  const handleSyncAttributes = useCallback(async () => {
    setIsSyncing(true);
    const updated = await voidhash.client.setPersonAttributes({
      notes_created: notes.length,
      plan,
    });
    // Attributes are sent in the background; flushing attempts delivery now.
    const flushed = await voidhash.client.flush();
    setIsSyncing(false);

    if (updated.isErr()) {
      showNotice("Sync failed", updated.error.message, "danger");
      return;
    }
    if (flushed.isErr()) {
      showNotice("Sync failed", flushed.error.message, "danger");
      return;
    }

    await refetchPerson();
  }, [notes.length, plan, refetchPerson]);

  const handleSignOut = useCallback(async () => {
    // `reset()` drops to a fresh anonymous distinct id. `client.signOut()` does
    // the same after capturing the built-in `$sign_out` event.
    const result = await voidhash.client.reset();
    if (result.isErr()) {
      showNotice("Sign out failed", result.error.message, "danger");
      return;
    }

    // The sign-in form mounts again, with empty fields.
    setUser(null);
    setEmail("");
    setName("");
  }, []);

  return (
    <Screen>
      {user === null ? (
        <Card
          subtitle={
            "Nimbus signs you in with its own user id. Voidhash only needs to know " +
            "which person is using the app."
          }
          title="Sign in"
        >
          <TextInput
            layout={inputLayout}
            onTextChanged={(change) => setEmail(change.text)}
            placeholder="you@example.com"
            style={inputStyle}
          />
          <TextInput
            layout={inputLayout}
            onTextChanged={(change) => setName(change.text)}
            placeholder="Your name (optional)"
            style={inputStyle}
          />
          <Button
            loading={isSigningIn}
            onPress={() => {
              void handleSignIn();
            }}
            title="Sign in"
          />
        </Card>
      ) : (
        <Card subtitle={user.email} title={user.name}>
          <Field label="External user id" value={user.id} />
          <Button
            onPress={() => {
              void handleSignOut();
            }}
            title="Sign out"
            variant="secondary"
          />
        </Card>
      )}

      <Card
        subtitle="Attributes are your data on the person Voidhash already tracks."
        title="Person"
      >
        <Field label="Distinct id" value={person?.distinctId ?? "—"} />
        <Field label="Email" value={person?.email ?? "—"} />
        <Field label="Name" value={person?.name ?? "—"} />
        <Field label="plan" value={plan} />
        <Field label="notes_created" value={String(notes.length)} />
        <Button
          loading={isSyncing}
          onPress={() => {
            void handleSyncAttributes();
          }}
          title="Sync attributes"
          variant="secondary"
        />
      </Card>

      <Card
        subtitle="What this person is entitled to, straight from the person snapshot."
        title="Entitlements"
      >
        {grants.length === 0 ? (
          <Text color={theme.mutedText} fontSize={13} lineHeight={18}>
            No active grants. Buy Pro on the Upgrade tab and this list fills in.
          </Text>
        ) : (
          grants.map((grant) => (
            <View
              key={`${grant.perkId}-${grant.sourceId ?? grant.sourcePersonId}`}
              layout={{ gap: 4 }}
            >
              <View
                layout={{
                  alignItems: "center",
                  flexDirection: "row",
                  gap: 8,
                  justifyContent: "space-between",
                }}
              >
                <Text color={theme.text} fontSize={15} fontWeight="semibold">
                  {grant.perkSlug ?? grant.perkId}
                </Text>
                <Badge
                  label={grant.status}
                  tone={grant.status === "active" ? "positive" : "neutral"}
                />
              </View>
              <Text color={theme.mutedText} fontSize={13} lineHeight={18}>
                {`${grant.source} · expires ${formatDate(grant.expiresAt)}`}
              </Text>
            </View>
          ))
        )}
      </Card>

      <Card
        subtitle="Flags are evaluated for the current person, so they follow identify and reset."
        title={NEW_ONBOARDING_FLAG}
      >
        {areFlagsLoading ? (
          <Badge label="Evaluating…" />
        ) : (
          <Badge
            label={isFlagEnabled ? "enabled" : "disabled"}
            tone={isFlagEnabled ? "positive" : "neutral"}
          />
        )}
        {variant?.variantKey ? <Field label="Variant" value={variant.variantKey} /> : null}
        <Button
          onPress={() => {
            void refetchFlags();
          }}
          title="Re-evaluate"
          variant="secondary"
        />
      </Card>
    </Screen>
  );
}
