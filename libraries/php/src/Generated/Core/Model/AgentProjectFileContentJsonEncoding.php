<?php

namespace Voidhash\Generated\Core\Model;

class AgentProjectFileContentJsonEncoding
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
     * @var AgentProjectFileJsonEncoding
     */
    protected $file;
    /**
     * The text of a text file of at most 1 MB; null for any other file.
     *
     * @var string|null
     */
    protected $text;
    /**
     * A signed link to the file's bytes, valid until `downloadUrlExpiresAt`.
     *
     * @var string
     */
    protected $downloadUrl;
    /**
     * @var string
     */
    protected $downloadUrlExpiresAt;
    /**
     * @return AgentProjectFileJsonEncoding
     */
    public function getFile(): AgentProjectFileJsonEncoding
    {
        return $this->file;
    }
    /**
     * @param AgentProjectFileJsonEncoding $file
     *
     * @return self
     */
    public function setFile(AgentProjectFileJsonEncoding $file): self
    {
        $this->initialized['file'] = true;
        $this->file = $file;
        return $this;
    }
    /**
     * The text of a text file of at most 1 MB; null for any other file.
     *
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text;
    }
    /**
     * The text of a text file of at most 1 MB; null for any other file.
     *
     * @param string|null $text
     *
     * @return self
     */
    public function setText(?string $text): self
    {
        $this->initialized['text'] = true;
        $this->text = $text;
        return $this;
    }
    /**
     * A signed link to the file's bytes, valid until `downloadUrlExpiresAt`.
     *
     * @return string
     */
    public function getDownloadUrl(): string
    {
        return $this->downloadUrl;
    }
    /**
     * A signed link to the file's bytes, valid until `downloadUrlExpiresAt`.
     *
     * @param string $downloadUrl
     *
     * @return self
     */
    public function setDownloadUrl(string $downloadUrl): self
    {
        $this->initialized['downloadUrl'] = true;
        $this->downloadUrl = $downloadUrl;
        return $this;
    }
    /**
     * @return string
     */
    public function getDownloadUrlExpiresAt(): string
    {
        return $this->downloadUrlExpiresAt;
    }
    /**
     * @param string $downloadUrlExpiresAt
     *
     * @return self
     */
    public function setDownloadUrlExpiresAt(string $downloadUrlExpiresAt): self
    {
        $this->initialized['downloadUrlExpiresAt'] = true;
        $this->downloadUrlExpiresAt = $downloadUrlExpiresAt;
        return $this;
    }
}