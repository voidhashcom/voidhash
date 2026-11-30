package ads

import (
	"context"
	"errors"
	"fmt"
	"path/filepath"
	"slices"
	"strings"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
)

// newAd creates `voidhash ads ad`.
func newAd(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "ad",
		Short: "Create ads from image files, and change ads.",
		Long:  "Create ads from image files, a creative or a Page post, and change ads. 'voidhash ads campaigns <campaign>' shows a campaign's.",
	}
	cmd.AddCommand(newAdCreate(app), newAdEdit(app), newPause(app, adLevel), newResume(app, adLevel),
		newDuplicate(app, adLevel), newArchive(app, adLevel), newDelete(app, adLevel))
	return cmd
}

const adCreateUsage = "voidhash ads ad create <images> --ad-group <ad-group> --text <text> --headline <headline> --link <address>"

func newAdCreate(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create",
		Short: "Create ads in an ad group, one for each image, paused.",
		Long: `Create ads in an ad group, one for each image file, paused unless --status on says otherwise, which asks first. They share the texts, headlines, button and link, and each is named after its file unless --name names it. With --creative or --post, one ad shows what exists already.

An ad is not created when the ad group has one with its name, so when some could not be created, running the same command again creates only those.

Every file is checked before anything is uploaded. Uploading takes a person signed in with 'voidhash login'.`,
		Example: `voidhash ads ad create
voidhash ads ad create summer-*.png --ad-group "Czechia broad" --text "Train at home, 10 minutes a day." --headline "Start today" --button sign-up --link https://example.app/start
voidhash ads ad create hero.jpg --name "Hero, June" --ad-group 120210000000000001 --text "First" --text "Second" --headline "Start today" --link https://example.app/start
voidhash ads ad create --name "Best seller" --creative 120210000000000004 --ad-group "Czechia broad"
voidhash ads ad create --name "Launch post" --post 104857600000001_122100000000001 --ad-group "Czechia broad"`,
	}
	cli.SetArgs(cmd, cli.Arg{Name: "images", Help: "JPEG or PNG files of up to 30 MB, one ad for each", Optional: true, Variadic: true})
	adGroupFlag := cmd.Flags().String("ad-group", "", "The ad group to create them in: its name or id")
	names := cli.AddStringsFlag(cmd, "name", "", "The ad's name, instead of its file's; with several images, one for each, in order")
	creative := addCreativeFlags(cmd)
	status := addStatusFlag(cmd)
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	yes := addSpendingYesFlag(cmd)

	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		paths := slices.Clone(args)
		shown, err := creative.shown(cmd, paths)
		if err != nil {
			return err
		}
		if shown == nil && len(paths) == 0 {
			path, err := app.RequireText(ctx, "", cli.TextPrompt{What: "the images", Message: "Image file (a JPEG or PNG)", Usage: adCreateUsage})
			if err != nil {
				return err
			}
			// Terminals quote a file dropped on them.
			paths = []string{strings.Trim(path, `'"`)}
		}
		images, err := readImages(app, paths)
		if err != nil {
			return err
		}
		if len(images) > 1 && *creative.video != "" {
			return cli.Usagef("--video is shown by one ad, and %d images make %d.", len(images), len(images)).WithHint("Pass the one image that is its thumbnail.")
		}
		adNames, err := nameAds(images, *names)
		if err != nil {
			return err
		}
		group, err := adGroupLevel.open(ctx, app, *project, *adGroupFlag, adCreateUsage)
		if err != nil {
			return err
		}
		if shown != nil {
			name := ""
			if len(*names) > 0 {
				name = (*names)[0]
			}
			name, err := app.RequireText(ctx, name, cli.TextPrompt{What: "--name", Message: "Ad name", Usage: "voidhash ads ad create --name <name> --ad-group <ad-group> --creative <id>"})
			if err != nil {
				return err
			}
			adNames = []string{name}
		} else if shown, err = creative.build(ctx, cmd, &group.managed, adCreateUsage); err != nil {
			return err
		}

		planned := make([]plannedAd, len(adNames))
		for index, name := range adNames {
			planned[index].name = name
			if len(images) > 0 {
				planned[index].image = &images[index]
			}
		}
		planned, err = withoutExisting(ctx, group, planned)
		if err != nil {
			return err
		}
		if len(planned) > 0 && *status == "on" {
			if err := adGroupLevel.readNow(ctx, group); err != nil {
				return err
			}
			spending, err := adGroupLevel.spending(ctx, group)
			if err != nil {
				return err
			}
			what := "the ad " + planned[0].name
			if len(planned) > 1 {
				what = fmt.Sprintf("%d ads", len(planned))
			}
			question := fmt.Sprintf("Create %s in %s, on?", what, adGroupLevel.the(group.Value))
			if err := confirmSpending(ctx, app, *yes, question, spending); err != nil {
				return err
			}
		}
		made, failed := createAds(ctx, group, planned, shown, *status)
		lines := []string{}
		if len(made) > 0 {
			lines = append(lines, fmt.Sprintf("Created %s in %s, %s:", countAds(len(made)), adGroupLevel.the(group.Value), *status))
			for _, item := range made {
				lines = append(lines, "  "+adLevel.label(item.Value))
			}
			if *status == "paused" && failed == nil {
				lines = append(lines, fmt.Sprintf("Let one spend with 'voidhash ads ad resume %s'.", made[0].Value.ID))
			}
		}
		if err := printList(app, mode, made, strings.Join(lines, "\n")); err != nil {
			return err
		}
		return failed
	}
	return cmd
}

func countAds(count int) string {
	if count == 1 {
		return "1 ad"
	}
	return fmt.Sprintf("%d ads", count)
}

// nameAds are the ads' names: those given, else the files' without their
// extension.
func nameAds(images []image, given []string) ([]string, error) {
	if len(given) > 0 && len(images) > 0 && len(given) != len(images) {
		return nil, cli.Usagef("There are %d images and %d names.", len(images), len(given)).WithHint("Pass --name once for each image, in order, or not at all.")
	}
	if len(given) > 1 && len(images) == 0 {
		return nil, cli.Usagef("One ad is created, and there are %d names.", len(given)).WithHint("Pass --name once.")
	}
	names := make([]string, len(images))
	for index, file := range images {
		base := filepath.Base(file.path)
		names[index] = strings.TrimSuffix(base, filepath.Ext(base))
		if len(given) > 0 {
			names[index] = given[index]
		}
		if slices.Contains(names[:index], names[index]) {
			return nil, cli.Usagef("Two of the ads would be named %s.", names[index]).WithHint("Pass --name once for each image, in order.")
		}
	}
	return names, nil
}

// plannedAd is an ad about to be created, from an image or from what exists.
type plannedAd struct {
	name  string
	image *image
}

// withoutExisting leaves out the ads whose name an ad of the group has, so a
// command that failed halfway can be run again.
func withoutExisting(ctx context.Context, group *target, planned []plannedAd) ([]plannedAd, error) {
	existing, err := adLevel.all(ctx, group.app, group.projectID, objectFilter{adGroupID: group.Value.ID})
	if err != nil {
		return nil, err
	}
	live := existing.Filter(object.isLive).Items
	return slices.DeleteFunc(planned, func(each plannedAd) bool {
		index := slices.IndexFunc(live, func(item object) bool { return item.Name == each.name })
		if index >= 0 {
			group.app.Warnf("%s", cli.Printable(fmt.Sprintf("%s is in the ad group already (%s), so it is not created again. Pass --name to create another.", each.name, live[index].ID)))
		}
		return index >= 0
	}), nil
}

// createAds creates the planned ads one after another. An ad Meta refuses
// does not stop the others; a failure the next ad would meet too does. Each
// create is sent once.
func createAds(ctx context.Context, group *target, planned []plannedAd, creative reports.Body, status string) ([]cli.Object[object], error) {
	app, look := group.app, adGroupLevel.look(group.Value)
	var made []cli.Object[object]
	var failures []string
	var first error
	unknown := false
	for index, each := range planned {
		progress := fmt.Sprintf("Creating %s", each.name)
		if each.image != nil {
			progress = fmt.Sprintf("Uploading %s", filepath.Base(each.image.path))
		}
		if len(planned) > 1 {
			progress += fmt.Sprintf(" (%d of %d)", index+1, len(planned))
		}
		app.Notef("%s", cli.Printable(progress+"…"))
		item, uncertain, err := createAd(ctx, group, each, creative, status, look)
		if err == nil {
			made = append(made, item)
			continue
		}
		if first == nil {
			first = err
		}
		if ctx.Err() != nil {
			return made, ctx.Err()
		}
		unknown = unknown || uncertain
		failures = append(failures, "  "+each.name+": "+failureLine(err))
		if uncertain || !isAdsOwn(err) {
			for _, rest := range planned[index+1:] {
				failures = append(failures, "  "+rest.name+": not tried.")
			}
			break
		}
	}
	if first == nil || len(planned) == 1 {
		return made, first
	}
	hint := "Running the same command again creates only those: ads the ad group has by name are left out."
	if unknown {
		hint = fmt.Sprintf("%s '%s' shows what exists.", sameCommand, look)
	}
	if shown := explained(first); !unknown && shown != nil && shown.Hint != "" {
		hint = shown.Hint + "\n" + hint
	}
	return made, &cli.UserError{
		Message: fmt.Sprintf("%d of %s could not be created:\n%s", len(failures), countAds(len(planned)), strings.Join(failures, "\n")),
		Hint:    hint,
		Cause:   first,
	}
}

// createAd uploads the ad's image and creates it. uncertain says the create
// was sent and may have been made.
func createAd(ctx context.Context, group *target, planned plannedAd, creative reports.Body, status, look string) (item cli.Object[object], uncertain bool, err error) {
	shows := reports.Body{}
	for key, value := range creative {
		shows[key] = value
	}
	if planned.image != nil {
		hash, err := group.register(ctx, *planned.image)
		if err != nil {
			return item, false, err
		}
		shows["imageHash"] = hash
	}
	body := reports.Body{"adGroupId": group.Value.ID, "name": planned.name, "status": status, "creative": shows}
	var failure error
	item, err = adLevel.newObject(ctx, &group.managed, "the ad "+planned.name, look, body)
	if err != nil {
		failure = err
		var shown *cli.UserError
		if errors.As(err, &shown) && shown.Cause != nil {
			failure = shown.Cause
		}
	}
	return item, err != nil && mayExist(failure), err
}

// isAdsOwn reports whether a failure is about one ad, so the next may work.
func isAdsOwn(err error) bool {
	switch cli.APIErrorCode(err) {
	case "ad_platform_rejected", "invalid_ad_request", "invalid_file", "upload_incomplete":
		return true
	}
	return false
}

// failureLine is why one of several ads was not created; what to do about it
// is said once for all of them.
func failureLine(err error) string {
	if shown := explained(err); shown != nil {
		return shown.Message
	}
	return err.Error()
}

// explained is a failure as the person reads it, with the next step the
// command gave it; nil when it has neither.
func explained(err error) *cli.UserError {
	var shown *cli.UserError
	if !errors.As(err, &shown) {
		errors.As(cli.APIError(err, nil), &shown)
	}
	return shown
}

func newAdEdit(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "edit",
		Short: "Rename an ad, or replace what it shows.",
		Long:  `Rename an ad, or replace what it shows: a new creative from --image with its texts and link, --creative or --post. Meta reviews the ad again when what it shows changes. A new creative takes everything it shows, texts included; on a terminal you are asked for what is missing.`,
		Example: `voidhash ads ad edit summer-hero --name "Hero, June"
voidhash ads ad edit summer-hero --image hero-2.png --text "Train at home, 10 minutes a day." --headline "Start today" --link https://example.app/start
voidhash ads ad edit 120210000000000003 --creative 120210000000000004`,
	}
	cli.SetArgs(cmd, adLevel.arg())
	name := cmd.Flags().String("name", "", "Its new name")
	imagePath := cmd.Flags().String("image", "", "Show this image `file` instead, a JPEG or PNG of up to 30 MB")
	creative := addCreativeFlags(cmd)
	project := cli.AddProjectFlag(cmd)
	output := cli.AddOutputFlags(cmd)
	cmd.RunE = func(cmd *cobra.Command, args []string) error {
		ctx := cmd.Context()
		mode, err := output.Mode()
		if err != nil {
			return err
		}
		const usage = "voidhash ads ad edit <ad> --image <file> --text <text> --headline <headline> --link <address>"
		var paths []string
		if *imagePath != "" {
			paths = []string{*imagePath}
		}
		shows, err := creative.shown(cmd, paths)
		if err != nil {
			return err
		}
		isNew := creative.isNew(cmd) || len(paths) > 0
		if *name == "" && shows == nil && !isNew {
			return cli.Usagef("Nothing to change.").WithHint("See 'voidhash ads ad edit --help' for what it can change.")
		}
		if isNew && len(paths) == 0 {
			path, err := app.RequireText(ctx, "", cli.TextPrompt{What: "--image", Message: "Image file (a JPEG or PNG)", Usage: usage})
			if err != nil {
				return err
			}
			paths = []string{strings.Trim(path, `'"`)}
		}
		images, err := readImages(app, paths)
		if err != nil {
			return err
		}
		t, err := adLevel.open(ctx, app, *project, cli.ArgAt(args, 0), adLevel.usage("edit"))
		if err != nil {
			return err
		}
		body := reports.Body{}.Text("name", *name)
		if isNew {
			if shows, err = creative.build(ctx, cmd, &t.managed, usage); err != nil {
				return err
			}
			app.Notef("%s", cli.Printable("Uploading "+filepath.Base(images[0].path)+"…"))
			if shows["imageHash"], err = t.register(ctx, images[0]); err != nil {
				return err
			}
		}
		if shows != nil {
			body["creative"] = shows
		}
		changed, err := adLevel.change(ctx, t, body)
		if err != nil {
			return err
		}
		human := fmt.Sprintf("Changed %s.", adLevel.the(changed.Value))
		if shows != nil {
			human += " Meta reviews what it shows now before it delivers again."
		}
		return app.PrintItem(mode, changed, human)
	}
	return cmd
}
