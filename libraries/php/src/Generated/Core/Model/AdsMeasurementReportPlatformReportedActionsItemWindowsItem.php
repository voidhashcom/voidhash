<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportPlatformReportedActionsItemWindowsItem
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
     * 7d_click or 1d_view.
     *
     * @var string
     */
    protected $window;
    /**
     * Actions in the window, or null when not read.
     *
     * @var float|null
     */
    protected $count;
    /**
     * Their value in minor units, or null when not read.
     *
     * @var int|null
     */
    protected $value;
    /**
     * 7d_click or 1d_view.
     *
     * @return string
     */
    public function getWindow(): string
    {
        return $this->window;
    }
    /**
     * 7d_click or 1d_view.
     *
     * @param string $window
     *
     * @return self
     */
    public function setWindow(string $window): self
    {
        $this->initialized['window'] = true;
        $this->window = $window;
        return $this;
    }
    /**
     * Actions in the window, or null when not read.
     *
     * @return float|null
     */
    public function getCount(): ?float
    {
        return $this->count;
    }
    /**
     * Actions in the window, or null when not read.
     *
     * @param float|null $count
     *
     * @return self
     */
    public function setCount(?float $count): self
    {
        $this->initialized['count'] = true;
        $this->count = $count;
        return $this;
    }
    /**
     * Their value in minor units, or null when not read.
     *
     * @return int|null
     */
    public function getValue(): ?int
    {
        return $this->value;
    }
    /**
     * Their value in minor units, or null when not read.
     *
     * @param int|null $value
     *
     * @return self
     */
    public function setValue(?int $value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
}