<?php

namespace Voidhash\Generated\Core\Model;

class SymbolUploadResults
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
     * One for each upload of the request, in its order.
     *
     * @var list<SymbolUploadResult>
     */
    protected $data;
    /**
     * One for each upload of the request, in its order.
     *
     * @return list<SymbolUploadResult>
     */
    public function getData(): array
    {
        return $this->data;
    }
    /**
     * One for each upload of the request, in its order.
     *
     * @param list<SymbolUploadResult> $data
     *
     * @return self
     */
    public function setData(array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
}