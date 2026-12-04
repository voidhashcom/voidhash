<?php

namespace Voidhash\Generated\Core\Model;

class AutomationStatsJsonEncodingStepsItemExitsItem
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
     * The exit's name.
     *
     * @var string
     */
    protected $exit;
    /**
     * How many runs left by it, each once.
     *
     * @var int
     */
    protected $runs;
    /**
     * How many visits left by it.
     *
     * @var int
     */
    protected $visits;
    /**
     * The exit's name.
     *
     * @return string
     */
    public function getExit(): string
    {
        return $this->exit;
    }
    /**
     * The exit's name.
     *
     * @param string $exit
     *
     * @return self
     */
    public function setExit(string $exit): self
    {
        $this->initialized['exit'] = true;
        $this->exit = $exit;
        return $this;
    }
    /**
     * How many runs left by it, each once.
     *
     * @return int
     */
    public function getRuns(): int
    {
        return $this->runs;
    }
    /**
     * How many runs left by it, each once.
     *
     * @param int $runs
     *
     * @return self
     */
    public function setRuns(int $runs): self
    {
        $this->initialized['runs'] = true;
        $this->runs = $runs;
        return $this;
    }
    /**
     * How many visits left by it.
     *
     * @return int
     */
    public function getVisits(): int
    {
        return $this->visits;
    }
    /**
     * How many visits left by it.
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
}