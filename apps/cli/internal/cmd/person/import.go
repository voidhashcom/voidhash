package person

import (
	"context"
	"encoding/csv"
	"errors"
	"fmt"
	"net/http"
	"os"
	"path/filepath"
	"slices"
	"strconv"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/catalog"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// personImportBatch is how many rows one request adds to an import.
const personImportBatch = 1000

// maxRequestBytes is the largest body one request that adds rows sends,
// and requestOverhead what the body holds besides its rows.
const (
	maxRequestBytes = 4 << 20
	requestOverhead = 64
)

// personImportLimit is how many rows one import holds.
const personImportLimit = 1_000_000

// How often --watch reads the import again.
const personImportWatchInterval = 2 * time.Second

// A failed request is sent again this many times in all, waiting twice as
// long each time from the first wait.
const (
	sendAttempts  = 6
	firstSendWait = time.Second
)

const importUsage = "voidhash person import --file <csv>"

// newImport creates `voidhash person import --file <csv> [--mode] [--column header=target]… [--watch] [--report <csv>] [--cancel] [--retry]`.
func newImport(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "import",
		Short: "Import your users from a CSV file, with their traits, push tokens and Stripe customers.",
		Long: `Import your users from a CSV file as persons, so the people who never bought anything, their profile and traits, their push tokens and their Stripe customers come with you. The file, in UTF-8, is read here and sent up to a thousand rows at a time; the import applies them in the background.

The first line names the columns: distinct_id (the id your app identifies them by; required), email, name, signed_up_at (an ISO 8601 date or date-time), push_token, push_provider (apns, fcm or expo), push_platform (ios or android), apns_bundle_id, apns_environment (production or sandbox) and stripe_customer_id. Headers match ignoring case, spaces and punctuation (User ID, userId and user_id are one name), and common names such as id, created_at or device_token are recognized. When several columns could fill a field, the command says which it chose; the others become traits.

Every other column is a trait named after its header: a number when each of its values is a plain number of at most 15 digits without a leading zero, true or false when each is one of those, else text. A column without a header, or whose header starts with $, is skipped. --column maps a column otherwise; a value that does not fit a type it forces is left out. Empty cells send nothing. The push flags fill each row's empty push cells, and an APNs token is ios. An Expo push token (ExponentPushToken[…] or ExpoPushToken[…]) with no push service either way is sent under expo. An FCM token needs its platform; an Expo push token may go without one.

--mode fill (the default) only adds what a person lacks: their traits, email and name are never replaced. --mode overwrite replaces older values with the file's.

An interrupted upload continues where it stopped when you run the same command again, with the same file and flags; an upload started in Studio continues only in Studio. Importing the same file again is safe: what is already there stays unchanged. Without --file, the command shows the open import, else the latest; --watch follows it to its end, --report writes what became of each row, --retry starts a failed import again within 30 days of its failure, and --cancel stops the open one.`,
		Example: `voidhash person import --file users.csv --watch
voidhash person import --file users.csv --column "User ID=distinct_id" --column Plan=trait:plan:text --column Notes=skip
voidhash person import --file devices.csv --push-provider apns --apns-bundle-id com.acme.app --apns-environment production
voidhash person import --file users.csv --mode overwrite --watch --report report.csv
voidhash person import --retry --watch
voidhash person import --cancel`,
	}
	file := cmd.Flags().String("file", "", "The CSV `file` of people to import")
	mode := cli.AddChoiceFlag(cmd, "mode", "", []string{"fill", "overwrite"}, "fill",
		"How the import writes: fill (default) only adds what a person lacks; overwrite replaces older values with the file's")
	columns := cli.AddStringsFlag(cmd, "column", "",
		"Map a column, as `header=target`: a field such as distinct_id or email, trait:<name>[:text|number|boolean], or skip")
	pushProvider := cli.AddChoiceFlag(cmd, "push-provider", "", []string{"apns", "fcm", "expo"}, "", "The push service of the file's push tokens, for rows without a push_provider")
	pushPlatform := cli.AddChoiceFlag(cmd, "push-platform", "", []string{"ios", "android"}, "", "The platform of the file's push tokens, for rows without a push_platform (APNs tokens are ios; FCM tokens need one; Expo push tokens may go without)")
	bundleID := cmd.Flags().String("apns-bundle-id", "", "The bundle `id` of the app the file's APNs tokens belong to, for rows without an apns_bundle_id")
	environment := cli.AddChoiceFlag(cmd, "apns-environment", "", []string{"production", "sandbox"}, "", "The APNs environment of the file's APNs tokens, for rows without an apns_environment")
	watch := cmd.Flags().Bool("watch", false, "Follow the import until it ends")
	report := cmd.Flags().String("report", "", "Write what became of each row to this CSV `file` (with --watch, once the import ends)")
	cancel := cmd.Flags().Bool("cancel", false, "Stop the open import instead; what it applied stays")
	retry := cmd.Flags().Bool("retry", false, "Start the failed import again; what it applied stays")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		outputMode, err := output.Mode()
		if err != nil {
			return err
		}
		switch {
		case *cancel && (*file != "" || *retry || *watch || *report != ""):
			return cli.Usagef("--cancel stops the open import; it takes no --file, --retry, --watch or --report.")
		case *retry && *file != "":
			return cli.Usagef("--retry starts the failed import again; it takes no --file.").
				WithHint("Import a file with '" + importUsage + "' once the failed import is retried or canceled.")
		}
		input := personImport{
			mode: *mode, modeChanged: cli.Changed(cmd, "mode"), report: *report, watch: *watch,
			push: pushDefaults{provider: *pushProvider, platform: *pushPlatform, bundleID: *bundleID, environment: *environment},
		}
		switch {
		case input.push.provider == "apns" && input.push.platform == "android":
			return cli.Usagef("--push-platform android does not go with --push-provider apns: APNs tokens are iOS tokens.").
				WithHint("Leave out --push-platform: APNs tokens are ios. Android tokens are fcm.")
		case input.push.provider == "fcm" && (input.push.bundleID != "" || input.push.environment != ""):
			return cli.Usagef("--apns-bundle-id and --apns-environment describe APNs tokens, not --push-provider fcm.").
				WithHint("Leave them out for FCM tokens.")
		case input.push.provider == "expo" && (input.push.bundleID != "" || input.push.environment != ""):
			return cli.Usagef("--apns-bundle-id and --apns-environment describe APNs tokens, not --push-provider expo.").
				WithHint("Leave them out for Expo push tokens: Expo needs only the token.")
		}
		if *file != "" {
			// Checked before anything is sent, or the project is even looked up.
			path := *file
			if !filepath.IsAbs(path) {
				path = filepath.Join(app.Dir, path)
			}
			if input.file, err = readPersonFile(path, *file, *columns, input.push); err != nil {
				return err
			}
			if err := checkPersonFile(app, input.file); err != nil {
				return err
			}
		} else if len(*columns) > 0 || input.push != (pushDefaults{}) || input.modeChanged {
			return cli.Usagef("--mode, --column and the push flags describe a file: pass it with --file <path>.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}
		input.projectID = target.Project.Id
		if input.latest, input.open, err = findPersonImports(ctx, app, input.projectID); err != nil {
			return err
		}
		switch {
		case *cancel:
			return cancelPersonImport(ctx, app, outputMode, input)
		case *retry:
			return retryPersonImport(ctx, app, outputMode, input)
		case *file == "":
			if input.open != nil {
				return finishPersonImport(ctx, app, outputMode, input, *input.open, "The open import:")
			}
			if input.latest == nil {
				return cli.Usagef("Import people from a CSV file: --file <path>.").
					WithHint("Its first line names the columns, such as distinct_id,email,name; then one person per line. Run '" + importUsage + "'.")
			}
			return finishPersonImport(ctx, app, outputMode, input, *input.latest, "The latest import:")
		}
		return importPersonFile(ctx, app, outputMode, input)
	}
	return cmd
}

// personImport is what `voidhash person import` was asked to do.
type personImport struct {
	file        personFile
	push        pushDefaults
	mode        string
	modeChanged bool
	projectID   string
	report      string
	watch       bool
	// latest is the project's latest import, nil before the first, and open
	// the one uploading or running, nil when none is. At most one is open at a
	// time, but it need not be the latest: retrying an earlier failed import
	// opens it again.
	latest, open *cli.Object[api.PersonImport]
}

// checkPersonFile says what the first reading of the file found that the
// person should know before rows are sent: how columns were mapped, the
// lines left out, and rows whose push device will fail. It refuses a file
// larger than an import holds. Each row's values are the server's to check;
// the report says what became of each.
func checkPersonFile(app *cli.App, file personFile) error {
	for _, note := range file.notes {
		app.Notef("%s", note)
	}
	for index, record := range file.unreadable {
		if index == 10 {
			app.Warnf("and %d more lines left out", len(file.unreadable)-10)
			break
		}
		app.Warnf("Left out line %d: it is not valid CSV: %s.", record.line, csvProblemWords[record.problem])
	}
	if file.rows > personImportLimit {
		return cli.Usagef("%s has %d rows; an import holds at most %d.", file.shown, file.rows, personImportLimit).
			WithHint("Split the file, and import the next part once this import completes.")
	}
	// Sent all the same, so the report lists these rows with the others that
	// failed, and the person fixes them from one list.
	if nul := file.nulLines; len(nul) > 0 {
		rows, them := "rows", "them"
		if len(nul) == 1 {
			rows, them = "row", "it"
		}
		app.Warnf("The %s on %s %s a NUL character, which Voidhash cannot store, so %s (invalid_characters). Remove it from the file to import %s.",
			rows, lineList(nul), hold(len(nul)), willFail(len(nul)), them)
	}
	gaps := file.devices
	if gaps.noProvider > 0 {
		app.Warnf("%s a push token but no push service, so %s (device_invalid). Add a push_provider column, or pass --push-provider apns, fcm or expo.",
			rowsHave(gaps.noProvider), willFail(gaps.noProvider))
	}
	if lines := gaps.expoElsewhere; len(lines) > 0 {
		rows := "rows"
		if len(lines) == 1 {
			rows = "row"
		}
		app.Warnf("The %s on %s %s an Expo push token under apns or fcm, so %s (device_token_invalid): only Expo delivers to Expo push tokens. "+
			"Set their push_provider cell to expo, or leave it empty and pass no --push-provider, and the command sends them under expo.",
			rows, lineList(lines), hold(len(lines)), willFail(len(lines)))
	}
	if lines := gaps.notExpo; len(lines) > 0 {
		rows := "rows"
		if len(lines) == 1 {
			rows = "row"
		}
		app.Warnf("The %s on %s %s a push token that is not an Expo push token under expo, so %s (device_token_invalid). Import APNs and FCM tokens under apns or fcm.",
			rows, lineList(lines), hold(len(lines)), willFail(len(lines)))
	}
	if gaps.unknownValue > 0 {
		app.Warnf("%s a push_provider other than apns, fcm or expo, or a push_platform other than ios or android, so %s (device_invalid).",
			rowsHave(gaps.unknownValue), willFail(gaps.unknownValue))
	}
	if gaps.noPlatform > 0 {
		app.Warnf("%s an FCM push token but no platform, so %s (device_invalid). Add a push_platform column, or pass --push-platform ios or android; only an Expo push token may go without one.",
			rowsHave(gaps.noPlatform), willFail(gaps.noPlatform))
	}
	if gaps.apnsAndroid > 0 {
		app.Warnf("%s an APNs push token on android, so %s (device_invalid): APNs tokens are ios. Import Android tokens under fcm.",
			rowsHave(gaps.apnsAndroid), willFail(gaps.apnsAndroid))
	}
	if gaps.apnsFields > 0 {
		app.Warnf("%s an APNs push token without a bundle id or an environment, so %s (device_apns_fields_required). Pass --apns-bundle-id and --apns-environment, or add those columns.",
			rowsHave(gaps.apnsFields), willFail(gaps.apnsFields))
	}
	return nil
}

// traitKind is the type of the trait column named trait.
func traitKind(columns []column, trait string) string {
	for _, c := range columns {
		if c.target == "trait" && c.trait == trait {
			return c.kind
		}
	}
	return traitText
}

func rowsHave(count int) string {
	if count == 1 {
		return "1 row has"
	}
	return fmt.Sprintf("%d rows have", count)
}

func willFail(count int) string {
	if count == 1 {
		return "it will fail"
	}
	return "they will fail"
}

// maxImportPages is how many pages of a project's imports are read to find
// the open one. It is almost always the latest; an earlier one is open again
// only when it was retried after later imports ended.
const maxImportPages = 10

// findPersonImports reads the project's latest import and its open one, the
// latest first, a page at a time until it finds an import uploading or
// running, or has read [maxImportPages] pages.
func findPersonImports(ctx context.Context, app *cli.App, projectID string) (latest, open *cli.Object[api.PersonImport], err error) {
	limit := cli.PageSize
	var cursor *string
	for range maxImportPages {
		var page cli.List[api.PersonImport]
		var info api.PageInfo
		err := sendWithRetry(ctx, app, "Reading the project's imports", func() (err error) {
			page, info, err = cli.FetchPage[api.PersonImport](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.PersonImportsList(ctx, projectID, &api.PersonImportsListParams{Cursor: cursor, Limit: &limit})
			})
			return err
		})
		if err != nil {
			return nil, nil, err
		}
		for index := range page.Items {
			found := page.Object(index)
			if latest == nil {
				latest = &found
			}
			if isOpen(found.Value) {
				return latest, &found, nil
			}
		}
		if !info.HasNextPage || info.EndCursor == nil {
			break
		}
		cursor = info.EndCursor
	}
	return latest, nil, nil
}

func isOpen(found api.PersonImport) bool {
	return found.Status == api.PersonImportStatusUploading || found.Status == api.PersonImportStatusRunning
}

func cancelPersonImport(ctx context.Context, app *cli.App, mode cli.OutputMode, input personImport) error {
	if input.open == nil {
		return &cli.UserError{
			Message:  "No import of this project is uploading or running.",
			Hint:     "Start one with '" + importUsage + "'.",
			ExitCode: cli.ExitNotFound,
		}
	}
	id := input.open.Value.Id
	var canceled cli.Object[api.PersonImport]
	err := sendWithRetry(ctx, app, "Canceling the import", func() (err error) {
		canceled, err = cli.Fetch[api.PersonImport](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PersonImportsCancel(ctx, input.projectID, id)
		})
		return err
	})
	if err != nil {
		return err
	}
	return app.PrintItem(mode, canceled, fmt.Sprintf("Canceled import %s: %s. The rows it applied stay.", id, describePersonImport(canceled.Value)))
}

func retryPersonImport(ctx context.Context, app *cli.App, mode cli.OutputMode, input personImport) error {
	if input.latest == nil || input.latest.Value.Status != api.PersonImportStatusFailed {
		status := "none yet"
		if input.latest != nil {
			status = "is " + string(input.latest.Value.Status)
		}
		return cli.Failf("Only a failed import can be retried; this project's latest %s.", status).
			WithHint("'voidhash person import --watch' follows the latest import.")
	}
	id := input.latest.Value.Id
	var retried cli.Object[api.PersonImport]
	err := sendWithRetry(ctx, app, "Retrying the import", func() (err error) {
		retried, err = cli.Fetch[api.PersonImport](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PersonImportsRetry(ctx, input.projectID, id)
		})
		return err
	})
	if err != nil {
		// Its rows are deleted 30 days after it failed.
		return cli.APIError(err, map[string]string{
			"person_import_expired": "Import the file again with '" + importUsage + "'.",
		})
	}
	return finishPersonImport(ctx, app, mode, input, retried, fmt.Sprintf("Started import %s again: it applies the rows it has not.", id))
}

// importPersonFile sends the file's rows to an import of the project, the
// upload left open of the same file or a new one, and concludes it.
func importPersonFile(ctx context.Context, app *cli.App, mode cli.OutputMode, input personImport) error {
	file := input.file
	current, resumed, err := openPersonImport(ctx, app, input)
	if err != nil {
		return err
	}
	from := current.Value.UploadedThroughRow
	if resumed {
		app.Notef("Continuing the upload of %s to import %s after line %d.", file.shown, current.Value.Id, from)
	}
	current, sent, total, err := sendPersonRows(ctx, app, mode, input, current)
	if err != nil {
		return err
	}
	started := fmt.Sprintf("Sent %s of %s to import %s.", plural(total, "row"), file.shown, current.Value.Id)
	if resumed {
		started = fmt.Sprintf("Sent the remaining %d of %s of %s to import %s.", sent, plural(total, "row"), file.shown, current.Value.Id)
	}
	return finishPersonImport(ctx, app, mode, input, current, started)
}

// openPersonImport is the import the file's rows go to: the project's
// upload of the same file, mapped the same way, left open, or a new import.
// It refuses while another upload, or a running import, is open.
func openPersonImport(ctx context.Context, app *cli.App, input personImport) (current cli.Object[api.PersonImport], resumed bool, err error) {
	file := input.file
	for attempt := 0; ; attempt++ {
		if input.open != nil {
			open := *input.open
			sameFile := open.Value.FileFingerprint != nil && *open.Value.FileFingerprint == file.fingerprint
			if open.Value.Status == api.PersonImportStatusRunning {
				// Such as when the answer to concluding this file's upload was lost.
				if sameFile {
					return open, false, cli.Failf("This project's import %s of %s holds the whole file and is running.", open.Value.Id, file.shown).
						WithHint("Follow it with 'voidhash person import --watch'.")
				}
				return open, false, cli.Failf("This project's import %s is still running.", open.Value.Id).
					WithHint("Follow it with 'voidhash person import --watch', and import the file once it ends; or stop it with 'voidhash person import --cancel'.")
			}
			if !sameFile {
				name := "another file"
				if open.Value.FileName != nil {
					name = *open.Value.FileName
				}
				return open, false, cli.Failf("This project's import %s is still uploading %s, a different file from %s.", open.Value.Id, name, file.shown).
					WithHint(continueUpload(open.Value) + ", or cancel it with 'voidhash person import --cancel' and run this again.")
			}
			if input.modeChanged && string(open.Value.Mode) != input.mode {
				return open, false, cli.Usagef("The upload of %s left open imports with --mode %s, not %s.", file.shown, open.Value.Mode, input.mode).
					WithHint(fmt.Sprintf("Continue it with --mode %s, or cancel it with 'voidhash person import --cancel' and run this again.", open.Value.Mode))
			}
			if err := sameMapping(open.Value, input); err != nil {
				return open, false, err
			}
			return open, true, nil
		}
		err = sendWithRetry(ctx, app, "Starting the import", func() (err error) {
			current, err = cli.Fetch[api.PersonImport](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.PersonImportsCreateWithBody(ctx, input.projectID, catalog.JSON, catalog.Body(map[string]any{
					"mode": input.mode, "fileName": file.name, "fileFingerprint": file.fingerprint,
					"mappingFingerprint": mappingFingerprint(input.mode, file.columns, input.push),
				}))
			})
			return err
		})
		// Another run opened one meanwhile, or a start whose answer was lost
		// did: decide again on the import that is open now.
		if cli.APIErrorCode(err) == "person_import_in_progress" && attempt == 0 {
			if input.latest, input.open, err = findPersonImports(ctx, app, input.projectID); err != nil {
				return current, false, err
			}
			if input.open != nil {
				continue
			}
			return current, false, cli.Failf("This project's previous import was still open a moment ago.").WithHint("Run the command again.")
		}
		return current, false, err
	}
}

// sameMapping refuses to continue an upload of the same file that was
// mapped otherwise than this run maps it, so one import never holds rows of
// two mappings. The open import's mode is this run's: a different --mode was
// refused before. The fingerprint does not say which setting differs, so
// neither does the refusal.
func sameMapping(open api.PersonImport, input personImport) error {
	mapping := open.MappingFingerprint
	if mapping != nil && *mapping == mappingFingerprint(string(open.Mode), input.file.columns, input.push) {
		return nil
	}
	var message string
	switch startedBy(open) {
	case "studio":
		message = fmt.Sprintf("This project's import %s is uploading %s from Studio, and only Studio continues it.", open.Id, input.file.shown)
	case "cli":
		message = fmt.Sprintf("This project's import %s is uploading %s with other column, push or mode settings than this command's, or the file changed since.", open.Id, input.file.shown)
	default:
		message = fmt.Sprintf("This project's import %s is uploading %s, started by another program, so this command cannot tell whether it maps the file's columns the same way.", open.Id, input.file.shown)
	}
	return cli.Failf("%s", message).WithHint(continueUpload(open) + ", or cancel it with 'voidhash person import --cancel' and run this again.")
}

// startedBy is the client that started an import, by its mapping
// fingerprint: "studio", "cli", or "" for another program.
func startedBy(found api.PersonImport) string {
	mapping := found.MappingFingerprint
	switch {
	case mapping != nil && strings.HasPrefix(*mapping, "studio:"):
		return "studio"
	case mapping != nil && strings.HasPrefix(*mapping, "cli:"):
		return "cli"
	}
	return ""
}

// continueUpload says how to continue an upload left open, with the client
// that started it, the only one that can.
func continueUpload(found api.PersonImport) string {
	switch startedBy(found) {
	case "studio":
		return "Continue it in Studio by choosing the same file again under Import on the People page"
	case "cli":
		file := "the same file"
		if found.FileName != nil {
			file = "--file " + *found.FileName + ", unchanged,"
		}
		return "Continue it by running the command that started it again, with " + file + " and the same flags"
	}
	return "Continue it with the program that started it"
}

// sendPersonRows reads the file again and sends every row after the lines
// the import holds, a batch at a time, and concludes the import with the
// number of rows of the whole file. A failed request is sent again; when it
// keeps failing, running the same command continues where this one stopped.
func sendPersonRows(ctx context.Context, app *cli.App, mode cli.OutputMode, input personImport, current cli.Object[api.PersonImport]) (_ cli.Object[api.PersonImport], sent, total int, _ error) {
	file := input.file
	handle, err := os.Open(file.path)
	if err != nil {
		return current, 0, 0, cli.Usagef("Cannot read %s: %v.", file.shown, errors.Unwrap(err))
	}
	defer handle.Close()
	importID, from := current.Value.Id, current.Value.UploadedThroughRow
	batch := make([]any, 0, personImportBatch)
	// batchBytes is the size of the rows in batch, as the request's body
	// holds them.
	batchBytes := 0
	// through is the last line read: every line up to it is in batch, was
	// sent, or is left out.
	through, sentThrough := from, from
	stopped := func(err error) error {
		if errors.Is(err, context.Canceled) {
			app.Notef("Stopped after line %d of %s. Run the same command again to continue from there.", sentThrough, file.shown)
			return err
		}
		var userErr *cli.UserError
		if !errors.As(cli.APIError(err, nil), &userErr) {
			return err
		}
		hint := "Run the same command again: it continues where this one stopped."
		switch {
		case cli.APIErrorCode(err) == "person_import_closed":
			// Canceled meanwhile, or concluded by another run of the command.
			hint = "Run the same command again: it imports the file as a new import if this one was canceled, and rows already applied come back unchanged."
		case cli.APIErrorType(err) == "invalid_request" || cli.APIErrorType(err) == "conflict":
			hint += " If it fails the same way, cancel the import with 'voidhash person import --cancel'."
		}
		return &cli.UserError{
			Message:  fmt.Sprintf("Could not send the rows of %s after line %d: %s", file.shown, sentThrough, userErr.Message),
			Hint:     hint,
			ExitCode: userErr.ExitCode,
			Cause:    err,
		}
	}
	flush := func() error {
		if len(batch) == 0 && through <= sentThrough {
			return nil
		}
		body := map[string]any{"rows": batch, "throughRow": through}
		err := sendWithRetry(ctx, app, "Sending rows", func() (err error) {
			current, err = cli.Fetch[api.PersonImport](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.PersonImportsAddRowsWithBody(ctx, input.projectID, importID, catalog.JSON, catalog.Body(body))
			})
			return err
		})
		if err != nil {
			return err
		}
		sent += len(batch)
		sentThrough = through
		batch, batchBytes = batch[:0], 0
		if mode == cli.Human && file.rows > personImportBatch {
			app.Notef("Sent %d of %d rows.", total, file.rows)
		}
		return nil
	}
	misfits := 0
	err = eachPersonLine(handle, file, input.push, func(line personLine) error {
		if line.problem != "" {
			// Unreadable lines were reported when the file was first read.
			if line.line > from {
				if line.problem == rowTooLarge {
					app.Warnf("Left out line %d: it is larger than %d KiB.", line.line, maxRowBytes/1024)
				}
				through = line.line
			}
			return nil
		}
		total++
		if line.line <= from {
			return nil
		}
		for _, trait := range line.misfits {
			if misfits++; misfits <= 10 {
				app.Warnf("Left out %q on line %d: its value is not a %s.", trait, line.line, traitKind(file.columns, trait))
			}
		}
		// A request holds at most personImportBatch rows and maxRequestBytes.
		if len(batch) > 0 && requestOverhead+batchBytes+len(batch)+line.bytes > maxRequestBytes {
			if err := flush(); err != nil {
				return err
			}
		}
		batch = append(batch, line.row)
		batchBytes += line.bytes
		through = line.line
		if len(batch) == personImportBatch {
			return flush()
		}
		return nil
	})
	if misfits > 10 {
		app.Warnf("and %d more values left out for not being of their column's type", misfits-10)
	}
	if err != nil {
		var userErr *cli.UserError
		if errors.As(err, &userErr) && !cli.IsAPIError(err) {
			return current, sent, total, err
		}
		return current, sent, total, stopped(err)
	}
	if err := flush(); err != nil {
		return current, sent, total, stopped(err)
	}
	err = sendWithRetry(ctx, app, "Concluding the import", func() (err error) {
		current, err = cli.Fetch[api.PersonImport](ctx, app, func(c *api.Client) (*http.Response, error) {
			return c.PersonImportsConcludeWithBody(ctx, input.projectID, importID, catalog.JSON, catalog.Body(map[string]any{"rowCount": total}))
		})
		return err
	})
	if cli.APIErrorCode(err) == "person_import_incomplete" {
		return current, sent, total, cli.APIError(err, map[string]string{
			"person_import_incomplete": fmt.Sprintf("The import does not hold every row of %s, so it was not started. Run the same command again to send what is missing; "+
				"if it keeps happening, the file changed during the upload: cancel the import with 'voidhash person import --cancel' and import the file again.", file.shown),
		})
	}
	if err != nil {
		return current, sent, total, stopped(err)
	}
	return current, sent, total, nil
}

// sendWithRetry makes a request, and makes it again when it got no answer,
// was rate limited or failed on the server, waiting longer each time.
// Every request it makes can be repeated safely.
func sendWithRetry(ctx context.Context, app *cli.App, what string, send func() error) error {
	wait := firstSendWait
	for attempt := 1; ; attempt++ {
		err := send()
		status := cli.APIErrorStatus(err)
		retryable := cli.IsAPIError(err) && (status == 0 || status == http.StatusTooManyRequests || status >= 500)
		if !retryable || attempt == sendAttempts {
			return err
		}
		reason := "no answer"
		if status != 0 {
			reason = "HTTP " + strconv.Itoa(status)
		}
		app.Notef("%s failed (%s); trying again in %s.", what, reason, wait)
		if err := app.Sleep(ctx, wait); err != nil {
			return err
		}
		wait *= 2
	}
}

// finishPersonImport prints an import that was started, continued or
// looked up, and follows it to its end with --watch, writing its report
// when asked.
func finishPersonImport(ctx context.Context, app *cli.App, mode cli.OutputMode, input personImport, current cli.Object[api.PersonImport], started string) error {
	progress := func(found api.PersonImport) string { return "  " + describePersonImport(found) }
	if !input.watch {
		lines := []string{started, progress(current.Value)}
		switch current.Value.Status {
		case api.PersonImportStatusRunning:
			lines = append(lines, "It applies the rows in the background. Follow it with 'voidhash person import --watch'.")
		case api.PersonImportStatusUploading:
			lines = append(lines, "Its upload did not finish. "+continueUpload(current.Value)+", or cancel it with 'voidhash person import --cancel'.")
		case api.PersonImportStatusFailed:
			lines = append(lines, "Retry it with 'voidhash person import --retry'.")
		}
		if input.report != "" {
			if err := writePersonReport(ctx, app, input.projectID, current.Value.Id, input.report); err != nil {
				return err
			}
			lines = append(lines, fmt.Sprintf("Wrote the report to %s.", input.report))
		}
		return app.PrintItem(mode, current, strings.Join(lines, "\n"))
	}
	if mode == cli.Human {
		app.Println(cli.PrintableLines(started + "\n" + progress(current.Value)))
	}
	for current.Value.Status == api.PersonImportStatusRunning {
		if err := app.Sleep(ctx, personImportWatchInterval); err != nil {
			return err
		}
		id := current.Value.Id
		var next cli.Object[api.PersonImport]
		err := sendWithRetry(ctx, app, "Reading the import", func() (err error) {
			next, err = cli.Fetch[api.PersonImport](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.PersonImportsGet(ctx, input.projectID, id)
			})
			return err
		})
		if err != nil {
			return err
		}
		if mode == cli.Human && progress(next.Value) != progress(current.Value) {
			app.Println(cli.Printable(progress(next.Value)))
		}
		current = next
	}
	if mode != cli.Human {
		if err := app.PrintItem(mode, current, ""); err != nil {
			return err
		}
	}
	if mode == cli.Human {
		problems, err := personImportProblems(ctx, app, input.projectID, current.Value.Id)
		if err != nil {
			return err
		}
		if len(problems) > 0 {
			app.Println(cli.PrintableLines(strings.Join(problems, "\n")))
		}
	}
	if input.report != "" {
		if err := writePersonReport(ctx, app, input.projectID, current.Value.Id, input.report); err != nil {
			return err
		}
		app.Notef("Wrote the report to %s.", input.report)
	} else if mode == cli.Human && current.Value.Counts.Failed+current.Value.Counts.Warnings > 0 {
		app.Notef("Write every row's outcome to a file with 'voidhash person import --report <path>'.")
	}
	switch current.Value.Status {
	case api.PersonImportStatusFailed:
		message := "The import failed."
		if current.Value.LastError != nil {
			message = "The import failed: " + *current.Value.LastError
		}
		return cli.Failf("%s", message).WithHint("Retry it with 'voidhash person import --retry'; the rows it applied stay.")
	case api.PersonImportStatusCanceled:
		return cli.Failf("The import was canceled.")
	case api.PersonImportStatusUploading:
		return cli.Failf("The import's upload did not finish.").
			WithHint(continueUpload(current.Value) + ", or cancel it with 'voidhash person import --cancel'.")
	}
	return nil
}

// describePersonImport is an import's progress in words.
func describePersonImport(found api.PersonImport) string {
	counts := found.Counts
	if found.Status == api.PersonImportStatusUploading {
		return fmt.Sprintf("uploading: %s received, through line %d", plural(counts.Rows, "row"), found.UploadedThroughRow)
	}
	applied := counts.Created + counts.Updated + counts.Unchanged + counts.Failed
	line := fmt.Sprintf("%s: %d of %d applied", found.Status, applied, counts.Rows)
	var tally []string
	for _, part := range []struct {
		count int
		label string
	}{
		{counts.Created, "created"}, {counts.Updated, "updated"}, {counts.Unchanged, "unchanged"},
		{counts.Failed, "failed"}, {counts.Warnings, "with a warning"},
	} {
		if part.count > 0 {
			tally = append(tally, fmt.Sprintf("%d %s", part.count, part.label))
		}
	}
	if len(tally) > 0 {
		line += " (" + strings.Join(tally, ", ") + ")"
	}
	if found.LastError != nil {
		line += " (last error: " + *found.LastError + ")"
	}
	return line
}

// personImportProblems are the first rows that failed and that carry a
// warning, in file order, with why.
func personImportProblems(ctx context.Context, app *cli.App, projectID, importID string) ([]string, error) {
	const shown = 10
	limit := shown
	failed := api.PersonImportsListRowsParamsOutcomeFailed
	warned := api.PersonImportsListRowsParamsHasWarningTrue
	var rows []api.PersonImportReportRow
	for _, params := range []api.PersonImportsListRowsParams{{Limit: &limit, Outcome: &failed}, {Limit: &limit, HasWarning: &warned}} {
		var page cli.List[api.PersonImportReportRow]
		err := sendWithRetry(ctx, app, "Reading the report", func() (err error) {
			page, _, err = cli.FetchPage[api.PersonImportReportRow](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.PersonImportsListRows(ctx, projectID, importID, &params)
			})
			return err
		})
		if err != nil {
			return nil, err
		}
		rows = append(rows, page.Items...)
	}
	slices.SortFunc(rows, func(a, b api.PersonImportReportRow) int { return a.RowNumber - b.RowNumber })
	var lines []string
	for index, row := range rows {
		if index == shown {
			lines = append(lines, "  …")
			break
		}
		message := string(row.Outcome)
		if row.Message != nil {
			message = *row.Message
		}
		lines = append(lines, fmt.Sprintf("  line %d (%s): %s", row.RowNumber, truncate(row.DistinctId, 40), message))
	}
	return lines, nil
}

func truncate(text string, most int) string {
	if len(text) <= most {
		return text
	}
	return text[:most] + "…"
}

func plural(count int, noun string) string {
	if count == 1 {
		return "1 " + noun
	}
	return fmt.Sprintf("%d %ss", count, noun)
}

// writePersonReport writes an import's report to path as CSV, a page at a
// time: each row's line, distinct id, outcome, reason and message.
func writePersonReport(ctx context.Context, app *cli.App, projectID, importID, path string) error {
	shown := path
	if !filepath.IsAbs(path) {
		path = filepath.Join(app.Dir, path)
	}
	handle, err := os.Create(path)
	if err != nil {
		return cli.Failf("Cannot write %s: %v.", shown, errors.Unwrap(err))
	}
	failed := func(err error) error {
		handle.Close()
		os.Remove(path)
		return err
	}
	writer := csv.NewWriter(handle)
	_ = writer.Write([]string{"line", "distinct_id", "outcome", "reason", "message"})
	limit := cli.PageSize
	var cursor *string
	for {
		var page cli.List[api.PersonImportReportRow]
		var info api.PageInfo
		err := sendWithRetry(ctx, app, "Reading the report", func() (err error) {
			page, info, err = cli.FetchPage[api.PersonImportReportRow](ctx, app, func(c *api.Client) (*http.Response, error) {
				return c.PersonImportsListRows(ctx, projectID, importID, &api.PersonImportsListRowsParams{Cursor: cursor, Limit: &limit})
			})
			return err
		})
		if err != nil {
			return failed(err)
		}
		for _, row := range page.Items {
			reason, message := "", ""
			if row.Reason != nil {
				reason = *row.Reason
			}
			if row.Message != nil {
				message = *row.Message
			}
			_ = writer.Write([]string{
				strconv.Itoa(row.RowNumber), cli.SpreadsheetText(row.DistinctId), string(row.Outcome),
				cli.SpreadsheetText(reason), cli.SpreadsheetText(message),
			})
		}
		if !info.HasNextPage || info.EndCursor == nil {
			break
		}
		cursor = info.EndCursor
	}
	writer.Flush()
	if err := writer.Error(); err != nil {
		return failed(cli.Failf("Cannot write %s: %v.", shown, err))
	}
	if err := handle.Close(); err != nil {
		os.Remove(path)
		return cli.Failf("Cannot write %s: %v.", shown, err)
	}
	return nil
}
