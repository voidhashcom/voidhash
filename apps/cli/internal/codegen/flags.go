package codegen

import "unicode/utf8"

// longestFlagValue is how long a text value may be, in characters, to become
// a case. A longer one is copy for the screen, not a value code compares with,
// and would make a case named by a sentence.
const longestFlagValue = 64

// flagValues is a flag with the text values its cases are made of, and the
// name of the enum that holds them.
type flagValues struct {
	name   string
	key    string
	values []string
}

// flagValueEnums are the flags with a value to write, each with a name for
// its enum: OnboardingFirstDay for "onboarding-first-day".
func flagValueEnums(flags []Flag, reserved map[string]bool) []flagValues {
	names := identifiers(flagKeys(flags), upperCamel, "Flag", "", reserved)
	var enums []flagValues
	for index, flag := range flags {
		var values []string
		for _, value := range flag.Values {
			if utf8.RuneCountInString(value) <= longestFlagValue {
				values = append(values, value)
			}
		}
		if len(values) > 0 {
			enums = append(enums, flagValues{name: names[index], key: flag.Key, values: values})
		}
	}
	return enums
}

// swiftFlagReserved are names an enum inside VoidhashFlagValue cannot take:
// members every type has, and the types its own declaration uses.
var swiftFlagReserved = reservedSet("Type", "Protocol", "Self", "Any", "String", "CaseIterable", "Sendable")

func swiftFlags(flags []Flag) []string {
	lines := swiftEnum("VoidhashFlagKey", "keys of the app's feature flags", flagKeys(flags))
	enums := flagValueEnums(flags, swiftFlagReserved)
	if len(enums) == 0 {
		return lines
	}
	lines = append(lines,
		"",
		"/// The text values the variants of the app's feature flags hold, by flag. A value added",
		"/// since this file was generated has no case, and neither has one of more than 64 characters.",
		"public enum VoidhashFlagValue {",
	)
	for index, flag := range enums {
		if index > 0 {
			lines = append(lines, "")
		}
		// The first line separates top-level enums.
		for _, line := range swiftEnum(flag.name, "values of the flag `"+flag.key+"`", flag.values)[1:] {
			lines = append(lines, "    "+line)
		}
	}
	return append(lines, "}")
}

// kotlinFlagReserved are names a class inside VoidhashFlagValue cannot take:
// the types its own declaration uses.
var kotlinFlagReserved = reservedSet("String")

func kotlinFlags(flags []Flag) []string {
	lines := kotlinEnum("VoidhashFlagKey", "keys of the app's feature flags", "key", flagKeys(flags))
	enums := flagValueEnums(flags, kotlinFlagReserved)
	if len(enums) == 0 {
		return lines
	}
	lines = append(lines,
		"",
		"/**",
		" * The text values the variants of the app's feature flags hold, by flag. A value added since",
		" * this file was generated has no constant, and neither has one of more than 64 characters.",
		" */",
		"object VoidhashFlagValue {",
	)
	for index, flag := range enums {
		if index > 0 {
			lines = append(lines, "")
		}
		for _, line := range kotlinEnum(flag.name, "values of the flag `"+flag.key+"`", "value", flag.values)[1:] {
			if line != "" {
				line = "    " + line
			}
			lines = append(lines, line)
		}
	}
	return append(lines, "}")
}
