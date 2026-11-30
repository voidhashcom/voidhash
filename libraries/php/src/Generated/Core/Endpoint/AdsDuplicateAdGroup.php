<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdsDuplicateAdGroup extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $adGroupId;
    /**
     * Copies an ad group with its live ads, all paused, into its own campaign or another of the same account. A copy with its own budget fits only a campaign without one. A repeat makes another copy. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_group_not_found`). Fails with `not_found` (`campaign_not_found`). Fails with `conflict` (`ad_write_outcome_unknown`) when the platform did not answer, so it may or may not have been made: look at the account's campaigns before sending anything again. Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adGroupId The platform's id of the ad group (Meta: ad set).
     * @param \Voidhash\Generated\Core\Model\DuplicateAdGroupBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $adGroupId, \Voidhash\Generated\Core\Model\DuplicateAdGroupBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->adGroupId = $adGroupId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{adGroupId}'], [$this->projectId, $this->adGroupId], '/api/v1/projects/{projectId}/ads/ad-groups/{adGroupId}/duplicate');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\DuplicateAdGroupBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupServiceUnavailableException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdGroupJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdGroupJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDuplicateAdGroupServiceUnavailableException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnavailableErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}