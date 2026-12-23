<?php

namespace Voidhash\Generated\Core\Endpoint;

class ErrorIssuesUpdate extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $errorId;
    /**
     * Resolves, ignores or opens an error. A resolved error opens again by itself when an app version newer than the one it was resolved in has it; an ignored one stays ignored. Asking for the status it has changes nothing. Fails with `not_found` (`error_issue_not_found`) when the project has no such error, and `invalid_request` (`invalid_error_issue`) for a `version` without `resolved`.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $errorId The error's id, `error_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateErrorIssueBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $errorId, \Voidhash\Generated\Core\Model\UpdateErrorIssueBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->errorId = $errorId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{errorId}'], [$this->projectId, $this->errorId], '/api/v1/projects/{projectId}/errors/{errorId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\UpdateErrorIssueBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\ErrorIssue
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ErrorIssue', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ErrorIssuesUpdateInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}