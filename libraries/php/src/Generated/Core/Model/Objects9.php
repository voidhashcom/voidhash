<?php

namespace Voidhash\Generated\Core\Model;

class Objects9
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
     * The campaign's name, else its id, or null when the link names none.
     *
     * @var string|null
     */
    protected $campaign;
    /**
     * ISO 8601 time until which trials and purchases are credited to the link.
     *
     * @var string
     */
    protected $creditedUntil;
    /**
     * The campaign's name, else its id, or null when the link names none.
     *
     * @return string|null
     */
    public function getCampaign(): ?string
    {
        return $this->campaign;
    }
    /**
     * The campaign's name, else its id, or null when the link names none.
     *
     * @param string|null $campaign
     *
     * @return self
     */
    public function setCampaign(?string $campaign): self
    {
        $this->initialized['campaign'] = true;
        $this->campaign = $campaign;
        return $this;
    }
    /**
     * ISO 8601 time until which trials and purchases are credited to the link.
     *
     * @return string
     */
    public function getCreditedUntil(): string
    {
        return $this->creditedUntil;
    }
    /**
     * ISO 8601 time until which trials and purchases are credited to the link.
     *
     * @param string $creditedUntil
     *
     * @return self
     */
    public function setCreditedUntil(string $creditedUntil): self
    {
        $this->initialized['creditedUntil'] = true;
        $this->creditedUntil = $creditedUntil;
        return $this;
    }
}