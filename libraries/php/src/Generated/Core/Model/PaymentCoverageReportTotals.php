<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReportTotals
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
     * Payments by the day they were made.
     *
     * @var PaymentCoveragePayments
     */
    protected $payments;
    /**
     * Refunds by the day they were given.
     *
     * @var PaymentCoverageRefunds
     */
    protected $refunds;
    /**
     * Payments by the day they were made.
     *
     * @return PaymentCoveragePayments
     */
    public function getPayments(): PaymentCoveragePayments
    {
        return $this->payments;
    }
    /**
     * Payments by the day they were made.
     *
     * @param PaymentCoveragePayments $payments
     *
     * @return self
     */
    public function setPayments(PaymentCoveragePayments $payments): self
    {
        $this->initialized['payments'] = true;
        $this->payments = $payments;
        return $this;
    }
    /**
     * Refunds by the day they were given.
     *
     * @return PaymentCoverageRefunds
     */
    public function getRefunds(): PaymentCoverageRefunds
    {
        return $this->refunds;
    }
    /**
     * Refunds by the day they were given.
     *
     * @param PaymentCoverageRefunds $refunds
     *
     * @return self
     */
    public function setRefunds(PaymentCoverageRefunds $refunds): self
    {
        $this->initialized['refunds'] = true;
        $this->refunds = $refunds;
        return $this;
    }
}