<?php

namespace Voidhash\Generated\Core\Model;

class AdsKeywordRowReported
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
     * Spend in minor units of the account currency.
     *
     * @var int
     */
    protected $spend;
    /**
     * Taps (Apple) or clicks (Google) reported by the platform.
     *
     * @var int
     */
    protected $taps;
    /**
     * Installs reported by the platform, null when unavailable. Google can split an install across keywords, so this may be a fraction.
     *
     * @var float|null
     */
    protected $installs;
    /**
     * Spend in minor units of the account currency.
     *
     * @return int
     */
    public function getSpend(): int
    {
        return $this->spend;
    }
    /**
     * Spend in minor units of the account currency.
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
    /**
     * Taps (Apple) or clicks (Google) reported by the platform.
     *
     * @return int
     */
    public function getTaps(): int
    {
        return $this->taps;
    }
    /**
     * Taps (Apple) or clicks (Google) reported by the platform.
     *
     * @param int $taps
     *
     * @return self
     */
    public function setTaps(int $taps): self
    {
        $this->initialized['taps'] = true;
        $this->taps = $taps;
        return $this;
    }
    /**
     * Installs reported by the platform, null when unavailable. Google can split an install across keywords, so this may be a fraction.
     *
     * @return float|null
     */
    public function getInstalls(): ?float
    {
        return $this->installs;
    }
    /**
     * Installs reported by the platform, null when unavailable. Google can split an install across keywords, so this may be a fraction.
     *
     * @param float|null $installs
     *
     * @return self
     */
    public function setInstalls(?float $installs): self
    {
        $this->initialized['installs'] = true;
        $this->installs = $installs;
        return $this;
    }
}