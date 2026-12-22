<?php

namespace Voidhash\Generated\Core\Model;

class ProductCreditJsonEncoding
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
     * The product, `prod_...`.
     *
     * @var string
     */
    protected $productId;
    /**
     * The currency it adds, `cred_cur_...`.
     *
     * @var string
     */
    protected $creditCurrencyId;
    /**
     * The code of that currency.
     *
     * @var string
     */
    protected $currencyCode;
    /**
     * How many credits each purchase and each paid subscription period adds, from 1 to 1000000000.
     *
     * @var int
     */
    protected $amount;
    /**
     * How many credits a free trial adds instead; 0 for none, null for the same as `amount`. Always null for one-time products.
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
     * The product, `prod_...`.
     *
     * @return string
     */
    public function getProductId(): string
    {
        return $this->productId;
    }
    /**
     * The product, `prod_...`.
     *
     * @param string $productId
     *
     * @return self
     */
    public function setProductId(string $productId): self
    {
        $this->initialized['productId'] = true;
        $this->productId = $productId;
        return $this;
    }
    /**
     * The currency it adds, `cred_cur_...`.
     *
     * @return string
     */
    public function getCreditCurrencyId(): string
    {
        return $this->creditCurrencyId;
    }
    /**
     * The currency it adds, `cred_cur_...`.
     *
     * @param string $creditCurrencyId
     *
     * @return self
     */
    public function setCreditCurrencyId(string $creditCurrencyId): self
    {
        $this->initialized['creditCurrencyId'] = true;
        $this->creditCurrencyId = $creditCurrencyId;
        return $this;
    }
    /**
     * The code of that currency.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * The code of that currency.
     *
     * @param string $currencyCode
     *
     * @return self
     */
    public function setCurrencyCode(string $currencyCode): self
    {
        $this->initialized['currencyCode'] = true;
        $this->currencyCode = $currencyCode;
        return $this;
    }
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
     * How many credits a free trial adds instead; 0 for none, null for the same as `amount`. Always null for one-time products.
     *
     * @return int|null
     */
    public function getTrialAmount(): ?int
    {
        return $this->trialAmount;
    }
    /**
     * How many credits a free trial adds instead; 0 for none, null for the same as `amount`. Always null for one-time products.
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