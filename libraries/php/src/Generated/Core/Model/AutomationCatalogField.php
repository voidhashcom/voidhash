<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogField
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
     * The field's key in the step, trigger, settings or payload.
     *
     * @var string
     */
    protected $key;
    /**
     * The field's name, as Studio shows it.
     *
     * @var string
     */
    protected $label;
    /**
     * What the field does; null when its label says enough.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Whether the automation can't be activated without it.
     *
     * @var bool
     */
    protected $isRequired;
    /**
     * What kind of slot it is, as flow logic has them (`operand`, `conditions`, `text-parts`, `name-values`…), or `host` for one of automations' own.
     *
     * @var string
     */
    protected $slot;
    /**
     * For a `host` slot, its kind, such as `duration` or `event-name`; null otherwise.
     *
     * @var string|null
     */
    protected $hostSlot;
    /**
     * What the field takes, in words.
     *
     * @var string
     */
    protected $takes;
    /**
     * The field's key in the step, trigger, settings or payload.
     *
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }
    /**
     * The field's key in the step, trigger, settings or payload.
     *
     * @param string $key
     *
     * @return self
     */
    public function setKey(string $key): self
    {
        $this->initialized['key'] = true;
        $this->key = $key;
        return $this;
    }
    /**
     * The field's name, as Studio shows it.
     *
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
    /**
     * The field's name, as Studio shows it.
     *
     * @param string $label
     *
     * @return self
     */
    public function setLabel(string $label): self
    {
        $this->initialized['label'] = true;
        $this->label = $label;
        return $this;
    }
    /**
     * What the field does; null when its label says enough.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * What the field does; null when its label says enough.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * Whether the automation can't be activated without it.
     *
     * @return bool
     */
    public function getIsRequired(): bool
    {
        return $this->isRequired;
    }
    /**
     * Whether the automation can't be activated without it.
     *
     * @param bool $isRequired
     *
     * @return self
     */
    public function setIsRequired(bool $isRequired): self
    {
        $this->initialized['isRequired'] = true;
        $this->isRequired = $isRequired;
        return $this;
    }
    /**
     * What kind of slot it is, as flow logic has them (`operand`, `conditions`, `text-parts`, `name-values`…), or `host` for one of automations' own.
     *
     * @return string
     */
    public function getSlot(): string
    {
        return $this->slot;
    }
    /**
     * What kind of slot it is, as flow logic has them (`operand`, `conditions`, `text-parts`, `name-values`…), or `host` for one of automations' own.
     *
     * @param string $slot
     *
     * @return self
     */
    public function setSlot(string $slot): self
    {
        $this->initialized['slot'] = true;
        $this->slot = $slot;
        return $this;
    }
    /**
     * For a `host` slot, its kind, such as `duration` or `event-name`; null otherwise.
     *
     * @return string|null
     */
    public function getHostSlot(): ?string
    {
        return $this->hostSlot;
    }
    /**
     * For a `host` slot, its kind, such as `duration` or `event-name`; null otherwise.
     *
     * @param string|null $hostSlot
     *
     * @return self
     */
    public function setHostSlot(?string $hostSlot): self
    {
        $this->initialized['hostSlot'] = true;
        $this->hostSlot = $hostSlot;
        return $this;
    }
    /**
     * What the field takes, in words.
     *
     * @return string
     */
    public function getTakes(): string
    {
        return $this->takes;
    }
    /**
     * What the field takes, in words.
     *
     * @param string $takes
     *
     * @return self
     */
    public function setTakes(string $takes): self
    {
        $this->initialized['takes'] = true;
        $this->takes = $takes;
        return $this;
    }
}