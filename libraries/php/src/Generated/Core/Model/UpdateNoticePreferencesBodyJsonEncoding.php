<?php

namespace Voidhash\Generated\Core\Model;

class UpdateNoticePreferencesBodyJsonEncoding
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
     * The language notices are written in: `en` (English) or `cs` (Czech).
     *
     * @var string
     */
    protected $locale;
    /**
     * The categories whose channels change in this organization; categories left out keep theirs.
     *
     * @var list<NoticeCategoryPreferenceChangeJsonEncoding>|null
     */
    protected $categories;
    /**
     * The channels to switch on or off in this organization; others keep theirs.
     *
     * @var list<NotificationChannelPreferenceJsonEncoding>|null
     */
    protected $channels;
    /**
     * The events whose channels change in this organization; events and channels left out keep theirs.
     *
     * @var list<NotificationEventPreferenceJsonEncoding>|null
     */
    protected $events;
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
     * The categories whose channels change in this organization; categories left out keep theirs.
     *
     * @return list<NoticeCategoryPreferenceChangeJsonEncoding>|null
     */
    public function getCategories(): ?array
    {
        return $this->categories;
    }
    /**
     * The categories whose channels change in this organization; categories left out keep theirs.
     *
     * @param list<NoticeCategoryPreferenceChangeJsonEncoding>|null $categories
     *
     * @return self
     */
    public function setCategories(?array $categories): self
    {
        $this->initialized['categories'] = true;
        $this->categories = $categories;
        return $this;
    }
    /**
     * The channels to switch on or off in this organization; others keep theirs.
     *
     * @return list<NotificationChannelPreferenceJsonEncoding>|null
     */
    public function getChannels(): ?array
    {
        return $this->channels;
    }
    /**
     * The channels to switch on or off in this organization; others keep theirs.
     *
     * @param list<NotificationChannelPreferenceJsonEncoding>|null $channels
     *
     * @return self
     */
    public function setChannels(?array $channels): self
    {
        $this->initialized['channels'] = true;
        $this->channels = $channels;
        return $this;
    }
    /**
     * The events whose channels change in this organization; events and channels left out keep theirs.
     *
     * @return list<NotificationEventPreferenceJsonEncoding>|null
     */
    public function getEvents(): ?array
    {
        return $this->events;
    }
    /**
     * The events whose channels change in this organization; events and channels left out keep theirs.
     *
     * @param list<NotificationEventPreferenceJsonEncoding>|null $events
     *
     * @return self
     */
    public function setEvents(?array $events): self
    {
        $this->initialized['events'] = true;
        $this->events = $events;
        return $this;
    }
}