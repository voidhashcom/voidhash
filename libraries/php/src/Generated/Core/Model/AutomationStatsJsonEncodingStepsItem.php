<?php

namespace Voidhash\Generated\Core\Model;

class AutomationStatsJsonEncodingStepsItem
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
     * The step's id in the definition.
     *
     * @var string
     */
    protected $stepId;
    /**
     * Runs that reached the step, each once.
     *
     * @var int
     */
    protected $entered;
    /**
     * Visits of the step, a loop's rounds each counted.
     *
     * @var int
     */
    protected $visits;
    /**
     * Runs that completed the step.
     *
     * @var int
     */
    protected $completed;
    /**
     * Runs that failed at the step.
     *
     * @var int
     */
    protected $failed;
    /**
     * Runs waiting at the step now.
     *
     * @var int
     */
    protected $waiting;
    /**
     * Runs that ended while at the step, waiting or in progress, without leaving it: they exited, were cancelled, or the automation was archived.
     *
     * @var int
     */
    protected $stopped;
    /**
     * How many left by each exit, which is how a split or an A/B test divided people.
     *
     * @var list<AutomationStatsJsonEncodingStepsItemExitsItem>
     */
    protected $exits;
    /**
     * The step's id in the definition.
     *
     * @return string
     */
    public function getStepId(): string
    {
        return $this->stepId;
    }
    /**
     * The step's id in the definition.
     *
     * @param string $stepId
     *
     * @return self
     */
    public function setStepId(string $stepId): self
    {
        $this->initialized['stepId'] = true;
        $this->stepId = $stepId;
        return $this;
    }
    /**
     * Runs that reached the step, each once.
     *
     * @return int
     */
    public function getEntered(): int
    {
        return $this->entered;
    }
    /**
     * Runs that reached the step, each once.
     *
     * @param int $entered
     *
     * @return self
     */
    public function setEntered(int $entered): self
    {
        $this->initialized['entered'] = true;
        $this->entered = $entered;
        return $this;
    }
    /**
     * Visits of the step, a loop's rounds each counted.
     *
     * @return int
     */
    public function getVisits(): int
    {
        return $this->visits;
    }
    /**
     * Visits of the step, a loop's rounds each counted.
     *
     * @param int $visits
     *
     * @return self
     */
    public function setVisits(int $visits): self
    {
        $this->initialized['visits'] = true;
        $this->visits = $visits;
        return $this;
    }
    /**
     * Runs that completed the step.
     *
     * @return int
     */
    public function getCompleted(): int
    {
        return $this->completed;
    }
    /**
     * Runs that completed the step.
     *
     * @param int $completed
     *
     * @return self
     */
    public function setCompleted(int $completed): self
    {
        $this->initialized['completed'] = true;
        $this->completed = $completed;
        return $this;
    }
    /**
     * Runs that failed at the step.
     *
     * @return int
     */
    public function getFailed(): int
    {
        return $this->failed;
    }
    /**
     * Runs that failed at the step.
     *
     * @param int $failed
     *
     * @return self
     */
    public function setFailed(int $failed): self
    {
        $this->initialized['failed'] = true;
        $this->failed = $failed;
        return $this;
    }
    /**
     * Runs waiting at the step now.
     *
     * @return int
     */
    public function getWaiting(): int
    {
        return $this->waiting;
    }
    /**
     * Runs waiting at the step now.
     *
     * @param int $waiting
     *
     * @return self
     */
    public function setWaiting(int $waiting): self
    {
        $this->initialized['waiting'] = true;
        $this->waiting = $waiting;
        return $this;
    }
    /**
     * Runs that ended while at the step, waiting or in progress, without leaving it: they exited, were cancelled, or the automation was archived.
     *
     * @return int
     */
    public function getStopped(): int
    {
        return $this->stopped;
    }
    /**
     * Runs that ended while at the step, waiting or in progress, without leaving it: they exited, were cancelled, or the automation was archived.
     *
     * @param int $stopped
     *
     * @return self
     */
    public function setStopped(int $stopped): self
    {
        $this->initialized['stopped'] = true;
        $this->stopped = $stopped;
        return $this;
    }
    /**
     * How many left by each exit, which is how a split or an A/B test divided people.
     *
     * @return list<AutomationStatsJsonEncodingStepsItemExitsItem>
     */
    public function getExits(): array
    {
        return $this->exits;
    }
    /**
     * How many left by each exit, which is how a split or an A/B test divided people.
     *
     * @param list<AutomationStatsJsonEncodingStepsItemExitsItem> $exits
     *
     * @return self
     */
    public function setExits(array $exits): self
    {
        $this->initialized['exits'] = true;
        $this->exits = $exits;
        return $this;
    }
}