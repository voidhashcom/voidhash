<?php

namespace Voidhash\Generated\Core\Model;

class CreateAdImageBodyJsonEncoding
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
     * The asset of the project's library to register, a JPEG or PNG of up to 30 MB; `POST /assets/uploads` adds one.
     *
     * @var string
     */
    protected $assetId;
    /**
     * The asset of the project's library to register, a JPEG or PNG of up to 30 MB; `POST /assets/uploads` adds one.
     *
     * @return string
     */
    public function getAssetId(): string
    {
        return $this->assetId;
    }
    /**
     * The asset of the project's library to register, a JPEG or PNG of up to 30 MB; `POST /assets/uploads` adds one.
     *
     * @param string $assetId
     *
     * @return self
     */
    public function setAssetId(string $assetId): self
    {
        $this->initialized['assetId'] = true;
        $this->assetId = $assetId;
        return $this;
    }
}