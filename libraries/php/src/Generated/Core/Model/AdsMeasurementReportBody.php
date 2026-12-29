<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportBody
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
     * First day, YYYY-MM-DD in the report's time zone.
     *
     * @var string
     */
    protected $from;
    /**
     * Last day, YYYY-MM-DD, included.
     *
     * @var string
     */
    protected $to;
    /**
     * A saved scope. Give it or filters, not both.
     *
     * @var string|null
     */
    protected $scopeId;
    /**
     * Which ads and revenue to compare. A website ad has to match the Pixels and the hosts given, an app ad the apps.
     *
     * @var AdMeasurementFiltersInput
     */
    protected $filters;
    /**
     * Ad accounts to read. Defaults to every connected one.
     *
     * @var list<string>|null
     */
    protected $adAccountIds;
    /**
     * ISO 4217 currency of the report. Defaults to the ad accounts' currency.
     *
     * @var string|null
     */
    protected $currency;
    /**
     * IANA time zone days are cut in. Defaults to the ad accounts' time zone.
     *
     * @var string|null
     */
    protected $timezone;
    /**
     * First day, YYYY-MM-DD in the report's time zone.
     *
     * @return string
     */
    public function getFrom(): string
    {
        return $this->from;
    }
    /**
     * First day, YYYY-MM-DD in the report's time zone.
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
     * Last day, YYYY-MM-DD, included.
     *
     * @return string
     */
    public function getTo(): string
    {
        return $this->to;
    }
    /**
     * Last day, YYYY-MM-DD, included.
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
     * A saved scope. Give it or filters, not both.
     *
     * @return string|null
     */
    public function getScopeId(): ?string
    {
        return $this->scopeId;
    }
    /**
     * A saved scope. Give it or filters, not both.
     *
     * @param string|null $scopeId
     *
     * @return self
     */
    public function setScopeId(?string $scopeId): self
    {
        $this->initialized['scopeId'] = true;
        $this->scopeId = $scopeId;
        return $this;
    }
    /**
     * Which ads and revenue to compare. A website ad has to match the Pixels and the hosts given, an app ad the apps.
     *
     * @return AdMeasurementFiltersInput
     */
    public function getFilters(): AdMeasurementFiltersInput
    {
        return $this->filters;
    }
    /**
     * Which ads and revenue to compare. A website ad has to match the Pixels and the hosts given, an app ad the apps.
     *
     * @param AdMeasurementFiltersInput $filters
     *
     * @return self
     */
    public function setFilters(AdMeasurementFiltersInput $filters): self
    {
        $this->initialized['filters'] = true;
        $this->filters = $filters;
        return $this;
    }
    /**
     * Ad accounts to read. Defaults to every connected one.
     *
     * @return list<string>|null
     */
    public function getAdAccountIds(): ?array
    {
        return $this->adAccountIds;
    }
    /**
     * Ad accounts to read. Defaults to every connected one.
     *
     * @param list<string>|null $adAccountIds
     *
     * @return self
     */
    public function setAdAccountIds(?array $adAccountIds): self
    {
        $this->initialized['adAccountIds'] = true;
        $this->adAccountIds = $adAccountIds;
        return $this;
    }
    /**
     * ISO 4217 currency of the report. Defaults to the ad accounts' currency.
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 currency of the report. Defaults to the ad accounts' currency.
     *
     * @param string|null $currency
     *
     * @return self
     */
    public function setCurrency(?string $currency): self
    {
        $this->initialized['currency'] = true;
        $this->currency = $currency;
        return $this;
    }
    /**
     * IANA time zone days are cut in. Defaults to the ad accounts' time zone.
     *
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }
    /**
     * IANA time zone days are cut in. Defaults to the ad accounts' time zone.
     *
     * @param string|null $timezone
     *
     * @return self
     */
    public function setTimezone(?string $timezone): self
    {
        $this->initialized['timezone'] = true;
        $this->timezone = $timezone;
        return $this;
    }
}