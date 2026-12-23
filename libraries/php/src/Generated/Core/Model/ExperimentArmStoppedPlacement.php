<?php

namespace Voidhash\Generated\Core\Model;

class ExperimentArmStoppedPlacement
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
     * The flow the arm last showed there, `pw_...`.
     *
     * @var string
     */
    protected $flowId;
    /**
     * Each change to what the arm showed there while the experiment ran, oldest first, the last one to no flow.
     *
     * @var list<ExperimentArmBuildChange>
     */
    protected $buildChanges;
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
     * The flow the arm last showed there, `pw_...`.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The flow the arm last showed there, `pw_...`.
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
    /**
     * Each change to what the arm showed there while the experiment ran, oldest first, the last one to no flow.
     *
     * @return list<ExperimentArmBuildChange>
     */
    public function getBuildChanges(): array
    {
        return $this->buildChanges;
    }
    /**
     * Each change to what the arm showed there while the experiment ran, oldest first, the last one to no flow.
     *
     * @param list<ExperimentArmBuildChange> $buildChanges
     *
     * @return self
     */
    public function setBuildChanges(array $buildChanges): self
    {
        $this->initialized['buildChanges'] = true;
        $this->buildChanges = $buildChanges;
        return $this;
    }
}