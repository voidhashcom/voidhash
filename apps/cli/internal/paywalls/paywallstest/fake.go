// Package paywallstest is a project's flows and locations on the fake
// API, for the tests of the commands that change them.
package paywallstest

import (
	"fmt"
	"net/url"
	"slices"
	"sort"
	"strings"
	"testing"

	"github.com/voidhashcom/voidhash/apps/cli/internal/clitest"
)

// M is a JSON object.
type M = clitest.M

// DaysAgo is the time that many days before [clitest.Now], as the API writes it.
func DaysAgo(days int) string {
	return clitest.Now.AddDate(0, 0, -days).UTC().Format("2006-01-02T15:04:05.000Z")
}

// Project is the flows of the project proj_app, changed by the commands
// under test.
type Project struct {
	Flows     []M
	Builds    []M
	Locations []M
	// Pins are the end users pinned to a flow at a location, newest first.
	Pins []M
	// Rules are the rules of each location and environment.
	Rules []M
	// NextBuild is what a new build is when it is read back.
	NextBuild string
	// UsedMeanwhile names a flow that becomes used between listing its uses and deleting
	// it, as another person showing it somewhere meanwhile would make it.
	UsedMeanwhile string
	// WithoutEnvironmentDeploys answers as a server from before deploys to
	// one environment: it has no such operation.
	WithoutEnvironmentDeploys bool
	// ServedInstead is the build a withdrawal says the locations showing a
	// withdrawn build serve instead; nil says they serve no flow.
	ServedInstead *int
	// Products are the project's products, which a flow made from a
	// template sells.
	Products []M
	// NotMadeFor names, as "flow id/location id", the locations a flow
	// is not made for; every other pair is.
	NotMadeFor []string
	nextID     int
}

func flow(id, slug, name string) M {
	return M{
		"id": id, "projectId": "proj_app", "name": name, "slug": slug, "isArchived": false,
		"archivedAt": nil, "isHardPaywall": false, "thumbnailUrl": nil, "createdAt": DaysAgo(30), "updatedAt": nil,
	}
}

func build(flowID string, number int) M {
	return M{
		"id": fmt.Sprintf("pw_build_%s_%d", flowID, number), "flowId": flowID, "number": number, "status": "ready",
		"documentVersion": number * 5, "isDeployed": false, "deployedAt": nil, "isDeployedInTest": false, "deployedToTestAt": nil,
		"flowPackage": nil, "failure": nil, "isWithdrawn": false, "withdrawnAt": nil,
		"createdByUserId": "user_1", "createdAt": DaysAgo(10 - number), "finishedAt": DaysAgo(10 - number),
	}
}

// showing is what a location shows: a flow's build, or an experiment's
// flag when flowID is empty.
func showing(locationID, flowID string, buildNumber int, flagID string) M {
	shown := M{
		"id": "pw_loc_show_" + locationID, "locationId": locationID, "type": "flow", "environment": "production",
		"flowId": flowID, "buildNumber": buildNumber, "featureFlagId": nil,
		"startedAt": DaysAgo(5), "endedAt": nil, "createdByUserId": nil,
	}
	if flowID == "" {
		shown["type"], shown["flowId"], shown["buildNumber"], shown["featureFlagId"] = "feature_flag", nil, nil, flagID
	}
	return shown
}

func location(id, slug, name string, shown any) M {
	return M{
		"id": id, "projectId": "proj_app", "name": name, "slug": slug, "description": nil, "isArchived": false,
		"archivedAt": nil, "showing": shown, "testShowing": nil, "createdAt": nil, "updatedAt": nil,
	}
}

// NewProject is a project with the flows Pro (live at Home, with a newer
// failed build), Summer sale (never built) and the archived onboarding flow
// Welcome, and the locations Home, Onboarding end (showing nothing) and
// Upgrade (running the experiment Upgrade test).
func NewProject() *Project {
	welcome := flow("pw_welcome", "welcome", "Welcome")
	welcome["isArchived"] = true
	live := build("pw_pro", 1)
	live["isDeployed"], live["deployedAt"] = true, DaysAgo(2)
	live["isDeployedInTest"], live["deployedToTestAt"] = true, DaysAgo(2)
	failed := build("pw_pro", 2)
	failed["status"] = "failed"
	failed["failure"] = M{"message": "The flow cannot be released.", "diagnostics": []any{
		M{"code": "unknown_product", "message": "No product pro-weekly.", "nodeId": "node_9"},
	}}
	return &Project{
		Flows:  []M{flow("pw_pro", "pro", "Pro"), flow("pw_sale", "summer-sale", "Summer sale"), welcome},
		Builds: []M{live, failed},
		Locations: []M{
			location("pw_loc_home", "home", "Home", showing("pw_loc_home", "pw_pro", 1, "")),
			location("pw_loc_end", "onboarding-end", "Onboarding end", nil),
			location("pw_loc_upgrade", "upgrade", "Upgrade", showing("pw_loc_upgrade", "", 0, "ff_upgrade")),
		},
		NextBuild: "ready",
		nextID:    1,
	}
}

// Location is the location with the id, or nil.
func (p *Project) Location(id string) M { return find(p.Locations, id) }

// Flow is the flow with the id, or nil.
func (p *Project) Flow(id string) M { return find(p.Flows, id) }

func find(items []M, id string) M {
	for _, item := range items {
		if item["id"] == id {
			return item
		}
	}
	return nil
}

func anyOf(items []M) []any {
	out := make([]any, len(items))
	for index, item := range items {
		out[index] = item
	}
	return out
}

func filter(items []M, keep func(M) bool) []M {
	kept := []M{}
	for _, item := range items {
		if keep(item) {
			kept = append(kept, item)
		}
	}
	return kept
}

func (p *Project) liveBuild(flowID string) M {
	for _, candidate := range p.Builds {
		if candidate["flowId"] == flowID && candidate["isDeployed"] == true {
			return candidate
		}
	}
	return nil
}

func (p *Project) id() int {
	p.nextID++
	return p.nextID - 1
}

// Install answers the flow, location and experiment routes of proj_app
// from the project.
func (p *Project) Install(api *clitest.FakeAPI) {
	const base = "/api/v1/projects/proj_app"
	notDeployed := clitest.Failure(409, "conflict", "flow_not_deployed", "It has no deployed build.")
	environment := func(r *clitest.Request) string {
		if r.Query.Get("environment") == "test" {
			return "test"
		}
		return "production"
	}

	api.Handle("GET "+base+"/flows", func(r *clitest.Request) clitest.Answer { return clitest.Paginate(r, anyOf(p.Flows)) })
	api.Handle("POST "+base+"/flows", func(r *clitest.Request) clitest.Answer {
		for _, existing := range p.Flows {
			if existing["slug"] == r.Text("slug") {
				return clitest.Failure(409, "conflict", "flow_slug_taken", "Another flow already uses that slug.")
			}
		}
		created := flow(fmt.Sprintf("pw_new%d", p.id()), r.Text("slug"), r.Text("name"))
		switch template := r.Text("template"); template {
		case "", "plan-picker", "welcome-tour":
		default:
			return clitest.Failure(400, "invalid_request", "flow_template_not_found", "There is no such template.")
		}
		p.Flows = append(p.Flows, created)
		return clitest.JSON(201, created)
	})
	api.Handle("GET "+base+"/products", func(r *clitest.Request) clitest.Answer { return clitest.Paginate(r, anyOf(p.Products)) })
	api.Handle("GET "+base+"/flows/{flowId}/locations", func(r *clitest.Request) clitest.Answer {
		madeFor := []any{}
		for _, location := range p.Locations {
			if !slices.Contains(p.NotMadeFor, r.Param("flowId")+"/"+location["id"].(string)) {
				madeFor = append(madeFor, M{"id": location["id"], "slug": location["slug"], "name": location["name"]})
			}
		}
		return clitest.Paginate(r, madeFor)
	})
	api.Handle("PUT "+base+"/flows/{flowId}/locations/{locationId}", func(r *clitest.Request) clitest.Answer {
		pair := r.Param("flowId") + "/" + r.Param("locationId")
		p.NotMadeFor = slices.DeleteFunc(p.NotMadeFor, func(one string) bool { return one == pair })
		return clitest.JSON(201, M{"id": r.Param("locationId")})
	})
	api.Handle("GET "+base+"/flow-templates", func(r *clitest.Request) clitest.Answer {
		templates := []any{
			M{
				"id": "plan-picker", "name": "Plan picker", "description": "A one-screen paywall.",
				"productSlugs": []any{"pro_yearly", "pro_monthly"},
				"products": []any{
					M{"slug": "pro_yearly", "role": "The yearly plan"},
					M{"slug": "pro_monthly", "role": "The monthly plan"},
				},
				"links": []any{M{"id": "terms-of-use", "label": "Terms of Use"}},
			},
			M{"id": "welcome-tour", "name": "Welcome tour", "description": "Three onboarding screens.", "productSlugs": []any{}, "products": []any{}, "links": []any{}},
		}
		return clitest.Paginate(r, templates)
	})
	withFlow := func(handler func(r *clitest.Request, found M) clitest.Answer) func(r *clitest.Request) clitest.Answer {
		return func(r *clitest.Request) clitest.Answer {
			found := p.Flow(r.Param("flowId"))
			if found == nil {
				return clitest.NotFound("flow_not_found", "No such flow.")
			}
			return handler(r, found)
		}
	}
	api.Handle("POST "+base+"/flows/{flowId}/duplicate", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		name, slug := r.Text("name"), r.Text("slug")
		if name == "" {
			name = fmt.Sprint(found["name"], " copy")
		}
		if slug == "" {
			slug = fmt.Sprint(found["slug"], "-copy")
		}
		for _, existing := range p.Flows {
			if existing["slug"] == slug {
				return clitest.Failure(409, "conflict", "flow_slug_taken", "Another flow already uses that slug.")
			}
		}
		copied := flow(fmt.Sprintf("pw_copy%d", p.id()), slug, name)
		p.Flows = append(p.Flows, copied)
		return clitest.JSON(201, copied)
	}))
	api.Handle("PATCH "+base+"/flows/{flowId}", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		if name, ok := r.Body["name"].(string); ok {
			found["name"] = name
		}
		if hard, ok := r.Body["isHardPaywall"].(bool); ok {
			found["isHardPaywall"] = hard
		}
		return clitest.OK(found)
	}))
	// The places a flow is shown, as the server lists its uses; rules, pins and A/B tests aside.
	usesOf := func(flow M) []M {
		uses := []M{}
		for _, location := range p.Locations {
			for _, at := range [][2]string{{"showing", "production"}, {"testShowing", "test"}} {
				key, environment := at[0], at[1]
				if shown, ok := location[key].(M); ok && shown["flowId"] == flow["id"] {
					uses = append(uses, M{
						"kind": "showing", "environment": environment, "locationId": location["id"], "experimentId": nil,
						"description": fmt.Sprintf("Shown at %s (%s).", location["name"], location["slug"]),
					})
				}
			}
		}
		return uses
	}
	api.Handle("GET "+base+"/flows/{flowId}/uses", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		return clitest.Paginate(r, anyOf(usesOf(found)))
	}))
	api.Handle("DELETE "+base+"/flows/{flowId}", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		if uses := usesOf(found); len(uses) > 0 || p.UsedMeanwhile == found["id"] {
			return clitest.Failure(409, "conflict", "flow_in_use", fmt.Sprintf("%q cannot be deleted while it is in use: shown at Upgrade (upgrade).", found["name"]))
		}
		p.Flows = filter(p.Flows, func(candidate M) bool { return candidate["id"] != found["id"] })
		return clitest.NoContent()
	}))
	api.Handle("POST "+base+"/flows/{flowId}/archive", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		found["isArchived"] = true
		return clitest.OK(found)
	}))
	api.Handle("POST "+base+"/flows/{flowId}/unarchive", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		found["isArchived"] = false
		return clitest.OK(found)
	}))
	buildsOf := func(flowID any) []M {
		builds := filter(p.Builds, func(candidate M) bool { return candidate["flowId"] == flowID })
		sort.Slice(builds, func(a, b int) bool { return builds[a]["number"].(int) > builds[b]["number"].(int) })
		return builds
	}
	api.Handle("GET "+base+"/flows/{flowId}/builds", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		return clitest.Paginate(r, anyOf(buildsOf(found["id"])))
	}))
	api.Handle("POST "+base+"/flows/{flowId}/builds", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		number := 1
		if builds := buildsOf(found["id"]); len(builds) > 0 {
			number = builds[0]["number"].(int) + 1
		}
		started := build(found["id"].(string), number)
		started["id"], started["status"], started["documentVersion"] = fmt.Sprintf("pw_build_new%d", p.id()), "building", 12
		started["createdAt"], started["finishedAt"] = DaysAgo(0), nil
		p.Builds = append(p.Builds, started)
		return clitest.JSON(202, started)
	}))
	api.Handle("GET "+base+"/flows/{flowId}/builds/{buildId}", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		target := find(p.Builds, r.Param("buildId"))
		if target == nil {
			return clitest.NotFound("flow_build_not_found", "No such build.")
		}
		if target["status"] == "building" && p.NextBuild != "building" {
			target["status"] = p.NextBuild
			if p.NextBuild == "failed" {
				target["failure"] = M{"message": "The flow cannot be released.", "diagnostics": []any{
					M{"code": "empty_screen", "message": "Screen 2 is empty.", "nodeId": "node_2"},
				}}
			}
		}
		return clitest.OK(target)
	}))
	// deploy makes target live in environment, or in both when it is empty.
	deploy := func(found, target M, environment string) clitest.Answer {
		for _, candidate := range p.Builds {
			if candidate["flowId"] != found["id"] {
				continue
			}
			if environment != "test" {
				candidate["isDeployed"] = candidate["id"] == target["id"]
			}
			if environment != "production" {
				candidate["isDeployedInTest"] = candidate["id"] == target["id"]
			}
		}
		if environment != "test" {
			target["deployedAt"] = DaysAgo(0)
		}
		if environment != "production" {
			target["deployedToTestAt"] = DaysAgo(0)
		}
		return clitest.OK(target)
	}
	api.Handle("POST "+base+"/flows/{flowId}/builds/{buildId}/deploy", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		target := find(p.Builds, r.Param("buildId"))
		if target == nil {
			return clitest.NotFound("flow_build_not_found", "No such build.")
		}
		if target["isWithdrawn"] == true {
			return clitest.Failure(409, "conflict", "flow_build_withdrawn", fmt.Sprintf("Build #%d is withdrawn, so it cannot be deployed.", target["number"]))
		}
		return deploy(found, target, "")
	}))
	// A withdrawal lists the locations whose showing serves the build while it
	// is deployed to production, each serving ServedInstead.
	api.Handle("GET "+base+"/flows/{flowId}/builds/{buildId}/withdrawal", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		target := find(p.Builds, r.Param("buildId"))
		if target == nil {
			return clitest.NotFound("flow_build_not_found", "No such build.")
		}
		placements := []any{}
		if target["isDeployed"] == true {
			for _, shown := range filter(p.Locations, func(location M) bool {
				showing, _ := location["showing"].(M)
				return showing != nil && showing["flowId"] == found["id"]
			}) {
				placements = append(placements, M{
					"kind": "location", "environment": "production", "locationId": shown["id"], "locationName": shown["name"],
					"hasShowing": true, "hasRules": false, "hasPins": false, "experimentId": nil, "experimentName": nil,
					"variantId": nil, "variantName": nil, "isPaused": false, "servedBuildNumber": p.ServedInstead,
				})
			}
		}
		return clitest.OK(M{"build": target, "placements": placements, "isTestArmsHidden": false})
	}))
	api.Handle("POST "+base+"/flows/{flowId}/builds/{buildId}/withdraw", withFlow(func(r *clitest.Request, found M) clitest.Answer {
		target := find(p.Builds, r.Param("buildId"))
		if target == nil {
			return clitest.NotFound("flow_build_not_found", "No such build.")
		}
		if target["isWithdrawn"] != true {
			target["isWithdrawn"] = true
			target["withdrawnAt"] = DaysAgo(0)
		}
		return clitest.OK(target)
	}))
	if !p.WithoutEnvironmentDeploys {
		api.Handle("PUT "+base+"/flows/{flowId}/environments/{environment}", withFlow(func(r *clitest.Request, found M) clitest.Answer {
			target := find(p.Builds, r.Text("buildId"))
			if target == nil {
				return clitest.NotFound("flow_build_not_found", "No such build.")
			}
			return deploy(found, target, r.Param("environment"))
		}))
	}

	api.Handle("GET "+base+"/locations", func(r *clitest.Request) clitest.Answer {
		return clitest.Paginate(r, anyOf(p.Locations))
	})
	api.Handle("POST "+base+"/locations", func(r *clitest.Request) clitest.Answer {
		for _, existing := range p.Locations {
			if existing["slug"] == r.Text("slug") {
				return clitest.Failure(409, "conflict", "location_slug_taken", "Another location already uses that slug.")
			}
		}
		created := location(fmt.Sprintf("pw_loc_new%d", p.id()), r.Text("slug"), r.Text("name"), nil)
		if description, ok := r.Body["description"].(string); ok {
			created["description"] = description
		}
		p.Locations = append(p.Locations, created)
		return clitest.JSON(201, created)
	})
	withLocation := func(handler func(r *clitest.Request, found M) clitest.Answer) func(r *clitest.Request) clitest.Answer {
		return func(r *clitest.Request) clitest.Answer {
			found := p.Location(r.Param("locationId"))
			if found == nil {
				return clitest.NotFound("location_not_found", "No such location.")
			}
			return handler(r, found)
		}
	}
	one := base + "/locations/{locationId}"
	api.Handle("GET "+one, withLocation(func(r *clitest.Request, found M) clitest.Answer { return clitest.OK(found) }))
	api.Handle("PATCH "+one, withLocation(func(r *clitest.Request, found M) clitest.Answer {
		if name, ok := r.Body["name"].(string); ok {
			found["name"] = name
		}
		if description, sent := r.Body["description"]; sent {
			found["description"] = description
		}
		return clitest.OK(found)
	}))
	api.Handle("POST "+one+"/archive", withLocation(func(r *clitest.Request, found M) clitest.Answer {
		found["isArchived"], found["showing"], found["testShowing"] = true, nil, nil
		return clitest.OK(found)
	}))
	api.Handle("PUT "+one+"/showing", withLocation(func(r *clitest.Request, found M) clitest.Answer {
		live := p.liveBuild(r.Text("flowId"))
		if live == nil {
			return notDeployed
		}
		shown := showing(found["id"].(string), r.Text("flowId"), live["number"].(int), "")
		// Test's own showing sits beside production's, which stays as it is.
		if environment(r) == "test" {
			shown["id"], shown["environment"], shown["startedAt"] = shown["id"].(string)+"_test", "test", DaysAgo(0)
			found["testShowing"] = shown
		} else {
			found["showing"] = shown
		}
		return clitest.OK(shown)
	}))
	api.Handle("DELETE "+one+"/showing", withLocation(func(r *clitest.Request, found M) clitest.Answer {
		if environment(r) == "test" {
			found["testShowing"] = nil
		} else {
			found["showing"] = nil
		}
		return clitest.NoContent()
	}))
	api.Handle("GET "+one+"/showings", withLocation(func(r *clitest.Request, found M) clitest.Answer {
		past := showing(found["id"].(string), "pw_sale", 1, "")
		past["id"], past["startedAt"], past["endedAt"] = "pw_loc_show_old", DaysAgo(20), DaysAgo(5)
		showings := []any{}
		for _, key := range []string{"testShowing", "showing"} {
			if shown, ok := found[key].(M); ok {
				showings = append(showings, shown)
			}
		}
		return clitest.Paginate(r, append(showings, past))
	}))
	api.Handle("GET "+one+"/rules", withLocation(func(r *clitest.Request, found M) clitest.Answer {
		return clitest.Paginate(r, anyOf(filter(p.Rules, func(rule M) bool { return rule["locationId"] == found["id"] })))
	}))
	api.Handle("PUT "+one+"/rules", withLocation(func(r *clitest.Request, found M) clitest.Answer {
		env := environment(r)
		sent, _ := r.Body["rules"].([]any)
		saved := []M{}
		for position, raw := range sent {
			rule, _ := raw.(map[string]any)
			// Kept as sent: the CLI is what names the attribute and the operator.
			saved = append(saved, M{
				"id": fmt.Sprintf("pw_loc_rule_%s_%d", env, position), "locationId": found["id"], "environment": env,
				"position": position, "name": rule["name"], "conditions": rule["conditions"], "flowId": rule["flowId"],
			})
		}
		p.Rules = append(filter(p.Rules, func(rule M) bool {
			return rule["locationId"] != found["id"] || rule["environment"] != env
		}), saved...)
		return clitest.OK(M{"rules": saved})
	}))
	api.Handle("GET "+one+"/pins", withLocation(func(r *clitest.Request, found M) clitest.Answer {
		return clitest.Paginate(r, anyOf(filter(p.Pins, func(pin M) bool { return pin["locationId"] == found["id"] })))
	}))
	pinned := func(handler func(r *clitest.Request, found M, isPin func(M) bool, identityType, identityValue string) clitest.Answer) func(r *clitest.Request) clitest.Answer {
		return withLocation(func(r *clitest.Request, found M) clitest.Answer {
			identityType, value, _ := strings.Cut(r.Param("identity"), ":")
			if decoded, err := url.PathUnescape(value); err == nil {
				value = decoded
			}
			value = strings.ToLower(value)
			env := environment(r)
			return handler(r, found, func(pin M) bool {
				return pin["locationId"] == found["id"] && pin["environment"] == env &&
					pin["identityType"] == identityType && pin["identityValue"] == value
			}, identityType, value)
		})
	}
	api.Handle("DELETE "+one+"/pins/{identity}", pinned(func(r *clitest.Request, found M, isPin func(M) bool, _, _ string) clitest.Answer {
		if len(filter(p.Pins, isPin)) == 0 {
			return clitest.NotFound("location_pin_not_found", "No such pin.")
		}
		p.Pins = filter(p.Pins, func(pin M) bool { return !isPin(pin) })
		return clitest.NoContent()
	}))
	api.Handle("PUT "+one+"/pins/{identity}", pinned(func(r *clitest.Request, found M, isPin func(M) bool, identityType, identityValue string) clitest.Answer {
		if p.liveBuild(r.Text("flowId")) == nil {
			return notDeployed
		}
		pin := M{
			"id": fmt.Sprintf("pw_loc_pin_%d", p.id()), "locationId": found["id"], "environment": environment(r),
			"identityType": identityType, "identityValue": identityValue, "flowId": r.Text("flowId"),
			"note": r.Body["note"], "createdAt": DaysAgo(0),
		}
		status := 201
		if existing := filter(p.Pins, isPin); len(existing) > 0 {
			pin["id"], status = existing[0]["id"], 200
		}
		p.Pins = append([]M{pin}, filter(p.Pins, func(candidate M) bool { return !isPin(candidate) })...)
		return clitest.JSON(status, pin)
	}))
	api.Handle("GET "+base+"/experiments", func(r *clitest.Request) clitest.Answer {
		return clitest.Page(M{
			"id": "exp_upgrade", "projectId": "proj_app", "name": "Upgrade test", "description": nil, "hypothesis": nil,
			"status": "running", "primaryMetricEventName": nil, "secondaryMetricEventNames": []any{},
			"locationIds": []any{"pw_loc_upgrade"}, "testedFeatureFlagIds": []any{}, "winningVariantId": nil,
			"featureFlagId": "ff_upgrade", "isArchived": false, "startedAt": DaysAgo(4), "endedAt": nil,
			"createdAt": nil, "updatedAt": nil,
		})
	})
}

// Setup is a fake API serving a new [Project], and the options to run
// commands against it: signed in, with proj_app as the default project.
func Setup(t testing.TB) (*Project, *clitest.FakeAPI, clitest.Options) {
	project := NewProject()
	api := clitest.NewFakeAPI()
	project.Install(api)
	return project, api, clitest.Options{API: api, Home: clitest.MakeHome(t, M{"default_project": "proj_app"})}
}
