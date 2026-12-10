<?php

namespace Voidhash\Generated\Core\Model;

class PersonImportRow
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
     * The line of the file the row came from, the header being line 1, at most 2,147,483,647. Unique within an import: a row sent again for the same line changes nothing.
     *
     * @var int
     */
    protected $rowNumber;
    /**
     * Your id for the person, as your app identifies them to the SDK: 1 to 255 characters, not an anonymous id.
     *
     * @var string
     */
    protected $distinctId;
    /**
     * Their email address, at most 255 characters. Left out when empty.
     *
     * @var string|null
     */
    protected $email;
    /**
     * Their name, at most 255 characters. Left out when empty.
     *
     * @var string|null
     */
    protected $name;
    /**
     * When they signed up, as an ISO 8601 date (midnight UTC) or date-time; not in the future, not before 1990. A time without an offset is UTC.
     *
     * @var string|null
     */
    protected $signedUpAt;
    /**
     * Traits to set, at most 100: names of 1 to 100 characters, not starting with `$`, and values that are text of at most 1,000 characters, finite numbers or booleans.
     *
     * @var array<string, mixed>|null
     */
    protected $traits;
    /**
     * A push device to link to the person. A token another person owns stays theirs, and one the push service reported dead is not brought back; either applies the row's other fields with a warning. A token delivers only through your own push credentials: an FCM token to the Firebase project it was made for, an APNs token to its app and environment, an Expo push token to the Expo project it was made for.
     *
     * @var PersonImportDevice
     */
    protected $device;
    /**
     * The id of their Stripe customer (`cus_…`), so purchases Stripe reports for that customer are theirs. A customer that belongs to another person stays theirs, with a warning; one Voidhash only knew from Stripe so far is merged into this person, with its purchases and access.
     *
     * @var string|null
     */
    protected $stripeCustomerId;
    /**
     * The line of the file the row came from, the header being line 1, at most 2,147,483,647. Unique within an import: a row sent again for the same line changes nothing.
     *
     * @return int
     */
    public function getRowNumber(): int
    {
        return $this->rowNumber;
    }
    /**
     * The line of the file the row came from, the header being line 1, at most 2,147,483,647. Unique within an import: a row sent again for the same line changes nothing.
     *
     * @param int $rowNumber
     *
     * @return self
     */
    public function setRowNumber(int $rowNumber): self
    {
        $this->initialized['rowNumber'] = true;
        $this->rowNumber = $rowNumber;
        return $this;
    }
    /**
     * Your id for the person, as your app identifies them to the SDK: 1 to 255 characters, not an anonymous id.
     *
     * @return string
     */
    public function getDistinctId(): string
    {
        return $this->distinctId;
    }
    /**
     * Your id for the person, as your app identifies them to the SDK: 1 to 255 characters, not an anonymous id.
     *
     * @param string $distinctId
     *
     * @return self
     */
    public function setDistinctId(string $distinctId): self
    {
        $this->initialized['distinctId'] = true;
        $this->distinctId = $distinctId;
        return $this;
    }
    /**
     * Their email address, at most 255 characters. Left out when empty.
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * Their email address, at most 255 characters. Left out when empty.
     *
     * @param string|null $email
     *
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * Their name, at most 255 characters. Left out when empty.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Their name, at most 255 characters. Left out when empty.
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
     * When they signed up, as an ISO 8601 date (midnight UTC) or date-time; not in the future, not before 1990. A time without an offset is UTC.
     *
     * @return string|null
     */
    public function getSignedUpAt(): ?string
    {
        return $this->signedUpAt;
    }
    /**
     * When they signed up, as an ISO 8601 date (midnight UTC) or date-time; not in the future, not before 1990. A time without an offset is UTC.
     *
     * @param string|null $signedUpAt
     *
     * @return self
     */
    public function setSignedUpAt(?string $signedUpAt): self
    {
        $this->initialized['signedUpAt'] = true;
        $this->signedUpAt = $signedUpAt;
        return $this;
    }
    /**
     * Traits to set, at most 100: names of 1 to 100 characters, not starting with `$`, and values that are text of at most 1,000 characters, finite numbers or booleans.
     *
     * @return array<string, mixed>|null
     */
    public function getTraits(): ?iterable
    {
        return $this->traits;
    }
    /**
     * Traits to set, at most 100: names of 1 to 100 characters, not starting with `$`, and values that are text of at most 1,000 characters, finite numbers or booleans.
     *
     * @param array<string, mixed>|null $traits
     *
     * @return self
     */
    public function setTraits(?iterable $traits): self
    {
        $this->initialized['traits'] = true;
        $this->traits = $traits;
        return $this;
    }
    /**
     * A push device to link to the person. A token another person owns stays theirs, and one the push service reported dead is not brought back; either applies the row's other fields with a warning. A token delivers only through your own push credentials: an FCM token to the Firebase project it was made for, an APNs token to its app and environment, an Expo push token to the Expo project it was made for.
     *
     * @return PersonImportDevice
     */
    public function getDevice(): PersonImportDevice
    {
        return $this->device;
    }
    /**
     * A push device to link to the person. A token another person owns stays theirs, and one the push service reported dead is not brought back; either applies the row's other fields with a warning. A token delivers only through your own push credentials: an FCM token to the Firebase project it was made for, an APNs token to its app and environment, an Expo push token to the Expo project it was made for.
     *
     * @param PersonImportDevice $device
     *
     * @return self
     */
    public function setDevice(PersonImportDevice $device): self
    {
        $this->initialized['device'] = true;
        $this->device = $device;
        return $this;
    }
    /**
     * The id of their Stripe customer (`cus_…`), so purchases Stripe reports for that customer are theirs. A customer that belongs to another person stays theirs, with a warning; one Voidhash only knew from Stripe so far is merged into this person, with its purchases and access.
     *
     * @return string|null
     */
    public function getStripeCustomerId(): ?string
    {
        return $this->stripeCustomerId;
    }
    /**
     * The id of their Stripe customer (`cus_…`), so purchases Stripe reports for that customer are theirs. A customer that belongs to another person stays theirs, with a warning; one Voidhash only knew from Stripe so far is merged into this person, with its purchases and access.
     *
     * @param string|null $stripeCustomerId
     *
     * @return self
     */
    public function setStripeCustomerId(?string $stripeCustomerId): self
    {
        $this->initialized['stripeCustomerId'] = true;
        $this->stripeCustomerId = $stripeCustomerId;
        return $this;
    }
}