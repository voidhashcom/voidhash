package flags

import (
	"strings"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
)

// A condition as people type it after --when, and as they read it: what the
// flag rules and an A/B test's audience ask of an end user or their app.

// What --when compares, as it is typed; a trait is trait:<key>.
var conditionAttributes = []string{"platform", "app_version", "os_version", "country", "locale"}

// How --when compares, as it is typed (in words or signs) and as the API
// names it. The order matters: the longer of two that start alike is first.
var conditionOperators = []struct{ typed, op string }{
	{"is not set", "is_not_set"},
	{"is_not_set", "is_not_set"},
	{"is set", "is_set"},
	{"is_set", "is_set"},
	{"not in", "not_in"},
	{"not_in", "not_in"},
	{"in", "in"},
	{"does not contain", "not_contains"},
	{"not contains", "not_contains"},
	{"not_contains", "not_contains"},
	{"contains", "contains"},
	{">=", "gte"},
	{"gte", "gte"},
	{"<", "lt"},
	{"lt", "lt"},
}

const WhenHint = "Write it as '<what> <how> [<values>]': what is platform, app_version, os_version, country, locale or trait:<key>; how is in, not in, contains, not contains (for a trait that is text or a list), >=, <, is set or is not set; values are separated by commas. Such as 'country in DE,AT', 'app_version >= 2.4', 'trait:topics contains yoga' or 'trait:beta is set'."

// ParseCondition reads a --when condition, such as "country in DE,AT" or
// "trait:plan is set". Only its shape is read here; the API says what a
// condition's values must be.
func ParseCondition(input string) (Condition, error) {
	refuse := func(format string, args ...any) (Condition, error) {
		return Condition{}, cli.Usagef(format, args...).WithHint(WhenHint)
	}
	what, how := "", ""
	if fields := strings.Fields(input); len(fields) > 0 {
		what, how = fields[0], strings.Join(fields[1:], " ")
	}
	isTrait := strings.HasPrefix(strings.ToLower(what), "trait:")
	condition := Condition{Values: []string{}}
	if isTrait {
		key := what[len("trait:"):]
		if key == "" {
			return refuse("--when '%s' names no trait: write trait:<key>, such as trait:plan.", input)
		}
		condition.Attribute, condition.Key = "trait", &key
	} else {
		for _, candidate := range conditionAttributes {
			if candidate == strings.ToLower(what) {
				condition.Attribute = candidate
			}
		}
		if condition.Attribute == "" {
			return refuse("--when '%s' compares %q, which is not something a rule can ask.", input, what)
		}
	}
	if strings.HasPrefix(how, "<=") || (strings.HasPrefix(how, ">") && !strings.HasPrefix(how, ">=")) {
		return refuse("--when '%s' compares with a sign a rule does not take: use >= (that version or newer) or < (older than it).", input)
	}
	lower := strings.ToLower(how)
	for _, operator := range conditionOperators {
		// A sign may touch its value (">=2.4"); a word is followed by a space or ends the condition.
		isSign := strings.Trim(operator.typed, "<>=") == ""
		if isSign && !strings.HasPrefix(how, operator.typed) {
			continue
		}
		if !isSign && lower != operator.typed && !strings.HasPrefix(lower, operator.typed+" ") {
			continue
		}
		condition.Op = operator.op
		for _, value := range strings.Split(how[len(operator.typed):], ",") {
			if value = strings.TrimSpace(value); value != "" {
				condition.Values = append(condition.Values, value)
			}
		}
		return condition, nil
	}
	return refuse("--when '%s' does not say how to compare %s.", input, what)
}

var conditionSubjects = map[string]string{
	"platform":    "platform",
	"app_version": "app version",
	"os_version":  "OS version",
	"country":     "country",
	"locale":      "locale",
}

// DescribeCondition is a condition in words: "country is DE or AT", "app
// version is 2.4 or newer".
func DescribeCondition(condition Condition) string {
	subject, known := conditionSubjects[condition.Attribute]
	if condition.Attribute == "trait" {
		key := "?"
		if condition.Key != nil {
			key = *condition.Key
		}
		subject = "trait " + key
	} else if !known {
		subject = condition.Attribute
	}
	first := "?"
	if len(condition.Values) > 0 {
		first = condition.Values[0]
	}
	switch condition.Op {
	case "in":
		return subject + " is " + strings.Join(condition.Values, " or ")
	case "not_in":
		return subject + " is not " + strings.Join(condition.Values, " or ")
	case "contains":
		return subject + " contains " + strings.Join(condition.Values, " or ")
	case "not_contains":
		return subject + " does not contain " + strings.Join(condition.Values, " or ")
	case "gte":
		return subject + " is " + first + " or newer"
	case "lt":
		return subject + " is older than " + first
	case "is_set":
		return subject + " is set"
	case "is_not_set":
		return subject + " is not set"
	default:
		// A comparison newer than this CLI: shown as the API names it.
		return strings.TrimSpace(subject + " " + condition.Op + " " + strings.Join(condition.Values, ","))
	}
}
