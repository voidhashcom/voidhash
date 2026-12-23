<?php

namespace Voidhash\Generated\Core\Model;

class ReferralJsonEncoding
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The referral's id, `referral_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The program, `ref_prog_...`.
     *
     * @var string
     */
    protected $programId;
    /**
     * The key of that program.
     *
     * @var string
     */
    protected $programKey;
    /**
     * `production`, or `test` for a friend who joined with a test key. Purchases in a store's sandbox and simulated ones count in `test` only.
     *
     * @var string
     */
    protected $environment;
    /**
     * @var ReferralPerson
     */
    protected $inviter;
    /**
     * @var ReferralPerson
     */
    protected $friend;
    /**
     * How the friend joined: with the invite `link`, or by typing the `code`.
     *
     * @var string
     */
    protected $channel;
    /**
     * What a friend does to earn the rewards: joins with the link or code (`installed`), starts a free trial or buys without one (`trial_started`), or pays for the first time (`first_purchase`). Joining is something the app reports, so it proves the least; the other two are purchases Voidhash verified with the store.
     *
     * @var string
     */
    protected $trigger;
    /**
     * @var string
     */
    protected $joinedAt;
    /**
     * When the friend did what the program asks for, or null while they have not.
     *
     * @var string|null
     */
    protected $triggeredAt;
    /**
     * Why the referral does not count: the friend turned out to be the person who invited them, or to use their device or purchase (`self_referral`); had been invited before (`already_referred`); had used or bought the app before (`not_new`); or was erased first (`friend_erased`). Null while it counts.
     *
     * @var string|null
     */
    protected $voidReason;
    /**
     * What each of the two gets, once the friend did what the program asks for.
     *
     * @var list<ReferralRewardJsonEncoding>
     */
    protected $rewards;
    /**
     * The referral's id, `referral_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The referral's id, `referral_...`.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The program, `ref_prog_...`.
     *
     * @return string
     */
    public function getProgramId(): string
    {
        return $this->programId;
    }
    /**
     * The program, `ref_prog_...`.
     *
     * @param string $programId
     *
     * @return self
     */
    public function setProgramId(string $programId): self
    {
        $this->initialized['programId'] = true;
        $this->programId = $programId;
        return $this;
    }
    /**
     * The key of that program.
     *
     * @return string
     */
    public function getProgramKey(): string
    {
        return $this->programKey;
    }
    /**
     * The key of that program.
     *
     * @param string $programKey
     *
     * @return self
     */
    public function setProgramKey(string $programKey): self
    {
        $this->initialized['programKey'] = true;
        $this->programKey = $programKey;
        return $this;
    }
    /**
     * `production`, or `test` for a friend who joined with a test key. Purchases in a store's sandbox and simulated ones count in `test` only.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * `production`, or `test` for a friend who joined with a test key. Purchases in a store's sandbox and simulated ones count in `test` only.
     *
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * @return ReferralPerson
     */
    public function getInviter(): ReferralPerson
    {
        return $this->inviter;
    }
    /**
     * @param ReferralPerson $inviter
     *
     * @return self
     */
    public function setInviter(ReferralPerson $inviter): self
    {
        $this->initialized['inviter'] = true;
        $this->inviter = $inviter;
        return $this;
    }
    /**
     * @return ReferralPerson
     */
    public function getFriend(): ReferralPerson
    {
        return $this->friend;
    }
    /**
     * @param ReferralPerson $friend
     *
     * @return self
     */
    public function setFriend(ReferralPerson $friend): self
    {
        $this->initialized['friend'] = true;
        $this->friend = $friend;
        return $this;
    }
    /**
     * How the friend joined: with the invite `link`, or by typing the `code`.
     *
     * @return string
     */
    public function getChannel(): string
    {
        return $this->channel;
    }
    /**
     * How the friend joined: with the invite `link`, or by typing the `code`.
     *
     * @param string $channel
     *
     * @return self
     */
    public function setChannel(string $channel): self
    {
        $this->initialized['channel'] = true;
        $this->channel = $channel;
        return $this;
    }
    /**
     * What a friend does to earn the rewards: joins with the link or code (`installed`), starts a free trial or buys without one (`trial_started`), or pays for the first time (`first_purchase`). Joining is something the app reports, so it proves the least; the other two are purchases Voidhash verified with the store.
     *
     * @return string
     */
    public function getTrigger(): string
    {
        return $this->trigger;
    }
    /**
     * What a friend does to earn the rewards: joins with the link or code (`installed`), starts a free trial or buys without one (`trial_started`), or pays for the first time (`first_purchase`). Joining is something the app reports, so it proves the least; the other two are purchases Voidhash verified with the store.
     *
     * @param string $trigger
     *
     * @return self
     */
    public function setTrigger(string $trigger): self
    {
        $this->initialized['trigger'] = true;
        $this->trigger = $trigger;
        return $this;
    }
    /**
     * @return string
     */
    public function getJoinedAt(): string
    {
        return $this->joinedAt;
    }
    /**
     * @param string $joinedAt
     *
     * @return self
     */
    public function setJoinedAt(string $joinedAt): self
    {
        $this->initialized['joinedAt'] = true;
        $this->joinedAt = $joinedAt;
        return $this;
    }
    /**
     * When the friend did what the program asks for, or null while they have not.
     *
     * @return string|null
     */
    public function getTriggeredAt(): ?string
    {
        return $this->triggeredAt;
    }
    /**
     * When the friend did what the program asks for, or null while they have not.
     *
     * @param string|null $triggeredAt
     *
     * @return self
     */
    public function setTriggeredAt(?string $triggeredAt): self
    {
        $this->initialized['triggeredAt'] = true;
        $this->triggeredAt = $triggeredAt;
        return $this;
    }
    /**
     * Why the referral does not count: the friend turned out to be the person who invited them, or to use their device or purchase (`self_referral`); had been invited before (`already_referred`); had used or bought the app before (`not_new`); or was erased first (`friend_erased`). Null while it counts.
     *
     * @return string|null
     */
    public function getVoidReason(): ?string
    {
        return $this->voidReason;
    }
    /**
     * Why the referral does not count: the friend turned out to be the person who invited them, or to use their device or purchase (`self_referral`); had been invited before (`already_referred`); had used or bought the app before (`not_new`); or was erased first (`friend_erased`). Null while it counts.
     *
     * @param string|null $voidReason
     *
     * @return self
     */
    public function setVoidReason(?string $voidReason): self
    {
        $this->initialized['voidReason'] = true;
        $this->voidReason = $voidReason;
        return $this;
    }
    /**
     * What each of the two gets, once the friend did what the program asks for.
     *
     * @return list<ReferralRewardJsonEncoding>
     */
    public function getRewards(): array
    {
        return $this->rewards;
    }
    /**
     * What each of the two gets, once the friend did what the program asks for.
     *
     * @param list<ReferralRewardJsonEncoding> $rewards
     *
     * @return self
     */
    public function setRewards(array $rewards): self
    {
        $this->initialized['rewards'] = true;
        $this->rewards = $rewards;
        return $this;
    }
}