<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssueDay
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
     * The day, in UTC.
     *
     * @var string
     */
    protected $date;
    /**
     * How often it happened that day.
     *
     * @var int
     */
    protected $occurrences;
    /**
     * The day, in UTC.
     *
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * The day, in UTC.
     *
     * @param string $date
     *
     * @return self
     */
    public function setDate(string $date): self
    {
        $this->initialized['date'] = true;
        $this->date = $date;
        return $this;
    }
    /**
     * How often it happened that day.
     *
     * @return int
     */
    public function getOccurrences(): int
    {
        return $this->occurrences;
    }
    /**
     * How often it happened that day.
     *
     * @param int $occurrences
     *
     * @return self
     */
    public function setOccurrences(int $occurrences): self
    {
        $this->initialized['occurrences'] = true;
        $this->occurrences = $occurrences;
        return $this;
    }
}