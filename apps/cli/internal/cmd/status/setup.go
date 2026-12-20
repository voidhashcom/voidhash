package status

import (
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// NewSetup reads current results or asks a team administrator to help with one step.
func NewSetup(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use: "setup [step]", Args: cobra.MaximumNArgs(1),
		Short:   "Check setup tasks, evidence and prerequisites for this app.",
		Example: "voidhash setup\nvoidhash setup play-map --json\nvoidhash setup play-notify --request user_123 --dry-run",
	}
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	admin := cmd.Flags().String("request", "", "Ask this team administrator by user ID to help with the step")
	yes := cli.AddYesFlag(cmd)
	dry := cli.AddDryRunFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		if *admin != "" && len(args) != 1 {
			return cli.Usagef("Name a setup step to request help with.")
		}
		ctx := cmd.Context()
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		id := target.Project.Id
		current, err := cli.Fetch[api.ProjectSetup](ctx, app, func(c *api.Client) (*http.Response, error) { return c.ProjectsGetSetup(ctx, id) })
		if err != nil {
			return cli.APIError(err, nil)
		}
		if len(args) == 0 && *asJSON {
			return app.PrintJSON(current.Value)
		}
		var lines []string
		for _, s := range current.Value.Steps {
			if len(args) > 0 && s.Id != args[0] {
				continue
			}
			if *admin != "" {
				if s.State == "complete" {
					return cli.Failf("This step is already complete.")
				}
				request := api.SetupRequest{UserId: *admin, StepId: s.Id, Revision: s.Revision}
				message := fmt.Sprintf("Ask %s to help with %s in %s?", *admin, s.Name, id)
				if *dry {
					if *asJSON {
						return app.PrintJSON(request)
					}
					app.Println(message)
					return nil
				}
				if err := app.ConfirmChange(ctx, *yes, message); err != nil {
					return err
				}
				_, err = cli.Fetch[api.ProjectSetup](ctx, app, func(c *api.Client) (*http.Response, error) { return c.ProjectsStartSetupRequest(ctx, id, request) })
				if err != nil {
					return cli.APIError(err, nil)
				}
				if *asJSON {
					return app.PrintJSON(request)
				}
				app.Println("Requested help with " + s.Name + ".")
				return nil
			}
			if *asJSON {
				return app.PrintJSON(s)
			}
			lines = append(lines, fmt.Sprintf("%-22s %-14s %s · %s", s.Id, s.State, s.Title, s.Name))
			if len(args) > 0 {
				lines = append(lines, s.Instruction)
				lines = append(lines, s.Evidence...)
			}
			if len(s.Blockers) > 0 {
				lines = append(lines, "  Needs "+strings.Join(s.Blockers, ", "))
			}
		}
		if len(lines) == 0 {
			return cli.Usagef("Unknown step. Run 'voidhash setup' to list steps.")
		}
		app.Println(strings.Join(lines, "\n"))
		return nil
	}
	return cmd
}
