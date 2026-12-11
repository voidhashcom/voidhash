// Package notices holds `voidhash notices`: how the notices an organization
// sends the signed-in person, such as billing and security notices, reach them.
package notices

import (
	"bytes"
	"encoding/json"
	"fmt"
	"net/http"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// New creates `voidhash notices`. The notices themselves are in the inbox of
// each of the organization's projects, `voidhash inbox`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "notices",
		Aliases: []string{"notice"},
		Short:   "Choose how your organizations' notices reach you; read them with 'voidhash inbox list'.",
	}
	cmd.AddCommand(
		newPreferences(app),
		newMoved("list", "voidhash inbox list --notices", "archived"),
		newMoved("read", "voidhash inbox read", "all"),
		newMoved("archive", "voidhash inbox archive"),
		newMoved("unarchive", "voidhash inbox unarchive"),
	)
	return cmd
}

// newMoved keeps a subcommand of the earlier `voidhash notices`, whose notices
// are now read in a project's inbox, so a script that runs it learns what to
// run instead. It is no alias of the inbox command: that one is project-scoped
// and takes other flags. It takes the flags and arguments it took before, and
// any others, without reading them, and is left out of --help.
func newMoved(use, replacement string, boolFlags ...string) *cobra.Command {
	cmd := &cobra.Command{
		Use:                use,
		Short:              "Removed: run '" + replacement + "'.",
		Hidden:             true,
		DisableFlagParsing: true,
		Args:               cobra.ArbitraryArgs,
		RunE: func(cmd *cobra.Command, _ []string) error {
			return cli.Usagef("'%s' was removed: notices are in the inbox of each of your organization's apps.", cmd.CommandPath()).
				WithHint("Run " + replacement + " instead.")
		},
	}
	const ignored = "Ignored; taken as earlier versions did"
	for _, name := range boolFlags {
		cmd.Flags().Bool(name, false, ignored)
	}
	cmd.Flags().String("org", "", ignored)
	cmd.Flags().Bool("json", false, ignored)
	if use == "list" {
		cmd.Flags().BoolP("quiet", "q", false, ignored)
	}
	return cmd
}

func onOff(value bool) string {
	if value {
		return "on"
	}
	return "off"
}

func newPreferences(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "preferences",
		Short: "Show or change how each category of notices reaches you, and their language.",
		Long:  "Show or change how each category of notices reaches you, and their language. Without flags it shows them. Billing, legal and security notices always reach you.",
		Example: `voidhash notices preferences
voidhash notices preferences --category product --email off
voidhash notices preferences --locale cs`,
	}
	categories := []string{"billing", "legal", "security", "account", "integrations", "product"}
	category := cli.AddChoiceFlag(cmd, "category", "", categories, "", "The category to change, with --inbox or --email")
	inbox := cli.AddChoiceFlag(cmd, "inbox", "", []string{"on", "off"}, "", "Whether its notices appear in your inbox")
	email := cli.AddChoiceFlag(cmd, "email", "", []string{"on", "off"}, "", "Whether its notices are emailed to you")
	locale := cli.AddChoiceFlag(cmd, "locale", "", []string{"en", "cs"}, "", "The language of your notices, in every organization")
	org := cli.AddOrgFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		if (*inbox != "" || *email != "") != (*category != "") {
			return cli.Usagef("Pass --category with --inbox or --email.").
				WithHint("Run it as: voidhash notices preferences --category product --email off")
		}
		organization, err := app.ResolveOrganization(ctx, *org)
		if err != nil {
			return err
		}
		// Only what was passed is sent; what is left out keeps its setting.
		body := map[string]any{}
		if *locale != "" {
			body["locale"] = *locale
		}
		if *category != "" {
			change := map[string]any{"category": *category}
			if *inbox != "" {
				change["isInboxEnabled"] = *inbox == "on"
			}
			if *email != "" {
				change["isEmailEnabled"] = *email == "on"
			}
			body["categories"] = []any{change}
		}
		encoded, err := json.Marshal(body)
		if err != nil {
			return err
		}
		preferences, err := cli.Fetch[api.NoticePreferencesJsonEncoding](ctx, app, func(c *api.Client) (*http.Response, error) {
			if len(body) == 0 {
				return c.NoticesGetPreferences(ctx, organization.Id)
			}
			return c.NoticesUpdatePreferencesWithBody(ctx, organization.Id, "application/json", bytes.NewReader(encoded))
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"notice_category_mandatory": "Billing, legal and security notices always reach you; only the other categories can be turned off.",
			})
		}
		if *asJSON {
			return app.PrintJSON(preferences)
		}
		language := "English"
		if preferences.Value.Locale == "cs" {
			language = "Czech"
		}
		type preference = api.NoticeCategoryPreferenceJsonEncoding
		app.Println(cli.PrintableLines(fmt.Sprintf("How %s reaches you (notices in %s):", cli.OrganizationKind.Label(organization), language)))
		app.Println(cli.FormatTable([]cli.Column[preference]{
			{Header: "CATEGORY", Cell: func(p preference) string { return string(p.Category) }},
			{Header: "INBOX", Cell: func(p preference) string { return onOff(p.IsInboxEnabled) }},
			{Header: "EMAIL", Cell: func(p preference) string { return onOff(p.IsEmailEnabled) }},
			{Header: "", Cell: func(p preference) string {
				if p.IsMandatory {
					return "always on"
				}
				return ""
			}},
		}, preferences.Value.Categories, app.Style().Bold))
		return nil
	}
	return cmd
}
