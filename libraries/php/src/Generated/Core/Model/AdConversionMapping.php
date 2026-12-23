<?php

namespace Voidhash\Generated\Core\Model;

class AdConversionMapping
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
     * The mapping's id, beginning with acmap_.
     *
     * @var string
     */
    protected $id;
    /**
     * The project that owns the mapping.
     *
     * @var string
     */
    protected $projectId;
    /**
     * The exact name of an event your app or server captures, up to 200 characters. Events beginning with $ can't be mapped.
     *
     * @var string
     */
    protected $event;
    /**
     * The ad network to send it to: meta, google or tiktok.
     *
     * @var string
     */
    protected $network;
    /**
     * The network's name for the event, such as CompleteRegistration for Meta, or a name of your own with 2 to 50 letters, digits, spaces, hyphens or underscores (64 for Google). Names that installs and store purchases are sent under are refused.
     *
     * @var string
     */
    protected $sendAs;
    /**
     * The event property that holds its value, a number in major units such as 4.99, or null to send no value. An event without a usable value is not sent.
     *
     * @var string|null
     */
    protected $valueProperty;
    /**
     * The ISO 4217 currency of every event's value, such as USD, or null when currencyProperty names it or no value is sent.
     *
     * @var string|null
     */
    protected $currency;
    /**
     * The event property that holds the value's ISO 4217 currency, or null when currency sets it or no value is sent.
     *
     * @var string|null
     */
    protected $currencyProperty;
    /**
     * Whether to send new events. Turning a mapping on starts from now, and earlier events are never sent.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * ISO 8601 time the mapping was last turned on, or null while it is off. Events from before it are not sent.
     *
     * @var string|null
     */
    protected $enabledAt;
    /**
     * The app platforms, ios or android, whose conversion destination for this network is enabled. Nothing is sent while it is empty.
     *
     * @var list<string>
     */
    protected $activePlatforms;
    /**
     * The last seven days' events by status: a destination's statuses, and skipped for events that were never due to be sent.
     *
     * @var array<string, int>
     */
    protected $countsByStatus;
    /**
     * The last seven days' events that were not sent, by reason, such as no_ad_data_sharing, value_missing or daily_limit.
     *
     * @var array<string, int>
     */
    protected $countsByReason;
    /**
     * ISO 8601 creation time.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * ISO 8601 time of the last change.
     *
     * @var string
     */
    protected $updatedAt;
    /**
     * The mapping's id, beginning with acmap_.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The mapping's id, beginning with acmap_.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The project that owns the mapping.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project that owns the mapping.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
    /**
     * The exact name of an event your app or server captures, up to 200 characters. Events beginning with $ can't be mapped.
     *
     * @return string
     */
    public function getEvent(): string
    {
        return $this->event;
    }
    /**
     * The exact name of an event your app or server captures, up to 200 characters. Events beginning with $ can't be mapped.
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
     * The ad network to send it to: meta, google or tiktok.
     *
     * @return string
     */
    public function getNetwork(): string
    {
        return $this->network;
    }
    /**
     * The ad network to send it to: meta, google or tiktok.
     *
     * @param string $network
     *
     * @return self
     */
    public function setNetwork(string $network): self
    {
        $this->initialized['network'] = true;
        $this->network = $network;
        return $this;
    }
    /**
     * The network's name for the event, such as CompleteRegistration for Meta, or a name of your own with 2 to 50 letters, digits, spaces, hyphens or underscores (64 for Google). Names that installs and store purchases are sent under are refused.
     *
     * @return string
     */
    public function getSendAs(): string
    {
        return $this->sendAs;
    }
    /**
     * The network's name for the event, such as CompleteRegistration for Meta, or a name of your own with 2 to 50 letters, digits, spaces, hyphens or underscores (64 for Google). Names that installs and store purchases are sent under are refused.
     *
     * @param string $sendAs
     *
     * @return self
     */
    public function setSendAs(string $sendAs): self
    {
        $this->initialized['sendAs'] = true;
        $this->sendAs = $sendAs;
        return $this;
    }
    /**
     * The event property that holds its value, a number in major units such as 4.99, or null to send no value. An event without a usable value is not sent.
     *
     * @return string|null
     */
    public function getValueProperty(): ?string
    {
        return $this->valueProperty;
    }
    /**
     * The event property that holds its value, a number in major units such as 4.99, or null to send no value. An event without a usable value is not sent.
     *
     * @param string|null $valueProperty
     *
     * @return self
     */
    public function setValueProperty(?string $valueProperty): self
    {
        $this->initialized['valueProperty'] = true;
        $this->valueProperty = $valueProperty;
        return $this;
    }
    /**
     * The ISO 4217 currency of every event's value, such as USD, or null when currencyProperty names it or no value is sent.
     *
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
    /**
     * The ISO 4217 currency of every event's value, such as USD, or null when currencyProperty names it or no value is sent.
     *
     * @param string|null $currency
     *
     * @return self
     */
    public function setCurrency(?string $currency): self
    {
        $this->initialized['currency'] = true;
        $this->currency = $currency;
        return $this;
    }
    /**
     * The event property that holds the value's ISO 4217 currency, or null when currency sets it or no value is sent.
     *
     * @return string|null
     */
    public function getCurrencyProperty(): ?string
    {
        return $this->currencyProperty;
    }
    /**
     * The event property that holds the value's ISO 4217 currency, or null when currency sets it or no value is sent.
     *
     * @param string|null $currencyProperty
     *
     * @return self
     */
    public function setCurrencyProperty(?string $currencyProperty): self
    {
        $this->initialized['currencyProperty'] = true;
        $this->currencyProperty = $currencyProperty;
        return $this;
    }
    /**
     * Whether to send new events. Turning a mapping on starts from now, and earlier events are never sent.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether to send new events. Turning a mapping on starts from now, and earlier events are never sent.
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
    /**
     * ISO 8601 time the mapping was last turned on, or null while it is off. Events from before it are not sent.
     *
     * @return string|null
     */
    public function getEnabledAt(): ?string
    {
        return $this->enabledAt;
    }
    /**
     * ISO 8601 time the mapping was last turned on, or null while it is off. Events from before it are not sent.
     *
     * @param string|null $enabledAt
     *
     * @return self
     */
    public function setEnabledAt(?string $enabledAt): self
    {
        $this->initialized['enabledAt'] = true;
        $this->enabledAt = $enabledAt;
        return $this;
    }
    /**
     * The app platforms, ios or android, whose conversion destination for this network is enabled. Nothing is sent while it is empty.
     *
     * @return list<string>
     */
    public function getActivePlatforms(): array
    {
        return $this->activePlatforms;
    }
    /**
     * The app platforms, ios or android, whose conversion destination for this network is enabled. Nothing is sent while it is empty.
     *
     * @param list<string> $activePlatforms
     *
     * @return self
     */
    public function setActivePlatforms(array $activePlatforms): self
    {
        $this->initialized['activePlatforms'] = true;
        $this->activePlatforms = $activePlatforms;
        return $this;
    }
    /**
     * The last seven days' events by status: a destination's statuses, and skipped for events that were never due to be sent.
     *
     * @return array<string, int>
     */
    public function getCountsByStatus(): iterable
    {
        return $this->countsByStatus;
    }
    /**
     * The last seven days' events by status: a destination's statuses, and skipped for events that were never due to be sent.
     *
     * @param array<string, int> $countsByStatus
     *
     * @return self
     */
    public function setCountsByStatus(iterable $countsByStatus): self
    {
        $this->initialized['countsByStatus'] = true;
        $this->countsByStatus = $countsByStatus;
        return $this;
    }
    /**
     * The last seven days' events that were not sent, by reason, such as no_ad_data_sharing, value_missing or daily_limit.
     *
     * @return array<string, int>
     */
    public function getCountsByReason(): iterable
    {
        return $this->countsByReason;
    }
    /**
     * The last seven days' events that were not sent, by reason, such as no_ad_data_sharing, value_missing or daily_limit.
     *
     * @param array<string, int> $countsByReason
     *
     * @return self
     */
    public function setCountsByReason(iterable $countsByReason): self
    {
        $this->initialized['countsByReason'] = true;
        $this->countsByReason = $countsByReason;
        return $this;
    }
    /**
     * ISO 8601 creation time.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * ISO 8601 creation time.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * ISO 8601 time of the last change.
     *
     * @return string
     */
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    /**
     * ISO 8601 time of the last change.
     *
     * @param string $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(string $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
}