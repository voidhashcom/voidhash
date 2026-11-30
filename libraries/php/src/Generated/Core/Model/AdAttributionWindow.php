<?php

namespace Voidhash\Generated\Core\Model;

class AdAttributionWindow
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
     * Days after a click a conversion is credited to it: 1 or 7.
     *
     * @var int
     */
    protected $clickDays;
    /**
     * Days after a view a conversion is credited to it: 0 or 1.
     *
     * @var int
     */
    protected $viewDays;
    /**
     * Days after a click a conversion is credited to it: 1 or 7.
     *
     * @return int
     */
    public function getClickDays(): int
    {
        return $this->clickDays;
    }
    /**
     * Days after a click a conversion is credited to it: 1 or 7.
     *
     * @param int $clickDays
     *
     * @return self
     */
    public function setClickDays(int $clickDays): self
    {
        $this->initialized['clickDays'] = true;
        $this->clickDays = $clickDays;
        return $this;
    }
    /**
     * Days after a view a conversion is credited to it: 0 or 1.
     *
     * @return int
     */
    public function getViewDays(): int
    {
        return $this->viewDays;
    }
    /**
     * Days after a view a conversion is credited to it: 0 or 1.
     *
     * @param int $viewDays
     *
     * @return self
     */
    public function setViewDays(int $viewDays): self
    {
        $this->initialized['viewDays'] = true;
        $this->viewDays = $viewDays;
        return $this;
    }
}