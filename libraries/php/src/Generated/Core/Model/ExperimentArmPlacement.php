<?php

namespace Voidhash\Generated\Core\Model;

class ExperimentArmPlacement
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
     * The build the arm shows in each environment. Once the experiment starts, each arm keeps the flow's build deployed then in each environment; deploying the flow later changes what it shows everywhere else, not the arm.
     *
     * @var ExperimentArmPlacementBuilds
     */
    protected $builds;
    /**
     * Each change to what the arm shows at this location while the experiment ran, oldest first: a build deployed to it (`experiments.deployVariant`), or, while it was paused, another flow given to it. Results count everyone in the arm across them.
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
    /**
     * The build the arm shows in each environment. Once the experiment starts, each arm keeps the flow's build deployed then in each environment; deploying the flow later changes what it shows everywhere else, not the arm.
     *
     * @return ExperimentArmPlacementBuilds
     */
    public function getBuilds(): ExperimentArmPlacementBuilds
    {
        return $this->builds;
    }
    /**
     * The build the arm shows in each environment. Once the experiment starts, each arm keeps the flow's build deployed then in each environment; deploying the flow later changes what it shows everywhere else, not the arm.
     *
     * @param ExperimentArmPlacementBuilds $builds
     *
     * @return self
     */
    public function setBuilds(ExperimentArmPlacementBuilds $builds): self
    {
        $this->initialized['builds'] = true;
        $this->builds = $builds;
        return $this;
    }
    /**
     * Each change to what the arm shows at this location while the experiment ran, oldest first: a build deployed to it (`experiments.deployVariant`), or, while it was paused, another flow given to it. Results count everyone in the arm across them.
     *
     * @return list<ExperimentArmBuildChange>
     */
    public function getBuildChanges(): array
    {
        return $this->buildChanges;
    }
    /**
     * Each change to what the arm shows at this location while the experiment ran, oldest first: a build deployed to it (`experiments.deployVariant`), or, while it was paused, another flow given to it. Results count everyone in the arm across them.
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