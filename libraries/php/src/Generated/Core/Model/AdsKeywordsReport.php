<?php

namespace Voidhash\Generated\Core\Model;

class AdsKeywordsReport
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
     * The items on this page, in list order.
     *
     * @var list<AdsKeywordRow>
     */
    protected $data;
    /**
     * Where this page ends.
     *
     * @var PageInfo
     */
    protected $pageInfo;
    /**
     * ISO 4217 currency of the account's spend.
     *
     * @var string
     */
    protected $currency;
    /**
     * The account's IANA time zone.
     *
     * @var string
     */
    protected $timezone;
    /**
     * Whether the caller may read measured installs and revenue.
     *
     * @var bool
     */
    protected $hasMeasuredAccess;
    /**
     * The items on this page, in list order.
     *
     * @return list<AdsKeywordRow>
     */
    public function getData(): array
    {
        return $this->data;
    }
    /**
     * The items on this page, in list order.
     *
     * @param list<AdsKeywordRow> $data
     *
     * @return self
     */
    public function setData(array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * Where this page ends.
     *
     * @return PageInfo
     */
    public function getPageInfo(): PageInfo
    {
        return $this->pageInfo;
    }
    /**
     * Where this page ends.
     *
     * @param PageInfo $pageInfo
     *
     * @return self
     */
    public function setPageInfo(PageInfo $pageInfo): self
    {
        $this->initialized['pageInfo'] = true;
        $this->pageInfo = $pageInfo;
        return $this;
    }
    /**
     * ISO 4217 currency of the account's spend.
     *
     * @return string
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 currency of the account's spend.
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
     * The account's IANA time zone.
     *
     * @return string
     */
    public function getTimezone(): string
    {
        return $this->timezone;
    }
    /**
     * The account's IANA time zone.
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
     * Whether the caller may read measured installs and revenue.
     *
     * @return bool
     */
    public function getHasMeasuredAccess(): bool
    {
        return $this->hasMeasuredAccess;
    }
    /**
     * Whether the caller may read measured installs and revenue.
     *
     * @param bool $hasMeasuredAccess
     *
     * @return self
     */
    public function setHasMeasuredAccess(bool $hasMeasuredAccess): self
    {
        $this->initialized['hasMeasuredAccess'] = true;
        $this->hasMeasuredAccess = $hasMeasuredAccess;
        return $this;
    }
}