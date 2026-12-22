package refund

import (
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"os"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type refundSettings = api.RefundSettings

// newSettings creates `voidhash refund settings`.
func newSettings(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "settings",
		Short: "Which refund requests are answered, and your policies.",
	}
	cmd.AddCommand(newSettingsView(app), newSettingsEdit(app))
	return cmd
}

func onOff(value bool) string {
	if value {
		return "on"
	}
	return "off"
}

// span is a range in words: "0", "1 or more", "at most 7" or "3 to 7".
func span(r *api.RefundPolicyRange) string {
	switch {
	case r.Min != nil && r.Max != nil && *r.Min == *r.Max:
		return fmt.Sprint(*r.Min)
	case r.Min != nil && r.Max != nil:
		return fmt.Sprintf("%d to %d", *r.Min, *r.Max)
	case r.Min != nil:
		return fmt.Sprintf("%d or more", *r.Min)
	case r.Max != nil && *r.Max == 0:
		return "0"
	case r.Max != nil:
		return fmt.Sprintf("at most %d", *r.Max)
	}
	return "any"
}

// conditions says when a policy applies.
func conditions(policy api.RefundPolicy) string {
	var parts []string
	if policy.ProductIds != nil {
		parts = append(parts, "products "+strings.Join(*policy.ProductIds, ", "))
	}
	if policy.DaysSincePurchase != nil {
		parts = append(parts, "days since purchase: "+span(policy.DaysSincePurchase))
	}
	if policy.EarlierRequests != nil {
		parts = append(parts, "earlier requests: "+span(policy.EarlierRequests))
	}
	if policy.EarlierRefunds != nil {
		parts = append(parts, "earlier refunds: "+span(policy.EarlierRefunds))
	}
	if policy.MinDaysUsed != nil {
		parts = append(parts, fmt.Sprintf("days used: %d or more", *policy.MinDaysUsed))
	}
	if len(parts) == 0 {
		return "every request"
	}
	return strings.Join(parts, "; ")
}

func printSettings(app *cli.App, settings refundSettings) {
	answering := map[api.RefundAnswering]string{
		"off":     "off: no request is answered",
		"sandbox": "sandbox: only requests for sandbox purchases are answered",
		"on":      "on: production and sandbox requests are answered",
	}[settings.Answering]
	if answering == "" {
		answering = string(settings.Answering)
	}
	app.Println(cli.PrintableLines(cli.FormatFields([]cli.Field{
		{Label: "answering", Value: answering},
		{Label: "terms-cover-sharing", Value: onOff(settings.IsSharingCoveredByTerms)},
		{Label: "sample-provided", Value: onOff(settings.IsSampleProvided)},
		{Label: "delivered-without-perk", Value: onOff(settings.IsDeliveredWithoutPerk)},
	})))
	app.Println("\nPolicies, the first that matches decides:")
	cli.PrintTable(app, []cli.Column[api.RefundPolicy]{
		{Header: "POLICY", Cell: func(policy api.RefundPolicy) string { return policy.Id }},
		{Header: "WHEN", Cell: conditions},
		{Header: "PREFERENCE", Cell: func(policy api.RefundPolicy) string { return string(policy.Preference) }},
	}, settings.Policies, "None, so no request is answered.")
}

// newSettingsView creates `voidhash refund settings view`.
func newSettingsView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "view",
		Short: "Show which refund requests are answered, and your policies.",
		Example: `voidhash refund settings view
voidhash refund settings view --json`,
	}
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		settings, err := cli.Fetch[refundSettings](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RefundRequestsGetSettings(ctx, target.Project.Id)
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(settings)
		}
		printSettings(app, settings.Value)
		return nil
	}
	return cmd
}

// newSettingsEdit creates `voidhash refund settings edit`.
func newSettingsEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Change which refund requests are answered, and your policies.",
		Long: `Change which refund requests are answered, and your policies. What you don't pass stays as it is; --policies replaces the whole list.

A policies file is a JSON list, read from top to bottom: the first policy that matches a request decides, and a request none matches isn't answered. Each has an id of your choice and a preference (grant, decline, grant_prorated or none), and may have productIds, daysSincePurchase, earlierRequests and earlierRefunds (each {"min": n, "max": n}) and minDaysUsed. This declines a person's first request and grants later ones:

  [
    {"id": "first-request", "preference": "decline", "earlierRequests": {"max": 0}},
    {"id": "later-requests", "preference": "grant"}
  ]

Turning answering on for production, or --terms-cover-sharing on, asks first; --yes skips that.`,
		Example: `voidhash refund settings edit --policies refunds.json --answering sandbox
voidhash refund settings edit --answering on --yes
voidhash refund settings view --json | jq .policies > refunds.json`,
	}
	switches := []string{"on", "off"}
	answering := cli.AddChoiceFlag(cmd, "answering", "", []string{"off", "sandbox", "on"}, "", "Which requests are answered: none, those of sandbox purchases, or all")
	terms := cli.AddChoiceFlag(cmd, "terms-cover-sharing", "", switches, "", "Whether your terms cover sharing purchase usage with Apple; off, only people who agreed are answered about")
	sample := cli.AddChoiceFlag(cmd, "sample-provided", "", switches, "", "Whether people can try what they buy, or read what it does, before they pay")
	delivered := cli.AddChoiceFlag(cmd, "delivered-without-perk", "", switches, "", "Whether products without perks are delivered as soon as they're bought")
	policiesFile := cmd.Flags().String("policies", "", "A JSON `file` with every policy, in order; - reads standard input")
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		body := map[string]any{}
		if *answering != "" {
			body["answering"] = *answering
		}
		if *terms != "" {
			body["isSharingCoveredByTerms"] = *terms == "on"
		}
		if *sample != "" {
			body["isSampleProvided"] = *sample == "on"
		}
		if *delivered != "" {
			body["isDeliveredWithoutPerk"] = *delivered == "on"
		}
		if *policiesFile != "" {
			policies, err := readPolicies(app, *policiesFile)
			if err != nil {
				return err
			}
			body["policies"] = policies
		}
		if len(body) == 0 {
			return cli.Usagef("Nothing to change.").
				WithHint("Pass --answering, --policies, --terms-cover-sharing, --sample-provided or --delivered-without-perk.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		if *answering == "on" {
			if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Answer production refund requests of %s? Apple is then told about the purchases of people who agreed or whom your terms cover.", target.Label())); err != nil {
				return err
			}
		}
		if *terms == "on" {
			if err := app.ConfirmChange(ctx, *yes, "Do your terms cover sharing purchase usage with Apple? People who never answered are then answered about too."); err != nil {
				return err
			}
		}
		settings, err := cli.Fetch[refundSettings](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RefundRequestsUpdateSettingsWithBody(ctx, target.Project.Id, paywalls.JSONContentType, paywalls.JSONBody(body))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(settings)
		}
		printSettings(app, settings.Value)
		return nil
	}
	return cmd
}

// readPolicies reads the JSON list in a file, or on standard input for "-".
// The server checks the policies themselves.
func readPolicies(app *cli.App, path string) ([]json.RawMessage, error) {
	name := path
	var data []byte
	var err error
	if path == "-" {
		name = "Standard input"
		data, err = io.ReadAll(app.Stdin)
	} else {
		data, err = os.ReadFile(path)
	}
	if err != nil {
		return nil, cli.Failf("Could not read %s: %v.", name, err)
	}
	var policies []json.RawMessage
	if err := json.Unmarshal(data, &policies); err != nil || policies == nil {
		return nil, cli.Failf("%s is not a JSON list of policies.", name).
			WithHint("See the format with 'voidhash refund settings edit --help'.")
	}
	return policies, nil
}
