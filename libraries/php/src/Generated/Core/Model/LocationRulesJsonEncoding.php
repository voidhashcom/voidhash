<?php

namespace Voidhash\Generated\Core\Model;

class LocationRulesJsonEncoding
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
     * The environment's rules, in the order they are read.
     *
     * @var list<LocationRuleJsonEncoding>
     */
    protected $rules;
    /**
     * The environment's rules, in the order they are read.
     *
     * @return list<LocationRuleJsonEncoding>
     */
    public function getRules(): array
    {
        return $this->rules;
    }
    /**
     * The environment's rules, in the order they are read.
     *
     * @param list<LocationRuleJsonEncoding> $rules
     *
     * @return self
     */
    public function setRules(array $rules): self
    {
        $this->initialized['rules'] = true;
        $this->rules = $rules;
        return $this;
    }
}