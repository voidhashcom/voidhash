<?php

namespace Voidhash\Generated\Core\Model;

class AdManagementDataset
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
     * The dataset's id.
     *
     * @var string
     */
    protected $id;
    /**
     * Its name on the platform; null when the platform gives none.
     *
     * @var string|null
     */
    protected $name;
    /**
     * The dataset's id.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The dataset's id.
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
     * Its name on the platform; null when the platform gives none.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Its name on the platform; null when the platform gives none.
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
}