<?php

namespace Voidhash\Generated\Core\Model;

class AdGroupTargetingJsonEncoding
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
     * The ad group's id on the platform.
     *
     * @var string
     */
    protected $adGroupId;
    /**
     * Whom an ad group's ads reach.
     *
     * @var AdTargeting
     */
    protected $targeting;
    /**
     * Where an ad group's ads show.
     *
     * @var AdPlacements
     */
    protected $placements;
    /**
     * Targeting the ad group has that cannot be set through Voidhash, such as interests or cities, by the platform's names. Replacing its targeting would drop them, so change such an ad group on the platform.
     *
     * @var list<string>
     */
    protected $unsupportedSettings;
    /**
     * The ad group's id on the platform.
     *
     * @return string
     */
    public function getAdGroupId(): string
    {
        return $this->adGroupId;
    }
    /**
     * The ad group's id on the platform.
     *
     * @param string $adGroupId
     *
     * @return self
     */
    public function setAdGroupId(string $adGroupId): self
    {
        $this->initialized['adGroupId'] = true;
        $this->adGroupId = $adGroupId;
        return $this;
    }
    /**
     * Whom an ad group's ads reach.
     *
     * @return AdTargeting
     */
    public function getTargeting(): AdTargeting
    {
        return $this->targeting;
    }
    /**
     * Whom an ad group's ads reach.
     *
     * @param AdTargeting $targeting
     *
     * @return self
     */
    public function setTargeting(AdTargeting $targeting): self
    {
        $this->initialized['targeting'] = true;
        $this->targeting = $targeting;
        return $this;
    }
    /**
     * Where an ad group's ads show.
     *
     * @return AdPlacements
     */
    public function getPlacements(): AdPlacements
    {
        return $this->placements;
    }
    /**
     * Where an ad group's ads show.
     *
     * @param AdPlacements $placements
     *
     * @return self
     */
    public function setPlacements(AdPlacements $placements): self
    {
        $this->initialized['placements'] = true;
        $this->placements = $placements;
        return $this;
    }
    /**
     * Targeting the ad group has that cannot be set through Voidhash, such as interests or cities, by the platform's names. Replacing its targeting would drop them, so change such an ad group on the platform.
     *
     * @return list<string>
     */
    public function getUnsupportedSettings(): array
    {
        return $this->unsupportedSettings;
    }
    /**
     * Targeting the ad group has that cannot be set through Voidhash, such as interests or cities, by the platform's names. Replacing its targeting would drop them, so change such an ad group on the platform.
     *
     * @param list<string> $unsupportedSettings
     *
     * @return self
     */
    public function setUnsupportedSettings(array $unsupportedSettings): self
    {
        $this->initialized['unsupportedSettings'] = true;
        $this->unsupportedSettings = $unsupportedSettings;
        return $this;
    }
}