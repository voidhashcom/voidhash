package voidhash

import (
	"bytes"
	"context"
	"encoding/json"
	"net/http"

	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// AttributionService manages SDK measurement, attribution links and app conversion delivery.
type AttributionService struct{ client *Client }

// AttributionSettingsUpdate changes only supplied fields. Set IOSTeamID to
// a pointer to a nil pointer to remove it. Empty lists clear their setting.
type AttributionSettingsUpdate struct {
	DisabledSources            *[]string               `json:"disabledSources,omitempty"`
	AndroidCertFingerprints    *[]string               `json:"androidCertFingerprints,omitempty"`
	IOSTeamID                  **string                `json:"iosTeamId,omitempty"`
	IsUninstallEstimateEnabled *bool                   `json:"isUninstallEstimateEnabled,omitempty"`
	ConversionValues           *ConversionValuesUpdate `json:"conversionValues,omitempty"`
	Reengagement               *ReengagementUpdate     `json:"reengagement,omitempty"`
}

// ReengagementUpdate says how a link that brings someone back is credited, in days. Set
// IgnoreActiveWithinDays to a pointer to a nil pointer to credit everyone.
type ReengagementUpdate struct {
	WindowDays             *int  `json:"windowDays,omitempty"`
	IgnoreActiveWithinDays **int `json:"ignoreActiveWithinDays,omitempty"`
}

// ConversionValuesUpdate replaces rules as a whole. A pointer to a nil slice restores defaults.
type ConversionValuesUpdate struct {
	IsEnabled *bool                            `json:"isEnabled,omitempty"`
	Rules     *[]api.AttributionConversionRule `json:"rules,omitempty"`
}

// AttributionLinkFields changes only supplied destinations and maps. To clear a
// destination, pass a pointer to a nil pointer. Maps replace all previous entries.
type AttributionLinkFields struct {
	DeepLinkPath       **string           `json:"deepLinkPath,omitempty"`
	IOSFallbackURL     **string           `json:"iosFallbackUrl,omitempty"`
	AndroidFallbackURL **string           `json:"androidFallbackUrl,omitempty"`
	WebFallbackURL     **string           `json:"webFallbackUrl,omitempty"`
	Campaign           *map[string]string `json:"campaign,omitempty"`
	Data               *map[string]string `json:"data,omitempty"`
}

// CreateAttributionLinkParams requests a short link with a permanent or generated code.
type CreateAttributionLinkParams struct {
	Name string `json:"name"`
	Code string `json:"code,omitempty"`
	AttributionLinkFields
}

// UpdateAttributionLinkParams edits a link without changing its code.
type UpdateAttributionLinkParams struct {
	Name *string `json:"name,omitempty"`
	AttributionLinkFields
}

// ConversionEvent selects an event for an ad network.
type ConversionEvent struct {
	Kind string `json:"kind"`
	Name string `json:"name,omitempty"`
}

// ConversionDestinationParams replaces the destination's app and selected events.
// Omit Credential to keep it. A pointer to a nil pointer clears it while disabled.
type ConversionDestinationParams struct {
	AppID      string            `json:"appId"`
	ExternalID string            `json:"externalId"`
	Events     []ConversionEvent `json:"events"`
	IsEnabled  bool              `json:"isEnabled"`
	Credential **string          `json:"credential,omitempty"`
}

// ApplePostback is an anonymous aggregate. Withheld values are nil.
type ApplePostback struct {
	Day              string  `json:"day"`
	IsTest           bool    `json:"isTest"`
	Framework        string  `json:"framework"`
	AdNetworkID      string  `json:"adNetworkId"`
	SourceIdentifier *string `json:"sourceIdentifier"`
	SequenceIndex    int     `json:"sequenceIndex"`
	ConversionType   *string `json:"conversionType"`
	FineValue        *int    `json:"fineValue"`
	CoarseValue      *string `json:"coarseValue"`
	Wins             int     `json:"wins"`
	Losses           int     `json:"losses"`
	Meanings         []struct {
		Event           string  `json:"event"`
		MinRevenueMinor *int    `json:"minRevenueMinor"`
		Currency        *string `json:"currency"`
	} `json:"meanings"`
}

// KeywordReportParams selects one page of an Apple Ads account's keywords.
type KeywordReportParams struct {
	AdAccountID string `json:"adAccountId"`
	From        string `json:"from"`
	To          string `json:"to"`
	Environment string `json:"environment,omitempty"`
	Limit       int    `json:"limit,omitempty"`
	Cursor      string `json:"cursor,omitempty"`
}

// ConnectAdAccountParams supplies a Meta token or Apple Ads credential JSON in AccessToken.
type ConnectAdAccountParams struct {
	Platform     api.AdPlatform `json:"platform"`
	ExternalID   string         `json:"externalId"`
	AccessToken  string         `json:"accessToken"`
	BackfillDays int            `json:"backfillDays,omitempty"`
}

// The generated request structs encode omitted optional fields as null.
// On patches that can erase stored values, including credentials.
func attributionRequest[T any](ctx context.Context, c *Client, input any, send func(string, *bytes.Reader) (*http.Response, error)) (*T, error) {
	project, err := c.project(ctx)
	if err != nil {
		return nil, err
	}
	body, err := json.Marshal(input)
	if err != nil {
		return nil, err
	}
	var result T
	err = c.call(&result, func() (*http.Response, error) { return send(project, bytes.NewReader(body)) })
	return &result, err
}

// GetSettings reads the measurement settings applied by the SDKs.
func (s *AttributionService) GetSettings(ctx context.Context) (*api.AttributionSettings, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AttributionSettings{}
	err = s.client.call(out, func() (*http.Response, error) { return s.client.core.AttributionGetSettings(ctx, project) })
	return out, err
}

// UpdateSettings applies a partial measurement change.
func (s *AttributionService) UpdateSettings(ctx context.Context, params AttributionSettingsUpdate) (*api.AttributionSettings, error) {
	return attributionRequest[api.AttributionSettings](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AttributionUpdateSettingsWithBody(ctx, project, "application/json", body)
	})
}

// ListInstalls follows all pages matching the filters.
func (s *AttributionService) ListInstalls(ctx context.Context, filters api.AttributionListInstallsParams) ([]api.AppInstall, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	return listAll[api.AppInstall](s.client, func(cursor *string) (*http.Response, error) {
		if cursor != nil {
			filters.Cursor = cursor
		}
		return s.client.core.AttributionListInstalls(ctx, project, &filters)
	})
}

// GetInstall reads one install by its record id.
func (s *AttributionService) GetInstall(ctx context.Context, id string) (*api.AppInstall, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AppInstall{}
	err = s.client.call(out, func() (*http.Response, error) { return s.client.core.AttributionGetInstall(ctx, project, id) })
	return out, err
}

// GetInstallDebug explains the attribution decision for one install.
func (s *AttributionService) GetInstallDebug(ctx context.Context, id string) (*api.AppInstallDebug, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AppInstallDebug{}
	err = s.client.call(out, func() (*http.Response, error) { return s.client.core.AttributionGetInstallDebug(ctx, project, id) })
	return out, err
}

// ListLinks returns active and archived links, newest first.
func (s *AttributionService) ListLinks(ctx context.Context) ([]api.AttributionLink, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	return listAll[api.AttributionLink](s.client, func(cursor *string) (*http.Response, error) {
		return s.client.core.AttributionLinksList(ctx, project, &api.AttributionLinksListParams{Cursor: cursor})
	})
}

// GetLink reads a short link and its click count.
func (s *AttributionService) GetLink(ctx context.Context, id string) (*api.AttributionLink, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AttributionLink{}
	err = s.client.call(out, func() (*http.Response, error) { return s.client.core.AttributionLinksGet(ctx, project, id) })
	return out, err
}

// CreateLink creates a link. Reuse the optional key when retrying the same request.
func (s *AttributionService) CreateLink(ctx context.Context, params CreateAttributionLinkParams, key *string) (*api.AttributionLink, error) {
	return attributionRequest[api.AttributionLink](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AttributionLinksCreateWithBody(ctx, project, &api.AttributionLinksCreateParams{IdempotencyKey: key}, "application/json", body)
	})
}

// UpdateLink applies the supplied changes to an existing link.
func (s *AttributionService) UpdateLink(ctx context.Context, id string, params UpdateAttributionLinkParams) (*api.AttributionLink, error) {
	return attributionRequest[api.AttributionLink](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AttributionLinksUpdateWithBody(ctx, project, id, "application/json", body)
	})
}

// ArchiveLink stops serving the link while reserving its code.
func (s *AttributionService) ArchiveLink(ctx context.Context, id string) (*api.AttributionLink, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AttributionLink{}
	err = s.client.call(out, func() (*http.Response, error) {
		return s.client.core.AttributionLinksArchive(ctx, project, id, &api.AttributionLinksArchiveParams{})
	})
	return out, err
}

// UnarchiveLink resumes serving the original code.
func (s *AttributionService) UnarchiveLink(ctx context.Context, id string) (*api.AttributionLink, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AttributionLink{}
	err = s.client.call(out, func() (*http.Response, error) {
		return s.client.core.AttributionLinksUnarchive(ctx, project, id, &api.AttributionLinksUnarchiveParams{})
	})
	return out, err
}

// LinkQRCode returns an SVG image of the link.
func (s *AttributionService) LinkQRCode(ctx context.Context, id string) ([]byte, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	var out api.AttributionLinkQrCode
	err = s.client.call(&out, func() (*http.Response, error) {
		return s.client.core.AttributionLinksGetQrCode(ctx, project, id)
	})
	return []byte(out.Svg), err
}

// ReportPostbacks reads verified postbacks by UTC day of receipt, inclusive.
func (s *AttributionService) ReportPostbacks(ctx context.Context, from, to string) ([]ApplePostback, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	var out struct {
		Data []ApplePostback `json:"data"`
	}
	err = s.client.call(&out, func() (*http.Response, error) {
		return s.client.core.ApplePostbacksReportPostbacks(ctx, project, api.ApplePostbacksReportPostbacksJSONRequestBody{From: from, To: to})
	})
	return out.Data, err
}

// ReportKeywords returns spend in account minor units and revenue in US cents.
func (s *AttributionService) ReportKeywords(ctx context.Context, params KeywordReportParams) (*api.AdsKeywordsReport, error) {
	return attributionRequest[api.AdsKeywordsReport](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AdsReportKeywordsWithBody(ctx, project, "application/json", body)
	})
}

// ListDestinations reports delivery status without credentials.
func (s *AttributionService) ListDestinations(ctx context.Context) ([]api.AdConversionDestination, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	return listAll[api.AdConversionDestination](s.client, func(cursor *string) (*http.Response, error) {
		return s.client.core.AdConversionDestinationsList(ctx, project, &api.AdConversionDestinationsListParams{Cursor: cursor})
	})
}

// UpsertDestination replaces delivery settings for a network and platform, such as meta_ios.
func (s *AttributionService) UpsertDestination(ctx context.Context, key string, params ConversionDestinationParams) (*api.AdConversionDestination, error) {
	if params.Events == nil {
		params.Events = []ConversionEvent{}
	}
	return attributionRequest[api.AdConversionDestination](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AdConversionDestinationsUpsertWithBody(ctx, project, key, "application/json", body)
	})
}

// DeleteDestination cancels outstanding delivery and removes the destination.
func (s *AttributionService) DeleteDestination(ctx context.Context, id string) error {
	project, err := s.client.project(ctx)
	if err != nil {
		return err
	}
	return s.client.call(nil, func() (*http.Response, error) { return s.client.core.AdConversionDestinationsDelete(ctx, project, id) })
}

// TestDestination sends a synthetic install to an isolated Meta dataset. Reuse key on retry.
func (s *AttributionService) TestDestination(ctx context.Context, id, code, key string) (*api.AdConversionDestination, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AdConversionDestination{}
	err = s.client.call(out, func() (*http.Response, error) {
		params := &api.AdConversionDestinationsTestParams{}
		if key != "" {
			params.IdempotencyKey = &key
		}
		return s.client.core.AdConversionDestinationsTest(ctx, project, id, params, api.AdConversionDestinationsTestJSONRequestBody{TestEventCode: code})
	})
	return out, err
}

// ConnectAdAccount connects or refreshes a Meta or Apple Ads account.
func (s *AttributionService) ConnectAdAccount(ctx context.Context, params ConnectAdAccountParams) (*api.AdAccountJsonEncoding, error) {
	return attributionRequest[api.AdAccountJsonEncoding](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AdAccountsCreateWithBody(ctx, project, "application/json", body)
	})
}

// QueryAvailableAdAccounts lists accounts accessible with a Meta token or Apple
// Ads credential JSON. The credential is used only for this lookup.
func (s *AttributionService) QueryAvailableAdAccounts(ctx context.Context, platform api.AdPlatform, accessToken string) (*api.AvailableAdAccountsJsonEncoding, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AvailableAdAccountsJsonEncoding{}
	err = s.client.call(out, func() (*http.Response, error) {
		return s.client.core.AdAccountsQueryAvailable(ctx, project, api.QueryAvailableAdAccountsBodyJsonEncoding{Platform: platform, AccessToken: accessToken})
	})
	return out, err
}
