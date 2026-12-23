<?php

namespace Voidhash\Generated\Core\Endpoint;

class ReferralsCreateProgram extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    /**
     * Creates a referral program, off unless `isEnabled` is true. Its key is permanent. Fails with `invalid_request` (`referral_key_invalid`) for a key that is not lowercase letters, digits, dashes and underscores, with `conflict` (`referral_key_taken`) when another program uses the key, and with `conflict` (`referral_program_limit_reached`) when the project has 20. Fails with `invalid_request` (`referral_reward_invalid`) for a reward that is neither a perk of the project for 1 to 3650 days nor credits of its active currencies, `invalid_request` (`referral_reward_required`) when neither person gets anything, `invalid_request` (`referral_waiting_days_invalid`) for a waiting period outside 0 to 365 days, `invalid_request` (`referral_monthly_limit_invalid`) for a limit outside 1 to 10000, `invalid_request` (`referral_link_path_invalid`) for a path that does not begin with a single slash or has a query, and `invalid_request` (`referral_name_invalid`) for a name that is empty or over 255 characters.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding $requestBody)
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
        return str_replace(['{projectId}'], [$this->projectId], '/api/v1/projects/{projectId}/referral-programs');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramConflictException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsCreateProgramInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsCreateProgramBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsCreateProgramUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsCreateProgramForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsCreateProgramNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsCreateProgramConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsCreateProgramInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}