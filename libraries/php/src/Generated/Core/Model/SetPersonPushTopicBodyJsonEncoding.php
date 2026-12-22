<?php

namespace Voidhash\Generated\Core\Model;

class SetPersonPushTopicBodyJsonEncoding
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
     * Whether the person gets the topic's pushes.
     *
     * @var bool
     */
    protected $isSubscribed;
    /**
     * Whether the person gets the topic's pushes.
     *
     * @return bool
     */
    public function getIsSubscribed(): bool
    {
        return $this->isSubscribed;
    }
    /**
     * Whether the person gets the topic's pushes.
     *
     * @param bool $isSubscribed
     *
     * @return self
     */
    public function setIsSubscribed(bool $isSubscribed): self
    {
        $this->initialized['isSubscribed'] = true;
        $this->isSubscribed = $isSubscribed;
        return $this;
    }
}