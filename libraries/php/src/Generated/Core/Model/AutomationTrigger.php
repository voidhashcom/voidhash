<?php

namespace Voidhash\Generated\Core\Model;

class AutomationTrigger extends \ArrayObject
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
     * What starts a run: `event`, `person-signed-up`, `schedule` or `manual` (started through Studio, the API or an agent).
     *
     * @var string
     */
    protected $type;
    /**
     * What starts a run: `event`, `person-signed-up`, `schedule` or `manual` (started through Studio, the API or an agent).
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * What starts a run: `event`, `person-signed-up`, `schedule` or `manual` (started through Studio, the API or an agent).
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
}