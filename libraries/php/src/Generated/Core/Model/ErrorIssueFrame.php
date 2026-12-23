<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssueFrame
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
     * The function called; absent without symbols.
     *
     * @var string|null
     */
    protected $function;
    /**
     * The class or package it belongs to.
     *
     * @var string|null
     */
    protected $module;
    /**
     * The file, as the build that ran names it.
     *
     * @var string|null
     */
    protected $file;
    /**
     * The line in `file`.
     *
     * @var int|null
     */
    protected $line;
    /**
     * The column in `line`.
     *
     * @var int|null
     */
    protected $column;
    /**
     * The native binary the call was in.
     *
     * @var string|null
     */
    protected $image;
    /**
     * The id of that binary's build: its UUID on iOS, its build id on Android. For a script, the debug id it was given.
     *
     * @var string|null
     */
    protected $imageId;
    /**
     * Where in the binary the call was, in bytes.
     *
     * @var int|null
     */
    protected $offset;
    /**
     * The call as the build that ran named it. Only on a call that uploaded symbols translated; calls the compiler inlined into one have the same.
     *
     * @var ErrorIssueCompiledFrame
     */
    protected $compiled;
    /**
     * Whether the app's own code made the call, rather than a library or the system.
     *
     * @var bool
     */
    protected $isInApp;
    /**
     * The function called; absent without symbols.
     *
     * @return string|null
     */
    public function getFunction(): ?string
    {
        return $this->function;
    }
    /**
     * The function called; absent without symbols.
     *
     * @param string|null $function
     *
     * @return self
     */
    public function setFunction(?string $function): self
    {
        $this->initialized['function'] = true;
        $this->function = $function;
        return $this;
    }
    /**
     * The class or package it belongs to.
     *
     * @return string|null
     */
    public function getModule(): ?string
    {
        return $this->module;
    }
    /**
     * The class or package it belongs to.
     *
     * @param string|null $module
     *
     * @return self
     */
    public function setModule(?string $module): self
    {
        $this->initialized['module'] = true;
        $this->module = $module;
        return $this;
    }
    /**
     * The file, as the build that ran names it.
     *
     * @return string|null
     */
    public function getFile(): ?string
    {
        return $this->file;
    }
    /**
     * The file, as the build that ran names it.
     *
     * @param string|null $file
     *
     * @return self
     */
    public function setFile(?string $file): self
    {
        $this->initialized['file'] = true;
        $this->file = $file;
        return $this;
    }
    /**
     * The line in `file`.
     *
     * @return int|null
     */
    public function getLine(): ?int
    {
        return $this->line;
    }
    /**
     * The line in `file`.
     *
     * @param int|null $line
     *
     * @return self
     */
    public function setLine(?int $line): self
    {
        $this->initialized['line'] = true;
        $this->line = $line;
        return $this;
    }
    /**
     * The column in `line`.
     *
     * @return int|null
     */
    public function getColumn(): ?int
    {
        return $this->column;
    }
    /**
     * The column in `line`.
     *
     * @param int|null $column
     *
     * @return self
     */
    public function setColumn(?int $column): self
    {
        $this->initialized['column'] = true;
        $this->column = $column;
        return $this;
    }
    /**
     * The native binary the call was in.
     *
     * @return string|null
     */
    public function getImage(): ?string
    {
        return $this->image;
    }
    /**
     * The native binary the call was in.
     *
     * @param string|null $image
     *
     * @return self
     */
    public function setImage(?string $image): self
    {
        $this->initialized['image'] = true;
        $this->image = $image;
        return $this;
    }
    /**
     * The id of that binary's build: its UUID on iOS, its build id on Android. For a script, the debug id it was given.
     *
     * @return string|null
     */
    public function getImageId(): ?string
    {
        return $this->imageId;
    }
    /**
     * The id of that binary's build: its UUID on iOS, its build id on Android. For a script, the debug id it was given.
     *
     * @param string|null $imageId
     *
     * @return self
     */
    public function setImageId(?string $imageId): self
    {
        $this->initialized['imageId'] = true;
        $this->imageId = $imageId;
        return $this;
    }
    /**
     * Where in the binary the call was, in bytes.
     *
     * @return int|null
     */
    public function getOffset(): ?int
    {
        return $this->offset;
    }
    /**
     * Where in the binary the call was, in bytes.
     *
     * @param int|null $offset
     *
     * @return self
     */
    public function setOffset(?int $offset): self
    {
        $this->initialized['offset'] = true;
        $this->offset = $offset;
        return $this;
    }
    /**
     * The call as the build that ran named it. Only on a call that uploaded symbols translated; calls the compiler inlined into one have the same.
     *
     * @return ErrorIssueCompiledFrame
     */
    public function getCompiled(): ErrorIssueCompiledFrame
    {
        return $this->compiled;
    }
    /**
     * The call as the build that ran named it. Only on a call that uploaded symbols translated; calls the compiler inlined into one have the same.
     *
     * @param ErrorIssueCompiledFrame $compiled
     *
     * @return self
     */
    public function setCompiled(ErrorIssueCompiledFrame $compiled): self
    {
        $this->initialized['compiled'] = true;
        $this->compiled = $compiled;
        return $this;
    }
    /**
     * Whether the app's own code made the call, rather than a library or the system.
     *
     * @return bool
     */
    public function getIsInApp(): bool
    {
        return $this->isInApp;
    }
    /**
     * Whether the app's own code made the call, rather than a library or the system.
     *
     * @param bool $isInApp
     *
     * @return self
     */
    public function setIsInApp(bool $isInApp): self
    {
        $this->initialized['isInApp'] = true;
        $this->isInApp = $isInApp;
        return $this;
    }
}