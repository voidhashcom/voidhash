<?php

namespace Voidhash\Generated\Core\Model;

class AgentProjectFileWithPathJsonEncoding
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
     * The file's id, `apf_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The agent project it belongs to, `ap_...`.
     *
     * @var string
     */
    protected $agentProjectId;
    /**
     * Which of an agent project's spaces: `project`, shared by everyone in it and its agent, or `user`, the caller's own, which nobody else sees.
     *
     * @var string
     */
    protected $space;
    /**
     * The folder it is in; null at the top of its space.
     *
     * @var string|null
     */
    protected $parentId;
    /**
     * A `folder`, or a `file` with content.
     *
     * @var string
     */
    protected $kind;
    /**
     * Its name.
     *
     * @var string
     */
    protected $name;
    /**
     * A file's media type, such as `text/markdown`; null for a folder.
     *
     * @var string|null
     */
    protected $contentType;
    /**
     * A file's size in bytes; null for a folder.
     *
     * @var int|null
     */
    protected $sizeBytes;
    /**
     * Starts at 0 and moves on by one each time a file's content is replaced; send it as `expectedRevision` to replace the content only if nobody did since.
     *
     * @var int
     */
    protected $revision;
    /**
     * Who did it: `user:<id>` for a person, `bot:<key>` for an agent.
     *
     * @var string
     */
    protected $createdBy;
    /**
     * Who did it: `user:<id>` for a person, `bot:<key>` for an agent.
     *
     * @var string
     */
    protected $updatedBy;
    /**
     * @var string
     */
    protected $createdAt;
    /**
     * @var string
     */
    protected $updatedAt;
    /**
     * When it was moved to the trash; null when it isn't there.
     *
     * @var string|null
     */
    protected $archivedAt;
    /**
     * The folders above it, the top of its space first; empty at the top.
     *
     * @var list<AgentProjectFilePathEntryJsonEncoding>
     */
    protected $path;
    /**
     * The file's id, `apf_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The file's id, `apf_...`.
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
     * The agent project it belongs to, `ap_...`.
     *
     * @return string
     */
    public function getAgentProjectId(): string
    {
        return $this->agentProjectId;
    }
    /**
     * The agent project it belongs to, `ap_...`.
     *
     * @param string $agentProjectId
     *
     * @return self
     */
    public function setAgentProjectId(string $agentProjectId): self
    {
        $this->initialized['agentProjectId'] = true;
        $this->agentProjectId = $agentProjectId;
        return $this;
    }
    /**
     * Which of an agent project's spaces: `project`, shared by everyone in it and its agent, or `user`, the caller's own, which nobody else sees.
     *
     * @return string
     */
    public function getSpace(): string
    {
        return $this->space;
    }
    /**
     * Which of an agent project's spaces: `project`, shared by everyone in it and its agent, or `user`, the caller's own, which nobody else sees.
     *
     * @param string $space
     *
     * @return self
     */
    public function setSpace(string $space): self
    {
        $this->initialized['space'] = true;
        $this->space = $space;
        return $this;
    }
    /**
     * The folder it is in; null at the top of its space.
     *
     * @return string|null
     */
    public function getParentId(): ?string
    {
        return $this->parentId;
    }
    /**
     * The folder it is in; null at the top of its space.
     *
     * @param string|null $parentId
     *
     * @return self
     */
    public function setParentId(?string $parentId): self
    {
        $this->initialized['parentId'] = true;
        $this->parentId = $parentId;
        return $this;
    }
    /**
     * A `folder`, or a `file` with content.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * A `folder`, or a `file` with content.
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
     * Its name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Its name.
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
     * A file's media type, such as `text/markdown`; null for a folder.
     *
     * @return string|null
     */
    public function getContentType(): ?string
    {
        return $this->contentType;
    }
    /**
     * A file's media type, such as `text/markdown`; null for a folder.
     *
     * @param string|null $contentType
     *
     * @return self
     */
    public function setContentType(?string $contentType): self
    {
        $this->initialized['contentType'] = true;
        $this->contentType = $contentType;
        return $this;
    }
    /**
     * A file's size in bytes; null for a folder.
     *
     * @return int|null
     */
    public function getSizeBytes(): ?int
    {
        return $this->sizeBytes;
    }
    /**
     * A file's size in bytes; null for a folder.
     *
     * @param int|null $sizeBytes
     *
     * @return self
     */
    public function setSizeBytes(?int $sizeBytes): self
    {
        $this->initialized['sizeBytes'] = true;
        $this->sizeBytes = $sizeBytes;
        return $this;
    }
    /**
     * Starts at 0 and moves on by one each time a file's content is replaced; send it as `expectedRevision` to replace the content only if nobody did since.
     *
     * @return int
     */
    public function getRevision(): int
    {
        return $this->revision;
    }
    /**
     * Starts at 0 and moves on by one each time a file's content is replaced; send it as `expectedRevision` to replace the content only if nobody did since.
     *
     * @param int $revision
     *
     * @return self
     */
    public function setRevision(int $revision): self
    {
        $this->initialized['revision'] = true;
        $this->revision = $revision;
        return $this;
    }
    /**
     * Who did it: `user:<id>` for a person, `bot:<key>` for an agent.
     *
     * @return string
     */
    public function getCreatedBy(): string
    {
        return $this->createdBy;
    }
    /**
     * Who did it: `user:<id>` for a person, `bot:<key>` for an agent.
     *
     * @param string $createdBy
     *
     * @return self
     */
    public function setCreatedBy(string $createdBy): self
    {
        $this->initialized['createdBy'] = true;
        $this->createdBy = $createdBy;
        return $this;
    }
    /**
     * Who did it: `user:<id>` for a person, `bot:<key>` for an agent.
     *
     * @return string
     */
    public function getUpdatedBy(): string
    {
        return $this->updatedBy;
    }
    /**
     * Who did it: `user:<id>` for a person, `bot:<key>` for an agent.
     *
     * @param string $updatedBy
     *
     * @return self
     */
    public function setUpdatedBy(string $updatedBy): self
    {
        $this->initialized['updatedBy'] = true;
        $this->updatedBy = $updatedBy;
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
    /**
     * When it was moved to the trash; null when it isn't there.
     *
     * @return string|null
     */
    public function getArchivedAt(): ?string
    {
        return $this->archivedAt;
    }
    /**
     * When it was moved to the trash; null when it isn't there.
     *
     * @param string|null $archivedAt
     *
     * @return self
     */
    public function setArchivedAt(?string $archivedAt): self
    {
        $this->initialized['archivedAt'] = true;
        $this->archivedAt = $archivedAt;
        return $this;
    }
    /**
     * The folders above it, the top of its space first; empty at the top.
     *
     * @return list<AgentProjectFilePathEntryJsonEncoding>
     */
    public function getPath(): array
    {
        return $this->path;
    }
    /**
     * The folders above it, the top of its space first; empty at the top.
     *
     * @param list<AgentProjectFilePathEntryJsonEncoding> $path
     *
     * @return self
     */
    public function setPath(array $path): self
    {
        $this->initialized['path'] = true;
        $this->path = $path;
        return $this;
    }
}