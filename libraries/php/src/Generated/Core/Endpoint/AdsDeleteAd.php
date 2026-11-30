<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdsDeleteAd extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $adId;
    /**
     * Deletes an ad from the platform, for good. Its numbers stay in the reports. Fails with `not_found` (`ad_not_found`). Fails with `conflict` (`ad_management_disabled`) while managing ads through Voidhash is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`invalid_ad_request`) for a request that breaks a rule, where `message` says what to change, `invalid_request` (`ad_platform_rejected`) when the platform refuses it, with its own explanation in `message`, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long; nothing was changed then. Needs `project:ads:manage` and `project:ads:read`.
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
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{adId}'], [$this->projectId, $this->adId], '/api/v1/projects/{projectId}/ads/ads/{adId}');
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
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdsDeleteAdServiceUnavailableException
     *
     * @return null
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (204 === $status) {
            return null;
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDeleteAdBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDeleteAdUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDeleteAdForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDeleteAdNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDeleteAdConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDeleteAdInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdsDeleteAdServiceUnavailableException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnavailableErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}