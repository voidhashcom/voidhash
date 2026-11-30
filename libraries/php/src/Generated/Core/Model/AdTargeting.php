<?php

namespace Voidhash\Generated\Core\Model;

class AdTargeting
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
     * ISO 3166 country codes in capitals, such as `CZ`; at least one.
     *
     * @var list<string>
     */
    protected $countries;
    /**
     * The youngest age reached, from 18; 18 unless given.
     *
     * @var int|null
     */
    protected $ageMin;
    /**
     * The oldest age reached, up to 65, where 65 means 65 and older; 65 unless given.
     *
     * @var int|null
     */
    protected $ageMax;
    /**
     * Genders reached; everyone when empty or left out.
     *
     * @var list<string>|null
     */
    protected $genders;
    /**
     * Custom audiences reached, by the platform's ids.
     *
     * @var list<string>|null
     */
    protected $customAudienceIds;
    /**
     * Custom audiences left out, by the platform's ids.
     *
     * @var list<string>|null
     */
    protected $excludedCustomAudienceIds;
    /**
     * Whether the platform may reach people beyond the ages and audiences given when it expects better results there (Meta's Advantage+ audience). True unless given; people left out stay left out.
     *
     * @var bool|null
     */
    protected $isAudienceExpansionEnabled;
    /**
     * ISO 3166 country codes in capitals, such as `CZ`; at least one.
     *
     * @return list<string>
     */
    public function getCountries(): array
    {
        return $this->countries;
    }
    /**
     * ISO 3166 country codes in capitals, such as `CZ`; at least one.
     *
     * @param list<string> $countries
     *
     * @return self
     */
    public function setCountries(array $countries): self
    {
        $this->initialized['countries'] = true;
        $this->countries = $countries;
        return $this;
    }
    /**
     * The youngest age reached, from 18; 18 unless given.
     *
     * @return int|null
     */
    public function getAgeMin(): ?int
    {
        return $this->ageMin;
    }
    /**
     * The youngest age reached, from 18; 18 unless given.
     *
     * @param int|null $ageMin
     *
     * @return self
     */
    public function setAgeMin(?int $ageMin): self
    {
        $this->initialized['ageMin'] = true;
        $this->ageMin = $ageMin;
        return $this;
    }
    /**
     * The oldest age reached, up to 65, where 65 means 65 and older; 65 unless given.
     *
     * @return int|null
     */
    public function getAgeMax(): ?int
    {
        return $this->ageMax;
    }
    /**
     * The oldest age reached, up to 65, where 65 means 65 and older; 65 unless given.
     *
     * @param int|null $ageMax
     *
     * @return self
     */
    public function setAgeMax(?int $ageMax): self
    {
        $this->initialized['ageMax'] = true;
        $this->ageMax = $ageMax;
        return $this;
    }
    /**
     * Genders reached; everyone when empty or left out.
     *
     * @return list<string>|null
     */
    public function getGenders(): ?array
    {
        return $this->genders;
    }
    /**
     * Genders reached; everyone when empty or left out.
     *
     * @param list<string>|null $genders
     *
     * @return self
     */
    public function setGenders(?array $genders): self
    {
        $this->initialized['genders'] = true;
        $this->genders = $genders;
        return $this;
    }
    /**
     * Custom audiences reached, by the platform's ids.
     *
     * @return list<string>|null
     */
    public function getCustomAudienceIds(): ?array
    {
        return $this->customAudienceIds;
    }
    /**
     * Custom audiences reached, by the platform's ids.
     *
     * @param list<string>|null $customAudienceIds
     *
     * @return self
     */
    public function setCustomAudienceIds(?array $customAudienceIds): self
    {
        $this->initialized['customAudienceIds'] = true;
        $this->customAudienceIds = $customAudienceIds;
        return $this;
    }
    /**
     * Custom audiences left out, by the platform's ids.
     *
     * @return list<string>|null
     */
    public function getExcludedCustomAudienceIds(): ?array
    {
        return $this->excludedCustomAudienceIds;
    }
    /**
     * Custom audiences left out, by the platform's ids.
     *
     * @param list<string>|null $excludedCustomAudienceIds
     *
     * @return self
     */
    public function setExcludedCustomAudienceIds(?array $excludedCustomAudienceIds): self
    {
        $this->initialized['excludedCustomAudienceIds'] = true;
        $this->excludedCustomAudienceIds = $excludedCustomAudienceIds;
        return $this;
    }
    /**
     * Whether the platform may reach people beyond the ages and audiences given when it expects better results there (Meta's Advantage+ audience). True unless given; people left out stay left out.
     *
     * @return bool|null
     */
    public function getIsAudienceExpansionEnabled(): ?bool
    {
        return $this->isAudienceExpansionEnabled;
    }
    /**
     * Whether the platform may reach people beyond the ages and audiences given when it expects better results there (Meta's Advantage+ audience). True unless given; people left out stay left out.
     *
     * @param bool|null $isAudienceExpansionEnabled
     *
     * @return self
     */
    public function setIsAudienceExpansionEnabled(?bool $isAudienceExpansionEnabled): self
    {
        $this->initialized['isAudienceExpansionEnabled'] = true;
        $this->isAudienceExpansionEnabled = $isAudienceExpansionEnabled;
        return $this;
    }
}