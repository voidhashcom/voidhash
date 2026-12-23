package analytics

import (
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type reengagement struct {
	LinkID        *string `json:"linkId"`
	LinkName      *string `json:"linkName"`
	Network       *string `json:"network"`
	CampaignID    *string `json:"campaignId"`
	CampaignName  *string `json:"campaignName"`
	Opens         float64 `json:"opens"`
	People        float64 `json:"people"`
	TrialStarters float64 `json:"trialStarters"`
	PayingPeople  float64 `json:"payingPeople"`
	NetRevenue    float64 `json:"netRevenue"`
}

type reengagementReport struct {
	GroupBy     string         `json:"groupBy"`
	Currency    string         `json:"currency"`
	Timezone    string         `json:"timezone"`
	Environment string         `json:"environment"`
	From        string         `json:"from"`
	To          string         `json:"to"`
	Groups      []reengagement `json:"groups"`
	IsTruncated bool           `json:"isTruncated"`
	Totals      reengagement   `json:"totals"`
}

// newReengagement creates `voidhash analytics reengagement`.
func newReengagement(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "reengagement",
		Short: "Report what links and ads earned by bringing people back.",
		Long: `Report the people who already had the app and came back through a link or an ad, and the trials and purchases credited to it while its window ran.

The last link opened before a purchase gets it. Never add these to 'voidhash analytics acquisition': the same purchase may also count for the campaign that brought the person's install. 'voidhash ads attribution edit' sets how long a link is credited.`,
		Example: `voidhash analytics reengagement
voidhash analytics reengagement --by campaign --last 90d
voidhash analytics reengagement --from 2026-10-01 --to 2026-10-31 --json`,
	}
	project := cli.AddProjectFlag(cmd)
	periodFlags := reports.AddPeriodFlags(cmd, "30d")
	by := cli.AddChoiceFlag(cmd, "by", "", []string{"link", "campaign"}, "link", "What the rows are (default: link)")
	currency := cmd.Flags().String("currency", "", "ISO 4217 `code` money is reported in (default: USD)")
	timezone := cmd.Flags().String("timezone", "", "IANA time `zone` days are cut in, such as Europe/Prague (default: UTC)")
	environment := cli.AddChoiceFlag(cmd, "environment", "", []string{"production", "sandbox", "test"}, "", "Purchases revenue is read from (default: production)")
	asJSON := cmd.Flags().Bool("json", false, "Print the API report as JSON, for scripts")

	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		period, err := periodFlags.Period(reports.TodayIn(app.Now(), *timezone))
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		body := reports.Body{"from": period.From, "to": period.To, "groupBy": *by}
		body.Text("currency", *currency).Text("timezone", *timezone).Text("environment", *environment)
		fetched, err := cli.Fetch[reengagementReport](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AnalyticsReportReengagementWithBody(ctx, target.Project.Id, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(fetched)
		}
		report := fetched.Value
		money := func(amount float64) string { return reports.FormatMoney(amount, report.Currency) }
		app.Println(cli.Printable(fmt.Sprintf("People brought back %s (%s to %s, %s), by %s, %s revenue:",
			period.Label, report.From, report.To, report.Timezone, report.GroupBy, report.Environment)))
		app.Println("")
		cli.PrintTable(app, []cli.Column[reengagement]{
			{Header: strings.ToUpper(report.GroupBy), Cell: func(row reengagement) string {
				if report.GroupBy == "link" {
					if row.LinkID == nil {
						return "(ads with a link of their own)"
					}
					return firstOf("(deleted link)", row.LinkName)
				}
				return firstOf("(no campaign)", row.CampaignName, row.CampaignID)
			}},
			{Header: "OPENS", Cell: func(row reengagement) string { return reports.FormatCount(row.Opens) }},
			{Header: "PEOPLE", Cell: func(row reengagement) string { return reports.FormatCount(row.People) }},
			{Header: "TRIALS", Cell: func(row reengagement) string { return reports.FormatCount(row.TrialStarters) }},
			{Header: "PAYERS", Cell: func(row reengagement) string { return reports.FormatCount(row.PayingPeople) }},
			{Header: "NET REVENUE", Cell: func(row reengagement) string { return money(row.NetRevenue) }},
			{Header: "ID", Cell: func(row reengagement) string { return firstOf("-", row.LinkID, row.CampaignID) }},
		}, report.Groups, "No link brought anyone back in this period.")
		if len(report.Groups) > 0 {
			app.Println("\n" + cli.FormatFields([]cli.Field{{Label: "Total", Value: fmt.Sprintf("%s people, %s payers, %s net revenue",
				reports.FormatCount(report.Totals.People), reports.FormatCount(report.Totals.PayingPeople), money(report.Totals.NetRevenue))}}))
		}
		if report.IsTruncated {
			app.Notef("Only the first %d rows are listed. The total counts every one.", len(report.Groups))
		}
		return nil
	}
	return cmd
}
