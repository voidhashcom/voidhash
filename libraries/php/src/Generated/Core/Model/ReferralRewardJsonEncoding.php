<?php

namespace Voidhash\Generated\Core\Model;

class ReferralRewardJsonEncoding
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
     * The reward's id, `ref_reward_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * Who gets it: the person who invited (`inviter`) or the `friend`.
     *
     * @var string
     */
    protected $side;
    /**
     * `waiting` until its waiting period is over, then `granted`, or `cancelled` and never given.
     *
     * @var string
     */
    protected $status;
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
     * @var string
     */
    protected $availableAt;
    /**
     * When it was given, as an ISO 8601 timestamp, or null.
     *
     * @var string|null
     */
    protected $grantedAt;
    /**
     * When it was cancelled, as an ISO 8601 timestamp, or null.
     *
     * @var string|null
     */
    protected $cancelledAt;
    /**
     * Why it was cancelled: the friend's purchase was `refunded` or revoked, or turned out `not_paid`; the person had reached the `monthly_limit`; the friend earned it while the program was off (`program_disabled`); its perk or currency is gone (`reward_unavailable`); the person's data was erased (`person_erased`); the referral does not count (`referral_voided`); or your `team` cancelled it. Null unless cancelled.
     *
     * @var string|null
     */
    protected $cancelReason;
    /**
     * The reward's id, `ref_reward_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The reward's id, `ref_reward_...`.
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
     * Who gets it: the person who invited (`inviter`) or the `friend`.
     *
     * @return string
     */
    public function getSide(): string
    {
        return $this->side;
    }
    /**
     * Who gets it: the person who invited (`inviter`) or the `friend`.
     *
     * @param string $side
     *
     * @return self
     */
    public function setSide(string $side): self
    {
        $this->initialized['side'] = true;
        $this->side = $side;
        return $this;
    }
    /**
     * `waiting` until its waiting period is over, then `granted`, or `cancelled` and never given.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * `waiting` until its waiting period is over, then `granted`, or `cancelled` and never given.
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
    /**
     * @return string
     */
    public function getAvailableAt(): string
    {
        return $this->availableAt;
    }
    /**
     * @param string $availableAt
     *
     * @return self
     */
    public function setAvailableAt(string $availableAt): self
    {
        $this->initialized['availableAt'] = true;
        $this->availableAt = $availableAt;
        return $this;
    }
    /**
     * When it was given, as an ISO 8601 timestamp, or null.
     *
     * @return string|null
     */
    public function getGrantedAt(): ?string
    {
        return $this->grantedAt;
    }
    /**
     * When it was given, as an ISO 8601 timestamp, or null.
     *
     * @param string|null $grantedAt
     *
     * @return self
     */
    public function setGrantedAt(?string $grantedAt): self
    {
        $this->initialized['grantedAt'] = true;
        $this->grantedAt = $grantedAt;
        return $this;
    }
    /**
     * When it was cancelled, as an ISO 8601 timestamp, or null.
     *
     * @return string|null
     */
    public function getCancelledAt(): ?string
    {
        return $this->cancelledAt;
    }
    /**
     * When it was cancelled, as an ISO 8601 timestamp, or null.
     *
     * @param string|null $cancelledAt
     *
     * @return self
     */
    public function setCancelledAt(?string $cancelledAt): self
    {
        $this->initialized['cancelledAt'] = true;
        $this->cancelledAt = $cancelledAt;
        return $this;
    }
    /**
     * Why it was cancelled: the friend's purchase was `refunded` or revoked, or turned out `not_paid`; the person had reached the `monthly_limit`; the friend earned it while the program was off (`program_disabled`); its perk or currency is gone (`reward_unavailable`); the person's data was erased (`person_erased`); the referral does not count (`referral_voided`); or your `team` cancelled it. Null unless cancelled.
     *
     * @return string|null
     */
    public function getCancelReason(): ?string
    {
        return $this->cancelReason;
    }
    /**
     * Why it was cancelled: the friend's purchase was `refunded` or revoked, or turned out `not_paid`; the person had reached the `monthly_limit`; the friend earned it while the program was off (`program_disabled`); its perk or currency is gone (`reward_unavailable`); the person's data was erased (`person_erased`); the referral does not count (`referral_voided`); or your `team` cancelled it. Null unless cancelled.
     *
     * @param string|null $cancelReason
     *
     * @return self
     */
    public function setCancelReason(?string $cancelReason): self
    {
        $this->initialized['cancelReason'] = true;
        $this->cancelReason = $cancelReason;
        return $this;
    }
}