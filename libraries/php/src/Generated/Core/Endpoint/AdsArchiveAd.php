<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdsArchiveAd extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $adId;
    /**
     * Archives an ad. It stops delivering and keeps its numbers, and can afterwards only be deleted. This cannot be undone. The answer is the object as read back from the platform. When only reading it back fails, the change was made all the same: the answer then shows what was asked for, with the delivery reason `not_read_back` and, unless it is paused or removed, the delivery status `unknown`, until the next sync. Fails with `not_found` (`ad_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adId The platform's id of the ad.
     */
    public function __construct(string $projectId, string $adId)
    {
        $this->projectId = $projectId;
        $this->adId = $adId;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{adId}'], [$this->projectId, $this->adId], '/api/v1/projects/{projectId}/ads/ads/{adId}/archive');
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
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsArchiveAdServiceUnavailableException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsArchiveAdBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsArchiveAdUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsArchiveAdForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsArchiveAdNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsArchiveAdConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsArchiveAdInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsArchiveAdServiceUnavailableException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnavailableErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}