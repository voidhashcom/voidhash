<?php

namespace Voidhash\Generated\Core\Model;

class CreateCreditTransactionBodyJsonEncoding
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
     * The person's id, `person_...`. Send this or `distinctId`.
     *
     * @var string|null
     */
    protected $personId;
    /**
     * A distinct id of the person, such as your own user id. Send this or `personId`.
     *
     * @var string|null
     */
    protected $distinctId;
    /**
     * How many credits to add, or with a negative number to spend, by currency code: 1 to 20 currencies, each a whole number up to 1000000000 other than 0. They change together or not at all.
     *
     * @var array<string, int>
     */
    protected $amounts;
    /**
     * Why, for your team; at most 500 characters. Required for a change made with a person's own credentials, optional with a secret key. Avoid personal data.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * Your own id of what the change is for, such as a job or order; at most 255 characters.
     *
     * @var string|null
     */
    protected $reference;
    /**
     * When the credits you add expire, as an ISO 8601 timestamp in the future. Leave it out, or send null, for credits that never expire. Not allowed when you only spend.
     *
     * @var string|null
     */
    protected $expiresAt;
    /**
     * The person's id, `person_...`. Send this or `distinctId`.
     *
     * @return string|null
     */
    public function getPersonId(): ?string
    {
        return $this->personId;
    }
    /**
     * The person's id, `person_...`. Send this or `distinctId`.
     *
     * @param string|null $personId
     *
     * @return self
     */
    public function setPersonId(?string $personId): self
    {
        $this->initialized['personId'] = true;
        $this->personId = $personId;
        return $this;
    }
    /**
     * A distinct id of the person, such as your own user id. Send this or `personId`.
     *
     * @return string|null
     */
    public function getDistinctId(): ?string
    {
        return $this->distinctId;
    }
    /**
     * A distinct id of the person, such as your own user id. Send this or `personId`.
     *
     * @param string|null $distinctId
     *
     * @return self
     */
    public function setDistinctId(?string $distinctId): self
    {
        $this->initialized['distinctId'] = true;
        $this->distinctId = $distinctId;
        return $this;
    }
    /**
     * How many credits to add, or with a negative number to spend, by currency code: 1 to 20 currencies, each a whole number up to 1000000000 other than 0. They change together or not at all.
     *
     * @return array<string, int>
     */
    public function getAmounts(): iterable
    {
        return $this->amounts;
    }
    /**
     * How many credits to add, or with a negative number to spend, by currency code: 1 to 20 currencies, each a whole number up to 1000000000 other than 0. They change together or not at all.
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
     * Why, for your team; at most 500 characters. Required for a change made with a person's own credentials, optional with a secret key. Avoid personal data.
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why, for your team; at most 500 characters. Required for a change made with a person's own credentials, optional with a secret key. Avoid personal data.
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
     * Your own id of what the change is for, such as a job or order; at most 255 characters.
     *
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference;
    }
    /**
     * Your own id of what the change is for, such as a job or order; at most 255 characters.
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
     * When the credits you add expire, as an ISO 8601 timestamp in the future. Leave it out, or send null, for credits that never expire. Not allowed when you only spend.
     *
     * @return string|null
     */
    public function getExpiresAt(): ?string
    {
        return $this->expiresAt;
    }
    /**
     * When the credits you add expire, as an ISO 8601 timestamp in the future. Leave it out, or send null, for credits that never expire. Not allowed when you only spend.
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
}