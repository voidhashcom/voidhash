<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionDestinationSettings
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
     * The payments to send. Kinds left out are not sent. Replaces the earlier choice.
     *
     * @var list<WebConversionEventSelectionItem>
     */
    protected $events;
    /**
     * Whether to send. Turning it on sends payments made from now on.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * Write-only Meta access token, up to 4096 characters. Omit it to keep the stored one, or send null to remove it while off.
     *
     * @var string|null
     */
    protected $credential;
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
     * The payments to send. Kinds left out are not sent. Replaces the earlier choice.
     *
     * @return list<WebConversionEventSelectionItem>
     */
    public function getEvents(): array
    {
        return $this->events;
    }
    /**
     * The payments to send. Kinds left out are not sent. Replaces the earlier choice.
     *
     * @param list<WebConversionEventSelectionItem> $events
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
     * Whether to send. Turning it on sends payments made from now on.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether to send. Turning it on sends payments made from now on.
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
     * Write-only Meta access token, up to 4096 characters. Omit it to keep the stored one, or send null to remove it while off.
     *
     * @return string|null
     */
    public function getCredential(): ?string
    {
        return $this->credential;
    }
    /**
     * Write-only Meta access token, up to 4096 characters. Omit it to keep the stored one, or send null to remove it while off.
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