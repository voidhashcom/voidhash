<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReportProvidersItem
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
     * The payment provider's id.
     *
     * @var string
     */
    protected $id;
    /**
     * app_store, google_play, stripe or payment_source.
     *
     * @var string
     */
    protected $type;
    /**
     * Its name.
     *
     * @var string
     */
    protected $name;
    /**
     * Whether it is connected and on.
     *
     * @var bool
     */
    protected $isEnabled;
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
     * The provider's production notifications.
     *
     * @var PaymentCoverageReportProvidersItemNotifications
     */
    protected $notifications;
    /**
     * The payment provider's id.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The payment provider's id.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * app_store, google_play, stripe or payment_source.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * app_store, google_play, stripe or payment_source.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * Its name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Its name.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * Whether it is connected and on.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether it is connected and on.
     *
     * @param bool $isEnabled
     *
     * @return self
     */
    public function setIsEnabled(bool $isEnabled): self
    {
        $this->initialized['isEnabled'] = true;
        $this->isEnabled = $isEnabled;
        return $this;
    }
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
    /**
     * The provider's production notifications.
     *
     * @return PaymentCoverageReportProvidersItemNotifications
     */
    public function getNotifications(): PaymentCoverageReportProvidersItemNotifications
    {
        return $this->notifications;
    }
    /**
     * The provider's production notifications.
     *
     * @param PaymentCoverageReportProvidersItemNotifications $notifications
     *
     * @return self
     */
    public function setNotifications(PaymentCoverageReportProvidersItemNotifications $notifications): self
    {
        $this->initialized['notifications'] = true;
        $this->notifications = $notifications;
        return $this;
    }
}