<?php

namespace Voidhash\Generated\Core\Model;

class AdManagementAudience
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
     * The audience's id.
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
     * The platform's kind of audience, such as `custom` (a customer list), `website` or `lookalike`; null when it gives none.
     *
     * @var string|null
     */
    protected $kind;
    /**
     * The platform's estimate of how many people it reaches, as a range; null when it gives none.
     *
     * @var AdManagementAudienceApproximateSize|null
     */
    protected $approximateSize;
    /**
     * The audience's id.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The audience's id.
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
    /**
     * The platform's kind of audience, such as `custom` (a customer list), `website` or `lookalike`; null when it gives none.
     *
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind;
    }
    /**
     * The platform's kind of audience, such as `custom` (a customer list), `website` or `lookalike`; null when it gives none.
     *
     * @param string|null $kind
     *
     * @return self
     */
    public function setKind(?string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * The platform's estimate of how many people it reaches, as a range; null when it gives none.
     *
     * @return AdManagementAudienceApproximateSize|null
     */
    public function getApproximateSize(): ?AdManagementAudienceApproximateSize
    {
        return $this->approximateSize;
    }
    /**
     * The platform's estimate of how many people it reaches, as a range; null when it gives none.
     *
     * @param AdManagementAudienceApproximateSize|null $approximateSize
     *
     * @return self
     */
    public function setApproximateSize(?AdManagementAudienceApproximateSize $approximateSize): self
    {
        $this->initialized['approximateSize'] = true;
        $this->approximateSize = $approximateSize;
        return $this;
    }
}