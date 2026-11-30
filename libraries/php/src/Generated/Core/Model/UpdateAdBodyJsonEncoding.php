<?php

namespace Voidhash\Generated\Core\Model;

class UpdateAdBodyJsonEncoding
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
     * The ad's new name, 1 to 400 characters. Left out, it stays as it is.
     *
     * @var string|null
     */
    protected $name;
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @var string
     */
    protected $status;
    /**
     * What an ad shows.
     *
     * @var AdCreativeInput
     */
    protected $creative;
    /**
     * The ad's new name, 1 to 400 characters. Left out, it stays as it is.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The ad's new name, 1 to 400 characters. Left out, it stays as it is.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * What an object can be set to; archiving or deleting it removes it.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * What an object can be set to; archiving or deleting it removes it.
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
     * What an ad shows.
     *
     * @return AdCreativeInput
     */
    public function getCreative(): AdCreativeInput
    {
        return $this->creative;
    }
    /**
     * What an ad shows.
     *
     * @param AdCreativeInput $creative
     *
     * @return self
     */
    public function setCreative(AdCreativeInput $creative): self
    {
        $this->initialized['creative'] = true;
        $this->creative = $creative;
        return $this;
    }
}