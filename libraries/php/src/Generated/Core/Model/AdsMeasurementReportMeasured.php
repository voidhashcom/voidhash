<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportMeasured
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
     * acquisition_date: people by the day an ad brought them in.
     *
     * @var string
     */
    protected $dateBasis;
    /**
     * Days a payment may follow the ad's visit or install.
     *
     * @var int
     */
    protected $attributionWindowDays;
    /**
     * People brought by ads of the scope.
     *
     * @var AdsMeasuredOutcomes
     */
    protected $matched;
    /**
     * People brought by other ads.
     *
     * @var AdsMeasuredOutcomes1
     */
    protected $outside;
    /**
     * People brought by the connected networks, by which ads is not known.
     *
     * @var AdsMeasuredOutcomes2
     */
    protected $unknown;
    /**
     * acquisition_date: people by the day an ad brought them in.
     *
     * @return string
     */
    public function getDateBasis(): string
    {
        return $this->dateBasis;
    }
    /**
     * acquisition_date: people by the day an ad brought them in.
     *
     * @param string $dateBasis
     *
     * @return self
     */
    public function setDateBasis(string $dateBasis): self
    {
        $this->initialized['dateBasis'] = true;
        $this->dateBasis = $dateBasis;
        return $this;
    }
    /**
     * Days a payment may follow the ad's visit or install.
     *
     * @return int
     */
    public function getAttributionWindowDays(): int
    {
        return $this->attributionWindowDays;
    }
    /**
     * Days a payment may follow the ad's visit or install.
     *
     * @param int $attributionWindowDays
     *
     * @return self
     */
    public function setAttributionWindowDays(int $attributionWindowDays): self
    {
        $this->initialized['attributionWindowDays'] = true;
        $this->attributionWindowDays = $attributionWindowDays;
        return $this;
    }
    /**
     * People brought by ads of the scope.
     *
     * @return AdsMeasuredOutcomes
     */
    public function getMatched(): AdsMeasuredOutcomes
    {
        return $this->matched;
    }
    /**
     * People brought by ads of the scope.
     *
     * @param AdsMeasuredOutcomes $matched
     *
     * @return self
     */
    public function setMatched(AdsMeasuredOutcomes $matched): self
    {
        $this->initialized['matched'] = true;
        $this->matched = $matched;
        return $this;
    }
    /**
     * People brought by other ads.
     *
     * @return AdsMeasuredOutcomes1
     */
    public function getOutside(): AdsMeasuredOutcomes1
    {
        return $this->outside;
    }
    /**
     * People brought by other ads.
     *
     * @param AdsMeasuredOutcomes1 $outside
     *
     * @return self
     */
    public function setOutside(AdsMeasuredOutcomes1 $outside): self
    {
        $this->initialized['outside'] = true;
        $this->outside = $outside;
        return $this;
    }
    /**
     * People brought by the connected networks, by which ads is not known.
     *
     * @return AdsMeasuredOutcomes2
     */
    public function getUnknown(): AdsMeasuredOutcomes2
    {
        return $this->unknown;
    }
    /**
     * People brought by the connected networks, by which ads is not known.
     *
     * @param AdsMeasuredOutcomes2 $unknown
     *
     * @return self
     */
    public function setUnknown(AdsMeasuredOutcomes2 $unknown): self
    {
        $this->initialized['unknown'] = true;
        $this->unknown = $unknown;
        return $this;
    }
}