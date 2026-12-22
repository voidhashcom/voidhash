<?php

namespace Voidhash\Generated\Core\Endpoint;

class ProductsUpsertCredit extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $productId;
    protected $creditCurrencyId;
    /**
     * Makes purchases and renewals of the product add credits of the currency, or changes how many. It counts for charges made from now on; subscribers get their first credits at their next renewal. Fails with `invalid_request` (`credit_amount_invalid`) for an amount out of range, `invalid_request` (`credit_subscription_only`) for a trial amount or `period_end` on a one-time product, and `conflict` (`credit_currency_archived`) when adding an archived currency. Fails with `not_found` (`product_not_found`, `credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $productId The product's id, `prod_...`.
     * @param string $creditCurrencyId The id of the credit currency, `cred_cur_...`.
     * @param \Voidhash\Generated\Core\Model\UpsertProductCreditBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $productId, string $creditCurrencyId, \Voidhash\Generated\Core\Model\UpsertProductCreditBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->productId = $productId;
        $this->creditCurrencyId = $creditCurrencyId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{productId}', '{creditCurrencyId}'], [$this->projectId, $this->productId, $this->creditCurrencyId], '/api/v1/projects/{projectId}/products/{productId}/credits/{creditCurrencyId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\UpsertProductCreditBodyJsonEncoding) {
            return [['Content-Type' => ['application/json']], $serializer->serialize($this->body, 'json')];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditConflictException
     * @throws \Voidhash\Generated\Core\Exception\ProductsUpsertCreditInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\ProductCreditJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ProductCreditJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ProductsUpsertCreditBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ProductsUpsertCreditUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ProductsUpsertCreditForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ProductsUpsertCreditNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ProductsUpsertCreditConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ProductsUpsertCreditInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}