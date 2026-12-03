import { useNavigation, useRoute } from "nitro-ui-navigation";
import { Text } from "nitro-ui-renderer";

import { Button } from "../components/button";
import { Card } from "../components/card";
import { Screen } from "../components/screen";
import type { NoteRoute, NotesNavigation } from "../navigation";
import { deleteNote, useNotes } from "../lib/notes";
import { useTheme } from "../lib/theme";

/**
 * One note, pushed onto the Notes tab's stack. The native back button and back gesture return
 * to the list; screen tracking records both screens either way.
 */
export function NoteScreen() {
  const navigation = useNavigation<NotesNavigation>();
  const { params } = useRoute<NoteRoute>();
  const theme = useTheme();
  const note = useNotes().find((candidate) => candidate.id === params.id);

  if (note === undefined) {
    return (
      <Screen>
        <Card subtitle="It was deleted." title="Note not found" />
      </Screen>
    );
  }

  return (
    <Screen>
      <Card subtitle={new Date(note.createdAt).toLocaleString()} title={note.title}>
        <Text color={theme.text} fontSize={16} lineHeight={22}>
          {note.body}
        </Text>
      </Card>
      <Button
        onPress={() => {
          // Deleting frees a slot of the free quota; Voidhash keeps the count it was sent.
          deleteNote(note.id);
          navigation.goBack();
        }}
        title="Delete note"
        variant="secondary"
      />
    </Screen>
  );
}
