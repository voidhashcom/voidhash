<?php

namespace Voidhash\Generated\Core\Model;

class CreateAssetBodyJsonEncoding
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
     * The upload whose file has been sent to storage, `upload_...`.
     *
     * @var string
     */
    protected $uploadId;
    /**
     * The upload whose file has been sent to storage, `upload_...`.
     *
     * @return string
     */
    public function getUploadId(): string
    {
        return $this->uploadId;
    }
    /**
     * The upload whose file has been sent to storage, `upload_...`.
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
}