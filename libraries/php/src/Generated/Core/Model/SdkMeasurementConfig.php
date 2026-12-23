<?php

namespace Voidhash\Generated\Core\Model;

class SdkMeasurementConfig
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
     * Sources the SDK must skip, up to five. Empty by default.
     *
     * @var list<string>
     */
    protected $disabledSources;
    /**
     * Apple conversion value settings.
     *
     * @var SdkMeasurementConfigConversionValues
     */
    protected $conversionValues;
    /**
     * Hosts on which the app can recognize its attribution links.
     *
     * @var list<string>
     */
    protected $linkHosts;
    /**
     * Credit for links that bring back people who already have the app.
     *
     * @var ReengagementSettings
     */
    protected $reengagement;
    /**
     * Sources the SDK must skip, up to five. Empty by default.
     *
     * @return list<string>
     */
    public function getDisabledSources(): array
    {
        return $this->disabledSources;
    }
    /**
     * Sources the SDK must skip, up to five. Empty by default.
     *
     * @param list<string> $disabledSources
     *
     * @return self
     */
    public function setDisabledSources(array $disabledSources): self
    {
        $this->initialized['disabledSources'] = true;
        $this->disabledSources = $disabledSources;
        return $this;
    }
    /**
     * Apple conversion value settings.
     *
     * @return SdkMeasurementConfigConversionValues
     */
    public function getConversionValues(): SdkMeasurementConfigConversionValues
    {
        return $this->conversionValues;
    }
    /**
     * Apple conversion value settings.
     *
     * @param SdkMeasurementConfigConversionValues $conversionValues
     *
     * @return self
     */
    public function setConversionValues(SdkMeasurementConfigConversionValues $conversionValues): self
    {
        $this->initialized['conversionValues'] = true;
        $this->conversionValues = $conversionValues;
        return $this;
    }
    /**
     * Hosts on which the app can recognize its attribution links.
     *
     * @return list<string>
     */
    public function getLinkHosts(): array
    {
        return $this->linkHosts;
    }
    /**
     * Hosts on which the app can recognize its attribution links.
     *
     * @param list<string> $linkHosts
     *
     * @return self
     */
    public function setLinkHosts(array $linkHosts): self
    {
        $this->initialized['linkHosts'] = true;
        $this->linkHosts = $linkHosts;
        return $this;
    }
    /**
     * Credit for links that bring back people who already have the app.
     *
     * @return ReengagementSettings
     */
    public function getReengagement(): ReengagementSettings
    {
        return $this->reengagement;
    }
    /**
     * Credit for links that bring back people who already have the app.
     *
     * @param ReengagementSettings $reengagement
     *
     * @return self
     */
    public function setReengagement(ReengagementSettings $reengagement): self
    {
        $this->initialized['reengagement'] = true;
        $this->reengagement = $reengagement;
        return $this;
    }
}