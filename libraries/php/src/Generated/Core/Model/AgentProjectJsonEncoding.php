<?php

namespace Voidhash\Generated\Core\Model;

class AgentProjectJsonEncoding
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
     * The agent project's id, `ap_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * Its agent's key, unique in the project, as mentions and agent tools name it.
     *
     * @var string
     */
    protected $key;
    /**
     * Its name, up to 80 characters.
     *
     * @var string
     */
    protected $name;
    /**
     * Its one board's id, which `boards.*` work on. In a list it is null until someone first opens the board; reading the agent project opens it.
     *
     * @var string|null
     */
    protected $boardId;
    /**
     * Whether it is archived: kept with its files and board, but no longer working.
     *
     * @var bool
     */
    protected $isArchived;
    /**
     * @var string
     */
    protected $createdAt;
    /**
     * The agent project's id, `ap_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The agent project's id, `ap_...`.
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
     * Its agent's key, unique in the project, as mentions and agent tools name it.
     *
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }
    /**
     * Its agent's key, unique in the project, as mentions and agent tools name it.
     *
     * @param string $key
     *
     * @return self
     */
    public function setKey(string $key): self
    {
        $this->initialized['key'] = true;
        $this->key = $key;
        return $this;
    }
    /**
     * Its name, up to 80 characters.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Its name, up to 80 characters.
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
     * Its one board's id, which `boards.*` work on. In a list it is null until someone first opens the board; reading the agent project opens it.
     *
     * @return string|null
     */
    public function getBoardId(): ?string
    {
        return $this->boardId;
    }
    /**
     * Its one board's id, which `boards.*` work on. In a list it is null until someone first opens the board; reading the agent project opens it.
     *
     * @param string|null $boardId
     *
     * @return self
     */
    public function setBoardId(?string $boardId): self
    {
        $this->initialized['boardId'] = true;
        $this->boardId = $boardId;
        return $this;
    }
    /**
     * Whether it is archived: kept with its files and board, but no longer working.
     *
     * @return bool
     */
    public function getIsArchived(): bool
    {
        return $this->isArchived;
    }
    /**
     * Whether it is archived: kept with its files and board, but no longer working.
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
}