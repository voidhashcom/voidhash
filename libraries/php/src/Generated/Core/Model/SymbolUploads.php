<?php

namespace Voidhash\Generated\Core\Model;

class SymbolUploads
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
     * One for each file of the request, in its order.
     *
     * @var list<SymbolUpload>
     */
    protected $data;
    /**
     * One for each file of the request, in its order.
     *
     * @return list<SymbolUpload>
     */
    public function getData(): array
    {
        return $this->data;
    }
    /**
     * One for each file of the request, in its order.
     *
     * @param list<SymbolUpload> $data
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