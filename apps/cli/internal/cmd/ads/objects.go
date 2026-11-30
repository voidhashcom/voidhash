package ads

import (
	"context"
	"crypto/sha256"
	"encoding/hex"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"net"
	"net/http"
	"slices"
	"strings"
	"time"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// object is a campaign, ad group or ad, with the fields changing it needs.
type object struct {
	delivery
	ID          string  `json:"id"`
	Name        string  `json:"name"`
	Status      string  `json:"status"`
	AdAccountID string  `json:"adAccountId"`
	CampaignID  string  `json:"campaignId"`
	AdGroupID   *string `json:"adGroupId"`
	// Budget is the one that funds it, its own or a parent's.
	Budget    *budget `json:"budget"`
	StartsAt  *string `json:"startsAt"`
	EndsAt    *string `json:"endsAt"`
	CreatedAt *string `json:"createdAt"`
	// SpendCap is the most a campaign may ever spend.
	SpendCap *amountOf `json:"spendCap"`
	// BidAmount is an ad group's bid cap or target cost, MinRoas the return
	// on ad spend it aims for, and BidStrategy a campaign's or ad group's.
	BidAmount   *amountOf `json:"bidAmount"`
	MinRoas     *float64  `json:"minRoas"`
	BidStrategy *string   `json:"bidStrategy"`
	// SyncedAt is when Voidhash last read it from Meta.
	SyncedAt *string `json:"syncedAt"`
}

type amountOf struct {
	Amount   float64 `json:"amount"`
	Currency string  `json:"currency"`
}

// own is the budget set on the object itself, as opposed to one it shares.
func (o object) own(l level) *budget {
	if o.Budget != nil && o.Budget.Level == l.code {
		return o.Budget
	}
	return nil
}

// ceiling says the most the object spends once it is on.
func (o object) ceiling(now time.Time, shares *bool) string {
	return ceiling(*o.Budget, daysLeft(now, o.StartsAt, o.EndsAt), shares)
}

func (o object) isLive() bool { return o.Status != "removed" }

// state is an object's status and budget: "paused, CZK 1,000.00 per day".
func (o object) state(l level) string {
	state := o.Status
	if o.Budget != nil {
		state += ", " + perPeriod(*o.Budget)
		if o.own(l) == nil {
			state += ", its " + strings.ReplaceAll(o.Budget.Level, "_", " ") + "'s budget"
		}
	}
	return state
}

// level is one of the three kinds of things ads are made of, with the API's
// operations on it. They take the same changes, so their commands share one
// implementation.
type level struct {
	// code is how the API spells it, command how the CLI does, and noun how
	// people read it.
	code, command, noun string
	// within is what goes with it when it is archived or deleted.
	within string

	list func(ctx context.Context, c *api.Client, projectID string, page cli.Page, filter objectFilter) (*http.Response, error)
	// get reads an ad group or an ad; a campaign is read by readNow itself.
	get       func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error)
	create    func(ctx context.Context, c *api.Client, projectID, key string, body io.Reader) (*http.Response, error)
	update    func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error)
	duplicate func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error)
	archive   func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error)
	remove    func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error)
}

// sentOnce keeps the HTTP transport from sending a request again by itself,
// which it does for one that names an idempotency key when the connection
// breaks. Something whose answer was lost may exist, so a person looks first.
func sentOnce(_ context.Context, req *http.Request) error {
	req.GetBody = nil
	return nil
}

var campaignLevel = level{
	code: "campaign", command: "campaign", noun: "campaign", within: " with its ad groups and ads",
	list: func(ctx context.Context, c *api.Client, projectID string, page cli.Page, filter objectFilter) (*http.Response, error) {
		return c.AdsListCampaigns(ctx, projectID, &api.AdsListCampaignsParams{Cursor: page.Cursor, Limit: page.Limit, Search: optional[string](filter.search)})
	},
	create: func(ctx context.Context, c *api.Client, projectID, key string, body io.Reader) (*http.Response, error) {
		return c.AdsCreateCampaignWithBody(ctx, projectID, &api.AdsCreateCampaignParams{IdempotencyKey: &key}, reports.ContentType, body, sentOnce)
	},
	update: func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error) {
		return c.AdsUpdateCampaignWithBody(ctx, projectID, id, reports.ContentType, body)
	},
	duplicate: func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error) {
		return c.AdsDuplicateCampaignWithBody(ctx, projectID, id, reports.ContentType, body, sentOnce)
	},
	archive: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsArchiveCampaign(ctx, projectID, id)
	},
	remove: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsDeleteCampaign(ctx, projectID, id)
	},
}

var adGroupLevel = level{
	code: "ad_group", command: "ad-group", noun: "ad group", within: " with its ads",
	list: func(ctx context.Context, c *api.Client, projectID string, page cli.Page, filter objectFilter) (*http.Response, error) {
		return c.AdsListAdGroups(ctx, projectID, &api.AdsListAdGroupsParams{Cursor: page.Cursor, Limit: page.Limit,
			Search: optional[string](filter.search), CampaignId: optional[string](filter.campaignID)})
	},
	get: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsGetAdGroup(ctx, projectID, id)
	},
	create: func(ctx context.Context, c *api.Client, projectID, key string, body io.Reader) (*http.Response, error) {
		return c.AdsCreateAdGroupWithBody(ctx, projectID, &api.AdsCreateAdGroupParams{IdempotencyKey: &key}, reports.ContentType, body, sentOnce)
	},
	update: func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error) {
		return c.AdsUpdateAdGroupWithBody(ctx, projectID, id, reports.ContentType, body)
	},
	duplicate: func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error) {
		return c.AdsDuplicateAdGroupWithBody(ctx, projectID, id, reports.ContentType, body, sentOnce)
	},
	archive: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsArchiveAdGroup(ctx, projectID, id)
	},
	remove: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsDeleteAdGroup(ctx, projectID, id)
	},
}

var adLevel = level{
	code: "ad", command: "ad", noun: "ad",
	list: func(ctx context.Context, c *api.Client, projectID string, page cli.Page, filter objectFilter) (*http.Response, error) {
		return c.AdsListAds(ctx, projectID, &api.AdsListAdsParams{Cursor: page.Cursor, Limit: page.Limit,
			Search: optional[string](filter.search), CampaignId: optional[string](filter.campaignID), AdGroupId: optional[string](filter.adGroupID)})
	},
	get: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsGetAd(ctx, projectID, id)
	},
	create: func(ctx context.Context, c *api.Client, projectID, key string, body io.Reader) (*http.Response, error) {
		return c.AdsCreateAdWithBody(ctx, projectID, &api.AdsCreateAdParams{IdempotencyKey: &key}, reports.ContentType, body, sentOnce)
	},
	update: func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error) {
		return c.AdsUpdateAdWithBody(ctx, projectID, id, reports.ContentType, body)
	},
	duplicate: func(ctx context.Context, c *api.Client, projectID, id string, body io.Reader) (*http.Response, error) {
		return c.AdsDuplicateAdWithBody(ctx, projectID, id, reports.ContentType, body, sentOnce)
	},
	archive: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsArchiveAd(ctx, projectID, id)
	},
	remove: func(ctx context.Context, c *api.Client, projectID, id string) (*http.Response, error) {
		return c.AdsDeleteAd(ctx, projectID, id)
	},
}

func (l level) label(item object) string { return item.Name + " (" + item.ID + ")" }

// the names one object in a sentence: "the ad group Czechia (120210…)".
func (l level) the(item object) string { return "the " + l.noun + " " + l.label(item) }

func (l level) kind() cli.ItemKind[object] {
	return cli.ItemKind[object]{
		Noun:          l.noun,
		ID:            func(item object) string { return item.ID },
		Label:         l.label,
		ListCommand:   "voidhash ads campaigns",
		CreateCommand: "voidhash ads " + l.command + " create",
		Names:         func(item object) []string { return []string{item.Name} },
	}
}

func (l level) all(ctx context.Context, app *cli.App, projectID string, filter objectFilter) (cli.List[object], error) {
	return cli.ListAll[object](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return l.list(ctx, c, projectID, page, filter)
	})
}

// find returns the object input names, or, on a terminal without one, the
// object the person chooses, from its campaign down. Archived and deleted
// objects keep their names, so a live one is meant when there is one.
func (l level) find(ctx context.Context, app *cli.App, projectID, input, usage string) (cli.Object[object], error) {
	none := cli.Object[object]{}
	kind := l.kind()
	if input == "" {
		if !app.IsInteractive() {
			return none, cli.MissingInput("the "+l.noun, usage)
		}
		filter := objectFilter{}
		if l.code != "campaign" {
			campaign, err := campaignLevel.find(ctx, app, projectID, "", usage)
			if err != nil {
				return none, err
			}
			filter.campaignID = campaign.Value.ID
		}
		if l.code == "ad" {
			groups, err := adGroupLevel.all(ctx, app, projectID, filter)
			if err != nil {
				return none, err
			}
			group, err := cli.ChooseItem(ctx, app, adGroupLevel.kind(), groups.Filter(object.isLive).Items, "")
			if err != nil {
				return none, err
			}
			filter.adGroupID = group.ID
		}
		items, err := l.all(ctx, app, projectID, filter)
		if err != nil {
			return none, err
		}
		live := items.Filter(object.isLive)
		picked, err := cli.ChooseItem(ctx, app, kind, live.Items, "")
		if err != nil {
			return none, err
		}
		return l.object(live, picked.ID), nil
	}

	// Usually a name: the API narrows the listing to it. All are listed when
	// none has it, so the closest names can be suggested.
	items, err := l.all(ctx, app, projectID, objectFilter{search: input})
	if err != nil {
		return none, err
	}
	if len(cli.ItemsNamedBy(kind, items.Items, input)) == 0 {
		if items, err = l.all(ctx, app, projectID, objectFilter{}); err != nil {
			return none, err
		}
	}
	named := cli.ItemsNamedBy(kind, items.Items, input)
	if live := slices.DeleteFunc(slices.Clone(named), func(item object) bool { return !item.isLive() }); len(live) > 0 {
		named = live
	}
	if len(named) > 1 {
		// They share a name, so what they are in tells them apart.
		parents, err := l.parents(ctx, app, projectID)
		if err != nil {
			return none, err
		}
		kind.Label = func(item object) string { return l.label(item) + parents(item) }
		if app.IsInteractive() {
			picked, err := cli.ChooseItem(ctx, app, kind, named, fmt.Sprintf("Which %s named %q?", l.noun, input))
			if err != nil {
				return none, err
			}
			return l.object(items, picked.ID), nil
		}
		lines := []string{fmt.Sprintf("%q names %d %ss:", input, len(named), l.noun)}
		for _, item := range named {
			lines = append(lines, "  "+kind.Label(item))
		}
		return none, cli.Usagef("%s", strings.Join(lines, "\n")).WithHint("Name it by its id.")
	}
	if len(named) == 1 {
		return l.object(items, named[0].ID), nil
	}
	_, err = cli.FindItem(kind, items.Items, input)
	return none, err
}

func (l level) object(items cli.List[object], id string) cli.Object[object] {
	return items.Object(slices.IndexFunc(items.Items, func(item object) bool { return item.ID == id }))
}

// parents says what objects of the level are in: " in Czechia, Spring sale".
func (l level) parents(ctx context.Context, app *cli.App, projectID string) (func(item object) string, error) {
	names := map[string]string{}
	for _, parent := range []level{campaignLevel, adGroupLevel} {
		if parent.code == l.code || l.code == "campaign" {
			break
		}
		items, err := parent.all(ctx, app, projectID, objectFilter{})
		if err != nil {
			return nil, err
		}
		for _, item := range items.Items {
			names[item.ID] = item.Name
		}
	}
	return func(item object) string {
		var in []string
		if item.AdGroupID != nil && names[*item.AdGroupID] != "" {
			in = append(in, names[*item.AdGroupID])
		}
		if names[item.CampaignID] != "" {
			in = append(in, names[item.CampaignID])
		}
		if len(in) == 0 {
			return ""
		}
		return " in " + strings.Join(in, ", ")
	}, nil
}

// requireAccount returns the ad account input names; without one, the only
// account, or the one the person chooses.
func requireAccount(ctx context.Context, app *cli.App, projectID, input, usage string) (cli.Object[account], error) {
	accounts, err := listAccounts(ctx, app, projectID)
	if err != nil {
		return cli.Object[account]{}, err
	}
	if input == "" && len(accounts.Items) == 1 {
		return accounts.Object(0), nil
	}
	found, err := cli.RequireItem(ctx, app, accountKind, accounts.Items, input, usage)
	if err != nil {
		return cli.Object[account]{}, err
	}
	return accounts.Object(slices.IndexFunc(accounts.Items, func(item account) bool { return item.ID == found.ID })), nil
}

// requireOn fails when managing ads is known to be off for the account,
// before a person answers questions the API would then refuse.
func (m *managed) requireOn() error {
	if m.account.IsManagementEnabled != nil && !*m.account.IsManagementEnabled {
		return cli.Failf("Managing ads through Voidhash is off for %s.", accountKind.Label(m.account)).WithHint(m.turnOnHint())
	}
	return nil
}

// refused turns a failed change into what the person reads, with the next
// step for each way changing ads fails. look is the command that shows what
// exists.
func (m *managed) refused(err error, look string) error {
	of := m.account
	return cli.APIError(err, map[string]string{
		"ad_management_disabled":        m.turnOnHint(),
		"ad_account_reconnect_required": fmt.Sprintf("Connect it again with a system user token that grants %s: 'voidhash ads connect act_%s'.", managementPermissions, of.ExternalID),
		"ad_write_outcome_unknown":      fmt.Sprintf("Look at what exists with '%s' before running this again.", look),
		"ad_platform_rejected":          "Change what Meta names, then run it again.",
		"ad_platform_unavailable":       "Nothing was changed. Wait a little, then run it again.",
		"invalid_ad_request":            fmt.Sprintf("'voidhash ads management view act_%s' shows the account's daily budget limit, minimum budget and defaults.", of.ExternalID),
		"creative_not_found":            "Pass a creative id of the same ad account that Voidhash has synced; 'voidhash ads report creatives --json' lists them.",
	})
}

// mayExist reports whether err leaves it open whether a create was made: no
// answer came, or one that says nothing about it.
func mayExist(err error) bool {
	var dialing *net.OpError
	if errors.As(err, &dialing) && dialing.Op == "dial" {
		// The server was never reached.
		return false
	}
	if cli.IsAPIError(err) {
		status := cli.APIErrorStatus(err)
		return cli.APIErrorCode(err) == "ad_write_outcome_unknown" || status == 0 ||
			(status >= 500 && cli.APIErrorType(err) != "unavailable")
	}
	// An answer that could not be read.
	return true
}

// createKey names a create by everything it asks for, so running the same
// command again, also in another process, is answered with what the first
// run made. Any difference, a name or an amount, names another create.
func createKey(projectID string, l level, body reports.Body) string {
	// The keys of an encoded map are sorted, so the same request always
	// encodes the same way. The body names what it is created in.
	encoded, _ := json.Marshal([]any{projectID, l.code, body})
	digest := sha256.Sum256(encoded)
	return "cli_" + hex.EncodeToString(digest[:20])
}

// sameCommand is what a person may do after a create whose answer was lost.
const sameCommand = "Running the same command again, with the same arguments, is safe: what was made already is answered instead of made again. Changed arguments create another."

// newObject creates an object, sent once. what names it in messages, and look
// is the command that shows what exists.
func (l level) newObject(ctx context.Context, m *managed, what, look string, body reports.Body) (cli.Object[object], error) {
	started := m.app.Now()
	key := createKey(m.projectID, l, body)
	made, err := l.make(ctx, m, what, look, sameCommand, func(c *api.Client) (*http.Response, error) {
		return l.create(ctx, c, m.projectID, key, body.Reader())
	})
	if err != nil || made.Value.CreatedAt == nil {
		return made, err
	}
	// The platform's clock and this computer's may differ a little.
	if at, err := time.Parse(time.RFC3339, *made.Value.CreatedAt); err == nil && started.Sub(at) > 5*time.Minute {
		gone := ""
		if !made.Value.isLive() {
			gone = " It was archived or deleted since."
		}
		m.app.Warnf("%s", cli.Printable(fmt.Sprintf("The same command made %s on %s, so nothing new was created.%s Change an argument, such as the name, to create another.",
			l.the(made.Value), m.app.FormatDate(*made.Value.CreatedAt), gone)))
	}
	return made, nil
}

// make sends one request that creates something, once: a create whose answer
// is lost may have been made, and the HTTP transport repeating it unseen
// could make it, and spend for it, twice. again says whether a person may.
func (l level) make(ctx context.Context, m *managed, what, look, again string, send cli.Send) (cli.Object[object], error) {
	made, err := cli.Fetch[object](ctx, m.app, send)
	hint := fmt.Sprintf("Look at what exists with '%s' before running this again.", look)
	if again != "" {
		hint = fmt.Sprintf("%s '%s' shows what exists.", again, look)
	}
	switch {
	case err == nil:
		noteReadBack(m.app, made.Value)
		return made, nil
	case ctx.Err() != nil:
		m.app.Warnf("%s", cli.Printable(fmt.Sprintf("Stopped while creating %s, so it may exist. %s", what, hint)))
		return made, ctx.Err()
	case cli.APIErrorCode(err) == "ad_write_outcome_unknown":
		return made, cli.APIError(err, map[string]string{"ad_write_outcome_unknown": hint})
	case mayExist(err):
		return made, &cli.UserError{
			Message: fmt.Sprintf("The answer to creating %s was lost, so it may or may not exist.", what),
			Hint:    hint,
			Cause:   err,
		}
	}
	return made, m.refused(err, look)
}

// noteReadBack says when a change was made, but Meta could not be read for
// what it looks like now.
func noteReadBack(app *cli.App, item object) {
	for _, reason := range item.DeliveryReasons {
		if reason.Code == "not_read_back" {
			app.Warnf("%s", cli.Printable(fmt.Sprintf("%s was saved on Meta, but could not be read back, so this shows what was asked for until the next sync. Do not run the command again.", item.Name)))
		}
	}
}

// change sends a change of an object.
func (l level) change(ctx context.Context, t *target, body reports.Body) (cli.Object[object], error) {
	changed, err := cli.Fetch[object](ctx, t.app, func(c *api.Client) (*http.Response, error) {
		return l.update(ctx, c, t.projectID, t.Value.ID, body.Reader())
	})
	if err != nil {
		return changed, t.refused(err, l.look(t.Value))
	}
	noteReadBack(t.app, changed.Value)
	return changed, nil
}

// look is the command that shows the campaign an object is in.
func (l level) look(item object) string {
	if l.code == "campaign" {
		return "voidhash ads campaigns " + item.ID
	}
	return "voidhash ads campaigns " + item.CampaignID
}

// printList prints objects a command made the way mode asks; lines are what
// people read.
func printList(app *cli.App, mode cli.OutputMode, made []cli.Object[object], lines string) error {
	list := cli.List[object]{Raw: []json.RawMessage{}}
	for _, item := range made {
		list.Items, list.Raw = append(list.Items, item.Value), append(list.Raw, item.Raw)
	}
	switch mode {
	case cli.JSON:
		return app.PrintJSON(list)
	case cli.Quiet:
		app.PrintIDs(list)
	default:
		if lines != "" {
			app.Println(cli.PrintableLines(lines))
		}
	}
	return nil
}
