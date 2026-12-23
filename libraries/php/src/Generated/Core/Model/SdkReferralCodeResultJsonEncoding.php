<?php

namespace Voidhash\Generated\Core\Model;

class SdkReferralCodeResultJsonEncoding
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
     * `applied`: they joined, now or with the same code before. `unknown`: nobody has this code, or its program is off. `own_code`: it is their own, or was made on this device. `already_referred`: they, or someone on this device, joined with another invitation. `not_new`: they used or bought the app before.
     *
     * @var string
     */
    protected $status;
    /**
     * `applied`: they joined, now or with the same code before. `unknown`: nobody has this code, or its program is off. `own_code`: it is their own, or was made on this device. `already_referred`: they, or someone on this device, joined with another invitation. `not_new`: they used or bought the app before.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * `applied`: they joined, now or with the same code before. `unknown`: nobody has this code, or its program is off. `own_code`: it is their own, or was made on this device. `already_referred`: they, or someone on this device, joined with another invitation. `not_new`: they used or bought the app before.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
}