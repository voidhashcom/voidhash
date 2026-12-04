<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncoding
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
     * Every trigger type: what can start an automation.
     *
     * @var list<AutomationCatalogJsonEncodingTriggersItem>
     */
    protected $triggers;
    /**
     * The fields of `settings`.
     *
     * @var list<AutomationCatalogField>
     */
    protected $settings;
    /**
     * Every step type.
     *
     * @var list<AutomationCatalogJsonEncodingStepsItem>
     */
    protected $steps;
    /**
     * Every action an `action` step runs.
     *
     * @var list<AutomationCatalogJsonEncodingActionsItem>
     */
    protected $actions;
    /**
     * Every function a `function` step applies.
     *
     * @var list<AutomationCatalogJsonEncodingFunctionsItem>
     */
    protected $functions;
    /**
     * Every condition operator.
     *
     * @var list<AutomationCatalogJsonEncodingOperatorsItem>
     */
    protected $operators;
    /**
     * What an automation reads with `field`: the person, events and feature flags.
     *
     * @var list<AutomationCatalogJsonEncodingObjectsItem>
     */
    protected $objects;
    /**
     * Events Voidhash records itself, such as purchase events, which a trigger or a wait can name besides an app's own.
     *
     * @var list<AutomationCatalogJsonEncodingEventsItem>
     */
    protected $events;
    /**
     * The most an automation and a run may hold.
     *
     * @var AutomationCatalogJsonEncodingLimits
     */
    protected $limits;
    /**
     * Every trigger type: what can start an automation.
     *
     * @return list<AutomationCatalogJsonEncodingTriggersItem>
     */
    public function getTriggers(): array
    {
        return $this->triggers;
    }
    /**
     * Every trigger type: what can start an automation.
     *
     * @param list<AutomationCatalogJsonEncodingTriggersItem> $triggers
     *
     * @return self
     */
    public function setTriggers(array $triggers): self
    {
        $this->initialized['triggers'] = true;
        $this->triggers = $triggers;
        return $this;
    }
    /**
     * The fields of `settings`.
     *
     * @return list<AutomationCatalogField>
     */
    public function getSettings(): array
    {
        return $this->settings;
    }
    /**
     * The fields of `settings`.
     *
     * @param list<AutomationCatalogField> $settings
     *
     * @return self
     */
    public function setSettings(array $settings): self
    {
        $this->initialized['settings'] = true;
        $this->settings = $settings;
        return $this;
    }
    /**
     * Every step type.
     *
     * @return list<AutomationCatalogJsonEncodingStepsItem>
     */
    public function getSteps(): array
    {
        return $this->steps;
    }
    /**
     * Every step type.
     *
     * @param list<AutomationCatalogJsonEncodingStepsItem> $steps
     *
     * @return self
     */
    public function setSteps(array $steps): self
    {
        $this->initialized['steps'] = true;
        $this->steps = $steps;
        return $this;
    }
    /**
     * Every action an `action` step runs.
     *
     * @return list<AutomationCatalogJsonEncodingActionsItem>
     */
    public function getActions(): array
    {
        return $this->actions;
    }
    /**
     * Every action an `action` step runs.
     *
     * @param list<AutomationCatalogJsonEncodingActionsItem> $actions
     *
     * @return self
     */
    public function setActions(array $actions): self
    {
        $this->initialized['actions'] = true;
        $this->actions = $actions;
        return $this;
    }
    /**
     * Every function a `function` step applies.
     *
     * @return list<AutomationCatalogJsonEncodingFunctionsItem>
     */
    public function getFunctions(): array
    {
        return $this->functions;
    }
    /**
     * Every function a `function` step applies.
     *
     * @param list<AutomationCatalogJsonEncodingFunctionsItem> $functions
     *
     * @return self
     */
    public function setFunctions(array $functions): self
    {
        $this->initialized['functions'] = true;
        $this->functions = $functions;
        return $this;
    }
    /**
     * Every condition operator.
     *
     * @return list<AutomationCatalogJsonEncodingOperatorsItem>
     */
    public function getOperators(): array
    {
        return $this->operators;
    }
    /**
     * Every condition operator.
     *
     * @param list<AutomationCatalogJsonEncodingOperatorsItem> $operators
     *
     * @return self
     */
    public function setOperators(array $operators): self
    {
        $this->initialized['operators'] = true;
        $this->operators = $operators;
        return $this;
    }
    /**
     * What an automation reads with `field`: the person, events and feature flags.
     *
     * @return list<AutomationCatalogJsonEncodingObjectsItem>
     */
    public function getObjects(): array
    {
        return $this->objects;
    }
    /**
     * What an automation reads with `field`: the person, events and feature flags.
     *
     * @param list<AutomationCatalogJsonEncodingObjectsItem> $objects
     *
     * @return self
     */
    public function setObjects(array $objects): self
    {
        $this->initialized['objects'] = true;
        $this->objects = $objects;
        return $this;
    }
    /**
     * Events Voidhash records itself, such as purchase events, which a trigger or a wait can name besides an app's own.
     *
     * @return list<AutomationCatalogJsonEncodingEventsItem>
     */
    public function getEvents(): array
    {
        return $this->events;
    }
    /**
     * Events Voidhash records itself, such as purchase events, which a trigger or a wait can name besides an app's own.
     *
     * @param list<AutomationCatalogJsonEncodingEventsItem> $events
     *
     * @return self
     */
    public function setEvents(array $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
    /**
     * The most an automation and a run may hold.
     *
     * @return AutomationCatalogJsonEncodingLimits
     */
    public function getLimits(): AutomationCatalogJsonEncodingLimits
    {
        return $this->limits;
    }
    /**
     * The most an automation and a run may hold.
     *
     * @param AutomationCatalogJsonEncodingLimits $limits
     *
     * @return self
     */
    public function setLimits(AutomationCatalogJsonEncodingLimits $limits): self
    {
        $this->initialized['limits'] = true;
        $this->limits = $limits;
        return $this;
    }
}