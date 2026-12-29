<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdMeasurementScopesUpdate extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $scopeId;
    /**
     * Renames a scope or replaces its filters. Fails with `not_found` (`ad_measurement_scope_not_found`). Fails with `invalid_request` (`invalid_ad_measurement_scope`) for filters that name nothing or a payment provider of another project, and `conflict` (`ad_measurement_scope_name_taken`). Needs `project:ads:manage`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $scopeId The scope's id, beginning with admscope_.
     * @param \Voidhash\Generated\Core\Model\UpdateAdMeasurementScopeBody $requestBody
     */
    public function __construct(string $projectId, string $scopeId, \Voidhash\Generated\Core\Model\UpdateAdMeasurementScopeBody $requestBody)
    {
        $this->projectId = $projectId;
        $this->scopeId = $scopeId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{scopeId}'], [$this->projectId, $this->scopeId], '/api/v1/projects/{projectId}/ad-measurement-scopes/{scopeId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\UpdateAdMeasurementScopeBody) {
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
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdMeasurementScope
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdMeasurementScope', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdMeasurementScopesUpdateInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}