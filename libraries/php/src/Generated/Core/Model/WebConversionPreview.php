<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionPreview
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
     * The time read.
     *
     * @var WebConversionPreviewRange
     */
    protected $range;
    /**
     * Payments that would have been sent.
     *
     * @var int
     */
    protected $eligible;
    /**
     * Those payments by kind.
     *
     * @var array<string, int>
     */
    protected $eligibleByKind;
    /**
     * What would have been reported, one entry per currency.
     *
     * @var list<WebConversionPreviewValuesItem>
     */
    protected $values;
    /**
     * Payments that would not have been sent.
     *
     * @var int
     */
    protected $withheld;
    /**
     * Those payments by reason, such as not_selected or reversed.
     *
     * @var array<string, int>
     */
    protected $withheldByReason;
    /**
     * Payments whose record could not be read, counted in neither.
     *
     * @var int
     */
    protected $unreadable;
    /**
     * Whether only the latest payments were read.
     *
     * @var bool
     */
    protected $isTruncated;
    /**
     * Other delivery to the same network. No payment is sent by two.
     *
     * @var WebConversionPreviewOverlap
     */
    protected $overlap;
    /**
     * The latest payments.
     *
     * @var list<WebConversionPreviewSamplesItem>
     */
    protected $samples;
    /**
     * The time read.
     *
     * @return WebConversionPreviewRange
     */
    public function getRange(): WebConversionPreviewRange
    {
        return $this->range;
    }
    /**
     * The time read.
     *
     * @param WebConversionPreviewRange $range
     *
     * @return self
     */
    public function setRange(WebConversionPreviewRange $range): self
    {
        $this->initialized['range'] = true;
        $this->range = $range;
        return $this;
    }
    /**
     * Payments that would have been sent.
     *
     * @return int
     */
    public function getEligible(): int
    {
        return $this->eligible;
    }
    /**
     * Payments that would have been sent.
     *
     * @param int $eligible
     *
     * @return self
     */
    public function setEligible(int $eligible): self
    {
        $this->initialized['eligible'] = true;
        $this->eligible = $eligible;
        return $this;
    }
    /**
     * Those payments by kind.
     *
     * @return array<string, int>
     */
    public function getEligibleByKind(): iterable
    {
        return $this->eligibleByKind;
    }
    /**
     * Those payments by kind.
     *
     * @param array<string, int> $eligibleByKind
     *
     * @return self
     */
    public function setEligibleByKind(iterable $eligibleByKind): self
    {
        $this->initialized['eligibleByKind'] = true;
        $this->eligibleByKind = $eligibleByKind;
        return $this;
    }
    /**
     * What would have been reported, one entry per currency.
     *
     * @return list<WebConversionPreviewValuesItem>
     */
    public function getValues(): array
    {
        return $this->values;
    }
    /**
     * What would have been reported, one entry per currency.
     *
     * @param list<WebConversionPreviewValuesItem> $values
     *
     * @return self
     */
    public function setValues(array $values): self
    {
        $this->initialized['values'] = true;
        $this->values = $values;
        return $this;
    }
    /**
     * Payments that would not have been sent.
     *
     * @return int
     */
    public function getWithheld(): int
    {
        return $this->withheld;
    }
    /**
     * Payments that would not have been sent.
     *
     * @param int $withheld
     *
     * @return self
     */
    public function setWithheld(int $withheld): self
    {
        $this->initialized['withheld'] = true;
        $this->withheld = $withheld;
        return $this;
    }
    /**
     * Those payments by reason, such as not_selected or reversed.
     *
     * @return array<string, int>
     */
    public function getWithheldByReason(): iterable
    {
        return $this->withheldByReason;
    }
    /**
     * Those payments by reason, such as not_selected or reversed.
     *
     * @param array<string, int> $withheldByReason
     *
     * @return self
     */
    public function setWithheldByReason(iterable $withheldByReason): self
    {
        $this->initialized['withheldByReason'] = true;
        $this->withheldByReason = $withheldByReason;
        return $this;
    }
    /**
     * Payments whose record could not be read, counted in neither.
     *
     * @return int
     */
    public function getUnreadable(): int
    {
        return $this->unreadable;
    }
    /**
     * Payments whose record could not be read, counted in neither.
     *
     * @param int $unreadable
     *
     * @return self
     */
    public function setUnreadable(int $unreadable): self
    {
        $this->initialized['unreadable'] = true;
        $this->unreadable = $unreadable;
        return $this;
    }
    /**
     * Whether only the latest payments were read.
     *
     * @return bool
     */
    public function getIsTruncated(): bool
    {
        return $this->isTruncated;
    }
    /**
     * Whether only the latest payments were read.
     *
     * @param bool $isTruncated
     *
     * @return self
     */
    public function setIsTruncated(bool $isTruncated): self
    {
        $this->initialized['isTruncated'] = true;
        $this->isTruncated = $isTruncated;
        return $this;
    }
    /**
     * Other delivery to the same network. No payment is sent by two.
     *
     * @return WebConversionPreviewOverlap
     */
    public function getOverlap(): WebConversionPreviewOverlap
    {
        return $this->overlap;
    }
    /**
     * Other delivery to the same network. No payment is sent by two.
     *
     * @param WebConversionPreviewOverlap $overlap
     *
     * @return self
     */
    public function setOverlap(WebConversionPreviewOverlap $overlap): self
    {
        $this->initialized['overlap'] = true;
        $this->overlap = $overlap;
        return $this;
    }
    /**
     * The latest payments.
     *
     * @return list<WebConversionPreviewSamplesItem>
     */
    public function getSamples(): array
    {
        return $this->samples;
    }
    /**
     * The latest payments.
     *
     * @param list<WebConversionPreviewSamplesItem> $samples
     *
     * @return self
     */
    public function setSamples(array $samples): self
    {
        $this->initialized['samples'] = true;
        $this->samples = $samples;
        return $this;
    }
}