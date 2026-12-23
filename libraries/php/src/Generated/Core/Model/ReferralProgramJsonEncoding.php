<?php

namespace Voidhash\Generated\Core\Model;

class ReferralProgramJsonEncoding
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
     * The program's id, `ref_prog_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The project the program belongs to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * How your app names the program, unique in the project. It never changes.
     *
     * @var string
     */
    protected $key;
    /**
     * The program's name, as your team sees it.
     *
     * @var string
     */
    protected $name;
    /**
     * How many days a reward waits after the friend earned it, from 0 to 365. A refund in that time cancels it; one after it takes nothing back.
     *
     * @var int
     */
    protected $waitingDays;
    /**
     * The most rewards one person gets for inviting in a calendar month (UTC), counted by when the friend earned them; null for no limit. The friend is rewarded all the same.
     *
     * @var int|null
     */
    protected $monthlyLimit;
    /**
     * Whether the program takes friends. Turning it off stops new friends and new rewards; a reward already waiting is still given.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * The path the invite link opens in the app, beginning with a single slash, up to 1024 characters.
     *
     * @var string
     */
    protected $linkPath;
    /**
     * What a friend does to earn the rewards: joins with the link or code (`installed`), starts a free trial or buys without one (`trial_started`), or pays for the first time (`first_purchase`). Joining is something the app reports, so it proves the least; the other two are purchases Voidhash verified with the store.
     *
     * @var string
     */
    protected $trigger;
    /**
     * @var ReferralRewardTermsJsonEncoding
     */
    protected $inviterReward;
    /**
     * @var ReferralRewardTermsJsonEncoding
     */
    protected $friendReward;
    /**
     * When the program was created, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * When the program was last changed, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $updatedAt;
    /**
     * The program's id, `ref_prog_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The program's id, `ref_prog_...`.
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
     * The project the program belongs to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project the program belongs to.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
    /**
     * How your app names the program, unique in the project. It never changes.
     *
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }
    /**
     * How your app names the program, unique in the project. It never changes.
     *
     * @param string $key
     *
     * @return self
     */
    public function setKey(string $key): self
    {
        $this->initialized['key'] = true;
        $this->key = $key;
        return $this;
    }
    /**
     * The program's name, as your team sees it.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The program's name, as your team sees it.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * How many days a reward waits after the friend earned it, from 0 to 365. A refund in that time cancels it; one after it takes nothing back.
     *
     * @return int
     */
    public function getWaitingDays(): int
    {
        return $this->waitingDays;
    }
    /**
     * How many days a reward waits after the friend earned it, from 0 to 365. A refund in that time cancels it; one after it takes nothing back.
     *
     * @param int $waitingDays
     *
     * @return self
     */
    public function setWaitingDays(int $waitingDays): self
    {
        $this->initialized['waitingDays'] = true;
        $this->waitingDays = $waitingDays;
        return $this;
    }
    /**
     * The most rewards one person gets for inviting in a calendar month (UTC), counted by when the friend earned them; null for no limit. The friend is rewarded all the same.
     *
     * @return int|null
     */
    public function getMonthlyLimit(): ?int
    {
        return $this->monthlyLimit;
    }
    /**
     * The most rewards one person gets for inviting in a calendar month (UTC), counted by when the friend earned them; null for no limit. The friend is rewarded all the same.
     *
     * @param int|null $monthlyLimit
     *
     * @return self
     */
    public function setMonthlyLimit(?int $monthlyLimit): self
    {
        $this->initialized['monthlyLimit'] = true;
        $this->monthlyLimit = $monthlyLimit;
        return $this;
    }
    /**
     * Whether the program takes friends. Turning it off stops new friends and new rewards; a reward already waiting is still given.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether the program takes friends. Turning it off stops new friends and new rewards; a reward already waiting is still given.
     *
     * @param bool $isEnabled
     *
     * @return self
     */
    public function setIsEnabled(bool $isEnabled): self
    {
        $this->initialized['isEnabled'] = true;
        $this->isEnabled = $isEnabled;
        return $this;
    }
    /**
     * The path the invite link opens in the app, beginning with a single slash, up to 1024 characters.
     *
     * @return string
     */
    public function getLinkPath(): string
    {
        return $this->linkPath;
    }
    /**
     * The path the invite link opens in the app, beginning with a single slash, up to 1024 characters.
     *
     * @param string $linkPath
     *
     * @return self
     */
    public function setLinkPath(string $linkPath): self
    {
        $this->initialized['linkPath'] = true;
        $this->linkPath = $linkPath;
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
     * @return ReferralRewardTermsJsonEncoding
     */
    public function getInviterReward(): ReferralRewardTermsJsonEncoding
    {
        return $this->inviterReward;
    }
    /**
     * @param ReferralRewardTermsJsonEncoding $inviterReward
     *
     * @return self
     */
    public function setInviterReward(ReferralRewardTermsJsonEncoding $inviterReward): self
    {
        $this->initialized['inviterReward'] = true;
        $this->inviterReward = $inviterReward;
        return $this;
    }
    /**
     * @return ReferralRewardTermsJsonEncoding
     */
    public function getFriendReward(): ReferralRewardTermsJsonEncoding
    {
        return $this->friendReward;
    }
    /**
     * @param ReferralRewardTermsJsonEncoding $friendReward
     *
     * @return self
     */
    public function setFriendReward(ReferralRewardTermsJsonEncoding $friendReward): self
    {
        $this->initialized['friendReward'] = true;
        $this->friendReward = $friendReward;
        return $this;
    }
    /**
     * When the program was created, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When the program was created, as an ISO 8601 timestamp.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * When the program was last changed, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    /**
     * When the program was last changed, as an ISO 8601 timestamp.
     *
     * @param string $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(string $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
}