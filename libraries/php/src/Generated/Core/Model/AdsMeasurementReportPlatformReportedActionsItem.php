<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportPlatformReportedActionsItem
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
     * The kind of action, such as purchase.
     *
     * @var string
     */
    protected $kind;
    /**
     * How many the platform reports.
     *
     * @var float
     */
    protected $count;
    /**
     * Their value in minor units of the report's currency, or null when not reported for every day.
     *
     * @var int|null
     */
    protected $value;
    /**
     * The same actions by explicit attribution window.
     *
     * @var list<AdsMeasurementReportPlatformReportedActionsItemWindowsItem>
     */
    protected $windows;
    /**
     * The kind of action, such as purchase.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * The kind of action, such as purchase.
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * How many the platform reports.
     *
     * @return float
     */
    public function getCount(): float
    {
        return $this->count;
    }
    /**
     * How many the platform reports.
     *
     * @param float $count
     *
     * @return self
     */
    public function setCount(float $count): self
    {
        $this->initialized['count'] = true;
        $this->count = $count;
        return $this;
    }
    /**
     * Their value in minor units of the report's currency, or null when not reported for every day.
     *
     * @return int|null
     */
    public function getValue(): ?int
    {
        return $this->value;
    }
    /**
     * Their value in minor units of the report's currency, or null when not reported for every day.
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
    /**
     * The same actions by explicit attribution window.
     *
     * @return list<AdsMeasurementReportPlatformReportedActionsItemWindowsItem>
     */
    public function getWindows(): array
    {
        return $this->windows;
    }
    /**
     * The same actions by explicit attribution window.
     *
     * @param list<AdsMeasurementReportPlatformReportedActionsItemWindowsItem> $windows
     *
     * @return self
     */
    public function setWindows(array $windows): self
    {
        $this->initialized['windows'] = true;
        $this->windows = $windows;
        return $this;
    }
}