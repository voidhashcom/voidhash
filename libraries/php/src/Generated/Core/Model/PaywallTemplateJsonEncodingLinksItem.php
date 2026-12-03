<?php

namespace Voidhash\Generated\Core\Model;

class PaywallTemplateJsonEncodingLinksItem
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
     * The link's id: its key in `templateLinks`.
     *
     * @var string
     */
    protected $id;
    /**
     * What the link opens.
     *
     * @var string
     */
    protected $label;
    /**
     * The link's id: its key in `templateLinks`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The link's id: its key in `templateLinks`.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * What the link opens.
     *
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
    /**
     * What the link opens.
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