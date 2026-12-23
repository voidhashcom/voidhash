// Package errortracking holds `voidhash error`: the errors and crashes an
// app reports, grouped by where they come from.
package errortracking

import (
	"context"
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type issue = api.ErrorIssue

// New creates `voidhash error`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "error",
		Aliases: []string{"errors"},
		Short:   "Errors and crashes your apps report: list, inspect and resolve.",
		Long: `Errors and crashes your apps report, those that come from the same place as one: list them, see one with its stack and who had it, and resolve or ignore it.

A resolved error opens again by itself when a newer version of the app has it. These are production's; pass --test for those of a test key.`,
	}
	cmd.AddCommand(newList(app), newView(app), newOccurrences(app),
		newDecision(app, decision{
			use: "resolve", status: "resolved",
			short:   "Mark an error as fixed.",
			long:    "Mark an error as fixed. It opens again by itself when an app version newer than the fixed one has it. Without --version the fixed version is the newest that had the error so far.",
			example: "voidhash error resolve error_u3Yk0mVq2sB8xWc1ZrT5dA\nvoidhash error resolve error_u3Yk0mVq2sB8xWc1ZrT5dA --version 2.4.1",
		}),
		newDecision(app, decision{
			use: "ignore", status: "ignored",
			short:   "Ignore an error. It stays ignored until you reopen it.",
			long:    "Ignore an error. It is still counted, and stays ignored in newer versions too, until 'voidhash error reopen'.",
			example: "voidhash error ignore error_u3Yk0mVq2sB8xWc1ZrT5dA",
		}),
		newDecision(app, decision{
			use: "reopen", status: "open",
			short:   "Open a resolved or ignored error again.",
			long:    "Open a resolved or ignored error again.",
			example: "voidhash error reopen error_u3Yk0mVq2sB8xWc1ZrT5dA",
		}))
	return cmd
}

func addTestFlag(cmd *cobra.Command) *bool {
	return cmd.Flags().Bool("test", false, "Errors sent with a test key, instead of production; a secret key always reads its own environment")
}

func addDaysFlag(cmd *cobra.Command) *int {
	return cmd.Flags().Int("days", 14, "How many days to read, ending today, at most 90")
}

func checkDays(days int) error {
	if days < 1 || days > 90 {
		return cli.Usagef("--days takes 1 to 90.")
	}
	return nil
}

// inEnvironment asks for production's errors, or for test's.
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

// title is an error on one line, short enough for a table.
func title(kind, message string) string {
	line, _, _ := strings.Cut(strings.TrimSpace(message), "\n")
	text := kind
	if line != "" {
		text += ": " + line
	}
	if letters := []rune(text); len(letters) > 80 {
		return string(letters[:79]) + "…"
	}
	return text
}

func orDash(value *string) string {
	if value == nil || *value == "" {
		return "-"
	}
	return *value
}

func plural(count int, one, many string) string {
	if count == 1 {
		return "1 " + one
	}
	return fmt.Sprintf("%d %s", count, many)
}

// newList creates `voidhash error list`.
func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List the errors of the last days, the latest first.",
		Long:  "List the errors of the last days that are open, the latest first. --status shows the others, and --sort puts the most frequent or the ones most people had first.",
		Example: `voidhash error list
voidhash error list --sort people --days 7
voidhash error list --app-version 2.4.0 --platform ios
voidhash error list --status all --json`,
	}
	status := cli.AddChoiceFlag(cmd, "status", "", []string{"open", "resolved", "ignored", "all"}, "open", "Which errors to show")
	sort := cli.AddChoiceFlag(cmd, "sort", "", []string{"last-seen", "occurrences", "people"}, "last-seen", "What comes first")
	version := cmd.Flags().String("app-version", "", "Only what happened in this `version` of the app")
	platform := cmd.Flags().String("platform", "", "Only what happened on this `platform`: ios, android, web")
	days := addDaysFlag(cmd)
	limit := cmd.Flags().Int("limit", 20, "How many errors to show, at most 100")
	isTest := addTestFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if err := checkDays(*days); err != nil {
			return err
		}
		if *limit < 1 || *limit > 100 {
			return cli.Usagef("--limit takes 1 to 100.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		sorted := api.ErrorIssuesListParamsSort(strings.ReplaceAll(*sort, "-", "_"))
		params := &api.ErrorIssuesListParams{Limit: limit, Days: days, Sort: &sorted}
		if *status != "all" {
			wanted := api.ErrorIssuesListParamsStatus(*status)
			params.Status = &wanted
		}
		if *version != "" {
			params.Version = version
		}
		if *platform != "" {
			params.Platform = platform
		}
		errors, info, err := cli.FetchPage[issue](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ErrorIssuesList(ctx, target.Project.Id, params, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(errors)
		case cli.Quiet:
			app.PrintIDs(errors)
			return nil
		}
		columns := []cli.Column[issue]{
			{Header: "ERROR", Cell: func(item issue) string { return title(item.Type, item.Message) }},
			{Header: "TIMES", Cell: func(item issue) string { return fmt.Sprint(item.Occurrences) }},
			{Header: "PEOPLE", Cell: func(item issue) string { return fmt.Sprint(item.People) }},
			{Header: "VERSION", Cell: func(item issue) string { return orDash(item.LatestVersion) }},
			{Header: "LAST SEEN", Cell: func(item issue) string { return app.FormatTimeAgo(item.LastSeenAt) }},
		}
		if *status == "all" {
			columns = append(columns, cli.Column[issue]{Header: "STATUS", Cell: func(item issue) string { return string(item.Status) }})
		}
		columns = append(columns, cli.Column[issue]{Header: "ID", Cell: func(item issue) string { return item.Id }})
		cli.PrintTable(app, columns, errors.Items, empty(*status, *days, *isTest))
		if info.HasNextPage {
			app.Notef("Showing the first %d. See more with --limit.", *limit)
		}
		return nil
	}
	return cmd
}

func empty(status string, days int, isTest bool) string {
	which := status + " "
	if status == "all" {
		which = ""
	}
	where := ""
	if isTest {
		where = " from test keys"
	}
	return fmt.Sprintf("No %serrors%s in the last %s.", which, where, plural(days, "day", "days"))
}

var errorArg = cli.Arg{Name: "error", Help: "The error's id, error_..., from 'voidhash error list'"}

// decision is a status a command gives an error.
type decision struct {
	use, status, short, long, example string
}

func newDecision(app *cli.App, to decision) *cobra.Command {
	cmd := &cobra.Command{Use: to.use, Short: to.short, Long: to.long, Example: to.example}
	cli.SetArgs(cmd, errorArg)
	version := new(string)
	if to.status == "resolved" {
		version = cmd.Flags().String("version", "", "The app `version` that fixes it")
	}
	isTest := addTestFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		body := map[string]any{"status": to.status}
		if *version != "" {
			body["version"] = *version
		}
		updated, err := cli.Fetch[issue](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ErrorIssuesUpdateWithBody(ctx, target.Project.Id, args[0], paywalls.JSONContentType, paywalls.JSONBody(body), inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(updated)
		}
		name := title(updated.Value.Type, updated.Value.Message)
		message := fmt.Sprintf("Opened %s again.", name)
		switch to.status {
		case "resolved":
			after := "a newer version"
			if updated.Value.ResolvedVersion != nil {
				after = "a version newer than " + *updated.Value.ResolvedVersion
			}
			message = fmt.Sprintf("Resolved %s. It opens again if %s has it.", name, after)
		case "ignored":
			message = fmt.Sprintf("Ignoring %s until you reopen it.", name)
		}
		app.Println(cli.Printable(message))
		return nil
	}
	return cmd
}
