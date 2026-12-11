<?php

namespace Voidhash\Generated\Core\Model;

class NoticePreferencesJsonEncoding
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
     * The organization the channel preferences apply in, `org_...`.
     *
     * @var string
     */
    protected $organizationId;
    /**
     * The language notices are written in: `en` (English) or `cs` (Czech).
     *
     * @var string
     */
    protected $locale;
    /**
     * The channels of every category, one entry each.
     *
     * @var list<NoticeCategoryPreferenceJsonEncoding>
     */
    protected $categories;
    /**
     * Whether each channel is on in the organization. Off, nothing reaches the person on it but billing, legal and security notices. On by default.
     *
     * @var list<NotificationChannelPreferenceJsonEncoding>
     */
    protected $channels;
    /**
     * The person's own events, one entry each, with their channels.
     *
     * @var list<NotificationEventPreferenceJsonEncoding>
     */
    protected $events;
    /**
     * The organization the channel preferences apply in, `org_...`.
     *
     * @return string
     */
    public function getOrganizationId(): string
    {
        return $this->organizationId;
    }
    /**
     * The organization the channel preferences apply in, `org_...`.
     *
     * @param string $organizationId
     *
     * @return self
     */
    public function setOrganizationId(string $organizationId): self
    {
        $this->initialized['organizationId'] = true;
        $this->organizationId = $organizationId;
        return $this;
    }
    /**
     * The language notices are written in: `en` (English) or `cs` (Czech).
     *
     * @return string
     */
    public function getLocale(): string
    {
        return $this->locale;
    }
    /**
     * The language notices are written in: `en` (English) or `cs` (Czech).
     *
     * @param string $locale
     *
     * @return self
     */
    public function setLocale(string $locale): self
    {
        $this->initialized['locale'] = true;
        $this->locale = $locale;
        return $this;
    }
    /**
     * The channels of every category, one entry each.
     *
     * @return list<NoticeCategoryPreferenceJsonEncoding>
     */
    public function getCategories(): array
    {
        return $this->categories;
    }
    /**
     * The channels of every category, one entry each.
     *
     * @param list<NoticeCategoryPreferenceJsonEncoding> $categories
     *
     * @return self
     */
    public function setCategories(array $categories): self
    {
        $this->initialized['categories'] = true;
        $this->categories = $categories;
        return $this;
    }
    /**
     * Whether each channel is on in the organization. Off, nothing reaches the person on it but billing, legal and security notices. On by default.
     *
     * @return list<NotificationChannelPreferenceJsonEncoding>
     */
    public function getChannels(): array
    {
        return $this->channels;
    }
    /**
     * Whether each channel is on in the organization. Off, nothing reaches the person on it but billing, legal and security notices. On by default.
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
    /**
     * The person's own events, one entry each, with their channels.
     *
     * @return list<NotificationEventPreferenceJsonEncoding>
     */
    public function getEvents(): array
    {
        return $this->events;
    }
    /**
     * The person's own events, one entry each, with their channels.
     *
     * @param list<NotificationEventPreferenceJsonEncoding> $events
     *
     * @return self
     */
    public function setEvents(array $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
}