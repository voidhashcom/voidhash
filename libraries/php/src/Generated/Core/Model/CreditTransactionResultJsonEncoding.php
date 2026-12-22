<?php

namespace Voidhash\Generated\Core\Model;

class CreditTransactionResultJsonEncoding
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
     * `applied` when the change was made; `insufficient_balance` when the person has too few credits of some currency, and nothing changed.
     *
     * @var string
     */
    protected $status;
    /**
     * The person's id; the person they were merged into, when they were.
     *
     * @var string
     */
    protected $personId;
    /**
     * The credit transaction that records the change; null when nothing changed.
     *
     * @var string|null
     */
    protected $transactionId;
    /**
     * What the person has left, by currency code. Lists every active currency, with 0 when they have none, and an archived one while something is left of it.
     *
     * @var array<string, int>
     */
    protected $balances;
    /**
     * `applied` when the change was made; `insufficient_balance` when the person has too few credits of some currency, and nothing changed.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * `applied` when the change was made; `insufficient_balance` when the person has too few credits of some currency, and nothing changed.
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
     * The person's id; the person they were merged into, when they were.
     *
     * @return string
     */
    public function getPersonId(): string
    {
        return $this->personId;
    }
    /**
     * The person's id; the person they were merged into, when they were.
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
     * The credit transaction that records the change; null when nothing changed.
     *
     * @return string|null
     */
    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }
    /**
     * The credit transaction that records the change; null when nothing changed.
     *
     * @param string|null $transactionId
     *
     * @return self
     */
    public function setTransactionId(?string $transactionId): self
    {
        $this->initialized['transactionId'] = true;
        $this->transactionId = $transactionId;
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