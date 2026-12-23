package voidhash

import (
	"context"
	"net/http"

	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// RedemptionsService makes links that hand what someone bought through your
// own Stripe checkout to the person who opens them in the app, and lists who
// redeemed them.
type RedemptionsService struct {
	client *Client
}

// CreateRedemptionParams describes the link to make. Only
// StripeCheckoutSessionID is required.
type CreateRedemptionParams struct {
	// StripeCheckoutSessionID is a paid Checkout Session of your own Stripe
	// account.
	StripeCheckoutSessionID string
	// Email is the buyer's address. Voidhash sends no email: webhooks hand it
	// back, so your server can send a new link when one expired.
	Email string
	// Answers is handed to the app that redeems the link, up to 8 KB as JSON.
	Answers map[string]any
	// Reissue makes a link for a session that was already redeemed, which
	// moves the purchase once more. Only for a buyer you have verified.
	Reissue bool
}

// ListRedemptionsParams chooses which redemptions to list. The zero value
// lists all of them; name a person by one of their ids, not both.
type ListRedemptionsParams struct {
	PersonID                string
	DistinctID              string
	StripeCheckoutSessionID string
}

// Create makes a one-time link that works for an hour. Every call makes
// another one, and the first redeemed spends the rest. A session that isn't
// paid, or was redeemed, fails with a 409 [*APIError].
func (s *RedemptionsService) Create(ctx context.Context, params CreateRedemptionParams) (*RedemptionLink, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	body := api.RedemptionsCreateJSONRequestBody{
		StripeCheckoutSessionId: params.StripeCheckoutSessionID,
		Email:                   optional(params.Email),
	}
	if params.Answers != nil {
		body.Answers = &params.Answers
	}
	if params.Reissue {
		body.IsReissue = &params.Reissue
	}
	link := &RedemptionLink{}
	err = s.client.call(link, func() (*http.Response, error) {
		return s.client.core.RedemptionsCreate(ctx, projectID, body)
	})
	return link, err
}

// List returns the web purchases a link was made for, newest first, with who
// redeemed them and when.
func (s *RedemptionsService) List(ctx context.Context, params ListRedemptionsParams) ([]Redemption, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	return listAll[Redemption](s.client, func(cursor *string) (*http.Response, error) {
		return s.client.core.RedemptionsList(ctx, projectID, &api.RedemptionsListParams{
			Cursor:                  cursor,
			PersonId:                optional(params.PersonID),
			DistinctId:              optional(params.DistinctID),
			StripeCheckoutSessionId: optional(params.StripeCheckoutSessionID),
		})
	})
}

// Get reads one redemption. An unknown one fails with a 404 [*APIError].
func (s *RedemptionsService) Get(ctx context.Context, redemptionID string) (*Redemption, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	redemption := &Redemption{}
	err = s.client.call(redemption, func() (*http.Response, error) {
		return s.client.core.RedemptionsGet(ctx, projectID, redemptionID)
	})
	return redemption, err
}
