<?php

namespace Voidhash\Generated\Core\Model;

class AutomationDefinition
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
     * The definition format, `2`.
     *
     * @var float
     */
    protected $version;
    /**
     * What starts a run of the automation, with the fields of its type besides `type`.
     *
     * @var AutomationTrigger
     */
    protected $trigger;
    /**
     * Rules that apply to the whole automation rather than one step.
     *
     * @var AutomationSettings
     */
    protected $settings;
    /**
     * @var list<AutomationVariable>
     */
    protected $variables;
    /**
     * @var string
     */
    protected $entry;
    /**
     * @var list<AutomationStep>
     */
    protected $steps;
    /**
     * The definition format, `2`.
     *
     * @return float
     */
    public function getVersion(): float
    {
        return $this->version;
    }
    /**
     * The definition format, `2`.
     *
     * @param float $version
     *
     * @return self
     */
    public function setVersion(float $version): self
    {
        $this->initialized['version'] = true;
        $this->version = $version;
        return $this;
    }
    /**
     * What starts a run of the automation, with the fields of its type besides `type`.
     *
     * @return AutomationTrigger
     */
    public function getTrigger(): AutomationTrigger
    {
        return $this->trigger;
    }
    /**
     * What starts a run of the automation, with the fields of its type besides `type`.
     *
     * @param AutomationTrigger $trigger
     *
     * @return self
     */
    public function setTrigger(AutomationTrigger $trigger): self
    {
        $this->initialized['trigger'] = true;
        $this->trigger = $trigger;
        return $this;
    }
    /**
     * Rules that apply to the whole automation rather than one step.
     *
     * @return AutomationSettings
     */
    public function getSettings(): AutomationSettings
    {
        return $this->settings;
    }
    /**
     * Rules that apply to the whole automation rather than one step.
     *
     * @param AutomationSettings $settings
     *
     * @return self
     */
    public function setSettings(AutomationSettings $settings): self
    {
        $this->initialized['settings'] = true;
        $this->settings = $settings;
        return $this;
    }
    /**
     * @return list<AutomationVariable>
     */
    public function getVariables(): array
    {
        return $this->variables;
    }
    /**
     * @param list<AutomationVariable> $variables
     *
     * @return self
     */
    public function setVariables(array $variables): self
    {
        $this->initialized['variables'] = true;
        $this->variables = $variables;
        return $this;
    }
    /**
     * @return string
     */
    public function getEntry(): string
    {
        return $this->entry;
    }
    /**
     * @param string $entry
     *
     * @return self
     */
    public function setEntry(string $entry): self
    {
        $this->initialized['entry'] = true;
        $this->entry = $entry;
        return $this;
    }
    /**
     * @return list<AutomationStep>
     */
    public function getSteps(): array
    {
        return $this->steps;
    }
    /**
     * @param list<AutomationStep> $steps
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