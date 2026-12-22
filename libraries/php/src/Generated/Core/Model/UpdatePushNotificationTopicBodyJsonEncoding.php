<?php

namespace Voidhash\Generated\Core\Model;

class UpdatePushNotificationTopicBodyJsonEncoding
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
     * The new name, at most 100 characters.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The new description, at most 500 characters; null removes it.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Whether people who never chose get the topic's pushes. A change applies to all of them at once; people who chose keep their choice.
     *
     * @var bool|null
     */
    protected $isSubscribedByDefault;
    /**
     * The new name, at most 100 characters.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The new name, at most 100 characters.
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
    /**
     * The new description, at most 500 characters; null removes it.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * The new description, at most 500 characters; null removes it.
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
     * Whether people who never chose get the topic's pushes. A change applies to all of them at once; people who chose keep their choice.
     *
     * @return bool|null
     */
    public function getIsSubscribedByDefault(): ?bool
    {
        return $this->isSubscribedByDefault;
    }
    /**
     * Whether people who never chose get the topic's pushes. A change applies to all of them at once; people who chose keep their choice.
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