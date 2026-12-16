<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostBody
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
     * First UTC receipt day, YYYY-MM-DD, inclusive.
     *
     * @var string
     */
    protected $from;
    /**
     * Last UTC receipt day, YYYY-MM-DD, inclusive, at most 90 days in total.
     *
     * @var string
     */
    protected $to;
    /**
     * First UTC receipt day, YYYY-MM-DD, inclusive.
     *
     * @return string
     */
    public function getFrom(): string
    {
        return $this->from;
    }
    /**
     * First UTC receipt day, YYYY-MM-DD, inclusive.
     *
     * @param string $from
     *
     * @return self
     */
    public function setFrom(string $from): self
    {
        $this->initialized['from'] = true;
        $this->from = $from;
        return $this;
    }
    /**
     * Last UTC receipt day, YYYY-MM-DD, inclusive, at most 90 days in total.
     *
     * @return string
     */
    public function getTo(): string
    {
        return $this->to;
    }
    /**
     * Last UTC receipt day, YYYY-MM-DD, inclusive, at most 90 days in total.
     *
     * @param string $to
     *
     * @return self
     */
    public function setTo(string $to): self
    {
        $this->initialized['to'] = true;
        $this->to = $to;
        return $this;
    }
}