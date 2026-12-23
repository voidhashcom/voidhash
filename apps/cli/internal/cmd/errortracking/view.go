package errortracking

import (
	"fmt"
	"net/http"
	"slices"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type (
	detail     = api.ErrorIssueDetail
	occurrence = api.ErrorIssueOccurrence
	frame      = api.ErrorIssueFrame
)

var mechanisms = map[api.ErrorIssueMechanism]string{
	"reported":            "reported with captureError",
	"unhandled_error":     "an error nothing handled",
	"unhandled_rejection": "a promise rejection nothing handled",
	"error_boundary":      "caught by an error boundary",
	"crash_report":        "a crash the system recorded",
}

// newView creates `voidhash error view <error>`.
func newView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "view",
		Short:   "Show an error: its stack, who had it, and in which versions.",
		Long:    "Show an error with the stack of its latest occurrence, the versions, devices and systems that had it, and how many of the people were in a free trial or paying at the time. That says who was affected, not that the error cost a sale.",
		Example: "voidhash error view error_u3Yk0mVq2sB8xWc1ZrT5dA\nvoidhash error view error_u3Yk0mVq2sB8xWc1ZrT5dA --all-frames",
	}
	cli.SetArgs(cmd, errorArg)
	days := addDaysFlag(cmd)
	allFrames := cmd.Flags().Bool("all-frames", false, "Show the calls of libraries and the system too")
	isTest := addTestFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		if err := checkDays(*days); err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		found, err := cli.Fetch[detail](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ErrorIssuesGet(ctx, target.Project.Id, args[0], &api.ErrorIssuesGetParams{Days: days}, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(found)
		}
		item := found.Value
		app.Println(cli.Printable(item.Type))
		if item.Message != "" {
			app.Println(cli.PrintableLines(item.Message))
		}
		app.Println("")
		app.Println(cli.FormatFields([]cli.Field{
			{Label: "Status", Value: statusOf(app, item)},
			{Label: "Kind", Value: fmt.Sprintf("%s, %s", item.Level, mechanisms[item.Mechanism])},
			{Label: fmt.Sprintf("Last %s", plural(*days, "day", "days")), Value: affected(item)},
			{Label: "First seen", Value: app.FormatDate(item.FirstSeenAt)},
			{Label: "Last seen", Value: app.FormatDate(item.LastSeenAt)},
			{Label: "Versions", Value: breakdown(item.Versions, func(row api.ErrorIssueVersion) (string, int) { return row.Name, row.Occurrences })},
			{Label: "Devices", Value: breakdown(item.Devices, func(row api.ErrorIssueDevice) (string, int) { return row.Name, row.Occurrences })},
			{Label: "Systems", Value: breakdown(item.Systems, func(row api.ErrorIssueSystem) (string, int) { return row.Name, row.Occurrences })},
			{Label: "ID", Value: item.Id},
		}))
		app.Println("")
		app.Println("Latest stack")
		app.Println(cli.PrintableLines(formatStack(item.Frames, *allFrames)))
		if item.FramesOmitted > 0 {
			app.Println(fmt.Sprintf("  %s left out of a stack too deep to show whole.", plural(item.FramesOmitted, "call was", "calls were")))
		}
		for _, cause := range item.Causes {
			app.Println("")
			app.Println(cli.Printable("Caused by " + title(cause.Type, cause.Message)))
			if len(cause.Frames) > 0 {
				app.Println(cli.PrintableLines(formatStack(cause.Frames, *allFrames)))
			}
		}
		noteSymbols(app, item)
		return nil
	}
	return cmd
}

// noteSymbols says what would make a stack readable that is not.
func noteSymbols(app *cli.App, item detail) {
	switch item.Symbols.Status {
	case api.ErrorIssueSymbolsStatusUnavailable:
		app.Notef("The uploaded symbols could not be read right now, so this is the stack of the released build. Try again in a moment.")
	case api.ErrorIssueSymbolsStatusComplete:
		if slices.ContainsFunc(item.Frames, func(call frame) bool { return call.IsInApp && call.Function == nil && call.Offset != nil }) {
			app.Notef("Calls of native Android libraries show as addresses. Voidhash cannot turn those into source lines yet.")
		}
	case api.ErrorIssueSymbolsStatusMissing:
		var names, commands []string
		for _, missing := range item.Symbols.Missing {
			names = append(names, missing.Name)
			if !slices.Contains(commands, missing.Command) {
				commands = append(commands, missing.Command)
			}
		}
		app.Notef("This stack is the released build's: no symbols of this build are uploaded for %s.", cli.Printable(strings.Join(names, ", ")))
		app.Notef("Upload them, and it shows your source, as do the errors before it:")
		for _, command := range commands {
			app.Notef("  %s", cli.Printable(command))
		}
	}
}

func statusOf(app *cli.App, item detail) string {
	switch {
	case item.Status == "resolved" && item.ResolvedVersion != nil:
		return "resolved in " + *item.ResolvedVersion
	case item.Status == "open" && item.ReopenedAt != nil && item.ReopenedVersion != nil:
		return fmt.Sprintf("open, came back in %s on %s", *item.ReopenedVersion, app.FormatDate(*item.ReopenedAt))
	}
	return string(item.Status)
}

func affected(item detail) string {
	text := plural(item.Occurrences, "time", "times")
	if item.People == 0 {
		return text + ", of nobody known"
	}
	text += " to " + plural(item.People, "person", "people")
	var who []string
	if item.PeopleInTrial > 0 {
		who = append(who, fmt.Sprintf("%d in a free trial", item.PeopleInTrial))
	}
	if item.PeoplePaying > 0 {
		who = append(who, fmt.Sprintf("%d paying", item.PeoplePaying))
	}
	if len(who) > 0 {
		text += ": " + strings.Join(who, ", ")
	}
	return text
}

// breakdown names the first few of rows, the most frequent first.
func breakdown[T any](rows []T, read func(T) (name string, occurrences int)) string {
	var named []string
	for index, row := range rows {
		if index == 5 {
			named = append(named, fmt.Sprintf("%d more", len(rows)-index))
			break
		}
		name, occurrences := read(row)
		if name == "" {
			name = "unknown"
		}
		named = append(named, fmt.Sprintf("%s (%d)", name, occurrences))
	}
	if len(named) == 0 {
		return "-"
	}
	return strings.Join(named, ", ")
}

// formatStack lays out a stack, innermost call first. The calls of
// libraries and the system are counted rather than shown, unless there are
// no others.
func formatStack(frames []frame, all bool) string {
	if len(frames) == 0 {
		return "  The platform gave no stack."
	}
	own := false
	for _, call := range frames {
		own = own || call.IsInApp
	}
	var lines []string
	hidden := 0
	flush := func() {
		if hidden > 0 {
			lines = append(lines, fmt.Sprintf("  … %s of libraries or the system", plural(hidden, "call", "calls")))
			hidden = 0
		}
	}
	for _, call := range frames {
		if own && !all && !call.IsInApp {
			hidden++
			continue
		}
		flush()
		lines = append(lines, "  "+formatFrame(call))
	}
	flush()
	return strings.Join(lines, "\n")
}

func formatFrame(call frame) string {
	name := orDash(call.Function)
	if call.Module != nil && call.Function != nil {
		name = *call.Module + "." + *call.Function
	}
	switch {
	case call.File != nil && call.Line != nil && call.Column != nil:
		return fmt.Sprintf("%s  %s:%d:%d", name, *call.File, *call.Line, *call.Column)
	case call.File != nil && call.Line != nil:
		return fmt.Sprintf("%s  %s:%d", name, *call.File, *call.Line)
	case call.File != nil:
		return name + "  " + *call.File
	case call.Image != nil && call.Offset != nil:
		return fmt.Sprintf("%s  %s + 0x%x", name, *call.Image, *call.Offset)
	case call.Image != nil:
		return name + "  " + *call.Image
	}
	return name
}

// newOccurrences creates `voidhash error occurrences <error>`.
func newOccurrences(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "occurrences",
		Short: "List the times an error happened, the latest first.",
		Long:  "List the times an error happened, the latest first: to whom, in which version and on what. Of an error that happens very often only a sample is kept, and FOR says how many each one stands for. --json has each one's stack and properties.",
		Example: `voidhash error occurrences error_u3Yk0mVq2sB8xWc1ZrT5dA
voidhash error occurrences error_u3Yk0mVq2sB8xWc1ZrT5dA --limit 1 --json`,
	}
	cli.SetArgs(cmd, errorArg)
	limit := cmd.Flags().Int("limit", 20, "How many of the latest to show, at most 100")
	isTest := addTestFlag(cmd)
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
		occurrences, info, err := cli.FetchPage[occurrence](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ErrorIssuesListOccurrences(ctx, target.Project.Id, args[0], &api.ErrorIssuesListOccurrencesParams{Limit: limit}, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(occurrences)
		case cli.Quiet:
			app.PrintIDs(occurrences)
			return nil
		}
		cli.PrintTable(app, []cli.Column[occurrence]{
			{Header: "HAPPENED", Cell: func(item occurrence) string { return app.FormatTimeAgo(item.OccurredAt) }},
			{Header: "PERSON", Cell: func(item occurrence) string { return orDash(item.DistinctId) }},
			{Header: "VERSION", Cell: func(item occurrence) string { return orDash(item.AppVersion) }},
			{Header: "DEVICE", Cell: func(item occurrence) string { return orDash(item.Device) }},
			{Header: "SYSTEM", Cell: func(item occurrence) string { return orDash(item.System) }},
			{Header: "FOR", Cell: func(item occurrence) string { return fmt.Sprint(item.Represents) }},
			{Header: "ID", Cell: func(item occurrence) string { return item.Id }},
		}, occurrences.Items, "None of its occurrences are kept anymore.")
		if info.HasNextPage {
			app.Notef("Showing the latest %d. See more with --limit.", *limit)
		}
		return nil
	}
	return cmd
}
