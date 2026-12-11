<?php

namespace Voidhash\Generated\Core\Model;

class NotificationChannelPreferenceJsonEncoding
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
     * `email`, or `desktop`: a system notification from the Voidhash desktop app or an open browser tab, shown while the person is in another tab or app.
     *
     * @var string
     */
    protected $channel;
    /**
     * Whether it is on: for a whole channel, the switch; for an event's channel, the person's choice, kept while the whole channel is off.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * `email`, or `desktop`: a system notification from the Voidhash desktop app or an open browser tab, shown while the person is in another tab or app.
     *
     * @return string
     */
    public function getChannel(): string
    {
        return $this->channel;
    }
    /**
     * `email`, or `desktop`: a system notification from the Voidhash desktop app or an open browser tab, shown while the person is in another tab or app.
     *
     * @param string $channel
     *
     * @return self
     */
    public function setChannel(string $channel): self
    {
        $this->initialized['channel'] = true;
        $this->channel = $channel;
        return $this;
    }
    /**
     * Whether it is on: for a whole channel, the switch; for an event's channel, the person's choice, kept while the whole channel is off.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether it is on: for a whole channel, the switch; for an event's channel, the person's choice, kept while the whole channel is off.
     *
     * @param bool $isEnabled
     *
     * @return self
     */
    public function setIsEnabled(bool $isEnabled): self
    {
        $this->initialized['isEnabled'] = true;
        $this->isEnabled = $isEnabled;
        return $this;
    }
}