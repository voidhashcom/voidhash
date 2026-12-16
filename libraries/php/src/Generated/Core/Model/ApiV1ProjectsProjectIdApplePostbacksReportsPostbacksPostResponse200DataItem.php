<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem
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
     * UTC day of receipt, YYYY-MM-DD.
     *
     * @var string
     */
    protected $day;
    /**
     * Whether this is a development postback.
     *
     * @var bool
     */
    protected $isTest;
    /**
     * Apple framework, skadnetwork or adattributionkit.
     *
     * @var string
     */
    protected $framework;
    /**
     * The network identifier assigned by Apple.
     *
     * @var string
     */
    protected $adNetworkId;
    /**
     * The reported digits or legacy campaign id, null when withheld.
     *
     * @var string|null
     */
    protected $sourceIdentifier;
    /**
     * Conversion window index, from 0 to 2.
     *
     * @var int
     */
    protected $sequenceIndex;
    /**
     * Download, redownload or re-engagement, null when withheld.
     *
     * @var string|null
     */
    protected $conversionType;
    /**
     * Fine conversion value from 0 to 63, null when withheld.
     *
     * @var int|null
     */
    protected $fineValue;
    /**
     * Low, medium or high, null when withheld.
     *
     * @var string|null
     */
    protected $coarseValue;
    /**
     * Possible meanings under today's rules, empty for an unknown or withheld value.
     *
     * @var list<ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItemMeaningsItem>
     */
    protected $meanings;
    /**
     * Winning postbacks, including legacy versions with only winners.
     *
     * @var int
     */
    protected $wins;
    /**
     * Postbacks explicitly reporting a loss.
     *
     * @var int
     */
    protected $losses;
    /**
     * UTC day of receipt, YYYY-MM-DD.
     *
     * @return string
     */
    public function getDay(): string
    {
        return $this->day;
    }
    /**
     * UTC day of receipt, YYYY-MM-DD.
     *
     * @param string $day
     *
     * @return self
     */
    public function setDay(string $day): self
    {
        $this->initialized['day'] = true;
        $this->day = $day;
        return $this;
    }
    /**
     * Whether this is a development postback.
     *
     * @return bool
     */
    public function getIsTest(): bool
    {
        return $this->isTest;
    }
    /**
     * Whether this is a development postback.
     *
     * @param bool $isTest
     *
     * @return self
     */
    public function setIsTest(bool $isTest): self
    {
        $this->initialized['isTest'] = true;
        $this->isTest = $isTest;
        return $this;
    }
    /**
     * Apple framework, skadnetwork or adattributionkit.
     *
     * @return string
     */
    public function getFramework(): string
    {
        return $this->framework;
    }
    /**
     * Apple framework, skadnetwork or adattributionkit.
     *
     * @param string $framework
     *
     * @return self
     */
    public function setFramework(string $framework): self
    {
        $this->initialized['framework'] = true;
        $this->framework = $framework;
        return $this;
    }
    /**
     * The network identifier assigned by Apple.
     *
     * @return string
     */
    public function getAdNetworkId(): string
    {
        return $this->adNetworkId;
    }
    /**
     * The network identifier assigned by Apple.
     *
     * @param string $adNetworkId
     *
     * @return self
     */
    public function setAdNetworkId(string $adNetworkId): self
    {
        $this->initialized['adNetworkId'] = true;
        $this->adNetworkId = $adNetworkId;
        return $this;
    }
    /**
     * The reported digits or legacy campaign id, null when withheld.
     *
     * @return string|null
     */
    public function getSourceIdentifier(): ?string
    {
        return $this->sourceIdentifier;
    }
    /**
     * The reported digits or legacy campaign id, null when withheld.
     *
     * @param string|null $sourceIdentifier
     *
     * @return self
     */
    public function setSourceIdentifier(?string $sourceIdentifier): self
    {
        $this->initialized['sourceIdentifier'] = true;
        $this->sourceIdentifier = $sourceIdentifier;
        return $this;
    }
    /**
     * Conversion window index, from 0 to 2.
     *
     * @return int
     */
    public function getSequenceIndex(): int
    {
        return $this->sequenceIndex;
    }
    /**
     * Conversion window index, from 0 to 2.
     *
     * @param int $sequenceIndex
     *
     * @return self
     */
    public function setSequenceIndex(int $sequenceIndex): self
    {
        $this->initialized['sequenceIndex'] = true;
        $this->sequenceIndex = $sequenceIndex;
        return $this;
    }
    /**
     * Download, redownload or re-engagement, null when withheld.
     *
     * @return string|null
     */
    public function getConversionType(): ?string
    {
        return $this->conversionType;
    }
    /**
     * Download, redownload or re-engagement, null when withheld.
     *
     * @param string|null $conversionType
     *
     * @return self
     */
    public function setConversionType(?string $conversionType): self
    {
        $this->initialized['conversionType'] = true;
        $this->conversionType = $conversionType;
        return $this;
    }
    /**
     * Fine conversion value from 0 to 63, null when withheld.
     *
     * @return int|null
     */
    public function getFineValue(): ?int
    {
        return $this->fineValue;
    }
    /**
     * Fine conversion value from 0 to 63, null when withheld.
     *
     * @param int|null $fineValue
     *
     * @return self
     */
    public function setFineValue(?int $fineValue): self
    {
        $this->initialized['fineValue'] = true;
        $this->fineValue = $fineValue;
        return $this;
    }
    /**
     * Low, medium or high, null when withheld.
     *
     * @return string|null
     */
    public function getCoarseValue(): ?string
    {
        return $this->coarseValue;
    }
    /**
     * Low, medium or high, null when withheld.
     *
     * @param string|null $coarseValue
     *
     * @return self
     */
    public function setCoarseValue(?string $coarseValue): self
    {
        $this->initialized['coarseValue'] = true;
        $this->coarseValue = $coarseValue;
        return $this;
    }
    /**
     * Possible meanings under today's rules, empty for an unknown or withheld value.
     *
     * @return list<ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItemMeaningsItem>
     */
    public function getMeanings(): array
    {
        return $this->meanings;
    }
    /**
     * Possible meanings under today's rules, empty for an unknown or withheld value.
     *
     * @param list<ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItemMeaningsItem> $meanings
     *
     * @return self
     */
    public function setMeanings(array $meanings): self
    {
        $this->initialized['meanings'] = true;
        $this->meanings = $meanings;
        return $this;
    }
    /**
     * Winning postbacks, including legacy versions with only winners.
     *
     * @return int
     */
    public function getWins(): int
    {
        return $this->wins;
    }
    /**
     * Winning postbacks, including legacy versions with only winners.
     *
     * @param int $wins
     *
     * @return self
     */
    public function setWins(int $wins): self
    {
        $this->initialized['wins'] = true;
        $this->wins = $wins;
        return $this;
    }
    /**
     * Postbacks explicitly reporting a loss.
     *
     * @return int
     */
    public function getLosses(): int
    {
        return $this->losses;
    }
    /**
     * Postbacks explicitly reporting a loss.
     *
     * @param int $losses
     *
     * @return self
     */
    public function setLosses(int $losses): self
    {
        $this->initialized['losses'] = true;
        $this->losses = $losses;
        return $this;
    }
}