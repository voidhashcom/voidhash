<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingOperatorsItem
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
    protected $operator;
    /**
     * @var string
     */
    protected $label;
    /**
     * @var bool
     */
    protected $hasRight;
    /**
     * @var list<string>
     */
    protected $accepts;
    /**
     * @return string
     */
    public function getOperator(): string
    {
        return $this->operator;
    }
    /**
     * @param string $operator
     *
     * @return self
     */
    public function setOperator(string $operator): self
    {
        $this->initialized['operator'] = true;
        $this->operator = $operator;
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
     * @return bool
     */
    public function getHasRight(): bool
    {
        return $this->hasRight;
    }
    /**
     * @param bool $hasRight
     *
     * @return self
     */
    public function setHasRight(bool $hasRight): self
    {
        $this->initialized['hasRight'] = true;
        $this->hasRight = $hasRight;
        return $this;
    }
    /**
     * @return list<string>
     */
    public function getAccepts(): array
    {
        return $this->accepts;
    }
    /**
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
}