<?php

namespace Voidhash\Generated\Core\Model;

class UpdatePushNotificationSettingsBodyJsonEncoding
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
     * The new limits, replacing all of them, at most 15; an empty list removes them.
     *
     * @var list<PushNotificationLimit>|null
     */
    protected $limits;
    /**
     * @var PushNotificationQuietHours
     */
    protected $quietHours;
    /**
     * The project's IANA time zone, used for people whose own is unknown. Defaults to `UTC`.
     *
     * @var string|null
     */
    protected $timezone;
    /**
     * What quiet hours do for someone whose time zone is unknown: `project_timezone` applies them by the project's `timezone`, `send_anytime` doesn't hold their pushes.
     *
     * @var string
     */
    protected $unknownTimezone;
    /**
     * The new limits, replacing all of them, at most 15; an empty list removes them.
     *
     * @return list<PushNotificationLimit>|null
     */
    public function getLimits(): ?array
    {
        return $this->limits;
    }
    /**
     * The new limits, replacing all of them, at most 15; an empty list removes them.
     *
     * @param list<PushNotificationLimit>|null $limits
     *
     * @return self
     */
    public function setLimits(?array $limits): self
    {
        $this->initialized['limits'] = true;
        $this->limits = $limits;
        return $this;
    }
    /**
     * @return PushNotificationQuietHours
     */
    public function getQuietHours(): PushNotificationQuietHours
    {
        return $this->quietHours;
    }
    /**
     * @param PushNotificationQuietHours $quietHours
     *
     * @return self
     */
    public function setQuietHours(PushNotificationQuietHours $quietHours): self
    {
        $this->initialized['quietHours'] = true;
        $this->quietHours = $quietHours;
        return $this;
    }
    /**
     * The project's IANA time zone, used for people whose own is unknown. Defaults to `UTC`.
     *
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }
    /**
     * The project's IANA time zone, used for people whose own is unknown. Defaults to `UTC`.
     *
     * @param string|null $timezone
     *
     * @return self
     */
    public function setTimezone(?string $timezone): self
    {
        $this->initialized['timezone'] = true;
        $this->timezone = $timezone;
        return $this;
    }
    /**
     * What quiet hours do for someone whose time zone is unknown: `project_timezone` applies them by the project's `timezone`, `send_anytime` doesn't hold their pushes.
     *
     * @return string
     */
    public function getUnknownTimezone(): string
    {
        return $this->unknownTimezone;
    }
    /**
     * What quiet hours do for someone whose time zone is unknown: `project_timezone` applies them by the project's `timezone`, `send_anytime` doesn't hold their pushes.
     *
     * @param string $unknownTimezone
     *
     * @return self
     */
    public function setUnknownTimezone(string $unknownTimezone): self
    {
        $this->initialized['unknownTimezone'] = true;
        $this->unknownTimezone = $unknownTimezone;
        return $this;
    }
}