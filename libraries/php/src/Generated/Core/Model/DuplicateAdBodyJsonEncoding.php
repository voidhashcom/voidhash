<?php

namespace Voidhash\Generated\Core\Model;

class DuplicateAdBodyJsonEncoding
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
     * The ad group of the same ad account to copy it into, by the platform's id; its own unless given.
     *
     * @var string|null
     */
    protected $adGroupId;
    /**
     * The copy's name; the platform names it after the original unless given.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The ad group of the same ad account to copy it into, by the platform's id; its own unless given.
     *
     * @return string|null
     */
    public function getAdGroupId(): ?string
    {
        return $this->adGroupId;
    }
    /**
     * The ad group of the same ad account to copy it into, by the platform's id; its own unless given.
     *
     * @param string|null $adGroupId
     *
     * @return self
     */
    public function setAdGroupId(?string $adGroupId): self
    {
        $this->initialized['adGroupId'] = true;
        $this->adGroupId = $adGroupId;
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