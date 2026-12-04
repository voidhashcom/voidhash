<?php

namespace Voidhash\Generated\Core\Model;

class AutomationRunStepJsonEncoding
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
     * The id of this record of the visit, `auto_step_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The id of the step in the definition.
     *
     * @var string
     */
    protected $stepId;
    /**
     * The step's type, such as `action` or `wait-for-event`.
     *
     * @var string
     */
    protected $stepType;
    /**
     * The order of this visit in the run, from 1.
     *
     * @var int
     */
    protected $sequence;
    /**
     * Which visit of the step this is, from 1: a step in a loop's body is visited once per round.
     *
     * @var int
     */
    protected $visit;
    /**
     * The round, from 1, of the innermost loop the visit was in; null outside loops.
     *
     * @var int|null
     */
    protected $round;
    /**
     * How the visit stands: `running`, `waiting`, `completed`, `failed`, or `stopped` when the run ended while the step was waiting or in progress (it exited, was cancelled, or its automation was archived). An action in progress when the run stopped may or may not have been performed.
     *
     * @var string
     */
    protected $status;
    /**
     * The exit the run left the step by, such as `next` or `timed-out`; null until it left, or where it stopped.
     *
     * @var string|null
     */
    protected $exit;
    /**
     * What the step left for later steps, by result key, and what an action reported; null when it left nothing.
     *
     * @var array<string, mixed>|null
     */
    protected $result;
    /**
     * Why the step failed; null unless it did.
     *
     * @var string|null
     */
    protected $error;
    /**
     * When the run reached the step on this visit, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $startedAt;
    /**
     * When the visit finished, as an ISO 8601 timestamp; null while it goes on.
     *
     * @var string|null
     */
    protected $finishedAt;
    /**
     * The id of this record of the visit, `auto_step_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The id of this record of the visit, `auto_step_...`.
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
     * The id of the step in the definition.
     *
     * @return string
     */
    public function getStepId(): string
    {
        return $this->stepId;
    }
    /**
     * The id of the step in the definition.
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
     * The step's type, such as `action` or `wait-for-event`.
     *
     * @return string
     */
    public function getStepType(): string
    {
        return $this->stepType;
    }
    /**
     * The step's type, such as `action` or `wait-for-event`.
     *
     * @param string $stepType
     *
     * @return self
     */
    public function setStepType(string $stepType): self
    {
        $this->initialized['stepType'] = true;
        $this->stepType = $stepType;
        return $this;
    }
    /**
     * The order of this visit in the run, from 1.
     *
     * @return int
     */
    public function getSequence(): int
    {
        return $this->sequence;
    }
    /**
     * The order of this visit in the run, from 1.
     *
     * @param int $sequence
     *
     * @return self
     */
    public function setSequence(int $sequence): self
    {
        $this->initialized['sequence'] = true;
        $this->sequence = $sequence;
        return $this;
    }
    /**
     * Which visit of the step this is, from 1: a step in a loop's body is visited once per round.
     *
     * @return int
     */
    public function getVisit(): int
    {
        return $this->visit;
    }
    /**
     * Which visit of the step this is, from 1: a step in a loop's body is visited once per round.
     *
     * @param int $visit
     *
     * @return self
     */
    public function setVisit(int $visit): self
    {
        $this->initialized['visit'] = true;
        $this->visit = $visit;
        return $this;
    }
    /**
     * The round, from 1, of the innermost loop the visit was in; null outside loops.
     *
     * @return int|null
     */
    public function getRound(): ?int
    {
        return $this->round;
    }
    /**
     * The round, from 1, of the innermost loop the visit was in; null outside loops.
     *
     * @param int|null $round
     *
     * @return self
     */
    public function setRound(?int $round): self
    {
        $this->initialized['round'] = true;
        $this->round = $round;
        return $this;
    }
    /**
     * How the visit stands: `running`, `waiting`, `completed`, `failed`, or `stopped` when the run ended while the step was waiting or in progress (it exited, was cancelled, or its automation was archived). An action in progress when the run stopped may or may not have been performed.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * How the visit stands: `running`, `waiting`, `completed`, `failed`, or `stopped` when the run ended while the step was waiting or in progress (it exited, was cancelled, or its automation was archived). An action in progress when the run stopped may or may not have been performed.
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
     * The exit the run left the step by, such as `next` or `timed-out`; null until it left, or where it stopped.
     *
     * @return string|null
     */
    public function getExit(): ?string
    {
        return $this->exit;
    }
    /**
     * The exit the run left the step by, such as `next` or `timed-out`; null until it left, or where it stopped.
     *
     * @param string|null $exit
     *
     * @return self
     */
    public function setExit(?string $exit): self
    {
        $this->initialized['exit'] = true;
        $this->exit = $exit;
        return $this;
    }
    /**
     * What the step left for later steps, by result key, and what an action reported; null when it left nothing.
     *
     * @return array<string, mixed>|null
     */
    public function getResult(): ?iterable
    {
        return $this->result;
    }
    /**
     * What the step left for later steps, by result key, and what an action reported; null when it left nothing.
     *
     * @param array<string, mixed>|null $result
     *
     * @return self
     */
    public function setResult(?iterable $result): self
    {
        $this->initialized['result'] = true;
        $this->result = $result;
        return $this;
    }
    /**
     * Why the step failed; null unless it did.
     *
     * @return string|null
     */
    public function getError(): ?string
    {
        return $this->error;
    }
    /**
     * Why the step failed; null unless it did.
     *
     * @param string|null $error
     *
     * @return self
     */
    public function setError(?string $error): self
    {
        $this->initialized['error'] = true;
        $this->error = $error;
        return $this;
    }
    /**
     * When the run reached the step on this visit, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getStartedAt(): string
    {
        return $this->startedAt;
    }
    /**
     * When the run reached the step on this visit, as an ISO 8601 timestamp.
     *
     * @param string $startedAt
     *
     * @return self
     */
    public function setStartedAt(string $startedAt): self
    {
        $this->initialized['startedAt'] = true;
        $this->startedAt = $startedAt;
        return $this;
    }
    /**
     * When the visit finished, as an ISO 8601 timestamp; null while it goes on.
     *
     * @return string|null
     */
    public function getFinishedAt(): ?string
    {
        return $this->finishedAt;
    }
    /**
     * When the visit finished, as an ISO 8601 timestamp; null while it goes on.
     *
     * @param string|null $finishedAt
     *
     * @return self
     */
    public function setFinishedAt(?string $finishedAt): self
    {
        $this->initialized['finishedAt'] = true;
        $this->finishedAt = $finishedAt;
        return $this;
    }
}