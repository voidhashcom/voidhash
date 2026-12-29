<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportScope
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
     * The saved scope, or null.
     *
     * @var string|null
     */
    protected $id;
    /**
     * Its name, or null.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Filters in use. An empty list does not filter.
     *
     * @var AdMeasurementFilters
     */
    protected $filters;
    /**
     * whole_account without filters on ads, matched, mixed when a campaign also promotes something else, or unknown when some ads' property is not known.
     *
     * @var string
     */
    protected $status;
    /**
     * The saved scope, or null.
     *
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * The saved scope, or null.
     *
     * @param string|null $id
     *
     * @return self
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * Its name, or null.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Its name, or null.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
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
     * whole_account without filters on ads, matched, mixed when a campaign also promotes something else, or unknown when some ads' property is not known.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * whole_account without filters on ads, matched, mixed when a campaign also promotes something else, or unknown when some ads' property is not known.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
}