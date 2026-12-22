// Package credit holds `voidhash credit`: the credit currencies products
// add and a customer's server spends.
package credit

import (
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type currency = api.CreditCurrencyJsonEncoding

// New creates `voidhash credit`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "credit",
		Aliases: []string{"credits"},
		Short:   "The credit currencies people buy and use up, such as AI credits.",
		Long: `The credit currencies people buy and use up in your app, such as AI credits: list, create, rename and archive them.

'voidhash product credits set' chooses how many a product adds, and 'voidhash person credits' shows what someone has left.`,
	}
	cmd.AddCommand(newList(app), newCreate(app), newEdit(app), newArchive(app), newUnarchive(app))
	return cmd
}

var currencyArg = cli.Arg{Name: "currency", Help: "The currency's code, name or id", Optional: true}

func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "list",
		Short:   "List the app's credit currencies, archived ones included.",
		Example: "voidhash credit list\nvoidhash credit list --json",
	}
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
		currencies, err := catalog.ListCreditCurrencies(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(currencies)
		case cli.Quiet:
			app.PrintIDs(currencies)
			return nil
		}
		cli.PrintTable(app, []cli.Column[currency]{
			{Header: "NAME", Cell: func(item currency) string { return item.Name }},
			{Header: "CODE", Cell: func(item currency) string { return item.Code }},
			{Header: "STATUS", Cell: func(item currency) string {
				if item.ArchivedAt != nil {
					return "archived"
				}
				return "active"
			}},
			{Header: "ID", Cell: func(item currency) string { return item.Id }},
		}, currencies.Items, "No credit currencies yet. Create one with 'voidhash credit create'.")
		return nil
	}
	return cmd
}

func newCreate(app *cli.App) *cobra.Command {
	const usage = "voidhash credit create --name <name> [--code <code>]"
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create a credit currency.",
		Long:  "Create a credit currency. Your app and server name it by its code, which never changes. Asks for what is missing in a terminal.",
		Example: `voidhash credit create --name "AI Credits"
voidhash credit create --name "Video minutes" --code video_minutes`,
	}
	project := cli.AddProjectFlag(cmd)
	name := cmd.Flags().String("name", "", "What your team sees, such as AI Credits")
	code := cmd.Flags().String("code", "", "How your code names it, such as ai_credits: lowercase letters, digits and underscores (default: made from the name)")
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
		currencyName, err := app.RequireText(ctx, *name, cli.TextPrompt{What: "--name", Message: "Name, as your team sees it", Usage: usage})
		if err != nil {
			return err
		}
		currencyCode := *code
		if currencyCode == "" {
			currencyCode = strings.ReplaceAll(catalog.SlugFrom(currencyName), "-", "_")
			if app.IsInteractive() {
				currencyCode, err = app.RequireText(ctx, "", cli.TextPrompt{
					What: "--code", Message: "Code, as your app and server name it (it never changes)", Usage: usage, Initial: currencyCode,
				})
				if err != nil {
					return err
				}
			}
		}
		created, err := cli.Fetch[currency](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.CreditsCreateCurrency(ctx, target.Project.Id, api.CreateCreditCurrencyBodyJsonEncoding{Name: currencyName, Code: currencyCode})
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"credit_currency_code_taken":   "Choose another --code; 'voidhash credit list' shows the currency that has it.",
				"credit_currency_code_invalid": "Pass a --code such as ai_credits.",
			})
		}
		return app.PrintItem(mode, created, fmt.Sprintf("Created %s.\nNext:\n  Choose what adds it: 'voidhash product credits set <product> %s --amount <n>'",
			catalog.CreditCurrencyKind.Label(created.Value), created.Value.Code))
	}
	return cmd
}

func newEdit(app *cli.App) *cobra.Command {
	const usage = "voidhash credit edit <currency> --name <name>"
	cmd := &cobra.Command{
		Use:     "edit",
		Short:   "Rename a credit currency; its code never changes.",
		Example: `voidhash credit edit ai_credits --name "Credits"`,
	}
	cli.SetArgs(cmd, currencyArg)
	project := cli.AddProjectFlag(cmd)
	name := cmd.Flags().String("name", "", "Its new name")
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
		currencies, err := catalog.ListCreditCurrencies(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		found, err := catalog.Require(ctx, app, catalog.CreditCurrencyKind, currencies, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		newName, err := app.RequireText(ctx, *name, cli.TextPrompt{What: "--name", Message: "Name", Usage: usage, Initial: found.Value.Name})
		if err != nil {
			return err
		}
		if newName == found.Value.Name {
			return app.PrintItem(mode, found, "Nothing changed.")
		}
		updated, err := cli.Fetch[currency](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.CreditsUpdateCurrencyWithBody(ctx, target.Project.Id, found.Value.Id, catalog.JSON, catalog.Body(map[string]any{"name": newName}))
		})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, updated, "Updated "+catalog.CreditCurrencyKind.Label(updated.Value)+".")
	}
	return cmd
}

func newArchive(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "archive",
		Short:   "Stop products adding a credit currency; what people have stays.",
		Long:    "Archive a credit currency: products stop adding it and nobody can be given more. People can still spend what they have. 'voidhash credit unarchive' takes it back into use. Asks first; --yes skips that.",
		Example: "voidhash credit archive gems --yes",
	}
	cli.SetArgs(cmd, currencyArg)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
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
		currencies, err := catalog.ListCreditCurrencies(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		found, err := catalog.Require(ctx, app, catalog.CreditCurrencyKind, currencies, cli.ArgAt(args, 0), "voidhash credit archive <currency> --yes")
		if err != nil {
			return err
		}
		label := catalog.CreditCurrencyKind.Label(found.Value)
		if found.Value.ArchivedAt != nil {
			return app.PrintItem(mode, found, label+" is archived already.")
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Archive %s? Products stop adding it; people can still spend what they have.", label)); err != nil {
			return err
		}
		archived, err := cli.Fetch[currency](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.CreditsArchiveCurrency(ctx, target.Project.Id, found.Value.Id)
		})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, archived, fmt.Sprintf("Archived %s. 'voidhash credit unarchive %s' takes it back into use.", label, archived.Value.Code))
	}
	return cmd
}

func newUnarchive(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "unarchive",
		Short:   "Take an archived credit currency back into use.",
		Long:    "Take an archived credit currency back into use. Products that added it add it again from their next purchase or renewal.",
		Example: "voidhash credit unarchive gems",
	}
	cli.SetArgs(cmd, currencyArg)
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
		currencies, err := catalog.ListCreditCurrencies(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		found, err := catalog.Require(ctx, app, catalog.CreditCurrencyKind, currencies, cli.ArgAt(args, 0), "voidhash credit unarchive <currency>")
		if err != nil {
			return err
		}
		active, err := cli.Fetch[currency](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.CreditsUnarchiveCurrency(ctx, target.Project.Id, found.Value.Id)
		})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, active, catalog.CreditCurrencyKind.Label(active.Value)+" is in use again.")
	}
	return cmd
}
