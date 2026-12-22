package push

import (
	"context"
	"fmt"
	"net/http"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type topic = api.PushNotificationTopicJsonEncoding

var topicKind = cli.ItemKind[topic]{
	Noun:        "push topic",
	ID:          func(t topic) string { return t.Id },
	Label:       func(t topic) string { return t.Name + " (" + t.Id + ")" },
	ListCommand: "voidhash push topics",
	Names:       func(t topic) []string { return []string{t.Name} },
}

// listTopics is the topics a push can be about: the archived ones cannot be sent about.
func listTopics(ctx context.Context, app *cli.App, projectID string) (cli.List[topic], error) {
	all, err := cli.ListAll[topic](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.PushNotificationTopicsList(ctx, projectID, &api.PushNotificationTopicsListParams{Cursor: page.Cursor, Limit: page.Limit})
	})
	if err != nil {
		return all, err
	}
	var active cli.List[topic]
	for index, one := range all.Items {
		if !one.IsArchived {
			active.Items = append(active.Items, one)
			active.Raw = append(active.Raw, all.Raw[index])
		}
	}
	return active, nil
}

func newTopics(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "topics",
		Short:   "List what the app's push notifications can be about, for people to subscribe to.",
		Example: "voidhash push topics\nvoidhash push send --to user-42 --topic \"Tips and offers\" --title Hi --body Hello",
	}
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		topics, err := listTopics(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(topics)
		case cli.Quiet:
			app.PrintIDs(topics)
			return nil
		}
		cli.PrintTable(app, []cli.Column[topic]{
			{Header: "TOPIC", Cell: func(t topic) string { return t.Name }},
			{Header: "WITHOUT A CHOICE", Cell: func(t topic) string {
				if t.IsSubscribedByDefault {
					return "subscribed"
				}
				return "not subscribed"
			}},
			{Header: "ID", Cell: func(t topic) string { return t.Id }},
		}, topics.Items, "No push topics yet. Create them in Studio, under Settings → Notifications.")
		return nil
	}
	return cmd
}

// formatMoment is a time still to come, to the minute, in the person's time zone.
func formatMoment(app *cli.App, iso string) string {
	parsed, err := time.Parse(time.RFC3339, iso)
	if err != nil {
		return iso
	}
	return parsed.In(app.Location).Format("Jan 2 15:04 MST")
}

// keptBack says from how many devices a send was held or kept, and why; empty when from none.
func keptBack(app *cli.App, held, capped, unsubscribed, dropped int, heldUntil *string) string {
	var parts []string
	if held > 0 {
		part := fmt.Sprintf("%d held for quiet hours", held)
		if heldUntil != nil {
			part += " until " + formatMoment(app, *heldUntil)
		}
		parts = append(parts, part)
	}
	for _, one := range []struct {
		count int
		why   string
	}{{capped, "over a limit"}, {unsubscribed, "not subscribed to the topic"}, {dropped, "dropped"}} {
		if one.count > 0 {
			parts = append(parts, fmt.Sprintf("%d %s", one.count, one.why))
		}
	}
	return strings.Join(parts, ", ")
}

var dropReasons = map[api.PushNotificationDeliveryJsonEncodingDropReason]string{
	api.PushNotificationDeliveryJsonEncodingDropReasonExpired:       "expired",
	api.PushNotificationDeliveryJsonEncodingDropReasonHeldTooLong:   "held too long",
	api.PushNotificationDeliveryJsonEncodingDropReasonSignedOut:     "signed out",
	api.PushNotificationDeliveryJsonEncodingDropReasonPersonDeleted: "person deleted",
	api.PushNotificationDeliveryJsonEncodingDropReasonMessageErased: "message erased",
}

func deliveryStatus(app *cli.App, d delivery) string {
	switch d.Status {
	case api.PushNotificationDeliveryStatusExhausted:
		return "gave up"
	case api.PushNotificationDeliveryStatusHeld:
		if d.HeldUntil != nil {
			return "held until " + formatMoment(app, *d.HeldUntil)
		}
	case api.PushNotificationDeliveryStatusCapped:
		return "over a limit"
	case api.PushNotificationDeliveryStatusUnsubscribed:
		return "not subscribed"
	case api.PushNotificationDeliveryStatusDropped:
		if d.DropReason != nil {
			if reason, ok := dropReasons[*d.DropReason]; ok {
				return "dropped, " + reason
			}
		}
	}
	return string(d.Status)
}
