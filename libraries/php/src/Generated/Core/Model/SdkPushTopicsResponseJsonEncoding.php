<?php

namespace Voidhash\Generated\Core\Model;

class SdkPushTopicsResponseJsonEncoding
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
     * The topics to offer, in the order they were created.
     *
     * @var list<SdkPushTopicJsonEncoding>
     */
    protected $topics;
    /**
     * The topics to offer, in the order they were created.
     *
     * @return list<SdkPushTopicJsonEncoding>
     */
    public function getTopics(): array
    {
        return $this->topics;
    }
    /**
     * The topics to offer, in the order they were created.
     *
     * @param list<SdkPushTopicJsonEncoding> $topics
     *
     * @return self
     */
    public function setTopics(array $topics): self
    {
        $this->initialized['topics'] = true;
        $this->topics = $topics;
        return $this;
    }
}