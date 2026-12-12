<?php

namespace Voidhash\Generated\Core\Model;

class SdkPollFlowPreviewBody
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
     * The last delivery the device received, so a retry never restarts a running flow.
     *
     * @var string|null
     */
    protected $lastDeliveryId;
    /**
     * End this session and discard its queued build.
     *
     * @var bool|null
     */
    protected $end;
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
     * The last delivery the device received, so a retry never restarts a running flow.
     *
     * @return string|null
     */
    public function getLastDeliveryId(): ?string
    {
        return $this->lastDeliveryId;
    }
    /**
     * The last delivery the device received, so a retry never restarts a running flow.
     *
     * @param string|null $lastDeliveryId
     *
     * @return self
     */
    public function setLastDeliveryId(?string $lastDeliveryId): self
    {
        $this->initialized['lastDeliveryId'] = true;
        $this->lastDeliveryId = $lastDeliveryId;
        return $this;
    }
    /**
     * End this session and discard its queued build.
     *
     * @return bool|null
     */
    public function getEnd(): ?bool
    {
        return $this->end;
    }
    /**
     * End this session and discard its queued build.
     *
     * @param bool|null $end
     *
     * @return self
     */
    public function setEnd(?bool $end): self
    {
        $this->initialized['end'] = true;
        $this->end = $end;
        return $this;
    }
}