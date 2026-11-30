package ads

import (
	"context"
	"fmt"
	"regexp"
	"slices"
	"strconv"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/prompt"
)

// newAdGroup creates `voidhash ads ad-group`.
func newAdGroup(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:     "ad-group",
		Aliases: []string{"ad-set", "adset"},
		Short:   "Create and change ad groups (Meta's ad sets).",
		Long:    "Create and change ad groups (Meta's ad sets): whom a campaign's ads reach, what they optimize for, when they run and, unless the campaign has one, their budget. 'voidhash ads campaigns <campaign>' shows a campaign's.",
	}
	cmd.AddCommand(newAdGroupCreate(app), newAdGroupEdit(app), newPause(app, adGroupLevel), newResume(app, adGroupLevel),
		newDuplicate(app, adGroupLevel), newArchive(app, adGroupLevel), newDelete(app, adGroupLevel))
	return cmd
}

// Conversions, which are counted on a website or in an app, come first.
var optimizationEvents = dashed("purchase", "subscribe", "start_trial", "complete_registration", "lead", "add_to_cart", "initiate_checkout",
	"view_content", "app_install", "landing_page_view", "link_click", "thruplay", "impressions", "reach")

// onWebsite reports whether what an ad group optimizes for is counted on a
// website, with a dataset, unless it is counted in an app.
func onWebsite(event string) bool {
	return slices.Index(optimizationEvents, event) < slices.Index(optimizationEvents, "app-install")
}

// attributionWindows are the days a conversion is credited after a click and
// after a view, as --attribution spells them.
var attributionWindows = map[string]reports.Body{
	"7d-click-1d-view": {"clickDays": 7, "viewDays": 1},
	"7d-click":         {"clickDays": 7, "viewDays": 0},
	"1d-click-1d-view": {"clickDays": 1, "viewDays": 1},
	"1d-click":         {"clickDays": 1, "viewDays": 0},
}

var publisherPlatforms = []string{"facebook", "instagram", "messenger", "audience-network", "threads"}

var (
	countryPattern = regexp.MustCompile(`^[A-Za-z]{2}$`)
	agesPattern    = regexp.MustCompile(`^(\d{2})(?:-(\d{2})|\+)$`)
)

// parseCountries reads countries separated by commas or spaces.
func parseCountries(texts []string) ([]string, error) {
	var countries []string
	for _, code := range strings.FieldsFunc(strings.Join(texts, ","), func(r rune) bool { return r == ',' || r == ' ' }) {
		if !countryPattern.MatchString(code) {
			return nil, cli.Usagef("%q is not a country.", code).WithHint("Countries are two-letter codes, such as CZ, separated by commas.")
		}
		if code = strings.ToUpper(code); !slices.Contains(countries, code) {
			countries = append(countries, code)
		}
	}
	if len(countries) == 0 {
		return nil, cli.Usagef("Name at least one country.").WithHint("Countries are two-letter codes, such as CZ, separated by commas.")
	}
	return countries, nil
}

// parseAges reads a range of ages: `25-54`, or `25+`, where 65 means 65 and
// older.
func parseAges(text string) (low, high int, err error) {
	match := agesPattern.FindStringSubmatch(strings.TrimSpace(text))
	if match != nil {
		low, _ = strconv.Atoi(match[1])
		high = 65
		if match[2] != "" {
			high, _ = strconv.Atoi(match[2])
		}
	}
	if match == nil || low < 18 || high > 65 || low > high {
		return 0, 0, cli.Usagef("--ages %q is not a range of ages from 18 to 65.", text).WithHint("Write it as 25-54, or 25+ for 25 and older.")
	}
	return low, high, nil
}

// audiences are the ids of the custom audiences texts name.
func (m *managed) audiences(ctx context.Context, texts []string) ([]string, error) {
	ids := []string{}
	for _, text := range texts {
		id, err := m.named(ctx, "custom audience", text, audiencesOf)
		if err != nil {
			return nil, err
		}
		ids = append(ids, id)
	}
	return ids, nil
}

const adGroupCreateUsage = "voidhash ads ad-group create <name> --campaign <campaign> --country <countries>"

func newAdGroupCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create an ad group in a campaign, paused.",
		Long: `Create an ad group in a campaign, paused unless --status on says otherwise, which asks first.

Unless flags say otherwise it optimizes for purchases on the website, counted with the account's dataset and credited up to 7 days after a click and 1 day after a view; Meta may reach beyond the ages and audiences named when it expects better results (Advantage+ audience), and chooses where the ads show.

It takes a budget exactly when its campaign has none. On a terminal you are asked for what is missing, with the account's audiences to choose from.`,
		Example: `voidhash ads ad-group create
voidhash ads ad-group create "Czechia broad" --campaign "Czechia sales" --country CZ --exclude-audience "Customers, March 2026" --exclude-audience Subscribers
voidhash ads ad-group create "Christmas" --campaign 120210000000000001 --country CZ,SK --lifetime-budget 20000 --ends 2026-12-24
voidhash ads ad-group create "iOS installs" --campaign "App installs" --country CZ --budget 500 --optimize-for app-install --app 1234567890 --store-url https://apps.apple.com/app/id1234567890`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "name", Help: "The ad group's name", Optional: true})
	flags := cmd.Flags()
	campaignFlag := flags.String("campaign", "", "The campaign to create it in: its name or id")
	budgetText := flags.String("budget", "", "Its own daily budget, as an `amount` in the account's currency: 1000 or 1000.50")
	lifetimeText := flags.String("lifetime-budget", "", "Its own budget over its whole schedule, as an `amount`; needs --ends")
	countryFlag := cli.AddStringsFlag(cmd, "country", "", "Countries to reach, as two-letter codes separated by commas: CZ,SK")
	ages := flags.String("ages", "", "The ages to reach, as a `range` from 18 to 65: 25-54, or 25+ (default: 18+)")
	gender := cli.AddChoiceFlag(cmd, "gender", "", []string{"female", "male"}, "", "Reach only women or only men (default: everyone)")
	include := cli.AddStringsFlag(cmd, "audience", "", "A custom audience to reach: its name or id")
	exclude := cli.AddStringsFlag(cmd, "exclude-audience", "", "A custom audience to leave out: its name or id; none for no audience")
	noExpansion := flags.Bool("no-audience-expansion", false, "Never reach beyond the ages and audiences named (turns Meta's Advantage+ audience off)")
	placements := cli.AddStringsFlag(cmd, "placement", "", "Show ads only on this platform: "+strings.Join(publisherPlatforms, ", ")+" (default: Meta chooses)")
	event := cli.AddChoiceFlag(cmd, "optimize-for", "", optimizationEvents, "purchase", "The event delivery is optimized for (default: purchase)")
	dataset := flags.String("dataset", "", "The dataset (Meta pixel) website conversions are counted with: its name or id (default: the account's)")
	appID := flags.String("app", "", "Count conversions in an app: its `id` on Meta; pass it with --store-url")
	storeURL := flags.String("store-url", "", "The app's App Store or Google Play page")
	attribution := cli.AddChoiceFlag(cmd, "attribution", "", []string{"7d-click-1d-view", "7d-click", "1d-click-1d-view", "1d-click"}, "", "How long after a click and a view conversions are credited (default: 7d-click-1d-view for conversions)")
	bidStrategy := cli.AddChoiceFlag(cmd, "bid-strategy", "", bidStrategies, "", "How its own budget is bid (default: lowest-cost)")
	bidText := flags.String("bid", "", "The bid cap or target cost of bid-cap and cost-cap, as an `amount`")
	minRoas := flags.Float64("min-roas", 0, "The `return` on ad spend min-roas aims for, such as 1.5")
	starts := flags.String("starts", "", "When it starts, as a day or `time` in the account's time zone (default: right away)")
	ends := flags.String("ends", "", "When it ends, as a day (its end) or `time` in the account's time zone (default: it runs on)")
	beneficiary := flags.String("dsa-beneficiary", "", "The `name` of who benefits from ads shown in the EU (default: the account's); pass it with --dsa-payor")
	payor := flags.String("dsa-payor", "", "The `name` of who pays for ads shown in the EU (default: the account's); pass it with --dsa-beneficiary")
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
		switch {
		case *budgetText != "" && *lifetimeText != "":
			return cli.Usagef("--budget and --lifetime-budget contradict each other.").WithHint("Pass one of them.")
		case *lifetimeText != "" && *ends == "":
			return cli.Usagef("--lifetime-budget is spent over a schedule, so it needs an end.").WithHint("Add --ends, such as --ends 2026-12-24.")
		case (*appID == "") != (*storeURL == ""):
			return cli.Usagef("--app and --store-url name the app together.").WithHint("Pass both.")
		case *event == "app-install" && *appID == "":
			return cli.Usagef("App installs are counted in an app.").WithHint("Pass the app with --app and --store-url.")
		case (*beneficiary == "") != (*payor == ""):
			return cli.Usagef("--dsa-beneficiary and --dsa-payor are set together.").WithHint("Pass both; they can be the same name.")
		}
		targeting := reports.Body{}
		if *ages != "" {
			low, high, err := parseAges(*ages)
			if err != nil {
				return err
			}
			targeting["ageMin"], targeting["ageMax"] = low, high
		}
		for _, platform := range *placements {
			if !slices.Contains(publisherPlatforms, platform) {
				return cli.Usagef("--placement %q is not a platform.", platform).WithHint("It is one of: " + strings.Join(publisherPlatforms, ", ") + ".")
			}
		}
		t, err := campaignLevel.open(ctx, app, *project, *campaignFlag, adGroupCreateUsage)
		if err != nil {
			return err
		}
		if *status == "on" {
			if err := campaignLevel.readNow(ctx, t); err != nil {
				return err
			}
		}
		campaign, currency := t.Value, t.account.Currency
		name, err := app.RequireText(ctx, cli.ArgAt(args, 0), cli.TextPrompt{What: "the name", Message: "Ad group name", Usage: adGroupCreateUsage})
		if err != nil {
			return err
		}

		body := reports.Body{"campaignId": campaign.ID, "name": name, "status": *status, "optimizationEvent": underscored(*event)}
		funds := budget{Currency: currency, Period: "daily", Level: "ad_group"}
		spends, asOf := "Its budget is ", ""
		switch {
		case campaign.Budget != nil && *budgetText+*lifetimeText != "":
			return cli.Usagef("The campaign %s has a budget its ad groups share, so an ad group in it has none of its own.", campaignLevel.label(campaign)).
				WithHint("Leave the budget out, or create it in a campaign without one.")
		case campaign.Budget != nil:
			funds, spends, asOf = *campaign.Budget, "It shares the campaign's budget of ", t.asOf()
		default:
			text, flag := *budgetText, "--budget"
			if *lifetimeText != "" {
				text, flag, funds.Period = *lifetimeText, "--lifetime-budget", "lifetime"
			}
			amount, err := askAmount(ctx, app, text, currency, cli.TextPrompt{What: flag, Message: "Daily budget", Usage: adGroupCreateUsage + " --budget <amount>"})
			if err != nil {
				return err
			}
			funds.Amount = float64(amount)
			body["budget"] = reports.Body{"amount": amount, "period": funds.Period}
		}

		if len(*countryFlag) == 0 {
			text, err := app.RequireText(ctx, "", cli.TextPrompt{What: "--country", Message: "Countries to reach, as two-letter codes separated by commas", Usage: adGroupCreateUsage,
				Validate: func(answer string) (string, error) {
					_, err := parseCountries([]string{answer})
					return answer, problemWithHint(err)
				}})
			if err != nil {
				return err
			}
			*countryFlag = []string{text}
		}
		countries, err := parseCountries(*countryFlag)
		if err != nil {
			return err
		}
		targeting["countries"] = countries
		if *gender != "" {
			targeting["genders"] = []string{*gender}
		}
		if *noExpansion {
			targeting["isAudienceExpansionEnabled"] = false
		}
		if len(*include) > 0 {
			if targeting["customAudienceIds"], err = t.audiences(ctx, *include); err != nil {
				return err
			}
		}
		excluded, err := t.excluded(ctx, *exclude, cli.Changed(cmd, "exclude-audience"))
		if err != nil {
			return err
		}
		if len(excluded) > 0 {
			targeting["excludedCustomAudienceIds"] = excluded
		}
		body["targeting"] = targeting
		if len(*placements) > 0 {
			platforms := make([]string, len(*placements))
			for index, platform := range *placements {
				platforms[index] = underscored(platform)
			}
			body["placements"] = reports.Body{"kind": "selected", "publisherPlatforms": platforms}
		}

		switch {
		case *appID != "":
			body["app"] = reports.Body{"applicationId": *appID, "storeUrl": *storeURL}
		case *dataset != "":
			if body["datasetId"], err = t.named(ctx, "dataset", *dataset, datasetsOf); err != nil {
				return err
			}
		case onWebsite(*event):
			id, err := t.defaultOption(ctx, "dataset", "--dataset", datasetsOf, func(settings managementSettings) *string { return settings.DatasetID }, adGroupCreateUsage+" --dataset <dataset>")
			if err != nil {
				return err
			}
			body.Text("datasetId", id)
		}
		if *attribution != "" {
			body["attributionWindow"] = attributionWindows[*attribution]
		}
		body.Text("bidStrategy", underscored(*bidStrategy)).Text("dsaBeneficiary", *beneficiary).Text("dsaPayor", *payor)
		if *bidText != "" {
			if body["bidAmount"], err = parseAmount("--bid", *bidText, currency); err != nil {
				return err
			}
		}
		if cli.Changed(cmd, "min-roas") {
			body["minRoas"] = *minRoas
		}
		if err := addSchedule(body, *starts, *ends, t.account.Timezone); err != nil {
			return err
		}

		if *status == "on" {
			question := fmt.Sprintf("Create the ad group %s in %s, on?", name, campaignLevel.the(campaign))
			var start, end *string
			if at, ok := body["startsAt"].(string); ok {
				start = &at
			}
			if at, ok := body["endsAt"].(string); ok {
				end = &at
			}
			if err := confirmSpending(ctx, app, *yes, question, spends+perPeriod(funds)+asOf+". "+ceiling(funds, daysLeft(app.Now(), start, end), t.shares)); err != nil {
				return err
			}
		}
		made, err := adGroupLevel.newObject(ctx, &t.managed, "the ad group "+name, campaignLevel.look(campaign), body)
		if err != nil {
			return err
		}
		return app.PrintItem(mode, made, fmt.Sprintf("Created %s in %s: %s.\nAdd ads with 'voidhash ads ad create <images> --ad-group %s'.",
			adGroupLevel.the(made.Value), campaign.Name, made.Value.state(adGroupLevel), made.Value.ID))
	}
	return cmd
}

// excluded are the ids of the audiences to leave out. On a terminal without
// the flag, the person chooses from the account's.
func (m *managed) excluded(ctx context.Context, texts []string, given bool) ([]string, error) {
	if given {
		return m.audiences(ctx, slices.DeleteFunc(slices.Clone(texts), func(text string) bool { return text == "none" || text == "" }))
	}
	if !m.app.IsInteractive() {
		return nil, nil
	}
	options, err := m.options(ctx)
	if err != nil || len(options.CustomAudiences) == 0 {
		return nil, err
	}
	labels := make([]string, len(options.CustomAudiences))
	for index, item := range options.CustomAudiences {
		labels[index] = optionKind("").Label(item)
	}
	picked, err := cli.ChooseSeveral(ctx, m.app, "Which audiences are left out?", labels, prompt.MultiSelectOptions{AllowNone: true, Prompt: "Numbers, separated by commas; Enter for none"})
	if err != nil {
		return nil, err
	}
	ids := make([]string, len(picked))
	for index, choice := range picked {
		ids[index] = options.CustomAudiences[choice].ID
	}
	return ids, nil
}

// defaultOption is the Page or dataset something new uses when the command
// names none: empty when the account has a default, which the API fills in;
// else the only one there is, or the one the person chooses.
func (m *managed) defaultOption(ctx context.Context, noun, flag string, of func(managementOptions) []option, current func(managementSettings) *string, usage string) (string, error) {
	settings, err := m.settings(ctx)
	if err != nil {
		return "", err
	}
	if current(settings) != nil {
		return "", nil
	}
	if !m.app.IsInteractive() {
		failure := cli.MissingInput(flag, usage)
		failure.Hint += fmt.Sprintf("\nOr set the account's default: voidhash ads management edit act_%s %s <%s>", m.account.ExternalID, flag, strings.ToLower(noun))
		return "", failure
	}
	options, err := m.options(ctx)
	if err != nil {
		return "", err
	}
	if items := of(options); len(items) != 1 {
		picked, err := cli.ChooseItem(ctx, m.app, optionKind(noun), items, "")
		return picked.ID, err
	}
	only := of(options)[0]
	m.app.Notef("%s", cli.Printable(fmt.Sprintf("Using the %s %s, the only one.", noun, optionKind(noun).Label(only))))
	return only.ID, nil
}

// addSchedule adds when something starts and ends to its body.
func addSchedule(body reports.Body, starts, ends, zone string) error {
	var err error
	if starts != "" {
		if body["startsAt"], err = parseWhen("--starts", starts, zone, false); err != nil {
			return err
		}
	}
	if ends != "" {
		if body["endsAt"], err = parseWhen("--ends", ends, zone, true); err != nil {
			return err
		}
	}
	return nil
}

func newAdGroupEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Change an ad group's name, budget, schedule or bid.",
		Long: `Change an ad group's name, budget, schedule or bid. Only what you pass changes. What may spend more says the most it can spend and asks first; --yes skips the question: a higher budget or bid, a lower return to aim for, an earlier start, a later end, and fewer days for a lifetime budget. They are compared with what is set on Meta now; when Meta cannot be read and Voidhash last read it more than 5 minutes ago, any of them asks.

A budget shared by the campaign's ad groups is changed on the campaign.`,
		Example: `voidhash ads ad-group edit "Czechia broad" --budget 600
voidhash ads ad-group edit "Christmas" --ends 2026-12-26 --name "Christmas, extended"`,
	}
	cli.SetArgs(cmd, adGroupLevel.arg())
	flags := cmd.Flags()
	name := flags.String("name", "", "Its new name")
	budgetText := flags.String("budget", "", "Its own new budget, as an `amount` in the account's currency: per day, or in all when it has a lifetime budget")
	starts := flags.String("starts", "", "When it starts, as a day or `time` in the account's time zone, before it has started")
	ends := flags.String("ends", "", "When it ends, as a day (its end) or `time` in the account's time zone")
	bidText := flags.String("bid", "", "Its new bid cap or target cost, as an `amount`")
	minRoas := flags.Float64("min-roas", 0, "The new `return` on ad spend min-roas aims for, such as 1.5")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	yes := addSpendingYesFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		if *name == "" && *budgetText == "" && *starts == "" && *ends == "" && *bidText == "" && !cli.Changed(cmd, "min-roas") {
			return cli.Usagef("Nothing to change.").WithHint("See 'voidhash ads ad-group edit --help' for what it can change.")
		}
		t, err := adGroupLevel.open(ctx, app, *project, cli.ArgAt(args, 0), adGroupLevel.usage("edit"))
		if err != nil {
			return err
		}
		if *budgetText+*starts+*ends+*bidText != "" || cli.Changed(cmd, "min-roas") {
			if err := adGroupLevel.readNow(ctx, t); err != nil {
				return err
			}
		}
		body := reports.Body{}.Text("name", *name)
		edit := &spendingEdit{t: t, l: adGroupLevel, after: t.Value}
		if *budgetText != "" {
			if err := edit.budget(*budgetText, body); err != nil {
				return err
			}
		}
		if err := edit.schedule(*starts, *ends, body); err != nil {
			return err
		}
		if *bidText != "" {
			if err := edit.bid(*bidText, body); err != nil {
				return err
			}
		}
		if cli.Changed(cmd, "min-roas") {
			edit.minRoas(*minRoas, body)
		}
		if err := edit.confirm(ctx, *yes); err != nil {
			return err
		}
		changed, err := adGroupLevel.change(ctx, t, body)
		if err != nil {
			return err
		}
		human := fmt.Sprintf("Changed %s: %s", adGroupLevel.the(changed.Value), changed.Value.state(adGroupLevel))
		if changed.Value.EndsAt != nil {
			human += ", until " + showWhen(*changed.Value.EndsAt, t.account.Timezone)
		}
		return app.PrintItem(mode, changed, human+".")
	}
	return cmd
}
