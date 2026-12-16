<?php

namespace Voidhash\Generated\Core\Model;

class SdkInstallAttribution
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
     * The synced campaign name, or null.
     *
     * @var string|null
     */
    protected $campaignName;
    /**
     * The synced ad set name, or null.
     *
     * @var string|null
     */
    protected $adsetName;
    /**
     * The synced ad name, or null.
     *
     * @var string|null
     */
    protected $adName;
    /**
     * The credited touch kind, or null.
     *
     * @var string|null
     */
    protected $kind;
    /**
     * The credited touch in ISO 8601 format, or null.
     *
     * @var string|null
     */
    protected $touchedAt;
    /**
     * Whether the store reports a redownload, null while pending.
     *
     * @var bool|null
     */
    protected $isReinstall;
    /**
     * The destination in the app, or null.
     *
     * @var string|null
     */
    protected $deepLinkPath;
    /**
     * The claimed link's public data, empty without a link.
     *
     * @var array<string, string>
     */
    protected $data;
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
    /**
     * The synced campaign name, or null.
     *
     * @return string|null
     */
    public function getCampaignName(): ?string
    {
        return $this->campaignName;
    }
    /**
     * The synced campaign name, or null.
     *
     * @param string|null $campaignName
     *
     * @return self
     */
    public function setCampaignName(?string $campaignName): self
    {
        $this->initialized['campaignName'] = true;
        $this->campaignName = $campaignName;
        return $this;
    }
    /**
     * The synced ad set name, or null.
     *
     * @return string|null
     */
    public function getAdsetName(): ?string
    {
        return $this->adsetName;
    }
    /**
     * The synced ad set name, or null.
     *
     * @param string|null $adsetName
     *
     * @return self
     */
    public function setAdsetName(?string $adsetName): self
    {
        $this->initialized['adsetName'] = true;
        $this->adsetName = $adsetName;
        return $this;
    }
    /**
     * The synced ad name, or null.
     *
     * @return string|null
     */
    public function getAdName(): ?string
    {
        return $this->adName;
    }
    /**
     * The synced ad name, or null.
     *
     * @param string|null $adName
     *
     * @return self
     */
    public function setAdName(?string $adName): self
    {
        $this->initialized['adName'] = true;
        $this->adName = $adName;
        return $this;
    }
    /**
     * The credited touch kind, or null.
     *
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind;
    }
    /**
     * The credited touch kind, or null.
     *
     * @param string|null $kind
     *
     * @return self
     */
    public function setKind(?string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * The credited touch in ISO 8601 format, or null.
     *
     * @return string|null
     */
    public function getTouchedAt(): ?string
    {
        return $this->touchedAt;
    }
    /**
     * The credited touch in ISO 8601 format, or null.
     *
     * @param string|null $touchedAt
     *
     * @return self
     */
    public function setTouchedAt(?string $touchedAt): self
    {
        $this->initialized['touchedAt'] = true;
        $this->touchedAt = $touchedAt;
        return $this;
    }
    /**
     * Whether the store reports a redownload, null while pending.
     *
     * @return bool|null
     */
    public function getIsReinstall(): ?bool
    {
        return $this->isReinstall;
    }
    /**
     * Whether the store reports a redownload, null while pending.
     *
     * @param bool|null $isReinstall
     *
     * @return self
     */
    public function setIsReinstall(?bool $isReinstall): self
    {
        $this->initialized['isReinstall'] = true;
        $this->isReinstall = $isReinstall;
        return $this;
    }
    /**
     * The destination in the app, or null.
     *
     * @return string|null
     */
    public function getDeepLinkPath(): ?string
    {
        return $this->deepLinkPath;
    }
    /**
     * The destination in the app, or null.
     *
     * @param string|null $deepLinkPath
     *
     * @return self
     */
    public function setDeepLinkPath(?string $deepLinkPath): self
    {
        $this->initialized['deepLinkPath'] = true;
        $this->deepLinkPath = $deepLinkPath;
        return $this;
    }
    /**
     * The claimed link's public data, empty without a link.
     *
     * @return array<string, string>
     */
    public function getData(): iterable
    {
        return $this->data;
    }
    /**
     * The claimed link's public data, empty without a link.
     *
     * @param array<string, string> $data
     *
     * @return self
     */
    public function setData(iterable $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}