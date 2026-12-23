<?php

namespace Voidhash\Generated\Core\Model;

class ReferralRewardTermsJsonEncoding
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
     * The perk it gives, `perk_...`; null for credits.
     *
     * @var string|null
     */
    protected $perkId;
    /**
     * How many days of the perk; null for credits. They are added after the days a person already has from earlier referral rewards or grants.
     *
     * @var int|null
     */
    protected $days;
    /**
     * How many credits it gives, by currency code; null for a perk.
     *
     * @var array<string, int>|null
     */
    protected $credits;
    /**
     * The perk it gives, `perk_...`; null for credits.
     *
     * @return string|null
     */
    public function getPerkId(): ?string
    {
        return $this->perkId;
    }
    /**
     * The perk it gives, `perk_...`; null for credits.
     *
     * @param string|null $perkId
     *
     * @return self
     */
    public function setPerkId(?string $perkId): self
    {
        $this->initialized['perkId'] = true;
        $this->perkId = $perkId;
        return $this;
    }
    /**
     * How many days of the perk; null for credits. They are added after the days a person already has from earlier referral rewards or grants.
     *
     * @return int|null
     */
    public function getDays(): ?int
    {
        return $this->days;
    }
    /**
     * How many days of the perk; null for credits. They are added after the days a person already has from earlier referral rewards or grants.
     *
     * @param int|null $days
     *
     * @return self
     */
    public function setDays(?int $days): self
    {
        $this->initialized['days'] = true;
        $this->days = $days;
        return $this;
    }
    /**
     * How many credits it gives, by currency code; null for a perk.
     *
     * @return array<string, int>|null
     */
    public function getCredits(): ?iterable
    {
        return $this->credits;
    }
    /**
     * How many credits it gives, by currency code; null for a perk.
     *
     * @param array<string, int>|null $credits
     *
     * @return self
     */
    public function setCredits(?iterable $credits): self
    {
        $this->initialized['credits'] = true;
        $this->credits = $credits;
        return $this;
    }
}