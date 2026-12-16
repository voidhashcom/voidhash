<?php

namespace Voidhash\Generated\Core\Model;

class RevokeAdAudienceBody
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
     * Single-use Google Data Manager sign-in for this person and project. Omit for Meta.
     *
     * @var string|null
     */
    protected $authorizationId;
    /**
     * Single-use Google Data Manager sign-in for this person and project. Omit for Meta.
     *
     * @return string|null
     */
    public function getAuthorizationId(): ?string
    {
        return $this->authorizationId;
    }
    /**
     * Single-use Google Data Manager sign-in for this person and project. Omit for Meta.
     *
     * @param string|null $authorizationId
     *
     * @return self
     */
    public function setAuthorizationId(?string $authorizationId): self
    {
        $this->initialized['authorizationId'] = true;
        $this->authorizationId = $authorizationId;
        return $this;
    }
}