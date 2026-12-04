<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogResult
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
     * The result's key, which `field` names to read it.
     *
     * @var string
     */
    protected $key;
    /**
     * The result's name, as Studio shows it.
     *
     * @var string
     */
    protected $label;
    /**
     * The result's type, such as `string` or `event`.
     *
     * @var string
     */
    protected $type;
    /**
     * Whether only the loop's body reads it.
     *
     * @var bool
     */
    protected $isLoopVariable;
    /**
     * The result's key, which `field` names to read it.
     *
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }
    /**
     * The result's key, which `field` names to read it.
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
     * The result's name, as Studio shows it.
     *
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
    /**
     * The result's name, as Studio shows it.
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
     * The result's type, such as `string` or `event`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The result's type, such as `string` or `event`.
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
     * Whether only the loop's body reads it.
     *
     * @return bool
     */
    public function getIsLoopVariable(): bool
    {
        return $this->isLoopVariable;
    }
    /**
     * Whether only the loop's body reads it.
     *
     * @param bool $isLoopVariable
     *
     * @return self
     */
    public function setIsLoopVariable(bool $isLoopVariable): self
    {
        $this->initialized['isLoopVariable'] = true;
        $this->isLoopVariable = $isLoopVariable;
        return $this;
    }
}