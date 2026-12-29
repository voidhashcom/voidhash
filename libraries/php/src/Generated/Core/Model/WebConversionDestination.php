<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionDestination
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
     * The destination's id, beginning with wcdest_.
     *
     * @var string
     */
    protected $id;
    /**
     * The project it belongs to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * The ad network, meta.
     *
     * @var string
     */
    protected $network;
    /**
     * The website's host.
     *
     * @var string
     */
    protected $host;
    /**
     * The numeric id of the Meta Pixel (dataset) the website uses.
     *
     * @var string
     */
    protected $pixelId;
    /**
     * The payment providers whose payments happen on this website, such as its Stripe account. App Store and Google Play purchases belong to an app destination.
     *
     * @var list<string>
     */
    protected $paymentProviderIds;
    /**
     * The payments it sends.
     *
     * @var list<WebConversionDestinationEventsItem>
     */
    protected $events;
    /**
     * Whether new payments are sent.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * Whether an access token is stored.
     *
     * @var bool
     */
    protected $hasCredential;
    /**
     * ISO 8601 time from which payments are sent, or null while off. Earlier payments never are.
     *
     * @var string|null
     */
    protected $enabledAt;
    /**
     * ISO 8601 time it was created.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * ISO 8601 time Meta last accepted an event, or null.
     *
     * @var string|null
     */
    protected $lastSentAt;
    /**
     * Code of the last delivery problem, or null when healthy.
     *
     * @var string|null
     */
    protected $lastError;
    /**
     * ISO 8601 time of that problem, or null.
     *
     * @var string|null
     */
    protected $lastErrorAt;
    /**
     * ISO 8601 time sending resumes, or null when not paused.
     *
     * @var string|null
     */
    protected $pausedUntil;
    /**
     * Payments recorded in the last seven days.
     *
     * @var WebConversionDestinationDelivery
     */
    protected $delivery;
    /**
     * The destination's id, beginning with wcdest_.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The destination's id, beginning with wcdest_.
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
     * The project it belongs to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project it belongs to.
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
     * The ad network, meta.
     *
     * @return string
     */
    public function getNetwork(): string
    {
        return $this->network;
    }
    /**
     * The ad network, meta.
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
     * The website's host.
     *
     * @return string
     */
    public function getHost(): string
    {
        return $this->host;
    }
    /**
     * The website's host.
     *
     * @param string $host
     *
     * @return self
     */
    public function setHost(string $host): self
    {
        $this->initialized['host'] = true;
        $this->host = $host;
        return $this;
    }
    /**
     * The numeric id of the Meta Pixel (dataset) the website uses.
     *
     * @return string
     */
    public function getPixelId(): string
    {
        return $this->pixelId;
    }
    /**
     * The numeric id of the Meta Pixel (dataset) the website uses.
     *
     * @param string $pixelId
     *
     * @return self
     */
    public function setPixelId(string $pixelId): self
    {
        $this->initialized['pixelId'] = true;
        $this->pixelId = $pixelId;
        return $this;
    }
    /**
     * The payment providers whose payments happen on this website, such as its Stripe account. App Store and Google Play purchases belong to an app destination.
     *
     * @return list<string>
     */
    public function getPaymentProviderIds(): array
    {
        return $this->paymentProviderIds;
    }
    /**
     * The payment providers whose payments happen on this website, such as its Stripe account. App Store and Google Play purchases belong to an app destination.
     *
     * @param list<string> $paymentProviderIds
     *
     * @return self
     */
    public function setPaymentProviderIds(array $paymentProviderIds): self
    {
        $this->initialized['paymentProviderIds'] = true;
        $this->paymentProviderIds = $paymentProviderIds;
        return $this;
    }
    /**
     * The payments it sends.
     *
     * @return list<WebConversionDestinationEventsItem>
     */
    public function getEvents(): array
    {
        return $this->events;
    }
    /**
     * The payments it sends.
     *
     * @param list<WebConversionDestinationEventsItem> $events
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
     * Whether new payments are sent.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether new payments are sent.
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
     * Whether an access token is stored.
     *
     * @return bool
     */
    public function getHasCredential(): bool
    {
        return $this->hasCredential;
    }
    /**
     * Whether an access token is stored.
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
     * ISO 8601 time from which payments are sent, or null while off. Earlier payments never are.
     *
     * @return string|null
     */
    public function getEnabledAt(): ?string
    {
        return $this->enabledAt;
    }
    /**
     * ISO 8601 time from which payments are sent, or null while off. Earlier payments never are.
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
     * ISO 8601 time it was created.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * ISO 8601 time it was created.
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
     * ISO 8601 time Meta last accepted an event, or null.
     *
     * @return string|null
     */
    public function getLastSentAt(): ?string
    {
        return $this->lastSentAt;
    }
    /**
     * ISO 8601 time Meta last accepted an event, or null.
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
     * Code of the last delivery problem, or null when healthy.
     *
     * @return string|null
     */
    public function getLastError(): ?string
    {
        return $this->lastError;
    }
    /**
     * Code of the last delivery problem, or null when healthy.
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
     * ISO 8601 time of that problem, or null.
     *
     * @return string|null
     */
    public function getLastErrorAt(): ?string
    {
        return $this->lastErrorAt;
    }
    /**
     * ISO 8601 time of that problem, or null.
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
     * ISO 8601 time sending resumes, or null when not paused.
     *
     * @return string|null
     */
    public function getPausedUntil(): ?string
    {
        return $this->pausedUntil;
    }
    /**
     * ISO 8601 time sending resumes, or null when not paused.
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
     * Payments recorded in the last seven days.
     *
     * @return WebConversionDestinationDelivery
     */
    public function getDelivery(): WebConversionDestinationDelivery
    {
        return $this->delivery;
    }
    /**
     * Payments recorded in the last seven days.
     *
     * @param WebConversionDestinationDelivery $delivery
     *
     * @return self
     */
    public function setDelivery(WebConversionDestinationDelivery $delivery): self
    {
        $this->initialized['delivery'] = true;
        $this->delivery = $delivery;
        return $this;
    }
}