package ads

import (
	"context"
	"fmt"
	"math"
	"strings"
	"time"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
)

// freshFor is how long what Voidhash last read from Meta counts as what is
// set there now. Someone may have changed it in Ads Manager since.
const freshFor = 5 * time.Minute

// asOf says when the object was last read from Meta, unless it was just now.
func (t *target) asOf() string {
	if t.Value.SyncedAt != nil {
		if at, err := time.Parse(time.RFC3339, *t.Value.SyncedAt); err == nil && t.app.Now().Sub(at) <= freshFor {
			return ""
		}
		return " as of " + t.app.FormatDate(*t.Value.SyncedAt)
	}
	return " when last read"
}

// spendingEdit collects why a change of an object may spend more, so one
// question covers it all.
type spendingEdit struct {
	t *target
	l level
	// after is the object as the change leaves it, for what it then spends.
	after object
	why   []string
}

// set notes a new value where more spends more. One that is not more than
// the value known is noted too when that may be out of date.
func (e *spendingEdit) set(what, from, to string, raises bool) {
	asOf := e.t.asOf()
	if !raises && asOf == "" {
		return
	}
	verb := "changes"
	if raises {
		verb = "goes"
	}
	e.why = append(e.why, fmt.Sprintf("%s %s from %s%s to %s.", what, verb, from, asOf, to))
}

// confirm asks before a change that may spend more, saying the most it can
// then spend.
func (e *spendingEdit) confirm(ctx context.Context, yes bool) error {
	if len(e.why) == 0 {
		return nil
	}
	after := *e.t
	after.Value = e.after
	spending, err := e.l.spending(ctx, &after)
	if err != nil {
		return err
	}
	return confirmSpending(ctx, e.t.app, yes, fmt.Sprintf("Change %s? %s", e.l.the(e.t.Value), strings.Join(e.why, " ")), spending)
}

// budget adds a new budget to a change of the object.
func (e *spendingEdit) budget(text string, body reports.Body) error {
	item := e.t.Value
	own := item.own(e.l)
	if own == nil {
		if item.Budget != nil {
			return cli.Failf("The %s %s spends from its campaign's budget, which its ad groups share.", e.l.noun, e.l.label(item)).
				WithHint(fmt.Sprintf("Change it with 'voidhash ads campaign edit %s --budget <amount>'.", item.CampaignID))
		}
		hint := fmt.Sprintf("'voidhash ads campaigns %s' shows it.", item.ID)
		if e.l.code == "campaign" {
			hint = fmt.Sprintf("Change the budget of each ad group with 'voidhash ads ad-group edit <ad-group> --budget <amount>'; 'voidhash ads campaigns %s' lists them.", item.ID)
		}
		return cli.Failf("The %s %s has no budget of its own.", e.l.noun, e.l.label(item)).WithHint(hint)
	}
	amount, err := parseAmount("--budget", text, own.Currency)
	if err != nil {
		return err
	}
	changed := *own
	changed.Amount = float64(amount)
	e.after.Budget = &changed
	now := e.t.app.Now().UTC().Format(time.RFC3339)
	e.after.SyncedAt = &now
	body["budgetAmount"] = amount
	e.set("Its budget", perPeriod(*own), perPeriod(changed), amount > int64(math.Round(own.Amount)))
	return nil
}

// bid adds a new bid cap or target cost: a higher one wins more auctions.
func (e *spendingEdit) bid(text string, body reports.Body) error {
	amount, err := parseAmount("--bid", text, e.t.account.Currency)
	if err != nil {
		return err
	}
	body["bidAmount"] = amount
	from, raises := "none", true
	if current := e.t.Value.BidAmount; current != nil {
		from, raises = reports.FormatMoney(current.Amount, current.Currency), float64(amount) > current.Amount
	}
	e.set("Its bid", from, cli.FormatMoney(amount, e.t.account.Currency), raises)
	return nil
}

// minRoas adds a new return to aim for: a lower one spends on more.
func (e *spendingEdit) minRoas(value float64, body reports.Body) {
	body["minRoas"] = value
	from, raises := "none", true
	if current := e.t.Value.MinRoas; current != nil {
		from, raises = reports.FormatNumber(*current, 4), value < *current
	}
	e.set("The return on ad spend it aims for", from, reports.FormatNumber(value, 4), raises)
}

// schedule adds when the ad group starts and ends. It spends more when it
// spends sooner, longer, or a lifetime budget in fewer days.
func (e *spendingEdit) schedule(starts, ends string, body reports.Body) error {
	zone := e.t.account.Timezone
	if err := addSchedule(body, starts, ends, zone); err != nil {
		return err
	}
	item := e.t.Value
	own := item.own(e.l)
	lifetime := own != nil && own.Period == "lifetime"
	show := func(at *string, none string) string {
		if at == nil {
			return none
		}
		return showWhen(*at, zone)
	}
	if at, ok := body["startsAt"].(string); ok {
		e.after.StartsAt = &at
		sooner := item.StartsAt != nil && before(at, *item.StartsAt)
		later := item.StartsAt == nil || before(*item.StartsAt, at)
		e.set("Its start", show(item.StartsAt, "right away"), showWhen(at, zone), sooner || lifetime && later)
	}
	if at, ok := body["endsAt"].(string); ok {
		e.after.EndsAt = &at
		longer := item.EndsAt != nil && before(*item.EndsAt, at)
		// Over, a lifetime budget starts again with a later end; running, it
		// is spent over more days then, and over fewer with a sooner one.
		over := item.EndsAt != nil && !e.t.app.Now().Before(moment(*item.EndsAt))
		raises := longer
		if lifetime {
			raises = longer && over || item.EndsAt == nil || before(at, *item.EndsAt)
		}
		e.set("Its end", show(item.EndsAt, "none"), showWhen(at, zone), raises)
	}
	return nil
}

func moment(iso string) time.Time {
	at, _ := time.Parse(time.RFC3339, iso)
	return at
}

func before(first, second string) bool { return moment(first).Before(moment(second)) }
