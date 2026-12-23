<?php

namespace Voidhash\Generated\Core\Model;

class SdkReferralRewardJsonEncoding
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
     * Whether they get it for inviting (`inviter`) or for joining (`friend`).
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
     * The slug of the perk it gives; null for credits, and for a perk deleted since.
     *
     * @var string|null
     */
    protected $perk;
    /**
     * How many credits it gives, by currency code; null for a perk.
     *
     * @var array<string, int>|null
     */
    protected $credits;
    /**
     * When a waiting reward is given, as an ISO 8601 timestamp; null for any other.
     *
     * @var string|null
     */
    protected $availableAt;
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
     * Whether they get it for inviting (`inviter`) or for joining (`friend`).
     *
     * @return string
     */
    public function getSide(): string
    {
        return $this->side;
    }
    /**
     * Whether they get it for inviting (`inviter`) or for joining (`friend`).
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
     * The slug of the perk it gives; null for credits, and for a perk deleted since.
     *
     * @return string|null
     */
    public function getPerk(): ?string
    {
        return $this->perk;
    }
    /**
     * The slug of the perk it gives; null for credits, and for a perk deleted since.
     *
     * @param string|null $perk
     *
     * @return self
     */
    public function setPerk(?string $perk): self
    {
        $this->initialized['perk'] = true;
        $this->perk = $perk;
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
     * When a waiting reward is given, as an ISO 8601 timestamp; null for any other.
     *
     * @return string|null
     */
    public function getAvailableAt(): ?string
    {
        return $this->availableAt;
    }
    /**
     * When a waiting reward is given, as an ISO 8601 timestamp; null for any other.
     *
     * @param string|null $availableAt
     *
     * @return self
     */
    public function setAvailableAt(?string $availableAt): self
    {
        $this->initialized['availableAt'] = true;
        $this->availableAt = $availableAt;
        return $this;
    }
}