<?php

namespace Voidhash\Generated\Core\Model;

class UpdateReferralProgramBodyJsonEncoding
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
     * The new name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * What a friend does to earn the rewards: joins with the link or code (`installed`), starts a free trial or buys without one (`trial_started`), or pays for the first time (`first_purchase`). Joining is something the app reports, so it proves the least; the other two are purchases Voidhash verified with the store.
     *
     * @var string
     */
    protected $trigger;
    /**
     * @var ReferralRewardInput
     */
    protected $inviterReward;
    /**
     * @var ReferralRewardInput
     */
    protected $friendReward;
    /**
     * How many days the rewards of friends who join from now on wait, 0 to 365.
     *
     * @var int|null
     */
    protected $waitingDays;
    /**
     * The most rewards one person gets for inviting in a calendar month, 1 to 10000, or null for no limit. It applies to every reward from now on.
     *
     * @var int|null
     */
    protected $monthlyLimit;
    /**
     * Whether the program takes friends. A reward already waiting is still given.
     *
     * @var bool|null
     */
    protected $isEnabled;
    /**
     * The path invite links open in the app, beginning with a single slash.
     *
     * @var string|null
     */
    protected $linkPath;
    /**
     * The new name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The new name.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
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
     * @return ReferralRewardInput
     */
    public function getInviterReward(): ReferralRewardInput
    {
        return $this->inviterReward;
    }
    /**
     * @param ReferralRewardInput $inviterReward
     *
     * @return self
     */
    public function setInviterReward(ReferralRewardInput $inviterReward): self
    {
        $this->initialized['inviterReward'] = true;
        $this->inviterReward = $inviterReward;
        return $this;
    }
    /**
     * @return ReferralRewardInput
     */
    public function getFriendReward(): ReferralRewardInput
    {
        return $this->friendReward;
    }
    /**
     * @param ReferralRewardInput $friendReward
     *
     * @return self
     */
    public function setFriendReward(ReferralRewardInput $friendReward): self
    {
        $this->initialized['friendReward'] = true;
        $this->friendReward = $friendReward;
        return $this;
    }
    /**
     * How many days the rewards of friends who join from now on wait, 0 to 365.
     *
     * @return int|null
     */
    public function getWaitingDays(): ?int
    {
        return $this->waitingDays;
    }
    /**
     * How many days the rewards of friends who join from now on wait, 0 to 365.
     *
     * @param int|null $waitingDays
     *
     * @return self
     */
    public function setWaitingDays(?int $waitingDays): self
    {
        $this->initialized['waitingDays'] = true;
        $this->waitingDays = $waitingDays;
        return $this;
    }
    /**
     * The most rewards one person gets for inviting in a calendar month, 1 to 10000, or null for no limit. It applies to every reward from now on.
     *
     * @return int|null
     */
    public function getMonthlyLimit(): ?int
    {
        return $this->monthlyLimit;
    }
    /**
     * The most rewards one person gets for inviting in a calendar month, 1 to 10000, or null for no limit. It applies to every reward from now on.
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
     * Whether the program takes friends. A reward already waiting is still given.
     *
     * @return bool|null
     */
    public function getIsEnabled(): ?bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether the program takes friends. A reward already waiting is still given.
     *
     * @param bool|null $isEnabled
     *
     * @return self
     */
    public function setIsEnabled(?bool $isEnabled): self
    {
        $this->initialized['isEnabled'] = true;
        $this->isEnabled = $isEnabled;
        return $this;
    }
    /**
     * The path invite links open in the app, beginning with a single slash.
     *
     * @return string|null
     */
    public function getLinkPath(): ?string
    {
        return $this->linkPath;
    }
    /**
     * The path invite links open in the app, beginning with a single slash.
     *
     * @param string|null $linkPath
     *
     * @return self
     */
    public function setLinkPath(?string $linkPath): self
    {
        $this->initialized['linkPath'] = true;
        $this->linkPath = $linkPath;
        return $this;
    }
}