<?php

namespace Voidhash\Generated\Core\Model;

class ReengagementGroup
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
     * The attribution link, by `link`. Null by `campaign`, and on the row of ads that open the app with a link of their own.
     *
     * @var string|null
     */
    protected $linkId;
    /**
     * The link's name.
     *
     * @var string|null
     */
    protected $linkName;
    /**
     * The ad network, by `campaign`, such as `meta`. Null for a campaign that is no ad.
     *
     * @var string|null
     */
    protected $network;
    /**
     * The ad platform's id of the campaign, by `campaign`, when the link carried it.
     *
     * @var string|null
     */
    protected $campaignId;
    /**
     * The campaign's name, by `campaign`: as synced from the ad platform, else as the link says. All campaign fields are null on the row of links that carry none.
     *
     * @var string|null
     */
    protected $campaignName;
    /**
     * Times a link brought someone back. The same link opened again within half an hour counts once.
     *
     * @var int
     */
    protected $opens;
    /**
     * People brought back.
     *
     * @var int
     */
    protected $people;
    /**
     * People who started a credited trial.
     *
     * @var int
     */
    protected $trialStarters;
    /**
     * People who made a credited purchase; a refunded payer still counts.
     *
     * @var int
     */
    protected $payingPeople;
    /**
     * Credited purchases, in integer minor units of the report currency, such as cents.
     *
     * @var int
     */
    protected $grossRevenue;
    /**
     * Refunds of credited purchases, net of reversed refunds, in integer minor units of the report currency, such as cents.
     *
     * @var int
     */
    protected $refunds;
    /**
     * `grossRevenue - refunds`, in integer minor units of the report currency, such as cents. It may also count for the campaign that brought the install.
     *
     * @var int
     */
    protected $netRevenue;
    /**
     * The attribution link, by `link`. Null by `campaign`, and on the row of ads that open the app with a link of their own.
     *
     * @return string|null
     */
    public function getLinkId(): ?string
    {
        return $this->linkId;
    }
    /**
     * The attribution link, by `link`. Null by `campaign`, and on the row of ads that open the app with a link of their own.
     *
     * @param string|null $linkId
     *
     * @return self
     */
    public function setLinkId(?string $linkId): self
    {
        $this->initialized['linkId'] = true;
        $this->linkId = $linkId;
        return $this;
    }
    /**
     * The link's name.
     *
     * @return string|null
     */
    public function getLinkName(): ?string
    {
        return $this->linkName;
    }
    /**
     * The link's name.
     *
     * @param string|null $linkName
     *
     * @return self
     */
    public function setLinkName(?string $linkName): self
    {
        $this->initialized['linkName'] = true;
        $this->linkName = $linkName;
        return $this;
    }
    /**
     * The ad network, by `campaign`, such as `meta`. Null for a campaign that is no ad.
     *
     * @return string|null
     */
    public function getNetwork(): ?string
    {
        return $this->network;
    }
    /**
     * The ad network, by `campaign`, such as `meta`. Null for a campaign that is no ad.
     *
     * @param string|null $network
     *
     * @return self
     */
    public function setNetwork(?string $network): self
    {
        $this->initialized['network'] = true;
        $this->network = $network;
        return $this;
    }
    /**
     * The ad platform's id of the campaign, by `campaign`, when the link carried it.
     *
     * @return string|null
     */
    public function getCampaignId(): ?string
    {
        return $this->campaignId;
    }
    /**
     * The ad platform's id of the campaign, by `campaign`, when the link carried it.
     *
     * @param string|null $campaignId
     *
     * @return self
     */
    public function setCampaignId(?string $campaignId): self
    {
        $this->initialized['campaignId'] = true;
        $this->campaignId = $campaignId;
        return $this;
    }
    /**
     * The campaign's name, by `campaign`: as synced from the ad platform, else as the link says. All campaign fields are null on the row of links that carry none.
     *
     * @return string|null
     */
    public function getCampaignName(): ?string
    {
        return $this->campaignName;
    }
    /**
     * The campaign's name, by `campaign`: as synced from the ad platform, else as the link says. All campaign fields are null on the row of links that carry none.
     *
     * @param string|null $campaignName
     *
     * @return self
     */
    public function setCampaignName(?string $campaignName): self
    {
        $this->initialized['campaignName'] = true;
        $this->campaignName = $campaignName;
        return $this;
    }
    /**
     * Times a link brought someone back. The same link opened again within half an hour counts once.
     *
     * @return int
     */
    public function getOpens(): int
    {
        return $this->opens;
    }
    /**
     * Times a link brought someone back. The same link opened again within half an hour counts once.
     *
     * @param int $opens
     *
     * @return self
     */
    public function setOpens(int $opens): self
    {
        $this->initialized['opens'] = true;
        $this->opens = $opens;
        return $this;
    }
    /**
     * People brought back.
     *
     * @return int
     */
    public function getPeople(): int
    {
        return $this->people;
    }
    /**
     * People brought back.
     *
     * @param int $people
     *
     * @return self
     */
    public function setPeople(int $people): self
    {
        $this->initialized['people'] = true;
        $this->people = $people;
        return $this;
    }
    /**
     * People who started a credited trial.
     *
     * @return int
     */
    public function getTrialStarters(): int
    {
        return $this->trialStarters;
    }
    /**
     * People who started a credited trial.
     *
     * @param int $trialStarters
     *
     * @return self
     */
    public function setTrialStarters(int $trialStarters): self
    {
        $this->initialized['trialStarters'] = true;
        $this->trialStarters = $trialStarters;
        return $this;
    }
    /**
     * People who made a credited purchase; a refunded payer still counts.
     *
     * @return int
     */
    public function getPayingPeople(): int
    {
        return $this->payingPeople;
    }
    /**
     * People who made a credited purchase; a refunded payer still counts.
     *
     * @param int $payingPeople
     *
     * @return self
     */
    public function setPayingPeople(int $payingPeople): self
    {
        $this->initialized['payingPeople'] = true;
        $this->payingPeople = $payingPeople;
        return $this;
    }
    /**
     * Credited purchases, in integer minor units of the report currency, such as cents.
     *
     * @return int
     */
    public function getGrossRevenue(): int
    {
        return $this->grossRevenue;
    }
    /**
     * Credited purchases, in integer minor units of the report currency, such as cents.
     *
     * @param int $grossRevenue
     *
     * @return self
     */
    public function setGrossRevenue(int $grossRevenue): self
    {
        $this->initialized['grossRevenue'] = true;
        $this->grossRevenue = $grossRevenue;
        return $this;
    }
    /**
     * Refunds of credited purchases, net of reversed refunds, in integer minor units of the report currency, such as cents.
     *
     * @return int
     */
    public function getRefunds(): int
    {
        return $this->refunds;
    }
    /**
     * Refunds of credited purchases, net of reversed refunds, in integer minor units of the report currency, such as cents.
     *
     * @param int $refunds
     *
     * @return self
     */
    public function setRefunds(int $refunds): self
    {
        $this->initialized['refunds'] = true;
        $this->refunds = $refunds;
        return $this;
    }
    /**
     * `grossRevenue - refunds`, in integer minor units of the report currency, such as cents. It may also count for the campaign that brought the install.
     *
     * @return int
     */
    public function getNetRevenue(): int
    {
        return $this->netRevenue;
    }
    /**
     * `grossRevenue - refunds`, in integer minor units of the report currency, such as cents. It may also count for the campaign that brought the install.
     *
     * @param int $netRevenue
     *
     * @return self
     */
    public function setNetRevenue(int $netRevenue): self
    {
        $this->initialized['netRevenue'] = true;
        $this->netRevenue = $netRevenue;
        return $this;
    }
}