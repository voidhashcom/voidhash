<?php

namespace Voidhash\Generated\Core\Model;

class AutomationBooleanLiteral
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
     * @var bool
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
     * @return bool
     */
    public function getValue(): bool
    {
        return $this->value;
    }
    /**
     * @param bool $value
     *
     * @return self
     */
    public function setValue(bool $value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
}