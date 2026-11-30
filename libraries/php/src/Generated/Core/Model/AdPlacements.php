<?php

namespace Voidhash\Generated\Core\Model;

class AdPlacements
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
     * `automatic` lets the platform choose where ads show; `selected` shows them only on `publisherPlatforms`.
     *
     * @var string
     */
    protected $kind;
    /**
     * The platforms ads show on, at least one, when `kind` is `selected`.
     *
     * @var list<string>|null
     */
    protected $publisherPlatforms;
    /**
     * `automatic` lets the platform choose where ads show; `selected` shows them only on `publisherPlatforms`.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * `automatic` lets the platform choose where ads show; `selected` shows them only on `publisherPlatforms`.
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
     * The platforms ads show on, at least one, when `kind` is `selected`.
     *
     * @return list<string>|null
     */
    public function getPublisherPlatforms(): ?array
    {
        return $this->publisherPlatforms;
    }
    /**
     * The platforms ads show on, at least one, when `kind` is `selected`.
     *
     * @param list<string>|null $publisherPlatforms
     *
     * @return self
     */
    public function setPublisherPlatforms(?array $publisherPlatforms): self
    {
        $this->initialized['publisherPlatforms'] = true;
        $this->publisherPlatforms = $publisherPlatforms;
        return $this;
    }
}