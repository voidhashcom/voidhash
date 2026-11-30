package ads

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"net/http"
	"slices"
	"strconv"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// managementPermissions are what an access token needs to manage ads.
const managementPermissions = "ads_management, pages_show_list and pages_manage_ads"

// managementSettings are whether an ad account's ads can be changed through
// Voidhash, and what new ads use unless a command says otherwise.
type managementSettings struct {
	IsEnabled          bool    `json:"isEnabled"`
	EnabledAt          *string `json:"enabledAt"`
	Currency           string  `json:"currency"`
	PageID             *string `json:"pageId"`
	InstagramAccountID *string `json:"instagramAccountId"`
	DatasetID          *string `json:"datasetId"`
	URLParameters      string  `json:"urlParameters"`
	DsaBeneficiary     *string `json:"dsaBeneficiary"`
	DsaPayor           *string `json:"dsaPayor"`
	DailyBudgetLimit   *int64  `json:"dailyBudgetLimit"`
}

// option is a Page, Instagram account, dataset or custom audience to choose.
type option struct {
	ID              string  `json:"id"`
	Name            *string `json:"name"`
	Username        *string `json:"username"`
	ApproximateSize *struct {
		Lower float64 `json:"lower"`
		Upper float64 `json:"upper"`
	} `json:"approximateSize"`
}

func (o option) name() string {
	switch {
	case o.Username != nil:
		return "@" + *o.Username
	case o.Name != nil:
		return *o.Name
	}
	return o.ID
}

func (o option) size() string {
	if o.ApproximateSize == nil {
		return ""
	}
	return fmt.Sprintf("%s to %s people", reports.FormatCount(o.ApproximateSize.Lower), reports.FormatCount(o.ApproximateSize.Upper))
}

type managementOptions struct {
	Pages              []option `json:"pages"`
	InstagramAccounts  []option `json:"instagramAccounts"`
	Datasets           []option `json:"datasets"`
	CustomAudiences    []option `json:"customAudiences"`
	MinimumDailyBudget *int64   `json:"minimumDailyBudget"`
	DsaDefaults        struct {
		Beneficiary *string `json:"beneficiary"`
		Payor       *string `json:"payor"`
	} `json:"platformDsaDefaults"`
}

func optionKind(noun string) cli.ItemKind[option] {
	return cli.ItemKind[option]{
		Noun: noun,
		ID:   func(item option) string { return item.ID },
		Label: func(item option) string {
			label := item.name() + " (" + item.ID
			if size := item.size(); size != "" {
				label += ", " + size
			}
			return label + ")"
		},
		ListCommand: "voidhash ads management view",
		Names: func(item option) []string {
			names := []string{item.name()}
			if item.Username != nil {
				names = append(names, *item.Username)
			}
			return names
		},
	}
}

// managed is an ad account a command creates or changes ads of, with its
// settings and options read when they are first needed.
type managed struct {
	app       *cli.App
	project   *cli.ProjectContext
	projectID string
	account   account

	settingsRead *cli.Object[managementSettings]
	optionsRead  *cli.Object[managementOptions]
}

func (m *managed) settings(ctx context.Context) (managementSettings, error) {
	if m.settingsRead == nil {
		read, err := cli.Fetch[managementSettings](ctx, m.app, func(c *api.Client) (*http.Response, error) {
			return c.AdAccountsGetManagementSettings(ctx, m.projectID, m.account.ID)
		})
		if err != nil {
			return managementSettings{}, err
		}
		m.settingsRead = &read
	}
	return m.settingsRead.Value, nil
}

func (m *managed) options(ctx context.Context) (managementOptions, error) {
	if m.optionsRead == nil {
		read, err := cli.Fetch[managementOptions](ctx, m.app, func(c *api.Client) (*http.Response, error) {
			return c.AdAccountsGetManagementOptions(ctx, m.projectID, m.account.ID)
		})
		if err != nil {
			return managementOptions{}, m.refused(err, "voidhash ads campaigns")
		}
		m.optionsRead = &read
	}
	return m.optionsRead.Value, nil
}

// studio is where the account's managing settings are, for what a person
// only does there.
func (m *managed) studio() string {
	if settings, err := m.app.Config(); err == nil {
		if address, ok := cli.DashboardURL(settings.WebURL, m.project, "settings/ad-platforms/meta?tab=managing"); ok {
			return "in Studio: " + address
		}
	}
	return "in Studio, under Settings → Ad platforms → Meta → Managing ads"
}

func (m *managed) turnOnHint() string { return "A person turns it on " + m.studio() }

func isPlatformID(text string) bool {
	_, err := strconv.ParseUint(text, 10, 64)
	return err == nil
}

// named is the platform's id of what input names: a number is an id, anything
// else the name of one of the account's options.
func (m *managed) named(ctx context.Context, noun, input string, of func(managementOptions) []option) (string, error) {
	input = strings.TrimSpace(input)
	if isPlatformID(input) {
		return input, nil
	}
	options, err := m.options(ctx)
	if err != nil {
		return "", err
	}
	found, err := cli.FindItem(optionKind(noun), of(options), input)
	return found.ID, err
}

func pagesOf(o managementOptions) []option     { return o.Pages }
func instagramOf(o managementOptions) []option { return o.InstagramAccounts }
func datasetsOf(o managementOptions) []option  { return o.Datasets }
func audiencesOf(o managementOptions) []option { return o.CustomAudiences }

// newManagement creates `voidhash ads management`.
func newManagement(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "management",
		Short: "Whether Voidhash may create and change an ad account's ads, and what new ads use.",
		Long: `Whether campaigns, ad groups and ads of an ad account can be created and changed through Voidhash, the daily budget limit they are held within, and what new ads use: the Page, Instagram account, dataset and URL parameters.

A person turns managing on, and sets and raises the limit, in Studio: the limit holds whoever runs commands here, scripts and agents included. The account has to be connected with a system user token that grants ` + managementPermissions + `.`,
	}
	cmd.AddCommand(newManagementView(app), newManagementEdit(app), newManagementDisable(app))
	return cmd
}

var accountArg = cli.Arg{Name: "account", Help: "The ad account's name, act_ id or id (default: the only one connected)", Optional: true}

// managementAccount is the account a management command's argument names.
func managementAccount(ctx context.Context, app *cli.App, project, input, usage string) (*managed, error) {
	target, err := app.ResolveProject(ctx, project)
	if err != nil {
		return nil, err
	}
	found, err := requireAccount(ctx, app, target.Project.Id, input, usage)
	if err != nil {
		return nil, err
	}
	return &managed{app: app, project: target, projectID: target.Project.Id, account: found.Value}, nil
}

// fields are the settings for people, with the names options give ids.
func (m *managed) fields(settings managementSettings, options *managementOptions) []cli.Field {
	name := func(id *string, of func(managementOptions) []option) string {
		if id == nil {
			return "-"
		}
		if options != nil {
			for _, item := range of(*options) {
				if item.ID == *id && item.name() != item.ID {
					return item.name() + " (" + item.ID + ")"
				}
			}
		}
		return *id
	}
	state := "off"
	if settings.IsEnabled {
		state = "on"
		if settings.EnabledAt != nil {
			state += ", since " + m.app.FormatDate(*settings.EnabledAt)
		}
	}
	limit := "-"
	if settings.DailyBudgetLimit != nil {
		limit = cli.FormatMoney(*settings.DailyBudgetLimit, settings.Currency)
	}
	dsa := func(set, platform *string) string {
		switch {
		case set != nil:
			return *set
		case platform != nil:
			return *platform + " (Meta's default)"
		}
		return "-"
	}
	var defaults managementOptions
	if options != nil {
		defaults = *options
	}
	return []cli.Field{
		{Label: "Managing", Value: state},
		{Label: "Daily budget limit", Value: limit},
		{Label: "Page", Value: name(settings.PageID, pagesOf)},
		{Label: "Instagram account", Value: name(settings.InstagramAccountID, instagramOf)},
		{Label: "Dataset", Value: name(settings.DatasetID, datasetsOf)},
		{Label: "URL parameters", Value: settings.URLParameters},
		{Label: "EU beneficiary", Value: dsa(settings.DsaBeneficiary, defaults.DsaDefaults.Beneficiary)},
		{Label: "EU payor", Value: dsa(settings.DsaPayor, defaults.DsaDefaults.Payor)},
	}
}

func newManagementView(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "view",
		Short: "Show whether managing is on, its limit and defaults, and what there is to choose from.",
		Long: `Show whether managing an ad account's ads is on, the daily budget limit, what new ads use, and what there is to choose from: the account's Pages, Instagram accounts, datasets and custom audiences, read from Meta now.

--json prints the settings object with what there is to choose from added as options, or null when Meta could not be read.`,
		Example: `voidhash ads management view
voidhash ads management view act_1234567890 --json`,
	}
	cli.SetArgs(cmd, accountArg)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		m, err := managementAccount(ctx, app, *project, cli.ArgAt(args, 0), "voidhash ads management view <account>")
		if err != nil {
			return err
		}
		settings, err := m.settings(ctx)
		if err != nil {
			return err
		}
		// The settings are Voidhash's own, so they show even when Meta does
		// not answer for the options.
		options, optionsErr := m.options(ctx)
		if optionsErr != nil && !cli.IsAPIError(optionsErr) {
			return optionsErr
		}
		if *asJSON {
			raw := []byte("null")
			if optionsErr == nil {
				raw = m.optionsRead.Raw
			} else {
				warnOptions(app, optionsErr)
			}
			var out bytes.Buffer
			out.Write(bytes.TrimSuffix(bytes.TrimSpace(m.settingsRead.Raw), []byte("}")))
			out.WriteString(`,"options":`)
			out.Write(raw)
			out.WriteString("}")
			return app.PrintJSON(json.RawMessage(out.Bytes()))
		}
		label := cli.Printable(accountKind.Label(m.account))
		if optionsErr != nil {
			app.Println(label + "\n" + cli.FormatFields(m.fields(settings, nil)))
			warnOptions(app, optionsErr)
		} else {
			fields := m.fields(settings, &options)
			if options.MinimumDailyBudget != nil {
				fields = slices.Insert(fields, 2, cli.Field{Label: "Minimum daily budget", Value: cli.FormatMoney(*options.MinimumDailyBudget, settings.Currency)})
			}
			sections := []string{label + "\n" + cli.FormatFields(fields)}
			for _, section := range []struct {
				title string
				items []option
			}{
				{"Pages", options.Pages}, {"Instagram accounts", options.InstagramAccounts},
				{"Datasets", options.Datasets}, {"Custom audiences", options.CustomAudiences},
			} {
				text := section.title + ": none"
				if len(section.items) > 0 {
					rows := make([][]string, len(section.items))
					for index, item := range section.items {
						rows[index] = []string{"  " + item.name(), item.ID, item.size()}
					}
					text = section.title + "\n" + cli.FormatRows(rows)
				}
				sections = append(sections, text)
			}
			app.Println(strings.Join(sections, "\n\n"))
		}
		if !settings.IsEnabled {
			app.Notef("%s", cli.Printable(m.turnOnHint()))
		}
		return nil
	}
	return cmd
}

func warnOptions(app *cli.App, err error) {
	app.Warnf("%s", cli.Printable("What there is to choose from could not be read. "+problemWithHint(err).Error()))
}

func newManagementDisable(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "disable",
		Short: "Stop letting an ad account's ads be created and changed through Voidhash.",
		Long:  "Stop letting an ad account's campaigns, ad groups and ads be created and changed through Voidhash. Its ads keep running as they are, and its settings are kept. Only a person can turn it on again, in Studio.",
		Example: `voidhash ads management disable
voidhash ads management disable act_1234567890`,
	}
	cli.SetArgs(cmd, accountArg)
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		m, err := managementAccount(ctx, app, *project, cli.ArgAt(args, 0), "voidhash ads management disable <account>")
		if err != nil {
			return err
		}
		disabled, err := cli.Fetch[managementSettings](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdAccountsDeactivateManagement(ctx, m.projectID, m.account.ID)
		})
		if err != nil {
			return err
		}
		if *asJSON {
			return app.PrintJSON(disabled)
		}
		app.Println(cli.Printable(fmt.Sprintf("Managing ads is off for %s. Its ads keep running as they are.", accountKind.Label(m.account))))
		return nil
	}
	return cmd
}

func newManagementEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Set what new ads of an ad account use, or lower its daily budget limit.",
		Long: `Set what new ads of an ad account use unless a command says otherwise, or lower its daily budget limit. Only what you pass changes, and ads that exist stay as they are. On a terminal without any of these flags, you choose the Page, Instagram account and dataset from the account's own.

A person raises the limit in Studio.`,
		Example: `voidhash ads management edit
voidhash ads management edit --page "Acme Fitness" --instagram acme.fitness --dataset "Acme web"
voidhash ads management edit act_1234567890 --daily-budget-limit 1500
voidhash ads management edit --dsa-beneficiary "Acme s.r.o." --dsa-payor "Acme s.r.o."`,
	}
	cli.SetArgs(cmd, accountArg)
	flags := cmd.Flags()
	page := flags.String("page", "", "The Facebook Page ads run as: its name or id")
	clearPage := flags.Bool("clear-page", false, "Remove the default Page")
	instagram := flags.String("instagram", "", "The Instagram account ads run as: its `username` or id")
	clearInstagram := flags.Bool("clear-instagram", false, "Remove the default Instagram account")
	dataset := flags.String("dataset", "", "The dataset (Meta pixel) conversions are counted with: its name or id")
	clearDataset := flags.Bool("clear-dataset", false, "Remove the default dataset")
	urlParameters := flags.String("url-parameters", "", "The `parameters` added to ads' links; they must carry campaign_id, adset_id and ad_id")
	clearURLParameters := flags.Bool("clear-url-parameters", false, "Return to Voidhash's default URL parameters")
	beneficiary := flags.String("dsa-beneficiary", "", "The `name` of who benefits from ads shown in the EU; pass it with --dsa-payor")
	payor := flags.String("dsa-payor", "", "The `name` of who pays for ads shown in the EU; pass it with --dsa-beneficiary")
	clearDsa := flags.Bool("clear-dsa", false, "Leave the EU beneficiary and payor to Meta's own defaults")
	limitText := flags.String("daily-budget-limit", "", "A lower limit on any one daily budget, as an `amount` in the account's currency")
	project := cli.AddProjectFlag(cmd)
	asJSON := cli.AddJSONFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		for _, pair := range []struct {
			value string
			clear bool
			name  string
		}{
			{*page, *clearPage, "page"}, {*instagram, *clearInstagram, "instagram"}, {*dataset, *clearDataset, "dataset"},
			{*urlParameters, *clearURLParameters, "url-parameters"}, {*beneficiary + *payor, *clearDsa, "dsa"},
		} {
			if pair.value != "" && pair.clear {
				return cli.Usagef("--clear-%s cannot be combined with a new value.", pair.name).WithHint("Pass one of them.")
			}
		}
		if (*beneficiary == "") != (*payor == "") {
			return cli.Usagef("--dsa-beneficiary and --dsa-payor are set together.").WithHint("Pass both; they can be the same name.")
		}
		m, err := managementAccount(ctx, app, *project, cli.ArgAt(args, 0), "voidhash ads management edit <account>")
		if err != nil {
			return err
		}
		body := reports.Body{}
		for _, each := range []struct {
			key, noun, value string
			clear            bool
			of               func(managementOptions) []option
		}{
			{"pageId", "Page", *page, *clearPage, pagesOf},
			{"instagramAccountId", "Instagram account", strings.TrimPrefix(*instagram, "@"), *clearInstagram, instagramOf},
			{"datasetId", "dataset", *dataset, *clearDataset, datasetsOf},
		} {
			switch {
			case each.value != "":
				if body[each.key], err = m.named(ctx, each.noun, each.value, each.of); err != nil {
					return err
				}
			case each.clear:
				body[each.key] = nil
			}
		}
		body.Text("urlParameters", *urlParameters).Text("dsaBeneficiary", *beneficiary).Text("dsaPayor", *payor)
		if *clearURLParameters {
			body["urlParameters"] = nil
		}
		if *clearDsa {
			body["dsaBeneficiary"], body["dsaPayor"] = nil, nil
		}
		if *limitText != "" {
			limit, err := parseAmount("--daily-budget-limit", *limitText, m.account.Currency)
			if err != nil {
				return err
			}
			settings, err := m.settings(ctx)
			if err != nil {
				return err
			}
			if settings.DailyBudgetLimit == nil {
				return cli.Failf("%s has no daily budget limit to lower.", accountKind.Label(m.account)).WithHint("A person sets one " + m.studio())
			}
			if limit > *settings.DailyBudgetLimit {
				return cli.Failf("%s is above the daily budget limit of %s, %s, which can only be lowered here.", cli.FormatMoney(limit, m.account.Currency),
					accountKind.Label(m.account), cli.FormatMoney(*settings.DailyBudgetLimit, m.account.Currency)).WithHint("A person raises it " + m.studio())
			}
			body["dailyBudgetLimit"] = limit
		}
		if len(body) == 0 {
			if !app.IsInteractive() {
				return cli.Usagef("Nothing to change.").WithHint("See 'voidhash ads management edit --help' for what it can set.")
			}
			if err := m.askDefaults(ctx, body); err != nil {
				return err
			}
		}
		changed, err := cli.Fetch[managementSettings](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.AdAccountsUpdateManagementSettingsWithBody(ctx, m.projectID, m.account.ID, reports.ContentType, body.Reader())
		})
		if err != nil {
			if _, limited := body["dailyBudgetLimit"]; limited && cli.APIErrorType(err) == "permission_denied" {
				return cli.APIError(err, map[string]string{cli.APIErrorCode(err): "A person raises the limit " + m.studio()})
			}
			return m.refused(err, "voidhash ads campaigns")
		}
		if *asJSON {
			return app.PrintJSON(changed)
		}
		var options *managementOptions
		if m.optionsRead != nil {
			options = &m.optionsRead.Value
		}
		app.Println(cli.Printable(accountKind.Label(m.account)) + "\n" + cli.FormatFields(m.fields(changed.Value, options)))
		return nil
	}
	return cmd
}

// askDefaults asks which Page, Instagram account and dataset new ads use.
func (m *managed) askDefaults(ctx context.Context, body reports.Body) error {
	options, err := m.options(ctx)
	if err != nil {
		return err
	}
	settings, err := m.settings(ctx)
	if err != nil {
		return err
	}
	for _, each := range []struct {
		key, question string
		items         []option
		current       *string
	}{
		{"pageId", "Which Facebook Page do ads run as?", options.Pages, settings.PageID},
		{"instagramAccountId", "Which Instagram account do ads run as?", options.InstagramAccounts, settings.InstagramAccountID},
		{"datasetId", "Which dataset (Meta pixel) counts conversions?", options.Datasets, settings.DatasetID},
	} {
		choices := make([]cli.Choice[any], 0, len(each.items)+1)
		for _, item := range each.items {
			title := optionKind("").Label(item)
			if each.current != nil && *each.current == item.ID {
				title += ", used now"
			}
			choices = append(choices, cli.Choice[any]{Title: title, Value: item.ID})
		}
		choices = append(choices, cli.Choice[any]{Title: "None by default", Value: nil})
		picked, err := cli.RequireChoice(ctx, m.app, nil, cli.ChoicePrompt[any]{Message: each.question, Choices: choices})
		if err != nil {
			return err
		}
		body[each.key] = picked
	}
	return nil
}
