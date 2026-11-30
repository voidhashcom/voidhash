<?php

namespace Voidhash\Generated\Core\Model;

class DuplicateAdGroupBodyJsonEncoding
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
     * The campaign of the same ad account to copy it into, by the platform's id; its own unless given.
     *
     * @var string|null
     */
    protected $campaignId;
    /**
     * The copy's name; the platform names it after the original unless given.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The campaign of the same ad account to copy it into, by the platform's id; its own unless given.
     *
     * @return string|null
     */
    public function getCampaignId(): ?string
    {
        return $this->campaignId;
    }
    /**
     * The campaign of the same ad account to copy it into, by the platform's id; its own unless given.
     *
     * @param string|null $campaignId
     *
     * @return self
     */
    public function setCampaignId(?string $campaignId): self
    {
        $this->initialized['campaignId'] = true;
        $this->campaignId = $campaignId;
        return $this;
    }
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