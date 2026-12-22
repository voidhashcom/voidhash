<?php

namespace Voidhash\Generated\Core\Model;

class SdkCreateLinkInput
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
     * The path to open in the app, beginning with a single slash, up to 1024 characters.
     *
     * @var string
     */
    protected $path;
    /**
     * Public values for the app, up to 32 entries with 64-character keys and 1000-character values, and 8 KB in all.
     *
     * @var array<string, string>|null
     */
    protected $data;
    /**
     * A name for this kind of sharing, up to 255 characters, such as recipe_share. Not only digits.
     *
     * @var string|null
     */
    protected $campaign;
    /**
     * Where the person shares it, up to 255 characters, such as messages.
     *
     * @var string|null
     */
    protected $channel;
    /**
     * The card messengers and social apps show for a link.
     *
     * @var AttributionLinkPreview
     */
    protected $preview;
    /**
     * The path to open in the app, beginning with a single slash, up to 1024 characters.
     *
     * @return string
     */
    public function getPath(): string
    {
        return $this->path;
    }
    /**
     * The path to open in the app, beginning with a single slash, up to 1024 characters.
     *
     * @param string $path
     *
     * @return self
     */
    public function setPath(string $path): self
    {
        $this->initialized['path'] = true;
        $this->path = $path;
        return $this;
    }
    /**
     * Public values for the app, up to 32 entries with 64-character keys and 1000-character values, and 8 KB in all.
     *
     * @return array<string, string>|null
     */
    public function getData(): ?iterable
    {
        return $this->data;
    }
    /**
     * Public values for the app, up to 32 entries with 64-character keys and 1000-character values, and 8 KB in all.
     *
     * @param array<string, string>|null $data
     *
     * @return self
     */
    public function setData(?iterable $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * A name for this kind of sharing, up to 255 characters, such as recipe_share. Not only digits.
     *
     * @return string|null
     */
    public function getCampaign(): ?string
    {
        return $this->campaign;
    }
    /**
     * A name for this kind of sharing, up to 255 characters, such as recipe_share. Not only digits.
     *
     * @param string|null $campaign
     *
     * @return self
     */
    public function setCampaign(?string $campaign): self
    {
        $this->initialized['campaign'] = true;
        $this->campaign = $campaign;
        return $this;
    }
    /**
     * Where the person shares it, up to 255 characters, such as messages.
     *
     * @return string|null
     */
    public function getChannel(): ?string
    {
        return $this->channel;
    }
    /**
     * Where the person shares it, up to 255 characters, such as messages.
     *
     * @param string|null $channel
     *
     * @return self
     */
    public function setChannel(?string $channel): self
    {
        $this->initialized['channel'] = true;
        $this->channel = $channel;
        return $this;
    }
    /**
     * The card messengers and social apps show for a link.
     *
     * @return AttributionLinkPreview
     */
    public function getPreview(): AttributionLinkPreview
    {
        return $this->preview;
    }
    /**
     * The card messengers and social apps show for a link.
     *
     * @param AttributionLinkPreview $preview
     *
     * @return self
     */
    public function setPreview(AttributionLinkPreview $preview): self
    {
        $this->initialized['preview'] = true;
        $this->preview = $preview;
        return $this;
    }
}