<?php

namespace Voidhash\Generated\Core\Model;

class SdkReferralBodyJsonEncoding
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
     * The program's key.
     *
     * @var string
     */
    protected $program;
    /**
     * An id the device keeps when the app is reinstalled, used only to tell a second account on one device from another person.
     *
     * @var string|null
     */
    protected $deviceId;
    /**
     * The program's key.
     *
     * @return string
     */
    public function getProgram(): string
    {
        return $this->program;
    }
    /**
     * The program's key.
     *
     * @param string $program
     *
     * @return self
     */
    public function setProgram(string $program): self
    {
        $this->initialized['program'] = true;
        $this->program = $program;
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