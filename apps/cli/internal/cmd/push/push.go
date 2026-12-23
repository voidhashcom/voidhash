// Package push holds `voidhash push`: push notifications to the devices of
// a project's end users, and the push services they are sent through.
package push

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"net/http"
	"strconv"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type (
	notification  = api.PushNotificationJsonEncoding
	delivery      = api.PushNotificationDeliveryJsonEncoding
	configuration = api.PushNotificationConfigurationJsonEncoding
)

// New creates `voidhash push`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "push",
		Short: "Push notifications to your users' devices: send one, see how it went, set up push services.",
	}
	cmd.AddCommand(newSend(app), newCancel(app), newList(app), newDeliveries(app), newTopics(app), newConfig(app))
	return cmd
}

var statusLabels = map[api.PushNotificationStatus]string{
	api.PushNotificationStatusPending:       "queued",
	api.PushNotificationStatusInProgress:    "sending",
	api.PushNotificationStatusSucceeded:     "sent",
	api.PushNotificationStatusPartialFailed: "partly failed",
	api.PushNotificationStatusFailed:        "failed",
	api.PushNotificationStatusNoRecipients:  "no devices",
	api.PushNotificationStatusHeld:          "held",
	api.PushNotificationStatusNotSent:       "not sent",
	api.PushNotificationStatusScheduled:     "scheduled",
	api.PushNotificationStatusCancelled:     "cancelled",
}

// serviceShort and serviceLabels name a push service, falling back to what
// the API calls one this CLI does not know.
func serviceShort(service api.PushNotificationProviderType) string {
	switch service {
	case api.PushNotificationProviderTypeApns:
		return "APNs"
	case api.PushNotificationProviderTypeFcm:
		return "FCM"
	case api.PushNotificationProviderTypeExpo:
		return "Expo"
	}
	return string(service)
}

func serviceLabel(service api.PushNotificationProviderType) string {
	switch service {
	case api.PushNotificationProviderTypeApns:
		return "Apple Push Notification service"
	case api.PushNotificationProviderTypeFcm:
		return "Firebase Cloud Messaging"
	case api.PushNotificationProviderTypeExpo:
		return "Expo"
	}
	return string(service)
}

const setHint = "Set up a push service first: 'voidhash push config set apns ...', 'voidhash push config set fcm ...' or 'voidhash push config set expo'."

func listConfigurations(ctx context.Context, app *cli.App, projectID string) (cli.List[configuration], error) {
	return cli.ListAll[configuration](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.PushNotificationConfigurationsList(ctx, projectID, &api.PushNotificationConfigurationsListParams{Cursor: page.Cursor, Limit: page.Limit})
	})
}

func newSend(app *cli.App) *cobra.Command {
	const usage = `voidhash push send --to <person> --title "<title>" --body "<body>"`
	cmd := &cobra.Command{
		Use:   "send",
		Short: "Send a push notification to people's devices, now or later.",
		Long:  "Send a push notification to every device the people named, or the people in a cohort, registered. Shows who it reaches and asks first; --yes skips that, --dry-run only shows. The app's limits, quiet hours and topics apply to each person, unless it is --transactional. With --at or --cohort, who that is and their devices are read when it goes out; 'voidhash push cancel' calls it off until then. --inbox also saves it to the inbox your app shows, where people without push notifications find it too; limits and quiet hours don't keep it from them.",
		Example: `voidhash push send --to ada@example.com --title "Welcome back" --body "Your trial ends tomorrow"
voidhash push send --to user-42 --to user-43 --title Hi --body Hello --data screen=offers --yes
voidhash push send --to user-42 --title Hi --body Hello --dry-run
voidhash push send --cohort "Trial ending" --at "2027-03-01 09:00" --title "3 days left" --body "Keep Pro" --image https://cdn.example.com/pro.png --button "renew=Keep Pro"
voidhash push send --cohort "Trial ending" --title "3 days left" --body "Keep Pro" --inbox-only --inbox-until "2027-03-04 09:00"`,
	}
	to := cli.AddStringsFlag(cmd, "to", "", "A `person` to notify: their distinct id, email or id; repeat for each")
	cohortName := cmd.Flags().String("cohort", "", "Everyone in a `cohort`, by its name or id, instead of --to")
	at := cmd.Flags().String("at", "", "When to send it, at most 90 days ahead: a `time` such as \"2027-03-01 09:00\", in your time zone unless it names one")
	title := cmd.Flags().String("title", "", "The notification's title")
	body := cmd.Flags().String("body", "", "The notification's `text`")
	data := cli.AddStringsFlag(cmd, "data", "", "Data for your app, as `key=value`; repeat for each")
	topicName := cmd.Flags().String("topic", "", "What it is about: a `topic`'s name or id; only people subscribed to it get it")
	transactional := cmd.Flags().Bool("transactional", false, "About something they did or must know, such as a receipt: it passes the app's limits, quiet hours and topics")
	content := addContentFlags(cmd)
	inbox := addInboxFlags(cmd)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	dryRun := cli.AddDryRunFlag(cmd)
	output := cli.AddOutputFlags(cmd)

	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if len(*to) == 0 && *cohortName == "" {
			return cli.Usagef("Who should get it? Pass --to <person> for each person, or --cohort.").WithHint("Run it as: " + usage)
		}
		if len(*to) > 0 && *cohortName != "" {
			return cli.Usagef("--to and --cohort cannot be combined.").WithHint("Send it to each on its own.")
		}
		payload := map[string]any{}
		if err := content.addTo(app, payload); err != nil {
			return err
		}
		if err := inbox.addTo(app, payload); err != nil {
			return err
		}
		if *at != "" {
			sendAt, err := timeFlag(app, "--at", *at, "Leave --at out to send it now.")
			if err != nil {
				return err
			}
			payload["sendAt"] = sendAt
		}
		payloadData := map[string]string{}
		for _, pair := range *data {
			key, value, ok := strings.Cut(pair, "=")
			if !ok || key == "" {
				return cli.Usagef("--data takes key=value, not %s.", pair)
			}
			payloadData[key] = value
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id

		var group cohort
		if *cohortName != "" {
			if group, err = findCohort(ctx, app, projectID, *cohortName); err != nil {
				return err
			}
			payload["cohortId"] = group.Id
		}
		// Find everyone and check the push services first, so nothing is sent by halves. A message
		// for the inbox alone goes through none.
		var persons []person
		seen := map[string]bool{}
		named, err := cli.Each(ctx, *to, 4, func(ctx context.Context, input string) (person, error) {
			return findPerson(ctx, app, projectID, input)
		})
		if err != nil {
			return err
		}
		for _, found := range named {
			if !seen[found.Id] {
				seen[found.Id] = true
				persons = append(persons, found)
			}
		}
		configurations, err := listConfigurations(ctx, app, projectID)
		if err != nil {
			return err
		}
		var services []string
		for _, one := range configurations.Items {
			if one.IsEnabled {
				services = append(services, serviceShort(one.Type))
			}
		}
		if len(services) == 0 && !*inbox.only {
			return cli.Failf("%s has no push service turned on, so nothing can be sent.", target.Label()).WithHint(setHint)
		}
		topicID := ""
		if *topicName != "" {
			topics, err := listTopics(ctx, app, projectID)
			if err != nil {
				return err
			}
			about, err := cli.FindItem(topicKind, topics.Items, *topicName)
			if err != nil {
				return err
			}
			topicID = about.Id
		}
		messageTitle, err := app.RequireText(ctx, *title, cli.TextPrompt{What: "--title", Message: "Title", Usage: usage})
		if err != nil {
			return err
		}
		messageBody, err := app.RequireText(ctx, *body, cli.TextPrompt{What: "--body", Message: "Text", Usage: usage})
		if err != nil {
			return err
		}

		ids, names := make([]string, len(persons)), make([]string, len(persons))
		for index, one := range persons {
			ids[index], names[index] = one.Id, personKind.Label(one)
		}
		audience := strings.Join(names, ", ")
		if len(persons) > 1 {
			audience = fmt.Sprintf("%d people (%s)", len(persons), audience)
		}
		if group.Id != "" {
			audience = fmt.Sprintf("everyone in the cohort %s", group.Name)
			if group.MemberCount != nil {
				audience += fmt.Sprintf(", %d people now", *group.MemberCount)
			}
		}
		where := "on every device they registered, through " + strings.Join(services, " and ")
		if *inbox.only {
			where = "in your app's inbox only"
		} else if *inbox.too {
			where += ", and in your app's inbox"
		}
		summary := fmt.Sprintf("%q to %s, %s", messageTitle, audience, where)
		question := fmt.Sprintf("Send %s? It cannot be taken back.", summary)
		if sendAt, ok := payload["sendAt"].(string); ok {
			summary = fmt.Sprintf("%s, at %s", summary, formatMoment(app, sendAt))
			question = fmt.Sprintf("Schedule %s?", summary)
		}
		if *dryRun {
			app.Println(cli.Printable(fmt.Sprintf("Would send %s. Nothing was sent.", summary)))
			return nil
		}
		if err := app.ConfirmChange(ctx, *yes, question); err != nil {
			return err
		}
		payload["title"], payload["body"] = messageTitle, messageBody
		if len(ids) > 0 {
			payload["personIds"] = ids
		}
		if len(payloadData) > 0 {
			payload["data"] = payloadData
		}
		if topicID != "" {
			payload["topicId"] = topicID
		}
		if *transactional {
			payload["isTransactional"] = true
		}
		encoded, err := json.Marshal(payload)
		if err != nil {
			return err
		}
		// One key for the send, so a request repeated after a lost answer notifies nobody twice.
		idempotencyKey := app.NewID()
		sent, err := cli.Fetch[api.AcceptedPushNotificationJsonEncoding](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PushNotificationsCreateWithBody(ctx, projectID, &api.PushNotificationsCreateParams{IdempotencyKey: &idempotencyKey}, "application/json", bytes.NewReader(encoded))
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"push_notifications_not_configured": setHint,
				"push_topic_not_found":              "'voidhash push topics' shows the app's topics.",
				"push_notifications_not_enabled":    "Push notifications are not enabled for this organization; contact Voidhash to turn them on.",
			})
		}
		id, devices := sent.Value.Id, sent.Value.DeviceCount
		if sent.Value.Status == api.PushNotificationStatusScheduled {
			when := "It goes out within a minute"
			if _, isLater := payload["sendAt"]; isLater && sent.Value.ScheduledFor != nil {
				when = "It goes out " + formatMoment(app, *sent.Value.ScheduledFor)
			}
			return app.PrintItem(mode, sent, fmt.Sprintf("%s (%s). Call it off until then with 'voidhash push cancel %s'.", when, id, id))
		}
		inInbox := sent.Value.InboxCount
		if *inbox.only {
			if inInbox == 0 {
				return app.PrintItem(mode, sent, fmt.Sprintf("Saved to nobody's inbox: they aren't subscribed to its topic (%s).", id))
			}
			return app.PrintItem(mode, sent, fmt.Sprintf("Saved to the inbox of %s (%s). 'voidhash push list' shows how many read it.", people(inInbox), id))
		}
		if devices == 0 && inInbox > 0 {
			return app.PrintItem(mode, sent, fmt.Sprintf("Saved to the inbox of %s (%s). None of their devices is registered for push.", people(inInbox), id))
		}
		if devices == 0 {
			return app.PrintItem(mode, sent, fmt.Sprintf("Sent %s, but none of their devices is registered for push, so it reaches nobody. Your app registers a device once its user allows notifications.", id))
		}
		kept := keptBack(app, sent.Value.HeldCount, sent.Value.CappedCount, sent.Value.UnsubscribedCount, sent.Value.DroppedCount, sent.Value.HeldUntil)
		also := ""
		if inInbox > 0 {
			also = fmt.Sprintf(" It is in the inbox of %s.", people(inInbox))
		}
		switch sent.Value.Status {
		case api.PushNotificationStatusHeld:
			return app.PrintItem(mode, sent, fmt.Sprintf("Not sent yet: %s. Follow it with 'voidhash push deliveries %s'.%s", kept, id, also))
		case api.PushNotificationStatusNotSent:
			return app.PrintItem(mode, sent, fmt.Sprintf("Not sent to any of their devices: %s (%s).%s", kept, id, also))
		}
		plural := "s"
		if devices == 1 {
			plural = ""
		}
		if kept != "" {
			return app.PrintItem(mode, sent, fmt.Sprintf("Sending %s to part of their %d device%s: %s. Follow it with 'voidhash push deliveries %s'.%s", id, devices, plural, kept, id, also))
		}
		return app.PrintItem(mode, sent, fmt.Sprintf("Sending to %d device%s (%s). Follow it with 'voidhash push deliveries %s'.%s", devices, plural, id, id, also))
	}
	return cmd
}

// titleOf is the title of a sent notification, when it is still kept.
func titleOf(n notification) string {
	if n.IsMessagePurged {
		return "(no longer kept)"
	}
	if title, ok := n.Message["title"].(string); ok {
		return title
	}
	return "-"
}

func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "list",
		Short:   "List the latest push notifications with how many devices each reached, failed or skipped.",
		Long:    "List the latest push notifications. ACCEPTED counts the devices whose push service took it; DELIVERED the ones that told Voidhash they got it, which not every device can, so it is a lower bound. INBOX counts the people who got it in your app's inbox and READ those who read it there.",
		Example: "voidhash push list\nvoidhash push list --status scheduled\nvoidhash push list --limit 50 --json",
	}
	limit := cmd.Flags().Int("limit", 20, "How many of the latest to show, at most 100")
	status := cli.AddChoiceFlag(cmd, "status", "", []string{"scheduled", "pending", "in_progress", "succeeded", "partial_failed", "failed", "no_recipients", "held", "not_sent", "cancelled"}, "", "Only the ones in this state")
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
		count := min(max(*limit, 1), 100)
		filter := api.PushNotificationsListParams{Limit: &count}
		if *status != "" {
			wanted := api.PushNotificationStatus(*status)
			filter.Status = &wanted
		}
		notifications, _, err := cli.FetchPage[notification](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PushNotificationsList(ctx, target.Project.Id, &filter)
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(notifications)
		case cli.Quiet:
			app.PrintIDs(notifications)
			return nil
		}
		skipped, isAnyKeptBack, isAnyInInbox := false, false, false
		for _, one := range notifications.Items {
			skipped = skipped || one.SkippedCount > 0
			isAnyInInbox = isAnyInInbox || one.InboxExpiresAt != nil
			isAnyKeptBack = isAnyKeptBack || keptBack(app, one.HeldCount, one.CappedCount, one.UnsubscribedCount, one.DroppedCount, nil) != ""
		}
		columns := []cli.Column[notification]{
			{Header: "SENT", Cell: func(n notification) string {
				if n.ScheduledFor == nil {
					return app.FormatTimeAgo(n.CreatedAt)
				}
				if n.Status == api.PushNotificationStatusScheduled || n.Status == api.PushNotificationStatusCancelled {
					return formatMoment(app, *n.ScheduledFor)
				}
				return app.FormatTimeAgo(*n.ScheduledFor)
			}},
			{Header: "TITLE", Cell: titleOf},
			{Header: "STATUS", Cell: func(n notification) string {
				label, ok := statusLabels[n.Status]
				if !ok {
					label = string(n.Status)
				}
				if n.StopReason != nil {
					if why, ok := stopReasons[*n.StopReason]; ok {
						label += ", " + why
					}
				}
				return label
			}},
			{Header: "DEVICES", Cell: func(n notification) string { return strconv.Itoa(n.DeviceCount) }},
			{Header: "ACCEPTED", Cell: func(n notification) string { return strconv.Itoa(n.SucceededCount) }},
			// None is what a push nobody could report looks like too, so it isn't a zero.
			{Header: "DELIVERED", Cell: func(n notification) string {
				if n.DeliveredCount == 0 {
					return "-"
				}
				return strconv.Itoa(n.DeliveredCount)
			}},
			{Header: "FAILED", Cell: func(n notification) string { return strconv.Itoa(n.FailedCount) }},
			{Header: "SKIPPED", Cell: func(n notification) string { return strconv.Itoa(n.SkippedCount) }},
		}
		if isAnyInInbox {
			inInbox := func(count func(notification) int) func(notification) string {
				return func(n notification) string {
					if n.InboxExpiresAt == nil {
						return "-"
					}
					return strconv.Itoa(count(n))
				}
			}
			columns = append(columns,
				cli.Column[notification]{Header: "INBOX", Cell: inInbox(func(n notification) int { return n.InboxCount })},
				cli.Column[notification]{Header: "READ", Cell: inInbox(func(n notification) int { return n.InboxReadCount })},
			)
		}
		if isAnyKeptBack {
			columns = append(columns, cli.Column[notification]{Header: "KEPT BACK", Cell: func(n notification) string {
				if kept := keptBack(app, n.HeldCount, n.CappedCount, n.UnsubscribedCount, n.DroppedCount, n.HeldUntil); kept != "" {
					return kept
				}
				return "-"
			}})
		}
		columns = append(columns, cli.Column[notification]{Header: "ID", Cell: func(n notification) string { return n.Id }})
		empty := "No push notifications sent yet. Send one with 'voidhash push send'."
		if *status != "" {
			empty = "No push notification is in this state."
		}
		cli.PrintTable(app, columns, notifications.Items, empty)
		if skipped {
			app.Notef("Skipped devices use a push service the app has not turned on; 'voidhash push config list' shows them.")
		}
		return nil
	}
	return cmd
}

var pushKind = cli.ItemKind[notification]{
	Noun:        "push notification",
	ID:          func(n notification) string { return n.Id },
	Label:       func(n notification) string { return titleOf(n) + " (" + n.Id + ")" },
	ListCommand: "voidhash push list",
}

func newDeliveries(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "deliveries",
		Short:   "Show how a push notification reached each device, and why deliveries failed.",
		Long:    "Show how a push notification reached each device, and why deliveries failed. DELIVERED is when the device said it got it; not every device can. Without an id it asks which of the latest, on a terminal.",
		Example: "voidhash push deliveries push_123\nvoidhash push deliveries push_123 --failed",
	}
	cli.SetArgs(cmd, cli.Arg{Name: "push", Help: "The push notification's id, as 'voidhash push list' shows", Optional: true})
	failed := cmd.Flags().Bool("failed", false, "Only deliveries that failed or gave up")
	project := cli.AddProjectFlag(cmd)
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
		if pushID == "" {
			if !app.IsInteractive() {
				return cli.Usagef("Missing the push notification.").
					WithHint("Run it as: voidhash push deliveries <push>; 'voidhash push list' shows their ids.")
			}
			latest := 20
			recent, _, err := cli.FetchPage[notification](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.PushNotificationsList(ctx, projectID, &api.PushNotificationsListParams{Limit: &latest})
			})
			if err != nil {
				return err
			}
			chosen, err := cli.ChooseItem(ctx, app, pushKind, recent.Items, "")
			if err != nil {
				return err
			}
			pushID = chosen.Id
		}
		// The API filters by one status at a time: failures are two listings.
		statuses := []*api.PushNotificationDeliveryStatus{nil}
		if *failed {
			gaveUp, failedOnce := api.PushNotificationDeliveryStatusExhausted, api.PushNotificationDeliveryStatusFailed
			statuses = []*api.PushNotificationDeliveryStatus{&failedOnce, &gaveUp}
		}
		listings, err := cli.Each(ctx, statuses, 2, func(ctx context.Context, status *api.PushNotificationDeliveryStatus) (cli.List[delivery], error) {
			return cli.ListAll[delivery](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
				return c.PushNotificationsListDeliveries(ctx, projectID, pushID, &api.PushNotificationsListDeliveriesParams{Cursor: page.Cursor, Limit: page.Limit, Status: status})
			})
		})
		if err != nil {
			return err
		}
		var deliveries cli.List[delivery]
		for _, listed := range listings {
			deliveries.Items = append(deliveries.Items, listed.Items...)
			deliveries.Raw = append(deliveries.Raw, listed.Raw...)
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(deliveries)
		case cli.Quiet:
			app.PrintIDs(deliveries)
			return nil
		}
		empty := "It reached no devices."
		if *failed {
			empty = "No delivery failed."
		}
		cli.PrintTable(app, []cli.Column[delivery]{
			{Header: "PERSON", Cell: func(d delivery) string { return d.PersonId }},
			{Header: "SERVICE", Cell: func(d delivery) string { return serviceShort(d.Provider) }},
			{Header: "STATUS", Cell: func(d delivery) string { return deliveryStatus(app, d) }},
			{Header: "DELIVERED", Cell: func(d delivery) string {
				if d.DeliveredAt == nil {
					return "-"
				}
				return formatMoment(app, *d.DeliveredAt)
			}},
			{Header: "ATTEMPTS", Cell: func(d delivery) string { return fmt.Sprintf("%d/%d", d.AttemptCount, d.MaxAttempts) }},
			{Header: "ERROR", Cell: func(d delivery) string {
				if d.LastError == nil {
					return "-"
				}
				return *d.LastError
			}},
			{Header: "ID", Cell: func(d delivery) string { return d.Id }},
		}, deliveries.Items, empty)
		return nil
	}
	return cmd
}
