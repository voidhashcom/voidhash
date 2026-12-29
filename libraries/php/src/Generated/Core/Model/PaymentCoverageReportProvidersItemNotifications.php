<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReportProvidersItemNotifications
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
     * receiving; behind when payments are more than a day newer than the last notification; never; or not_applicable.
     *
     * @var string
     */
    protected $status;
    /**
     * ISO 8601 time of the first one, or null.
     *
     * @var string|null
     */
    protected $firstArrivedAt;
    /**
     * ISO 8601 time of the last one, or null.
     *
     * @var string|null
     */
    protected $lastArrivedAt;
    /**
     * ISO 8601 time of the last test one, or null.
     *
     * @var string|null
     */
    protected $lastTestAt;
    /**
     * ISO 8601 time of the last payment, or null.
     *
     * @var string|null
     */
    protected $lastPaymentAt;
    /**
     * Notifications received but not applied yet.
     *
     * @var PaymentCoverageReportProvidersItemNotificationsWaiting
     */
    protected $waiting;
    /**
     * receiving; behind when payments are more than a day newer than the last notification; never; or not_applicable.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * receiving; behind when payments are more than a day newer than the last notification; never; or not_applicable.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * ISO 8601 time of the first one, or null.
     *
     * @return string|null
     */
    public function getFirstArrivedAt(): ?string
    {
        return $this->firstArrivedAt;
    }
    /**
     * ISO 8601 time of the first one, or null.
     *
     * @param string|null $firstArrivedAt
     *
     * @return self
     */
    public function setFirstArrivedAt(?string $firstArrivedAt): self
    {
        $this->initialized['firstArrivedAt'] = true;
        $this->firstArrivedAt = $firstArrivedAt;
        return $this;
    }
    /**
     * ISO 8601 time of the last one, or null.
     *
     * @return string|null
     */
    public function getLastArrivedAt(): ?string
    {
        return $this->lastArrivedAt;
    }
    /**
     * ISO 8601 time of the last one, or null.
     *
     * @param string|null $lastArrivedAt
     *
     * @return self
     */
    public function setLastArrivedAt(?string $lastArrivedAt): self
    {
        $this->initialized['lastArrivedAt'] = true;
        $this->lastArrivedAt = $lastArrivedAt;
        return $this;
    }
    /**
     * ISO 8601 time of the last test one, or null.
     *
     * @return string|null
     */
    public function getLastTestAt(): ?string
    {
        return $this->lastTestAt;
    }
    /**
     * ISO 8601 time of the last test one, or null.
     *
     * @param string|null $lastTestAt
     *
     * @return self
     */
    public function setLastTestAt(?string $lastTestAt): self
    {
        $this->initialized['lastTestAt'] = true;
        $this->lastTestAt = $lastTestAt;
        return $this;
    }
    /**
     * ISO 8601 time of the last payment, or null.
     *
     * @return string|null
     */
    public function getLastPaymentAt(): ?string
    {
        return $this->lastPaymentAt;
    }
    /**
     * ISO 8601 time of the last payment, or null.
     *
     * @param string|null $lastPaymentAt
     *
     * @return self
     */
    public function setLastPaymentAt(?string $lastPaymentAt): self
    {
        $this->initialized['lastPaymentAt'] = true;
        $this->lastPaymentAt = $lastPaymentAt;
        return $this;
    }
    /**
     * Notifications received but not applied yet.
     *
     * @return PaymentCoverageReportProvidersItemNotificationsWaiting
     */
    public function getWaiting(): PaymentCoverageReportProvidersItemNotificationsWaiting
    {
        return $this->waiting;
    }
    /**
     * Notifications received but not applied yet.
     *
     * @param PaymentCoverageReportProvidersItemNotificationsWaiting $waiting
     *
     * @return self
     */
    public function setWaiting(PaymentCoverageReportProvidersItemNotificationsWaiting $waiting): self
    {
        $this->initialized['waiting'] = true;
        $this->waiting = $waiting;
        return $this;
    }
}