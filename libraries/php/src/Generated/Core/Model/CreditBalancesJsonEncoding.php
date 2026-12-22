<?php

namespace Voidhash\Generated\Core\Model;

class CreditBalancesJsonEncoding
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
     * The person's id. Naming a person who was merged into another answers the person they were merged into.
     *
     * @var string
     */
    protected $personId;
    /**
     * What the person has left, by currency code. Lists every active currency, with 0 when they have none, and an archived one while something is left of it.
     *
     * @var array<string, int>
     */
    protected $balances;
    /**
     * The person's id. Naming a person who was merged into another answers the person they were merged into.
     *
     * @return string
     */
    public function getPersonId(): string
    {
        return $this->personId;
    }
    /**
     * The person's id. Naming a person who was merged into another answers the person they were merged into.
     *
     * @param string $personId
     *
     * @return self
     */
    public function setPersonId(string $personId): self
    {
        $this->initialized['personId'] = true;
        $this->personId = $personId;
        return $this;
    }
    /**
     * What the person has left, by currency code. Lists every active currency, with 0 when they have none, and an archived one while something is left of it.
     *
     * @return array<string, int>
     */
    public function getBalances(): iterable
    {
        return $this->balances;
    }
    /**
     * What the person has left, by currency code. Lists every active currency, with 0 when they have none, and an archived one while something is left of it.
     *
     * @param array<string, int> $balances
     *
     * @return self
     */
    public function setBalances(iterable $balances): self
    {
        $this->initialized['balances'] = true;
        $this->balances = $balances;
        return $this;
    }
}