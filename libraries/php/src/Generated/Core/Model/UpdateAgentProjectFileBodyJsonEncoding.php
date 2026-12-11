<?php

namespace Voidhash\Generated\Core\Model;

class UpdateAgentProjectFileBodyJsonEncoding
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
     * Its name, 1 to 255 characters without "/", unique in its folder ignoring case.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Moves it to this folder of its space; null moves it to the top.
     *
     * @var string|null
     */
    protected $parentId;
    /**
     * Its name, 1 to 255 characters without "/", unique in its folder ignoring case.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Its name, 1 to 255 characters without "/", unique in its folder ignoring case.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * Moves it to this folder of its space; null moves it to the top.
     *
     * @return string|null
     */
    public function getParentId(): ?string
    {
        return $this->parentId;
    }
    /**
     * Moves it to this folder of its space; null moves it to the top.
     *
     * @param string|null $parentId
     *
     * @return self
     */
    public function setParentId(?string $parentId): self
    {
        $this->initialized['parentId'] = true;
        $this->parentId = $parentId;
        return $this;
    }
}