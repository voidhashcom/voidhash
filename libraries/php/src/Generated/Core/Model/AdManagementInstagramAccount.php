<?php

namespace Voidhash\Generated\Core\Model;

class AdManagementInstagramAccount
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
     * The Instagram account's id.
     *
     * @var string
     */
    protected $id;
    /**
     * Its username, without the @; null when the platform gives none.
     *
     * @var string|null
     */
    protected $username;
    /**
     * The Instagram account's id.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The Instagram account's id.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * Its username, without the @; null when the platform gives none.
     *
     * @return string|null
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }
    /**
     * Its username, without the @; null when the platform gives none.
     *
     * @param string|null $username
     *
     * @return self
     */
    public function setUsername(?string $username): self
    {
        $this->initialized['username'] = true;
        $this->username = $username;
        return $this;
    }
}