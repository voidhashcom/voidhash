<?php

namespace Voidhash\Generated\Core\Model;

class ExperimentAudienceInput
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
     * Which end users the experiment may enroll by when they were first seen: `everyone`; `new_since_start`, those first seen at or after the experiment first started; or `new_within_days`, those first seen fewer than `newWithinDays` days before it first assigns them an arm. An end user Voidhash knows nothing of yet counts as new.
     *
     * @var string
     */
    protected $people;
    /**
     * How many days an end user counts as new for, from 1 to 365. Required with `new_within_days`, and only allowed there.
     *
     * @var int|null
     */
    protected $newWithinDays;
    /**
     * What the experiment asks of an end user or their app, as a feature flag rule's conditions; all must hold. Omitted, none.
     *
     * @var list<FeatureFlagConditionInput>|null
     */
    protected $conditions;
    /**
     * Static cohorts of the project, `an_cohort_...`, each at most once: an end user must be a member of at least one. At most 20; omitted, none.
     *
     * @var list<string>|null
     */
    protected $cohortIds;
    /**
     * The share of the matching end users the experiment enrolls, in percent from 0.01 to 100 in steps of 0.01. The share is stable, so raising it only adds end users; once the experiment has started it can only be raised. Omitted, 100.
     *
     * @var float|null
     */
    protected $enrollmentPercentage;
    /**
     * Which end users the experiment may enroll by when they were first seen: `everyone`; `new_since_start`, those first seen at or after the experiment first started; or `new_within_days`, those first seen fewer than `newWithinDays` days before it first assigns them an arm. An end user Voidhash knows nothing of yet counts as new.
     *
     * @return string
     */
    public function getPeople(): string
    {
        return $this->people;
    }
    /**
     * Which end users the experiment may enroll by when they were first seen: `everyone`; `new_since_start`, those first seen at or after the experiment first started; or `new_within_days`, those first seen fewer than `newWithinDays` days before it first assigns them an arm. An end user Voidhash knows nothing of yet counts as new.
     *
     * @param string $people
     *
     * @return self
     */
    public function setPeople(string $people): self
    {
        $this->initialized['people'] = true;
        $this->people = $people;
        return $this;
    }
    /**
     * How many days an end user counts as new for, from 1 to 365. Required with `new_within_days`, and only allowed there.
     *
     * @return int|null
     */
    public function getNewWithinDays(): ?int
    {
        return $this->newWithinDays;
    }
    /**
     * How many days an end user counts as new for, from 1 to 365. Required with `new_within_days`, and only allowed there.
     *
     * @param int|null $newWithinDays
     *
     * @return self
     */
    public function setNewWithinDays(?int $newWithinDays): self
    {
        $this->initialized['newWithinDays'] = true;
        $this->newWithinDays = $newWithinDays;
        return $this;
    }
    /**
     * What the experiment asks of an end user or their app, as a feature flag rule's conditions; all must hold. Omitted, none.
     *
     * @return list<FeatureFlagConditionInput>|null
     */
    public function getConditions(): ?array
    {
        return $this->conditions;
    }
    /**
     * What the experiment asks of an end user or their app, as a feature flag rule's conditions; all must hold. Omitted, none.
     *
     * @param list<FeatureFlagConditionInput>|null $conditions
     *
     * @return self
     */
    public function setConditions(?array $conditions): self
    {
        $this->initialized['conditions'] = true;
        $this->conditions = $conditions;
        return $this;
    }
    /**
     * Static cohorts of the project, `an_cohort_...`, each at most once: an end user must be a member of at least one. At most 20; omitted, none.
     *
     * @return list<string>|null
     */
    public function getCohortIds(): ?array
    {
        return $this->cohortIds;
    }
    /**
     * Static cohorts of the project, `an_cohort_...`, each at most once: an end user must be a member of at least one. At most 20; omitted, none.
     *
     * @param list<string>|null $cohortIds
     *
     * @return self
     */
    public function setCohortIds(?array $cohortIds): self
    {
        $this->initialized['cohortIds'] = true;
        $this->cohortIds = $cohortIds;
        return $this;
    }
    /**
     * The share of the matching end users the experiment enrolls, in percent from 0.01 to 100 in steps of 0.01. The share is stable, so raising it only adds end users; once the experiment has started it can only be raised. Omitted, 100.
     *
     * @return float|null
     */
    public function getEnrollmentPercentage(): ?float
    {
        return $this->enrollmentPercentage;
    }
    /**
     * The share of the matching end users the experiment enrolls, in percent from 0.01 to 100 in steps of 0.01. The share is stable, so raising it only adds end users; once the experiment has started it can only be raised. Omitted, 100.
     *
     * @param float|null $enrollmentPercentage
     *
     * @return self
     */
    public function setEnrollmentPercentage(?float $enrollmentPercentage): self
    {
        $this->initialized['enrollmentPercentage'] = true;
        $this->enrollmentPercentage = $enrollmentPercentage;
        return $this;
    }
}