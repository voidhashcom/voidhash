<?php

namespace Voidhash\Generated\Core\Model;

class SdkResolvedPaywallJsonEncodingProof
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
     * @var string
     */
    protected $requirements;
    /**
     * @var string
     */
    protected $experimentId;
    /**
     * @var string
     */
    protected $arm;
    /**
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
     * @var int
     */
    protected $epoch;
    /**
     * @var string
     */
    protected $release;
    /**
     * @var string
     */
    protected $assignment;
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
     * @return string
     */
    public function getRequirements(): string
    {
        return $this->requirements;
    }
    /**
     * @param string $requirements
     *
     * @return self
     */
    public function setRequirements(string $requirements): self
    {
        $this->initialized['requirements'] = true;
        $this->requirements = $requirements;
        return $this;
    }
    /**
     * @return string
     */
    public function getExperimentId(): string
    {
        return $this->experimentId;
    }
    /**
     * @param string $experimentId
     *
     * @return self
     */
    public function setExperimentId(string $experimentId): self
    {
        $this->initialized['experimentId'] = true;
        $this->experimentId = $experimentId;
        return $this;
    }
    /**
     * @return string
     */
    public function getArm(): string
    {
        return $this->arm;
    }
    /**
     * @param string $arm
     *
     * @return self
     */
    public function setArm(string $arm): self
    {
        $this->initialized['arm'] = true;
        $this->arm = $arm;
        return $this;
    }
    /**
     * @return string
     */
    public function getNonce(): string
    {
        return $this->nonce;
    }
    /**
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
     * @return int
     */
    public function getEpoch(): int
    {
        return $this->epoch;
    }
    /**
     * @param int $epoch
     *
     * @return self
     */
    public function setEpoch(int $epoch): self
    {
        $this->initialized['epoch'] = true;
        $this->epoch = $epoch;
        return $this;
    }
    /**
     * @return string
     */
    public function getRelease(): string
    {
        return $this->release;
    }
    /**
     * @param string $release
     *
     * @return self
     */
    public function setRelease(string $release): self
    {
        $this->initialized['release'] = true;
        $this->release = $release;
        return $this;
    }
    /**
     * @return string
     */
    public function getAssignment(): string
    {
        return $this->assignment;
    }
    /**
     * @param string $assignment
     *
     * @return self
     */
    public function setAssignment(string $assignment): self
    {
        $this->initialized['assignment'] = true;
        $this->assignment = $assignment;
        return $this;
    }
}