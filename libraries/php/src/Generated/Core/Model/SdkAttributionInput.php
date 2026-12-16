<?php

namespace Voidhash\Generated\Core\Model;

class SdkAttributionInput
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
     * The installation's attribution status.
     *
     * @var string
     */
    protected $status;
    /**
     * The credited source, or null.
     *
     * @var string|null
     */
    protected $source;
    /**
     * The credited ad network, or null.
     *
     * @var string|null
     */
    protected $adNetwork;
    /**
     * The campaign's platform id, or null.
     *
     * @var string|null
     */
    protected $campaignId;
    /**
     * The ad set's platform id, or null.
     *
     * @var string|null
     */
    protected $adsetId;
    /**
     * The ad's platform id, or null.
     *
     * @var string|null
     */
    protected $adId;
    /**
     * The installation's attribution status.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * The installation's attribution status.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * The credited source, or null.
     *
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source;
    }
    /**
     * The credited source, or null.
     *
     * @param string|null $source
     *
     * @return self
     */
    public function setSource(?string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * The credited ad network, or null.
     *
     * @return string|null
     */
    public function getAdNetwork(): ?string
    {
        return $this->adNetwork;
    }
    /**
     * The credited ad network, or null.
     *
     * @param string|null $adNetwork
     *
     * @return self
     */
    public function setAdNetwork(?string $adNetwork): self
    {
        $this->initialized['adNetwork'] = true;
        $this->adNetwork = $adNetwork;
        return $this;
    }
    /**
     * The campaign's platform id, or null.
     *
     * @return string|null
     */
    public function getCampaignId(): ?string
    {
        return $this->campaignId;
    }
    /**
     * The campaign's platform id, or null.
     *
     * @param string|null $campaignId
     *
     * @return self
     */
    public function setCampaignId(?string $campaignId): self
    {
        $this->initialized['campaignId'] = true;
        $this->campaignId = $campaignId;
        return $this;
    }
    /**
     * The ad set's platform id, or null.
     *
     * @return string|null
     */
    public function getAdsetId(): ?string
    {
        return $this->adsetId;
    }
    /**
     * The ad set's platform id, or null.
     *
     * @param string|null $adsetId
     *
     * @return self
     */
    public function setAdsetId(?string $adsetId): self
    {
        $this->initialized['adsetId'] = true;
        $this->adsetId = $adsetId;
        return $this;
    }
    /**
     * The ad's platform id, or null.
     *
     * @return string|null
     */
    public function getAdId(): ?string
    {
        return $this->adId;
    }
    /**
     * The ad's platform id, or null.
     *
     * @param string|null $adId
     *
     * @return self
     */
    public function setAdId(?string $adId): self
    {
        $this->initialized['adId'] = true;
        $this->adId = $adId;
        return $this;
    }
}