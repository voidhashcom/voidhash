<?php

namespace Voidhash\Generated\Core\Model;

class AutomationTestResultJsonEncodingStepsItem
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
     * The step's type.
     *
     * @var string
     */
    protected $stepType;
    /**
     * Which visit of the step this is, from 1.
     *
     * @var int
     */
    protected $visit;
    /**
     * The round, from 1, of the innermost loop it ran in; null outside loops.
     *
     * @var int|null
     */
    protected $round;
    /**
     * The exit the run would leave by; null where it would stop.
     *
     * @var string|null
     */
    protected $exit;
    /**
     * What the step would leave for later steps, by result key.
     *
     * @var array<string, mixed>
     */
    protected $result;
    /**
     * The step in one sentence.
     *
     * @var string
     */
    protected $summary;
    /**
     * The action the step would perform, its values read; null for steps that act on nothing.
     *
     * @var AutomationTestResultJsonEncodingStepsItemAction|null
     */
    protected $action;
    /**
     * How long the step would wait, in seconds; null for steps that don't wait.
     *
     * @var int|null
     */
    protected $waitSeconds;
    /**
     * The event the step would wait for; null for steps that don't.
     *
     * @var string|null
     */
    protected $waitsFor;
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
     * The step's type.
     *
     * @return string
     */
    public function getStepType(): string
    {
        return $this->stepType;
    }
    /**
     * The step's type.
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
     * Which visit of the step this is, from 1.
     *
     * @return int
     */
    public function getVisit(): int
    {
        return $this->visit;
    }
    /**
     * Which visit of the step this is, from 1.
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
     * The round, from 1, of the innermost loop it ran in; null outside loops.
     *
     * @return int|null
     */
    public function getRound(): ?int
    {
        return $this->round;
    }
    /**
     * The round, from 1, of the innermost loop it ran in; null outside loops.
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
     * The exit the run would leave by; null where it would stop.
     *
     * @return string|null
     */
    public function getExit(): ?string
    {
        return $this->exit;
    }
    /**
     * The exit the run would leave by; null where it would stop.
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
     * What the step would leave for later steps, by result key.
     *
     * @return array<string, mixed>
     */
    public function getResult(): iterable
    {
        return $this->result;
    }
    /**
     * What the step would leave for later steps, by result key.
     *
     * @param array<string, mixed> $result
     *
     * @return self
     */
    public function setResult(iterable $result): self
    {
        $this->initialized['result'] = true;
        $this->result = $result;
        return $this;
    }
    /**
     * The step in one sentence.
     *
     * @return string
     */
    public function getSummary(): string
    {
        return $this->summary;
    }
    /**
     * The step in one sentence.
     *
     * @param string $summary
     *
     * @return self
     */
    public function setSummary(string $summary): self
    {
        $this->initialized['summary'] = true;
        $this->summary = $summary;
        return $this;
    }
    /**
     * The action the step would perform, its values read; null for steps that act on nothing.
     *
     * @return AutomationTestResultJsonEncodingStepsItemAction|null
     */
    public function getAction(): ?AutomationTestResultJsonEncodingStepsItemAction
    {
        return $this->action;
    }
    /**
     * The action the step would perform, its values read; null for steps that act on nothing.
     *
     * @param AutomationTestResultJsonEncodingStepsItemAction|null $action
     *
     * @return self
     */
    public function setAction(?AutomationTestResultJsonEncodingStepsItemAction $action): self
    {
        $this->initialized['action'] = true;
        $this->action = $action;
        return $this;
    }
    /**
     * How long the step would wait, in seconds; null for steps that don't wait.
     *
     * @return int|null
     */
    public function getWaitSeconds(): ?int
    {
        return $this->waitSeconds;
    }
    /**
     * How long the step would wait, in seconds; null for steps that don't wait.
     *
     * @param int|null $waitSeconds
     *
     * @return self
     */
    public function setWaitSeconds(?int $waitSeconds): self
    {
        $this->initialized['waitSeconds'] = true;
        $this->waitSeconds = $waitSeconds;
        return $this;
    }
    /**
     * The event the step would wait for; null for steps that don't.
     *
     * @return string|null
     */
    public function getWaitsFor(): ?string
    {
        return $this->waitsFor;
    }
    /**
     * The event the step would wait for; null for steps that don't.
     *
     * @param string|null $waitsFor
     *
     * @return self
     */
    public function setWaitsFor(?string $waitsFor): self
    {
        $this->initialized['waitsFor'] = true;
        $this->waitsFor = $waitsFor;
        return $this;
    }
}