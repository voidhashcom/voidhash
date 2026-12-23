<?php

namespace Voidhash\Generated\Core\Model;

class SchemaEventsJsonEncoding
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
     * The events received in the last 90 days, by name, at most 500: the most sent ones. Voidhash's own, whose names start with `$`, are left out.
     *
     * @var list<SchemaEventJsonEncoding>
     */
    protected $events;
    /**
     * Whether the project sent more than 500 different events, so some are left out.
     *
     * @var bool
     */
    protected $hasMoreEvents;
    /**
     * The events received in the last 90 days, by name, at most 500: the most sent ones. Voidhash's own, whose names start with `$`, are left out.
     *
     * @return list<SchemaEventJsonEncoding>
     */
    public function getEvents(): array
    {
        return $this->events;
    }
    /**
     * The events received in the last 90 days, by name, at most 500: the most sent ones. Voidhash's own, whose names start with `$`, are left out.
     *
     * @param list<SchemaEventJsonEncoding> $events
     *
     * @return self
     */
    public function setEvents(array $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
    /**
     * Whether the project sent more than 500 different events, so some are left out.
     *
     * @return bool
     */
    public function getHasMoreEvents(): bool
    {
        return $this->hasMoreEvents;
    }
    /**
     * Whether the project sent more than 500 different events, so some are left out.
     *
     * @param bool $hasMoreEvents
     *
     * @return self
     */
    public function setHasMoreEvents(bool $hasMoreEvents): self
    {
        $this->initialized['hasMoreEvents'] = true;
        $this->hasMoreEvents = $hasMoreEvents;
        return $this;
    }
}