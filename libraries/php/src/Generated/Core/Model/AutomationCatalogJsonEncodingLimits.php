<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingLimits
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
     * @var int
     */
    protected $steps;
    /**
     * @var int
     */
    protected $variables;
    /**
     * @var int
     */
    protected $waitDays;
    /**
     * @var int
     */
    protected $runVisits;
    /**
     * @var int
     */
    protected $stretchVisits;
    /**
     * @return int
     */
    public function getSteps(): int
    {
        return $this->steps;
    }
    /**
     * @param int $steps
     *
     * @return self
     */
    public function setSteps(int $steps): self
    {
        $this->initialized['steps'] = true;
        $this->steps = $steps;
        return $this;
    }
    /**
     * @return int
     */
    public function getVariables(): int
    {
        return $this->variables;
    }
    /**
     * @param int $variables
     *
     * @return self
     */
    public function setVariables(int $variables): self
    {
        $this->initialized['variables'] = true;
        $this->variables = $variables;
        return $this;
    }
    /**
     * @return int
     */
    public function getWaitDays(): int
    {
        return $this->waitDays;
    }
    /**
     * @param int $waitDays
     *
     * @return self
     */
    public function setWaitDays(int $waitDays): self
    {
        $this->initialized['waitDays'] = true;
        $this->waitDays = $waitDays;
        return $this;
    }
    /**
     * @return int
     */
    public function getRunVisits(): int
    {
        return $this->runVisits;
    }
    /**
     * @param int $runVisits
     *
     * @return self
     */
    public function setRunVisits(int $runVisits): self
    {
        $this->initialized['runVisits'] = true;
        $this->runVisits = $runVisits;
        return $this;
    }
    /**
     * @return int
     */
    public function getStretchVisits(): int
    {
        return $this->stretchVisits;
    }
    /**
     * @param int $stretchVisits
     *
     * @return self
     */
    public function setStretchVisits(int $stretchVisits): self
    {
        $this->initialized['stretchVisits'] = true;
        $this->stretchVisits = $stretchVisits;
        return $this;
    }
}