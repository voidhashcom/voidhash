<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportMatches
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
     * Everyone with a connected ad network's click id or tags.
     *
     * @var AdsMeasuredOutcomes3
     */
    protected $network;
    /**
     * Those whose link also named a campaign of the ad accounts.
     *
     * @var AdsMeasuredOutcomes4
     */
    protected $campaign;
    /**
     * Those whose link also named its ad set.
     *
     * @var AdsMeasuredOutcomes5
     */
    protected $adSet;
    /**
     * Those whose link also named its ad.
     *
     * @var AdsMeasuredOutcomes6
     */
    protected $ad;
    /**
     * Everyone with a connected ad network's click id or tags.
     *
     * @return AdsMeasuredOutcomes3
     */
    public function getNetwork(): AdsMeasuredOutcomes3
    {
        return $this->network;
    }
    /**
     * Everyone with a connected ad network's click id or tags.
     *
     * @param AdsMeasuredOutcomes3 $network
     *
     * @return self
     */
    public function setNetwork(AdsMeasuredOutcomes3 $network): self
    {
        $this->initialized['network'] = true;
        $this->network = $network;
        return $this;
    }
    /**
     * Those whose link also named a campaign of the ad accounts.
     *
     * @return AdsMeasuredOutcomes4
     */
    public function getCampaign(): AdsMeasuredOutcomes4
    {
        return $this->campaign;
    }
    /**
     * Those whose link also named a campaign of the ad accounts.
     *
     * @param AdsMeasuredOutcomes4 $campaign
     *
     * @return self
     */
    public function setCampaign(AdsMeasuredOutcomes4 $campaign): self
    {
        $this->initialized['campaign'] = true;
        $this->campaign = $campaign;
        return $this;
    }
    /**
     * Those whose link also named its ad set.
     *
     * @return AdsMeasuredOutcomes5
     */
    public function getAdSet(): AdsMeasuredOutcomes5
    {
        return $this->adSet;
    }
    /**
     * Those whose link also named its ad set.
     *
     * @param AdsMeasuredOutcomes5 $adSet
     *
     * @return self
     */
    public function setAdSet(AdsMeasuredOutcomes5 $adSet): self
    {
        $this->initialized['adSet'] = true;
        $this->adSet = $adSet;
        return $this;
    }
    /**
     * Those whose link also named its ad.
     *
     * @return AdsMeasuredOutcomes6
     */
    public function getAd(): AdsMeasuredOutcomes6
    {
        return $this->ad;
    }
    /**
     * Those whose link also named its ad.
     *
     * @param AdsMeasuredOutcomes6 $ad
     *
     * @return self
     */
    public function setAd(AdsMeasuredOutcomes6 $ad): self
    {
        $this->initialized['ad'] = true;
        $this->ad = $ad;
        return $this;
    }
}