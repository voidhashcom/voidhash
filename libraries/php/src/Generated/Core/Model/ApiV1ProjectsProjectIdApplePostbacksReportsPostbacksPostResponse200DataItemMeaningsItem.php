<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItemMeaningsItem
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
     * An event matching the reported value under the current conversion rules.
     *
     * @var string
     */
    protected $event;
    /**
     * Minimum qualifying revenue in minor units, null for any.
     *
     * @var int|null
     */
    protected $minRevenueMinor;
    /**
     * ISO 4217 currency of the revenue threshold, null for any.
     *
     * @var string|null
     */
    protected $currency;
    /**
     * An event matching the reported value under the current conversion rules.
     *
     * @return string
     */
    public function getEvent(): string
    {
        return $this->event;
    }
    /**
     * An event matching the reported value under the current conversion rules.
     *
     * @param string $event
     *
     * @return self
     */
    public function setEvent(string $event): self
    {
        $this->initialized['event'] = true;
        $this->event = $event;
        return $this;
    }
    /**
     * Minimum qualifying revenue in minor units, null for any.
     *
     * @return int|null
     */
    public function getMinRevenueMinor(): ?int
    {
        return $this->minRevenueMinor;
    }
    /**
     * Minimum qualifying revenue in minor units, null for any.
     *
     * @param int|null $minRevenueMinor
     *
     * @return self
     */
    public function setMinRevenueMinor(?int $minRevenueMinor): self
    {
        $this->initialized['minRevenueMinor'] = true;
        $this->minRevenueMinor = $minRevenueMinor;
        return $this;
    }
    /**
     * ISO 4217 currency of the revenue threshold, null for any.
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 currency of the revenue threshold, null for any.
     *
     * @param string|null $currency
     *
     * @return self
     */
    public function setCurrency(?string $currency): self
    {
        $this->initialized['currency'] = true;
        $this->currency = $currency;
        return $this;
    }
}