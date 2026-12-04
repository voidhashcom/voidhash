<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingStepsItem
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
     * The step's type.
     *
     * @var string
     */
    protected $type;
    /**
     * @var string
     */
    protected $label;
    /**
     * How the step reads, with `{field}` slots.
     *
     * @var string
     */
    protected $sentence;
    /**
     * @var string
     */
    protected $description;
    /**
     * Whether it is a loop: `body` per round, then `done`.
     *
     * @var bool
     */
    protected $isLoop;
    /**
     * @var list<AutomationCatalogField>
     */
    protected $fields;
    /**
     * The exits the step always has.
     *
     * @var list<AutomationCatalogExit>
     */
    protected $exits;
    /**
     * The field whose items are the step's exits, by key (a split's `branches`, a flag's `variants`, an A/B test's `arms`); null when its exits are fixed.
     *
     * @var string|null
     */
    protected $exitsFrom;
    /**
     * @var list<AutomationCatalogResult>
     */
    protected $results;
    /**
     * The step's type.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The step's type.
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
     * How the step reads, with `{field}` slots.
     *
     * @return string
     */
    public function getSentence(): string
    {
        return $this->sentence;
    }
    /**
     * How the step reads, with `{field}` slots.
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
     * Whether it is a loop: `body` per round, then `done`.
     *
     * @return bool
     */
    public function getIsLoop(): bool
    {
        return $this->isLoop;
    }
    /**
     * Whether it is a loop: `body` per round, then `done`.
     *
     * @param bool $isLoop
     *
     * @return self
     */
    public function setIsLoop(bool $isLoop): self
    {
        $this->initialized['isLoop'] = true;
        $this->isLoop = $isLoop;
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
    /**
     * The exits the step always has.
     *
     * @return list<AutomationCatalogExit>
     */
    public function getExits(): array
    {
        return $this->exits;
    }
    /**
     * The exits the step always has.
     *
     * @param list<AutomationCatalogExit> $exits
     *
     * @return self
     */
    public function setExits(array $exits): self
    {
        $this->initialized['exits'] = true;
        $this->exits = $exits;
        return $this;
    }
    /**
     * The field whose items are the step's exits, by key (a split's `branches`, a flag's `variants`, an A/B test's `arms`); null when its exits are fixed.
     *
     * @return string|null
     */
    public function getExitsFrom(): ?string
    {
        return $this->exitsFrom;
    }
    /**
     * The field whose items are the step's exits, by key (a split's `branches`, a flag's `variants`, an A/B test's `arms`); null when its exits are fixed.
     *
     * @param string|null $exitsFrom
     *
     * @return self
     */
    public function setExitsFrom(?string $exitsFrom): self
    {
        $this->initialized['exitsFrom'] = true;
        $this->exitsFrom = $exitsFrom;
        return $this;
    }
    /**
     * @return list<AutomationCatalogResult>
     */
    public function getResults(): array
    {
        return $this->results;
    }
    /**
     * @param list<AutomationCatalogResult> $results
     *
     * @return self
     */
    public function setResults(array $results): self
    {
        $this->initialized['results'] = true;
        $this->results = $results;
        return $this;
    }
}