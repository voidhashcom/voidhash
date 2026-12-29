<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionExplainBody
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
     * The network and the website's host, such as meta_shop.example.com.
     *
     * @var string
     */
    protected $destinationKey;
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
     * How many days of payments to read, 1 to 30. Defaults to 7.
     *
     * @var int|null
     */
    protected $days;
    /**
     * The network and the website's host, such as meta_shop.example.com.
     *
     * @return string
     */
    public function getDestinationKey(): string
    {
        return $this->destinationKey;
    }
    /**
     * The network and the website's host, such as meta_shop.example.com.
     *
     * @param string $destinationKey
     *
     * @return self
     */
    public function setDestinationKey(string $destinationKey): self
    {
        $this->initialized['destinationKey'] = true;
        $this->destinationKey = $destinationKey;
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
     * How many days of payments to read, 1 to 30. Defaults to 7.
     *
     * @return int|null
     */
    public function getDays(): ?int
    {
        return $this->days;
    }
    /**
     * How many days of payments to read, 1 to 30. Defaults to 7.
     *
     * @param int|null $days
     *
     * @return self
     */
    public function setDays(?int $days): self
    {
        $this->initialized['days'] = true;
        $this->days = $days;
        return $this;
    }
}