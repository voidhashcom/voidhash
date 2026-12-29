<?php

namespace Voidhash\Generated\Core\Model;

class AdMeasurementFiltersInput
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
     * Promoted Meta Pixel ids.
     *
     * @var list<string>|null
     */
    protected $pixelIds;
    /**
     * Promoted apps: bundle ids, package names or numeric App Store ids.
     *
     * @var list<string>|null
     */
    protected $appIds;
    /**
     * Hosts ads lead to, such as shop.example.com. Subdomains count only when named.
     *
     * @var list<string>|null
     */
    protected $hosts;
    /**
     * Payment providers revenue is read from. They never narrow spend.
     *
     * @var list<string>|null
     */
    protected $paymentProviderIds;
    /**
     * Promoted Meta Pixel ids.
     *
     * @return list<string>|null
     */
    public function getPixelIds(): ?array
    {
        return $this->pixelIds;
    }
    /**
     * Promoted Meta Pixel ids.
     *
     * @param list<string>|null $pixelIds
     *
     * @return self
     */
    public function setPixelIds(?array $pixelIds): self
    {
        $this->initialized['pixelIds'] = true;
        $this->pixelIds = $pixelIds;
        return $this;
    }
    /**
     * Promoted apps: bundle ids, package names or numeric App Store ids.
     *
     * @return list<string>|null
     */
    public function getAppIds(): ?array
    {
        return $this->appIds;
    }
    /**
     * Promoted apps: bundle ids, package names or numeric App Store ids.
     *
     * @param list<string>|null $appIds
     *
     * @return self
     */
    public function setAppIds(?array $appIds): self
    {
        $this->initialized['appIds'] = true;
        $this->appIds = $appIds;
        return $this;
    }
    /**
     * Hosts ads lead to, such as shop.example.com. Subdomains count only when named.
     *
     * @return list<string>|null
     */
    public function getHosts(): ?array
    {
        return $this->hosts;
    }
    /**
     * Hosts ads lead to, such as shop.example.com. Subdomains count only when named.
     *
     * @param list<string>|null $hosts
     *
     * @return self
     */
    public function setHosts(?array $hosts): self
    {
        $this->initialized['hosts'] = true;
        $this->hosts = $hosts;
        return $this;
    }
    /**
     * Payment providers revenue is read from. They never narrow spend.
     *
     * @return list<string>|null
     */
    public function getPaymentProviderIds(): ?array
    {
        return $this->paymentProviderIds;
    }
    /**
     * Payment providers revenue is read from. They never narrow spend.
     *
     * @param list<string>|null $paymentProviderIds
     *
     * @return self
     */
    public function setPaymentProviderIds(?array $paymentProviderIds): self
    {
        $this->initialized['paymentProviderIds'] = true;
        $this->paymentProviderIds = $paymentProviderIds;
        return $this;
    }
}