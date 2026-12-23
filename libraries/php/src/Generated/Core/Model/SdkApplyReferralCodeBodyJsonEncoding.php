<?php

namespace Voidhash\Generated\Core\Model;

class SdkApplyReferralCodeBodyJsonEncoding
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
     * The code as the person typed it; case, spaces and dashes don't matter.
     *
     * @var string
     */
    protected $code;
    /**
     * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person.
     *
     * @var string|null
     */
    protected $deviceId;
    /**
     * The code as the person typed it; case, spaces and dashes don't matter.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The code as the person typed it; case, spaces and dashes don't matter.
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
     * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person.
     *
     * @return string|null
     */
    public function getDeviceId(): ?string
    {
        return $this->deviceId;
    }
    /**
     * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person.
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
}