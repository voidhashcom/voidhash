<?php

namespace Voidhash\Generated\Core\Model;

class PushNotificationQuietHours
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
     * When they start, as a 24-hour time.
     *
     * @var string
     */
    protected $start;
    /**
     * When they end, as a 24-hour time; the next morning when it is earlier than `start`. They last at most 20 hours.
     *
     * @var string
     */
    protected $end;
    /**
     * When they start, as a 24-hour time.
     *
     * @return string
     */
    public function getStart(): string
    {
        return $this->start;
    }
    /**
     * When they start, as a 24-hour time.
     *
     * @param string $start
     *
     * @return self
     */
    public function setStart(string $start): self
    {
        $this->initialized['start'] = true;
        $this->start = $start;
        return $this;
    }
    /**
     * When they end, as a 24-hour time; the next morning when it is earlier than `start`. They last at most 20 hours.
     *
     * @return string
     */
    public function getEnd(): string
    {
        return $this->end;
    }
    /**
     * When they end, as a 24-hour time; the next morning when it is earlier than `start`. They last at most 20 hours.
     *
     * @param string $end
     *
     * @return self
     */
    public function setEnd(string $end): self
    {
        $this->initialized['end'] = true;
        $this->end = $end;
        return $this;
    }
}