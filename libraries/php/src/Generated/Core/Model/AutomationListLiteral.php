<?php

namespace Voidhash\Generated\Core\Model;

class AutomationListLiteral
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
     * @var list<string>
     */
    protected $value;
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
     * @return list<string>
     */
    public function getValue(): array
    {
        return $this->value;
    }
    /**
     * @param list<string> $value
     *
     * @return self
     */
    public function setValue(array $value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
}