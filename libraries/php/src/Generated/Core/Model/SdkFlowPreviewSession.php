<?php

namespace Voidhash\Generated\Core\Model;

class SdkFlowPreviewSession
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
     * The six digits displayed on the device. Only a signed-in Studio user can pair it.
     *
     * @var string
     */
    protected $code;
    /**
     * The device's private session token. Never display it or include it in a URL.
     *
     * @var string
     */
    protected $token;
    /**
     * How long the code can be used to pair.
     *
     * @var int
     */
    protected $expiresInSeconds;
    /**
     * The six digits displayed on the device. Only a signed-in Studio user can pair it.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The six digits displayed on the device. Only a signed-in Studio user can pair it.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * The device's private session token. Never display it or include it in a URL.
     *
     * @return string
     */
    public function getToken(): string
    {
        return $this->token;
    }
    /**
     * The device's private session token. Never display it or include it in a URL.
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
     * How long the code can be used to pair.
     *
     * @return int
     */
    public function getExpiresInSeconds(): int
    {
        return $this->expiresInSeconds;
    }
    /**
     * How long the code can be used to pair.
     *
     * @param int $expiresInSeconds
     *
     * @return self
     */
    public function setExpiresInSeconds(int $expiresInSeconds): self
    {
        $this->initialized['expiresInSeconds'] = true;
        $this->expiresInSeconds = $expiresInSeconds;
        return $this;
    }
}