<?php

namespace Voidhash\Generated\Core\Model;

class AttributionSettingsConversionValues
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
     * Whether iOS should update Apple's conversion values. Off by default.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * Up to 100 conversion rules. Only increases take effect.
     *
     * @var list<AttributionConversionRule>
     */
    protected $rules;
    /**
     * Whether iOS should update Apple's conversion values. Off by default.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether iOS should update Apple's conversion values. Off by default.
     *
     * @param bool $isEnabled
     *
     * @return self
     */
    public function setIsEnabled(bool $isEnabled): self
    {
        $this->initialized['isEnabled'] = true;
        $this->isEnabled = $isEnabled;
        return $this;
    }
    /**
     * Up to 100 conversion rules. Only increases take effect.
     *
     * @return list<AttributionConversionRule>
     */
    public function getRules(): array
    {
        return $this->rules;
    }
    /**
     * Up to 100 conversion rules. Only increases take effect.
     *
     * @param list<AttributionConversionRule> $rules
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