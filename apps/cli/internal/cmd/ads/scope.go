package ads

import (
	"context"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type scope = api.AdMeasurementScope

var scopeKind = cli.ItemKind[scope]{
	Noun:          "scope",
	ID:            func(s scope) string { return s.Id },
	Label:         func(s scope) string { return s.Name },
	ListCommand:   "voidhash ads scope list",
	CreateCommand: "voidhash ads scope create",
	Names:         func(s scope) []string { return []string{s.Name} },
}

var scopeArg = cli.Arg{Name: "scope", Help: "The scope: its name or id", Optional: true}

func listScopes(ctx context.Context, app *cli.App, projectID string) (cli.List[scope], error) {
	return cli.ListAll[scope](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.AdMeasurementScopesList(ctx, projectID, &api.AdMeasurementScopesListParams{Cursor: page.Cursor, Limit: page.Limit})
	})
}

// scopeFlags are the filters a scope saves and a report takes.
type scopeFlags struct{ pixels, apps, hosts, providers *[]string }

func addScopeFlags(cmd *cobra.Command) scopeFlags {
	return scopeFlags{
		pixels:    cli.AddStringsFlag(cmd, "pixel-id", "", "Only ads that promote this Meta Pixel id; repeat for each"),
		apps:      cli.AddStringsFlag(cmd, "app-id", "", "Only ads that promote this app: its bundle id, package name or App Store id; repeat for each"),
		hosts:     cli.AddStringsFlag(cmd, "host", "", "Only ads that lead to this host, such as shop.example.com, without its subdomains; repeat for each"),
		providers: cli.AddStringsFlag(cmd, "provider", "", "Only revenue of this payment provider (its slug, name or id); it never narrows spend; repeat for each"),
	}
}

// filters is what the flags choose, or nil when none was passed.
func (f scopeFlags) filters(ctx context.Context, app *cli.App, projectID string) (reports.Body, error) {
	body := reports.Body{}
	for key, values := range map[string][]string{"pixelIds": *f.pixels, "appIds": *f.apps, "hosts": *f.hosts} {
		if len(values) > 0 {
			body[key] = values
		}
	}
	if len(*f.providers) > 0 {
		all, err := catalog.ListProviders(ctx, app, projectID)
		if err != nil {
			return nil, err
		}
		ids := []string{}
		for _, input := range *f.providers {
			found, err := cli.FindItem(catalog.ProviderKind, all.Items, input)
			if err != nil {
				return nil, err
			}
			ids = append(ids, found.Id)
		}
		body["paymentProviderIds"] = ids
	}
	if len(body) == 0 {
		return nil, nil
	}
	return body, nil
}

func listOrDash(values []string) string {
	if len(values) == 0 {
		return "-"
	}
	return strings.Join(values, ", ")
}

func newScope(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "scope",
		Short: "Save the Pixels, apps and websites a measurement report compares.",
		Long:  "Save the Pixels, apps, websites and payment providers a measurement report compares, to pass as 'voidhash ads report measurement --scope'. A website ad has to match the Pixels and the hosts given, an app ad the apps.",
	}
	list := &cobra.Command{Use: "list", Short: "List the saved scopes."}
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
		scopes, err := listScopes(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(scopes)
		case cli.Quiet:
			app.PrintIDs(scopes)
			return nil
		}
		cli.PrintTable(app, []cli.Column[scope]{
			{Header: "NAME", Cell: func(s scope) string { return s.Name }},
			{Header: "PIXELS", Cell: func(s scope) string { return listOrDash(s.Filters.PixelIds) }},
			{Header: "APPS", Cell: func(s scope) string { return listOrDash(s.Filters.AppIds) }},
			{Header: "HOSTS", Cell: func(s scope) string { return listOrDash(s.Filters.Hosts) }},
			{Header: "PROVIDERS", Cell: func(s scope) string { return listOrDash(s.Filters.PaymentProviderIds) }},
			{Header: "ID", Cell: func(s scope) string { return s.Id }},
		}, scopes.Items, "No scopes yet. Create one with 'voidhash ads scope create'.")
		return nil
	}
	cmd.AddCommand(list, newScopeCreate(app), newScopeEdit(app), newScopeDelete(app))
	return cmd
}

func printScope(app *cli.App, mode cli.OutputMode, result cli.Object[scope]) error {
	s := result.Value
	return app.PrintItem(mode, result, cli.FormatFields([]cli.Field{
		{Label: "ID", Value: s.Id}, {Label: "Name", Value: s.Name}, {Label: "Pixels", Value: listOrDash(s.Filters.PixelIds)},
		{Label: "Apps", Value: listOrDash(s.Filters.AppIds)}, {Label: "Hosts", Value: listOrDash(s.Filters.Hosts)},
		{Label: "Providers", Value: listOrDash(s.Filters.PaymentProviderIds)},
	}))
}

func newScopeCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use: "create", Short: "Save filters under a name.",
		Example: `voidhash ads scope create "Shop" --pixel-id 1234567890 --host shop.example.com --provider stripe`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "name", Help: "A name no other scope has", Optional: true})
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	flags := addScopeFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		name, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "name", Message: "Scope name", Usage: "voidhash ads scope create <name>"})
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		filters, err := flags.filters(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		if filters == nil {
			return cli.Usagef("Pass at least one of --pixel-id, --app-id, --host or --provider.")
		}
		result, err := cli.Fetch[scope](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdMeasurementScopesCreateWithBody(ctx, target.Project.Id, reports.ContentType, reports.Body{"name": name, "filters": filters}.Reader())
		})
		if err != nil {
			return err
		}
		return printScope(app, mode, result)
	}
	return cmd
}

func newScopeEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use: "edit", Short: "Rename a scope or replace its filters.",
		Long:    "Rename a scope or replace its filters. Any filter flag replaces all of them, so pass every one the scope should keep.",
		Example: `voidhash ads scope edit "Shop" --name "Shop EU"`,
	}
	cli.SetArgs(cmd, scopeArg)
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	name := cmd.Flags().String("name", "", "New name")
	flags := addScopeFlags(cmd)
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
		scopes, err := listScopes(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		found, err := cli.RequireItem(ctx, app, scopeKind, scopes.Items, cli.ArgAt(args, 0), "voidhash ads scope edit <scope>")
		if err != nil {
			return err
		}
		body := reports.Body{}.Text("name", *name)
		filters, err := flags.filters(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		if filters != nil {
			body["filters"] = filters
		}
		if len(body) == 0 {
			return cli.Usagef("Pass --name or a filter to change.")
		}
		result, err := cli.Fetch[scope](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdMeasurementScopesUpdateWithBody(ctx, target.Project.Id, found.Id, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		return printScope(app, mode, result)
	}
	return cmd
}

func newScopeDelete(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "delete", Short: "Delete a scope. Ads and their data stay as they are."}
	cli.SetArgs(cmd, scopeArg)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		scopes, err := listScopes(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		found, err := cli.RequireItem(ctx, app, scopeKind, scopes.Items, cli.ArgAt(args, 0), "voidhash ads scope delete <scope>")
		if err != nil {
			return err
		}
		if err := app.ConfirmChange(ctx, *yes, "Delete the scope "+found.Name+" from "+target.Label()+"?"); err != nil {
			return err
		}
		if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdMeasurementScopesDelete(ctx, target.Project.Id, found.Id)
		}); err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(map[string]string{"id": found.Id})
		}
		app.Println("Deleted " + cli.Printable(found.Name) + ".")
		return nil
	}
	return cmd
}
