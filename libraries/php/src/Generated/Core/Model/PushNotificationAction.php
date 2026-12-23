<?php

namespace Voidhash\Generated\Core\Model;

class PushNotificationAction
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
     * What the app is told was pressed: 1 to 64 letters, digits, dashes or underscores, unique within the push.
     *
     * @var string
     */
    protected $id;
    /**
     * The button's text, at most 40 characters.
     *
     * @var string
     */
    protected $title;
    /**
     * The address the app is given when it is pressed, instead of the push's `url`.
     *
     * @var string|null
     */
    protected $url;
    /**
     * Whether it does something that can't be undone; Apple devices show it in red. Defaults to `false`.
     *
     * @var bool|null
     */
    protected $isDestructive;
    /**
     * What the app is told was pressed: 1 to 64 letters, digits, dashes or underscores, unique within the push.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * What the app is told was pressed: 1 to 64 letters, digits, dashes or underscores, unique within the push.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The button's text, at most 40 characters.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * The button's text, at most 40 characters.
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
     * The address the app is given when it is pressed, instead of the push's `url`.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * The address the app is given when it is pressed, instead of the push's `url`.
     *
     * @param string|null $url
     *
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * Whether it does something that can't be undone; Apple devices show it in red. Defaults to `false`.
     *
     * @return bool|null
     */
    public function getIsDestructive(): ?bool
    {
        return $this->isDestructive;
    }
    /**
     * Whether it does something that can't be undone; Apple devices show it in red. Defaults to `false`.
     *
     * @param bool|null $isDestructive
     *
     * @return self
     */
    public function setIsDestructive(?bool $isDestructive): self
    {
        $this->initialized['isDestructive'] = true;
        $this->isDestructive = $isDestructive;
        return $this;
    }
}