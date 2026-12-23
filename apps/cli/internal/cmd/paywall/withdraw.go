package paywall

import (
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// newWithdraw creates `voidhash flow withdraw <flow> --build <number> [--yes]`.
func newWithdraw(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "withdraw",
		Short: "Permanently stop serving a build in production and test.",
		Long: `Permanently withdraw a build from production and test. You cannot redeploy it or an identical build. Each flow allows up to 100 withdrawals.

Affected locations, rules, pins and experiment arms fall back to an earlier eligible build or show no flow. Review the changes before confirming or use --yes to skip confirmation.`,
		Example: `voidhash flow withdraw pro --build 4
voidhash flow withdraw pro --build 4 --yes`,
	}
	cli.SetArgs(cmd, flowArg)
	buildFlag := cmd.Flags().String("build", "", "The build, by `number` or id")
	yes := cli.AddYesFlag(cmd)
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
		usage := "voidhash flow withdraw <flow> --build <number>"
		found, err := paywalls.RequireFlow(ctx, app, projectID, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		flow := found.Value
		builds, err := paywalls.ListBuilds(ctx, app, projectID, flow.Id)
		if err != nil {
			return err
		}
		var passed *string
		if *buildFlag != "" {
			passed = buildFlag
		}
		var choices []cli.Choice[string]
		for _, build := range builds.Items {
			if build.Status == "ready" && !build.IsWithdrawn {
				choices = append(choices, cli.Choice[string]{Title: buildChoiceTitle(build), Value: build.ID})
			}
		}
		if passed == nil && len(choices) == 0 {
			return cli.Failf("%s has no ready build to withdraw.", label(flow))
		}
		chosen, err := cli.RequireChoice(ctx, app, passed, cli.ChoicePrompt[string]{
			What: "--build", Message: "Which build?", Usage: usage, Choices: choices,
		})
		if err != nil {
			return err
		}
		index := paywalls.FindBuild(builds.Items, chosen)
		if index < 0 {
			return &cli.UserError{
				Message:  fmt.Sprintf("%s has no build %s.", label(flow), chosen),
				Hint:     fmt.Sprintf("'voidhash flow view %s' lists its recent builds.", flow.Slug),
				ExitCode: cli.ExitNotFound,
			}
		}
		build := builds.Object(index)
		if build.Value.Status != "ready" {
			return cli.Failf("Build #%d of %s cannot be withdrawn (status: %s). Only ready builds can be withdrawn.", build.Value.Number, label(flow), build.Value.Status)
		}
		name := paywalls.BuildLabel(build.Value.Number)
		if build.Value.IsWithdrawn {
			return app.PrintItem(mode, build, fmt.Sprintf("%s of %s is already withdrawn.", capitalize(name), label(flow)))
		}
		withdrawal, err := cli.Fetch[api.FlowBuildWithdrawalJsonEncoding](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.FlowsGetBuildWithdrawal(ctx, projectID, flow.Id, build.Value.ID)
		})
		if err != nil {
			return err
		}
		places := withdrawalPlaces(withdrawal.Value)
		question := fmt.Sprintf("Withdraw %s of %s in %s? Withdrawal is permanent and blocks identical builds.", name, label(flow), target.Label())
		if len(places) > 0 {
			question += "\n" + strings.Join(places, "\n")
		}
		if err := app.ConfirmChange(ctx, *yes, question); err != nil {
			return err
		}
		changed, err := cli.Fetch[paywalls.Build](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.FlowsWithdrawBuild(ctx, projectID, flow.Id, build.Value.ID)
		})
		if err != nil {
			return cli.APIError(err, map[string]string{
				"flow_withdrawal_limit": "Remove or replace this flow wherever it appears, including rules, pins and experiment arms.",
			})
		}
		return app.PrintItem(mode, changed, fmt.Sprintf("Permanently withdrew %s of %s.", name, label(flow)))
	}
	return cmd
}

// buildChoiceTitle is how a build reads among choices: "build #4, ready, live".
func buildChoiceTitle(build paywalls.Build) string {
	return paywalls.BuildLabel(build.Number) + ", " + paywalls.BuildStatus(build)
}

// withdrawalPlaces lists what each place serves after withdrawal.
func withdrawalPlaces(withdrawal api.FlowBuildWithdrawalJsonEncoding) []string {
	lines := make([]string, 0, len(withdrawal.Placements))
	for _, placement := range withdrawal.Placements {
		keys := "end users"
		if placement.Environment == api.FlowBuildWithdrawalPlacementEnvironmentTest {
			keys = "apps using a test key"
		}
		where := placement.LocationName
		if placement.Kind == api.FlowBuildWithdrawalPlacementKindTestArm {
			where = fmt.Sprintf("arm %s of %s at %s", deref(placement.VariantName), deref(placement.ExperimentName), placement.LocationName)
		}
		instead := "no flow"
		if placement.ServedBuildNumber != nil {
			instead = paywalls.BuildLabel(*placement.ServedBuildNumber)
		}
		lines = append(lines, fmt.Sprintf("  %s: %s get %s", where, keys, instead))
	}
	// An arm of a running experiment goes on counting people while they are shown another build.
	seen := map[string]bool{}
	for _, placement := range withdrawal.Placements {
		name := deref(placement.ExperimentName)
		if placement.Kind != api.FlowBuildWithdrawalPlacementKindTestArm || placement.IsPaused || seen[name] {
			continue
		}
		seen[name] = true
		lines = append(lines, fmt.Sprintf("  The running experiment %s goes on counting people in that arm while they get another build: consider pausing it ('voidhash experiment pause') until the arm has a fixed build.", name))
	}
	if withdrawal.IsTestArmsHidden {
		lines = append(lines, "  Experiment arms are not listed: this key cannot read experiments.")
	}
	return lines
}

func deref(value *string) string {
	if value == nil {
		return ""
	}
	return *value
}

func capitalize(text string) string {
	if text == "" {
		return text
	}
	return strings.ToUpper(text[:1]) + text[1:]
}
