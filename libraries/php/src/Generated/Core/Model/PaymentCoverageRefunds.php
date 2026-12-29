<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoverageRefunds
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
     * Refunds given in the range.
     *
     * @var int
     */
    protected $count;
    /**
     * Those of payments made before the range.
     *
     * @var int
     */
    protected $ofEarlierPayments;
    /**
     * Those reported more than a day after they were given.
     *
     * @var int
     */
    protected $reportedLate;
    /**
     * Those with no record of being reported, so how late is not known.
     *
     * @var int
     */
    protected $withoutReport;
    /**
     * Refunds given in the range.
     *
     * @return int
     */
    public function getCount(): int
    {
        return $this->count;
    }
    /**
     * Refunds given in the range.
     *
     * @param int $count
     *
     * @return self
     */
    public function setCount(int $count): self
    {
        $this->initialized['count'] = true;
        $this->count = $count;
        return $this;
    }
    /**
     * Those of payments made before the range.
     *
     * @return int
     */
    public function getOfEarlierPayments(): int
    {
        return $this->ofEarlierPayments;
    }
    /**
     * Those of payments made before the range.
     *
     * @param int $ofEarlierPayments
     *
     * @return self
     */
    public function setOfEarlierPayments(int $ofEarlierPayments): self
    {
        $this->initialized['ofEarlierPayments'] = true;
        $this->ofEarlierPayments = $ofEarlierPayments;
        return $this;
    }
    /**
     * Those reported more than a day after they were given.
     *
     * @return int
     */
    public function getReportedLate(): int
    {
        return $this->reportedLate;
    }
    /**
     * Those reported more than a day after they were given.
     *
     * @param int $reportedLate
     *
     * @return self
     */
    public function setReportedLate(int $reportedLate): self
    {
        $this->initialized['reportedLate'] = true;
        $this->reportedLate = $reportedLate;
        return $this;
    }
    /**
     * Those with no record of being reported, so how late is not known.
     *
     * @return int
     */
    public function getWithoutReport(): int
    {
        return $this->withoutReport;
    }
    /**
     * Those with no record of being reported, so how late is not known.
     *
     * @param int $withoutReport
     *
     * @return self
     */
    public function setWithoutReport(int $withoutReport): self
    {
        $this->initialized['withoutReport'] = true;
        $this->withoutReport = $withoutReport;
        return $this;
    }
}