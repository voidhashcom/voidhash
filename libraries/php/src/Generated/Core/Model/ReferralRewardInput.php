<?php

namespace Voidhash\Generated\Core\Model;

class ReferralRewardInput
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
     * The perk to give, `perk_...`, together with `days`. Send this or `credits`.
     *
     * @var string|null
     */
    protected $perkId;
    /**
     * How many days of the perk to give, from 1 to 3650.
     *
     * @var int|null
     */
    protected $days;
    /**
     * How many credits to give, by currency code: 1 to 20 currencies, each a whole number from 1 to 1000000000. Send this or `perkId`.
     *
     * @var array<string, int>|null
     */
    protected $credits;
    /**
     * The perk to give, `perk_...`, together with `days`. Send this or `credits`.
     *
     * @return string|null
     */
    public function getPerkId(): ?string
    {
        return $this->perkId;
    }
    /**
     * The perk to give, `perk_...`, together with `days`. Send this or `credits`.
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
     * How many days of the perk to give, from 1 to 3650.
     *
     * @return int|null
     */
    public function getDays(): ?int
    {
        return $this->days;
    }
    /**
     * How many days of the perk to give, from 1 to 3650.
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
     * How many credits to give, by currency code: 1 to 20 currencies, each a whole number from 1 to 1000000000. Send this or `perkId`.
     *
     * @return array<string, int>|null
     */
    public function getCredits(): ?iterable
    {
        return $this->credits;
    }
    /**
     * How many credits to give, by currency code: 1 to 20 currencies, each a whole number from 1 to 1000000000. Send this or `perkId`.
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