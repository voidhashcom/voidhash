<?php

namespace Voidhash\Generated\Core\Model;

class PersonImportCounts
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
     * Rows the import holds.
     *
     * @var int
     */
    protected $rows;
    /**
     * Rows that created a person.
     *
     * @var int
     */
    protected $created;
    /**
     * Rows that changed a person.
     *
     * @var int
     */
    protected $updated;
    /**
     * Rows whose person already had it all.
     *
     * @var int
     */
    protected $unchanged;
    /**
     * Rows that failed; the report says why.
     *
     * @var int
     */
    protected $failed;
    /**
     * Rows that applied but left a part out; the report says which.
     *
     * @var int
     */
    protected $warnings;
    /**
     * Rows the import holds.
     *
     * @return int
     */
    public function getRows(): int
    {
        return $this->rows;
    }
    /**
     * Rows the import holds.
     *
     * @param int $rows
     *
     * @return self
     */
    public function setRows(int $rows): self
    {
        $this->initialized['rows'] = true;
        $this->rows = $rows;
        return $this;
    }
    /**
     * Rows that created a person.
     *
     * @return int
     */
    public function getCreated(): int
    {
        return $this->created;
    }
    /**
     * Rows that created a person.
     *
     * @param int $created
     *
     * @return self
     */
    public function setCreated(int $created): self
    {
        $this->initialized['created'] = true;
        $this->created = $created;
        return $this;
    }
    /**
     * Rows that changed a person.
     *
     * @return int
     */
    public function getUpdated(): int
    {
        return $this->updated;
    }
    /**
     * Rows that changed a person.
     *
     * @param int $updated
     *
     * @return self
     */
    public function setUpdated(int $updated): self
    {
        $this->initialized['updated'] = true;
        $this->updated = $updated;
        return $this;
    }
    /**
     * Rows whose person already had it all.
     *
     * @return int
     */
    public function getUnchanged(): int
    {
        return $this->unchanged;
    }
    /**
     * Rows whose person already had it all.
     *
     * @param int $unchanged
     *
     * @return self
     */
    public function setUnchanged(int $unchanged): self
    {
        $this->initialized['unchanged'] = true;
        $this->unchanged = $unchanged;
        return $this;
    }
    /**
     * Rows that failed; the report says why.
     *
     * @return int
     */
    public function getFailed(): int
    {
        return $this->failed;
    }
    /**
     * Rows that failed; the report says why.
     *
     * @param int $failed
     *
     * @return self
     */
    public function setFailed(int $failed): self
    {
        $this->initialized['failed'] = true;
        $this->failed = $failed;
        return $this;
    }
    /**
     * Rows that applied but left a part out; the report says which.
     *
     * @return int
     */
    public function getWarnings(): int
    {
        return $this->warnings;
    }
    /**
     * Rows that applied but left a part out; the report says which.
     *
     * @param int $warnings
     *
     * @return self
     */
    public function setWarnings(int $warnings): self
    {
        $this->initialized['warnings'] = true;
        $this->warnings = $warnings;
        return $this;
    }
}