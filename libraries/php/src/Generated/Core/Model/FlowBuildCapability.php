<?php

namespace Voidhash\Generated\Core\Model;

class FlowBuildCapability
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
     * What it is: `buy`, `restore`, `open` (a link), `permission`, `app` (an action of the app), `track` (an event), `attribute`, `record` (an assignment to a campaign) or `code` (the flow's own code).
     *
     * @var string
     */
    protected $kind;
    /**
     * What it is done with: a product's slug, a link's ID, or a permission's, app action's, event's or attribute's name; null when there is nothing to name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The same as a sentence.
     *
     * @var string
     */
    protected $description;
    /**
     * What it is: `buy`, `restore`, `open` (a link), `permission`, `app` (an action of the app), `track` (an event), `attribute`, `record` (an assignment to a campaign) or `code` (the flow's own code).
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * What it is: `buy`, `restore`, `open` (a link), `permission`, `app` (an action of the app), `track` (an event), `attribute`, `record` (an assignment to a campaign) or `code` (the flow's own code).
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * What it is done with: a product's slug, a link's ID, or a permission's, app action's, event's or attribute's name; null when there is nothing to name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * What it is done with: a product's slug, a link's ID, or a permission's, app action's, event's or attribute's name; null when there is nothing to name.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * The same as a sentence.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * The same as a sentence.
     *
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
}