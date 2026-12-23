package referral

import (
	"context"
	"fmt"
	"slices"
	"strconv"
	"strings"

	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

const rewardSyntax = "a perk for some days as pro=30d, credits as gems=100 or gems=100,coins=5, or none"

// parseReward reads what `--inviter-reward` and `--friend-reward` take, as
// the API's body has it; nil is no reward.
func parseReward(ctx context.Context, app *cli.App, projectID, flag, input string) (any, error) {
	if input == "none" {
		return nil, nil
	}
	invalid := cli.Usagef("%s takes %s, not %q.", flag, rewardSyntax, input)
	if name, amount, ok := cutLast(input); ok && strings.HasSuffix(amount, "d") {
		days, err := strconv.Atoi(strings.TrimSuffix(amount, "d"))
		if err != nil || days < 1 || name == "" {
			return nil, invalid
		}
		perks, err := catalog.ListPerks(ctx, app, projectID)
		if err != nil {
			return nil, err
		}
		perk, err := cli.FindItem(catalog.PerkKind, perks.Items, name)
		if err != nil {
			return nil, err
		}
		return map[string]any{"perkId": perk.Id, "days": days}, nil
	}
	credits := map[string]int{}
	for _, part := range strings.Split(input, ",") {
		code, amount, ok := cutLast(part)
		count, err := strconv.Atoi(amount)
		if !ok || err != nil || count < 1 || code == "" || credits[code] != 0 {
			return nil, invalid
		}
		credits[code] = count
	}
	return map[string]any{"credits": credits}, nil
}

// cutLast splits "name=value" at its last equals sign.
func cutLast(input string) (name, value string, ok bool) {
	at := strings.LastIndex(input, "=")
	if at < 0 {
		return "", "", false
	}
	return strings.TrimSpace(input[:at]), strings.TrimSpace(input[at+1:]), true
}

// perkNames are the project's perks by id, as rewards name them.
type perkNames map[string]string

func readPerkNames(ctx context.Context, app *cli.App, projectID string) (perkNames, error) {
	perks, err := catalog.ListPerks(ctx, app, projectID)
	if err != nil {
		return nil, err
	}
	names := perkNames{}
	for _, perk := range perks.Items {
		names[perk.Id] = perk.Name
	}
	return names, nil
}

// terms is a reward as people read it: "30 days of Pro", "100 gems" or
// "nothing".
func (names perkNames) terms(terms api.ReferralRewardTermsJsonEncoding) string {
	if terms.PerkId != nil && terms.Days != nil {
		name, ok := names[*terms.PerkId]
		if !ok {
			name = "a deleted perk"
		}
		if *terms.Days == 1 {
			return "1 day of " + name
		}
		return fmt.Sprintf("%d days of %s", *terms.Days, name)
	}
	if terms.Credits == nil || len(*terms.Credits) == 0 {
		return "nothing"
	}
	credits := *terms.Credits
	codes := make([]string, 0, len(credits))
	for code := range credits {
		codes = append(codes, code)
	}
	slices.Sort(codes)
	for index, code := range codes {
		codes[index] = fmt.Sprintf("%d %s", credits[code], code)
	}
	return strings.Join(codes, " and ")
}

var cancelReasons = map[api.ReferralRewardJsonEncodingCancelReason]string{
	"monthly_limit":      "monthly limit reached",
	"not_paid":           "purchase not paid",
	"person_erased":      "person erased",
	"program_disabled":   "program was off",
	"referral_voided":    "friend doesn't count",
	"refunded":           "purchase refunded",
	"reward_unavailable": "perk or currency is gone",
	"team":               "cancelled by your team",
}

// rewardStatus says where the reward of one side stands: "-" before the
// friend earned it and for a side that gets nothing.
func rewardStatus(app *cli.App, item friend, side api.ReferralRewardJsonEncodingSide) string {
	for _, reward := range item.Rewards {
		if reward.Side != side {
			continue
		}
		switch reward.Status {
		case "waiting":
			return "waits until " + app.FormatDate(reward.AvailableAt)
		case "granted":
			return "given"
		}
		if reward.CancelReason != nil {
			if reason, ok := cancelReasons[*reward.CancelReason]; ok {
				return "cancelled: " + reason
			}
		}
		return string(reward.Status)
	}
	return "-"
}
