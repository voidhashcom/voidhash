package ads

import (
	"context"
	"fmt"
	"net/http"
	"slices"
	"strconv"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	voidhash "github.com/voidhashcom/voidhash/libraries/go"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type website = api.WebConversionDestination

var websiteKind = cli.ItemKind[website]{
	Noun:          "website",
	ID:            func(w website) string { return w.Id },
	Label:         func(w website) string { return w.Host + " (Pixel " + w.PixelId + ")" },
	ListCommand:   "voidhash ads website list",
	CreateCommand: "voidhash ads website set",
	Keys:          func(w website) []string { return []string{w.Host} },
}

var websiteArg = cli.Arg{Name: "website", Help: "The website: its host or id", Optional: true}

func listWebsites(ctx context.Context, app *cli.App, projectID string) (cli.List[website], error) {
	return cli.ListAll[website](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.WebConversionDestinationsList(ctx, projectID, &api.WebConversionDestinationsListParams{Cursor: page.Cursor, Limit: page.Limit})
	})
}

func websiteEvents(w website) string {
	events := []string{}
	for _, event := range w.Events {
		events = append(events, event.Kind+" as "+event.Name)
	}
	if len(events) == 0 {
		return "-"
	}
	return strings.Join(events, ", ")
}

// reasonCounts is counts by reason in one line, the largest first: "71 no ad data sharing, 6 reversed".
func reasonCounts(counts map[string]int) string {
	reasons := make([]string, 0, len(counts))
	for reason := range counts {
		reasons = append(reasons, reason)
	}
	slices.SortFunc(reasons, func(a, b string) int {
		if counts[a] != counts[b] {
			return counts[b] - counts[a]
		}
		return strings.Compare(a, b)
	})
	for index, reason := range reasons {
		reasons[index] = fmt.Sprintf("%d %s", counts[reason], strings.ReplaceAll(reason, "_", " "))
	}
	if len(reasons) == 0 {
		return "-"
	}
	return strings.Join(reasons, ", ")
}

func newWebsite(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "website",
		Short: "Manage the websites whose payments go to their Meta Pixel.",
		Long:  "Manage the websites whose payments Voidhash sends to their Meta Pixel. A payment is sent once: a website takes its payment providers' payments over from the app's purchase delivery, and app purchases stay with app destinations. Only people who agreed to share data with ad platforms are included.",
	}
	cmd.AddCommand(newWebsiteList(app), newWebsiteSet(app), newWebsitePreview(app), newWebsiteEvent(app), newWebsiteDelete(app))
	return cmd
}

func newWebsiteList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "list", Short: "List the websites, with what was sent and withheld in the last seven days."}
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
		websites, err := listWebsites(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(websites)
		case cli.Quiet:
			app.PrintIDs(websites)
			return nil
		}
		cli.PrintTable(app, []cli.Column[website]{
			{Header: "HOST", Cell: func(w website) string { return w.Host }},
			{Header: "PIXEL", Cell: func(w website) string { return w.PixelId }},
			{Header: "ENABLED", Cell: func(w website) string { return strconv.FormatBool(w.IsEnabled) }},
			{Header: "EVENTS", Cell: websiteEvents},
			{Header: "ACCEPTED", Cell: func(w website) string { return strconv.Itoa(w.Delivery.Acknowledged) }},
			{Header: "WAITING", Cell: func(w website) string { return strconv.Itoa(w.Delivery.Pending) }},
			{Header: "WITHHELD", Cell: func(w website) string { return reasonCounts(w.Delivery.WithheldByReason) }},
			{Header: "FAILED", Cell: func(w website) string { return reasonCounts(w.Delivery.FailedByReason) }},
			{Header: "LAST ERROR", Cell: func(w website) string { return orDash(w.LastError) }},
			{Header: "ID", Cell: func(w website) string { return w.Id }},
		}, websites.Items, "No websites yet. Add one with 'voidhash ads website set'.")
		return nil
	}
	return cmd
}

// websiteFlags are the settings that `set` stores and `preview` tries.
type websiteFlags struct {
	pixel     *string
	providers *[]string
	events    *[]string
}

func addWebsiteFlags(cmd *cobra.Command) websiteFlags {
	return websiteFlags{
		pixel:     cmd.Flags().String("pixel-id", "", "Numeric id of the Meta Pixel installed on the website"),
		providers: cli.AddStringsFlag(cmd, "provider", "", "Payment provider whose payments happen on the website: stripe, a payment source's slug or name, or its id; repeat for each"),
		events:    cli.AddStringsFlag(cmd, "event", "", "Repeat for trial_start, subscription_start (the first paid charge, also after a trial), purchase or renewal. subscription_start=Purchase sends it as Purchase"),
	}
}

func (f websiteFlags) body(ctx context.Context, app *cli.App, projectID string) (reports.Body, error) {
	if *f.pixel == "" {
		return nil, cli.Usagef("Pass --pixel-id.")
	}
	events := []voidhash.ConversionEvent{}
	for _, event := range *f.events {
		kind, name, _ := strings.Cut(event, "=")
		events = append(events, voidhash.ConversionEvent{Kind: kind, Name: name})
	}
	ids := []string{}
	if len(*f.providers) > 0 {
		all, err := catalog.ListProviders(ctx, app, projectID)
		if err != nil {
			return nil, err
		}
		for _, input := range *f.providers {
			found, err := cli.FindItem(catalog.ProviderKind, all.Items, input)
			if err != nil {
				return nil, err
			}
			ids = append(ids, found.Id)
		}
	}
	return reports.Body{"pixelId": *f.pixel, "paymentProviderIds": ids, "events": events}, nil
}

var hostArg = cli.Arg{Name: "host", Help: "The website's host in lower case, such as shop.example.com", Optional: true}

func requireHost(ctx context.Context, app *cli.App, args []string, usage string) (string, error) {
	return app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "host", Message: "Website host", Usage: usage})
}

func newWebsiteSet(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "set",
		Short: "Create or replace what a website sends to its Pixel.",
		Long:  "Create or replace what a website sends to its Pixel. It replaces every setting, so pass them all; omit the token to keep it. Enabling starts with the next payment: earlier ones are never sent. Disabling drops what is waiting. Run 'voidhash ads website preview' first to see what the settings would have sent.",
		Example: `voidhash ads website set shop.example.com --pixel-id 1234567890 --provider stripe --event trial_start --event subscription_start=Purchase --disable
voidhash ads website set shop.example.com --pixel-id 1234567890 --provider stripe --event purchase --enable --token-file - < token.txt`,
	}
	cli.SetArgs(cmd, hostArg)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	settings := addWebsiteFlags(cmd)
	enable := cmd.Flags().Bool("enable", false, "Send the website's payments from now on")
	disable := cmd.Flags().Bool("disable", false, "Store the settings without sending")
	file := cmd.Flags().String("token-file", "", "Meta access token file, or - for standard input")
	clearToken := cmd.Flags().Bool("clear-token", false, "Remove the stored token while disabled")
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if *enable == *disable {
			return cli.Usagef("Choose --enable or --disable.")
		}
		if *clearToken && (*enable || *file != "") {
			return cli.Usagef("--clear-token needs --disable and no --token-file.")
		}
		if *enable && (len(*settings.events) == 0 || len(*settings.providers) == 0) {
			return cli.Usagef("Choose at least one --event and one --provider to send payments.")
		}
		host, err := requireHost(ctx, app, args, "voidhash ads website set <host>")
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		body, err := settings.body(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		body["isEnabled"] = *enable
		if *clearToken {
			body["credential"] = nil
		}
		if *file != "" {
			token, err := inputFile(app, *file, "access token")
			if err != nil {
				return err
			}
			body["credential"] = token
		}
		question := fmt.Sprintf("Store %s's settings for %s without sending? Payments waiting to be sent are dropped.", host, target.Label())
		if *enable {
			question = fmt.Sprintf("Send new payments of %s to Meta Pixel %s for %s? The app's other purchase delivery stops sending them.", host, *settings.pixel, target.Label())
		}
		if err := app.ConfirmChange(ctx, *yes, question); err != nil {
			return err
		}
		result, err := cli.Fetch[website](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.WebConversionDestinationsUpsertWithBody(ctx, target.Project.Id, "meta_"+host, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		w := result.Value
		return app.PrintItem(mode, result, cli.FormatFields([]cli.Field{
			{Label: "ID", Value: w.Id}, {Label: "Host", Value: w.Host}, {Label: "Pixel", Value: w.PixelId},
			{Label: "Events", Value: websiteEvents(w)}, {Label: "Enabled", Value: strconv.FormatBool(w.IsEnabled)},
			{Label: "Token set", Value: strconv.FormatBool(w.HasCredential)}, {Label: "Sending since", Value: orDash(w.EnabledAt)},
		}))
	}
	return cmd
}

func newWebsitePreview(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "preview",
		Short:   "See what settings would have sent. Nothing is sent or stored.",
		Long:    "See what settings would have sent over the last days, with consent and refunds as they are now. Nothing is sent or stored, and it needs no token.",
		Example: "voidhash ads website preview shop.example.com --pixel-id 1234567890 --provider stripe --event subscription_start=Purchase --event purchase --days 28",
	}
	cli.SetArgs(cmd, hostArg)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	settings := addWebsiteFlags(cmd)
	days := cmd.Flags().Int("days", 7, "Days of payments to try, at most 30")
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		if *days < 1 || *days > 30 {
			return cli.Usagef("--days must be from 1 to 30.")
		}
		host, err := requireHost(ctx, app, args, "voidhash ads website preview <host>")
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		body, err := settings.body(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		body["destinationKey"], body["days"] = "meta_"+host, *days
		fetched, err := cli.Fetch[api.WebConversionPreview](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.WebConversionDestinationsExplainWithBody(ctx, target.Project.Id, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(fetched)
		}
		preview := fetched.Value
		values := []string{}
		for _, value := range preview.Values {
			values = append(values, reports.FormatMoney(float64(value.Amount), value.Currency))
		}
		if len(values) == 0 {
			values = []string{"-"}
		}
		app.Println(cli.FormatFields([]cli.Field{
			{Label: "Would be sent", Value: strconv.Itoa(preview.Eligible)},
			{Label: "By kind", Value: reasonCounts(preview.EligibleByKind)},
			{Label: "Value", Value: strings.Join(values, ", ")},
			{Label: "Would be withheld", Value: strconv.Itoa(preview.Withheld)},
			{Label: "Reasons", Value: reasonCounts(preview.WithheldByReason)},
		}))
		overlap := preview.Overlap
		if len(overlap.ConflictingHosts) > 0 {
			app.Warnf("%s already sends payments of a provider you chose; both cannot be enabled.", cli.Printable(strings.Join(overlap.ConflictingHosts, ", ")))
		}
		if overlap.IsPurchasesOnlyEnabled && overlap.PurchasesTakenFromPurchasesOnly > 0 {
			app.Notef("%d of these payments go out through the app's purchase delivery today; it would stop sending them.", overlap.PurchasesTakenFromPurchasesOnly)
		}
		if preview.Unreadable > 0 {
			app.Notef("%d payments could not be read and are counted in neither.", preview.Unreadable)
		}
		if preview.IsTruncated {
			app.Notef("Only the latest payments were read; use fewer --days.")
		}
		app.Notef("Nothing was sent. Enabling starts with the next payment, so these are never sent later.")
		return nil
	}
	return cmd
}

func newWebsiteEvent(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "event",
		Short:   "Show the event name and id a payment is sent under, to send the same from the browser Pixel.",
		Example: "voidhash ads website event shop.example.com txn_01",
	}
	cli.SetArgs(cmd, websiteArg, cli.Arg{Name: "payment", Help: "The payment's id", Optional: true})
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		const usage = "voidhash ads website event <website> <payment>"
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		websites, err := listWebsites(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		found, err := cli.RequireItem(ctx, app, websiteKind, websites.Items, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		payment, err := app.RequireText(ctx, cli.ArgAt(args, 1), cli.TextPrompt{What: "payment", Message: "Payment id", Usage: usage})
		if err != nil {
			return err
		}
		fetched, err := cli.Fetch[api.WebConversionEvent](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.WebConversionDestinationsGetEvent(ctx, target.Project.Id, found.Id, payment)
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(fetched)
		}
		event := fetched.Value
		app.Println(cli.FormatFields([]cli.Field{
			{Label: "Event name", Value: event.EventName}, {Label: "Event id", Value: event.EventId}, {Label: "Pixel", Value: event.PixelId},
			{Label: "Browser may send it", Value: strconv.FormatBool(event.IsBrowserAllowed)},
			{Label: "Server delivery", Value: event.Status}, {Label: "Reason", Value: orDash(event.Reason)},
		}))
		return nil
	}
	return cmd
}

func newWebsiteDelete(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "delete", Short: "Delete a website's settings and drop its waiting payments."}
	cli.SetArgs(cmd, websiteArg)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		websites, err := listWebsites(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		found, err := cli.RequireItem(ctx, app, websiteKind, websites.Items, cli.ArgAt(args, 0), "voidhash ads website delete <website>")
		if err != nil {
			return err
		}
		if err := app.ConfirmChange(ctx, *yes, "Delete "+found.Host+" from "+target.Label()+" and drop its waiting payments? The app's purchase delivery sends its later payments if it is on."); err != nil {
			return err
		}
		if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.WebConversionDestinationsDelete(ctx, target.Project.Id, found.Id)
		}); err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(map[string]string{"id": found.Id})
		}
		app.Println("Deleted " + cli.Printable(found.Host) + ".")
		return nil
	}
	return cmd
}
