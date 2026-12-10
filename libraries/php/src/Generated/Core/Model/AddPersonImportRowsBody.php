<?php

namespace Voidhash\Generated\Core\Model;

class AddPersonImportRowsBody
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
     * Up to 1,000 rows, each at most 16 KiB of JSON. A row for a line the import holds already is kept as it was.
     *
     * @var list<PersonImportRow>
     */
    protected $rows;
    /**
     * The last line of the file this request covers: every line up to it was sent, now or before, or deliberately left out. No row may be past it. At most 2,147,483,647.
     *
     * @var int
     */
    protected $throughRow;
    /**
     * Up to 1,000 rows, each at most 16 KiB of JSON. A row for a line the import holds already is kept as it was.
     *
     * @return list<PersonImportRow>
     */
    public function getRows(): array
    {
        return $this->rows;
    }
    /**
     * Up to 1,000 rows, each at most 16 KiB of JSON. A row for a line the import holds already is kept as it was.
     *
     * @param list<PersonImportRow> $rows
     *
     * @return self
     */
    public function setRows(array $rows): self
    {
        $this->initialized['rows'] = true;
        $this->rows = $rows;
        return $this;
    }
    /**
     * The last line of the file this request covers: every line up to it was sent, now or before, or deliberately left out. No row may be past it. At most 2,147,483,647.
     *
     * @return int
     */
    public function getThroughRow(): int
    {
        return $this->throughRow;
    }
    /**
     * The last line of the file this request covers: every line up to it was sent, now or before, or deliberately left out. No row may be past it. At most 2,147,483,647.
     *
     * @param int $throughRow
     *
     * @return self
     */
    public function setThroughRow(int $throughRow): self
    {
        $this->initialized['throughRow'] = true;
        $this->throughRow = $throughRow;
        return $this;
    }
}