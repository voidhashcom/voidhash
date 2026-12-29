<?php

namespace Voidhash\Generated\Core\Model;

class AdMeasurementScope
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
     * The scope's id, beginning with admscope_.
     *
     * @var string
     */
    protected $id;
    /**
     * The project it belongs to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * Its name, unique in the project.
     *
     * @var string
     */
    protected $name;
    /**
     * Filters in use. An empty list does not filter.
     *
     * @var AdMeasurementFilters
     */
    protected $filters;
    /**
     * ISO 8601 time it was created.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * ISO 8601 time it last changed.
     *
     * @var string
     */
    protected $updatedAt;
    /**
     * The scope's id, beginning with admscope_.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The scope's id, beginning with admscope_.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The project it belongs to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project it belongs to.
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
     * Its name, unique in the project.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Its name, unique in the project.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * Filters in use. An empty list does not filter.
     *
     * @return AdMeasurementFilters
     */
    public function getFilters(): AdMeasurementFilters
    {
        return $this->filters;
    }
    /**
     * Filters in use. An empty list does not filter.
     *
     * @param AdMeasurementFilters $filters
     *
     * @return self
     */
    public function setFilters(AdMeasurementFilters $filters): self
    {
        $this->initialized['filters'] = true;
        $this->filters = $filters;
        return $this;
    }
    /**
     * ISO 8601 time it was created.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * ISO 8601 time it was created.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * ISO 8601 time it last changed.
     *
     * @return string
     */
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    /**
     * ISO 8601 time it last changed.
     *
     * @param string $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(string $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
}