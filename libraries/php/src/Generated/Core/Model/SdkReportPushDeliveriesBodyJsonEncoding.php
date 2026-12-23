<?php

namespace Voidhash\Generated\Core\Model;

class SdkReportPushDeliveriesBodyJsonEncoding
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
     * The push notifications the device got, 1 to 100.
     *
     * @var list<SdkPushDeliveryJsonEncoding>
     */
    protected $deliveries;
    /**
     * The push notifications the device got, 1 to 100.
     *
     * @return list<SdkPushDeliveryJsonEncoding>
     */
    public function getDeliveries(): array
    {
        return $this->deliveries;
    }
    /**
     * The push notifications the device got, 1 to 100.
     *
     * @param list<SdkPushDeliveryJsonEncoding> $deliveries
     *
     * @return self
     */
    public function setDeliveries(array $deliveries): self
    {
        $this->initialized['deliveries'] = true;
        $this->deliveries = $deliveries;
        return $this;
    }
}