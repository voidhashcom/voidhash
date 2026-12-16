package ads

import (
	"fmt"
	"net/http"
	"strconv"
	"strings"

	"github.com/spf13/cobra"
	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	voidhash "github.com/voidhashcom/voidhash/libraries/go"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

func newDestination(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "destination", Short: "Manage app conversions sent to Meta, Google or TikTok."}
	list := &cobra.Command{Use: "list", Short: "Show delivery status and counts for the last seven days."}
	project := cli.AddProjectFlag(list)
	output := cli.AddOutputFlags(list)
	list.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		items, err := cli.ListAll[api.AdConversionDestination](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.AdConversionDestinationsList(ctx, target.Project.Id, &api.AdConversionDestinationsListParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return err
		}
		if mode == cli.JSON {
			return app.PrintJSON(items)
		}
		if mode == cli.Quiet {
			app.PrintIDs(items)
			return nil
		}
		cli.PrintTable(app, []cli.Column[api.AdConversionDestination]{
			{Header: "ID", Cell: func(i api.AdConversionDestination) string { return i.Id }},
			{Header: "KEY", Cell: func(i api.AdConversionDestination) string { return i.Network + "_" + i.Platform }},
			{Header: "APP", Cell: func(i api.AdConversionDestination) string { return i.AppId }},
			{Header: "ENABLED", Cell: func(i api.AdConversionDestination) string { return strconv.FormatBool(i.IsEnabled) }},
			{Header: "TOKEN SET", Cell: func(i api.AdConversionDestination) string { return strconv.FormatBool(i.HasCredential) }},
			{Header: "SENT", Cell: func(i api.AdConversionDestination) string { return strconv.Itoa(i.CountsByStatus["sent"]) }},
			{Header: "WITHHELD", Cell: func(i api.AdConversionDestination) string { return strconv.Itoa(i.CountsByStatus["withheld"]) }},
			{Header: "LAST ERROR", Cell: func(i api.AdConversionDestination) string { return orDash(i.LastError) }},
		}, items.Items, "No conversion destinations.")
		return nil
	}
	cmd.AddCommand(list, setDestination(app))
	for _, verb := range []string{"test", "delete"} {
		action := &cobra.Command{Use: verb, Short: "Delete a destination and cancel pending deliveries."}
		cli.SetArgs(action, cli.Arg{Name: "id", Help: "Destination id from 'voidhash ads destination list'", Optional: true})
		project := cli.AddProjectFlag(action)
		yes := cli.AddYesFlag(action)
		jsonOut := cli.AddJSONFlag(action)
		var code, key *string
		if verb == "test" {
			action.Short = "Send a synthetic install to an isolated Meta dataset. Meta may use it for targeting."
			code = action.Flags().String("test-event-code", "", "Meta test event code")
			key = action.Flags().String("idempotency-key", "", "Reuse this key to retry the same test")
		}
		action.RunE = func(cmd *cobra.Command, args []string) error {
			ctx := cmd.Context()
			id, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "destination id", Message: "Destination id", Usage: "voidhash ads destination " + verb + " <id>"})
			if err != nil {
				return err
			}
			target, err := app.ResolveProject(ctx, *project)
			if err != nil {
				return err
			}
			if verb == "delete" {
				if err := app.ConfirmChange(ctx, *yes, "Delete "+id+" from "+target.Label()+" and cancel outstanding deliveries?"); err != nil {
					return err
				}
				if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
					return c.AdConversionDestinationsDelete(ctx, target.Project.Id, id)
				}); err != nil {
					return err
				}
				if *jsonOut {
					return app.PrintJSON(map[string]string{"id": id})
				}
				app.Println("Deleted " + cli.Printable(id) + ".")
				return nil
			}
			if *code == "" {
				return cli.Usagef("Pass --test-event-code from Meta's Test Events tab.")
			}
			if err := app.ConfirmChange(ctx, *yes, "Send one test install to "+id+"? Meta may use it for measurement and targeting."); err != nil {
				return err
			}
			params := &api.AdConversionDestinationsTestParams{}
			if *key != "" {
				params.IdempotencyKey = key
			}
			result, err := cli.Fetch[api.AdConversionDestination](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.AdConversionDestinationsTest(ctx, target.Project.Id, id, params, api.AdConversionDestinationsTestJSONRequestBody{TestEventCode: *code})
			})
			if err != nil {
				return err
			}
			if *jsonOut {
				return app.PrintJSON(result)
			}
			app.Println("Sent a test install to " + cli.Printable(id) + ".")
			return nil
		}
		cmd.AddCommand(action)
	}
	return cmd
}

func setDestination(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "set", Short: "Create or replace a network's conversion destination for iOS or Android.",
		Long:    "Replace the event selection and retry recent refusals. Enabling starts delivery from now. Selecting paid Meta events replaces legacy delivery for new charges. Omit the token to keep it. Google uses a shared token.",
		Example: "voidhash ads destination set meta_ios --external-id 123 --app-id com.example.app --event install --enable --token-file - --yes < token.txt"}
	cli.SetArgs(cmd, cli.Arg{Name: "key", Help: "meta, google or tiktok followed by _ios or _android, such as meta_ios", Optional: true})
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	f := cmd.Flags()
	external := f.String("external-id", "", "Meta dataset, Google link or TikTok app source id")
	appID := f.String("app-id", "", "Bundle id, package name or TikTok iOS numeric App Store id")
	enable := f.Bool("enable", false, "Deliver selected events from now on")
	disable := f.Bool("disable", false, "Stop delivery")
	events := cli.AddStringsFlag(cmd, "event", "", "Repeat for install, trial_start, subscription_start, purchase or renewal. Meta also accepts subscription_start=Purchase")
	file := f.String("token-file", "", "Meta or TikTok access token file, or - for standard input")
	clear := f.Bool("clear-token", false, "Remove the stored token while disabled")
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if *enable == *disable {
			return cli.Usagef("Choose --enable or --disable.")
		}
		if *clear && (*enable || *file != "") {
			return cli.Usagef("--clear-token needs --disable and no --token-file.")
		}
		if *enable && len(*events) == 0 {
			return cli.Usagef("Choose at least one --event to enable delivery.")
		}
		key, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "destination key", Message: "Destination key", Usage: "voidhash ads destination set <network_platform>"})
		if err != nil {
			return err
		}
		if *external == "" || *appID == "" {
			return cli.Usagef("Pass both --external-id and --app-id.")
		}
		selected := []voidhash.ConversionEvent{}
		for _, event := range *events {
			kind, name, _ := strings.Cut(event, "=")
			selected = append(selected, voidhash.ConversionEvent{Kind: kind, Name: name})
		}
		body := reports.Body{"events": selected, "isEnabled": *enable, "externalId": *external, "appId": *appID}
		if *clear {
			body["credential"] = nil
		}
		if *file != "" {
			if strings.HasPrefix(key, "google_") {
				return cli.Usagef("Google uses a shared token. Omit --token-file.")
			}
			token, err := inputFile(app, *file, "access token")
			if err != nil {
				return err
			}
			body["credential"] = token
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Replace %s delivery for %s with destination %s and retry recent refusals?", key, target.Label(), *external)); err != nil {
			return err
		}
		result, err := cli.Fetch[api.AdConversionDestination](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdConversionDestinationsUpsertWithBody(ctx, target.Project.Id, key, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		i := result.Value
		return app.PrintItem(mode, result, cli.FormatFields([]cli.Field{{Label: "ID", Value: i.Id}, {Label: "App", Value: i.AppId}, {Label: "Destination", Value: i.ExternalId}, {Label: "Enabled", Value: strconv.FormatBool(i.IsEnabled)}, {Label: "Token set", Value: strconv.FormatBool(i.HasCredential)}, {Label: "Last error", Value: orDash(i.LastError)}}))
	}
	return cmd
}
