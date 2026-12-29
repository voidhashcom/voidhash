<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReport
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
     * ISO 8601 instant the range starts.
     *
     * @var string
     */
    protected $start;
    /**
     * ISO 8601 instant it ends, not included.
     *
     * @var string
     */
    protected $end;
    /**
     * transaction_date: payments by when they were made, not by signup.
     *
     * @var string
     */
    protected $dateBasis;
    /**
     * Whether only the latest payments or refunds were checked.
     *
     * @var bool
     */
    protected $isTruncated;
    /**
     * All providers together.
     *
     * @var PaymentCoverageReportTotals
     */
    protected $totals;
    /**
     * Each payment provider.
     *
     * @var list<PaymentCoverageReportProvidersItem>
     */
    protected $providers;
    /**
     * What to look into.
     *
     * @var list<PaymentCoverageReportIssuesItem>
     */
    protected $issues;
    /**
     * Up to 20 payment ids of each.
     *
     * @var PaymentCoverageReportSamples
     */
    protected $samples;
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
     * ISO 8601 instant the range starts.
     *
     * @return string
     */
    public function getStart(): string
    {
        return $this->start;
    }
    /**
     * ISO 8601 instant the range starts.
     *
     * @param string $start
     *
     * @return self
     */
    public function setStart(string $start): self
    {
        $this->initialized['start'] = true;
        $this->start = $start;
        return $this;
    }
    /**
     * ISO 8601 instant it ends, not included.
     *
     * @return string
     */
    public function getEnd(): string
    {
        return $this->end;
    }
    /**
     * ISO 8601 instant it ends, not included.
     *
     * @param string $end
     *
     * @return self
     */
    public function setEnd(string $end): self
    {
        $this->initialized['end'] = true;
        $this->end = $end;
        return $this;
    }
    /**
     * transaction_date: payments by when they were made, not by signup.
     *
     * @return string
     */
    public function getDateBasis(): string
    {
        return $this->dateBasis;
    }
    /**
     * transaction_date: payments by when they were made, not by signup.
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
     * Whether only the latest payments or refunds were checked.
     *
     * @return bool
     */
    public function getIsTruncated(): bool
    {
        return $this->isTruncated;
    }
    /**
     * Whether only the latest payments or refunds were checked.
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
     * All providers together.
     *
     * @return PaymentCoverageReportTotals
     */
    public function getTotals(): PaymentCoverageReportTotals
    {
        return $this->totals;
    }
    /**
     * All providers together.
     *
     * @param PaymentCoverageReportTotals $totals
     *
     * @return self
     */
    public function setTotals(PaymentCoverageReportTotals $totals): self
    {
        $this->initialized['totals'] = true;
        $this->totals = $totals;
        return $this;
    }
    /**
     * Each payment provider.
     *
     * @return list<PaymentCoverageReportProvidersItem>
     */
    public function getProviders(): array
    {
        return $this->providers;
    }
    /**
     * Each payment provider.
     *
     * @param list<PaymentCoverageReportProvidersItem> $providers
     *
     * @return self
     */
    public function setProviders(array $providers): self
    {
        $this->initialized['providers'] = true;
        $this->providers = $providers;
        return $this;
    }
    /**
     * What to look into.
     *
     * @return list<PaymentCoverageReportIssuesItem>
     */
    public function getIssues(): array
    {
        return $this->issues;
    }
    /**
     * What to look into.
     *
     * @param list<PaymentCoverageReportIssuesItem> $issues
     *
     * @return self
     */
    public function setIssues(array $issues): self
    {
        $this->initialized['issues'] = true;
        $this->issues = $issues;
        return $this;
    }
    /**
     * Up to 20 payment ids of each.
     *
     * @return PaymentCoverageReportSamples
     */
    public function getSamples(): PaymentCoverageReportSamples
    {
        return $this->samples;
    }
    /**
     * Up to 20 payment ids of each.
     *
     * @param PaymentCoverageReportSamples $samples
     *
     * @return self
     */
    public function setSamples(PaymentCoverageReportSamples $samples): self
    {
        $this->initialized['samples'] = true;
        $this->samples = $samples;
        return $this;
    }
}