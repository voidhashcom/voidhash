<?php

namespace Voidhash\Generated\Core\Model;

class PushNotificationTopicJsonEncoding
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
     * The project the topic belongs to.
     *
     * @var string
     */
    protected $projectId;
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
     * Whether people who never chose get the topic's pushes.
     *
     * @var bool
     */
    protected $isSubscribedByDefault;
    /**
     * Whether the topic is archived: apps no longer offer it, and nothing can be sent about it.
     *
     * @var bool
     */
    protected $isArchived;
    /**
     * @var string
     */
    protected $createdAt;
    /**
     * @var string
     */
    protected $updatedAt;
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
     * The project the topic belongs to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project the topic belongs to.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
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
     * Whether people who never chose get the topic's pushes.
     *
     * @return bool
     */
    public function getIsSubscribedByDefault(): bool
    {
        return $this->isSubscribedByDefault;
    }
    /**
     * Whether people who never chose get the topic's pushes.
     *
     * @param bool $isSubscribedByDefault
     *
     * @return self
     */
    public function setIsSubscribedByDefault(bool $isSubscribedByDefault): self
    {
        $this->initialized['isSubscribedByDefault'] = true;
        $this->isSubscribedByDefault = $isSubscribedByDefault;
        return $this;
    }
    /**
     * Whether the topic is archived: apps no longer offer it, and nothing can be sent about it.
     *
     * @return bool
     */
    public function getIsArchived(): bool
    {
        return $this->isArchived;
    }
    /**
     * Whether the topic is archived: apps no longer offer it, and nothing can be sent about it.
     *
     * @param bool $isArchived
     *
     * @return self
     */
    public function setIsArchived(bool $isArchived): self
    {
        $this->initialized['isArchived'] = true;
        $this->isArchived = $isArchived;
        return $this;
    }
    /**
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * @return string
     */
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    /**
     * @param string $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(string $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
}