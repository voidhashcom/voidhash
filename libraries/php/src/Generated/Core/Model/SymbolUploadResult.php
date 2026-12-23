<?php

namespace Voidhash\Generated\Core\Model;

class SymbolUploadResult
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
     * The upload.
     *
     * @var string
     */
    protected $uploadId;
    /**
     * `stored`; `pending` while the file has not reached storage or is still being checked, so ask again; or `refused`, and `message` says why.
     *
     * @var string
     */
    protected $status;
    /**
     * @var SymbolFileJsonEncoding
     */
    protected $symbolFile;
    /**
     * Why it is not stored; null when it is.
     *
     * @var string|null
     */
    protected $message;
    /**
     * The upload.
     *
     * @return string
     */
    public function getUploadId(): string
    {
        return $this->uploadId;
    }
    /**
     * The upload.
     *
     * @param string $uploadId
     *
     * @return self
     */
    public function setUploadId(string $uploadId): self
    {
        $this->initialized['uploadId'] = true;
        $this->uploadId = $uploadId;
        return $this;
    }
    /**
     * `stored`; `pending` while the file has not reached storage or is still being checked, so ask again; or `refused`, and `message` says why.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * `stored`; `pending` while the file has not reached storage or is still being checked, so ask again; or `refused`, and `message` says why.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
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
     * Why it is not stored; null when it is.
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /**
     * Why it is not stored; null when it is.
     *
     * @param string|null $message
     *
     * @return self
     */
    public function setMessage(?string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
}