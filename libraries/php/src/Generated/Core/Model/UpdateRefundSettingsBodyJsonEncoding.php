<?php

namespace Voidhash\Generated\Core\Model;

class UpdateRefundSettingsBodyJsonEncoding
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
     * Which refund requests are answered: none (`off`, the default), only those of sandbox purchases (`sandbox`), or all (`on`).
     *
     * @var string
     */
    protected $answering;
    /**
     * Whether your terms cover sharing purchase usage with Apple. Off by default: then only people who agreed with `refundData` are described. A person's refusal always wins.
     *
     * @var bool|null
     */
    protected $isSharingCoveredByTerms;
    /**
     * Whether people can try what they buy, or read what it does, before they pay. Sent to the store with each answer.
     *
     * @var bool|null
     */
    protected $isSampleProvided;
    /**
     * Whether products without perks are delivered as soon as they're bought. While it is off, requests for them aren't answered, because the store must be told whether the purchase was delivered.
     *
     * @var bool|null
     */
    protected $isDeliveredWithoutPerk;
    /**
     * Up to 50 policies, in order. The first that matches decides; a request none matches isn't answered.
     *
     * @var list<RefundPolicy>
     */
    protected $policies;
    /**
     * Which refund requests are answered: none (`off`, the default), only those of sandbox purchases (`sandbox`), or all (`on`).
     *
     * @return string
     */
    public function getAnswering(): string
    {
        return $this->answering;
    }
    /**
     * Which refund requests are answered: none (`off`, the default), only those of sandbox purchases (`sandbox`), or all (`on`).
     *
     * @param string $answering
     *
     * @return self
     */
    public function setAnswering(string $answering): self
    {
        $this->initialized['answering'] = true;
        $this->answering = $answering;
        return $this;
    }
    /**
     * Whether your terms cover sharing purchase usage with Apple. Off by default: then only people who agreed with `refundData` are described. A person's refusal always wins.
     *
     * @return bool|null
     */
    public function getIsSharingCoveredByTerms(): ?bool
    {
        return $this->isSharingCoveredByTerms;
    }
    /**
     * Whether your terms cover sharing purchase usage with Apple. Off by default: then only people who agreed with `refundData` are described. A person's refusal always wins.
     *
     * @param bool|null $isSharingCoveredByTerms
     *
     * @return self
     */
    public function setIsSharingCoveredByTerms(?bool $isSharingCoveredByTerms): self
    {
        $this->initialized['isSharingCoveredByTerms'] = true;
        $this->isSharingCoveredByTerms = $isSharingCoveredByTerms;
        return $this;
    }
    /**
     * Whether people can try what they buy, or read what it does, before they pay. Sent to the store with each answer.
     *
     * @return bool|null
     */
    public function getIsSampleProvided(): ?bool
    {
        return $this->isSampleProvided;
    }
    /**
     * Whether people can try what they buy, or read what it does, before they pay. Sent to the store with each answer.
     *
     * @param bool|null $isSampleProvided
     *
     * @return self
     */
    public function setIsSampleProvided(?bool $isSampleProvided): self
    {
        $this->initialized['isSampleProvided'] = true;
        $this->isSampleProvided = $isSampleProvided;
        return $this;
    }
    /**
     * Whether products without perks are delivered as soon as they're bought. While it is off, requests for them aren't answered, because the store must be told whether the purchase was delivered.
     *
     * @return bool|null
     */
    public function getIsDeliveredWithoutPerk(): ?bool
    {
        return $this->isDeliveredWithoutPerk;
    }
    /**
     * Whether products without perks are delivered as soon as they're bought. While it is off, requests for them aren't answered, because the store must be told whether the purchase was delivered.
     *
     * @param bool|null $isDeliveredWithoutPerk
     *
     * @return self
     */
    public function setIsDeliveredWithoutPerk(?bool $isDeliveredWithoutPerk): self
    {
        $this->initialized['isDeliveredWithoutPerk'] = true;
        $this->isDeliveredWithoutPerk = $isDeliveredWithoutPerk;
        return $this;
    }
    /**
     * Up to 50 policies, in order. The first that matches decides; a request none matches isn't answered.
     *
     * @return list<RefundPolicy>
     */
    public function getPolicies(): array
    {
        return $this->policies;
    }
    /**
     * Up to 50 policies, in order. The first that matches decides; a request none matches isn't answered.
     *
     * @param list<RefundPolicy> $policies
     *
     * @return self
     */
    public function setPolicies(array $policies): self
    {
        $this->initialized['policies'] = true;
        $this->policies = $policies;
        return $this;
    }
}