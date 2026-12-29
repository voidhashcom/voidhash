package provider

import (
	"fmt"
	"net/http"
	"strconv"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// newCoverage creates `voidhash provider coverage`.
func newCoverage(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "coverage",
		Short: "Check that production payments and refunds were recorded, on time and for whom.",
		Long: `Check that production payments and refunds were recorded, on time and for whom: whether each provider's notifications arrive, who told Voidhash of a payment first, and payments with no buyer or more than one.

Payments count by the day they were made, not by when their buyer signed up. The period is the last 28 complete days unless --last or --from says otherwise, at most 92 days.`,
		Example: `voidhash provider coverage --timezone Europe/Prague
voidhash provider coverage app-store --last 7d --json`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "provider", Help: providerArg.Help + " (default: every one)", Optional: true})
	project := cli.AddProjectFlag(cmd)
	periodFlags := reports.AddPeriodFlags(cmd, "28d")
	timezone := cmd.Flags().String("timezone", "", "IANA time `zone` days are cut in (default: UTC)")
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		period, err := periodFlags.Period(reports.TodayIn(app.Now(), *timezone))
		if err != nil {
			return err
		}
		body := reports.Body{"from": period.From, "to": period.To}.Text("timezone", *timezone)
		if input := cli.ArgAt(args, 0); input != "" {
			providers, err := catalog.ListProviders(ctx, app, target.Project.Id)
			if err != nil {
				return err
			}
			found, err := cli.FindItem(catalog.ProviderKind, providers.Items, input)
			if err != nil {
				return err
			}
			body["paymentProviderIds"] = []string{found.Id}
		}
		fetched, err := cli.Fetch[api.PaymentCoverageReport](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PaymentProvidersReportCoverageWithBody(ctx, target.Project.Id, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(fetched)
		}
		report := fetched.Value
		app.Println(cli.Printable(fmt.Sprintf("Payments made %s (%s to %s, %s):", period.Label, report.From, report.To, report.Timezone)))
		app.Println("")
		type row struct{ name, payments, first, late, orphans, conflicts, refunds, notifications string }
		rows := []row{}
		names := map[string]string{}
		for _, found := range report.Providers {
			names[found.Id] = found.Name
			first := []string{}
			for _, source := range []struct {
				label string
				count int
			}{
				{"sdk", found.Payments.FirstRecordedBy.Sdk}, {"notification", found.Payments.FirstRecordedBy.Notification},
				{"store check", found.Payments.FirstRecordedBy.Reconciliation}, {"import", found.Payments.FirstRecordedBy.Import},
				{"unknown", found.Payments.FirstRecordedBy.Unknown},
			} {
				if source.count > 0 {
					first = append(first, fmt.Sprintf("%d %s", source.count, source.label))
				}
			}
			if len(first) == 0 {
				first = []string{"-"}
			}
			notifications := strings.ReplaceAll(found.Notifications.Status, "_", " ")
			if last := found.Notifications.LastArrivedAt; last != nil {
				notifications += ", last " + *last
			}
			rows = append(rows, row{
				found.Name, strconv.Itoa(found.Payments.Count), strings.Join(first, ", "), strconv.Itoa(found.Payments.Late),
				strconv.Itoa(found.Payments.Orphans), strconv.Itoa(found.Payments.ConflictingOwners), strconv.Itoa(found.Refunds.Count), notifications,
			})
		}
		cli.PrintTable(app, []cli.Column[row]{
			{Header: "PROVIDER", Cell: func(r row) string { return r.name }},
			{Header: "PAYMENTS", Cell: func(r row) string { return r.payments }},
			{Header: "FIRST FROM", Cell: func(r row) string { return r.first }},
			{Header: "LATE", Cell: func(r row) string { return r.late }},
			{Header: "NO BUYER", Cell: func(r row) string { return r.orphans }},
			{Header: "SEVERAL BUYERS", Cell: func(r row) string { return r.conflicts }},
			{Header: "REFUNDS", Cell: func(r row) string { return r.refunds }},
			{Header: "NOTIFICATIONS", Cell: func(r row) string { return r.notifications }},
		}, rows, "No payment providers.")
		for _, issue := range report.Issues {
			line := strings.ReplaceAll(issue.Code, "_", " ")
			if issue.Count != nil {
				line = strconv.Itoa(*issue.Count) + " " + line
			}
			if issue.PaymentProviderId != nil {
				line = names[*issue.PaymentProviderId] + ": " + line
			}
			app.Notef("%s.", cli.Printable(line))
		}
		if report.IsTruncated {
			app.Notef("Only the latest payments were checked; choose fewer days.")
		}
		return nil
	}
	return cmd
}
