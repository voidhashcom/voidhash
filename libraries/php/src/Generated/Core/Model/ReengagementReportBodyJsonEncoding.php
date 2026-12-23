<?php

namespace Voidhash\Generated\Core\Model;

class ReengagementReportBodyJsonEncoding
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
     * The first day a link was opened, `YYYY-MM-DD`, in the report time zone.
     *
     * @var string
     */
    protected $from;
    /**
     * The last day a link was opened, inclusive, `YYYY-MM-DD`. The range spans at most 366 days.
     *
     * @var string
     */
    protected $to;
    /**
     * One row per `link`, or per `campaign` the links and ads carried.
     *
     * @var string
     */
    protected $groupBy;
    /**
     * The ISO 4217 code money is reported in. Amounts in another currency are converted at each day's exchange rate. Defaults to `USD`.
     *
     * @var string|null
     */
    protected $currency;
    /**
     * The environment whose purchases count: `production` (the default), `sandbox` or `test`. Opened links come from production keys, or from test keys for `test`.
     *
     * @var string|null
     */
    protected $environment;
    /**
     * The IANA time zone that sets day boundaries, such as the ad account's. Offsets such as `+01:00` are rejected. Defaults to `UTC`.
     *
     * @var string|null
     */
    protected $timezone;
    /**
     * The first day a link was opened, `YYYY-MM-DD`, in the report time zone.
     *
     * @return string
     */
    public function getFrom(): string
    {
        return $this->from;
    }
    /**
     * The first day a link was opened, `YYYY-MM-DD`, in the report time zone.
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
     * The last day a link was opened, inclusive, `YYYY-MM-DD`. The range spans at most 366 days.
     *
     * @return string
     */
    public function getTo(): string
    {
        return $this->to;
    }
    /**
     * The last day a link was opened, inclusive, `YYYY-MM-DD`. The range spans at most 366 days.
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
     * One row per `link`, or per `campaign` the links and ads carried.
     *
     * @return string
     */
    public function getGroupBy(): string
    {
        return $this->groupBy;
    }
    /**
     * One row per `link`, or per `campaign` the links and ads carried.
     *
     * @param string $groupBy
     *
     * @return self
     */
    public function setGroupBy(string $groupBy): self
    {
        $this->initialized['groupBy'] = true;
        $this->groupBy = $groupBy;
        return $this;
    }
    /**
     * The ISO 4217 code money is reported in. Amounts in another currency are converted at each day's exchange rate. Defaults to `USD`.
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
    /**
     * The ISO 4217 code money is reported in. Amounts in another currency are converted at each day's exchange rate. Defaults to `USD`.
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
     * The environment whose purchases count: `production` (the default), `sandbox` or `test`. Opened links come from production keys, or from test keys for `test`.
     *
     * @return string|null
     */
    public function getEnvironment(): ?string
    {
        return $this->environment;
    }
    /**
     * The environment whose purchases count: `production` (the default), `sandbox` or `test`. Opened links come from production keys, or from test keys for `test`.
     *
     * @param string|null $environment
     *
     * @return self
     */
    public function setEnvironment(?string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * The IANA time zone that sets day boundaries, such as the ad account's. Offsets such as `+01:00` are rejected. Defaults to `UTC`.
     *
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }
    /**
     * The IANA time zone that sets day boundaries, such as the ad account's. Offsets such as `+01:00` are rejected. Defaults to `UTC`.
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