<?php

namespace Voidhash\Generated\Core\Model;

class ReengagementReportResultJsonEncodingTotals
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