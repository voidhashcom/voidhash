<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionDestinationEventsItem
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
     * The kind of payment.
     *
     * @var string
     */
    protected $kind;
    /**
     * The event name it is sent under. A browser Pixel must use the same one.
     *
     * @var string
     */
    protected $name;
    /**
     * The kind of payment.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * The kind of payment.
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * The event name it is sent under. A browser Pixel must use the same one.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The event name it is sent under. A browser Pixel must use the same one.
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
}