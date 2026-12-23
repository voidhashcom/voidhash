<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdConversionMappingsUpdate extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $mappingId;
    /**
     * Changes the supplied settings for events received from now on. A mapping's event and network can't change. Turning a mapping off cancels its events that are still waiting, and turning it on again starts from now. Requires project:ads:manage. Fails with `not_found` (`conversion_mapping_not_found`) and with `invalid_request` (`invalid_conversion_mapping`) for a setting the network would refuse.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $mappingId The mapping's id, beginning with acmap_.
     * @param \Voidhash\Generated\Core\Model\UpdateAdConversionMappingBody $requestBody
     */
    public function __construct(string $projectId, string $mappingId, \Voidhash\Generated\Core\Model\UpdateAdConversionMappingBody $requestBody)
    {
        $this->projectId = $projectId;
        $this->mappingId = $mappingId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{mappingId}'], [$this->projectId, $this->mappingId], '/api/v1/projects/{projectId}/ad-conversion-mappings/{mappingId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\UpdateAdConversionMappingBody) {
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
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdConversionMapping
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdConversionMapping', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionMappingsUpdateInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}