<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingFunctionsItem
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
     * @var string
     */
    protected $sentence;
    /**
     * @var string
     */
    protected $description;
    /**
     * @var string
     */
    protected $group;
    /**
     * @var list<AutomationCatalogJsonEncodingFunctionsItemArgsItem>
     */
    protected $args;
    /**
     * @var string
     */
    protected $result;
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
     * @return string
     */
    public function getSentence(): string
    {
        return $this->sentence;
    }
    /**
     * @param string $sentence
     *
     * @return self
     */
    public function setSentence(string $sentence): self
    {
        $this->initialized['sentence'] = true;
        $this->sentence = $sentence;
        return $this;
    }
    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
    /**
     * @return string
     */
    public function getGroup(): string
    {
        return $this->group;
    }
    /**
     * @param string $group
     *
     * @return self
     */
    public function setGroup(string $group): self
    {
        $this->initialized['group'] = true;
        $this->group = $group;
        return $this;
    }
    /**
     * @return list<AutomationCatalogJsonEncodingFunctionsItemArgsItem>
     */
    public function getArgs(): array
    {
        return $this->args;
    }
    /**
     * @param list<AutomationCatalogJsonEncodingFunctionsItemArgsItem> $args
     *
     * @return self
     */
    public function setArgs(array $args): self
    {
        $this->initialized['args'] = true;
        $this->args = $args;
        return $this;
    }
    /**
     * @return string
     */
    public function getResult(): string
    {
        return $this->result;
    }
    /**
     * @param string $result
     *
     * @return self
     */
    public function setResult(string $result): self
    {
        $this->initialized['result'] = true;
        $this->result = $result;
        return $this;
    }
}