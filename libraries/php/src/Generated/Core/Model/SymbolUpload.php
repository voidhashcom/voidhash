<?php

namespace Voidhash\Generated\Core\Model;

class SymbolUpload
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
     * @var SymbolFileJsonEncoding
     */
    protected $symbolFile;
    /**
     * The request that sends a file to storage.
     *
     * @var SymbolUploadTransfer
     */
    protected $upload;
    /**
     * @return SymbolFileJsonEncoding
     */
    public function getSymbolFile(): SymbolFileJsonEncoding
    {
        return $this->symbolFile;
    }
    /**
     * @param SymbolFileJsonEncoding $symbolFile
     *
     * @return self
     */
    public function setSymbolFile(SymbolFileJsonEncoding $symbolFile): self
    {
        $this->initialized['symbolFile'] = true;
        $this->symbolFile = $symbolFile;
        return $this;
    }
    /**
     * The request that sends a file to storage.
     *
     * @return SymbolUploadTransfer
     */
    public function getUpload(): SymbolUploadTransfer
    {
        return $this->upload;
    }
    /**
     * The request that sends a file to storage.
     *
     * @param SymbolUploadTransfer $upload
     *
     * @return self
     */
    public function setUpload(SymbolUploadTransfer $upload): self
    {
        $this->initialized['upload'] = true;
        $this->upload = $upload;
        return $this;
    }
}