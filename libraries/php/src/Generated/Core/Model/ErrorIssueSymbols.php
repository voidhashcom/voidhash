<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssueSymbols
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
     * `complete` when every call of the app's code says where it is in the source, or none needs symbols; `missing` when symbols that would say more were not uploaded; `unavailable` when they could not be read right now, so the stack is as the build that ran named it.
     *
     * @var string
     */
    protected $status;
    /**
     * The symbols that were not uploaded; empty unless `missing`.
     *
     * @var list<ErrorIssueMissingSymbols>
     */
    protected $missing;
    /**
     * `complete` when every call of the app's code says where it is in the source, or none needs symbols; `missing` when symbols that would say more were not uploaded; `unavailable` when they could not be read right now, so the stack is as the build that ran named it.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * `complete` when every call of the app's code says where it is in the source, or none needs symbols; `missing` when symbols that would say more were not uploaded; `unavailable` when they could not be read right now, so the stack is as the build that ran named it.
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
     * The symbols that were not uploaded; empty unless `missing`.
     *
     * @return list<ErrorIssueMissingSymbols>
     */
    public function getMissing(): array
    {
        return $this->missing;
    }
    /**
     * The symbols that were not uploaded; empty unless `missing`.
     *
     * @param list<ErrorIssueMissingSymbols> $missing
     *
     * @return self
     */
    public function setMissing(array $missing): self
    {
        $this->initialized['missing'] = true;
        $this->missing = $missing;
        return $this;
    }
}