<?php

namespace Voidhash\Generated\Core\Model;

class SdkReferralJsonEncoding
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
     * The invite link to share.
     *
     * @var string
     */
    protected $url;
    /**
     * The code a friend can type instead, in three groups of three.
     *
     * @var string
     */
    protected $code;
    /**
     * How many friends joined with it and count. Nothing here says who they are.
     *
     * @var int
     */
    protected $invitedCount;
    /**
     * The person's own rewards in the program, for inviting and for joining, newest first, at most 50.
     *
     * @var list<SdkReferralRewardJsonEncoding>
     */
    protected $rewards;
    /**
     * The invite link to share.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * The invite link to share.
     *
     * @param string $url
     *
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * The code a friend can type instead, in three groups of three.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The code a friend can type instead, in three groups of three.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * How many friends joined with it and count. Nothing here says who they are.
     *
     * @return int
     */
    public function getInvitedCount(): int
    {
        return $this->invitedCount;
    }
    /**
     * How many friends joined with it and count. Nothing here says who they are.
     *
     * @param int $invitedCount
     *
     * @return self
     */
    public function setInvitedCount(int $invitedCount): self
    {
        $this->initialized['invitedCount'] = true;
        $this->invitedCount = $invitedCount;
        return $this;
    }
    /**
     * The person's own rewards in the program, for inviting and for joining, newest first, at most 50.
     *
     * @return list<SdkReferralRewardJsonEncoding>
     */
    public function getRewards(): array
    {
        return $this->rewards;
    }
    /**
     * The person's own rewards in the program, for inviting and for joining, newest first, at most 50.
     *
     * @param list<SdkReferralRewardJsonEncoding> $rewards
     *
     * @return self
     */
    public function setRewards(array $rewards): self
    {
        $this->initialized['rewards'] = true;
        $this->rewards = $rewards;
        return $this;
    }
}