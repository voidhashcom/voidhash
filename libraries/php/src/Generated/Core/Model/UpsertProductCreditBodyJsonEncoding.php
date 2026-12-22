<?php

namespace Voidhash\Generated\Core\Model;

class UpsertProductCreditBodyJsonEncoding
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
     * How many credits each purchase and each paid subscription period adds, from 1 to 1000000000.
     *
     * @var int
     */
    protected $amount;
    /**
     * How many credits a free trial adds instead, from 0. Leave it out, or send null, for the same as `amount`. Subscriptions only.
     *
     * @var int|null
     */
    protected $trialAmount;
    /**
     * When the credits end: `period_end`, with the subscription period that added them, or `never`. Credits of one-time products never expire.
     *
     * @var string
     */
    protected $expiry;
    /**
     * How many credits each purchase and each paid subscription period adds, from 1 to 1000000000.
     *
     * @return int
     */
    public function getAmount(): int
    {
        return $this->amount;
    }
    /**
     * How many credits each purchase and each paid subscription period adds, from 1 to 1000000000.
     *
     * @param int $amount
     *
     * @return self
     */
    public function setAmount(int $amount): self
    {
        $this->initialized['amount'] = true;
        $this->amount = $amount;
        return $this;
    }
    /**
     * How many credits a free trial adds instead, from 0. Leave it out, or send null, for the same as `amount`. Subscriptions only.
     *
     * @return int|null
     */
    public function getTrialAmount(): ?int
    {
        return $this->trialAmount;
    }
    /**
     * How many credits a free trial adds instead, from 0. Leave it out, or send null, for the same as `amount`. Subscriptions only.
     *
     * @param int|null $trialAmount
     *
     * @return self
     */
    public function setTrialAmount(?int $trialAmount): self
    {
        $this->initialized['trialAmount'] = true;
        $this->trialAmount = $trialAmount;
        return $this;
    }
    /**
     * When the credits end: `period_end`, with the subscription period that added them, or `never`. Credits of one-time products never expire.
     *
     * @return string
     */
    public function getExpiry(): string
    {
        return $this->expiry;
    }
    /**
     * When the credits end: `period_end`, with the subscription period that added them, or `never`. Credits of one-time products never expire.
     *
     * @param string $expiry
     *
     * @return self
     */
    public function setExpiry(string $expiry): self
    {
        $this->initialized['expiry'] = true;
        $this->expiry = $expiry;
        return $this;
    }
}