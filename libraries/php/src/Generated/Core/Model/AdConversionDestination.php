<?php

namespace Voidhash\Generated\Core\Model;

class AdConversionDestination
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
     * The destination id, beginning with acdest_.
     *
     * @var string
     */
    protected $id;
    /**
     * The project that owns the destination.
     *
     * @var string
     */
    protected $projectId;
    /**
     * The ad network, meta, google or tiktok.
     *
     * @var string
     */
    protected $network;
    /**
     * The app platform, ios or android.
     *
     * @var string
     */
    protected $platform;
    /**
     * Meta dataset id, Google link id or TikTok app source id, up to 128 characters.
     *
     * @var string
     */
    protected $externalId;
    /**
     * The bundle id or package name, or the numeric App Store id for TikTok on iOS, up to 255 characters.
     *
     * @var string
     */
    protected $appId;
    /**
     * Whether to deliver new events. Turning delivery on starts from now.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * Distinct events to deliver, at least one while enabled. Replaces the previous selection.
     *
     * @var list<AdConversionEventsItem>
     */
    protected $events;
    /**
     * Whether an access token is configured, including the shared Google developer token.
     *
     * @var bool
     */
    protected $hasCredential;
    /**
     * ISO 8601 time delivery was enabled, or null while disabled.
     *
     * @var string|null
     */
    protected $enabledAt;
    /**
     * ISO 8601 time of the last accepted event, or null before the first.
     *
     * @var string|null
     */
    protected $lastSentAt;
    /**
     * ISO 8601 time the next attempt is allowed, or null without a pause.
     *
     * @var string|null
     */
    protected $pausedUntil;
    /**
     * The last delivery error code, or null after success. google_token_missing requires deployment configuration.
     *
     * @var string|null
     */
    protected $lastError;
    /**
     * ISO 8601 time of the error, or null without a recorded failure.
     *
     * @var string|null
     */
    protected $lastErrorAt;
    /**
     * Events recorded in the last seven days by status, including pending, sending, sent, withheld, expired, refused and unconfirmed.
     *
     * @var array<string, int>
     */
    protected $countsByStatus;
    /**
     * Events recorded in the last seven days grouped by the reason delivery did not succeed.
     *
     * @var array<string, int>
     */
    protected $countsByReason;
    /**
     * The destination id, beginning with acdest_.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The destination id, beginning with acdest_.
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
     * The project that owns the destination.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project that owns the destination.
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
     * The ad network, meta, google or tiktok.
     *
     * @return string
     */
    public function getNetwork(): string
    {
        return $this->network;
    }
    /**
     * The ad network, meta, google or tiktok.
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
     * The app platform, ios or android.
     *
     * @return string
     */
    public function getPlatform(): string
    {
        return $this->platform;
    }
    /**
     * The app platform, ios or android.
     *
     * @param string $platform
     *
     * @return self
     */
    public function setPlatform(string $platform): self
    {
        $this->initialized['platform'] = true;
        $this->platform = $platform;
        return $this;
    }
    /**
     * Meta dataset id, Google link id or TikTok app source id, up to 128 characters.
     *
     * @return string
     */
    public function getExternalId(): string
    {
        return $this->externalId;
    }
    /**
     * Meta dataset id, Google link id or TikTok app source id, up to 128 characters.
     *
     * @param string $externalId
     *
     * @return self
     */
    public function setExternalId(string $externalId): self
    {
        $this->initialized['externalId'] = true;
        $this->externalId = $externalId;
        return $this;
    }
    /**
     * The bundle id or package name, or the numeric App Store id for TikTok on iOS, up to 255 characters.
     *
     * @return string
     */
    public function getAppId(): string
    {
        return $this->appId;
    }
    /**
     * The bundle id or package name, or the numeric App Store id for TikTok on iOS, up to 255 characters.
     *
     * @param string $appId
     *
     * @return self
     */
    public function setAppId(string $appId): self
    {
        $this->initialized['appId'] = true;
        $this->appId = $appId;
        return $this;
    }
    /**
     * Whether to deliver new events. Turning delivery on starts from now.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether to deliver new events. Turning delivery on starts from now.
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
     * Distinct events to deliver, at least one while enabled. Replaces the previous selection.
     *
     * @return list<AdConversionEventsItem>
     */
    public function getEvents(): array
    {
        return $this->events;
    }
    /**
     * Distinct events to deliver, at least one while enabled. Replaces the previous selection.
     *
     * @param list<AdConversionEventsItem> $events
     *
     * @return self
     */
    public function setEvents(array $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
    /**
     * Whether an access token is configured, including the shared Google developer token.
     *
     * @return bool
     */
    public function getHasCredential(): bool
    {
        return $this->hasCredential;
    }
    /**
     * Whether an access token is configured, including the shared Google developer token.
     *
     * @param bool $hasCredential
     *
     * @return self
     */
    public function setHasCredential(bool $hasCredential): self
    {
        $this->initialized['hasCredential'] = true;
        $this->hasCredential = $hasCredential;
        return $this;
    }
    /**
     * ISO 8601 time delivery was enabled, or null while disabled.
     *
     * @return string|null
     */
    public function getEnabledAt(): ?string
    {
        return $this->enabledAt;
    }
    /**
     * ISO 8601 time delivery was enabled, or null while disabled.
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
     * ISO 8601 time of the last accepted event, or null before the first.
     *
     * @return string|null
     */
    public function getLastSentAt(): ?string
    {
        return $this->lastSentAt;
    }
    /**
     * ISO 8601 time of the last accepted event, or null before the first.
     *
     * @param string|null $lastSentAt
     *
     * @return self
     */
    public function setLastSentAt(?string $lastSentAt): self
    {
        $this->initialized['lastSentAt'] = true;
        $this->lastSentAt = $lastSentAt;
        return $this;
    }
    /**
     * ISO 8601 time the next attempt is allowed, or null without a pause.
     *
     * @return string|null
     */
    public function getPausedUntil(): ?string
    {
        return $this->pausedUntil;
    }
    /**
     * ISO 8601 time the next attempt is allowed, or null without a pause.
     *
     * @param string|null $pausedUntil
     *
     * @return self
     */
    public function setPausedUntil(?string $pausedUntil): self
    {
        $this->initialized['pausedUntil'] = true;
        $this->pausedUntil = $pausedUntil;
        return $this;
    }
    /**
     * The last delivery error code, or null after success. google_token_missing requires deployment configuration.
     *
     * @return string|null
     */
    public function getLastError(): ?string
    {
        return $this->lastError;
    }
    /**
     * The last delivery error code, or null after success. google_token_missing requires deployment configuration.
     *
     * @param string|null $lastError
     *
     * @return self
     */
    public function setLastError(?string $lastError): self
    {
        $this->initialized['lastError'] = true;
        $this->lastError = $lastError;
        return $this;
    }
    /**
     * ISO 8601 time of the error, or null without a recorded failure.
     *
     * @return string|null
     */
    public function getLastErrorAt(): ?string
    {
        return $this->lastErrorAt;
    }
    /**
     * ISO 8601 time of the error, or null without a recorded failure.
     *
     * @param string|null $lastErrorAt
     *
     * @return self
     */
    public function setLastErrorAt(?string $lastErrorAt): self
    {
        $this->initialized['lastErrorAt'] = true;
        $this->lastErrorAt = $lastErrorAt;
        return $this;
    }
    /**
     * Events recorded in the last seven days by status, including pending, sending, sent, withheld, expired, refused and unconfirmed.
     *
     * @return array<string, int>
     */
    public function getCountsByStatus(): iterable
    {
        return $this->countsByStatus;
    }
    /**
     * Events recorded in the last seven days by status, including pending, sending, sent, withheld, expired, refused and unconfirmed.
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
     * Events recorded in the last seven days grouped by the reason delivery did not succeed.
     *
     * @return array<string, int>
     */
    public function getCountsByReason(): iterable
    {
        return $this->countsByReason;
    }
    /**
     * Events recorded in the last seven days grouped by the reason delivery did not succeed.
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
}