<?php

namespace Voidhash\Generated\Core\Model;

class CreateAdConversionMappingBody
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
     * @var bool|null
     */
    protected $isEnabled;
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
     * @return bool|null
     */
    public function getIsEnabled(): ?bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether to send new events. Turning a mapping on starts from now, and earlier events are never sent.
     *
     * @param bool|null $isEnabled
     *
     * @return self
     */
    public function setIsEnabled(?bool $isEnabled): self
    {
        $this->initialized['isEnabled'] = true;
        $this->isEnabled = $isEnabled;
        return $this;
    }
}