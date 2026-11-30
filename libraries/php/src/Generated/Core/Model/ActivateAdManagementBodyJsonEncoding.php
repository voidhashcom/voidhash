<?php

namespace Voidhash\Generated\Core\Model;

class ActivateAdManagementBodyJsonEncoding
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
     * The most any one daily budget may be set to through Voidhash, a positive whole number of minor units of the account's currency.
     *
     * @var int
     */
    protected $dailyBudgetLimit;
    /**
     * The most any one daily budget may be set to through Voidhash, a positive whole number of minor units of the account's currency.
     *
     * @return int
     */
    public function getDailyBudgetLimit(): int
    {
        return $this->dailyBudgetLimit;
    }
    /**
     * The most any one daily budget may be set to through Voidhash, a positive whole number of minor units of the account's currency.
     *
     * @param int $dailyBudgetLimit
     *
     * @return self
     */
    public function setDailyBudgetLimit(int $dailyBudgetLimit): self
    {
        $this->initialized['dailyBudgetLimit'] = true;
        $this->dailyBudgetLimit = $dailyBudgetLimit;
        return $this;
    }
}