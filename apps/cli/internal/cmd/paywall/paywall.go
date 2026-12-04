// Package paywall holds `voidhash paywall`: paywalls and onboarding flows,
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

// New creates `voidhash paywall`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "paywall",
		Aliases: []string{"paywalls"},
		Short:   "Paywalls and onboarding flows: create, build, deploy, archive and delete them.",
		Long: `Paywalls and onboarding flows: list and view them, create and duplicate them, build and deploy their designs, archive and delete them.

A paywall is designed in the dashboard. A build is a snapshot of that design; deploying a build makes it what end users see at every location that shows the paywall ('voidhash location'). Withdrawing a bad build stops it being served anywhere until it is restored.`,
	}
	cmd.AddCommand(newList(app), newView(app), newCreate(app), newDuplicate(app), newEdit(app), newBuild(app), newDeploy(app),
		newWithdraw(app, true), newWithdraw(app, false), newArchive(app, true), newArchive(app, false), newDelete(app), newTemplate(app))
	return cmd
}

var paywallArg = cli.Arg{Name: "paywall", Help: "The paywall's slug, name or id", Optional: true}

func label(paywall paywalls.Paywall) string { return paywalls.PaywallKind.Label(paywall) }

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

// newList creates `voidhash paywall list [--archived]`.
func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List the project's paywalls with what is live and where each is shown.",
		Long:  "List the project's paywalls with the build end users see, a newer build that is not live, and the locations that show each paywall.",
		Example: `voidhash paywall list
voidhash paywall list --archived -q`,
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
		all, err := paywalls.ListPaywalls(ctx, app, projectID)
		if err != nil {
			return err
		}
		listed := all.Filter(func(paywall paywalls.Paywall) bool { return paywall.IsArchived == *archived })
		switch mode {
		case cli.JSON:
			return app.PrintJSON(listed)
		case cli.Quiet:
			app.PrintIDs(listed)
			return nil
		}

		// Only people see what is live and where, so only they wait for it.
		type row struct {
			paywall paywalls.Paywall
			builds  []paywalls.Build
		}
		rows, err := cli.Each(ctx, listed.Items, 8, func(ctx context.Context, paywall paywalls.Paywall) (row, error) {
			builds, err := paywalls.ListBuilds(ctx, app, projectID, paywall.Id)
			return row{paywall: paywall, builds: builds.Items}, err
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
		empty := "No paywalls yet. Create one with 'voidhash paywall create'."
		if *archived {
			empty = "No archived paywalls."
		}
		cli.PrintTable(app, []cli.Column[row]{
			{Header: "NAME", Cell: func(r row) string { return r.paywall.Name }},
			{Header: "SLUG", Cell: func(r row) string { return r.paywall.Slug }},
			{Header: "KIND", Cell: func(r row) string { return paywalls.KindLabel(r.paywall) }},
			{Header: "LIVE", Cell: func(r row) string { return liveLabel(app, r.builds) }},
			{Header: "NEWER", Cell: func(r row) string {
				if newer := newerLabel(r.builds); newer != "" {
					return newer
				}
				return "-"
			}},
			{Header: "SHOWN AT", Cell: func(r row) string {
				return paywalls.LocationNames(paywalls.LocationsShowing(locations.Items, r.paywall), "-")
			}},
			{Header: "ID", Cell: func(r row) string { return r.paywall.Id }},
		}, rows, empty)
		return nil
	}
	return cmd
}

// newView creates `voidhash paywall view <paywall>`.
func newView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "view",
		Short: "Show a paywall: the build end users see, newer builds, and where it is shown.",
		Long:  "Show a paywall: the build end users see, newer builds, and where it is shown. With --json the paywall is printed with its recent builds and the locations showing it added as builds and shownAt.",
		Example: `voidhash paywall view pro
voidhash paywall view "Summer sale" --json`,
	}
	cli.SetArgs(cmd, paywallArg)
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
		found, err := paywalls.RequirePaywall(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash paywall view <paywall>")
		if err != nil {
			return err
		}
		if mode == cli.Quiet {
			app.PrintIDs(found)
			return nil
		}
		paywall := found.Value
		builds, err := paywalls.ListBuilds(ctx, app, projectID, paywall.Id)
		if err != nil {
			return err
		}
		locations, err := paywalls.ListLocations(ctx, app, projectID)
		if err != nil {
			return err
		}
		shownAt := locations.Filter(func(location paywalls.Location) bool { return paywalls.Shows(location, paywall) })
		if mode == cli.JSON {
			return app.PrintJSON(paywalls.ExtendObject(found.Raw,
				paywalls.Member{Key: "builds", Value: builds.RawJSON()},
				paywalls.Member{Key: "shownAt", Value: shownAt.RawJSON()},
			))
		}
		kind := paywalls.KindLabel(paywall)
		if paywall.IsHardPaywall {
			kind += ", hard paywall (can't be closed)"
		}
		if paywall.IsArchived {
			kind += ", archived"
		}
		fields := []cli.Field{
			{Label: "Kind", Value: kind},
			{Label: "Live", Value: liveLabel(app, builds.Items)},
		}
		if newer := newerLabel(builds.Items); newer != "" {
			fields = append(fields, cli.Field{Label: "Newer", Value: newer})
		}
		recent := fmt.Sprintf("none; build and deploy it with 'voidhash paywall deploy %s'", paywall.Slug)
		if len(builds.Items) > 0 {
			var lines []string
			for _, build := range builds.Items[:min(5, len(builds.Items))] {
				lines = append(lines, fmt.Sprintf("#%d  %s  %s", build.Number, paywalls.BuildStatus(build), app.FormatTimeAgo(build.CreatedAt)))
			}
			recent = strings.Join(lines, "\n")
		}
		fields = append(fields,
			cli.Field{Label: "Shown at", Value: paywalls.LocationNames(shownAt.Items,
				fmt.Sprintf("no location; show it with 'voidhash location show <location> %s'", paywall.Slug))},
			cli.Field{Label: "Builds", Value: recent},
			cli.Field{Label: "ID", Value: paywall.Id},
		)
		settings, err := app.Config()
		if err != nil {
			return err
		}
		if address, ok := cli.DashboardURL(settings.WebURL, target, "paywalls/"+paywall.Id); ok {
			fields = append(fields, cli.Field{Label: "Dashboard", Value: address})
		}
		app.Println(cli.Printable(label(paywall)) + "\n" + cli.FormatFields(fields))
		return nil
	}
	return cmd
}

const createUsage = "voidhash paywall create --name <name> [--slug <slug>] [--kind onboarding] [--template <template> --product <template product>=<product> --link <link>=<address>]"

// newCreate creates `voidhash paywall create [--name] [--slug] [--kind]`.
func newCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create a paywall or onboarding flow, empty or from a template.",
		Long: `Create a paywall or onboarding flow, empty or starting as a template's design ('voidhash paywall template list'). It is designed in the dashboard, and nobody sees it until it is deployed and a location shows it.

A template that sells products or opens links is made ready to build: --product names the project's product (its slug or id) the design sells in place of each of the template's products, and --link the address of each page it links to, such as your Terms of Use. A template product the project has a product of the same slug for sells that one. What is missing is asked for on a terminal; without one, the command fails with exit code 2, naming every flag still needed and the project's products, and creates nothing.`,
		Example: `voidhash paywall create --name "Summer sale"
voidhash paywall create --name "Summer sale" --template plan-picker \
  --product pro_yearly=pro-annual --product pro_monthly=pro-monthly \
  --link terms-of-use=https://example.com/terms --link privacy-policy=https://example.com/privacy
voidhash paywall create --name Welcome --slug welcome --kind onboarding`,
	}
	name := cmd.Flags().String("name", "", "What people see, such as Summer sale")
	slug := cmd.Flags().String("slug", "", "How analytics name it (default: made from the name); it cannot change later")
	kind := cli.AddChoiceFlag(cmd, "kind", "", []string{"paywall", "onboarding"}, "paywall", "A paywall (the default, or the template's purpose), or onboarding, a flow of screens")
	template := cmd.Flags().String("template", "", "A `template` whose design it starts as, such as plan-picker; 'voidhash paywall template list' lists them")
	productFlags := cmd.Flags().StringArray("product", nil, "With --template, the project's product to sell in place of one of the template's, as `template-product=product`")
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
		paywallName, err := app.RequireText(ctx, *name, cli.TextPrompt{What: "--name", Message: "Name, as people see it", Usage: createUsage})
		if err != nil {
			return err
		}
		paywallSlug := *slug
		if paywallSlug == "" {
			paywallSlug = paywalls.SlugFrom(paywallName)
			if app.IsInteractive() {
				if paywallSlug, err = app.RequireText(ctx, "", cli.TextPrompt{
					What: "--slug", Message: "Slug, as analytics name it (it cannot change later)", Usage: createUsage, Initial: paywallSlug,
				}); err != nil {
					return err
				}
			}
		}
		if *template == "" && (len(*productFlags) > 0 || len(*linkFlags) > 0) {
			return cli.Usagef("--product and --link choose what a template sells and links to; pass --template too.")
		}
		body := api.CreatePaywallBodyJsonEncoding{Name: paywallName, Slug: paywallSlug}
		// With a template, the purpose is the template's unless --kind names one.
		if *template == "" || cmd.Flags().Changed("kind") {
			paywallKind := api.PaywallKind(*kind)
			body.Kind = &paywallKind
		}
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
				if len(choices.Products) > 0 {
					body.TemplateProducts = &choices.Products
				}
				if len(choices.Links) > 0 {
					body.TemplateLinks = &choices.Links
				}
			}
		}
		created, err := cli.Fetch[paywalls.Paywall](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PaywallsCreate(ctx, target.Project.Id, body)
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"paywall_slug_taken":              fmt.Sprintf("Choose another --slug; 'voidhash paywall view %s' shows the paywall that has it.", paywallSlug),
				"paywall_template_not_found":      "'voidhash paywall template list' lists the templates and their purposes.",
				"paywall_template_choice_invalid": "'voidhash product list' lists the project's products; a link's address is a web page's, such as https://example.com/terms.",
			})
		}
		made := created.Value
		start := "It is empty, and nobody sees it yet."
		if *template != "" {
			start = fmt.Sprintf("It starts as the %s template's design, and nobody sees it yet.", *template)
		}
		design := fmt.Sprintf("  Design it in the dashboard: 'voidhash open paywall %s'", made.Slug)
		if *template != "" {
			design = fmt.Sprintf("  Make it yours in the dashboard: 'voidhash open paywall %s'", made.Slug)
		}
		lines := []string{
			fmt.Sprintf("Created %s %s. %s", strings.ToLower(paywalls.KindLabel(made)), label(made), start),
			"Next:",
			design,
		}
		lines = append(lines,
			fmt.Sprintf("  Make the design live: 'voidhash paywall deploy %s'", made.Slug),
			fmt.Sprintf("  Show it in your app: 'voidhash location show <location> %s'", made.Slug),
		)
		return app.PrintItem(mode, created, strings.Join(lines, "\n"))
	}
	return cmd
}

// newDuplicate creates `voidhash paywall duplicate <paywall> [--name <name>] [--slug <slug>]`.
func newDuplicate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "duplicate",
		Short: "Copy a paywall's design into a new paywall.",
		Long:  "Copy a paywall's current design into a new paywall of the same project, to try a variation without touching the original. The copy is made for the same locations and uses the same images, fonts, components and products. It has no builds and no location shows it, so nobody sees it until it is deployed and shown. It is named after the paywall with \"copy\" and a free slug unless --name and --slug say otherwise.",
		Example: `voidhash paywall duplicate summer-sale
voidhash paywall duplicate summer-sale --name "Summer sale B" --slug summer-sale-b`,
	}
	cli.SetArgs(cmd, paywallArg)
	name := cmd.Flags().String("name", "", "The copy's name (default: the paywall's name followed by \"copy\")")
	slug := cmd.Flags().String("slug", "", "The copy's slug, which cannot change later (default: the paywall's slug followed by -copy)")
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
		found, err := paywalls.RequirePaywall(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash paywall duplicate <paywall>")
		if err != nil {
			return err
		}
		body := api.DuplicatePaywallBodyJsonEncoding{}
		if *name != "" {
			body.Name = name
		}
		if *slug != "" {
			body.Slug = slug
		}
		copied, err := cli.Fetch[paywalls.Paywall](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PaywallsDuplicate(ctx, target.Project.Id, found.Value.Id, body)
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"paywall_slug_taken": "Choose another --slug, or leave it out to get a free one.",
			})
		}
		made := copied.Value
		return app.PrintItem(mode, copied, strings.Join([]string{
			fmt.Sprintf("Duplicated %s as %s. The copy is made for the same locations, and nobody sees it yet.", label(found.Value), label(made)),
			"Next:",
			fmt.Sprintf("  Change it in the dashboard: 'voidhash open paywall %s'", made.Slug),
			fmt.Sprintf("  Make the design live: 'voidhash paywall deploy %s'", made.Slug),
			fmt.Sprintf("  Show it in your app: 'voidhash location show <location> %s'", made.Slug),
		}, "\n"))
	}
	return cmd
}

// newEdit creates `voidhash paywall edit <paywall> [--name <name>] [--hard-paywall[=false]]`.
func newEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Rename a paywall, or mark it as one that can't be closed.",
		Long: `Rename a paywall, or mark it as a hard paywall that keeps people until they buy. Its slug cannot change; its design changes in the dashboard.

Apps show their own close button on a screen of the design that gives people no way to leave without buying (SDK versions from 0.5.0 on; older ones keep them there on iPhone and iPad). --hard-paywall marks the paywall as meant to keep them, so apps add none, and --hard-paywall=false lets apps add one again. The change applies to the paywall's next build: deploy it with 'voidhash paywall deploy'.`,
		Example: `voidhash paywall edit summer-sale --name "Summer sale 2027"
voidhash paywall edit pro --hard-paywall`,
	}
	cli.SetArgs(cmd, paywallArg)
	name := cmd.Flags().String("name", "", "Its new name")
	hardPaywall := cmd.Flags().Bool("hard-paywall", false, "Mark it as meant to keep people until they buy, so apps add no close button; =false lets apps add one")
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
		const usage = "voidhash paywall edit <paywall> --name <name> | --hard-paywall[=false]"
		found, err := paywalls.RequirePaywall(ctx, app, target.Project.Id, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		paywall := found.Value
		changesHard := cmd.Flags().Changed("hard-paywall")
		newName := *name
		// Asked for only when nothing else is to change.
		if newName == "" && !changesHard {
			if newName, err = app.RequireText(ctx, *name, cli.TextPrompt{What: "--name", Message: "Name", Usage: usage, Initial: paywall.Name}); err != nil {
				return err
			}
		}
		// Only what changes is sent: a field left out keeps its value.
		body := map[string]any{}
		if newName != "" && newName != paywall.Name {
			body["name"] = newName
		}
		if changesHard && *hardPaywall != paywall.IsHardPaywall {
			body["isHardPaywall"] = *hardPaywall
		}
		if len(body) == 0 {
			return app.PrintItem(mode, found, "Nothing changed.")
		}
		updated, err := cli.Fetch[paywalls.Paywall](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PaywallsUpdateWithBody(ctx, target.Project.Id, paywall.Id, paywalls.JSONContentType, paywalls.JSONBody(body))
		})
		if err != nil {
			return err
		}
		var said []string
		if _, renamed := body["name"]; renamed {
			said = append(said, fmt.Sprintf("Renamed %s to %s.", paywall.Name, label(updated.Value)))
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

// startBuild starts a build of the paywall's current design.
func startBuild(ctx context.Context, app *cli.App, projectID string, paywall paywalls.Paywall) (cli.Object[paywalls.Build], error) {
	started, err := cli.Fetch[paywalls.Build](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.PaywallsCreateBuildWithBody(ctx, projectID, paywall.Id, paywalls.JSONContentType, strings.NewReader("{}"))
	})
	return started, cli.APIError(err, map[string]string{
		"permission_denied": "Building takes permission to edit paywalls: use a key that has it, or sign in as yourself with 'voidhash login'.",
	})
}

// buildAndWait starts a build and waits for it, saying so.
func buildAndWait(ctx context.Context, app *cli.App, projectID string, paywall paywalls.Paywall, timeout time.Duration) (cli.Object[paywalls.Build], error) {
	started, err := startBuild(ctx, app, projectID, paywall)
	if err != nil {
		return started, err
	}
	app.Notef("Building %s of %s…", paywalls.BuildLabel(started.Value.Number), cli.Printable(label(paywall)))
	return paywalls.WaitForBuild(ctx, app, projectID, started, timeout)
}

// requireReady fails with what to do about a build that did not get ready.
func requireReady(paywall paywalls.Paywall, build paywalls.Build) error {
	switch build.Status {
	case "failed":
		return cli.Failf("Build #%d of %s failed: %s", build.Number, label(paywall), paywalls.DescribeFailure(build)).
			WithHint(fmt.Sprintf("Fix the design in the dashboard ('voidhash open paywall %s'), then build again.", paywall.Slug))
	case "building":
		return cli.Failf("Build #%d of %s is still building.", build.Number, label(paywall)).
			WithHint(fmt.Sprintf("Deploy it once it is ready: 'voidhash paywall deploy %s --build %d'.", paywall.Slug, build.Number))
	}
	return nil
}

// newBuild creates `voidhash paywall build <paywall> [--wait] [--timeout <seconds>]`.
func newBuild(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "build",
		Short: "Build the paywall's current design without deploying it.",
		Long:  "Build the paywall's current design without deploying it. --wait waits for the result, shows why a build failed, and warns of what a build never fails on: a screen an end user cannot leave without buying (where apps show their own close button, unless the paywall is a hard paywall), a product the project cannot sell in the App Store or Google Play where it sells, no working store connection, and a language whose texts have no translation. Starting a build needs you signed in as yourself; a project key cannot.",
		Example: `voidhash paywall build pro --wait
voidhash paywall build pro -q`,
	}
	cli.SetArgs(cmd, paywallArg)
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
		found, err := paywalls.RequirePaywall(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash paywall build <paywall>")
		if err != nil {
			return err
		}
		paywall := found.Value
		var build cli.Object[paywalls.Build]
		if *wait {
			if build, err = buildAndWait(ctx, app, target.Project.Id, paywall, time.Duration(*timeout)*time.Second); err != nil {
				return err
			}
			if err := requireReady(paywall, build.Value); err != nil {
				return err
			}
		} else if build, err = startBuild(ctx, app, target.Project.Id, paywall); err != nil {
			return err
		}
		number := build.Value.Number
		if build.Value.Status == "building" {
			return app.PrintItem(mode, build, fmt.Sprintf("Started %s of %s. Deploy it once it is ready: 'voidhash paywall deploy %s --build %d'.",
				paywalls.BuildLabel(number), label(paywall), paywall.Slug, number))
		}
		for _, warning := range paywalls.BuildWarnings(build.Value) {
			app.Warnf("%s", warning)
		}
		for _, warning := range paywalls.MissingTranslationWarnings(build.Value) {
			app.Warnf("%s", warning)
		}
		return app.PrintItem(mode, build, fmt.Sprintf("Build #%d of %s is ready. Make it live: 'voidhash paywall deploy %s --build %d'.",
			number, label(paywall), paywall.Slug, number))
	}
	return cmd
}

// newDeploy creates `voidhash paywall deploy <paywall> [--build <number|id>] [--env production|test] [--timeout <seconds>] [--yes]`.
func newDeploy(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "deploy",
		Short: "Make a paywall's design live at every location that shows it.",
		Long: `Make a paywall's design live: build it, wait for the build, and deploy it to every location that shows the paywall. --build deploys an existing build instead, such as an older one to roll back.

--env test deploys to test only: apps using a test key get the build, and end users keep what they see. Try it on a device, then deploy the same build with --env production. --env production leaves a build test has of its own in place. Without --env the build goes to both, and test follows production again: from then on a deploy to production reaches apps using a test key too, until a build is deployed to test alone.

Asks first when a location shows the paywall and the deploy reaches production, because end users see the change on their next visit; --yes skips that. Without a terminal and without --yes, nothing is built.

Warns, and deploys anyway, when a screen of the design gives end users no way to leave without buying (SDK versions from 0.5.0 on show their own close button there, older ones keep end users on it on iPhone and iPad; 'voidhash paywall edit --hard-paywall' marks a paywall meant to keep them), when a product it sells has no App Store or Google Play product in a store the project sells through (the paywall is not shown to end users there; apps on SDK versions before 0.5 show it without a price), when the project has no working store connection, and when a language of the design has texts without a translation (end users reading it see the design's own language there).

An arm of a running or paused experiment keeps the build it started with; the result names each one. 'voidhash experiment deploy-arm' moves an arm to another build.`,
		Example: `voidhash paywall deploy pro --env test
voidhash paywall deploy pro --build 3 --env production --yes
voidhash paywall deploy pro --build 2 --yes`,
	}
	cli.SetArgs(cmd, paywallArg)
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
		found, err := paywalls.RequirePaywall(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash paywall deploy <paywall> [--build <number>]")
		if err != nil {
			return err
		}
		paywall := found.Value
		builds, err := paywalls.ListBuilds(ctx, app, projectID, paywall.Id)
		if err != nil {
			return err
		}
		allLocations, err := paywalls.ListLocations(ctx, app, projectID)
		if err != nil {
			return err
		}
		locations := paywalls.LocationsShowing(allLocations.Items, paywall)
		shownAt := paywalls.LocationNames(locations, "")
		// A deploy to test reaches no end user, so it needs no confirmation.
		asks := len(locations) > 0 && *env != "test"
		// Without a terminal to confirm in, say so before building anything.
		if asks && !*yes && !app.IsInteractive() {
			return cli.Usagef("Deploying %s changes what end users see at %s.", label(paywall), shownAt).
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
			chosen, err = buildAndWait(ctx, app, projectID, paywall, wait)
		} else if index := paywalls.FindBuild(builds.Items, *buildFlag); index >= 0 {
			chosen, err = paywalls.WaitForBuild(ctx, app, projectID, builds.Object(index), wait)
		} else {
			err = &cli.UserError{
				Message:  fmt.Sprintf("%s has no build %s.", label(paywall), *buildFlag),
				Hint:     fmt.Sprintf("'voidhash paywall view %s' lists its recent builds.", paywall.Slug),
				ExitCode: cli.ExitNotFound,
			}
		}
		if err != nil {
			return err
		}
		ready := chosen.Value
		if err := requireReady(paywall, ready); err != nil {
			return err
		}
		if isLiveThere(ready) {
			return app.PrintItem(mode, chosen, fmt.Sprintf("Build #%d of %s is already live%s; nothing changed.", ready.Number, label(paywall), strings.Replace(where, " to ", " in ", 1)))
		}

		replacing := "its first live build"
		if wasLive {
			replacing = "replacing " + paywalls.BuildLabel(before.Number)
			if before.Number > ready.Number {
				replacing = "rolling back from " + paywalls.BuildLabel(before.Number)
			}
		}
		for _, warning := range paywalls.BuildWarnings(ready) {
			app.Warnf("%s", warning)
		}
		for _, warning := range paywalls.MissingTranslationWarnings(ready) {
			app.Warnf("%s", warning)
		}
		if wasLive {
			if note := paywalls.TextSizeNote(ready, before, paywall.Slug); note != "" {
				app.Notef("%s", note)
			}
		}
		if asks {
			if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Deploy %s of %s%s in %s, %s? End users at %s see it on their next visit.",
				paywalls.BuildLabel(ready.Number), label(paywall), where, target.Label(), replacing, shownAt)); err != nil {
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
				return c.PaywallsDeployBuild(ctx, projectID, paywall.Id, ready.ID)
			}
			return c.PaywallsSetEnvironment(ctx, projectID, paywall.Id, api.PaywallLocationEnvironment(*env),
				api.PaywallsSetEnvironmentJSONRequestBody{BuildId: ready.ID})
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
				"paywall_build_components_unavailable": fmt.Sprintf("Update those components in the paywall ('voidhash open paywall %s'), then deploy again.", paywall.Slug),
				"paywall_build_withdrawn":              fmt.Sprintf("Deploy another build, or restore this one first: 'voidhash paywall restore %s --build %d'.", paywall.Slug, ready.Number),
			})
		}
		reach := fmt.Sprintf("No location shows it yet: 'voidhash location show <location> %s'.", paywall.Slug)
		switch {
		case *env == "test":
			reach = fmt.Sprintf("Only apps using a test key get it; end users keep what they see. Once it looks right: 'voidhash paywall deploy %s --build %d --env production'.",
				paywall.Slug, deployed.Value.Number)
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
			paywalls.BuildLabel(deployed.Value.Number), label(paywall), where, replacing, reach))
	}
	return cmd
}

// environmentDeployUnavailable says whether a deploy to one environment was
// refused because the server has no such operation: a 404 or 405 that names
// none of the paywall's own not-found codes.
func environmentDeployUnavailable(err error) bool {
	status := cli.APIErrorStatus(err)
	if status != http.StatusNotFound && status != http.StatusMethodNotAllowed {
		return false
	}
	switch cli.APIErrorCode(err) {
	case "paywall_not_found", "paywall_build_not_found", "project_not_found":
		return false
	}
	return true
}

// newArchive creates `voidhash paywall archive|unarchive <paywall>`.
func newArchive(app *cli.App, archive bool) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "unarchive",
		Short:   "Restore an archived paywall.",
		Example: "voidhash paywall unarchive welcome",
	}
	if archive {
		cmd.Use = "archive"
		cmd.Short = "Archive a paywall to tidy the list."
		cmd.Long = "Archive a paywall to tidy the list. Locations that show it keep showing its live build. 'voidhash paywall unarchive' restores it."
		cmd.Example = "voidhash paywall archive welcome"
	}
	verb := cmd.Use
	cli.SetArgs(cmd, paywallArg)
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
		found, err := paywalls.RequirePaywall(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash paywall "+verb+" <paywall>")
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
		updated, err := cli.Fetch[paywalls.Paywall](ctx, app, func(c *api.Client) (*http.Response, error) {
			if archive {
				return c.PaywallsArchive(ctx, target.Project.Id, found.Value.Id)
			}
			return c.PaywallsUnarchive(ctx, target.Project.Id, found.Value.Id)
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

// newDelete creates `voidhash paywall delete <paywall> [--yes]`.
func newDelete(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "delete",
		Short: "Delete a paywall nothing uses, and its builds.",
		Long:  "Delete a paywall and its builds; its design can no longer be opened. A paywall a location shows, a location's rule or pin names, or an A/B test places cannot be deleted, and the command lists where it is in use. This cannot be undone. Asks first; --yes skips that.",
		Example: `voidhash paywall delete summer-sale
voidhash paywall delete summer-sale --yes`,
	}
	cli.SetArgs(cmd, paywallArg)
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
		found, err := paywalls.RequirePaywall(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash paywall delete <paywall> --yes")
		if err != nil {
			return err
		}
		paywall := found.Value
		inUseHint := fmt.Sprintf("Change what those locations show ('voidhash location show', 'voidhash location clear', 'voidhash location rule', 'voidhash location unpin') or conclude the A/B tests first, or archive it instead: 'voidhash paywall archive %s'.", paywall.Slug)
		// Said before asking, so nobody agrees to a deletion that cannot happen.
		uses, err := cli.ListAll[api.PaywallUseJsonEncoding](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.PaywallsListUses(ctx, projectID, paywall.Id, &api.PaywallsListUsesParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return err
		}
		if len(uses.Items) > 0 {
			places := make([]string, len(uses.Items))
			for i, use := range uses.Items {
				places[i] = "  " + use.Description
			}
			return cli.Failf("%s cannot be deleted while it is in use:\n%s", label(paywall), strings.Join(places, "\n")).WithHint(inUseHint)
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Delete %s and its builds from %s? Its design can no longer be opened. This cannot be undone.", label(paywall), target.Label())); err != nil {
			return err
		}
		// The server checks again, for a use added meanwhile, and its message names each place.
		if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PaywallsDelete(ctx, projectID, paywall.Id)
		}); err != nil {
			return cli.APIError(err, map[string]string{"paywall_in_use": inUseHint})
		}
		return app.PrintItem(mode, found, "Deleted "+label(paywall)+".")
	}
	return cmd
}
