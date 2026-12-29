<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportPlatformReportedResultsItem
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
     * What the ads were optimized for, or null when not known.
     *
     * @var string|null
     */
    protected $type;
    /**
     * Results of that kind, or null when not known.
     *
     * @var float|null
     */
    protected $count;
    /**
     * Spend of the ads optimized for it, in minor units of the report's currency.
     *
     * @var int
     */
    protected $spend;
    /**
     * What the ads were optimized for, or null when not known.
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * What the ads were optimized for, or null when not known.
     *
     * @param string|null $type
     *
     * @return self
     */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * Results of that kind, or null when not known.
     *
     * @return float|null
     */
    public function getCount(): ?float
    {
        return $this->count;
    }
    /**
     * Results of that kind, or null when not known.
     *
     * @param float|null $count
     *
     * @return self
     */
    public function setCount(?float $count): self
    {
        $this->initialized['count'] = true;
        $this->count = $count;
        return $this;
    }
    /**
     * Spend of the ads optimized for it, in minor units of the report's currency.
     *
     * @return int
     */
    public function getSpend(): int
    {
        return $this->spend;
    }
    /**
     * Spend of the ads optimized for it, in minor units of the report's currency.
     *
     * @param int $spend
     *
     * @return self
     */
    public function setSpend(int $spend): self
    {
        $this->initialized['spend'] = true;
        $this->spend = $spend;
        return $this;
    }
}