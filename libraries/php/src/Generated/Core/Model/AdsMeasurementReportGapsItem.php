<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportGapsItem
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
     * What is missing, such as ad_not_named or app_did_not_report.
     *
     * @var string
     */
    protected $code;
    /**
     * What is counted: people, installs, payments, postbacks, visits, conversions or revenue.
     *
     * @var string
     */
    protected $unit;
    /**
     * How many, or minor units for revenue. Null when the gap exists but its size is not known.
     *
     * @var int|null
     */
    protected $count;
    /**
     * What is missing, such as ad_not_named or app_did_not_report.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * What is missing, such as ad_not_named or app_did_not_report.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * What is counted: people, installs, payments, postbacks, visits, conversions or revenue.
     *
     * @return string
     */
    public function getUnit(): string
    {
        return $this->unit;
    }
    /**
     * What is counted: people, installs, payments, postbacks, visits, conversions or revenue.
     *
     * @param string $unit
     *
     * @return self
     */
    public function setUnit(string $unit): self
    {
        $this->initialized['unit'] = true;
        $this->unit = $unit;
        return $this;
    }
    /**
     * How many, or minor units for revenue. Null when the gap exists but its size is not known.
     *
     * @return int|null
     */
    public function getCount(): ?int
    {
        return $this->count;
    }
    /**
     * How many, or minor units for revenue. Null when the gap exists but its size is not known.
     *
     * @param int|null $count
     *
     * @return self
     */
    public function setCount(?int $count): self
    {
        $this->initialized['count'] = true;
        $this->count = $count;
        return $this;
    }
}