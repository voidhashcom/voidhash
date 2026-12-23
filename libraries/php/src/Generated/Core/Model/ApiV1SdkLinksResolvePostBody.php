<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1SdkLinksResolvePostBody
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
     * The short link, limited to its origin, path and campaign fields.
     *
     * @var string
     */
    protected $url;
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
     * The short link, limited to its origin, path and campaign fields.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * The short link, limited to its origin, path and campaign fields.
     *
     * @param string $url
     *
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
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