package ads

import (
	"context"
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"strconv"
	"strings"

	"github.com/spf13/cobra"
	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

var linkKind = cli.ItemKind[api.AttributionLink]{
	Noun: "attribution link", ListCommand: "voidhash ads link list", CreateCommand: "voidhash ads link create",
	ID:    func(l api.AttributionLink) string { return l.Id },
	Label: func(l api.AttributionLink) string { return l.Name + " (" + l.Code + ")" },
	Keys:  func(l api.AttributionLink) []string { return []string{l.Code} },
	Names: func(l api.AttributionLink) []string { return []string{l.Name} },
}

// listLinks reads the team's links, or the ones people created in the app.
func listLinks(ctx context.Context, app *cli.App, project string, createdInApp bool) (cli.List[api.AttributionLink], error) {
	query := api.AttributionLinksListParams{}
	if createdInApp {
		filter := api.AttributionLinksListParamsIsCreatedInApp(strconv.FormatBool(createdInApp))
		query.IsCreatedInApp = &filter
	}
	return cli.ListAll[api.AttributionLink](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		query.Cursor = page.Cursor
		query.Limit = page.Limit
		return c.AttributionLinksList(ctx, project, &query)
	})
}

func linkID(ctx context.Context, app *cli.App, project, text string) (string, error) {
	if strings.HasPrefix(text, "alink_") {
		return text, nil
	}
	links, err := listLinks(ctx, app, project, false)
	if err != nil {
		return "", err
	}
	match, err := cli.RequireItem(ctx, app, linkKind, links.Items, text, "voidhash ads link view <link>")
	return match.Id, err
}

func linkState(l api.AttributionLink) string {
	if l.ArchivedAt != nil {
		return "archived"
	}
	return "active"
}

func newLink(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{Use: "link", Short: "Manage short links to your app and its store listings."}
	list := &cobra.Command{
		Use: "list", Short: "List active and archived attribution links.",
		Long:    "List your team's active and archived attribution links, or with --created-in-app the ones people created in your app with createLink().",
		Example: "voidhash ads link list --created-in-app",
	}
	createdInApp := list.Flags().Bool("created-in-app", false, "Only links people created in your app")
	project := cli.AddProjectFlag(list)
	output := cli.AddOutputFlags(list)
	list.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		links, err := listLinks(ctx, app, target.Project.Id, *createdInApp)
		if err != nil {
			return err
		}
		if mode == cli.JSON {
			return app.PrintJSON(links)
		}
		if mode == cli.Quiet {
			app.PrintIDs(links)
			return nil
		}
		if *createdInApp {
			cli.PrintTable(app, []cli.Column[api.AttributionLink]{
				{Header: "PATH", Cell: func(l api.AttributionLink) string { return orDash(l.DeepLinkPath) }},
				{Header: "URL", Cell: func(l api.AttributionLink) string { return l.Url }},
				{Header: "PERSON", Cell: func(l api.AttributionLink) string { return orDash(l.CreatedByPersonId) }},
				{Header: "STATUS", Cell: linkState},
				{Header: "CLICKS", Cell: func(l api.AttributionLink) string { return strconv.Itoa(l.ClickCount) }},
				{Header: "INSTALLS", Cell: func(l api.AttributionLink) string { return strconv.Itoa(l.InstallCount) }},
				{Header: "BROUGHT BACK", Cell: func(l api.AttributionLink) string { return strconv.Itoa(l.ReengagementCount) }},
				{Header: "ID", Cell: func(l api.AttributionLink) string { return l.Id }},
			}, links.Items, "Nobody has created a link in your app.")
			return nil
		}
		cli.PrintTable(app, []cli.Column[api.AttributionLink]{
			{Header: "NAME", Cell: func(l api.AttributionLink) string { return l.Name }},
			{Header: "URL", Cell: func(l api.AttributionLink) string { return l.Url }},
			{Header: "STATUS", Cell: linkState},
			{Header: "CLICKS", Cell: func(l api.AttributionLink) string { return strconv.Itoa(l.ClickCount) }},
			{Header: "INSTALLS", Cell: func(l api.AttributionLink) string { return strconv.Itoa(l.InstallCount) }},
			{Header: "BROUGHT BACK", Cell: func(l api.AttributionLink) string { return strconv.Itoa(l.ReengagementCount) }},
			{Header: "ID", Cell: func(l api.AttributionLink) string { return l.Id }},
		}, links.Items, "No attribution links. Create one with 'voidhash ads link create'.")
		return nil
	}
	qr := &cobra.Command{Use: "qr-code", Short: "Print the link's QR code as SVG.", Example: "voidhash ads link qr-code spring > spring.svg"}
	cli.SetArgs(qr, cli.Arg{Name: "link", Help: "The link's id, code or name", Optional: true})
	qrProject := cli.AddProjectFlag(qr)
	qrJSON := cli.AddJSONFlag(qr)
	qr.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *qrProject)
		if err != nil {
			return err
		}
		id, err := linkID(ctx, app, target.Project.Id, cli.ArgAt(args, 0))
		if err != nil {
			return err
		}
		code, err := cli.Fetch[api.AttributionLinkQrCode](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AttributionLinksGetQrCode(ctx, target.Project.Id, id)
		})
		if err != nil {
			return err
		}
		if *qrJSON {
			return app.PrintJSON(code)
		}
		_, err = io.WriteString(app.Stdout, code.Value.Svg)
		return err
	}
	cmd.AddCommand(list, qr)
	for _, verb := range []string{"view", "create", "edit", "archive", "unarchive"} {
		cmd.AddCommand(linkCommand(app, verb))
	}
	return cmd
}

func linkCommand(app *cli.App, verb string) *cobra.Command {
	cmd := &cobra.Command{Use: verb, Short: map[string]string{"view": "Show a link's destinations, campaign and clicks.", "create": "Create a short link with a permanent code.", "edit": "Edit an existing link. Supplied maps replace all entries.", "archive": "Stop serving a link and reserve its code.", "unarchive": "Resume serving a link at its original URL."}[verb]}
	f := cmd.Flags()
	if verb == "create" {
		cli.SetArgs(cmd, cli.Arg{Name: "name", Help: "A name for the link", Optional: true})
		f.String("code", "", "Permanent short code (generated if omitted)")
		f.String("idempotency-key", "", "Reuse this key to retry the same create")
		cmd.Example = "voidhash ads link create Spring --code spring --path /offers --campaign utm_source=newsletter"
	} else {
		cli.SetArgs(cmd, cli.Arg{Name: "link", Help: "The link's id, code or name", Optional: true})
	}
	if verb == "edit" {
		f.String("name", "", "New name")
	}
	fields := []struct{ flag, key, help string }{
		{"path", "deepLinkPath", "Path in the app beginning with /"},
		{"ios-url", "iosFallbackUrl", "HTTPS fallback for iOS"},
		{"android-url", "androidFallbackUrl", "HTTPS fallback for Android"},
		{"web-url", "webFallbackUrl", "HTTPS fallback for other platforms"},
	}
	if verb == "create" || verb == "edit" {
		for _, field := range fields {
			f.String(field.flag, "", field.help+" (empty to clear)")
		}
		f.StringArray("campaign", nil, "Campaign key=value, repeat for each or pass an empty value to clear")
		f.StringArray("data", nil, "Public app data key=value, repeat for each or pass an empty value to clear")
		f.String("preview-title", "", "Title messengers show for the link (empty to clear the preview)")
		f.String("preview-description", "", "Description under the preview title")
		f.String("preview-image", "", "Address of the preview image")
	}
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	var yes *bool
	if verb != "view" && verb != "create" {
		yes = cli.AddYesFlag(cmd)
	}
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		body := reports.Body{}
		if verb == "create" || verb == "edit" {
			for _, field := range fields {
				if f.Changed(field.flag) {
					v, _ := f.GetString(field.flag)
					if v == "" {
						body[field.key] = nil
					} else {
						body[field.key] = v
					}
				}
			}
			for _, key := range []string{"campaign", "data"} {
				if !f.Changed(key) {
					continue
				}
				entries, _ := f.GetStringArray(key)
				m := map[string]string{}
				for _, entry := range entries {
					if entry == "" && len(entries) == 1 {
						break
					}
					k, v, ok := strings.Cut(entry, "=")
					if !ok || k == "" {
						return cli.Usagef("--%s takes key=value.", key)
					}
					m[k] = v
				}
				body[key] = m
			}
			// The API replaces the preview as a whole, so a title goes with every change to it.
			title, _ := f.GetString("preview-title")
			description, _ := f.GetString("preview-description")
			image, _ := f.GetString("preview-image")
			switch {
			case title != "":
				body["preview"] = reports.Body{"title": title}.Text("description", description).Text("imageUrl", image)
			case description != "" || image != "":
				return cli.Usagef("--preview-description and --preview-image need --preview-title. They replace the whole preview.")
			case f.Changed("preview-title"):
				body["preview"] = nil
			}
		}
		if verb == "create" {
			name, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "link name", Message: "Link name", Usage: "voidhash ads link create <name>"})
			if err != nil {
				return err
			}
			body["name"] = name
			code, _ := f.GetString("code")
			body.Text("code", code)
		} else if verb == "edit" {
			name, _ := f.GetString("name")
			body.Text("name", name)
			if len(body) == 0 {
				return cli.Usagef("Nothing to change.").WithHint("See 'voidhash ads link edit --help'.")
			}
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		projectID := target.Project.Id
		var id string
		if verb != "create" {
			id, err = linkID(ctx, app, projectID, cli.ArgAt(args, 0))
			if err != nil {
				return err
			}
		}
		if yes != nil {
			if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Apply %s to link %s in %s for everyone who opens it?", verb, id, target.Label())); err != nil {
				return err
			}
		}
		link, err := cli.Fetch[api.AttributionLink](ctx, app, func(c *api.Client) (*http.Response, error) {
			switch verb {
			case "view":
				return c.AttributionLinksGet(ctx, projectID, id)
			case "create":
				params := &api.AttributionLinksCreateParams{}
				if f.Changed("idempotency-key") {
					key, _ := f.GetString("idempotency-key")
					params.IdempotencyKey = &key
				}
				return c.AttributionLinksCreateWithBody(ctx, projectID, params, reports.ContentType, body.Reader())
			case "edit":
				return c.AttributionLinksUpdateWithBody(ctx, projectID, id, reports.ContentType, body.Reader())
			case "archive":
				return c.AttributionLinksArchive(ctx, projectID, id, &api.AttributionLinksArchiveParams{})
			default:
				return c.AttributionLinksUnarchive(ctx, projectID, id, &api.AttributionLinksUnarchiveParams{})
			}
		})
		if err != nil {
			return err
		}
		l := link.Value
		campaign, _ := json.Marshal(l.Campaign)
		data, _ := json.Marshal(l.Data)
		preview := "-"
		// The API sends null for a link without one, which leaves the title empty.
		if l.Preview.Title != "" {
			preview = l.Preview.Title
		}
		return app.PrintItem(mode, link, cli.FormatFields([]cli.Field{
			{Label: "Name", Value: l.Name}, {Label: "ID", Value: l.Id}, {Label: "URL", Value: l.Url}, {Label: "State", Value: linkState(l)}, {Label: "Clicks", Value: strconv.Itoa(l.ClickCount)}, {Label: "Installs", Value: strconv.Itoa(l.InstallCount)}, {Label: "Brought back", Value: strconv.Itoa(l.ReengagementCount)},
			{Label: "Path", Value: orDash(l.DeepLinkPath)}, {Label: "iOS", Value: orDash(l.IosFallbackUrl)}, {Label: "Android", Value: orDash(l.AndroidFallbackUrl)}, {Label: "Web", Value: orDash(l.WebFallbackUrl)},
			{Label: "Campaign", Value: string(campaign)}, {Label: "App data", Value: string(data)}, {Label: "Preview", Value: preview}, {Label: "Created by", Value: orDash(l.CreatedByPersonId)},
		}))
	}
	return cmd
}
