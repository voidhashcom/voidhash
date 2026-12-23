<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdAttributionSettingsPatchBody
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
     * @var bool|null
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
     * Sources the SDK must skip, up to five. Empty by default.
     *
     * @var list<string>
     */
    protected $disabledSources;
    /**
     * Changes to Apple conversion values. Omitted fields keep their values.
     *
     * @var ApiV1ProjectsProjectIdAttributionSettingsPatchBodyConversionValues|null
     */
    protected $conversionValues;
    /**
     * Changes to the credit for bringing people back. Omitted fields keep their values.
     *
     * @var ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement|null
     */
    protected $reengagement;
    /**
     * Check inactive production push tokens daily for estimated uninstalls. Off by default. Ordinary push deliveries can also report unregistered tokens.
     *
     * @return bool|null
     */
    public function getIsUninstallEstimateEnabled(): ?bool
    {
        return $this->isUninstallEstimateEnabled;
    }
    /**
     * Check inactive production push tokens daily for estimated uninstalls. Off by default. Ordinary push deliveries can also report unregistered tokens.
     *
     * @param bool|null $isUninstallEstimateEnabled
     *
     * @return self
     */
    public function setIsUninstallEstimateEnabled(?bool $isUninstallEstimateEnabled): self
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
     * Changes to Apple conversion values. Omitted fields keep their values.
     *
     * @return ApiV1ProjectsProjectIdAttributionSettingsPatchBodyConversionValues|null
     */
    public function getConversionValues(): ?ApiV1ProjectsProjectIdAttributionSettingsPatchBodyConversionValues
    {
        return $this->conversionValues;
    }
    /**
     * Changes to Apple conversion values. Omitted fields keep their values.
     *
     * @param ApiV1ProjectsProjectIdAttributionSettingsPatchBodyConversionValues|null $conversionValues
     *
     * @return self
     */
    public function setConversionValues(?ApiV1ProjectsProjectIdAttributionSettingsPatchBodyConversionValues $conversionValues): self
    {
        $this->initialized['conversionValues'] = true;
        $this->conversionValues = $conversionValues;
        return $this;
    }
    /**
     * Changes to the credit for bringing people back. Omitted fields keep their values.
     *
     * @return ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement|null
     */
    public function getReengagement(): ?ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement
    {
        return $this->reengagement;
    }
    /**
     * Changes to the credit for bringing people back. Omitted fields keep their values.
     *
     * @param ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement|null $reengagement
     *
     * @return self
     */
    public function setReengagement(?ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement $reengagement): self
    {
        $this->initialized['reengagement'] = true;
        $this->reengagement = $reengagement;
        return $this;
    }
}