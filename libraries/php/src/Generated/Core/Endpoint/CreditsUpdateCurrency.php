<?php

namespace Voidhash\Generated\Core\Endpoint;

class CreditsUpdateCurrency extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $creditCurrencyId;
    /**
     * Renames a credit currency. Its code cannot change. Fails with `not_found` (`credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $creditCurrencyId The currency's id, `cred_cur_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateCreditCurrencyBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $creditCurrencyId, \Voidhash\Generated\Core\Model\UpdateCreditCurrencyBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->creditCurrencyId = $creditCurrencyId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{creditCurrencyId}'], [$this->projectId, $this->creditCurrencyId], '/api/v1/projects/{projectId}/credit-currencies/{creditCurrencyId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\UpdateCreditCurrencyBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\CreditCurrencyJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\CreditCurrencyJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsUpdateCurrencyInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}