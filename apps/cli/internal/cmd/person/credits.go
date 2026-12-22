package person

import (
	"context"
	"crypto/rand"
	"encoding/hex"
	"fmt"
	"net/http"
	"slices"
	"strconv"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type (
	creditBalances    = api.CreditBalancesJsonEncoding
	creditTransaction = api.CreditTransactionJsonEncoding
	creditResult      = api.CreditTransactionResultJsonEncoding
)

// inEnvironment asks for production's credits, or test's.
func inEnvironment(inTest bool) api.RequestEditorFn {
	environment := "production"
	if inTest {
		environment = "test"
	}
	return func(_ context.Context, request *http.Request) error {
		request.Header.Set("x-environment", environment)
		return nil
	}
}

// describeAmounts is amounts by currency code as people read them:
// "+500 ai_credits, -30 gems".
func describeAmounts(amounts map[string]int, format string) string {
	if len(amounts) == 0 {
		return "no credits"
	}
	codes := make([]string, 0, len(amounts))
	for code := range amounts {
		codes = append(codes, code)
	}
	slices.Sort(codes)
	parts := make([]string, len(codes))
	for index, code := range codes {
		parts[index] = fmt.Sprintf(format, amounts[code]) + " " + code
	}
	return strings.Join(parts, ", ")
}

// newCredits creates `voidhash person credits <person>`.
func newCredits(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "credits",
		Short: "Show what a person has left of each credit currency, and what changed it.",
		Long:  "Show what a person has left of each credit currency, and the newest changes: what they bought, spent and were given.",
		Example: `voidhash person credits ada@example.com
voidhash person credits user-42 --test --limit 50 --json`,
	}
	cli.SetArgs(cmd, personArg)
	limit := cmd.Flags().Int("limit", 10, "How many of the newest changes to show, at most 100")
	inTest := cmd.Flags().Bool("test", false, "Show their credits in test instead of production")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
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
		projectID := target.Project.Id
		found, err := paywalls.RequirePerson(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash person credits <person>")
		if err != nil {
			return err
		}
		transactions, _, err := cli.FetchPage[creditTransaction](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.CreditsListTransactions(ctx, projectID, &api.CreditsListTransactionsParams{PersonId: &found.Value.Id, Limit: limit}, inEnvironment(*inTest))
		})
		if err != nil {
			return err
		}
		if mode == cli.Quiet {
			app.PrintIDs(transactions)
			return nil
		}
		balances, err := cli.Fetch[creditBalances](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.CreditsGetBalances(ctx, projectID, &api.CreditsGetBalancesParams{PersonId: &found.Value.Id}, inEnvironment(*inTest))
		})
		if err != nil {
			return err
		}
		if mode == cli.JSON {
			return app.PrintJSON(catalog.Extend(balances.Raw, catalog.RawField{Name: "transactions", Value: transactions.RawJSON()}))
		}
		app.Println(cli.Printable(fmt.Sprintf("%s has %s.", paywalls.PersonKind.Label(found.Value), describeAmounts(balances.Value.Balances, "%d"))))
		if len(transactions.Items) == 0 {
			return nil
		}
		app.Println("")
		cli.PrintTable(app, []cli.Column[creditTransaction]{
			{Header: "DATE", Cell: func(item creditTransaction) string { return app.FormatDate(item.CreatedAt) }},
			{Header: "CHANGE", Cell: func(item creditTransaction) string { return describeAmounts(item.Amounts, "%+d") }},
			{Header: "SOURCE", Cell: func(item creditTransaction) string { return strings.ReplaceAll(string(item.Source), "_", " ") }},
			{Header: "REASON", Cell: func(item creditTransaction) string { return orDash(item.Reason) }},
			{Header: "ID", Cell: func(item creditTransaction) string { return item.Id }},
		}, transactions.Items, "")
		return nil
	}
	return cmd
}

// newGiveCredits creates `voidhash person give-credits <person> <currency> <amount> --reason <text>`.
func newGiveCredits(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "give-credits",
		Short: "Give a person credits they did not buy.",
		Long: `Give a person credits they did not buy, such as for a support case. It asks for a reason, which your team sees in their credit history and the audit log.

They never expire unless you pass --days. They are given in production, for apps using production keys, or with --test for apps using test keys.`,
		Example: `voidhash person give-credits ada@example.com ai_credits 100 --reason "Ticket 4821"
voidhash person give-credits user-42 ai_credits 100 --days 90 --reason "Outage" --test`,
	}
	days := cmd.Flags().Int("days", 0, "How many `days` from now they last (default: they never expire)")
	changeCredits(app, cmd, "voidhash person give-credits <person> <currency> <amount> --reason <text>", func() (map[string]any, error) {
		if *days < 0 {
			return nil, cli.Usagef("--days takes a whole number of days, 1 or more.")
		}
		body := map[string]any{}
		if *days > 0 {
			body["expiresAt"] = app.Now().UTC().Add(time.Duration(*days) * 24 * time.Hour).Format(time.RFC3339)
		}
		return body, nil
	}, 1)
	return cmd
}

// newTakeCredits creates `voidhash person take-credits <person> <currency> <amount> --reason <text>`.
func newTakeCredits(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "take-credits",
		Short: "Take credits from a person.",
		Long: `Take credits from a person, those that expire first being taken first. It asks for a reason, which your team sees in their credit history and the audit log.

When they have fewer than that, nothing changes and the command fails. They are taken in production, or with --test in test.`,
		Example: `voidhash person take-credits ada@example.com ai_credits 30 --reason "Given twice"`,
	}
	changeCredits(app, cmd, "voidhash person take-credits <person> <currency> <amount> --reason <text>", func() (map[string]any, error) {
		return map[string]any{}, nil
	}, -1)
	return cmd
}

// changeCredits makes cmd add, with a sign of 1, or take, with -1, the
// credits it names. bodyFor makes the rest of the request.
func changeCredits(app *cli.App, cmd *cobra.Command, usage string, bodyFor func() (map[string]any, error), sign int) {
	cli.SetArgs(cmd, personArg,
		cli.Arg{Name: "currency", Help: "The credit currency's code, name or id", Optional: true},
		cli.Arg{Name: "amount", Help: "How many credits", Optional: true})
	reason := cmd.Flags().String("reason", "", "Why, for your team, such as a ticket number; no personal data")
	key := cmd.Flags().String("idempotency-key", "", "Names the change, so running the command again with it changes nothing more")
	inTest := cmd.Flags().Bool("test", false, "Change their credits in test instead of production")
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
		found, err := paywalls.RequirePerson(ctx, app, projectID, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		currencies, err := catalog.ListCreditCurrencies(ctx, app, projectID)
		if err != nil {
			return err
		}
		currency, err := cli.RequireItem(ctx, app, catalog.CreditCurrencyKind, currencies.Items, cli.ArgAt(args, 1), usage)
		if err != nil {
			return err
		}
		amountText, err := app.RequireText(ctx, cli.ArgAt(args, 2), cli.TextPrompt{What: "the amount", Message: "How many", Usage: usage})
		if err != nil {
			return err
		}
		amount, err := strconv.Atoi(amountText)
		if err != nil || amount < 1 {
			return cli.Usagef("The amount is a whole number, 1 or more.")
		}
		why, err := app.RequireText(ctx, *reason, cli.TextPrompt{What: "--reason", Message: "Why, for your team", Usage: usage})
		if err != nil {
			return err
		}
		body, err := bodyFor()
		if err != nil {
			return err
		}
		body["personId"] = found.Value.Id
		body["amounts"] = map[string]int{currency.Code: sign * amount}
		body["reason"] = why
		params := &api.CreditsCreateTransactionParams{IdempotencyKey: *key}
		if params.IdempotencyKey == "" {
			var random [16]byte
			_, _ = rand.Read(random[:])
			params.IdempotencyKey = "cli:" + hex.EncodeToString(random[:])
		}
		result, err := cli.Fetch[creditResult](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.CreditsCreateTransactionWithBody(ctx, projectID, params, catalog.JSON, catalog.Body(body), inEnvironment(*inTest))
		})
		if err != nil {
			return err
		}
		label := paywalls.PersonKind.Label(found.Value)
		left := result.Value.Balances[currency.Code]
		if result.Value.TransactionId == nil {
			return cli.Failf("%s has %d %s, so %d can't be taken. Nothing changed.", cli.Printable(label), left, currency.Code, amount)
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(result)
		case cli.Quiet:
			app.Println(*result.Value.TransactionId)
			return nil
		}
		change := fmt.Sprintf("Gave %s %d %s", label, amount, currency.Code)
		if sign < 0 {
			change = fmt.Sprintf("Took %d %s from %s", amount, currency.Code, label)
		}
		app.Println(cli.Printable(fmt.Sprintf("%s (%s); they have %d now.", change, *result.Value.TransactionId, left)))
		return nil
	}
}
