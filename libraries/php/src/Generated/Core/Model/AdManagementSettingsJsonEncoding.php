<?php

namespace Voidhash\Generated\Core\Model;

class AdManagementSettingsJsonEncoding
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
     * The connected ad account the settings are for, `ad_acct_...`.
     *
     * @var string
     */
    protected $adAccountId;
    /**
     * Whether campaigns, ad groups and ads of the account can be created and changed through Voidhash. Off until someone turns it on.
     *
     * @var bool
     */
    protected $isEnabled;
    /**
     * When managing was turned on, as an ISO 8601 timestamp; null while it is off.
     *
     * @var string|null
     */
    protected $enabledAt;
    /**
     * ISO 4217 code of the account, which every amount of its ads is in.
     *
     * @var string
     */
    protected $currency;
    /**
     * The Facebook Page new ads run as unless a request names another; null without a default.
     *
     * @var string|null
     */
    protected $pageId;
    /**
     * The Instagram account new ads run as unless a request names another; null without a default.
     *
     * @var string|null
     */
    protected $instagramAccountId;
    /**
     * The dataset (Meta pixel) new ad groups count website conversions with unless a request names another; null without a default.
     *
     * @var string|null
     */
    protected $datasetId;
    /**
     * The URL parameters added to new ads' links unless a request gives its own. Voidhash's defaults carry the tracking its attribution reads.
     *
     * @var string
     */
    protected $urlParameters;
    /**
     * Who benefits from ads shown in the EU, as the Digital Services Act asks; null to leave it to the platform's own default.
     *
     * @var string|null
     */
    protected $dsaBeneficiary;
    /**
     * Who pays for ads shown in the EU, as the Digital Services Act asks; null to leave it to the platform's own default.
     *
     * @var string|null
     */
    protected $dsaPayor;
    /**
     * The most any one daily budget, or a lifetime budget's average per day left of its schedule, may be, in minor units of `currency`. It catches an amount entered a hundred times too large. Always set while managing is on; null when none was ever set.
     *
     * @var int|null
     */
    protected $dailyBudgetLimit;
    /**
     * The connected ad account the settings are for, `ad_acct_...`.
     *
     * @return string
     */
    public function getAdAccountId(): string
    {
        return $this->adAccountId;
    }
    /**
     * The connected ad account the settings are for, `ad_acct_...`.
     *
     * @param string $adAccountId
     *
     * @return self
     */
    public function setAdAccountId(string $adAccountId): self
    {
        $this->initialized['adAccountId'] = true;
        $this->adAccountId = $adAccountId;
        return $this;
    }
    /**
     * Whether campaigns, ad groups and ads of the account can be created and changed through Voidhash. Off until someone turns it on.
     *
     * @return bool
     */
    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
    /**
     * Whether campaigns, ad groups and ads of the account can be created and changed through Voidhash. Off until someone turns it on.
     *
     * @param bool $isEnabled
     *
     * @return self
     */
    public function setIsEnabled(bool $isEnabled): self
    {
        $this->initialized['isEnabled'] = true;
        $this->isEnabled = $isEnabled;
        return $this;
    }
    /**
     * When managing was turned on, as an ISO 8601 timestamp; null while it is off.
     *
     * @return string|null
     */
    public function getEnabledAt(): ?string
    {
        return $this->enabledAt;
    }
    /**
     * When managing was turned on, as an ISO 8601 timestamp; null while it is off.
     *
     * @param string|null $enabledAt
     *
     * @return self
     */
    public function setEnabledAt(?string $enabledAt): self
    {
        $this->initialized['enabledAt'] = true;
        $this->enabledAt = $enabledAt;
        return $this;
    }
    /**
     * ISO 4217 code of the account, which every amount of its ads is in.
     *
     * @return string
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }
    /**
     * ISO 4217 code of the account, which every amount of its ads is in.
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
     * The Facebook Page new ads run as unless a request names another; null without a default.
     *
     * @return string|null
     */
    public function getPageId(): ?string
    {
        return $this->pageId;
    }
    /**
     * The Facebook Page new ads run as unless a request names another; null without a default.
     *
     * @param string|null $pageId
     *
     * @return self
     */
    public function setPageId(?string $pageId): self
    {
        $this->initialized['pageId'] = true;
        $this->pageId = $pageId;
        return $this;
    }
    /**
     * The Instagram account new ads run as unless a request names another; null without a default.
     *
     * @return string|null
     */
    public function getInstagramAccountId(): ?string
    {
        return $this->instagramAccountId;
    }
    /**
     * The Instagram account new ads run as unless a request names another; null without a default.
     *
     * @param string|null $instagramAccountId
     *
     * @return self
     */
    public function setInstagramAccountId(?string $instagramAccountId): self
    {
        $this->initialized['instagramAccountId'] = true;
        $this->instagramAccountId = $instagramAccountId;
        return $this;
    }
    /**
     * The dataset (Meta pixel) new ad groups count website conversions with unless a request names another; null without a default.
     *
     * @return string|null
     */
    public function getDatasetId(): ?string
    {
        return $this->datasetId;
    }
    /**
     * The dataset (Meta pixel) new ad groups count website conversions with unless a request names another; null without a default.
     *
     * @param string|null $datasetId
     *
     * @return self
     */
    public function setDatasetId(?string $datasetId): self
    {
        $this->initialized['datasetId'] = true;
        $this->datasetId = $datasetId;
        return $this;
    }
    /**
     * The URL parameters added to new ads' links unless a request gives its own. Voidhash's defaults carry the tracking its attribution reads.
     *
     * @return string
     */
    public function getUrlParameters(): string
    {
        return $this->urlParameters;
    }
    /**
     * The URL parameters added to new ads' links unless a request gives its own. Voidhash's defaults carry the tracking its attribution reads.
     *
     * @param string $urlParameters
     *
     * @return self
     */
    public function setUrlParameters(string $urlParameters): self
    {
        $this->initialized['urlParameters'] = true;
        $this->urlParameters = $urlParameters;
        return $this;
    }
    /**
     * Who benefits from ads shown in the EU, as the Digital Services Act asks; null to leave it to the platform's own default.
     *
     * @return string|null
     */
    public function getDsaBeneficiary(): ?string
    {
        return $this->dsaBeneficiary;
    }
    /**
     * Who benefits from ads shown in the EU, as the Digital Services Act asks; null to leave it to the platform's own default.
     *
     * @param string|null $dsaBeneficiary
     *
     * @return self
     */
    public function setDsaBeneficiary(?string $dsaBeneficiary): self
    {
        $this->initialized['dsaBeneficiary'] = true;
        $this->dsaBeneficiary = $dsaBeneficiary;
        return $this;
    }
    /**
     * Who pays for ads shown in the EU, as the Digital Services Act asks; null to leave it to the platform's own default.
     *
     * @return string|null
     */
    public function getDsaPayor(): ?string
    {
        return $this->dsaPayor;
    }
    /**
     * Who pays for ads shown in the EU, as the Digital Services Act asks; null to leave it to the platform's own default.
     *
     * @param string|null $dsaPayor
     *
     * @return self
     */
    public function setDsaPayor(?string $dsaPayor): self
    {
        $this->initialized['dsaPayor'] = true;
        $this->dsaPayor = $dsaPayor;
        return $this;
    }
    /**
     * The most any one daily budget, or a lifetime budget's average per day left of its schedule, may be, in minor units of `currency`. It catches an amount entered a hundred times too large. Always set while managing is on; null when none was ever set.
     *
     * @return int|null
     */
    public function getDailyBudgetLimit(): ?int
    {
        return $this->dailyBudgetLimit;
    }
    /**
     * The most any one daily budget, or a lifetime budget's average per day left of its schedule, may be, in minor units of `currency`. It catches an amount entered a hundred times too large. Always set while managing is on; null when none was ever set.
     *
     * @param int|null $dailyBudgetLimit
     *
     * @return self
     */
    public function setDailyBudgetLimit(?int $dailyBudgetLimit): self
    {
        $this->initialized['dailyBudgetLimit'] = true;
        $this->dailyBudgetLimit = $dailyBudgetLimit;
        return $this;
    }
}