<?php

namespace Voidhash\Generated\Core\Model;

class PushNotificationLimit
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
     * How many pushes one person gets at most in the period, 1 to 100. A push to several of their devices counts once.
     *
     * @var int
     */
    protected $maxCount;
    /**
     * The period in hours, 1 to 720 (30 days), counted back from each push rather than by calendar day.
     *
     * @var int
     */
    protected $periodHours;
    /**
     * The topic whose pushes it counts and limits; null for the project's pushes of every kind.
     *
     * @var string|null
     */
    protected $topicId;
    /**
     * How many pushes one person gets at most in the period, 1 to 100. A push to several of their devices counts once.
     *
     * @return int
     */
    public function getMaxCount(): int
    {
        return $this->maxCount;
    }
    /**
     * How many pushes one person gets at most in the period, 1 to 100. A push to several of their devices counts once.
     *
     * @param int $maxCount
     *
     * @return self
     */
    public function setMaxCount(int $maxCount): self
    {
        $this->initialized['maxCount'] = true;
        $this->maxCount = $maxCount;
        return $this;
    }
    /**
     * The period in hours, 1 to 720 (30 days), counted back from each push rather than by calendar day.
     *
     * @return int
     */
    public function getPeriodHours(): int
    {
        return $this->periodHours;
    }
    /**
     * The period in hours, 1 to 720 (30 days), counted back from each push rather than by calendar day.
     *
     * @param int $periodHours
     *
     * @return self
     */
    public function setPeriodHours(int $periodHours): self
    {
        $this->initialized['periodHours'] = true;
        $this->periodHours = $periodHours;
        return $this;
    }
    /**
     * The topic whose pushes it counts and limits; null for the project's pushes of every kind.
     *
     * @return string|null
     */
    public function getTopicId(): ?string
    {
        return $this->topicId;
    }
    /**
     * The topic whose pushes it counts and limits; null for the project's pushes of every kind.
     *
     * @param string|null $topicId
     *
     * @return self
     */
    public function setTopicId(?string $topicId): self
    {
        $this->initialized['topicId'] = true;
        $this->topicId = $topicId;
        return $this;
    }
}