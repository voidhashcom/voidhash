<?php

namespace Voidhash\Generated\Core\Endpoint;

class FlowsDeployBuild extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $flowId;
    protected $buildId;
    /**
     * Deploys a ready build to both production and test: every location showing the flow shows it from now on, to every app, and deploying an older build rolls back to it. Test follows production again afterwards. To deploy to one environment only, use `setEnvironment`. Fails with `conflict` (`flow_build_not_ready`) while the build is `building` or after it `failed`, `conflict` (`flow_build_withdrawn`) when its package has been withdrawn and `conflict` (`flow_interface_mismatch`) when it does not fit a location where it would be shown.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $flowId The flow's id, `pw_...`.
     * @param string $buildId The build's id, `pw_build_...`.
     */
    public function __construct(string $projectId, string $flowId, string $buildId)
    {
        $this->projectId = $projectId;
        $this->flowId = $flowId;
        $this->buildId = $buildId;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{flowId}', '{buildId}'], [$this->projectId, $this->flowId, $this->buildId], '/api/v1/projects/{projectId}/flows/{flowId}/builds/{buildId}/deploy');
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
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildConflictException
     * @throws \Voidhash\Generated\Core\Exception\FlowsDeployBuildInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\FlowBuildJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\FlowBuildJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FlowsDeployBuildBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FlowsDeployBuildUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FlowsDeployBuildForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FlowsDeployBuildNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FlowsDeployBuildConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\FlowsDeployBuildInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}