<?php

namespace Voidhash\Generated\Core\Model;

class SetLocationShowingBodyJsonEncoding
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
     * The flow to show, `pw_...`; it must have a deployed build.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The flow to show, `pw_...`; it must have a deployed build.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The flow to show, `pw_...`; it must have a deployed build.
     *
     * @param string $flowId
     *
     * @return self
     */
    public function setFlowId(string $flowId): self
    {
        $this->initialized['flowId'] = true;
        $this->flowId = $flowId;
        return $this;
    }
}