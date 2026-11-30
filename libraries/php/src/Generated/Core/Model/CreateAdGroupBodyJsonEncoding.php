<?php

namespace Voidhash\Generated\Core\Model;

class CreateAdGroupBodyJsonEncoding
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
     * The campaign to create it in, by the platform's id.
     *
     * @var string
     */
    protected $campaignId;
    /**
     * The ad group's name, 1 to 400 characters.
     *
     * @var string
     */
    protected $name;
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @var string
     */
    protected $status;
    /**
     * A budget, spent each day or over the object's whole schedule.
     *
     * @var AdBudgetInput
     */
    protected $budget;
    /**
     * How the platform bids: `lowest_cost`, `cost_cap` and `bid_cap` (which need an ad group's `bidAmount`) or `min_roas` (which needs its `minRoas`).
     *
     * @var string
     */
    protected $bidStrategy;
    /**
     * The bid cap or target cost of `bid_cap` and `cost_cap`, in minor units of the account's currency.
     *
     * @var int|null
     */
    protected $bidAmount;
    /**
     * The return on ad spend `min_roas` aims for, from 0.01 to 1000, such as 1.5.
     *
     * @var float|null
     */
    protected $minRoas;
    /**
     * The event a new ad group optimizes delivery for. Conversions (`purchase`, `subscribe`, `start_trial`, `complete_registration`, `lead`, `add_to_cart`, `initiate_checkout`, `view_content`) are counted on a website or in an app, `app_install` in an app.
     *
     * @var string
     */
    protected $optimizationEvent;
    /**
     * Where an ad group's conversions happen: on a `website` or in an `app`.
     *
     * @var string
     */
    protected $conversionLocation;
    /**
     * The dataset (Meta pixel) website conversions are counted with; the account's default unless given.
     *
     * @var string|null
     */
    protected $datasetId;
    /**
     * The app whose installs or events an ad group counts.
     *
     * @var AdConversionApp
     */
    protected $app;
    /**
     * How long after a click or a view the platform credits conversions to an ad.
     *
     * @var AdAttributionWindow
     */
    protected $attributionWindow;
    /**
     * Whom an ad group's ads reach.
     *
     * @var AdTargeting
     */
    protected $targeting;
    /**
     * Where an ad group's ads show.
     *
     * @var AdPlacements
     */
    protected $placements;
    /**
     * When it starts, as an ISO 8601 timestamp; right away unless given.
     *
     * @var string|null
     */
    protected $startsAt;
    /**
     * When it ends, as an ISO 8601 timestamp. Required with a lifetime budget; otherwise it runs on unless given.
     *
     * @var string|null
     */
    protected $endsAt;
    /**
     * Who benefits from ads shown in the EU; the account's default unless given. Give it with `dsaPayor`.
     *
     * @var string|null
     */
    protected $dsaBeneficiary;
    /**
     * Who pays for ads shown in the EU; the account's default unless given. Give it with `dsaBeneficiary`.
     *
     * @var string|null
     */
    protected $dsaPayor;
    /**
     * The campaign to create it in, by the platform's id.
     *
     * @return string
     */
    public function getCampaignId(): string
    {
        return $this->campaignId;
    }
    /**
     * The campaign to create it in, by the platform's id.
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
     * The ad group's name, 1 to 400 characters.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The ad group's name, 1 to 400 characters.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * A budget, spent each day or over the object's whole schedule.
     *
     * @return AdBudgetInput
     */
    public function getBudget(): AdBudgetInput
    {
        return $this->budget;
    }
    /**
     * A budget, spent each day or over the object's whole schedule.
     *
     * @param AdBudgetInput $budget
     *
     * @return self
     */
    public function setBudget(AdBudgetInput $budget): self
    {
        $this->initialized['budget'] = true;
        $this->budget = $budget;
        return $this;
    }
    /**
     * How the platform bids: `lowest_cost`, `cost_cap` and `bid_cap` (which need an ad group's `bidAmount`) or `min_roas` (which needs its `minRoas`).
     *
     * @return string
     */
    public function getBidStrategy(): string
    {
        return $this->bidStrategy;
    }
    /**
     * How the platform bids: `lowest_cost`, `cost_cap` and `bid_cap` (which need an ad group's `bidAmount`) or `min_roas` (which needs its `minRoas`).
     *
     * @param string $bidStrategy
     *
     * @return self
     */
    public function setBidStrategy(string $bidStrategy): self
    {
        $this->initialized['bidStrategy'] = true;
        $this->bidStrategy = $bidStrategy;
        return $this;
    }
    /**
     * The bid cap or target cost of `bid_cap` and `cost_cap`, in minor units of the account's currency.
     *
     * @return int|null
     */
    public function getBidAmount(): ?int
    {
        return $this->bidAmount;
    }
    /**
     * The bid cap or target cost of `bid_cap` and `cost_cap`, in minor units of the account's currency.
     *
     * @param int|null $bidAmount
     *
     * @return self
     */
    public function setBidAmount(?int $bidAmount): self
    {
        $this->initialized['bidAmount'] = true;
        $this->bidAmount = $bidAmount;
        return $this;
    }
    /**
     * The return on ad spend `min_roas` aims for, from 0.01 to 1000, such as 1.5.
     *
     * @return float|null
     */
    public function getMinRoas(): ?float
    {
        return $this->minRoas;
    }
    /**
     * The return on ad spend `min_roas` aims for, from 0.01 to 1000, such as 1.5.
     *
     * @param float|null $minRoas
     *
     * @return self
     */
    public function setMinRoas(?float $minRoas): self
    {
        $this->initialized['minRoas'] = true;
        $this->minRoas = $minRoas;
        return $this;
    }
    /**
     * The event a new ad group optimizes delivery for. Conversions (`purchase`, `subscribe`, `start_trial`, `complete_registration`, `lead`, `add_to_cart`, `initiate_checkout`, `view_content`) are counted on a website or in an app, `app_install` in an app.
     *
     * @return string
     */
    public function getOptimizationEvent(): string
    {
        return $this->optimizationEvent;
    }
    /**
     * The event a new ad group optimizes delivery for. Conversions (`purchase`, `subscribe`, `start_trial`, `complete_registration`, `lead`, `add_to_cart`, `initiate_checkout`, `view_content`) are counted on a website or in an app, `app_install` in an app.
     *
     * @param string $optimizationEvent
     *
     * @return self
     */
    public function setOptimizationEvent(string $optimizationEvent): self
    {
        $this->initialized['optimizationEvent'] = true;
        $this->optimizationEvent = $optimizationEvent;
        return $this;
    }
    /**
     * Where an ad group's conversions happen: on a `website` or in an `app`.
     *
     * @return string
     */
    public function getConversionLocation(): string
    {
        return $this->conversionLocation;
    }
    /**
     * Where an ad group's conversions happen: on a `website` or in an `app`.
     *
     * @param string $conversionLocation
     *
     * @return self
     */
    public function setConversionLocation(string $conversionLocation): self
    {
        $this->initialized['conversionLocation'] = true;
        $this->conversionLocation = $conversionLocation;
        return $this;
    }
    /**
     * The dataset (Meta pixel) website conversions are counted with; the account's default unless given.
     *
     * @return string|null
     */
    public function getDatasetId(): ?string
    {
        return $this->datasetId;
    }
    /**
     * The dataset (Meta pixel) website conversions are counted with; the account's default unless given.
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
     * The app whose installs or events an ad group counts.
     *
     * @return AdConversionApp
     */
    public function getApp(): AdConversionApp
    {
        return $this->app;
    }
    /**
     * The app whose installs or events an ad group counts.
     *
     * @param AdConversionApp $app
     *
     * @return self
     */
    public function setApp(AdConversionApp $app): self
    {
        $this->initialized['app'] = true;
        $this->app = $app;
        return $this;
    }
    /**
     * How long after a click or a view the platform credits conversions to an ad.
     *
     * @return AdAttributionWindow
     */
    public function getAttributionWindow(): AdAttributionWindow
    {
        return $this->attributionWindow;
    }
    /**
     * How long after a click or a view the platform credits conversions to an ad.
     *
     * @param AdAttributionWindow $attributionWindow
     *
     * @return self
     */
    public function setAttributionWindow(AdAttributionWindow $attributionWindow): self
    {
        $this->initialized['attributionWindow'] = true;
        $this->attributionWindow = $attributionWindow;
        return $this;
    }
    /**
     * Whom an ad group's ads reach.
     *
     * @return AdTargeting
     */
    public function getTargeting(): AdTargeting
    {
        return $this->targeting;
    }
    /**
     * Whom an ad group's ads reach.
     *
     * @param AdTargeting $targeting
     *
     * @return self
     */
    public function setTargeting(AdTargeting $targeting): self
    {
        $this->initialized['targeting'] = true;
        $this->targeting = $targeting;
        return $this;
    }
    /**
     * Where an ad group's ads show.
     *
     * @return AdPlacements
     */
    public function getPlacements(): AdPlacements
    {
        return $this->placements;
    }
    /**
     * Where an ad group's ads show.
     *
     * @param AdPlacements $placements
     *
     * @return self
     */
    public function setPlacements(AdPlacements $placements): self
    {
        $this->initialized['placements'] = true;
        $this->placements = $placements;
        return $this;
    }
    /**
     * When it starts, as an ISO 8601 timestamp; right away unless given.
     *
     * @return string|null
     */
    public function getStartsAt(): ?string
    {
        return $this->startsAt;
    }
    /**
     * When it starts, as an ISO 8601 timestamp; right away unless given.
     *
     * @param string|null $startsAt
     *
     * @return self
     */
    public function setStartsAt(?string $startsAt): self
    {
        $this->initialized['startsAt'] = true;
        $this->startsAt = $startsAt;
        return $this;
    }
    /**
     * When it ends, as an ISO 8601 timestamp. Required with a lifetime budget; otherwise it runs on unless given.
     *
     * @return string|null
     */
    public function getEndsAt(): ?string
    {
        return $this->endsAt;
    }
    /**
     * When it ends, as an ISO 8601 timestamp. Required with a lifetime budget; otherwise it runs on unless given.
     *
     * @param string|null $endsAt
     *
     * @return self
     */
    public function setEndsAt(?string $endsAt): self
    {
        $this->initialized['endsAt'] = true;
        $this->endsAt = $endsAt;
        return $this;
    }
    /**
     * Who benefits from ads shown in the EU; the account's default unless given. Give it with `dsaPayor`.
     *
     * @return string|null
     */
    public function getDsaBeneficiary(): ?string
    {
        return $this->dsaBeneficiary;
    }
    /**
     * Who benefits from ads shown in the EU; the account's default unless given. Give it with `dsaPayor`.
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
     * Who pays for ads shown in the EU; the account's default unless given. Give it with `dsaBeneficiary`.
     *
     * @return string|null
     */
    public function getDsaPayor(): ?string
    {
        return $this->dsaPayor;
    }
    /**
     * Who pays for ads shown in the EU; the account's default unless given. Give it with `dsaBeneficiary`.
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
}