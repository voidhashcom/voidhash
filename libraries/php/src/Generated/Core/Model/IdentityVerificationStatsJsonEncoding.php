<?php

namespace Voidhash\Generated\Core\Model;

class IdentityVerificationStatsJsonEncoding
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
     * The first UTC day counted, as `YYYY-MM-DD`.
     *
     * @var string
     */
    protected $since;
    /**
     * Requests with a valid identity token.
     *
     * @var int
     */
    protected $signed;
    /**
     * Requests without an identity token.
     *
     * @var int
     */
    protected $unsigned;
    /**
     * Requests whose identity token was refused, or would be with `enforce`.
     *
     * @var int
     */
    protected $invalid;
    /**
     * When the last request without a valid identity token arrived; null when every one had one.
     *
     * @var string|null
     */
    protected $lastUnverifiedAt;
    /**
     * The same counts for each build of your app, the 100 busiest first. The totals cover all of them.
     *
     * @var list<IdentityVerificationClientStatsJsonEncoding>
     */
    protected $clients;
    /**
     * The first UTC day counted, as `YYYY-MM-DD`.
     *
     * @return string
     */
    public function getSince(): string
    {
        return $this->since;
    }
    /**
     * The first UTC day counted, as `YYYY-MM-DD`.
     *
     * @param string $since
     *
     * @return self
     */
    public function setSince(string $since): self
    {
        $this->initialized['since'] = true;
        $this->since = $since;
        return $this;
    }
    /**
     * Requests with a valid identity token.
     *
     * @return int
     */
    public function getSigned(): int
    {
        return $this->signed;
    }
    /**
     * Requests with a valid identity token.
     *
     * @param int $signed
     *
     * @return self
     */
    public function setSigned(int $signed): self
    {
        $this->initialized['signed'] = true;
        $this->signed = $signed;
        return $this;
    }
    /**
     * Requests without an identity token.
     *
     * @return int
     */
    public function getUnsigned(): int
    {
        return $this->unsigned;
    }
    /**
     * Requests without an identity token.
     *
     * @param int $unsigned
     *
     * @return self
     */
    public function setUnsigned(int $unsigned): self
    {
        $this->initialized['unsigned'] = true;
        $this->unsigned = $unsigned;
        return $this;
    }
    /**
     * Requests whose identity token was refused, or would be with `enforce`.
     *
     * @return int
     */
    public function getInvalid(): int
    {
        return $this->invalid;
    }
    /**
     * Requests whose identity token was refused, or would be with `enforce`.
     *
     * @param int $invalid
     *
     * @return self
     */
    public function setInvalid(int $invalid): self
    {
        $this->initialized['invalid'] = true;
        $this->invalid = $invalid;
        return $this;
    }
    /**
     * When the last request without a valid identity token arrived; null when every one had one.
     *
     * @return string|null
     */
    public function getLastUnverifiedAt(): ?string
    {
        return $this->lastUnverifiedAt;
    }
    /**
     * When the last request without a valid identity token arrived; null when every one had one.
     *
     * @param string|null $lastUnverifiedAt
     *
     * @return self
     */
    public function setLastUnverifiedAt(?string $lastUnverifiedAt): self
    {
        $this->initialized['lastUnverifiedAt'] = true;
        $this->lastUnverifiedAt = $lastUnverifiedAt;
        return $this;
    }
    /**
     * The same counts for each build of your app, the 100 busiest first. The totals cover all of them.
     *
     * @return list<IdentityVerificationClientStatsJsonEncoding>
     */
    public function getClients(): array
    {
        return $this->clients;
    }
    /**
     * The same counts for each build of your app, the 100 busiest first. The totals cover all of them.
     *
     * @param list<IdentityVerificationClientStatsJsonEncoding> $clients
     *
     * @return self
     */
    public function setClients(array $clients): self
    {
        $this->initialized['clients'] = true;
        $this->clients = $clients;
        return $this;
    }
}