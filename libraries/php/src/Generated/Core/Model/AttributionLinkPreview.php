<?php

namespace Voidhash\Generated\Core\Model;

class AttributionLinkPreview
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
     * The card's title, up to 255 characters.
     *
     * @var string
     */
    protected $title;
    /**
     * The text under it, up to 1000 characters.
     *
     * @var string|null
     */
    protected $description;
    /**
     * HTTP or HTTPS address of the card's picture, up to 2048 characters.
     *
     * @var string|null
     */
    protected $imageUrl;
    /**
     * The card's title, up to 255 characters.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * The card's title, up to 255 characters.
     *
     * @param string $title
     *
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->initialized['title'] = true;
        $this->title = $title;
        return $this;
    }
    /**
     * The text under it, up to 1000 characters.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * The text under it, up to 1000 characters.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * HTTP or HTTPS address of the card's picture, up to 2048 characters.
     *
     * @return string|null
     */
    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }
    /**
     * HTTP or HTTPS address of the card's picture, up to 2048 characters.
     *
     * @param string|null $imageUrl
     *
     * @return self
     */
    public function setImageUrl(?string $imageUrl): self
    {
        $this->initialized['imageUrl'] = true;
        $this->imageUrl = $imageUrl;
        return $this;
    }
}