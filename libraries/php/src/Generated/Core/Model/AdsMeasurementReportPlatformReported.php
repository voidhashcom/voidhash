<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportPlatformReported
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
     * ad_day: counted on the day of the ad, not of the conversion.
     *
     * @var string
     */
    protected $dateBasis;
    /**
     * Impressions.
     *
     * @var int
     */
    protected $impressions;
    /**
     * All clicks.
     *
     * @var int
     */
    protected $clicks;
    /**
     * Clicks on links.
     *
     * @var int
     */
    protected $linkClicks;
    /**
     * Every action the platform credits, whether or not ads were optimized for it.
     *
     * @var list<AdsMeasurementReportPlatformReportedActionsItem>
     */
    protected $actions;
    /**
     * Optimization results. They are part of the actions, not extra.
     *
     * @var list<AdsMeasurementReportPlatformReportedResultsItem>
     */
    protected $results;
    /**
     * The ad sets' attribution settings the default counts follow.
     *
     * @var list<string>
     */
    protected $attributionSettings;
    /**
     * ad_day: counted on the day of the ad, not of the conversion.
     *
     * @return string
     */
    public function getDateBasis(): string
    {
        return $this->dateBasis;
    }
    /**
     * ad_day: counted on the day of the ad, not of the conversion.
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
     * Impressions.
     *
     * @return int
     */
    public function getImpressions(): int
    {
        return $this->impressions;
    }
    /**
     * Impressions.
     *
     * @param int $impressions
     *
     * @return self
     */
    public function setImpressions(int $impressions): self
    {
        $this->initialized['impressions'] = true;
        $this->impressions = $impressions;
        return $this;
    }
    /**
     * All clicks.
     *
     * @return int
     */
    public function getClicks(): int
    {
        return $this->clicks;
    }
    /**
     * All clicks.
     *
     * @param int $clicks
     *
     * @return self
     */
    public function setClicks(int $clicks): self
    {
        $this->initialized['clicks'] = true;
        $this->clicks = $clicks;
        return $this;
    }
    /**
     * Clicks on links.
     *
     * @return int
     */
    public function getLinkClicks(): int
    {
        return $this->linkClicks;
    }
    /**
     * Clicks on links.
     *
     * @param int $linkClicks
     *
     * @return self
     */
    public function setLinkClicks(int $linkClicks): self
    {
        $this->initialized['linkClicks'] = true;
        $this->linkClicks = $linkClicks;
        return $this;
    }
    /**
     * Every action the platform credits, whether or not ads were optimized for it.
     *
     * @return list<AdsMeasurementReportPlatformReportedActionsItem>
     */
    public function getActions(): array
    {
        return $this->actions;
    }
    /**
     * Every action the platform credits, whether or not ads were optimized for it.
     *
     * @param list<AdsMeasurementReportPlatformReportedActionsItem> $actions
     *
     * @return self
     */
    public function setActions(array $actions): self
    {
        $this->initialized['actions'] = true;
        $this->actions = $actions;
        return $this;
    }
    /**
     * Optimization results. They are part of the actions, not extra.
     *
     * @return list<AdsMeasurementReportPlatformReportedResultsItem>
     */
    public function getResults(): array
    {
        return $this->results;
    }
    /**
     * Optimization results. They are part of the actions, not extra.
     *
     * @param list<AdsMeasurementReportPlatformReportedResultsItem> $results
     *
     * @return self
     */
    public function setResults(array $results): self
    {
        $this->initialized['results'] = true;
        $this->results = $results;
        return $this;
    }
    /**
     * The ad sets' attribution settings the default counts follow.
     *
     * @return list<string>
     */
    public function getAttributionSettings(): array
    {
        return $this->attributionSettings;
    }
    /**
     * The ad sets' attribution settings the default counts follow.
     *
     * @param list<string> $attributionSettings
     *
     * @return self
     */
    public function setAttributionSettings(array $attributionSettings): self
    {
        $this->initialized['attributionSettings'] = true;
        $this->attributionSettings = $attributionSettings;
        return $this;
    }
}