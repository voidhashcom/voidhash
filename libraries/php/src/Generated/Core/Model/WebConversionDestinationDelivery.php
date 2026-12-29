<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionDestinationDelivery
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
     * Payments that could be sent: pending, acknowledged or failed.
     *
     * @var int
     */
    protected $eligible;
    /**
     * Payments waiting to be sent or retried.
     *
     * @var int
     */
    protected $pending;
    /**
     * Events Meta accepted.
     *
     * @var int
     */
    protected $acknowledged;
    /**
     * Payments not sent on purpose.
     *
     * @var int
     */
    protected $withheld;
    /**
     * Withheld payments by reason, such as no_ad_data_sharing.
     *
     * @var array<string, int>
     */
    protected $withheldByReason;
    /**
     * Payments Meta refused or that could not be sent in time.
     *
     * @var int
     */
    protected $failed;
    /**
     * Failed payments by reason.
     *
     * @var array<string, int>
     */
    protected $failedByReason;
    /**
     * Repeated reports of a payment already recorded, sent once.
     *
     * @var int
     */
    protected $duplicates;
    /**
     * Payments that could be sent: pending, acknowledged or failed.
     *
     * @return int
     */
    public function getEligible(): int
    {
        return $this->eligible;
    }
    /**
     * Payments that could be sent: pending, acknowledged or failed.
     *
     * @param int $eligible
     *
     * @return self
     */
    public function setEligible(int $eligible): self
    {
        $this->initialized['eligible'] = true;
        $this->eligible = $eligible;
        return $this;
    }
    /**
     * Payments waiting to be sent or retried.
     *
     * @return int
     */
    public function getPending(): int
    {
        return $this->pending;
    }
    /**
     * Payments waiting to be sent or retried.
     *
     * @param int $pending
     *
     * @return self
     */
    public function setPending(int $pending): self
    {
        $this->initialized['pending'] = true;
        $this->pending = $pending;
        return $this;
    }
    /**
     * Events Meta accepted.
     *
     * @return int
     */
    public function getAcknowledged(): int
    {
        return $this->acknowledged;
    }
    /**
     * Events Meta accepted.
     *
     * @param int $acknowledged
     *
     * @return self
     */
    public function setAcknowledged(int $acknowledged): self
    {
        $this->initialized['acknowledged'] = true;
        $this->acknowledged = $acknowledged;
        return $this;
    }
    /**
     * Payments not sent on purpose.
     *
     * @return int
     */
    public function getWithheld(): int
    {
        return $this->withheld;
    }
    /**
     * Payments not sent on purpose.
     *
     * @param int $withheld
     *
     * @return self
     */
    public function setWithheld(int $withheld): self
    {
        $this->initialized['withheld'] = true;
        $this->withheld = $withheld;
        return $this;
    }
    /**
     * Withheld payments by reason, such as no_ad_data_sharing.
     *
     * @return array<string, int>
     */
    public function getWithheldByReason(): iterable
    {
        return $this->withheldByReason;
    }
    /**
     * Withheld payments by reason, such as no_ad_data_sharing.
     *
     * @param array<string, int> $withheldByReason
     *
     * @return self
     */
    public function setWithheldByReason(iterable $withheldByReason): self
    {
        $this->initialized['withheldByReason'] = true;
        $this->withheldByReason = $withheldByReason;
        return $this;
    }
    /**
     * Payments Meta refused or that could not be sent in time.
     *
     * @return int
     */
    public function getFailed(): int
    {
        return $this->failed;
    }
    /**
     * Payments Meta refused or that could not be sent in time.
     *
     * @param int $failed
     *
     * @return self
     */
    public function setFailed(int $failed): self
    {
        $this->initialized['failed'] = true;
        $this->failed = $failed;
        return $this;
    }
    /**
     * Failed payments by reason.
     *
     * @return array<string, int>
     */
    public function getFailedByReason(): iterable
    {
        return $this->failedByReason;
    }
    /**
     * Failed payments by reason.
     *
     * @param array<string, int> $failedByReason
     *
     * @return self
     */
    public function setFailedByReason(iterable $failedByReason): self
    {
        $this->initialized['failedByReason'] = true;
        $this->failedByReason = $failedByReason;
        return $this;
    }
    /**
     * Repeated reports of a payment already recorded, sent once.
     *
     * @return int
     */
    public function getDuplicates(): int
    {
        return $this->duplicates;
    }
    /**
     * Repeated reports of a payment already recorded, sent once.
     *
     * @param int $duplicates
     *
     * @return self
     */
    public function setDuplicates(int $duplicates): self
    {
        $this->initialized['duplicates'] = true;
        $this->duplicates = $duplicates;
        return $this;
    }
}