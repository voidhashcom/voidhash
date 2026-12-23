<?php

namespace Voidhash\Generated\Core\Model;

class AttributionSettings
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
     * Check inactive production push tokens daily for estimated uninstalls. Off by default. Ordinary push deliveries can also report unregistered tokens.
     *
     * @var bool
     */
    protected $isUninstallEstimateEnabled;
    /**
     * iOS app identifier prefix for universal links, ten uppercase letters or digits. Null clears it.
     *
     * @var string|null
     */
    protected $iosTeamId;
    /**
     * Up to ten SHA-256 signing certificate fingerprints for Android App Links, as 32 colon-separated uppercase hex pairs. An empty array clears them.
     *
     * @var list<string>
     */
    protected $androidCertFingerprints;
    /**
     * HTTPS address that links created in the app open on devices without a connected store. Null uses a connected store's page.
     *
     * @var string|null
     */
    protected $appLinkWebUrl;
    /**
     * The project the settings belong to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * Sources the SDK must skip, up to five. Empty by default.
     *
     * @var list<string>
     */
    protected $disabledSources;
    /**
     * Apple conversion value settings.
     *
     * @var AttributionSettingsConversionValues
     */
    protected $conversionValues;
    /**
     * Credit for links that bring back people who already have the app.
     *
     * @var ReengagementSettings
     */
    protected $reengagement;
    /**
     * Hosts on which the app can recognize its attribution links.
     *
     * @var list<string>
     */
    protected $linkHosts;
    /**
     * Check inactive production push tokens daily for estimated uninstalls. Off by default. Ordinary push deliveries can also report unregistered tokens.
     *
     * @return bool
     */
    public function getIsUninstallEstimateEnabled(): bool
    {
        return $this->isUninstallEstimateEnabled;
    }
    /**
     * Check inactive production push tokens daily for estimated uninstalls. Off by default. Ordinary push deliveries can also report unregistered tokens.
     *
     * @param bool $isUninstallEstimateEnabled
     *
     * @return self
     */
    public function setIsUninstallEstimateEnabled(bool $isUninstallEstimateEnabled): self
    {
        $this->initialized['isUninstallEstimateEnabled'] = true;
        $this->isUninstallEstimateEnabled = $isUninstallEstimateEnabled;
        return $this;
    }
    /**
     * iOS app identifier prefix for universal links, ten uppercase letters or digits. Null clears it.
     *
     * @return string|null
     */
    public function getIosTeamId(): ?string
    {
        return $this->iosTeamId;
    }
    /**
     * iOS app identifier prefix for universal links, ten uppercase letters or digits. Null clears it.
     *
     * @param string|null $iosTeamId
     *
     * @return self
     */
    public function setIosTeamId(?string $iosTeamId): self
    {
        $this->initialized['iosTeamId'] = true;
        $this->iosTeamId = $iosTeamId;
        return $this;
    }
    /**
     * Up to ten SHA-256 signing certificate fingerprints for Android App Links, as 32 colon-separated uppercase hex pairs. An empty array clears them.
     *
     * @return list<string>
     */
    public function getAndroidCertFingerprints(): array
    {
        return $this->androidCertFingerprints;
    }
    /**
     * Up to ten SHA-256 signing certificate fingerprints for Android App Links, as 32 colon-separated uppercase hex pairs. An empty array clears them.
     *
     * @param list<string> $androidCertFingerprints
     *
     * @return self
     */
    public function setAndroidCertFingerprints(array $androidCertFingerprints): self
    {
        $this->initialized['androidCertFingerprints'] = true;
        $this->androidCertFingerprints = $androidCertFingerprints;
        return $this;
    }
    /**
     * HTTPS address that links created in the app open on devices without a connected store. Null uses a connected store's page.
     *
     * @return string|null
     */
    public function getAppLinkWebUrl(): ?string
    {
        return $this->appLinkWebUrl;
    }
    /**
     * HTTPS address that links created in the app open on devices without a connected store. Null uses a connected store's page.
     *
     * @param string|null $appLinkWebUrl
     *
     * @return self
     */
    public function setAppLinkWebUrl(?string $appLinkWebUrl): self
    {
        $this->initialized['appLinkWebUrl'] = true;
        $this->appLinkWebUrl = $appLinkWebUrl;
        return $this;
    }
    /**
     * The project the settings belong to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project the settings belong to.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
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
     * @return AttributionSettingsConversionValues
     */
    public function getConversionValues(): AttributionSettingsConversionValues
    {
        return $this->conversionValues;
    }
    /**
     * Apple conversion value settings.
     *
     * @param AttributionSettingsConversionValues $conversionValues
     *
     * @return self
     */
    public function setConversionValues(AttributionSettingsConversionValues $conversionValues): self
    {
        $this->initialized['conversionValues'] = true;
        $this->conversionValues = $conversionValues;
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
}