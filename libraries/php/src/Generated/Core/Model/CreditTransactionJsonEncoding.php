<?php

namespace Voidhash\Generated\Core\Model;

class CreditTransactionJsonEncoding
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
     * The transaction's id, `cred_tx_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The person whose credits it changed: this person, or one merged into them since, whose credits count for them.
     *
     * @var string
     */
    protected $personId;
    /**
     * What it changed, by currency code; negative for credits taken.
     *
     * @var array<string, int>
     */
    protected $amounts;
    /**
     * What made the change: a product's `purchase`, `renewal` or `trial`; a `refund` of one, or its reversal (`refund_reversal`); a `transfer` of the purchase between persons; the credits' `expiry`; an `erasure` of the person; a `referral` reward; your server (`api`) or your team (`manual`).
     *
     * @var string
     */
    protected $source;
    /**
     * Where it was made: `production`, a store's `sandbox`, or `test`, by simulated purchases and test keys.
     *
     * @var string
     */
    protected $environment;
    /**
     * Why, as your server or team wrote it; null when none was given or the person's data was erased.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * Your own id of what the change was for, such as a job; null when none was given.
     *
     * @var string|null
     */
    protected $reference;
    /**
     * When the credits it added were set to expire, as an ISO 8601 timestamp; null when they were not, or none were added.
     *
     * @var string|null
     */
    protected $expiresAt;
    /**
     * The product whose credits it changed; null for a change no product made.
     *
     * @var string|null
     */
    protected $productId;
    /**
     * The one-time purchase whose credits it changed, or null.
     *
     * @var string|null
     */
    protected $purchaseId;
    /**
     * The subscription whose credits it changed, or null.
     *
     * @var string|null
     */
    protected $subscriptionId;
    /**
     * Who made the change.
     *
     * @var CreditTransactionJsonEncodingCreatedBy
     */
    protected $createdBy;
    /**
     * When the change was made, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * The transaction's id, `cred_tx_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The transaction's id, `cred_tx_...`.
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
     * The person whose credits it changed: this person, or one merged into them since, whose credits count for them.
     *
     * @return string
     */
    public function getPersonId(): string
    {
        return $this->personId;
    }
    /**
     * The person whose credits it changed: this person, or one merged into them since, whose credits count for them.
     *
     * @param string $personId
     *
     * @return self
     */
    public function setPersonId(string $personId): self
    {
        $this->initialized['personId'] = true;
        $this->personId = $personId;
        return $this;
    }
    /**
     * What it changed, by currency code; negative for credits taken.
     *
     * @return array<string, int>
     */
    public function getAmounts(): iterable
    {
        return $this->amounts;
    }
    /**
     * What it changed, by currency code; negative for credits taken.
     *
     * @param array<string, int> $amounts
     *
     * @return self
     */
    public function setAmounts(iterable $amounts): self
    {
        $this->initialized['amounts'] = true;
        $this->amounts = $amounts;
        return $this;
    }
    /**
     * What made the change: a product's `purchase`, `renewal` or `trial`; a `refund` of one, or its reversal (`refund_reversal`); a `transfer` of the purchase between persons; the credits' `expiry`; an `erasure` of the person; a `referral` reward; your server (`api`) or your team (`manual`).
     *
     * @return string
     */
    public function getSource(): string
    {
        return $this->source;
    }
    /**
     * What made the change: a product's `purchase`, `renewal` or `trial`; a `refund` of one, or its reversal (`refund_reversal`); a `transfer` of the purchase between persons; the credits' `expiry`; an `erasure` of the person; a `referral` reward; your server (`api`) or your team (`manual`).
     *
     * @param string $source
     *
     * @return self
     */
    public function setSource(string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * Where it was made: `production`, a store's `sandbox`, or `test`, by simulated purchases and test keys.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * Where it was made: `production`, a store's `sandbox`, or `test`, by simulated purchases and test keys.
     *
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * Why, as your server or team wrote it; null when none was given or the person's data was erased.
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why, as your server or team wrote it; null when none was given or the person's data was erased.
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
    /**
     * Your own id of what the change was for, such as a job; null when none was given.
     *
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference;
    }
    /**
     * Your own id of what the change was for, such as a job; null when none was given.
     *
     * @param string|null $reference
     *
     * @return self
     */
    public function setReference(?string $reference): self
    {
        $this->initialized['reference'] = true;
        $this->reference = $reference;
        return $this;
    }
    /**
     * When the credits it added were set to expire, as an ISO 8601 timestamp; null when they were not, or none were added.
     *
     * @return string|null
     */
    public function getExpiresAt(): ?string
    {
        return $this->expiresAt;
    }
    /**
     * When the credits it added were set to expire, as an ISO 8601 timestamp; null when they were not, or none were added.
     *
     * @param string|null $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(?string $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
    /**
     * The product whose credits it changed; null for a change no product made.
     *
     * @return string|null
     */
    public function getProductId(): ?string
    {
        return $this->productId;
    }
    /**
     * The product whose credits it changed; null for a change no product made.
     *
     * @param string|null $productId
     *
     * @return self
     */
    public function setProductId(?string $productId): self
    {
        $this->initialized['productId'] = true;
        $this->productId = $productId;
        return $this;
    }
    /**
     * The one-time purchase whose credits it changed, or null.
     *
     * @return string|null
     */
    public function getPurchaseId(): ?string
    {
        return $this->purchaseId;
    }
    /**
     * The one-time purchase whose credits it changed, or null.
     *
     * @param string|null $purchaseId
     *
     * @return self
     */
    public function setPurchaseId(?string $purchaseId): self
    {
        $this->initialized['purchaseId'] = true;
        $this->purchaseId = $purchaseId;
        return $this;
    }
    /**
     * The subscription whose credits it changed, or null.
     *
     * @return string|null
     */
    public function getSubscriptionId(): ?string
    {
        return $this->subscriptionId;
    }
    /**
     * The subscription whose credits it changed, or null.
     *
     * @param string|null $subscriptionId
     *
     * @return self
     */
    public function setSubscriptionId(?string $subscriptionId): self
    {
        $this->initialized['subscriptionId'] = true;
        $this->subscriptionId = $subscriptionId;
        return $this;
    }
    /**
     * Who made the change.
     *
     * @return CreditTransactionJsonEncodingCreatedBy
     */
    public function getCreatedBy(): CreditTransactionJsonEncodingCreatedBy
    {
        return $this->createdBy;
    }
    /**
     * Who made the change.
     *
     * @param CreditTransactionJsonEncodingCreatedBy $createdBy
     *
     * @return self
     */
    public function setCreatedBy(CreditTransactionJsonEncodingCreatedBy $createdBy): self
    {
        $this->initialized['createdBy'] = true;
        $this->createdBy = $createdBy;
        return $this;
    }
    /**
     * When the change was made, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When the change was made, as an ISO 8601 timestamp.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
}