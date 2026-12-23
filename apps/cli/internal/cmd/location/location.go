// Package location holds `voidhash location`: the places in an app that
// show a flow, and what each shows.
package location

import (
	"context"
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// New creates `voidhash location`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "location",
		Aliases: []string{"locations"},
		Short:   "Manage where flows appear in your app.",
		Long: `Choose what your app shows at each location. The app requests a location by slug.

A pin takes priority, followed by the first matching rule, then the location's default. Use --env test to set a separate flow, pins or rules for apps using a test key.`,
	}
	cmd.AddCommand(newList(app), newView(app), newCreate(app), newEdit(app), newShow(app), newClear(app),
		newPin(app), newUnpin(app), newRule(app), newHistory(app), newArchive(app), newBundle(app))
	return cmd
}

var (
	locationArg = cli.Arg{Name: "location", Help: "The location's slug, name or id", Optional: true}
	flowArg     = cli.Arg{Name: "flow", Help: "The flow's slug, name or id", Optional: true}
)

func label(location paywalls.Location) string { return paywalls.LocationKind.Label(location) }

func flowLabel(flow paywalls.Flow) string { return paywalls.FlowKind.Label(flow) }

// addEnvFlag adds --env production|test.
func addEnvFlag(cmd *cobra.Command, usage string) *string {
	return cli.AddChoiceFlag(cmd, "env", "", []string{"production", "test"}, "production", usage)
}

func environmentOf(env string) *api.LocationEnvironment {
	environment := api.LocationEnvironment(env)
	return &environment
}

// showable is a flow with the live build a location would show.
type showable struct {
	flow  paywalls.Flow
	build paywalls.Build
}

// requireShowable finds the flow people name to show, once it has a live
// build to show. A missing name is asked for among the unarchived flows.
func requireShowable(ctx context.Context, app *cli.App, projectID, input, usage string) (showable, error) {
	all, err := paywalls.ListFlows(ctx, app, projectID)
	if err != nil {
		return showable{}, err
	}
	var flow paywalls.Flow
	if input == "" {
		inUse := all.Filter(func(flow paywalls.Flow) bool { return !flow.IsArchived })
		flow, err = cli.RequireItem(ctx, app, paywalls.FlowKind, inUse.Items, "", usage)
	} else {
		flow, err = cli.FindItem(paywalls.FlowKind, all.Items, input)
	}
	if err != nil {
		return showable{}, err
	}
	builds, err := paywalls.ListBuilds(ctx, app, projectID, flow.Id)
	if err != nil {
		return showable{}, err
	}
	live, ok := paywalls.DeployedBuild(builds.Items)
	if !ok {
		return showable{}, cli.Failf("%s has no live build, so there is nothing to show.", flowLabel(flow)).
			WithHint(fmt.Sprintf("Deploy it first: 'voidhash flow deploy %s'.", flow.Slug))
	}
	if warning := paywalls.WithdrawnLiveWarning(live); warning != "" {
		app.Warnf("%s", warning)
	}
	return showable{flow: flow, build: live}, nil
}

// makeFor makes flow for location when it is not yet, as Studio does before it places a
// flow, and says so: a flow is shown, pinned or matched by a rule only at a location it is
// made for, and what its design may exchange with the app comes from those locations. A location
// whose interface does not agree with the flow's other locations, or lacks what its design
// uses, is refused with what to change.
func makeFor(ctx context.Context, app *cli.App, projectID string, flow paywalls.Flow, location paywalls.Location) error {
	made, err := cli.ListAll[struct {
		ID string `json:"id"`
	}](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.FlowsListLocations(ctx, projectID, flow.Id, &api.FlowsListLocationsParams{Cursor: page.Cursor, Limit: page.Limit})
	})
	if err != nil {
		return err
	}
	for _, one := range made.Items {
		if one.ID == location.ID {
			return nil
		}
	}
	if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.FlowsAddLocation(ctx, projectID, flow.Id, location.ID)
	}); err != nil {
		return cli.APIError(err, map[string]string{
			"location_incompatible": fmt.Sprintf("Update the interface for %s or edit the flow with 'voidhash open flow %s'.", label(location), flow.Slug),
		})
	}
	app.Notef("Made %s for %s, so it can be shown there.", flowLabel(flow), label(location))
	return nil
}

// testRunningHint is what to do when a running experiment holds a location.
const testRunningHint = "Pause the experiment first ('voidhash experiment pause <experiment>'): everyone then sees its control arm, and the change can go ahead."

// refuseArchived fails for a location that is archived, which cannot show
// anything again.
func refuseArchived(location paywalls.Location) error {
	if !location.IsArchived {
		return nil
	}
	return cli.Failf("%s is archived, so it cannot show anything again.", label(location)).
		WithHint("Create a new location with 'voidhash location create'.")
}

func getLocation(ctx context.Context, app *cli.App, projectID, id string) (cli.Object[paywalls.Location], error) {
	return cli.Fetch[paywalls.Location](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.LocationsGet(ctx, projectID, id)
	})
}

// newList creates `voidhash location list [--archived]`.
func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List locations and what they show.",
		Long:  "List what each location shows in production and any differences in test.",
		Example: `voidhash location list
voidhash location list --archived --json`,
	}
	archived := cmd.Flags().Bool("archived", false, "List only archived ones")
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
		all, err := paywalls.ListLocations(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		locations := all.Filter(func(location paywalls.Location) bool { return location.IsArchived == *archived })
		switch mode {
		case cli.JSON:
			return app.PrintJSON(locations)
		case cli.Quiet:
			app.PrintIDs(locations)
			return nil
		}
		empty := "No locations yet. Create one with 'voidhash location create'."
		if *archived {
			empty = "No archived locations."
		}
		if len(locations.Items) == 0 {
			app.Println(empty)
			return nil
		}
		describe, _, err := paywalls.ShowingDescriber(ctx, app, target.Project.Id, paywalls.ShowingsOf(locations.Items...))
		if err != nil {
			return err
		}
		columns := []cli.Column[paywalls.Location]{
			{Header: "NAME", Cell: func(location paywalls.Location) string { return location.Name }},
			{Header: "SLUG", Cell: func(location paywalls.Location) string { return location.Slug }},
			{Header: "SHOWS", Cell: func(location paywalls.Location) string {
				if location.Showing == nil {
					return "nothing"
				}
				return describe(*location.Showing)
			}},
			{Header: "SINCE", Cell: func(location paywalls.Location) string {
				if location.Showing == nil {
					return "-"
				}
				return app.FormatTimeAgo(location.Showing.StartedAt)
			}},
		}
		// Only when a location shows test keys something of its own; otherwise test is the same.
		for _, location := range locations.Items {
			if location.TestShowing != nil {
				columns = append(columns, cli.Column[paywalls.Location]{Header: "IN TEST", Cell: func(location paywalls.Location) string {
					if location.TestShowing == nil {
						return "the same"
					}
					return describe(*location.TestShowing)
				}})
				break
			}
		}
		columns = append(columns, cli.Column[paywalls.Location]{Header: "ID", Cell: func(location paywalls.Location) string { return location.ID }})
		cli.PrintTable(app, columns, locations.Items, empty)
		return nil
	}
	return cmd
}

// pin is one end user's flow of their own at a location.
type pin = api.LocationPinJsonEncoding

func describePin(pinned pin, all []paywalls.Flow) string {
	line := identityLabel(string(pinned.IdentityType), pinned.IdentityValue) + " → " + paywalls.FlowName(all, pinned.FlowId)
	if pinned.Environment == "test" {
		line += ", test keys only"
	}
	if pinned.Note != nil {
		line += " (" + *pinned.Note + ")"
	}
	return line
}

// newView creates `voidhash location view <location>`.
func newView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "view",
		Short: "Show a location: what it shows now, in test, to pinned end users and by rule, and before.",
		Long:  "Show a location's production and test settings, pins, rules in priority order and recent history. --json includes pins, rules and up to five history entries.",
		Example: `voidhash location view home
voidhash location view home --json`,
	}
	cli.SetArgs(cmd, locationArg)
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
		found, err := paywalls.RequireLocation(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash location view <location>")
		if err != nil {
			return err
		}
		if mode == cli.Quiet {
			app.PrintIDs(found)
			return nil
		}
		location := found.Value
		limit := 5
		history, _, err := cli.FetchPage[paywalls.Showing](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.LocationsListShowings(ctx, projectID, location.ID, &api.LocationsListShowingsParams{Limit: &limit})
		})
		if err != nil {
			return err
		}
		pins, err := cli.ListAll[pin](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.LocationsListPins(ctx, projectID, location.ID, &api.LocationsListPinsParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return err
		}
		rules, err := listRules(ctx, app, projectID, location.ID)
		if err != nil {
			return err
		}
		if mode == cli.JSON {
			return app.PrintJSON(paywalls.ExtendObject(found.Raw,
				paywalls.Member{Key: "pins", Value: pins.RawJSON()},
				paywalls.Member{Key: "rules", Value: rules.RawJSON()},
				paywalls.Member{Key: "history", Value: history.RawJSON()},
			))
		}
		describe, all, err := paywalls.ShowingDescriber(ctx, app, projectID, append(history.Items, paywalls.ShowingsOf(location)...))
		if err != nil {
			return err
		}
		shows := fmt.Sprintf("nothing; show a flow with 'voidhash location show %s <flow>'", location.Slug)
		switch {
		case location.IsArchived:
			shows = "nothing: it is archived"
		case location.Showing != nil:
			shows = describe(*location.Showing) + ", since " + app.FormatTimeAgo(location.Showing.StartedAt)
		}
		fields := []cli.Field{{Label: "Shows", Value: shows}}
		if !location.IsArchived {
			inTest := "follows production: apps using a test key get the same"
			if location.TestShowing != nil {
				inTest = fmt.Sprintf("%s, since %s; 'voidhash location clear %s --env test' follows production again",
					describe(*location.TestShowing), app.FormatTimeAgo(location.TestShowing.StartedAt), location.Slug)
			}
			fields = append(fields, cli.Field{Label: "In test", Value: inTest})
		}
		if len(pins.Items) > 0 {
			lines := make([]string, len(pins.Items))
			for index, pinned := range pins.Items {
				lines[index] = describePin(pinned, all)
			}
			fields = append(fields, cli.Field{Label: "Pinned", Value: strings.Join(lines, "\n")})
		}
		if len(rules.Items) > 0 {
			lines := make([]string, len(rules.Items))
			for index, one := range rules.Items {
				lines[index] = describeRule(one, all)
			}
			fields = append(fields, cli.Field{Label: "Rules", Value: strings.Join(lines, "\n")})
		}
		if location.Description != nil {
			fields = append(fields, cli.Field{Label: "Description", Value: *location.Description})
		}
		var past []string
		for _, showing := range history.Items {
			if showing.EndedAt == nil {
				continue
			}
			inTest := ""
			if showing.Environment == "test" {
				inTest = " in test"
			}
			past = append(past, describe(showing)+inTest+", until "+app.FormatDate(*showing.EndedAt))
		}
		before := "nothing"
		if len(past) > 0 {
			before = strings.Join(past, "\n")
		}
		fields = append(fields, cli.Field{Label: "Before", Value: before}, cli.Field{Label: "ID", Value: location.ID})
		settings, err := app.Config()
		if err != nil {
			return err
		}
		if address, ok := cli.DashboardURL(settings.WebURL, target, "locations/"+location.ID); ok {
			fields = append(fields, cli.Field{Label: "Dashboard", Value: address})
		}
		app.Println(cli.Printable(label(location)) + "\n" + cli.FormatFields(fields))
		return nil
	}
	return cmd
}

const createUsage = "voidhash location create --name <name> [--slug <slug>] [--show <flow>]"

// newCreate creates `voidhash location create [--name] [--slug] [--description] [--show <flow>]`.
func newCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create a location in your app.",
		Long:  "Create a location that your app requests by slug. With --show, the CLI checks for a live build before creating the location.",
		Example: `voidhash location create --name "Onboarding end"
voidhash location create --name Settings --slug settings --show pro`,
	}
	name := cmd.Flags().String("name", "", "What people see, such as Onboarding end")
	slug := cmd.Flags().String("slug", "", "What your app asks for (default: made from the name); it cannot change later")
	description := cmd.Flags().String("description", "", "Where in the app it is")
	show := cmd.Flags().String("show", "", "A deployed `flow` to show immediately")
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
		projectID := target.Project.Id
		locationName, err := app.RequireText(ctx, *name, cli.TextPrompt{What: "--name", Message: "Name, as people see it", Usage: createUsage})
		if err != nil {
			return err
		}
		locationSlug := *slug
		if locationSlug == "" {
			locationSlug = paywalls.SlugFrom(locationName)
			if app.IsInteractive() {
				if locationSlug, err = app.RequireText(ctx, "", cli.TextPrompt{
					What: "--slug", Message: "Slug, as your app asks for it (it cannot change later)", Usage: createUsage, Initial: locationSlug,
				}); err != nil {
					return err
				}
			}
		}
		// Find the flow first, so one that cannot be shown creates nothing.
		var shown showable
		if *show != "" {
			if shown, err = requireShowable(ctx, app, projectID, *show, createUsage); err != nil {
				return err
			}
		}
		body := map[string]any{"name": locationName, "slug": locationSlug}
		if *description != "" {
			body["description"] = *description
		}
		created, err := cli.Fetch[paywalls.Location](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.LocationsCreateWithBody(ctx, projectID, paywalls.JSONContentType, paywalls.JSONBody(body))
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"location_slug_taken": fmt.Sprintf("Choose another --slug; 'voidhash location view %s' shows the location that has it.", locationSlug),
			})
		}
		made := created.Value
		if *show == "" {
			return app.PrintItem(mode, created, strings.Join([]string{
				fmt.Sprintf("Created %s. It shows nothing yet.", label(made)),
				fmt.Sprintf("Show a flow: 'voidhash location show %s <flow>'", made.Slug),
				fmt.Sprintf("Your app asks for it as %q.", made.Slug),
			}, "\n"))
		}
		if err := makeFor(ctx, app, projectID, shown.flow, made); err != nil {
			return err
		}
		if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.LocationsSetShowing(ctx, projectID, made.ID, nil, api.SetLocationShowingBodyJsonEncoding{FlowId: shown.flow.Id})
		}); err != nil {
			return cli.APIError(err, map[string]string{
				"flow_not_deployed": fmt.Sprintf("%s was created and shows nothing. Deploy the flow ('voidhash flow deploy %s'), then run 'voidhash location show %s %s'.",
					label(made), shown.flow.Slug, made.Slug, shown.flow.Slug),
			})
		}
		if created, err = getLocation(ctx, app, projectID, made.ID); err != nil {
			return err
		}
		return app.PrintItem(mode, created, fmt.Sprintf("Created %s, showing %s, %s. Your app asks for it as %q.",
			label(created.Value), flowLabel(shown.flow), paywalls.BuildLabel(shown.build.Number), created.Value.Slug))
	}
	return cmd
}

// newEdit creates `voidhash location edit <location> [--name] [--description | --clear-description]`.
func newEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Rename a location or change its description.",
		Long:  "Rename a location or change its description. Its slug cannot change, because apps ask for it.",
		Example: `voidhash location edit home --name "Home screen"
voidhash location edit home --clear-description`,
	}
	cli.SetArgs(cmd, locationArg)
	name := cmd.Flags().String("name", "", "Its new name")
	description := cmd.Flags().String("description", "", "Its new description")
	clearDescription := cmd.Flags().Bool("clear-description", false, "Remove its description")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		body := map[string]any{}
		if cli.Changed(cmd, "name") {
			body["name"] = *name
		}
		if cli.Changed(cmd, "description") {
			if *clearDescription {
				return cli.Usagef("Pass --description or --clear-description, not both.")
			}
			body["description"] = *description
		}
		if *clearDescription {
			body["description"] = nil
		}
		if len(body) == 0 {
			return cli.Usagef("Nothing to change.").WithHint("Pass --name, --description or --clear-description. A location's slug cannot change.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := paywalls.RequireLocation(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash location edit <location> --name <name>")
		if err != nil {
			return err
		}
		updated, err := cli.Fetch[paywalls.Location](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.LocationsUpdateWithBody(ctx, target.Project.Id, found.Value.ID, paywalls.JSONContentType, paywalls.JSONBody(body))
		})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, updated, fmt.Sprintf("Updated %s.", label(updated.Value)))
	}
	return cmd
}

// newHistory creates `voidhash location history <location>`.
func newHistory(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "history",
		Short: "List what a location has shown, most recent first.",
		Long:  "List what a location has shown, in production and to test keys, most recent first.",
		Example: `voidhash location history home
voidhash location history home --json`,
	}
	cli.SetArgs(cmd, locationArg)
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
		found, err := paywalls.RequireLocation(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash location history <location>")
		if err != nil {
			return err
		}
		showings, err := cli.ListAll[paywalls.Showing](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.LocationsListShowings(ctx, projectID, found.Value.ID, &api.LocationsListShowingsParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(showings)
		case cli.Quiet:
			app.PrintIDs(showings)
			return nil
		}
		empty := label(found.Value) + " has never shown anything."
		if len(showings.Items) == 0 {
			app.Println(cli.Printable(empty))
			return nil
		}
		describe, _, err := paywalls.ShowingDescriber(ctx, app, projectID, showings.Items)
		if err != nil {
			return err
		}
		columns := []cli.Column[paywalls.Showing]{{Header: "SHOWED", Cell: describe}}
		// Only when the location ever showed test keys something of its own.
		for _, showing := range showings.Items {
			if showing.Environment == "test" {
				columns = append(columns, cli.Column[paywalls.Showing]{Header: "IN", Cell: func(showing paywalls.Showing) string { return showing.Environment }})
				break
			}
		}
		columns = append(columns,
			cli.Column[paywalls.Showing]{Header: "FROM", Cell: func(showing paywalls.Showing) string { return app.FormatDate(showing.StartedAt) }},
			cli.Column[paywalls.Showing]{Header: "UNTIL", Cell: func(showing paywalls.Showing) string {
				if showing.EndedAt == nil {
					return "now"
				}
				return app.FormatDate(*showing.EndedAt)
			}},
		)
		cli.PrintTable(app, columns, showings.Items, empty)
		return nil
	}
	return cmd
}

// newArchive creates `voidhash location archive <location> [--yes]`.
func newArchive(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "archive",
		Short: "Archive a location your apps no longer ask for.",
		Long:  "Archive a location your apps no longer ask for; it shows nothing from then on. This cannot be undone. Asks first; --yes skips that.",
		Example: `voidhash location archive onboarding-end
voidhash location archive onboarding-end --yes`,
	}
	cli.SetArgs(cmd, locationArg)
	yes := cli.AddYesFlag(cmd)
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
		found, err := paywalls.RequireLocation(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash location archive <location> --yes")
		if err != nil {
			return err
		}
		location := found.Value
		if location.IsArchived {
			return app.PrintItem(mode, found, label(location)+" is already archived; nothing changed.")
		}
		stops := ""
		if location.Showing != nil {
			describe, _, err := paywalls.ShowingDescriber(ctx, app, projectID, paywalls.ShowingsOf(location))
			if err != nil {
				return err
			}
			stops = fmt.Sprintf("It stops showing %s. Apps requesting %q get no flow. ", describe(*location.Showing), location.Slug)
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Archive %s in %s? %sThis cannot be undone.", label(location), target.Label(), stops)); err != nil {
			return err
		}
		archived, err := cli.Fetch[paywalls.Location](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.LocationsArchive(ctx, projectID, location.ID)
		})
		if err != nil {
			return cli.APIError(err, map[string]string{"location_test_running": testRunningHint})
		}
		return app.PrintItem(mode, archived, "Archived "+label(archived.Value)+".")
	}
	return cmd
}
