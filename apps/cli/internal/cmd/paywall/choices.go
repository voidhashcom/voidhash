package paywall

import (
	"context"
	"fmt"
	"net/http"
	"net/url"
	"slices"
	"strings"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// templateChoices is what a paywall made from a template sells and links to:
// by the slug the template sells a product as, the project's product (its id
// or slug), and by link id, the address the link opens.
type templateChoices struct {
	Products map[string]string
	Links    map[string]string
}

// projectProduct is a product of the project as a choice names it.
type projectProduct struct {
	ID   string `json:"id"`
	Name string `json:"name"`
	Slug string `json:"slug"`
}

// findTemplate is template id among the project's templates, or nil when
// there is none of that id: the server then refuses it, naming those there are.
func findTemplate(ctx context.Context, app *cli.App, projectID, id string) (*api.PaywallTemplateJsonEncoding, error) {
	templates, err := cli.ListAll[api.PaywallTemplateJsonEncoding](ctx, app, func(c *api.Client, page cli.Page) (*http.Response, error) {
		return c.PaywallTemplatesList(ctx, projectID, &api.PaywallTemplatesListParams{Cursor: page.Cursor, Limit: page.Limit})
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
				WithHint("'voidhash paywall template list' lists what each template sells and links to.")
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

// chooseTemplateChoices works out what a paywall from template sells and
// links to, so it can be built from the start: each product given with
// --product, else the project's product of the same slug, else one chosen on
// a terminal; each link's address given with --link, else typed on a
// terminal. Off a terminal, what is missing fails with how to pass it.
func chooseTemplateChoices(ctx context.Context, app *cli.App, projectID string, template api.PaywallTemplateJsonEncoding, productFlags, linkFlags []string) (templateChoices, error) {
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
	usage := fmt.Sprintf("voidhash paywall create --name <name> --template %s %s", template.Id, templateFlagsUsage(template))
	sellsItself := func(slug string) bool {
		return slices.ContainsFunc(products, func(product projectProduct) bool { return product.Slug == slug })
	}
	if !app.IsInteractive() {
		if err := missingChoices(template, chosen, links, products, sellsItself); err != nil {
			return templateChoices{}, err
		}
	}
	for _, slot := range template.Products {
		if _, given := chosen[slot.Slug]; given {
			continue
		}
		// A product of the template's slug sells as itself.
		if sellsItself(slot.Slug) {
			continue
		}
		if len(products) == 0 {
			return templateChoices{}, noProducts(template)
		}
		choices := make([]cli.Choice[string], len(products))
		for index, product := range products {
			choices[index] = cli.Choice[string]{Title: fmt.Sprintf("%s (%s)", product.Name, product.Slug), Value: product.ID}
		}
		id, err := cli.RequireChoice(ctx, app, nil, cli.ChoicePrompt[string]{
			What:    "--product " + slot.Slug + "=<product>",
			Message: fmt.Sprintf("%s: which product does it sell?", slot.Role),
			Usage:   usage,
			Choices: choices,
		})
		if err != nil {
			return templateChoices{}, err
		}
		chosen[slot.Slug] = id
	}
	for _, link := range template.Links {
		if _, given := links[link.Id]; given {
			continue
		}
		address, err := app.RequireText(ctx, "", cli.TextPrompt{
			What:    "--link " + link.Id + "=<address>",
			Message: fmt.Sprintf("The address of your %s page", link.Label),
			Usage:   usage,
			Validate: func(answer string) (string, error) {
				if !isWebAddress(answer) {
					return "", fmt.Errorf("Type the full address, such as https://example.com/%s.", link.Id)
				}
				return answer, nil
			},
		})
		if err != nil {
			return templateChoices{}, err
		}
		links[link.Id] = address
	}
	return templateChoices{Products: chosen, Links: links}, nil
}

// templateFlagsUsage is how the template's products and links are passed:
// "--product pro_yearly=<product> --link terms-of-use=<address>".
func templateFlagsUsage(template api.PaywallTemplateJsonEncoding) string {
	var flags []string
	for _, product := range template.Products {
		flags = append(flags, "--product "+product.Slug+"=<product>")
	}
	for _, link := range template.Links {
		flags = append(flags, "--link "+link.Id+"=<address>")
	}
	return strings.Join(flags, " ")
}

// noProducts is the failure of a template that sells products in a project
// that has none to choose from.
func noProducts(template api.PaywallTemplateJsonEncoding) *cli.UserError {
	return cli.Failf("The %s template sells products, and this project has none yet.", template.Id).
		WithHint("Create them first with 'voidhash product create', or start blank without --template.")
}

// missingChoices is, off a terminal, the usage failure naming everything the
// template still needs at once: each product without --product (and with no
// product of its slug in the project), each link without --link, the
// project's products to choose from, and a complete command whose products
// still to choose stay placeholders (a plan's product is the customer's
// choice; naming one of the project's could sell a lifetime purchase as the
// monthly plan). nil when nothing is missing.
func missingChoices(template api.PaywallTemplateJsonEncoding, chosen, links map[string]string, products []projectProduct, sellsItself func(string) bool) error {
	type missing struct{ flag, what string }
	var needed []missing
	var flags []string
	for _, slot := range template.Products {
		if value, given := chosen[slot.Slug]; given {
			flags = append(flags, fmt.Sprintf("--product %s=%s", slot.Slug, value))
			continue
		}
		if sellsItself(slot.Slug) {
			continue
		}
		if len(products) == 0 {
			return noProducts(template)
		}
		flag := fmt.Sprintf("--product %s=<product>", slot.Slug)
		needed = append(needed, missing{flag, slot.Role})
		flags = append(flags, flag)
	}
	for _, link := range template.Links {
		if value, given := links[link.Id]; given {
			flags = append(flags, fmt.Sprintf("--link %s=%s", link.Id, value))
			continue
		}
		needed = append(needed, missing{fmt.Sprintf("--link %s=<address>", link.Id), fmt.Sprintf("The address of your %s page", link.Label)})
		flags = append(flags, fmt.Sprintf("--link %s=https://example.com/%s", link.Id, link.Id))
	}
	if len(needed) == 0 {
		return nil
	}
	width := 0
	for _, item := range needed {
		width = max(width, len(item.flag))
	}
	lines := make([]string, len(needed))
	for index, item := range needed {
		lines[index] = fmt.Sprintf("  %-*s   %s", width, item.flag, item.what)
	}
	message := fmt.Sprintf("The %s template needs what it sells and links to, and there is no terminal to ask in. Pass:\n%s", template.Id, strings.Join(lines, "\n"))
	if slices.ContainsFunc(needed, func(item missing) bool { return strings.HasPrefix(item.flag, "--product") }) {
		names := make([]string, len(products))
		for index, product := range products {
			names[index] = product.Slug
		}
		message += "\nThe project's products, by slug: " + strings.Join(names, ", ") + "."
	}
	return cli.Usagef("%s", message).WithHint(fmt.Sprintf("For example: voidhash paywall create --name <name> --template %s %s", template.Id, strings.Join(flags, " ")))
}
