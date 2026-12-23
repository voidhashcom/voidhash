<?php

namespace Voidhash\Generated\Core\Model;

class UpdateExperimentBodyJsonEncoding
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
     * The new name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The new description; null clears it.
     *
     * @var string|null
     */
    protected $description;
    /**
     * The new hypothesis; null clears it.
     *
     * @var string|null
     */
    protected $hypothesis;
    /**
     * The event that counts as a conversion, such as `$subscription.created` (a new subscription, trial starts included) or `$purchase.completed` (any purchase, one-time and consumable ones included). Null counts `purchase_completed`, which Voidhash itself never sends, so set it explicitly. Only while the experiment is a draft.
     *
     * @var string|null
     */
    protected $primaryMetricEventName;
    /**
     * Further events to watch, replacing the ones set before. Only while the experiment is a draft.
     *
     * @var list<string>|null
     */
    protected $secondaryMetricEventNames;
    /**
     * Who the experiment may enroll, replacing the audience it had. While it is a draft any audience can be set; once it has started only `enrollmentPercentage` can change, and only upward.
     *
     * @var ExperimentAudienceInput
     */
    protected $audience;
    /**
     * When the feature flags an experiment's arms set count an end user: `read` once their app reads one of the flags, which new experiments do, or `fetch` as soon as the app is answered with them, read or not. An app whose SDK can't report reads counts at the fetch either way. It says nothing about paywall locations, which count when a paywall is shown.
     *
     * @var string
     */
    protected $flagExposure;
    /**
     * The new name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The new name.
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
     * The new description; null clears it.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }
    /**
     * The new description; null clears it.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * The new hypothesis; null clears it.
     *
     * @return string|null
     */
    public function getHypothesis(): ?string
    {
        return $this->hypothesis;
    }
    /**
     * The new hypothesis; null clears it.
     *
     * @param string|null $hypothesis
     *
     * @return self
     */
    public function setHypothesis(?string $hypothesis): self
    {
        $this->initialized['hypothesis'] = true;
        $this->hypothesis = $hypothesis;
        return $this;
    }
    /**
     * The event that counts as a conversion, such as `$subscription.created` (a new subscription, trial starts included) or `$purchase.completed` (any purchase, one-time and consumable ones included). Null counts `purchase_completed`, which Voidhash itself never sends, so set it explicitly. Only while the experiment is a draft.
     *
     * @return string|null
     */
    public function getPrimaryMetricEventName(): ?string
    {
        return $this->primaryMetricEventName;
    }
    /**
     * The event that counts as a conversion, such as `$subscription.created` (a new subscription, trial starts included) or `$purchase.completed` (any purchase, one-time and consumable ones included). Null counts `purchase_completed`, which Voidhash itself never sends, so set it explicitly. Only while the experiment is a draft.
     *
     * @param string|null $primaryMetricEventName
     *
     * @return self
     */
    public function setPrimaryMetricEventName(?string $primaryMetricEventName): self
    {
        $this->initialized['primaryMetricEventName'] = true;
        $this->primaryMetricEventName = $primaryMetricEventName;
        return $this;
    }
    /**
     * Further events to watch, replacing the ones set before. Only while the experiment is a draft.
     *
     * @return list<string>|null
     */
    public function getSecondaryMetricEventNames(): ?array
    {
        return $this->secondaryMetricEventNames;
    }
    /**
     * Further events to watch, replacing the ones set before. Only while the experiment is a draft.
     *
     * @param list<string>|null $secondaryMetricEventNames
     *
     * @return self
     */
    public function setSecondaryMetricEventNames(?array $secondaryMetricEventNames): self
    {
        $this->initialized['secondaryMetricEventNames'] = true;
        $this->secondaryMetricEventNames = $secondaryMetricEventNames;
        return $this;
    }
    /**
     * Who the experiment may enroll, replacing the audience it had. While it is a draft any audience can be set; once it has started only `enrollmentPercentage` can change, and only upward.
     *
     * @return ExperimentAudienceInput
     */
    public function getAudience(): ExperimentAudienceInput
    {
        return $this->audience;
    }
    /**
     * Who the experiment may enroll, replacing the audience it had. While it is a draft any audience can be set; once it has started only `enrollmentPercentage` can change, and only upward.
     *
     * @param ExperimentAudienceInput $audience
     *
     * @return self
     */
    public function setAudience(ExperimentAudienceInput $audience): self
    {
        $this->initialized['audience'] = true;
        $this->audience = $audience;
        return $this;
    }
    /**
     * When the feature flags an experiment's arms set count an end user: `read` once their app reads one of the flags, which new experiments do, or `fetch` as soon as the app is answered with them, read or not. An app whose SDK can't report reads counts at the fetch either way. It says nothing about paywall locations, which count when a paywall is shown.
     *
     * @return string
     */
    public function getFlagExposure(): string
    {
        return $this->flagExposure;
    }
    /**
     * When the feature flags an experiment's arms set count an end user: `read` once their app reads one of the flags, which new experiments do, or `fetch` as soon as the app is answered with them, read or not. An app whose SDK can't report reads counts at the fetch either way. It says nothing about paywall locations, which count when a paywall is shown.
     *
     * @param string $flagExposure
     *
     * @return self
     */
    public function setFlagExposure(string $flagExposure): self
    {
        $this->initialized['flagExposure'] = true;
        $this->flagExposure = $flagExposure;
        return $this;
    }
}