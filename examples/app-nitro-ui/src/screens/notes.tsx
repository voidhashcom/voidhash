import { useNavigation } from "nitro-ui-navigation";
import { Text, View } from "nitro-ui-renderer";
import { useCallback, useState } from "react";

import { Badge } from "../components/badge";
import { Button } from "../components/button";
import { Card } from "../components/card";
import { Pressable } from "../components/pressable";
import { Screen } from "../components/screen";
import type { NotesNavigation, TabsNavigation } from "../navigation";
import { EVENTS, FREE_NOTE_LIMIT, ONBOARDING_LOCATION, PRO_PERK } from "../lib/nimbus";
import { showNotice } from "../lib/notice";
import { addNote, useNotes } from "../lib/notes";
import { describePaywallFailure } from "../lib/paywall-outcome";
import { useTheme } from "../lib/theme";
import { voidhash } from "../lib/voidhash";

export function NotesScreen() {
  const navigation = useNavigation<NotesNavigation>();
  const theme = useTheme();
  const notes = useNotes();
  const [pendingAction, setPendingAction] = useState<"create" | "export" | null>(null);

  const {
    error: perkError,
    hasAccess: isPro,
    isLoading: isCheckingAccess,
    isStale,
    refetch: refetchAccess,
  } = voidhash.useHasPerk(PRO_PERK);

  const { present } = voidhash.usePresentFlow(ONBOARDING_LOCATION);

  /**
   * Presents the paywall published for the location, or the app's own Upgrade
   * tab when it can't be shown. `present()` resolves once the paywall is
   * gone, with how it ended and what it reported, and rejects when nothing
   * could be shown.
   *
   * The generated declarations type this location: `input`, the `pickGoal`
   * handler and the result's `outcome` and `output` are all checked.
   */
  const presentUpgrade = useCallback(async () => {
    try {
      const result = await present({
        actions: {
          // The flow asks the app for a goal; here the notes decide.
          pickGoal: ({ current }) => ({ goal: notes.length > 0 ? "write-daily" : current }),
        },
        input: { credits: Math.max(0, FREE_NOTE_LIMIT - notes.length) },
      });
      if (result.outcome === "purchased" || result.outcome === "restored") {
        void refetchAccess();
      }
      voidhash.client.capture(EVENTS.paywallViewed, {
        location: ONBOARDING_LOCATION,
        outcome: result.outcome,
        presentation: "hosted",
        ...(result.output.goal === undefined ? {} : { goal: result.output.goal }),
      });
    } catch (error) {
      const failure = describePaywallFailure(error);
      // The Upgrade tab sells the same thing. It belongs to the tab navigator around this stack.
      navigation.getParent<TabsNavigation>()?.navigate("UpgradeTab", {
        params: { reason: failure.reason },
        screen: "Upgrade",
      });
    }
  }, [navigation, notes.length, present, refetchAccess]);

  const handleCreateNote = useCallback(async () => {
    if (!isPro && notes.length >= FREE_NOTE_LIMIT) {
      setPendingAction("create");
      await presentUpgrade();
      setPendingAction(null);
      return;
    }

    const nextNotes = addNote();
    voidhash.client.capture(EVENTS.noteCreated, {
      note_count: nextNotes.length,
      plan: isPro ? "pro" : "free",
    });

    const attributes = await voidhash.client.setPersonAttributes({
      notes_created: nextNotes.length,
    });
    if (attributes.isErr()) {
      console.warn("[nimbus] could not update notes_created", attributes.error.code);
    }
  }, [isPro, notes.length, presentUpgrade]);

  const handleExport = useCallback(async () => {
    voidhash.client.capture(EVENTS.exportRequested, { note_count: notes.length });

    if (isPro) {
      showNotice("Export ready", `${notes.length} notes exported as Markdown.`, "positive");
      return;
    }

    setPendingAction("export");
    await presentUpgrade();
    setPendingAction(null);
  }, [isPro, notes.length, presentUpgrade]);

  const remaining = Math.max(0, FREE_NOTE_LIMIT - notes.length);
  const quota = isPro
    ? "Unlimited notes and export."
    : `${remaining} of ${FREE_NOTE_LIMIT} notes left.`;

  return (
    <Screen>
      <Card subtitle={quota} title={isPro ? "Nimbus Pro" : "Nimbus Free"}>
        <View layout={{ flexDirection: "row", flexWrap: "wrap", gap: 8 }}>
          {isCheckingAccess ? (
            <Badge label="Checking access…" />
          ) : (
            <Badge label={isPro ? "pro" : "free"} tone={isPro ? "positive" : "neutral"} />
          )}
          {isStale ? <Badge label="Offline — last known access" tone="warning" /> : null}
        </View>
        {perkError !== null && !isStale ? (
          <Text color={theme.mutedText} fontSize={14} lineHeight={20}>
            Your access could not be refreshed, so free limits apply for now.
          </Text>
        ) : null}
      </Card>

      <View layout={{ gap: 12 }}>
        <Button
          disabled={pendingAction !== null}
          loading={pendingAction === "create"}
          onPress={() => {
            void handleCreateNote();
          }}
          title="New note"
        />
        <Button
          disabled={pendingAction !== null}
          loading={pendingAction === "export"}
          onPress={() => {
            void handleExport();
          }}
          title={isPro ? "Export notes" : "Export notes (Pro)"}
          variant="secondary"
        />
      </View>

      <Card title="Your notes">
        {notes.length === 0 ? (
          <Text color={theme.mutedText} fontSize={14} lineHeight={20}>
            No notes yet. Creating one captures a note_created event.
          </Text>
        ) : null}
        {notes.map((note, index) => (
          // A note opens on its own screen, pushed onto this tab's stack.
          <Pressable
            key={note.id}
            layout={{ gap: 4, paddingTop: index === 0 ? 0 : 12 }}
            onPress={() => navigation.push("Note", { id: note.id })}
          >
            {index === 0 ? null : (
              <View
                layout={{ height: 1, left: 0, position: "absolute", right: 0, top: 0 }}
                style={{ background: theme.border }}
              />
            )}
            <Text color={theme.text} fontSize={15} fontWeight="semibold">
              {note.title}
            </Text>
            <Text color={theme.mutedText} fontSize={14} lineHeight={20}>
              {note.body}
            </Text>
          </Pressable>
        ))}
      </Card>
    </Screen>
  );
}
