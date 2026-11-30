<?php

namespace Voidhash\Generated\Core\Model;

class CreateAdCampaignBodyJsonEncoding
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
     * The connected ad account to create it in, `ad_acct_...`.
     *
     * @var string
     */
    protected $adAccountId;
    /**
     * The campaign's name, 1 to 400 characters.
     *
     * @var string
     */
    protected $name;
    /**
     * What a new campaign is to achieve: `awareness`, `traffic`, `engagement`, `leads`, `app_promotion` or `sales`.
     *
     * @var string
     */
    protected $objective;
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @var string
     */
    protected $status;
    /**
     * A budget, spent each day or over the object's whole schedule.
     *
     * @var AdBudgetInput
     */
    protected $budget;
    /**
     * How the platform bids: `lowest_cost`, `cost_cap` and `bid_cap` (which need an ad group's `bidAmount`) or `min_roas` (which needs its `minRoas`).
     *
     * @var string
     */
    protected $bidStrategy;
    /**
     * The most the campaign may ever spend, in minor units of the account's currency; no limit unless given.
     *
     * @var int|null
     */
    protected $spendCap;
    /**
     * The connected ad account to create it in, `ad_acct_...`.
     *
     * @return string
     */
    public function getAdAccountId(): string
    {
        return $this->adAccountId;
    }
    /**
     * The connected ad account to create it in, `ad_acct_...`.
     *
     * @param string $adAccountId
     *
     * @return self
     */
    public function setAdAccountId(string $adAccountId): self
    {
        $this->initialized['adAccountId'] = true;
        $this->adAccountId = $adAccountId;
        return $this;
    }
    /**
     * The campaign's name, 1 to 400 characters.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The campaign's name, 1 to 400 characters.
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
     * What a new campaign is to achieve: `awareness`, `traffic`, `engagement`, `leads`, `app_promotion` or `sales`.
     *
     * @return string
     */
    public function getObjective(): string
    {
        return $this->objective;
    }
    /**
     * What a new campaign is to achieve: `awareness`, `traffic`, `engagement`, `leads`, `app_promotion` or `sales`.
     *
     * @param string $objective
     *
     * @return self
     */
    public function setObjective(string $objective): self
    {
        $this->initialized['objective'] = true;
        $this->objective = $objective;
        return $this;
    }
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * A budget, spent each day or over the object's whole schedule.
     *
     * @return AdBudgetInput
     */
    public function getBudget(): AdBudgetInput
    {
        return $this->budget;
    }
    /**
     * A budget, spent each day or over the object's whole schedule.
     *
     * @param AdBudgetInput $budget
     *
     * @return self
     */
    public function setBudget(AdBudgetInput $budget): self
    {
        $this->initialized['budget'] = true;
        $this->budget = $budget;
        return $this;
    }
    /**
     * How the platform bids: `lowest_cost`, `cost_cap` and `bid_cap` (which need an ad group's `bidAmount`) or `min_roas` (which needs its `minRoas`).
     *
     * @return string
     */
    public function getBidStrategy(): string
    {
        return $this->bidStrategy;
    }
    /**
     * How the platform bids: `lowest_cost`, `cost_cap` and `bid_cap` (which need an ad group's `bidAmount`) or `min_roas` (which needs its `minRoas`).
     *
     * @param string $bidStrategy
     *
     * @return self
     */
    public function setBidStrategy(string $bidStrategy): self
    {
        $this->initialized['bidStrategy'] = true;
        $this->bidStrategy = $bidStrategy;
        return $this;
    }
    /**
     * The most the campaign may ever spend, in minor units of the account's currency; no limit unless given.
     *
     * @return int|null
     */
    public function getSpendCap(): ?int
    {
        return $this->spendCap;
    }
    /**
     * The most the campaign may ever spend, in minor units of the account's currency; no limit unless given.
     *
     * @param int|null $spendCap
     *
     * @return self
     */
    public function setSpendCap(?int $spendCap): self
    {
        $this->initialized['spendCap'] = true;
        $this->spendCap = $spendCap;
        return $this;
    }
}