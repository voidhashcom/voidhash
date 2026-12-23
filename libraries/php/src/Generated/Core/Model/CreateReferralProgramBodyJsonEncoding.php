<?php

namespace Voidhash\Generated\Core\Model;

class CreateReferralProgramBodyJsonEncoding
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
     * How your app names the program: a lowercase letter, then up to 63 lowercase letters, digits, dashes and underscores. It cannot change later.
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
     * How many days a reward waits after the friend earned it, from 0 to 365; 14 by default. A refund in that time cancels it; one after it takes nothing back.
     *
     * @var int|null
     */
    protected $waitingDays;
    /**
     * The most rewards one person gets for inviting in a calendar month (UTC), from 1 to 10000. Leave it out, or send null, for no limit.
     *
     * @var int|null
     */
    protected $monthlyLimit;
    /**
     * Whether the program takes friends right away; false by default.
     *
     * @var bool|null
     */
    protected $isEnabled;
    /**
     * The path the invite link opens in the app, beginning with a single slash, up to 1024 characters; `/` by default.
     *
     * @var string|null
     */
    protected $linkPath;
    /**
     * How your app names the program: a lowercase letter, then up to 63 lowercase letters, digits, dashes and underscores. It cannot change later.
     *
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }
    /**
     * How your app names the program: a lowercase letter, then up to 63 lowercase letters, digits, dashes and underscores. It cannot change later.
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
     * How many days a reward waits after the friend earned it, from 0 to 365; 14 by default. A refund in that time cancels it; one after it takes nothing back.
     *
     * @return int|null
     */
    public function getWaitingDays(): ?int
    {
        return $this->waitingDays;
    }
    /**
     * How many days a reward waits after the friend earned it, from 0 to 365; 14 by default. A refund in that time cancels it; one after it takes nothing back.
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
     * The most rewards one person gets for inviting in a calendar month (UTC), from 1 to 10000. Leave it out, or send null, for no limit.
     *
     * @return int|null
     */
    public function getMonthlyLimit(): ?int
    {
        return $this->monthlyLimit;
    }
    /**
     * The most rewards one person gets for inviting in a calendar month (UTC), from 1 to 10000. Leave it out, or send null, for no limit.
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
     * Whether the program takes friends right away; false by default.
     *
     * @return bool|null
     */
    public function getIsEnabled(): ?bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether the program takes friends right away; false by default.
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
     * The path the invite link opens in the app, beginning with a single slash, up to 1024 characters; `/` by default.
     *
     * @return string|null
     */
    public function getLinkPath(): ?string
    {
        return $this->linkPath;
    }
    /**
     * The path the invite link opens in the app, beginning with a single slash, up to 1024 characters; `/` by default.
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