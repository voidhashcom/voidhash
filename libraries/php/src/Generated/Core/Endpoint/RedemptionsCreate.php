<?php

namespace Voidhash\Generated\Core\Endpoint;

class RedemptionsCreate extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    /**
     * Makes a one-time link for a paid Checkout Session of your own Stripe account. The person who opens it in the app gets what the session sold; they need no account. Links work for an hour, and every call makes another one: the first redeemed spends the rest. A secret key takes only sessions of its own environment. Voidhash records the payment first if Stripe's webhook hasn't arrived yet. Fails with `not_found` (`checkout_session_not_found`) for a session your Stripe account doesn't have; `conflict` (`checkout_session_not_paid`) until it is paid, `conflict` (`checkout_product_not_mapped`) when its price is mapped to no product, `conflict` (`purchase_not_recorded`) while the payment can't be read yet, `conflict` (`purchase_ended`) once it was refunded or expired, `conflict` (`checkout_session_redeemed`) when it was redeemed and `isReissue` isn't set, and `conflict` (`stripe_not_connected`); `invalid_request` (`invalid_checkout_session`, `checkout_session_environment`, `invalid_email`, `invalid_answers`); and `unavailable` (`stripe_unavailable`) when Stripe can't be asked.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}'], [$this->projectId], '/api/v1/projects/{projectId}/redemptions');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateConflictException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateInternalServerErrorException
     * @throws \Voidhash\Generated\Core\Exception\RedemptionsCreateServiceUnavailableException
     *
     * @return null|\Voidhash\Generated\Core\Model\RedemptionLink
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\RedemptionLink', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateTooManyRequestsException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\RateLimitedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\RedemptionsCreateServiceUnavailableException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnavailableErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}