package ads

import (
	"context"
	"fmt"
	"net/http"
	"slices"
	"sort"
	"strconv"
	"strings"

	"github.com/spf13/cobra"
	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

var mappingKind = cli.ItemKind[api.AdConversionMapping]{
	Noun: "conversion mapping", ListCommand: "voidhash ads mapping list", CreateCommand: "voidhash ads mapping create",
	ID:    func(m api.AdConversionMapping) string { return m.Id },
	Label: func(m api.AdConversionMapping) string { return m.Event + " to " + m.Network },
	Keys:  func(m api.AdConversionMapping) []string { return []string{m.Event} },
}

var mappingArg = cli.Arg{Name: "mapping", Help: "The event's name, or the mapping's id when the event goes to several networks", Optional: true}

func newMapping(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "mapping",
		Short: "Send your own events to Meta, Google or TikTok as conversions.",
		Long: `Send events your app or server captures, such as lesson_completed, to an ad network as conversions, so that its campaigns can optimize for them.

They go through the network's destinations ('voidhash ads destination'), only for people who allow ad data sharing. Installs, trials and purchases are sent by the destinations themselves.`,
	}
	cmd.AddCommand(listMappings(app), viewMapping(app), createMapping(app), editMapping(app), deleteMapping(app))
	return cmd
}

func fetchMappings(ctx context.Context, app *cli.App, project string) (cli.List[api.AdConversionMapping], error) {
	return cli.ListAll[api.AdConversionMapping](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.AdConversionMappingsList(ctx, project, &api.AdConversionMappingsListParams{Cursor: page.Cursor, Limit: page.Limit})
	})
}

func mappingState(m api.AdConversionMapping) string {
	switch {
	case !m.IsEnabled:
		return "off"
	case len(m.ActivePlatforms) == 0:
		return "no destination"
	}
	return "on"
}

func mappingValue(m api.AdConversionMapping) string {
	switch {
	case m.ValueProperty == nil:
		return "-"
	case m.CurrencyProperty != nil:
		return *m.ValueProperty + ", currency from " + *m.CurrencyProperty
	}
	return *m.ValueProperty + " in " + orDash(m.Currency)
}

// counted lists what became of events, the most frequent first: "41 sent, 3 withheld".
func counted(counts map[string]int) string {
	names := make([]string, 0, len(counts))
	for name := range counts {
		names = append(names, name)
	}
	sort.Slice(names, func(i, j int) bool {
		a, b := names[i], names[j]
		return counts[a] > counts[b] || counts[a] == counts[b] && a < b
	})
	for index, name := range names {
		names[index] = fmt.Sprintf("%d %s", counts[name], name)
	}
	if len(names) == 0 {
		return "none"
	}
	return strings.Join(names, ", ")
}

func mappingDetails(m api.AdConversionMapping) string {
	platforms := strings.Join(m.ActivePlatforms, ", ")
	if platforms == "" {
		platforms = "none; turn one on with 'voidhash ads destination set'"
	}
	return cli.FormatFields([]cli.Field{
		{Label: "ID", Value: m.Id},
		{Label: "Event", Value: m.Event},
		{Label: "Network", Value: m.Network},
		{Label: "Sent as", Value: m.SendAs},
		{Label: "Value", Value: mappingValue(m)},
		{Label: "Enabled", Value: strconv.FormatBool(m.IsEnabled)},
		{Label: "Sends since", Value: orDash(m.EnabledAt)},
		{Label: "Destinations on", Value: platforms},
		{Label: "Last 7 days", Value: counted(m.CountsByStatus)},
		{Label: "Not sent because", Value: counted(m.CountsByReason)},
	})
}

func listMappings(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "list",
		Short:   "List your events sent to ad networks, with counts for the last seven days.",
		Example: "voidhash ads mapping list --network meta",
	}
	project := cli.AddProjectFlag(cmd)
	network := cmd.Flags().String("network", "", "Only this network: meta, google or tiktok")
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
		mappings, err := fetchMappings(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		if *network != "" {
			mappings = mappings.Filter(func(m api.AdConversionMapping) bool { return m.Network == *network })
		}
		if mode == cli.JSON {
			return app.PrintJSON(mappings)
		}
		if mode == cli.Quiet {
			app.PrintIDs(mappings)
			return nil
		}
		cli.PrintTable(app, []cli.Column[api.AdConversionMapping]{
			{Header: "EVENT", Cell: func(m api.AdConversionMapping) string { return m.Event }},
			{Header: "NETWORK", Cell: func(m api.AdConversionMapping) string { return m.Network }},
			{Header: "SENT AS", Cell: func(m api.AdConversionMapping) string { return m.SendAs }},
			{Header: "VALUE", Cell: mappingValue},
			{Header: "STATUS", Cell: mappingState},
			{Header: "SENT", Cell: func(m api.AdConversionMapping) string { return strconv.Itoa(m.CountsByStatus["sent"]) }},
			{Header: "WITHHELD", Cell: func(m api.AdConversionMapping) string { return strconv.Itoa(m.CountsByStatus["withheld"]) }},
			{Header: "SKIPPED", Cell: func(m api.AdConversionMapping) string { return strconv.Itoa(m.CountsByStatus["skipped"]) }},
			{Header: "ID", Cell: func(m api.AdConversionMapping) string { return m.Id }},
		}, mappings.Items, "No events are sent to ad networks. Add one with 'voidhash ads mapping create'.")
		return nil
	}
	return cmd
}

// requireMapping finds the mapping an argument names by its event or id.
func requireMapping(ctx context.Context, app *cli.App, project, input, usage string) (api.AdConversionMapping, error) {
	mappings, err := fetchMappings(ctx, app, project)
	if err != nil {
		return api.AdConversionMapping{}, err
	}
	return cli.RequireItem(ctx, app, mappingKind, mappings.Items, input, usage)
}

func viewMapping(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "view",
		Short:   "Show how an event is sent, and why events were not.",
		Example: "voidhash ads mapping view lesson_completed",
	}
	cli.SetArgs(cmd, mappingArg)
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
		found, err := requireMapping(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash ads mapping view <mapping>")
		if err != nil {
			return err
		}
		mapping, err := cli.Fetch[api.AdConversionMapping](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdConversionMappingsGet(ctx, target.Project.Id, found.Id)
		})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, mapping, mappingDetails(mapping.Value))
	}
	return cmd
}

func createMapping(app *cli.App) *cobra.Command {
	const usage = "voidhash ads mapping create <event> --network <network> --as <name>"
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Send an event to an ad network from now on.",
		Long:  "Send one of your events to an ad network as a conversion, from now on; earlier events are never sent. An event the network's own SDK reports too is counted twice. Asks first; --yes skips that.",
		Example: `voidhash ads mapping create lesson_completed --network meta --as CompleteRegistration
voidhash ads mapping create booking_made --network google --as ecommerce_purchase --value-property total --currency EUR`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "event", Help: "The exact name of an event your app or server captures", Optional: true})
	project := cli.AddProjectFlag(cmd)
	f := cmd.Flags()
	network := f.String("network", "", "The network: meta, google or tiktok")
	sendAs := f.String("as", "", "The network's name for the event, or one of your own")
	value := f.String("value-property", "", "The event property that holds its value, a number such as 4.99")
	currency := f.String("currency", "", "The currency of every value, such as USD")
	currencyProperty := f.String("currency-property", "", "The event property that holds the value's currency")
	disabled := f.Bool("disabled", false, "Create it turned off")
	key := f.String("idempotency-key", "", "Reuse this key to retry the same create")
	yes := cli.AddYesFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		event, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "the event", Message: "Event name, exactly as your app captures it", Usage: usage})
		if err != nil {
			return err
		}
		to, err := app.RequireText(ctx, *network, cli.TextPrompt{What: "--network", Message: "Network (meta, google or tiktok)", Usage: usage})
		if err != nil {
			return err
		}
		name, err := app.RequireText(ctx, *sendAs, cli.TextPrompt{What: "--as", Message: "The network's name for the event", Usage: usage})
		if err != nil {
			return err
		}
		body := reports.Body{"event": event, "network": to, "sendAs": name, "isEnabled": !*disabled}
		body.Text("valueProperty", *value).Text("currency", *currency).Text("currencyProperty", *currencyProperty)
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Send %s from %s to %s as %s, for people who allow ad data sharing?", event, target.Label(), to, name)); err != nil {
			return err
		}
		params := &api.AdConversionMappingsCreateParams{}
		if *key != "" {
			params.IdempotencyKey = key
		}
		created, err := cli.Fetch[api.AdConversionMapping](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdConversionMappingsCreateWithBody(ctx, target.Project.Id, params, reports.ContentType, body.Reader())
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"conversion_mapping_exists":        "Change it with 'voidhash ads mapping edit " + event + "'.",
				"conversion_mapping_limit_reached": "Delete one you no longer need with 'voidhash ads mapping delete'.",
			})
		}
		return app.PrintItem(mode, created, mappingDetails(created.Value))
	}
	return cmd
}

func editMapping(app *cli.App) *cobra.Command {
	const usage = "voidhash ads mapping edit <mapping> --as <name>"
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Change how an event is sent, or turn it on or off.",
		Long:  "Change how an event is sent from now on. Its event and network stay: delete it and create another to change those. Turning it off drops what is still waiting. Asks first; --yes skips that.",
		Example: `voidhash ads mapping edit lesson_completed --disable
voidhash ads mapping edit booking_made --value-property total --currency-property currency`,
	}
	cli.SetArgs(cmd, mappingArg)
	project := cli.AddProjectFlag(cmd)
	f := cmd.Flags()
	f.String("as", "", "The network's name for the event, or one of your own")
	f.String("value-property", "", "The event property that holds its value, a number such as 4.99")
	currency := f.String("currency", "", "The currency of every value, such as USD")
	currencyProperty := f.String("currency-property", "", "The event property that holds the value's currency")
	noValue := f.Bool("no-value", false, "Send no value any more")
	enable := f.Bool("enable", false, "Send the event from now on")
	disable := f.Bool("disable", false, "Stop sending the event")
	yes := cli.AddYesFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if *enable && *disable {
			return cli.Usagef("Choose --enable or --disable.")
		}
		if *currency != "" && *currencyProperty != "" {
			return cli.Usagef("Choose --currency or --currency-property.")
		}
		body := reports.Body{}
		for flag, field := range map[string]string{"as": "sendAs", "value-property": "valueProperty", "currency": "currency", "currency-property": "currencyProperty"} {
			if f.Changed(flag) {
				body.Text(field, f.Lookup(flag).Value.String())
			}
		}
		if *noValue && slices.ContainsFunc([]string{"value-property", "currency", "currency-property"}, f.Changed) {
			return cli.Usagef("--no-value goes without --value-property, --currency and --currency-property.")
		}
		// One replaces the other: a value has one currency.
		if *currency != "" || *noValue {
			body["currencyProperty"] = nil
		}
		if *currencyProperty != "" || *noValue {
			body["currency"] = nil
		}
		if *noValue {
			body["valueProperty"] = nil
		}
		if *enable || *disable {
			body["isEnabled"] = *enable
		}
		if len(body) == 0 {
			return cli.Usagef("Pass a setting to change, such as --disable.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := requireMapping(ctx, app, target.Project.Id, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		question := "Change how " + mappingKind.Label(found) + " is sent?"
		if *disable {
			question = "Stop sending " + mappingKind.Label(found) + "? Events still waiting are dropped."
		}
		if err := app.ConfirmChange(ctx, *yes, question); err != nil {
			return err
		}
		updated, err := cli.Fetch[api.AdConversionMapping](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdConversionMappingsUpdateWithBody(ctx, target.Project.Id, found.Id, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, updated, mappingDetails(updated.Value))
	}
	return cmd
}

func deleteMapping(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "delete",
		Short:   "Stop sending an event and drop what is waiting.",
		Long:    "Stop sending an event, drop what is still waiting and remove its counts. The network keeps the events it has. Asks first; --yes skips that.",
		Example: "voidhash ads mapping delete lesson_completed --yes",
	}
	cli.SetArgs(cmd, mappingArg)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	jsonOut := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := requireMapping(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash ads mapping delete <mapping>")
		if err != nil {
			return err
		}
		if err := app.ConfirmChange(ctx, *yes, "Stop sending "+mappingKind.Label(found)+" from "+target.Label()+" and delete its settings and counts?"); err != nil {
			return err
		}
		if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdConversionMappingsDelete(ctx, target.Project.Id, found.Id)
		}); err != nil {
			return err
		}
		if *jsonOut {
			return app.PrintJSON(map[string]string{"id": found.Id})
		}
		app.Println("Deleted " + cli.Printable(mappingKind.Label(found)) + ".")
		return nil
	}
	return cmd
}
