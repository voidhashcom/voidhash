<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdAudiencesRevoke extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $adAudienceId;
    /**
     * Stops uploads and queues removal of the members and owned list. Supply a fresh Google sign-in if cleanup lost access. The audience disappears after confirmation. Requires project:ads:manage, project:analytics:read and project:persons:read.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $adAudienceId The audience id, beginning with adaud_.
     * @param \Voidhash\Generated\Core\Model\RevokeAdAudienceBody $requestBody
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of 1–255 characters for this operation.
     * } $headerParameters
     */
    public function __construct(string $projectId, string $adAudienceId, \Voidhash\Generated\Core\Model\RevokeAdAudienceBody $requestBody, array $headerParameters = [])
    {
        $this->projectId = $projectId;
        $this->adAudienceId = $adAudienceId;
        $this->body = $requestBody;
        $this->headerParameters = $headerParameters;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{adAudienceId}'], [$this->projectId, $this->adAudienceId], '/api/v1/projects/{projectId}/ad-audiences/{adAudienceId}/revoke');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\RevokeAdAudienceBody) {
            return [['Content-Type' => ['application/json']], $serializer->serialize($this->body, 'json')];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['idempotency-key']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('idempotency-key', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdAudiencesRevokeInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdAudience
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (202 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdAudience', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAudiencesRevokeBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAudiencesRevokeUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAudiencesRevokeForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAudiencesRevokeNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdAudiencesRevokeInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}