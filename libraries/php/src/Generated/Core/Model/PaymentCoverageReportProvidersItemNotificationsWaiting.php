<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageReportProvidersItemNotificationsWaiting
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
     * For the store product to be mapped.
     *
     * @var int
     */
    protected $unmappedProduct;
    /**
     * For the app to report the purchase.
     *
     * @var int
     */
    protected $awaitingApp;
    /**
     * For the payment they are about.
     *
     * @var int
     */
    protected $awaitingPayment;
    /**
     * ISO 8601 time the oldest arrived, or null.
     *
     * @var string|null
     */
    protected $oldestAt;
    /**
     * For the store product to be mapped.
     *
     * @return int
     */
    public function getUnmappedProduct(): int
    {
        return $this->unmappedProduct;
    }
    /**
     * For the store product to be mapped.
     *
     * @param int $unmappedProduct
     *
     * @return self
     */
    public function setUnmappedProduct(int $unmappedProduct): self
    {
        $this->initialized['unmappedProduct'] = true;
        $this->unmappedProduct = $unmappedProduct;
        return $this;
    }
    /**
     * For the app to report the purchase.
     *
     * @return int
     */
    public function getAwaitingApp(): int
    {
        return $this->awaitingApp;
    }
    /**
     * For the app to report the purchase.
     *
     * @param int $awaitingApp
     *
     * @return self
     */
    public function setAwaitingApp(int $awaitingApp): self
    {
        $this->initialized['awaitingApp'] = true;
        $this->awaitingApp = $awaitingApp;
        return $this;
    }
    /**
     * For the payment they are about.
     *
     * @return int
     */
    public function getAwaitingPayment(): int
    {
        return $this->awaitingPayment;
    }
    /**
     * For the payment they are about.
     *
     * @param int $awaitingPayment
     *
     * @return self
     */
    public function setAwaitingPayment(int $awaitingPayment): self
    {
        $this->initialized['awaitingPayment'] = true;
        $this->awaitingPayment = $awaitingPayment;
        return $this;
    }
    /**
     * ISO 8601 time the oldest arrived, or null.
     *
     * @return string|null
     */
    public function getOldestAt(): ?string
    {
        return $this->oldestAt;
    }
    /**
     * ISO 8601 time the oldest arrived, or null.
     *
     * @param string|null $oldestAt
     *
     * @return self
     */
    public function setOldestAt(?string $oldestAt): self
    {
        $this->initialized['oldestAt'] = true;
        $this->oldestAt = $oldestAt;
        return $this;
    }
}