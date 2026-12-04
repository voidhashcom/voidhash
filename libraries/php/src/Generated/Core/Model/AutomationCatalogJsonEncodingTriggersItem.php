<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingTriggersItem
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
     * The trigger's type, `trigger.type`.
     *
     * @var string
     */
    protected $type;
    /**
     * @var string
     */
    protected $label;
    /**
     * How it reads: "Runs when …", with `{field}` slots.
     *
     * @var string
     */
    protected $sentence;
    /**
     * @var string
     */
    protected $description;
    /**
     * Whether runs it starts have an event, which steps read as `event`.
     *
     * @var bool
     */
    protected $hasEvent;
    /**
     * @var list<AutomationCatalogField>
     */
    protected $fields;
    /**
     * The trigger's type, `trigger.type`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The trigger's type, `trigger.type`.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
    /**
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
     * How it reads: "Runs when …", with `{field}` slots.
     *
     * @return string
     */
    public function getSentence(): string
    {
        return $this->sentence;
    }
    /**
     * How it reads: "Runs when …", with `{field}` slots.
     *
     * @param string $sentence
     *
     * @return self
     */
    public function setSentence(string $sentence): self
    {
        $this->initialized['sentence'] = true;
        $this->sentence = $sentence;
        return $this;
    }
    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * Whether runs it starts have an event, which steps read as `event`.
     *
     * @return bool
     */
    public function getHasEvent(): bool
    {
        return $this->hasEvent;
    }
    /**
     * Whether runs it starts have an event, which steps read as `event`.
     *
     * @param bool $hasEvent
     *
     * @return self
     */
    public function setHasEvent(bool $hasEvent): self
    {
        $this->initialized['hasEvent'] = true;
        $this->hasEvent = $hasEvent;
        return $this;
    }
    /**
     * @return list<AutomationCatalogField>
     */
    public function getFields(): array
    {
        return $this->fields;
    }
    /**
     * @param list<AutomationCatalogField> $fields
     *
     * @return self
     */
    public function setFields(array $fields): self
    {
        $this->initialized['fields'] = true;
        $this->fields = $fields;
        return $this;
    }
}