// Package types holds `voidhash types`: the type files generated from a
// project's products, locations, perks and feature flags, and the
// events it sent.
package types

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"net/http"
	"os"
	"path/filepath"
	"strings"
	"time"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/codegen"
	"github.com/voidhashcom/voidhash/apps/cli/internal/projectconfig"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

const configured = `The files are listed under "types" in voidhash.json, each with its "language" (typescript, swift or kotlin) and "output" path. Without any, one TypeScript declaration file is written to voidhash.gen.d.ts.

A TypeScript file types the Voidhash SDKs the package.json in this directory depends on, @voidhash/react-native, @voidhash/nitro-ui and @voidhash/web, or @voidhash/react-native without any of them.

Every file also lists the app's feature flag keys, leaving archived flags out, and the text values of their variants; a flag or variant added since the file was written is not in it.

The files also type the app's analytics events: the names it sent in the last 90 days, in production or test, and the types of their properties, a property sent as several types taking each of them. TypeScript checks capture() and startTimer() with them; Swift and Kotlin get a function per event in a file beside the type file. An event or property that is not in the file yet is still accepted, unless a TypeScript entry has "events": "strict". "events": "off" leaves events out.`

// New creates `voidhash types`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "types",
		Short: "Generate and check the type files of the app's slugs.",
		Long: `Generate and check the type files of this directory's app: its product, location and perk slugs and its feature flag keys as types of your app's language, so a mistyped one does not compile.

` + configured,
	}
	cmd.AddCommand(newGenerate(app), newCheck(app))
	return cmd
}

// selection is the --language and --output flags both subcommands take.
type selection struct {
	language *string
	output   *string
}

func addSelection(cmd *cobra.Command) selection {
	return selection{
		language: cli.AddChoiceFlag(cmd, "language", "", projectconfig.Languages, "", "Only the files of this language"),
		output:   cmd.Flags().String("output", "", "Use this `path` instead of the configured one; needs --language when several files are configured"),
	}
}

// target is one type file, with where it is on this computer.
type target struct {
	projectconfig.TypeTarget
	path string
}

// targets are the type files a run is about: the configured ones, narrowed
// by --language, with --output replacing the path of the only one left.
func (s selection) targets(app *cli.App, config *projectconfig.Config) ([]target, error) {
	chosen := config.TypeTargets()
	if *s.language != "" {
		var matching []projectconfig.TypeTarget
		for _, candidate := range chosen {
			if candidate.Language == *s.language {
				matching = append(matching, candidate)
			}
		}
		if len(matching) == 0 {
			if *s.output == "" {
				return nil, cli.Usagef("%s lists no %s types.", config.FileBase(), *s.language).
					WithHint(fmt.Sprintf(`Add {"language": "%s", "output": "<path>"} to the "types" of %s, or pass --output <path>.`, *s.language, projectconfig.FileName))
			}
			matching = []projectconfig.TypeTarget{{Language: *s.language}}
		}
		chosen = matching
	}
	if *s.output != "" {
		if len(chosen) != 1 {
			return nil, cli.Usagef("--output names one file, but %d type files are selected.", len(chosen)).
				WithHint("Pass --language too, to choose which one it is.")
		}
		chosen[0].Output = *s.output
	}
	resolved := make([]target, len(chosen))
	for index, candidate := range chosen {
		path := candidate.Output
		if !filepath.IsAbs(path) {
			path = filepath.Join(app.Dir, path)
		}
		resolved[index] = target{TypeTarget: candidate, path: path}
	}
	return resolved, nil
}

// projectHere is the project this directory's configuration names. The
// type files belong to the app in this directory, so a link or a default
// project does not stand in for the configuration.
func projectHere(ctx context.Context, app *cli.App) (*projectconfig.Config, api.SessionProjectJsonEncoding, error) {
	var none api.SessionProjectJsonEncoding
	config, found, err := app.DirectoryConfig()
	if err != nil {
		return nil, none, err
	}
	if !found {
		return nil, none, cli.Failf("This directory has no %s, which names the app its types are generated from.", projectconfig.FileName).
			WithHint("Run 'voidhash init' here to create one.")
	}
	session, err := app.Session(ctx)
	if err != nil {
		return nil, none, err
	}
	_, project, err := cli.ProjectNamedBy(config, session)
	if err != nil {
		return nil, none, err
	}
	return config, *project, nil
}

// projectSchema is the part of the API's schema answer the types are made
// from.
type projectSchema struct {
	Version  string `json:"version"`
	Products []struct {
		Slug string `json:"slug"`
		Type string `json:"type"`
	} `json:"products"`
	Locations []struct {
		Slug      string `json:"slug"`
		Interface struct {
			Revision int `json:"revision"`
			Inputs   []struct {
				Name    string `json:"name"`
				Type    string `json:"type"`
				Default any    `json:"default"`
			} `json:"inputs"`
			Outputs []struct {
				Name    string `json:"name"`
				Type    string `json:"type"`
				Default any    `json:"default"`
			} `json:"outputs"`
			Outcomes []struct {
				Name string `json:"name"`
			} `json:"outcomes"`
			Actions []struct {
				Name  string           `json:"name"`
				Args  []interfaceField `json:"args"`
				Reply []interfaceField `json:"reply"`
			} `json:"actions"`
		} `json:"interface"`
	} `json:"locations"`
	Perks []struct {
		Slug string `json:"slug"`
	} `json:"perks"`
	NativeComponents []struct {
		Name    string `json:"name"`
		ID      string `json:"id"`
		Version string `json:"version"`
		Props   []struct {
			Key        string     `json:"key"`
			Type       nativeType `json:"type"`
			IsWritable bool       `json:"isWritable"`
		} `json:"props"`
		Events []struct {
			Key     string `json:"key"`
			Payload []struct {
				Key  string     `json:"key"`
				Type nativeType `json:"type"`
			} `json:"payload"`
		} `json:"events"`
		Flows []struct {
			Slug string `json:"slug"`
			Name string `json:"name"`
		} `json:"flows"`
	} `json:"nativeComponents"`
}

// nativeType is the type of a native component's value as the schema
// writes it.
type nativeType struct {
	Kind    string      `json:"kind"`
	Options []string    `json:"options"`
	Of      *nativeType `json:"of"`
}

func (declared nativeType) codegen() codegen.NativeType {
	converted := codegen.NativeType{Kind: declared.Kind, Options: declared.Options}
	if declared.Of != nil {
		of := declared.Of.codegen()
		converted.Of = &of
	}
	return converted
}

// Fetch reads what the type files are made from: the project's schema and
// its version, and its feature flags, which cost a request per text flag.
func Fetch(ctx context.Context, app *cli.App, projectID string) (codegen.Schema, string, error) {
	schema, version, err := fetchSchema(ctx, app, projectID)
	if err != nil {
		return schema, version, err
	}
	flags, err := fetchFlags(ctx, app, projectID)
	if err != nil {
		return schema, version, err
	}
	return schema.WithFlags(flags), version, nil
}

func fetchSchema(ctx context.Context, app *cli.App, projectID string) (codegen.Schema, string, error) {
	fetched, err := cli.Fetch[projectSchema](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.SchemaGet(ctx, projectID, nil)
	})
	if err != nil {
		return codegen.Schema{}, "", err
	}
	var products, locations, perks []string
	productTypes := map[string]string{}
	for _, product := range fetched.Value.Products {
		products = append(products, product.Slug)
		productTypes[product.Slug] = product.Type
	}
	var flows []codegen.Flow
	for _, location := range fetched.Value.Locations {
		locations = append(locations, location.Slug)
		declared := location.Interface
		flow := codegen.Flow{Slug: location.Slug, Revision: declared.Revision}
		for _, input := range declared.Inputs {
			flow.Inputs = append(flow.Inputs, codegen.FlowField{Name: input.Name, Type: input.Type, Default: input.Default})
		}
		for _, output := range declared.Outputs {
			flow.Outputs = append(flow.Outputs, codegen.FlowField{Name: output.Name, Type: output.Type, Default: output.Default})
		}
		for _, outcome := range declared.Outcomes {
			flow.Outcomes = append(flow.Outcomes, outcome.Name)
		}
		for _, action := range declared.Actions {
			flow.Actions = append(flow.Actions, codegen.FlowAction{Name: action.Name, Args: fields(action.Args), Reply: fields(action.Reply)})
		}
		flows = append(flows, flow)
	}
	for _, perk := range fetched.Value.Perks {
		perks = append(perks, perk.Slug)
	}
	var natives []codegen.NativeComponent
	for _, declared := range fetched.Value.NativeComponents {
		if declared.Flows == nil {
			return codegen.Schema{}, "", cli.Failf("The schema for native component %q is missing its flows.", declared.Name)
		}
		native := codegen.NativeComponent{Name: declared.Name, ID: declared.ID, Version: declared.Version}
		for _, prop := range declared.Props {
			native.Props = append(native.Props, codegen.NativeProp{Key: prop.Key, Type: prop.Type.codegen(), Writable: prop.IsWritable})
		}
		for _, event := range declared.Events {
			converted := codegen.NativeEvent{Key: event.Key}
			for _, field := range event.Payload {
				converted.Payload = append(converted.Payload, codegen.NativeField{Key: field.Key, Type: field.Type.codegen()})
			}
			native.Events = append(native.Events, converted)
		}
		for _, flow := range declared.Flows {
			native.Flows = append(native.Flows, codegen.NativeFlow{Slug: flow.Slug, Name: flow.Name})
		}
		natives = append(natives, native)
	}
	schema := codegen.NewSchema(products, locations, perks).WithFlows(flows).WithProductTypes(productTypes).WithNativeComponents(natives)
	return schema, fetched.Value.Version, nil
}

// fetchFlags reads the project's flags apps receive (archived ones left
// out), each with the text values its variants hold. Only string and json
// flags can hold text, so only their variants are read.
func fetchFlags(ctx context.Context, app *cli.App, projectID string) ([]codegen.Flag, error) {
	notArchived := api.FeatureFlagsListParamsIsArchivedFalse
	listed, err := cli.ListAll[api.FeatureFlagJsonEncoding](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.FeatureFlagsList(ctx, projectID, &api.FeatureFlagsListParams{Cursor: page.Cursor, Limit: page.Limit, IsArchived: &notArchived})
	})
	if err != nil {
		return nil, err
	}
	flags := make([]codegen.Flag, 0, len(listed.Items))
	for _, flag := range listed.Items {
		found := codegen.Flag{Key: flag.Key}
		if flag.Type == api.FeatureFlagTypeString || flag.Type == api.FeatureFlagTypeJson {
			variants, err := cli.ListAll[api.FeatureFlagVariantJsonEncoding](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
				return c.FeatureFlagsListVariants(ctx, projectID, flag.Id, &api.FeatureFlagsListVariantsParams{Cursor: page.Cursor, Limit: page.Limit})
			})
			if err != nil {
				return nil, err
			}
			for _, variant := range variants.Items {
				if text, ok := variant.Value.(string); ok {
					found.Values = append(found.Values, text)
				}
			}
		}
		flags = append(flags, found)
	}
	return flags, nil
}

// flagsPollInterval is how often --watch reads the flags at most. The
// project's version does not cover them, and reading them costs a request
// per text flag, so they are read less often than the version.
const flagsPollInterval = 30 * time.Second

// sdkPackages are the Voidhash SDKs the app in this directory depends on,
// read from its package.json.
func sdkPackages(app *cli.App) []string {
	manifest, err := os.ReadFile(filepath.Join(app.Dir, "package.json"))
	if err != nil {
		return codegen.SDKPackages(nil)
	}
	return codegen.SDKPackages(manifest)
}

// fingerprint is what the files say that the project's version does not
// cover, its flags and events, to notice a change.
func fingerprint(schema codegen.Schema) string {
	encoded, _ := json.Marshal([]any{schema.Flags, schema.Events})
	return string(encoded)
}

// interfaceField is an argument or a reply field of an app action.
type interfaceField struct {
	Name string `json:"name"`
	Type string `json:"type"`
}

func fields(declared []interfaceField) []codegen.FlowField {
	converted := make([]codegen.FlowField, len(declared))
	for index, field := range declared {
		converted[index] = codegen.FlowField{Name: field.Name, Type: field.Type}
	}
	return converted
}

func fetchVersion(ctx context.Context, app *cli.App, projectID string) (string, error) {
	fetched, err := cli.Fetch[api.SchemaVersionJsonEncoding](ctx, app, func(c *api.Client) (*http.Response, error) {
		return c.SchemaGetVersion(ctx, projectID, nil)
	})
	return fetched.Value.Version, err
}

// short is a version cut to what tells two apart at a glance.
func short(version string) string {
	const length = len("sha256:") + 12
	if len(version) <= length {
		return version
	}
	return version[:length] + "…"
}

// generate reads the schema and the flags, and writes every target, returning what they were made from.
func generate(ctx context.Context, app *cli.App, projectID string, targets []target) (codegen.Schema, string, error) {
	schema, version, err := Fetch(ctx, app, projectID)
	if err != nil {
		return schema, "", err
	}
	if schema, err = withEvents(ctx, app, projectID, schema, targets); err != nil {
		return schema, "", err
	}
	return schema, version, write(app, schema, version, targets)
}

// bindsNatives reports whether any of the files is one whose language gets
// bindings for the project's native components: Swift or Kotlin.
func bindsNatives(targets []target) bool {
	for _, file := range targets {
		if file.Language == codegen.Swift || file.Language == codegen.Kotlin {
			return true
		}
	}
	return false
}

// nativeConflict is the error of flows using one native component name
// at different versions, which no single view can serve.
func nativeConflict(schema codegen.Schema) error {
	conflicts := codegen.NativeConflicts(schema)
	if len(conflicts) == 0 {
		return nil
	}
	var described []string
	for _, conflict := range conflicts {
		var versions []string
		for _, version := range conflict.Versions {
			var flows []string
			for _, flow := range version.Flows {
				flows = append(flows, fmt.Sprintf("%q (%s)", flow.Name, flow.Slug))
			}
			versions = append(versions, fmt.Sprintf("version %s in %s", version.Version, strings.Join(flows, ", ")))
		}
		described = append(described, fmt.Sprintf("The native component %q has %s; one view cannot serve both.", conflict.Name, strings.Join(versions, " and ")))
	}
	return cli.Failf("%s", strings.Join(described, "\n")).
		WithHint("Make the component's properties and events the same in each flow and deploy it, or give one of them another native name.")
}

// noteUntypedNatives says that TypeScript files type no native components,
// when the project has some and no file of another language is configured.
func noteUntypedNatives(app *cli.App, schema codegen.Schema, targets []target) {
	if len(schema.NativeComponents) > 0 && !bindsNatives(targets) {
		app.Notef("The app's flows have components the app can render with its own views. Swift and Kotlin files get bindings for them; TypeScript files do not, since React Native apps cannot provide such views yet.")
	}
}

// write writes every target from schema.
func write(app *cli.App, schema codegen.Schema, version string, targets []target) error {
	if bindsNatives(targets) {
		if err := nativeConflict(schema); err != nil {
			return err
		}
	}
	packages := sdkPackages(app)
	for _, file := range targets {
		emitter, ok := codegen.For(file.Language)
		if !ok {
			return cli.Failf("This version of the CLI writes no %s types.", file.Language)
		}
		options := codegen.Options{
			Version:   version,
			FetchedAt: app.Now(),
			// As configured, not where this checkout happens to be: a Kotlin
			// file's package follows from it.
			Output:   file.Output,
			Package:  file.Package,
			Packages: packages,
			Events:   file.Events,
		}
		content := emitter.Emit(schema, options)
		if err := os.MkdirAll(filepath.Dir(file.path), 0o755); err != nil {
			return cli.Failf("Could not create the directory of %s: %s.", file.Output, pathProblem(err))
		}
		if err := os.WriteFile(file.path, []byte(content), 0o644); err != nil {
			return cli.Failf("Could not write %s: %s.", file.Output, pathProblem(err))
		}
		app.Printf("Wrote %s (%s, version %s)\n", file.Output, file.Language, short(version))
		// What the type file's format cannot hold goes in files beside it.
		var companions []func(codegen.Schema, codegen.Options) (codegen.Companion, bool)
		if emitter, ok := emitter.(codegen.WithCompanion); ok {
			companions = append(companions, emitter.Companion)
		}
		if emitter, ok := emitter.(codegen.WithEvents); ok {
			companions = append(companions, emitter.EventsCompanion)
		}
		for _, emit := range companions {
			companion, needed := emit(schema, options)
			beside := filepath.Join(filepath.Dir(file.path), filepath.Base(companion.Output))
			if !needed {
				// A file this command wrote for what the project no longer has
				// would keep compiling against it.
				if companion.Output != "" {
					if content, err := os.ReadFile(beside); err == nil && codegen.IsGenerated(string(content)) {
						if err := os.Remove(beside); err != nil {
							return cli.Failf("Could not remove %s: %s.", companion.Output, pathProblem(err))
						}
						app.Printf("Removed %s, which the app no longer needs\n", companion.Output)
					}
				}
				continue
			}
			if err := os.WriteFile(beside, []byte(companion.Content), 0o644); err != nil {
				return cli.Failf("Could not write %s: %s.", companion.Output, pathProblem(err))
			}
			app.Printf("Wrote %s (%s, version %s)\n", companion.Output, file.Language, short(version))
		}
	}
	return nil
}

// pathProblem is a file error without the path the message already names.
func pathProblem(err error) string {
	var pathErr *os.PathError
	if errors.As(err, &pathErr) {
		return pathErr.Err.Error()
	}
	return err.Error()
}

// newGenerate creates `voidhash types generate [--watch]`.
func newGenerate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "generate",
		Short: "Write the type files from the app as it is now.",
		Long: `Write the type files of this directory's app from its products, locations, perks, feature flags and analytics events as they are now.

` + configured + `

With --watch the command keeps running: it asks the server for the app's version every --poll-interval-ms and writes the files again when it changed. The version does not cover feature flags, so it reads them every 30 seconds at most, and the analytics events every 2 minutes, and writes the files again when they changed. The React Native Metro plugin runs it this way next to the dev server.`,
		Example: `voidhash types generate
voidhash types generate --watch
voidhash types generate --language swift --output App/VoidhashTypes.swift`,
	}
	watch := cmd.Flags().Bool("watch", false, "Keep running, and write the files again when the app changes")
	pollIntervalMs := cmd.Flags().Int("poll-interval-ms", 5000, "How often --watch asks the server, in `milliseconds` (default: 5000)")
	chosen := addSelection(cmd)

	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		if *pollIntervalMs <= 0 {
			return cli.Usagef("--poll-interval-ms must be more than 0, got %d.", *pollIntervalMs)
		}
		config, project, err := projectHere(ctx, app)
		if err != nil {
			return err
		}
		targets, err := chosen.targets(app, config)
		if err != nil {
			return err
		}
		schema, version, err := generate(ctx, app, project.Id, targets)
		if err != nil {
			return err
		}
		noteUntypedNatives(app, schema, targets)
		if !*watch {
			return nil
		}
		interval := time.Duration(*pollIntervalMs) * time.Millisecond
		// The version covers neither flags nor events, so every few polls read them too.
		isDue := func(polls int, every time.Duration) bool {
			return polls%max(1, int((every+interval-1)/interval)) == 0
		}
		polls := 0
		app.Notef("Watching %s/%s for changes every %s. Press Ctrl+C to stop.", config.Team, config.Project, interval)
		// A server that stays unreachable says so once, not on every poll.
		lastWarning := ""
		warn := func(what string, err error) {
			message := what + ": " + problem(err)
			if message != lastWarning {
				app.Warnf("%s", message)
				lastWarning = message
			}
		}
		for {
			if err := app.Sleep(ctx, interval); err != nil {
				return err
			}
			latest, err := fetchVersion(ctx, app, project.Id)
			if ctx.Err() != nil {
				return ctx.Err()
			}
			if err != nil {
				warn("Could not ask for the app's version; trying again", err)
				continue
			}
			polls++
			readsFlags := isDue(polls, flagsPollInterval)
			readsEvents := schema.Events != nil && isDue(polls, eventsPollInterval)
			if latest == version && !readsFlags && !readsEvents {
				lastWarning = ""
				continue
			}
			var written codegen.Schema
			if latest == version {
				// Only the flags or events may have changed: read them, and
				// write the files when they did.
				read, writtenVersion, err := Fetch(ctx, app, project.Id)
				if err == nil {
					if readsEvents {
						read, err = withEvents(ctx, app, project.Id, read, targets)
					} else {
						read.Events = schema.Events
					}
				}
				if ctx.Err() != nil {
					return ctx.Err()
				}
				if err != nil {
					warn("Could not read the app's flags and events; trying again", err)
					continue
				}
				if fingerprint(read) == fingerprint(schema) {
					lastWarning = ""
					continue
				}
				app.Notef("The app's feature flags or events changed; writing the types again.")
				if err := write(app, read, writtenVersion, targets); err != nil {
					warn("Could not write the types; trying again", err)
					continue
				}
				written, latest = read, writtenVersion
			} else {
				app.Notef("The app changed; writing the types again.")
				read, writtenVersion, err := generate(ctx, app, project.Id, targets)
				if ctx.Err() != nil {
					return ctx.Err()
				}
				if err != nil {
					warn("Could not write the types; trying again", err)
					continue
				}
				written, latest = read, writtenVersion
			}
			schema, version, lastWarning = written, latest, ""
		}
	}
	return cmd
}

// problem is an error as one line of a warning.
func problem(err error) string {
	var described *cli.UserError
	if errors.As(cli.APIError(err, nil), &described) {
		return strings.TrimSuffix(strings.SplitN(described.Message, "\n", 2)[0], ".")
	}
	return "the API did not answer"
}

// staleness says what is wrong with the generated file at path for a
// project at version current; empty when nothing is.
func staleness(path, current string) string {
	content, err := os.ReadFile(path)
	if err != nil {
		if !os.IsNotExist(err) {
			return "could not be read: " + pathProblem(err)
		}
		return "is missing"
	}
	local, ok := codegen.ReadVersion(string(content))
	if !ok {
		return "has no @voidhash:version line, so it was not generated or was edited"
	}
	if local != current {
		return fmt.Sprintf("is stale: generated from %s, the app is at %s", local, current)
	}
	return ""
}

// newCheck creates `voidhash types check`.
func newCheck(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "check",
		Short: "Fail when a type file is behind the app.",
		Long: `Check that every type file of this directory was generated from the app as it is now, by the version each file carries in its header. Exits with 1 when a file is stale, missing or carries no version, so a build can stop before shipping slugs that no longer exist.

A file is also stale when production received an analytics event it does not list. New properties of a listed event do not make it stale, nor does an event the app stopped sending; one only the test environment received is reported without failing.

` + configured,
		Example: `voidhash types check
voidhash types check --language kotlin`,
	}
	chosen := addSelection(cmd)

	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		config, project, err := projectHere(ctx, app)
		if err != nil {
			return err
		}
		targets, err := chosen.targets(app, config)
		if err != nil {
			return err
		}
		// Native bindings need the schema itself: which components it has,
		// and whether flows disagree on one.
		var schema codegen.Schema
		var current string
		if bindsNatives(targets) {
			schema, current, err = fetchSchema(ctx, app, project.Id)
			if err == nil {
				err = nativeConflict(schema)
			}
		} else {
			current, err = fetchVersion(ctx, app, project.Id)
		}
		if err != nil {
			return err
		}

		var received api.SchemaEventsJsonEncoding
		if typesEvents(targets) {
			received, err = fetchEvents(ctx, app, project.Id)
			if areEventsWithheld(err) {
				app.Notef("The app's analytics events were not checked: they need permission to read its analytics.")
			} else if err != nil {
				return err
			}
		}

		style := app.Style()
		checked, behind := 0, 0
		report := func(output, verdict string) {
			checked++
			if verdict == "" {
				app.Printf("%s %s is up to date (version %s)\n", style.Green("✓"), output, short(current))
				return
			}
			behind++
			app.Printf("%s %s %s\n", style.Red("✗"), output, verdict)
		}
		for _, file := range targets {
			verdict := staleness(file.path, current)
			if file.Language != codegen.Swift && file.Language != codegen.Kotlin {
				if verdict == "" {
					verdict = eventsVerdict(app, file, received)
				}
				report(file.Output, verdict)
				continue
			}
			report(file.Output, verdict)
			emitter, _ := codegen.For(file.Language)
			companion, needed := emitter.(codegen.WithCompanion).Companion(schema, codegen.Options{Output: file.Output, Package: file.Package})
			beside := filepath.Join(filepath.Dir(file.path), filepath.Base(companion.Output))
			if needed {
				report(companion.Output, staleness(beside, current))
			} else if content, err := os.ReadFile(beside); err == nil && codegen.IsGenerated(string(content)) {
				report(companion.Output, "is stale: the app has no native components now")
			}
			verdict = eventsVerdict(app, file, received)
			if _, listed := listedEvents(file); listed && file.Events != codegen.EventsOff {
				_, output := eventsFile(file)
				report(output, verdict)
			}
		}
		if behind == 0 {
			return nil
		}
		message := "The type file is not up to date with the app."
		if checked > 1 {
			message = fmt.Sprintf("%d of %d type files are not up to date with the app.", behind, checked)
		}
		return cli.Failf("%s", message).WithHint("Run 'voidhash types generate', then commit the files it wrote.")
	}
	return cmd
}
