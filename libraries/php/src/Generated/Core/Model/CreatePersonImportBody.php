<?php

namespace Voidhash\Generated\Core\Model;

class CreatePersonImportBody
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
     * `fill` (the default) writes only what a person lacks; `overwrite` replaces older values with the file's.
     *
     * @var string|null
     */
    protected $mode;
    /**
     * The name of the file the rows come from, at most 255 characters.
     *
     * @var string|null
     */
    protected $fileName;
    /**
     * `v1:<size in bytes>:<sha256 hex>`, the hash covering the file's first `min(size, 1 MiB)` bytes followed by its last `min(size, 1 MiB)` bytes, so an interrupted upload can tell it continues the same file.
     *
     * @var string|null
     */
    protected $fileFingerprint;
    /**
     * Any value of yours, at most 128 characters, that identifies how the file's columns map to the row's fields. Voidhash keeps it with the import and returns it, so a client continuing an upload can tell whether the mapping changed.
     *
     * @var string|null
     */
    protected $mappingFingerprint;
    /**
     * `fill` (the default) writes only what a person lacks; `overwrite` replaces older values with the file's.
     *
     * @return string|null
     */
    public function getMode(): ?string
    {
        return $this->mode;
    }
    /**
     * `fill` (the default) writes only what a person lacks; `overwrite` replaces older values with the file's.
     *
     * @param string|null $mode
     *
     * @return self
     */
    public function setMode(?string $mode): self
    {
        $this->initialized['mode'] = true;
        $this->mode = $mode;
        return $this;
    }
    /**
     * The name of the file the rows come from, at most 255 characters.
     *
     * @return string|null
     */
    public function getFileName(): ?string
    {
        return $this->fileName;
    }
    /**
     * The name of the file the rows come from, at most 255 characters.
     *
     * @param string|null $fileName
     *
     * @return self
     */
    public function setFileName(?string $fileName): self
    {
        $this->initialized['fileName'] = true;
        $this->fileName = $fileName;
        return $this;
    }
    /**
     * `v1:<size in bytes>:<sha256 hex>`, the hash covering the file's first `min(size, 1 MiB)` bytes followed by its last `min(size, 1 MiB)` bytes, so an interrupted upload can tell it continues the same file.
     *
     * @return string|null
     */
    public function getFileFingerprint(): ?string
    {
        return $this->fileFingerprint;
    }
    /**
     * `v1:<size in bytes>:<sha256 hex>`, the hash covering the file's first `min(size, 1 MiB)` bytes followed by its last `min(size, 1 MiB)` bytes, so an interrupted upload can tell it continues the same file.
     *
     * @param string|null $fileFingerprint
     *
     * @return self
     */
    public function setFileFingerprint(?string $fileFingerprint): self
    {
        $this->initialized['fileFingerprint'] = true;
        $this->fileFingerprint = $fileFingerprint;
        return $this;
    }
    /**
     * Any value of yours, at most 128 characters, that identifies how the file's columns map to the row's fields. Voidhash keeps it with the import and returns it, so a client continuing an upload can tell whether the mapping changed.
     *
     * @return string|null
     */
    public function getMappingFingerprint(): ?string
    {
        return $this->mappingFingerprint;
    }
    /**
     * Any value of yours, at most 128 characters, that identifies how the file's columns map to the row's fields. Voidhash keeps it with the import and returns it, so a client continuing an upload can tell whether the mapping changed.
     *
     * @param string|null $mappingFingerprint
     *
     * @return self
     */
    public function setMappingFingerprint(?string $mappingFingerprint): self
    {
        $this->initialized['mappingFingerprint'] = true;
        $this->mappingFingerprint = $mappingFingerprint;
        return $this;
    }
}