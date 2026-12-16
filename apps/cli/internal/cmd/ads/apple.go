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

func newPostbacks(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "postbacks", Short: "Report verified Apple postbacks by UTC receipt day (up to 90 days).", Example: "voidhash ads report postbacks --last 7d"}
	project := cli.AddProjectFlag(cmd)
	period := reports.AddPeriodFlags(cmd, "30d")
	jsonOut := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		days, err := period.Period(reports.TodayIn(app.Now(), "UTC"))
		if err != nil {
			return err
		}
		if reports.DaysIn(days) > 90 {
			return cli.Usagef("Apple postback reports cover at most 90 days.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		result, err := cli.Fetch[struct {
			Data []voidhash.ApplePostback `json:"data"`
		}](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ApplePostbacksReportPostbacks(ctx, target.Project.Id, api.ApplePostbacksReportPostbacksJSONRequestBody{From: days.From, To: days.To})
		})
		if err != nil {
			return err
		}
		if *jsonOut {
			return app.PrintJSON(result)
		}
		cli.PrintTable(app, []cli.Column[voidhash.ApplePostback]{
			{Header: "DAY (UTC)", Cell: func(p voidhash.ApplePostback) string { return p.Day }},
			{Header: "NETWORK", Cell: func(p voidhash.ApplePostback) string { return p.AdNetworkID }},
			{Header: "FRAMEWORK", Cell: func(p voidhash.ApplePostback) string {
				if p.IsTest {
					return p.Framework + " (test)"
				}
				return p.Framework
			}},
			{Header: "SOURCE", Cell: func(p voidhash.ApplePostback) string { return orDash(p.SourceIdentifier) }},
			{Header: "WINDOW", Cell: func(p voidhash.ApplePostback) string { return strconv.Itoa(p.SequenceIndex) }},
			{Header: "TYPE", Cell: func(p voidhash.ApplePostback) string { return orDash(p.ConversionType) }},
			{Header: "FINE", Cell: func(p voidhash.ApplePostback) string {
				if p.FineValue == nil {
					return "-"
				}
				return strconv.Itoa(*p.FineValue)
			}},
			{Header: "COARSE", Cell: func(p voidhash.ApplePostback) string { return orDash(p.CoarseValue) }},
			{Header: "WINS", Cell: func(p voidhash.ApplePostback) string { return strconv.Itoa(p.Wins) }},
			{Header: "LOSSES", Cell: func(p voidhash.ApplePostback) string { return strconv.Itoa(p.Losses) }},
			{Header: "POSSIBLE EVENTS", Cell: func(p voidhash.ApplePostback) string {
				var names []string
				for _, m := range p.Meanings {
					names = append(names, m.Event)
				}
				return strings.Join(names, ", ")
			}},
		}, result.Value.Data, "No verified postbacks in this period.")
		return nil
	}
	return cmd
}

func newKeywords(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "keywords", Short: "Report an Apple Ads or Google Ads account's keywords and their attributed outcomes.", Example: "voidhash ads report keywords --account 123 --last 7d"}
	project := cli.AddProjectFlag(cmd)
	period := reports.AddPeriodFlags(cmd, "30d")
	jsonOut := cli.AddJSONFlag(cmd)
	accountName := cmd.Flags().String("account", "", "Apple Ads or Google Ads account name or id")
	env := cli.AddChoiceFlag(cmd, "environment", "", []string{"production", "test", "sandbox"}, "production", "Purchase environment")
	limit := cmd.Flags().Int("limit", 50, "Keywords per page (1 to 200)")
	cursor := cmd.Flags().String("cursor", "", "Resume at the previous page's end cursor")
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		if *limit < 1 || *limit > 200 {
			return cli.Usagef("--limit must be from 1 to 200.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		accounts, err := listAccounts(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		withKeywords := accounts.Filter(func(a account) bool { return a.Platform == "apple_ads" || a.Platform == "google_ads" })
		a, err := cli.RequireItem(ctx, app, accountKind, withKeywords.Items, *accountName, "voidhash ads report keywords --account <account>")
		if err != nil {
			return err
		}
		days, err := period.Period(reports.TodayIn(app.Now(), a.Timezone))
		if err != nil {
			return err
		}
		body := reports.Body{"from": days.From, "to": days.To, "environment": *env, "adAccountId": a.ID, "limit": *limit}
		body.Text("cursor", *cursor)
		result, err := cli.Fetch[api.AdsKeywordsReport](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdsReportKeywordsWithBody(ctx, target.Project.Id, reports.ContentType, body.Reader())
		})
		if err != nil {
			return err
		}
		if *jsonOut {
			return app.PrintJSON(result)
		}
		r := result.Value
		taps := "TAPS"
		if a.Platform == "google_ads" {
			taps = "CLICKS"
		}
		cli.PrintTable(app, []cli.Column[api.AdsKeywordRow]{
			{Header: "KEYWORD", Cell: func(k api.AdsKeywordRow) string { return k.Text }},
			{Header: "MATCH", Cell: func(k api.AdsKeywordRow) string { return k.MatchType }},
			{Header: "CAMPAIGN/GROUP/ID", Cell: func(k api.AdsKeywordRow) string { return k.CampaignId + "/" + k.AdGroupId + "/" + k.Id }},
			{Header: "SPEND", Cell: func(k api.AdsKeywordRow) string { return cli.FormatMoney(int64(k.Reported.Spend), r.Currency) }},
			{Header: taps, Cell: func(k api.AdsKeywordRow) string { return strconv.Itoa(k.Reported.Taps) }},
			{Header: "REPORTED INSTALLS", Cell: func(k api.AdsKeywordRow) string {
				if k.Reported.Installs == nil {
					return "-"
				}
				return fmt.Sprint(*k.Reported.Installs)
			}},
			{Header: "MEASURED INSTALLS", Cell: func(k api.AdsKeywordRow) string {
				if k.Measured == nil {
					return "-"
				}
				return strconv.Itoa(k.Measured.Installs)
			}},
			{Header: "NET USD", Cell: func(k api.AdsKeywordRow) string {
				if k.Measured == nil || k.Measured.NetRevenueUsd == nil {
					return "-"
				}
				return cli.FormatMoney(int64(*k.Measured.NetRevenueUsd), "USD")
			}},
		}, r.Data, "No keywords in this period.")
		if !r.HasMeasuredAccess {
			app.Notef("Measured installs and revenue need analytics access.")
		}
		if r.PageInfo.EndCursor != nil {
			app.Notef("Continue with --cursor %s.", cli.Printable(*r.PageInfo.EndCursor))
		}
		return nil
	}
	return cmd
}
