<?php

namespace Voidhash\Generated\Core\Model;

class PaywallTemplateJsonEncodingProductsItem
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
     * The slug the design sells it as: its key in `templateProducts`.
     *
     * @var string
     */
    protected $slug;
    /**
     * What the design sells it as.
     *
     * @var string
     */
    protected $role;
    /**
     * The slug the design sells it as: its key in `templateProducts`.
     *
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }
    /**
     * The slug the design sells it as: its key in `templateProducts`.
     *
     * @param string $slug
     *
     * @return self
     */
    public function setSlug(string $slug): self
    {
        $this->initialized['slug'] = true;
        $this->slug = $slug;
        return $this;
    }
    /**
     * What the design sells it as.
     *
     * @return string
     */
    public function getRole(): string
    {
        return $this->role;
    }
    /**
     * What the design sells it as.
     *
     * @param string $role
     *
     * @return self
     */
    public function setRole(string $role): self
    {
        $this->initialized['role'] = true;
        $this->role = $role;
        return $this;
    }
}