<?php

namespace Voidhash\Generated\Core\Model;

class AutomationTestResultJsonEncodingStepsItemAction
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
     * @var string
     */
    protected $type;
    /**
     * @var array<string, mixed>
     */
    protected $payload;
    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * @return array<string, mixed>
     */
    public function getPayload(): iterable
    {
        return $this->payload;
    }
    /**
     * @param array<string, mixed> $payload
     *
     * @return self
     */
    public function setPayload(iterable $payload): self
    {
        $this->initialized['payload'] = true;
        $this->payload = $payload;
        return $this;
    }
}