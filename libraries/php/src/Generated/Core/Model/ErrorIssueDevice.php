<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssueDevice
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
     * The device or browser; empty when unknown.
     *
     * @var string
     */
    protected $name;
    /**
     * How often it happened there.
     *
     * @var int
     */
    protected $occurrences;
    /**
     * How many people had it there.
     *
     * @var int
     */
    protected $people;
    /**
     * The device or browser; empty when unknown.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The device or browser; empty when unknown.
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
     * How often it happened there.
     *
     * @return int
     */
    public function getOccurrences(): int
    {
        return $this->occurrences;
    }
    /**
     * How often it happened there.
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
    /**
     * How many people had it there.
     *
     * @return int
     */
    public function getPeople(): int
    {
        return $this->people;
    }
    /**
     * How many people had it there.
     *
     * @param int $people
     *
     * @return self
     */
    public function setPeople(int $people): self
    {
        $this->initialized['people'] = true;
        $this->people = $people;
        return $this;
    }
}