<?php

namespace Voidhash\Generated\Core\Model;

class SetAgentProjectFileContentBodyJsonEncoding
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
     * The file's text, UTF-8, at most 1 MB. A file with text is Markdown (`.md`), JSON (`.json`), CSV (`.csv`) or plain text, by its name.
     *
     * @var string
     */
    protected $text;
    /**
     * The revision you read. When the file has moved on since, nothing is written (`conflict`, `agent_project_file_conflict`).
     *
     * @var int|null
     */
    protected $expectedRevision;
    /**
     * The file's text, UTF-8, at most 1 MB. A file with text is Markdown (`.md`), JSON (`.json`), CSV (`.csv`) or plain text, by its name.
     *
     * @return string
     */
    public function getText(): string
    {
        return $this->text;
    }
    /**
     * The file's text, UTF-8, at most 1 MB. A file with text is Markdown (`.md`), JSON (`.json`), CSV (`.csv`) or plain text, by its name.
     *
     * @param string $text
     *
     * @return self
     */
    public function setText(string $text): self
    {
        $this->initialized['text'] = true;
        $this->text = $text;
        return $this;
    }
    /**
     * The revision you read. When the file has moved on since, nothing is written (`conflict`, `agent_project_file_conflict`).
     *
     * @return int|null
     */
    public function getExpectedRevision(): ?int
    {
        return $this->expectedRevision;
    }
    /**
     * The revision you read. When the file has moved on since, nothing is written (`conflict`, `agent_project_file_conflict`).
     *
     * @param int|null $expectedRevision
     *
     * @return self
     */
    public function setExpectedRevision(?int $expectedRevision): self
    {
        $this->initialized['expectedRevision'] = true;
        $this->expectedRevision = $expectedRevision;
        return $this;
    }
}