<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingFunctionsItemArgsItem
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
     * @var string
     */
    protected $key;
    /**
     * @var string
     */
    protected $label;
    /**
     * The types an operand argument takes; empty for a choice.
     *
     * @var list<string>
     */
    protected $accepts;
    /**
     * A choice argument's options; empty for an operand.
     *
     * @var list<string>
     */
    protected $options;
    /**
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }
    /**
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
     * The types an operand argument takes; empty for a choice.
     *
     * @return list<string>
     */
    public function getAccepts(): array
    {
        return $this->accepts;
    }
    /**
     * The types an operand argument takes; empty for a choice.
     *
     * @param list<string> $accepts
     *
     * @return self
     */
    public function setAccepts(array $accepts): self
    {
        $this->initialized['accepts'] = true;
        $this->accepts = $accepts;
        return $this;
    }
    /**
     * A choice argument's options; empty for an operand.
     *
     * @return list<string>
     */
    public function getOptions(): array
    {
        return $this->options;
    }
    /**
     * A choice argument's options; empty for an operand.
     *
     * @param list<string> $options
     *
     * @return self
     */
    public function setOptions(array $options): self
    {
        $this->initialized['options'] = true;
        $this->options = $options;
        return $this;
    }
}