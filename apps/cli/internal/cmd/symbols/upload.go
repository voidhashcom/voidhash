package symbols

import (
	"bytes"
	"context"
	"crypto/sha256"
	"encoding/hex"
	"encoding/json"
	"errors"
	"fmt"
	"net/http"
	"net/url"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/symbols"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

const (
	// A request starts or finishes this many uploads at most.
	batchFiles = 100
	// The files of one request are sent before their addresses expire, so large
	// ones share it with fewer others.
	batchBytes = 64 << 20
	// What the API takes as one file.
	maxTableBytes = 100 << 20
	maxNameLength = 300

	sendTogether  = 6
	sendAttempts  = 3
	checkAttempts = 15
	retryWait     = 2 * time.Second
)

// release is what the flags say the symbols belong to.
type release struct {
	version, build, platform, update string
}

// newUpload creates `voidhash symbols upload`.
func newUpload(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "upload",
		Short: "Upload a build's source maps, dSYMs or R8 mapping.",
		Long: `Upload the symbols of a build, so the stacks of its errors and crashes show your own functions, files and lines. Run it after every release build; running it again sends only what is missing.

Only names, files and line numbers are sent: never your source code, not even when a source map contains it, nor a dSYM's other debug information.

How a stack finds its symbols:
  dSYMs          by the id Xcode gives each build; no flags needed
  R8 mapping     by the id R8 writes into it; pass --app-version and --build for a mapping without one
  React Native   by --app-version and --build, or by --update-id for an over-the-air update
  Web, server    by the script's name when it has a hash in it, by the --app-version your code sets, or by the ids --debug-ids writes

--debug-ids changes the scripts and maps on disk: run it after the build and before you deploy. It adds one line in front of each script, so scripts with an integrity attribute need their hashes computed after it.`,
		Example: `voidhash symbols upload --sourcemaps dist/
voidhash symbols upload --sourcemaps dist/ --debug-ids
voidhash symbols upload --sourcemaps main.jsbundle.map --platform ios --app-version 2.4.0 --build 241
voidhash symbols upload --sourcemaps dist/ --platform android --update-id 5c1e8a2f-7f0b-4f5e-9a53-0d1f4e6b7a89
voidhash symbols upload --dsym build/App.xcarchive
voidhash symbols upload --mapping app/build/outputs/mapping/release/mapping.txt`,
	}
	sourceMaps := cli.AddStringsFlag(cmd, "sourcemaps", "", "A source map, or a `folder` whose source maps to upload")
	dsyms := cli.AddStringsFlag(cmd, "dsym", "", "A dSYM, or a `folder` with dSYMs such as an Xcode archive")
	mappings := cli.AddStringsFlag(cmd, "mapping", "", "The mapping.txt `file` of R8 or ProGuard")
	of := release{}
	cmd.Flags().StringVar(&of.version, "app-version", "", "The app `version` the build is, as its users see it")
	cmd.Flags().StringVar(&of.build, "build", "", "The build `number` of that version")
	platform := cli.AddChoiceFlag(cmd, "platform", "", []string{"ios", "android", "web", "node"}, "", "The platform the source maps are for")
	cmd.Flags().StringVar(&of.update, "update-id", "", "The `id` of the over-the-air update the source maps are for")
	debugIDs := cmd.Flags().Bool("debug-ids", false, "Write an id into each script and its source map first; run it before you deploy")
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		of.platform = *platform
		switch {
		case len(*sourceMaps)+len(*dsyms)+len(*mappings) == 0:
			return cli.Usagef("Nothing to upload.").WithHint("Pass --sourcemaps, --dsym or --mapping.")
		case of.build != "" && of.version == "":
			return cli.Usagef("--build needs --app-version.")
		case of.update != "" && (of.version != "" || of.build != ""):
			return cli.Usagef("--update-id cannot be combined with --app-version or --build.").
				WithHint("An update runs on several versions of the app, and is found by its id alone.")
		case len(*sourceMaps) == 0 && (of.update != "" || of.platform != "" || *debugIDs):
			return cli.Usagef("--platform, --update-id and --debug-ids are for --sourcemaps.")
		}
		target, err := app.ResolveProject(ctx, *project)
		if err != nil {
			return err
		}

		var files []symbols.File
		for _, root := range *sourceMaps {
			found, err := readSourceMaps(ctx, app, root, of, *debugIDs)
			if err != nil {
				return err
			}
			files = append(files, found...)
		}
		for _, root := range *dsyms {
			found, err := symbols.ReadDebugSymbolFiles(root)
			if err != nil {
				return unusable(root, err)
			}
			files = append(files, found...)
		}
		for _, at := range *mappings {
			mapping, err := symbols.ReadMappingFile(at)
			if err != nil {
				return unusable(at, err)
			}
			if mapping.ImageID == "" && of.version == "" {
				return cli.Usagef("%s has no id that stacks could find it by.", at).
					WithHint("Pass --app-version and --build of the app it was built with.")
			}
			files = append(files, *mapping)
		}
		for _, file := range files {
			if len(file.Table) > maxTableBytes {
				return cli.Failf("The symbols of %s take %s, more than the %s one file may have.", file.Path, formatSize(len(file.Table)), formatSize(maxTableBytes))
			}
		}

		uploader := &uploader{app: app, projectID: target.Project.Id}
		for _, batch := range batches(files) {
			if err := uploader.upload(ctx, batch, of); err != nil {
				return err
			}
		}
		if err := uploader.report(mode, target.Label()); err != nil {
			return err
		}
		if *debugIDs && mode == cli.Human {
			app.Notef("The scripts now carry debug ids. Deploy them as they are on disk.")
		}
		return nil
	}
	return cmd
}

func unusable(at string, err error) error {
	return cli.Failf("%s %s.", at, strings.TrimSuffix(err.Error(), "."))
}

// readSourceMaps reads the source maps under root that stacks will be able to
// find.
func readSourceMaps(ctx context.Context, app *cli.App, root string, of release, writeDebugIDs bool) ([]symbols.File, error) {
	scripts, err := symbols.FindSourceMaps(root)
	if err != nil {
		return nil, unusable(root, err)
	}
	var files []symbols.File
	unnamed, unfindable := 0, 0
	for _, script := range scripts {
		if err := ctx.Err(); err != nil {
			return nil, err
		}
		if of.platform != "" && script.Platform != "" && script.Platform != of.platform {
			continue
		}
		file, err := script.Read(writeDebugIDs)
		if err != nil {
			return nil, unusable(script.Map, err)
		}
		if file.ImageID == "" && !file.IsNameUnique && of.version == "" && of.update == "" {
			unfindable++
			continue
		}
		if file.NamesUnknown {
			unnamed++
		}
		files = append(files, *file)
	}
	switch {
	case len(files) == 0 && unfindable > 0:
		return nil, cli.Usagef("No stack could find the source maps in %s: nothing says which build they are from.", root).
			WithHint("Pass --app-version, or --update-id for an over-the-air update. For a website without versions, pass --debug-ids before you deploy it.")
	case len(files) == 0:
		return nil, cli.Failf("%s has no source maps for %s.", root, of.platform)
	case unfindable > 0:
		app.Warnf("Left out %s whose name stays the same in every build. Pass --app-version or --debug-ids to upload them too.", plural(unfindable, "script", "scripts"))
	}
	if unnamed > 0 {
		app.Notef("%s not beside their source maps, so stacks show their files and lines, and may lack function names.", plural(unnamed, "script is", "scripts are"))
	}
	return files, nil
}

// batches splits files into what one request takes.
func batches(files []symbols.File) [][]symbols.File {
	var out [][]symbols.File
	start, size := 0, 0
	for index, file := range files {
		if index > start && (index-start == batchFiles || size+len(file.Table) > batchBytes) {
			out = append(out, files[start:index])
			start, size = index, 0
		}
		size += len(file.Table)
	}
	if start < len(files) {
		out = append(out, files[start:])
	}
	return out
}

func optional(text string) *string {
	if text == "" {
		return nil
	}
	return &text
}

// describe is a file as the API stores it.
func describe(file symbols.File, of release) api.NewSymbolFileJsonEncoding {
	hash := sha256.Sum256(file.Table)
	described := api.NewSymbolFileJsonEncoding{
		Kind:        api.SymbolFileKind(file.Kind),
		Name:        shorten(file.Name),
		ContentHash: hex.EncodeToString(hash[:]),
		SizeBytes:   len(file.Table),
		ImageId:     optional(file.ImageID),
		AppVersion:  optional(of.version),
		AppBuild:    optional(of.build),
	}
	platform := file.Platform
	if file.Kind == symbols.JavaScript {
		described.IsNameUnique = &file.IsNameUnique
		described.UpdateId = optional(of.update)
		if platform == "" {
			platform = of.platform
		}
	}
	if platform != "" {
		value := api.NewSymbolFileJsonEncodingPlatform(platform)
		described.Platform = &value
	}
	return described
}

// shorten leaves out the first folders of a path too long to store; stacks are
// matched by its end.
func shorten(name string) string {
	for len(name) > maxNameLength {
		_, rest, isPath := strings.Cut(name, "/")
		if !isPath {
			return strings.ToValidUTF8(name[len(name)-maxNameLength:], "")
		}
		name = rest
	}
	return name
}

type uploadStarts struct {
	Data []struct {
		SymbolFile json.RawMessage           `json:"symbolFile"`
		Upload     *api.SymbolUploadTransfer `json:"upload"`
	} `json:"data"`
}

type uploadResults struct {
	Data []struct {
		UploadID   string          `json:"uploadId"`
		Status     string          `json:"status"`
		Message    string          `json:"message"`
		SymbolFile json.RawMessage `json:"symbolFile"`
	} `json:"data"`
}

// uploader sends files and keeps what became of them.
type uploader struct {
	app       *cli.App
	projectID string
	stored    cli.List[symbolFile]
	known     int
	refused   []string
}

// upload stores the files of one request. A file that cannot be used does not
// keep the others from being stored.
func (u *uploader) upload(ctx context.Context, files []symbols.File, of release) error {
	body := api.SymbolsCreateUploadsJSONRequestBody{}
	for _, file := range files {
		body.Files = append(body.Files, describe(file, of))
	}
	started, err := cli.Fetch[uploadStarts](ctx, u.app, func(c *api.Client) (*http.Response, error) {
		return c.SymbolsCreateUploads(ctx, u.projectID, body)
	})
	if err != nil {
		return err
	}
	if len(started.Value.Data) != len(files) {
		return cli.Failf("The Voidhash API sent an answer the CLI could not read.")
	}
	type sending struct {
		file     symbols.File
		transfer api.SymbolUploadTransfer
	}
	var sends []sending
	paths := map[string]string{}
	for index, start := range started.Value.Data {
		if start.Upload == nil {
			if err := u.keep(start.SymbolFile); err != nil {
				return err
			}
			u.known++
			continue
		}
		sends = append(sends, sending{files[index], *start.Upload})
		paths[start.Upload.Id] = files[index].Path
	}
	ids, err := cli.Each(ctx, sends, sendTogether, func(ctx context.Context, one sending) (string, error) {
		return one.transfer.Id, u.send(ctx, one.transfer, one.file)
	})
	if err != nil {
		return err
	}
	// Storage may take a moment to show what it was sent, and to have it checked.
	for attempt := 1; len(ids) > 0; attempt++ {
		finished, err := cli.Fetch[uploadResults](ctx, u.app, func(c *api.Client) (*http.Response, error) {
			return c.SymbolsCreate(ctx, u.projectID, api.SymbolsCreateJSONRequestBody{UploadIds: ids})
		})
		if err != nil {
			return err
		}
		ids = nil
		why := ""
		for _, result := range finished.Value.Data {
			switch result.Status {
			case "stored":
				if err := u.keep(result.SymbolFile); err != nil {
					return err
				}
			case "pending":
				ids = append(ids, result.UploadID)
				why = result.Message
			default:
				u.refused = append(u.refused, fmt.Sprintf("%s: %s", paths[result.UploadID], result.Message))
			}
		}
		if len(ids) == 0 {
			return nil
		}
		if attempt == checkAttempts {
			return cli.Failf("%s could not be checked yet. %s", plural(len(ids), "file", "files"), why).
				WithHint("Run it again in a few minutes; it sends only what is missing.")
		}
		if err := u.app.Sleep(ctx, retryWait); err != nil {
			return err
		}
	}
	return nil
}

func (u *uploader) keep(raw json.RawMessage) error {
	var file symbolFile
	if err := json.Unmarshal(raw, &file); err != nil || file.Id == "" {
		return cli.Failf("The Voidhash API sent an answer the CLI could not read.")
	}
	u.stored.Items = append(u.stored.Items, file)
	u.stored.Raw = append(u.stored.Raw, raw)
	return nil
}

// send puts a file into storage. The address is a permission by itself, so it
// stays out of messages, and no credential goes with it.
func (u *uploader) send(ctx context.Context, transfer api.SymbolUploadTransfer, file symbols.File) error {
	for attempt := 1; ; attempt++ {
		request, err := http.NewRequestWithContext(ctx, http.MethodPut, transfer.Url, bytes.NewReader(file.Table))
		if err != nil {
			return cli.Failf("The Voidhash API sent an address for %s that cannot be used.", file.Path)
		}
		for header, value := range transfer.Headers {
			request.Header.Set(header, value)
		}
		var failure *cli.UserError
		response, err := u.app.HTTPClient().Do(request)
		if err != nil {
			if ctx.Err() != nil {
				return ctx.Err()
			}
			var withAddress *url.Error
			if errors.As(err, &withAddress) {
				err = withAddress.Err
			}
			failure = &cli.UserError{Message: fmt.Sprintf("%s could not be sent to storage.", file.Path), Hint: "Check your connection, then run it again.", Cause: err}
		} else {
			response.Body.Close()
			if response.StatusCode >= 200 && response.StatusCode <= 299 {
				return nil
			}
			failure = cli.Failf("Storage refused %s (HTTP %d).", file.Path, response.StatusCode).WithHint("Run it again.")
			if response.StatusCode < 500 && response.StatusCode != http.StatusTooManyRequests {
				return failure
			}
		}
		if attempt == sendAttempts {
			return failure
		}
		if err := u.app.Sleep(ctx, retryWait); err != nil {
			return err
		}
	}
}

// report prints what is stored now, and fails when some of it is not.
func (u *uploader) report(mode cli.OutputMode, project string) error {
	switch mode {
	case cli.JSON:
		if err := u.app.PrintJSON(u.stored); err != nil {
			return err
		}
	case cli.Quiet:
		u.app.PrintIDs(u.stored)
	default:
		if len(u.stored.Items) > 0 {
			cli.PrintTable(u.app, []cli.Column[symbolFile]{
				{Header: "NAME", Cell: func(file symbolFile) string { return file.Name }},
				{Header: "KIND", Cell: func(file symbolFile) string { return kindLabels[file.Kind] }},
				{Header: "FOUND BY", Cell: foundBy},
				{Header: "SIZE", Cell: func(file symbolFile) string { return formatSize(file.SizeBytes) }},
			}, u.stored.Items, "")
			summary := fmt.Sprintf("Uploaded %s to %s.", plural(len(u.stored.Items)-u.known, "file", "files"), project)
			switch {
			case u.known == len(u.stored.Items):
				summary = fmt.Sprintf("Everything was uploaded to %s already.", project)
			case u.known > 0:
				summary += fmt.Sprintf(" %s there already.", plural(u.known, "was", "were"))
			}
			u.app.Println("")
			u.app.Println(cli.Printable(summary))
		}
	}
	if len(u.refused) > 0 {
		return cli.Failf("%s not stored:\n  %s", plural(len(u.refused), "file was", "files were"), strings.Join(u.refused, "\n  "))
	}
	return nil
}
