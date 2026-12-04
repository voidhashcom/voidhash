<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingObjectsItem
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
     * @var string
     */
    protected $name;
    /**
     * @var string
     */
    protected $label;
    /**
     * @var list<AutomationCatalogJsonEncodingObjectsItemFieldsItem>
     */
    protected $fields;
    /**
     * @var list<AutomationCatalogJsonEncodingObjectsItemOpenFieldsItem>
     */
    protected $openFields;
    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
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
    /**
     * @return list<AutomationCatalogJsonEncodingObjectsItemFieldsItem>
     */
    public function getFields(): array
    {
        return $this->fields;
    }
    /**
     * @param list<AutomationCatalogJsonEncodingObjectsItemFieldsItem> $fields
     *
     * @return self
     */
    public function setFields(array $fields): self
    {
        $this->initialized['fields'] = true;
        $this->fields = $fields;
        return $this;
    }
    /**
     * @return list<AutomationCatalogJsonEncodingObjectsItemOpenFieldsItem>
     */
    public function getOpenFields(): array
    {
        return $this->openFields;
    }
    /**
     * @param list<AutomationCatalogJsonEncodingObjectsItemOpenFieldsItem> $openFields
     *
     * @return self
     */
    public function setOpenFields(array $openFields): self
    {
        $this->initialized['openFields'] = true;
        $this->openFields = $openFields;
        return $this;
    }
}