// Package inbox holds `voidhash inbox`: what the signed-in person may have to
// react to in a project, such as tasks assigned to them, mentions, and the
// notices their organization sent them.
package inbox

import (
	"context"
	"fmt"
	"net/http"
	"strings"
	"unicode/utf8"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type item = api.InboxItemJsonEncoding

// New creates `voidhash inbox`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "inbox",
		Short: "Your inbox in an app: tasks for you, mentions and notices.",
		Long:  "What you may have to react to in an app: tasks assigned to you, mentions, changes to what you follow, and the notices your organization sent you. A notice is in the inbox of each of the organization's apps; reading or archiving it in one does so in all.",
	}
	cmd.AddCommand(newList(app), newRead(app), newMark(app, unreadAction), newMark(app, archiveAction), newMark(app, unarchiveAction))
	return cmd
}

var itemArg = cli.Arg{Name: "item", Help: "An inbox item's id, as 'voidhash inbox list' shows; repeat for each", Optional: true, Variadic: true}

// isNotice reports whether the item is a notice the organization sent.
func isNotice(i item) bool { return i.SubjectType == "notice" }

func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "list",
		Short:   "List your inbox in the app, latest first.",
		Long:    "List your inbox in the app, latest first. --notices lists only the notices your organization sent you, which are the same in each of its apps.",
		Example: "voidhash inbox list\nvoidhash inbox list --unread\nvoidhash inbox list --notices\nvoidhash inbox list --archived --app acme/app",
	}
	unreadOnly := cmd.Flags().Bool("unread", false, "Leave out what you have read")
	archived := cmd.Flags().Bool("archived", false, "List the archive instead of the inbox")
	noticesOnly := cmd.Flags().Bool("notices", false, "List only the notices your organization sent you")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		if *unreadOnly && *archived {
			return cli.Usagef("--unread and --archived can't be used together: archived items are always read.").
				WithHint("Run it as: voidhash inbox list --unread, or voidhash inbox list --archived")
		}
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		params := &api.InboxListParams{}
		if *unreadOnly {
			value := api.InboxListParamsIsUnreadTrue
			params.IsUnread = &value
		}
		if *archived {
			value := api.InboxListParamsIsArchivedTrue
			params.IsArchived = &value
		}
		if *noticesOnly {
			value := api.InboxListParamsIsNoticeTrue
			params.IsNotice = &value
		}
		items, err := cli.ListAll[item](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			params.Cursor, params.Limit = page.Cursor, page.Limit
			return c.InboxList(ctx, target.Project.Id, params)
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(items)
		case cli.Quiet:
			app.PrintIDs(items)
			return nil
		}
		if len(items.Items) == 0 {
			empty := "Nothing in your inbox in " + target.Label() + "."
			switch {
			case *noticesOnly && *archived:
				empty = "No archived notices in " + target.Label() + "."
			case *noticesOnly && *unreadOnly:
				empty = "No unread notices in " + target.Label() + "."
			case *noticesOnly:
				empty = "No notices in " + target.Label() + "."
			case *archived:
				empty = "Nothing archived in " + target.Label() + "."
			case *unreadOnly:
				empty = "Nothing unread in " + target.Label() + "."
			}
			app.Println(cli.PrintableLines(empty))
			return nil
		}
		marked := false
		app.Println(formatItems(app, items.Items, func(i item) string {
			switch {
			case isNotice(i) && i.Notice.IsUrgent && i.Notice.ResolvedAt == nil:
				marked = true
				return "!"
			case i.ReadAt == nil:
				marked = true
				return "•"
			}
			return " "
		}))
		if marked {
			app.Notef("• unread, ! needs action. Mark them read with 'voidhash inbox read --all'.")
		}
		return nil
	}
	return cmd
}

// formatItems lays the items out as a table, with each notice's text on the
// line under its title.
func formatItems(app *cli.App, items []item, mark func(item) string) string {
	lines := strings.Split(cli.FormatTable([]cli.Column[item]{
		{Header: " ", Cell: mark},
		{Header: "WHEN", Cell: func(i item) string { return app.FormatTimeAgo(i.OccurredAt) }},
		{Header: "KIND", Cell: func(i item) string {
			if isNotice(i) {
				return string(i.Notice.Category) + " notice"
			}
			return i.Kind
		}},
		{Header: "TITLE", Cell: func(i item) string { return i.Title }},
		{Header: "WHERE", Cell: func(i item) string {
			if i.Place == nil {
				return "-"
			}
			return *i.Place
		}},
		{Header: "ID", Cell: func(i item) string { return i.Id }},
	}, items, nil), "\n")
	indent := strings.Repeat(" ", utf8.RuneCountInString(lines[0][:strings.Index(lines[0], "TITLE")]))
	out := []string{app.Style().Bold(lines[0])}
	for index, i := range items {
		out = append(out, lines[index+1])
		if isNotice(i) && i.Notice.Body != "" {
			for _, line := range strings.Split(cli.PrintableLines(i.Notice.Body), "\n") {
				out = append(out, indent+line)
			}
		}
	}
	return strings.Join(out, "\n")
}

// printUnread prints what marking and archiving answer with: how many items
// are still unread.
func printUnread(app *cli.App, asJSON bool, unread cli.Object[api.InboxUnreadCountJsonEncoding], done string) error {
	if asJSON {
		return app.PrintJSON(unread)
	}
	app.Println(fmt.Sprintf("%s. %d unread left.", done, unread.Value.Count))
	return nil
}

func newRead(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "read",
		Short:   "Mark inbox items read, or the whole inbox with --all.",
		Example: "voidhash inbox read inbox_123 inbox_456\nvoidhash inbox read --all",
	}
	cli.SetArgs(cmd, itemArg)
	all := cmd.Flags().Bool("all", false, "Mark the whole inbox read")
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		if *all == (len(args) > 0) {
			return cli.Usagef("Name the items to mark read, or pass --all.").
				WithHint("Run it as: voidhash inbox read <item>... or voidhash inbox read --all")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		body := api.MarkInboxReadBodyJsonEncoding{}
		if !*all {
			body.ItemIds = &args
		}
		unread, err := cli.Fetch[api.InboxUnreadCountJsonEncoding](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.InboxMarkRead(ctx, target.Project.Id, body)
		})
		if err != nil {
			return err
		}
		return printUnread(app, *asJSON, unread, "Marked read")
	}
	return cmd
}

// mark is one of the actions on named inbox items, and the call that does it.
type mark struct {
	use, short, example, verb, done string
	send                            func(*api.Client, context.Context, string, api.InboxSelectionBodyJsonEncoding, ...api.RequestEditorFn) (*http.Response, error)
}

var (
	unreadAction = mark{
		use: "unread", short: "Mark inbox items unread.", example: "voidhash inbox unread inbox_123",
		verb: "mark unread", done: "Marked unread", send: (*api.Client).InboxMarkUnread,
	}
	archiveAction = mark{
		use: "archive", short: "Archive inbox items, which also marks them read.", example: "voidhash inbox archive inbox_123 inbox_456",
		verb: "archive", done: "Archived", send: (*api.Client).InboxArchive,
	}
	unarchiveAction = mark{
		use: "unarchive", short: "Bring archived inbox items back to the inbox.", example: "voidhash inbox unarchive inbox_123",
		verb: "bring back", done: "Moved back to the inbox", send: (*api.Client).InboxUnarchive,
	}
)

func newMark(app *cli.App, action mark) *cobra.Command {
	cmd := &cobra.Command{Use: action.use, Short: action.short, Example: action.example}
	cli.SetArgs(cmd, itemArg)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		if len(args) == 0 {
			return cli.Usagef("Name the items to %s.", action.verb).
				WithHint(fmt.Sprintf("Run it as: voidhash inbox %s <item>...; 'voidhash inbox list' shows their ids.", action.use))
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		body := api.InboxSelectionBodyJsonEncoding{ItemIds: args}
		unread, err := cli.Fetch[api.InboxUnreadCountJsonEncoding](ctx, app, func(c *api.Client) (*http.Response, error) {
			return action.send(c, ctx, target.Project.Id, body)
		})
		if err != nil {
			return err
		}
		return printUnread(app, *asJSON, unread, action.done)
	}
	return cmd
}
