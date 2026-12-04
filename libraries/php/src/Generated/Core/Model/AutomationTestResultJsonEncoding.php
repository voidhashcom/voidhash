<?php

namespace Voidhash\Generated\Core\Model;

class AutomationTestResultJsonEncoding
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
     * Whether the person passes the trigger's filter; the walk happens either way.
     *
     * @var bool
     */
    protected $isMatch;
    /**
     * How the walk ended: `finished` at the end of a path, `stopped` at a Stop step, `failed` where the run couldn't go on, or `refused` before it started, such as for an input the automation doesn't have.
     *
     * @var string
     */
    protected $outcome;
    /**
     * Why the walk failed or was refused; null when it didn't.
     *
     * @var string|null
     */
    protected $message;
    /**
     * What is wrong with the definition. Any `error` stops it being activated; a `warning` does not.
     *
     * @var list<AutomationIssue>
     */
    protected $issues;
    /**
     * The visits the run would make, in order.
     *
     * @var list<AutomationTestResultJsonEncodingStepsItem>
     */
    protected $steps;
    /**
     * Whether the person passes the trigger's filter; the walk happens either way.
     *
     * @return bool
     */
    public function getIsMatch(): bool
    {
        return $this->isMatch;
    }
    /**
     * Whether the person passes the trigger's filter; the walk happens either way.
     *
     * @param bool $isMatch
     *
     * @return self
     */
    public function setIsMatch(bool $isMatch): self
    {
        $this->initialized['isMatch'] = true;
        $this->isMatch = $isMatch;
        return $this;
    }
    /**
     * How the walk ended: `finished` at the end of a path, `stopped` at a Stop step, `failed` where the run couldn't go on, or `refused` before it started, such as for an input the automation doesn't have.
     *
     * @return string
     */
    public function getOutcome(): string
    {
        return $this->outcome;
    }
    /**
     * How the walk ended: `finished` at the end of a path, `stopped` at a Stop step, `failed` where the run couldn't go on, or `refused` before it started, such as for an input the automation doesn't have.
     *
     * @param string $outcome
     *
     * @return self
     */
    public function setOutcome(string $outcome): self
    {
        $this->initialized['outcome'] = true;
        $this->outcome = $outcome;
        return $this;
    }
    /**
     * Why the walk failed or was refused; null when it didn't.
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /**
     * Why the walk failed or was refused; null when it didn't.
     *
     * @param string|null $message
     *
     * @return self
     */
    public function setMessage(?string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     * What is wrong with the definition. Any `error` stops it being activated; a `warning` does not.
     *
     * @return list<AutomationIssue>
     */
    public function getIssues(): array
    {
        return $this->issues;
    }
    /**
     * What is wrong with the definition. Any `error` stops it being activated; a `warning` does not.
     *
     * @param list<AutomationIssue> $issues
     *
     * @return self
     */
    public function setIssues(array $issues): self
    {
        $this->initialized['issues'] = true;
        $this->issues = $issues;
        return $this;
    }
    /**
     * The visits the run would make, in order.
     *
     * @return list<AutomationTestResultJsonEncodingStepsItem>
     */
    public function getSteps(): array
    {
        return $this->steps;
    }
    /**
     * The visits the run would make, in order.
     *
     * @param list<AutomationTestResultJsonEncodingStepsItem> $steps
     *
     * @return self
     */
    public function setSteps(array $steps): self
    {
        $this->initialized['steps'] = true;
        $this->steps = $steps;
        return $this;
    }
}