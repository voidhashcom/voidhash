<?php

namespace Voidhash\Generated\Core\Endpoint;

class AdConversionDestinationsTest extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $destinationId;
    /**
     * Sends one synthetic install to Meta. Meta may use it for measurement and targeting. Use an isolated dataset. Requires project:ads:manage. Returns test_event_unconfirmed if acceptance is unknown.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $destinationId The destination id, beginning with acdest_.
     * @param \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationIdTestPostBody $requestBody
     * @param array{
     *    "idempotency-key"?: string, //A unique retry key of up to 255 characters for this test.
     * } $headerParameters
     */
    public function __construct(string $projectId, string $destinationId, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationIdTestPostBody $requestBody, array $headerParameters = [])
    {
        $this->projectId = $projectId;
        $this->destinationId = $destinationId;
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
        return str_replace(['{projectId}', '{destinationId}'], [$this->projectId, $this->destinationId], '/api/v1/projects/{projectId}/ad-conversion-destinations/{destinationId}/test');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAdConversionDestinationsDestinationIdTestPostBody) {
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
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestConflictException
     * @throws \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\AdConversionDestination
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\AdConversionDestination', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\AdConversionDestinationsTestInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}