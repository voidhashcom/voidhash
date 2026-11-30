<?php

namespace Voidhash\Generated\Core\Model;

class AdManagementAudienceApproximateSize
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
     * The lower end of the estimate.
     *
     * @var int
     */
    protected $lower;
    /**
     * The upper end of the estimate.
     *
     * @var int
     */
    protected $upper;
    /**
     * The lower end of the estimate.
     *
     * @return int
     */
    public function getLower(): int
    {
        return $this->lower;
    }
    /**
     * The lower end of the estimate.
     *
     * @param int $lower
     *
     * @return self
     */
    public function setLower(int $lower): self
    {
        $this->initialized['lower'] = true;
        $this->lower = $lower;
        return $this;
    }
    /**
     * The upper end of the estimate.
     *
     * @return int
     */
    public function getUpper(): int
    {
        return $this->upper;
    }
    /**
     * The upper end of the estimate.
     *
     * @param int $upper
     *
     * @return self
     */
    public function setUpper(int $upper): self
    {
        $this->initialized['upper'] = true;
        $this->upper = $upper;
        return $this;
    }
}