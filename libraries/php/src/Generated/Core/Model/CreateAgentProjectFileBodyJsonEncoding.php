<?php

namespace Voidhash\Generated\Core\Model;

class CreateAgentProjectFileBodyJsonEncoding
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
     * The agent project to make it in, `ap_...`.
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
     * The folder to make it in; the top of the space when left out or null.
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
     * Its name, 1 to 255 characters without "/", unique in its folder ignoring case.
     *
     * @var string
     */
    protected $name;
    /**
     * The file's text, UTF-8, at most 1 MB. A file with text is Markdown (`.md`), JSON (`.json`), CSV (`.csv`) or plain text, by its name.
     *
     * @var string|null
     */
    protected $content;
    /**
     * The agent project to make it in, `ap_...`.
     *
     * @return string
     */
    public function getAgentProjectId(): string
    {
        return $this->agentProjectId;
    }
    /**
     * The agent project to make it in, `ap_...`.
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
     * The folder to make it in; the top of the space when left out or null.
     *
     * @return string|null
     */
    public function getParentId(): ?string
    {
        return $this->parentId;
    }
    /**
     * The folder to make it in; the top of the space when left out or null.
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
     * Its name, 1 to 255 characters without "/", unique in its folder ignoring case.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Its name, 1 to 255 characters without "/", unique in its folder ignoring case.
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
     * The file's text, UTF-8, at most 1 MB. A file with text is Markdown (`.md`), JSON (`.json`), CSV (`.csv`) or plain text, by its name.
     *
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }
    /**
     * The file's text, UTF-8, at most 1 MB. A file with text is Markdown (`.md`), JSON (`.json`), CSV (`.csv`) or plain text, by its name.
     *
     * @param string|null $content
     *
     * @return self
     */
    public function setContent(?string $content): self
    {
        $this->initialized['content'] = true;
        $this->content = $content;
        return $this;
    }
}