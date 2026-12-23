package voidhash

import (
	"context"
	"net/http"

	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// ReferralsService reads the project's referral programs, the friends who
// joined, and their rewards. A secret key reads and cancels those of its own
// environment.
type ReferralsService struct {
	client *Client
}

// Programs returns every referral program of the project, oldest first, ones
// that are off included.
func (s *ReferralsService) Programs(ctx context.Context) ([]ReferralProgram, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	return listAll[ReferralProgram](s.client, func(cursor *string) (*http.Response, error) {
		return s.client.core.ReferralsListPrograms(ctx, projectID, &api.ReferralsListProgramsParams{Cursor: cursor})
	})
}

// ReferralPage is one page of referrals.
type ReferralPage struct {
	// Referrals are the friends who joined, newest first.
	Referrals []Referral
	// NextCursor reads the next page, or is nil on the last one.
	NextCursor *string
}

// List returns one page of the friends who joined, newest first, with both
// people's rewards: all of them, a program's, or those of the person
// DistinctId or PersonId names, as inviter or friend.
func (s *ReferralsService) List(ctx context.Context, params ListReferralsParams) (*ReferralPage, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	current := page[Referral]{}
	err = s.client.call(&current, func() (*http.Response, error) {
		return s.client.core.ReferralsList(ctx, projectID, &params)
	})
	if err != nil {
		return nil, err
	}
	result := &ReferralPage{Referrals: current.Data}
	if current.PageInfo.HasNextPage {
		result.NextCursor = current.PageInfo.EndCursor
	}
	return result, nil
}

// CancelReward cancels a reward that is still waiting, for good, and returns
// its referral. The other person's reward is not touched. A reward that was
// given already fails with a 409 [*APIError].
func (s *ReferralsService) CancelReward(ctx context.Context, rewardID string) (*Referral, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	response := &Referral{}
	err = s.client.call(response, func() (*http.Response, error) {
		return s.client.core.ReferralsCancelReward(ctx, projectID, rewardID)
	})
	if err != nil {
		return nil, err
	}
	return response, nil
}
