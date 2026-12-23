<?php

namespace Voidhash\Generated\Core\Model;

class SdkFlowPreviewDeliveryLease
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
     * @var string
     */
    protected $keyId;
    /**
     * @var string
     */
    protected $organizationId;
    /**
     * @var string
     */
    protected $projectId;
    /**
     * @var string
     */
    protected $environment;
    /**
     * The request's `x-nonce`.
     *
     * @var string
     */
    protected $nonce;
    /**
     * @var int
     */
    protected $issuedAt;
    /**
     * @var int
     */
    protected $expiresAt;
    /**
     * @var string
     */
    protected $signature;
    /**
     * @return string
     */
    public function getKeyId(): string
    {
        return $this->keyId;
    }
    /**
     * @param string $keyId
     *
     * @return self
     */
    public function setKeyId(string $keyId): self
    {
        $this->initialized['keyId'] = true;
        $this->keyId = $keyId;
        return $this;
    }
    /**
     * @return string
     */
    public function getOrganizationId(): string
    {
        return $this->organizationId;
    }
    /**
     * @param string $organizationId
     *
     * @return self
     */
    public function setOrganizationId(string $organizationId): self
    {
        $this->initialized['organizationId'] = true;
        $this->organizationId = $organizationId;
        return $this;
    }
    /**
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
    /**
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * The request's `x-nonce`.
     *
     * @return string
     */
    public function getNonce(): string
    {
        return $this->nonce;
    }
    /**
     * The request's `x-nonce`.
     *
     * @param string $nonce
     *
     * @return self
     */
    public function setNonce(string $nonce): self
    {
        $this->initialized['nonce'] = true;
        $this->nonce = $nonce;
        return $this;
    }
    /**
     * @return int
     */
    public function getIssuedAt(): int
    {
        return $this->issuedAt;
    }
    /**
     * @param int $issuedAt
     *
     * @return self
     */
    public function setIssuedAt(int $issuedAt): self
    {
        $this->initialized['issuedAt'] = true;
        $this->issuedAt = $issuedAt;
        return $this;
    }
    /**
     * @return int
     */
    public function getExpiresAt(): int
    {
        return $this->expiresAt;
    }
    /**
     * @param int $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(int $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
    /**
     * @return string
     */
    public function getSignature(): string
    {
        return $this->signature;
    }
    /**
     * @param string $signature
     *
     * @return self
     */
    public function setSignature(string $signature): self
    {
        $this->initialized['signature'] = true;
        $this->signature = $signature;
        return $this;
    }
}