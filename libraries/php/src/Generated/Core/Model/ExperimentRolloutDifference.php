<?php

namespace Voidhash\Generated\Core\Model;

class ExperimentRolloutDifference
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
     * The flow shown there, `pw_...`.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The environment: `production`, or `test`, which a test key reads. Test follows production until a location is given a test showing of its own.
     *
     * @var string
     */
    protected $environment;
    /**
     * The number of the build the winning arm ran in the experiment.
     *
     * @var int
     */
    protected $testedBuildNumber;
    /**
     * The number of the build the location went on to show: the flow's deployed build.
     *
     * @var int
     */
    protected $shownBuildNumber;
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
     * The flow shown there, `pw_...`.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The flow shown there, `pw_...`.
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
     * The environment: `production`, or `test`, which a test key reads. Test follows production until a location is given a test showing of its own.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * The environment: `production`, or `test`, which a test key reads. Test follows production until a location is given a test showing of its own.
     *
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * The number of the build the winning arm ran in the experiment.
     *
     * @return int
     */
    public function getTestedBuildNumber(): int
    {
        return $this->testedBuildNumber;
    }
    /**
     * The number of the build the winning arm ran in the experiment.
     *
     * @param int $testedBuildNumber
     *
     * @return self
     */
    public function setTestedBuildNumber(int $testedBuildNumber): self
    {
        $this->initialized['testedBuildNumber'] = true;
        $this->testedBuildNumber = $testedBuildNumber;
        return $this;
    }
    /**
     * The number of the build the location went on to show: the flow's deployed build.
     *
     * @return int
     */
    public function getShownBuildNumber(): int
    {
        return $this->shownBuildNumber;
    }
    /**
     * The number of the build the location went on to show: the flow's deployed build.
     *
     * @param int $shownBuildNumber
     *
     * @return self
     */
    public function setShownBuildNumber(int $shownBuildNumber): self
    {
        $this->initialized['shownBuildNumber'] = true;
        $this->shownBuildNumber = $shownBuildNumber;
        return $this;
    }
}