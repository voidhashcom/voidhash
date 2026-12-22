<?php

namespace Voidhash\Generated\Core\Model;

class CreatePushNotificationTopicBodyJsonEncoding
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
     * The topic's name, as people see it in your app's settings; at most 100 characters.
     *
     * @var string
     */
    protected $name;
    /**
     * What the topic's pushes are about, for people choosing; at most 500 characters.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Whether people who never chose get the topic's pushes. Defaults to `true`.
     *
     * @var bool|null
     */
    protected $isSubscribedByDefault;
    /**
     * The topic's name, as people see it in your app's settings; at most 100 characters.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The topic's name, as people see it in your app's settings; at most 100 characters.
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
     * What the topic's pushes are about, for people choosing; at most 500 characters.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * What the topic's pushes are about, for people choosing; at most 500 characters.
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
     * Whether people who never chose get the topic's pushes. Defaults to `true`.
     *
     * @return bool|null
     */
    public function getIsSubscribedByDefault(): ?bool
    {
        return $this->isSubscribedByDefault;
    }
    /**
     * Whether people who never chose get the topic's pushes. Defaults to `true`.
     *
     * @param bool|null $isSubscribedByDefault
     *
     * @return self
     */
    public function setIsSubscribedByDefault(?bool $isSubscribedByDefault): self
    {
        $this->initialized['isSubscribedByDefault'] = true;
        $this->isSubscribedByDefault = $isSubscribedByDefault;
        return $this;
    }
}