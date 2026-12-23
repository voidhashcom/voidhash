package paywall

import (
	"context"
	"fmt"
	"net/http"
	"net/url"
	"slices"
	"strings"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/prompt"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// templateChoices is what a flow made from a template sells and links to:
// by the slug the template sells a product as, the project's product (its id
// or slug), and by link id, the address the link opens.
type templateChoices struct {
	Products map[string]string
	Links    map[string]string
	// Later names what is still to choose before the flow can be built.
	Later []string
}

// projectProduct is a product of the project as a choice names it.
type projectProduct struct {
	ID   string `json:"id"`
	Name string `json:"name"`
	Slug string `json:"slug"`
}

// findTemplate is template id among the project's templates, or nil when
// there is none of that id: the server then refuses it, naming those there are.
func findTemplate(ctx context.Context, app *cli.App, projectID, id string) (*api.FlowTemplateJsonEncoding, error) {
	templates, err := cli.ListAll[api.FlowTemplateJsonEncoding](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.FlowTemplatesList(ctx, projectID, &api.FlowTemplatesListParams{Cursor: page.Cursor, Limit: page.Limit})
	})
	if err != nil {
		return nil, err
	}
	for index := range templates.Items {
		if templates.Items[index].Id == id {
			return &templates.Items[index], nil
		}
	}
	return nil, nil
}

// parsePairs reads repeated `key=value` flags into a map, refusing a pair
// without either side or a key the template has no place for.
func parsePairs(flag string, values []string, keys []string, example string) (map[string]string, error) {
	pairs := map[string]string{}
	for _, value := range values {
		key, chosen, found := strings.Cut(value, "=")
		key, chosen = strings.TrimSpace(key), strings.TrimSpace(chosen)
		if !found || key == "" || chosen == "" {
			return nil, cli.Usagef("--%s %q is not <name>=<value>.", flag, value).WithHint("Pass it as --" + flag + " " + example + ".")
		}
		if !slices.Contains(keys, key) {
			known := "none"
			if len(keys) > 0 {
				known = strings.Join(keys, ", ")
			}
			return nil, cli.Usagef("The template has no %s %q; its %ss: %s.", flag, key, flag, known).
				WithHint("Check the template's products and links with 'voidhash flow template list'.")
		}
		pairs[key] = chosen
	}
	return pairs, nil
}

// isWebAddress says whether address is a web page's, as a template's link
// must open: an absolute https or http address.
func isWebAddress(address string) bool {
	parsed, err := url.Parse(address)
	return err == nil && (parsed.Scheme == "https" || parsed.Scheme == "http") && parsed.Host != ""
}

// chooseTemplateChoices works out what a flow from template sells and
// links to: each product given with --product, else the project's product of
// the same slug, else one chosen on a terminal; each link's address given
// with --link, else typed on a terminal. What stays without a choice is
// listed in Later, to choose in Studio before the flow is built.
func chooseTemplateChoices(ctx context.Context, app *cli.App, projectID string, template api.FlowTemplateJsonEncoding, productFlags, linkFlags []string) (templateChoices, error) {
	slugs := make([]string, len(template.Products))
	for index, product := range template.Products {
		slugs[index] = product.Slug
	}
	linkIDs := make([]string, len(template.Links))
	for index, link := range template.Links {
		linkIDs[index] = link.Id
	}
	chosen, err := parsePairs("product", productFlags, slugs, "pro_yearly=pro-annual")
	if err != nil {
		return templateChoices{}, err
	}
	links, err := parsePairs("link", linkFlags, linkIDs, "terms-of-use=https://example.com/terms")
	if err != nil {
		return templateChoices{}, err
	}
	for id, address := range links {
		if !isWebAddress(address) {
			return templateChoices{}, cli.Usagef("--link %s=%s is not a web page's address.", id, address).
				WithHint(fmt.Sprintf("Pass the full address, such as --link %s=https://example.com/%s.", id, id))
		}
	}

	var products []projectProduct
	if len(chosen) < len(template.Products) {
		listed, err := cli.ListAll[projectProduct](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
			return c.ProductsList(ctx, projectID, &api.ProductsListParams{Cursor: page.Cursor, Limit: page.Limit})
		})
		if err != nil {
			return templateChoices{}, err
		}
		products = listed.Items
	}
	var later []string
	for _, slot := range template.Products {
		_, given := chosen[slot.Slug]
		// A product of the template's slug sells as itself.
		if given || slices.ContainsFunc(products, func(product projectProduct) bool { return product.Slug == slot.Slug }) {
			continue
		}
		id := ""
		if app.IsInteractive() && len(products) > 0 {
			choices := make([]cli.Choice[string], 0, len(products)+1)
			for _, product := range products {
				choices = append(choices, cli.Choice[string]{Title: fmt.Sprintf("%s (%s)", product.Name, product.Slug), Value: product.ID})
			}
			id, err = cli.RequireChoice(ctx, app, nil, cli.ChoicePrompt[string]{
				Message: fmt.Sprintf("%s: which product does it sell?", slot.Role),
				Choices: append(choices, cli.Choice[string]{Title: "Choose later", Value: ""}),
			})
			if err != nil {
				return templateChoices{}, err
			}
		}
		if id == "" {
			later = append(later, fmt.Sprintf("%s product", slot.Role))
			continue
		}
		chosen[slot.Slug] = id
	}
	for _, link := range template.Links {
		if _, given := links[link.Id]; given {
			continue
		}
		address := ""
		if app.IsInteractive() {
			address, err = app.Prompter().Text(ctx, cli.Printable(fmt.Sprintf("The address of your %s page (Enter to add it later)", link.Label)), prompt.TextOptions{
				Validate: func(answer string) (string, error) {
					answer = strings.TrimSpace(answer)
					if answer != "" && !isWebAddress(answer) {
						return "", fmt.Errorf("Type the full address, such as https://example.com/%s.", link.Id)
					}
					return answer, nil
				},
			})
			if err != nil {
				return templateChoices{}, err
			}
		}
		if address == "" {
			later = append(later, fmt.Sprintf("%s address", link.Label))
			continue
		}
		links[link.Id] = address
	}
	return templateChoices{Products: chosen, Links: links, Later: later}, nil
}
