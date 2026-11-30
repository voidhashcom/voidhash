package ads

import (
	"context"
	"fmt"
	"math"
	"regexp"
	"strconv"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/prompt"
)

// An amount as people write it, optionally with its currency. A comma is
// refused: it separates thousands for some people and decimals for others,
// and guessing wrong spends a hundred or a thousand times too much.
var amountPattern = regexp.MustCompile(`^(\d{1,12})(?:\.(\d+))?(?:\s*([A-Za-z]{3}))?$`)

// parseAmount is an amount typed in major units of currency (`1000`,
// `1000.50`, `1000 CZK`) in the minor units the API takes.
func parseAmount(what, text, currency string) (int64, error) {
	decimals := cli.CurrencyDecimals(currency)
	example := "1000"
	if decimals > 0 {
		example = "1000.5" + strings.Repeat("0", decimals-1)
	}
	refuse := func(problem string) error {
		return cli.Usagef("%s", strings.TrimSpace(what+" "+problem)).
			WithHint(fmt.Sprintf("Write it in %s, without thousands separators and with a point before decimals, such as %s.", currency, example))
	}
	match := amountPattern.FindStringSubmatch(strings.TrimSpace(text))
	if match == nil {
		return 0, refuse(fmt.Sprintf("%q is not an amount.", text))
	}
	whole, fraction, code := match[1], match[2], strings.ToUpper(match[3])
	if code != "" && code != strings.ToUpper(currency) {
		return 0, refuse(fmt.Sprintf("%q is in %s, but this ad account spends in %s.", text, code, currency))
	}
	if len(fraction) > decimals {
		// `1.000` is a thousand where a point separates thousands, and one
		// where it starts the decimals, so neither is guessed.
		kept := whole
		if decimals > 0 {
			kept += "." + fraction[:decimals]
		}
		joined := strings.TrimLeft(whole+fraction, "0")
		return 0, refuse(fmt.Sprintf("%q has more decimals than %s takes (%d). For %s %s, type %s; for %s %s, type %s.",
			text, currency, decimals, currency, kept, kept, currency, joined, joined))
	}
	minor, err := strconv.ParseInt(whole+fraction+strings.Repeat("0", decimals-len(fraction)), 10, 64)
	// The API takes amounts as JSON numbers, exact up to 2^53.
	if err != nil || minor > 1<<53-1 {
		return 0, refuse(fmt.Sprintf("%q is too large.", text))
	}
	if minor == 0 {
		return 0, refuse(fmt.Sprintf("%q is nothing.", text))
	}
	return minor, nil
}

// askAmount is an amount a command needs: text when it was passed, else what
// the person types on a terminal, else a usage failure.
func askAmount(ctx context.Context, app *cli.App, text, currency string, ask cli.TextPrompt) (int64, error) {
	ask.Message += " in " + currency + ", such as 1000"
	ask.Validate = func(answer string) (string, error) {
		_, err := parseAmount("", answer, currency)
		return answer, problemWithHint(err)
	}
	given, err := app.RequireText(ctx, text, ask)
	if err != nil {
		return 0, err
	}
	return parseAmount(ask.What, given, currency)
}

// optionalText asks for a value that may be left out, on a terminal. Enter
// alone leaves it out.
func optionalText(ctx context.Context, app *cli.App, message string, validate func(answer string) error) (string, error) {
	return app.Prompter().Text(ctx, cli.Printable(message), prompt.TextOptions{
		Validate: func(answer string) (string, error) {
			if answer == "" || validate == nil {
				return answer, nil
			}
			return answer, problemWithHint(validate(answer))
		},
	})
}

// problemWithHint is a refused answer as a prompt shows it: the problem and
// what to type instead, on one line.
func problemWithHint(err error) error {
	if userErr, ok := err.(*cli.UserError); ok && userErr != nil {
		return fmt.Errorf("%s", cli.Printable(userErr.Line()))
	}
	return err
}

func perPeriod(b budget) string {
	amount := cli.FormatMoney(int64(math.Round(b.Amount)), b.Currency)
	if b.Period == "lifetime" {
		return amount + " over its whole schedule"
	}
	return amount + " per day"
}

// ceiling says the most a budget spends, from how Meta treats one: a daily
// budget is an average over the week, Sunday to Saturday, with up to 75% more
// on a single day and never more than seven days' worth in a week in which it
// was not changed; a lifetime
// budget is never exceeded, and spread over the days its schedule has left
// (0 when that is not known). Where a campaign shares budgets between its ad
// groups, each may spend up to 20% of the others' besides its own; shares is
// nil when Meta does not say whether it does, which only campaigns made
// outside Voidhash may.
func ceiling(b budget, days int, shares *bool) string {
	show := func(amount float64) string { return cli.FormatMoney(int64(math.Round(amount)), b.Currency) }
	if b.Period == "lifetime" {
		average := ""
		switch {
		case days == 1:
			average = ", within a day"
		case days > 1:
			average = fmt.Sprintf(", on average %s per day over the %d days it has left", show(b.Amount/float64(days)), days)
		}
		return fmt.Sprintf("Meta spends at most %s in all%s.", show(b.Amount), average)
	}
	daily := b.Amount
	shared := b.Amount * 1.2
	if shares != nil && *shares && b.Level == "ad_group" {
		daily = shared
	}
	text := fmt.Sprintf("While the budget stays the same, Meta spends at most %s in a week (Sunday to Saturday), and up to %s on a single day.", show(daily*7), show(daily*1.75))
	if shares == nil && b.Level == "ad_group" {
		text += fmt.Sprintf(" If its campaign shares budgets between ad sets, which is set in Ads Manager, up to %s in a week and %s on a day.", show(shared*7), show(shared*1.75))
	}
	return text
}

// daysLeft is how many days a schedule has left, counting a started day as a
// whole one: from its start, or from now once it has started, to its end.
func daysLeft(now time.Time, starts, ends *string) int {
	if ends == nil {
		return 0
	}
	end, err := time.Parse(time.RFC3339, *ends)
	if err != nil {
		return 0
	}
	from := now
	if starts != nil {
		if start, err := time.Parse(time.RFC3339, *starts); err == nil && start.After(now) {
			from = start
		}
	}
	return max(1, int(math.Ceil(end.Sub(from).Hours()/24)))
}

// confirmSpending asks before a change that starts or raises spending:
// question names the change, and spending the most it can spend. With --yes
// both are still printed, so a script's log says what was agreed to.
func confirmSpending(ctx context.Context, app *cli.App, yes bool, question, spending string) error {
	text := question + " " + spending
	if yes {
		app.Notef("%s", cli.Printable(text))
		return nil
	}
	return app.ConfirmChange(ctx, false, text)
}

// parseWhen is a moment as people write it, as the API takes it. Without an
// offset it is in the ad account's time zone; a day alone is its start, or
// with endOfDay its end.
func parseWhen(flag, text, zone string, endOfDay bool) (string, error) {
	text = strings.TrimSpace(text)
	if parsed, err := time.Parse(time.RFC3339Nano, text); err == nil {
		return parsed.UTC().Format(time.RFC3339), nil
	}
	location, zoneErr := time.LoadLocation(zone)
	if zoneErr != nil || zone == "" {
		location = time.UTC
	}
	for _, layout := range []string{"2006-01-02", "2006-01-02T15:04:05", "2006-01-02T15:04", "2006-01-02 15:04"} {
		parsed, err := time.ParseInLocation(layout, text, location)
		if err != nil {
			continue
		}
		if zoneErr != nil {
			return "", cli.Usagef("The ad account's time zone, %s, is not known on this computer.", zone).
				WithHint(fmt.Sprintf("Pass %s with its offset, such as 2026-12-24T23:59:59+01:00.", flag))
		}
		if layout == "2006-01-02" && endOfDay {
			parsed = parsed.AddDate(0, 0, 1).Add(-time.Second)
		}
		return parsed.UTC().Format(time.RFC3339), nil
	}
	return "", cli.Usagef("%s %q is not a time.", flag, text).
		WithHint("Write a day, such as 2026-12-24, or a time, such as 2026-12-24T18:00, in the ad account's time zone.")
}

// showWhen is a moment of the API in the ad account's time zone.
func showWhen(iso, zone string) string {
	location, err := time.LoadLocation(zone)
	if err != nil {
		location = time.UTC
	}
	return cli.FormatDate(iso, location) + " (" + location.String() + ")"
}

// dashed are the API's values as flags spell them.
func dashed(values ...string) []string {
	spelled := make([]string, len(values))
	for index, value := range values {
		spelled[index] = strings.ReplaceAll(value, "_", "-")
	}
	return spelled
}

var bidStrategies = dashed("lowest_cost", "cost_cap", "bid_cap", "min_roas")

func addStatusFlag(cmd *cobra.Command) *string {
	return cli.AddChoiceFlag(cmd, "status", "", []string{"on", "paused"}, "paused",
		"Create it paused, or on: it then spends as soon as what it is in is on, and you are asked first (default: paused)")
}

func addSpendingYesFlag(cmd *cobra.Command) *bool {
	return cmd.Flags().BoolP("yes", "y", false, "Start or raise spending without asking for confirmation")
}
