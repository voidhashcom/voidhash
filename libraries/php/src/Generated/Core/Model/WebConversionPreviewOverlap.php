<?php

namespace Voidhash\Generated\Core\Model;

class WebConversionPreviewOverlap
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
     * Whether the project also sends every purchase through Purchases only.
     *
     * @var bool
     */
    protected $isPurchasesOnlyEnabled;
    /**
     * Payments of the range Purchases only would stop sending, because this destination decides about them.
     *
     * @var int
     */
    protected $purchasesTakenFromPurchasesOnly;
    /**
     * Other enabled websites that already send a chosen payment provider's payments.
     *
     * @var list<string>
     */
    protected $conflictingHosts;
    /**
     * App platforms with a destination of their own. Their payments stay with them.
     *
     * @var list<string>
     */
    protected $appDestinationPlatforms;
    /**
     * Whether the project also sends every purchase through Purchases only.
     *
     * @return bool
     */
    public function getIsPurchasesOnlyEnabled(): bool
    {
        return $this->isPurchasesOnlyEnabled;
    }
    /**
     * Whether the project also sends every purchase through Purchases only.
     *
     * @param bool $isPurchasesOnlyEnabled
     *
     * @return self
     */
    public function setIsPurchasesOnlyEnabled(bool $isPurchasesOnlyEnabled): self
    {
        $this->initialized['isPurchasesOnlyEnabled'] = true;
        $this->isPurchasesOnlyEnabled = $isPurchasesOnlyEnabled;
        return $this;
    }
    /**
     * Payments of the range Purchases only would stop sending, because this destination decides about them.
     *
     * @return int
     */
    public function getPurchasesTakenFromPurchasesOnly(): int
    {
        return $this->purchasesTakenFromPurchasesOnly;
    }
    /**
     * Payments of the range Purchases only would stop sending, because this destination decides about them.
     *
     * @param int $purchasesTakenFromPurchasesOnly
     *
     * @return self
     */
    public function setPurchasesTakenFromPurchasesOnly(int $purchasesTakenFromPurchasesOnly): self
    {
        $this->initialized['purchasesTakenFromPurchasesOnly'] = true;
        $this->purchasesTakenFromPurchasesOnly = $purchasesTakenFromPurchasesOnly;
        return $this;
    }
    /**
     * Other enabled websites that already send a chosen payment provider's payments.
     *
     * @return list<string>
     */
    public function getConflictingHosts(): array
    {
        return $this->conflictingHosts;
    }
    /**
     * Other enabled websites that already send a chosen payment provider's payments.
     *
     * @param list<string> $conflictingHosts
     *
     * @return self
     */
    public function setConflictingHosts(array $conflictingHosts): self
    {
        $this->initialized['conflictingHosts'] = true;
        $this->conflictingHosts = $conflictingHosts;
        return $this;
    }
    /**
     * App platforms with a destination of their own. Their payments stay with them.
     *
     * @return list<string>
     */
    public function getAppDestinationPlatforms(): array
    {
        return $this->appDestinationPlatforms;
    }
    /**
     * App platforms with a destination of their own. Their payments stay with them.
     *
     * @param list<string> $appDestinationPlatforms
     *
     * @return self
     */
    public function setAppDestinationPlatforms(array $appDestinationPlatforms): self
    {
        $this->initialized['appDestinationPlatforms'] = true;
        $this->appDestinationPlatforms = $appDestinationPlatforms;
        return $this;
    }
}