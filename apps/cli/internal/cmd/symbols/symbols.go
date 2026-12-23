// Package symbols holds `voidhash symbols`: the source maps, dSYMs and R8
// mappings that turn the stacks of a released app back into its source.
package symbols

import (
	"context"
	"fmt"
	"net/http"
	"slices"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type symbolFile = api.SymbolFileJsonEncoding

// New creates `voidhash symbols`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "symbols",
		Short: "Source maps, dSYMs and R8 mappings: make the stacks of errors readable.",
		Long: `Source maps, dSYMs and R8 mappings: upload them with each release, and the stacks of its errors and crashes show your own functions, files and lines, also for errors reported before.

They stay private to your app's team. Symbols of a version are deleted a year after they were last uploaded, and those of scripts known only by name or debug id after 90 days.`,
	}
	cmd.AddCommand(newUpload(app), newList(app), newDelete(app))
	return cmd
}

var kindLabels = map[api.SymbolFileKind]string{
	api.SymbolFileKindJavascript: "source map",
	api.SymbolFileKindApple:      "dSYM",
	api.SymbolFileKindAndroid:    "R8 mapping",
}

// foundBy is what connects a file with the stacks it translates.
func foundBy(file symbolFile) string {
	if file.ImageId != nil {
		return map[api.SymbolFileKind]string{
			api.SymbolFileKindJavascript: "its debug id",
			api.SymbolFileKindApple:      "its UUID",
			api.SymbolFileKindAndroid:    "its map id",
		}[file.Kind]
	}
	if release := releaseOf(file); release != "-" {
		return release
	}
	return "its name"
}

// releaseOf is the version or the over-the-air update a file was uploaded for.
func releaseOf(file symbolFile) string {
	switch {
	case file.UpdateId != nil:
		return "update " + *file.UpdateId
	case file.AppVersion != nil && file.AppBuild != nil:
		return fmt.Sprintf("%s (%s)", *file.AppVersion, *file.AppBuild)
	case file.AppVersion != nil:
		return *file.AppVersion
	}
	return "-"
}

// newList creates `voidhash symbols list`.
func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "list",
		Short: "List the uploaded symbols, the latest first.",
		Long:  "List the uploaded symbols, the latest first, with the version or update each was uploaded for.",
		Example: `voidhash symbols list
voidhash symbols list --kind dsym
voidhash symbols list --app-version 2.4.0 -q | xargs voidhash symbols delete --yes`,
	}
	kind := cli.AddChoiceFlag(cmd, "kind", "", []string{"sourcemap", "dsym", "mapping"}, "", "Only source maps, dSYMs or R8 mappings")
	version := cmd.Flags().String("app-version", "", "Only what was uploaded for this `version` of the app")
	limit := cmd.Flags().Int("limit", 20, "How many to show, at most 100")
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
		params := &api.SymbolsListParams{Limit: limit}
		if *kind != "" {
			wanted := map[string]api.SymbolFileKind{
				"sourcemap": api.SymbolFileKindJavascript,
				"dsym":      api.SymbolFileKindApple,
				"mapping":   api.SymbolFileKindAndroid,
			}[*kind]
			params.Kind = &wanted
		}
		if *version != "" {
			params.AppVersion = version
		}
		files, info, err := cli.FetchPage[symbolFile](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.SymbolsList(ctx, target.Project.Id, params)
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(files)
		case cli.Quiet:
			app.PrintIDs(files)
			return nil
		}
		empty := "No symbols are uploaded. Upload them with 'voidhash symbols upload'."
		if *kind != "" || *version != "" {
			empty = "No uploaded symbols match. 'voidhash symbols list' shows all."
		}
		cli.PrintTable(app, []cli.Column[symbolFile]{
			{Header: "NAME", Cell: func(file symbolFile) string { return file.Name }},
			{Header: "KIND", Cell: func(file symbolFile) string { return kindLabels[file.Kind] }},
			{Header: "PLATFORM", Cell: func(file symbolFile) string {
				if file.Platform == nil {
					return "-"
				}
				return *file.Platform
			}},
			{Header: "VERSION", Cell: releaseOf},
			{Header: "SIZE", Cell: func(file symbolFile) string { return formatSize(file.SizeBytes) }},
			{Header: "UPLOADED", Cell: func(file symbolFile) string { return app.FormatTimeAgo(file.CreatedAt) }},
			{Header: "ID", Cell: func(file symbolFile) string { return file.Id }},
		}, files.Items, empty)
		if info.HasNextPage {
			app.Notef("Showing the latest %d. See more with --limit.", *limit)
		}
		return nil
	}
	return cmd
}

func formatSize(bytes int) string {
	switch {
	case bytes < 1000:
		return fmt.Sprintf("%d B", bytes)
	case bytes < 1_000_000:
		return fmt.Sprintf("%.0f KB", float64(bytes)/1000)
	}
	return fmt.Sprintf("%.1f MB", float64(bytes)/1_000_000)
}

func plural(count int, one, many string) string {
	if count == 1 {
		return "1 " + one
	}
	return fmt.Sprintf("%d %s", count, many)
}

// newDelete creates `voidhash symbols delete <id>...`.
func newDelete(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "delete",
		Short: "Delete uploaded symbols.",
		Long:  "Delete uploaded symbols. The stacks they made readable show the released build's names again, until the symbols are uploaded once more.",
		Example: `voidhash symbols delete sym_w4e6r0t5y2u8k3v9m2x7c1q8
voidhash symbols list --app-version 2.4.0 -q | xargs voidhash symbols delete --yes`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "id", Help: "The symbols' ids, sym_..., from 'voidhash symbols list'", Variadic: true})
	yes := cli.AddYesFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		ids := slices.Clone(args)
		slices.Sort(ids)
		ids = slices.Compact(ids)
		question := fmt.Sprintf("Delete %s? The stacks they make readable turn unreadable again.", plural(len(ids), "symbol file", "symbol files"))
		if err := app.ConfirmChange(ctx, *yes, question); err != nil {
			return err
		}
		if _, err := cli.Each(ctx, ids, 4, func(ctx context.Context, id string) (struct{}, error) {
			return struct{}{}, cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.SymbolsDelete(ctx, target.Project.Id, id)
			})
		}); err != nil {
			return err
		}
		app.Println(fmt.Sprintf("Deleted %s.", plural(len(ids), "symbol file", "symbol files")))
		return nil
	}
	return cmd
}
