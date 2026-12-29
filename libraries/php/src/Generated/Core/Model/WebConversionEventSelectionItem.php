<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionEventSelectionItem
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
     * One of trial_start, subscription_start, purchase or renewal. subscription_start is the first paid charge of a subscription, including the one a trial turns into.
     *
     * @var string
     */
    protected $kind;
    /**
     * Only for subscription_start: Purchase, to send it as Purchase instead of Subscribe.
     *
     * @var string|null
     */
    protected $name;
    /**
     * One of trial_start, subscription_start, purchase or renewal. subscription_start is the first paid charge of a subscription, including the one a trial turns into.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * One of trial_start, subscription_start, purchase or renewal. subscription_start is the first paid charge of a subscription, including the one a trial turns into.
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * Only for subscription_start: Purchase, to send it as Purchase instead of Subscribe.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Only for subscription_start: Purchase, to send it as Purchase instead of Subscribe.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
}