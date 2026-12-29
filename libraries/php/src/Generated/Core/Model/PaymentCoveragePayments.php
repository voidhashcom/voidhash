<?php

namespace Voidhash\Generated\Core\Model;

class PaymentCoveragePayments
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
     * Payments made in the range.
     *
     * @var int
     */
    protected $count;
    /**
     * Which way each payment reached Voidhash first. A payment both reported counts once, for the first.
     *
     * @var PaymentCoveragePaymentsFirstRecordedBy
     */
    protected $firstRecordedBy;
    /**
     * Payments recorded more than a day after they were made.
     *
     * @var int
     */
    protected $late;
    /**
     * Payments whose buyer the app has not identified.
     *
     * @var int
     */
    protected $orphans;
    /**
     * Payments reported for more than one person.
     *
     * @var int
     */
    protected $conflictingOwners;
    /**
     * Payments made in the range.
     *
     * @return int
     */
    public function getCount(): int
    {
        return $this->count;
    }
    /**
     * Payments made in the range.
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
     * Which way each payment reached Voidhash first. A payment both reported counts once, for the first.
     *
     * @return PaymentCoveragePaymentsFirstRecordedBy
     */
    public function getFirstRecordedBy(): PaymentCoveragePaymentsFirstRecordedBy
    {
        return $this->firstRecordedBy;
    }
    /**
     * Which way each payment reached Voidhash first. A payment both reported counts once, for the first.
     *
     * @param PaymentCoveragePaymentsFirstRecordedBy $firstRecordedBy
     *
     * @return self
     */
    public function setFirstRecordedBy(PaymentCoveragePaymentsFirstRecordedBy $firstRecordedBy): self
    {
        $this->initialized['firstRecordedBy'] = true;
        $this->firstRecordedBy = $firstRecordedBy;
        return $this;
    }
    /**
     * Payments recorded more than a day after they were made.
     *
     * @return int
     */
    public function getLate(): int
    {
        return $this->late;
    }
    /**
     * Payments recorded more than a day after they were made.
     *
     * @param int $late
     *
     * @return self
     */
    public function setLate(int $late): self
    {
        $this->initialized['late'] = true;
        $this->late = $late;
        return $this;
    }
    /**
     * Payments whose buyer the app has not identified.
     *
     * @return int
     */
    public function getOrphans(): int
    {
        return $this->orphans;
    }
    /**
     * Payments whose buyer the app has not identified.
     *
     * @param int $orphans
     *
     * @return self
     */
    public function setOrphans(int $orphans): self
    {
        $this->initialized['orphans'] = true;
        $this->orphans = $orphans;
        return $this;
    }
    /**
     * Payments reported for more than one person.
     *
     * @return int
     */
    public function getConflictingOwners(): int
    {
        return $this->conflictingOwners;
    }
    /**
     * Payments reported for more than one person.
     *
     * @param int $conflictingOwners
     *
     * @return self
     */
    public function setConflictingOwners(int $conflictingOwners): self
    {
        $this->initialized['conflictingOwners'] = true;
        $this->conflictingOwners = $conflictingOwners;
        return $this;
    }
}