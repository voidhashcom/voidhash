package ads

import (
	"bytes"
	"context"
	"errors"
	"fmt"
	"io"
	"net/http"
	"net/url"
	"os"
	"path/filepath"
	"strings"
	"time"

	"github.com/spf13/cobra"

	reports "github.com/voidhashcom/voidhash/apps/cli/internal/analytics"
	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

var buttons = dashed("learn_more", "shop_now", "sign_up", "subscribe", "download", "install_app", "use_app", "get_offer", "order_now",
	"book_now", "contact_us", "apply_now", "buy_now", "play_game", "watch_more", "no_button")

// newCreativeFlags are the flags that only a new creative takes.
var newCreativeFlags = []string{"text", "headline", "description", "button", "link", "display-link", "url-parameters", "page", "instagram", "video", "enhancements"}

// creativeFlags say what an ad shows: an image with texts, a creative of the
// account, or a post of a Page.
type creativeFlags struct {
	texts, headlines, descriptions                                                       *[]string
	button, link, displayLink, urlParameters, page, instagram, video, existing, pagePost *string
	enhancements                                                                         *bool
}

func addCreativeFlags(cmd *cobra.Command) creativeFlags {
	flags := cmd.Flags()
	return creativeFlags{
		texts:         cli.AddStringsFlag(cmd, "text", "", "A primary text, shown above the image; up to 5, and Meta shows what performs best"),
		headlines:     cli.AddStringsFlag(cmd, "headline", "", "A headline; up to 5"),
		descriptions:  cli.AddStringsFlag(cmd, "description", "", "A description below the headline; up to 5"),
		button:        cli.AddChoiceFlag(cmd, "button", "", buttons, "learn-more", "The button it shows (default: learn-more)"),
		link:          flags.String("link", "", "The full web `address` it sends people to"),
		displayLink:   flags.String("display-link", "", "The `address` shown instead of the link's domain"),
		urlParameters: flags.String("url-parameters", "", "The `parameters` added to the link (default: the account's, which carry Voidhash's tracking)"),
		page:          flags.String("page", "", "The Facebook Page it runs as: its name or id (default: the account's)"),
		instagram:     flags.String("instagram", "", "The Instagram account it runs as: its `username` or id (default: the account's)"),
		video:         flags.String("video", "", "Show this video of the ad account, by its `id`, with the image as its thumbnail"),
		enhancements:  flags.Bool("enhancements", false, "Let Meta change the creative on its own (Advantage+ creative)"),
		existing:      flags.String("creative", "", "Show a creative the ad account has, by its `id`, instead of a new one"),
		pagePost:      flags.String("post", "", "Show a post of a Page, as `page-id_post-id`, instead of a new creative"),
	}
}

// shown is the creative that exists already, when the flags name one.
func (f creativeFlags) shown(cmd *cobra.Command, images []string) (reports.Body, error) {
	if *f.existing == "" && *f.pagePost == "" {
		return nil, nil
	}
	if *f.existing != "" && *f.pagePost != "" {
		return nil, cli.Usagef("--creative and --post contradict each other.").WithHint("Pass one of them.")
	}
	flag, body := "--creative", reports.Body{"kind": "existing", "creativeId": *f.existing}
	if *f.pagePost != "" {
		flag, body = "--post", reports.Body{"kind": "page_post", "postId": *f.pagePost}
	}
	if len(images) > 0 {
		return nil, cli.Usagef("%s shows what exists already, so it takes no image.", flag).WithHint("Leave the image out, or leave " + flag + " out for a new creative.")
	}
	for _, name := range newCreativeFlags {
		if cli.Changed(cmd, name) {
			return nil, cli.Usagef("%s shows what exists already, so it takes no --%s.", flag, name).WithHint("Leave it out, or leave " + flag + " out for a new creative.")
		}
	}
	return body, nil
}

// isNew reports whether the flags describe a new creative.
func (f creativeFlags) isNew(cmd *cobra.Command) bool {
	for _, name := range newCreativeFlags {
		if cli.Changed(cmd, name) {
			return true
		}
	}
	return false
}

func webAddress(text string) (string, error) {
	parsed, err := url.Parse(text)
	if err != nil || parsed.Host == "" || (parsed.Scheme != "https" && parsed.Scheme != "http") {
		return "", errors.New("Type a full web address, starting with https://.")
	}
	return text, nil
}

// build is the new creative the flags describe, without its image. What is
// missing is asked for on a terminal.
func (f creativeFlags) build(ctx context.Context, cmd *cobra.Command, m *managed, usage string) (reports.Body, error) {
	for _, each := range []struct {
		texts         *[]string
		flag, message string
	}{{f.texts, "--text", "Primary text"}, {f.headlines, "--headline", "Headline"}} {
		if len(*each.texts) > 0 {
			continue
		}
		text, err := m.app.RequireText(ctx, "", cli.TextPrompt{What: each.flag, Message: each.message, Usage: usage})
		if err != nil {
			return nil, err
		}
		*each.texts = []string{text}
	}
	link, err := m.app.RequireText(ctx, *f.link, cli.TextPrompt{What: "--link", Message: "Link", Usage: usage, Validate: webAddress})
	if err != nil {
		return nil, err
	}
	if _, err := webAddress(link); err != nil {
		return nil, cli.Usagef("--link %q is not a full web address.", link).WithHint("It starts with https://.")
	}
	body := reports.Body{"kind": "new", "primaryTexts": *f.texts, "headlines": *f.headlines, "callToAction": underscored(*f.button), "linkUrl": link}
	if len(*f.descriptions) > 0 {
		body["descriptions"] = *f.descriptions
	}
	body.Text("displayLink", *f.displayLink).Text("urlParameters", *f.urlParameters).Text("videoId", *f.video)
	if *f.enhancements {
		body["hasEnhancements"] = true
	}
	if *f.page != "" {
		if body["pageId"], err = m.named(ctx, "Page", *f.page, pagesOf); err != nil {
			return nil, err
		}
	} else {
		id, err := m.defaultOption(ctx, "Page", "--page", pagesOf, func(settings managementSettings) *string { return settings.PageID }, usage+" --page <page>")
		if err != nil {
			return nil, err
		}
		body.Text("pageId", id)
	}
	if *f.instagram != "" {
		if body["instagramAccountId"], err = m.named(ctx, "Instagram account", strings.TrimPrefix(*f.instagram, "@"), instagramOf); err != nil {
			return nil, err
		}
	}
	return body, nil
}

// image is an image file an ad shows.
type image struct {
	path, contentType string
	size              int64
}

// The largest image an ad account takes.
const maxImageBytes = 30 * 1024 * 1024

// readImages checks every file before anything is uploaded or created.
func readImages(app *cli.App, paths []string) ([]image, error) {
	images := make([]image, len(paths))
	for index, path := range paths {
		full := path
		if !filepath.IsAbs(full) {
			full = filepath.Join(app.Dir, full)
		}
		found, err := inspectImage(full)
		if err != nil {
			return nil, cli.Usagef("%s %s", path, err.Error()).WithHint("Ads show JPEG and PNG images of up to 30 MB. Nothing was uploaded.")
		}
		images[index] = found
	}
	return images, nil
}

func inspectImage(path string) (image, error) {
	file, err := os.Open(path)
	if err != nil {
		if errors.Is(err, os.ErrNotExist) {
			return image{}, errors.New("does not exist.")
		}
		return image{}, errors.New("cannot be read.")
	}
	defer file.Close()
	info, err := file.Stat()
	switch {
	case err != nil:
		return image{}, errors.New("cannot be read.")
	case info.IsDir():
		return image{}, errors.New("is a directory.")
	case info.Size() > maxImageBytes:
		return image{}, errors.New("is larger than 30 MB.")
	}
	start := make([]byte, 512)
	count, err := io.ReadFull(file, start)
	if err != nil && !errors.Is(err, io.ErrUnexpectedEOF) && !errors.Is(err, io.EOF) {
		return image{}, errors.New("cannot be read.")
	}
	contentType := http.DetectContentType(start[:count])
	if contentType != "image/png" && contentType != "image/jpeg" {
		return image{}, errors.New("is not a JPEG or PNG image.")
	}
	return image{path: path, contentType: contentType, size: info.Size()}, nil
}

// How long to wait for storage to finish checking an uploaded file.
const (
	uploadChecks    = 15
	uploadCheckWait = 2 * time.Second
)

// assetUpload is an upload started, with the request that sends the file.
type assetUpload struct {
	ID      string            `json:"id"`
	URL     string            `json:"url"`
	Headers map[string]string `json:"headers"`
}

// register uploads an image to the project's library and registers it with
// the ad account; it returns the hash a creative names it by.
func (m *managed) register(ctx context.Context, file image) (string, error) {
	contents, err := os.ReadFile(file.path)
	if err != nil {
		return "", cli.Failf("%s cannot be read.", file.path)
	}
	name := filepath.Base(file.path)
	key := m.app.NewID()
	upload, err := cli.Fetch[assetUpload](ctx, m.app, func(c *api.Client) (*http.Response, error) {
		body := reports.Body{"name": name, "contentType": file.contentType, "sizeBytes": len(contents)}
		return c.AssetsCreateUploadWithBody(ctx, m.projectID, &api.AssetsCreateUploadParams{IdempotencyKey: &key}, reports.ContentType, body.Reader())
	})
	if err != nil {
		if cli.APIErrorType(err) == "permission_denied" {
			err = cli.APIError(err, map[string]string{cli.APIErrorCode(err): "An app's secret key cannot upload files. Sign in as a person who may change the app's files with 'voidhash login'."})
		}
		return "", err
	}
	if err := m.send(ctx, upload.Value, name, contents); err != nil {
		return "", err
	}
	var asset cli.Object[struct {
		ID string `json:"id"`
	}]
	for check := 1; ; check++ {
		asset, err = cli.Fetch[struct {
			ID string `json:"id"`
		}](ctx, m.app, func(c *api.Client) (*http.Response, error) {
			return c.AssetsCreateWithBody(ctx, m.projectID, reports.ContentType, reports.Body{"uploadId": upload.Value.ID}.Reader())
		})
		// The file reached storage and is still being checked.
		if cli.APIErrorCode(err) != "upload_incomplete" || check == uploadChecks {
			break
		}
		if err := m.app.Sleep(ctx, uploadCheckWait); err != nil {
			return "", err
		}
	}
	if err != nil {
		return "", err
	}
	registered, err := cli.Fetch[struct {
		ID string `json:"id"`
	}](ctx, m.app, func(c *api.Client) (*http.Response, error) {
		return c.AdAccountsCreateImageWithBody(ctx, m.projectID, m.account.ID, reports.ContentType, reports.Body{"assetId": asset.Value.ID}.Reader())
	})
	if err != nil {
		return "", m.refused(err, "voidhash ads campaigns")
	}
	return registered.Value.ID, nil
}

// send puts the file in storage with the request the API described. The
// address carries its own permission: no credential goes with it, and it is
// kept out of messages.
func (m *managed) send(ctx context.Context, upload assetUpload, name string, contents []byte) error {
	request, err := http.NewRequestWithContext(ctx, http.MethodPut, upload.URL, bytes.NewReader(contents))
	if err != nil {
		return cli.Failf("The Voidhash API sent an address for %s that cannot be used.", name)
	}
	for header, value := range upload.Headers {
		request.Header.Set(header, value)
	}
	response, err := m.app.HTTPClient().Do(request)
	if err != nil {
		if ctx.Err() != nil {
			return ctx.Err()
		}
		var failure *url.Error
		if errors.As(err, &failure) {
			err = failure.Err
		}
		return &cli.UserError{Message: fmt.Sprintf("%s could not be sent to storage.", name), Hint: "Check your connection, then run it again.", Cause: err}
	}
	defer response.Body.Close()
	if response.StatusCode < 200 || response.StatusCode > 299 {
		return cli.Failf("Storage refused %s (HTTP %d).", name, response.StatusCode).WithHint("Run it again.")
	}
	return nil
}
