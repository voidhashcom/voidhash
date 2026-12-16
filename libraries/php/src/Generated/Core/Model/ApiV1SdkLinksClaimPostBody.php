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
     * The opaque token from vh_click or the open page.
     *
     * @var string
     */
    protected $token;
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
}