<?php

namespace Voidhash\Generated\Core\Model;

class DuplicateAdCampaignBodyJsonEncoding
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
     * The copy's name; the platform names it after the original unless given.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The copy's name; the platform names it after the original unless given.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The copy's name; the platform names it after the original unless given.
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