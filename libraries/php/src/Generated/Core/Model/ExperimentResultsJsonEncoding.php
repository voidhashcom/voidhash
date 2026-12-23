<?php

namespace Voidhash\Generated\Core\Model;

class ExperimentResultsJsonEncoding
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
     * The experiment, `exp_...`.
     *
     * @var string
     */
    protected $experimentId;
    /**
     * The event counted as a conversion.
     *
     * @var string
     */
    protected $primaryMetricEventName;
    /**
     * How each arm performed, including arms nobody was shown yet; all zero while the experiment is a draft.
     *
     * @var list<ExperimentVariantResultJsonEncoding>
     */
    protected $variants;
    /**
     * How many end users who were shown an arm are counted in no arm's numbers: the experiment's audience takes only new end users, and they turned out not to be new, such as a visitor who signed in to an account first seen before the experiment started. 0 for an experiment whose audience takes everyone.
     *
     * @var int
     */
    protected $exposuresLeftOut;
    /**
     * For an experiment whose `flagExposure` is `read`, how many of the end users in `variants` were counted as their app fetched its flags instead, because its SDK version can't report reads. They may never have reached what the experiment changes, which makes a real difference look smaller. Null for an experiment that counts at the fetch.
     *
     * @var int|null
     */
    protected $exposuresAtFetch;
    /**
     * The experiment, `exp_...`.
     *
     * @return string
     */
    public function getExperimentId(): string
    {
        return $this->experimentId;
    }
    /**
     * The experiment, `exp_...`.
     *
     * @param string $experimentId
     *
     * @return self
     */
    public function setExperimentId(string $experimentId): self
    {
        $this->initialized['experimentId'] = true;
        $this->experimentId = $experimentId;
        return $this;
    }
    /**
     * The event counted as a conversion.
     *
     * @return string
     */
    public function getPrimaryMetricEventName(): string
    {
        return $this->primaryMetricEventName;
    }
    /**
     * The event counted as a conversion.
     *
     * @param string $primaryMetricEventName
     *
     * @return self
     */
    public function setPrimaryMetricEventName(string $primaryMetricEventName): self
    {
        $this->initialized['primaryMetricEventName'] = true;
        $this->primaryMetricEventName = $primaryMetricEventName;
        return $this;
    }
    /**
     * How each arm performed, including arms nobody was shown yet; all zero while the experiment is a draft.
     *
     * @return list<ExperimentVariantResultJsonEncoding>
     */
    public function getVariants(): array
    {
        return $this->variants;
    }
    /**
     * How each arm performed, including arms nobody was shown yet; all zero while the experiment is a draft.
     *
     * @param list<ExperimentVariantResultJsonEncoding> $variants
     *
     * @return self
     */
    public function setVariants(array $variants): self
    {
        $this->initialized['variants'] = true;
        $this->variants = $variants;
        return $this;
    }
    /**
     * How many end users who were shown an arm are counted in no arm's numbers: the experiment's audience takes only new end users, and they turned out not to be new, such as a visitor who signed in to an account first seen before the experiment started. 0 for an experiment whose audience takes everyone.
     *
     * @return int
     */
    public function getExposuresLeftOut(): int
    {
        return $this->exposuresLeftOut;
    }
    /**
     * How many end users who were shown an arm are counted in no arm's numbers: the experiment's audience takes only new end users, and they turned out not to be new, such as a visitor who signed in to an account first seen before the experiment started. 0 for an experiment whose audience takes everyone.
     *
     * @param int $exposuresLeftOut
     *
     * @return self
     */
    public function setExposuresLeftOut(int $exposuresLeftOut): self
    {
        $this->initialized['exposuresLeftOut'] = true;
        $this->exposuresLeftOut = $exposuresLeftOut;
        return $this;
    }
    /**
     * For an experiment whose `flagExposure` is `read`, how many of the end users in `variants` were counted as their app fetched its flags instead, because its SDK version can't report reads. They may never have reached what the experiment changes, which makes a real difference look smaller. Null for an experiment that counts at the fetch.
     *
     * @return int|null
     */
    public function getExposuresAtFetch(): ?int
    {
        return $this->exposuresAtFetch;
    }
    /**
     * For an experiment whose `flagExposure` is `read`, how many of the end users in `variants` were counted as their app fetched its flags instead, because its SDK version can't report reads. They may never have reached what the experiment changes, which makes a real difference look smaller. Null for an experiment that counts at the fetch.
     *
     * @param int|null $exposuresAtFetch
     *
     * @return self
     */
    public function setExposuresAtFetch(?int $exposuresAtFetch): self
    {
        $this->initialized['exposuresAtFetch'] = true;
        $this->exposuresAtFetch = $exposuresAtFetch;
        return $this;
    }
}