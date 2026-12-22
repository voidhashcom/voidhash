<?php

namespace Voidhash\Generated\Core\Model;

class CreditCurrencyJsonEncoding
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
     * The currency's id, `cred_cur_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The project the currency belongs to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * How balances, SDKs and your server name the currency, unique in the project. It never changes.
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
     * When the currency was archived, as an ISO 8601 timestamp; null while it is in use. Nobody can be given more of an archived currency; what people have left can still be spent.
     *
     * @var string|null
     */
    protected $archivedAt;
    /**
     * When the currency was created, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * The currency's id, `cred_cur_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The currency's id, `cred_cur_...`.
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
     * The project the currency belongs to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project the currency belongs to.
     *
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
     * How balances, SDKs and your server name the currency, unique in the project. It never changes.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * How balances, SDKs and your server name the currency, unique in the project. It never changes.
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
    /**
     * When the currency was archived, as an ISO 8601 timestamp; null while it is in use. Nobody can be given more of an archived currency; what people have left can still be spent.
     *
     * @return string|null
     */
    public function getArchivedAt(): ?string
    {
        return $this->archivedAt;
    }
    /**
     * When the currency was archived, as an ISO 8601 timestamp; null while it is in use. Nobody can be given more of an archived currency; what people have left can still be spent.
     *
     * @param string|null $archivedAt
     *
     * @return self
     */
    public function setArchivedAt(?string $archivedAt): self
    {
        $this->initialized['archivedAt'] = true;
        $this->archivedAt = $archivedAt;
        return $this;
    }
    /**
     * When the currency was created, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When the currency was created, as an ISO 8601 timestamp.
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
}