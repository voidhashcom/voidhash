<?php

namespace Voidhash\Generated\Core\Model;

class AdConversionEventsItem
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
     * One of install, trial_start, subscription_start, purchase or renewal. Google excludes renewals.
     *
     * @var string
     */
    protected $kind;
    /**
     * Only for Meta subscription_start. Set to Purchase to send it as a purchase instead of Subscribe.
     *
     * @var string|null
     */
    protected $name;
    /**
     * One of install, trial_start, subscription_start, purchase or renewal. Google excludes renewals.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * One of install, trial_start, subscription_start, purchase or renewal. Google excludes renewals.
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
     * Only for Meta subscription_start. Set to Purchase to send it as a purchase instead of Subscribe.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Only for Meta subscription_start. Set to Purchase to send it as a purchase instead of Subscribe.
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