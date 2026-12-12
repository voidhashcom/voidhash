<?php

namespace Voidhash\Generated\Core\Model;

class SdkFlowPreviewUpdate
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
     * Whether pairing is pending, the session is active, it ended, or its build was withdrawn.
     *
     * @var string
     */
    protected $state;
    /**
     * @var SdkFlowPreviewDelivery
     */
    protected $delivery;
    /**
     * Whether pairing is pending, the session is active, it ended, or its build was withdrawn.
     *
     * @return string
     */
    public function getState(): string
    {
        return $this->state;
    }
    /**
     * Whether pairing is pending, the session is active, it ended, or its build was withdrawn.
     *
     * @param string $state
     *
     * @return self
     */
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * @return SdkFlowPreviewDelivery
     */
    public function getDelivery(): SdkFlowPreviewDelivery
    {
        return $this->delivery;
    }
    /**
     * @param SdkFlowPreviewDelivery $delivery
     *
     * @return self
     */
    public function setDelivery(SdkFlowPreviewDelivery $delivery): self
    {
        $this->initialized['delivery'] = true;
        $this->delivery = $delivery;
        return $this;
    }
}