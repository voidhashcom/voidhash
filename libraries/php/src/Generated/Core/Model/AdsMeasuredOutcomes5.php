<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasuredOutcomes5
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
     * Visits with the ad's click id or tags.
     *
     * @var int
     */
    protected $visits;
    /**
     * People first brought in by an ad.
     *
     * @var int
     */
    protected $peopleAcquired;
    /**
     * Those who have paid.
     *
     * @var int
     */
    protected $payingPeople;
    /**
     * What they paid, in minor units of the report's currency.
     *
     * @var int
     */
    protected $grossRevenue;
    /**
     * What they were refunded, in minor units of the report's currency.
     *
     * @var int
     */
    protected $refunds;
    /**
     * What they paid less refunds, in minor units of the report's currency.
     *
     * @var int
     */
    protected $netRevenue;
    /**
     * Visits with the ad's click id or tags.
     *
     * @return int
     */
    public function getVisits(): int
    {
        return $this->visits;
    }
    /**
     * Visits with the ad's click id or tags.
     *
     * @param int $visits
     *
     * @return self
     */
    public function setVisits(int $visits): self
    {
        $this->initialized['visits'] = true;
        $this->visits = $visits;
        return $this;
    }
    /**
     * People first brought in by an ad.
     *
     * @return int
     */
    public function getPeopleAcquired(): int
    {
        return $this->peopleAcquired;
    }
    /**
     * People first brought in by an ad.
     *
     * @param int $peopleAcquired
     *
     * @return self
     */
    public function setPeopleAcquired(int $peopleAcquired): self
    {
        $this->initialized['peopleAcquired'] = true;
        $this->peopleAcquired = $peopleAcquired;
        return $this;
    }
    /**
     * Those who have paid.
     *
     * @return int
     */
    public function getPayingPeople(): int
    {
        return $this->payingPeople;
    }
    /**
     * Those who have paid.
     *
     * @param int $payingPeople
     *
     * @return self
     */
    public function setPayingPeople(int $payingPeople): self
    {
        $this->initialized['payingPeople'] = true;
        $this->payingPeople = $payingPeople;
        return $this;
    }
    /**
     * What they paid, in minor units of the report's currency.
     *
     * @return int
     */
    public function getGrossRevenue(): int
    {
        return $this->grossRevenue;
    }
    /**
     * What they paid, in minor units of the report's currency.
     *
     * @param int $grossRevenue
     *
     * @return self
     */
    public function setGrossRevenue(int $grossRevenue): self
    {
        $this->initialized['grossRevenue'] = true;
        $this->grossRevenue = $grossRevenue;
        return $this;
    }
    /**
     * What they were refunded, in minor units of the report's currency.
     *
     * @return int
     */
    public function getRefunds(): int
    {
        return $this->refunds;
    }
    /**
     * What they were refunded, in minor units of the report's currency.
     *
     * @param int $refunds
     *
     * @return self
     */
    public function setRefunds(int $refunds): self
    {
        $this->initialized['refunds'] = true;
        $this->refunds = $refunds;
        return $this;
    }
    /**
     * What they paid less refunds, in minor units of the report's currency.
     *
     * @return int
     */
    public function getNetRevenue(): int
    {
        return $this->netRevenue;
    }
    /**
     * What they paid less refunds, in minor units of the report's currency.
     *
     * @param int $netRevenue
     *
     * @return self
     */
    public function setNetRevenue(int $netRevenue): self
    {
        $this->initialized['netRevenue'] = true;
        $this->netRevenue = $netRevenue;
        return $this;
    }
}