<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1SdkLinksRedeemPostBody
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
     * The redemption link, without anything after its path.
     *
     * @var string
     */
    protected $url;
    /**
     * The redemption link, without anything after its path.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * The redemption link, without anything after its path.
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
}