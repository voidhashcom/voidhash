<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReportIssuesItem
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
     * A stable code, such as notifications_behind or orphan_payments.
     *
     * @var string
     */
    protected $code;
    /**
     * The provider it is about, or null for all.
     *
     * @var string|null
     */
    protected $paymentProviderId;
    /**
     * How many payments, refunds or notifications, or null.
     *
     * @var int|null
     */
    protected $count;
    /**
     * A stable code, such as notifications_behind or orphan_payments.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * A stable code, such as notifications_behind or orphan_payments.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * The provider it is about, or null for all.
     *
     * @return string|null
     */
    public function getPaymentProviderId(): ?string
    {
        return $this->paymentProviderId;
    }
    /**
     * The provider it is about, or null for all.
     *
     * @param string|null $paymentProviderId
     *
     * @return self
     */
    public function setPaymentProviderId(?string $paymentProviderId): self
    {
        $this->initialized['paymentProviderId'] = true;
        $this->paymentProviderId = $paymentProviderId;
        return $this;
    }
    /**
     * How many payments, refunds or notifications, or null.
     *
     * @return int|null
     */
    public function getCount(): ?int
    {
        return $this->count;
    }
    /**
     * How many payments, refunds or notifications, or null.
     *
     * @param int|null $count
     *
     * @return self
     */
    public function setCount(?int $count): self
    {
        $this->initialized['count'] = true;
        $this->count = $count;
        return $this;
    }
}