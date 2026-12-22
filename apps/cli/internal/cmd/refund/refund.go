// Package refund holds `voidhash refund`: refunds people asked the App
// Store for, and how the app answers the store's questions about them.
package refund

import (
	"context"
	"fmt"
	"net/http"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type request = api.RefundRequest

// New creates `voidhash refund`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "refund",
		Aliases: []string{"refunds"},
		Short:   "Refunds people asked the App Store for, and what Apple is told about them.",
		Long: `Refunds people asked the App Store for, and what Apple is told about them. Apple asks your app about each request before it decides; Voidhash answers by your policies once you turn that on, and only about people who agreed or whom your terms cover. Apple decides.

This refunds nothing itself. 'voidhash sandbox refund' refunds a simulated purchase.`,
	}
	cmd.AddCommand(newList(app), newSettings(app), newPreference(app))
	return cmd
}

// inEnvironment asks for production's data, or for test's, which covers
// store sandbox purchases.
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

// preferences are the words a preference is given as, with what they ask of
// Apple.
var preferences = []cli.Choice[string]{
	{Title: "grant: ask Apple to refund in full", Value: "grant"},
	{Title: "decline: ask Apple to decline", Value: "decline"},
	{Title: "grant_prorated: ask Apple to refund the unused part (subscriptions only)", Value: "grant_prorated"},
	{Title: "none: send the facts without a preference", Value: "none"},
}

func preferenceWords() []string {
	words := make([]string, len(preferences))
	for index, one := range preferences {
		words[index] = one.Value
	}
	return words
}

// asked says what Apple was, or will be, told.
func asked(preference string) string {
	switch preference {
	case "grant":
		return "asks Apple to grant refunds"
	case "decline":
		return "asks Apple to decline refunds"
	case "grant_prorated":
		return "asks Apple to refund the unused part of subscriptions"
	case "none":
		return "sends Apple the facts without a preference"
	}
	return preference
}

var notAnswered = map[api.RefundRequestNotAnsweredReason]string{
	"answering_off":    "answering was off",
	"consent_denied":   "they refused",
	"consent_missing":  "no consent",
	"no_policy":        "no policy matched",
	"delivery_unknown": "product has no perk",
	"purchase_unknown": "purchase unknown",
	"person_erased":    "person erased",
	"decided_by_store": "Apple decided first",
	"deadline_passed":  "deadline passed",
	"refused_by_store": "Apple refused it",
}

// answer is what a request was answered with, or why it wasn't.
func answer(item request) string {
	switch item.Answer {
	case "pending":
		return "waiting"
	case "not_answered":
		if item.NotAnsweredReason == nil {
			return "not answered"
		}
		if reason, ok := notAnswered[*item.NotAnsweredReason]; ok {
			return "not answered: " + reason
		}
		return "not answered: " + string(*item.NotAnsweredReason)
	case "none":
		return "no preference"
	}
	return string(item.Answer)
}

func orDash(value *string) string {
	if value == nil {
		return "-"
	}
	return *value
}

// newList creates `voidhash refund list [--person <person>] [--test]`.
func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List refund requests, newest first: what Apple was told and what it decided.",
		Long:  "List refund requests, newest first: what Apple was told, or why nothing was sent, and what it decided. They are those of production, or with --test those of store sandbox purchases.",
		Example: `voidhash refund list
voidhash refund list --person ada@example.com --json
voidhash refund list --test`,
	}
	who := cmd.Flags().String("person", "", "Only this `person`'s: their email, distinct id or id")
	limit := cmd.Flags().Int("limit", 20, "How many of the newest requests to show, at most 100")
	isTest := cmd.Flags().Bool("test", false, "Those of store sandbox purchases, instead of production")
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
		params := &api.RefundRequestsListParams{Limit: limit}
		if *who != "" {
			found, err := paywalls.FindPerson(ctx, app, target.Project.Id, *who)
			if err != nil {
				return err
			}
			params.PersonId = &found.Value.Id
		}
		requests, info, err := cli.FetchPage[request](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RefundRequestsList(ctx, target.Project.Id, params, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(requests)
		case cli.Quiet:
			app.PrintIDs(requests)
			return nil
		}
		cli.PrintTable(app, []cli.Column[request]{
			{Header: "REQUESTED", Cell: func(item request) string { return app.FormatTimeAgo(item.RequestedAt) }},
			{Header: "PERSON", Cell: func(item request) string { return orDash(item.DistinctId) }},
			{Header: "PRODUCT", Cell: func(item request) string {
				if item.ProductName != nil {
					return *item.ProductName
				}
				return orDash(item.StoreProductId)
			}},
			{Header: "REASON", Cell: func(item request) string { return orDash(item.Reason) }},
			{Header: "ANSWER", Cell: answer},
			{Header: "OUTCOME", Cell: func(item request) string {
				if item.Outcome == "pending" {
					return "undecided"
				}
				return string(item.Outcome)
			}},
			{Header: "ID", Cell: func(item request) string { return item.Id }},
		}, requests.Items, "No refund requests yet. Apple reports each one to Voidhash through App Store Server Notifications.")
		if info.HasNextPage {
			app.Notef("Showing the %d newest. See one person's with --person.", *limit)
		}
		return nil
	}
	return cmd
}

var personArg = cli.Arg{Name: "person", Help: "The person's email, distinct id (the id your app identifies them by) or id", Optional: true}

// newPreference creates `voidhash refund preference`.
func newPreference(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "preference",
		Short: "What Apple is told about one person's refund requests, whatever your policies say.",
		Long:  "What Apple is told about one person's refund requests, whatever your policies say. It applies to requests not answered yet, in production or, with --test, in the store's sandbox. It never replaces the person's consent, and does nothing while answering is off. Apple decides.",
	}
	cmd.AddCommand(newPreferenceView(app), newPreferenceSet(app), newPreferenceClear(app))
	return cmd
}

func addPreferenceTestFlag(cmd *cobra.Command) *bool {
	return cmd.Flags().Bool("test", false, "For store sandbox purchases, instead of production")
}

func newPreferenceView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "view",
		Short:   "Show a person's refund preference.",
		Example: `voidhash refund preference view ada@example.com`,
	}
	cli.SetArgs(cmd, personArg)
	isTest := addPreferenceTestFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := paywalls.RequirePerson(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash refund preference view <person>")
		if err != nil {
			return err
		}
		preference, err := cli.Fetch[api.PersonRefundPreference](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RefundRequestsGetPreference(ctx, target.Project.Id, &api.RefundRequestsGetPreferenceParams{PersonId: &found.Value.Id}, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(preference)
		}
		name := paywalls.PersonKind.Label(found.Value)
		if preference.Value.Preference == nil {
			app.Println(cli.Printable(fmt.Sprintf("%s has no preference of their own; your policies decide.", name)))
			return nil
		}
		app.Println(cli.Printable(fmt.Sprintf("%s: %s (%s).", name, *preference.Value.Preference, asked(string(*preference.Value.Preference)))))
		return nil
	}
	return cmd
}

func newPreferenceSet(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "set",
		Short: "Set what Apple is told about a person's refund requests.",
		Long:  "Set what Apple is told about a person's refund requests, whatever your policies say: grant, decline, grant_prorated (the unused part, subscriptions only) or none (the facts without a preference). It stays until 'voidhash refund preference clear'.",
		Example: `voidhash refund preference set ada@example.com grant
voidhash refund preference set user-42 decline --test`,
	}
	cli.SetArgs(cmd, personArg, cli.Arg{Name: "preference", Help: "grant, decline, grant_prorated or none", Optional: true})
	cmd.ValidArgsFunction = func(_ *cobra.Command, args []string, _ string) ([]string, cobra.ShellCompDirective) {
		if len(args) == 1 {
			return preferenceWords(), cobra.ShellCompDirectiveNoFileComp
		}
		return nil, cobra.ShellCompDirectiveNoFileComp
	}
	isTest := addPreferenceTestFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		const usage = "voidhash refund preference set <person> <grant|decline|grant_prorated|none>"
		var passed *string
		if word := cli.ArgAt(args, 1); word != "" {
			if !isPreference(word) {
				return cli.Usagef("%q is not a preference.", word).WithHint("Pass grant, decline, grant_prorated or none.")
			}
			passed = &word
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := paywalls.RequirePerson(ctx, app, target.Project.Id, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		word, err := cli.RequireChoice(ctx, app, passed, cli.ChoicePrompt[string]{
			What: "the preference", Message: "What should Apple be told?", Usage: usage, Choices: preferences,
		})
		if err != nil {
			return err
		}
		set, err := cli.Fetch[api.PersonRefundPreference](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RefundRequestsSetPreferenceWithBody(ctx, target.Project.Id, paywalls.JSONContentType,
				paywalls.JSONBody(map[string]any{"personId": found.Value.Id, "preference": word}), inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(set)
		}
		app.Println(cli.Printable(fmt.Sprintf("Set %s for %s: Voidhash %s. That needs answering on, and their consent or terms that cover it. Apple decides.",
			word, paywalls.PersonKind.Label(found.Value), asked(word))))
		return nil
	}
	return cmd
}

func isPreference(word string) bool {
	for _, one := range preferences {
		if one.Value == word {
			return true
		}
	}
	return false
}

func newPreferenceClear(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "clear",
		Short:   "Clear a person's refund preference, so your policies decide again.",
		Example: `voidhash refund preference clear ada@example.com`,
	}
	cli.SetArgs(cmd, personArg)
	isTest := addPreferenceTestFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := paywalls.RequirePerson(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash refund preference clear <person>")
		if err != nil {
			return err
		}
		err = cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.RefundRequestsClearPreference(ctx, target.Project.Id, &api.RefundRequestsClearPreferenceParams{PersonId: &found.Value.Id}, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		app.Println(cli.Printable(fmt.Sprintf("Your policies decide about %s again.", paywalls.PersonKind.Label(found.Value))))
		return nil
	}
	return cmd
}
