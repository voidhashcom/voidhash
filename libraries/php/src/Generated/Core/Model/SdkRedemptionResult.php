<?php

namespace Voidhash\Generated\Core\Model;

class SdkRedemptionResult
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
     * `redeemed`: the purchase is the person's now, or already was. `expired`: the link is older than an hour. `alreadyRedeemed`: someone else redeemed it. `belongsToAnotherPerson`: the buyer signed in to an account, which keeps the purchase. `invalid`: the project has no such link, or nothing is left of the purchase.
     *
     * @var string
     */
    protected $status;
    /**
     * @var SdkPersonJsonEncoding
     */
    protected $person;
    /**
     * What your server attached to the link; null unless redeemed.
     *
     * @var array<string, mixed>|null
     */
    protected $answers;
    /**
     * The buyer's email address with all but its first letters hidden, such as `a•••@e•••.com`; null unless expired and known.
     *
     * @var string|null
     */
    protected $maskedEmail;
    /**
     * `redeemed`: the purchase is the person's now, or already was. `expired`: the link is older than an hour. `alreadyRedeemed`: someone else redeemed it. `belongsToAnotherPerson`: the buyer signed in to an account, which keeps the purchase. `invalid`: the project has no such link, or nothing is left of the purchase.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * `redeemed`: the purchase is the person's now, or already was. `expired`: the link is older than an hour. `alreadyRedeemed`: someone else redeemed it. `belongsToAnotherPerson`: the buyer signed in to an account, which keeps the purchase. `invalid`: the project has no such link, or nothing is left of the purchase.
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
     * @return SdkPersonJsonEncoding
     */
    public function getPerson(): SdkPersonJsonEncoding
    {
        return $this->person;
    }
    /**
     * @param SdkPersonJsonEncoding $person
     *
     * @return self
     */
    public function setPerson(SdkPersonJsonEncoding $person): self
    {
        $this->initialized['person'] = true;
        $this->person = $person;
        return $this;
    }
    /**
     * What your server attached to the link; null unless redeemed.
     *
     * @return array<string, mixed>|null
     */
    public function getAnswers(): ?iterable
    {
        return $this->answers;
    }
    /**
     * What your server attached to the link; null unless redeemed.
     *
     * @param array<string, mixed>|null $answers
     *
     * @return self
     */
    public function setAnswers(?iterable $answers): self
    {
        $this->initialized['answers'] = true;
        $this->answers = $answers;
        return $this;
    }
    /**
     * The buyer's email address with all but its first letters hidden, such as `a•••@e•••.com`; null unless expired and known.
     *
     * @return string|null
     */
    public function getMaskedEmail(): ?string
    {
        return $this->maskedEmail;
    }
    /**
     * The buyer's email address with all but its first letters hidden, such as `a•••@e•••.com`; null unless expired and known.
     *
     * @param string|null $maskedEmail
     *
     * @return self
     */
    public function setMaskedEmail(?string $maskedEmail): self
    {
        $this->initialized['maskedEmail'] = true;
        $this->maskedEmail = $maskedEmail;
        return $this;
    }
}