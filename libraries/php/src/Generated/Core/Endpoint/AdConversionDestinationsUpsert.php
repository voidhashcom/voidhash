<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdConversionDestinationsUpsert extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $destinationKey;
    /**
     * Saves a destination, clears its pause and retries recent refusals. Selecting paid Meta events replaces legacy delivery for new charges on this platform. Requires project:ads:manage. Invalid settings return invalid_conversion_destination, encryption_unavailable or google_token_missing.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationKey The network and platform separated by an underscore, such as meta_ios or google_android.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationKeyPutBody $requestBody
     */
    public function __construct(string $projectId, string $destinationKey, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationKeyPutBody $requestBody)
    {
        $this->projectId = $projectId;
        $this->destinationKey = $destinationKey;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{destinationKey}'], [$this->projectId, $this->destinationKey], '/api/v1/projects/{projectId}/ad-conversion-destinations/{destinationKey}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationKeyPutBody) {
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
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdConversionDestination
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdConversionDestination', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsUpsertInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}