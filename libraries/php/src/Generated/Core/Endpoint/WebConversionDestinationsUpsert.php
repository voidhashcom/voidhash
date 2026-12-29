<?php

namespace Voidhash\Generated\Core\Endpoint;

class WebConversionDestinationsUpsert extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $destinationKey;
    /**
     * Saves the destination of one website. Payments made before it is turned on, test payments and imports are never sent. While it sends paid charges, Purchases only leaves the chosen payment providers' charges to it. Fails with `invalid_request` (`invalid_web_conversion_destination` or `encryption_unavailable`) and `conflict` (`payment_provider_in_use`) when another website already sends a chosen provider's payments. Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationKey The network and the website's host, such as meta_shop.example.com.
     * @param \Voidhash\Generated\Core\Model\WebConversionDestinationSettings $requestBody
     */
    public function __construct(string $projectId, string $destinationKey, \Voidhash\Generated\Core\Model\WebConversionDestinationSettings $requestBody)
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
        return str_replace(['{projectId}', '{destinationKey}'], [$this->projectId, $this->destinationKey], '/api/v1/projects/{projectId}/web-conversion-destinations/{destinationKey}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\WebConversionDestinationSettings) {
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
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\WebConversionDestination
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\WebConversionDestination', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsUpsertInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}