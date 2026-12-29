<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionPreviewSamplesItem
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
     * The payment's id.
     *
     * @var string
     */
    protected $transactionId;
    /**
     * The kind of payment, or unknown.
     *
     * @var string
     */
    protected $kind;
    /**
     * ISO 8601 time of the payment.
     *
     * @var string
     */
    protected $occurredAt;
    /**
     * The event name, or null when not read.
     *
     * @var string|null
     */
    protected $eventName;
    /**
     * The event id, or null when not read.
     *
     * @var string|null
     */
    protected $eventId;
    /**
     * ISO 4217 currency, or null.
     *
     * @var string|null
     */
    protected $currency;
    /**
     * The decimal amount, or null.
     *
     * @var float|null
     */
    protected $value;
    /**
     * Why it would be withheld, or null when it would be sent.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * The payment's id.
     *
     * @return string
     */
    public function getTransactionId(): string
    {
        return $this->transactionId;
    }
    /**
     * The payment's id.
     *
     * @param string $transactionId
     *
     * @return self
     */
    public function setTransactionId(string $transactionId): self
    {
        $this->initialized['transactionId'] = true;
        $this->transactionId = $transactionId;
        return $this;
    }
    /**
     * The kind of payment, or unknown.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * The kind of payment, or unknown.
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * ISO 8601 time of the payment.
     *
     * @return string
     */
    public function getOccurredAt(): string
    {
        return $this->occurredAt;
    }
    /**
     * ISO 8601 time of the payment.
     *
     * @param string $occurredAt
     *
     * @return self
     */
    public function setOccurredAt(string $occurredAt): self
    {
        $this->initialized['occurredAt'] = true;
        $this->occurredAt = $occurredAt;
        return $this;
    }
    /**
     * The event name, or null when not read.
     *
     * @return string|null
     */
    public function getEventName(): ?string
    {
        return $this->eventName;
    }
    /**
     * The event name, or null when not read.
     *
     * @param string|null $eventName
     *
     * @return self
     */
    public function setEventName(?string $eventName): self
    {
        $this->initialized['eventName'] = true;
        $this->eventName = $eventName;
        return $this;
    }
    /**
     * The event id, or null when not read.
     *
     * @return string|null
     */
    public function getEventId(): ?string
    {
        return $this->eventId;
    }
    /**
     * The event id, or null when not read.
     *
     * @param string|null $eventId
     *
     * @return self
     */
    public function setEventId(?string $eventId): self
    {
        $this->initialized['eventId'] = true;
        $this->eventId = $eventId;
        return $this;
    }
    /**
     * ISO 4217 currency, or null.
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 currency, or null.
     *
     * @param string|null $currency
     *
     * @return self
     */
    public function setCurrency(?string $currency): self
    {
        $this->initialized['currency'] = true;
        $this->currency = $currency;
        return $this;
    }
    /**
     * The decimal amount, or null.
     *
     * @return float|null
     */
    public function getValue(): ?float
    {
        return $this->value;
    }
    /**
     * The decimal amount, or null.
     *
     * @param float|null $value
     *
     * @return self
     */
    public function setValue(?float $value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
    /**
     * Why it would be withheld, or null when it would be sent.
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why it would be withheld, or null when it would be sent.
     *
     * @param string|null $reason
     *
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
}