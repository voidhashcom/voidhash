<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdAdConversionDestinationsDestinationKeyPutBody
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
     * Write-only Meta or TikTok access token, up to 4096 characters. Omit to keep it or send null to clear it while disabled. Google uses a deployment token.
     *
     * @var string|null
     */
    protected $credential;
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
     * Write-only Meta or TikTok access token, up to 4096 characters. Omit to keep it or send null to clear it while disabled. Google uses a deployment token.
     *
     * @return string|null
     */
    public function getCredential(): ?string
    {
        return $this->credential;
    }
    /**
     * Write-only Meta or TikTok access token, up to 4096 characters. Omit to keep it or send null to clear it while disabled. Google uses a deployment token.
     *
     * @param string|null $credential
     *
     * @return self
     */
    public function setCredential(?string $credential): self
    {
        $this->initialized['credential'] = true;
        $this->credential = $credential;
        return $this;
    }
}