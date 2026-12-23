<?php

namespace Voidhash\Generated\Core\Model;

class CreateSymbolFilesBodyJsonEncoding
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
     * The uploads whose files have been sent to storage, 1 to 100.
     *
     * @var list<string>
     */
    protected $uploadIds;
    /**
     * The uploads whose files have been sent to storage, 1 to 100.
     *
     * @return list<string>
     */
    public function getUploadIds(): array
    {
        return $this->uploadIds;
    }
    /**
     * The uploads whose files have been sent to storage, 1 to 100.
     *
     * @param list<string> $uploadIds
     *
     * @return self
     */
    public function setUploadIds(array $uploadIds): self
    {
        $this->initialized['uploadIds'] = true;
        $this->uploadIds = $uploadIds;
        return $this;
    }
}