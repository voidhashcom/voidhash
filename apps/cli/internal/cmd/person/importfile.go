package person

import (
	"bytes"
	"crypto/sha256"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"os"
	"path/filepath"
	"regexp"
	"slices"
	"strconv"
	"strings"
	"unicode/utf16"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
)

// The fields a column of a file of people can fill, by their canonical
// header.
const (
	columnDistinctID       = "distinct_id"
	columnEmail            = "email"
	columnName             = "name"
	columnSignedUpAt       = "signed_up_at"
	columnPushToken        = "push_token"
	columnPushProvider     = "push_provider"
	columnPushPlatform     = "push_platform"
	columnAPNsBundleID     = "apns_bundle_id"
	columnAPNsEnvironment  = "apns_environment"
	columnStripeCustomerID = "stripe_customer_id"
)

// fieldHeaders are the headers, as [normalizeHeader] spells them, that map
// to each field, in priority order: when several columns could fill a field,
// the one whose header comes first here wins, and the leftmost of equals.
// Studio maps headers by the same list (import-vectors.json pins both).
var fieldHeaders = []struct {
	field   string
	headers []string
}{
	{columnDistinctID, []string{"distinct_id", "user_id", "userid", "id", "app_user_id", "distinctid", "external_id"}},
	{columnEmail, []string{"email", "email_address", "e_mail"}},
	{columnName, []string{"name", "full_name", "display_name"}},
	{columnSignedUpAt, []string{"signed_up_at", "signed_up", "signup_date", "sign_up_date", "created_at", "registered_at", "joined_at"}},
	{columnPushToken, []string{"push_token", "device_token", "fcm_token", "apns_token"}},
	{columnPushProvider, []string{"push_provider"}},
	{columnPushPlatform, []string{"push_platform", "platform"}},
	{columnAPNsBundleID, []string{"apns_bundle_id", "bundle_id"}},
	{columnAPNsEnvironment, []string{"apns_environment"}},
	{columnStripeCustomerID, []string{"stripe_customer_id", "stripe_customer"}},
}

var personColumns = func() []string {
	fields := make([]string, len(fieldHeaders))
	for index, f := range fieldHeaders {
		fields[index] = f.field
	}
	return fields
}()

// fieldOfHeader is the field a normalized header names, and its place in
// that field's list.
func fieldOfHeader(normalized string) (field string, rank int, ok bool) {
	for _, f := range fieldHeaders {
		if rank := slices.Index(f.headers, normalized); rank != -1 {
			return f.field, rank, true
		}
	}
	return "", 0, false
}

var (
	lowerThenUpper  = regexp.MustCompile(`([\p{Ll}\p{N}])(\p{Lu})`)
	upperThenWord   = regexp.MustCompile(`(\p{Lu})(\p{Lu}\p{Ll})`)
	notAlphanumeric = regexp.MustCompile(`[^\p{L}\p{M}\p{N}]+`)
)

// normalizeHeader is a header as headers are compared: trimmed, camelCase
// and PascalCase split into words (signedUpAt, userID), each character
// lowercased by itself by its simple, one-to-one mapping (İ is i, a final Σ
// is σ), every run of characters other than letters, combining marks and
// digits one underscore, and no underscore at either end. Studio does the
// same. Text is not normalised, so an accented letter never matches a field's
// name, whether written as one character or as a letter and a mark.
func normalizeHeader(header string) string {
	name := lowerThenUpper.ReplaceAllString(trimCell(header), "${1}_${2}")
	name = upperThenWord.ReplaceAllString(name, "${1}_${2}")
	name = notAlphanumeric.ReplaceAllString(strings.ToLower(name), "_")
	return strings.Trim(name, "_")
}

// maxTraitName is the longest trait name, in UTF-16 code units as the server
// counts it.
const maxTraitName = 100

// traitNameOf is the trait a column's header names: the header as written,
// trimmed, cut to the whole characters that fit in a trait name.
func traitNameOf(header string) string {
	units := 0
	for index, r := range header {
		units += utf16Len(r)
		if units > maxTraitName {
			return header[:index]
		}
	}
	return header
}

func traitNameLength(name string) int {
	return len(utf16.Encode([]rune(name)))
}

// utf16Len is how many UTF-16 code units r takes.
func utf16Len(r rune) int {
	if r >= 0x10000 {
		return 2
	}
	return 1
}

// The types a trait column's values are sent as.
const (
	traitText    = "text"
	traitNumber  = "number"
	traitBoolean = "boolean"
)

// column is what one column of the file becomes: a field of the row, a
// trait, or nothing.
type column struct {
	// header is the column's header, trimmed.
	header string
	// target is one of [personColumns], "trait" or "skip".
	target string
	// trait is the trait's name, and kind its type; an empty kind is decided
	// by the file's values.
	trait, kind string
	// explicit is a column --column mapped.
	explicit bool
}

// label names a column in a message: its header, or its place when it has
// none.
func (c column) label(index int) string {
	if c.header == "" {
		return fmt.Sprintf("column %d", index+1)
	}
	return strconv.Quote(c.header)
}

// plainNumber is a number a trait column holds: no leading zero, no
// exponent, and at most 15 digits, so it reaches the server as written.
var plainNumber = regexp.MustCompile(`^-?(0|[1-9][0-9]*)(\.[0-9]+)?$`)

func isPlainNumber(text string) bool {
	if !plainNumber.MatchString(text) {
		return false
	}
	digits := 0
	for _, r := range text {
		if r >= '0' && r <= '9' {
			digits++
		}
	}
	return digits <= 15
}

func isBoolean(text string) bool {
	return strings.EqualFold(text, "true") || strings.EqualFold(text, "false")
}

// traitEvidence is what the file's values say about a trait column's type.
type traitEvidence struct{ seen, notNumber, notBoolean bool }

func (e *traitEvidence) add(value string) {
	if value == "" {
		return
	}
	e.seen = true
	e.notNumber = e.notNumber || !isPlainNumber(value)
	e.notBoolean = e.notBoolean || !isBoolean(value)
}

// kind is the type of a trait column: a number when every value is a plain
// number, a boolean when every one is true or false, else text.
func (e traitEvidence) kind() string {
	switch {
	case !e.seen:
		return traitText
	case !e.notNumber:
		return traitNumber
	case !e.notBoolean:
		return traitBoolean
	default:
		return traitText
	}
}

// parseTarget reads the target of --column header=target.
func parseTarget(target string) (column, error) {
	switch {
	case target == "skip":
		return column{target: "skip"}, nil
	case slices.Contains(personColumns, target):
		return column{target: target}, nil
	case strings.HasPrefix(target, "trait:"):
		name, kind := strings.TrimPrefix(target, "trait:"), ""
		if index := strings.LastIndex(name, ":"); index != -1 && slices.Contains([]string{traitText, traitNumber, traitBoolean}, name[index+1:]) {
			name, kind = name[:index], name[index+1:]
		}
		name = trimCell(name)
		switch {
		case name == "":
			return column{}, cli.Usagef("--column %q names no trait.", target).
				WithHint("Write trait:<name>, optionally with :text, :number or :boolean, such as trait:plan:text.")
		case strings.HasPrefix(name, "$"):
			return column{}, cli.Usagef("--column %q names a trait starting with $, which Voidhash reserves.", target).
				WithHint("Name the trait without the $, such as trait:" + strings.TrimLeft(name, "$") + ".")
		case traitNameLength(name) > maxTraitName:
			return column{}, cli.Usagef("--column %q names a trait longer than %d characters.", target, maxTraitName)
		}
		return column{target: "trait", trait: name, kind: kind}, nil
	}
	return column{}, cli.Usagef("--column cannot map a column to %q.", target).
		WithHint("Map it to one of " + strings.Join(personColumns, ", ") + ", to trait:<name>[:text|number|boolean], or to skip.")
}

// fileRefusal is why a file is refused before anything is sent, as
// import-vectors.json names it. It is the Cause of the error the person
// reads.
type fileRefusal string

func (r fileRefusal) Error() string { return string(r) }

func refuse(code fileRefusal, err *cli.UserError) *cli.UserError {
	err.Cause = code
	return err
}

// mapColumns decides what each column of header becomes, and says what it
// decided that the person may not expect. Columns --column maps are mapped
// as asked. A column whose header names a field fills it; when several do,
// the one listed first in [fieldHeaders] wins (the leftmost of equals) and
// the others become traits. A header starting with $ that names no field,
// and an empty header, are skipped. Every other column is a trait named
// after its header. Two columns that would be the same trait refuse the
// file.
func mapColumns(shown string, header []string, overrides []string) ([]column, []string, error) {
	columns := make([]column, len(header))
	for index, h := range header {
		columns[index].header = trimCell(h)
	}
	for _, override := range overrides {
		name, target, ok := strings.Cut(override, "=")
		name = trimCell(name)
		if !ok || name == "" {
			return nil, nil, cli.Usagef("--column takes header=target; %q has no header.", override).
				WithHint("Such as: --column 'User ID=distinct_id' or --column Plan=trait:plan:text")
		}
		// Columns that share a header take one --column each, in order.
		index := slices.IndexFunc(columns, func(c column) bool { return !c.explicit && c.header == name })
		if index == -1 && normalizeHeader(name) != "" {
			index = slices.IndexFunc(columns, func(c column) bool { return !c.explicit && normalizeHeader(c.header) == normalizeHeader(name) })
		}
		if index == -1 && slices.ContainsFunc(columns, func(c column) bool { return c.header == name }) {
			return nil, nil, cli.Usagef("--column names %q more times than %s has columns of that name.", name, shown)
		}
		if index == -1 {
			names := make([]string, len(columns))
			for i, c := range columns {
				names[i] = c.header
			}
			return nil, nil, cli.Usagef("--column names %q, which is not a column of %s.", name, shown).
				WithHint("Its columns are: " + strings.Join(names, ", ") + ".")
		}
		mapped, err := parseTarget(trimCell(target))
		if err != nil {
			return nil, nil, err
		}
		mapped.header, mapped.explicit = columns[index].header, true
		columns[index] = mapped
	}

	var notes []string
	type claim struct{ index, rank int }
	claims := map[string][]claim{}
	for index, c := range columns {
		if c.explicit {
			continue
		}
		if field, rank, ok := fieldOfHeader(normalizeHeader(c.header)); ok {
			claims[field] = append(claims[field], claim{index, rank})
		}
		switch {
		case c.header == "":
			columns[index].target = "skip"
			notes = append(notes, fmt.Sprintf("Skipping column %d: it has no header.", index+1))
		default:
			columns[index].target, columns[index].trait = "trait", traitNameOf(c.header)
		}
	}
	for _, field := range personColumns {
		var explicit []int
		for index, c := range columns {
			if c.explicit && c.target == field {
				explicit = append(explicit, index)
			}
		}
		if len(explicit) > 1 {
			return nil, nil, cli.Usagef("--column maps both %s and %s to %s.", columns[explicit[0]].label(explicit[0]), columns[explicit[1]].label(explicit[1]), field).
				WithHint("A field takes one column: map the other to a trait or skip.")
		}
		candidates := claims[field]
		if len(candidates) == 0 {
			continue
		}
		var others []string
		if len(explicit) == 1 {
			for _, c := range candidates {
				others = append(others, columns[c.index].label(c.index))
			}
			notes = append(notes, fmt.Sprintf("--column maps %s to %s, so %s %s a trait.",
				columns[explicit[0]].label(explicit[0]), field, strings.Join(others, " and "), becomes(len(others))))
			continue
		}
		best := candidates[0]
		for _, c := range candidates[1:] {
			if c.rank < best.rank {
				best = c
			}
		}
		columns[best.index].target, columns[best.index].trait = field, ""
		for _, c := range candidates {
			if c != best {
				others = append(others, columns[c.index].label(c.index))
			}
		}
		if len(others) > 0 {
			notes = append(notes, fmt.Sprintf("Using %s as %s; %s %s a trait. Choose another with --column '<header>=%s'.",
				columns[best.index].label(best.index), field, strings.Join(others, " and "), becomes(len(others)), field))
		}
	}
	// A $ name is reserved for Voidhash's own traits: a column that names no
	// field with one is left out.
	for index, c := range columns {
		if !c.explicit && c.target == "trait" && strings.HasPrefix(c.header, "$") {
			columns[index].target, columns[index].trait = "skip", ""
			notes = append(notes, fmt.Sprintf("Skipping %s: trait names starting with $ are reserved for Voidhash. Map it with --column to import it.", c.label(index)))
		}
	}
	traits := map[string]int{}
	for index, c := range columns {
		if c.target != "trait" {
			continue
		}
		if first, taken := traits[c.trait]; taken {
			return nil, nil, refuse("duplicate_trait_name", cli.Usagef("Columns %d (%s) and %d (%s) of %s would both be the trait %q.",
				first+1, columns[first].label(first), index+1, c.label(index), shown, c.trait).
				WithHint(fmt.Sprintf("Name one otherwise, or skip one: --column '%s=trait:<name>' or --column '%s=skip'. Columns that share a header take one --column each, in order.",
					c.header, c.header)))
		}
		traits[c.trait] = index
	}
	if !slices.ContainsFunc(columns, func(c column) bool { return c.target == columnDistinctID }) {
		return nil, nil, refuse("no_distinct_id_column", cli.Usagef("%s has no distinct_id column: the id your app identifies each person by.", shown).
			WithHint("Name that column distinct_id in the first line, or map it: --column 'User ID=distinct_id'."))
	}
	return columns, notes, nil
}

func becomes(count int) string {
	if count == 1 {
		return "becomes"
	}
	return "become"
}

// pushDefaults are the push settings for the whole file, for a row whose
// file has no column for one, or whose cell is empty.
type pushDefaults struct{ provider, platform, bundleID, environment string }

// personFile is what the first reading of a file of people found: how its
// columns map, its rows, the lines left out, and its fingerprint.
type personFile struct {
	path, shown string
	name        string
	fingerprint string
	columns     []column
	// notes say how columns were mapped where the person may not expect it.
	notes []string
	rows  int
	// unreadable are the records that are not valid CSV.
	unreadable []csvRecord
	devices    deviceGaps
	// nulLines are the lines whose row sends a NUL character, which the
	// server cannot store: it fails those rows (invalid_characters).
	nulLines []int
}

// sendsNUL is whether the row of a record sends a NUL character: in a
// field's value, a trait's name or value, or its push device. The row is
// still sent, so the report lists it with the others that failed.
func sendsNUL(columns []column, record []string, device map[string]any) bool {
	for index, c := range columns {
		value := cell(record, index)
		if value == "" {
			continue
		}
		switch c.target {
		case "skip", columnPushToken, columnPushProvider, columnPushPlatform, columnAPNsBundleID, columnAPNsEnvironment:
			// Push cells are sent in the device, when the row has one.
		case "trait":
			// A value that does not fit its column's type is left out, and
			// one that fits a number or a boolean holds no NUL.
			sent := c.kind == "" || c.kind == traitText ||
				c.kind == traitNumber && isPlainNumber(value) || c.kind == traitBoolean && isBoolean(value)
			if sent && strings.ContainsRune(c.trait+value, 0) {
				return true
			}
		default:
			if strings.ContainsRune(value, 0) {
				return true
			}
		}
	}
	for _, value := range device {
		if strings.ContainsRune(value.(string), 0) {
			return true
		}
	}
	return false
}

// deviceGaps are the rows whose push device lacks what the import needs to
// store it, or names a push service its token is not for, so those rows
// fail: a count of each kind, and for a token of the wrong kind, the lines.
type deviceGaps struct {
	noProvider, unknownValue, noPlatform, apnsAndroid, apnsFields int
	expoElsewhere, notExpo                                        []int
}

// What [deviceGap] finds of a row's push device.
const (
	gapNoProvider    = "no_provider"
	gapUnknownValue  = "unknown_value"
	gapNoPlatform    = "no_platform"
	gapAPNsAndroid   = "apns_android"
	gapExpoElsewhere = "expo_token_elsewhere"
	gapNotExpo       = "not_expo_token"
	gapAPNsFields    = "apns_fields"
)

// gapReasons are the reasons the import fails a row with for each gap.
var gapReasons = map[string]string{
	gapNoProvider: "device_invalid", gapUnknownValue: "device_invalid", gapNoPlatform: "device_invalid",
	gapAPNsAndroid: "device_invalid", gapExpoElsewhere: "device_token_invalid", gapNotExpo: "device_token_invalid",
	gapAPNsFields: "device_apns_fields_required",
}

// deviceGap is why the import will fail a row for its push device, as far as
// the command tells before sending, in the order the import checks: no push
// service, a push service or platform there is none of, an APNs or FCM device
// without a platform (an Expo device needs none), an APNs device on android,
// an Expo push token under apns or fcm or another token under expo, an APNs
// device without its bundle id or environment. "" when none of these holds.
func deviceGap(device map[string]any) string {
	provider, _ := device["provider"].(string)
	platform, _ := device["platform"].(string)
	token, _ := device["token"].(string)
	isExpo := isExpoPushToken(token)
	provider, platform = strings.ToLower(strings.TrimSpace(provider)), strings.ToLower(strings.TrimSpace(platform))
	switch {
	case provider == "":
		return gapNoProvider
	case provider != "apns" && provider != "fcm" && provider != "expo",
		platform != "" && platform != "ios" && platform != "android":
		return gapUnknownValue
	case platform == "" && provider != "expo":
		return gapNoPlatform
	case provider == "apns" && platform != "ios":
		return gapAPNsAndroid
	case provider == "expo" && !isExpo:
		return gapNotExpo
	case (provider == "apns" || provider == "fcm") && isExpo:
		return gapExpoElsewhere
	case provider == "apns" && (device["bundleId"] == nil || device["environment"] == nil):
		return gapAPNsFields
	}
	return ""
}

// isExpoPushToken is whether token is an Expo push token, which only Expo
// delivers to: ExponentPushToken[…] or ExpoPushToken[…], at least one
// character between the brackets, and no whitespace anywhere. Whitespace is
// what JavaScript's \s matches, so the server, Studio and this command agree
// on every token.
func isExpoPushToken(token string) bool {
	if strings.ContainsFunc(token, isJSWhitespace) || !strings.HasSuffix(token, "]") {
		return false
	}
	for _, prefix := range []string{"ExponentPushToken[", "ExpoPushToken["} {
		if strings.HasPrefix(token, prefix) && len(token) > len(prefix)+1 {
			return true
		}
	}
	return false
}

// isJSWhitespace is whether r is whitespace to JavaScript's \s: the space
// separators, line terminators, tab, vertical tab, form feed and U+FEFF.
func isJSWhitespace(r rune) bool {
	switch r {
	case '\t', '\n', '\v', '\f', '\r', ' ', '\u00a0', '\u1680', '\u2028', '\u2029', '\u202f', '\u205f', '\u3000', '\ufeff':
		return true
	}
	return r >= '\u2000' && r <= '\u200a'
}

// readPersonFile reads the file at path once before anything is sent: how
// its columns map, the type of each trait column, its rows, the lines that
// cannot be read, and its fingerprint.
func readPersonFile(path, shown string, overrides []string, push pushDefaults) (personFile, error) {
	file := personFile{path: path, shown: shown, name: filepath.Base(path)}
	handle, err := os.Open(path)
	if err != nil {
		return file, cli.Usagef("Cannot read %s: %v.", shown, errors.Unwrap(err))
	}
	defer handle.Close()
	if err := scanPersonCSV(handle, &file, overrides, push); err != nil {
		return file, err
	}
	if file.fingerprint, err = fileFingerprint(path); err != nil {
		return file, cli.Usagef("Cannot read %s: %v.", shown, errors.Unwrap(err))
	}
	return file, nil
}

// readHeader is the file's header: its first record with a value.
func readHeader(reader *csvReader, shown string) (csvRecord, error) {
	for {
		record, err := reader.next()
		if err == io.EOF {
			return record, refuse("no_rows", cli.Usagef("%s is empty.", shown).
				WithHint("Its first line names the columns, such as distinct_id,email,name; then one person per line."))
		}
		if err != nil {
			return record, cli.Usagef("Cannot read %s: %v.", shown, err)
		}
		if record.problem != "" {
			return record, refuse("unreadable_header", cli.Usagef("The first line of %s, which names the columns, is not valid CSV: %s.", shown, csvProblemWords[record.problem]))
		}
		if !record.blank() {
			return record, nil
		}
	}
}

// scanPersonCSV reads a file of people into file: its columns, the type of
// each trait column, its rows and the lines left out. It refuses a file that
// is not UTF-8 or has no rows.
func scanPersonCSV(in io.Reader, file *personFile, overrides []string, push pushDefaults) error {
	reader := newCSVReader(in)
	header, err := readHeader(reader, file.shown)
	if err != nil {
		return err
	}
	if file.columns, file.notes, err = mapColumns(file.shown, header.cells, overrides); err != nil {
		return err
	}
	evidence := make([]traitEvidence, len(file.columns))
	for {
		record, err := reader.next()
		if err == io.EOF {
			break
		}
		if err != nil {
			return cli.Usagef("Cannot read %s: %v.", file.shown, err)
		}
		if record.problem != "" {
			file.unreadable = append(file.unreadable, record)
			continue
		}
		if record.blank() {
			continue
		}
		file.rows++
		for index, c := range file.columns {
			if c.target == "trait" && c.kind == "" {
				evidence[index].add(cell(record.cells, index))
			}
		}
		device := personDevice(file.columns, record.cells, push)
		if sendsNUL(file.columns, record.cells, device) {
			file.nulLines = append(file.nulLines, record.line)
		}
		if device != nil {
			switch deviceGap(device) {
			case gapNoProvider:
				file.devices.noProvider++
			case gapUnknownValue:
				file.devices.unknownValue++
			case gapNoPlatform:
				file.devices.noPlatform++
			case gapAPNsAndroid:
				file.devices.apnsAndroid++
			case gapExpoElsewhere:
				file.devices.expoElsewhere = append(file.devices.expoElsewhere, record.line)
			case gapNotExpo:
				file.devices.notExpo = append(file.devices.notExpo, record.line)
			case gapAPNsFields:
				file.devices.apnsFields++
			}
		}
	}
	if len(reader.badLines) > 0 {
		return refuse("not_utf8", cli.Usagef("%s is not UTF-8 text: %s %s characters that cannot be read.", file.shown, lineList(reader.badLines), hold(len(reader.badLines))).
			WithHint("Save it as UTF-8 (in Excel: Save As, CSV UTF-8) and run this again."))
	}
	if file.rows == 0 {
		return refuse("no_rows", cli.Usagef("%s has no people to import.", file.shown))
	}
	for index, c := range file.columns {
		if c.target == "trait" && c.kind == "" {
			file.columns[index].kind = evidence[index].kind()
		}
	}
	return nil
}

// lineList names lines by number, the first few of them.
func lineList(lines []int) string {
	const shown = 5
	words := make([]string, 0, shown)
	for _, line := range lines[:min(len(lines), shown)] {
		words = append(words, strconv.Itoa(line))
	}
	list := strings.Join(words, ", ")
	if len(lines) > shown {
		list += fmt.Sprintf(" and %d more", len(lines)-shown)
	}
	if len(lines) == 1 {
		return "line " + list
	}
	return "lines " + list
}

func hold(count int) string {
	if count == 1 {
		return "holds"
	}
	return "hold"
}

// personLine is what one line of the file after its header comes to: a
// row to send, or a line left out and why (a [csvProblemWords] problem, or
// rowTooLarge). Blank lines come to nothing.
type personLine struct {
	line    int
	problem string
	row     map[string]any
	// bytes is the size of the row's JSON, as the server measures it.
	bytes int
	// misfits are the traits whose value is not of their column's type,
	// left out of the row.
	misfits []string
}

// rowTooLarge is a line left out because its row is larger than
// [maxRowBytes].
const rowTooLarge = "too_large"

// eachPersonLine reads a file of people again, after [scanPersonCSV]
// mapped it, and calls each with every line after the header that is not
// blank, in file order.
func eachPersonLine(in io.Reader, file personFile, push pushDefaults, each func(personLine) error) error {
	reader := newCSVReader(in)
	if _, err := readHeader(reader, file.shown); err != nil {
		return err
	}
	for {
		record, err := reader.next()
		if err == io.EOF {
			return nil
		}
		if err != nil {
			return cli.Usagef("Cannot read %s: %v.", file.shown, err)
		}
		if record.blank() {
			continue
		}
		line := personLine{line: record.line, problem: record.problem}
		if line.problem == "" {
			line.row, line.misfits = personRow(file.columns, record.line, record.cells, push)
			if line.bytes = rowBytes(line.row); line.bytes > maxRowBytes {
				line.problem, line.row, line.misfits = rowTooLarge, nil, nil
			}
		}
		if err := each(line); err != nil {
			return err
		}
	}
}

// fileFingerprint names a file so an upload can tell it continues the same
// one: `v1:<size in bytes>:<sha256 hex>`, the hash covering the first
// min(size, 1 MiB) bytes followed by the last min(size, 1 MiB) bytes. Studio
// computes the same.
func fileFingerprint(path string) (string, error) {
	handle, err := os.Open(path)
	if err != nil {
		return "", err
	}
	defer handle.Close()
	info, err := handle.Stat()
	if err != nil {
		return "", err
	}
	size := info.Size()
	part := min(size, 1<<20)
	hash := sha256.New()
	if _, err := io.CopyN(hash, handle, part); err != nil {
		return "", err
	}
	if _, err := handle.Seek(size-part, io.SeekStart); err != nil {
		return "", err
	}
	if _, err := io.CopyN(hash, handle, part); err != nil {
		return "", err
	}
	return fmt.Sprintf("v1:%d:%x", size, hash.Sum(nil)), nil
}

// mappingFingerprint names how the CLI maps a file, so continuing an upload
// can tell it maps the file as the run that started it did: `cli:` and the
// SHA-256 (hex) of the JSON
//
//	{"v":1,"mode":"fill","push":["apns","ios","com.example.app","production"],
//	 "columns":[["distinct_id","",""],["trait","plan","text"],["skip","",""]]}
//
// with the push settings as provider, platform, bundle id and environment
// ("" when unset), and each column, in file order, as its target, trait name
// and type. Headers are not part of it: the file fingerprint covers them.
// Studio's fingerprints start with `studio:`, so neither client continues
// the other's upload.
func mappingFingerprint(mode string, columns []column, push pushDefaults) string {
	described := make([][3]string, len(columns))
	for index, c := range columns {
		described[index] = [3]string{c.target, c.trait, c.kind}
	}
	encoded, _ := json.Marshal(struct {
		Version int         `json:"v"`
		Mode    string      `json:"mode"`
		Push    [4]string   `json:"push"`
		Columns [][3]string `json:"columns"`
	}{1, mode, [4]string{push.provider, push.platform, push.bundleID, push.environment}, described})
	return fmt.Sprintf("cli:%x", sha256.Sum256(encoded))
}

func cell(record []string, index int) string {
	if index < 0 || index >= len(record) {
		return ""
	}
	return trimCell(record[index])
}

// maxRowBytes is the largest row the API takes, in bytes of its JSON.
const maxRowBytes = 16 * 1024

// personDevice is the push device of a record: its push token, with the
// rest from its columns or else the file's push settings; a device that has
// no push service either way and whose token is an Expo push token is expo,
// and an APNs device without a platform is ios. An Expo device without a
// platform is sent without one, as Expo needs none. A record without a push token
// has none, whatever its other push cells say.
func personDevice(columns []column, record []string, push pushDefaults) map[string]any {
	device := map[string]any{}
	keys := map[string]string{
		columnPushToken: "token", columnPushProvider: "provider", columnPushPlatform: "platform",
		columnAPNsBundleID: "bundleId", columnAPNsEnvironment: "environment",
	}
	for index, c := range columns {
		if key, ok := keys[c.target]; ok {
			if value := cell(record, index); value != "" {
				device[key] = value
			}
		}
	}
	if device["token"] == nil {
		return nil
	}
	for key, value := range map[string]string{
		"provider": push.provider, "platform": push.platform, "bundleId": push.bundleID, "environment": push.environment,
	} {
		if device[key] == nil && value != "" {
			device[key] = value
		}
	}
	// A push service the file names is never overridden: an Expo push token
	// under another one fails its row, which the warnings name.
	if device["provider"] == nil && isExpoPushToken(device["token"].(string)) {
		device["provider"] = "expo"
	}
	if provider, _ := device["provider"].(string); device["platform"] == nil && strings.EqualFold(provider, "apns") {
		device["platform"] = "ios"
	}
	return device
}

// personRow is the row a record is sent as, as the API's PersonImportRow:
// the fields its columns map to, each only when its cell has a value, and
// distinctId always, so a line without one fails in the report rather than
// vanishing. A trait value that is not of its column's type is left out and
// named in misfits.
func personRow(columns []column, line int, record []string, push pushDefaults) (row map[string]any, misfits []string) {
	row = map[string]any{"rowNumber": line, "distinctId": ""}
	traits := map[string]any{}
	fields := map[string]string{
		columnDistinctID: "distinctId", columnEmail: "email", columnName: "name",
		columnSignedUpAt: "signedUpAt", columnStripeCustomerID: "stripeCustomerId",
	}
	for index, c := range columns {
		value := cell(record, index)
		if value == "" {
			continue
		}
		if key, ok := fields[c.target]; ok {
			row[key] = value
			continue
		}
		if c.target != "trait" {
			continue
		}
		switch {
		case c.kind == traitNumber && isPlainNumber(value):
			number, _ := strconv.ParseFloat(value, 64)
			if number == 0 {
				number = 0 // -0 is sent as 0, as JSON.stringify writes it.
			}
			traits[c.trait] = number
		case c.kind == traitBoolean && isBoolean(value):
			traits[c.trait] = strings.EqualFold(value, "true")
		case c.kind == traitText || c.kind == "":
			traits[c.trait] = value
		default:
			misfits = append(misfits, c.trait)
		}
	}
	if len(traits) > 0 {
		row["traits"] = traits
	}
	if device := personDevice(columns, record, push); device != nil {
		row["device"] = device
	}
	return row, misfits
}

// rowBytes is the size of row as the server measures it: the UTF-8 bytes of
// its JSON as JSON.stringify writes it. Go's encoder writes U+2028 and
// U+2029 as six-byte escapes, where JSON.stringify writes their three bytes.
func rowBytes(row map[string]any) int {
	var buffer bytes.Buffer
	encoder := json.NewEncoder(&buffer)
	encoder.SetEscapeHTML(false)
	_ = encoder.Encode(row)
	return buffer.Len() - 1 - 3*lineSeparators(row)
}

func lineSeparators(value any) int {
	count := 0
	switch value := value.(type) {
	case string:
		count = strings.Count(value, "\u2028") + strings.Count(value, "\u2029")
	case map[string]any:
		for key, nested := range value {
			count += lineSeparators(key) + lineSeparators(nested)
		}
	}
	return count
}
