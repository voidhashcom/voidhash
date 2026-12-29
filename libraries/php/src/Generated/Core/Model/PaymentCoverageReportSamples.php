<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReportSamples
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
     * Payments without a known buyer.
     *
     * @var list<string>
     */
    protected $orphans;
    /**
     * Payments with more than one buyer.
     *
     * @var list<string>
     */
    protected $conflictingOwners;
    /**
     * Payments recorded late.
     *
     * @var list<string>
     */
    protected $latePayments;
    /**
     * Refunded payments reported late.
     *
     * @var list<string>
     */
    protected $lateRefunds;
    /**
     * Payments without a known buyer.
     *
     * @return list<string>
     */
    public function getOrphans(): array
    {
        return $this->orphans;
    }
    /**
     * Payments without a known buyer.
     *
     * @param list<string> $orphans
     *
     * @return self
     */
    public function setOrphans(array $orphans): self
    {
        $this->initialized['orphans'] = true;
        $this->orphans = $orphans;
        return $this;
    }
    /**
     * Payments with more than one buyer.
     *
     * @return list<string>
     */
    public function getConflictingOwners(): array
    {
        return $this->conflictingOwners;
    }
    /**
     * Payments with more than one buyer.
     *
     * @param list<string> $conflictingOwners
     *
     * @return self
     */
    public function setConflictingOwners(array $conflictingOwners): self
    {
        $this->initialized['conflictingOwners'] = true;
        $this->conflictingOwners = $conflictingOwners;
        return $this;
    }
    /**
     * Payments recorded late.
     *
     * @return list<string>
     */
    public function getLatePayments(): array
    {
        return $this->latePayments;
    }
    /**
     * Payments recorded late.
     *
     * @param list<string> $latePayments
     *
     * @return self
     */
    public function setLatePayments(array $latePayments): self
    {
        $this->initialized['latePayments'] = true;
        $this->latePayments = $latePayments;
        return $this;
    }
    /**
     * Refunded payments reported late.
     *
     * @return list<string>
     */
    public function getLateRefunds(): array
    {
        return $this->lateRefunds;
    }
    /**
     * Refunded payments reported late.
     *
     * @param list<string> $lateRefunds
     *
     * @return self
     */
    public function setLateRefunds(array $lateRefunds): self
    {
        $this->initialized['lateRefunds'] = true;
        $this->lateRefunds = $lateRefunds;
        return $this;
    }
}