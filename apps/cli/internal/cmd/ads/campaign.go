package ads

import (
	"fmt"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
)

// newCampaign creates `voidhash ads campaign`.
func newCampaign(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "campaign",
		Short: "Create and change campaigns.",
		Long:  "Create and change campaigns. 'voidhash ads campaigns' lists them, and shows one with its ad groups and ads.",
	}
	cmd.AddCommand(newCampaignCreate(app), newCampaignEdit(app), newPause(app, campaignLevel), newResume(app, campaignLevel),
		newDuplicate(app, campaignLevel), newArchive(app, campaignLevel), newDelete(app, campaignLevel))
	return cmd
}

var objectives = dashed("awareness", "traffic", "engagement", "leads", "app_promotion", "sales")

const campaignCreateUsage = "voidhash ads campaign create <name>"

func newCampaignCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create a campaign, paused.",
		Long: `Create a campaign, paused unless --status on says otherwise, which asks first.

With --budget, its ad groups share that daily budget; without one, each ad group has its own. A budget over a whole schedule is set on an ad group.`,
		Example: `voidhash ads campaign create
voidhash ads campaign create "Czechia sales" --budget 1000
voidhash ads campaign create "App installs" --objective app-promotion --budget none --account act_1234567890`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "name", Help: "The campaign's name", Optional: true})
	accountFlag := cmd.Flags().String("account", "", "The ad account to create it in: its name, act_ id or id (default: the only one connected)")
	objective := cli.AddChoiceFlag(cmd, "objective", "", objectives, "sales", "What it is to achieve (default: sales)")
	budgetText := cmd.Flags().String("budget", "", "The daily budget its ad groups share, as an `amount` in the account's currency: 1000 or 1000.50; none for a budget on each ad group")
	bidStrategy := cli.AddChoiceFlag(cmd, "bid-strategy", "", bidStrategies, "", "How the campaign's budget is bid (default: lowest-cost)")
	spendingLimit := cmd.Flags().String("spending-limit", "", "The most it may ever spend, as an `amount` (default: no limit)")
	status := addStatusFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	yes := addSpendingYesFlag(cmd)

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
		found, err := requireAccount(ctx, app, projectID, *accountFlag, campaignCreateUsage+" --account <account>")
		if err != nil {
			return err
		}
		of := found.Value
		m := &managed{app: app, project: target, projectID: projectID, account: of}
		if err := m.requireOn(); err != nil {
			return err
		}
		name, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "the name", Message: "Campaign name", Usage: campaignCreateUsage})
		if err != nil {
			return err
		}
		if *budgetText == "" && app.IsInteractive() {
			*budgetText, err = optionalText(ctx, app, fmt.Sprintf("Daily budget its ad groups share, in %s (Enter for a budget on each ad group)", of.Currency), func(answer string) error {
				_, err := parseAmount("", answer, of.Currency)
				return err
			})
			if err != nil {
				return err
			}
		}
		body := reports.Body{"adAccountId": of.ID, "name": name, "objective": underscored(*objective), "status": *status}
		spending := "It has no ad groups yet, so it spends nothing until one is created in it and is on; the ad groups' budgets decide how much."
		if *budgetText != "" && *budgetText != "none" {
			amount, err := parseAmount("--budget", *budgetText, of.Currency)
			if err != nil {
				return err
			}
			shared := budget{Amount: float64(amount), Currency: of.Currency, Period: "daily", Level: "campaign"}
			spending = fmt.Sprintf("Its budget is %s. %s", perPeriod(shared), ceiling(shared, 0, nil))
			body["budget"] = reports.Body{"amount": amount, "period": "daily"}
		} else if *bidStrategy != "" {
			return cli.Usagef("--bid-strategy is how a campaign's budget is bid, and this campaign has none.").
				WithHint("Pass --budget, or give --bid-strategy to 'voidhash ads ad-group create'.")
		}
		body.Text("bidStrategy", underscored(*bidStrategy))
		if *spendingLimit != "" {
			amount, err := parseAmount("--spending-limit", *spendingLimit, of.Currency)
			if err != nil {
				return err
			}
			body["spendCap"] = amount
		}
		if *status == "on" {
			if err := confirmSpending(ctx, app, *yes, fmt.Sprintf("Create the campaign %s in %s, on?", name, accountKind.Label(of)), spending); err != nil {
				return err
			}
		}
		made, err := campaignLevel.newObject(ctx, m, "the campaign "+name, "voidhash ads campaigns --search "+quoted(name), body)
		if err != nil {
			return err
		}
		return app.PrintItem(mode, made, fmt.Sprintf("Created %s in %s: %s.\nAdd an ad group with 'voidhash ads ad-group create --campaign %s'.",
			campaignLevel.the(made.Value), accountKind.Label(of), made.Value.state(campaignLevel), made.Value.ID))
	}
	return cmd
}

// quoted is text as one argument of a command a person can paste.
func quoted(text string) string {
	if text != "" && !strings.ContainsFunc(text, func(r rune) bool {
		return !(r == '-' || r == '_' || r == '.' || r >= '0' && r <= '9' || r >= 'a' && r <= 'z' || r >= 'A' && r <= 'Z')
	}) {
		return text
	}
	return `"` + strings.NewReplacer(`\`, `\\`, `"`, `\"`, "$", `\$`, "`", "\\`").Replace(text) + `"`
}

func newCampaignEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Change a campaign's name, budget, bid strategy or spending limit.",
		Long:  "Change a campaign's name, budget, bid strategy or spending limit. Only what you pass changes. What may spend more says the most it can spend and asks first; --yes skips the question: a higher budget, another bid strategy, and a higher or no spending limit. They are compared with what is set on Meta now; when Meta cannot be read and Voidhash last read it more than 5 minutes ago, any new budget or spending limit asks.",
		Example: `voidhash ads campaign edit "Czechia sales" --budget 1200
voidhash ads campaign edit 120210000000000001 --name "Czechia and Slovakia" --spending-limit 50000`,
	}
	cli.SetArgs(cmd, campaignLevel.arg())
	name := cmd.Flags().String("name", "", "Its new name")
	budgetText := cmd.Flags().String("budget", "", "Its new daily budget, as an `amount` in the account's currency: 1200 or 1200.50")
	bidStrategy := cli.AddChoiceFlag(cmd, "bid-strategy", "", bidStrategies, "", "How its budget is bid")
	spendingLimit := cmd.Flags().String("spending-limit", "", "The most it may ever spend, as an `amount`")
	clearLimit := cmd.Flags().Bool("clear-spending-limit", false, "Remove the spending limit")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	yes := addSpendingYesFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if *clearLimit && *spendingLimit != "" {
			return cli.Usagef("--clear-spending-limit cannot be combined with --spending-limit.").WithHint("Pass one of them.")
		}
		if *name == "" && *budgetText == "" && *bidStrategy == "" && *spendingLimit == "" && !*clearLimit {
			return cli.Usagef("Nothing to change.").WithHint("See 'voidhash ads campaign edit --help' for what it can change.")
		}
		t, err := campaignLevel.open(ctx, app, *project, cli.ArgAt(args, 0), campaignLevel.usage("edit"))
		if err != nil {
			return err
		}
		if *budgetText+*bidStrategy+*spendingLimit != "" || *clearLimit {
			if err := campaignLevel.readNow(ctx, t); err != nil {
				return err
			}
		}
		body := reports.Body{}.Text("name", *name).Text("bidStrategy", underscored(*bidStrategy))
		edit := &spendingEdit{t: t, l: campaignLevel, after: t.Value}
		if *budgetText != "" {
			if err := edit.budget(*budgetText, body); err != nil {
				return err
			}
		}
		if *bidStrategy != "" {
			edit.set("Its bid strategy", strings.ReplaceAll(orDash(t.Value.BidStrategy), "_", "-"), *bidStrategy, true)
		}
		if *clearLimit {
			body["spendCap"] = nil
			if current := t.Value.SpendCap; current != nil || t.asOf() != "" {
				from := "none"
				if current != nil {
					from = reports.FormatMoney(current.Amount, current.Currency)
				}
				edit.set("Its spending limit", from, "none", true)
			}
		}
		if *spendingLimit != "" {
			amount, err := parseAmount("--spending-limit", *spendingLimit, t.account.Currency)
			if err != nil {
				return err
			}
			body["spendCap"] = amount
			from, raises := "none", false
			if current := t.Value.SpendCap; current != nil {
				from, raises = reports.FormatMoney(current.Amount, current.Currency), float64(amount) > current.Amount
			}
			edit.set("Its spending limit", from, cli.FormatMoney(amount, t.account.Currency), raises)
		}
		if err := edit.confirm(ctx, *yes); err != nil {
			return err
		}
		changed, err := campaignLevel.change(ctx, t, body)
		if err != nil {
			return err
		}
		return app.PrintItem(mode, changed, fmt.Sprintf("Changed %s: %s.", campaignLevel.the(changed.Value), changed.Value.state(campaignLevel)))
	}
	return cmd
}
