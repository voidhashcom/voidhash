<?php

namespace Voidhash\Generated\Core\Model;

class ExperimentPlacement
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
     * The location, `pw_loc_...`.
     *
     * @var string
     */
    protected $locationId;
    /**
     * The flow the arm shows there, `pw_...`; its deployed build is served.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The location, `pw_loc_...`.
     *
     * @return string
     */
    public function getLocationId(): string
    {
        return $this->locationId;
    }
    /**
     * The location, `pw_loc_...`.
     *
     * @param string $locationId
     *
     * @return self
     */
    public function setLocationId(string $locationId): self
    {
        $this->initialized['locationId'] = true;
        $this->locationId = $locationId;
        return $this;
    }
    /**
     * The flow the arm shows there, `pw_...`; its deployed build is served.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The flow the arm shows there, `pw_...`; its deployed build is served.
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