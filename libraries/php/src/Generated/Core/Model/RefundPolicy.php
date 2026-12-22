<?php

namespace Voidhash\Generated\Core\Model;

class RefundPolicy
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
     * Names the policy on the requests it decided; unique within the project.
     *
     * @var string
     */
    protected $id;
    /**
     * What to tell the store: `grant` or `decline` the refund, `grant_prorated` to refund the unused part of an auto-renewable subscription, or `none` to send the facts without a preference. The store decides.
     *
     * @var string
     */
    protected $preference;
    /**
     * Only purchases of these products, `prod_...`.
     *
     * @var list<string>|null
     */
    protected $productIds;
    /**
     * @var RefundPolicyRange
     */
    protected $daysSincePurchase;
    /**
     * @var RefundPolicyRange
     */
    protected $earlierRequests;
    /**
     * @var RefundPolicyRange
     */
    protected $earlierRefunds;
    /**
     * Only when Voidhash saw the person use the app on at least this many days since the purchase. People whose use isn't recorded never match.
     *
     * @var int|null
     */
    protected $minDaysUsed;
    /**
     * Names the policy on the requests it decided; unique within the project.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * Names the policy on the requests it decided; unique within the project.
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
     * What to tell the store: `grant` or `decline` the refund, `grant_prorated` to refund the unused part of an auto-renewable subscription, or `none` to send the facts without a preference. The store decides.
     *
     * @return string
     */
    public function getPreference(): string
    {
        return $this->preference;
    }
    /**
     * What to tell the store: `grant` or `decline` the refund, `grant_prorated` to refund the unused part of an auto-renewable subscription, or `none` to send the facts without a preference. The store decides.
     *
     * @param string $preference
     *
     * @return self
     */
    public function setPreference(string $preference): self
    {
        $this->initialized['preference'] = true;
        $this->preference = $preference;
        return $this;
    }
    /**
     * Only purchases of these products, `prod_...`.
     *
     * @return list<string>|null
     */
    public function getProductIds(): ?array
    {
        return $this->productIds;
    }
    /**
     * Only purchases of these products, `prod_...`.
     *
     * @param list<string>|null $productIds
     *
     * @return self
     */
    public function setProductIds(?array $productIds): self
    {
        $this->initialized['productIds'] = true;
        $this->productIds = $productIds;
        return $this;
    }
    /**
     * @return RefundPolicyRange
     */
    public function getDaysSincePurchase(): RefundPolicyRange
    {
        return $this->daysSincePurchase;
    }
    /**
     * @param RefundPolicyRange $daysSincePurchase
     *
     * @return self
     */
    public function setDaysSincePurchase(RefundPolicyRange $daysSincePurchase): self
    {
        $this->initialized['daysSincePurchase'] = true;
        $this->daysSincePurchase = $daysSincePurchase;
        return $this;
    }
    /**
     * @return RefundPolicyRange
     */
    public function getEarlierRequests(): RefundPolicyRange
    {
        return $this->earlierRequests;
    }
    /**
     * @param RefundPolicyRange $earlierRequests
     *
     * @return self
     */
    public function setEarlierRequests(RefundPolicyRange $earlierRequests): self
    {
        $this->initialized['earlierRequests'] = true;
        $this->earlierRequests = $earlierRequests;
        return $this;
    }
    /**
     * @return RefundPolicyRange
     */
    public function getEarlierRefunds(): RefundPolicyRange
    {
        return $this->earlierRefunds;
    }
    /**
     * @param RefundPolicyRange $earlierRefunds
     *
     * @return self
     */
    public function setEarlierRefunds(RefundPolicyRange $earlierRefunds): self
    {
        $this->initialized['earlierRefunds'] = true;
        $this->earlierRefunds = $earlierRefunds;
        return $this;
    }
    /**
     * Only when Voidhash saw the person use the app on at least this many days since the purchase. People whose use isn't recorded never match.
     *
     * @return int|null
     */
    public function getMinDaysUsed(): ?int
    {
        return $this->minDaysUsed;
    }
    /**
     * Only when Voidhash saw the person use the app on at least this many days since the purchase. People whose use isn't recorded never match.
     *
     * @param int|null $minDaysUsed
     *
     * @return self
     */
    public function setMinDaysUsed(?int $minDaysUsed): self
    {
        $this->initialized['minDaysUsed'] = true;
        $this->minDaysUsed = $minDaysUsed;
        return $this;
    }
}