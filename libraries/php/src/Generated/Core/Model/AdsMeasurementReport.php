<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReport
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
     * The project it belongs to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * First day.
     *
     * @var string
     */
    protected $from;
    /**
     * Last day, included.
     *
     * @var string
     */
    protected $to;
    /**
     * IANA time zone days are cut in.
     *
     * @var string
     */
    protected $timezone;
    /**
     * ISO 4217 currency of every amount.
     *
     * @var string
     */
    protected $currency;
    /**
     * What the report covers and how surely.
     *
     * @var AdsMeasurementReportScope
     */
    protected $scope;
    /**
     * Spend by whether it belongs to the scope.
     *
     * @var AdsMeasurementReportSpend
     */
    protected $spend;
    /**
     * What the ad platforms say of the ads in scope.
     *
     * @var AdsMeasurementReportPlatformReported
     */
    protected $platformReported;
    /**
     * What Voidhash measured. Nothing here is estimated.
     *
     * @var AdsMeasurementReportMeasured
     */
    protected $measured;
    /**
     * The same people by how precisely their ad is known. Each level is part of the one above it.
     *
     * @var AdsMeasurementReportMatches
     */
    protected $matches;
    /**
     * Estimated or grouped numbers. They are part of no measured number.
     *
     * @var AdsMeasurementReportModeled
     */
    protected $modeled;
    /**
     * Measured net revenue over spend. Null while the scope is mixed or unknown, or revenue and spend cover different things.
     *
     * @var float|null
     */
    protected $returnOnAdSpend;
    /**
     * Campaigns that delivered, the largest spend first.
     *
     * @var list<AdsMeasurementReportCampaignsItem>
     */
    protected $campaigns;
    /**
     * What the delivering ads promote. An ad can count for several.
     *
     * @var list<AdsMeasurementReportPropertiesItem>
     */
    protected $properties;
    /**
     * What keeps the two sides from agreeing, only as far as it was seen.
     *
     * @var list<AdsMeasurementReportGapsItem>
     */
    protected $gaps;
    /**
     * What to know before comparing the numbers.
     *
     * @var list<AdsMeasurementReportWarningsItem>
     */
    protected $warnings;
    /**
     * The project it belongs to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project it belongs to.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
    /**
     * First day.
     *
     * @return string
     */
    public function getFrom(): string
    {
        return $this->from;
    }
    /**
     * First day.
     *
     * @param string $from
     *
     * @return self
     */
    public function setFrom(string $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * Last day, included.
     *
     * @return string
     */
    public function getTo(): string
    {
        return $this->to;
    }
    /**
     * Last day, included.
     *
     * @param string $to
     *
     * @return self
     */
    public function setTo(string $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
    /**
     * IANA time zone days are cut in.
     *
     * @return string
     */
    public function getTimezone(): string
    {
        return $this->timezone;
    }
    /**
     * IANA time zone days are cut in.
     *
     * @param string $timezone
     *
     * @return self
     */
    public function setTimezone(string $timezone): self
    {
        $this->initialized['timezone'] = true;
        $this->timezone = $timezone;
        return $this;
    }
    /**
     * ISO 4217 currency of every amount.
     *
     * @return string
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 currency of every amount.
     *
     * @param string $currency
     *
     * @return self
     */
    public function setCurrency(string $currency): self
    {
        $this->initialized['currency'] = true;
        $this->currency = $currency;
        return $this;
    }
    /**
     * What the report covers and how surely.
     *
     * @return AdsMeasurementReportScope
     */
    public function getScope(): AdsMeasurementReportScope
    {
        return $this->scope;
    }
    /**
     * What the report covers and how surely.
     *
     * @param AdsMeasurementReportScope $scope
     *
     * @return self
     */
    public function setScope(AdsMeasurementReportScope $scope): self
    {
        $this->initialized['scope'] = true;
        $this->scope = $scope;
        return $this;
    }
    /**
     * Spend by whether it belongs to the scope.
     *
     * @return AdsMeasurementReportSpend
     */
    public function getSpend(): AdsMeasurementReportSpend
    {
        return $this->spend;
    }
    /**
     * Spend by whether it belongs to the scope.
     *
     * @param AdsMeasurementReportSpend $spend
     *
     * @return self
     */
    public function setSpend(AdsMeasurementReportSpend $spend): self
    {
        $this->initialized['spend'] = true;
        $this->spend = $spend;
        return $this;
    }
    /**
     * What the ad platforms say of the ads in scope.
     *
     * @return AdsMeasurementReportPlatformReported
     */
    public function getPlatformReported(): AdsMeasurementReportPlatformReported
    {
        return $this->platformReported;
    }
    /**
     * What the ad platforms say of the ads in scope.
     *
     * @param AdsMeasurementReportPlatformReported $platformReported
     *
     * @return self
     */
    public function setPlatformReported(AdsMeasurementReportPlatformReported $platformReported): self
    {
        $this->initialized['platformReported'] = true;
        $this->platformReported = $platformReported;
        return $this;
    }
    /**
     * What Voidhash measured. Nothing here is estimated.
     *
     * @return AdsMeasurementReportMeasured
     */
    public function getMeasured(): AdsMeasurementReportMeasured
    {
        return $this->measured;
    }
    /**
     * What Voidhash measured. Nothing here is estimated.
     *
     * @param AdsMeasurementReportMeasured $measured
     *
     * @return self
     */
    public function setMeasured(AdsMeasurementReportMeasured $measured): self
    {
        $this->initialized['measured'] = true;
        $this->measured = $measured;
        return $this;
    }
    /**
     * The same people by how precisely their ad is known. Each level is part of the one above it.
     *
     * @return AdsMeasurementReportMatches
     */
    public function getMatches(): AdsMeasurementReportMatches
    {
        return $this->matches;
    }
    /**
     * The same people by how precisely their ad is known. Each level is part of the one above it.
     *
     * @param AdsMeasurementReportMatches $matches
     *
     * @return self
     */
    public function setMatches(AdsMeasurementReportMatches $matches): self
    {
        $this->initialized['matches'] = true;
        $this->matches = $matches;
        return $this;
    }
    /**
     * Estimated or grouped numbers. They are part of no measured number.
     *
     * @return AdsMeasurementReportModeled
     */
    public function getModeled(): AdsMeasurementReportModeled
    {
        return $this->modeled;
    }
    /**
     * Estimated or grouped numbers. They are part of no measured number.
     *
     * @param AdsMeasurementReportModeled $modeled
     *
     * @return self
     */
    public function setModeled(AdsMeasurementReportModeled $modeled): self
    {
        $this->initialized['modeled'] = true;
        $this->modeled = $modeled;
        return $this;
    }
    /**
     * Measured net revenue over spend. Null while the scope is mixed or unknown, or revenue and spend cover different things.
     *
     * @return float|null
     */
    public function getReturnOnAdSpend(): ?float
    {
        return $this->returnOnAdSpend;
    }
    /**
     * Measured net revenue over spend. Null while the scope is mixed or unknown, or revenue and spend cover different things.
     *
     * @param float|null $returnOnAdSpend
     *
     * @return self
     */
    public function setReturnOnAdSpend(?float $returnOnAdSpend): self
    {
        $this->initialized['returnOnAdSpend'] = true;
        $this->returnOnAdSpend = $returnOnAdSpend;
        return $this;
    }
    /**
     * Campaigns that delivered, the largest spend first.
     *
     * @return list<AdsMeasurementReportCampaignsItem>
     */
    public function getCampaigns(): array
    {
        return $this->campaigns;
    }
    /**
     * Campaigns that delivered, the largest spend first.
     *
     * @param list<AdsMeasurementReportCampaignsItem> $campaigns
     *
     * @return self
     */
    public function setCampaigns(array $campaigns): self
    {
        $this->initialized['campaigns'] = true;
        $this->campaigns = $campaigns;
        return $this;
    }
    /**
     * What the delivering ads promote. An ad can count for several.
     *
     * @return list<AdsMeasurementReportPropertiesItem>
     */
    public function getProperties(): array
    {
        return $this->properties;
    }
    /**
     * What the delivering ads promote. An ad can count for several.
     *
     * @param list<AdsMeasurementReportPropertiesItem> $properties
     *
     * @return self
     */
    public function setProperties(array $properties): self
    {
        $this->initialized['properties'] = true;
        $this->properties = $properties;
        return $this;
    }
    /**
     * What keeps the two sides from agreeing, only as far as it was seen.
     *
     * @return list<AdsMeasurementReportGapsItem>
     */
    public function getGaps(): array
    {
        return $this->gaps;
    }
    /**
     * What keeps the two sides from agreeing, only as far as it was seen.
     *
     * @param list<AdsMeasurementReportGapsItem> $gaps
     *
     * @return self
     */
    public function setGaps(array $gaps): self
    {
        $this->initialized['gaps'] = true;
        $this->gaps = $gaps;
        return $this;
    }
    /**
     * What to know before comparing the numbers.
     *
     * @return list<AdsMeasurementReportWarningsItem>
     */
    public function getWarnings(): array
    {
        return $this->warnings;
    }
    /**
     * What to know before comparing the numbers.
     *
     * @param list<AdsMeasurementReportWarningsItem> $warnings
     *
     * @return self
     */
    public function setWarnings(array $warnings): self
    {
        $this->initialized['warnings'] = true;
        $this->warnings = $warnings;
        return $this;
    }
}