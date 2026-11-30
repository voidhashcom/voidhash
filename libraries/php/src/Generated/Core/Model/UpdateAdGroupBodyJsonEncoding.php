<?php

namespace Voidhash\Generated\Core\Model;

class UpdateAdGroupBodyJsonEncoding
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
     * The ad group's new name, 1 to 400 characters. Left out, it stays as it is.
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
     * The new budget, in minor units of the account's currency; its period stays. Only when the ad group has its own budget. Left out, it stays as it is.
     *
     * @var int|null
     */
    protected $budgetAmount;
    /**
     * The new bid cap or target cost, in minor units of the account's currency. Left out, it stays as it is.
     *
     * @var int|null
     */
    protected $bidAmount;
    /**
     * The new return on ad spend `min_roas` aims for, from 0.01 to 1000. Left out, it stays as it is.
     *
     * @var float|null
     */
    protected $minRoas;
    /**
     * Whom an ad group's ads reach.
     *
     * @var AdTargeting
     */
    protected $targeting;
    /**
     * Where an ad group's ads show.
     *
     * @var AdPlacements
     */
    protected $placements;
    /**
     * When it starts, as an ISO 8601 timestamp, before it has started. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $startsAt;
    /**
     * When it ends, as an ISO 8601 timestamp. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $endsAt;
    /**
     * The ad group's new name, 1 to 400 characters. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The ad group's new name, 1 to 400 characters. Left out, it stays as it is.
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
     * The new budget, in minor units of the account's currency; its period stays. Only when the ad group has its own budget. Left out, it stays as it is.
     *
     * @return int|null
     */
    public function getBudgetAmount(): ?int
    {
        return $this->budgetAmount;
    }
    /**
     * The new budget, in minor units of the account's currency; its period stays. Only when the ad group has its own budget. Left out, it stays as it is.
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
     * The new bid cap or target cost, in minor units of the account's currency. Left out, it stays as it is.
     *
     * @return int|null
     */
    public function getBidAmount(): ?int
    {
        return $this->bidAmount;
    }
    /**
     * The new bid cap or target cost, in minor units of the account's currency. Left out, it stays as it is.
     *
     * @param int|null $bidAmount
     *
     * @return self
     */
    public function setBidAmount(?int $bidAmount): self
    {
        $this->initialized['bidAmount'] = true;
        $this->bidAmount = $bidAmount;
        return $this;
    }
    /**
     * The new return on ad spend `min_roas` aims for, from 0.01 to 1000. Left out, it stays as it is.
     *
     * @return float|null
     */
    public function getMinRoas(): ?float
    {
        return $this->minRoas;
    }
    /**
     * The new return on ad spend `min_roas` aims for, from 0.01 to 1000. Left out, it stays as it is.
     *
     * @param float|null $minRoas
     *
     * @return self
     */
    public function setMinRoas(?float $minRoas): self
    {
        $this->initialized['minRoas'] = true;
        $this->minRoas = $minRoas;
        return $this;
    }
    /**
     * Whom an ad group's ads reach.
     *
     * @return AdTargeting
     */
    public function getTargeting(): AdTargeting
    {
        return $this->targeting;
    }
    /**
     * Whom an ad group's ads reach.
     *
     * @param AdTargeting $targeting
     *
     * @return self
     */
    public function setTargeting(AdTargeting $targeting): self
    {
        $this->initialized['targeting'] = true;
        $this->targeting = $targeting;
        return $this;
    }
    /**
     * Where an ad group's ads show.
     *
     * @return AdPlacements
     */
    public function getPlacements(): AdPlacements
    {
        return $this->placements;
    }
    /**
     * Where an ad group's ads show.
     *
     * @param AdPlacements $placements
     *
     * @return self
     */
    public function setPlacements(AdPlacements $placements): self
    {
        $this->initialized['placements'] = true;
        $this->placements = $placements;
        return $this;
    }
    /**
     * When it starts, as an ISO 8601 timestamp, before it has started. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getStartsAt(): ?string
    {
        return $this->startsAt;
    }
    /**
     * When it starts, as an ISO 8601 timestamp, before it has started. Left out, it stays as it is.
     *
     * @param string|null $startsAt
     *
     * @return self
     */
    public function setStartsAt(?string $startsAt): self
    {
        $this->initialized['startsAt'] = true;
        $this->startsAt = $startsAt;
        return $this;
    }
    /**
     * When it ends, as an ISO 8601 timestamp. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getEndsAt(): ?string
    {
        return $this->endsAt;
    }
    /**
     * When it ends, as an ISO 8601 timestamp. Left out, it stays as it is.
     *
     * @param string|null $endsAt
     *
     * @return self
     */
    public function setEndsAt(?string $endsAt): self
    {
        $this->initialized['endsAt'] = true;
        $this->endsAt = $endsAt;
        return $this;
    }
}