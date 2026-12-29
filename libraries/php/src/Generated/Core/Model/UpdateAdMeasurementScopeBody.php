<?php

namespace Voidhash\Generated\Core\Model;

class UpdateAdMeasurementScopeBody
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
     * Its name, up to 100 characters and unique in the project.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Which ads and revenue to compare. A website ad has to match the Pixels and the hosts given, an app ad the apps.
     *
     * @var AdMeasurementFiltersInput
     */
    protected $filters;
    /**
     * Its name, up to 100 characters and unique in the project.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Its name, up to 100 characters and unique in the project.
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
     * Which ads and revenue to compare. A website ad has to match the Pixels and the hosts given, an app ad the apps.
     *
     * @return AdMeasurementFiltersInput
     */
    public function getFilters(): AdMeasurementFiltersInput
    {
        return $this->filters;
    }
    /**
     * Which ads and revenue to compare. A website ad has to match the Pixels and the hosts given, an app ad the apps.
     *
     * @param AdMeasurementFiltersInput $filters
     *
     * @return self
     */
    public function setFilters(AdMeasurementFiltersInput $filters): self
    {
        $this->initialized['filters'] = true;
        $this->filters = $filters;
        return $this;
    }
}