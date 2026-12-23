<?php

namespace Voidhash\Generated\Core\Model;

class PutLocationPinBodyJsonEncoding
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
     * The flow to show the end user, `pw_...`; it must have a deployed build.
     *
     * @var string
     */
    protected $flowId;
    /**
     * Why the pin exists, such as who is checking what, up to 255 characters. Omitted or null, the pin has no note.
     *
     * @var string|null
     */
    protected $note;
    /**
     * The flow to show the end user, `pw_...`; it must have a deployed build.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The flow to show the end user, `pw_...`; it must have a deployed build.
     *
     * @param string $flowId
     *
     * @return self
     */
    public function setFlowId(string $flowId): self
    {
        $this->initialized['flowId'] = true;
        $this->flowId = $flowId;
        return $this;
    }
    /**
     * Why the pin exists, such as who is checking what, up to 255 characters. Omitted or null, the pin has no note.
     *
     * @return string|null
     */
    public function getNote(): ?string
    {
        return $this->note;
    }
    /**
     * Why the pin exists, such as who is checking what, up to 255 characters. Omitted or null, the pin has no note.
     *
     * @param string|null $note
     *
     * @return self
     */
    public function setNote(?string $note): self
    {
        $this->initialized['note'] = true;
        $this->note = $note;
        return $this;
    }
}