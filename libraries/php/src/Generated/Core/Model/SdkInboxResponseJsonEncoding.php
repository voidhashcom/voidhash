<?php

namespace Voidhash\Generated\Core\Model;

class SdkInboxResponseJsonEncoding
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
     * The person's messages that are neither deleted nor expired, the newest first, at most 100.
     *
     * @var list<SdkInboxMessageJsonEncoding>
     */
    protected $messages;
    /**
     * The person's messages that are neither deleted nor expired, the newest first, at most 100.
     *
     * @return list<SdkInboxMessageJsonEncoding>
     */
    public function getMessages(): array
    {
        return $this->messages;
    }
    /**
     * The person's messages that are neither deleted nor expired, the newest first, at most 100.
     *
     * @param list<SdkInboxMessageJsonEncoding> $messages
     *
     * @return self
     */
    public function setMessages(array $messages): self
    {
        $this->initialized['messages'] = true;
        $this->messages = $messages;
        return $this;
    }
}