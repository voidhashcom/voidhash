<?php

namespace Voidhash\Generated\Core\Endpoint;

class CreditsCreateTransaction extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    /**
     * Gives a person credits (positive amounts) or spends them (negative amounts), all currencies together or not at all. When the person has too few of any, nothing changes and the answer has the status `insufficient_balance` and their balances. Credits that expire first are spent first. Name the person by exactly one of `personId` or `distinctId`. A secret key changes credits of its own environment; a person's own credentials change `production`, or `test` with `x-environment: test`. Repeating the request with the same `Idempotency-Key` answers what the first one did; a request that found too few credits is not remembered, so the same key works once the person has more. Fails with `not_found` (`person_not_found`) for an unknown or erased person. Fails with `conflict` (`idempotency_key_reused`) for a key already used for another change, and `conflict` (`credit_currency_archived`) when adding an archived currency. Fails with `invalid_request` (`credit_currency_unknown`) for a currency the project does not have, `invalid_request` (`credit_amount_invalid`) for an amount that is not a whole number other than 0, `invalid_request` (`credit_expiry_invalid`) for an `expiresAt` that has passed or comes with nothing to add, `invalid_request` (`credit_reason_required`) without a reason when using a person's own credentials, `invalid_request` (`credit_environment_required`) with `x-environment: all`, `invalid_request` (`credit_person_required`) when no person is named and `invalid_request` (`credit_person_ambiguous`) when both ids are sent.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateCreditTransactionBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key": string, //Names this change, so sending the request again answers what it did instead of changing the credits again. Use one key per thing you charge or give for, such as the job's id. Keys are kept per project and environment.
     * } $headerParameters
     */
    public function __construct(string $projectId, \Voidhash\Generated\Core\Model\CreateCreditTransactionBodyJsonEncoding $requestBody, array $headerParameters = [])
    {
        $this->projectId = $projectId;
        $this->body = $requestBody;
        $this->headerParameters = $headerParameters;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}'], [$this->projectId], '/api/v1/projects/{projectId}/credit-transactions');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\CreateCreditTransactionBodyJsonEncoding) {
            return [['Content-Type' => ['application/json']], $serializer->serialize($this->body, 'json')];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['idempotency-key']);
        $optionsResolver->setRequired(['idempotency-key']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('idempotency-key', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionConflictException
     * @throws \Voidhash\Generated\Core\Exception\CreditsCreateTransactionInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\CreditTransactionResultJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\CreditTransactionResultJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsCreateTransactionBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsCreateTransactionUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsCreateTransactionForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsCreateTransactionNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsCreateTransactionConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsCreateTransactionInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}