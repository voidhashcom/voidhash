<?php

namespace Voidhash\Generated\Core\Model;

class UpdateAdManagementSettingsBodyJsonEncoding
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
     * The Facebook Page new ads run as, by the platform's id; null removes the default. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $pageId;
    /**
     * The Instagram account new ads run as, by the platform's id; null removes the default. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $instagramAccountId;
    /**
     * The dataset (Meta pixel) new ad groups count website conversions with, by the platform's id; null removes the default. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $datasetId;
    /**
     * The URL parameters added to new ads' links. They must carry `campaign_id`, `adset_id` and `ad_id`, which Voidhash's attribution reads; null returns to Voidhash's defaults. Left out, they stay as they are.
     *
     * @var string|null
     */
    protected $urlParameters;
    /**
     * Who benefits from ads shown in the EU, up to 512 characters; null removes it. Set the beneficiary and the payor together. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $dsaBeneficiary;
    /**
     * Who pays for ads shown in the EU, up to 512 characters; null removes it. Set the beneficiary and the payor together. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $dsaPayor;
    /**
     * The most any one daily budget may be set to, a positive whole number of minor units of the account's currency. Budgets already set stay. Only a person can raise it, in Studio; null removes it, which needs managing to be off. Left out, it stays as it is.
     *
     * @var int|null
     */
    protected $dailyBudgetLimit;
    /**
     * The Facebook Page new ads run as, by the platform's id; null removes the default. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getPageId(): ?string
    {
        return $this->pageId;
    }
    /**
     * The Facebook Page new ads run as, by the platform's id; null removes the default. Left out, it stays as it is.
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
     * The Instagram account new ads run as, by the platform's id; null removes the default. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getInstagramAccountId(): ?string
    {
        return $this->instagramAccountId;
    }
    /**
     * The Instagram account new ads run as, by the platform's id; null removes the default. Left out, it stays as it is.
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
     * The dataset (Meta pixel) new ad groups count website conversions with, by the platform's id; null removes the default. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getDatasetId(): ?string
    {
        return $this->datasetId;
    }
    /**
     * The dataset (Meta pixel) new ad groups count website conversions with, by the platform's id; null removes the default. Left out, it stays as it is.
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
     * The URL parameters added to new ads' links. They must carry `campaign_id`, `adset_id` and `ad_id`, which Voidhash's attribution reads; null returns to Voidhash's defaults. Left out, they stay as they are.
     *
     * @return string|null
     */
    public function getUrlParameters(): ?string
    {
        return $this->urlParameters;
    }
    /**
     * The URL parameters added to new ads' links. They must carry `campaign_id`, `adset_id` and `ad_id`, which Voidhash's attribution reads; null returns to Voidhash's defaults. Left out, they stay as they are.
     *
     * @param string|null $urlParameters
     *
     * @return self
     */
    public function setUrlParameters(?string $urlParameters): self
    {
        $this->initialized['urlParameters'] = true;
        $this->urlParameters = $urlParameters;
        return $this;
    }
    /**
     * Who benefits from ads shown in the EU, up to 512 characters; null removes it. Set the beneficiary and the payor together. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getDsaBeneficiary(): ?string
    {
        return $this->dsaBeneficiary;
    }
    /**
     * Who benefits from ads shown in the EU, up to 512 characters; null removes it. Set the beneficiary and the payor together. Left out, it stays as it is.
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
     * Who pays for ads shown in the EU, up to 512 characters; null removes it. Set the beneficiary and the payor together. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getDsaPayor(): ?string
    {
        return $this->dsaPayor;
    }
    /**
     * Who pays for ads shown in the EU, up to 512 characters; null removes it. Set the beneficiary and the payor together. Left out, it stays as it is.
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
     * The most any one daily budget may be set to, a positive whole number of minor units of the account's currency. Budgets already set stay. Only a person can raise it, in Studio; null removes it, which needs managing to be off. Left out, it stays as it is.
     *
     * @return int|null
     */
    public function getDailyBudgetLimit(): ?int
    {
        return $this->dailyBudgetLimit;
    }
    /**
     * The most any one daily budget may be set to, a positive whole number of minor units of the account's currency. Budgets already set stay. Only a person can raise it, in Studio; null removes it, which needs managing to be off. Left out, it stays as it is.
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