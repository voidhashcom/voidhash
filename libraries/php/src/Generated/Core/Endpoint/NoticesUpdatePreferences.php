<?php

namespace Voidhash\Generated\Core\Endpoint;

class NoticesUpdatePreferences extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $organizationId;
    /**
     * Changes which channels deliver each category of the organization's notices, which channels are on, which channels each of the person's own events is sent on, and the person's notice language, which applies in every organization; returns the preferences. Billing, legal and security notices cannot be muted. Fails with `invalid_request` (`notice_category_mandatory`) when turning one off, and with `invalid_request` (`notification_channel_not_offered`) for a channel an event is not sent on.
     * @param string $organizationId The organization's id, `org_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateNoticePreferencesBodyJsonEncoding $requestBody
     */
    public function __construct(string $organizationId, \Voidhash\Generated\Core\Model\UpdateNoticePreferencesBodyJsonEncoding $requestBody)
    {
        $this->organizationId = $organizationId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{organizationId}'], [$this->organizationId], '/api/v1/organizations/{organizationId}/notice-preferences');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\UpdateNoticePreferencesBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\NoticePreferencesJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NoticePreferencesJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\NoticesUpdatePreferencesInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}