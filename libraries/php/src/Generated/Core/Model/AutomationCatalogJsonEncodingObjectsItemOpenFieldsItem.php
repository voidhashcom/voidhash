<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingObjectsItemOpenFieldsItem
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
     * Read as `<prefix>.<name>`.
     *
     * @var string
     */
    protected $prefix;
    /**
     * @var string
     */
    protected $label;
    /**
     * Read as `<prefix>.<name>`.
     *
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->prefix;
    }
    /**
     * Read as `<prefix>.<name>`.
     *
     * @param string $prefix
     *
     * @return self
     */
    public function setPrefix(string $prefix): self
    {
        $this->initialized['prefix'] = true;
        $this->prefix = $prefix;
        return $this;
    }
    /**
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
    /**
     * @param string $label
     *
     * @return self
     */
    public function setLabel(string $label): self
    {
        $this->initialized['label'] = true;
        $this->label = $label;
        return $this;
    }
}