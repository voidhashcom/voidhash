<?php

namespace Voidhash\Generated\Core\Model;

class SdkPushTopicJsonEncoding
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
     * The topic's id, `push_topic_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The topic's name, as people see it in your app's settings.
     *
     * @var string
     */
    protected $name;
    /**
     * What the topic's pushes are about, for people choosing; null without one.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Whether the person gets the topic's pushes: their choice, or else the default.
     *
     * @var bool
     */
    protected $isSubscribed;
    /**
     * The topic's id, `push_topic_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The topic's id, `push_topic_...`.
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
     * The topic's name, as people see it in your app's settings.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The topic's name, as people see it in your app's settings.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * What the topic's pushes are about, for people choosing; null without one.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * What the topic's pushes are about, for people choosing; null without one.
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
     * Whether the person gets the topic's pushes: their choice, or else the default.
     *
     * @return bool
     */
    public function getIsSubscribed(): bool
    {
        return $this->isSubscribed;
    }
    /**
     * Whether the person gets the topic's pushes: their choice, or else the default.
     *
     * @param bool $isSubscribed
     *
     * @return self
     */
    public function setIsSubscribed(bool $isSubscribed): self
    {
        $this->initialized['isSubscribed'] = true;
        $this->isSubscribed = $isSubscribed;
        return $this;
    }
}