<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportModeled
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
     * Installs Apple reported in aggregate, naming nobody. Null without any postback.
     *
     * @var int|null
     */
    protected $appleInstalls;
    /**
     * included_not_separable when the platform's counts include conversions it modeled and does not say how many, or not_reported.
     *
     * @var string
     */
    protected $platformConversions;
    /**
     * Installs Apple reported in aggregate, naming nobody. Null without any postback.
     *
     * @return int|null
     */
    public function getAppleInstalls(): ?int
    {
        return $this->appleInstalls;
    }
    /**
     * Installs Apple reported in aggregate, naming nobody. Null without any postback.
     *
     * @param int|null $appleInstalls
     *
     * @return self
     */
    public function setAppleInstalls(?int $appleInstalls): self
    {
        $this->initialized['appleInstalls'] = true;
        $this->appleInstalls = $appleInstalls;
        return $this;
    }
    /**
     * included_not_separable when the platform's counts include conversions it modeled and does not say how many, or not_reported.
     *
     * @return string
     */
    public function getPlatformConversions(): string
    {
        return $this->platformConversions;
    }
    /**
     * included_not_separable when the platform's counts include conversions it modeled and does not say how many, or not_reported.
     *
     * @param string $platformConversions
     *
     * @return self
     */
    public function setPlatformConversions(string $platformConversions): self
    {
        $this->initialized['platformConversions'] = true;
        $this->platformConversions = $platformConversions;
        return $this;
    }
}