<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdAccountsActivateManagement extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $adAccountId;
    /**
     * Turns on creating and changing the account's ads through Voidhash, with the daily budget limit every budget set through it is held within, once the platform confirms that the account's token may manage ads. Turning it on again sets the limit. Only a person can, in Studio: the limit is there to catch a script's or an agent's mistake. Fails with `permission_denied` (`permission_denied`) for the CLI, a secret key, a bot or an AI agent. Fails with `invalid_request` (`invalid_ad_settings`) for a limit that cannot be used, `not_found` (`ad_account_not_found`), `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, where `message` says which permissions it lacks and how to connect the account again, `invalid_request` (`ad_platform_rejected`) when the platform refuses the check, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param \Voidhash\Generated\Core\Model\ActivateAdManagementBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $adAccountId, \Voidhash\Generated\Core\Model\ActivateAdManagementBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->adAccountId = $adAccountId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{adAccountId}'], [$this->projectId, $this->adAccountId], '/api/v1/projects/{projectId}/ads/accounts/{adAccountId}/activate-management');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\ActivateAdManagementBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementServiceUnavailableException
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
            throw new \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsActivateManagementServiceUnavailableException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnavailableErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}