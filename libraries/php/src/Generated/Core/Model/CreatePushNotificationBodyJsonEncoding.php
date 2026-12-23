<?php

namespace Voidhash\Generated\Core\Model;

class CreatePushNotificationBodyJsonEncoding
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
     * Ids of persons to notify on every device they registered. `personIds`, `distinctIds` or a `cohortId` is required.
     *
     * @var list<string>|null
     */
    protected $personIds;
    /**
     * Distinct ids of persons to notify; ones that name no person are reported in `unresolvedDistinctIds`, not refused.
     *
     * @var list<string>|null
     */
    protected $distinctIds;
    /**
     * The analytics cohort to notify, instead of `personIds` and `distinctIds`. It goes out in the background within a minute or at `sendAt`, to the people who are in the cohort then.
     *
     * @var string|null
     */
    protected $cohortId;
    /**
     * When to send it, as an ISO 8601 timestamp, at most 90 days ahead; it goes out within a minute of it. Who it reaches, their devices, limits and quiet hours are read then. Cancel it until then with `POST .../push-notifications/{pushNotificationId}/cancel`. A time in the past, like none, sends it right away.
     *
     * @var string|null
     */
    protected $sendAt;
    /**
     * The notification's title.
     *
     * @var string
     */
    protected $title;
    /**
     * The notification's text.
     *
     * @var string
     */
    protected $body;
    /**
     * A second line under the title on Apple devices, at most 200 characters.
     *
     * @var string|null
     */
    protected $subtitle;
    /**
     * The `https` address of a JPEG, PNG or GIF to show in it, best under 1 MB. On Apple devices it needs the SDK's notification extension in the app. When it can't be loaded in time, the notification shows without it.
     *
     * @var string|null
     */
    protected $imageUrl;
    /**
     * The address the app is given when the notification is tapped, a web address or one of the app's own. The SDK hands it to the app and doesn't open it. It arrives as `url` in the push's data, over a `url` in `data`.
     *
     * @var string|null
     */
    protected $url;
    /**
     * Up to 3 buttons under it. On Apple devices they need the SDK's notification extension in the app.
     *
     * @var list<PushNotificationAction>|null
     */
    protected $actions;
    /**
     * Apple devices group notifications with the same thread id; at most 64 characters.
     *
     * @var string|null
     */
    protected $threadId;
    /**
     * How loudly an Apple device announces it: `passive` adds it to the list without a sound, `active` is the usual, and `time_sensitive` shows it through a Focus, for apps with Apple's Time Sensitive Notifications capability. Android ignores it.
     *
     * @var string
     */
    protected $interruptionLevel;
    /**
     * How much it matters among the app's other notifications in an Apple device's summary, from 0 to 1.
     *
     * @var float|null
     */
    protected $relevanceScore;
    /**
     * Raises the number on the app icon by this much, 1 to 100, instead of setting it with `badge`. Apple devices only, for apps that use the SDK's notification extension and App Group.
     *
     * @var int|null
     */
    protected $badgeIncrement;
    /**
     * The words by language, keyed by a tag such as `pt` or `pt-BR`, at most 50. A device in `pt-BR` gets `pt-BR`, or else `pt`, or else the push's own title and text, and so does a device whose language is unknown.
     *
     * @var array<string, PushNotificationText>|null
     */
    protected $localized;
    /**
     * Custom data delivered to the app with the notification. Through FCM, values other than strings arrive JSON-encoded.
     *
     * @var array<string, mixed>|null
     */
    protected $data;
    /**
     * The sound to play, such as `default`.
     *
     * @var string|null
     */
    protected $sound;
    /**
     * The number to show on the app icon on Apple devices.
     *
     * @var int|null
     */
    protected $badge;
    /**
     * `high` asks the push service to deliver at once; `default` lets it deliver when it saves the device power. Defaults to `default`.
     *
     * @var string|null
     */
    protected $priority;
    /**
     * How many seconds the push service keeps trying to deliver it to a device registered with APNs or Expo. FCM uses the configuration's `androidTtl` instead.
     *
     * @var int|null
     */
    protected $ttlSeconds;
    /**
     * The Android notification channel to post it in.
     *
     * @var string|null
     */
    protected $channelId;
    /**
     * Notifications with the same collapse id replace each other on a device.
     *
     * @var string|null
     */
    protected $collapseId;
    /**
     * The topic it is about, `push_topic_...`. It goes only to people subscribed to the topic, and counts toward the topic's limits.
     *
     * @var string|null
     */
    protected $topicId;
    /**
     * Whether to put it in the in-app inbox of everyone it is for too, also of people without a device or who don't allow notifications. Limits and quiet hours don't apply to the inbox; topics do. Defaults to `false`.
     *
     * @var bool|null
     */
    protected $saveToInbox;
    /**
     * When it leaves the inbox, as an ISO 8601 timestamp, at most 90 days after it goes out. Defaults to 30 days after. Only for a message in the inbox.
     *
     * @var string|null
     */
    protected $inboxExpiresAt;
    /**
     * Whether it goes only to the inbox, without `saveToInbox`: no device is notified, no push service is needed, and it counts toward no limit. Defaults to `false`.
     *
     * @var bool|null
     */
    protected $isInboxOnly;
    /**
     * Whether it is about something the person did or must know, such as a receipt or a sign-in code. It then goes out at once whatever the project's limits, quiet hours and topics say, and counts toward no limit. Defaults to `false`.
     *
     * @var bool|null
     */
    protected $isTransactional;
    /**
     * Ids of persons to notify on every device they registered. `personIds`, `distinctIds` or a `cohortId` is required.
     *
     * @return list<string>|null
     */
    public function getPersonIds(): ?array
    {
        return $this->personIds;
    }
    /**
     * Ids of persons to notify on every device they registered. `personIds`, `distinctIds` or a `cohortId` is required.
     *
     * @param list<string>|null $personIds
     *
     * @return self
     */
    public function setPersonIds(?array $personIds): self
    {
        $this->initialized['personIds'] = true;
        $this->personIds = $personIds;
        return $this;
    }
    /**
     * Distinct ids of persons to notify; ones that name no person are reported in `unresolvedDistinctIds`, not refused.
     *
     * @return list<string>|null
     */
    public function getDistinctIds(): ?array
    {
        return $this->distinctIds;
    }
    /**
     * Distinct ids of persons to notify; ones that name no person are reported in `unresolvedDistinctIds`, not refused.
     *
     * @param list<string>|null $distinctIds
     *
     * @return self
     */
    public function setDistinctIds(?array $distinctIds): self
    {
        $this->initialized['distinctIds'] = true;
        $this->distinctIds = $distinctIds;
        return $this;
    }
    /**
     * The analytics cohort to notify, instead of `personIds` and `distinctIds`. It goes out in the background within a minute or at `sendAt`, to the people who are in the cohort then.
     *
     * @return string|null
     */
    public function getCohortId(): ?string
    {
        return $this->cohortId;
    }
    /**
     * The analytics cohort to notify, instead of `personIds` and `distinctIds`. It goes out in the background within a minute or at `sendAt`, to the people who are in the cohort then.
     *
     * @param string|null $cohortId
     *
     * @return self
     */
    public function setCohortId(?string $cohortId): self
    {
        $this->initialized['cohortId'] = true;
        $this->cohortId = $cohortId;
        return $this;
    }
    /**
     * When to send it, as an ISO 8601 timestamp, at most 90 days ahead; it goes out within a minute of it. Who it reaches, their devices, limits and quiet hours are read then. Cancel it until then with `POST .../push-notifications/{pushNotificationId}/cancel`. A time in the past, like none, sends it right away.
     *
     * @return string|null
     */
    public function getSendAt(): ?string
    {
        return $this->sendAt;
    }
    /**
     * When to send it, as an ISO 8601 timestamp, at most 90 days ahead; it goes out within a minute of it. Who it reaches, their devices, limits and quiet hours are read then. Cancel it until then with `POST .../push-notifications/{pushNotificationId}/cancel`. A time in the past, like none, sends it right away.
     *
     * @param string|null $sendAt
     *
     * @return self
     */
    public function setSendAt(?string $sendAt): self
    {
        $this->initialized['sendAt'] = true;
        $this->sendAt = $sendAt;
        return $this;
    }
    /**
     * The notification's title.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * The notification's title.
     *
     * @param string $title
     *
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->initialized['title'] = true;
        $this->title = $title;
        return $this;
    }
    /**
     * The notification's text.
     *
     * @return string
     */
    public function getBody(): string
    {
        return $this->body;
    }
    /**
     * The notification's text.
     *
     * @param string $body
     *
     * @return self
     */
    public function setBody(string $body): self
    {
        $this->initialized['body'] = true;
        $this->body = $body;
        return $this;
    }
    /**
     * A second line under the title on Apple devices, at most 200 characters.
     *
     * @return string|null
     */
    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }
    /**
     * A second line under the title on Apple devices, at most 200 characters.
     *
     * @param string|null $subtitle
     *
     * @return self
     */
    public function setSubtitle(?string $subtitle): self
    {
        $this->initialized['subtitle'] = true;
        $this->subtitle = $subtitle;
        return $this;
    }
    /**
     * The `https` address of a JPEG, PNG or GIF to show in it, best under 1 MB. On Apple devices it needs the SDK's notification extension in the app. When it can't be loaded in time, the notification shows without it.
     *
     * @return string|null
     */
    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }
    /**
     * The `https` address of a JPEG, PNG or GIF to show in it, best under 1 MB. On Apple devices it needs the SDK's notification extension in the app. When it can't be loaded in time, the notification shows without it.
     *
     * @param string|null $imageUrl
     *
     * @return self
     */
    public function setImageUrl(?string $imageUrl): self
    {
        $this->initialized['imageUrl'] = true;
        $this->imageUrl = $imageUrl;
        return $this;
    }
    /**
     * The address the app is given when the notification is tapped, a web address or one of the app's own. The SDK hands it to the app and doesn't open it. It arrives as `url` in the push's data, over a `url` in `data`.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * The address the app is given when the notification is tapped, a web address or one of the app's own. The SDK hands it to the app and doesn't open it. It arrives as `url` in the push's data, over a `url` in `data`.
     *
     * @param string|null $url
     *
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * Up to 3 buttons under it. On Apple devices they need the SDK's notification extension in the app.
     *
     * @return list<PushNotificationAction>|null
     */
    public function getActions(): ?array
    {
        return $this->actions;
    }
    /**
     * Up to 3 buttons under it. On Apple devices they need the SDK's notification extension in the app.
     *
     * @param list<PushNotificationAction>|null $actions
     *
     * @return self
     */
    public function setActions(?array $actions): self
    {
        $this->initialized['actions'] = true;
        $this->actions = $actions;
        return $this;
    }
    /**
     * Apple devices group notifications with the same thread id; at most 64 characters.
     *
     * @return string|null
     */
    public function getThreadId(): ?string
    {
        return $this->threadId;
    }
    /**
     * Apple devices group notifications with the same thread id; at most 64 characters.
     *
     * @param string|null $threadId
     *
     * @return self
     */
    public function setThreadId(?string $threadId): self
    {
        $this->initialized['threadId'] = true;
        $this->threadId = $threadId;
        return $this;
    }
    /**
     * How loudly an Apple device announces it: `passive` adds it to the list without a sound, `active` is the usual, and `time_sensitive` shows it through a Focus, for apps with Apple's Time Sensitive Notifications capability. Android ignores it.
     *
     * @return string
     */
    public function getInterruptionLevel(): string
    {
        return $this->interruptionLevel;
    }
    /**
     * How loudly an Apple device announces it: `passive` adds it to the list without a sound, `active` is the usual, and `time_sensitive` shows it through a Focus, for apps with Apple's Time Sensitive Notifications capability. Android ignores it.
     *
     * @param string $interruptionLevel
     *
     * @return self
     */
    public function setInterruptionLevel(string $interruptionLevel): self
    {
        $this->initialized['interruptionLevel'] = true;
        $this->interruptionLevel = $interruptionLevel;
        return $this;
    }
    /**
     * How much it matters among the app's other notifications in an Apple device's summary, from 0 to 1.
     *
     * @return float|null
     */
    public function getRelevanceScore(): ?float
    {
        return $this->relevanceScore;
    }
    /**
     * How much it matters among the app's other notifications in an Apple device's summary, from 0 to 1.
     *
     * @param float|null $relevanceScore
     *
     * @return self
     */
    public function setRelevanceScore(?float $relevanceScore): self
    {
        $this->initialized['relevanceScore'] = true;
        $this->relevanceScore = $relevanceScore;
        return $this;
    }
    /**
     * Raises the number on the app icon by this much, 1 to 100, instead of setting it with `badge`. Apple devices only, for apps that use the SDK's notification extension and App Group.
     *
     * @return int|null
     */
    public function getBadgeIncrement(): ?int
    {
        return $this->badgeIncrement;
    }
    /**
     * Raises the number on the app icon by this much, 1 to 100, instead of setting it with `badge`. Apple devices only, for apps that use the SDK's notification extension and App Group.
     *
     * @param int|null $badgeIncrement
     *
     * @return self
     */
    public function setBadgeIncrement(?int $badgeIncrement): self
    {
        $this->initialized['badgeIncrement'] = true;
        $this->badgeIncrement = $badgeIncrement;
        return $this;
    }
    /**
     * The words by language, keyed by a tag such as `pt` or `pt-BR`, at most 50. A device in `pt-BR` gets `pt-BR`, or else `pt`, or else the push's own title and text, and so does a device whose language is unknown.
     *
     * @return array<string, PushNotificationText>|null
     */
    public function getLocalized(): ?iterable
    {
        return $this->localized;
    }
    /**
     * The words by language, keyed by a tag such as `pt` or `pt-BR`, at most 50. A device in `pt-BR` gets `pt-BR`, or else `pt`, or else the push's own title and text, and so does a device whose language is unknown.
     *
     * @param array<string, PushNotificationText>|null $localized
     *
     * @return self
     */
    public function setLocalized(?iterable $localized): self
    {
        $this->initialized['localized'] = true;
        $this->localized = $localized;
        return $this;
    }
    /**
     * Custom data delivered to the app with the notification. Through FCM, values other than strings arrive JSON-encoded.
     *
     * @return array<string, mixed>|null
     */
    public function getData(): ?iterable
    {
        return $this->data;
    }
    /**
     * Custom data delivered to the app with the notification. Through FCM, values other than strings arrive JSON-encoded.
     *
     * @param array<string, mixed>|null $data
     *
     * @return self
     */
    public function setData(?iterable $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * The sound to play, such as `default`.
     *
     * @return string|null
     */
    public function getSound(): ?string
    {
        return $this->sound;
    }
    /**
     * The sound to play, such as `default`.
     *
     * @param string|null $sound
     *
     * @return self
     */
    public function setSound(?string $sound): self
    {
        $this->initialized['sound'] = true;
        $this->sound = $sound;
        return $this;
    }
    /**
     * The number to show on the app icon on Apple devices.
     *
     * @return int|null
     */
    public function getBadge(): ?int
    {
        return $this->badge;
    }
    /**
     * The number to show on the app icon on Apple devices.
     *
     * @param int|null $badge
     *
     * @return self
     */
    public function setBadge(?int $badge): self
    {
        $this->initialized['badge'] = true;
        $this->badge = $badge;
        return $this;
    }
    /**
     * `high` asks the push service to deliver at once; `default` lets it deliver when it saves the device power. Defaults to `default`.
     *
     * @return string|null
     */
    public function getPriority(): ?string
    {
        return $this->priority;
    }
    /**
     * `high` asks the push service to deliver at once; `default` lets it deliver when it saves the device power. Defaults to `default`.
     *
     * @param string|null $priority
     *
     * @return self
     */
    public function setPriority(?string $priority): self
    {
        $this->initialized['priority'] = true;
        $this->priority = $priority;
        return $this;
    }
    /**
     * How many seconds the push service keeps trying to deliver it to a device registered with APNs or Expo. FCM uses the configuration's `androidTtl` instead.
     *
     * @return int|null
     */
    public function getTtlSeconds(): ?int
    {
        return $this->ttlSeconds;
    }
    /**
     * How many seconds the push service keeps trying to deliver it to a device registered with APNs or Expo. FCM uses the configuration's `androidTtl` instead.
     *
     * @param int|null $ttlSeconds
     *
     * @return self
     */
    public function setTtlSeconds(?int $ttlSeconds): self
    {
        $this->initialized['ttlSeconds'] = true;
        $this->ttlSeconds = $ttlSeconds;
        return $this;
    }
    /**
     * The Android notification channel to post it in.
     *
     * @return string|null
     */
    public function getChannelId(): ?string
    {
        return $this->channelId;
    }
    /**
     * The Android notification channel to post it in.
     *
     * @param string|null $channelId
     *
     * @return self
     */
    public function setChannelId(?string $channelId): self
    {
        $this->initialized['channelId'] = true;
        $this->channelId = $channelId;
        return $this;
    }
    /**
     * Notifications with the same collapse id replace each other on a device.
     *
     * @return string|null
     */
    public function getCollapseId(): ?string
    {
        return $this->collapseId;
    }
    /**
     * Notifications with the same collapse id replace each other on a device.
     *
     * @param string|null $collapseId
     *
     * @return self
     */
    public function setCollapseId(?string $collapseId): self
    {
        $this->initialized['collapseId'] = true;
        $this->collapseId = $collapseId;
        return $this;
    }
    /**
     * The topic it is about, `push_topic_...`. It goes only to people subscribed to the topic, and counts toward the topic's limits.
     *
     * @return string|null
     */
    public function getTopicId(): ?string
    {
        return $this->topicId;
    }
    /**
     * The topic it is about, `push_topic_...`. It goes only to people subscribed to the topic, and counts toward the topic's limits.
     *
     * @param string|null $topicId
     *
     * @return self
     */
    public function setTopicId(?string $topicId): self
    {
        $this->initialized['topicId'] = true;
        $this->topicId = $topicId;
        return $this;
    }
    /**
     * Whether to put it in the in-app inbox of everyone it is for too, also of people without a device or who don't allow notifications. Limits and quiet hours don't apply to the inbox; topics do. Defaults to `false`.
     *
     * @return bool|null
     */
    public function getSaveToInbox(): ?bool
    {
        return $this->saveToInbox;
    }
    /**
     * Whether to put it in the in-app inbox of everyone it is for too, also of people without a device or who don't allow notifications. Limits and quiet hours don't apply to the inbox; topics do. Defaults to `false`.
     *
     * @param bool|null $saveToInbox
     *
     * @return self
     */
    public function setSaveToInbox(?bool $saveToInbox): self
    {
        $this->initialized['saveToInbox'] = true;
        $this->saveToInbox = $saveToInbox;
        return $this;
    }
    /**
     * When it leaves the inbox, as an ISO 8601 timestamp, at most 90 days after it goes out. Defaults to 30 days after. Only for a message in the inbox.
     *
     * @return string|null
     */
    public function getInboxExpiresAt(): ?string
    {
        return $this->inboxExpiresAt;
    }
    /**
     * When it leaves the inbox, as an ISO 8601 timestamp, at most 90 days after it goes out. Defaults to 30 days after. Only for a message in the inbox.
     *
     * @param string|null $inboxExpiresAt
     *
     * @return self
     */
    public function setInboxExpiresAt(?string $inboxExpiresAt): self
    {
        $this->initialized['inboxExpiresAt'] = true;
        $this->inboxExpiresAt = $inboxExpiresAt;
        return $this;
    }
    /**
     * Whether it goes only to the inbox, without `saveToInbox`: no device is notified, no push service is needed, and it counts toward no limit. Defaults to `false`.
     *
     * @return bool|null
     */
    public function getIsInboxOnly(): ?bool
    {
        return $this->isInboxOnly;
    }
    /**
     * Whether it goes only to the inbox, without `saveToInbox`: no device is notified, no push service is needed, and it counts toward no limit. Defaults to `false`.
     *
     * @param bool|null $isInboxOnly
     *
     * @return self
     */
    public function setIsInboxOnly(?bool $isInboxOnly): self
    {
        $this->initialized['isInboxOnly'] = true;
        $this->isInboxOnly = $isInboxOnly;
        return $this;
    }
    /**
     * Whether it is about something the person did or must know, such as a receipt or a sign-in code. It then goes out at once whatever the project's limits, quiet hours and topics say, and counts toward no limit. Defaults to `false`.
     *
     * @return bool|null
     */
    public function getIsTransactional(): ?bool
    {
        return $this->isTransactional;
    }
    /**
     * Whether it is about something the person did or must know, such as a receipt or a sign-in code. It then goes out at once whatever the project's limits, quiet hours and topics say, and counts toward no limit. Defaults to `false`.
     *
     * @param bool|null $isTransactional
     *
     * @return self
     */
    public function setIsTransactional(?bool $isTransactional): self
    {
        $this->initialized['isTransactional'] = true;
        $this->isTransactional = $isTransactional;
        return $this;
    }
}