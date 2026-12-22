<?php

namespace Voidhash\Generated\Core\Endpoint;

class PersonsSetPushTopic extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $personId;
    protected $topicId;
    /**
     * Subscribes the person to a push topic or unsubscribes them, as when they ask your support to. It replaces the choice they made in your app. Fails with `not_found` (`person_not_found`) for an unknown or erased person, and `not_found` (`push_topic_not_found`) when the project has no such topic or it is archived.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $personId The person's id, `person_...`. The id of a person merged into another names the person they were merged into.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param \Voidhash\Generated\Core\Model\SetPersonPushTopicBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $personId, string $topicId, \Voidhash\Generated\Core\Model\SetPersonPushTopicBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->personId = $personId;
        $this->topicId = $topicId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{personId}', '{topicId}'], [$this->projectId, $this->personId, $this->topicId], '/api/v1/projects/{projectId}/persons/{personId}/push-topics/{topicId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\SetPersonPushTopicBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonsSetPushTopicInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\PersonPushTopicJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PersonPushTopicJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonsSetPushTopicBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonsSetPushTopicUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonsSetPushTopicForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonsSetPushTopicNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonsSetPushTopicInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}