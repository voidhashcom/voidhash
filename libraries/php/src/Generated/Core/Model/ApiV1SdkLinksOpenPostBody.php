<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1SdkLinksOpenPostBody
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
     * The UUID of this installation.
     *
     * @var string
     */
    protected $installId;
    /**
     * The campaign parameters of the address, such as utm_campaign, ad_network and ad_campaign_id.
     *
     * @var array<string, string>
     */
    protected $campaign;
    /**
     * Milliseconds since the link was opened, for one reported later. Now when omitted. More than 90 days earn no credit.
     *
     * @var int|null
     */
    protected $openedAgoMs;
    /**
     * Milliseconds between the person last using the app and opening the link. Needed by projects that ignore recently active people.
     *
     * @var int|null
     */
    protected $idleMs;
    /**
     * The UUID of this installation.
     *
     * @return string
     */
    public function getInstallId(): string
    {
        return $this->installId;
    }
    /**
     * The UUID of this installation.
     *
     * @param string $installId
     *
     * @return self
     */
    public function setInstallId(string $installId): self
    {
        $this->initialized['installId'] = true;
        $this->installId = $installId;
        return $this;
    }
    /**
     * The campaign parameters of the address, such as utm_campaign, ad_network and ad_campaign_id.
     *
     * @return array<string, string>
     */
    public function getCampaign(): iterable
    {
        return $this->campaign;
    }
    /**
     * The campaign parameters of the address, such as utm_campaign, ad_network and ad_campaign_id.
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
     * Milliseconds since the link was opened, for one reported later. Now when omitted. More than 90 days earn no credit.
     *
     * @return int|null
     */
    public function getOpenedAgoMs(): ?int
    {
        return $this->openedAgoMs;
    }
    /**
     * Milliseconds since the link was opened, for one reported later. Now when omitted. More than 90 days earn no credit.
     *
     * @param int|null $openedAgoMs
     *
     * @return self
     */
    public function setOpenedAgoMs(?int $openedAgoMs): self
    {
        $this->initialized['openedAgoMs'] = true;
        $this->openedAgoMs = $openedAgoMs;
        return $this;
    }
    /**
     * Milliseconds between the person last using the app and opening the link. Needed by projects that ignore recently active people.
     *
     * @return int|null
     */
    public function getIdleMs(): ?int
    {
        return $this->idleMs;
    }
    /**
     * Milliseconds between the person last using the app and opening the link. Needed by projects that ignore recently active people.
     *
     * @param int|null $idleMs
     *
     * @return self
     */
    public function setIdleMs(?int $idleMs): self
    {
        $this->initialized['idleMs'] = true;
        $this->idleMs = $idleMs;
        return $this;
    }
}