<?php

namespace Voidhash\Generated\Core\Model;

class AdsKeywordRow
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
     * The keyword id within this ad group.
     *
     * @var string
     */
    protected $id;
    /**
     * The platform's campaign id.
     *
     * @var string
     */
    protected $campaignId;
    /**
     * The platform's ad group id.
     *
     * @var string
     */
    protected $adGroupId;
    /**
     * The keyword text.
     *
     * @var string
     */
    protected $text;
    /**
     * How the platform matches the keyword to a search.
     *
     * @var string
     */
    protected $matchType;
    /**
     * What the platform reports for the keyword.
     *
     * @var AdsKeywordRowReported
     */
    protected $reported;
    /**
     * Voidhash outcomes, null without analytics access or a known Apple organization, and always null for Google Ads, which does not say which keyword an install came from.
     *
     * @var AdsKeywordRowMeasured|null
     */
    protected $measured;
    /**
     * The keyword id within this ad group.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The keyword id within this ad group.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The platform's campaign id.
     *
     * @return string
     */
    public function getCampaignId(): string
    {
        return $this->campaignId;
    }
    /**
     * The platform's campaign id.
     *
     * @param string $campaignId
     *
     * @return self
     */
    public function setCampaignId(string $campaignId): self
    {
        $this->initialized['campaignId'] = true;
        $this->campaignId = $campaignId;
        return $this;
    }
    /**
     * The platform's ad group id.
     *
     * @return string
     */
    public function getAdGroupId(): string
    {
        return $this->adGroupId;
    }
    /**
     * The platform's ad group id.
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
     * The keyword text.
     *
     * @return string
     */
    public function getText(): string
    {
        return $this->text;
    }
    /**
     * The keyword text.
     *
     * @param string $text
     *
     * @return self
     */
    public function setText(string $text): self
    {
        $this->initialized['text'] = true;
        $this->text = $text;
        return $this;
    }
    /**
     * How the platform matches the keyword to a search.
     *
     * @return string
     */
    public function getMatchType(): string
    {
        return $this->matchType;
    }
    /**
     * How the platform matches the keyword to a search.
     *
     * @param string $matchType
     *
     * @return self
     */
    public function setMatchType(string $matchType): self
    {
        $this->initialized['matchType'] = true;
        $this->matchType = $matchType;
        return $this;
    }
    /**
     * What the platform reports for the keyword.
     *
     * @return AdsKeywordRowReported
     */
    public function getReported(): AdsKeywordRowReported
    {
        return $this->reported;
    }
    /**
     * What the platform reports for the keyword.
     *
     * @param AdsKeywordRowReported $reported
     *
     * @return self
     */
    public function setReported(AdsKeywordRowReported $reported): self
    {
        $this->initialized['reported'] = true;
        $this->reported = $reported;
        return $this;
    }
    /**
     * Voidhash outcomes, null without analytics access or a known Apple organization, and always null for Google Ads, which does not say which keyword an install came from.
     *
     * @return AdsKeywordRowMeasured|null
     */
    public function getMeasured(): ?AdsKeywordRowMeasured
    {
        return $this->measured;
    }
    /**
     * Voidhash outcomes, null without analytics access or a known Apple organization, and always null for Google Ads, which does not say which keyword an install came from.
     *
     * @param AdsKeywordRowMeasured|null $measured
     *
     * @return self
     */
    public function setMeasured(?AdsKeywordRowMeasured $measured): self
    {
        $this->initialized['measured'] = true;
        $this->measured = $measured;
        return $this;
    }
}