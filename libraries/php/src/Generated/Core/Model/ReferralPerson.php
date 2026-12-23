<?php

namespace Voidhash\Generated\Core\Model;

class ReferralPerson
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
     * The person's id, `person_...`.
     *
     * @var string
     */
    protected $personId;
    /**
     * A distinct id of the person, such as your own user id, or null.
     *
     * @var string|null
     */
    protected $distinctId;
    /**
     * The person's id, `person_...`.
     *
     * @return string
     */
    public function getPersonId(): string
    {
        return $this->personId;
    }
    /**
     * The person's id, `person_...`.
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
     * A distinct id of the person, such as your own user id, or null.
     *
     * @return string|null
     */
    public function getDistinctId(): ?string
    {
        return $this->distinctId;
    }
    /**
     * A distinct id of the person, such as your own user id, or null.
     *
     * @param string|null $distinctId
     *
     * @return self
     */
    public function setDistinctId(?string $distinctId): self
    {
        $this->initialized['distinctId'] = true;
        $this->distinctId = $distinctId;
        return $this;
    }
}