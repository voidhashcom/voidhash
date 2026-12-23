// Package paywall holds `voidhash flow`: flows,
// their builds and what is live.
package paywall

import (
	"context"
	"fmt"
	"net/http"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// New creates `voidhash flow`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "flow",
		Short: "Manage flows and their builds.",
		Long:  `Design a flow in Studio. A build captures the current design. Deploy a build to make it live, then choose where to show it with 'voidhash location show'.`,
	}
	cmd.AddCommand(newList(app), newView(app), newCreate(app), newDuplicate(app), newEdit(app), newBuild(app), newDeploy(app),
		newWithdraw(app), newArchive(app, true), newArchive(app, false), newDelete(app), newTemplate(app))
	return cmd
}

var flowArg = cli.Arg{Name: "flow", Help: "The flow's slug, name or id", Optional: true}

func label(flow paywalls.Flow) string { return paywalls.FlowKind.Label(flow) }

func addTimeoutFlag(cmd *cobra.Command) *int {
	return cmd.Flags().Int("timeout", 300, "How many `seconds` to wait for the build (default: 300)")
}

func checkTimeout(seconds int) error {
	if seconds < 1 {
		return cli.Usagef("--timeout takes a number of seconds, 1 or more.")
	}
	return nil
}

// liveLabel is "build #3, live 2 days ago", or "never deployed", followed by
// "; build #4 in test" while test has a build of its own.
func liveLabel(app *cli.App, builds []paywalls.Build) string {
	inTest := ""
	if test, ok := paywalls.TestBuild(builds); ok && !test.IsDeployed {
		inTest = "; " + paywalls.BuildLabel(test.Number) + " in test"
	}
	deployed, ok := paywalls.DeployedBuild(builds)
	if !ok {
		if inTest != "" {
			return "never deployed to production" + inTest
		}
		return "never deployed"
	}
	withdrawn := ""
	if deployed.IsWithdrawn {
		withdrawn = ", withdrawn: apps get an earlier build"
	}
	if deployed.DeployedAt == nil {
		return paywalls.BuildLabel(deployed.Number) + withdrawn + inTest
	}
	return paywalls.BuildLabel(deployed.Number) + ", live " + app.FormatTimeAgo(*deployed.DeployedAt) + withdrawn + inTest
}

// newerLabel is the newest build when it is newer than the deployed one:
// "build #4 failed". It is empty otherwise.
func newerLabel(builds []paywalls.Build) string {
	if len(builds) == 0 {
		return ""
	}
	newest := builds[0]
	if deployed, ok := paywalls.DeployedBuild(builds); ok && newest.Number <= deployed.Number {
		return ""
	}
	status := newest.Status
	if status == "ready" {
		status = "ready, not deployed"
	}
	return paywalls.BuildLabel(newest.Number) + " " + status
}

// newList creates `voidhash flow list [--archived]`.
func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List flows, live builds and locations.",
		Long:  "List flows and their locations. Each row shows the live build and the latest build if newer.",
		Example: `voidhash flow list
voidhash flow list --archived -q`,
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
		projectID := target.Project.Id
		all, err := paywalls.ListFlows(ctx, app, projectID)
		if err != nil {
			return err
		}
		listed := all.Filter(func(flow paywalls.Flow) bool { return flow.IsArchived == *archived })
		switch mode {
		case cli.JSON:
			return app.PrintJSON(listed)
		case cli.Quiet:
			app.PrintIDs(listed)
			return nil
		}

		// Only people see what is live and where, so only they wait for it.
		type row struct {
			flow   paywalls.Flow
			builds []paywalls.Build
		}
		rows, err := cli.Each(ctx, listed.Items, 8, func(ctx context.Context, flow paywalls.Flow) (row, error) {
			builds, err := paywalls.ListBuilds(ctx, app, projectID, flow.Id)
			return row{flow: flow, builds: builds.Items}, err
		})
		if err != nil {
			return err
		}
		var locations cli.List[paywalls.Location]
		if len(rows) > 0 {
			if locations, err = paywalls.ListLocations(ctx, app, projectID); err != nil {
				return err
			}
		}
		empty := "No flows yet. Create one with 'voidhash flow create'."
		if *archived {
			empty = "No archived flows."
		}
		cli.PrintTable(app, []cli.Column[row]{
			{Header: "NAME", Cell: func(r row) string { return r.flow.Name }},
			{Header: "SLUG", Cell: func(r row) string { return r.flow.Slug }},
			{Header: "LIVE", Cell: func(r row) string { return liveLabel(app, r.builds) }},
			{Header: "NEWER", Cell: func(r row) string {
				if newer := newerLabel(r.builds); newer != "" {
					return newer
				}
				return "-"
			}},
			{Header: "SHOWN AT", Cell: func(r row) string {
				return paywalls.LocationNames(paywalls.LocationsShowing(locations.Items, r.flow), "-")
			}},
			{Header: "ID", Cell: func(r row) string { return r.flow.Id }},
		}, rows, empty)
		return nil
	}
	return cmd
}

// newView creates `voidhash flow view <flow>`.
func newView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "view",
		Short: "Show a flow's builds and locations.",
		Long:  "Show a flow's live and recent builds and the locations that show it. --json adds builds and shownAt to the flow.",
		Example: `voidhash flow view pro
voidhash flow view "Summer sale" --json`,
	}
	cli.SetArgs(cmd, flowArg)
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
		found, err := paywalls.RequireFlow(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash flow view <flow>")
		if err != nil {
			return err
		}
		if mode == cli.Quiet {
			app.PrintIDs(found)
			return nil
		}
		flow := found.Value
		builds, err := paywalls.ListBuilds(ctx, app, projectID, flow.Id)
		if err != nil {
			return err
		}
		locations, err := paywalls.ListLocations(ctx, app, projectID)
		if err != nil {
			return err
		}
		shownAt := locations.Filter(func(location paywalls.Location) bool { return paywalls.Shows(location, flow) })
		if mode == cli.JSON {
			return app.PrintJSON(paywalls.ExtendObject(found.Raw,
				paywalls.Member{Key: "builds", Value: builds.RawJSON()},
				paywalls.Member{Key: "shownAt", Value: shownAt.RawJSON()},
			))
		}
		var fields []cli.Field
		if flow.IsArchived {
			fields = append(fields, cli.Field{Label: "Archived", Value: "yes"})
		}
		if flow.IsHardPaywall {
			fields = append(fields, cli.Field{Label: "Hard paywall", Value: "yes; it can't be closed"})
		}
		fields = append(fields, cli.Field{Label: "Live", Value: liveLabel(app, builds.Items)})
		if newer := newerLabel(builds.Items); newer != "" {
			fields = append(fields, cli.Field{Label: "Newer", Value: newer})
		}
		recent := fmt.Sprintf("none; build and deploy it with 'voidhash flow deploy %s'", flow.Slug)
		if len(builds.Items) > 0 {
			var lines []string
			for _, build := range builds.Items[:min(5, len(builds.Items))] {
				lines = append(lines, fmt.Sprintf("#%d  %s  %s", build.Number, paywalls.BuildStatus(build), app.FormatTimeAgo(build.CreatedAt)))
			}
			recent = strings.Join(lines, "\n")
		}
		fields = append(fields,
			cli.Field{Label: "Shown at", Value: paywalls.LocationNames(shownAt.Items,
				fmt.Sprintf("no location; show it with 'voidhash location show <location> %s'", flow.Slug))},
			cli.Field{Label: "Builds", Value: recent},
			cli.Field{Label: "ID", Value: flow.Id},
		)
		settings, err := app.Config()
		if err != nil {
			return err
		}
		if address, ok := cli.DashboardURL(settings.WebURL, target, "flows/"+flow.Id); ok {
			fields = append(fields, cli.Field{Label: "Dashboard", Value: address})
		}
		app.Println(cli.Printable(label(flow)) + "\n" + cli.FormatFields(fields))
		return nil
	}
	return cmd
}

const createUsage = "voidhash flow create --name <name> [--slug <slug>] [--template <template> [--product <template product>=<product>] [--link <link>=<address>]]"

// newCreate creates `voidhash flow create [--name] [--slug]`.
func newCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create a blank flow or use a template.",
		Long: `Start with a blank flow or use --template. Find templates with 'voidhash flow template list'. Edit the design in Studio, then deploy it and select it at a location.

Template products match app products by slug. Use --product to map a product by slug or id and --link to set a link's address. What you leave out can be chosen later in Studio; the flow cannot be built until it is. On a terminal, the CLI asks for missing values.`,
		Example: `voidhash flow create --name "Summer sale"
voidhash flow create --name "Summer sale" --template plan-picker \
  --product pro_yearly=pro-annual --product pro_monthly=pro-monthly \
  --link terms-of-use=https://example.com/terms --link privacy-policy=https://example.com/privacy
voidhash flow create --name Welcome --slug welcome --template welcome-tour`,
	}
	name := cmd.Flags().String("name", "", "What people see, such as Summer sale")
	slug := cmd.Flags().String("slug", "", "How analytics name it (default: made from the name); it cannot change later")
	template := cmd.Flags().String("template", "", "Starting `template`, such as plan-picker")
	productFlags := cmd.Flags().StringArray("product", nil, "With --template, the app's product to sell in place of one of the template's, as `template-product=product`")
	linkFlags := cmd.Flags().StringArray("link", nil, "With --template, the web address one of its links opens, as `link=address`")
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
		flowName, err := app.RequireText(ctx, *name, cli.TextPrompt{What: "--name", Message: "Name, as people see it", Usage: createUsage})
		if err != nil {
			return err
		}
		flowSlug := *slug
		if flowSlug == "" {
			flowSlug = paywalls.SlugFrom(flowName)
			if app.IsInteractive() {
				if flowSlug, err = app.RequireText(ctx, "", cli.TextPrompt{
					What: "--slug", Message: "Slug, as analytics name it (it cannot change later)", Usage: createUsage, Initial: flowSlug,
				}); err != nil {
					return err
				}
			}
		}
		if *template == "" && (len(*productFlags) > 0 || len(*linkFlags) > 0) {
			return cli.Usagef("--product and --link choose what a template sells and links to; pass --template too.")
		}
		var later []string
		body := api.CreateFlowBodyJsonEncoding{Name: flowName, Slug: flowSlug}
		if *template != "" {
			body.Template = template
			// A template the server does not have is refused there, naming the ones it has.
			found, err := findTemplate(ctx, app, target.Project.Id, *template)
			if err != nil {
				return err
			}
			if found != nil && (len(found.Products) > 0 || len(found.Links) > 0) {
				choices, err := chooseTemplateChoices(ctx, app, target.Project.Id, *found, *productFlags, *linkFlags)
				if err != nil {
					return err
				}
				later = choices.Later
				if len(choices.Products) > 0 {
					body.TemplateProducts = &choices.Products
				}
				if len(choices.Links) > 0 {
					body.TemplateLinks = &choices.Links
				}
			}
		}
		created, err := cli.Fetch[paywalls.Flow](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.FlowsCreate(ctx, target.Project.Id, body)
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"flow_slug_taken":              fmt.Sprintf("Choose another --slug. See the existing flow with 'voidhash flow view %s'.", flowSlug),
				"flow_template_not_found":      "List templates with 'voidhash flow template list'.",
				"flow_template_choice_invalid": "'voidhash product list' lists the app's products; a link's address is a web page's, such as https://example.com/terms.",
			})
		}
		made := created.Value
		start := "It is empty, and nobody sees it yet."
		if *template != "" {
			start = fmt.Sprintf("It starts as the %s template's design, and nobody sees it yet.", *template)
		}
		if len(later) > 0 {
			start += fmt.Sprintf("\nStill to choose before you can build it: %s.", strings.Join(later, ", "))
		}
		design := fmt.Sprintf("  Design in Studio: 'voidhash open flow %s'", made.Slug)
		if *template != "" {
			design = fmt.Sprintf("  Edit in Studio: 'voidhash open flow %s'", made.Slug)
		}
		lines := []string{
			fmt.Sprintf("Created flow %s. %s", label(made), start),
			"Next:",
			design,
		}
		lines = append(lines,
			fmt.Sprintf("  Deploy: 'voidhash flow deploy %s'", made.Slug),
			fmt.Sprintf("  Show it in your app: 'voidhash location show <location> %s'", made.Slug),
		)
		return app.PrintItem(mode, created, strings.Join(lines, "\n"))
	}
	return cmd
}

// newDuplicate creates `voidhash flow duplicate <flow> [--name <name>] [--slug <slug>]`.
func newDuplicate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "duplicate",
		Short: "Copy a flow.",
		Long:  "Copy the current design, product selections and target locations to a new flow in this app. The copy has no builds. Deploy it and select it at a location to show it.",
		Example: `voidhash flow duplicate summer-sale
voidhash flow duplicate summer-sale --name "Summer sale B" --slug summer-sale-b`,
	}
	cli.SetArgs(cmd, flowArg)
	name := cmd.Flags().String("name", "", "The copy's name (default: the flow's name followed by \"copy\")")
	slug := cmd.Flags().String("slug", "", "The copy's slug, which cannot change later (default: the flow's slug followed by -copy)")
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
		found, err := paywalls.RequireFlow(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash flow duplicate <flow>")
		if err != nil {
			return err
		}
		body := api.DuplicateFlowBodyJsonEncoding{}
		if *name != "" {
			body.Name = name
		}
		if *slug != "" {
			body.Slug = slug
		}
		copied, err := cli.Fetch[paywalls.Flow](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.FlowsDuplicate(ctx, target.Project.Id, found.Value.Id, body)
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"flow_slug_taken": "Choose another --slug, or leave it out to get a free one.",
			})
		}
		made := copied.Value
		return app.PrintItem(mode, copied, strings.Join([]string{
			fmt.Sprintf("Duplicated %s as %s. The copy is made for the same locations, and nobody sees it yet.", label(found.Value), label(made)),
			"Next:",
			fmt.Sprintf("  Edit in Studio: 'voidhash open flow %s'", made.Slug),
			fmt.Sprintf("  Deploy: 'voidhash flow deploy %s'", made.Slug),
			fmt.Sprintf("  Show it in your app: 'voidhash location show <location> %s'", made.Slug),
		}, "\n"))
	}
	return cmd
}

// newEdit creates `voidhash flow edit <flow> [--name <name>] [--hard-paywall[=false]]`.
func newEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Rename a flow or change its automatic close button.",
		Long: `Rename a flow without changing its slug.

By default, SDKs from 0.5.0 add a close button to screens with no way to leave. Use --hard-paywall to disable that button or --hard-paywall=false to restore it. Deploy a new build for the change to take effect.`,
		Example: `voidhash flow edit summer-sale --name "Summer sale 2027"
voidhash flow edit pro --hard-paywall`,
	}
	cli.SetArgs(cmd, flowArg)
	name := cmd.Flags().String("name", "", "Its new name")
	hardPaywall := cmd.Flags().Bool("hard-paywall", false, "Mark it as meant to keep people in it until they buy or finish, so apps add no close button; =false lets apps add one")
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
		const usage = "voidhash flow edit <flow> --name <name> | --hard-paywall[=false]"
		found, err := paywalls.RequireFlow(ctx, app, target.Project.Id, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		flow := found.Value
		changesHard := cmd.Flags().Changed("hard-paywall")
		newName := *name
		// Asked for only when nothing else is to change.
		if newName == "" && !changesHard {
			if newName, err = app.RequireText(ctx, *name, cli.TextPrompt{What: "--name", Message: "Name", Usage: usage, Initial: flow.Name}); err != nil {
				return err
			}
		}
		// Only what changes is sent: a field left out keeps its value.
		body := map[string]any{}
		if newName != "" && newName != flow.Name {
			body["name"] = newName
		}
		if changesHard && *hardPaywall != flow.IsHardPaywall {
			body["isHardPaywall"] = *hardPaywall
		}
		if len(body) == 0 {
			return app.PrintItem(mode, found, "Nothing changed.")
		}
		updated, err := cli.Fetch[paywalls.Flow](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.FlowsUpdateWithBody(ctx, target.Project.Id, flow.Id, paywalls.JSONContentType, paywalls.JSONBody(body))
		})
		if err != nil {
			return err
		}
		var said []string
		if _, renamed := body["name"]; renamed {
			said = append(said, fmt.Sprintf("Renamed %s to %s.", flow.Name, label(updated.Value)))
		}
		if _, hardened := body["isHardPaywall"]; hardened {
			if updated.Value.IsHardPaywall {
				said = append(said, fmt.Sprintf("Marked %s as a hard paywall: from its next build, apps add no close button to a screen without a way out.", label(updated.Value)))
			} else {
				said = append(said, fmt.Sprintf("%s is no longer a hard paywall: from its next build, apps show their own close button on a screen without a way out.", label(updated.Value)))
			}
		}
		return app.PrintItem(mode, updated, strings.Join(said, " "))
	}
	return cmd
}

// startBuild starts a build of the flow's current design.
func startBuild(ctx context.Context, app *cli.App, projectID string, flow paywalls.Flow) (cli.Object[paywalls.Build], error) {
	started, err := cli.Fetch[paywalls.Build](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.FlowsCreateBuildWithBody(ctx, projectID, flow.Id, paywalls.JSONContentType, strings.NewReader("{}"))
	})
	return started, cli.APIError(err, map[string]string{
		"flow_build_withdrawn": "Change the design and build again.",
		"permission_denied":    "You need permission to edit flows. Sign in with 'voidhash login' or check your key's permissions.",
	})
}

// buildAndWait starts a build and waits for it, saying so.
func buildAndWait(ctx context.Context, app *cli.App, projectID string, flow paywalls.Flow, timeout time.Duration) (cli.Object[paywalls.Build], error) {
	started, err := startBuild(ctx, app, projectID, flow)
	if err != nil {
		return started, err
	}
	app.Notef("Building %s of %s…", paywalls.BuildLabel(started.Value.Number), cli.Printable(label(flow)))
	return paywalls.WaitForBuild(ctx, app, projectID, started, timeout)
}

// requireReady fails with what to do about a build that did not get ready.
func requireReady(flow paywalls.Flow, build paywalls.Build) error {
	if build.IsWithdrawn {
		return cli.Failf("Build #%d was withdrawn and cannot be deployed.", build.Number).
			WithHint(fmt.Sprintf("Change the design and build again with 'voidhash flow build %s'.", flow.Slug))
	}
	switch build.Status {
	case "failed":
		return cli.Failf("Build #%d of %s failed: %s", build.Number, label(flow), paywalls.DescribeFailure(build)).
			WithHint(fmt.Sprintf("Fix the design in Studio with 'voidhash open flow %s', then rebuild.", flow.Slug))
	case "building":
		return cli.Failf("Build #%d of %s is still building.", build.Number, label(flow)).
			WithHint(fmt.Sprintf("When ready, run 'voidhash flow deploy %s --build %d'.", flow.Slug, build.Number))
	}
	return nil
}

// newBuild creates `voidhash flow build <flow> [--wait] [--timeout <seconds>]`.
func newBuild(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "build",
		Short: "Build the flow's current design without deploying it.",
		Long:  "Build the current design without deploying it. You need permission to edit flows. Use --wait to see the result: errors, warnings and what the flow does, such as what it sells and the permissions it asks for.",
		Example: `voidhash flow build pro --wait
voidhash flow build pro -q`,
	}
	cli.SetArgs(cmd, flowArg)
	wait := cmd.Flags().Bool("wait", false, "Wait until the build is ready or failed")
	timeout := addTimeoutFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if err := checkTimeout(*timeout); err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := paywalls.RequireFlow(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash flow build <flow>")
		if err != nil {
			return err
		}
		flow := found.Value
		var build cli.Object[paywalls.Build]
		if *wait {
			if build, err = buildAndWait(ctx, app, target.Project.Id, flow, time.Duration(*timeout)*time.Second); err != nil {
				return err
			}
			if err := requireReady(flow, build.Value); err != nil {
				return err
			}
		} else if build, err = startBuild(ctx, app, target.Project.Id, flow); err != nil {
			return err
		}
		number := build.Value.Number
		if build.Value.Status == "building" {
			return app.PrintItem(mode, build, fmt.Sprintf("Started %s of %s. When ready, run 'voidhash flow deploy %s --build %d'.",
				paywalls.BuildLabel(number), label(flow), flow.Slug, number))
		}
		if note := paywalls.CapabilitiesNote(build.Value); note != "" {
			app.Notef("%s", note)
		}
		for _, warning := range paywalls.BuildWarnings(build.Value) {
			app.Warnf("%s", warning)
		}
		for _, warning := range paywalls.MissingTranslationWarnings(build.Value) {
			app.Warnf("%s", warning)
		}
		return app.PrintItem(mode, build, fmt.Sprintf("Build #%d of %s is ready. Run 'voidhash flow deploy %s --build %d' to deploy it.",
			number, label(flow), flow.Slug, number))
	}
	return cmd
}

// newDeploy creates `voidhash flow deploy <flow> [--build <number|id>] [--env production|test] [--timeout <seconds>] [--yes]`.
func newDeploy(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "deploy",
		Short: "Deploy a new or existing build.",
		Long: `Build the current design and deploy it where the flow is shown. Use --build to deploy an existing build or roll back.

By default, test and production both get the build and test follows production. Use --env test to deploy only to apps using a test key. Use --env production to keep a separate test build in place.

If a location shows the flow, deploying to production asks for confirmation. In that case, pass --yes without a terminal or the command stops before building.

Before deploying, the command lists what the flow does: what it sells, the links it opens, the permissions it asks for, and what it sends.

Warnings about the design, store products, store connections or translations do not block deployment. People can't buy a product in a store it isn't set up in, and an iOS app doesn't show a flow when the App Store has none of its products. Untranslated text uses the flow's default language.

Experiment arms with their own builds keep them. Use 'voidhash experiment deploy-arm' to change an arm's build.`,
		Example: `voidhash flow deploy pro --env test
voidhash flow deploy pro --build 3 --env production --yes
voidhash flow deploy pro --build 2 --yes`,
	}
	cli.SetArgs(cmd, flowArg)
	buildFlag := cmd.Flags().String("build", "", "Deploy this existing build, by `number` or id, such as an older one to roll back (default: build the current design)")
	env := cli.AddChoiceFlag(cmd, "env", "", []string{"production", "test"}, "", "Deploy to this environment only: production (end users) or test (apps using a test key) (default: both)")
	timeout := addTimeoutFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if err := checkTimeout(*timeout); err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id
		found, err := paywalls.RequireFlow(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash flow deploy <flow> [--build <number>]")
		if err != nil {
			return err
		}
		flow := found.Value
		builds, err := paywalls.ListBuilds(ctx, app, projectID, flow.Id)
		if err != nil {
			return err
		}
		allLocations, err := paywalls.ListLocations(ctx, app, projectID)
		if err != nil {
			return err
		}
		locations := paywalls.LocationsShowing(allLocations.Items, flow)
		shownAt := paywalls.LocationNames(locations, "")
		// A deploy to test reaches no end user, so it needs no confirmation.
		asks := len(locations) > 0 && *env != "test"
		// Without a terminal to confirm in, say so before building anything.
		if asks && !*yes && !app.IsInteractive() {
			return cli.Usagef("Deploying %s changes what end users see at %s.", label(flow), shownAt).
				WithHint("There is no terminal to ask in; pass --yes to deploy without asking.")
		}
		before, wasLive := paywalls.DeployedBuild(builds.Items)
		isLiveThere := func(build paywalls.Build) bool { return build.IsDeployed && build.IsDeployedInTest }
		where := ""
		switch *env {
		case "test":
			before, wasLive = paywalls.TestBuild(builds.Items)
			isLiveThere = func(build paywalls.Build) bool { return build.IsDeployedInTest }
			where = " to test"
		case "production":
			isLiveThere = func(build paywalls.Build) bool { return build.IsDeployed }
			where = " to production"
		}
		wait := time.Duration(*timeout) * time.Second
		var chosen cli.Object[paywalls.Build]
		if *buildFlag == "" {
			chosen, err = buildAndWait(ctx, app, projectID, flow, wait)
		} else if index := paywalls.FindBuild(builds.Items, *buildFlag); index >= 0 {
			chosen, err = paywalls.WaitForBuild(ctx, app, projectID, builds.Object(index), wait)
		} else {
			err = &cli.UserError{
				Message:  fmt.Sprintf("%s has no build %s.", label(flow), *buildFlag),
				Hint:     fmt.Sprintf("'voidhash flow view %s' lists its recent builds.", flow.Slug),
				ExitCode: cli.ExitNotFound,
			}
		}
		if err != nil {
			return err
		}
		ready := chosen.Value
		if err := requireReady(flow, ready); err != nil {
			return err
		}
		if isLiveThere(ready) {
			return app.PrintItem(mode, chosen, fmt.Sprintf("Build #%d of %s is already live%s; nothing changed.", ready.Number, label(flow), strings.Replace(where, " to ", " in ", 1)))
		}

		replacing := "its first live build"
		if wasLive {
			replacing = "replacing " + paywalls.BuildLabel(before.Number)
			if before.Number > ready.Number {
				replacing = "rolling back from " + paywalls.BuildLabel(before.Number)
			}
		}
		if note := paywalls.CapabilitiesNote(ready); note != "" {
			app.Notef("%s", note)
		}
		for _, warning := range paywalls.BuildWarnings(ready) {
			app.Warnf("%s", warning)
		}
		for _, warning := range paywalls.MissingTranslationWarnings(ready) {
			app.Warnf("%s", warning)
		}
		if wasLive {
			if note := paywalls.TextSizeNote(ready, before, flow.Slug); note != "" {
				app.Notef("%s", note)
			}
		}
		if asks {
			if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Deploy %s of %s%s in %s, %s? End users at %s see it on their next visit.",
				paywalls.BuildLabel(ready.Number), label(flow), where, target.Label(), replacing, shownAt)); err != nil {
				return err
			}
		}
		// A deploy to one environment is an operation of its own, so a server
		// that cannot make one refuses it instead of deploying to both. A deploy
		// to production that leaves test following production (test follows it
		// now, or has this very build) is the deploy to both, which every server
		// runs, also an older one.
		testBuild, testHasOwn := paywalls.TestBuild(builds.Items)
		testHasOwn = testHasOwn && !testBuild.IsDeployed && testBuild.ID != ready.ID
		toBoth := *env == "" || (*env == "production" && !testHasOwn)
		deployed, err := cli.Fetch[paywalls.Build](ctx, app, func(c *api.Client) (*http.Response, error) {
			if toBoth {
				return c.FlowsDeployBuild(ctx, projectID, flow.Id, ready.ID)
			}
			return c.FlowsSetEnvironment(ctx, projectID, flow.Id, api.LocationEnvironment(*env),
				api.FlowsSetEnvironmentJSONRequestBody{BuildId: ready.ID})
		})
		if err != nil && !toBoth && environmentDeployUnavailable(err) {
			message := "The server runs an older version that can't deploy to test alone, so nothing was deployed."
			if *env == "production" {
				message = "The server runs an older version that can't deploy to production while test has a build of its own, so nothing was deployed."
			}
			return &cli.UserError{Message: message, Hint: "Deploy again once the server runs a version that deploys to one environment."}
		}
		if err != nil {
			return cli.APIError(err, map[string]string{
				"flow_interface_mismatch": fmt.Sprintf("Update the design to match the location with 'voidhash open flow %s', then deploy again without --build.", flow.Slug),
				"flow_build_withdrawn":    fmt.Sprintf("Change the design and build again with 'voidhash flow build %s'.", flow.Slug),
			})
		}
		reach := fmt.Sprintf("No location shows it yet: 'voidhash location show <location> %s'.", flow.Slug)
		switch {
		case *env == "test":
			reach = fmt.Sprintf("Only apps using a test key get this build. To deploy it to production, run 'voidhash flow deploy %s --build %d --env production'.",
				flow.Slug, deployed.Value.Number)
		case len(locations) > 0:
			reach = "Live at " + shownAt + "."
		}
		if *env == "production" && !deployed.Value.IsDeployedInTest {
			reach += " Apps using a test key keep the build deployed to test."
		}
		for _, note := range paywalls.TestArmsNotes(deployed.Value, *env) {
			reach += "\n" + note
		}
		return app.PrintItem(mode, deployed, fmt.Sprintf("Deployed %s of %s%s, %s.\n%s",
			paywalls.BuildLabel(deployed.Value.Number), label(flow), where, replacing, reach))
	}
	return cmd
}

// environmentDeployUnavailable says whether a deploy to one environment was
// refused because the server has no such operation: a 404 or 405 that names
// none of the flow's own not-found codes.
func environmentDeployUnavailable(err error) bool {
	status := cli.APIErrorStatus(err)
	if status != http.StatusNotFound && status != http.StatusMethodNotAllowed {
		return false
	}
	switch cli.APIErrorCode(err) {
	case "flow_not_found", "flow_build_not_found", "project_not_found":
		return false
	}
	return true
}

// newArchive creates `voidhash flow archive|unarchive <flow>`.
func newArchive(app *cli.App, archive bool) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "unarchive",
		Short:   "Restore an archived flow.",
		Example: "voidhash flow unarchive welcome",
	}
	if archive {
		cmd.Use = "archive"
		cmd.Short = "Archive a flow."
		cmd.Long = "Archive a flow without changing where it appears. Restore it with 'voidhash flow unarchive'."
		cmd.Example = "voidhash flow archive welcome"
	}
	verb := cmd.Use
	cli.SetArgs(cmd, flowArg)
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
		found, err := paywalls.RequireFlow(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash flow "+verb+" <flow>")
		if err != nil {
			return err
		}
		if found.Value.IsArchived == archive {
			already := "not"
			if archive {
				already = "already"
			}
			return app.PrintItem(mode, found, fmt.Sprintf("%s is %s archived; nothing changed.", label(found.Value), already))
		}
		updated, err := cli.Fetch[paywalls.Flow](ctx, app, func(c *api.Client) (*http.Response, error) {
			if archive {
				return c.FlowsArchive(ctx, target.Project.Id, found.Value.Id)
			}
			return c.FlowsUnarchive(ctx, target.Project.Id, found.Value.Id)
		})
		if err != nil {
			return err
		}
		if archive {
			return app.PrintItem(mode, updated, fmt.Sprintf("Archived %s. Locations that show it keep showing its live build.", label(updated.Value)))
		}
		return app.PrintItem(mode, updated, fmt.Sprintf("Restored %s from the archive.", label(updated.Value)))
	}
	return cmd
}

// newDelete creates `voidhash flow delete <flow> [--yes]`.
func newDelete(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "delete",
		Short: "Delete an unused flow and its builds.",
		Long:  "Permanently delete a flow and its builds. If any locations, rules, pins or experiments use the flow, the command lists them and stops. Use --yes to skip confirmation.",
		Example: `voidhash flow delete summer-sale
voidhash flow delete summer-sale --yes`,
	}
	cli.SetArgs(cmd, flowArg)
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
		found, err := paywalls.RequireFlow(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash flow delete <flow> --yes")
		if err != nil {
			return err
		}
		flow := found.Value
		inUseHint := fmt.Sprintf("Remove the flow from the listed locations, rules, pins or experiments first. To keep it in use, run 'voidhash flow archive %s'.", flow.Slug)
		// Said before asking, so nobody agrees to a deletion that cannot happen.
		uses, err := cli.ListAll[api.FlowUseJsonEncoding](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.FlowsListUses(ctx, projectID, flow.Id, &api.FlowsListUsesParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return err
		}
		if len(uses.Items) > 0 {
			places := make([]string, len(uses.Items))
			for i, use := range uses.Items {
				places[i] = "  " + use.Description
			}
			return cli.Failf("%s cannot be deleted while it is in use:\n%s", label(flow), strings.Join(places, "\n")).WithHint(inUseHint)
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Delete %s and its builds from %s? Its design can no longer be opened. This cannot be undone.", label(flow), target.Label())); err != nil {
			return err
		}
		// The server checks again, for a use added meanwhile, and its message names each place.
		if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.FlowsDelete(ctx, projectID, flow.Id)
		}); err != nil {
			return cli.APIError(err, map[string]string{"flow_in_use": inUseHint})
		}
		return app.PrintItem(mode, found, "Deleted "+label(flow)+".")
	}
	return cmd
}
