<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionEvent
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
     * The payment's id in Voidhash.
     *
     * @var string
     */
    protected $transactionId;
    /**
     * The kind of payment.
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
     * The name to send from the browser Pixel.
     *
     * @var string
     */
    protected $eventName;
    /**
     * The id to send from the browser Pixel as eventID.
     *
     * @var string
     */
    protected $eventId;
    /**
     * The Pixel to send it to.
     *
     * @var string
     */
    protected $pixelId;
    /**
     * ISO 4217 currency of the value, or null without a charge.
     *
     * @var string|null
     */
    protected $currency;
    /**
     * The amount charged as Meta expects it, a decimal such as 9.99. Null without a charge.
     *
     * @var float|null
     */
    protected $value;
    /**
     * Whether the browser may send it now. False without ads consent, after a refund and for renewals.
     *
     * @var bool
     */
    protected $isBrowserAllowed;
    /**
     * Server delivery: pending, sent, withheld, refused or expired.
     *
     * @var string
     */
    protected $status;
    /**
     * Why it is withheld or failed, or null.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * The payment's id in Voidhash.
     *
     * @return string
     */
    public function getTransactionId(): string
    {
        return $this->transactionId;
    }
    /**
     * The payment's id in Voidhash.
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
     * The kind of payment.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * The kind of payment.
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
     * The name to send from the browser Pixel.
     *
     * @return string
     */
    public function getEventName(): string
    {
        return $this->eventName;
    }
    /**
     * The name to send from the browser Pixel.
     *
     * @param string $eventName
     *
     * @return self
     */
    public function setEventName(string $eventName): self
    {
        $this->initialized['eventName'] = true;
        $this->eventName = $eventName;
        return $this;
    }
    /**
     * The id to send from the browser Pixel as eventID.
     *
     * @return string
     */
    public function getEventId(): string
    {
        return $this->eventId;
    }
    /**
     * The id to send from the browser Pixel as eventID.
     *
     * @param string $eventId
     *
     * @return self
     */
    public function setEventId(string $eventId): self
    {
        $this->initialized['eventId'] = true;
        $this->eventId = $eventId;
        return $this;
    }
    /**
     * The Pixel to send it to.
     *
     * @return string
     */
    public function getPixelId(): string
    {
        return $this->pixelId;
    }
    /**
     * The Pixel to send it to.
     *
     * @param string $pixelId
     *
     * @return self
     */
    public function setPixelId(string $pixelId): self
    {
        $this->initialized['pixelId'] = true;
        $this->pixelId = $pixelId;
        return $this;
    }
    /**
     * ISO 4217 currency of the value, or null without a charge.
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 currency of the value, or null without a charge.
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
     * The amount charged as Meta expects it, a decimal such as 9.99. Null without a charge.
     *
     * @return float|null
     */
    public function getValue(): ?float
    {
        return $this->value;
    }
    /**
     * The amount charged as Meta expects it, a decimal such as 9.99. Null without a charge.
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
     * Whether the browser may send it now. False without ads consent, after a refund and for renewals.
     *
     * @return bool
     */
    public function getIsBrowserAllowed(): bool
    {
        return $this->isBrowserAllowed;
    }
    /**
     * Whether the browser may send it now. False without ads consent, after a refund and for renewals.
     *
     * @param bool $isBrowserAllowed
     *
     * @return self
     */
    public function setIsBrowserAllowed(bool $isBrowserAllowed): self
    {
        $this->initialized['isBrowserAllowed'] = true;
        $this->isBrowserAllowed = $isBrowserAllowed;
        return $this;
    }
    /**
     * Server delivery: pending, sent, withheld, refused or expired.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * Server delivery: pending, sent, withheld, refused or expired.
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
     * Why it is withheld or failed, or null.
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why it is withheld or failed, or null.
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