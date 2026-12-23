<?php

namespace Voidhash\Generated\Core\Endpoint;

class PushNotificationsCreate extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    /**
     * Sends a push notification to the devices of the persons named by `personIds` and `distinctIds`, or of the people in a cohort, now or at `sendAt`, and answers 202 while the deliveries continue in the background; follow them with `GET .../push-notifications/{pushNotificationId}/deliveries`. Distinct ids that name no person are reported in `unresolvedDistinctIds`, not refused. A send with a `cohortId` or a later `sendAt` answers with `status` `scheduled` and a `deviceCount` of 0, since its people are worked out when it goes out. Fails with `invalid_request` (`recipients_required`) without at least one person or a cohort, and with `invalid_request` (`push_notification_invalid`) for content no device could be sent, such as an image that is not at an `https` address or a message over 4096 bytes: `param` names the field and the message says what to shorten. Devices of a push service the project has not enabled are skipped. The project's topics, limits and quiet hours apply to each person first, unless `isTransactional` is `true`: the answer's `heldCount`, `cappedCount`, `unsubscribedCount` and `droppedCount` say from how many devices they keep it, and `status` is `held` or `not_sent` when nothing goes out now. Fails with `not_found` (`push_topic_not_found`) for a `topicId` the project does not have or has archived, and with `not_found` (`analytics_cohort_not_found`) for a `cohortId` it does not have. Fails with `conflict` (`push_notifications_not_configured`) when the project has no enabled push service. Repeating a send with the same `Idempotency-Key` header returns the first one instead of sending again. Fails with `permission_denied` (`push_notifications_not_enabled`) when push notifications are not enabled for the organization.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding $requestBody
     * @param array{
     *    "idempotency-key"?: string, //Repeating a send with the same key returns the first send instead of sending again.
     * } $headerParameters
     */
    public function __construct(string $projectId, \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding $requestBody, array $headerParameters = [])
    {
        $this->projectId = $projectId;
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
        return str_replace(['{projectId}'], [$this->projectId], '/api/v1/projects/{projectId}/push-notifications');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\PushNotificationsCreateInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (202 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PushNotificationsCreateBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PushNotificationsCreateUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PushNotificationsCreateForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PushNotificationsCreateNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PushNotificationsCreateConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PushNotificationsCreateInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}