<?php

namespace Voidhash\Generated\Core\Model;

class SchemaEventPropertyJsonEncoding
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
     * The property's name.
     *
     * @var string
     */
    protected $name;
    /**
     * The JSON types its values had, several when apps send it as more than one. Empty when it was only ever `null`.
     *
     * @var list<string>
     */
    protected $types;
    /**
     * The property's name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The property's name.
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
     * The JSON types its values had, several when apps send it as more than one. Empty when it was only ever `null`.
     *
     * @return list<string>
     */
    public function getTypes(): array
    {
        return $this->types;
    }
    /**
     * The JSON types its values had, several when apps send it as more than one. Empty when it was only ever `null`.
     *
     * @param list<string> $types
     *
     * @return self
     */
    public function setTypes(array $types): self
    {
        $this->initialized['types'] = true;
        $this->types = $types;
        return $this;
    }
}