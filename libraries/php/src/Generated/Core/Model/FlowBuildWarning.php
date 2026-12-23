<?php

namespace Voidhash\Generated\Core\Model;

class FlowBuildWarning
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
     * What it is, such as `text-size-clip`, `product-not-in-store`, `no-store-connected` or `store-connections-failing`. New ones may be added.
     *
     * @var string
     */
    protected $code;
    /**
     * What it means for end users and what to do, in a sentence or two.
     *
     * @var string
     */
    protected $message;
    /**
     * The design node it is about, if any.
     *
     * @var string|null
     */
    protected $nodeId;
    /**
     * What it is, such as `text-size-clip`, `product-not-in-store`, `no-store-connected` or `store-connections-failing`. New ones may be added.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * What it is, such as `text-size-clip`, `product-not-in-store`, `no-store-connected` or `store-connections-failing`. New ones may be added.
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
     * What it means for end users and what to do, in a sentence or two.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }
    /**
     * What it means for end users and what to do, in a sentence or two.
     *
     * @param string $message
     *
     * @return self
     */
    public function setMessage(string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     * The design node it is about, if any.
     *
     * @return string|null
     */
    public function getNodeId(): ?string
    {
        return $this->nodeId;
    }
    /**
     * The design node it is about, if any.
     *
     * @param string|null $nodeId
     *
     * @return self
     */
    public function setNodeId(?string $nodeId): self
    {
        $this->initialized['nodeId'] = true;
        $this->nodeId = $nodeId;
        return $this;
    }
}