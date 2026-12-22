<?php

namespace Voidhash\Generated\Core\Model;

class CreateCreditCurrencyBodyJsonEncoding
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
     * How balances, SDKs and your server name the currency: a lowercase letter, then up to 31 lowercase letters, digits and underscores. It cannot change later.
     *
     * @var string
     */
    protected $code;
    /**
     * The currency's name, as your team and apps show it.
     *
     * @var string
     */
    protected $name;
    /**
     * How balances, SDKs and your server name the currency: a lowercase letter, then up to 31 lowercase letters, digits and underscores. It cannot change later.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * How balances, SDKs and your server name the currency: a lowercase letter, then up to 31 lowercase letters, digits and underscores. It cannot change later.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * The currency's name, as your team and apps show it.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The currency's name, as your team and apps show it.
     *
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
}