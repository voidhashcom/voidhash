<?php

namespace Voidhash\Generated\Core\Model;

class SetRefundPreferenceBodyJsonEncoding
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
     * @var string|null
     */
    protected $personId;
    /**
     * A distinct id of the person, such as your own user id.
     *
     * @var string|null
     */
    protected $distinctId;
    /**
     * What to tell the store about this person's refund requests, whatever your policies say: `grant`, `decline`, `grant_prorated` for auto-renewable subscriptions, or `none` to send the facts without a preference.
     *
     * @var string
     */
    protected $preference;
    /**
     * The person's id, `person_...`.
     *
     * @return string|null
     */
    public function getPersonId(): ?string
    {
        return $this->personId;
    }
    /**
     * The person's id, `person_...`.
     *
     * @param string|null $personId
     *
     * @return self
     */
    public function setPersonId(?string $personId): self
    {
        $this->initialized['personId'] = true;
        $this->personId = $personId;
        return $this;
    }
    /**
     * A distinct id of the person, such as your own user id.
     *
     * @return string|null
     */
    public function getDistinctId(): ?string
    {
        return $this->distinctId;
    }
    /**
     * A distinct id of the person, such as your own user id.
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
    /**
     * What to tell the store about this person's refund requests, whatever your policies say: `grant`, `decline`, `grant_prorated` for auto-renewable subscriptions, or `none` to send the facts without a preference.
     *
     * @return string
     */
    public function getPreference(): string
    {
        return $this->preference;
    }
    /**
     * What to tell the store about this person's refund requests, whatever your policies say: `grant`, `decline`, `grant_prorated` for auto-renewable subscriptions, or `none` to send the facts without a preference.
     *
     * @param string $preference
     *
     * @return self
     */
    public function setPreference(string $preference): self
    {
        $this->initialized['preference'] = true;
        $this->preference = $preference;
        return $this;
    }
}