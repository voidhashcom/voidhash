package ads

import (
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// newMeasurementReport creates `voidhash ads report measurement`.
func newMeasurementReport(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "measurement",
		Short: "What the platforms report beside what Voidhash measured, for one Pixel, app or website.",
		Long: `What the ad platforms report beside what Voidhash measured, for one Pixel, app or website, and what keeps the two from agreeing.

Platform actions are counted by the day of the ad and can include conversions the platform estimated. Optimization results are part of those actions. Measured people are counted by the day an ad brought them in. A "-" is a number that is not known, never zero.

The period is the last 28 complete days unless --last or --from says otherwise.`,
		Example: `voidhash ads report measurement --pixel-id 1234567890 --host shop.example.com --provider stripe
voidhash ads report measurement --scope "Shop" --last 14d --json`,
	}
	project := cli.AddProjectFlag(cmd)
	periodFlags := reports.AddPeriodFlags(cmd, "28d")
	saved := cmd.Flags().String("scope", "", "A saved scope (its name or id) instead of filters")
	scoped := addScopeFlags(cmd)
	flags := reportFlags{
		currency: cmd.Flags().String("currency", "", "ISO 4217 `code` money is reported in (default: the ad accounts' currency)"),
		timezone: cmd.Flags().String("timezone", "", "IANA time `zone` days are cut in (default: the ad accounts' time zone)"),
		asJSON:   cmd.Flags().Bool("json", false, "Print the API report as JSON, for scripts"),
	}
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id
		filters, err := scoped.filters(ctx, app, projectID)
		if err != nil {
			return err
		}
		if filters != nil && *saved != "" {
			return cli.Usagef("Pass --scope or filters, not both.")
		}
		today, err := flags.today(ctx, app, projectID)
		if err != nil {
			return err
		}
		period, err := periodFlags.Period(today)
		if err != nil {
			return err
		}
		body := reports.Body{"from": period.From, "to": period.To}
		body.Text("currency", *flags.currency).Text("timezone", *flags.timezone)
		if filters != nil {
			body["filters"] = filters
		}
		if *saved != "" {
			scopes, err := listScopes(ctx, app, projectID)
			if err != nil {
				return err
			}
			found, err := cli.FindItem(scopeKind, scopes.Items, *saved)
			if err != nil {
				return err
			}
			body["scopeId"] = found.Id
		}
		fetched, err := cli.Fetch[api.AdsMeasurementReport](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdsReportMeasurementWithBody(ctx, projectID, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		if *flags.asJSON {
			return app.PrintJSON(fetched)
		}
		printMeasurement(app, fetched.Value, period.Label)
		return nil
	}
	return cmd
}

func printMeasurement(app *cli.App, report api.AdsMeasurementReport, label string) {
	money := func(minor int) string { return reports.FormatMoney(float64(minor), report.Currency) }
	moneyOrDash := func(minor *int) string {
		if minor == nil {
			return "-"
		}
		return money(*minor)
	}
	countOrDash := func(count *float32) string {
		if count == nil {
			return "-"
		}
		return reports.FormatCount(float64(*count))
	}
	spaced := func(code string) string { return strings.ReplaceAll(code, "_", " ") }

	name := "Measurement"
	if report.Scope.Name != nil {
		name = *report.Scope.Name
	}
	app.Println(cli.Printable(fmt.Sprintf("%s, %s (%s to %s, %s):", name, label, report.From, report.To, report.Timezone)))
	app.Println("")
	roas := "- (spend and revenue do not cover the same thing)"
	if report.ReturnOnAdSpend != nil {
		ratio := float64(*report.ReturnOnAdSpend)
		roas = reports.FormatRoas(&ratio)
	}
	app.Println(cli.FormatFields([]cli.Field{
		{Label: "Scope", Value: spaced(report.Scope.Status)},
		{Label: "Spend", Value: fmt.Sprintf("%s in scope, %s outside, %s on ads not known, %s in all", money(report.Spend.Matched), money(report.Spend.Outside), money(report.Spend.Unknown), money(report.Spend.WholeAccount))},
		{Label: "ROAS", Value: roas},
	}))

	type action = struct {
		name, total, click, view, value string
	}
	actions := []action{}
	for _, reported := range report.PlatformReported.Actions {
		row := action{spaced(reported.Kind), reports.FormatCount(float64(reported.Count)), "-", "-", moneyOrDash(reported.Value)}
		for _, window := range reported.Windows {
			switch window.Window {
			case "7d_click":
				row.click = countOrDash(window.Count)
			case "1d_view":
				row.view = countOrDash(window.Count)
			}
		}
		actions = append(actions, row)
	}
	app.Println("\nReported by the ad platforms, by day of the ad:")
	cli.PrintTable(app, []cli.Column[action]{
		{Header: "ACTION", Cell: func(a action) string { return a.name }},
		{Header: "TOTAL", Cell: func(a action) string { return a.total }},
		{Header: "7-DAY CLICK", Cell: func(a action) string { return a.click }},
		{Header: "1-DAY VIEW", Cell: func(a action) string { return a.view }},
		{Header: "VALUE", Cell: func(a action) string { return a.value }},
	}, actions, "No actions reported.")
	for _, result := range report.PlatformReported.Results {
		kind := "an unknown goal"
		if result.Type != nil {
			kind = spaced(*result.Type)
		}
		app.Println(cli.Printable(fmt.Sprintf("Optimized for %s: %s results for %s, part of the actions above.", kind, countOrDash(result.Count), money(result.Spend))))
	}

	type measured struct {
		label string
		of    api.AdsMeasuredOutcomes
	}
	outcomes := func(first string) []cli.Column[measured] {
		return []cli.Column[measured]{
			{Header: first, Cell: func(m measured) string { return m.label }},
			{Header: "VISITS", Cell: func(m measured) string { return reports.FormatCount(float64(m.of.Visits)) }},
			{Header: "PEOPLE", Cell: func(m measured) string { return reports.FormatCount(float64(m.of.PeopleAcquired)) }},
			{Header: "PAYERS", Cell: func(m measured) string { return reports.FormatCount(float64(m.of.PayingPeople)) }},
			{Header: "REFUNDS", Cell: func(m measured) string { return money(m.of.Refunds) }},
			{Header: "NET REVENUE", Cell: func(m measured) string { return money(m.of.NetRevenue) }},
		}
	}
	app.Println("\nMeasured by Voidhash, by the day an ad brought each person in:")
	cli.PrintTable(app, outcomes("PEOPLE FROM"), []measured{
		{"ads in scope", report.Measured.Matched}, {"other ads", api.AdsMeasuredOutcomes(report.Measured.Outside)}, {"ads not known", api.AdsMeasuredOutcomes(report.Measured.Unknown)},
	}, "")
	app.Println("\nHow precisely their ad is known; each row is part of the one above:")
	cli.PrintTable(app, outcomes("KNOWN TO"), []measured{
		{"network", api.AdsMeasuredOutcomes(report.Matches.Network)}, {"campaign", api.AdsMeasuredOutcomes(report.Matches.Campaign)}, {"ad set", api.AdsMeasuredOutcomes(report.Matches.AdSet)}, {"ad", api.AdsMeasuredOutcomes(report.Matches.Ad)},
	}, "")

	if len(report.Gaps) > 0 {
		app.Println("\nMissing, as far as Voidhash saw it:")
		type gap = struct{ what, count string }
		gaps := []gap{}
		for _, found := range report.Gaps {
			count := "not known"
			if found.Count != nil {
				if found.Unit == "revenue" {
					count = money(*found.Count)
				} else {
					count = reports.FormatCount(float64(*found.Count)) + " " + found.Unit
				}
			}
			gaps = append(gaps, gap{spaced(found.Code), count})
		}
		cli.PrintTable(app, []cli.Column[gap]{
			{Header: "REASON", Cell: func(g gap) string { return g.what }},
			{Header: "AFFECTED", Cell: func(g gap) string { return g.count }},
		}, gaps, "")
	}
	if installs := report.Modeled.AppleInstalls; installs != nil {
		app.Notef("Apple reported %d installs without naming anyone; they are in no measured number.", *installs)
	}
	if report.Modeled.PlatformConversions == "included_not_separable" {
		app.Notef("The platforms' counts include conversions they estimated and do not say how many.")
	}
	for _, caveat := range report.Warnings {
		app.Notef("Note: %s", cli.Printable(caveat.Message))
	}
}
