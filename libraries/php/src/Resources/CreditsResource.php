<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\CreateCreditTransactionBodyJsonEncoding;
use Voidhash\Generated\Core\Model\CreditTransactionJsonEncoding;
use Voidhash\Generated\Core\Model\CreditTransactionResultJsonEncoding;
use Voidhash\Internal\ProjectScope;

/**
 * Reads and changes what persons have of the project's credit currencies. A
 * secret key acts on the credits of its own environment.
 */
final class CreditsResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    /**
     * What the person has left of each currency, by currency code.
     *
     * @return array<string, int>
     *
     * @throws ApiException with code `person_not_found` for a distinct id
     *         Voidhash has never seen
     */
    public function balances(string $distinctId): array
    {
        $response = $this->core->creditsGetBalances($this->project->id(), ['distinctId' => $distinctId])
            ?? throw ApiException::unexpectedResponse();

        return iterator_to_array($response->getBalances());
    }

    /**
     * Gives a person credits, with positive amounts, or spends them, with
     * negative ones: every currency together or none.
     *
     * A person with too few credits is not an error: nothing changes, and the
     * result's status is `insufficient_balance` with their balances.
     * `$idempotencyKey` names the change, such as the id of the job it pays
     * for, so sending it again answers what it did instead of charging twice.
     */
    public function createTransaction(
        CreateCreditTransactionBodyJsonEncoding $transaction,
        string $idempotencyKey,
    ): CreditTransactionResultJsonEncoding {
        return $this->core->creditsCreateTransaction(
            $this->project->id(),
            $transaction,
            ['idempotency-key' => $idempotencyKey],
        ) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * The latest changes of a person's credits, newest first: one page of at
     * most `$limit`, 1 to 100.
     *
     * @return list<CreditTransactionJsonEncoding>
     */
    public function transactions(string $distinctId, int $limit = 100): array
    {
        $page = $this->core->creditsListTransactions(
            $this->project->id(),
            ['distinctId' => $distinctId, 'limit' => $limit],
        ) ?? throw ApiException::unexpectedResponse();

        return $page->getData();
    }
}
