<?php

namespace Voidhash\Generated\Core\Model;

class SdkStartFlowPreviewBody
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
     * A short device model to show in Studio, such as iPhone.
     *
     * @var string
     */
    protected $device;
    /**
     * A short device model to show in Studio, such as iPhone.
     *
     * @return string
     */
    public function getDevice(): string
    {
        return $this->device;
    }
    /**
     * A short device model to show in Studio, such as iPhone.
     *
     * @param string $device
     *
     * @return self
     */
    public function setDevice(string $device): self
    {
        $this->initialized['device'] = true;
        $this->device = $device;
        return $this;
    }
}