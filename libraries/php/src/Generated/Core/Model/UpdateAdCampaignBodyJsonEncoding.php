<?php

namespace Voidhash\Generated\Core\Model;

class UpdateAdCampaignBodyJsonEncoding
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
     * The campaign's new name, 1 to 400 characters. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $name;
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @var string
     */
    protected $status;
    /**
     * The new budget, in minor units of the account's currency; its period stays. Only when the campaign has a campaign budget. Left out, it stays as it is.
     *
     * @var int|null
     */
    protected $budgetAmount;
    /**
     * How the platform bids: `lowest_cost`, `cost_cap` and `bid_cap` (which need an ad group's `bidAmount`) or `min_roas` (which needs its `minRoas`).
     *
     * @var string
     */
    protected $bidStrategy;
    /**
     * The most the campaign may ever spend, in minor units of the account's currency; null removes the limit. Left out, it stays as it is.
     *
     * @var int|null
     */
    protected $spendCap;
    /**
     * The campaign's new name, 1 to 400 characters. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The campaign's new name, 1 to 400 characters. Left out, it stays as it is.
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
     * The new budget, in minor units of the account's currency; its period stays. Only when the campaign has a campaign budget. Left out, it stays as it is.
     *
     * @return int|null
     */
    public function getBudgetAmount(): ?int
    {
        return $this->budgetAmount;
    }
    /**
     * The new budget, in minor units of the account's currency; its period stays. Only when the campaign has a campaign budget. Left out, it stays as it is.
     *
     * @param int|null $budgetAmount
     *
     * @return self
     */
    public function setBudgetAmount(?int $budgetAmount): self
    {
        $this->initialized['budgetAmount'] = true;
        $this->budgetAmount = $budgetAmount;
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
     * The most the campaign may ever spend, in minor units of the account's currency; null removes the limit. Left out, it stays as it is.
     *
     * @return int|null
     */
    public function getSpendCap(): ?int
    {
        return $this->spendCap;
    }
    /**
     * The most the campaign may ever spend, in minor units of the account's currency; null removes the limit. Left out, it stays as it is.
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