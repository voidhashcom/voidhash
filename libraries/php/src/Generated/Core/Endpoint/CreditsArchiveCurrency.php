<?php

namespace Voidhash\Generated\Core\Endpoint;

class CreditsArchiveCurrency extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $creditCurrencyId;
    /**
     * Archives a credit currency: products stop adding it and nobody can be given more. What people have left stays and can be spent. Archiving an archived currency changes nothing. Fails with `not_found` (`credit_currency_not_found`).
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $creditCurrencyId The currency's id, `cred_cur_...`.
     */
    public function __construct(string $projectId, string $creditCurrencyId)
    {
        $this->projectId = $projectId;
        $this->creditCurrencyId = $creditCurrencyId;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{creditCurrencyId}'], [$this->projectId, $this->creditCurrencyId], '/api/v1/projects/{projectId}/credit-currencies/{creditCurrencyId}/archive');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyInternalServerErrorException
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
            throw new \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\CreditsArchiveCurrencyInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}