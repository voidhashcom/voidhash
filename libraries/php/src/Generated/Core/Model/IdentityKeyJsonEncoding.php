<?php

namespace Voidhash\Generated\Core\Model;

class IdentityKeyJsonEncoding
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
     * The identity key's id, `idkey_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The id you gave the key, which identity tokens signed with it name in their `kid` header.
     *
     * @var string
     */
    protected $keyId;
    /**
     * The P-256 public key, as PEM. Voidhash never holds the private key.
     *
     * @var string
     */
    protected $publicKey;
    /**
     * When the key was added, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * When the key last verified an identity token, to the minute; null when it never has.
     *
     * @var string|null
     */
    protected $lastUsedAt;
    /**
     * The identity key's id, `idkey_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The identity key's id, `idkey_...`.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The id you gave the key, which identity tokens signed with it name in their `kid` header.
     *
     * @return string
     */
    public function getKeyId(): string
    {
        return $this->keyId;
    }
    /**
     * The id you gave the key, which identity tokens signed with it name in their `kid` header.
     *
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
     * The P-256 public key, as PEM. Voidhash never holds the private key.
     *
     * @return string
     */
    public function getPublicKey(): string
    {
        return $this->publicKey;
    }
    /**
     * The P-256 public key, as PEM. Voidhash never holds the private key.
     *
     * @param string $publicKey
     *
     * @return self
     */
    public function setPublicKey(string $publicKey): self
    {
        $this->initialized['publicKey'] = true;
        $this->publicKey = $publicKey;
        return $this;
    }
    /**
     * When the key was added, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When the key was added, as an ISO 8601 timestamp.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * When the key last verified an identity token, to the minute; null when it never has.
     *
     * @return string|null
     */
    public function getLastUsedAt(): ?string
    {
        return $this->lastUsedAt;
    }
    /**
     * When the key last verified an identity token, to the minute; null when it never has.
     *
     * @param string|null $lastUsedAt
     *
     * @return self
     */
    public function setLastUsedAt(?string $lastUsedAt): self
    {
        $this->initialized['lastUsedAt'] = true;
        $this->lastUsedAt = $lastUsedAt;
        return $this;
    }
}