<?php

namespace Voidhash\Generated\Core\Model;

class AutomationCatalogJsonEncodingActionsItem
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
     * The action's type.
     *
     * @var string
     */
    protected $type;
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
     * @var list<AutomationCatalogField>
     */
    protected $payload;
    /**
     * @var list<AutomationCatalogExit>
     */
    protected $exits;
    /**
     * @var list<AutomationCatalogResult>
     */
    protected $results;
    /**
     * The permission whoever activates an automation with this action must hold, such as `project:notifications:send`.
     *
     * @var string|null
     */
    protected $permission;
    /**
     * The action's type.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The action's type.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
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
     * @return list<AutomationCatalogField>
     */
    public function getPayload(): array
    {
        return $this->payload;
    }
    /**
     * @param list<AutomationCatalogField> $payload
     *
     * @return self
     */
    public function setPayload(array $payload): self
    {
        $this->initialized['payload'] = true;
        $this->payload = $payload;
        return $this;
    }
    /**
     * @return list<AutomationCatalogExit>
     */
    public function getExits(): array
    {
        return $this->exits;
    }
    /**
     * @param list<AutomationCatalogExit> $exits
     *
     * @return self
     */
    public function setExits(array $exits): self
    {
        $this->initialized['exits'] = true;
        $this->exits = $exits;
        return $this;
    }
    /**
     * @return list<AutomationCatalogResult>
     */
    public function getResults(): array
    {
        return $this->results;
    }
    /**
     * @param list<AutomationCatalogResult> $results
     *
     * @return self
     */
    public function setResults(array $results): self
    {
        $this->initialized['results'] = true;
        $this->results = $results;
        return $this;
    }
    /**
     * The permission whoever activates an automation with this action must hold, such as `project:notifications:send`.
     *
     * @return string|null
     */
    public function getPermission(): ?string
    {
        return $this->permission;
    }
    /**
     * The permission whoever activates an automation with this action must hold, such as `project:notifications:send`.
     *
     * @param string|null $permission
     *
     * @return self
     */
    public function setPermission(?string $permission): self
    {
        $this->initialized['permission'] = true;
        $this->permission = $permission;
        return $this;
    }
}