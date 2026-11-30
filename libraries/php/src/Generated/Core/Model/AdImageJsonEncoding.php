<?php

namespace Voidhash\Generated\Core\Model;

class AdImageJsonEncoding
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
     * The platform's hash of the image, what a new creative takes as `imageHash`. The same image always has the same.
     *
     * @var string
     */
    protected $id;
    /**
     * The ad account it is registered with, `ad_acct_...`.
     *
     * @var string
     */
    protected $adAccountId;
    /**
     * Where the platform serves it; null when the platform does not say.
     *
     * @var string|null
     */
    protected $url;
    /**
     * The platform's hash of the image, what a new creative takes as `imageHash`. The same image always has the same.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The platform's hash of the image, what a new creative takes as `imageHash`. The same image always has the same.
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
     * The ad account it is registered with, `ad_acct_...`.
     *
     * @return string
     */
    public function getAdAccountId(): string
    {
        return $this->adAccountId;
    }
    /**
     * The ad account it is registered with, `ad_acct_...`.
     *
     * @param string $adAccountId
     *
     * @return self
     */
    public function setAdAccountId(string $adAccountId): self
    {
        $this->initialized['adAccountId'] = true;
        $this->adAccountId = $adAccountId;
        return $this;
    }
    /**
     * Where the platform serves it; null when the platform does not say.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * Where the platform serves it; null when the platform does not say.
     *
     * @param string|null $url
     *
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
}