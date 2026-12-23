<?php

namespace Voidhash\Generated\Core\Model;

class SdkChangeInboxBodyJsonEncoding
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
     * Ids of messages the person read, at most 200.
     *
     * @var list<string>|null
     */
    protected $readIds;
    /**
     * Ids of messages the person deleted, at most 200. They never come back.
     *
     * @var list<string>|null
     */
    protected $deletedIds;
    /**
     * Ids of messages the person read, at most 200.
     *
     * @return list<string>|null
     */
    public function getReadIds(): ?array
    {
        return $this->readIds;
    }
    /**
     * Ids of messages the person read, at most 200.
     *
     * @param list<string>|null $readIds
     *
     * @return self
     */
    public function setReadIds(?array $readIds): self
    {
        $this->initialized['readIds'] = true;
        $this->readIds = $readIds;
        return $this;
    }
    /**
     * Ids of messages the person deleted, at most 200. They never come back.
     *
     * @return list<string>|null
     */
    public function getDeletedIds(): ?array
    {
        return $this->deletedIds;
    }
    /**
     * Ids of messages the person deleted, at most 200. They never come back.
     *
     * @param list<string>|null $deletedIds
     *
     * @return self
     */
    public function setDeletedIds(?array $deletedIds): self
    {
        $this->initialized['deletedIds'] = true;
        $this->deletedIds = $deletedIds;
        return $this;
    }
}