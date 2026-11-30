<?php

namespace Voidhash\Generated\Core\Model;

class AdCampaignSyncJsonEncoding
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
     * @var AdCampaignJsonEncoding
     */
    protected $campaign;
    /**
     * Whether each ad group may also spend up to 20% of the others' daily budgets (Meta's ad set budget sharing), so a daily budget's ceiling is 20% higher. Campaigns made through Voidhash have it off. Null when the platform does not say.
     *
     * @var bool|null
     */
    protected $isBudgetSharingEnabled;
    /**
     * @return AdCampaignJsonEncoding
     */
    public function getCampaign(): AdCampaignJsonEncoding
    {
        return $this->campaign;
    }
    /**
     * @param AdCampaignJsonEncoding $campaign
     *
     * @return self
     */
    public function setCampaign(AdCampaignJsonEncoding $campaign): self
    {
        $this->initialized['campaign'] = true;
        $this->campaign = $campaign;
        return $this;
    }
    /**
     * Whether each ad group may also spend up to 20% of the others' daily budgets (Meta's ad set budget sharing), so a daily budget's ceiling is 20% higher. Campaigns made through Voidhash have it off. Null when the platform does not say.
     *
     * @return bool|null
     */
    public function getIsBudgetSharingEnabled(): ?bool
    {
        return $this->isBudgetSharingEnabled;
    }
    /**
     * Whether each ad group may also spend up to 20% of the others' daily budgets (Meta's ad set budget sharing), so a daily budget's ceiling is 20% higher. Campaigns made through Voidhash have it off. Null when the platform does not say.
     *
     * @param bool|null $isBudgetSharingEnabled
     *
     * @return self
     */
    public function setIsBudgetSharingEnabled(?bool $isBudgetSharingEnabled): self
    {
        $this->initialized['isBudgetSharingEnabled'] = true;
        $this->isBudgetSharingEnabled = $isBudgetSharingEnabled;
        return $this;
    }
}