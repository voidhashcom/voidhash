<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportPropertiesItem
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
     * pixel, app or host.
     *
     * @var string
     */
    protected $kind;
    /**
     * The id or host.
     *
     * @var string
     */
    protected $value;
    /**
     * Spend on ads promoting it, in minor units of the report's currency.
     *
     * @var int
     */
    protected $spend;
    /**
     * pixel, app or host.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * pixel, app or host.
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
     * The id or host.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * The id or host.
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue(string $value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
    /**
     * Spend on ads promoting it, in minor units of the report's currency.
     *
     * @return int
     */
    public function getSpend(): int
    {
        return $this->spend;
    }
    /**
     * Spend on ads promoting it, in minor units of the report's currency.
     *
     * @param int $spend
     *
     * @return self
     */
    public function setSpend(int $spend): self
    {
        $this->initialized['spend'] = true;
        $this->spend = $spend;
        return $this;
    }
}