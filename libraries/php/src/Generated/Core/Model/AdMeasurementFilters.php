<?php

namespace Voidhash\Generated\Core\Model;

class AdMeasurementFilters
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
     * @var list<string>
     */
    protected $pixelIds;
    /**
     * @var list<string>
     */
    protected $appIds;
    /**
     * @var list<string>
     */
    protected $hosts;
    /**
     * @var list<string>
     */
    protected $paymentProviderIds;
    /**
     * @return list<string>
     */
    public function getPixelIds(): array
    {
        return $this->pixelIds;
    }
    /**
     * @param list<string> $pixelIds
     *
     * @return self
     */
    public function setPixelIds(array $pixelIds): self
    {
        $this->initialized['pixelIds'] = true;
        $this->pixelIds = $pixelIds;
        return $this;
    }
    /**
     * @return list<string>
     */
    public function getAppIds(): array
    {
        return $this->appIds;
    }
    /**
     * @param list<string> $appIds
     *
     * @return self
     */
    public function setAppIds(array $appIds): self
    {
        $this->initialized['appIds'] = true;
        $this->appIds = $appIds;
        return $this;
    }
    /**
     * @return list<string>
     */
    public function getHosts(): array
    {
        return $this->hosts;
    }
    /**
     * @param list<string> $hosts
     *
     * @return self
     */
    public function setHosts(array $hosts): self
    {
        $this->initialized['hosts'] = true;
        $this->hosts = $hosts;
        return $this;
    }
    /**
     * @return list<string>
     */
    public function getPaymentProviderIds(): array
    {
        return $this->paymentProviderIds;
    }
    /**
     * @param list<string> $paymentProviderIds
     *
     * @return self
     */
    public function setPaymentProviderIds(array $paymentProviderIds): self
    {
        $this->initialized['paymentProviderIds'] = true;
        $this->paymentProviderIds = $paymentProviderIds;
        return $this;
    }
}