<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportSpend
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
     * Spend on ads known to promote what the scope names, in minor units of the report's currency.
     *
     * @var int
     */
    protected $matched;
    /**
     * Spend on ads known to promote something else, in minor units of the report's currency.
     *
     * @var int
     */
    protected $outside;
    /**
     * Spend on ads whose Pixel, app or host is not known, in minor units of the report's currency.
     *
     * @var int
     */
    protected $unknown;
    /**
     * All spend of the ad accounts, in minor units of the report's currency.
     *
     * @var int
     */
    protected $wholeAccount;
    /**
     * Spend on ads known to promote what the scope names, in minor units of the report's currency.
     *
     * @return int
     */
    public function getMatched(): int
    {
        return $this->matched;
    }
    /**
     * Spend on ads known to promote what the scope names, in minor units of the report's currency.
     *
     * @param int $matched
     *
     * @return self
     */
    public function setMatched(int $matched): self
    {
        $this->initialized['matched'] = true;
        $this->matched = $matched;
        return $this;
    }
    /**
     * Spend on ads known to promote something else, in minor units of the report's currency.
     *
     * @return int
     */
    public function getOutside(): int
    {
        return $this->outside;
    }
    /**
     * Spend on ads known to promote something else, in minor units of the report's currency.
     *
     * @param int $outside
     *
     * @return self
     */
    public function setOutside(int $outside): self
    {
        $this->initialized['outside'] = true;
        $this->outside = $outside;
        return $this;
    }
    /**
     * Spend on ads whose Pixel, app or host is not known, in minor units of the report's currency.
     *
     * @return int
     */
    public function getUnknown(): int
    {
        return $this->unknown;
    }
    /**
     * Spend on ads whose Pixel, app or host is not known, in minor units of the report's currency.
     *
     * @param int $unknown
     *
     * @return self
     */
    public function setUnknown(int $unknown): self
    {
        $this->initialized['unknown'] = true;
        $this->unknown = $unknown;
        return $this;
    }
    /**
     * All spend of the ad accounts, in minor units of the report's currency.
     *
     * @return int
     */
    public function getWholeAccount(): int
    {
        return $this->wholeAccount;
    }
    /**
     * All spend of the ad accounts, in minor units of the report's currency.
     *
     * @param int $wholeAccount
     *
     * @return self
     */
    public function setWholeAccount(int $wholeAccount): self
    {
        $this->initialized['wholeAccount'] = true;
        $this->wholeAccount = $wholeAccount;
        return $this;
    }
}