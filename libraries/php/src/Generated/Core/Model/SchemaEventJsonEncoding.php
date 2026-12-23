<?php

namespace Voidhash\Generated\Core\Model;

class SchemaEventJsonEncoding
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
     * The event's name, as apps capture it.
     *
     * @var string
     */
    protected $name;
    /**
     * Whether production received it, rather than only the test environment.
     *
     * @var bool
     */
    protected $isInProduction;
    /**
     * The properties found in a sample of its latest events, by name, at most 100: the most common ones. Names that start with `$` are left out. One sent rarely may be missing.
     *
     * @var list<SchemaEventPropertyJsonEncoding>
     */
    protected $properties;
    /**
     * The event's name, as apps capture it.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The event's name, as apps capture it.
     *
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
     * Whether production received it, rather than only the test environment.
     *
     * @return bool
     */
    public function getIsInProduction(): bool
    {
        return $this->isInProduction;
    }
    /**
     * Whether production received it, rather than only the test environment.
     *
     * @param bool $isInProduction
     *
     * @return self
     */
    public function setIsInProduction(bool $isInProduction): self
    {
        $this->initialized['isInProduction'] = true;
        $this->isInProduction = $isInProduction;
        return $this;
    }
    /**
     * The properties found in a sample of its latest events, by name, at most 100: the most common ones. Names that start with `$` are left out. One sent rarely may be missing.
     *
     * @return list<SchemaEventPropertyJsonEncoding>
     */
    public function getProperties(): array
    {
        return $this->properties;
    }
    /**
     * The properties found in a sample of its latest events, by name, at most 100: the most common ones. Names that start with `$` are left out. One sent rarely may be missing.
     *
     * @param list<SchemaEventPropertyJsonEncoding> $properties
     *
     * @return self
     */
    public function setProperties(array $properties): self
    {
        $this->initialized['properties'] = true;
        $this->properties = $properties;
        return $this;
    }
}