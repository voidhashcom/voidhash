<?php

namespace Voidhash\Generated\Core\Model;

class ReengagementReportResultJsonEncoding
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
     * The project the report covers.
     *
     * @var string
     */
    protected $projectId;
    /**
     * The first day a link was opened, `YYYY-MM-DD`.
     *
     * @var string
     */
    protected $from;
    /**
     * The last day a link was opened, inclusive, `YYYY-MM-DD`.
     *
     * @var string
     */
    protected $to;
    /**
     * What the rows group by.
     *
     * @var string
     */
    protected $groupBy;
    /**
     * The ISO 4217 code of the money.
     *
     * @var string
     */
    protected $currency;
    /**
     * The time zone of the days.
     *
     * @var string
     */
    protected $timezone;
    /**
     * The environment whose purchases count.
     *
     * @var string
     */
    protected $environment;
    /**
     * The 500 rows that earned most, most net revenue first.
     *
     * @var list<ReengagementGroup>
     */
    protected $groups;
    /**
     * Whether rows past the first 500 were left out. The totals count them.
     *
     * @var bool
     */
    protected $isTruncated;
    /**
     * All links together, each person counted once.
     *
     * @var ReengagementReportResultJsonEncodingTotals
     */
    protected $totals;
    /**
     * The project the report covers.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project the report covers.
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
     * The first day a link was opened, `YYYY-MM-DD`.
     *
     * @return string
     */
    public function getFrom(): string
    {
        return $this->from;
    }
    /**
     * The first day a link was opened, `YYYY-MM-DD`.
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
     * The last day a link was opened, inclusive, `YYYY-MM-DD`.
     *
     * @return string
     */
    public function getTo(): string
    {
        return $this->to;
    }
    /**
     * The last day a link was opened, inclusive, `YYYY-MM-DD`.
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
     * What the rows group by.
     *
     * @return string
     */
    public function getGroupBy(): string
    {
        return $this->groupBy;
    }
    /**
     * What the rows group by.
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
     * The ISO 4217 code of the money.
     *
     * @return string
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }
    /**
     * The ISO 4217 code of the money.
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
     * The time zone of the days.
     *
     * @return string
     */
    public function getTimezone(): string
    {
        return $this->timezone;
    }
    /**
     * The time zone of the days.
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
     * The environment whose purchases count.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * The environment whose purchases count.
     *
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * The 500 rows that earned most, most net revenue first.
     *
     * @return list<ReengagementGroup>
     */
    public function getGroups(): array
    {
        return $this->groups;
    }
    /**
     * The 500 rows that earned most, most net revenue first.
     *
     * @param list<ReengagementGroup> $groups
     *
     * @return self
     */
    public function setGroups(array $groups): self
    {
        $this->initialized['groups'] = true;
        $this->groups = $groups;
        return $this;
    }
    /**
     * Whether rows past the first 500 were left out. The totals count them.
     *
     * @return bool
     */
    public function getIsTruncated(): bool
    {
        return $this->isTruncated;
    }
    /**
     * Whether rows past the first 500 were left out. The totals count them.
     *
     * @param bool $isTruncated
     *
     * @return self
     */
    public function setIsTruncated(bool $isTruncated): self
    {
        $this->initialized['isTruncated'] = true;
        $this->isTruncated = $isTruncated;
        return $this;
    }
    /**
     * All links together, each person counted once.
     *
     * @return ReengagementReportResultJsonEncodingTotals
     */
    public function getTotals(): ReengagementReportResultJsonEncodingTotals
    {
        return $this->totals;
    }
    /**
     * All links together, each person counted once.
     *
     * @param ReengagementReportResultJsonEncodingTotals $totals
     *
     * @return self
     */
    public function setTotals(ReengagementReportResultJsonEncodingTotals $totals): self
    {
        $this->initialized['totals'] = true;
        $this->totals = $totals;
        return $this;
    }
}