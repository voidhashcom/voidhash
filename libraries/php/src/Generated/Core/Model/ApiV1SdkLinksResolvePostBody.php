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
}