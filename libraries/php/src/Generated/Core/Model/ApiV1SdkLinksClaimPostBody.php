<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1SdkLinksClaimPostBody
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
     * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person when the link is a referral's.
     *
     * @var string|null
     */
    protected $deviceId;
    /**
     * The opaque token from vh_click or the open page.
     *
     * @var string
     */
    protected $token;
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
     * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person when the link is a referral's.
     *
     * @return string|null
     */
    public function getDeviceId(): ?string
    {
        return $this->deviceId;
    }
    /**
     * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person when the link is a referral's.
     *
     * @param string|null $deviceId
     *
     * @return self
     */
    public function setDeviceId(?string $deviceId): self
    {
        $this->initialized['deviceId'] = true;
        $this->deviceId = $deviceId;
        return $this;
    }
    /**
     * The opaque token from vh_click or the open page.
     *
     * @return string
     */
    public function getToken(): string
    {
        return $this->token;
    }
    /**
     * The opaque token from vh_click or the open page.
     *
     * @param string $token
     *
     * @return self
     */
    public function setToken(string $token): self
    {
        $this->initialized['token'] = true;
        $this->token = $token;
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