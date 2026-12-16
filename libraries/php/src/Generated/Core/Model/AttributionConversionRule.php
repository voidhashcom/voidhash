<?php

namespace Voidhash\Generated\Core\Model;

class AttributionConversionRule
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
     * Event name, 1 to 255 characters.
     *
     * @var string
     */
    protected $event;
    /**
     * Value from 0 to 63 for Apple's first measurement window.
     *
     * @var int
     */
    protected $fineValue;
    /**
     * Value for any window, low, medium or high.
     *
     * @var string
     */
    protected $coarseValue;
    /**
     * Minimum revenue in currency minor units, or null for any event amount.
     *
     * @var int|null
     */
    protected $minRevenueMinor;
    /**
     * ISO 4217 currency of the minimum, null when no minimum is set.
     *
     * @var string|null
     */
    protected $currency;
    /**
     * Whether to end the measurement window early.
     *
     * @var bool
     */
    protected $isWindowLocked;
    /**
     * Event name, 1 to 255 characters.
     *
     * @return string
     */
    public function getEvent(): string
    {
        return $this->event;
    }
    /**
     * Event name, 1 to 255 characters.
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
     * Value from 0 to 63 for Apple's first measurement window.
     *
     * @return int
     */
    public function getFineValue(): int
    {
        return $this->fineValue;
    }
    /**
     * Value from 0 to 63 for Apple's first measurement window.
     *
     * @param int $fineValue
     *
     * @return self
     */
    public function setFineValue(int $fineValue): self
    {
        $this->initialized['fineValue'] = true;
        $this->fineValue = $fineValue;
        return $this;
    }
    /**
     * Value for any window, low, medium or high.
     *
     * @return string
     */
    public function getCoarseValue(): string
    {
        return $this->coarseValue;
    }
    /**
     * Value for any window, low, medium or high.
     *
     * @param string $coarseValue
     *
     * @return self
     */
    public function setCoarseValue(string $coarseValue): self
    {
        $this->initialized['coarseValue'] = true;
        $this->coarseValue = $coarseValue;
        return $this;
    }
    /**
     * Minimum revenue in currency minor units, or null for any event amount.
     *
     * @return int|null
     */
    public function getMinRevenueMinor(): ?int
    {
        return $this->minRevenueMinor;
    }
    /**
     * Minimum revenue in currency minor units, or null for any event amount.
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
     * ISO 4217 currency of the minimum, null when no minimum is set.
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 currency of the minimum, null when no minimum is set.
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
    /**
     * Whether to end the measurement window early.
     *
     * @return bool
     */
    public function getIsWindowLocked(): bool
    {
        return $this->isWindowLocked;
    }
    /**
     * Whether to end the measurement window early.
     *
     * @param bool $isWindowLocked
     *
     * @return self
     */
    public function setIsWindowLocked(bool $isWindowLocked): self
    {
        $this->initialized['isWindowLocked'] = true;
        $this->isWindowLocked = $isWindowLocked;
        return $this;
    }
}