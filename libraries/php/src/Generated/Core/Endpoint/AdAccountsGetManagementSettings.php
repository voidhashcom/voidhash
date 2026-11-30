<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdAccountsGetManagementSettings extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $adAccountId;
    /**
     * Reads whether the account's ads can be created and changed through Voidhash, what new ads use unless a request says otherwise, and the daily budget limit. Fails with `not_found` (`ad_account_not_found`). Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     */
    public function __construct(string $projectId, string $adAccountId)
    {
        $this->projectId = $projectId;
        $this->adAccountId = $adAccountId;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{adAccountId}'], [$this->projectId, $this->adAccountId], '/api/v1/projects/{projectId}/ads/accounts/{adAccountId}/management-settings');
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
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsGetManagementSettingsInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}