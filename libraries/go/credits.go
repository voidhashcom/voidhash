package voidhash

import (
	"context"
	"net/http"

	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// CreditsService reads and changes what persons have of the project's credit
// currencies. A secret key acts on the credits of its own environment.
type CreditsService struct {
	client *Client
}

// Balances returns what the person has left of each currency, by currency
// code. An unknown distinct id fails with a 404 [*APIError].
func (s *CreditsService) Balances(ctx context.Context, distinctID string) (map[string]int, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	response := &api.CreditBalancesJsonEncoding{}
	err = s.client.call(response, func() (*http.Response, error) {
		return s.client.core.CreditsGetBalances(ctx, projectID, &api.CreditsGetBalancesParams{DistinctId: &distinctID})
	})
	if err != nil {
		return nil, err
	}
	return response.Balances, nil
}

// CreateTransaction gives a person credits, with positive amounts, or spends
// them, with negative ones: every currency together or none.
//
// A person with too few credits is not an error: nothing changes, and the
// result's Status is [CreditTransactionInsufficientBalance] with their
// Balances. idempotencyKey names the change, such as the id of the job it
// pays for, so sending it again answers what it did instead of charging
// twice.
func (s *CreditsService) CreateTransaction(ctx context.Context, transaction CreateCreditTransactionParams, idempotencyKey string) (*CreditTransactionResult, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	response := &CreditTransactionResult{}
	err = s.client.call(response, func() (*http.Response, error) {
		return s.client.core.CreditsCreateTransaction(ctx, projectID, &api.CreditsCreateTransactionParams{IdempotencyKey: idempotencyKey}, transaction)
	})
	return response, err
}

// CreditTransactionPage is one page of a person's credit transactions.
type CreditTransactionPage struct {
	// Transactions are the changes of their credits, newest first.
	Transactions []CreditTransaction
	// NextCursor reads the next page, or is nil on the last one.
	NextCursor *string
}

// Transactions returns one page of the changes of a person's credits, newest
// first. Name the person by exactly one of DistinctId and PersonId.
func (s *CreditsService) Transactions(ctx context.Context, params ListCreditTransactionsParams) (*CreditTransactionPage, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	current := page[CreditTransaction]{}
	err = s.client.call(&current, func() (*http.Response, error) {
		return s.client.core.CreditsListTransactions(ctx, projectID, &params)
	})
	if err != nil {
		return nil, err
	}
	result := &CreditTransactionPage{Transactions: current.Data}
	if current.PageInfo.HasNextPage {
		result.NextCursor = current.PageInfo.EndCursor
	}
	return result, nil
}
