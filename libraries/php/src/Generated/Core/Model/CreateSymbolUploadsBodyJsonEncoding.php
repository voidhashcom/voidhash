<?php

namespace Voidhash\Generated\Core\Model;

class CreateSymbolUploadsBodyJsonEncoding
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
     * The files to upload, 1 to 100.
     *
     * @var list<NewSymbolFileJsonEncoding>
     */
    protected $files;
    /**
     * The files to upload, 1 to 100.
     *
     * @return list<NewSymbolFileJsonEncoding>
     */
    public function getFiles(): array
    {
        return $this->files;
    }
    /**
     * The files to upload, 1 to 100.
     *
     * @param list<NewSymbolFileJsonEncoding> $files
     *
     * @return self
     */
    public function setFiles(array $files): self
    {
        $this->initialized['files'] = true;
        $this->files = $files;
        return $this;
    }
}