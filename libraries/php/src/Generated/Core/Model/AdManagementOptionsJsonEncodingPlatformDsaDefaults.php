<?php

namespace Voidhash\Generated\Core\Model;

class AdManagementOptionsJsonEncodingPlatformDsaDefaults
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
     * Who benefits from the ads, as the account has it; null when it has none.
     *
     * @var string|null
     */
    protected $beneficiary;
    /**
     * Who pays for the ads, as the account has it; null when it has none.
     *
     * @var string|null
     */
    protected $payor;
    /**
     * Who benefits from the ads, as the account has it; null when it has none.
     *
     * @return string|null
     */
    public function getBeneficiary(): ?string
    {
        return $this->beneficiary;
    }
    /**
     * Who benefits from the ads, as the account has it; null when it has none.
     *
     * @param string|null $beneficiary
     *
     * @return self
     */
    public function setBeneficiary(?string $beneficiary): self
    {
        $this->initialized['beneficiary'] = true;
        $this->beneficiary = $beneficiary;
        return $this;
    }
    /**
     * Who pays for the ads, as the account has it; null when it has none.
     *
     * @return string|null
     */
    public function getPayor(): ?string
    {
        return $this->payor;
    }
    /**
     * Who pays for the ads, as the account has it; null when it has none.
     *
     * @param string|null $payor
     *
     * @return self
     */
    public function setPayor(?string $payor): self
    {
        $this->initialized['payor'] = true;
        $this->payor = $payor;
        return $this;
    }
}