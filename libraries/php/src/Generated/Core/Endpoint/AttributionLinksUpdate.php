<?php

namespace Voidhash\Generated\Core\Endpoint;

class AttributionLinksUpdate extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $attributionLinkId;
    /**
     * Changes the supplied fields, replacing maps and the preview as a whole. Needs project:ads:manage. A link created in the app can't be changed. Invalid fields fail with invalid_attribution_link.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $attributionLinkId The link's id, beginning with alink_.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksAttributionLinkIdPatchBody $requestBody
     */
    public function __construct(string $projectId, string $attributionLinkId, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksAttributionLinkIdPatchBody $requestBody)
    {
        $this->projectId = $projectId;
        $this->attributionLinkId = $attributionLinkId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{attributionLinkId}'], [$this->projectId, $this->attributionLinkId], '/api/v1/projects/{projectId}/attribution-links/{attributionLinkId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksAttributionLinkIdPatchBody) {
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
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AttributionLinksUpdateInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AttributionLink
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AttributionLink', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AttributionLinksUpdateBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AttributionLinksUpdateUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AttributionLinksUpdateForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AttributionLinksUpdateNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AttributionLinksUpdateInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}