<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogExit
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
     * The exit's name, a key of a step's `next`.
     *
     * @var string
     */
    protected $name;
    /**
     * The exit's name, as Studio shows it.
     *
     * @var string
     */
    protected $label;
    /**
     * The exit's name, a key of a step's `next`.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The exit's name, a key of a step's `next`.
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
     * The exit's name, as Studio shows it.
     *
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
    /**
     * The exit's name, as Studio shows it.
     *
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