<?php

namespace Voidhash\Generated\Core\Model;

class SdkSetPushTopicBodyJsonEncoding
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
     * Whether the person wants the topic's pushes.
     *
     * @var bool
     */
    protected $isSubscribed;
    /**
     * When the person chose, as an ISO 8601 timestamp, for a choice reported later than it was made; the latest choice counts. A time ahead of the server's is taken as now, the default.
     *
     * @var string|null
     */
    protected $chosenAt;
    /**
     * Whether the person wants the topic's pushes.
     *
     * @return bool
     */
    public function getIsSubscribed(): bool
    {
        return $this->isSubscribed;
    }
    /**
     * Whether the person wants the topic's pushes.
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
    /**
     * When the person chose, as an ISO 8601 timestamp, for a choice reported later than it was made; the latest choice counts. A time ahead of the server's is taken as now, the default.
     *
     * @return string|null
     */
    public function getChosenAt(): ?string
    {
        return $this->chosenAt;
    }
    /**
     * When the person chose, as an ISO 8601 timestamp, for a choice reported later than it was made; the latest choice counts. A time ahead of the server's is taken as now, the default.
     *
     * @param string|null $chosenAt
     *
     * @return self
     */
    public function setChosenAt(?string $chosenAt): self
    {
        $this->initialized['chosenAt'] = true;
        $this->chosenAt = $chosenAt;
        return $this;
    }
}