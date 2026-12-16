<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200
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
     * Counts grouped by day, framework, network, source, window, conversion type and values.
     *
     * @var list<ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem>
     */
    protected $data;
    /**
     * Counts grouped by day, framework, network, source, window, conversion type and values.
     *
     * @return list<ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem>
     */
    public function getData(): array
    {
        return $this->data;
    }
    /**
     * Counts grouped by day, framework, network, source, window, conversion type and values.
     *
     * @param list<ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem> $data
     *
     * @return self
     */
    public function setData(array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}