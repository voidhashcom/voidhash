<?php

namespace Voidhash\Generated\Core\Model;

class PersonRefundPreference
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
     * The person, `person_...`.
     *
     * @var string
     */
    protected $personId;
    /**
     * The store environment of the purchases it applies to.
     *
     * @var string
     */
    protected $environment;
    /**
     * What the store is told whatever the policies say; null when the policies decide.
     *
     * @var string|null
     */
    protected $preference;
    /**
     * When it was last set, as an ISO 8601 timestamp; null when it isn't set.
     *
     * @var string|null
     */
    protected $updatedAt;
    /**
     * The person, `person_...`.
     *
     * @return string
     */
    public function getPersonId(): string
    {
        return $this->personId;
    }
    /**
     * The person, `person_...`.
     *
     * @param string $personId
     *
     * @return self
     */
    public function setPersonId(string $personId): self
    {
        $this->initialized['personId'] = true;
        $this->personId = $personId;
        return $this;
    }
    /**
     * The store environment of the purchases it applies to.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * The store environment of the purchases it applies to.
     *
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * What the store is told whatever the policies say; null when the policies decide.
     *
     * @return string|null
     */
    public function getPreference(): ?string
    {
        return $this->preference;
    }
    /**
     * What the store is told whatever the policies say; null when the policies decide.
     *
     * @param string|null $preference
     *
     * @return self
     */
    public function setPreference(?string $preference): self
    {
        $this->initialized['preference'] = true;
        $this->preference = $preference;
        return $this;
    }
    /**
     * When it was last set, as an ISO 8601 timestamp; null when it isn't set.
     *
     * @return string|null
     */
    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }
    /**
     * When it was last set, as an ISO 8601 timestamp; null when it isn't set.
     *
     * @param string|null $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(?string $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
}