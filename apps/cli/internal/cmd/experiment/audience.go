package experiment

import (
	"fmt"
	"math"
	"reflect"
	"strconv"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/flags"
)

// An experiment's audience as the command line sets it: --people for which
// end users by when they were first seen, --when and --in for the conditions
// and static cohorts they must match, written as the flag rules write them,
// and --enroll for the share of them it takes.

// audience is who an experiment may enroll, as the API sends it.
type audience struct {
	People               string            `json:"people"`
	NewWithinDays        *int              `json:"newWithinDays"`
	Conditions           []flags.Condition `json:"conditions"`
	CohortIDs            []string          `json:"cohortIds"`
	EnrollmentPercentage float64           `json:"enrollmentPercentage"`
}

// everyoneAudience is what an experiment without an audience enrolls.
var everyoneAudience = audience{People: "everyone", Conditions: []flags.Condition{}, CohortIDs: []string{}, EnrollmentPercentage: 100}

// audienceOf is the audience an experiment enrolls by, everyone's when it has none.
func audienceOf(e experiment) audience {
	if e.Audience == nil {
		return everyoneAudience
	}
	return *e.Audience
}

// body is the audience as the API takes it.
func (a audience) body() map[string]any {
	conditions := make([]flags.Condition, len(a.Conditions))
	for index, condition := range a.Conditions {
		condition.Values = append([]string{}, condition.Values...)
		conditions[index] = condition
	}
	body := map[string]any{
		"people":               a.People,
		"conditions":           conditions,
		"cohortIds":            append([]string{}, a.CohortIDs...),
		"enrollmentPercentage": a.EnrollmentPercentage,
	}
	if a.NewWithinDays != nil {
		body["newWithinDays"] = *a.NewWithinDays
	}
	return body
}

// sameButShare reports whether two audiences differ in nothing but the share.
func sameButShare(a, b audience) bool {
	a.EnrollmentPercentage = b.EnrollmentPercentage
	return reflect.DeepEqual(a.body(), b.body())
}

// describeAudience is an audience in words: "End users first seen less than
// 7 days before it assigns them, whose platform is ios, in cohort
// an_cohort_beta; 50% of them".
func describeAudience(found *audience) string {
	if found == nil {
		return "Everyone"
	}
	var who string
	switch found.People {
	case "everyone":
		who = "Everyone"
	case "new_since_start":
		who = "End users first seen since it first started"
	case "new_within_days":
		days := "? days"
		if found.NewWithinDays != nil && *found.NewWithinDays == 1 {
			days = "1 day"
		} else if found.NewWithinDays != nil {
			days = strconv.Itoa(*found.NewWithinDays) + " days"
		}
		who = fmt.Sprintf("End users first seen less than %s before it assigns them", days)
	default:
		// A kind newer than this CLI: shown as the API names it.
		who = found.People
	}
	var qualifiers []string
	if len(found.Conditions) > 0 {
		conditions := make([]string, len(found.Conditions))
		for index, condition := range found.Conditions {
			conditions[index] = flags.DescribeCondition(condition)
		}
		qualifiers = append(qualifiers, "whose "+strings.Join(conditions, " and "))
	}
	if len(found.CohortIDs) > 0 {
		qualifiers = append(qualifiers, "in cohort "+strings.Join(found.CohortIDs, " or "))
	}
	if len(qualifiers) > 0 {
		if found.People == "everyone" {
			// "End users whose platform is ios", not "Everyone, whose ...".
			who = "End users " + strings.Join(qualifiers, ", ")
		} else {
			who += ", " + strings.Join(qualifiers, ", ")
		}
	}
	if found.EnrollmentPercentage < 100 {
		who += "; " + flags.Percent(found.EnrollmentPercentage) + " of them"
	}
	return who
}

// audienceFlags are the flags `create` and `edit` set the audience with.
type audienceFlags struct {
	people    *string
	newWithin *int
	when      *[]string
	in        *[]string
	enroll    *string
	// clear is only `edit`'s.
	clear *bool
	cmd   *cobra.Command
}

var peopleChoices = map[string]string{
	"everyone": "everyone", "new-since-start": "new_since_start", "new-within-days": "new_within_days",
}

func addAudienceFlags(cmd *cobra.Command, clearable bool) audienceFlags {
	given := audienceFlags{
		cmd: cmd,
		people: cli.AddChoiceFlag(cmd, "people", "", []string{"everyone", "new-since-start", "new-within-days"}, "",
			"Which end users it may enroll by when they were first seen: everyone, new-since-start (first seen since it first started) or new-within-days (with --new-within)"),
		newWithin: cmd.Flags().Int("new-within", 0, "Enroll only end users first seen fewer than this many `days` before it assigns them, 1 to 365"),
		when:      cli.AddStringsFlag(cmd, "when", "", "A `condition` the end users it enrolls must meet, as a flag rule's, such as 'country in DE,AT' or 'trait:plan in pro'; all must hold. Replaces the audience's conditions"),
		in:        cli.AddStringsFlag(cmd, "in", "", "Enroll only members of a static `cohort`, written cohort:<id>; repeat it for any of several. Replaces the audience's cohorts"),
		enroll:    cmd.Flags().String("enroll", "", "The `share` of the matching end users it enrolls, such as 50% (default: 100%); once it has started it can only be raised"),
	}
	if clearable {
		given.clear = cmd.Flags().Bool("clear-audience", false, "Take the audience away, so it enrolls everyone")
	}
	return given
}

// newWithinGiven reports whether --new-within was passed, 0 included, which
// is its default.
func (f audienceFlags) newWithinGiven() bool {
	return cli.Changed(f.cmd, "new-within")
}

// given reports whether the command line sets the audience at all.
func (f audienceFlags) given() bool {
	return *f.people != "" || f.newWithinGiven() || len(*f.when) > 0 || len(*f.in) > 0 || *f.enroll != "" ||
		(f.clear != nil && *f.clear)
}

// apply is current with what the command line changes: --people and
// --new-within replace which end users, --when the conditions, --in the
// cohorts, --enroll the share. --clear-audience is everyone's.
func (f audienceFlags) apply(current audience) (audience, error) {
	if f.clear != nil && *f.clear {
		if *f.people != "" || f.newWithinGiven() || len(*f.when) > 0 || len(*f.in) > 0 || *f.enroll != "" {
			return audience{}, cli.Usagef("--clear-audience takes the audience away, so it cannot be passed with --people, --new-within, --when, --in or --enroll.")
		}
		return everyoneAudience, nil
	}
	next := current
	if *f.people != "" {
		next.People = peopleChoices[*f.people]
		if next.People != "new_within_days" {
			next.NewWithinDays = nil
		}
	}
	if f.newWithinGiven() {
		if *f.people != "" && *f.people != "new-within-days" {
			return audience{}, cli.Usagef("--new-within goes with --people new-within-days, not --people %s.", *f.people)
		}
		if *f.newWithin < 1 || *f.newWithin > 365 {
			return audience{}, cli.Usagef("--new-within %d is not a number of days from 1 to 365.", *f.newWithin)
		}
		days := *f.newWithin
		next.People, next.NewWithinDays = "new_within_days", &days
	}
	if next.People == "new_within_days" && next.NewWithinDays == nil {
		return audience{}, cli.Usagef("--people new-within-days needs the number of days.").
			WithHint("Pass --new-within, such as --new-within 7.")
	}
	if len(*f.when) > 0 {
		next.Conditions = make([]flags.Condition, len(*f.when))
		for index, input := range *f.when {
			condition, err := flags.ParseCondition(input)
			if err != nil {
				return audience{}, err
			}
			next.Conditions[index] = condition
		}
	}
	if len(*f.in) > 0 {
		next.CohortIDs = make([]string, len(*f.in))
		for index, input := range *f.in {
			id, ok := strings.CutPrefix(strings.TrimSpace(input), "cohort:")
			if !ok || id == "" {
				return audience{}, cli.Usagef("--in %q does not name a static cohort.", input).
					WithHint("Write it as cohort:<id>, such as --in cohort:an_cohort_123.")
			}
			next.CohortIDs[index] = id
		}
	}
	if *f.enroll != "" {
		share, err := parseEnrollment(*f.enroll)
		if err != nil {
			return audience{}, err
		}
		next.EnrollmentPercentage = share
	}
	return next, nil
}

// parseEnrollment reads the share an audience enrolls: "50%", "50" or
// "12.5", from 0.01 to 100, kept to two decimals.
func parseEnrollment(input string) (float64, error) {
	text := strings.TrimSpace(strings.TrimSuffix(strings.TrimSpace(input), "%"))
	value, err := strconv.ParseFloat(text, 64)
	value = math.Round(value*100) / 100
	// The comparison also refuses NaN, which is neither.
	if err != nil || !(value >= 0.01 && value <= 100) {
		return 0, cli.Usagef("--enroll %q is not a share of end users.", input).
			WithHint("Give a percentage above 0 and up to 100, such as 50%.")
	}
	return value, nil
}
