<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\ReferralJsonEncoding;
use Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding;
use Voidhash\Internal\PageCollector;
use Voidhash\Internal\ProjectScope;

/**
 * Reads the project's referral programs, the friends who joined, and their
 * rewards. A secret key reads and cancels those of its own environment.
 */
final class ReferralsResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    /**
     * Every referral program, oldest first, ones that are off included.
     *
     * @return list<ReferralProgramJsonEncoding>
     */
    public function programs(): array
    {
        $projectId = $this->project->id();

        return PageCollector::collect(
            fn (array $query) => $this->core->referralsListPrograms($projectId, $query),
        );
    }

    /**
     * The latest referrals the person takes part in, as inviter or friend,
     * with both people's rewards, newest first: one page of at most `$limit`,
     * 1 to 100. Someone whose data was erased is a person without a value:
     * `$referral->getInviter()->isInitialized('personId')` is false.
     *
     * @return list<ReferralJsonEncoding>
     *
     * @throws ApiException with code `person_not_found` for a distinct id
     *         Voidhash has never seen
     */
    public function ofPerson(string $distinctId, int $limit = 100): array
    {
        $page = $this->core->referralsList(
            $this->project->id(),
            ['distinctId' => $distinctId, 'limit' => $limit],
        ) ?? throw ApiException::unexpectedResponse();

        return $page->getData();
    }

    /**
     * Cancels a reward that is still waiting, for good, and returns its
     * referral. The other person's reward is not touched.
     *
     * @throws ApiException with code `referral_reward_not_waiting` for a
     *         reward that was given or cancelled already
     */
    public function cancelReward(string $rewardId): ReferralJsonEncoding
    {
        return $this->core->referralsCancelReward($this->project->id(), $rewardId)
            ?? throw ApiException::unexpectedResponse();
    }
}
