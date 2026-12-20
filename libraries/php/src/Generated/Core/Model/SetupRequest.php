<?php

namespace Voidhash\Generated\Core\Model;

class SetupRequest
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
     * Setup result that needs help.
     *
     * @var string
     */
    protected $stepId;
    /**
     * Current step revision from the app's setup.
     *
     * @var string
     */
    protected $revision;
    /**
     * Team owner or administrator to ask.
     *
     * @var string
     */
    protected $userId;
    /**
     * Setup result that needs help.
     *
     * @return string
     */
    public function getStepId(): string
    {
        return $this->stepId;
    }
    /**
     * Setup result that needs help.
     *
     * @param string $stepId
     *
     * @return self
     */
    public function setStepId(string $stepId): self
    {
        $this->initialized['stepId'] = true;
        $this->stepId = $stepId;
        return $this;
    }
    /**
     * Current step revision from the app's setup.
     *
     * @return string
     */
    public function getRevision(): string
    {
        return $this->revision;
    }
    /**
     * Current step revision from the app's setup.
     *
     * @param string $revision
     *
     * @return self
     */
    public function setRevision(string $revision): self
    {
        $this->initialized['revision'] = true;
        $this->revision = $revision;
        return $this;
    }
    /**
     * Team owner or administrator to ask.
     *
     * @return string
     */
    public function getUserId(): string
    {
        return $this->userId;
    }
    /**
     * Team owner or administrator to ask.
     *
     * @param string $userId
     *
     * @return self
     */
    public function setUserId(string $userId): self
    {
        $this->initialized['userId'] = true;
        $this->userId = $userId;
        return $this;
    }
}