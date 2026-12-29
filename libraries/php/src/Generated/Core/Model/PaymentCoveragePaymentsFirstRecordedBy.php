<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoveragePaymentsFirstRecordedBy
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
     * By the app or website.
     *
     * @var int
     */
    protected $sdk;
    /**
     * By the provider's notification.
     *
     * @var int
     */
    protected $notification;
    /**
     * By reading the store again.
     *
     * @var int
     */
    protected $reconciliation;
    /**
     * By a history import.
     *
     * @var int
     */
    protected $import;
    /**
     * No record of it is kept.
     *
     * @var int
     */
    protected $unknown;
    /**
     * By the app or website.
     *
     * @return int
     */
    public function getSdk(): int
    {
        return $this->sdk;
    }
    /**
     * By the app or website.
     *
     * @param int $sdk
     *
     * @return self
     */
    public function setSdk(int $sdk): self
    {
        $this->initialized['sdk'] = true;
        $this->sdk = $sdk;
        return $this;
    }
    /**
     * By the provider's notification.
     *
     * @return int
     */
    public function getNotification(): int
    {
        return $this->notification;
    }
    /**
     * By the provider's notification.
     *
     * @param int $notification
     *
     * @return self
     */
    public function setNotification(int $notification): self
    {
        $this->initialized['notification'] = true;
        $this->notification = $notification;
        return $this;
    }
    /**
     * By reading the store again.
     *
     * @return int
     */
    public function getReconciliation(): int
    {
        return $this->reconciliation;
    }
    /**
     * By reading the store again.
     *
     * @param int $reconciliation
     *
     * @return self
     */
    public function setReconciliation(int $reconciliation): self
    {
        $this->initialized['reconciliation'] = true;
        $this->reconciliation = $reconciliation;
        return $this;
    }
    /**
     * By a history import.
     *
     * @return int
     */
    public function getImport(): int
    {
        return $this->import;
    }
    /**
     * By a history import.
     *
     * @param int $import
     *
     * @return self
     */
    public function setImport(int $import): self
    {
        $this->initialized['import'] = true;
        $this->import = $import;
        return $this;
    }
    /**
     * No record of it is kept.
     *
     * @return int
     */
    public function getUnknown(): int
    {
        return $this->unknown;
    }
    /**
     * No record of it is kept.
     *
     * @param int $unknown
     *
     * @return self
     */
    public function setUnknown(int $unknown): self
    {
        $this->initialized['unknown'] = true;
        $this->unknown = $unknown;
        return $this;
    }
}