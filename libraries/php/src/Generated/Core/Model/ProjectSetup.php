<?php

namespace Voidhash\Generated\Core\Model;

class ProjectSetup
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
     * Version of the setup instructions.
     *
     * @var int
     */
    protected $version;
    /**
     * App whose records were checked.
     *
     * @var string
     */
    protected $projectId;
    /**
     * Visible results in task order.
     *
     * @var list<SetupStep>
     */
    protected $steps;
    /**
     * Version of the setup instructions.
     *
     * @return int
     */
    public function getVersion(): int
    {
        return $this->version;
    }
    /**
     * Version of the setup instructions.
     *
     * @param int $version
     *
     * @return self
     */
    public function setVersion(int $version): self
    {
        $this->initialized['version'] = true;
        $this->version = $version;
        return $this;
    }
    /**
     * App whose records were checked.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * App whose records were checked.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
    /**
     * Visible results in task order.
     *
     * @return list<SetupStep>
     */
    public function getSteps(): array
    {
        return $this->steps;
    }
    /**
     * Visible results in task order.
     *
     * @param list<SetupStep> $steps
     *
     * @return self
     */
    public function setSteps(array $steps): self
    {
        $this->initialized['steps'] = true;
        $this->steps = $steps;
        return $this;
    }
}