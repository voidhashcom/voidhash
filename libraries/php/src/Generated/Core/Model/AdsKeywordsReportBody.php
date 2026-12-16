<?php

namespace Voidhash\Generated\Core\Model;

class AdsKeywordsReportBody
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
     * The connected Apple Ads or Google Ads account id.
     *
     * @var string
     */
    protected $adAccountId;
    /**
     * The first day of the range, `YYYY-MM-DD` in `timezone`.
     *
     * @var string
     */
    protected $from;
    /**
     * The last day of the range, inclusive, `YYYY-MM-DD` in `timezone`. A report spans at most 366 days.
     *
     * @var string
     */
    protected $to;
    /**
     * Environment measured purchases are read from: `production`, `sandbox` (store sandboxes such as TestFlight) or `test` (simulated purchases). Defaults to `production`.
     *
     * @var string|null
     */
    protected $environment;
    /**
     * Rows per page, from 1 to 200; defaults to 50.
     *
     * @var int|null
     */
    protected $limit;
    /**
     * Where to resume: the `pageInfo.endCursor` of the previous page.
     *
     * @var string|null
     */
    protected $cursor;
    /**
     * The connected Apple Ads or Google Ads account id.
     *
     * @return string
     */
    public function getAdAccountId(): string
    {
        return $this->adAccountId;
    }
    /**
     * The connected Apple Ads or Google Ads account id.
     *
     * @param string $adAccountId
     *
     * @return self
     */
    public function setAdAccountId(string $adAccountId): self
    {
        $this->initialized['adAccountId'] = true;
        $this->adAccountId = $adAccountId;
        return $this;
    }
    /**
     * The first day of the range, `YYYY-MM-DD` in `timezone`.
     *
     * @return string
     */
    public function getFrom(): string
    {
        return $this->from;
    }
    /**
     * The first day of the range, `YYYY-MM-DD` in `timezone`.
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
     * The last day of the range, inclusive, `YYYY-MM-DD` in `timezone`. A report spans at most 366 days.
     *
     * @return string
     */
    public function getTo(): string
    {
        return $this->to;
    }
    /**
     * The last day of the range, inclusive, `YYYY-MM-DD` in `timezone`. A report spans at most 366 days.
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
     * Environment measured purchases are read from: `production`, `sandbox` (store sandboxes such as TestFlight) or `test` (simulated purchases). Defaults to `production`.
     *
     * @return string|null
     */
    public function getEnvironment(): ?string
    {
        return $this->environment;
    }
    /**
     * Environment measured purchases are read from: `production`, `sandbox` (store sandboxes such as TestFlight) or `test` (simulated purchases). Defaults to `production`.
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
     * Rows per page, from 1 to 200; defaults to 50.
     *
     * @return int|null
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }
    /**
     * Rows per page, from 1 to 200; defaults to 50.
     *
     * @param int|null $limit
     *
     * @return self
     */
    public function setLimit(?int $limit): self
    {
        $this->initialized['limit'] = true;
        $this->limit = $limit;
        return $this;
    }
    /**
     * Where to resume: the `pageInfo.endCursor` of the previous page.
     *
     * @return string|null
     */
    public function getCursor(): ?string
    {
        return $this->cursor;
    }
    /**
     * Where to resume: the `pageInfo.endCursor` of the previous page.
     *
     * @param string|null $cursor
     *
     * @return self
     */
    public function setCursor(?string $cursor): self
    {
        $this->initialized['cursor'] = true;
        $this->cursor = $cursor;
        return $this;
    }
}