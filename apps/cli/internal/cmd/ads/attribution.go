package ads

import (
	"encoding/json"
	"fmt"
	"net/http"
	"strconv"
	"strings"

	"github.com/google/uuid"
	"github.com/spf13/cobra"
	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

func newAttribution(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "attribution", Short: "Configure how the SDK measures installs and handles links."}
	view := &cobra.Command{Use: "view", Short: "Show install sources, link settings and Apple conversion rules."}
	project := cli.AddProjectFlag(view)
	jsonOut := cli.AddJSONFlag(view)
	view.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		settings, err := cli.Fetch[api.AttributionSettings](ctx, app, func(c *api.Client) (*http.Response, error) { return c.AttributionGetSettings(ctx, target.Project.Id) })
		if err != nil {
			return err
		}
		return showSettings(app, settings, *jsonOut)
	}
	cmd.AddCommand(view, editAttribution(app))
	return cmd
}

func showSettings(app *cli.App, settings cli.Object[api.AttributionSettings], jsonOut bool) error {
	if jsonOut {
		return app.PrintJSON(settings)
	}
	s := settings.Value
	app.Println(cli.FormatFields([]cli.Field{
		{Label: "Uninstall estimates", Value: strconv.FormatBool(s.IsUninstallEstimateEnabled)},
		{Label: "Disabled sources", Value: strings.Join(s.DisabledSources, ", ")},
		{Label: "Link hosts", Value: strings.Join(s.LinkHosts, ", ")},
		{Label: "Web page for links in the app", Value: orDash(s.AppLinkWebUrl)},
		{Label: "iOS team", Value: orDash(s.IosTeamId)},
		{Label: "Android certificates", Value: strings.Join(s.AndroidCertFingerprints, ", ")},
		{Label: "Re-engagement", Value: reengagementText(s.Reengagement)},
		{Label: "Apple conversion values", Value: strconv.FormatBool(s.ConversionValues.IsEnabled)},
	}))
	cli.PrintTable(app, []cli.Column[api.AttributionConversionRule]{
		{Header: "EVENT", Cell: func(r api.AttributionConversionRule) string { return r.Event }},
		{Header: "FINE", Cell: func(r api.AttributionConversionRule) string { return strconv.Itoa(r.FineValue) }},
		{Header: "COARSE", Cell: func(r api.AttributionConversionRule) string { return string(r.CoarseValue) }},
		{Header: "LOCK WINDOW", Cell: func(r api.AttributionConversionRule) string { return strconv.FormatBool(r.IsWindowLocked) }},
		{Header: "MIN REVENUE", Cell: func(r api.AttributionConversionRule) string {
			if r.MinRevenueMinor == nil || r.Currency == nil {
				return "-"
			}
			return cli.FormatMoney(int64(*r.MinRevenueMinor), *r.Currency)
		}},
	}, s.ConversionValues.Rules, "No conversion rules.")
	return nil
}

func reengagementText(r api.ReengagementSettings) string {
	text := fmt.Sprintf("credited for %d days", r.WindowDays)
	if r.IgnoreActiveWithinDays != nil {
		text += fmt.Sprintf(", for people away at least %d days", *r.IgnoreActiveWithinDays)
	}
	return text
}

func editAttribution(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "edit", Short: "Change only the measurement settings you pass.", Long: "Change SDK measurement for this app. Lists replace all entries. Pass an empty list or empty team id to clear it. Uninstall estimates check inactive production push tokens daily.",
		Example: `voidhash ads attribution edit --uninstall-estimates
voidhash ads attribution edit --conversion-values=false
voidhash ads attribution edit --disabled-sources apple_ads,deferred_link
voidhash ads attribution edit --reengagement-window-days 14 --ignore-active-within-days 7`}
	f := cmd.Flags()
	estimates := f.Bool("uninstall-estimates", false, "Check for uninstalls daily (--uninstall-estimates=false to stop)")
	values := f.Bool("conversion-values", false, "Update Apple conversion values (--conversion-values=false to stop)")
	sources := f.StringSlice("disabled-sources", nil, "Sources to skip: play_install_referrer, meta_install_referrer, apple_ads, custom_product_page, deferred_link")
	certs := f.StringSlice("android-certificates", nil, "SHA-256 signing certificate fingerprints for Android App Links")
	team := f.String("ios-team-id", "", "App identifier prefix for iOS universal links")
	web := f.String("app-link-web-url", "", "HTTPS page that links created in the app lead to without a store (empty to clear)")
	window := f.Int("reengagement-window-days", 0, "How long a link that brings someone back is credited with what they buy, in `days` from 1 to 90")
	active := f.Int("ignore-active-within-days", 0, "Credit a link only to people who had not used the app for this many `days`, 1 to 365 (0 counts everyone)")
	rules := f.String("rules-file", "", "JSON array of conversion rules, or - for standard input")
	defaults := f.Bool("default-rules", false, "Restore the default Apple conversion rules")
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	jsonOut := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		body := reports.Body{}
		if f.Changed("uninstall-estimates") {
			body["isUninstallEstimateEnabled"] = *estimates
		}
		if f.Changed("disabled-sources") {
			body["disabledSources"] = *sources
		}
		if f.Changed("android-certificates") {
			body["androidCertFingerprints"] = *certs
		}
		if f.Changed("ios-team-id") {
			if *team == "" {
				body["iosTeamId"] = nil
			} else {
				body["iosTeamId"] = *team
			}
		}
		if f.Changed("app-link-web-url") {
			if *web == "" {
				body["appLinkWebUrl"] = nil
			} else {
				body["appLinkWebUrl"] = *web
			}
		}
		re := reports.Body{}
		if f.Changed("reengagement-window-days") {
			if *window < 1 || *window > 90 {
				return cli.Usagef("--reengagement-window-days must be from 1 to 90.")
			}
			re["windowDays"] = *window
		}
		if f.Changed("ignore-active-within-days") {
			if *active < 0 || *active > 365 {
				return cli.Usagef("--ignore-active-within-days must be from 0 to 365.")
			}
			re["ignoreActiveWithinDays"] = nil
			if *active > 0 {
				re["ignoreActiveWithinDays"] = *active
			}
		}
		if len(re) > 0 {
			body["reengagement"] = re
		}
		cv := reports.Body{}
		if f.Changed("conversion-values") {
			cv["isEnabled"] = *values
		}
		if *defaults {
			cv["rules"] = nil
		}
		if *rules != "" {
			if *defaults {
				return cli.Usagef("Pass either --rules-file or --default-rules.")
			}
			data, err := inputFile(app, *rules, "conversion rules")
			if err != nil {
				return err
			}
			var list []json.RawMessage
			if json.Unmarshal([]byte(data), &list) != nil || list == nil {
				return cli.Usagef("The rules file must contain a JSON array.")
			}
			cv["rules"] = list
		}
		if len(cv) > 0 {
			body["conversionValues"] = cv
		}
		if len(body) == 0 {
			return cli.Usagef("Nothing to change.").WithHint("See 'voidhash ads attribution edit --help'.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		if err := app.ConfirmChange(ctx, *yes, "Change SDK measurement for all installs of "+target.Label()+"?"); err != nil {
			return err
		}
		settings, err := cli.Fetch[api.AttributionSettings](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AttributionUpdateSettingsWithBody(ctx, target.Project.Id, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		return showSettings(app, settings, *jsonOut)
	}
	return cmd
}

func newInstall(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "install", Short: "Inspect installs and the sources credited for them."}
	list := &cobra.Command{Use: "list", Short: "List installs matching the filters.", Example: "voidhash ads install list --platform ios --status attributed"}
	project := cli.AddProjectFlag(list)
	output := cli.AddOutputFlags(list)
	person := list.Flags().String("person", "", "Only installs of this person: a distinct id, person id or email")
	install := list.Flags().String("install-id", "", "Filter by the installation UUID")
	network := list.Flags().String("network", "", "Filter by credited ad network")
	platform := cli.AddChoiceFlag(list, "platform", "", []string{"ios", "android"}, "", "App platform")
	env := cli.AddChoiceFlag(list, "environment", "", []string{"production", "test"}, "", "SDK key environment")
	status := cli.AddChoiceFlag(list, "status", "", []string{"organic", "attributed", "unavailable"}, "", "Attribution status")
	estimated := list.Flags().Bool("has-uninstall-estimate", false, "Only installs with an estimated uninstall (use =false for those without one)")
	list.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		var query api.AttributionListInstallsParams
		if *network != "" {
			query.AdNetwork = network
		}
		if *install != "" {
			id, err := uuid.Parse(*install)
			if err != nil {
				return cli.Usagef("--install-id must be a UUID.")
			}
			query.InstallId = &id
		}
		if *platform != "" {
			query.Platform = (*api.AttributionListInstallsParamsPlatform)(platform)
		}
		if *env != "" {
			query.Environment = (*api.AttributionListInstallsParamsEnvironment)(env)
		}
		if *status != "" {
			query.Status = (*api.AttributionListInstallsParamsStatus)(status)
		}
		if cmd.Flags().Changed("has-uninstall-estimate") {
			filter := api.AttributionListInstallsParamsHasUninstallEstimate(strconv.FormatBool(*estimated))
			query.HasUninstallEstimate = &filter
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		if *person != "" {
			found, err := catalog.FindPerson(ctx, app, target.Project.Id, *person)
			if err != nil {
				return err
			}
			query.PersonId = &found.Id
		}
		items, err := cli.ListAll[api.AppInstall](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			query.Cursor = page.Cursor
			query.Limit = page.Limit
			return c.AttributionListInstalls(ctx, target.Project.Id, &query)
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
		cli.PrintTable(app, []cli.Column[api.AppInstall]{
			{Header: "ID", Cell: func(i api.AppInstall) string { return i.Id }},
			{Header: "PERSON", Cell: func(i api.AppInstall) string { return i.PersonId }},
			{Header: "PLATFORM", Cell: func(i api.AppInstall) string { return string(i.Platform) }},
			{Header: "STATUS", Cell: func(i api.AppInstall) string { return string(i.Status) }},
			{Header: "NETWORK", Cell: func(i api.AppInstall) string { return orDash(i.AdNetwork) }},
			{Header: "FIRST OPEN", Cell: func(i api.AppInstall) string { return orDash(i.FirstOpenedAt) }},
			{Header: "ESTIMATED UNINSTALL", Cell: func(i api.AppInstall) string { return orDash(i.UninstalledAt) }},
		}, items.Items, "No matching installs.")
		return nil
	}
	cmd.AddCommand(list)
	for _, verb := range []string{"view", "debug"} {
		detail := &cobra.Command{Use: verb, Short: map[string]string{"view": "Show one installation.", "debug": "Explain which sources earned or lost credit."}[verb]}
		cli.SetArgs(detail, cli.Arg{Name: "id", Help: "The install record id from 'voidhash ads install list'", Optional: true})
		project := cli.AddProjectFlag(detail)
		jsonOut := cli.AddJSONFlag(detail)
		detail.RunE = func(cmd *cobra.Command, args []string) error {
			ctx := cmd.Context()
			id, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "install id", Message: "Install record id", Usage: "voidhash ads install " + verb + " <id>"})
			if err != nil {
				return err
			}
			target, err := app.ResolveProject(ctx, *project)
			if err != nil {
				return err
			}
			if verb == "debug" {
				debug, err := cli.Fetch[api.AppInstallDebug](ctx, app, func(c *api.Client) (*http.Response, error) {
					return c.AttributionGetInstallDebug(ctx, target.Project.Id, id)
				})
				if err != nil {
					return err
				}
				if *jsonOut {
					return app.PrintJSON(debug)
				}
				app.Println(cli.Printable(fmt.Sprintf("%s: %s", debug.Value.Install.Id, debug.Value.Install.Status)))
				for _, s := range debug.Value.Sources {
					app.Println(cli.Printable(fmt.Sprintf("%s: %s", s.Source, s.Reason)))
				}
				return nil
			}
			item, err := cli.Fetch[api.AppInstall](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.AttributionGetInstall(ctx, target.Project.Id, id)
			})
			if err != nil {
				return err
			}
			if *jsonOut {
				return app.PrintJSON(item)
			}
			i := item.Value
			app.Println(cli.FormatFields([]cli.Field{
				{Label: "Record", Value: i.Id}, {Label: "Install", Value: i.InstallId.String()}, {Label: "Person", Value: i.PersonId}, {Label: "Platform", Value: string(i.Platform)}, {Label: "Environment", Value: string(i.Environment)}, {Label: "App version", Value: orDash(i.AppVersion)}, {Label: "First open", Value: orDash(i.FirstOpenedAt)}, {Label: "Status", Value: string(i.Status)}, {Label: "Network", Value: orDash(i.AdNetwork)}, {Label: "Source", Value: orDash((*string)(i.Source))}, {Label: "Touch", Value: orDash(i.TouchedAt)}, {Label: "Reinstall", Value: strconv.FormatBool(i.IsReinstall)}, {Label: "Estimated uninstall", Value: orDash(i.UninstalledAt)}, {Label: "Warnings", Value: strings.Join(i.Suspicions, ", ")},
			}))
			return nil
		}
		cmd.AddCommand(detail)
	}
	return cmd
}
