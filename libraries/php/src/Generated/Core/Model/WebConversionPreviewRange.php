<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionPreviewRange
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
     * ISO 8601 start.
     *
     * @var string
     */
    protected $start;
    /**
     * ISO 8601 end.
     *
     * @var string
     */
    protected $end;
    /**
     * ISO 8601 start.
     *
     * @return string
     */
    public function getStart(): string
    {
        return $this->start;
    }
    /**
     * ISO 8601 start.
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
     * ISO 8601 end.
     *
     * @return string
     */
    public function getEnd(): string
    {
        return $this->end;
    }
    /**
     * ISO 8601 end.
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