<?php

namespace Voidhash\Generated\Core\Model;

class RefundPolicyRange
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
     * The least that matches.
     *
     * @var int|null
     */
    protected $min;
    /**
     * The most that matches.
     *
     * @var int|null
     */
    protected $max;
    /**
     * The least that matches.
     *
     * @return int|null
     */
    public function getMin(): ?int
    {
        return $this->min;
    }
    /**
     * The least that matches.
     *
     * @param int|null $min
     *
     * @return self
     */
    public function setMin(?int $min): self
    {
        $this->initialized['min'] = true;
        $this->min = $min;
        return $this;
    }
    /**
     * The most that matches.
     *
     * @return int|null
     */
    public function getMax(): ?int
    {
        return $this->max;
    }
    /**
     * The most that matches.
     *
     * @param int|null $max
     *
     * @return self
     */
    public function setMax(?int $max): self
    {
        $this->initialized['max'] = true;
        $this->max = $max;
        return $this;
    }
}