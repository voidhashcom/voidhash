<?php

namespace Voidhash\Generated\Core\Model;

class SdkLinkResultLink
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
     * The attribution link id.
     *
     * @var string
     */
    protected $id;
    /**
     * Path to open in the app, or null for its first screen.
     *
     * @var string|null
     */
    protected $deepLinkPath;
    /**
     * Public data configured on the link.
     *
     * @var array<string, string>
     */
    protected $data;
    /**
     * Campaign parameters and click ids, empty without ad attribution consent.
     *
     * @var array<string, string>
     */
    protected $campaign;
    /**
     * The ad network, or null if unknown or consent is absent.
     *
     * @var string|null
     */
    protected $adNetwork;
    /**
     * ISO 8601 click time, or null without consent.
     *
     * @var string|null
     */
    protected $clickedAt;
    /**
     * The attribution link id.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The attribution link id.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * Path to open in the app, or null for its first screen.
     *
     * @return string|null
     */
    public function getDeepLinkPath(): ?string
    {
        return $this->deepLinkPath;
    }
    /**
     * Path to open in the app, or null for its first screen.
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
     * Public data configured on the link.
     *
     * @return array<string, string>
     */
    public function getData(): iterable
    {
        return $this->data;
    }
    /**
     * Public data configured on the link.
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
    /**
     * Campaign parameters and click ids, empty without ad attribution consent.
     *
     * @return array<string, string>
     */
    public function getCampaign(): iterable
    {
        return $this->campaign;
    }
    /**
     * Campaign parameters and click ids, empty without ad attribution consent.
     *
     * @param array<string, string> $campaign
     *
     * @return self
     */
    public function setCampaign(iterable $campaign): self
    {
        $this->initialized['campaign'] = true;
        $this->campaign = $campaign;
        return $this;
    }
    /**
     * The ad network, or null if unknown or consent is absent.
     *
     * @return string|null
     */
    public function getAdNetwork(): ?string
    {
        return $this->adNetwork;
    }
    /**
     * The ad network, or null if unknown or consent is absent.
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
     * ISO 8601 click time, or null without consent.
     *
     * @return string|null
     */
    public function getClickedAt(): ?string
    {
        return $this->clickedAt;
    }
    /**
     * ISO 8601 click time, or null without consent.
     *
     * @param string|null $clickedAt
     *
     * @return self
     */
    public function setClickedAt(?string $clickedAt): self
    {
        $this->initialized['clickedAt'] = true;
        $this->clickedAt = $clickedAt;
        return $this;
    }
}