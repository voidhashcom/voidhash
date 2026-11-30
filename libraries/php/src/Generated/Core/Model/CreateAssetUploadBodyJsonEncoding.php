<?php

namespace Voidhash\Generated\Core\Model;

class CreateAssetUploadBodyJsonEncoding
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
     * The file's name, 1 to 255 characters, which the asset gets.
     *
     * @var string
     */
    protected $name;
    /**
     * The file's media type: `image/png`, `image/jpeg`, `image/webp`, `image/gif`, `video/mp4`, `video/webm`, `video/quicktime`, `application/pdf`, `text/plain` or `text/csv`.
     *
     * @var string
     */
    protected $contentType;
    /**
     * The file's exact size in bytes, up to 104857600 (100 MB). Storage takes no other.
     *
     * @var int
     */
    protected $sizeBytes;
    /**
     * The file's name, 1 to 255 characters, which the asset gets.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The file's name, 1 to 255 characters, which the asset gets.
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
     * The file's media type: `image/png`, `image/jpeg`, `image/webp`, `image/gif`, `video/mp4`, `video/webm`, `video/quicktime`, `application/pdf`, `text/plain` or `text/csv`.
     *
     * @return string
     */
    public function getContentType(): string
    {
        return $this->contentType;
    }
    /**
     * The file's media type: `image/png`, `image/jpeg`, `image/webp`, `image/gif`, `video/mp4`, `video/webm`, `video/quicktime`, `application/pdf`, `text/plain` or `text/csv`.
     *
     * @param string $contentType
     *
     * @return self
     */
    public function setContentType(string $contentType): self
    {
        $this->initialized['contentType'] = true;
        $this->contentType = $contentType;
        return $this;
    }
    /**
     * The file's exact size in bytes, up to 104857600 (100 MB). Storage takes no other.
     *
     * @return int
     */
    public function getSizeBytes(): int
    {
        return $this->sizeBytes;
    }
    /**
     * The file's exact size in bytes, up to 104857600 (100 MB). Storage takes no other.
     *
     * @param int $sizeBytes
     *
     * @return self
     */
    public function setSizeBytes(int $sizeBytes): self
    {
        $this->initialized['sizeBytes'] = true;
        $this->sizeBytes = $sizeBytes;
        return $this;
    }
}