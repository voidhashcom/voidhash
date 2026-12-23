// Package redemption holds `voidhash redemption`: links that hand a web
// purchase to a person in the app, and who redeemed them.
package redemption

import (
	"context"
	"encoding/json"
	"io"
	"net/http"
	"os"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type redemption = api.Redemption

// New creates `voidhash redemption`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "redemption",
		Aliases: []string{"redemptions"},
		Short:   "Web purchases to redeem in the app, and who redeemed them.",
		Long: `Web purchases to redeem in the app, and who redeemed them. Someone pays through your own Stripe checkout on the web, your server makes a one-time link, and whoever opens it in the app first gets the purchase, without an account.

Your server makes the links; 'voidhash redemption create' makes one by hand, for a buyer who lost theirs.`,
	}
	cmd.AddCommand(newList(app), newView(app), newCreate(app))
	return cmd
}

// inEnvironment asks for production's data, or for test's.
func inEnvironment(isTest bool) api.RequestEditorFn {
	environment := "production"
	if isTest {
		environment = "test"
	}
	return func(_ context.Context, request *http.Request) error {
		request.Header.Set("x-environment", environment)
		return nil
	}
}

func orDash(value *string) string {
	if value == nil {
		return "-"
	}
	return *value
}

func productName(item redemption) string {
	if item.ProductName != nil {
		return *item.ProductName
	}
	return item.ProductId
}

// newList creates `voidhash redemption list [--person <person>] [--test]`.
func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List web purchases to redeem in the app, newest first.",
		Long:  "List web purchases a redemption link was made for, newest first, and who redeemed them. Those nobody redeemed are forgotten after 30 days. They are production's, or with --test those of Stripe's test mode.",
		Example: `voidhash redemption list
voidhash redemption list --person ada@example.com --json
voidhash redemption list --session cs_live_a1B2c3`,
	}
	who := cmd.Flags().String("person", "", "Only what this `person` bought or redeemed: their email, distinct id or id")
	session := cmd.Flags().String("session", "", "Only those of this Stripe Checkout `session`")
	limit := cmd.Flags().Int("limit", 20, "How many of the newest to show, at most 100")
	isTest := cmd.Flags().Bool("test", false, "Those of Stripe's test mode, instead of production")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if *limit < 1 || *limit > 100 {
			return cli.Usagef("--limit takes 1 to 100.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		params := &api.RedemptionsListParams{Limit: limit}
		if *session != "" {
			params.StripeCheckoutSessionId = session
		}
		if *who != "" {
			found, err := paywalls.FindPerson(ctx, app, target.Project.Id, *who)
			if err != nil {
				return err
			}
			params.PersonId = &found.Value.Id
		}
		redemptions, info, err := cli.FetchPage[redemption](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RedemptionsList(ctx, target.Project.Id, params, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(redemptions)
		case cli.Quiet:
			app.PrintIDs(redemptions)
			return nil
		}
		cli.PrintTable(app, []cli.Column[redemption]{
			{Header: "CREATED", Cell: func(item redemption) string { return app.FormatTimeAgo(item.CreatedAt) }},
			{Header: "PRODUCT", Cell: productName},
			{Header: "BUYER", Cell: func(item redemption) string {
				if item.Email != nil {
					return *item.Email
				}
				return orDash(item.BuyerDistinctId)
			}},
			{Header: "REDEEMED", Cell: func(item redemption) string {
				if item.RedeemedAt == nil {
					return "not yet"
				}
				return app.FormatTimeAgo(*item.RedeemedAt)
			}},
			{Header: "BY", Cell: func(item redemption) string { return orDash(item.RedeemedByDistinctId) }},
			{Header: "ID", Cell: func(item redemption) string { return item.Id }},
		}, redemptions.Items, "No web purchases to redeem yet. Your server makes a link for each with redemptions.create.")
		if info.HasNextPage {
			app.Notef("Showing the %d newest. See one person's with --person.", *limit)
		}
		return nil
	}
	return cmd
}

// newView creates `voidhash redemption view <id>`.
func newView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "view",
		Short:   "Show one web purchase: whether it was redeemed, when and by whom.",
		Example: `voidhash redemption view redemption_k3m7x1q9w5e2r8t4y6u0i1o3`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "id", Help: "The redemption's id, from 'voidhash redemption list'"})
	isTest := cmd.Flags().Bool("test", false, "One of Stripe's test mode, instead of production")
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := cli.Fetch[redemption](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RedemptionsGet(ctx, target.Project.Id, args[0], inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(found)
		}
		item := found.Value
		redeemed := "not yet"
		if item.RedeemedAt != nil {
			redeemed = app.FormatTimeAgo(*item.RedeemedAt)
		}
		app.Println(cli.PrintableLines(cli.FormatFields([]cli.Field{
			{Label: "product", Value: productName(item)},
			{Label: "session", Value: item.StripeCheckoutSessionId},
			{Label: "buyer", Value: orDash(item.BuyerDistinctId)},
			{Label: "email", Value: orDash(item.Email)},
			{Label: "redeemed", Value: redeemed},
			{Label: "by", Value: orDash(item.RedeemedByDistinctId)},
			{Label: "id", Value: item.Id},
		})))
		return nil
	}
	return cmd
}

// newCreate creates `voidhash redemption create <session>`.
func newCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Make a one-time link that hands a web purchase to a person in the app.",
		Long: `Make a one-time link for a paid Checkout Session of your own Stripe account. Whoever opens it in the app first gets the purchase, so send it only to the buyer. It works for an hour, and Voidhash sends no email itself.

A session that was already redeemed needs --reissue, which moves the purchase away from the person who has it now. Use it for a buyer you have verified.`,
		Example: `voidhash redemption create cs_live_a1B2c3
voidhash redemption create cs_live_a1B2c3 --email ada@example.com --reissue --yes`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "session", Help: "The Stripe Checkout Session's id, cs_live_... or cs_test_..."})
	email := cmd.Flags().String("email", "", "The buyer's email `address`; webhooks hand it back when the link expired")
	answersFile := cmd.Flags().String("answers", "", "A JSON `file` with an object to hand to the app; - reads standard input")
	reissue := cmd.Flags().Bool("reissue", false, "Move a purchase that was already redeemed once more")
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		body := map[string]any{"stripeCheckoutSessionId": args[0]}
		if *email != "" {
			body["email"] = *email
		}
		if *answersFile != "" {
			answers, err := readAnswers(app, *answersFile)
			if err != nil {
				return err
			}
			body["answers"] = answers
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		if *reissue {
			if err := app.ConfirmChange(ctx, *yes, "Make a link that takes this purchase away from the person who redeemed it?"); err != nil {
				return err
			}
			body["isReissue"] = true
		}
		link, err := cli.Fetch[api.RedemptionLink](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RedemptionsCreateWithBody(ctx, target.Project.Id, paywalls.JSONContentType, paywalls.JSONBody(body))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(link)
		}
		app.Println(cli.Printable(link.Value.RedeemUrl))
		app.Notef("It works once, for an hour. See whether it was redeemed with 'voidhash redemption view %s'.", link.Value.Id)
		return nil
	}
	return cmd
}

// readAnswers reads the JSON object in a file, or on standard input for "-".
func readAnswers(app *cli.App, path string) (map[string]json.RawMessage, error) {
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
	var answers map[string]json.RawMessage
	if err := json.Unmarshal(data, &answers); err != nil || answers == nil {
		return nil, cli.Failf("%s is not a JSON object.", name).
			WithHint(`Pass an object such as {"goal": "sleep_better"}.`)
	}
	return answers, nil
}
