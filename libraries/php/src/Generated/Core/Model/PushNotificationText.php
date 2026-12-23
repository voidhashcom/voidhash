<?php

namespace Voidhash\Generated\Core\Model;

class PushNotificationText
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
     * The title in this language.
     *
     * @var string
     */
    protected $title;
    /**
     * The text in this language.
     *
     * @var string
     */
    protected $body;
    /**
     * The subtitle in this language. Without one there is no subtitle in it, whatever the push's own.
     *
     * @var string|null
     */
    protected $subtitle;
    /**
     * The title in this language.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * The title in this language.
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
     * The text in this language.
     *
     * @return string
     */
    public function getBody(): string
    {
        return $this->body;
    }
    /**
     * The text in this language.
     *
     * @param string $body
     *
     * @return self
     */
    public function setBody(string $body): self
    {
        $this->initialized['body'] = true;
        $this->body = $body;
        return $this;
    }
    /**
     * The subtitle in this language. Without one there is no subtitle in it, whatever the push's own.
     *
     * @return string|null
     */
    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }
    /**
     * The subtitle in this language. Without one there is no subtitle in it, whatever the push's own.
     *
     * @param string|null $subtitle
     *
     * @return self
     */
    public function setSubtitle(?string $subtitle): self
    {
        $this->initialized['subtitle'] = true;
        $this->subtitle = $subtitle;
        return $this;
    }
}