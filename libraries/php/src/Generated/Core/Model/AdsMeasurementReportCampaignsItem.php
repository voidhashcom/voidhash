<?php

namespace Voidhash\Generated\Core\Model;

class AdsMeasurementReportCampaignsItem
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
     * The platform's campaign id.
     *
     * @var string
     */
    protected $id;
    /**
     * The connected ad account.
     *
     * @var string
     */
    protected $adAccountId;
    /**
     * Its name, or null.
     *
     * @var string|null
     */
    protected $name;
    /**
     * matched, outside, mixed or unknown.
     *
     * @var string
     */
    protected $status;
    /**
     * Its spend.
     *
     * @var AdsMeasurementReportCampaignsItemSpend
     */
    protected $spend;
    /**
     * The platform's campaign id.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The platform's campaign id.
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
     * The connected ad account.
     *
     * @return string
     */
    public function getAdAccountId(): string
    {
        return $this->adAccountId;
    }
    /**
     * The connected ad account.
     *
     * @param string $adAccountId
     *
     * @return self
     */
    public function setAdAccountId(string $adAccountId): self
    {
        $this->initialized['adAccountId'] = true;
        $this->adAccountId = $adAccountId;
        return $this;
    }
    /**
     * Its name, or null.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * Its name, or null.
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
     * matched, outside, mixed or unknown.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * matched, outside, mixed or unknown.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * Its spend.
     *
     * @return AdsMeasurementReportCampaignsItemSpend
     */
    public function getSpend(): AdsMeasurementReportCampaignsItemSpend
    {
        return $this->spend;
    }
    /**
     * Its spend.
     *
     * @param AdsMeasurementReportCampaignsItemSpend $spend
     *
     * @return self
     */
    public function setSpend(AdsMeasurementReportCampaignsItemSpend $spend): self
    {
        $this->initialized['spend'] = true;
        $this->spend = $spend;
        return $this;
    }
}