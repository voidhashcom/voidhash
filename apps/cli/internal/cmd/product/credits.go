package product

import (
	"context"
	"fmt"
	"net/http"
	"strconv"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type productCredit = api.ProductCreditJsonEncoding

var currencyArg = cli.Arg{Name: "currency", Help: "The credit currency's code, name or id", Optional: true}

// creditExpiries are when unused credits end, as --expires takes them.
var creditExpiries = []catalog.Spelling{{Flag: "period-end", API: "period_end"}, {Flag: "never", API: "never"}}

// newCredits creates `voidhash product credits`.
func newCredits(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "credits",
		Short: "Choose the credits a product adds when bought and renewed.",
		Long:  "Choose the credits a product adds each time it is bought and, for a subscription, each time it renews. 'voidhash credit create' makes the currencies.",
	}
	cmd.AddCommand(newCreditsList(app), newCreditsSet(app), newCreditsRemove(app))
	return cmd
}

// requireProduct is the product input names, asking for it on a terminal.
func requireProduct(ctx context.Context, app *cli.App, projectID, input, usage string) (api.ProductJsonEncoding, error) {
	products, err := catalog.ListProducts(ctx, app, projectID)
	if err != nil {
		return api.ProductJsonEncoding{}, err
	}
	return cli.RequireItem(ctx, app, catalog.ProductKind, products.Items, input, usage)
}

// requireCurrency is the credit currency input names, asking for it on a
// terminal.
func requireCurrency(ctx context.Context, app *cli.App, projectID, input, usage string) (api.CreditCurrencyJsonEncoding, error) {
	currencies, err := catalog.ListCreditCurrencies(ctx, app, projectID)
	if err != nil {
		return api.CreditCurrencyJsonEncoding{}, err
	}
	return cli.RequireItem(ctx, app, catalog.CreditCurrencyKind, currencies.Items, input, usage)
}

// trialAmount is what a free trial adds, as people read it.
func trialAmount(product api.ProductJsonEncoding, credit productCredit) string {
	switch {
	case product.Type != "subscription":
		return "-"
	case credit.TrialAmount == nil:
		return strconv.Itoa(credit.Amount)
	}
	return strconv.Itoa(*credit.TrialAmount)
}

func newCreditsList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "list",
		Short:   "List the credits a product adds.",
		Example: "voidhash product credits list pro-monthly\nvoidhash product credits list pro-monthly --json",
	}
	cli.SetArgs(cmd, productArg)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id
		product, err := requireProduct(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash product credits list <product>")
		if err != nil {
			return err
		}
		credits, err := cli.ListAll[productCredit](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.ProductsListCredits(ctx, projectID, product.Id, &api.ProductsListCreditsParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(credits)
		}
		cli.PrintTable(app, []cli.Column[productCredit]{
			{Header: "CURRENCY", Cell: func(credit productCredit) string { return credit.CurrencyCode }},
			{Header: "AMOUNT", Cell: func(credit productCredit) string { return strconv.Itoa(credit.Amount) }},
			{Header: "IN A TRIAL", Cell: func(credit productCredit) string { return trialAmount(product, credit) }},
			{Header: "EXPIRE", Cell: func(credit productCredit) string {
				if credit.Expiry == "period_end" {
					return "at the period's end"
				}
				return "never"
			}},
		}, credits.Items, fmt.Sprintf("%s adds no credits. 'voidhash product credits set %s <currency> --amount <n>' makes it add some.", product.Name, product.Slug))
		return nil
	}
	return cmd
}

func newCreditsSet(app *cli.App) *cobra.Command {
	const usage = "voidhash product credits set <product> <currency> --amount <n>"
	cmd := &cobra.Command{
		Use:   "set",
		Short: "Make a product add credits when it is bought and renewed.",
		Long: `Make a product add credits of a currency each time it is bought and, for a subscription, each time it renews; or change how many it adds.

It counts for charges from now on. A subscription's unused credits expire at the end of the period that added them unless you pass --expires never; credits of one-time purchases never expire.`,
		Example: `voidhash product credits set pro-monthly ai_credits --amount 500 --trial-amount 50
voidhash product credits set coins-200 ai_credits --amount 200`,
	}
	cli.SetArgs(cmd, productArg, currencyArg)
	amount := cmd.Flags().Int("amount", 0, "How many credits each purchase and renewal adds")
	trial := cmd.Flags().Int("trial-amount", 0, "How many a free trial adds instead, 0 for none (default: the same)")
	expires := cli.AddChoiceFlag(cmd, "expires", "", catalog.FlagValues(creditExpiries), "", "When a subscription's unused credits end (default: period-end)")
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		if !cmd.Flags().Changed("amount") {
			return cli.MissingInput("--amount", usage)
		}
		if *amount < 1 || *trial < 0 {
			return cli.Usagef("--amount takes 1 or more, and --trial-amount 0 or more.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id
		product, err := requireProduct(ctx, app, projectID, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		currency, err := requireCurrency(ctx, app, projectID, cli.ArgAt(args, 1), usage)
		if err != nil {
			return err
		}
		body := map[string]any{"amount": *amount}
		if cmd.Flags().Changed("trial-amount") {
			body["trialAmount"] = *trial
		}
		if *expires != "" {
			body["expiry"] = catalog.APIValue(creditExpiries, *expires)
		}
		saved, err := cli.Fetch[productCredit](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ProductsUpsertCreditWithBody(ctx, projectID, product.Id, currency.Id, catalog.JSON, catalog.Body(body))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(saved)
		}
		human := fmt.Sprintf("Each purchase of %s adds %d %s, which never expire.", product.Name, saved.Value.Amount, currency.Name)
		if product.Type == "subscription" {
			until := "expire when the period ends"
			if saved.Value.Expiry == "never" {
				until = "never expire"
			}
			human = fmt.Sprintf("Each paid period of %s adds %d %s, and a free trial %s; they %s.",
				product.Name, saved.Value.Amount, currency.Name, trialAmount(product, saved.Value), until)
		}
		app.Println(cli.PrintableLines(human))
		return nil
	}
	return cmd
}

func newCreditsRemove(app *cli.App) *cobra.Command {
	const usage = "voidhash product credits remove <product> <currency> --yes"
	cmd := &cobra.Command{
		Use:     "remove",
		Short:   "Stop a product adding credits of a currency.",
		Long:    "Stop a product adding credits of a currency. What people already have stays. Asks first; --yes skips that.",
		Example: "voidhash product credits remove pro-monthly ai_credits --yes",
	}
	cli.SetArgs(cmd, productArg, currencyArg)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id
		product, err := requireProduct(ctx, app, projectID, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		currency, err := requireCurrency(ctx, app, projectID, cli.ArgAt(args, 1), usage)
		if err != nil {
			return err
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("%s will stop adding %s from its next purchase or renewal. Continue?", product.Name, currency.Name)); err != nil {
			return err
		}
		if err := cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ProductsRemoveCredit(ctx, projectID, product.Id, currency.Id)
		}); err != nil {
			return err
		}
		app.Println(cli.Printable(fmt.Sprintf("%s adds no %s any more.", product.Name, currency.Name)))
		return nil
	}
	return cmd
}
