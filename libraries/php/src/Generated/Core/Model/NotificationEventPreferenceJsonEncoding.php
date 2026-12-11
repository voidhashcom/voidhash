<?php

namespace Voidhash\Generated\Core\Model;

class NotificationEventPreferenceJsonEncoding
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
     * Something that happens to the person: `agent_asks` (an agent needs their answer or approval), `chat_finished` (a chat they started finishes), `mentioned` (someone mentions them on a comment or board task), `run_stopped` (an agent's run they started stopped before finishing, such as when the team's credits ran out; it always reaches their inbox too).
     *
     * @var string
     */
    protected $event;
    /**
     * The channels the event is sent on, each with the person's choice, which is kept while that channel is off as a whole; a channel left out is not offered for the event.
     *
     * @var list<NotificationChannelPreferenceJsonEncoding>
     */
    protected $channels;
    /**
     * Something that happens to the person: `agent_asks` (an agent needs their answer or approval), `chat_finished` (a chat they started finishes), `mentioned` (someone mentions them on a comment or board task), `run_stopped` (an agent's run they started stopped before finishing, such as when the team's credits ran out; it always reaches their inbox too).
     *
     * @return string
     */
    public function getEvent(): string
    {
        return $this->event;
    }
    /**
     * Something that happens to the person: `agent_asks` (an agent needs their answer or approval), `chat_finished` (a chat they started finishes), `mentioned` (someone mentions them on a comment or board task), `run_stopped` (an agent's run they started stopped before finishing, such as when the team's credits ran out; it always reaches their inbox too).
     *
     * @param string $event
     *
     * @return self
     */
    public function setEvent(string $event): self
    {
        $this->initialized['event'] = true;
        $this->event = $event;
        return $this;
    }
    /**
     * The channels the event is sent on, each with the person's choice, which is kept while that channel is off as a whole; a channel left out is not offered for the event.
     *
     * @return list<NotificationChannelPreferenceJsonEncoding>
     */
    public function getChannels(): array
    {
        return $this->channels;
    }
    /**
     * The channels the event is sent on, each with the person's choice, which is kept while that channel is off as a whole; a channel left out is not offered for the event.
     *
     * @param list<NotificationChannelPreferenceJsonEncoding> $channels
     *
     * @return self
     */
    public function setChannels(array $channels): self
    {
        $this->initialized['channels'] = true;
        $this->channels = $channels;
        return $this;
    }
}