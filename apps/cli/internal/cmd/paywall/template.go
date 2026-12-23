package paywall

import (
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// newTemplate creates `voidhash flow template`.
func newTemplate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "template",
		Short: "Browse flow templates.",
		Long:  "Start a new flow from a template with 'voidhash flow create --template <template>'.",
	}
	cmd.AddCommand(newTemplateList(app))
	return cmd
}

// newTemplateList creates `voidhash flow template list`.
func newTemplateList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List the templates, with the products each one sells and the links it opens.",
		Long:  "List templates and their products and links. Set these with --product and --link when you run 'voidhash flow create --template <template>'.",
		Example: `voidhash flow template list
voidhash flow template list -q`,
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
		templates, err := cli.ListAll[api.FlowTemplateJsonEncoding](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.FlowTemplatesList(ctx, target.Project.Id, &api.FlowTemplatesListParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(templates)
		case cli.Quiet:
			app.PrintIDs(templates)
			return nil
		}
		cli.PrintTable(app, []cli.Column[api.FlowTemplateJsonEncoding]{
			{Header: "ID", Cell: func(t api.FlowTemplateJsonEncoding) string { return t.Id }},
			{Header: "NAME", Cell: func(t api.FlowTemplateJsonEncoding) string { return t.Name }},
			{Header: "SELLS", Cell: func(t api.FlowTemplateJsonEncoding) string {
				if len(t.ProductSlugs) == 0 {
					return "-"
				}
				return strings.Join(t.ProductSlugs, ", ")
			}},
			{Header: "LINKS", Cell: func(t api.FlowTemplateJsonEncoding) string {
				if len(t.Links) == 0 {
					return "-"
				}
				ids := make([]string, len(t.Links))
				for index, link := range t.Links {
					ids[index] = link.Id
				}
				return strings.Join(ids, ", ")
			}},
			{Header: "DESCRIPTION", Cell: func(t api.FlowTemplateJsonEncoding) string { return t.Description }},
		}, templates.Items, "No templates. Use 'voidhash flow create' to start with a blank flow.")
		return nil
	}
	return cmd
}
