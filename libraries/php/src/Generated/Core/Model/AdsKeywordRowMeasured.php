<?php

namespace Voidhash\Generated\Core\Model;

class AdsKeywordRowMeasured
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
     * Installs credited to the keyword by Voidhash.
     *
     * @var int
     */
    protected $installs;
    /**
     * Revenue after refunds through the last day, in US cents, null when unknown.
     *
     * @var int|null
     */
    protected $netRevenueUsd;
    /**
     * Installs credited to the keyword by Voidhash.
     *
     * @return int
     */
    public function getInstalls(): int
    {
        return $this->installs;
    }
    /**
     * Installs credited to the keyword by Voidhash.
     *
     * @param int $installs
     *
     * @return self
     */
    public function setInstalls(int $installs): self
    {
        $this->initialized['installs'] = true;
        $this->installs = $installs;
        return $this;
    }
    /**
     * Revenue after refunds through the last day, in US cents, null when unknown.
     *
     * @return int|null
     */
    public function getNetRevenueUsd(): ?int
    {
        return $this->netRevenueUsd;
    }
    /**
     * Revenue after refunds through the last day, in US cents, null when unknown.
     *
     * @param int|null $netRevenueUsd
     *
     * @return self
     */
    public function setNetRevenueUsd(?int $netRevenueUsd): self
    {
        $this->initialized['netRevenueUsd'] = true;
        $this->netRevenueUsd = $netRevenueUsd;
        return $this;
    }
}