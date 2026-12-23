<?php

namespace Voidhash\Generated\Core\Endpoint;

class ReferralsUpdateProgram extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $referralProgramId;
    /**
     * Changes a referral program for friends who join from now on: one who already joined keeps the trigger, rewards and waiting period they joined with. Turning it off stops new friends and new rewards, and gives the rewards already waiting. The monthly limit applies to every reward from now on. A reward you send replaces the old one whole. Fails with `not_found` (`referral_program_not_found`). Fails with `invalid_request` (`referral_reward_invalid`) for a reward that is neither a perk of the project for 1 to 3650 days nor credits of its active currencies, `invalid_request` (`referral_reward_required`) when neither person gets anything, `invalid_request` (`referral_waiting_days_invalid`) for a waiting period outside 0 to 365 days, `invalid_request` (`referral_monthly_limit_invalid`) for a limit outside 1 to 10000, `invalid_request` (`referral_link_path_invalid`) for a path that does not begin with a single slash or has a query, and `invalid_request` (`referral_name_invalid`) for a name that is empty or over 255 characters.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $referralProgramId The program's id, `ref_prog_...`.
     * @param \Voidhash\Generated\Core\Model\UpdateReferralProgramBodyJsonEncoding $requestBody
     */
    public function __construct(string $projectId, string $referralProgramId, \Voidhash\Generated\Core\Model\UpdateReferralProgramBodyJsonEncoding $requestBody)
    {
        $this->projectId = $projectId;
        $this->referralProgramId = $referralProgramId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{referralProgramId}'], [$this->projectId, $this->referralProgramId], '/api/v1/projects/{projectId}/referral-programs/{referralProgramId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\UpdateReferralProgramBodyJsonEncoding) {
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
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\ReferralsUpdateProgramInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}