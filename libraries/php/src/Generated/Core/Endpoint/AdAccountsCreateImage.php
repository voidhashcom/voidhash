<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdAccountsCreateImage extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $adAccountId;
    /**
     * Registers an image of the project's asset library with the ad account, so a new creative can show it. Registering the same image again answers the same one, so it is safe to repeat. Reading the asset needs `project:files:read`. Fails with `not_found` (`ad_account_not_found`), `not_found` (`asset_not_found`), `invalid_request` (`invalid_ad_request`) for anything but a JPEG or PNG of up to 30 MB, `conflict` (`ad_management_disabled`) while managing ads is off for the account, `conflict` (`ad_account_reconnect_required`) when the account's token no longer works or may not manage ads, `invalid_request` (`ad_platform_rejected`) when the platform refuses the image, and `unavailable` (`ad_platform_unavailable`) when the platform cannot be reached or limits requests, with `Retry-After` when it says for how long. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAccountId The connected ad account's id in Voidhash, `ad_acct_...`.
     * @param \Voidhash\Generated\Core\Model\CreateAdImageBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $adAccountId, \Voidhash\Generated\Core\Model\CreateAdImageBodyJsonEncoding $requestBody)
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
        return str_replace(['{projectId}', '{adAccountId}'], [$this->projectId, $this->adAccountId], '/api/v1/projects/{projectId}/ads/accounts/{adAccountId}/images');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\CreateAdImageBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\AdAccountsCreateImageServiceUnavailableException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdImageJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdImageJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsCreateImageBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsCreateImageUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsCreateImageForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsCreateImageNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsCreateImageConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsCreateImageInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAccountsCreateImageServiceUnavailableException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnavailableErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}