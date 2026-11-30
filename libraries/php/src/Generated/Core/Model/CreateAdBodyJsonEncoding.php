<?php

namespace Voidhash\Generated\Core\Model;

class CreateAdBodyJsonEncoding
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
     * The ad group to create it in, by the platform's id.
     *
     * @var string
     */
    protected $adGroupId;
    /**
     * The ad's name, 1 to 400 characters.
     *
     * @var string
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
     * The ad group to create it in, by the platform's id.
     *
     * @return string
     */
    public function getAdGroupId(): string
    {
        return $this->adGroupId;
    }
    /**
     * The ad group to create it in, by the platform's id.
     *
     * @param string $adGroupId
     *
     * @return self
     */
    public function setAdGroupId(string $adGroupId): self
    {
        $this->initialized['adGroupId'] = true;
        $this->adGroupId = $adGroupId;
        return $this;
    }
    /**
     * The ad's name, 1 to 400 characters.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The ad's name, 1 to 400 characters.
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