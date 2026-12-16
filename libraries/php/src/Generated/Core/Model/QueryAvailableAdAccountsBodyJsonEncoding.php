<?php

namespace Voidhash\Generated\Core\Model;

class QueryAvailableAdAccountsBodyJsonEncoding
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
     * The platform accepting an entered credential.
     *
     * @var string
     */
    protected $platform;
    /**
     * A Meta system user token with ads_read or an Apple Ads API credential as JSON. Used for this request only and not stored.
     *
     * @var string
     */
    protected $accessToken;
    /**
     * The platform accepting an entered credential.
     *
     * @return string
     */
    public function getPlatform(): string
    {
        return $this->platform;
    }
    /**
     * The platform accepting an entered credential.
     *
     * @param string $platform
     *
     * @return self
     */
    public function setPlatform(string $platform): self
    {
        $this->initialized['platform'] = true;
        $this->platform = $platform;
        return $this;
    }
    /**
     * A Meta system user token with ads_read or an Apple Ads API credential as JSON. Used for this request only and not stored.
     *
     * @return string
     */
    public function getAccessToken(): string
    {
        return $this->accessToken;
    }
    /**
     * A Meta system user token with ads_read or an Apple Ads API credential as JSON. Used for this request only and not stored.
     *
     * @param string $accessToken
     *
     * @return self
     */
    public function setAccessToken(string $accessToken): self
    {
        $this->initialized['accessToken'] = true;
        $this->accessToken = $accessToken;
        return $this;
    }
}