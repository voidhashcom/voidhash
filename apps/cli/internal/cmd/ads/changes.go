package ads

import (
	"context"
	"encoding/json"
	"fmt"
	"net/http"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// target is an object a command changes, with its project and ad account.
type target struct {
	managed
	cli.Object[object]
	// shares is whether the campaign's ad groups share their budgets; nil
	// when that is not known.
	shares *bool
}

// readNow reads the object's campaign from Meta now, with its ad groups and
// ads, for a decision that rests on what is set there at this moment rather
// than at the last sync. When Meta cannot be read, the object stays as it was
// last read, and what it says is marked as that old (see asOf).
func (l level) readNow(ctx context.Context, t *target) error {
	campaignID := t.Value.CampaignID
	if l.code == "campaign" {
		campaignID = t.Value.ID
	}
	read, err := cli.Fetch[struct {
		Campaign               json.RawMessage `json:"campaign"`
		IsBudgetSharingEnabled *bool           `json:"isBudgetSharingEnabled"`
	}](ctx, t.app, func(c *api.Client) (*http.Response, error) {
		return c.AdsSyncCampaign(ctx, t.projectID, campaignID)
	})
	switch {
	case err == nil:
	case cli.APIErrorType(err) == "unavailable" || cli.APIErrorCode(err) == "route_not_found":
		t.app.Warnf("What is set on Meta now could not be read, so what Voidhash last read stands in for it.")
		return nil
	default:
		return t.refused(err, l.look(t.Value))
	}
	t.shares = read.Value.IsBudgetSharingEnabled
	if l.code == "campaign" {
		t.Object.Raw = read.Value.Campaign
		return json.Unmarshal(read.Value.Campaign, &t.Value)
	}
	t.Object, err = cli.Fetch[object](ctx, t.app, func(c *api.Client) (*http.Response, error) {
		return l.get(ctx, c, t.projectID, t.Value.ID)
	})
	return err
}

// open finds the object a command's argument names, in an account whose ads
// may be changed.
func (l level) open(ctx context.Context, app *cli.App, project, input, usage string) (*target, error) {
	resolved, err := app.ResolveProject(ctx, project)
	if err != nil {
		return nil, err
	}
	found, err := l.find(ctx, app, resolved.Project.Id, input, usage)
	if err != nil {
		return nil, err
	}
	of, err := cli.Fetch[account](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.AdAccountsGet(ctx, resolved.Project.Id, found.Value.AdAccountID)
	})
	if err != nil {
		return nil, err
	}
	t := &target{managed: managed{app: app, project: resolved, projectID: resolved.Project.Id, account: of.Value}, Object: found}
	return t, t.requireOn()
}

func (l level) arg() cli.Arg {
	return cli.Arg{Name: l.command, Help: "The " + l.noun + "'s name or id", Optional: true}
}

func (l level) usage(verb string) string {
	return fmt.Sprintf("voidhash ads %s %s <%s>", l.command, verb, l.command)
}

// spending says the most the object can spend once it is on.
func (l level) spending(ctx context.Context, t *target) (string, error) {
	item := t.Value
	if item.Budget != nil {
		whose := "Its budget is "
		if item.own(l) == nil {
			whose = fmt.Sprintf("It spends from the %s's budget of ", strings.ReplaceAll(item.Budget.Level, "_", " "))
		}
		return whose + perPeriod(*item.Budget) + t.asOf() + ". " + item.ceiling(t.app.Now(), t.shares), nil
	}
	if l.code != "campaign" {
		return "Its budget is not known, so neither is how much it can spend.", nil
	}
	groups, err := adGroupLevel.all(ctx, t.app, t.projectID, objectFilter{campaignID: item.ID})
	if err != nil {
		return "", err
	}
	daily := budget{Currency: t.account.Currency, Period: "daily", Level: "ad_group"}
	var lines []string
	for _, group := range groups.Items {
		own := group.own(adGroupLevel)
		if group.Status != "on" || group.DeliveryStatus == "ended" || own == nil {
			continue
		}
		if own.Period == "lifetime" {
			lines = append(lines, fmt.Sprintf("The ad group %s has %s. %s", group.Name, perPeriod(*own), group.ceiling(t.app.Now(), t.shares)))
		} else {
			daily.Amount += own.Amount
		}
	}
	if daily.Amount > 0 {
		lines = append([]string{fmt.Sprintf("The daily budgets of its ad groups that are on come to %s. %s", perPeriod(daily), ceiling(daily, 0, t.shares))}, lines...)
	}
	if len(lines) == 0 {
		return "None of its ad groups is on, so it spends nothing until one is resumed.", nil
	}
	return strings.Join(lines, " "), nil
}

// newPause creates `voidhash ads <level> pause [object]`.
func newPause(app *cli.App, l level) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "pause",
		Short:   "Stop " + article(l.noun) + " from spending until it is resumed.",
		Example: fmt.Sprintf("voidhash ads %s pause %q\nvoidhash ads %s pause 120210000000000001", l.command, l.sample(), l.command),
	}
	cli.SetArgs(cmd, l.arg())
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		t, err := l.open(ctx, app, *project, cli.ArgAt(args, 0), l.usage("pause"))
		if err != nil {
			return err
		}
		paused, err := l.change(ctx, t, reports.Body{"status": "paused"})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, paused, fmt.Sprintf("Paused %s.", l.the(paused.Value)))
	}
	return cmd
}

// newResume creates `voidhash ads <level> resume [object]`.
func newResume(app *cli.App, l level) *cobra.Command {
	long := fmt.Sprintf("Let %s spend, saying the most it can spend and asking first; --yes skips the question. ", article(l.noun))
	if l.code == "campaign" {
		long += "Its ad groups and ads that are on deliver then."
	} else {
		long += "It delivers once what it is in is on too."
	}
	cmd := &cobra.Command{
		Use:     "resume",
		Short:   "Let " + article(l.noun) + " spend. Asks first.",
		Long:    long,
		Example: fmt.Sprintf("voidhash ads %s resume %q\nvoidhash ads %s resume 120210000000000001 --yes", l.command, l.sample(), l.command),
	}
	cli.SetArgs(cmd, l.arg())
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	yes := addSpendingYesFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		t, err := l.open(ctx, app, *project, cli.ArgAt(args, 0), l.usage("resume")+" --yes")
		if err != nil {
			return err
		}
		if err := l.readNow(ctx, t); err != nil {
			return err
		}
		spending, err := l.spending(ctx, t)
		if err != nil {
			return err
		}
		if err := confirmSpending(ctx, app, *yes, fmt.Sprintf("Resume %s?", l.the(t.Value)), spending); err != nil {
			return err
		}
		resumed, err := l.change(ctx, t, reports.Body{"status": "on"})
		if err != nil {
			return err
		}
		human := fmt.Sprintf("Resumed %s.", l.the(resumed.Value))
		if resumed.Value.DeliveryStatus == "off_by_parent" {
			human += " It does not spend yet: what it is in is paused."
		}
		return app.PrintItem(mode, resumed, human)
	}
	return cmd
}

// newDuplicate creates `voidhash ads <level> duplicate [object]`.
func newDuplicate(app *cli.App, l level) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "duplicate",
		Short:   "Copy " + article(l.noun) + ", paused.",
		Long:    fmt.Sprintf("Copy %s%s, all paused. Running it again makes another copy.", article(l.noun), l.within),
		Example: fmt.Sprintf("voidhash ads %s duplicate %q --name %q", l.command, l.sample(), l.sample()+" 2"),
	}
	if l.code == "ad" {
		cmd.Long = "Copy an ad, paused. Running it again makes another copy."
	}
	cli.SetArgs(cmd, l.arg())
	name := cmd.Flags().String("name", "", "The copy's name (default: Meta names it after the original)")
	into := new(string)
	var parent level
	switch l.code {
	case "ad_group":
		parent = campaignLevel
		into = cmd.Flags().String("campaign", "", "The campaign of the same ad account to copy it into: its name or id (default: its own)")
	case "ad":
		parent = adGroupLevel
		into = cmd.Flags().String("ad-group", "", "The ad group of the same ad account to copy it into: its name or id (default: its own)")
	}
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		t, err := l.open(ctx, app, *project, cli.ArgAt(args, 0), l.usage("duplicate"))
		if err != nil {
			return err
		}
		body := reports.Body{}.Text("name", *name)
		look := l.look(t.Value)
		if l.code == "campaign" {
			// The copy is a campaign of its own.
			look = "voidhash ads campaigns"
		}
		if *into != "" {
			found, err := parent.find(ctx, app, t.projectID, *into, "")
			if err != nil {
				return err
			}
			look = parent.look(found.Value)
			if l.code == "ad_group" {
				body["campaignId"] = found.Value.ID
			} else {
				body["adGroupId"] = found.Value.ID
			}
		}
		if l.code != "ad" {
			app.Notef("%s", cli.Printable(fmt.Sprintf("Copying %s%s…", l.the(t.Value), l.within)))
		}
		made, err := l.make(ctx, &t.managed, "the copy of "+l.the(t.Value), look, "", func(c *api.Client) (*http.Response, error) {
			return l.duplicate(ctx, c, t.projectID, t.Value.ID, body.Reader())
		})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, made, fmt.Sprintf("Copied %s as %s, paused.", l.the(t.Value), l.label(made.Value)))
	}
	return cmd
}

// newArchive creates `voidhash ads <level> archive [object]`.
func newArchive(app *cli.App, l level) *cobra.Command {
	return newRemoval(app, l, "archive", "Archived",
		fmt.Sprintf("Archive %s%s. It stops delivering and keeps its numbers, and can afterwards only be deleted.", article(l.noun), l.within),
		"It stops delivering and can afterwards only be deleted; this cannot be undone.")
}

// newDelete creates `voidhash ads <level> delete [object]`.
func newDelete(app *cli.App, l level) *cobra.Command {
	return newRemoval(app, l, "delete", "Deleted",
		fmt.Sprintf("Delete %s%s from Meta, for good. Its numbers stay in the reports.", article(l.noun), l.within),
		"It is gone from Meta for good; its numbers stay in the reports.")
}

func newRemoval(app *cli.App, l level, verb, done, long, consequence string) *cobra.Command {
	short := "Archive " + article(l.noun) + ": it stops for good and keeps its numbers. Asks first."
	if verb == "delete" {
		short = "Delete " + article(l.noun) + " from Meta, for good. Asks first."
	}
	cmd := &cobra.Command{
		Use:     verb,
		Short:   short,
		Long:    long + " Asks first; --yes skips that.",
		Example: fmt.Sprintf("voidhash ads %s %s %q\nvoidhash ads %s %s 120210000000000001 --yes", l.command, verb, l.sample(), l.command, verb),
	}
	cli.SetArgs(cmd, l.arg())
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	yes := cli.AddYesFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		t, err := l.open(ctx, app, *project, cli.ArgAt(args, 0), l.usage(verb)+" --yes")
		if err != nil {
			return err
		}
		question := fmt.Sprintf("%s%s %s%s of %s? %s", strings.ToUpper(verb[:1]), verb[1:], l.the(t.Value), l.within, t.project.Label(), consequence)
		if err := app.ConfirmChange(ctx, *yes, question); err != nil {
			return err
		}
		removed := t.Object
		if verb == "delete" {
			err = cli.Call(ctx, app, func(c *api.Client) (*http.Response, error) {
				return l.remove(ctx, c, t.projectID, t.Value.ID)
			})
		} else {
			removed, err = cli.Fetch[object](ctx, app, func(c *api.Client) (*http.Response, error) {
				return l.archive(ctx, c, t.projectID, t.Value.ID)
			})
		}
		if err != nil {
			return t.refused(err, l.look(t.Value))
		}
		if verb == "archive" {
			noteReadBack(app, removed.Value)
		}
		return app.PrintItem(mode, removed, fmt.Sprintf("%s %s.", done, l.the(t.Value)))
	}
	return cmd
}

func article(noun string) string {
	if strings.HasPrefix(noun, "a") {
		return "an " + noun
	}
	return "a " + noun
}

// sample is a name of the level for examples.
func (l level) sample() string {
	return map[string]string{"campaign": "Czechia sales", "ad_group": "Czechia broad", "ad": "summer-hero"}[l.code]
}
