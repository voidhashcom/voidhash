<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReportBody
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
     * IANA time zone days are cut in. Defaults to UTC.
     *
     * @var string|null
     */
    protected $timezone;
    /**
     * Defaults to every payment provider.
     *
     * @var list<string>|null
     */
    protected $paymentProviderIds;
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
     * IANA time zone days are cut in. Defaults to UTC.
     *
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }
    /**
     * IANA time zone days are cut in. Defaults to UTC.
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
    /**
     * Defaults to every payment provider.
     *
     * @return list<string>|null
     */
    public function getPaymentProviderIds(): ?array
    {
        return $this->paymentProviderIds;
    }
    /**
     * Defaults to every payment provider.
     *
     * @param list<string>|null $paymentProviderIds
     *
     * @return self
     */
    public function setPaymentProviderIds(?array $paymentProviderIds): self
    {
        $this->initialized['paymentProviderIds'] = true;
        $this->paymentProviderIds = $paymentProviderIds;
        return $this;
    }
}