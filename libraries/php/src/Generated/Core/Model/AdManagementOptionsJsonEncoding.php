<?php

namespace Voidhash\Generated\Core\Model;

class AdManagementOptionsJsonEncoding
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
     * ISO 4217 code of the account, which every amount is in.
     *
     * @var string
     */
    protected $currency;
    /**
     * Facebook Pages the account may run ads as.
     *
     * @var list<AdManagementPage>
     */
    protected $pages;
    /**
     * Instagram accounts the account may run ads as.
     *
     * @var list<AdManagementInstagramAccount>
     */
    protected $instagramAccounts;
    /**
     * Datasets (Meta pixels) conversions can be counted with.
     *
     * @var list<AdManagementDataset>
     */
    protected $datasets;
    /**
     * The account's custom audiences.
     *
     * @var list<AdManagementAudience>
     */
    protected $customAudiences;
    /**
     * The smallest daily budget the platform takes for the account, in minor units of `currency`; null when it does not say.
     *
     * @var int|null
     */
    protected $minimumDailyBudget;
    /**
     * The EU transparency names the platform itself fills in when neither Voidhash's settings nor a request gives any.
     *
     * @var AdManagementOptionsJsonEncodingPlatformDsaDefaults
     */
    protected $platformDsaDefaults;
    /**
     * ISO 4217 code of the account, which every amount is in.
     *
     * @return string
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 code of the account, which every amount is in.
     *
     * @param string $currency
     *
     * @return self
     */
    public function setCurrency(string $currency): self
    {
        $this->initialized['currency'] = true;
        $this->currency = $currency;
        return $this;
    }
    /**
     * Facebook Pages the account may run ads as.
     *
     * @return list<AdManagementPage>
     */
    public function getPages(): array
    {
        return $this->pages;
    }
    /**
     * Facebook Pages the account may run ads as.
     *
     * @param list<AdManagementPage> $pages
     *
     * @return self
     */
    public function setPages(array $pages): self
    {
        $this->initialized['pages'] = true;
        $this->pages = $pages;
        return $this;
    }
    /**
     * Instagram accounts the account may run ads as.
     *
     * @return list<AdManagementInstagramAccount>
     */
    public function getInstagramAccounts(): array
    {
        return $this->instagramAccounts;
    }
    /**
     * Instagram accounts the account may run ads as.
     *
     * @param list<AdManagementInstagramAccount> $instagramAccounts
     *
     * @return self
     */
    public function setInstagramAccounts(array $instagramAccounts): self
    {
        $this->initialized['instagramAccounts'] = true;
        $this->instagramAccounts = $instagramAccounts;
        return $this;
    }
    /**
     * Datasets (Meta pixels) conversions can be counted with.
     *
     * @return list<AdManagementDataset>
     */
    public function getDatasets(): array
    {
        return $this->datasets;
    }
    /**
     * Datasets (Meta pixels) conversions can be counted with.
     *
     * @param list<AdManagementDataset> $datasets
     *
     * @return self
     */
    public function setDatasets(array $datasets): self
    {
        $this->initialized['datasets'] = true;
        $this->datasets = $datasets;
        return $this;
    }
    /**
     * The account's custom audiences.
     *
     * @return list<AdManagementAudience>
     */
    public function getCustomAudiences(): array
    {
        return $this->customAudiences;
    }
    /**
     * The account's custom audiences.
     *
     * @param list<AdManagementAudience> $customAudiences
     *
     * @return self
     */
    public function setCustomAudiences(array $customAudiences): self
    {
        $this->initialized['customAudiences'] = true;
        $this->customAudiences = $customAudiences;
        return $this;
    }
    /**
     * The smallest daily budget the platform takes for the account, in minor units of `currency`; null when it does not say.
     *
     * @return int|null
     */
    public function getMinimumDailyBudget(): ?int
    {
        return $this->minimumDailyBudget;
    }
    /**
     * The smallest daily budget the platform takes for the account, in minor units of `currency`; null when it does not say.
     *
     * @param int|null $minimumDailyBudget
     *
     * @return self
     */
    public function setMinimumDailyBudget(?int $minimumDailyBudget): self
    {
        $this->initialized['minimumDailyBudget'] = true;
        $this->minimumDailyBudget = $minimumDailyBudget;
        return $this;
    }
    /**
     * The EU transparency names the platform itself fills in when neither Voidhash's settings nor a request gives any.
     *
     * @return AdManagementOptionsJsonEncodingPlatformDsaDefaults
     */
    public function getPlatformDsaDefaults(): AdManagementOptionsJsonEncodingPlatformDsaDefaults
    {
        return $this->platformDsaDefaults;
    }
    /**
     * The EU transparency names the platform itself fills in when neither Voidhash's settings nor a request gives any.
     *
     * @param AdManagementOptionsJsonEncodingPlatformDsaDefaults $platformDsaDefaults
     *
     * @return self
     */
    public function setPlatformDsaDefaults(AdManagementOptionsJsonEncodingPlatformDsaDefaults $platformDsaDefaults): self
    {
        $this->initialized['platformDsaDefaults'] = true;
        $this->platformDsaDefaults = $platformDsaDefaults;
        return $this;
    }
}