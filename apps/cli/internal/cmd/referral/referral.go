// Package referral holds `voidhash referral`: the programs that reward
// people for inviting friends, and the friends who joined.
package referral

import (
	"context"
	"fmt"
	"net/http"
	"strconv"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/paywalls"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

type (
	program = api.ReferralProgramJsonEncoding
	results = api.ReferralProgramResultsJsonEncoding
	friend  = api.ReferralJsonEncoding
)

// New creates `voidhash referral`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "referral",
		Aliases: []string{"referrals"},
		Short:   "Programs that reward people for inviting friends.",
		Long: `Programs that reward people for inviting friends: list, create, change and turn them on, and see who joined.

People share a link and a code from your app. When a friend joins and does what the program asks for, both get what you chose: a perk for some days, or credits.`,
	}
	cmd.AddCommand(newList(app), newView(app), newCreate(app), newEdit(app), newEnable(app), newDisable(app), newFriends(app))
	return cmd
}

var programArg = cli.Arg{Name: "program", Help: "The program's key, name or id", Optional: true}

var programKind = cli.ItemKind[program]{
	Noun:          "referral program",
	ID:            func(item program) string { return item.Id },
	Label:         func(item program) string { return item.Name + " (" + item.Key + ")" },
	ListCommand:   "voidhash referral list",
	CreateCommand: "voidhash referral create",
	Keys:          func(item program) []string { return []string{item.Key} },
	Names:         func(item program) []string { return []string{item.Name} },
}

var triggers = []catalog.Spelling{
	{Flag: "first-purchase", API: "first_purchase"},
	{Flag: "trial-started", API: "trial_started"},
	{Flag: "installed", API: "installed"},
}

var triggerTexts = map[api.ReferralTrigger]string{
	"first_purchase": "buys for the first time",
	"trial_started":  "starts a trial or buys",
	"installed":      "joins",
}

func status(item program) string {
	if item.IsEnabled {
		return "on"
	}
	return "off"
}

// inEnvironment asks for production's referrals, or for test's.
func inEnvironment(isTest bool) api.RequestEditorFn {
	environment := "production"
	if isTest {
		environment = "test"
	}
	return func(_ context.Context, request *http.Request) error {
		request.Header.Set("x-environment", environment)
		return nil
	}
}

func listPrograms(ctx context.Context, app *cli.App, projectID string) (cli.List[program], error) {
	return cli.ListAll[program](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.ReferralsListPrograms(ctx, projectID, &api.ReferralsListProgramsParams{Cursor: page.Cursor, Limit: page.Limit})
	})
}

func requireProgram(ctx context.Context, app *cli.App, projectID, input, usage string) (cli.Object[program], error) {
	programs, err := listPrograms(ctx, app, projectID)
	if err != nil {
		return cli.Object[program]{}, err
	}
	return catalog.Require(ctx, app, programKind, programs, input, usage)
}

func newList(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "list",
		Short:   "List the app's referral programs.",
		Example: "voidhash referral list\nvoidhash referral list --json",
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
		programs, err := listPrograms(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(programs)
		case cli.Quiet:
			app.PrintIDs(programs)
			return nil
		}
		names, err := readPerkNames(ctx, app, target.Project.Id)
		if err != nil {
			return err
		}
		cli.PrintTable(app, []cli.Column[program]{
			{Header: "NAME", Cell: func(item program) string { return item.Name }},
			{Header: "KEY", Cell: func(item program) string { return item.Key }},
			{Header: "STATUS", Cell: status},
			{Header: "WHEN A FRIEND", Cell: func(item program) string { return triggerTexts[item.Trigger] }},
			{Header: "INVITER GETS", Cell: func(item program) string { return names.terms(item.InviterReward) }},
			{Header: "FRIEND GETS", Cell: func(item program) string { return names.terms(item.FriendReward) }},
			{Header: "ID", Cell: func(item program) string { return item.Id }},
		}, programs.Items, "No referral programs yet. Create one with 'voidhash referral create'.")
		return nil
	}
	return cmd
}

func newView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "view",
		Short:   "Show a referral program and what came of it.",
		Example: "voidhash referral view friends\nvoidhash referral view friends --test --json",
	}
	cli.SetArgs(cmd, programArg)
	isTest := cmd.Flags().Bool("test", false, "What came of it in test instead of production")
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
		found, err := requireProgram(ctx, app, projectID, cli.ArgAt(args, 0), "voidhash referral view <program>")
		if err != nil {
			return err
		}
		if mode == cli.Quiet {
			app.PrintIDs(found)
			return nil
		}
		came, err := cli.Fetch[results](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ReferralsGetProgramResults(ctx, projectID, found.Value.Id, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		if mode == cli.JSON {
			return app.PrintJSON(catalog.Extend(found.Raw, catalog.RawField{Name: "results", Value: came.Raw}))
		}
		names, err := readPerkNames(ctx, app, projectID)
		if err != nil {
			return err
		}
		item, counts := found.Value, came.Value
		limit := "none"
		if item.MonthlyLimit != nil {
			limit = fmt.Sprintf("%d inviter rewards a month", *item.MonthlyLimit)
		}
		app.Println(cli.Printable(programKind.Label(item)))
		app.Println(cli.FormatFields([]cli.Field{
			{Label: "Status", Value: status(item)},
			{Label: "When a friend", Value: triggerTexts[item.Trigger]},
			{Label: "Inviter gets", Value: names.terms(item.InviterReward)},
			{Label: "Friend gets", Value: names.terms(item.FriendReward)},
			{Label: "Waiting period", Value: fmt.Sprintf("%d days", item.WaitingDays)},
			{Label: "Limit", Value: limit},
			{Label: "Link opens", Value: item.LinkPath},
			{Label: "ID", Value: item.Id},
		}))
		app.Println("")
		app.Println(cli.FormatFields([]cli.Field{
			{Label: "People inviting", Value: strconv.Itoa(counts.SharerCount)},
			{Label: "Friends joined", Value: strconv.Itoa(counts.JoinedCount)},
			{Label: "Friends who earned it", Value: strconv.Itoa(counts.ConvertedCount)},
			{Label: "Don't count", Value: strconv.Itoa(counts.NotCountedCount)},
			{Label: "Rewards waiting", Value: strconv.Itoa(counts.WaitingRewardCount)},
			{Label: "Rewards given", Value: strconv.Itoa(counts.GrantedRewardCount)},
			{Label: "Rewards cancelled", Value: strconv.Itoa(counts.CancelledRewardCount)},
		}))
		return nil
	}
	return cmd
}

// settings are the flags create and edit share.
type settings struct {
	name, trigger, inviterReward, friendReward, monthlyLimit, linkPath *string
	waitingDays                                                        *int
}

func addSettings(cmd *cobra.Command) settings {
	flags := cmd.Flags()
	words := make([]string, len(triggers))
	for index, one := range triggers {
		words[index] = one.Flag
	}
	return settings{
		name:          flags.String("name", "", "What your team sees, such as Invite a Friend"),
		trigger:       cli.AddChoiceFlag(cmd, "trigger", "", words, "", "What a friend does to earn the rewards; installed is only your app's word"),
		inviterReward: flags.String("inviter-reward", "", "What the person who invited gets: "+rewardSyntax),
		friendReward:  flags.String("friend-reward", "", "What the friend gets, given the same way"),
		waitingDays:   flags.Int("waiting-days", 14, "How many days a reward waits; a refund in that time cancels it"),
		monthlyLimit:  flags.String("monthly-limit", "", "The most rewards one person gets for inviting in a month, or none"),
		linkPath:      flags.String("link-path", "/", "The path the invite link opens in the app"),
	}
}

// body is what was passed, as the API takes it.
func (s settings) body(cmd *cobra.Command, app *cli.App, projectID string) (map[string]any, error) {
	body := map[string]any{}
	if cli.Changed(cmd, "name") {
		body["name"] = *s.name
	}
	for _, one := range triggers {
		if one.Flag == *s.trigger {
			body["trigger"] = one.API
		}
	}
	for _, reward := range []struct {
		flag, field string
		input       *string
	}{
		{"inviter-reward", "inviterReward", s.inviterReward},
		{"friend-reward", "friendReward", s.friendReward},
	} {
		if !cli.Changed(cmd, reward.flag) {
			continue
		}
		parsed, err := parseReward(cmd.Context(), app, projectID, "--"+reward.flag, *reward.input)
		if err != nil {
			return nil, err
		}
		body[reward.field] = parsed
	}
	if cli.Changed(cmd, "waiting-days") {
		body["waitingDays"] = *s.waitingDays
	}
	if cli.Changed(cmd, "monthly-limit") {
		if *s.monthlyLimit == "none" {
			body["monthlyLimit"] = nil
		} else {
			limit, err := strconv.Atoi(*s.monthlyLimit)
			if err != nil || limit < 1 {
				return nil, cli.Usagef("--monthly-limit takes a whole number from 1, or none.")
			}
			body["monthlyLimit"] = limit
		}
	}
	if cli.Changed(cmd, "link-path") {
		body["linkPath"] = *s.linkPath
	}
	return body, nil
}

var rejections = map[string]string{
	"referral_key_taken":       "Choose another --key; 'voidhash referral list' shows the program that has it.",
	"referral_key_invalid":     "Pass a --key such as friends.",
	"referral_reward_required": "Pass --inviter-reward or --friend-reward.",
}

func newCreate(app *cli.App) *cobra.Command {
	const usage = "voidhash referral create --name <name> --trigger <trigger> --inviter-reward <reward> [--friend-reward <reward>]"
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create a referral program, off until you enable it.",
		Long: `Create a referral program, off until 'voidhash referral enable' turns it on. Your app names it by its key, which never changes.

A reward is a perk for some days (pro=30d), credits (gems=100, or gems=100,coins=5) or none. Prefer a purchase as the trigger for a reward that costs you something: 'installed' is only your app's word.`,
		Example: `voidhash referral create --name "Invite a Friend" --key friends --trigger first-purchase --inviter-reward pro=30d --friend-reward gems=50 --monthly-limit 10`,
	}
	given := addSettings(cmd)
	key := cmd.Flags().String("key", "", "How your app names it, such as friends (default: made from the name)")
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
		name, err := app.RequireText(ctx, *given.name, cli.TextPrompt{What: "--name", Message: "Name, as your team sees it", Usage: usage})
		if err != nil {
			return err
		}
		if *given.trigger == "" {
			return cli.MissingInput("--trigger", usage)
		}
		if *given.inviterReward == "" && *given.friendReward == "" {
			return cli.MissingInput("--inviter-reward or --friend-reward", usage)
		}
		body, err := given.body(cmd, app, target.Project.Id)
		if err != nil {
			return err
		}
		body["name"] = name
		body["key"] = *key
		if *key == "" {
			body["key"] = catalog.SlugFrom(name)
		}
		created, err := cli.Fetch[program](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ReferralsCreateProgramWithBody(ctx, target.Project.Id, catalog.JSON, catalog.Body(body))
		})
		if err != nil {
			return cli.APIError(err, rejections)
		}
		return app.PrintItem(mode, created, fmt.Sprintf("Created %s. It is off.\nNext:\n  Once your app can enter codes, turn it on: 'voidhash referral enable %s'",
			programKind.Label(created.Value), created.Value.Key))
	}
	return cmd
}

func newEdit(app *cli.App) *cobra.Command {
	const usage = "voidhash referral edit <program> --inviter-reward <reward>"
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Change a referral program for friends who join from now on.",
		Long:  "Change a referral program. Friends who already joined keep the trigger, rewards and waiting period they joined with; the monthly limit applies to every reward from now on. What you don't pass stays as it is.",
		Example: `voidhash referral edit friends --inviter-reward gems=100 --friend-reward none
voidhash referral edit friends --monthly-limit none`,
	}
	cli.SetArgs(cmd, programArg)
	given := addSettings(cmd)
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
		body, err := given.body(cmd, app, target.Project.Id)
		if err != nil {
			return err
		}
		if len(body) == 0 {
			return cli.Usagef("Nothing to change.").WithHint("Pass --name, --trigger, --inviter-reward, --friend-reward, --waiting-days, --monthly-limit or --link-path.")
		}
		found, err := requireProgram(ctx, app, target.Project.Id, cli.ArgAt(args, 0), usage)
		if err != nil {
			return err
		}
		updated, err := update(ctx, app, target.Project.Id, found.Value.Id, body)
		if err != nil {
			return err
		}
		return app.PrintItem(mode, updated, "Updated "+programKind.Label(updated.Value)+".")
	}
	return cmd
}

func update(ctx context.Context, app *cli.App, projectID, programID string, body map[string]any) (cli.Object[program], error) {
	updated, err := cli.Fetch[program](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.ReferralsUpdateProgramWithBody(ctx, projectID, programID, catalog.JSON, catalog.Body(body))
	})
	if err != nil {
		return updated, cli.APIError(err, rejections)
	}
	return updated, nil
}

func newEnable(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "enable",
		Short:   "Turn a referral program on, so friends can join.",
		Long:    "Turn a referral program on, so friends can join. Voidhash knows people from the first release of your app with its SDK, so wait a week after that release: until then, long-time users look new.",
		Example: "voidhash referral enable friends",
	}
	cli.SetArgs(cmd, programArg)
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
		found, err := requireProgram(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash referral enable <program>")
		if err != nil {
			return err
		}
		label := programKind.Label(found.Value)
		if found.Value.IsEnabled {
			return app.PrintItem(mode, found, label+" is on already.")
		}
		enabled, err := update(ctx, app, target.Project.Id, found.Value.Id, map[string]any{"isEnabled": true})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, enabled, label+" is on. Friends can join.")
	}
	return cmd
}

func newDisable(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "disable",
		Short:   "Turn a referral program off; rewards already waiting are still given.",
		Long:    "Turn a referral program off: its links and codes stop working, and friends who already joined earn nothing new. Rewards that already wait are still given. Asks first; --yes skips that.",
		Example: "voidhash referral disable friends --yes",
	}
	cli.SetArgs(cmd, programArg)
	project := cli.AddProjectFlag(cmd)
	yes := cli.AddYesFlag(cmd)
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
		found, err := requireProgram(ctx, app, target.Project.Id, cli.ArgAt(args, 0), "voidhash referral disable <program> --yes")
		if err != nil {
			return err
		}
		label := programKind.Label(found.Value)
		if !found.Value.IsEnabled {
			return app.PrintItem(mode, found, label+" is off already.")
		}
		if err := app.ConfirmChange(ctx, *yes, fmt.Sprintf("Turn %s off? Its links and codes stop working; rewards that already wait are still given.", label)); err != nil {
			return err
		}
		disabled, err := update(ctx, app, target.Project.Id, found.Value.Id, map[string]any{"isEnabled": false})
		if err != nil {
			return err
		}
		return app.PrintItem(mode, disabled, fmt.Sprintf("%s is off. 'voidhash referral enable %s' turns it on again.", label, found.Value.Key))
	}
	return cmd
}

var voidReasons = map[api.ReferralJsonEncodingVoidReason]string{
	"already_referred": "invited before",
	"friend_erased":    "erased",
	"not_new":          "not new",
	"self_referral":    "is the inviter",
}

func newFriends(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "friends",
		Short: "List the friends who joined, newest first, and what became of their rewards.",
		Long:  "List the friends who joined, newest first, and what became of both people's rewards: of every program, of one, or those one person takes part in as inviter or friend.",
		Example: `voidhash referral friends
voidhash referral friends friends --limit 50
voidhash referral friends --person ada@example.com --test`,
	}
	cli.SetArgs(cmd, programArg)
	who := cmd.Flags().String("person", "", "Only those this `person` takes part in: their email, distinct id or id")
	limit := cmd.Flags().Int("limit", 20, "How many of the newest to show, at most 100")
	isTest := cmd.Flags().Bool("test", false, "Those of test instead of production")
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
		params := &api.ReferralsListParams{Limit: limit}
		if input := cli.ArgAt(args, 0); input != "" {
			found, err := requireProgram(ctx, app, target.Project.Id, input, "voidhash referral friends [program]")
			if err != nil {
				return err
			}
			params.ReferralProgramId = &found.Value.Id
		}
		if *who != "" {
			found, err := paywalls.FindPerson(ctx, app, target.Project.Id, *who)
			if err != nil {
				return err
			}
			params.PersonId = &found.Value.Id
		}
		friends, info, err := cli.FetchPage[friend](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.ReferralsList(ctx, target.Project.Id, params, inEnvironment(*isTest))
		})
		if err != nil {
			return err
		}
		switch mode {
		case cli.JSON:
			return app.PrintJSON(friends)
		case cli.Quiet:
			app.PrintIDs(friends)
			return nil
		}
		cli.PrintTable(app, []cli.Column[friend]{
			{Header: "JOINED", Cell: func(item friend) string { return app.FormatTimeAgo(item.JoinedAt) }},
			{Header: "FRIEND", Cell: func(item friend) string { return personLabel(item.Friend) }},
			{Header: "INVITED BY", Cell: func(item friend) string { return personLabel(item.Inviter) }},
			{Header: "PROGRAM", Cell: func(item friend) string { return item.ProgramKey }},
			{Header: "COUNTS", Cell: func(item friend) string {
				if item.VoidReason == nil {
					return "yes"
				}
				return "no: " + voidReasons[*item.VoidReason]
			}},
			{Header: "INVITER'S REWARD", Cell: func(item friend) string { return rewardStatus(app, item, "inviter") }},
			{Header: "FRIEND'S REWARD", Cell: func(item friend) string { return rewardStatus(app, item, "friend") }},
			{Header: "ID", Cell: func(item friend) string { return item.Id }},
		}, friends.Items, "Nobody has joined yet.")
		if info.HasNextPage {
			app.Notef("Showing the %d newest. See one person's with --person.", *limit)
		}
		return nil
	}
	return cmd
}

// personLabel is a person as a table shows them; whoever was erased has
// neither id.
func personLabel(person api.ReferralPerson) string {
	switch {
	case person.DistinctId != nil:
		return *person.DistinctId
	case person.PersonId != "":
		return person.PersonId
	}
	return "erased"
}
