<?php

namespace Voidhash\Generated\Core\Endpoint;

class WebConversionDestinationsGetEvent extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $destinationId;
    protected $transactionId;
    /**
     * Reads the event name and id the server uses for one payment, for the browser Pixel to send the same ones so that Meta counts the payment once. Call it from your server, never from the browser. A new payment takes a few seconds to arrive. Fails with `not_found` (`web_conversion_not_found`) until then. Needs `project:ads:read`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationId The destination's id, beginning with wcdest_.
     * @param string $transactionId The payment's id in Voidhash, or the payment provider's own id of it.
     */
    public function __construct(string $projectId, string $destinationId, string $transactionId)
    {
        $this->projectId = $projectId;
        $this->destinationId = $destinationId;
        $this->transactionId = $transactionId;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{destinationId}', '{transactionId}'], [$this->projectId, $this->destinationId, $this->transactionId], '/api/v1/projects/{projectId}/web-conversion-destinations/{destinationId}/events/{transactionId}');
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
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventConflictException
     * @throws \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\WebConversionEvent
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\WebConversionEvent', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\WebConversionDestinationsGetEventInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}