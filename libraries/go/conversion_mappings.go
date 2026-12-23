package voidhash

import (
	"bytes"
	"context"
	"net/http"

	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// CreateConversionMappingParams sends one of your own events to an ad network
// as a conversion, for people who allow ad data sharing.
type CreateConversionMappingParams struct {
	// Event is the exact name of an event your app or server captures.
	Event string `json:"event"`
	// Network is "meta", "google" or "tiktok".
	Network string `json:"network"`
	// SendAs is the network's name for the event, or one of your own.
	SendAs string `json:"sendAs"`
	// ValueProperty names the property that holds the event's value, a number
	// in major units such as 4.99. Leave it nil to send no value.
	ValueProperty *string `json:"valueProperty,omitempty"`
	// Currency is the currency of every value. Set either it or CurrencyProperty.
	Currency *string `json:"currency,omitempty"`
	// CurrencyProperty names the property that holds the value's currency.
	CurrencyProperty *string `json:"currencyProperty,omitempty"`
	// IsEnabled is true when nil.
	IsEnabled *bool `json:"isEnabled,omitempty"`
}

// UpdateConversionMappingParams changes only the supplied settings. To clear
// one, pass a pointer to a nil pointer.
type UpdateConversionMappingParams struct {
	SendAs           *string  `json:"sendAs,omitempty"`
	ValueProperty    **string `json:"valueProperty,omitempty"`
	Currency         **string `json:"currency,omitempty"`
	CurrencyProperty **string `json:"currencyProperty,omitempty"`
	IsEnabled        *bool    `json:"isEnabled,omitempty"`
}

// ListConversionMappings returns your own events that are sent to ad networks,
// with what became of them in the last seven days.
func (s *AttributionService) ListConversionMappings(ctx context.Context) ([]api.AdConversionMapping, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	return listAll[api.AdConversionMapping](s.client, func(cursor *string) (*http.Response, error) {
		return s.client.core.AdConversionMappingsList(ctx, project, &api.AdConversionMappingsListParams{Cursor: cursor})
	})
}

// GetConversionMapping reads one mapping with its last seven days.
func (s *AttributionService) GetConversionMapping(ctx context.Context, id string) (*api.AdConversionMapping, error) {
	project, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	out := &api.AdConversionMapping{}
	err = s.client.call(out, func() (*http.Response, error) { return s.client.core.AdConversionMappingsGet(ctx, project, id) })
	return out, err
}

// CreateConversionMapping sends an event from now on, never earlier ones.
// Reuse the optional key when retrying the same request.
func (s *AttributionService) CreateConversionMapping(ctx context.Context, params CreateConversionMappingParams, key *string) (*api.AdConversionMapping, error) {
	return attributionRequest[api.AdConversionMapping](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AdConversionMappingsCreateWithBody(ctx, project, &api.AdConversionMappingsCreateParams{IdempotencyKey: key}, "application/json", body)
	})
}

// UpdateConversionMapping changes how later events are sent. Turning a mapping
// off drops its waiting events; turning it on again starts from now.
func (s *AttributionService) UpdateConversionMapping(ctx context.Context, id string, params UpdateConversionMappingParams) (*api.AdConversionMapping, error) {
	return attributionRequest[api.AdConversionMapping](ctx, s.client, params, func(project string, body *bytes.Reader) (*http.Response, error) {
		return s.client.core.AdConversionMappingsUpdateWithBody(ctx, project, id, "application/json", body)
	})
}

// DeleteConversionMapping stops sending the event and drops what is waiting.
func (s *AttributionService) DeleteConversionMapping(ctx context.Context, id string) error {
	project, err := s.client.project(ctx)
	if err != nil {
		return err
	}
	return s.client.call(nil, func() (*http.Response, error) { return s.client.core.AdConversionMappingsDelete(ctx, project, id) })
}
