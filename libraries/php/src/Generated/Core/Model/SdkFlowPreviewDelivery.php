<?php

namespace Voidhash\Generated\Core\Model;

class SdkFlowPreviewDelivery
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
    protected $id;
    /**
     * @var string
     */
    protected $name;
    /**
     * @var int
     */
    protected $number;
    /**
     * @var SdkFlowPreviewDeliveryFlowPackage
     */
    protected $flowPackage;
    /**
     * @var list<SdkFlowPreviewDeliveryInputsItem>
     */
    protected $inputs;
    /**
     * @var list<SdkFlowPreviewDeliveryActionsItem>
     */
    protected $actions;
    /**
     * Sample prices and offers for the products referenced by this build.
     *
     * @var list<array<string, mixed>>
     */
    protected $products;
    /**
     * Signed permission to preview this build on this device, valid until expiresAt (Unix milliseconds). It covers the pairing, the app and SDK that asked and the package. Poll without `lastDeliveryId` for a new one. It never permits showing the flow at a location.
     *
     * @var SdkFlowPreviewDeliveryLease
     */
    protected $lease;
    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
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
     * @return int
     */
    public function getNumber(): int
    {
        return $this->number;
    }
    /**
     * @param int $number
     *
     * @return self
     */
    public function setNumber(int $number): self
    {
        $this->initialized['number'] = true;
        $this->number = $number;
        return $this;
    }
    /**
     * @return SdkFlowPreviewDeliveryFlowPackage
     */
    public function getFlowPackage(): SdkFlowPreviewDeliveryFlowPackage
    {
        return $this->flowPackage;
    }
    /**
     * @param SdkFlowPreviewDeliveryFlowPackage $flowPackage
     *
     * @return self
     */
    public function setFlowPackage(SdkFlowPreviewDeliveryFlowPackage $flowPackage): self
    {
        $this->initialized['flowPackage'] = true;
        $this->flowPackage = $flowPackage;
        return $this;
    }
    /**
     * @return list<SdkFlowPreviewDeliveryInputsItem>
     */
    public function getInputs(): array
    {
        return $this->inputs;
    }
    /**
     * @param list<SdkFlowPreviewDeliveryInputsItem> $inputs
     *
     * @return self
     */
    public function setInputs(array $inputs): self
    {
        $this->initialized['inputs'] = true;
        $this->inputs = $inputs;
        return $this;
    }
    /**
     * @return list<SdkFlowPreviewDeliveryActionsItem>
     */
    public function getActions(): array
    {
        return $this->actions;
    }
    /**
     * @param list<SdkFlowPreviewDeliveryActionsItem> $actions
     *
     * @return self
     */
    public function setActions(array $actions): self
    {
        $this->initialized['actions'] = true;
        $this->actions = $actions;
        return $this;
    }
    /**
     * Sample prices and offers for the products referenced by this build.
     *
     * @return list<array<string, mixed>>
     */
    public function getProducts(): array
    {
        return $this->products;
    }
    /**
     * Sample prices and offers for the products referenced by this build.
     *
     * @param list<array<string, mixed>> $products
     *
     * @return self
     */
    public function setProducts(array $products): self
    {
        $this->initialized['products'] = true;
        $this->products = $products;
        return $this;
    }
    /**
     * Signed permission to preview this build on this device, valid until expiresAt (Unix milliseconds). It covers the pairing, the app and SDK that asked and the package. Poll without `lastDeliveryId` for a new one. It never permits showing the flow at a location.
     *
     * @return SdkFlowPreviewDeliveryLease
     */
    public function getLease(): SdkFlowPreviewDeliveryLease
    {
        return $this->lease;
    }
    /**
     * Signed permission to preview this build on this device, valid until expiresAt (Unix milliseconds). It covers the pairing, the app and SDK that asked and the package. Poll without `lastDeliveryId` for a new one. It never permits showing the flow at a location.
     *
     * @param SdkFlowPreviewDeliveryLease $lease
     *
     * @return self
     */
    public function setLease(SdkFlowPreviewDeliveryLease $lease): self
    {
        $this->initialized['lease'] = true;
        $this->lease = $lease;
        return $this;
    }
}