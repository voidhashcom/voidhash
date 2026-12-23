package types

import (
	"context"
	"fmt"
	"net/http"
	"os"
	"path/filepath"
	"slices"
	"strings"
	"time"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/codegen"
	"github.com/voidhashcom/voidhash/apps/cli/internal/projectconfig"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// eventsPollInterval is how often --watch reads the app's events at most:
// they are worked out from what the app sent, which costs more than a list
// of what was set up.
const eventsPollInterval = 2 * time.Minute

// typesEvents reports whether any of the files types the app's events.
func typesEvents(targets []target) bool {
	return slices.ContainsFunc(targets, func(file target) bool { return file.Events != projectconfig.EventsOff })
}

func fetchEvents(ctx context.Context, app *cli.App, projectID string) (api.SchemaEventsJsonEncoding, error) {
	fetched, err := cli.Fetch[api.SchemaEventsJsonEncoding](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.SchemaGetEvents(ctx, projectID)
	})
	return fetched.Value, err
}

// areEventsWithheld reports whether the events were not read because the
// credential may not read analytics, or the server does not offer them yet.
func areEventsWithheld(err error) bool {
	status := cli.APIErrorStatus(err)
	return status == http.StatusForbidden || status == http.StatusNotFound
}

// eventsFile is the path of the file that types a target's events, and as
// messages name it: the TypeScript file itself, or the one beside a Swift
// or Kotlin file.
func eventsFile(file target) (path, output string) {
	emitter, _ := codegen.For(file.Language)
	if beside, ok := emitter.(codegen.WithEvents); ok {
		companion, _ := beside.EventsCompanion(codegen.Schema{}, codegen.Options{Output: file.Output})
		return filepath.Join(filepath.Dir(file.path), filepath.Base(companion.Output)), companion.Output
	}
	return file.path, file.Output
}

// listedEvents are the events a target's file types now; ok is false when
// there is no such file, or it says nothing about events.
func listedEvents(file target) (names []string, ok bool) {
	path, _ := eventsFile(file)
	content, err := os.ReadFile(path)
	if err != nil {
		return nil, false
	}
	return codegen.ReadEvents(string(content))
}

// withEvents adds the app's events to schema, when a file types them. One
// whose events cannot be read is written without them, unless the file
// already types some, which would otherwise be lost.
func withEvents(ctx context.Context, app *cli.App, projectID string, schema codegen.Schema, targets []target) (codegen.Schema, error) {
	if !typesEvents(targets) {
		return schema, nil
	}
	read, err := fetchEvents(ctx, app, projectID)
	if areEventsWithheld(err) {
		for _, file := range targets {
			if file.Events == projectconfig.EventsOff {
				continue
			}
			if _, listed := listedEvents(file); listed || file.Events == projectconfig.EventsStrict {
				_, output := eventsFile(file)
				return schema, cli.Failf("Could not read the app's events, which %s types.", output).
					WithHint(fmt.Sprintf(`Sign in as someone who can read the app's analytics, or set "events": "off" in %s.`, projectconfig.FileName))
			}
		}
		app.Notef("The app's analytics events are not typed: they need permission to read its analytics.")
		return schema, nil
	}
	if err != nil {
		return schema, err
	}
	if read.HasMoreEvents {
		app.Notef("The app sends more than %d different events; only the ones it sends most are typed.", len(read.Events))
	}
	events := make([]codegen.Event, len(read.Events))
	for index, event := range read.Events {
		events[index].Name = event.Name
		for _, property := range event.Properties {
			types := make([]string, len(property.Types))
			for position, name := range property.Types {
				types[position] = string(name)
			}
			events[index].Properties = append(events[index].Properties, codegen.EventProperty{Name: property.Name, Types: types})
		}
	}
	return schema.WithEvents(events), nil
}

// eventsVerdict says what is wrong with the events a target's file types;
// empty when nothing is. Only events production received count: an event in
// test is often still being named. What does not fail the check, but is
// worth knowing, goes to a note.
func eventsVerdict(app *cli.App, file target, received api.SchemaEventsJsonEncoding) string {
	if file.Events == projectconfig.EventsOff || len(received.Events) == 0 {
		return ""
	}
	_, output := eventsFile(file)
	listed, ok := listedEvents(file)
	if !ok {
		app.Notef(`%s types none of the app's events yet. Run 'voidhash types generate' to add them, or set "events": "off" in %s.`, output, projectconfig.FileName)
		return ""
	}
	var production, test []string
	for _, event := range received.Events {
		if slices.Contains(listed, event.Name) {
			continue
		}
		if event.IsInProduction {
			production = append(production, event.Name)
		} else {
			test = append(test, event.Name)
		}
	}
	if len(test) > 0 {
		app.Notef("%s lacks %s, which only the test environment received so far.", output, named(test))
	}
	if len(production) == 0 {
		return ""
	}
	if received.HasMoreEvents {
		// Which events are among the listed ones then changes from day to day.
		app.Notef("%s lacks %s.", output, named(production))
		return ""
	}
	return "is stale: the app now sends " + named(production)
}

// named is the first few event names, quoted, and how many more there are.
func named(events []string) string {
	const shown = 5
	var quoted []string
	for _, name := range events[:min(len(events), shown)] {
		quoted = append(quoted, fmt.Sprintf("%q", name))
	}
	if more := len(events) - shown; more > 0 {
		return fmt.Sprintf("%s and %d more", strings.Join(quoted, ", "), more)
	}
	return strings.Join(quoted, ", ")
}
