package push

import (
	"context"
	"encoding/json"
	"fmt"
	"net/http"
	"os"
	"path/filepath"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type cohort = api.AnalyticsCohortJsonEncoding

var cohortKind = cli.ItemKind[cohort]{
	Noun:  "cohort",
	ID:    func(c cohort) string { return c.Id },
	Label: func(c cohort) string { return c.Name + " (" + c.Id + ")" },
	Names: func(c cohort) []string { return []string{c.Name} },
}

func findCohort(ctx context.Context, app *cli.App, projectID, input string) (cohort, error) {
	cohorts, err := cli.ListAll[cohort](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.AnalyticsCohortsList(ctx, projectID, &api.AnalyticsCohortsListParams{Cursor: page.Cursor, Limit: page.Limit})
	})
	if err != nil {
		return cohort{}, err
	}
	return cli.FindItem(cohortKind, cohorts.Items, input)
}

// contentFlags are what a push can show and do beyond its title and text.
type contentFlags struct {
	cmd                                                   *cobra.Command
	subtitle, image, url, thread, interruption, localized *string
	buttons, buttonURLs                                   *[]string
	relevance                                             *float64
	badgeIncrement                                        *int
}

func addContentFlags(cmd *cobra.Command) contentFlags {
	return contentFlags{
		cmd:            cmd,
		image:          cmd.Flags().String("image", "", "An image to show, at an https `address`; best under 1 MB"),
		url:            cmd.Flags().String("url", "", "The `address` your app is given when the notification is tapped"),
		buttons:        cli.AddStringsFlag(cmd, "button", "", "A button, as `id=title`, up to 3; repeat for each"),
		buttonURLs:     cli.AddStringsFlag(cmd, "button-url", "", "The address your app is given when a button is pressed, as `id=address`; repeat for each"),
		localized:      cmd.Flags().String("localized", "", `A JSON `+"`file`"+` with the words by language: {"pt": {"title": "...", "body": "..."}}`),
		subtitle:       cmd.Flags().String("subtitle", "", "A second line under the title, on Apple devices"),
		thread:         cmd.Flags().String("thread", "", "The `id` of the group Apple devices show it in"),
		interruption:   cli.AddChoiceFlag(cmd, "interruption", "", []string{"passive", "active", "time_sensitive"}, "", "How loudly Apple devices announce it"),
		relevance:      cmd.Flags().Float64("relevance", 0, "How much it matters among your app's notifications on Apple devices, from 0 to 1"),
		badgeIncrement: cmd.Flags().Int("badge-increment", 0, "How much to raise the number on the app icon by, on Apple devices"),
	}
}

// addTo puts the flags passed into the send's payload. What is wrong with an address, a length or
// a language is the API's to say; this only reads what was typed.
func (f contentFlags) addTo(app *cli.App, payload map[string]any) error {
	for _, one := range []struct {
		field string
		value string
	}{{"subtitle", *f.subtitle}, {"imageUrl", *f.image}, {"url", *f.url}, {"threadId", *f.thread}, {"interruptionLevel", *f.interruption}} {
		if one.value != "" {
			payload[one.field] = one.value
		}
	}
	if f.cmd.Flags().Changed("relevance") {
		payload["relevanceScore"] = *f.relevance
	}
	if f.cmd.Flags().Changed("badge-increment") {
		payload["badgeIncrement"] = *f.badgeIncrement
	}

	var actions []map[string]any
	for _, pair := range *f.buttons {
		id, title, ok := strings.Cut(pair, "=")
		if !ok || id == "" || title == "" {
			return cli.Usagef("--button takes id=title, not %s.", pair).
				WithHint(`Your app gets the id when the button is pressed, such as --button "renew=Renew now".`)
		}
		actions = append(actions, map[string]any{"id": id, "title": title})
	}
	for _, pair := range *f.buttonURLs {
		id, address, ok := strings.Cut(pair, "=")
		if !ok || id == "" || address == "" {
			return cli.Usagef("--button-url takes id=address, not %s.", pair)
		}
		isKnown := false
		for _, action := range actions {
			if action["id"] == id {
				action["url"], isKnown = address, true
			}
		}
		if !isKnown {
			return cli.Usagef("--button-url names the button %s, but there is no --button %s=...", id, id)
		}
	}
	if len(actions) > 0 {
		payload["actions"] = actions
	}

	if *f.localized != "" {
		path := *f.localized
		if !filepath.IsAbs(path) {
			path = filepath.Join(app.Dir, path)
		}
		content, err := os.ReadFile(path)
		if err != nil {
			return cli.Usagef("Could not read %s.", *f.localized).WithHint("Check the file path and permissions.")
		}
		var words map[string]map[string]string
		if err := json.Unmarshal(content, &words); err != nil {
			return cli.Usagef("%s does not hold the words by language.", *f.localized).
				WithHint(`Write it as {"pt": {"title": "...", "body": "..."}, "pt-BR": {"title": "...", "body": "..."}}.`)
		}
		payload["localized"] = words
	}
	return nil
}

// timeFlag reads a time to come: one with its zone, or without in the person's own.
func timeFlag(app *cli.App, flag, given, passedHint string) (string, error) {
	at, err := time.Parse(time.RFC3339, given)
	for _, layout := range []string{"2006-01-02 15:04", "2006-01-02T15:04"} {
		if err != nil {
			at, err = time.ParseInLocation(layout, given, app.Location)
		}
	}
	if err != nil {
		return "", cli.Usagef("%s %q is not a time.", flag, given).
			WithHint(`Pass one in your time zone such as "2027-03-01 09:00", or with its zone such as 2027-03-01T09:00:00Z.`)
	}
	if !at.After(app.Now()) {
		return "", cli.Usagef("%s %s has passed.", flag, given).WithHint(passedHint)
	}
	return at.UTC().Format(time.RFC3339), nil
}

var stopReasons = map[api.PushNotificationJsonEncodingStopReason]string{
	api.PushNotificationJsonEncodingStopReasonCohortDeleted:     "its cohort was deleted",
	api.PushNotificationJsonEncodingStopReasonCohortUnavailable: "its cohort can't be worked out",
	api.PushNotificationJsonEncodingStopReasonMessageErased:     "its message was erased",
	api.PushNotificationJsonEncodingStopReasonTooLate:           "it was too late to send",
}

func newCancel(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "cancel",
		Short:   "Call off a push notification that is still scheduled.",
		Long:    "Call off a push notification that is still scheduled, so nobody gets it. One that is being sent or was sent cannot be called off. Without an id it asks which of the scheduled ones, on a terminal.",
		Example: "voidhash push list --status scheduled\nvoidhash push cancel push_123 --yes",
	}
	cli.SetArgs(cmd, cli.Arg{Name: "push", Help: "The push notification's id, as 'voidhash push list --status scheduled' shows", Optional: true})
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id
		pushID := cli.ArgAt(args, 0)
		if pushID == "" && !app.IsInteractive() {
			return cli.Usagef("Missing the push notification.").
				WithHint("Run it as: voidhash push cancel <push>; 'voidhash push list --status scheduled' shows their ids.")
		}
		status := api.PushNotificationStatusScheduled
		scheduled, err := cli.ListAll[notification](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.PushNotificationsList(ctx, projectID, &api.PushNotificationsListParams{Cursor: page.Cursor, Limit: page.Limit, Status: &status})
		})
		if err != nil {
			return err
		}
		if pushID == "" {
			if len(scheduled.Items) == 0 {
				return cli.Failf("%s has no scheduled push notification.", target.Label())
			}
			chosen, err := cli.ChooseItem(ctx, app, pushKind, scheduled.Items, "")
			if err != nil {
				return err
			}
			pushID = chosen.Id
		}
		for _, one := range scheduled.Items {
			if one.Id != pushID {
				continue
			}
			when := ""
			if one.ScheduledFor != nil {
				when = ", which goes out " + formatMoment(app, *one.ScheduledFor)
			}
			if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Cancel %q%s? It cannot be scheduled again.", titleOf(one), when)); err != nil {
				return err
			}
		}
		// One that isn't scheduled any more is the API's to refuse, with why.
		cancelled, err := cli.Fetch[notification](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PushNotificationsCancel(ctx, projectID, pushID)
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"push_notification_not_scheduled": fmt.Sprintf("'voidhash push deliveries %s' shows how it went.", pushID),
			})
		}
		return app.PrintItem(mode, cancelled, fmt.Sprintf("Cancelled %s. Nobody gets it.", pushKind.Label(cancelled.Value)))
	}
	return cmd
}
