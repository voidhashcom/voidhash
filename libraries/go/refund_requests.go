package voidhash

import (
	"context"
	"net/http"

	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// What the App Store can be told about a refund request. It decides itself.
const (
	// RefundGrant asks it to refund the purchase in full.
	RefundGrant = api.RefundPreferenceGrant
	// RefundDecline asks it to decline the refund.
	RefundDecline = api.RefundPreferenceDecline
	// RefundGrantProrated asks it to refund the unused part of an
	// auto-renewable subscription.
	RefundGrantProrated = api.RefundPreferenceGrantProrated
	// RefundNoPreference sends the facts about the purchase without a
	// preference.
	RefundNoPreference = api.RefundPreferenceNone
)

// RefundRequestsService lists the refunds people asked the App Store for and
// sets what it is told about one person's requests.
type RefundRequestsService struct {
	client *Client
}

// ListRefundRequestsParams chooses whose requests to list, by either id; the
// zero value lists everyone's.
type ListRefundRequestsParams struct {
	PersonID   string
	DistinctID string
}

// RefundPerson names a person by exactly one of their ids.
type RefundPerson struct {
	PersonID   string
	DistinctID string
}

// List returns the refund requests, newest first, with what the store was
// told and what it decided. A person nobody knows has none.
func (s *RefundRequestsService) List(ctx context.Context, params ListRefundRequestsParams) ([]RefundRequest, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	return listAll[RefundRequest](s.client, func(cursor *string) (*http.Response, error) {
		return s.client.core.RefundRequestsList(ctx, projectID, &api.RefundRequestsListParams{
			Cursor:     cursor,
			PersonId:   optional(params.PersonID),
			DistinctId: optional(params.DistinctID),
		})
	})
}

// GetPreference reads what was set for a person's refund requests. An unknown
// person fails with a 404 [*APIError].
func (s *RefundRequestsService) GetPreference(ctx context.Context, person RefundPerson) (*PersonRefundPreference, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	preference := &PersonRefundPreference{}
	err = s.client.call(preference, func() (*http.Response, error) {
		return s.client.core.RefundRequestsGetPreference(ctx, projectID, &api.RefundRequestsGetPreferenceParams{
			PersonId:   optional(person.PersonID),
			DistinctId: optional(person.DistinctID),
		})
	})
	return preference, err
}

// SetPreference sets what the store is told about a person's refund requests,
// whatever the project's policies say. It applies to requests not decided
// yet, never replaces the person's consent, and does nothing while answering
// is off. An unknown person fails with a 404 [*APIError].
func (s *RefundRequestsService) SetPreference(ctx context.Context, person RefundPerson, preference RefundPreference) (*PersonRefundPreference, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	set := &PersonRefundPreference{}
	err = s.client.call(set, func() (*http.Response, error) {
		return s.client.core.RefundRequestsSetPreference(ctx, projectID, api.RefundRequestsSetPreferenceJSONRequestBody{
			PersonId:   optional(person.PersonID),
			DistinctId: optional(person.DistinctID),
			Preference: api.SetRefundPreferenceBodyJsonEncodingPreference(preference),
		})
	})
	return set, err
}

// ClearPreference removes what was set for a person, so the project's
// policies decide again. Clearing what isn't set changes nothing.
func (s *RefundRequestsService) ClearPreference(ctx context.Context, person RefundPerson) error {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return err
	}
	return s.client.call(nil, func() (*http.Response, error) {
		return s.client.core.RefundRequestsClearPreference(ctx, projectID, &api.RefundRequestsClearPreferenceParams{
			PersonId:   optional(person.PersonID),
			DistinctId: optional(person.DistinctID),
		})
	})
}

// optional is the pointer the generated client takes for a value that may be
// left out: nil for an empty one.
func optional(value string) *string {
	if value == "" {
		return nil
	}
	return &value
}
