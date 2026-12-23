<?php

namespace Voidhash\Generated\Core\Model;

class ReferralProgramResultsJsonEncoding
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
     * How many people have an invitation, because your app asked for it.
     *
     * @var int
     */
    protected $sharerCount;
    /**
     * How many friends joined and count.
     *
     * @var int
     */
    protected $joinedCount;
    /**
     * How many of them did what the program asks for.
     *
     * @var int
     */
    protected $convertedCount;
    /**
     * How many joined but do not count, because they turned out to be the person who invited them, invited before, or not new.
     *
     * @var int
     */
    protected $notCountedCount;
    /**
     * How many rewards wait to be given.
     *
     * @var int
     */
    protected $waitingRewardCount;
    /**
     * How many rewards were given.
     *
     * @var int
     */
    protected $grantedRewardCount;
    /**
     * How many rewards were cancelled.
     *
     * @var int
     */
    protected $cancelledRewardCount;
    /**
     * How many people have an invitation, because your app asked for it.
     *
     * @return int
     */
    public function getSharerCount(): int
    {
        return $this->sharerCount;
    }
    /**
     * How many people have an invitation, because your app asked for it.
     *
     * @param int $sharerCount
     *
     * @return self
     */
    public function setSharerCount(int $sharerCount): self
    {
        $this->initialized['sharerCount'] = true;
        $this->sharerCount = $sharerCount;
        return $this;
    }
    /**
     * How many friends joined and count.
     *
     * @return int
     */
    public function getJoinedCount(): int
    {
        return $this->joinedCount;
    }
    /**
     * How many friends joined and count.
     *
     * @param int $joinedCount
     *
     * @return self
     */
    public function setJoinedCount(int $joinedCount): self
    {
        $this->initialized['joinedCount'] = true;
        $this->joinedCount = $joinedCount;
        return $this;
    }
    /**
     * How many of them did what the program asks for.
     *
     * @return int
     */
    public function getConvertedCount(): int
    {
        return $this->convertedCount;
    }
    /**
     * How many of them did what the program asks for.
     *
     * @param int $convertedCount
     *
     * @return self
     */
    public function setConvertedCount(int $convertedCount): self
    {
        $this->initialized['convertedCount'] = true;
        $this->convertedCount = $convertedCount;
        return $this;
    }
    /**
     * How many joined but do not count, because they turned out to be the person who invited them, invited before, or not new.
     *
     * @return int
     */
    public function getNotCountedCount(): int
    {
        return $this->notCountedCount;
    }
    /**
     * How many joined but do not count, because they turned out to be the person who invited them, invited before, or not new.
     *
     * @param int $notCountedCount
     *
     * @return self
     */
    public function setNotCountedCount(int $notCountedCount): self
    {
        $this->initialized['notCountedCount'] = true;
        $this->notCountedCount = $notCountedCount;
        return $this;
    }
    /**
     * How many rewards wait to be given.
     *
     * @return int
     */
    public function getWaitingRewardCount(): int
    {
        return $this->waitingRewardCount;
    }
    /**
     * How many rewards wait to be given.
     *
     * @param int $waitingRewardCount
     *
     * @return self
     */
    public function setWaitingRewardCount(int $waitingRewardCount): self
    {
        $this->initialized['waitingRewardCount'] = true;
        $this->waitingRewardCount = $waitingRewardCount;
        return $this;
    }
    /**
     * How many rewards were given.
     *
     * @return int
     */
    public function getGrantedRewardCount(): int
    {
        return $this->grantedRewardCount;
    }
    /**
     * How many rewards were given.
     *
     * @param int $grantedRewardCount
     *
     * @return self
     */
    public function setGrantedRewardCount(int $grantedRewardCount): self
    {
        $this->initialized['grantedRewardCount'] = true;
        $this->grantedRewardCount = $grantedRewardCount;
        return $this;
    }
    /**
     * How many rewards were cancelled.
     *
     * @return int
     */
    public function getCancelledRewardCount(): int
    {
        return $this->cancelledRewardCount;
    }
    /**
     * How many rewards were cancelled.
     *
     * @param int $cancelledRewardCount
     *
     * @return self
     */
    public function setCancelledRewardCount(int $cancelledRewardCount): self
    {
        $this->initialized['cancelledRewardCount'] = true;
        $this->cancelledRewardCount = $cancelledRewardCount;
        return $this;
    }
}