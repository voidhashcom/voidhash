<?php

namespace Voidhash\Generated\Core\Model;

class SdkPushDeliveryJsonEncoding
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
     * The delivery's id, from the push's data.
     *
     * @var string
     */
    protected $id;
    /**
     * When the device got it, as an ISO 8601 timestamp. A time before the push or after the server's is moved between them; the default is now.
     *
     * @var string|null
     */
    protected $deliveredAt;
    /**
     * The delivery's id, from the push's data.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The delivery's id, from the push's data.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * When the device got it, as an ISO 8601 timestamp. A time before the push or after the server's is moved between them; the default is now.
     *
     * @return string|null
     */
    public function getDeliveredAt(): ?string
    {
        return $this->deliveredAt;
    }
    /**
     * When the device got it, as an ISO 8601 timestamp. A time before the push or after the server's is moved between them; the default is now.
     *
     * @param string|null $deliveredAt
     *
     * @return self
     */
    public function setDeliveredAt(?string $deliveredAt): self
    {
        $this->initialized['deliveredAt'] = true;
        $this->deliveredAt = $deliveredAt;
        return $this;
    }
}