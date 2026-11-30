<?php

namespace Voidhash\Generated\Core\Endpoint;

class FeatureFlagsRemoveOverride extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $featureFlagId;
    protected $identity;
    /**
     * Removes one end user's or cohort's override in an `environment`, so the flag evaluates for them as for anyone. Fails with `not_found` (`feature_flag_override_not_found`) when there is none.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $featureFlagId The flag's id, `ff_...`.
     * @param string $identity The end user, as `{identityType}:{identityValue}` with the value percent-encoded, such as `email:alice@example.com`; or a static cohort, as `cohort:{cohortId}`.
     * @param array{
     *    "environment"?: string, //The environment whose overrides are meant: `production`, the default, or `test`. Setting or removing one in `test` gives test a configuration of its own, started from production's.
     * } $queryParameters
     */
    public function __construct(string $projectId, string $featureFlagId, string $identity, array $queryParameters = [])
    {
        $this->projectId = $projectId;
        $this->featureFlagId = $featureFlagId;
        $this->identity = $identity;
        $this->queryParameters = $queryParameters;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{featureFlagId}', '{identity}'], [$this->projectId, $this->featureFlagId, $this->identity], '/api/v1/projects/{projectId}/feature-flags/{featureFlagId}/overrides/{identity}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['environment']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('environment', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideConflictException
     * @throws \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideInternalServerErrorException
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
            throw new \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FeatureFlagsRemoveOverrideInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}