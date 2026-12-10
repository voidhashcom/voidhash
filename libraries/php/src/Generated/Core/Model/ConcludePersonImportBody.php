<?php

namespace Voidhash\Generated\Core\Model;

class ConcludePersonImportBody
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
     * How many rows you sent in all. The import runs only once it holds exactly these, so a partial upload is never applied as if it were whole.
     *
     * @var int
     */
    protected $rowCount;
    /**
     * How many rows you sent in all. The import runs only once it holds exactly these, so a partial upload is never applied as if it were whole.
     *
     * @return int
     */
    public function getRowCount(): int
    {
        return $this->rowCount;
    }
    /**
     * How many rows you sent in all. The import runs only once it holds exactly these, so a partial upload is never applied as if it were whole.
     *
     * @param int $rowCount
     *
     * @return self
     */
    public function setRowCount(int $rowCount): self
    {
        $this->initialized['rowCount'] = true;
        $this->rowCount = $rowCount;
        return $this;
    }
}